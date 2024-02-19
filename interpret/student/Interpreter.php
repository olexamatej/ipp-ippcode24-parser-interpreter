<?php

namespace IPP\Student; 

use IPP\Core\AbstractInterpreter;
use IPP\Core\Exception\NotImplementedException;
use IPP\Student\Instruction;
use IPP\Student\Argument;

require_once 'InstructionFactory.php';

class Interpreter extends AbstractInterpreter
{
    public function execute(): int
    {
        // TODO: Start your code here
        // Check \IPP\Core\AbstractInterpreter for predefined I/O objects:

        $dom = $this->source->getDOMDocument();
        $instructionXML = $dom->getElementsByTagName('instruction');
        
        
        foreach($instructionXML as $instruction){
            $opcode = $instruction->getAttribute('opcode');
            $order = $instruction->getAttribute('order');
            
            $arguments = array();


            foreach($instruction->childNodes as $argument){
                if ($argument->nodeType == XML_TEXT_NODE) {
                    continue;
                }

                $type = $argument->getAttribute('type');
                $value = $argument->nodeValue;
                $arguments[] = new Argument($type, $value);
            }
            $instructions[] = new Instruction($opcode, $order, $arguments);
        }
        

        $instance = InstructionFactory($instructions[0]); // This will create an instance of ClassC
        $instance->execute($instructions[0]);

        // echo $instructions[0]->getOpcode()."\n";

        // $instructions[0]->printInstruction();


        // $val = $this->input->readString();
        // $dom->saveXML($this->stdout->getStream());
        // $this->stdout->writeString("stdout");
        // $this->stderr->writeString("stderr");
        // throw new NotImplementedException;'

        return 0;
    }
}
