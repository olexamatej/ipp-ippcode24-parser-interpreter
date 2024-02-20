<?php


namespace IPP\Student;

use IPP\Student\Variable;


class Frame{
    protected $frame = array();

    public function __construct()
    {
        $this->frame = array();
    }

    public function addVariable(Variable $variable){

        $this->frame[$variable->getName()] = $variable->getValue();
    }

    public function getVariable($varName){
        if(!array_key_exists($varName, $this->frame)){
            return null;
        }
        return $this->frame[$varName];
    }

    public function getFrames(){
        return $this->frame;
    }

    public function printFrames(){
        foreach ($this->frame as $key => $value){
            echo $key." - ".$value."\n";
        }
    }
}