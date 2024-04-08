<?php


namespace IPP\Student;

use IPP\Student\Variable;
use IPP\Student\Exception\Exception;

class Frame{
    protected mixed $frame;

    public function __construct()
    {
        $this->frame = array();
    }

    public function createVariable(Variable $variable):void {
        if(array_key_exists($variable->getName(), $this->frame)){
            throw new Exception(52);
        }
        $this->frame[$variable->getName()] = [$variable->getValue(), $variable->getType()];
    }

    public function setVariableValue(string $varName, string $value,string $type):void{
        if(!array_key_exists($varName, $this->frame)){
            throw new Exception(54);
        }
        $this->frame[$varName] = [$value, $type];
    }

    public function getVariableType(string $varName): string{
    
        if(!array_key_exists($varName, $this->frame)){
            throw new Exception(54);

        }
        return $this->frame[$varName][1];
    }

    public function getVariableValue(string $varName):?string{
        if(!array_key_exists($varName, $this->frame)){
            throw new Exception(54);

        }
        return $this->frame[$varName][0];
    }

    public function getFrame(): Frame{
        return $this->frame;
    }
    

    public function printFrames():void{
        foreach ($this->frame as $key => $value){
            echo $key." - ".$value."\n";
        }
    }
}