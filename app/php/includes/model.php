<?php

abstract class Model{

    private $cnx;

    private function init_DB(): PDO{

        if($this->cnx == null){
            $this->cnx = new PDO('mysql:host='.DBHOST.';dbname='.DBNAME, DBUSER, DBPASS);
        }

        return $this->cnx;
    }

    public function executeQuery(string $query,$params = null){

        if($params == null){
            $res = $this->init_DB()->query($query);
        }else{
            $res = $this->init_DB()->prepare($query);
            $res->execute($params);
        }

        return $res;
    }

    /**
     * Get all the default maps in the database
     *
     * @return array<Map> — Returns an array of Maps
     */
    public function loadDefaultMaps(): array{

        $Model = new HomeModel();
        $sql = "SELECT * FROM map WHERE map.addon_id IS NULL ORDER BY map.db_id ASC";

        $res = $Model->executeQuery($sql);
        $maps = array();

        while($row  = $res->fetch(PDO::FETCH_ASSOC)){
            $map = new Map($row);
            $sql = "SELECT typeoflevel FROM typeoflevel WHERE map_db_id = ? ";
            $res_typeoflevel = $Model->executeQuery($sql,[$row['db_id']]);
            $typeoflevel = array();
            while($row_typeoflevel = $res_typeoflevel->fetch(PDO::FETCH_ASSOC)){
                $typeoflevel[] = $row_typeoflevel['typeoflevel'];
            }
            $map->setTypeOfLevel($typeoflevel);
            $maps[] = $map;
        }

        return $maps;
    }

    /**
     * Get all the default gametypes in the database
     *
     * @return array<Gametype> — Returns an array of Gametypes
     */
    public function loadDefaultGametypes(): array{
        $Model = new HomeModel();
        $gametypes = array();

        $sql = "SELECT * FROM gametype WHERE addon_id IS NULL";

        $res = $Model->executeQuery($sql);
        while ($row = $res->fetch(PDO::FETCH_ASSOC)){
            $gametype = new Gametype($row);

            $sql = "SELECT typeoflevel FROM typeoflevel WHERE gametype_id = ? ";
            $res_typeoflevel = $Model->executeQuery($sql,[$row['id']]);
            $typeoflevel = array();
            while($row_typeoflevel = $res_typeoflevel->fetch(PDO::FETCH_ASSOC)){
                $typeoflevel[] = $row_typeoflevel['typeoflevel'];
            }
            $gametype->setTypeOfLevel($typeoflevel);
            $gametypes[] = $gametype;


        }

        return $gametypes;
    }

    /**
     * Get all the default characters
     *
     * @return array<Character> — Returns an array of Characters
     */
    public function loadDefaultCharacters(): array{
        $charactersNames = array(
            "None",
            "Sonic",
            "Tails",
            "knuckles",
            "Amy",
            "Fang",
            "MetalSonic"
        );

        $characters = array();

        foreach($charactersNames as $char){
            $characters[] = new Character(["skinName" => $char,"displayName" => $char]);
        }

        return $characters;
    }

    /**
     * Returns an Addon in the database (returns an array if not found)
     *
     * @param $modName
     * @return array|Addon
     */
    public function getAddon($modName):array | Addon{

        $sql = "SELECT * FROM addon WHERE name = ?";
        $res = $this->executeQuery($sql, [$modName]);
        if($res->rowCount() > 0){
            $addon = new Addon($res->fetch(PDO::FETCH_ASSOC));
            $maps = array();
            $characters = array();
            $gametypes = array();

            // Adding the maps
            $sql = "SELECT `map`.* FROM `map` RIGHT JOIN `addon` ON `map`.addon_id = `addon`.id WHERE `addon`.name = ? AND `map`.id IS NOT NULL";
            $res_map = $this->executeQuery($sql,[$addon->getName()]);

            if($res_map->rowCount() > 0){
                while($row = $res_map->fetch(PDO::FETCH_ASSOC)){
                    $maps[] = new Map($row);
                }
            }

            // Adding the characters
            $sql = "SELECT `character`.* FROM `character` RIGHT JOIN `addon` ON `character`.addon_id = `addon`.id WHERE `addon`.name = ? AND `character`.id IS NOT NULL";
            $res_char = $this->executeQuery($sql,[$addon->getName()]);
            if($res_char->rowCount() > 0){
                while($row = $res_char->fetch(PDO::FETCH_ASSOC)){
                    $characters[] = new Character($row);
                }
            }

            // Adding the gametypes
            $sql = "SELECT `gametype`.* FROM `gametype` RIGHT JOIN `addon` ON `gametype`.addon_id = `addon`.id WHERE `addon`.name = ? AND `gametype`.id IS NOT NULL";
            $res_gametype = $this->executeQuery($sql,[$addon->getName()]);
            if($res_gametype->rowCount() > 0){
                while($row = $res_gametype->fetch(PDO::FETCH_ASSOC)){
                    $gametype = new Gametype($row);

                    $gametypes[] = $gametype;
                }
            }

            $addon->setMaps($maps);
            $addon->setCharacters($characters);
            $addon->setGametypes($gametypes);


            return $addon;
        }

        return array("output" => "addon not found","code" => 1);
    }

};