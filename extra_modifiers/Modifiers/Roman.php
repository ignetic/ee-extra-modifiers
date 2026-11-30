<?php

namespace Ignetic\ExtraModifiers\Modifiers;

use Ignetic\ExtraModifiers\Library\Formatter;

/**
 * :roman — writes a whole number from 1 to 3999 in Roman numerals. Anything else is left as it is.
 *
 *   {count:roman}                      4 gives IV
 *   {chapter:roman lowercase="yes"}    9 gives ix
 *
 * Parameters:
 *   lowercase  "yes" = lower-case numerals
 */
class Roman extends Formatter
{
    const NUMERALS = array(
        'M' => 1000, 'CM' => 900, 'D' => 500, 'CD' => 400, 'C' => 100, 'XC' => 90,
        'L' => 50, 'XL' => 40, 'X' => 10, 'IX' => 9, 'V' => 5, 'IV' => 4, 'I' => 1,
    );

    protected function format($value, array $params)
    {
        $trimmed = trim($value);
        if (! preg_match('/^\+?0*([1-9][0-9]{0,3})$/D', $trimmed, $m) || (int) $m[1] > 3999) {
            return $value;
        }

        $number = (int) $m[1];
        $out = '';
        foreach (self::NUMERALS as $numeral => $amount) {
            while ($number >= $amount) {
                $out .= $numeral;
                $number -= $amount;
            }
        }

        return $this->flag($params, 'lowercase') ? strtolower($out) : $out;
    }
}
