<?php

class ServerModel extends Model{


    /*********************
    *  Server lifecycle  *
    *********************/

    /**
     * Creates a server, put it in a json file and starts it.
     *
     * @param array $serverData — Datas used to create the server
     * @return array — Returns an array with a message as output and a code (0 = success, 1 = failed)
     */
    public function createServer(array $serverData): array{
        $server = new Server($serverData);

        // Creates the JSON file
        $data = $server->toJSON();
        $path = "app/servers/{$server->getName()}.json";
        file_put_contents($path, $data);

        // Checks if the file is created
        if(file_exists("app/servers/{$server->getName()}.json")){

            //Starts a TMUX session
            $this->startServer($server->getName());
            sleep(1);

            if($this->checkServerState($server->getName())){
                return array("output" => "Server successfully created.", "code" => 0);
            }

            return array("output" => "Server successfully created but not launched", "code" => 0);
        }

        return array("output" => "Error : Server creation failed", "code" => 1);
    }

    /**
     * Starts a TMUX session with
     *
     * @param string $serverName — Name of the server to start
     * @return array — Returns an array with a message as output and a code (0 = success, 1 = failed)
     */
    public function startServer(string $serverName): array{
        $path = "app/servers/{$serverName}.json";

        //Checks if the server exists
        if(file_exists($path)){
            $server = $this->getServer($serverName);

            $command = Perm . " tmux new-session -d -s srb2_{$server->getName()} 'flatpak run org.srb2.SRB2 -home " . realpath("./app/srb2") . " -dedicated -port {$server->getPort()} -warp {$server->getMap()} -gametype {$server->getGameType()} -room {$server->getRoom()} " . ($server->getAllowDownload() === 'on' ? '' :'-noupload') ;

            //Looking for addons
            if(count($server->getMods()) > 0){
                $command .= " -file ";
                $mods = $server->getMods();
                foreach($mods as $mod){

                    $command .= $mod . ".pk3 ";
                }
            }

            $motd = str_replace("'","'\''",$server->getMOTD());

            //adding the display name, the admin password, character forced, max players, MOTD, time and point limit
            $command .= "+servername \"{$server->getDisplayName()}\" +password \"{$server->getPassword()}\" +forceskin {$server->getForceCharacter()} +maxplayers {$server->getMaxPlayers()} +motd \"{$motd}\" +timelimit {$server->getTimeLimit()} +pointlimit {$server->getPointLimit()} ";

            //Checks if players can download addons
            if($server->getAllowDownload()){
                $var = $server->getDownloadsize() * 1024;
                $command .= "+maxsend {$var}";
            }

            // Ending the command
            $command .= "' 2>/dev/null";
            exec($command,$output,$returncode);

            foreach($server->getCommands() as $command){
                $this->sendCommand($server->getName(),$command);
            }

            return array("output" => "Server successfully started", "code" => 0);
        }

        return  array("output" => "error : Server file not found", "code" => 1);

    }

    /**
     * Restarts the TMUX session
     *
     * @param string $serverName — Name of the server to restart
     * @return array — Returns an array with a message as output and a code (0 = success, 1 = failed)
     */
    public function restartServer(string $serverName): array{
        $this->killServer($serverName);
        if($this->startServer($serverName)["code"] === 0){
            return array("output" => "Server successfully restarted", "code" => 0);
        }
        return array("output" => "Error : Server file not found", "code" => 1);
    }

    /**
     * Kills the TMUX session
     *
     * @param string $serverName — Name of the server to kill
     * @return array — Returns an array with a message as output and a code (0 = success, 1 = failed)
     */
    public function killServer(string $serverName): array{
        $this->getServerLog($serverName);
        $command = Perm . " tmux kill-session -t srb2_{$serverName}";
        exec($command,$output,$returncode);
        return array("output" => "Server successfully killed", "code" => 0);
    }

