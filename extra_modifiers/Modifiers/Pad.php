<?php

namespace Ignetic\ExtraModifiers\Modifiers;

use Ignetic\ExtraModifiers\Library\Formatter;
use Ignetic\ExtraModifiers\Library\Text;

/**
 * :pad — pads text to a length, by default with zeros on the left. Longer text is left as it is.
 *
 *   {order_id:pad length="6"}                        42 gives 000042
 *   {name:pad length="10" char="." side="right"}     "Tea" gives "Tea......."
 *
 * Parameters:
 *   length  the length to pad to, in characters (an entity counts as one)
 *   char    the padding character(s); default "0"
 *   side    "left" (default), "right" or "both"
 */
class Pad extends Formatter
{
    protected function format($value, array $params)
    {
        $length = $this->intParam($params, 'length');
        $char = $this->param($params, 'char', '0');
        $char = $char === '' ? '0' : $char;

        $current = count(Text::tokens($value));
        if ($length === null || $length <= $current) {
            return $value;
        }

        $padChars = Text::tokens($char);
        $make = function ($n) use ($padChars) {
            $out = '';
            for ($i = 0; $i < $n; $i++) {
                $out .= $padChars[$i % count($padChars)];
            }
            return $out;
        };

        $total = $length - $current;
        switch (strtolower(trim($this->param($params, 'side', 'left')))) {
            case 'right':
                return $value . $make($total);
            case 'both':
                $left = (int) floor($total / 2);
                return $make($left) . $value . $make($total - $left);
            default:
                return $make($total) . $value;
        }
    }
}
