<?php

class Character extends SRB2Object{
    private string $skinName = "";
    private string $displayName = "";

    // Getters

    public function getSkinName(): string{
        return $this->skinName;
    }

    public function getDisplayName(): string{
        return $this->displayName;
    }

    // Setters

    public function setSkinName(string $skinName): void{
        $this->skinName = $skinName;
    }

    public function setDisplayName(string $displayName): void{
        if(trim($displayName) == ""){
            $this->displayName = $this->getSkinName();
        }else{
            $this->displayName = $displayName;
        }
    }
}