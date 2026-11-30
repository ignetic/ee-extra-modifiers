<?php

namespace Ignetic\ExtraModifiers\Tests;

class BooleanTest extends ModifierTestCase
{
    public function testYesNo()
    {
        $this->assertCases('yes_no', array(
            array('yes', array(), 'yes'),
            array('ON', array(), 'yes'),
            array(' 1 ', array(), 'yes'),
            array('True', array(), 'yes'),
            array('y', array(), 'yes'),
            array('off', array(), 'no'),
            array('0', array(), 'no'),
            array('FALSE', array(), 'no'),
            array('n', array(), 'no'),
            array('maybe', array('default' => 'no'), 'no'),
            array('', array('default' => 'no'), 'no'),
            array('2', array(), ''),
            array('on', array('true' => '1', 'false' => '0'), '1'),
            array('off', array('true' => '1', 'false' => '0'), '0'),
            array("yes' OR 1", array(), ''),
        ));
    }

    public function testIsTrueAndIsFalse()
    {
        $this->assertCases('is_true', array(
            array('on', array(), 'yes'),
            array('YES', array(), 'yes'),
            array('1', array('output' => '1'), '1'),
            array('no', array(), ''),
            array('maybe', array(), ''),
            array('', array('default' => '0'), '0'),
            array('off', array('output' => '1', 'default' => '0'), '0'),
        ));
        $this->assertCases('is_false', array(
            array('off', array(), 'yes'),
            array('No', array(), 'yes'),
            array('0', array('output' => 'hide'), 'hide'),
            array('yes', array(), ''),
            array('maybe', array(), ''),
            array('', array(), ''),
        ));
    }
}
