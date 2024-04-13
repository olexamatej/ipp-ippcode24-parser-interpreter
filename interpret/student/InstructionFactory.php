<?php

namespace IPP\Student;

use IPP\Student\Instruction;
use IPP\Student\FrameManager;
use IPP\Student\Exception\Exception;

class Defvar extends Instruction
{

    public function execute(): void
    {
        if (count($this->arguments) != 1) {
            throw new Exception(32);
        }
        // create new variable and add it to the frame
        $variable = new Variable($this->arguments[0]->getValue());
        $this->frameManager->addVariableToFrame($variable);
    }
}

class Move extends Instruction
{
    public function execute(): void
    {
        //if there is no argument, throw exception
        $variable = new Variable($this->arguments[0]->getValue());
        $frame = $this->frameManager->getFrameFromStr($variable->getFrame());

        if (count($this->arguments) != 2) {
            throw new Exception(32);
        }

        //if argument is variable, get its value and save it to the variable
        if ($this->arguments[1]->isVar()) {
            $second_arg = new Variable($this->arguments[1]->getValue());
            $second_arg_frame = $this->frameManager->getFrameFromStr($second_arg->getFrame());
            $frame->setVariableValue($variable->getName(), $second_arg_frame->getVariableValue($second_arg->getName()), $second_arg_frame->getVariableType($second_arg->getName()));
        } else {
            $frame->setVariableValue($variable->getName(), $this->arguments[1]->getValue(), $this->arguments[1]->getType());
        }
    }
}

class Createframe extends Instruction
{
    public function execute(): void
    {
        $this->frameManager->createTempFrame();
    }
}

class Pushframe extends Instruction
{
    public function execute(): void
    {
        $this->frameManager->pushLocalFrame();
    }
}

class Popframe extends Instruction
{
    public function execute(): void
    {
        $this->frameManager->popLocalFrame();
    }
}

class Jump extends Instruction
{
    public function execute(): void
    {
        if (count($this->arguments) != 1) {
            throw new Exception(32);
        }
        //set jump to the label
        $jumpTo = $this->arguments[0]->getValue();
        $this->labels->setJump($jumpTo);
    }
}

class JumpIfEqual extends Instruction
{
    public function execute(): void
    {
        if (count($this->arguments) != 3) {
            throw new Exception(32);
        }
        $label = $this->arguments[0]->getValue();

        $first_arg = $this->frameManager->getVariableValue($this->arguments[1]);
        $second_arg = $this->frameManager->getVariableValue($this->arguments[2]);

        //if both arguments are not the same type, throw exception
        if ($this->frameManager->getVariableType($this->arguments[1]) != $this->frameManager->getVariableType($this->arguments[2])) {
            throw new Exception(53);
        }
        //if one of them is nil
        if ($first_arg == 'nil' || $second_arg == 'nil') {
            $this->labels->setJump($label);
            return;
        }

        if ($first_arg == $second_arg) {
            $this->labels->setJump($label);
        }
    }
}

class JumpIfNotEqual extends Instruction
{
    public function execute(): void
    {
        if (count($this->arguments) != 3) {
            throw new Exception(32);
        }
        //get label and arguments
        $label = $this->arguments[0]->getValue();
        $first_arg = $this->frameManager->getVariableValue($this->arguments[1]);
        $second_arg = $this->frameManager->getVariableValue($this->arguments[2]);

        if ($this->frameManager->getVariableType($this->arguments[1]) != $this->frameManager->getVariableType($this->arguments[2])) {
            throw new Exception(53);
        }

        if ($first_arg == 'nil' || $second_arg == 'nil') {
            $this->labels->setJump($label);
            return;
        }
        //if arguments are not equal, set jump
        if ($first_arg != $second_arg) {
            $this->labels->setJump($label);
        }
    }
}

class Call extends Instruction
{
    public function execute(): void
    {
        if (count($this->arguments) != 1) {
            throw new Exception(32);
        }
        //add call to the stack and set jump to the function 
        $this->labels->addCall($this->labels->getPosition());
        $this->labels->setJump($this->arguments[0]->getValue());
    }
}

class ReturnInstruction extends Instruction
{
    public function execute(): void
    {
        //if there is no call to return to, throw exception
        if ($this->labels->getCall() == null) {
            throw new Exception(56);
        }
        $this->labels->setJump($this->labels->getCall());
        $this->labels->removeCall();
    }
}

