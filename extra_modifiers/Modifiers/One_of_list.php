<?php

namespace Ignetic\ExtraModifiers\Modifiers;

/**
 * :one_of_list — outputs a list of choices only when every item is one of the allowed values.
 *
 * Like :one_of for several values at once: a request picking colours, categories or
 * statuses for an SQL IN ('...') list or an EE parameter. Each item is output as written
 * in the allowed list, so nothing from the request reaches the output, and quote="single"
 * gives a list ready for SQL. By default one item that isn't allowed rejects the list.
 *
 *   ?colours=red,BLUE
 *   WHERE colour IN ({get:colours:one_of_list values="red|green|blue" output_separator="," quote="single"})
 *       gives 'red','blue'
 *   {exp:channel:entries status="{get:status:one_of_list values='open|featured' default='open'}"}
 *
 * Parameters (plus default, min_length and max_length, shared by every guard):
 *   values            the allowed values
 *   values_separator  characters that separate the allowed values; default "|"
 *   separator         characters that separate items in the input; default "|,"
 *   output_separator  what goes between items in the output; default "|"
 *   quote             "single" or "double" = wrap each item in quotes
 *   invalid           "drop" = leave out items that aren't allowed instead of rejecting the list
 *   max_items         more items than this gives the default
 *   unique            "yes" = remove repeated choices
 *   case_sensitive    "yes" = "Red" doesn't match "red"
 */
class One_of_list extends One_of
{
    protected function check($value, array $params)
    {
        $allowed = $this->allowed($params);
        $caseSensitive = $this->flag($params, 'case_sensitive');
        $drop = strtolower(trim($this->param($params, 'invalid'))) === 'drop';
        $out = array();

        foreach (self::splitList($value, $this->param($params, 'separator', '|,')) as $item) {
            $match = self::match($item, $allowed, $caseSensitive);
            if ($match === null) {
                if ($drop) {
                    continue;
                }
                return null;
            }
            $out[] = $match;
        }

        if ($this->flag($params, 'unique')) {
            $out = array_values(array_unique($out));
        }

        $maxItems = $this->intParam($params, 'max_items');
        if (! $out || ($maxItems !== null && count($out) > $maxItems)) {
            return null;
        }

        return $this->joinList($out, $params);
    }
}
