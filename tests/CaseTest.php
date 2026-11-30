<?php

namespace Ignetic\ExtraModifiers\Tests;

class CaseTest extends ModifierTestCase
{
    public function testLowercaseAndUppercase()
    {
        $this->assertCases('lowercase', array(
            array('Café ÉCLAIR', array(), 'café éclair'),
            array('<A HREF="/X">LINK</A> &AMP; {FILEDIR_1}', array(), '<A HREF="/X">link</A> &AMP; {FILEDIR_1}'),
            array('ΑΘΗΝΑ', array(), 'αθηνα'),
        ));
        $this->assertCases('uppercase', array(
            array('Fish &amp; chips', array(), 'FISH &amp; CHIPS'),
            array('<a href="/shop">shop</a> {filedir_1}x.jpg', array(), '<a href="/shop">SHOP</a> {filedir_1}X.JPG'),
            array('straße', array(), 'STRASSE'),
            array('rock&#039;n&nbsp;roll', array(), 'ROCK&#039;N&nbsp;ROLL'),
        ));
    }

    public function testUcfirst()
    {
        $this->assertCases('ucfirst', array(
            array('hello world', array(), 'Hello world'),
            array('“hello”', array(), '“Hello”'),
            array('  <p><em>hello</em></p>', array(), '  <p><em>Hello</em></p>'),
            array('3 apples', array(), '3 apples'),
            array('éclair', array(), 'Éclair'),
            array('HELLO World', array('force' => 'yes'), 'Hello world'),
            array('', array(), ''),
        ));
    }

    public function testTitleCase()
    {
        $this->assertCases('title_case', array(
            array('free UK delivery', array(), 'Free UK Delivery'),
            array('iPhone cases', array(), 'IPhone Cases'),
            array("o'neil and sons", array(), "O'neil And Sons"),
            array('anglo-saxon (early) art/craft', array(), 'Anglo-Saxon (Early) Art/Craft'),
            array('BIG SUMMER SALE', array('force' => 'yes'), 'Big Summer Sale'),
            array('the lord of the rings', array('small_words' => 'yes'), 'The Lord of the Rings'),
            array('war and peace: a novel of the age', array('small_words' => 'yes'), 'War and Peace: A Novel of the Age'),
            array('<a href="/x">hello</a> world', array(), '<a href="/x">Hello</a> World'),
            array('fish&nbsp;chips', array(), 'Fish&nbsp;Chips'),
            array('rock&#039;n roll', array(), 'Rock&#039;n Roll'),
            array('<b>he</b>llo', array(), '<b>He</b>llo'),
            array('e.g. this', array(), 'E.g. This'),
            array('élan vital', array(), 'Élan Vital'),
        ));
    }

    public function testSentenceCase()
    {
        $this->assertCases('sentence_case', array(
            array("BIG NEWS. WE'RE OPEN!", array(), "Big news. We're open!"),
            array('hello. Visit the UK.', array('force' => 'no'), 'Hello. Visit the UK.'),
            array('one? two! three... four', array(), 'One? Two! Three... Four'),
            array('he said "stop." then left', array(), 'He said "stop." Then left'),
            array('<p>FIRST</p><p>SECOND</p>', array(), '<p>First</p><p>Second</p>'),
            array('end.<br>next', array(), 'End.<br>Next'),
            array('line<br>more', array(), 'Line<br>more'),
            array('version 2.5 is out', array(), 'Version 2.5 is out'),
            array('“QUOTED START”', array(), '“Quoted start”'),
            array('<a href="/X">LINK</a>. NEXT', array(), '<a href="/X">Link</a>. Next'),
        ));
    }

    public function testInvalidUtf8IsLeftAlone()
    {
        $bad = "abc\xFF";
        $this->assertSame($bad, $this->modify('uppercase', $bad));
        $this->assertSame($bad, $this->modify('title_case', $bad));
    }
}
