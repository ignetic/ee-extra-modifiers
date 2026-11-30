<?php

namespace Ignetic\ExtraModifiers\Modifiers;

use Ignetic\ExtraModifiers\Library\Guard;

/**
 * :integer_list — outputs a list of whole numbers, such as entry IDs, only when every item is one.
 *
 * For SQL IN () lists and EE parameters like entry_id="1|2|3". By default one bad item
 * rejects the whole list; invalid="drop" drops bad items instead. Empty items (from
 * "1,,2" or a trailing comma) are ignored. Each item is normalised as :integer does.
 *
 *   {exp:channel:entries entry_id="{get:ids:integer_list}"}                 1|2|3
 *   WHERE entry_id IN ({get:ids:integer_list output_separator="," default="0"})
 *
 * Parameters (plus default, min_length and max_length, shared by every guard):
 *   separator         characters that separate items in the input; default "|,"
 *   output_separator  what goes between items in the output; default "|"
 *   invalid           "drop" = leave out bad items instead of rejecting the list
 *   max_items         more items than this gives the default
 *   unique            "yes" = remove repeated numbers
 *   unsigned, min, max  as :integer, applied to each item
 */
class Integer_list extends Guard
{
    protected function check($value, array $params)
    {
        $separators = $this->param($params, 'separator', '|,');
        if ($separators === '') {
            $separators = '|,';
        }
        $outputSeparator = $this->param($params, 'output_separator', '|');
        $drop = strtolower(trim($this->param($params, 'invalid'))) === 'drop';
        $unsigned = $this->flag($params, 'unsigned');
        $min = $this->intParam($params, 'min');
        $max = $this->intParam($params, 'max');

        $items = preg_split('/[' . preg_quote($separators, '/') . ']/', $value);
        $out = array();

        foreach ($items as $item) {
            $item = trim($item);
            if ($item === '') {
                continue;
            }

            $number = Integer::parse($item, $unsigned, $min, $max);
            if ($number === null) {
                if ($drop) {
                    continue;
                }
                return null;
            }

            $out[] = $number;
        }

        if ($this->flag($params, 'unique')) {
            $out = array_values(array_unique($out));
        }

        $maxItems = $this->intParam($params, 'max_items');
        if (! $out || ($maxItems !== null && count($out) > $maxItems)) {
            return null;
        }

        return implode($outputSeparator, $out);
    }
}
