<?php


namespace IPP\Student;

use IPP\Student\Variable;


class Frame{
    protected $frame = array();

    public function __construct()
    {
        $this->frame = array();
    }

    public function createVariable(Variable $variable){
        $this->frame[$variable->getName()] = null;

    }

    public function setVariableValue($varName, $value){
        if(!array_key_exists($varName, $this->frame)){
            echo "ERROR, variable not found\n";
            exit(54);
        }
        $this->frame[$varName] = $value;
    }

    public function getVariableValue($varName){
        echo "varName: ".$varName."\n";
        print_r($this->frame);
        if(!array_key_exists($varName, $this->frame)){

            echo "ERROR, variable not found\n";
            exit(54);
        }
        return $this->frame[$varName];
    }

    public function getFrame(){
        return $this->frame;
    }


    public function printFrames(){
        foreach ($this->frame as $key => $value){
            echo $key." - ".$value."\n";
        }
    }
}