<?php

class Addon extends SRB2Object {
    private string $name = "";
    private int $size = 0;
    private string $icon = "default.png";
    private string $description = "";
    private array $characters = array();
    private array $maps = array();
    private array $gametypes = array();

    public function getName(): string{
        return $this->name;
    }

    public function getSize(): int{
        return $this->size;
    }

    public function getIcon(): string{
        return $this->icon;
    }

    public function getDescription(): string{
        return $this->description;
    }

    public function getCharacters(): array{
        return $this->characters;
    }

    public function getMaps(): array{
        return $this->maps;
    }

    public function getGametypes(): array{
        return $this->gametypes;
    }

    // Setters

    public function setCharacters($characters): void{
        if(is_array($characters[0])){
            foreach($characters as $character){
                $this->characters[] = new Character($character);
            }
        }else{
            $this->maps = $characters;
        }
    }

    public function setName(string $name): void{
        $this->name = $name;
    }

    public function setIcon(string $icon): void{
        $this->icon = $icon;
    }

    public function setMaps($maps): void{
        if(is_array($maps[0])){
            foreach($maps as $map){
                $this->maps[] = new Map($map);
            }
        }else{
            $this->maps = $maps;
        }
    }

    public function setGametypes($gametypes): void{
        if(is_array($gametypes[0])){
            foreach($gametypes as $gametype){
                $this->gametypes[] = new Gametype($gametype);
            }
        }else {
            $this->gametypes = $gametypes;
        }
    }

    public function setSize($size): void{
        $this->size = intval($size);
    }

    public function setDescription(string $description): void{
        $this->description = $description;
    }

    public function toArray(): array{

        $parameters = array();

        $keys = $this->getVars();

        foreach($keys as $key){
            $parameters[$key->name] = $this->{"get".ucfirst($key->name)}();
        }

        for($i = 0; $i < count($parameters["maps"]); $i++){
            $parameters["maps"][$i] = $parameters["maps"][$i]->toArray();
        }

        for($i = 0; $i < count($parameters["characters"]); $i++){
            $parameters["characters"][$i] = $parameters["characters"][$i]->toArray();
        }

        for($i = 0; $i < count($parameters["gametypes"]); $i++){
            $parameters["gametypes"][$i] = $parameters["gametypes"][$i]->toArray();
        }

        return $parameters;
    }
}