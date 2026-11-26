<?php
declare(strict_types=1);

/**
 * ITCS333 A4 starter — implement the three pure validation functions.
 * They are unit-tested by the autograder (tests/UnitTest.php).
 */

function validate_required(string $v): bool
{
    if(!empty($v))
        return true;
    return false;
}

function validate_email(string $v): bool
{
    if(empty($v)){
        return false;
    }
    return preg_match("/^[^@\s]+@[^@\s]+\.[^@\s]+$/",$v)===1;
}

function validate_length(string $v, int $min, int $max): bool
{
    if(empty($v))
        return false;

    $len=strlen($v);
    if($len<$min || $len>$max){
        return false;
    }
    return true;
}
