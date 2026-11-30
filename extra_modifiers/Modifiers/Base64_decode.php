<?php

namespace Ignetic\ExtraModifiers\Modifiers;

use Ignetic\ExtraModifiers\Library\Formatter;
use Ignetic\ExtraModifiers\Library\Text;

/**
 * :base64_decode — decodes a base64 value. Invalid base64 gives the default.
 *
 * Decoding can produce anything, including HTML and EE tags, so by default the result is
 * escaped: & < > " ' become entities and braces become &#123; &#125;. Use raw="yes" only
 * for values you created yourself.
 *
 *   {get:msg:base64_decode url_safe="yes"}
 *   {embed:data:base64_decode raw="yes"}
 *
 * Parameters:
 *   url_safe  "yes" = the URL-safe alphabet (- and _), with the = padding optional
 *   raw       "yes" = output the decoded value without escaping
 *   default   output when the value isn't valid base64; default empty
 */
class Base64_decode extends Formatter
{
    protected function format($value, array $params)
    {
        $default = $this->param($params, 'default');
        $valid = (new Base64())->modify($value, array('url_safe' => $this->param($params, 'url_safe')));
        if ($valid === '') {
            return $default;
        }

        $standard = strtr(rtrim($valid, '='), '-_', '+/');
        $standard .= str_repeat('=', (4 - strlen($standard) % 4) % 4);
        $decoded = base64_decode($standard, true);

        if ($decoded === false) {
            return $default;
        }

        return $this->flag($params, 'raw') ? $decoded : Text::escape($decoded);
    }
}
