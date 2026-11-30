<?php

namespace Ignetic\ExtraModifiers\Tests;

class FormatGuardsTest extends ModifierTestCase
{
    public function testSafeUrlAccepts()
    {
        $this->assertCases('safe_url', array(
            array('https://example.com', array(), 'https://example.com'),
            array('http://example.com/shop?page=2&sort=title#top', array(), 'http://example.com/shop?page=2&sort=title#top'),
            array('https://sub.example.co.uk:8443/a/b%20c', array(), 'https://sub.example.co.uk:8443/a/b%20c'),
            array('HTTPS://EXAMPLE.COM/', array(), 'HTTPS://EXAMPLE.COM/'),
            array('https://[2001:db8::1]/', array(), 'https://[2001:db8::1]/'),
            'entity-encoded ampersand' => array('https://example.com/?a=1&amp;b=2', array(), 'https://example.com/?a=1&b=2'),
        ));
    }

    public function testSafeUrlRejects()
    {
        $this->assertCases('safe_url', array(
            'javascript' => array('javascript:alert(1)', array(), ''),
            'javascript mixed case' => array('JaVaScRiPt:alert(1)', array(), ''),
            'encoded javascript' => array('&#106;avascript:alert(1)', array(), ''),
            'data' => array('data:text/html;base64,PHNjcmlwdD4=', array(), ''),
            'ftp' => array('ftp://example.com', array(), ''),
            'protocol-relative' => array('//evil.com', array('relative' => 'yes'), ''),
            'backslash relative' => array('/\\evil.com', array('relative' => 'yes'), ''),
            'userinfo' => array('https://good.com@evil.com/', array(), ''),
            'user and password' => array('https://u:p@example.com/', array(), ''),
            'quote' => array('https://example.com/"onmouseover="x', array(), ''),
            'apostrophe' => array("https://example.com/'x", array(), ''),
            'angle bracket' => array('https://example.com/<script>', array(), ''),
            'space' => array('https://exa mple.com', array(), ''),
            'newline' => array("https://example.com/\nx", array(), ''),
            'braces' => array('https://example.com/{exp:x}', array(), ''),
            'no host' => array('https:///path', array(), ''),
            'missing slashes' => array('https:evil.com', array(), ''),
            'bad percent' => array('https://example.com/%zz', array(), ''),
            'bad host' => array('https://-bad-.com/', array(), ''),
            'unicode host' => array('https://exämple.com/', array(), ''),
            'relative not allowed by default' => array('/shop', array('default' => 'D'), 'D'),
        ));
    }

    public function testSafeUrlParameters()
    {
        $d = array('domains' => 'example.com|*.shop.com', 'default' => 'D');
        $this->assertCases('safe_url', array(
            array('/shop?page=2', array('relative' => 'yes'), '/shop?page=2'),
            array('https://example.com/x', $d, 'https://example.com/x'),
            array('https://www.example.com/x', $d, 'D'),
            array('https://a.shop.com/', $d, 'https://a.shop.com/'),
            array('https://shop.com/', $d, 'D'),
            array('https://evilshop.com/', $d, 'D'),
            array('https://example.com.evil.com/', $d, 'D'),
            array('/local', $d + array('relative' => 'yes'), '/local'),
            array('ftp://example.com/f', array('schemes' => 'ftp|https'), 'ftp://example.com/f'),
            array('http://example.com/', array('schemes' => 'https', 'default' => 'D'), 'D'),
        ));
    }

    public function testUuid()
    {
        $this->assertCases('uuid', array(
            array('123e4567-e89b-12d3-a456-426614174000', array(), '123e4567-e89b-12d3-a456-426614174000'),
            array('123E4567-E89B-12D3-A456-426614174000', array(), '123e4567-e89b-12d3-a456-426614174000'),
            array('f47ac10b-58cc-4372-a567-0e02b2c3d479', array('version' => '4'), 'f47ac10b-58cc-4372-a567-0e02b2c3d479'),
            array('123e4567-e89b-12d3-a456-426614174000', array('version' => '4', 'default' => 'D'), 'D'),
            array('123e4567e89b12d3a456426614174000', array(), ''),
            array('{123e4567-e89b-12d3-a456-426614174000}', array(), ''),
            array('123e4567-e89b-12d3-a456-42661417400g', array(), ''),
            array("123e4567-e89b-12d3-a456-426614174000' OR 1", array(), ''),
        ));
    }

