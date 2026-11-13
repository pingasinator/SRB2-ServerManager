<?php

class Character
{
    private string $skinName = "";
    private string $displayName = "";

    public function __construct($params){
        foreach($params as $item => $value){
            $setter = "set".ucfirst($item);

            if(method_exists($this, $setter)){
                $this->$setter($value);
            }
        }
    }

    // Getters

    public function getSkinName(): string{
        return $this->skinName;
    }

    public function getDisplayName(): string{
        return $this->displayName;
    }

    // Setters

    public function setSkinName($skinName): void{
        $this->skinName = $skinName;
    }

    public function setDisplayName($displayName): void{
        if(trim($displayName) == ""){
            $this->displayName = $this->getSkinName();
        }else{
            $this->displayName = $displayName;
        }
    }

    public function toJSON(): string | false{
        return json_encode($this->toArray());
    }

    public function toArray(): array{
        $parameters = array();
        $keys = [
            "skinName",
            "displayName",
        ];
        foreach($keys as $key){
            $parameters[$key] = $this->{"get". ucfirst($key)}();
        }
        return $parameters;
    }
}