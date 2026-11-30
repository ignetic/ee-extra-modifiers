<?php

namespace Ignetic\ExtraModifiers\Modifiers;

use Ignetic\ExtraModifiers\Library\CaseFormatter;
use Ignetic\ExtraModifiers\Library\Text;

/**
 * :sentence_case — lowercases the text, then uppercases the first letter of each sentence.
 *
 * A sentence starts at the beginning, after . ! or ? followed by a space or line break,
 * and at a paragraph, heading or list item. Lowercasing loses capitals in names,
 * acronyms and "I"; add force="no" to keep existing capitals and only fix sentence starts.
 * HTML tags, entities and {variables} are left as they are.
 *
 *   {title:sentence_case}               "BIG NEWS. WE'RE OPEN!" gives "Big news. We're open!"
 *   {body:sentence_case force="no"}     "hello. Visit the UK." gives "Hello. Visit the UK."
 *
 * Parameters:
 *   force  "no" = don't lowercase first; default yes
 */
class Sentence_case extends CaseFormatter
{
    protected function format($value, array $params)
    {
        $force = $this->flag($params, 'force', true);

        $start = true;     // the next letter starts a sentence
        $pending = false;  // seen . ! or ?, waiting for a space

        $step = function ($char) use (&$start, &$pending) {
            if ($start) {
                if (self::isLetter($char)) {
                    $start = false;
                    return Text::upper($char);
                }
                if (self::isWordChar($char)) {
                    $start = false;
                }
                return $char;
            }

            if (preg_match('/^[.!?]$/', $char)) {
                $pending = true;
            } elseif ($pending && preg_match('/^[\s\p{Z}]$/u', $char)) {
                $start = true;
                $pending = false;
            } elseif ($pending && preg_match('/^[.!?)\]"\'’”»›]$/u', $char)) {
                // closing quotes and brackets after the full stop: still waiting
            } else {
                $pending = false;
            }

            return $char;
        };

        return Text::mapText($value, function ($piece, $protected) use ($force, $step, &$start, &$pending) {
            if ($protected) {
                if (preg_match('/^<\/?(?:p|div|li|h[1-6]|td|th|blockquote)\b/i', $piece)) {
                    $start = true;
                    $pending = false;
                } elseif (preg_match('/^<br\b/i', $piece)) {
                    $step(' ');
                } else {
                    foreach (self::chars(self::pieceText($piece)) as $char) {
                        $step($char);
                    }
                }
                return $piece;
            }

            if ($force) {
                $piece = Text::lower($piece);
            }

            $out = '';
            foreach (self::chars($piece) as $char) {
                $out .= $step($char);
            }

            return $out;
        });
    }
}
