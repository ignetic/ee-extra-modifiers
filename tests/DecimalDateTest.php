<?php

namespace Ignetic\ExtraModifiers\Tests;

use Ignetic\ExtraModifiers\Modifiers\Decimal;

class DecimalDateTest extends ModifierTestCase
{
    public function testDecimalAcceptsAndNormalises()
    {
        $this->assertCases('decimal', array(
            array('12', array(), '12'),
            array('12.5', array(), '12.5'),
            array(' 007.50 ', array(), '7.50'),
            array('.5', array(), '0.5'),
            array('5.', array(), '5'),
            array('+3.25', array(), '3.25'),
            array('-3.25', array(), '-3.25'),
            array('-0.00', array(), '0.00'),
            array('-0', array(), '0'),
        ));
    }

    public function testDecimalRejects()
    {
        $this->assertCases('decimal', array(
            array('1,000.00', array(), ''),
            array('12,5', array(), ''),
            array('1e5', array(), ''),
            array('.', array(), ''),
            array('-', array(), ''),
            array('-.', array(), ''),
            array('1.2.3', array(), ''),
            array("12.5' OR 1", array(), ''),
            array('١٢', array(), ''),
            array('NaN', array(), ''),
            array('INF', array(), ''),
            array('0x1A', array(), ''),
        ));
    }

    public function testDecimalParameters()
    {
        $this->assertCases('decimal', array(
            array('-1', array('unsigned' => 'yes', 'default' => 'D'), 'D'),
            array('1.005', array('places' => '2', 'default' => 'D'), 'D'),
            array('1.05', array('places' => '2'), '1.05'),
            array('1', array('places' => '0'), '1'),
            array('0.001', array('min' => '0.01', 'default' => 'D'), 'D'),
            array('0.01', array('min' => '0.01'), '0.01'),
            array('10000.01', array('max' => '10000', 'default' => 'D'), 'D'),
            array('10000.00', array('max' => '10000'), '10000.00'),
            array('-5', array('min' => '-2.5', 'default' => 'D'), 'D'),
            array('-2', array('min' => '-2.5'), '-2'),
            'invalid bound ignored' => array('5', array('max' => 'abc'), '5'),
            'exact with long numbers' => array('12345678901234567890.1', array('max' => '12345678901234567890.05', 'default' => 'D'), 'D'),
        ));
    }

    public function testDecimalCompare()
    {
        $this->assertSame(0, Decimal::compare('1.50', '1.5'));
        $this->assertSame(-1, Decimal::compare('-10', '-9'));
        $this->assertSame(1, Decimal::compare('0.1', '-100'));
        $this->assertSame(-1, Decimal::compare('9.99', '10'));
    }

    public function testDate()
    {
        $this->assertCases('date', array(
            array('2026-11-30', array(), '2026-11-30'),
            array(' 2026-11-30 ', array(), '2026-11-30'),
            'rolled-over date' => array('2026-02-30', array(), ''),
            'leap day' => array('2024-02-29', array(), '2024-02-29'),
            'not a leap year' => array('2026-02-29', array(), ''),
            'missing zero' => array('2026-1-5', array(), ''),
            'extra text' => array("2026-11-30' OR 1", array(), ''),
            'wrong format' => array('30/11/2026', array('default' => 'D'), 'D'),
            array('30/11/2026', array('input_format' => 'd/m/Y'), '30/11/2026'),
            array('30/11/2026', array('input_format' => 'd/m/Y', 'output_format' => 'Y-m-d'), '2026-11-30'),
            array('31/04/2026', array('input_format' => 'd/m/Y'), ''),
            array('2026-11-30 14:05', array('input_format' => 'Y-m-d H:i'), '2026-11-30 14:05'),
            array('2026-11-30 25:05', array('input_format' => 'Y-m-d H:i'), ''),
            'min' => array('2019-12-31', array('min' => '2020-01-01', 'default' => 'D'), 'D'),
            'min ok' => array('2020-01-01', array('min' => '2020-01-01'), '2020-01-01'),
            'max' => array('2030-01-01', array('max' => '2029-12-31', 'default' => 'D'), 'D'),
            'max today' => array('2999-01-01', array('max' => 'today', 'default' => 'D'), 'D'),
            'min today' => array('2000-01-01', array('min' => 'today', 'default' => 'D'), 'D'),
            'invalid bound ignored' => array('2026-11-30', array('min' => 'soon'), '2026-11-30'),
        ));
    }
}
