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

    public function createGlobalFrame():void{
        $this->localFrame = new Stack();
    }

    public function createTempFrame():void{
        $this->temporaryFrame = new Frame();
    }

    public function pushLocalFrame():void{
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

    public function popLocalFrame():void{
        if($this->localFrame === null){
            echo "ERROR, trying to pop empty LF\n";
            exit(55);
        }

        $this->temporaryFrame = $this->localFrame->top();
        $this->localFrame->pop();
    }

    //debugging functions
    public function getGlobalFrame():Frame{
        return $this->globalFrame;
    }

    public function getTemporaryFrame():?Frame{
        return $this->temporaryFrame;
    }

    public function getLocalFrame():?Stack{
        return $this->localFrame;
    }

    public function getFrameFromStr(string $frame):mixed{
        if($frame == "GF"){
            return $this->globalFrame;
        }
        else if($frame == "TF"){
            return $this->temporaryFrame;
        }
        else if($frame == "LF"){
            if($this->localFrame === null){
                exit(56);
            }
            return $this->localFrame->top();
        }
        else{
            exit(56);
        }
    }

    public function checkEmptyTF():void{
        if(is_null($this->temporaryFrame)){
            echo "ERROR, non-existing TF\n";
            exit(55);
        }
    }

    public function checkNullLF():void{
        if(is_null($this->localFrame)){
            echo "ERROR, non-existing LF\n";
            exit(55);
        }
    }

    public function addVariableToFrame(Variable $variable):void{
        
        if($variable == null){
            exit(56);
        }
        $frame = $variable->getFrame();

        if($frame == null){
            exit(56);
        }
        
        if($frame == "GF"){
            $this->globalFrame->createVariable($variable);
        }
        else if($frame == "TF"){
            $this->checkEmptyTF();
            if($this->getTemporaryFrame() === null){
                exit(56);
            }
            $this->temporaryFrame->createVariable($variable);
        }
        else if($frame == "LF"){
            $this->checkNullLF();
            $this->localFrame->top()->createVariable($variable);
        }
    }

    public function getVariableValue(mixed $symbol):?string{
            
            if($symbol->isVar()){
                $arg = new Variable($symbol->getValue());
                $frame = $this->getFrameFromStr($arg->getFrame());
                if ($frame !== null) {
                    $arg_value = $frame->getVariableValue($arg->getName());
                } else {
                    echo "ERROR, frame not found\n";
                    exit(55);
                }
            }
            else{
                $arg_value = $symbol->getValue();
                if($arg_value == null){
                    #TODO: ERROR
                    echo "ERROR, variable not found\n";
                    exit(54);
                }
            }       
        return $arg_value;
    }

    public function getVariableType(mixed $symbol):string{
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
            echo "ERROR, trying to pop empty memstack\n";
            exit(56);
        }
        $value_to_return = $this->memStack->top();
        $this->memStack->pop();
        return $value_to_return;
    }

}

