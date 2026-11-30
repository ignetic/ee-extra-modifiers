<?php

namespace Ignetic\ExtraModifiers\Modifiers;

use Ignetic\ExtraModifiers\Library\Guard;

/**
 * :decimal — outputs the value only when the whole of it is a decimal number; otherwise a fallback.
 *
 * Digits with an optional sign and one full stop: 12, 12.5, .5, -3.25. Thousands
 * separators, commas as the decimal point, exponents (1e5) and other scripts' digits
 * are rejected. The output is normalised: no +, no leading zeros, a 0 before a leading
 * full stop, no trailing full stop (" 007.50 " gives "7.50", ".5" gives "0.5").
 *
 *   {get:max_price:decimal}
 *   {get:price:decimal unsigned="yes" places="2" min="0.01" max="10000"}
 *
 * Parameters (plus default, min_length and max_length, shared by every guard):
 *   unsigned  "yes" = reject negative numbers
 *   places    the most decimal places allowed; more gives the default (nothing is rounded)
 *   min, max  inclusive range, compared exactly (no floating-point rounding).
 *             A min or max that isn't itself a decimal number is ignored.
 */
class Decimal extends Guard
{
    const PATTERN = '/^([+-]?)([0-9]*)(?:\.([0-9]*))?$/D';

    protected function check($value, array $params)
    {
        $number = self::normalise($value);

        if ($number === null || ($this->flag($params, 'unsigned') && $number[0] === '-')) {
            return null;
        }

        $places = $this->intParam($params, 'places');
        if ($places !== null && $places >= 0 && strlen(self::fraction($number)) > $places) {
            return null;
        }

        foreach (array('min' => 1, 'max' => -1) as $bound => $sign) {
            $limit = self::normalise(trim($this->param($params, $bound)));
            if ($limit !== null && self::compare($number, $limit) * $sign < 0) {
                return null;
            }
        }

        return $number;
    }

    /**
     * Normalise a decimal string, or null when it isn't one.
     */
    public static function normalise($value)
    {
        if (! preg_match(self::PATTERN, $value, $m)) {
            return null;
        }

        $whole = ltrim($m[2], '0');
        $fraction = isset($m[3]) ? $m[3] : '';

        // Needs at least one digit somewhere: ".", "+" and "-." aren't numbers
        if ($m[2] === '' && $fraction === '') {
            return null;
        }

        $whole = $whole === '' ? '0' : $whole;
        $isZero = $whole === '0' && trim($fraction, '0') === '';
        $sign = ($m[1] === '-' && ! $isZero) ? '-' : '';

        return $sign . $whole . ($fraction === '' ? '' : '.' . $fraction);
    }

    private static function fraction($number)
    {
        $dot = strpos($number, '.');

        return $dot === false ? '' : substr($number, $dot + 1);
    }

    /**
     * Compare two normalised decimals exactly: -1, 0 or 1.
     */
    public static function compare($a, $b)
    {
        $negA = $a[0] === '-';
        $negB = $b[0] === '-';
        if ($negA !== $negB) {
            return $negA ? -1 : 1;
        }

        list($wholeA, $fracA) = array_pad(explode('.', ltrim($a, '-')), 2, '');
        list($wholeB, $fracB) = array_pad(explode('.', ltrim($b, '-')), 2, '');

        if (strlen($wholeA) !== strlen($wholeB)) {
            $result = strlen($wholeA) < strlen($wholeB) ? -1 : 1;
        } else {
            $length = max(strlen($fracA), strlen($fracB));
            $result = strcmp($wholeA . str_pad($fracA, $length, '0'), $wholeB . str_pad($fracB, $length, '0'));
            $result = $result < 0 ? -1 : ($result > 0 ? 1 : 0);
        }

        return $negA ? -$result : $result;
    }
}
