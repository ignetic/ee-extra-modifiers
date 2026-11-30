<?php

namespace Ignetic\ExtraModifiers\Modifiers;

use Ignetic\ExtraModifiers\Library\Formatter;

/**
 * :base64_encode — encodes the value as base64.
 *
 *   {title:base64_encode}
 *   {entry_id:base64_encode url_safe="yes"}        for URLs: - and _ instead of + and /, no = padding
 *
 * Parameters:
 *   url_safe  "yes" = the URL-safe alphabet without padding
 */
class Base64_encode extends Formatter
{
    protected function format($value, array $params)
    {
        $encoded = base64_encode($value);

        return $this->flag($params, 'url_safe') ? rtrim(strtr($encoded, '+/', '-_'), '=') : $encoded;
    }
}
