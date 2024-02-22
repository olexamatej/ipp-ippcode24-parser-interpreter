<?php

namespace IPP\Student;


class Stack
{
    private $stack = array();

    public function push($element)
    {
        array_push($this->stack, $element);
    }

    public function pop()
    {
        array_pop($this->stack);
    }

    public function top()
    {
        return end($this->stack);
    }

    public function isEmpty()
    {
        return empty($this->stack);
    }



}