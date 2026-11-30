<?php

namespace Ignetic\ExtraModifiers\Modifiers;

use Ignetic\ExtraModifiers\Library\Formatter;

/**
 * :word_count — counts the words in the text, or gives a reading time in minutes.
 *
 * HTML tags are ignored. A word is a run of letters and digits, which may contain
 * apostrophes and hyphens ("don't", "well-known"), in any script.
 *
 *   {body:word_count}                                    842
 *   {body:word_count per_minute="200"} min read          5 min read
 *
 * Parameters:
 *   per_minute  give minutes to read at this many words a minute instead (rounded up, at least 1)
 */
class Word_count extends Formatter
{
    protected function format($value, array $params)
    {
        $text = html_entity_decode(Strip_tags::strip($value), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $count = preg_match_all("/[\\p{L}\\p{N}\\p{M}]+(?:['’\\-][\\p{L}\\p{N}\\p{M}]+)*/u", $text);
        if ($count === false) {
            $count = str_word_count($text);
        }

        $perMinute = $this->intParam($params, 'per_minute');
        if ($perMinute !== null && $perMinute > 0) {
            return (string) max(1, (int) ceil($count / $perMinute));
        }

        return (string) $count;
    }
}
