<?php

namespace Ignetic\ExtraModifiers\Modifiers;

use Ignetic\ExtraModifiers\Library\Guard;

/**
 * :date — outputs the value only when it is a real date in the expected format; otherwise a fallback.
 *
 * The value must match input_format exactly and be a real date: 2026-02-30 is rejected,
 * not rolled over to 2 March. Formats use PHP's date() letters. Times are checked as
 * written, with no time zone conversion.
 *
 *   {get:from:date}                                          2026-11-30, or nothing
 *   {get:from:date input_format="d/m/Y" output_format="Y-m-d"}   30/11/2026 gives 2026-11-30
 *   {get:from:date min="2020-01-01" max="today"}
 *
 * Parameters (plus default, min_length and max_length, shared by every guard):
 *   input_format   the format the value must be in; default Y-m-d
 *   output_format  reformat the output, such as Y-m-d for SQL; default the value as given
 *   min, max       inclusive range, in input_format, or "today"
 *
 * (The parameters aren't called "format" because EE treats {var format="..."} as a date variable.)
 */
class Date extends Guard
{
    protected function check($value, array $params)
    {
        $format = $this->param($params, 'input_format', 'Y-m-d');
        if ($format === '') {
            $format = 'Y-m-d';
        }

        $date = $this->parse($value, $format);
        if ($date === null) {
            return null;
        }

        foreach (array('min' => 1, 'max' => -1) as $bound => $sign) {
            $limitText = trim($this->param($params, $bound));
            if ($limitText === '') {
                continue;
            }
            $limit = strtolower($limitText) === 'today'
                ? new \DateTimeImmutable('today', new \DateTimeZone('UTC'))
                : $this->parse($limitText, $format);
            if ($limit === null) {
                continue;
            }
            if (($date < $limit ? -1 : ($date > $limit ? 1 : 0)) * $sign < 0) {
                return null;
            }
        }

        $output = $this->param($params, 'output_format');

        return $output === '' ? $value : $date->format($output);
    }

    /**
     * A date matching $format exactly, or null.
     */
    private function parse($value, $format)
    {
        // "!" resets unspecified fields to the Unix epoch instead of the current date and time
        $date = \DateTimeImmutable::createFromFormat('!' . $format, $value, new \DateTimeZone('UTC'));

        // Formatting it back must give the same string, which rules out rolled-over dates (Feb 30)
        if ($date === false || $date->format($format) !== $value) {
            return null;
        }

        return $date;
    }
}