    /**
     * Kills the tmux session and delete the json file
     *
     * @param string $ServerName — Name of the server to delete
     * @return array — Returns an array with a message as output and a code (0 = success, 1 = failed)
     */
    public function deleteServer(string $ServerName): array{
        $this->killServer($ServerName);
        if(file_exists("app/servers/{$ServerName}.json")){
            unlink("app/servers/{$ServerName}.json");
            unlink("app/logs/{$ServerName}.log");
            return array("output" => "Server successfully deleted", "code" => 0);
        }
        return array("output" => "Error : Server file not found", "code" => 1);
    }

    /**
     * Checks if the server has a TMUX session
     *
     * @param $serverName
     * @return string — Returns "active" if a TMUX session is up, otherwise "inactive"
     */
    public function checkServerState($serverName): string{
        $command = Perm . " tmux list-session | grep -w 'srb2_{$serverName}'";
        exec($command,$output,$returncode);
        return $returncode ? "inactive" : "active";
    }

    /**
     * Lists all servers and their current states
     *
     * @return array<array<Server,string>> — Returns an array of arrays with `server` as  the server and `state` as their current state
     */
    public function listServers(): array{

        $path = 'app/servers/';
        $files = scandir($path);
        $servers = array();
        foreach($files as $file){
            if($file != "." && $file != ".." && pathinfo($file, PATHINFO_EXTENSION) === "json"){
                $server = json_decode(file_get_contents($path. $file), true);
                $servers[] = [
                    "server" => $server,
                    "state" => $this->checkServerState($server['Name'])
                ];
            }
        }

        return $servers;
    }

    /**
     * Get an Instance of a server from a JSON file located in `app/servers/`
     *
     * @param string $serverName — Name of the server to get
     * @return Server | array — Returns a Server if exists otherwise returns an array with an error message and a code
     */
    public function getServer(string $serverName): Server | array{
        $path = "app/servers/{$serverName}.json";
        if(file_exists($path)){
            $data = file_get_contents($path);
            return new Server(json_decode($data,true));
        }

        $this->killServer($serverName);
        return array("output" => "Error : Server file not found <br>", "code" => 1);
    }

    /**
     * Updates the server config in the json file
     *
     * @param Server $server — The server object that will be updated in the json
     * @return array — Returns an array with a message as output and a code (0 = success, 1 = failed)
     */
    public function updateServerConfig(Server $server): array{
        $path = "app/servers/{$server->getName()}.json";
        if(file_exists($path)){
            file_put_contents($path,$server->toJSON());
            return array("output" => "Server updated successfully", "code" => 0);
        }
        return array("output" => "error : Server config file not found", "code" => 1);
    }

    /********************************
    * Commands, logs and monitoring *
    ********************************/

    /**
     * Sends a command to the SRB2 server if it's online
     *
     * @param string $serverName — Name of the server to send the command
     * @param string $command — SRB2 Command to send
     * @return array Returns an array with  a message as output and a code (0 = success, 1 = failed)
     */
    public function sendCommand(string $serverName,string $command):array
    {
        if($this->checkServerState($serverName) === "inactive"){
            return array("output" => "Server offline", "code" => 1);
        }

        if(empty(trim($command))){
            return array("output" => "Command empty", "code" => 1);
        }

        $command = Perm . " tmux send-key -t srb2_{$serverName} " . escapeshellarg("{$command}\n");
        exec($command,$output,$returncode);
        return array("output" => "Command successfully send", "code" => 0);
    }

    /**
     * Send a message to all players in the server
     *
     * @param string $serverName — Name of the server to send the message
     * @param string $message — Message to send
     * @return array — Returns an array with a message as output and a code (0 = success, 1 = failed)
     */
    public function sendServerMessage(string $serverName,string $message):array{
        if($this->checkServerState($serverName) === "inactive"){
            return array("output" => "server offline", "code" => 1);
        }

        if(empty($message)){
            return array("output" => "Message empty", "code" => 1);
        }

        $this->sendCommand($serverName,"say {$message}");
        return array("output" => "Message sent", "code" => 0);
    }