class Pushs extends Instruction
{
    public function execute(): void
    {
        if (count($this->arguments) != 1) {
            throw new Exception(32);
        }
        //if argument is variable, get its value and push it
        if ($this->arguments[0]->isVar()) {
            $value = $this->frameManager->getVariableValue($this->arguments[0]);
            $type = $this->frameManager->getVariableType($this->arguments[0]);
            $this->frameManager->pushToMemStack(new Argument($type, $value));
            return;
        }
        $this->frameManager->pushToMemStack($this->arguments[0]);
    }
}

class Pops extends Instruction
{
    public function execute(): void
    {
        if (count($this->arguments) != 1) {
            throw new Exception(32);
        }
        //pop value from stack and save it to the variable
        $stackTop = $this->frameManager->popMemStack();
        $this->frameManager->saveVariableValue($this->arguments[0], $stackTop->getValue(), $stackTop->getType());
    }
}

class Add extends Instruction
{
    public function execute(): void
    {
        if (count($this->arguments) != 3) {
            throw new Exception(32);
        }

        //get arguments and their types
        $first_arg = $this->frameManager->getVariableValue($this->arguments[1]);
        $first_arg_type = $this->frameManager->getVariableType($this->arguments[1]);
        $second_arg = $this->frameManager->getVariableValue($this->arguments[2]);
        $second_arg_type = $this->frameManager->getVariableType($this->arguments[2]);

        if ($first_arg_type != 'int' || $second_arg_type != 'int') {
            throw new Exception(53);
        }
        //if both arguments are legal integers, add them and save the result
        if (is_integer($first_arg) && is_integer($second_arg)) {
            $result = intval($first_arg) + intval($second_arg);
            $this->frameManager->saveVariableValue($this->arguments[0], $result . '', 'int');
            return;
        }
        throw new Exception(32);
    }
}

class Sub extends Instruction
{
    public function execute(): void
    {
        if (count($this->arguments) != 3) {
            throw new Exception(32);
        }
        //get arguments and their types
        $first_arg = $this->frameManager->getVariableValue($this->arguments[1]);
        $first_arg_type = $this->frameManager->getVariableType($this->arguments[1]);
        $second_arg = $this->frameManager->getVariableValue($this->arguments[2]);
        $second_arg_type = $this->frameManager->getVariableType($this->arguments[2]);

        if ($first_arg_type != 'int' || $second_arg_type != 'int') {
            throw new Exception(53);
        }
        //if both arguments are legal integers, subtract them and save the result
        if (is_integer($first_arg) && is_integer($second_arg)) {
            $result = intval($first_arg) - intval($second_arg);
            $this->frameManager->saveVariableValue($this->arguments[0], $result . '', 'int');
            return;
        }
        throw new Exception(32);
    }
}

class Mul extends Instruction
{
    public function execute(): void
    {
        if (count($this->arguments) != 3) {
            throw new Exception(32);
        }
        //get arguments and their types
        $first_arg = $this->frameManager->getVariableValue($this->arguments[1]);
        $first_arg_type = $this->frameManager->getVariableType($this->arguments[1]);
        $second_arg = $this->frameManager->getVariableValue($this->arguments[2]);
        $second_arg_type = $this->frameManager->getVariableType($this->arguments[2]);

        if ($first_arg_type != 'int' || $second_arg_type != 'int') {
            throw new Exception(53);
        }
        //if both arguments are legal integers, multiply them and save the result
        if (is_integer($first_arg) && is_integer($second_arg)) {
            $result = intval($first_arg) * intval($second_arg);
            $this->frameManager->saveVariableValue($this->arguments[0], $result . '', 'int');
            return;
        }
        throw new Exception(32);
    }
}

class IDiv extends Instruction
{
    public function execute(): void
    {
        if (count($this->arguments) != 3) {
            throw new Exception(32);
        }
        //get arguments and their types
        $first_arg = $this->frameManager->getVariableValue($this->arguments[1]);
        $first_arg_type = $this->frameManager->getVariableType($this->arguments[1]);
        $second_arg = $this->frameManager->getVariableValue($this->arguments[2]);
        $second_arg_type = $this->frameManager->getVariableType($this->arguments[2]);

        if ($first_arg_type != 'int' || $second_arg_type != 'int') {
            throw new Exception(53);
        }
        if ($second_arg == 0) {
            throw new Exception(57);
        }
        //if both arguments are legal integers, divide them and save the result
        if (is_integer($first_arg) && is_integer($second_arg)) {
            $result = intval($first_arg) / intval($second_arg);
            $this->frameManager->saveVariableValue($this->arguments[0], (int)$result . '', 'int');
            return;
        }
        throw new Exception(32);
    }
}

