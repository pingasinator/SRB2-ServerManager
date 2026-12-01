<?php

class HomeModel extends Model{

    /**
     * imports an addon (only pk3 are supported) and put it in a JSON file
     *
     * @return void
     */
    public function importAddon(): void {
        if(isset($_FILES["addon"]["name"]) && $_FILES["addon"]["name"] != ""){

            $ext  = pathinfo($_FILES['addon']['name'])['extension'];

            if(!empty($_FILES["icon"]['name'])){
                imagepng(imagecreatefromstring(file_get_contents($_FILES['icon']['tmp_name'])), "app/addons/icons/" . basename($_FILES['addon']['name'],$ext) . "png");
            }

            if(!file_exists("app/tmp/" . $_FILES["addon"]["name"])){
                move_uploaded_file($_FILES["addon"]["tmp_name"], "app/tmp/" . $_FILES["addon"]["name"]);
            }

            $this->extractAddon();

            $characters = array();
            $maps = array();
            $gametypes = array();

            $path = "app/tmp/" . basename($_FILES["addon"]["name"],"." . $ext);

            $dirs = $this->loadDirs($path);

            $sockets = array();
            $luas = array();

            if(isset($dirs['soc'])){
                $sockets = scandir($dirs['soc']);

                foreach($sockets as $socket){
                    if($socket == "." || $socket == ".."){
                        continue;
                    }

                    $characters = array_merge($characters,$this->importCharacters($socket));

                    $maps = array_merge($maps,$this->importMaps($socket));
                }
            }

            if(isset($dirs['lua'])){
                $luas = scandir($dirs['lua']);

                foreach($luas as $lua){
                    if($lua == "." || $lua == ".."){
                        continue;
                    }

                    $gametypes = array_merge($gametypes,$this->importGametypes($dirs['lua'] . "/" . $lua));
                }
            }


            $content = array(
                "name" => basename($_FILES["addon"]["name"],"." . $ext),
                "icon" => !empty($_FILES['icon']['name']) ? basename($_FILES['addon']['name'],$ext) . "png" : "default.png",
                "description" => $_POST['description'],
                "Characters" => $characters,
                "size" => number_format($_FILES["addon"]["size"] / 1024 / 1024,2),
                "Maps" => $maps,
                "Gametypes" => $gametypes
            );

            $addon = new Addon($content);

            $file = fopen("app/addons/" . basename($_FILES["addon"]["name"],$ext) . "json", "w");
            fwrite($file, $addon->toJSON());
            fclose($file);

            $command = Perm . " cp -r app/tmp/" . $_FILES["addon"]["name"]. " " . addonsFolder;
            exec($command);

            $command = Perm . " rm -r app/tmp/*";
            exec($command);
        }
    }

    /**
     * Imports all the characters in files located in the "SOC" folder
     *
     * @param string $socket — Name of the socket file
     * @return array<Character> — Returns an array of characters
     */
    public function importCharacters(string $socket): array{
        $path = "app/tmp/" . basename($_FILES["addon"]["name"],".pk3") . "/SOC/" . $socket;
        if(file_exists($path)){
            $file = fopen($path, "r");
            $content =  fread($file,filesize($path));
            fclose($file);

            $file_rows = explode("\n",$content);
            $characters = array();
            $character = array();

            foreach($file_rows as $row){
                $row = strtolower(trim($row));
                if(str_starts_with($row, "Character")){
                    if($character['skinname'] != null){
                        $characters[] = new Character($character);
                        $character = array();
                    }

                }else{
                    $data =  explode(" = ",$row);
                    $character[$data[0]] = $data[1];
                }
            }

            if($character['skinname'] != null){
                $characters[] = new Character($character);
            }
            return $characters;
        }
        return [];
    }

    /**
     * Imports all the maps in the socket file located in the `SOC` folder
     *
     * @param string $socket — Name of the socket file
     * @return array<Map> — Returns an array of Maps or an empty array
     */
    public function importMaps(string $socket): array{
        $path = "app/tmp/" . basename($_FILES["addon"]["name"],".pk3") . "/SOC/" . $socket;

        if(file_exists($path)){
            $file = fopen($path, "r");
            $content =  fread($file,filesize($path));
            fclose($file);
            $file_rows = explode("\n",$content);

            $levels = array();
            $level = array();

            foreach($file_rows as $row){
                $row = strtolower(trim($row));
                if(str_starts_with($row, "level ")){
                    if($level['ID'] != null){
                        $levels[] = new Map($level);
                        $level = array();
                    }

                    $data = explode("level ",$row);
                    $level['ID'] = $data[1];
                }else{
                    if($level['ID'] != null){
                        if(str_contains($row," = ")){
                            $data =  explode(" = ",$row);
                            if($level[$data[0]] == null){
                                if(str_contains($data[1], ",")){
                                    $values = explode(",",$data[1]);
                                    foreach ($values as $value){
                                        $level[$data[0]][] = ucfirst($value);
                                    }
                                }else{
                                    $level[$data[0]] = ucfirst($data[1]);
                                }
                            }
                        }
                    }
                }
            }

            if($level['ID'] != null){
                $levels[] = new Map($level);
            }
            return $levels;
        }

        return [];
    }

