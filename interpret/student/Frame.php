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
    
    //create variable in frame
    public function createVariable(Variable $variable):void {
        if(array_key_exists($variable->getName(), $this->frame)){
            throw new Exception(52);
        }
        $this->frame[$variable->getName()] = [$variable->getValue(), $variable->getType()];
    }
    
    //set value of variable
    public function setVariableValue(string $varName, string $value,string $type):void{
        if(!array_key_exists($varName, $this->frame)){
            throw new Exception(54);
        }
        $this->frame[$varName] = [$value, $type];
    }

    //get type of variable
    public function getVariableType(string $varName): string{
    
        if(!array_key_exists($varName, $this->frame)){
            throw new Exception(54);
        }
        return $this->frame[$varName][1];
    }

    //get value of variable
    public function getVariableValue(string $varName):?string{
        if(!array_key_exists($varName, $this->frame)){
            throw new Exception(54);
        }
        return $this->frame[$varName][0];
    }

    //get current frame
    public function getFrame(): Frame{
        return $this->frame;
    }
    
    //print everything in frame, used for debugging
    public function printFrames():void{
        foreach ($this->frame as $key => $value){
            echo $key." - ".$value."\n";
        }
    }
}