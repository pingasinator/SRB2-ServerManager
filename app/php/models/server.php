<?php

class ServerModel extends Model{

    /**
     * Creates a server, put it in the database and starts it.
     *
     * @return array
     */
    function createServer(): array{
        $server = new server($_POST);

        $sql = "INSERT INTO server (name,displayname,motd,maxPlayers,gameType,map,timeLimit,pointLimit,forcecharacter,port,password,room,masterServer,allowDownload,downloadSize) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
        $res = $this->executeQuery($sql,[
            $server->getName(),
            $server->getDisplayName(),
            $server->getMotd(),
            $server->getMaxPlayers(),
            $server->getGameType(),
            $server->getMap(),
            $server->getTimeLimit(),
            $server->getPointLimit(),
            $server->getForceCharacter(),
            $server->getPort(),
            $server->getPassword(),
            $server->getRoom(),
            $server->getMasterServer(),
            intval($server->getAllowDownload()),
            $server->getDownloadSize()
        ]);

        $sql = "SELECT id FROM server WHERE name = ?";
        $res = $this->executeQuery($sql,[$server->getName()]);

        foreach ($server->getCommands() as $command) {
            $sql = "INSERT INTO command (command,server_id) VALUES (?,?)";
            $this->executeQuery($sql,[$command,$res->fetch(PDO::FETCH_ASSOC)["id"]]);
        }

        $this->startServer($server->getName());
        return array("output" => "Server successfully created.", "code" => 0);
    }

    /**
     * Starts a Tmux session
     *
     * @param $serverName
     * @return array
     */
    function startServer($serverName): array{

        $server = $this->getServer($serverName);

        if(!is_array($server)){

            $command = Perm . " tmux new-session -d -s srb2_{$server->getName()} 'flatpak run org.srb2.SRB2 -home " . realpath("./app/srb2") . " -dedicated -port {$server->getPort()} -warp {$server->getMap()} -gametype {$server->getGameType()} -room {$server->getRoom()} " . ($server->getAllowDownload() === 'on' ? '' :'-noupload') ;

            if(count($server->getMods()) > 0){
                $command .= " -file ";
                $mods = $server->getMods();
                foreach($mods as $mod){

                    $command .= $mod . ".pk3 ";
                }
            }

            $motd = str_replace("'","'\''",$server->getMOTD());

            $command .= "+servername \"{$server->getDisplayName()}\" +password \"{$server->getPassword()}\" +forceskin {$server->getForceCharacter()} +maxplayers {$server->getMaxPlayers()} +motd \"{$motd}\" +timelimit {$server->getTimelimit()} +pointlimit {$server->getPointlimit()} ";

            if($server->getAllowDownload()){
                $var = $server->getDownloadsize() * 1024;
                $command .= "+maxsend {$var}";
            }

            $command .= "' 2>/dev/null";
            exec($command,$output,$returncode);

            foreach($server->getCommands() as $command){
                $this->sendCommand($server->getName(),$command);
            }

            $this->getServerLog($server->getName());

            return array("output" => "Server successfully started", "code" => 0);
        }

        return  array("output" => "error : Server file not found", "code" => 1);
    }

    /**
     * Adds an existing addon to the server
     *
     * @param $serverName
     * @param $addonName
     * @return array
     */
    function addAddon($serverName,$addonName): array{
        $sql = "SELECT * FROM server_load_addon WHERE server_id = (SELECT id FROM server WHERE name = ?) AND addon_id = (SELECT id FROM addon WHERE name = ?)";
        $res = $this->executeQuery($sql,[$serverName,$addonName]);

        if($res->rowCount() > 0){
            return array("output" => "Addon already added", "code" => 1);
        }

        $sql = "INSERT INTO server_load_addon (server_id,addon_id) VALUES ((SELECT id FROM server WHERE name = ?),(SELECT id FROM addon WHERE name = ?))";
        $this->executeQuery($sql,[$serverName,$addonName]);

        $this->restartServer($serverName);
        return array("output" => "Addon successfully added", "code" => 0);
    }

