<?php

namespace IPP\Student;
use IPP\student\Instruction;

class Defvar{
    public function execute() {
        echo "defvar\n";
    }
}

class Add{
    public function execute() {
        echo "add\n";
    }

}

global $classDictionary;
$classDictionary = [
    'DEFVAR' => 'IPP\Student\Defvar',
    'ADD' => 'IPP\Student\Add',
];

// Function to create instances based on input
function InstructionFactory(Instruction $instruction) {
    global $classDictionary;

    if(class_exists("Defvar")) {
        echo "exists";
        // $instruction = new $className();

    }
    if(is_null($classDictionary)) {
        echo "null";
    }
    echo $classDictionary['DEFVAR'];
    

    if (is_array($classDictionary) && array_key_exists($instruction->getOpcode(), $classDictionary)) {
        $className = $classDictionary[$instruction->getOpcode()];
        return new $className($instruction);
      
    }
    else {

        return null; // Or handle the case when input doesn't match any class
    }
}