class Lt extends Instruction
{
    public function execute(): void
    {
        if (count($this->arguments) != 3) {
            throw new Exception(32);
        }
        //get arguments and their types
        $first_arg = $this->frameManager->getVariableValue($this->arguments[1]);
        $first_arg_type = $this->frameManager->getVariableType($this->arguments[1]);
        $second_arg = $this->frameManager->getVariableValue($this->arguments[2]);
        $second_arg_type = $this->frameManager->getVariableType($this->arguments[2]);

        //if one of them is nil
        if ($first_arg == 'nil' || $second_arg == 'nil') {
            throw new Exception(53);
        }

        if ($first_arg_type != $second_arg_type) {
            throw new Exception(53);
        }
        // evaluate
        if ($first_arg < $second_arg) {
            $this->frameManager->saveVariableValue($this->arguments[0], "true", 'bool');
        } else {
            $this->frameManager->saveVariableValue($this->arguments[0], "false", 'bool');
        }
    }
}

class Gt extends Instruction
{
    public function execute(): void
    {
        if (count($this->arguments) != 3) {
            throw new Exception(32);
        }
        // get arguments and their types
        $first_arg = $this->frameManager->getVariableValue($this->arguments[1]);
        $first_arg_type = $this->frameManager->getVariableType($this->arguments[1]);
        $second_arg = $this->frameManager->getVariableValue($this->arguments[2]);
        $second_arg_type = $this->frameManager->getVariableType($this->arguments[2]);

        if ($first_arg_type != $second_arg_type) {
            throw new Exception(53);
        }
        //if both are nil, return false
        if ($first_arg == 'nil' || $second_arg == 'nil') {
            throw new Exception(53);
        }

        // evaluate
        if ($first_arg > $second_arg) {
            $this->frameManager->saveVariableValue($this->arguments[0], "true", 'bool');
        } else {
            $this->frameManager->saveVariableValue($this->arguments[0], "false", 'bool');
        }
    }
}

class Eq extends Instruction
{
    public function execute(): void
    {
        if (count($this->arguments) != 3) {
            throw new Exception(32);
        }
        //get arguments and their types
        $first_arg = $this->frameManager->getVariableValue($this->arguments[1]);
        $first_arg_type = $this->frameManager->getVariableType($this->arguments[1]);
        $second_arg = $this->frameManager->getVariableValue($this->arguments[2]);
        $second_arg_type = $this->frameManager->getVariableType($this->arguments[2]);

        if ($first_arg_type != $second_arg_type && $first_arg_type != 'nil' && $second_arg_type != 'nil') {
            throw new Exception(53);
        }
        //evaluate
        if ($first_arg == $second_arg) {
            $this->frameManager->saveVariableValue($this->arguments[0], "true", 'bool');
        } else {
            $this->frameManager->saveVariableValue($this->arguments[0], "false", 'bool');
        }
    }
}

class AndInstruction extends Instruction
{
    public function execute(): void
    {
        if (count($this->arguments) != 3) {
            throw new Exception(32);
        }
        //get arguments and their types
        $first_arg = $this->frameManager->getVariableValue($this->arguments[1]);
        $second_arg = $this->frameManager->getVariableValue($this->arguments[2]);

        //if both arguments are not bool, throw exception
        if ($this->frameManager->getVariableType($this->arguments[1]) != 'bool' || $this->frameManager->getVariableType($this->arguments[2]) != 'bool') {
            throw new Exception(53);
        }

        //evaluate
        if ($first_arg == 'true' && $second_arg == 'true') {
            $this->frameManager->saveVariableValue($this->arguments[0], "true", 'bool');
        } else {
            $this->frameManager->saveVariableValue($this->arguments[0], "false", 'bool');
        }
    }
}

class OrInstruction extends Instruction
{
    public function execute(): void
    {
        if (count($this->arguments) != 3) {
            throw new Exception(32);
        }
        $first_arg = $this->frameManager->getVariableValue($this->arguments[1]);
        $second_arg = $this->frameManager->getVariableValue($this->arguments[2]);

        //if both arguments are not bool, throw exception
        if ($this->frameManager->getVariableType($this->arguments[1]) != 'bool' || $this->frameManager->getVariableType($this->arguments[2]) != 'bool') {
            throw new Exception(53);
        }
        //evaluate
        if ($first_arg == 'true' || $second_arg == 'true') {
            $this->frameManager->saveVariableValue($this->arguments[0], "true", 'bool');
        } else {
            $this->frameManager->saveVariableValue($this->arguments[0], "false", 'bool');
        }
    }
}

