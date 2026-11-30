<?php

namespace Ignetic\ExtraModifiers\Modifiers;

use Ignetic\ExtraModifiers\Library\CaseFormatter;
use Ignetic\ExtraModifiers\Library\Text;

/**
 * :uppercase — converts text to upper case, including accented and non-Latin letters.
 * HTML tags, entities and {variables} are left as they are, so &amp; and links survive.
 *
 *   {title:uppercase}      "Fish &amp; chips" gives "FISH &amp; CHIPS"
 */
class Uppercase extends CaseFormatter
{
    protected function format($value, array $params)
    {
        return Text::mapText($value, function ($piece, $protected) {
            return $protected ? $piece : Text::upper($piece);
        });
    }
}
