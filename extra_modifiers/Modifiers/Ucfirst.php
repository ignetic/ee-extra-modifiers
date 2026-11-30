<?php

namespace Ignetic\ExtraModifiers\Modifiers;

use Ignetic\ExtraModifiers\Library\CaseFormatter;
use Ignetic\ExtraModifiers\Library\Text;

/**
 * :ucfirst — uppercases the first letter of the text. Leading spaces, quotes and other
 * punctuation are skipped; if the text starts with a digit, nothing changes.
 *
 *   {excerpt:ucfirst}                 "“hello world" gives "“Hello world"
 *   {title:ucfirst force="yes"}       "HELLO World" gives "Hello world"
 *
 * Parameters:
 *   force  "yes" = lowercase the rest of the text first
 */
class Ucfirst extends CaseFormatter
{
    protected function format($value, array $params)
    {
        $force = $this->flag($params, 'force');
        $done = false;

        return Text::mapText($value, function ($piece, $protected) use ($force, &$done) {
            if ($protected) {
                // An entity standing for a letter or digit (&Eacute;) counts as the start
                if (! $done && preg_match('/[\p{L}\p{N}]/u', self::pieceText($piece))) {
                    $done = true;
                }
                return $piece;
            }

            if ($force) {
                $piece = Text::lower($piece);
            }

            if ($done) {
                return $piece;
            }

            $out = '';
            foreach (self::chars($piece) as $char) {
                if (! $done && self::isLetter($char)) {
                    $char = Text::upper($char);
                    $done = true;
                } elseif (! $done && self::isWordChar($char)) {
                    $done = true;
                }
                $out .= $char;
            }

            return $out;
        });
    }
}
