<?php

namespace IPP\Student;


class Stack
{
    private mixed $stack = [];

    public function push(mixed $element):void
    {
        array_push($this->stack, $element);
    }

    public function pop():void
    {
        array_pop($this->stack);
    }

    public function top():object
    {
        return end($this->stack);
    }

    public function isEmpty():bool
    {
        return empty($this->stack);
    }

}