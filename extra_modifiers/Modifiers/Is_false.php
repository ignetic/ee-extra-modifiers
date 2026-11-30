<?php

namespace Ignetic\ExtraModifiers\Modifiers;

/**
 * :is_false — outputs "yes" when the value is n, no, false, 0 or off (any case); otherwise the default.
 *
 * An empty value is not a no word, so it gives the default too.
 *
 *   {if "{embed:show_price:is_false}"}<p>Call for price</p>{/if}
 *
 * Parameters (plus default, min_length and max_length, shared by every guard):
 *   output  what to output for a no word; default "yes"
 */
class Is_false extends Is_true
{
    protected function wanted()
    {
        return false;
    }
}
