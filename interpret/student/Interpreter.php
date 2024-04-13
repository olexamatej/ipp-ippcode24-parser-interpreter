<?php

namespace IPP\Student; 

use IPP\Core\AbstractInterpreter;
use IPP\Student\Instruction;
use IPP\Student\FrameManager;
use IPP\Student\InputOutput;
use IPP\Student\Exception\Exception;

require_once 'InstructionFactory.php';

class Interpreter extends AbstractInterpreter
{
    public function execute(): int
    {
        
        try{
            // create instances of classes
            $frameManager = new FrameManager();
            $labels = new Label();
            $inputOutputManager = new InputOutput($this->input, $this->stdout);
            // get the DOM document
            $dom = $this->source->getDOMDocument();

            $instructionXML = $dom->getElementsByTagName('instruction');
            
            // check if the root element is program
            if ($dom->documentElement->nodeName != 'program') {
                throw new Exception(32);
            }

            foreach ($dom->childNodes[0]->childNodes as $child) {
                if ($child->nodeType === XML_ELEMENT_NODE && $child->nodeName !== 'instruction') {
                    throw new Exception(32);
                }
            }

            // create instructions from XML
            $instructions = Instruction::createInstructionsFromXML($instructionXML, $frameManager, $labels, $inputOutputManager);
            
            // sort instructions by order
            usort($instructions, function($a, $b) {
                return $a->getOrder() - $b->getOrder();
            });

            // check if the instructions are in correct order
            for ($i = 1; $i < count($instructions); $i++) {
                if ($instructions[$i - 1]->getOrder() > $instructions[$i]->getOrder()) {
                    throw new Exception(32);
                }
            }

            // help variables
            $isRunning = true;
            $instructionCounter = 0;

            // find and save labels
            for($i = 0; $i < count($instructions); $i++){
                if($instructions[$i]->getOpcode() == 'LABEL'){
                    $labels->addLabel($instructions[$i]->getArguments()[0]->getValue(), $i);
                }
            }

            // run the program
            while($isRunning){
                // save current position in case of function call
                $labels->setPosition($instructionCounter);
                // execute instructions
                InstructionFactory($instructions[$instructionCounter], $frameManager, $labels, $inputOutputManager);
                // check if there is a jump, change current instruction in that case
                if($labels->getJump() != null){
                    $instructionCounter = $labels->getJump();
                    $labels->removeJump();
                }
                // check if we are still in the program
                if($instructionCounter == count($instructions)-1){
                    $isRunning = false;
                }
                $instructionCounter++;
            }
        }
        catch(Exception $e){
            $this->stderr->writeString($e->getMessage()."\n");
            exit($e->getCode());
        }
   

        return 0; 
    }
}
