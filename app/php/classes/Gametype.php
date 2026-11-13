<?php

class Gametype {
    private string $name = "";
    private string $identifier = "";
    private array $typeOfLevel = array();

    public function __construct($params){
        foreach($params as $item => $value){
            $setter = "set".ucfirst($item);

            if(method_exists($this, $setter)){
                $this->$setter($value);
            }
        }
    }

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

    public function getVars(): array{
        $reflection = new ReflectionClass($this);
        return $reflection->getProperties(ReflectionProperty::IS_PRIVATE);
    }

    // Setters

    public function setName($name): void{
        $this->name = $name;
    }

    public function setIdentifier($identifier): void{
        $this->identifier = $identifier;
    }

    public function setTypeOfLevel($typeOfLevel): void{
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
            $parameters[$key] = $this->{"get".$key}();
        }
        return $parameters;
    }

    public function toJSON(): string | false{
        return json_encode($this->toArray());
    }
}