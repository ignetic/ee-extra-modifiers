<?php

namespace Ignetic\ExtraModifiers\Tests;

class TextFormattersTest extends ModifierTestCase
{
    public function testWordLimit()
    {
        $this->assertCases('word_limit', array(
            array('one two three four', array('words' => '2'), 'one two…'),
            array('one two', array('words' => '2'), 'one two'),
            array('<p>One <b>two</b></p><p>three, four</p>', array('words' => '3'), 'One two three…'),
            array('Fish &amp; chips tonight', array('words' => '3'), 'Fish &amp; chips…'),
            array('a b c', array('words' => '1', 'end' => '&#32;[more]'), 'a [more]'),
            array('a b c', array('words' => '1', 'end' => ''), 'a'),
            array('', array(), ''),
            array(str_repeat('w ', 40), array(), rtrim(str_repeat('w ', 30)) . '…'),
        ));
    }

    public function testWordCount()
    {
        $this->assertCases('word_count', array(
            array("Don't stop: well-known facts!", array(), '4'),
            array('<p>One <b>two</b></p><p>three</p>', array(), '3'),
            array('Fish &amp; chips', array(), '2'),
            array('Ελληνικά και русский', array(), '3'),
            array('', array(), '0'),
            array(str_repeat('word ', 450), array('per_minute' => '200'), '3'),
            array('one', array('per_minute' => '200'), '1'),
        ));
    }

    public function testSubstr()
    {
        $this->assertCases('substr', array(
            array('Éclair', array('length' => '1'), 'É'),
            array('ABC-1234', array('start' => '-4'), '1234'),
            array('Fish &amp; chips', array('start' => '5', 'length' => '1'), '&amp;'),
            array('abcdef', array('start' => '1', 'length' => '-1'), 'bcde'),
            array('abc', array(), 'abc'),
        ));
    }

    public function testPad()
    {
        $this->assertCases('pad', array(
            array('42', array('length' => '6'), '000042'),
            array('Tea', array('length' => '6', 'char' => '.', 'side' => 'right'), 'Tea...'),
            array('ab', array('length' => '6', 'char' => '*', 'side' => 'both'), '**ab**'),
            array('a', array('length' => '4', 'char' => '-=', 'side' => 'right'), 'a-=-'),
            array('1234567', array('length' => '6'), '1234567'),
            array('é', array('length' => '3'), '00é'),
            array('x', array(), 'x'),
        ));
    }

    public function testRoman()
    {
        $this->assertCases('roman', array(
            array('4', array(), 'IV'),
            array('1994', array(), 'MCMXCIV'),
            array('3999', array(), 'MMMCMXCIX'),
            array('9', array('lowercase' => 'yes'), 'ix'),
            array('0', array(), '0'),
            array('4000', array(), '4000'),
            array('abc', array(), 'abc'),
            array('1.5', array(), '1.5'),
        ));
    }

    public function testHash()
    {
        $this->assertCases('hash', array(
            array('abc', array(), hash('sha256', 'abc')),
            array('abc', array('algo' => 'md5'), md5('abc')),
            array(' A@B.com ', array('trim' => 'yes', 'lowercase' => 'yes'), hash('sha256', 'a@b.com')),
            array('abc', array('algo' => 'md5', 'length' => '8'), substr(md5('abc'), 0, 8)),
            array('abc', array('algo' => 'nope'), ''),
        ));
    }
}
