<?php

namespace Ignetic\ExtraModifiers\Tests;

class EmailTest extends ModifierTestCase
{
    public function testStrictAccepts()
    {
        $this->assertCases('email', array(
            array('name@example.com', array(), 'name@example.com'),
            array(' first.last+tag@sub.example.co.uk ', array(), 'first.last+tag@sub.example.co.uk'),
            array('a_b%c-d@my-domain.org', array(), 'a_b%c-d@my-domain.org'),
            array('NAME@EXAMPLE.COM', array(), 'NAME@EXAMPLE.COM'),
        ));
    }

    public function testStrictRejectsCharactersUnsafeInSqlOrHtml()
    {
        $this->assertCases('email', array(
            'apostrophe' => array("o'neil@example.com", array(), ''),
            'encoded apostrophe' => array('o&#039;neil@example.com', array(), ''),
            'sql injection' => array("x@example.com' OR '1'='1", array(), ''),
            'double quote' => array('"x"@example.com', array(), ''),
            'braces' => array('{x}@example.com', array(), ''),
            'backslash' => array('x\\y@example.com', array(), ''),
            'angle bracket' => array('<x>@example.com', array(), ''),
            'space' => array('x y@example.com', array(), ''),
        ));
    }

    public function testRejectsMalformed()
    {
        $this->assertCases('email', array(
            array('', array('default' => 'D'), 'D'),
            array('plainaddress', array(), ''),
            array('@example.com', array(), ''),
            array('x@', array(), ''),
            array('x@localhost', array(), ''),
            array('x..y@example.com', array(), ''),
            array('.x@example.com', array(), ''),
            array('x.@example.com', array(), ''),
            array('x@-example.com', array(), ''),
            array('x@example..com', array(), ''),
            array('x@example.c', array(), ''),
            array("x@example.com\n", array(), 'x@example.com'),
            array("x@example.com\nBcc: y@example.com", array(), ''),
            array(str_repeat('a', 64) . '@' . str_repeat('b', 63) . '.' . str_repeat('c', 63) . '.' . str_repeat('d', 63) . '.com', array(), ''),
        ));
    }

    public function testRfc()
    {
        $this->assertCases('email', array(
            array("o'neil@example.com", array('rfc' => 'yes'), 'o&apos;neil@example.com'),
            array('o&#039;neil@example.com', array('rfc' => 'yes'), 'o&apos;neil@example.com'),
            array('{x}&y@example.com', array('rfc' => 'yes'), '&#123;x&#125;&amp;y@example.com'),
            array('plain@example.com', array('rfc' => 'yes'), 'plain@example.com'),
            array('x..y@example.com', array('rfc' => 'yes'), ''),
            array('not an email', array('rfc' => 'yes'), ''),
        ));
    }
}
