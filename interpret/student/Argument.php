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

        $counter = 1;
        $orderCheck = strval("arg".$counter);        

        foreach ($nodeList as $argument) {
            if ($argument->nodeType == XML_TEXT_NODE) {
                continue;
            }
            
            if($argument->nodeName != $orderCheck){
                echo $argument->nodeName . " " . $orderCheck . "\n";
                echo "Invalid order of arguments.\n";
                exit(32);
            }
            $counter++;
            $orderCheck = strval("arg".$counter);        


            $type = $argument->getAttribute('type');
            $value = trim($argument->nodeValue);
            
            if($type == "string"){
                
                if (strpos($value, ' ') !== false) {
                    echo "The string contains whitespace.\n";
                    exit(58);
                }
                if (strpos($value, '\\') !== false) {
                    if (!preg_match('/\\\\\d{3}/', $value)) {
                        echo "Illegal character.\n";
                        exit(58);
                    }
                }
                
                if (strpos($value, '#') !== false) {
                    echo "The string contains octothorpe (hash) character."."\n";
                    exit(58);
                }
                if($value == null){
                    $value = '';
                }
            }

            $arguments[] = new Argument($type, $value);


        }

        return $arguments;
    }
}
