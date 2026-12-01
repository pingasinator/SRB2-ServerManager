<?php

class HomeModel extends Model{

    /**
     * Imports an addon (only pk3 are supported) and puts it in the database
     *
     * @return void
     */
    public function importAddon():void {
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

            // Adding the addon in the Database
            $sql = "INSERT INTO addon (name,size,icon,description) VALUES (?,?,?,?)";
            $this->executeQuery($sql, [$addon->getName(), intval($addon->getSize()), $addon->getIcon(), $addon->getDescription()]);

            //Get the addon's ID
            $sql = "SELECT id FROM addon WHERE name = ?";
            $res = $this->executeQuery($sql, [$addon->getName()]);
            $addon_id = intval($res->fetch(PDO::FETCH_ASSOC)["id"]);

            // Adding the characters
            foreach($addon->getCharacters() as $character){
                $sql = "INSERT INTO `character` (skinName,displayName,addon_id) VALUES (?,?,?)";
                $this->executeQuery($sql,[$character->getSkinName(), $character->getDisplayName(),$addon_id]);
            }

            // Adding the maps
            foreach($addon->getMaps() as $map){
                $sql = "INSERT INTO `map` (id,levelName,ACT,NextLevel,addon_id) VALUES (?,?,?,?,?)";
                $this->executeQuery($sql,[$map->getID(),$map->getLevelName(),$map->getACT(), $map->getNextLevel(), $addon_id]);
                $sql = "SELECT db_id FROM map WHERE db_id = LAST_INSERT_ID()";
                $res = $this->executeQuery($sql);
                $map_db_id = intval($res->fetch(PDO::FETCH_ASSOC)["db_id"]);
                foreach($map->getTypeOfLevel() as $typeoflevel){
                    $sql = "INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES (?,?)";
                    $this->executeQuery($sql,[$typeoflevel,$map_db_id]);
                }
            }

            // Adding The gametypes

            foreach ($addon->getGametypes() as $gametype){
                $sql = "INSERT INTO `gametype` (name,identifier,addon_id) VALUES (?,?,?)";
                $this->executeQuery($sql,[$gametype->getName(),$gametype->getIdentifier(),$addon_id]);

                $sql = "SELECT id FROM gametype WHERE id = LAST_INSERT_ID()";
                $res = $this->executeQuery($sql);
                $gametype_id = intval($res->fetch(PDO::FETCH_ASSOC)["id"]);

                foreach ($gametype->getTypeOfLevel() as $typeoflevel){
                    $sql = "INSERT INTO typeoflevel (typeoflevel,gametype_id) VALUES (?, ?)";
                    $res = $this->executeQuery($sql,[$typeoflevel,$gametype_id]);
                }
            }

            // Moving the pk3 into the addons folder
            $command = Perm . " cp -r app/tmp/" . $_FILES["addon"]["name"]. " " . addonsFolder;
            exec($command);

            // Cleaning the tmp folder
            $command = Perm . " rm -r app/tmp/*";
            exec($command);
        }
    }

    /**
     * Imports all the characters in files located in the "SOC" folder
     *
     * @param $socket
     * @return array
     */
    public function importCharacters($socket): array{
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
                        $characters = new Character($character);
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
     * Imports all the maps in the files located in the "SOC" folder
     *
     * @param $socket
     * @return array
     */
    public function importMaps($socket): array{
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
                    if($level['ID']  != null){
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
     * Lists all the Addons in the database
     *
     * @return array
     */
    public function listAddons(): array{

        $addons = array();
        $sql = "SELECT addon.name from addon";
        $res = $this->executeQuery($sql);
        if($res->rowCount() > 0){
            while($row = $res->fetch(PDO::FETCH_ASSOC)){
                $addons[] = $this->getAddon($row['name']);
            }
        }

        return $addons;
    }

    /**
     * Extracts the pk3 file in the tmp folder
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
     * Checks if the addon is used in a server. if not, it's deleted
     *
     * @param $addonName
     * @return array[]|string[]
     */
    public function deleteAddon($addonName):array{

        $sql = "SELECT server.name FROM server RIGHT JOIN server_load_addon ON server_load_addon.server_id = server.id RIGHT JOIN addon ON server_load_addon.addon_id = addon.id WHERE addon.name = ? AND server.name IS NOT NULL";
        $res = $this->executeQuery($sql,[$addonName]);

        if($res->rowCount() > 0){
            $list_servers = array();

            while($row = $res->fetch(PDO::FETCH_ASSOC)){
                $list_servers[] = $row['name'];
            }

            return array("list_servers" => $list_servers);
        }

        $sql = "DELETE FROM addon WHERE name = ?";
        $this->executeQuery($sql,[$addonName]);
        return array("output" => "addon deleted successfully", "code" => 0);
      }

    /**
     * Update the datas of the Addon in the database (description and icon)
     *
     * @param $addonName
     * @return void
     */
    public function updateAddon($addonName):void{

        $icon = "default.png";

        if(isset($_FILES['icon']['name']) && !empty($_FILES['icon']['name'])){
            imagepng(imagecreatefromstring(file_get_contents($_FILES['icon']['tmp_name'])), "app/addons/icons/{$addonName}.png");
            $icon = "{$addonName}.png";
        }

        $sql = "UPDATE addon SET description = ?, icon = ? WHERE name = ?";
        $this->executeQuery($sql,[$_POST["description"],$icon,$addonName]);

    }

    public function loadDirs($path):array{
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