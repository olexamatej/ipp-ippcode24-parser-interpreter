<?php

namespace IPP\Student; 

use IPP\Core\AbstractInterpreter;
use IPP\Core\Exception\NotImplementedException;
use IPP\Student\Instruction;
use IPP\Student\Argument;
use IPP\Student\InstructionFactory;
use IPP\Student\FrameManager;
use IPP\Student\Labels;
use IPP\Student\InputOutput;


require_once 'InstructionFactory.php';

class Interpreter extends AbstractInterpreter
{
    public function execute(): int
    {
        // TODO: Start your code here
        // Check \IPP\Core\AbstractInterpreter for predefined I/O objects:
        
        $frameManager = new FrameManager();
        $labels = new Label();
        $inputOutputManager = new InputOutput($this->input, $this->stdout);


        $dom = $this->source->getDOMDocument();
        $instructionXML = $dom->getElementsByTagName('instruction');
        
        $instructions = Instruction::createInstructionsFromXML($instructionXML, $frameManager, $labels, $inputOutputManager);
        
        $isRunning = true;
        $instructionCounter = 0;
        
        for($i = 0; $i < count($instructions); $i++){
            if($instructions[$i]->getOpcode() == 'LABEL'){
                $labels->addLabel($instructions[$i]->getArguments()[0]->getValue(), $i);
            }
        }

        while($isRunning){
            $labels->setPosition($instructionCounter);

            InstructionFactory($instructions[$instructionCounter], $frameManager, $labels, $inputOutputManager);
            if($labels->getJump() != null){
                $instructionCounter = $labels->getJump();
                // echo "jumping to ".$instructionCounter."\n";
                $labels->removeJump();
            }
            if($instructionCounter == count($instructions)-1){
                $isRunning = false;
            }
            $instructionCounter++;
            // echo "instruction counter: ".$instructionCounter."\n";
            // sleep(1);
            
        }
        
        print_r($frameManager->getGlobalFrame());
        // print_r($frameManager->getTemporaryFrame());
        // print_r($frameManager->getLocalFrame());

        // $val = $this->input->readString();
        // $dom->saveXML($this->stdout->getStream());
        // $this->stdout->writeString("stdout");
        // $this->stderr->writeString("stderr");
        // throw new NotImplementedException;'

        return 0;
    }
}
