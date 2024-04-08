<?php

namespace IPP\Student; 

use IPP\Core\AbstractInterpreter;
use IPP\Core\Exception\NotImplementedException;
use IPP\Core\Exception\XMLException;
use IPP\Student\Instruction;
use IPP\Student\FrameManager;
use IPP\Student\InputOutput;
use IPP\Student\Exception;


require_once 'InstructionFactory.php';

class Interpreter extends AbstractInterpreter
{
    public function execute(): int
    {
        // TODO: Start your code here
        // Check \IPP\Core\AbstractInterpreter for predefined I/O objects:
        
        try{
            $frameManager = new FrameManager();
            $labels = new Label();
            $inputOutputManager = new InputOutput($this->input, $this->stdout);

            $dom = $this->source->getDOMDocument();

            $instructionXML = $dom->getElementsByTagName('instruction');
            
            if ($dom->documentElement->nodeName != 'program') {
                echo "Invalid XML root element.\n";
                exit(32);
            }

            foreach ($dom->childNodes[0]->childNodes as $child) {
                if ($child->nodeType === XML_ELEMENT_NODE && $child->nodeName !== 'instruction') {
                    echo "Invalid XML element.\n";
                    exit(32);
                }
            }

            $instructions = Instruction::createInstructionsFromXML($instructionXML, $frameManager, $labels, $inputOutputManager);
            
            usort($instructions, function($a, $b) {
                return $a->getOrder() - $b->getOrder();
            });

            for ($i = 1; $i < count($instructions); $i++) {
                if ($instructions[$i - 1]->getOrder() > $instructions[$i]->getOrder()) {
                    echo "ERROR: Instructions are not sorted\n";
                    exit(32); 
                }
            }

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
                // sleep(1);
            }
        }
        catch(Exception $e){
            echo "ERROR: ".$e->getMessage()."\n";
            echo "ERROR CODE: ".$e->getCode()."\n";
            return $e->getCode();
        }
   

        return 0; 
    }
}
