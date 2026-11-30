<?php

namespace Ignetic\ExtraModifiers\Modifiers;

use Ignetic\ExtraModifiers\Library\Guard;

/**
 * :base64 — outputs the value only when it is valid base64; otherwise a fallback.
 *
 * The value is passed through as it is, not decoded. For tokens and encoded values passed
 * in URLs and forms.
 *
 *   {get:token:base64}
 *   {segment_3:base64 url_safe="yes"}
 *
 * Parameters (plus default, min_length and max_length, shared by every guard):
 *   url_safe  "yes" = the URL-safe alphabet (- and _ instead of + and /), with the = padding optional.
 *             Use it for values in URLs: a + in a query string arrives as a space
 */
class Base64 extends Guard
{
    protected function check($value, array $params)
    {
        if ($this->flag($params, 'url_safe')) {
            if (! preg_match('/^[A-Za-z0-9_-]+={0,2}$/D', $value)) {
                return null;
            }
            $standard = strtr(rtrim($value, '='), '-_', '+/');
            $standard .= str_repeat('=', (4 - strlen($standard) % 4) % 4);
        } else {
            if (strlen($value) % 4 !== 0 || ! preg_match('/^[A-Za-z0-9+\/]+={0,2}$/D', $value)) {
                return null;
            }
            $standard = $value;
        }

        // A length of 1 more than a multiple of 4 can't be valid base64
        if (strlen(rtrim($standard, '=')) % 4 === 1 || base64_decode($standard, true) === false) {
            return null;
        }

        return $value;
    }
}
