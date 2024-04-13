<?php

namespace IPP\Student;

use IPP\Student\Stack;
use IPP\Student\Exception\Exception;

class Label{

    protected mixed $labels = [];
    protected ?int $jump;
    protected Stack $calls; 
    protected int $actual_position;

    public function __construct()
    {
        $this->labels = array();
        $this->jump = null;
        $this->calls = new Stack();
    }
    //add label with its instruction order to array
    public function addLabel(string $label, int $order):void{
        if(array_key_exists($label, $this->labels)){
            throw new Exception(52);

        }
        $this->labels[$label] = $order;
    }

    public function setPosition(int $position):void{
        $this->actual_position = $position;
    }

    public function addCall(int $position):void{

        $this->calls->push($position);
    }

    public function getCall():mixed{
        return $this->calls->top();
    }
    
    public function removeCall():void{
        $this->calls->pop();
    }

    public function getPosition():int{
        return $this->actual_position;
    }

    public function setJump(mixed $label):void{
        //if label is integer, jump is set to that integer
        if(is_int($label)){
            $this->jump = $label;
            return;
        }
        if(!array_key_exists($label, $this->labels)){
            throw new Exception(52);

        }
        $this->jump = $this->labels[$label];
    }

    public function getJump():?int{
        return $this->jump;
    }
    public function removeJump():void{
        $this->jump = null;
    }

    public function printLabels():void{
        foreach ($this->labels as $key => $value){
            echo $key."\n";
        }
    }



}