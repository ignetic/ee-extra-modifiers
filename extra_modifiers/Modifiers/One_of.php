<?php

namespace Ignetic\ExtraModifiers\Modifiers;

use Ignetic\ExtraModifiers\Library\Guard;
use Ignetic\ExtraModifiers\Library\Text;

/**
 * :one_of — outputs the value only when it is one of a list of allowed values.
 *
 * The output is the allowed value as written in the list, not the input, so with the
 * default case-insensitive match "TITLE" gives "title". That makes it the safe way to
 * let a request choose an SQL column or sort direction, which can't be quoted.
 *
 *   ORDER BY {get:sort:one_of values="title|entry_date" default="entry_date"}
 *            {get:dir:one_of values="asc|desc" default="desc"}
 *   {exp:channel:entries orderby="{get:sort:one_of values='title|date' default='date'}"}
 *
 * Parameters (plus default, min_length and max_length, shared by every guard):
 *   values          the allowed values, separated by |
 *   case_sensitive  "yes" = "Title" doesn't match "title"
 */
class One_of extends Guard
{
    protected function check($value, array $params)
    {
        $caseSensitive = $this->flag($params, 'case_sensitive');

        foreach ($this->listParam($params, 'values') as $allowed) {
            if ($caseSensitive ? $value === $allowed : Text::lower($value) === Text::lower($allowed)) {
                return $allowed;
            }
        }

        return null;
    }
}
