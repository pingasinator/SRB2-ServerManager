<?php

class Map extends SRB2Object{

    private string $id = "";
    private string $levelname = "";
    private int $ACT = 0;
    private array $TypeOfLevel = array();
    private string $nextLevel = "";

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
        return $this->nextLevel;
    }

    // Setters

    public function setID(string $id): void{
        $this->id = $id;
    }

    public function setLevelname(string $levelname): void{
        $this->levelname = $levelname;
    }

    public function setACT($ACT): void{
        $this->ACT = intval($ACT);
    }

    public function setTypeOfLevel($TypeOfLevel): void {
        $this->TypeOfLevel = $TypeOfLevel;
    }

    public function setNextLevel(string $nextLevel = null): void{
        if($nextLevel != null){
            $this->nextLevel = $nextLevel;
        }else{
            $this->nextLevel = "";
        }
    }
}