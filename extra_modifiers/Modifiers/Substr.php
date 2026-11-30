<?php

namespace Ignetic\ExtraModifiers\Modifiers;

use Ignetic\ExtraModifiers\Library\Formatter;
use Ignetic\ExtraModifiers\Library\Text;

/**
 * :substr — part of the text, by character position.
 *
 * Counts characters, not bytes, so accented and non-Latin letters aren't cut in half,
 * and an HTML entity such as &amp; counts as one character. For text with tags, chain
 * :strip_tags first.
 *
 *   {title:substr length="1"}                   first letter, for A–Z indexes
 *   {code:substr start="-4"}                    last four characters
 *
 * Parameters:
 *   start   where to start, from 0; a negative number counts from the end. Default 0
 *   length  how many characters; a negative number leaves that many off the end. Default the rest
 */
class Substr extends Formatter
{
    protected function format($value, array $params)
    {
        $start = $this->intParam($params, 'start');
        $length = $this->intParam($params, 'length');

        return implode('', array_slice(Text::tokens($value), $start === null ? 0 : $start, $length));
    }
}
