<?php

namespace Ignetic\ExtraModifiers\Tests;

class NotEmptyTest extends ModifierTestCase
{
    public function testEmptyLookingValues()
    {
        foreach (array(
            '', ' ', "\n\t", '&nbsp;', "\u{00A0}", "\u{200B}", '<p>&nbsp;</p>', '<p><br></p>', '<p></p>',
            "<div> </div>\n<p>&#160;</p>", '<!-- note -->', '<p><!-- x --></p>', '<p><strong> </strong></p>',
        ) as $value) {
            $this->assertSame('E', $this->modify('not_empty', $value, array('default' => 'E')), json_encode($value));
        }
    }

    public function testContentIsOutputUnchanged()
    {
        $this->assertCases('not_empty', array(
            array('<p>Hello</p>', array(), '<p>Hello</p>'),
            array(' x ', array(), ' x '),
            array('0', array(), '0'),
            array('&amp;', array(), '&amp;'),
            'image only' => array('<p><img src="a.jpg"></p>', array(), '<p><img src="a.jpg"></p>'),
            'iframe only' => array('<iframe src="x"></iframe>', array(), '<iframe src="x"></iframe>'),
        ));
    }

    public function testParameters()
    {
        $this->assertCases('not_empty', array(
            'html=no keeps tags as content' => array('<p></p>', array('html' => 'no'), '<p></p>'),
            'html=no still treats nbsp as empty' => array('&nbsp; ', array('html' => 'no', 'default' => 'E'), 'E'),
            'allow empty: image alone is empty' => array('<img src="a.jpg">', array('allow' => '', 'default' => 'E'), 'E'),
            'custom allow' => array('<hr>', array('allow' => 'hr'), '<hr>'),
            'imgx is not img' => array('<imgx>', array('default' => 'E'), 'E'),
        ));
    }

    public function testHasContentAlias()
    {
        $this->assertSame('E', $this->modify('has_content', '<p>&nbsp;</p>', array('default' => 'E')));
        $this->assertSame('<p>x</p>', $this->modify('has_content', '<p>x</p>'));
    }

    public function testFallback()
    {
        $this->assertCases('fallback', array(
            array('', array('value' => '10'), '10'),
            array('  ', array('value' => '10'), '10'),
            array('&nbsp;', array('value' => '10'), '10'),
            array('5', array('value' => '10'), '5'),
            array('', array('default' => '10'), '10'),
            'tags count by default' => array('<p></p>', array('value' => 'V'), '<p></p>'),
            'html=yes' => array('<p></p>', array('value' => 'V', 'html' => 'yes'), 'V'),
            array(array(), array('value' => 'V'), 'V'),
        ));
    }
}
