<?php

class Map {

    private string $id = "";
    private string $levelname = "";
    private int $ACT = 0;
    private array $TypeOfLevel = array();
    private string $NextLevel = "";

    public function __construct($content = array()){
        foreach($content as $item => $value){
            $setter = "set".ucfirst($item);

            if(method_exists($this, $setter)){
                $this->$setter($value);
            }
        }
    }

    public function getID(): string{
        return $this->id;
    }

    public function getLevelname(): string{
        return $this->levelname;
    }

    public function getACT(): int{
        return $this->ACT;
    }

    public function getTypeOfLevel(): array{
        return $this->TypeOfLevel;
    }

    public function getNextLevel(): string{
        return $this->NextLevel;
    }

    public function getVars(): array{
        $reflection = new ReflectionClass($this);
        return $reflection->getProperties(ReflectionProperty::IS_PRIVATE);
    }

    // Setters

    public function setID($id): void{
        $this->id = $id;
    }

    public function setLevelname($levelname): void{
        $this->levelname = $levelname;
    }

    public function setACT($ACT): void{
        $this->ACT = intval($ACT);
    }

    public function setTypeOfLevel($TypeOfLevel): void {
        $this->TypeOfLevel = $TypeOfLevel;
    }

    public function setNextLevel($NextLevel): void{
        $this->NextLevel = $NextLevel;
    }

    public function toJSON(): string | false{
        return json_encode($this->ToArray());
    }

    public function toArray(): array{
        $parameters = array();
        $keys = $this->getVars();
        foreach($keys as $key){
            $parameters[$key->name] = $this->{"get".ucfirst($key->name)}();
        }
        return $parameters;
    }
}