    /**
     * Lists all the server addons
     *
     * @param $serverName
     * @return array
     */
    function listServerAddons($serverName): array{
        $addons = array();
        $sql = "SELECT addon.name FROM addon RIGHT JOIN server_load_addon ON server_load_addon.addon_id = addon.id RIGHT JOIN server ON server_load_addon.server_id = server.id WHERE server.name = ? && addon.name IS NOT NULL";
        $res = $this->executeQuery($sql,[$serverName]);
        while ($row = $res->fetch(PDO::FETCH_ASSOC)){
            $addons[] = $this->getAddon($row['name']);
        }

        return $addons;
    }

    /**
     * restart the tmux session
     *
     * @param $serverName
     * @return array
     */
    function restartServer($serverName): array{
        $this->killServer($serverName);
        if($this->startServer($serverName)["code"] === 0){
            return array("output" => "Server successfully restarted", "code" => 0);
        }
        return array("output" => "Error : Server file not found", "code" => 1);
    }

    /**
     * Lists all servers and their current states
     *
     * @return array
     */
    function ListServers(): array{

        $sql = "SELECT * FROM server";
        $res =$this->executeQuery($sql);
        $servers = array();

        while($row = $res->fetch(PDO::FETCH_ASSOC)){
            $server = new Server($row);
            $servers[] = ["server" => $server,"state" => $this->checkServerState($server->getName())];
        }

        return $servers;
    }

    /**
     * Checks if the server has a session tmux
     *
     * @param $serverName
     * @return string
     */
    function checkServerState($serverName): string{
        $command = Perm . " tmux list-session | grep -w 'srb2_{$serverName}'";
        exec($command,$output,$returncode);
        return $returncode ? "inactive" : "active";
    }

    /**
     * Kills the tmux session
     *
     * @param $serverName
     * @return array
     */
    function killServer($serverName): array{
        $this->getServerLog($serverName);
        $command = Perm . " tmux kill-session -t srb2_{$serverName}";
        exec($command,$output,$returncode);
        return array("output" => "Server successfully killed", "code" => 0);
    }

    /**
     * Kills the tmux session and delete the server in the database
     *
     * @param $ServerName
     * @return array
     */
    function deleteServer($ServerName): array{
        $this->killServer($ServerName);
        $sql = "DELETE command FROM command RIGHT JOIN server ON command.server_id = server.id  WHERE server.name = ?";
        $this->executeQuery($sql, [$ServerName]);

        $sql = "DELETE server_load_addon FROM server_load_addon RIGHT JOIN server ON server_load_addon.server_id = server.id WHERE server.name = ?";
        $this->executeQuery($sql, [$ServerName]);

        $sql = "DELETE FROM server WHERE name = ?";
        $res = $this->executeQuery($sql, [$ServerName]);
        return array("output" => "Server successfully deleted", "code" => 0);
    }

    /**
     * Returns an Instance of a server from the database
     *
     * @param $ServerName
     * @return server|string
     */
    function getServer($ServerName): Server | array{

        // Initialise the server

        $sql = "SELECT * FROM server WHERE name = ?";
        $res = $this->executeQuery($sql,[$ServerName]);

        if($res->rowCount() === 0){
            return array("output" => "Server not found", "code" => 1);
        }

        $server = new Server($res->fetch(PDO::FETCH_ASSOC));

        // Adding the commands

        $sql = "SELECT command FROM command RIGHT JOIN server ON server.id = command.server_id WHERE server.name = ?";
        $res = $this->executeQuery($sql,[$ServerName]);

        $commands = array();

        while($row = $res->fetch(PDO::FETCH_ASSOC)){
            $commands[] = $row['command'];
        }

        $server->setCommands($commands);

        // Adding Addons

        $sql = "SELECT addon.name FROM addon RIGHT JOIN server_load_addon ON addon.id = server_load_addon.addon_id RIGHT JOIN server ON server_load_addon.server_id = server.id WHERE server.name = ? AND addon.name IS NOT NULL";
        $res = $this->executeQuery($sql,[$ServerName]);
        $addons = array();

        if($res->rowCount() > 0){
            while($row = $res->fetch(PDO::FETCH_ASSOC)){
                $addons[] = $row['name'];
            }
        }

        $server->setMods($addons);

        return $server;
    }

