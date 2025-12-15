<?php

use PHPUnit\Framework\TestCase;
use App\PasswordValidator;

require_once __DIR__ . '/../vendor/autoload.php';

class PasswordValidatorTest extends TestCase
{
   
    public function testValidate($password, $expected)
    {
        $this->assertEquals($expected, PasswordValidator::validate($password));
    }

    public function passwordProvider()
    {
        return [
            ['Password1', true],
            ['MySecure123', true],
            ['A1b2C3d4', true],
            ['Passw0rd', true],
            ['PASSWORD1', true],
            ['short1A', false],
            ['password1', false],
            ['PASSWORD', false],
            ['Password ', false],
            ['Pass word1', false],
            ['passw0rd', false],
        ];
    }
}
?>