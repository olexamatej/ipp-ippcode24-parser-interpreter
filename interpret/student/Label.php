<?php

namespace IPP\Student;

use IPP\Student\Stack;

class Label{

    protected $labels = array();
    protected ?int $jump;
    protected Stack $calls; 
    protected int $actual_position;

    public function __construct()
    {
        $this->labels = array();
        $this->jump = null;
        $this->calls = new Stack();
    }

    public function addLabel($label, $order){
        $this->labels[$label] = $order;
    }

    public function setPosition($position){
        $this->actual_position = $position;
    }

    public function addCall($position){
        $this->calls->push($position);
    }

    public function getCall(){
        return $this->calls->top();
    }
    
    public function removeCall(){
        $this->calls->pop();
    }

    public function getPosition(){
        return $this->actual_position;
    }

    public function setJump($label){
        if(!array_key_exists($label, $this->labels)){
            echo "ERROR, label not found\n";
            exit(52);
        }
        $this->jump = $this->labels[$label];
    }

    public function getJump(){
        return $this->jump;
    }
    public function removeJump(){
        $this->jump = null;
    }

    public function printLabels(){
        foreach ($this->labels as $key => $value){
            echo $key."\n";
        }
    }



}