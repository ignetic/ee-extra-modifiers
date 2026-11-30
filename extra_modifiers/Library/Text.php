<?php

namespace Ignetic\ExtraModifiers\Library;

/**
 * String helpers shared by the modifiers. Multibyte-safe (UTF-8) where mbstring is available.
 */
class Text
{
    /**
     * Pieces that formatters leave untouched: HTML comments, tags, entities and {ee_variables}.
     */
    const PROTECTED_PATTERN = '/(<!--.*?-->|<[^>]*>|&(?:[a-zA-Z][a-zA-Z0-9]{1,31}|#[0-9]{1,7}|#[xX][0-9a-fA-F]{1,6});|\{[a-zA-Z0-9_:\-]+\})/su';

    /**
     * Invisible characters that count as empty: Unicode whitespace and separators,
     * zero-width characters, the word joiner, the byte-order mark and the soft hyphen.
     */
    const BLANK_PATTERN = '/[\s\p{Z}\x{200B}-\x{200D}\x{2060}\x{FEFF}\x{00AD}]+/u';

    public static function decodeAndTrim($value)
    {
        return trim(html_entity_decode((string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }

    public static function length($value)
    {
        return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
    }

    public static function lower($value)
    {
        return function_exists('mb_strtolower') ? mb_strtolower($value, 'UTF-8') : strtolower($value);
    }

    public static function upper($value)
    {
        return function_exists('mb_strtoupper') ? mb_strtoupper($value, 'UTF-8') : strtoupper($value);
    }

    /**
     * Whether a value has no visible content.
     *
     * @param string $value
     * @param bool   $html        Treat markup as empty: comments and tags are removed first
     * @param array  $contentTags Tags that count as content on their own (an image-only field isn't empty)
     */
    public static function isBlank($value, $html = true, array $contentTags = array())
    {
        $value = (string) $value;

        if ($html) {
            $value = preg_replace('/<!--.*?-->/s', '', $value);

            $names = array_filter(array_map(function ($tag) {
                return preg_replace('/[^a-z0-9-]/', '', strtolower($tag));
            }, $contentTags));
            if ($names && preg_match('/<(?:' . implode('|', $names) . ')(?=[\s\/>])/i', $value)) {
                return false;
            }

            $value = strip_tags($value);
        }

        $value = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $stripped = preg_replace(self::BLANK_PATTERN, '', $value);

        // Invalid UTF-8 makes the /u pattern fail: fall back to a plain trim
        if ($stripped === null) {
            $stripped = trim($value);
        }

        return $stripped === '';
    }

    /**
     * Apply $callback to the text between protected pieces (tags, entities, comments, {variables}).
     *
     * The callback receives ($piece, $isProtected) and returns the replacement; protected
     * pieces are always kept as they are, but the callback still sees them so it can track
     * state (for example, whether the next letter starts a word).
     */
    public static function mapText($value, callable $callback)
    {
        $pieces = preg_split(self::PROTECTED_PATTERN, (string) $value, -1, PREG_SPLIT_DELIM_CAPTURE);

        // Invalid UTF-8: leave the value alone rather than risk mangling it
        if ($pieces === false) {
            return (string) $value;
        }

        $out = '';
        foreach ($pieces as $i => $piece) {
            if ($piece === '') {
                continue;
            }
            $protected = ($i % 2) === 1;
            $result = $callback($piece, $protected);
            $out .= $protected ? $piece : $result;
        }

        return $out;
    }

    /**
     * Whether a protected piece reads as a space (a non-breaking space entity or a line-break tag).
     */
    public static function isSpacePiece($piece)
    {
        return (bool) preg_match('/^(?:&nbsp;|&#160;|&#x0*a0;|<br\b[^>]*>|<\/?(?:p|div|li|h[1-6]|td|th|tr|blockquote)\b[^>]*>)$/i', $piece);
    }

    /**
     * Split text into characters, treating each HTML entity (&amp;) as one character,
     * so cutting text never leaves half an entity. Invalid UTF-8 gives bytes.
     */
    public static function tokens($value)
    {
        if (preg_match_all('/&(?:[a-zA-Z][a-zA-Z0-9]{1,31}|#[0-9]{1,7}|#[xX][0-9a-fA-F]{1,6});|./su', (string) $value, $m) === false) {
            return str_split((string) $value);
        }

        return $m[0];
    }

    /**
     * Encode text for HTML output: & < > " ' as entities, and braces as &#123; &#125;
     * so the output can't become an EE tag.
     */
    public static function escape($value)
    {
        return str_replace(
            array('{', '}'),
            array('&#123;', '&#125;'),
            htmlspecialchars((string) $value, ENT_QUOTES | ENT_HTML5 | ENT_SUBSTITUTE, 'UTF-8')
        );
    }
}
