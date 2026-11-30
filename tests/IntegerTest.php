<?php

namespace Ignetic\ExtraModifiers\Tests;

class IntegerTest extends ModifierTestCase
{
    public function testWholeNumbers()
    {
        $this->assertCases('integer', array(
            array('54247', array(), '54247'),
            array(' 007 ', array(), '7'),
            array('+12', array(), '12'),
            array('-5', array(), '-5'),
            array('-0', array(), '0'),
            array('000', array(), '0'),
            array("12\n", array(), '12'),
            array('99999999999999999999999', array(), '99999999999999999999999'),
        ));
    }

    public function testRejectsAnythingElse()
    {
        $this->assertCases('integer', array(
            'sql injection' => array("54247' UNION SELECT 1--", array(), ''),
            'encoded quote' => array('54247&#039; OR 1', array(), ''),
            'decimal' => array('1.5', array(), ''),
            'empty' => array('', array('default' => '0'), '0'),
            'spaces' => array('   ', array('default' => '0'), '0'),
            'arabic-indic digits' => array('١٢', array(), ''),
            'trailing nbsp' => array("5\u{00A0}", array('default' => 'D'), 'D'),
            'inner newline' => array("1\n2", array(), ''),
            'hex' => array('0x1A', array(), ''),
            'exponent' => array('1e5', array(), ''),
            'array' => array(array('1'), array('default' => 'D'), 'D'),
        ));
    }

    public function testUnsigned()
    {
        $this->assertCases('integer', array(
            array('-3', array('unsigned' => 'yes', 'default' => 'D'), 'D'),
            array('&#45;3', array('unsigned' => 'yes', 'default' => 'D'), 'D'),
            array('+3', array('unsigned' => 'yes'), '3'),
            array('3', array('unsigned' => 'no'), '3'),
        ));
    }

    public function testRange()
    {
        $p = array('min' => '1', 'max' => '500', 'default' => '1');
        $this->assertCases('integer', array(
            array('0', $p, '1'),
            array('1', $p, '1'),
            array('500', $p, '500'),
            array('501', $p, '1'),
            array('99999999999999999999999', array('max' => '10', 'default' => 'D'), 'D'),
            array('-99999999999999999999999', array('min' => '-10', 'default' => 'D'), 'D'),
            'invalid min is ignored' => array('5', array('min' => 'abc'), '5'),
        ));
    }

    public function testLengthLimits()
    {
        $this->assertCases('integer', array(
            array('123456', array('max_length' => '5', 'default' => 'D'), 'D'),
            array('12345', array('max_length' => '5'), '12345'),
            array('12', array('min_length' => '3', 'default' => 'D'), 'D'),
        ));
    }
}
