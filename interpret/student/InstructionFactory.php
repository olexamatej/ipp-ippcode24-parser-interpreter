<?php

namespace IPP\Student;

use IPP\Student\Instruction;
use IPP\Student\FrameManager;
use IPP\Student\Frame;

class Defvar extends Instruction{

    public function execute() {        
        $variable = new Variable($this->arguments[0]->getValue());
        $this->frameManager->addVariableToFrame($variable);
    }
}
class Move extends Instruction{
    public function execute() {
        $variable = new Variable($this->arguments[0]->getValue());
        $frame = $this->frameManager->getFrameFromStr($variable->getFrame());
        
        if($this->arguments[1]->getType() == 'var'){
            $second_arg = new Variable($this->arguments[1]->getValue());
            $second_arg_frame = $this->frameManager->getFrameFromStr($second_arg->getFrame());
            $frame->setVariableValue($variable->getName(), $second_arg_frame->getVariableValue($second_arg->getName()));
        }
        else{
            $frame->setVariableValue($variable->getName(), $this->arguments[1]->getValue());
        }
    }
}

class Add extends Instruction{
    public function execute() {

    }
}

class Createframe extends Instruction{
    public function execute() {
        $this->frameManager->createTempFrame();
    }
}

class Pushframe extends Instruction{
    public function execute() {
        $this->frameManager->pushLocalFrame();
    }
}

class Popframe extends Instruction{
    public function execute() {
        $this->frameManager->popLocalFrame();
    }
}

global $classDictionary;
$classDictionary = [
    'DEFVAR' => 'IPP\Student\Defvar',
    'ADD' => 'IPP\Student\Add',
    'MOVE' => 'IPP\Student\Move',
    'PUSHFRAME' => 'IPP\Student\Pushframe',
    'POPFRAME' => 'IPP\Student\Popframe',
    'CREATEFRAME' => 'IPP\Student\Createframe'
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