    /**
     * Changes the current map in the server
     *
     * @param $serverName
     * @param $map
     * @param $gametype
     * @return array
     */
    function changeMap($serverName,$map,$gametype): array{
        if($this->checkServerState($serverName) === "inactive"){
            return array("output" => "Server offline", "code" => 1);
        }
        $command = Perm . " tmux send-key -t srb2_{$serverName} ". escapeshellarg("map {$map}  -gametype \"{$gametype}\"\n");
        exec($command,$output,$returncode);
        return array("output" => "Map set to {$map} with the gametype {$gametype}", "code" => 0);
    }

    /**
     * Sends SRB2 command to the server
     *
     * @param $serverName
     * @param $command
     * @return array
     */
    function sendCommand($serverName,$command):array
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
     * Updates the server config in the database
     *
     * @param Server $server — The server object that will be updated in the database
     * @return array — Returns an array with a message as output and a code (0 = success, 1 = failed)
     */
    function updateServerConfig(Server $server): array{
        $sql = "UPDATE server SET displayName = ?, motd = ?, maxPlayers = ?, gameType = ?, map = ?, timeLimit = ?, pointLimit = ?, forceCharacter = ?, port = ?, password = ?, room = ?, masterServer = ?, allowDownload = ?, downloadSize = ? WHERE name = ?";
        $this->executeQuery($sql,[
            $server->getDisplayName(),
            $server->getMOTD(),
            $server->getMaxPlayers(),
            $server->getGameType(),
            $server->getMap(),
            $server->getTimeLimit(),
            $server->getPointLimit(),
            $server->getForceCharacter(),
            $server->getPort(),
            $server->getPassword(),
            $server->getRoom(),
            $server->getMasterServer(),
            intval($server->getAllowDownload()),
            $server->getDownloadSize(),
            $server->getName()
        ]);

        // Command part

        return array("output" => "error : Server config file not found", "code" => 1);
    }

    /**
     * Returns all the defaults and custom maps of the server
     *
     * @param $serverName
     * @return array
     */
    public function listServerMaps($serverName): array{
        $Maps = $this->loadDefaultMaps();

        $sql = "SELECT map.* FROM map RIGHT JOIN addon on map.addon_id = addon.id RIGHT JOIN server_load_addon ON server_load_addon.addon_id = addon.id RIGHT JOIN server ON server_load_addon.server_id = server.id WHERE server.name = ? AND map.id IS NOT NULL";
        $res = $this->executeQuery($sql,[$serverName]);

        if($res->rowCount() > 0){
            while($row = $res->fetch(PDO::FETCH_ASSOC)){
                $map = new Map($row);
                $typesoflevel = array();

                $sql = "SELECT typeoflevel FROM typeoflevel WHERE map_db_id = ?";
                $res_typeoflevel = $this->executeQuery($sql,[$row['db_id']]);

                while($row_typeoflevel = $res_typeoflevel->fetch(PDO::FETCH_ASSOC)){
                    $typesoflevel[] = $row_typeoflevel['typeoflevel'];
                }

                $map->setTypeOfLevel($typesoflevel);

                $Maps[] = $map;
            }
        }

        return $Maps;
    }

