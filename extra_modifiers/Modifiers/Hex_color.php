<?php

namespace Ignetic\ExtraModifiers\Modifiers;

use Ignetic\ExtraModifiers\Library\Guard;

/**
 * :hex_color — outputs the value only when it is a hex colour such as #fff or #1a2b3c; otherwise a fallback.
 *
 * The # is optional in the input. The output is lower case with a #, so it can go
 * straight into a style attribute.
 *
 *   <div style="background: {embed:bg:hex_color default='#ffffff'}">
 *   {get:c:hex_color alpha="yes" hash="no"}
 *
 * Parameters (plus default, min_length and max_length, shared by every guard):
 *   alpha  "yes" = also allow 4- and 8-digit colours with transparency (#fff8, #11223344)
 *   hash   "no" = output without the #
 */
class Hex_color extends Guard
{
    protected function check($value, array $params)
    {
        $lengths = $this->flag($params, 'alpha') ? '3,4,6,8' : '3,6';

        if (! preg_match('/^#?([0-9a-f]+)$/Di', $value, $m) || ! in_array(strlen($m[1]), explode(',', $lengths))) {
            return null;
        }

        return ($this->flag($params, 'hash', true) ? '#' : '') . strtolower($m[1]);
    }
}
