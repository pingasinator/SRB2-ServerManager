<?php

class Addon {
    private string $name = "";
    private int $size = 0;
    private string $icon = "default.png";
    private string $description = "";
    private array $characters = array();
    private array $maps = array();
    private array $gametypes = array();

    public function __construct($params){
        foreach($params as $item => $value){
            $setter = "set".ucfirst($item);

            if(method_exists($this, $setter)){
                $this->$setter($value);
            }
        }
    }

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

    public function getVars(): array{
        $reflection = new ReflectionClass($this);
        return $reflection->getProperties(ReflectionProperty::IS_PRIVATE);
    }

    // Setters

    public function setCharacters($characters): void{
        if(is_array($characters)){
            foreach($characters as $character){
                $this->characters[] = new Character($character);
            }
        }else{
            $this->characters[] = $characters;
        }
    }

    public function setName($name): void{
        $this->name = $name;
    }

    public function setIcon($icon): void{
        $this->icon = $icon;
    }

    public function setMaps($maps): void{
        if(is_array($maps)){
            foreach($maps as $map){
                $this->maps[] = new Map($map);
            }
        }else{
            $this->maps = $maps;
        }
    }

    public function setGametypes($gametypes): void{
        if(is_array($gametypes)){
            foreach($gametypes as $gametype){
                $this->gametypes[] = new Gametype($gametype);
            }
        }else{
            $this->gametypes = $gametypes;
        }
    }

    public function setSize($size): void{
        $this->size = intval($size);
    }

    public function setDescription($description): void{
        $this->description = $description;
    }

    public function toJSON(): string{
        return json_encode($this->toArray());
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