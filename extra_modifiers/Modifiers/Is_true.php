<?php

namespace Ignetic\ExtraModifiers\Modifiers;

use Ignetic\ExtraModifiers\Library\Guard;

/**
 * :is_true — outputs "yes" when the value is y, yes, true, 1 or on (any case); otherwise the default.
 *
 * Anything else, including no words, unknown words and empty values, gives the default
 * (empty unless set), so it reads naturally in conditionals.
 *
 *   {if "{get:sale:is_true}"}<p>Sale prices shown</p>{/if}
 *   {embed:show_price:is_true output="1" default="0"}
 *
 * Parameters (plus default, min_length and max_length, shared by every guard):
 *   output  what to output for a yes word; default "yes"
 *
 * See also :is_false and :yes_no.
 */
class Is_true extends Guard
{
    protected function check($value, array $params)
    {
        return self::boolean($value) === $this->wanted() ? $this->param($params, 'output', 'yes') : null;
    }

    protected function wanted()
    {
        return true;
    }
}
