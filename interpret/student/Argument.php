<?php

namespace IPP\Student;
use IPP\Student\Exception\Exception;


class Argument
{
    protected string $type;
    protected string $value;

    public function __construct(string $type, string $value) {
        $this->type = $type;
        $this->value = $value;
    }

    //getters
    public function getType(): string{
        return $this->type;
    }

    public function getValue(): string{
        return $this->value;
    }
    //if argument is of type var
    public function isVar(): bool{
        return $this->type == 'var';
    }

    public static function createArgumentsFromNodeList(mixed $nodeList): mixed{
        $arguments = array();
        $counter = 1;
        $orderCheck = strval("arg".$counter);        
        
        //sort arguments by their order
        $nodeList = iterator_to_array($nodeList);
        usort($nodeList, function($a, $b) {
            return intval(substr($a->nodeName, 3)) - intval(substr($b->nodeName, 3));
        });        
        //create arguments from xml
        foreach ($nodeList as $argument) {
            if ($argument->nodeType == XML_TEXT_NODE) {
                continue;
            }
            
            if($argument->nodeName != $orderCheck){
                throw new Exception(32);
            }
            $counter++;
            $orderCheck = strval("arg".$counter);        


            $type = $argument->getAttribute('type');
            //get value of argument
            $value = trim($argument->nodeValue);
            //validity of string
            if($type == "string"){
                if (strpos($value, ' ') !== false) {
                    throw new Exception(58);
                }
                if (strpos($value, '\\') !== false) {
                    if (!preg_match('/\\\\\d{3}/', $value)) {
                        throw new Exception(58);
                    }
                }
                
                if (strpos($value, '#') !== false) {
                    throw new Exception(58);
                }
                if($value == null){
                    $value = '';
                }
            }
            // add argument to array
            $arguments[] = new Argument($type, $value);


        }

        return $arguments;
    }
}
