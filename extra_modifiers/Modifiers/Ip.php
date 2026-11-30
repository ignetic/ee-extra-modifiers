<?php

namespace Ignetic\ExtraModifiers\Modifiers;

use Ignetic\ExtraModifiers\Library\Guard;

/**
 * :ip — outputs the value only when it is an IPv4 or IPv6 address; otherwise a fallback.
 *
 *   {get:ip:ip}
 *   {embed:server:ip version="4" public="yes"}
 *
 * Parameters (plus default, min_length and max_length, shared by every guard):
 *   version  "4" or "6" = only that kind of address
 *   public   "yes" = reject private and reserved ranges (10.x, 192.168.x, 127.x, ::1 and so on)
 */
class Ip extends Guard
{
    protected function check($value, array $params)
    {
        $flags = 0;
        $version = trim($this->param($params, 'version'));
        if ($version === '4') {
            $flags |= FILTER_FLAG_IPV4;
        } elseif ($version === '6') {
            $flags |= FILTER_FLAG_IPV6;
        }
        if ($this->flag($params, 'public')) {
            $flags |= FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE;
        }

        return filter_var($value, FILTER_VALIDATE_IP, $flags) === false ? null : $value;
    }
}
