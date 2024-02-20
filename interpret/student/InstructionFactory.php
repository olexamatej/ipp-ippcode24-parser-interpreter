<?php

namespace IPP\Student;

use IPP\Student\Instruction;
use IPP\Student\Frame;
use IPP\Student\FrameManager;

class Defvar extends Instruction{

    public function execute() {        
        $variable = new Variable($this->arguments[0]->getValue());
        $this->frameManager->addVariableToFrame($variable);
    }
}
class Move extends Instruction{
    public function execute() {

    }
}

class Add extends Instruction{
    public function execute() {

    }
}


global $classDictionary;
$classDictionary = [
    'DEFVAR' => 'IPP\Student\Defvar',
    'ADD' => 'IPP\Student\Add',
    'MOVE' => 'IPP\Student\Move',
];

// Function to create instances based on input
function InstructionFactory(Instruction $instruction, FrameManager $frameManager) {
    global $classDictionary;

    if (is_array($classDictionary) && array_key_exists($instruction->getOpcode(), $classDictionary)) {
        $className = $classDictionary[$instruction->getOpcode()];
        $instance = new $className($instruction->getOpcode(), $instruction->getOrder(), $instruction->getArguments(), $frameManager);
        $instance->execute();
      
    }
    else {
        return null; // Or handle the case when input doesn't match any class
    }
}
