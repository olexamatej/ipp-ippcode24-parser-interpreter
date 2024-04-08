<?php

namespace IPP\Student;

use IPP\Core\Exception\IPPException;
//create me a class exception that extends IPPExtension class

class Exception extends IPPException
{
    public function __construct(string $message, int $code = 0, \Throwable $previous = null) {
        parent::__construct($message, 32, $previous);
    }
}
