<?php
namespace IPP\Student;


use IPP\Student\Variable;
use IPP\Student\Frame;
use IPP\Student\Stack;
use IPP\Student\Exception\Exception;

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

    public function createGlobalFrame():void{
        $this->localFrame = new Stack();
    }

    public function createTempFrame():void{
        $this->temporaryFrame = new Frame();
    }

    //push temporary frame to local frame
    public function pushLocalFrame():void{
        if(is_null($this->temporaryFrame)){
            //TODO: ERROR
            throw new Exception(55);

        }
        if(is_null($this->localFrame)){
            $this->localFrame = new Stack();
        }
        $this->localFrame->push($this->temporaryFrame);
        $this->temporaryFrame = null;
    }

    //pop local frame
    public function popLocalFrame():void{
        if($this->localFrame === null){
            throw new Exception(55);
        }

        $this->temporaryFrame = $this->localFrame->top();
        $this->localFrame->pop();
    }

    //getters
    public function getGlobalFrame():Frame{
        return $this->globalFrame;
    }
    public function getTemporaryFrame():?Frame{
        return $this->temporaryFrame;
    }

    public function getLocalFrame():?Stack{
        return $this->localFrame;
    }

    //get frame from string, used for getting frame from argument
    public function getFrameFromStr(string $frame):mixed{
        if($frame == "GF"){
            return $this->globalFrame;
        }
        else if($frame == "TF"){
            return $this->temporaryFrame;
        }
        else if($frame == "LF"){
            if($this->localFrame === null){
                throw new Exception(56);

            }
            return $this->localFrame->top();
        }
        else{
            throw new Exception(56);

        }
    }

    // check if temporary frame is empty
    public function checkEmptyTF():void{
        if(is_null($this->temporaryFrame)){
            throw new Exception(55);
        }
    }
    //check if local frame is null
    public function checkNullLF():void{
        if(is_null($this->localFrame)){
            throw new Exception(55);

        }
    }

    //add variable to frame
    public function addVariableToFrame(Variable $variable):void{
        if($variable == null){
            throw new Exception(56);

        }
        //get frame
        $frame = $variable->getFrame();

        if($frame == null){
            throw new Exception(56);

        }
        //create variable in that frame
        if($frame == "GF"){
            $this->globalFrame->createVariable($variable);
        }
        else if($frame == "TF"){
            $this->checkEmptyTF();
            if($this->getTemporaryFrame() === null){
                throw new Exception(56);

            }
            $this->temporaryFrame->createVariable($variable);
        }
        else if($frame == "LF"){
            $this->checkNullLF();
            $this->localFrame->top()->createVariable($variable);
        }
    }

    //get value of variable 
    public function getVariableValue(mixed $symbol):?string{
            //in case of variable, get value from frame
            if($symbol->isVar()){
                $arg = new Variable($symbol->getValue());
                $frame = $this->getFrameFromStr($arg->getFrame());
                if ($frame !== null) {
                    $arg_value = $frame->getVariableValue($arg->getName());
                } else {
                    throw new Exception(55);
                }
            }
            //else, get value from argument
            else{
                $arg_value = $symbol->getValue();
                if($arg_value == null){
                    throw new Exception(54);
                }
            }       
        return $arg_value;
    }

    //get type of variable
    public function getVariableType(mixed $symbol):string{
        if($symbol->isVar()){
            $arg = new Variable($symbol->getValue());
            $arg_type = $this->getFrameFromStr($arg->getFrame())->getVariableType($arg->getName());
        }
        else{
            $arg_type = $symbol->getType();
            if($arg_type == null){
                throw new Exception(54);
            }
        }       
    return $arg_type;
    }

    //set value of variable into correct frame
    public function saveVariableValue(object $symbol, string $value, string $type):void{
        $variable = new Variable($symbol->getValue());
        $frame = $this->getFrameFromStr($variable->getFrame());
        $frame->setVariableValue($variable->getName(), $value, $type);
    }

    public function pushToMemStack(Argument $value):void{
        $this->memStack->push($value);
    }

    public function popMemStack(): Argument{
        if($this->memStack->isEmpty()){
            throw new Exception(56);

        }
        $value_to_return = $this->memStack->top();
        $this->memStack->pop();
        return $value_to_return;
    }

}