    public function testHexColor()
    {
        $this->assertCases('hex_color', array(
            array('#FFF', array(), '#fff'),
            array('1A2B3C', array(), '#1a2b3c'),
            array('#1a2b3c', array('hash' => 'no'), '1a2b3c'),
            array('#fff8', array(), ''),
            array('#fff8', array('alpha' => 'yes'), '#fff8'),
            array('#11223344', array('alpha' => 'yes'), '#11223344'),
            array('#12345', array('alpha' => 'yes'), ''),
            array('red', array(), ''),
            array('#ggg', array(), ''),
            array('#fff;background:url(x)', array(), ''),
            array('##fff', array(), ''),
        ));
    }

    public function testIp()
    {
        $this->assertCases('ip', array(
            array('192.168.1.10', array(), '192.168.1.10'),
            array('2001:db8::1', array(), '2001:db8::1'),
            array('8.8.8.8', array('public' => 'yes'), '8.8.8.8'),
            array('192.168.1.10', array('public' => 'yes', 'default' => 'D'), 'D'),
            array('127.0.0.1', array('public' => 'yes', 'default' => 'D'), 'D'),
            array('2001:db8::1', array('version' => '4', 'default' => 'D'), 'D'),
            array('8.8.8.8', array('version' => '6', 'default' => 'D'), 'D'),
            array('256.1.1.1', array(), ''),
            array('1.2.3', array(), ''),
            array("8.8.8.8' OR 1", array(), ''),
        ));
    }

    public function testCharset()
    {
        $this->assertCases('charset', array(
            array('Hello World 2', array('allow' => 'alpha|digits|space'), 'Hello World 2'),
            array('Hello, World', array('allow' => 'alpha|space'), ''),
            array('Hello, World', array('allow' => 'alpha|space|comma'), 'Hello, World'),
            array('REF-1234', array('allow' => 'alnum|dash'), 'REF-1234'),
            array("tab\there", array('allow' => 'alpha|space'), ''),
            array('café', array('allow' => 'alpha'), ''),
            array('café Жук', array('allow' => 'alpha|space', 'unicode' => 'yes'), 'café Жук'),
            array("O'Neil", array('allow' => 'alpha'), ''),
            array("O'Neil", array('allow' => 'alpha', 'extra' => "'"), "O'Neil"),
            array('a@b+c', array('allow' => 'alpha', 'extra' => '@+'), 'a@b+c'),
            'extra is literal, not a range' => array('b', array('allow' => '', 'extra' => 'a-c'), ''),
            'no allow' => array('abc', array('default' => 'D'), 'D'),
            'unknown class ignored' => array('abc', array('allow' => 'letters|alpha'), 'abc'),
            'encoded quote' => array('a&#039;b', array('allow' => 'alpha'), ''),
            array('file_name.txt', array('allow' => 'alnum|underscore|dot'), 'file_name.txt'),
        ));
    }

    public function testBase64()
    {
        $this->assertCases('base64', array(
            array('SGVsbG8=', array(), 'SGVsbG8='),
            array('SGVsbG8gV29ybGQ=', array(), 'SGVsbG8gV29ybGQ='),
            array('YWJj', array(), 'YWJj'),
            array('YWI+Lw==', array(), 'YWI+Lw=='),
            'missing padding' => array('SGVsbG8', array(), ''),
            'bad character' => array('SGVs*G8=', array(), ''),
            'padding in the middle' => array('SG=sbG8=', array(), ''),
            'url-safe chars in standard' => array('YWI-Lw==', array(), ''),
            array('YWI-Lw', array('url_safe' => 'yes'), 'YWI-Lw'),
            array('SGVsbG8', array('url_safe' => 'yes'), 'SGVsbG8'),
            array('SGVsbG8=', array('url_safe' => 'yes'), 'SGVsbG8='),
            array('YWI+Lw', array('url_safe' => 'yes'), ''),
            'impossible length' => array('A', array('url_safe' => 'yes'), ''),
            array("SGVsbG8=' OR 1", array(), ''),
        ));
    }
}
