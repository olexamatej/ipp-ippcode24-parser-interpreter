<?php

namespace IPP\Student; 

use IPP\Core\AbstractInterpreter;
use IPP\Core\Exception\NotImplementedException;
use IPP\Student\Instruction;
use IPP\Student\Argument;
use IPP\Student\InstructionFactory;
use IPP\Student\FrameManager;

require_once 'InstructionFactory.php';

class Interpreter extends AbstractInterpreter
{
    public function execute(): int
    {
        // TODO: Start your code here
        // Check \IPP\Core\AbstractInterpreter for predefined I/O objects:
        
        $frameManager = new FrameManager();


        $dom = $this->source->getDOMDocument();
        $instructionXML = $dom->getElementsByTagName('instruction');
        
        $instructions = Instruction::createInstructionsFromXML($instructionXML, $frameManager);
        
        $isRunning = true;
        $instructionCounter = 0;
        
        while($isRunning){
            InstructionFactory($instructions[$instructionCounter], $frameManager);

            if($instructionCounter == count($instructions)-1){
                $isRunning = false;
            }
            $instructionCounter++;
        }
        
        print_r($frameManager->getGlobalFrame());
        print_r($frameManager->getLocalFrame());

        // $val = $this->input->readString();
        // $dom->saveXML($this->stdout->getStream());
        // $this->stdout->writeString("stdout");
        // $this->stderr->writeString("stderr");
        // throw new NotImplementedException;'

        return 0;
    }
}
