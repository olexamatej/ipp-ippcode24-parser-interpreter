<?php

namespace IPP\Student;

use IPP\Core\Interface\InputReader;
use IPP\Core\Interface\OutputWriter;

class InputOutput{
    protected InputReader $input;
    protected OutputWriter $output;

    public function __construct(InputReader $input, OutputWriter $output)
    {
        $this->input = $input;
        $this->output = $output;
    }

    public function getInput(): InputReader{
        return $this->input;
    }

    public function getOutput(): OutputWriter{
        return $this->output;
    }
}