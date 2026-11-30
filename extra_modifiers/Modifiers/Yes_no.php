<?php

namespace Ignetic\ExtraModifiers\Modifiers;

use Ignetic\ExtraModifiers\Library\Guard;

/**
 * :yes_no — turns a yes/no word into "yes" or "no"; anything else gives the default.
 *
 * y, yes, true, 1 and on give "yes"; n, no, false, 0 and off give "no" (any case).
 * For feeding request values into EE's yes/no parameters.
 *
 *   {exp:channel:entries show_future_entries="{get:future:yes_no default='no'}"}
 *   {get:sale:yes_no true="1" false="0"}
 *
 * Parameters (plus default, min_length and max_length, shared by every guard):
 *   true   output for a yes word; default "yes"
 *   false  output for a no word; default "no"
 */
class Yes_no extends Guard
{
    protected function check($value, array $params)
    {
        $bool = self::boolean($value);
        if ($bool === null) {
            return null;
        }

        return $bool ? $this->param($params, 'true', 'yes') : $this->param($params, 'false', 'no');
    }
}
