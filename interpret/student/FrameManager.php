<?php
namespace IPP\Student;


use IPP\Student\Variable;
use IPP\Student\Frame;

class FrameManager{
    protected Frame $globalFrame;
    protected Frame $temporaryFrame;
    protected Frame $localFrame;

    public function __construct()
    {
        $this->globalFrame = new Frame();
        $this->temporaryFrame = new Frame();
        $this->localFrame = new Frame();
    }

    public function addVariableToFrame(Variable $variable){
        $this->globalFrame->addVariable($variable);
    }

}