    /**
     * gets the server's logs
     *
     * @param string $serverName — Name of server to get the logs
     * @return array Returns an array with the log or a message as output and a code (0 = success, 1 = failed)
     */
    public function getServerLog(string $serverName): array{
        if($this->checkServerState($serverName) === "inactive"){
            return array("output" => "server offline", "code" => 1);
        }

        $command = Perm . " tmux capture-pane -t srb2_{$serverName} -S - && " . Perm . " tmux save-buffer app/logs/{$serverName}.log";
        exec($command,$output,$returncode);
        $data = file_get_contents("app/logs/{$serverName}.log");
        return array("output" => $data, "code" => $returncode);

    }

    /**
     * Returns the CPU, RAM usage and the time it was up
     *
     * @param string $serverName — Name of the server
     * @return array — Returns an array with the CPU, RAM and the timeup. If the server is offline, everything is set to 0
     */
    public function getServerResources(string $serverName):array{
        try{
            $command = Perm . " tmux list-panes -s -t srb2_{$serverName} -F '#{pane_pid}'";
            exec($command,$output,$returncode);
            if($returncode != 0){
                return array("output" => array("cpu" => 0, "ram" => 0,"time" => "00:00"), "code" => 1);
            }
            $command = Perm . " pstree -p {$output[0]}";
            exec($command,$output,$returncode);
            $processes = explode("---",$output[1]);
            $process = str_replace(["lsdlsrb2(",")"],["",""],$processes[2]);
            $command = Perm . " ps -o %cpu,rss,etime --ppid {$process}";
            exec($command,$output,$returncode);

            $data = preg_split('/\s+/',trim($output[3]));

            return array ("output" => array("cpu" => $data[0],"ram" => intval(intval($data[1]) / 1024),"time" => $data[2]), "code" => 0);

        }catch(Exception $e){
            return array("output" => array("cpu" => 0, "ram" => 0,"time" => "00:00"), "code" => 1);
        }
    }

    /**************
     * Game rules *
     *************/

    /**
     * Changes the current map and gametype of the server in game
     *
     * @param string $serverName — Name of the server to change the map
     * @param string $map — ID of the map
     * @param string $gametype — identifier of the gametype to change
     * @return array — Returns an array with a message as output and a code (0 = success, 1 = failed)
     */
    public function changeMap(string $serverName,string $map,string $gametype): array{
        if($this->checkServerState($serverName) === "inactive"){
            return array("output" => "Server offline", "code" => 1);
        }
        $command = Perm . " tmux send-key -t srb2_{$serverName} ". escapeshellarg("map {$map}  -gametype \"{$gametype}\"\n");
        exec($command,$output,$returncode);
        return array("output" => "Map set to {$map} with the gametype {$gametype}", "code" => 0);
    }

    /**
     * Sets the point and time limit of the game (time 0 = unlimited time, point 0 = unlimited points)
     *
     * @param string $serverName — Name of the server to set the limits
     * @param string $time — time limit (0 is unlimited)
     * @param string $point — point limit (0 is unlimited)
     * @return array — Returns an array with a message as output and a code (0 = success, 1 = failed)
     */
    public function setServerTimeAndPointLimit(string $serverName,string $time,string $point): array{
        if($this->checkServerState($serverName) === "inactive"){
            return array("output" => "Server offline", "code" => 1);
        }
        $this->sendCommand($serverName, "timelimit {$time}");
        $this->sendCommand($serverName, "pointlimit {$point}");
        return array("output" => "Time set to " . (empty($time) ? "unlimited" : $time) . "<br> Points set to " . (empty($point) ? 'unlimited' : $point), "code" => 0);
    }

