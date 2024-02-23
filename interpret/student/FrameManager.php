<?php
namespace IPP\Student;


use IPP\Student\Variable;
use IPP\Student\Frame;
use IPP\Student\Stack;


class FrameManager extends Frame{
    protected Frame $globalFrame;
    protected ?Frame $temporaryFrame;
    protected ?Stack $localFrame;
    protected Stack $memStack;

    public function __construct()
    {
        $this->globalFrame = new Frame();
        $this->localFrame = null;
        $this->temporaryFrame = null;
        $this->memStack = new Stack();
    }

    public function createGlobalFrame(){
        $this->localFrame = new Stack();
    }

    public function createTempFrame(){
        $this->temporaryFrame = new Frame();
    }

    public function pushLocalFrame(){
        if(is_null($this->temporaryFrame)){
            //TODO: ERROR
            echo "ERROR, frame was not created before pushing\n";
            exit(55);
        }
        if(is_null($this->localFrame)){
            $this->localFrame = new Stack();
        }
        $this->localFrame->push($this->temporaryFrame);
        $this->temporaryFrame = null;
    }

    public function popLocalFrame(){
        if($this->localFrame->isEmpty()){
            echo "ERROR, trying to pop empty LF\n";
            exit(55);
        }

        $this->temporaryFrame = $this->localFrame->top();
        $this->localFrame->pop();
    }

    //debugging functions
    public function getGlobalFrame(){
        return $this->globalFrame;
    }

    public function getTemporaryFrame(){
        return $this->temporaryFrame;
    }

    public function getLocalFrame(){
        return $this->localFrame;
    }

    public function getFrameFromStr($frame){
        if($frame == "GF"){
            return $this->globalFrame;
        }
        else if($frame == "TF"){
            return $this->temporaryFrame;
        }
        else if($frame == "LF"){
            return $this->localFrame->top();
        }
    }

    public function checkEmptyTF(){
        if(is_null($this->temporaryFrame)){
            echo "ERROR, non-existing TF\n";
            exit(55);
        }
    }

    public function checkNullLF(){
        if(is_null($this->localFrame)){
            echo "ERROR, non-existing LF\n";
            exit(55);
        }
    }

    public function addVariableToFrame(Variable $variable){
        
        $frame = $variable->getFrame();

        if($frame == "GF"){
            $this->globalFrame->createVariable($variable);
        }
        else if($frame == "TF"){
            $this->checkEmptyTF();
            $this->temporaryFrame->createVariable($variable);
        }
        else if($frame == "LF"){
            $this->checkNullLF();
            $this->localFrame->top()->createVariable($variable);
        }
    }

    public function getVariableValue($symbol){
            if($symbol->isVar()){
                $arg = new Variable($symbol->getValue());
                $arg_value = $this->getFrameFromStr($arg->getFrame())->getVariableValue($arg->getName());
                $arg_type = $this->getFrameFromStr($arg->getFrame())->getVariableType($arg->getName());
            }
            else{
                $arg_value = $symbol->getValue();
                $arg_type = $symbol->getType();
                if($arg_value == null){
                    #TODO: ERROR
                    echo "ERROR, variable not found\n";
                    exit(54);
                }
            }       
        return $arg_value;
    }

    public function getVariableType($symbol){
        if($symbol->isVar()){
            $arg = new Variable($symbol->getValue());
            $arg_type = $this->getFrameFromStr($arg->getFrame())->getVariableType($arg->getName());
        }
        else{
            $arg_type = $symbol->getType();
            if($arg_type == null){
                #TODO: ERROR
                echo "ERROR, variable not found\n";
                exit(54);
            }
        }       
    return $arg_type;
}


    public function saveVariableValue(Argument $symbol, $value, $type){
        $variable = new Variable($symbol->getValue());
        $frame = $this->getFrameFromStr($variable->getFrame());
        $frame->setVariableValue($variable->getName(), $value, $type);

    }

    public function pushToMemStack($value){
        $this->memStack->push($value);
    }

    public function popMemStack(){
        if($this->memStack->isEmpty()){
            echo "ERROR, trying to pop empty memstack\n";
            exit(56);
        }
        $value_to_return = $this->memStack->top();
        $this->memStack->pop();
        return $value_to_return;
    }

}

