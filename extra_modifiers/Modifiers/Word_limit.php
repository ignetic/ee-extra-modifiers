<?php

namespace Ignetic\ExtraModifiers\Modifiers;

use Ignetic\ExtraModifiers\Library\Formatter;

/**
 * :word_limit — shortens text to a number of words, adding "…" when it cuts.
 *
 * HTML tags are removed first (as :strip_tags does), because cutting HTML part-way
 * would leave tags unclosed. Entities such as &amp; are kept whole.
 *
 *   {summary:word_limit words="30"}
 *   {body:word_limit words="50" end="&#32;[more]"}
 *
 * Parameters:
 *   words  how many words to keep; default 30
 *   end    added after the last word when the text was cut; default "…".
 *          EE trims parameters, so write a leading space as &#32;
 */
class Word_limit extends Formatter
{
    protected function format($value, array $params)
    {
        $limit = $this->intParam($params, 'words');
        $limit = ($limit === null || $limit < 1) ? 30 : $limit;
        $end = $this->param($params, 'end', '…');
        $end = str_replace('&#32;', ' ', $end);

        $text = Strip_tags::strip($value);
        if ($text === '') {
            return '';
        }

        $words = preg_split('/\s+/u', $text);
        if ($words === false) {
            $words = preg_split('/\s+/', $text);
        }

        if (count($words) <= $limit) {
            return $text;
        }

        // Drop trailing punctuation from the last word kept, so "word,…" reads "word…"
        $kept = implode(' ', array_slice($words, 0, $limit));
        $kept = preg_replace('/[\s,;:\-–—]+$/u', '', $kept);

        return $kept . $end;
    }
}
