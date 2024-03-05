<?php

namespace IPP\Student;

use IPP\Student\FrameManager;
use IPP\Student\InputOutput;

class Instruction
{
    protected string $opcode;
    protected int $order;
    protected mixed $arguments;
    protected FrameManager $frameManager;
    protected Label $labels;
    protected InputOutput $inputOutput;

    public function __construct(string $opcode, int $order,mixed $arguments, FrameManager $frameManager, Label $labels, InputOutput $inputOutput) {
        $this->opcode = $opcode;
        $this->order = $order;
        $this->arguments = $arguments;  //might be problematic
        $this->frameManager = $frameManager;
        $this->labels = $labels;
        $this->inputOutput = $inputOutput;
    }

    public function getOpcode():string {
        return $this->opcode;
    }

    public function getOrder():int{
        return $this->order;
    }

    public function getArguments(): mixed{
        return $this->arguments;
    }
    
    public static function createInstructionsFromXML(mixed $instructionXML,FrameManager $frameManager, Label $labels,InputOutput $inputOutput): mixed{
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
    
    public function printInstruction(): void{
        echo $this->getOpcode()."\n";
        echo $this->getOrder()."\n";
        foreach ($this->getArguments() as $argument){
            echo "type - ".$argument->getType()."\n";
            echo "value - ".$argument->getValue()."\n";
        }
        echo "\n";
    }


}
