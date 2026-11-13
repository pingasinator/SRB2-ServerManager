<?php

class Server {
    private string $name = "Server";
    private string $displayName = "";
    private string $MOTD = "";
    private int $maxPlayers = 1;
    private string $gameType = "Co-op";
    private string $map = "1";

    private int $timeLimit = 10;
    private int $pointLimit = 0;
    private string $forceCharacter = "None";

    private int $port = 5029;
    private string $password = "";
    private string $room = "00";
    private string $masterServer = "https://mb.srb2.org/MS/0";
    private bool $allowDownload = false;
    private int $downloadSize = 1;

    private array $Mods = array();

    private array $commands = array();

    public function __construct($params){
        foreach ($params as $name => $value) {
            if (method_exists($this, 'set'.$name)) {

                $this->{"set".$name}($value);
            }
        }

        if($this->getDisplayName() === ""){
            $this->setDisplayName($this->getName());
        }

        return $this;
    }

    public function getName(): string{
        return $this->name;
    }

    public function getDisplayName(): string{
        return $this->displayName;
    }

    public function getMOTD(): string{
        return $this->MOTD;
    }

    public function getMaxPlayers(): string{
        return $this->maxPlayers;
    }

    public function getGameType(): string{
        return $this->gameType;
    }

    public function getMap(): string{
        return $this->map;
    }

    public function getTimeLimit(): int{
        return $this->timeLimit;
    }

    public function getPointLimit(): int{
        return $this->pointLimit;
    }

    public function getForceCharacter(): string{
        return $this->forceCharacter;
    }

    public function getPort(): int{
        return $this->port;
    }

    public function getPassword(): string{
        return $this->password;
    }

    public function getMasterServer(): string{
        return $this->masterServer;
    }

    public function getRoom(): string{
        return $this->room;
    }

    public function getAllowDownload(): bool{
        return $this->allowDownload;
    }

    public function getDownloadsize(): int{
        return $this->downloadSize;
    }

    public function getMods(): array{
        return $this->Mods;
    }

    public function getCommands(): array{
        return $this->commands;
    }

    public function getVars(): array{
        $reflection = new ReflectionClass($this);
        return $reflection->getProperties(ReflectionProperty::IS_PRIVATE);
    }

    public function toJSON(): string | false{
        return json_encode($this->toArray());
    }

    public function toArray(): array{
        $parameters = array();

        $keys = $this->getVars();

        foreach($keys as $key){
            $parameters[ucfirst($key->name)] = $this->{"get".ucfirst($key->name)}();
        }

        return $parameters;
    }

    // Setters

    public function setName($name): void{
        $this->name = str_replace([" "], "_", $name);
    }

    public function setDisplayName($displayName): void{
        if($displayName != ""){
            $this->displayName = $displayName;
        }else{
            $this->displayName = $this->name;
        }
    }

    public function setMOTD($MOTD): void{
        $this->MOTD = $MOTD;
    }

    public function setMaxPlayers($maxPlayers): void{
        if(intval($maxPlayers) <= 0){
            $this->maxPlayers = 1;
        }else{
            $this->maxPlayers = intval($maxPlayers);
        }
    }

    public function setGameType($GameType): void{
        $this->gameType = $GameType;
    }

    public function setMap($Map): void{
        $this->map = $Map;
    }

    public function setTimeLimit($TimeLimit): void{
        $this->timeLimit = intval($TimeLimit);
    }

    public function setPointLimit($PointLimit): void{
        $this->pointLimit = intval($PointLimit);
    }

    public function setForceCharacter($forceCharacter): void{
        $this->forceCharacter = $forceCharacter;
    }

    public function setPort($port): void{
        if($port != "" && intval($port) != 0){
            $this->port = intval($port);
        }else{
            $this->port = 5029;
        }
    }

    public function setPassword($password): void{
        $this->password = $password;
    }

    public function setMasterServer($masterServer): void{
        $this->masterServer = $masterServer;
    }

    public function setRoom($Room): void{
        $this->room = $Room;
    }

    public function setAllowDownload($AllowDownload): void{
        $this->allowDownload = boolval($AllowDownload);
    }

    public function setDownloadSize($Downloadsize): void{
        $this->downloadSize = intval($Downloadsize);
    }

    public function setMods($Mods): void{
        $this->Mods = $Mods;
    }

    public function setCommands($Commands): void{
        if(is_string($Commands)){
            if($Commands != ""){
                $this->commands = json_decode($Commands);
            }
        }else{
            $this->commands = $Commands;
        }

    }

    public function addMod($ModName): void{
        $this->Mods[] = $ModName;
    }
}