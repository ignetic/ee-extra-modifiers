<?php

namespace Ignetic\ExtraModifiers\Tests;

class StripTagsTest extends ModifierTestCase
{
    public function testStrips()
    {
        $this->assertCases('strip_tags', array(
            array('<p>One</p><p>Two</p>', array(), 'One Two'),
            array('<p>Fish &amp; <strong>chips</strong></p>', array(), 'Fish &amp; chips'),
            array('Line<br>break', array(), 'Line break'),
            array("<ul>\n<li>A</li>\n<li>B</li>\n</ul>", array(), 'A B'),
            'bare less-than survives' => array('x <3 y and a < b', array(), 'x <3 y and a < b'),
            'script content removed' => array('Hi<script>alert(1)</script> there', array(), 'Hi there'),
            'style content removed' => array('<style>p{color:red}</style>Text', array(), 'Text'),
            'unclosed script' => array('Hi<script>alert(1)', array(), 'Hi'),
            'comment' => array('A<!-- secret -->B', array(), 'AB'),
            'inline tags join words' => array('<b>bo</b>ld', array(), 'bold'),
            'attributes with >' => array('<a href="/x" title="a">b">link</a>', array(), 'b">link'),
            array('  spaced   out  ', array(), 'spaced out'),
            array("a\n\nb", array('collapse' => 'no'), "a\n\nb"),
            array('', array(), ''),
        ));
    }

    public function testAllow()
    {
        $this->assertCases('strip_tags', array(
            array('<p>Hi <em class="x">there</em> <b>you</b></p>', array('allow' => 'em'), 'Hi <em>there</em> you'),
            'attributes removed by default' => array('<a href="javascript:alert(1)" onclick="x()">go</a>', array('allow' => 'a'), '<a>go</a>'),
            'keep_attributes' => array('<a href="/shop">go</a>', array('allow' => 'a', 'keep_attributes' => 'yes'), '<a href="/shop">go</a>'),
            'case-insensitive' => array('<EM>x</EM>', array('allow' => 'em'), '<em>x</em>'),
            'script never allowed through content' => array('<script>x</script>', array('allow' => 'script'), ''),
        ));
    }
}
