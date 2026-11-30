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
 *   {get:size:one_of values="small, medium, large" values_separator=","}
 *
 * Parameters (plus default, min_length and max_length, shared by every guard):
 *   values            the allowed values
 *   values_separator  characters that separate the allowed values; default "|"
 *   case_sensitive    "yes" = "Title" doesn't match "title"
 *
 * For several choices at once, see :one_of_list.
 */
class One_of extends Guard
{
    protected function check($value, array $params)
    {
        return self::match($value, $this->allowed($params), $this->flag($params, 'case_sensitive'));
    }

    /**
     * The allowed values from the values parameter.
     */
    protected function allowed(array $params)
    {
        return $this->listParam($params, 'values', array(), $this->param($params, 'values_separator', '|'));
    }

    /**
     * The allowed value $value matches, as written in the list, or null.
     */
    public static function match($value, array $allowed, $caseSensitive = false)
    {
        foreach ($allowed as $item) {
            if ($caseSensitive ? $value === $item : Text::lower($value) === Text::lower($item)) {
                return $item;
            }
        }

        return null;
    }
}
