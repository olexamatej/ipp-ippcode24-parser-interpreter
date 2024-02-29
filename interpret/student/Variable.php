<?php

namespace IPP\Student;

class Variable
{
    protected string $name;
    protected string $type;
    protected ?string $value;

    public function __construct(string $name, string $type = 'null', string $value = null) {
        $this->name = $name;
        $this->type = $type;
        $this->value = $value;
    }
     
    public function getFullName():?string{
        return $this->name;
    }

    public function getType():?string{
        return $this->type;
    }

    public function getValue():?string{
        return $this->value;
    }
    
    public function getFrame():?string{
        $frame = explode("@", $this->name);
        return $frame[0];
    }

    public function getName():?string{
        $frame = explode("@", $this->name);
        return $frame[1];
    }

    public function setValue(string $value):void{
        $this->value = $value;
    }

    
    
}