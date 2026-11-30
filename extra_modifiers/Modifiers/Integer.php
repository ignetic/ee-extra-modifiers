<?php

namespace Ignetic\ExtraModifiers\Modifiers;

use Ignetic\ExtraModifiers\Library\Guard;

/**
 * :integer — outputs the value only when the whole of it is a whole number; otherwise a fallback.
 *
 * It rejects rather than reshapes: "54247' UNION SELECT 1--" gives the fallback, not "542471".
 * HTML entities are decoded first, because some add-ons hand over values already encoded
 * (a quote as &#039;), and stripping characters from that would leave the entity's digits.
 *
 *   {get:id:integer}                          54247, or nothing
 *   {embed:entry_id:integer default="0"}      54247, or 0
 *   {segment_3:integer unsigned="yes"}        no negative numbers
 *   {get:page:integer min="1" max="500" default="1"}
 *
 * Parameters (plus default, min_length and max_length, shared by every guard):
 *   unsigned  "yes" = reject negative numbers
 *   min, max  whole-number range, inclusive; outside it gives the default.
 *             A min or max that isn't itself a whole number is ignored.
 */
class Integer extends Guard
{
    protected function check($value, array $params)
    {
        $pattern = $this->flag($params, 'unsigned') ? '/^\+?[0-9]+$/D' : '/^[+-]?[0-9]+$/D';

        if (! preg_match($pattern, $value)) {
            return null;
        }

        // Normalise: drop a leading + and leading zeros, keep a single 0 ("-0" becomes "0")
        $negative = $value[0] === '-';
        $digits = ltrim(ltrim($value, '+-'), '0');
        if ($digits === '') {
            $digits = '0';
            $negative = false;
        }
        $out = ($negative ? '-' : '') . $digits;

        // Range checks compare as numbers only when they fit in an integer; a longer string is out of range
        foreach (array('min', 'max') as $bound) {
            $limit = $this->intParam($params, $bound);
            if ($limit === null) {
                continue;
            }
            if (strlen($digits) > 18) {
                return null;
            }
            if (($bound === 'min' && (int) $out < $limit) || ($bound === 'max' && (int) $out > $limit)) {
                return null;
            }
        }

        return $out;
    }
}
