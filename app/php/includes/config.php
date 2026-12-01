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
function loadAll(): void{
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
 * Return all the default
 *
 * @return array
 */


/**
 * Returns all the default gametypes
 *
 * @return array
 */


/**
 * Returns all the default characters
 *
 * @return array
 */
