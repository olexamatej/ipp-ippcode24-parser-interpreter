<?php

namespace IPP\Student\Exception;

use IPP\Core\Exception\IPPException;
//create me a class exception that extends IPPExtension class

class Exception extends IPPException
{
    private const CODE_TO_MESSAGE = [
        31 => 'Invalid XML format',
        32 => 'Unexpected XML structure',
        52 => 'Semantic error',
        53 => 'Invalid operand type',
        54 => 'Non-existing variable used',
        55 => 'Non-existing frame used',
        56 => 'Missing value',
        57 => 'Invalid value of operands',
        58 => 'Invalid string operation'
    ];

    public function __construct(int $code = 0, \Throwable $previous = null) {
        $message = self::CODE_TO_MESSAGE[$code] ?? 'Unknown error';
        parent::__construct($message, $code, $previous);
    }
}
?>