class NotInstruction extends Instruction
{
    public function execute(): void
    {
        if (count($this->arguments) != 2) {
            throw new Exception(32);
        }
        $first_arg = $this->frameManager->getVariableValue($this->arguments[1]);
        //if argument is not bool, throw exception
        if ($this->frameManager->getVariableType($this->arguments[1]) != 'bool') {
            throw new Exception(53);
        }
        //evaluate

        if ($first_arg == 'true') {
            $this->frameManager->saveVariableValue($this->arguments[0], "false", 'bool');
        } else {
            $this->frameManager->saveVariableValue($this->arguments[0], "true", 'bool');
        }
    }
}

class Int2Char extends Instruction
{
    public function execute(): void
    {
        if (count($this->arguments) != 2) {
            throw new Exception(32);
        }
        $first_arg = $this->frameManager->getVariableValue($this->arguments[1]);
        //check validity of argument
        $first_arg_type = $this->frameManager->getVariableType($this->arguments[1]);
        if ($first_arg_type != 'int') {
            throw new Exception(53);
        }

        if ($first_arg < 0 || $first_arg > 255) {
            throw new Exception(58);
        }
        //convert int to char and save it
        $first_arg = intval($first_arg);

        $this->frameManager->saveVariableValue($this->arguments[0], chr($first_arg), 'string');
    }
}

class Stri2Int extends Instruction
{
    public function execute(): void
    {
        if (count($this->arguments) != 3) {
            throw new Exception(32);
        }
        //get args and their types
        $first_arg = $this->frameManager->getVariableValue($this->arguments[1]);
        $second_arg = $this->frameManager->getVariableValue($this->arguments[2]);
        $first_arg_type = $this->frameManager->getVariableType($this->arguments[1]);
        $second_arg_type = $this->frameManager->getVariableType($this->arguments[2]);


        if ($first_arg_type != 'string' || $second_arg_type != 'int') {
            throw new Exception(53);
        }
        //check validity of arguments and convert string to int
        if ($first_arg !== null && $second_arg !== null) {
            if ($second_arg < 0 || $second_arg >= strlen($first_arg)) {
                throw new Exception(58);
            }
            if (isset($first_arg[intval($second_arg)])) {
                $this->frameManager->saveVariableValue($this->arguments[0], ord($first_arg[intval($second_arg)]) . '', 'int');
            }
        }
    }
}

class Concat extends Instruction
{
    public function execute(): void
    {
        if (count($this->arguments) != 3) {
            throw new Exception(32);
        }
        //get args and their types
        $first_arg = $this->frameManager->getVariableValue($this->arguments[1]);
        $second_arg = $this->frameManager->getVariableValue($this->arguments[2]);

        //if first argument is not string, throw exception
        if ($this->frameManager->getVariableType($this->arguments[1]) != 'string') {
            throw new Exception(53);
        }
        //if second argument is not string, throw exception
        if ($this->frameManager->getVariableType($this->arguments[2]) != 'string') {
            throw new Exception(53);
        }
        //concatenate strings and save the result
        $this->frameManager->saveVariableValue($this->arguments[0], $first_arg . $second_arg, 'string');
    }
}

class GetChar extends Instruction
{
    public function execute(): void
    {
        if (count($this->arguments) != 3) {
            throw new Exception(32);
        }
        //get args and their types
        $first_arg = $this->frameManager->getVariableValue($this->arguments[1]);
        $second_arg = $this->frameManager->getVariableValue($this->arguments[2]);
        $second_arg_type = $this->frameManager->getVariableType($this->arguments[2]);

        //if first argument is not string, throw exception
        if ($this->frameManager->getVariableType($this->arguments[1]) != 'string') {
            throw new Exception(53);
        }

        //if second argument is not int, throw exception
        if ($second_arg_type != 'int') {
            throw new Exception(53);
        }

        if ($second_arg < 0 || $second_arg >= strlen($first_arg)) {
            throw new Exception(58);
        }
        //get char from string and save it
        $this->frameManager->saveVariableValue($this->arguments[0], $first_arg[intval($second_arg)], 'string');
    }
}

