<?php

namespace IPP\Student;

class Label{

    protected $labels = array();
    protected ?int $jump;

    public function __construct()
    {
        $this->labels = array();
        $this->jump = null;
    }

    public function addLabel($label, $order){
        $this->labels[$label] = $order;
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

    public function printLabels(){
        foreach ($this->labels as $key => $value){
            echo $key."\n";
        }
    }



}