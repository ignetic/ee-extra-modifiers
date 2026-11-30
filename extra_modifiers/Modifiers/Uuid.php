<?php

namespace Ignetic\ExtraModifiers\Modifiers;

use Ignetic\ExtraModifiers\Library\Guard;

/**
 * :uuid — outputs the value only when it is a UUID (8-4-4-4-12 hex digits); otherwise a fallback.
 *
 * The output is lower case, so it compares consistently.
 *
 *   {get:token:uuid}
 *   {segment_3:uuid version="4"}
 *
 * Parameters (plus default, min_length and max_length, shared by every guard):
 *   version  only this UUID version (1 to 8)
 */
class Uuid extends Guard
{
    protected function check($value, array $params)
    {
        if (! preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-([0-9a-f])[0-9a-f]{3}-[0-9a-f]{4}-[0-9a-f]{12}$/Di', $value, $m)) {
            return null;
        }

        $version = $this->intParam($params, 'version');
        if ($version !== null && strtolower($m[1]) !== dechex($version)) {
            return null;
        }

        return strtolower($value);
    }
}
