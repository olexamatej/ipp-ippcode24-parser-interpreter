<?php

namespace IPP\Student\Exception;

use IPP\Student\Exception\Exception;


class ExceptionUnexpectedXML extends Exception
{
    public function __construct(\Throwable $previous = null) {
        parent::__construct(32, $previous);
    }
}
?>