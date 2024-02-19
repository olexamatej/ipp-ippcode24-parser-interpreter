<?php

namespace IPP\Student;

use IPP\Student\Instruction;


class Defvar extends Instruction{

    public function execute() {
        echo $this->getOpcode()."\n";
        // Code for the execute method
    }
}

class Add extends Instruction{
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

    if (is_array($classDictionary) && array_key_exists($instruction->getOpcode(), $classDictionary)) {
        $className = $classDictionary[$instruction->getOpcode()];
        $instance = new Defvar($instruction->getOpcode(), $instruction->getOrder(), $instruction->getArguments());
        $instance->execute();
      
    }
    else {
        return null; // Or handle the case when input doesn't match any class
    }
}
