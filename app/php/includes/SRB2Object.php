<?php

abstract class SRB2Object{


    /**
     * @param array $params
     */
    public function __construct(array $params){
        foreach($params as $item => $value){
            $setter = "set".ucfirst($item);

            if(method_exists($this, $setter)){
                $this->$setter($value);
            }
        }
    }

    /**
     * Gets all the Object's variables
     *
     * @return array<ReflectionProperty> — Returns an array of all private variables properties
     */
    public function getVars(): array{
        $reflection = new ReflectionClass($this);
        return $reflection->getProperties(ReflectionProperty::IS_PRIVATE);
    }

    /**
     * Converts the server to an array
     *
     * @return array — Returns an associative array with all the object's variables
     */
    public function toArray(): array{
        $parameters = array();

        $keys = $this->getVars();

        foreach($keys as $key){
            $parameters[$key->name] = $this->{"get".ucfirst($key->name)}();
        }

        return $parameters;
    }

    /**
     * Converts the object to a string with a JSON format or false if failed
     *
     * @return string|false
     */
    public function toJSON(): string | false{
        return json_encode($this->toArray(),true);
    }
}