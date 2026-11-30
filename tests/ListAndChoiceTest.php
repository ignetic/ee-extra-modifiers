<?php

namespace Ignetic\ExtraModifiers\Tests;

class ListAndChoiceTest extends ModifierTestCase
{
    public function testOneOf()
    {
        $p = array('values' => 'title|entry_date', 'default' => 'entry_date');
        $this->assertCases('one_of', array(
            array('title', $p, 'title'),
            'outputs the listed spelling' => array('TITLE', $p, 'title'),
            array(' entry_date ', $p, 'entry_date'),
            'sql injection' => array('title; DROP TABLE exp_members', $p, 'entry_date'),
            'partial' => array('tit', $p, 'entry_date'),
            'encoded' => array('ti&#116;le', $p, 'title'),
            array('', $p, 'entry_date'),
            'case sensitive' => array('Title', $p + array('case_sensitive' => 'yes'), 'entry_date'),
            'no list' => array('title', array('default' => 'D'), 'D'),
            'spaces in list' => array('desc', array('values' => ' asc | desc '), 'desc'),
            'unicode case' => array('ÉTÉ', array('values' => 'été'), 'été'),
        ));
    }

    public function testIntegerList()
    {
        $this->assertCases('integer_list', array(
            array('1|2|3', array(), '1|2|3'),
            array('1, 2 ,3', array(), '1|2|3'),
            array('1,2,3', array('output_separator' => ','), '1,2,3'),
            'empty items ignored' => array('1,,2,', array(), '1|2'),
            array('007|+8', array(), '7|8'),
            'one bad item rejects' => array("1|2' OR 1=1", array('default' => '0'), '0'),
            'encoded quote' => array('1|2&#039;', array('default' => '0'), '0'),
            'drop' => array("1|x|2' OR 1|3", array('invalid' => 'drop'), '1|3'),
            'drop all' => array('a|b', array('invalid' => 'drop', 'default' => 'D'), 'D'),
            'only separators' => array('|,|', array('default' => 'D'), 'D'),
            'max_items' => array('1|2|3', array('max_items' => '2', 'default' => 'D'), 'D'),
            'max_items ok' => array('1|2', array('max_items' => '2'), '1|2'),
            'unique' => array('3|1|3|1', array('unique' => 'yes'), '3|1'),
            'unsigned' => array('1|-2', array('unsigned' => 'yes', 'default' => 'D'), 'D'),
            'range' => array('1|600', array('max' => '500', 'invalid' => 'drop'), '1'),
            'custom separator' => array('1 2 3', array('separator' => ' '), '1|2|3'),
            'decimal item' => array('1|2.5', array('default' => 'D'), 'D'),
            'array' => array(array(1, 2), array('default' => 'D'), 'D'),
        ));
    }

    public function testSlug()
    {
        $this->assertCases('slug', array(
            array('my-entry_2', array(), 'my-entry_2'),
            array('My-Entry', array(), 'My-Entry'),
            array('My-Entry', array('lowercase' => 'yes'), ''),
            array('my entry', array(), ''),
            array("my-entry'", array(), ''),
            array('my-entry&#039;', array(), ''),
            array('../etc/passwd', array(), ''),
            array('café', array(), ''),
            array('file.pdf', array(), ''),
            array('file.pdf', array('dots' => 'yes'), 'file.pdf'),
            array('a..b', array('dots' => 'yes'), ''),
            array('.hidden', array('dots' => 'yes'), ''),
            array('end.', array('dots' => 'yes'), ''),
            array("slug\nx", array(), ''),
            array(str_repeat('a', 201), array('max_length' => '200', 'default' => 'D'), 'D'),
        ));
    }
}
