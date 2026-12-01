<?php

class APIController{

    public Model $model;
    function __construct(){
        $this->model = new ServerModel();
    }

    function checkAction(): void
    {
        if(isset($_POST['action'])){
            switch($_POST['action']){

                // Server Lifecycle

                case 'create_server':
                    echo json_encode($this->model->createServer($_POST));
                    break;

                case "start_server":
                    echo json_encode($this->model->startServer($_POST['Name']));
                    break;

                case "restart_server":
                    echo json_encode($this->model->restartServer($_POST['Name']));
                    break;

                case "kill_server":
                    echo json_encode( $this->model->killServer($_POST['Name']));
                    break;

                case "delete_server":
                    echo json_encode($this->model->deleteServer($_POST['Name']));
                    break;

                case "get_server_state":
                    echo json_encode($this->model->checkServerState($_POST['Name']));
                    break;

                case "add_server_addon":
                    echo json_encode($this->model->addAddon($_POST['Name'], $_POST['addon']));
                    break;

                case "remove_server_addon":
                    echo json_encode($this->model->removeServerAddon($_POST['Name'], $_POST['addon']));
                    break;

                // In game modifiers

                case "set_map":
                    echo json_encode($this->model->changeMap($_POST['Name'],$_POST['Map'],$_POST['GameType']));
                    break;

                case "set_time_and_point_limit":
                    echo json_encode($this->model->setServerTimeAndPointLimit($_POST['Name'],$_POST['Time'],$_POST['Point']),true);
                    break;

                case "force_server_character":
                    echo json_encode($this->model->forceCharacter($_POST['Name'],$_POST['Character']));
                    break;

                // Console, Logs and Monitoring

                case "send_command":
                    echo json_encode($this->model->sendCommand($_POST['Name'],$_POST['Command']));
                    break;

                case 'get_server_logs':
                    echo json_encode($this->model->getServerLog($_POST['Name']));
                    break;

                case "get_server_resources":
                    echo json_encode($this->model->getServerResources($_POST['Name']),true);
                    break;

                case "send_server_message":
                    echo json_encode($this->model->sendServerMessage($_POST['Name'],$_POST['Message']));
                    break;

                // Players and Bans

                case "get_server_players":
                    echo json_encode($this->model->getServerPlayers($_POST['Name']),true);
                    break;

                case "kick_server_player":
                    echo json_encode($this->model->kickServerPlayer($_POST['Name'],$_POST['Node']));
                    break;

                case "ban_server_player":
                    echo json_encode($this->model->banServerPlayer($_POST['Name'],$_POST['Node']));
                    break;

                case "get_server_bans":
                    echo json_encode($this->model->getServerBanList($_POST['Name']),true);
                    break;

                case "unban_server_ip":
                    echo json_encode($this->model->unbanServerIP($_POST['Name'],$_POST['ip']),true);
                    break;

                case "server_clear_bans":
                    echo json_encode($this->model->clearServerBans($_POST['Name']),true);
                    break;

                // Addons

                case "get_addon":
                    echo json_encode($this->model->getAddon($_POST['Name'])->ToArray());
                    break;

                case "delete_addon":
                    $this->model = new HomeModel();
                    echo json_encode($this->model->deleteAddon($_POST['Name']));
                    break;

                // Others

                case "list_servers":
                    $servers = $this->model->listServers();

                    for($i = 0; $i < count($servers); $i++){
                        $servers[$i]["server"] = $servers[$i]["server"]->toArray();
                    }

                    echo json_encode($servers);
                    break;

                case "list_maps":
                    $maps = $this->model->loadDefaultMaps();

                    for($i = 0; $i < count($maps); $i++){
                        $maps[$i] = $maps[$i]->toArray();
                    }

                    echo json_encode($maps);
                    break;

                case 'list_server_maps':
                    $maps = $this->model->listServerMaps($_POST['Name']);

                    for($i = 0; $i < count($maps); $i++){
                        $maps[$i] = $maps[$i]->toArray();
                    }

                    echo json_encode($maps);
                    break;

                case 'list_server_addons':
                    $addons = $this->model->listServerAddons($_POST['Name']);
                    for($i=0;$i<count($addons);$i++){
                        $addons[$i] = $addons[$i]->ToArray();
                    }

                    echo json_encode($addons,true);
                    break;

                case "list_addons":
                    $this->model = new HomeModel();

                    $addons = $this->model->listAddons();
                    for($i=0;$i<count($addons);$i++){
                        $addons[$i] = $addons[$i]->ToArray();
                    }

                    echo json_encode($addons,true);
                    break;

                case "list_server_characters":
                    $Characters = $this->model->listServerCharacters($_POST['Name']);

                    for($i = 0; $i < count($Characters); $i++){
                        $Characters[$i] = $Characters[$i]->ToArray();
                    }

                    echo json_encode($Characters);
                    break;

                case "list_server_gametypes":
                    $gametypes = $this->model->listServerGametypes($_POST['Name']);

                    for($i = 0; $i < count($gametypes); $i++){
                        $gametypes[$i] = $gametypes[$i]->ToArray();
                    }

                    echo json_encode($gametypes);
                    break;

                case "get_server_config":
                    $server = $this->model->getServer($_POST['Name']);

                    if(is_array($server)){
                        echo json_encode($server,true);
                    }

                    echo $server->toJSON();
                    break;

                case 'get_server_gametype':
                    echo json_encode($this->model->getServerGametype($_POST['Name'],$_POST['GameType']));
                    break;

                case 'get_server_maps_with_gametype':
                    $maps = $this->model->getServerMapsWithGametype($_POST['Name'],$_POST['TypeOfLevel']);

                    for($i = 0; $i < count($maps); $i++){
                        $maps[$i] = $maps[$i]->toArray();
                    }

                    echo json_encode($maps);
                    break;
            }
        }
    }
}