    /**
     * Imports all the custom gametypes in the lua files located in the `LUA` folder
     *
     * @param string $lua — Path of the lua file
     * @return array<Gametype> — Returns an array of Gametypes
     */
    public function importGametypes(string $lua): array{
        $path = $lua;

        if(file_exists($path) && filesize($path) != 0){
            $file = fopen($path, "r");
            $content =  fread($file,filesize($path));
            fclose($file);
            $file_rows = explode("\n",$content);

            $gametypes = array();
            $gametype = array();

            if(str_contains($content,"G_AddGametype") || str_contains($content,"setmetatable")){
                foreach ($file_rows as $row){
                    $row = strtolower(trim($row));
                    if(str_starts_with($row, "g_addgametype") || str_starts_with($row, "setmetatable")){
                        if($gametype['name'] != null){
                            $gametypes[] = new Gametype($gametype);
                            $gametype = array();
                        }
                    }else{
                        $data =  explode(" = ",$row);
                        if(str_contains($data[1], "|")){
                            $values = explode("|",$data[1]);
                            foreach ($values as $value){
                                $chars = [",","\"","tol_"];
                                foreach ($chars as $char){
                                    if(str_contains($value, $char)){
                                        $value = str_replace($char,"",$value);
                                    }
                                }

                                $gametype[$data[0]][] = ucfirst($value);
                            }
                        }else{

                            $chars = [",","\"","tol_"];
                            foreach ($chars as $char){
                                if(str_contains($data[1], $char)){
                                    $data[1] = str_replace($char,"",$data[1]);
                                }
                            }

                            $gametype[$data[0]] = ucfirst($data[1]);
                        }
                    }
                }

                if($gametype['$identifier'] != null){
                    $gametypes[] = new Gametype($gametype);
                }
            }

            return $gametypes;
        }

        return [];
    }

    /**
     * Extracts the pk3 file and puts it in the `tmp` folder
     *
     * @return void
     */
    public function extractAddon(): void{

        $archive = new ZipArchive();
        $archive->open("app/tmp/" . $_FILES["addon"]["name"]);
        mkdir("app/tmp/" . basename($_FILES["addon"]["name"],".pk3"));
        $archive->extractTo("app/tmp/" . basename($_FILES["addon"]["name"],".pk3"));

    }

    /**
     * Gets all the Addons in the addons folder
     *
     * @return array<Addon> — Returns an array of Addons
     */
    public function listAddons(): array{
        $dir = "app/addons/";
        $files = scandir($dir);
        $addons = array();
        foreach($files as $file){
            if(!is_dir($dir . $file) && pathinfo($dir . $file)['extension'] === "json"){
                $f = fopen($dir . $file, "r");
                $content = fread($f,filesize($dir . $file));
                fclose($f);
                $addon =  new Addon(json_decode($content,true));
                $addons[] = $addon;
            }
        }
        return $addons;
    }

    /**
     * Checks if the addon is used in a server. if not, it's deleted
     *
     * @param string $addonName — Name of the addon to delete
     * @return array<string> | array — Returns an array of strings with the name of the servers that uses the addon or an array with a message as output and a code (0 = success, 1 = failed)
     */
    public function deleteAddon(string $addonName): array{

        $serverDir = "app/servers/";
        $serverfiles = scandir($serverDir);

        $list_servers = array();

        foreach($serverfiles as $serverfile){
            if($serverfile != "." && $serverfile != ".." && $serverfile != ".gitignore"){
                if(!is_dir($serverDir . $serverfile)){
                    $server = new Server(json_decode(file_get_contents($serverDir . $serverfile),true));
                    if(in_array($addonName,$server->getMods())){

                        $list_servers[] = $server->getName();
                    }
                }
            }
        }

        if(count($list_servers) > 0){
            return array("list_servers" => $list_servers);
        }

        unlink("app/addons/{$addonName}.json");
        if(file_exists("app/addons/icons/{$addonName}.png")){
            unlink("app/addons/icons/{$addonName}.png");
        }
        exec(Perm . " rm " . addonsFolder . $addonName . ".pk3");

        return array("output" => "addon deleted successfully", "code" => 0);
    }

    /**
     * Update the data of the Addon's JSON file (description and icon)
     *
     * @param string $addonName — Name of the addon to update
     * @return void
     */
    public function updateAddon(string $addonName): void{
        $addon = new Addon(json_decode(file_get_contents("app/addons/{$addonName}.json"),true));

        if(!empty($_FILES['icon']['name'])){
            imagepng(imagecreatefromstring(file_get_contents($_FILES['icon']['tmp_name'])), "app/addons/icons/{$addonName}.png");
            $addon->setIcon("{$addonName}.png");
        }

        $addon->setDescription($_POST["description"]);
        file_put_contents("app/addons/{$addonName}.json",$addon->toJSON() );
    }


    /**
     * Gets the addons directories
     *
     * @param string $path — Path of the extracted addon
     * @return array — Returns an associative array of strings with the paths
     */
    public function loadDirs(string $path): array{
        $folders = scandir($path);
        $dirs = array();
        foreach($folders as $folder){
            if($folder != "." && $folder != ".." && is_dir($path . "/" . $folder)){
                $dirs[strtolower($folder)] = $path . "/" . $folder;
            }
        }
        return $dirs;
    }
}