<?php

namespace Ignetic\ExtraModifiers\Modifiers;

use Ignetic\ExtraModifiers\Library\CaseFormatter;
use Ignetic\ExtraModifiers\Library\Text;

/**
 * :lowercase — converts text to lower case, including accented and non-Latin letters.
 * HTML tags, entities and {variables} are left as they are.
 *
 *   {title:lowercase}      "Café ÉCLAIR" gives "café éclair"
 */
class Lowercase extends CaseFormatter
{
    protected function format($value, array $params)
    {
        return Text::mapText($value, function ($piece, $protected) {
            return $protected ? $piece : Text::lower($piece);
        });
    }
}
