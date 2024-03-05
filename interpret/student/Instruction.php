<?php

namespace IPP\Student;

class Instruction
{
    protected $opcode;
    protected $order;
    protected $arguments;
    protected $frameManager;
    protected $labels;
    protected $inputOutput;

    public function __construct($opcode, $order, $arguments = array(), FrameManager $frameManager, Label $labels, InputOutput $inputOutput) {
        $this->opcode = $opcode;
        $this->order = $order;
        $this->arguments = $arguments;
        $this->frameManager = $frameManager;
        $this->labels = $labels;
        $this->inputOutput = $inputOutput;
    }

    public function getOpcode() {
        return $this->opcode;
    }

    public function getOrder() {
        return $this->order;
    }

    public function getArguments() {
        return $this->arguments;
    }
    
    public static function createInstructionsFromXML($instructionXML, $frameManager, $labels, $inputOutput) {
        $instructions = array();
        $instructionCounter = 1;
        foreach ($instructionXML as $instruction) {

            if($instruction->nodeName != 'instruction'){
                echo "Invalid XML element.\n";
                exit(32);
            }
            
            if($instruction->getAttribute('opcode') == ""){
                echo "Invalid opcode.\n";
                exit(32);
            }

            if($instruction->getAttribute('order') != $instructionCounter){
                echo "Invalid order of instructions.\n";
                exit(32);
            }
            $instructionCounter++;
            $opcode = $instruction->getAttribute('opcode');
            $order = $instruction->getAttribute('order');
            
            $arguments = Argument::createArgumentsFromNodeList($instruction->childNodes);
            $instructions[] = new Instruction($opcode, $order, $arguments, $frameManager, $labels, $inputOutput);
        }

        return $instructions;
    }
    
    public function printInstruction(){
        echo $this->getOpcode()."\n";
        echo $this->getOrder()."\n";
        foreach ($this->getArguments() as $argument){
            echo "type - ".$argument->getType()."\n";
            echo "value - ".$argument->getValue()."\n";
        }
        echo "\n";
    }


}
