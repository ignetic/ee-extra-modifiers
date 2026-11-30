<?php

namespace Ignetic\ExtraModifiers\Modifiers;

use Ignetic\ExtraModifiers\Library\Guard;

/**
 * :slug — outputs the value only when it is a URL slug: letters, digits, hyphens and underscores.
 *
 * Unlike EE's :url_slug, which turns any text into a slug, this rejects anything that
 * isn't one already, so a segment or request value can be trusted in a URL, a parameter
 * or a quoted SQL string.
 *
 *   {exp:channel:entries url_title="{segment_2:slug}"}
 *   {segment_3:slug lowercase="yes" max_length="200"}
 *
 * Parameters (plus default, min_length and max_length, shared by every guard):
 *   lowercase  "yes" = reject capital letters
 *   dots       "yes" = also allow full stops (file.pdf), but not two in a row or at either end
 */
class Slug extends Guard
{
    protected function check($value, array $params)
    {
        $letters = $this->flag($params, 'lowercase') ? 'a-z' : 'A-Za-z';
        $word = '[' . $letters . '0-9_-]+';
        $pattern = $this->flag($params, 'dots')
            ? '/^' . $word . '(?:\.' . $word . ')*$/D'
            : '/^' . $word . '$/D';

        return preg_match($pattern, $value) ? $value : null;
    }
}
