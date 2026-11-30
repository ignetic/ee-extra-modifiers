<?php

namespace Ignetic\ExtraModifiers\Modifiers;

use Ignetic\ExtraModifiers\Library\Formatter;
use Ignetic\ExtraModifiers\Library\Text;

/**
 * :nl2br — turns line breaks into <br> tags, for plain text shown as HTML.
 *
 * The text is escaped first (& < > " ' as entities, braces as &#123; &#125;), because
 * plain text from a textarea or the request isn't HTML. Use escape="no" when the value
 * is already HTML.
 *
 *   {address:nl2br}
 *   {notes:nl2br escape="no" xhtml="yes"}
 *
 * Parameters:
 *   escape  "no" = don't escape first
 *   xhtml   "yes" = <br /> instead of <br>
 */
class Nl2br extends Formatter
{
    protected function format($value, array $params)
    {
        if ($this->flag($params, 'escape', true)) {
            $value = Text::escape($value);
        }

        $br = $this->flag($params, 'xhtml') ? '<br />' : '<br>';

        return preg_replace('/\r\n|\r|\n/', $br . "\n", $value);
    }
}
