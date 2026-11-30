<?php

namespace Ignetic\ExtraModifiers\Modifiers;

/**
 * :fallback — outputs the value, or the "value" parameter when it is empty.
 *
 * Whitespace-only values (including &nbsp; and zero-width characters) count as empty.
 * Markup is not stripped: for rich-text fields, where <p>&nbsp;</p> should count as
 * empty, use :not_empty with default="..." or add html="yes".
 *
 *   {embed:limit:fallback value="10"}
 *   {meta_title:fallback value="{title}"}
 *
 * Parameters:
 *   value  output when the value is empty ("default" also works); default empty
 *   html   "yes" = also treat empty tags and comments as empty, like :not_empty
 *   allow  with html="yes", tags that count as content on their own (as :not_empty)
 */
class Fallback extends Not_empty
{
    protected function defaultParam()
    {
        return 'value';
    }

    protected function htmlByDefault()
    {
        return false;
    }
}
