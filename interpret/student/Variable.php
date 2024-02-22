<?php

namespace IPP\Student;

class Variable
{
    protected $name;
    protected $type;
    protected $value;

    public function __construct($name, $type = 'null', $value = null) {
        $this->name = $name;
        $this->type = $type;
        $this->value = $value;
    }
     
    public function getFullName() {
        return $this->name;
    }

    public function getType() {
        return $this->type;
    }

    public function getValue() {
        return $this->value;
    }
    
    public function getFrame(){
        $frame = explode("@", $this->name);
        return $frame[0];
    }

    public function getName() {
        $frame = explode("@", $this->name);
        return $frame[1];
    }

    public function setValue($value) {
        $this->value = $value;
    }

    
    
}