    /**
     * Forces all the players to have à specific character in game
     *
     * @param string $serverName — Name of the server to force players to have the character
     * @param string $characterName — Name of the character forced
     * @return array — Returns an array with a message as output and a code (0 = success, 1 = failed)
     */
    public function forceCharacter(string $serverName,string $characterName):array{
        $server = $this->getServer($serverName);
        if($this->checkServerState($server->getName()) === "active"){
            $command = Perm . " tmux send-key -t srb2_{$serverName} " . escapeshellarg("forceskin {$characterName}\n");
            exec($command,$output,$returncode);
            return array("output" => "Character {$characterName} forced", "code" => 0);
        }
        return array("output" => "Server offline", "code" => 1);
    }

    /********************
     * Players and bans *
     *******************/

    /**
     * Get the Players in the server
     *
     * @param string $serverName — Name of the servers to get the players
     * @return array — Returns an array of associative array with (`name`, `node` (id in game) , `ip` and  `port`).
     */
    public function getServerPlayers(string $serverName): array{

        $this->sendCommand($serverName, "nodes");

        usleep(100000);

        $result =  $this->getServerLog($serverName);

        $lines = explode("\n",$result["output"]);

        $players = array();

        for($i=count($lines) - 1;$i > 0;$i--){
            if(trim($lines[$i]) == "\$nodes"){
                break;
            }

            if(preg_match('/^\d/',$lines[$i])){
                $datas = explode(" - ",$lines[$i]);
                $name = trim(explode(":",$datas[0])[1]);
                $node = intval(explode(" ",$datas[0])[0]);
                if(str_contains($datas[2],"[")){
                    $e = explode("]:",$datas[2]);
                    $ip = substr($e[0],1,strlen($e[0])-1);
                    $port = $e[1];
                }else{
                    $ip = explode(":",$datas[2])[0];
                    $port = explode(":",$datas[2])[1];
                }
                $players[] = ["name" => $name,"node" => $node,"ip" => $ip,"port" => $port];
            }

        }

        return $players;
    }

    /**
     * Kicks a player out of the server
     *
     * @param string $serverName — Name of the server to kick the player
     * @param string $node — ID of the player to kick out of the server
     * @return array — Returns an array with a message as output and a code (0 = success, 1 = failed)
     */
    public function kickServerPlayer(string $serverName,string $node): array{
        $this->sendCommand($serverName, "kick {$node}");
        sleep(1);
        return array("output" => "player {$node} kicked","code" => 0);
    }

    /**
     * Bans a player out of the server and add it to ban.txt located in `app/srb2/.srb2`
     *
     * @param string $serverName — Name of the server to ban the player
     * @param string $node — ID of the player in the server
     * @return array — Returns an array with a message as output and a code (0 = success, 1 = failed)
     */
    public function banServerPlayer(string $serverName,string $node):array{
        $this->sendCommand($serverName, "ban {$node}");
        sleep(1);
        return array("output" => "Player {$node} banned","code" => 0);
    }

    /**
     * Gets a list of IP address in `ban.txt`
     *
     * @param string $serverName — Name of the server to get and reload bans
     * @return array — Returns an array of IPs as strings
     */
    public function getServerBanList(string $serverName): array{
        $ips = array();
        $this->sendCommand($serverName, "reloadbans");

        $path = addonsFolder . "../ban.txt";
        if(file_exists($path)){
            $contents = file_get_contents($path);
            $lines = explode("\n",$contents);
            foreach($lines as $line){
                if(trim($line) !== ""){
                    $ips[] = explode(" ",$line)[0];
                }
            }
        }
        return $ips;
    }

    /**
     * Removes an IP address from server and refresh the banlist
     *
     * @param string $serverName — Name of the server to unban the IP
     * @param string $ip — IP to ban
     * @return array — Returns an array with a message as output and a code (0 = success, 1 = failed)
     */
    public function unbanServerIP(string $serverName,string $ip): array{
        $path = addonsFolder . "../ban.txt";
        $contents = file_get_contents($path);
        $lines = explode("\n",$contents);
        for($i = 0; $i < count($lines); $i++ ){
            if(str_contains($lines[$i],$ip)){
                unset($lines[$i]);
            }
        }
        file_put_contents($path,implode("\n",$lines));

        $this->sendCommand($serverName, "reloadbans");
        return array("output" => "IP {$ip} unbanned","code" => 0);
    }

