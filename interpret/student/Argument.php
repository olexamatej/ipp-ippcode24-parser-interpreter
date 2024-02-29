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

        foreach ($nodeList as $argument) {
            if ($argument->nodeType == XML_TEXT_NODE) {
                continue;
            }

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
