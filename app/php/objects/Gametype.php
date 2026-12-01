<?php

class Gametype extends SRB2Object {
    private string $name = "";
    private string $identifier = "";
    private array $typeOfLevel = array();

    // Getters

    public function getName(): string{
        return $this->name;
    }

    public function getIdentifier(): string{
        return $this->identifier;
    }

    public function getTypeOfLevel(): array{
        return $this->typeOfLevel;
    }

    // Setters

    public function setName(string $name): void{
        $this->name = $name;
    }

    public function setIdentifier(string $identifier): void{
        $this->identifier = $identifier;
    }

    public function setTypeOfLevel(array $typeOfLevel): void{
        $this->typeOfLevel = $typeOfLevel;
    }

    public function toArray(): array{
        $parameters = array();
        $keys = [
            "name",
            "identifier",
            "TypeOfLevel"
        ];
        foreach($keys as $key){
            $parameters[$key] = $this->{"get".ucfirst($key)}();
        }
        return $parameters;
    }

}