    /**
     * Lists the Players in the server
     *
     * @param $serverName
     * @return array
     */
    public function getServerPlayers($serverName): array{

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
     * Lists the IPs banned
     *
     * @param $serverName
     * @return array
     */
    public function getServerBanList($serverName): array{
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
     * Sets the point and time limit of the game (time 0 = unlimited time, point 0 = unlimited points)
     *
     * @param $serverName
     * @param $time
     * @param $point
     * @return array
     */
    public function setServerTimeAndPointLimit($serverName,$time,$point): array{
        if($this->checkServerState($serverName) === "inactive"){
            return array("output" => "Server offline", "code" => 1);
        }
        $this->sendCommand($serverName, "timelimit {$time}");
        $this->sendCommand($serverName, "pointlimit {$point}");
        return array("output" => "Time set to " . (empty($time) ? "unlimited" : $time) . "<br> Points set to " . (empty($point) ? 'unlimited' : $point), "code" => 0);
    }

    /**
     * Removes all the IPs banned in the ban.txt
     *
     * @param $serverName
     * @return array
     */
    public function ServerCleanBans($serverName): array{
        if($this->checkServerState($serverName) === "inactive"){
            return array("output" => "Server offline", "code" => 1);
        }
        $this->sendCommand($serverName, "clearbans");
        return array("output" => "banlist Cleared", "code" => 0);
    }

    /**
     * Kicks a player out of the server
     *
     * @param $serverName
     * @param $node
     * @return array
     */
    public function kickServerPlayer($serverName,$node):array{
        $this->sendCommand($serverName, "kick {$node}");
        sleep(1);
        return array("output" => "player {$node} kicked","code" => 0);
    }

    /**
     * Bans a player and add it to banlist.txt
     *
     * @param $serverName
     * @param $node
     * @return array
     */
    public function banServerPlayer($serverName,$node):array{
        $this->sendCommand($serverName, "ban {$node}");
        sleep(1);
        return array("output" => "Player {$node} banned","code" => 0);
    }

    /**
     * Removes an IP in the ban.txt
     *
     * @param $serverName
     * @param $ip
     * @return array
     */
    public function ServerUnbanIP($serverName,$ip): array{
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
     * Lists all the characters in the server (modded included)
     *
     * @param $serverName
     * @return array
     */
    public function listServerCharacters($serverName):array{
        $Characters = $this->loadDefaultCharacters();
        $sql = "SELECT `character`.* FROM `character` RIGHT JOIN addon ON `character`.addon_id = addon.id RIGHT JOIN server_load_addon ON server_load_addon.addon_id = addon.id RIGHT JOIN server ON server_load_addon.server_id = server.id WHERE server.name = ? AND `character`.id IS NOT NULL";
        $res = $this->executeQuery($sql, [$serverName]);

        if($res->rowCount() > 0){
            while($row = $res->fetch(PDO::FETCH_ASSOC)){
                $Characters[] = new Character($row);
            }
        }

        return $Characters;
    }

    /**
     * Forces all the players to have à specific character
     *
     * @param $serverName
     * @param $skin
     * @return array
     */
    public function forceCharacter($serverName,$skin):array{
        $server = $this->getServer($serverName);
        $server->setForceCharacter($skin);
        if($this->checkServerState($server->getName()) === "active"){
            $command = Perm . " tmux send-key -t srb2_{$serverName} " . escapeshellarg("forceskin {$skin }\n");
            exec($command,$output,$returncode);
            return array("output" => "Character {$skin} forced", "code" => 0);
        }
        return array("output" => "Server offline", "code" => 1);
    }

    /**
     * Lists all the gametypes in the server (modded gametypes included)
     *
     * @param $serverName
     * @return array
     */
    public function listServerGametypes($serverName): array{

        $gametypes = $this->loadDefaultGametypes();

        $sql = "SELECT gametype.* FROM gametype LEFT JOIN addon ON gametype.addon_id = addon.id LEFT JOIN server_load_addon ON addon.id = server_load_addon.addon_id LEFT JOIN server ON server_load_addon.server_id = server.id WHERE server.name = ? ";
        $res = $this->executeQuery($sql, [$serverName]);

        if($res->rowCount() > 0){
            while($row = $res->fetch(PDO::FETCH_ASSOC)){
                $gametype = new Gametype($row);

                $sql = "SELECT typeoflevel FROM typeoflevel WHERE gametype_id = ? AND typeoflevel.id IS NOT NULL";
                $res_typeoflevel = $this->executeQuery($sql, [$row['id']]);
                $typesoflevel = array();
                while($row_typeoflevel = $res_typeoflevel->fetch(PDO::FETCH_ASSOC)){
                    $typesoflevel[] = $row_typeoflevel['typeoflevel'];
                }

                $gametype->setTypeoflevel($typesoflevel);

                $gametypes[] = $gametype;
            }
        }

        return $gametypes;
    }

    /**
     * Returns a Gametype of the server by its identifier
     *
     * @param $serverName
     * @param $gametypeIdentifier
     * @return Gametype | array
     */
    public function getServerGametype($serverName,$gametypeIdentifier): Gametype | array{


        $gametypes = $this->listServerGametypes($serverName);
        foreach($gametypes as $gametype){
            if($gametype->getIdentifier() == $gametypeIdentifier){
                return $gametype;
            }
        }

        return array("output" => "Error : Server gametype not found", "code" => 1);
    }

    /**
     * Removes an Addon from the server and restart it
     *
     * @param $serverName
     * @param $addonName
     * @return array
     */
    public function removeServerAddon($serverName,$addonName):array{


        $sql = "DELETE FROM server_load_addon WHERE addon_id = (SELECT id FROM addon WHERE addon.name = ?) AND server_id = (SELECT id FROM server WHERE server.name = ?)";
        $res = $this->executeQuery($sql, [$addonName,$serverName]);
        $this->restartServer($serverName);
        return array("output" => "Addon removed succesfully ", "code" => 0);

    }

    /**
     * Returns all the server maps (modded included) that are compatible with a specific gametype
     *
     * @param $serverName
     * @param $gametypeName
     * @return array
     */
    public function getServerMapsWithGameType($serverName,$gametypeName): array{

        $maps = $this->listServerMaps($serverName);
        $gametype = $this->getServerGametype($serverName,$gametypeName);
        $filteredMaps = array();
        foreach($maps as $map){
            if(is_string($map->getTypeOfLevel())){
                $filteredMaps[] = $map;
            }else{
                foreach($map->getTypeOfLevel() as $typeOfLevel){
                    foreach ($gametype->getTypeOfLevel() as $type){
                        if($typeOfLevel === $type){
                            $filteredMaps[] = $map;
                            break;
                        }
                    }
                }
            }

        }
        return $filteredMaps;
    }

    /**
     * Returns the CPU, RAM usage and the time it was up
     *
     * @param $serverName
     * @return array
     */
    public function getServerResources($serverName):array{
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

    /**
     * Returns the server logs
     *
     * @param $serverName
     * @return array
     */
    function getServerLog($serverName): array{
        if($this->checkServerState($serverName) === "inactive"){
            return array("output" => "server offline", "code" => 1);
        }

        $command = Perm . " tmux capture-pane -t srb2_{$serverName} -S - && " . Perm . " tmux save-buffer app/logs/{$serverName}.log";
        exec($command,$output,$returncode);
        $data = file_get_contents("app/logs/{$serverName}.log");
        return array("output" => $data, "code" => $returncode);

    }

    function sendServerMessage($serverName,$message):array{
        if($this->checkServerState($serverName) === "inactive"){
            return array("output" => "server offline", "code" => 1);
        }

        if(empty($message)){
            return array("output" => "Message empty", "code" => 1);
        }

        $this->sendCommand($serverName,"say {$message}");
        return array("output" => "Message sent", "code" => 0);
    }
}