class Setchar extends Instruction
{
    public function execute(): void
    {
        if (count($this->arguments) != 3) {
            throw new Exception(32);
        }
        //get args and their types
        $string = $this->frameManager->getVariableValue($this->arguments[0]);
        $first_arg = $this->frameManager->getVariableValue($this->arguments[1]);
        $second_arg = $this->frameManager->getVariableValue($this->arguments[2]);

        if (!is_string($string)) {
            throw new Exception(53);
        }

        //if first argument is not int, throw exception
        if ($this->frameManager->getVariableType($this->arguments[1]) != 'int') {
            throw new Exception(53);
        }

        //if second argument is not string, throw exception
        if ($this->frameManager->getVariableType($this->arguments[2]) != 'string') {
            throw new Exception(53);
        }

        $first_arg = (int)$first_arg;

        if ($first_arg < 0 || $first_arg >= strlen($string)) {
            throw new Exception(58);
        }
        //set char in string and save it
        $string[$first_arg] = $second_arg[0];

        $this->frameManager->saveVariableValue($this->arguments[0], $string, 'string');
    }
}

class Type extends Instruction
{
    public function execute(): void
    {
        if (count($this->arguments) != 2) {
            throw new Exception(32);
        }
        $first_arg = $this->arguments[1];
        //if argument is not variable, get its type and save it
        if (!$first_arg->isVar()) {
            $this->frameManager->saveVariableValue($this->arguments[0],  $first_arg->getType(), 'string');
            return;
        }
        //if argument is variable, get its type and save it
        $type = $this->frameManager->getVariableType($first_arg);
        if ($type == "null") {
            $type = '';
        }

        $this->frameManager->saveVariableValue($this->arguments[0], $type, 'string');
    }
}

class Read extends Instruction
{
    public function execute(): void
    {
        //if there is no argument, throw exception
        if ($this->arguments[0]->getType() != 'var') {
            throw new Exception(53);
        }
        //get type of input and read it
        if ($this->arguments[1]->getValue() == 'int') {
            $type = 'int';
            $input = $this->inputOutput->getInput()->readInt();
        } else if ($this->arguments[1]->getValue() == 'string') {
            $type = 'string';
            $input = $this->inputOutput->getInput()->readString();
        } else if ($this->arguments[1]->getValue() == 'bool') {
            $type = 'bool';
            $input = $this->inputOutput->getInput()->readBool();
            if ($input == '1') {
                $input = 'true';
            } else if ($input == '0') {
                $input = 'false';
            } else {
                $input = null;
            };
        } else {
            throw new Exception(32);
        }
        if ($input == null) {
            $input = 'nil';
            $type = 'nil';
        }
        //save input to the variable
        $this->frameManager->saveVariableValue($this->arguments[0], $input, $type);
    }
}

class Write extends Instruction
{
    public function execute(): void
    {
        //if first argument is variable, get its value and write it
        if ($this->arguments[0]->getType() == 'var') {
            $value = $this->frameManager->getVariableValue($this->arguments[0]);
            $type = $this->frameManager->getVariableType($this->arguments[0]);
        } else {
            $value = $this->arguments[0]->getValue();
            $type = $this->arguments[0]->getType();
        }
        if ($value === null) {
            throw new Exception(56);
        }

        if ($type == 'nil') {
            $value = '';
        }
        if ($type == 'int') {
            $this->inputOutput->getOutput()->writeInt($value);
        } else if ($type == 'string') {
            //replace ascii codes with chars
            $value = preg_replace_callback('/\\\\\d{3}/', function ($match) {
                return chr((int)substr($match[0], 1));
            }, $value);
            $this->inputOutput->getOutput()->writeString($value);
        } else if ($type == 'bool') {
            if ($value == 'true')
                $this->inputOutput->getOutput()->writeBool(true);
            else
                $this->inputOutput->getOutput()->writeBool(false);
        }
    }
}

class DPrint extends Instruction
{
    public function execute(): void
    {
        //if first argument is variable, get its value and write it
        if ($this->arguments[0]->getType() == 'var') {
            $value = $this->frameManager->getVariableValue($this->arguments[0]);
            $type = $this->frameManager->getVariableType($this->arguments[0]);
        } else {
            $value = $this->arguments[0]->getValue();
            $type = $this->arguments[0]->getType();
        }

        if ($type == 'nil') {
            $value = '';
        }
        //print value to stderr
        if ($type == 'int') {
            fwrite(STDERR, $value . "\n");
        } else if ($type == 'string') {
            fwrite(STDERR, $value . "\n");
        } else if ($type == 'bool') {
            if ($value == 'true') {
                fwrite(STDERR, "true" . "\n");
            } else {
                fwrite(STDERR, "false" . "\n");
            }
        }
    }
}

