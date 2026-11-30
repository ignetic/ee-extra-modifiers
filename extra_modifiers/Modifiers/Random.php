<?php

namespace Ignetic\ExtraModifiers\Modifiers;

use Ignetic\ExtraModifiers\Library\Formatter;

/**
 * :random — picks an item at random from a list held in the variable.
 *
 *   {embed:taglines:random}                        one of "Fast|Friendly|Free"
 *   {hero_images:random separator=","}
 *   {related_ids:random count="3"}                 three different items, in random order
 *
 * Empty items are ignored, and an empty list gives an empty string. Items are picked
 * without repeats, so count larger than the list gives the whole list, shuffled.
 * Cached output (template caching, tag caching, static page caches) stays the same until
 * the cache expires.
 *
 * Parameters:
 *   separator         characters that separate items; default "|"
 *   count             how many items to pick; default 1
 *   output_separator  what goes between picked items; default "|"
 *   quote             "single" or "double" = wrap each item in quotes
 */
class Random extends Formatter
{
    protected function format($value, array $params)
    {
        $items = self::splitList($value, $this->param($params, 'separator', '|'));
        if (! $items) {
            return '';
        }

        $count = $this->intParam($params, 'count');
        $count = ($count === null || $count < 1) ? 1 : min($count, count($items));

        // Fisher-Yates with random_int, stopping once $count items are picked
        $total = count($items);
        for ($i = 0; $i < $count; $i++) {
            $j = random_int($i, $total - 1);
            $tmp = $items[$i];
            $items[$i] = $items[$j];
            $items[$j] = $tmp;
        }

        return $this->joinList(array_slice($items, 0, $count), $params);
    }
}
