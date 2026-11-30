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
        return self::parse(
            $value,
            $this->flag($params, 'unsigned'),
            $this->intParam($params, 'min'),
            $this->intParam($params, 'max')
        );
    }

    /**
     * A normalised whole number, or null when $value isn't one or is out of range.
     * Shared with :integer_list.
     *
     * @param string   $value    already decoded and trimmed
     * @param bool     $unsigned reject negative numbers
     * @param int|null $min
     * @param int|null $max
     * @return string|null
     */
    public static function parse($value, $unsigned = false, $min = null, $max = null)
    {
        $pattern = $unsigned ? '/^\+?[0-9]+$/D' : '/^[+-]?[0-9]+$/D';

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
        if ($min !== null || $max !== null) {
            if (strlen($digits) > 18) {
                return null;
            }
            if (($min !== null && (int) $out < $min) || ($max !== null && (int) $out > $max)) {
                return null;
            }
        }

        return $out;
    }
}
