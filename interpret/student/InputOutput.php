<?php

namespace IPP\Student;

class InputOutput{
    protected $input;
    protected $output;

    public function __construct($input, $output)
    {
        $this->input = $input;
        $this->output = $output;
    }

    public function getInput(){
        return $this->input;
    }

    public function getOutput(){
        return $this->output;
    }
}