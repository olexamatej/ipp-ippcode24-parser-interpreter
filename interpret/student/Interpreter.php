<?php

namespace IPP\Student; 

use IPP\Core\AbstractInterpreter;
use IPP\Core\Exception\NotImplementedException;
use IPP\Core\Exception\XMLException;
use IPP\Student\Instruction;
use IPP\Student\FrameManager;
use IPP\Student\InputOutput;
use IPP\Student\Exception\Exception;
use UnexpectedValueException;
use IPP\Core\Exception\IPPException;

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
                throw new Exception(32);
            }

            foreach ($dom->childNodes[0]->childNodes as $child) {
                if ($child->nodeType === XML_ELEMENT_NODE && $child->nodeName !== 'instruction') {
                    throw new Exception(32);
                }
            }

            $instructions = Instruction::createInstructionsFromXML($instructionXML, $frameManager, $labels, $inputOutputManager);
            
            usort($instructions, function($a, $b) {
                return $a->getOrder() - $b->getOrder();
            });

            for ($i = 1; $i < count($instructions); $i++) {
                if ($instructions[$i - 1]->getOrder() > $instructions[$i]->getOrder()) {
                    throw new Exception(32);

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
                    $labels->removeJump();
                }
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