    /**
     * Removes all the IPs from the ban.txt
     *
     * @param string $serverName — Name of the server to clear the ban list
     * @return array — Returns an array with a message as output and a code (0 = success, 1 = failed)
     */
    public function clearServerBans(string $serverName): array{
        if($this->checkServerState($serverName) === "inactive"){
            return array("output" => "Server offline", "code" => 1);
        }
        $this->sendCommand($serverName, "clearbans");
        return array("output" => "banlist Cleared", "code" => 0);
    }

    /*********
    * Addons *
    *********/

    /**
     * Adds an existing addon to the server config and restarts it
     *
     * @param string $serverName — Name of the server to add the addon
     * @param string $addonName — Name of the addon to add
     * @return array — Returns an array with a message as output and a code (0 = success, 1 = failed)
     */
    public function addAddon(string $serverName,string $addonName): array{
        $serverFilePath = "app/servers/{$serverName}.json";
        if(file_exists($serverFilePath)){
            $data = file_get_contents($serverFilePath);
            $server = new Server(json_decode($data,true));
            $addonFilePath = "app/addons/{$addonName}.json";
            if(file_exists($addonFilePath) && !in_array($addonName,$server->getMods())){

                $addons = $server->getMods();
                $addons[] = $addonName;
                $server->setMods($addons);
                if($this->updateServerConfig($server)){
                    $this->restartServer($server->getName());
                    return array("output" => "Addon successfully added", "code" => 0);
                }

            }else{
                return  array("output" => "error : Addon not found", "code" => 1);
            }

        }

        return  array("output" => "error : Server file not found", "code" => 1);

    }

    /**
     * Removes an Addon from the server and restart it
     *
     * @param string $serverName — Name of the server to remove the addon
     * @param string $addonName — Name of the addon to remove
     * @return array — Returns an array with a message as output and a code (0 = success, 1 = failed)
     */
    public function removeServerAddon(string $serverName,string $addonName):array{
        $path = "app/servers/{$serverName}.json";
        if(file_exists($path)){
            $data = file_get_contents($path);
            $server = new Server(json_decode($data,true));
            $addons = $server->getMods();
            $addon = $this->getAddon($addonName);

            if(in_array($addonName,$addons)){
                $key = array_search($addonName,$addons);
                array_splice($addons,$key,1);
            }

            foreach($addon->getCharacters() as $character){
                if($character->getSkinName() === $server->getForceCharacter()){
                    $server->setForceCharacter("None");
                }
            }

            $server->setMods($addons);
            $this->updateServerConfig($server);
            $this->restartServer($serverName);
            return array("output" => "Addon removed succesfully ", "code" => 0);
        }

        return array("output" => "error : Server config file not found", "code" => 1);
    }

    /**
     * Gets all the server's addons
     *
     * @param string $serverName — Name of the server to list the addons
     * @return array<Addon> | array — Returns an array of addons if the server exists otherwise returns an array with a message as a output and a code 1
     */
    public function listServerAddons(string $serverName): array{
        $serverFilePath = "app/servers/{$serverName}.json";
        $addons = array();

        if(file_exists($serverFilePath)){
            $data = file_get_contents($serverFilePath);
            $server = new Server(json_decode($data,true));
            foreach($server->getMods() as $mod){
                $addons[] = $this->getAddon($mod);
            }

            return $addons;
        }else{
            return  array("output" => "error : Server file not found", "code" => 1);
        }
    }

