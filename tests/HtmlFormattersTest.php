<?php

namespace Ignetic\ExtraModifiers\Tests;

use Ignetic\ExtraModifiers\Modifiers\Encode_email;

class HtmlFormattersTest extends ModifierTestCase
{
    public function testBase64()
    {
        $this->assertSame('SGVsbG8=', $this->modify('base64_encode', 'Hello'));
        $this->assertSame('YWI-Lw', $this->modify('base64_encode', 'ab>/', array('url_safe' => 'yes')));
        $this->assertCases('base64_decode', array(
            array('SGVsbG8=', array(), 'Hello'),
            array('YWI-Lw', array('url_safe' => 'yes'), 'ab&gt;/'),
            'escaped by default' => array(base64_encode('<b>{exp:x}</b> & \''), array(), '&lt;b&gt;&#123;exp:x&#125;&lt;/b&gt; &amp; &apos;'),
            'raw' => array(base64_encode('<b>x</b>'), array('raw' => 'yes'), '<b>x</b>'),
            'invalid' => array('***', array('default' => 'D'), 'D'),
            'invalid utf-8 substituted' => array(base64_encode("a\xFFb"), array(), "a\u{FFFD}b"),
        ));
    }

    public function testNl2br()
    {
        $this->assertCases('nl2br', array(
            array("a\nb", array(), "a<br>\nb"),
            array("a\r\nb\rc", array(), "a<br>\nb<br>\nc"),
            array("<b>{x}</b>\n&", array(), "&lt;b&gt;&#123;x&#125;&lt;/b&gt;<br>\n&amp;"),
            array("<b>x</b>\ny", array('escape' => 'no', 'xhtml' => 'yes'), "<b>x</b><br />\ny"),
        ));
    }

    public function testHighlight()
    {
        $this->assertCases('highlight', array(
            array('Red lamp and red chair', array('phrase' => 'red'), '<mark>Red</mark> lamp and <mark>red</mark> chair'),
            array('Red lamp, blue lamps', array('phrase' => 'lamp lamps'), 'Red <mark>lamp</mark>, blue <mark>lamps</mark>'),
            array('a red lamp', array('phrase' => 'red lamp', 'exact' => 'yes'), 'a <mark>red lamp</mark>'),
            'short words ignored' => array('a cat', array('phrase' => 'a cat'), 'a <mark>cat</mark>'),
            'tags untouched' => array('<a href="/red">red</a>', array('phrase' => 'red href'), '<a href="/red"><mark>red</mark></a>'),
            'unicode' => array('Éclair', array('phrase' => 'éclair'), '<mark>Éclair</mark>'),
            'phrase from request cannot add html' => array('x <y', array('phrase' => '<script>'), 'x <y'),
            'regex characters' => array('a.b and axb', array('phrase' => 'a.b', 'exact' => 'yes'), '<mark>a.b</mark> and axb'),
            'custom tag and class' => array('red', array('phrase' => 'red', 'tag' => 'strong', 'class' => 'hit"x'), '<strong class="hitx">red</strong>'),
            'tag not allowed' => array('red', array('phrase' => 'red', 'tag' => 'script'), '<mark>red</mark>'),
            'empty phrase' => array('red', array(), 'red'),
        ));
    }

    public function testExternalLinks()
    {
        $_SERVER['HTTP_HOST'] = 'mysite.com';
        $this->assertCases('external_links', array(
            array('<a href="https://other.com">o</a>', array(), '<a href="https://other.com" target="_blank" rel="noopener noreferrer">o</a>'),
            array('<a href="//other.com/x">o</a>', array('target' => ''), '<a href="//other.com/x" rel="noopener noreferrer">o</a>'),
            'own site' => array('<a href="https://mysite.com/x">m</a>', array(), '<a href="https://mysite.com/x">m</a>'),
            'relative' => array('<a href="/x">r</a>', array(), '<a href="/x">r</a>'),
            'mailto' => array('<a href="mailto:a@b.com">e</a>', array(), '<a href="mailto:a@b.com">e</a>'),
            'existing target kept, rel merged' => array("<a href='https://o.com' target='_self' rel='nofollow'>t</a>", array('class' => 'ext'), "<a href='https://o.com' target='_self' rel=\"nofollow noopener noreferrer\" class=\"ext\">t</a>"),
            'domains' => array('<a href="https://shop.mysite.org">s</a>', array('domains' => '*.mysite.org'), '<a href="https://shop.mysite.org">s</a>'),
            'own site with port' => array('<a href="https://mysite.com:443/x">m</a>', array(), '<a href="https://mysite.com:443/x">m</a>'),
            'own site in user info' => array('<a href="https://evil.com@mysite.com/">m</a>', array(), '<a href="https://evil.com@mysite.com/">m</a>'),
            'no href' => array('<a name="x">n</a>', array(), '<a name="x">n</a>'),
            'userinfo trick' => array('<a href="https://mysite.com@evil.com">e</a>', array('rel' => 'nofollow', 'target' => ''), '<a href="https://mysite.com@evil.com" rel="nofollow">e</a>'),
        ));
        unset($_SERVER['HTTP_HOST']);
    }

    public function testEncodeEmail()
    {
        $plain = 'a@b.com';
        $enc = Encode_email::encode($plain);
        $this->assertSame('&#x61;&#64;&#x62;&#46;&#x63;&#111;&#x6d;', $enc);
        $this->assertSame($plain, html_entity_decode($enc));

        $this->assertCases('encode_email', array(
            array('Write to a@b.com today', array(), "Write to $enc today"),
            array('<a href="mailto:a@b.com">a@b.com</a>', array(), '<a href="' . Encode_email::encode('mailto:a@b.com') . '">' . $enc . '</a>'),
            array('Mail a@b.com', array('link' => 'yes'), 'Mail <a href="' . Encode_email::encode('mailto:') . $enc . '">' . $enc . '</a>'),
            'already linked not double-linked' => array('<a href="/c">a@b.com</a>', array('link' => 'yes'), '<a href="/c">' . $enc . '</a>'),
            'no email' => array('No address here', array(), 'No address here'),
        ));
    }
}
