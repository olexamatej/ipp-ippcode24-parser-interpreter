<?php

namespace IPP\Student;


class DataType
{

}


class Instruction
{
    protected $opcode;
    protected $order;
    protected $arguments;

    public function __construct($opcode, $order, $arguments = array()) {
        $this->opcode = $opcode;
        $this->order = $order;
        $this->arguments = $arguments;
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
    
    public static function createInstructionsFromXML($instructionXML) {
        $instructions = array();

        foreach ($instructionXML as $instruction) {
            $opcode = $instruction->getAttribute('opcode');
            $order = $instruction->getAttribute('order');
            
            $arguments = Argument::createArgumentsFromNodeList($instruction->childNodes);
            $instructions[] = new Instruction($opcode, $order, $arguments);
        }

        return $instructions;
    }
    
    public function printInstruction(){
        echo "new\n";
        echo $this->getOpcode()."\n";
        echo $this->getOrder()."\n";
        foreach ($this->getArguments() as $argument){
            echo "type - ".$argument->getType()."\n";
            echo "value - ".$argument->getValue()."\n";
        }
        echo "\n";
    }


}
