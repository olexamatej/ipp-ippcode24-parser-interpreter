<?php

namespace IPP\Student;


class Argument
{
    protected string $type;
    protected string $value;

    public function __construct(string $type, string $value) {
        $this->type = $type;
        $this->value = $value;
    }

    public function getType(): string{
        return $this->type;
    }

    public function getValue(): string{
        return $this->value;
    }

    public function isVar(): bool{
        return $this->type == 'var';
    }


    public static function createArgumentsFromNodeList(mixed $nodeList): mixed{
        $arguments = array();

        $counter = 1;
        $orderCheck = strval("arg".$counter);        
        
        //sort arguments by their order, check if the order is correct

        $nodeList = iterator_to_array($nodeList);
        usort($nodeList, function($a, $b) {
            return intval(substr($a->nodeName, 3)) - intval(substr($b->nodeName, 3));
        });        

        foreach ($nodeList as $argument) {
            if ($argument->nodeType == XML_TEXT_NODE) {
                continue;
            }
            
            if($argument->nodeName != $orderCheck){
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
