<?php

namespace Ignetic\ExtraModifiers\Modifiers;

use Ignetic\ExtraModifiers\Library\CaseFormatter;
use Ignetic\ExtraModifiers\Library\Text;

/**
 * :title_case — uppercases the first letter of each word.
 *
 * By default the rest of each word is left alone, so acronyms and names like "UK" and
 * "iPhone" survive. A word starts after a space, hyphen, dash, slash, or opening bracket
 * or quote; apostrophes don't start a word ("o'neil" gives "O'neil").
 * HTML tags, entities and {variables} are left as they are.
 *
 *   {title:title_case}                        "free UK delivery" gives "Free UK Delivery"
 *   {title:title_case force="yes"}            "BIG SUMMER SALE" gives "Big Summer Sale"
 *   {title:title_case small_words="yes"}      "the lord of the rings" gives "The Lord of the Rings"
 *
 * Parameters:
 *   force        "yes" = lowercase the text first
 *   small_words  "yes" = keep a, an, and, as, at, but, by, for, from, in, into, nor, of, on, or,
 *                the, to, vs and with in lower case, except as the first word or after : . ! ?
 */
class Title_case extends CaseFormatter
{
    const SMALL_WORDS = array('a', 'an', 'and', 'as', 'at', 'but', 'by', 'for', 'from', 'in', 'into', 'nor', 'of', 'on', 'or', 'the', 'to', 'vs', 'with');

    protected function format($value, array $params)
    {
        $force = $this->flag($params, 'force');
        $small = $this->flag($params, 'small_words');

        $atWordStart = true;   // the next letter starts a word
        $phraseStart = true;   // the next word starts the text, or follows : . ! ?

        return Text::mapText($value, function ($piece, $protected) use ($force, $small, &$atWordStart, &$phraseStart) {
            if ($protected) {
                $text = self::pieceText($piece);
                if (Text::isSpacePiece($piece)) {
                    $atWordStart = true;
                } elseif ($text !== '') {
                    $atWordStart = self::isDelimiter($text);
                    if (preg_match('/^[:.!?]$/', $text)) {
                        $phraseStart = true;
                    }
                }
                return $piece;
            }

            if ($force) {
                $piece = Text::lower($piece);
            }

            // Words: runs of letters, digits and marks, joined by apostrophes
            $parts = preg_split("/([\\p{L}\\p{N}\\p{M}]+(?:['’][\\p{L}\\p{N}\\p{M}]+)*)/u", $piece, -1, PREG_SPLIT_DELIM_CAPTURE);
            if ($parts === false) {
                return $piece;
            }

            $out = '';
            foreach ($parts as $i => $part) {
                if ($part === '') {
                    continue;
                }

                if ($i % 2 === 0) {
                    // Between words: track whether the next word starts a word or a phrase
                    $chars = self::chars($part);
                    $last = end($chars);
                    $atWordStart = self::isDelimiter($last);
                    if (preg_match('/[:.!?]/', $part)) {
                        $phraseStart = true;
                    }
                    $out .= $part;
                    continue;
                }

                if ($atWordStart) {
                    if ($small && ! $phraseStart && in_array(Text::lower($part), self::SMALL_WORDS, true)) {
                        $part = Text::lower($part);
                    } else {
                        $part = self::upperFirst($part);
                    }
                }
                $phraseStart = false;
                $atWordStart = false;
                $out .= $part;
            }

            return $out;
        });
    }
}
