<?php

namespace Ignetic\ExtraModifiers\Modifiers;

use ExpressionEngine\Service\Template\Variables\ModifierInterface;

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
 * Parameters:
 *   default   output when the value isn't a whole number (or is out of range); default empty
 *   unsigned  "yes" = reject negative numbers
 *   min, max  whole-number range, inclusive; outside it gives the default
 */
class Integer implements ModifierInterface
{
    public function modify($data, $params = array(), $tagdata = false)
    {
        $default = isset($params['default']) ? (string) $params['default'] : '';

        if (is_array($data) || is_object($data)) {
            return $default;
        }

        $value = trim(html_entity_decode((string) $data, ENT_QUOTES | ENT_HTML5, 'UTF-8'));

        $unsigned = isset($params['unsigned']) && in_array(strtolower((string) $params['unsigned']), array('y', 'yes', '1', 'true', 'on'), true);
        $pattern = $unsigned ? '/^\+?[0-9]+$/' : '/^[+-]?[0-9]+$/';

        if ($value === '' || ! preg_match($pattern, $value)) {
            return $default;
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
            if (! isset($params[$bound]) || ! preg_match('/^[+-]?[0-9]+$/', trim((string) $params[$bound]))) {
                continue;
            }
            if (strlen($digits) > 18) {
                return $default;
            }
            $limit = (int) $params[$bound];
            if (($bound === 'min' && (int) $out < $limit) || ($bound === 'max' && (int) $out > $limit)) {
                return $default;
            }
        }

        return $out;
    }
}
