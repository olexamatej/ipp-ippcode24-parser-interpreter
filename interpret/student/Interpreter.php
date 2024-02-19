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
        
        $instructions = Instruction::createInstructionsFromXML($instructionXML);
        
      

        $isRunning = true;
        $instructionCounter = 0;

        while($isRunning){
            echo "running\n";
            $isRunning = false;
        }
    

        // $val = $this->input->readString();
        // $dom->saveXML($this->stdout->getStream());
        // $this->stdout->writeString("stdout");
        // $this->stderr->writeString("stderr");
        // throw new NotImplementedException;'

        return 0;
    }
}
