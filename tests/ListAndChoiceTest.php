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
            'values_separator' => array('medium', array('values' => 'small, medium, large', 'values_separator' => ','), 'medium'),
            'pipe not a separator then' => array('a|b', array('values' => 'a|b,c', 'values_separator' => ','), 'a|b'),
        ));
    }

    public function testOneOfList()
    {
        $p = array('values' => 'red|green|blue');
        $this->assertCases('one_of_list', array(
            array('red,BLUE', $p, 'red|blue'),
            array('red|green', $p, 'red|green'),
            'quoted for sql' => array('red,blue', $p + array('output_separator' => ',', 'quote' => 'single'), "'red','blue'"),
            'double quotes' => array('red', $p + array('quote' => 'double'), '"red"'),
            'one bad item rejects' => array("red,blue') OR 1=1 --", $p + array('default' => 'D'), 'D'),
            'encoded quote' => array('red&#039;', $p + array('default' => 'D'), 'D'),
            'drop' => array('red,pink,blue', $p + array('invalid' => 'drop'), 'red|blue'),
            'drop all' => array('pink', $p + array('invalid' => 'drop', 'default' => 'D'), 'D'),
            'unique' => array('red,RED,blue', $p + array('unique' => 'yes'), 'red|blue'),
            'max_items' => array('red,green,blue', $p + array('max_items' => '2', 'default' => 'D'), 'D'),
            'case_sensitive' => array('Red', $p + array('case_sensitive' => 'yes', 'default' => 'D'), 'D'),
            'custom input separator' => array('red;blue', $p + array('separator' => ';'), 'red|blue'),
            'values_separator' => array('a b', array('values' => 'a b,c', 'values_separator' => ',', 'separator' => '|'), 'a b'),
            'empty' => array(' , ', $p + array('default' => 'D'), 'D'),
            'quote char in a listed value is doubled' => array("it's", array('values' => "it's", 'quote' => 'single'), "'it''s'"),
        ));
    }

    public function testRandom()
    {
        $items = array('a', 'b', 'c', 'd');
        $seen = array();
        for ($i = 0; $i < 200; $i++) {
            $pick = $this->modify('random', 'a|b| c |d');
            $this->assertContains($pick, $items);
            $seen[$pick] = true;
        }
        $this->assertCount(4, $seen, 'every item gets picked eventually');

        $three = explode('|', $this->modify('random', 'a|b|c|d', array('count' => '3')));
        $this->assertCount(3, $three);
        $this->assertCount(3, array_unique($three), 'no repeats');

        $all = explode(',', $this->modify('random', 'a,b,c', array('separator' => ',', 'count' => '10', 'output_separator' => ',')));
        sort($all);
        $this->assertSame(array('a', 'b', 'c'), $all, 'count above the list size gives the whole list');

        $this->assertSame("'x'", $this->modify('random', 'x', array('quote' => 'single')));
        $this->assertSame('only', $this->modify('random', 'only'));
        $this->assertSame('', $this->modify('random', ''));
        $this->assertSame('', $this->modify('random', ' | | '));
        $this->assertSame('', $this->modify('random', array('a')));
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
            'quoted' => array('1,2', array('output_separator' => ',', 'quote' => 'single'), "'1','2'"),
            'quoted double' => array('1', array('quote' => 'double'), '"1"'),
            'unknown quote ignored' => array('1|2', array('quote' => 'backtick'), '1|2'),
            'entity spaces in output_separator' => array('1,2', array('output_separator' => ',&#32;'), '1, 2'),
            'word separator' => array('1,2', array('output_separator' => '&#32;and&#32;'), '1 and 2'),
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
