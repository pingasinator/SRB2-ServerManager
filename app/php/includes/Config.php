<?php

define('Perm', 'sudo');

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