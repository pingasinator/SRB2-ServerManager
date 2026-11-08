<?php

define('DBHOST', 'localhost');
define('DBNAME', 'srb2manager');
define('DBUSER', 'root');
define('DBPASS', '');

define('Perm', '');
define('addonsFolder',"./app/srb2/.srb2/addons/");

/**
 * Autoloader
 *
 * @return void
 */
function loadAll():void{
    $path = "app/php/";

    $folders = scandir($path);
    foreach($folders as $folder){
        if($folder != "." && $folder != ".." && $folder != "api"){
            $files = scandir($path.$folder);
            foreach($files as $file){
                if($file != "." && $file != ".."){
                    require_once($path.$folder."/".$file);
                }
            }
        }
    }
}

/**
 * Return all the default maps in the database
 *
 * @return array
 */
function loadDefaultMaps():array{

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
 * Returns all the default gametypes in the database
 *
 * @return array
 */
function loadDefaultGametypes():array{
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
    /*

    if(file_exists("app/datas/gametypes.txt"))
    {
        $content =  file_get_contents("app/datas/gametypes.txt");

        foreach(explode("\n",$content) as $row){
            if($row != ""){
                $data = explode(" = ",strtolower($row));
                if(str_contains($data[0],"name")){
                    if(count($gametype) > 0 && $gametype['name'] != null){
                        $gametypes[] = new Gametype($gametype);
                    }
                    $gametype = array();
                    $data[1] = ucfirst($data[1]);

                }else if (str_contains($data[0],"typeoflevel"))
                {
                    $data[1] = array(ucfirst($data[1]));
                }

                $gametype[$data[0]] = $data[1];
            }
        }

        if($gametype['name'] != null){

            $gametypes[] = new Gametype($gametype);
        }
    }

    */

}

/**
 * Returns all the default characters
 *
 * @return array
 */
function loadDefaultCharacters():array{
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