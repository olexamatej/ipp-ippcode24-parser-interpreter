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
        
        if($this->arguments[1]->isVar()){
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

class LabelInstruction extends Instruction{
    public function execute() {
        // $this->labels->addLabel($this->arguments[0]->getValue(), $this->order);
    }
}

class Jump extends Instruction{
    public function execute() {
        $jumpTo = $this->arguments[0]->getValue();
        $this->labels->setJump($jumpTo);
        // echo "jumping to ".$this->labels->getLabel($this->arguments[0]->getValue())."\n";
    }
}

class JumpIfEqual extends Instruction{
    public function execute() {
        $label = $this->arguments[0]->getValue();
        
        }

        $a = $this->frameManager->getVariableValue($this->arguments[1]);

        if($this->arguments[2]->isVar()){
            $second_arg = new Variable($this->arguments[2]->getValue());
            $second_arg_value = $this->frameManager->getFrameFromStr($second_arg->getFrame())->getVariableValue($second_arg->getName());
        }
        else{
            $second_arg_value = $this->arguments[2]->getValue();
        }
        if($this->arguments[1]->getValue() == $this->arguments[2]->getValue()){
            $this->labels->setJump($label);
        }
    }
}


global $classDictionary;
$classDictionary = [
    'DEFVAR' => 'IPP\Student\Defvar',
    'ADD' => 'IPP\Student\Add',
    'MOVE' => 'IPP\Student\Move',
    'PUSHFRAME' => 'IPP\Student\Pushframe',
    'POPFRAME' => 'IPP\Student\Popframe',
    'CREATEFRAME' => 'IPP\Student\Createframe',
    'LABEL' => 'IPP\Student\LabelInstruction',
    'JUMP' => 'IPP\Student\Jump',
    'JUMPIFEQ' => 'IPP\Student\JumpIfEqual'

];

// Function to create instances based on input
function InstructionFactory(Instruction $instruction, FrameManager $frameManager, Label $labels) {
    global $classDictionary;

    if (is_array($classDictionary) && array_key_exists($instruction->getOpcode(), $classDictionary)) {
        $className = $classDictionary[$instruction->getOpcode()];
        $instance = new $className($instruction->getOpcode(), $instruction->getOrder(), $instruction->getArguments(), $frameManager, $labels);
        $instance->execute();
      
    }
    else {
        return null; // Or handle the case when input doesn't match any class
    }
}
