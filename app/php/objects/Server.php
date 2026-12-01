<?php

class Server extends SRB2Object {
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

    private array $mods = array();

    private array $commands = array();

    public function __construct($params){
        parent::__construct($params);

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

    public function getMaxPlayers(): int{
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
        return $this->mods;
    }

    public function getCommands(): array{
        return $this->commands;
    }

    // Setters

    public function setName(string $name): void{
        $this->name = str_replace([" "], "_", $name);
    }

    public function setDisplayName(string $displayName): void{
        if($displayName != ""){
            $this->displayName = $displayName;
        }else{
            $this->displayName = $this->name;
        }
    }

    public function setMOTD(string $MOTD): void{
        $this->MOTD = $MOTD;
    }

    public function setMaxPlayers($maxPlayers): void{
        if(intval($maxPlayers) <= 0){
            $this->maxPlayers = 1;
        }else{
            $this->maxPlayers = intval($maxPlayers);
        }
    }

    public function setGameType(string $gametype): void{
        $this->gameType = $gametype;
    }

    public function setMap(string $map): void{
        $this->map = $map;
    }

    public function setTimeLimit($timeLimit): void{
        $this->timeLimit = intval($timeLimit);
    }

    public function setPointLimit($pointLimit): void{
        $this->pointLimit = intval($pointLimit);
    }

    public function setForceCharacter(string $forceCharacter): void{
        $this->forceCharacter = $forceCharacter;
    }

    public function setPort($port): void{
        if($port != "" && intval($port) != 0){
            $this->port = intval($port);
        }else{
            $this->port = 5029;
        }
    }

    public function setPassword(string $password): void{
        $this->password = $password;
    }

    public function setMasterServer(string $masterServer): void{
        $this->masterServer = $masterServer;
    }

    public function setRoom(string $room): void{
        $this->room = $room;
    }

    public function setAllowDownload($allowDownload): void{
        $this->allowDownload = boolval($allowDownload);
    }

    public function setDownloadSize($downloadSize): void{
        $this->downloadSize = intval($downloadSize);
    }

    public function setMods($mods): void{
        $this->mods = $mods;
    }

    public function setCommands($commands): void{
        if(is_string($commands)){
            if($commands != ""){
                $this->commands = json_decode($commands);
            }
        }else{
            $this->commands = $commands;
        }

    }

    public function toArray(): array{
        $parameters = array();

        $keys = $this->getVars();

        foreach($keys as $key){
            $parameters[ucfirst($key->name)] = $this->{"get".ucfirst($key->name)}();
        }

        return $parameters;
    }
}