    /**
     * Returns an Addon in the addons folder (returns an array if not found)
     *
     * @param string $addonName — Name of the addon to get
     * @return Addon | array — Returns an Addon if exists, otherwise an error array (code 1) if it does not exist.
     */
    public function getAddon(string $addonName): Addon | array{
        $path = "app/addons/{$addonName}.json";
        if(file_exists($path)){
            $data = file_get_contents($path);
            $addon = new addon(json_decode($data,true));
            return $addon;
        }

        return array("output" => "addon not found","code" => 1);
    }

    /******************
    * Other Providers *
    ******************/

    /**
     * Gets all the defaults and custom maps of the server
     *
     * @param string $serverName — Name of the server to list the maps
     * @return array<Map> — Returns an array of Maps with all the defaults an the customs loaded in the server
     */
    public function listServerMaps(string $serverName): array{
        $Maps = $this->loadDefaultMaps();
        $server = $this->getServer($serverName);

        // Check if the server exists
        if(is_array($server)){
            return $Maps;
        }

        foreach($server->getMods() as $modName){
            $mod = $this->getAddon($modName);
            foreach($mod->getMaps() as $map){
                $Maps[] = $map;
            }
        }

        return $Maps;
    }

    /**
     * Gets all the characters in the server (modded included)
     *
     * @param string $serverName — Name of the server to list the characters
     * @return array<Character> — Returns an array of Characters with all the defaults and customs loaded in the server
     */
    public function listServerCharacters(string $serverName):array{
        $server = $this->getServer($serverName);
        $Characters = $this->loadDefaultCharacters();
        foreach($server->getMods() as $modName){
            $mod = $this->getAddon($modName);
            foreach($mod->getCharacters() as $character){
                $Characters[] = $character;
            }
        }

        return $Characters;
    }

    /**
     * Gets all the gametypes in the server (modded gametypes included)
     *
     * @param string $serverName — Name of teh server to list the gametypes
     * @return array<Gametype> — Returns an array of Gametypes with all the defaults and customs loaded in the server
     */
    public function listServerGametypes(string $serverName): array{
        $server = $this->getServer($serverName);
        $addons = $server->getMods();
        $gametypes = $this->loadDefaultGametypes();
        foreach($addons as $addonName){
            $addon = $this->getAddon($addonName);
            foreach($addon->getGametypes() as $gametype){
                $gametypes[] = $gametype;
            }
        }

        return $gametypes;
    }

    /**
     * Gets a gametype with a specific identifier in the server (mod included)
     *
     * @param string $serverName — Name of the server to get the gametype
     * @param string $gametypeIdentifier — Identifier used to filter the maps
     * @return GameType | array — Returns a Gametype if exists, otherwise an error array (code 1) if it does not exist.
     */
    public function getServerGametype(string $serverName,string $gametypeIdentifier): Gametype | array{
        $gametypes = $this->listServerGametypes($serverName);
        foreach($gametypes as $gametype){
            if($gametype->getIdentifier() == $gametypeIdentifier){
                return $gametype;
            }
        }

        return array("output" => "Error : Server gametype not found", "code" => 1);
    }

    /**
     * Gets all the server maps (modded included) that are compatible with a specific gametype
     *
     * @param string $serverName — Name of the server to list the maps
     * @param string $gametypeName — Name of the gametype to filter the server maps
     * @return array<Map> — Returns an array of Maps
     */
    public function getServerMapsWithGametype(string $serverName,string $gametypeName): array{
        $maps = $this->listServerMaps($serverName);
        $gametype = $this->getServerGametype($serverName,$gametypeName);
        $filteredMaps = array();

        foreach($maps as $map){
            if(is_string($map->getTypeOfLevel())){
                $filteredMaps[] = $map;
            }
            foreach($map->getTypeOfLevel() as $typeOfLevel){
                foreach ($gametype->getTypeOfLevel() as $type){
                    if($typeOfLevel === $type){
                        $filteredMaps[] = $map;
                        break;
                    }
                }
            }
        }
        return $filteredMaps;
    }
}