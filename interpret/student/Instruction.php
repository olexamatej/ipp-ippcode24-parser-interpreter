<?php

namespace IPP\Student;

use IPP\Student\FrameManager;
use IPP\Student\InputOutput;
use IPP\Student\Exception\Exception;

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
        $this->arguments = $arguments;  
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
    // create instructions from XML
    public static function createInstructionsFromXML(mixed $instructionXML,FrameManager $frameManager, Label $labels,InputOutput $inputOutput): mixed{
        $instructions = array();
        $instructionCounter = 0;
        //sort instructions by their order
        $instructionXML = iterator_to_array($instructionXML);
        usort($instructionXML, function($a, $b) {
            return intval($a->getAttribute('order')) - intval($b->getAttribute('order'));
        });

        foreach ($instructionXML as $instruction) {
            //check for false nodes
            if($instruction->nodeName != 'instruction' || $instruction->getAttribute('opcode') == "" ){
                throw new Exception(32);
            }
        
            if(!is_numeric($instruction->getAttribute('order')) || $instruction->getAttribute('order') <= $instructionCounter){
                throw new Exception(32);
            }

            //get order of instruction
            $instructionCounter = $instruction->getAttribute('order');

            $opcode = $instruction->getAttribute('opcode'); 
            $order = $instruction->getAttribute('order');
            //create arguments from xml
            $arguments = Argument::createArgumentsFromNodeList($instruction->childNodes);
            //save instruction to array
            $instructions[] = new Instruction($opcode, $order, $arguments, $frameManager, $labels, $inputOutput);
        }
        //sort instructions by their order
       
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
