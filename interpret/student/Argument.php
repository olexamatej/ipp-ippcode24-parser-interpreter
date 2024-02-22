<?php

namespace IPP\Student;


class Argument
{
    protected $type;
    protected $value;

    public function __construct($type, $value) {
        $this->type = $type;
        $this->value = $value;
    }

    public function getType() {
        return $this->type;
    }

    public function getValue() {
        return $this->value;
    }

    public function isVar(){
        return $this->type == 'var';
    }


    public static function createArgumentsFromNodeList($nodeList) {
        $arguments = array();

        foreach ($nodeList as $argument) {
            if ($argument->nodeType == XML_TEXT_NODE) {
                continue;
            }

            $type = $argument->getAttribute('type');
            $value = $argument->nodeValue;
            $arguments[] = new Argument($type, $value);
        }

        return $arguments;
    }
}
