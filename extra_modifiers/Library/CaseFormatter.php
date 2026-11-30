<?php

namespace Ignetic\ExtraModifiers\Library;

/**
 * Base class for the case modifiers. Only text is changed: HTML tags, entities, comments
 * and {ee_variables} are left exactly as they are, so links, &amp; and {filedir_1} survive.
 */
abstract class CaseFormatter extends Formatter
{
    /**
     * Characters after which a word starts: whitespace, hyphens and dashes, slashes,
     * and opening brackets and quotes.
     */
    const WORD_DELIMITERS = '/^[\s\p{Z}\-\/\(\[\{"“‘«‹\x{2013}\x{2014}]$/u';

    protected static function isDelimiter($char)
    {
        return (bool) preg_match(self::WORD_DELIMITERS, $char);
    }

    protected static function isLetter($char)
    {
        return (bool) preg_match('/^\p{L}$/u', $char);
    }

    protected static function isWordChar($char)
    {
        return (bool) preg_match('/^[\p{L}\p{N}\p{M}]$/u', $char);
    }

    /**
     * Uppercase the first letter of a word; the rest is left alone.
     */
    protected static function upperFirst($word)
    {
        if (! function_exists('mb_substr')) {
            return ucfirst($word);
        }

        return Text::upper(mb_substr($word, 0, 1, 'UTF-8')) . mb_substr($word, 1, null, 'UTF-8');
    }

    /**
     * Split a string into UTF-8 characters; invalid UTF-8 gives bytes.
     */
    protected static function chars($value)
    {
        $chars = preg_split('//u', $value, -1, PREG_SPLIT_NO_EMPTY);

        return $chars === false ? str_split($value) : $chars;
    }

    /**
     * The text an entity stands for, or '' for a tag, comment or {variable}.
     */
    protected static function pieceText($piece)
    {
        if ($piece !== '' && $piece[0] === '&') {
            return html_entity_decode($piece, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }

        return '';
    }
}
