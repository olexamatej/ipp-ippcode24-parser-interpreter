<?php
namespace IPP\Student;


use IPP\Student\Variable;
use IPP\Student\Frame;
use IPP\Student\Stack;


class FrameManager{
    protected Frame $globalFrame;
    protected Frame $temporaryFrame;
    protected Stack $localFrame;

    public function __construct()
    {
        $this->globalFrame = new Frame();
        $this->temporaryFrame = new Frame();
        $this->localFrame = new Stack();
    }

    public function addVariableToFrame(Variable $variable){
        
        $frame = $variable->getFrame();

        if($frame == "GF"){
            $this->globalFrame->createVariable($variable);
        }
        else if($frame == "TF"){
            $this->globalFrame->createVariable($variable);
        }
        else if($frame == "LF"){
            $this->globalFrame->createVariable($variable);
        }

    }

}