class BreakInstruction extends Instruction
{
    public function execute(): void
    {
        fwrite(STDERR, "Wre are on instruction number: " . $this->order . "\n");
        $this->frameManager->printFrames();
    }
}

class ExitInstruction extends Instruction
{
    public function execute(): void
    {
        //get exit code and exit
        $exit_code = $this->frameManager->getVariableValue($this->arguments[0]);
        if ($this->frameManager->getVariableType($this->arguments[0]) != 'int') {
            throw new Exception(53);
        }
        if ($exit_code < 0 || $exit_code > 49) {
            throw new Exception(57);
        }
        exit(intval($exit_code));
    }
}

class StrLen extends Instruction
{
    public function execute(): void
    {
        if (count($this->arguments) != 2) {
            throw new Exception(32);
        }
        //get argument and its type
        $first_arg = $this->frameManager->getVariableValue($this->arguments[1]);
        $first_arg_type = $this->frameManager->getVariableType($this->arguments[1]);
        if ($first_arg_type != 'string') {
            throw new Exception(53);
        }
        $this->frameManager->saveVariableValue($this->arguments[0], strlen($first_arg) . '', 'int');
    }
}



global $classDictionary;
// Dictionary of instructions
$classDictionary = [
    'DEFVAR' => 'IPP\Student\Defvar',
    'MOVE' => 'IPP\Student\Move',
    'PUSHFRAME' => 'IPP\Student\Pushframe',
    'POPFRAME' => 'IPP\Student\Popframe',
    'CREATEFRAME' => 'IPP\Student\Createframe',
    'JUMP' => 'IPP\Student\Jump',
    'JUMPIFEQ' => 'IPP\Student\JumpIfEqual',
    'JUMPIFNEQ' => 'IPP\Student\JumpIfNotEqual',
    'CALL' => 'IPP\Student\Call',
    'RETURN' => 'IPP\Student\ReturnInstruction',
    'PUSHS' => 'IPP\Student\Pushs',
    'POPS' => 'IPP\Student\Pops',
    'ADD' => 'IPP\Student\Add',
    'SUB' => 'IPP\Student\Sub',
    'MUL' => 'IPP\Student\Mul',
    'IDIV' => 'IPP\Student\IDiv',
    'LT' => 'IPP\Student\Lt',
    'GT' => 'IPP\Student\Gt',
    'EQ' => 'IPP\Student\Eq',
    'AND' => 'IPP\Student\AndInstruction',
    'OR' => 'IPP\Student\OrInstruction',
    'NOT' => 'IPP\Student\NotInstruction',
    'INT2CHAR' => 'IPP\Student\Int2Char',
    'STRI2INT' => 'IPP\Student\Stri2Int',
    'CONCAT' => 'IPP\Student\Concat',
    'GETCHAR' => 'IPP\Student\GetChar',
    'SETCHAR' => 'IPP\Student\SetChar',
    'STRLEN' => 'IPP\Student\StrLen',
    'TYPE' => 'IPP\Student\Type',
    'READ' => 'IPP\Student\Read',
    'WRITE' => 'IPP\Student\Write',
    'DPRINT' => 'IPP\Student\DPrint',
    'BREAK' => 'IPP\Student\BreakInstruction',
    'EXIT' => 'IPP\Student\ExitInstruction',
];
// Function to check if the string is an integer
function is_integer(string $input): bool
{
    $input = ltrim($input, '-');

    if (preg_match('/^\d+$/', $input)) {
        return true;
    } elseif (preg_match('/^0[0-7]+$/', $input)) {
        return true;
    }
    // Check if the string represents a hexadecimal integer
    elseif (preg_match('/^0x[0-9a-fA-F]+$/', $input)) {
        return true;
    }
    return false;
}

// Function to create instances based on input
function InstructionFactory(Instruction $instruction, FrameManager $frameManager, Label $labels, InputOutput $inputOutputManager): void
{
    global $classDictionary;
    //get the name of the instruction
    $instructionName = strtoupper($instruction->getOpcode());
    if ($instructionName == 'LABEL') {
        return;
    }
    //if the instruction is in the dictionary, create an instance of the class
    if (is_array($classDictionary) && array_key_exists($instructionName, $classDictionary)) {
        $className = $classDictionary[$instructionName];
        $instance = new $className($instructionName, $instruction->getOrder(), $instruction->getArguments(), $frameManager, $labels, $inputOutputManager);
        //execute the instruction
        $instance->execute();
    } else {
        throw new Exception(32);
    }
}
