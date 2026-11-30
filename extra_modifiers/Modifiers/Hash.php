<?php

namespace Ignetic\ExtraModifiers\Modifiers;

use Ignetic\ExtraModifiers\Library\Formatter;

/**
 * :hash — a hash of the value, such as sha256, as lower-case hex.
 *
 * For cache keys, Gravatar URLs and anonymous IDs. Not for passwords. The value is
 * hashed exactly as it is; chain :lowercase or use trim="yes" where that matters.
 *
 *   {email:hash trim="yes" lowercase="yes"}                     Gravatar (sha256)
 *   {entry_id:hash algo="md5" length="8"}
 *
 * Parameters:
 *   algo       any algorithm PHP's hash() supports: sha256 (default), sha1, md5, sha512, crc32b, ...
 *   trim       "yes" = trim spaces first
 *   lowercase  "yes" = lowercase first
 *   length     keep only this many characters of the hash
 */
class Hash extends Formatter
{
    protected function format($value, array $params)
    {
        $algo = strtolower(trim($this->param($params, 'algo', 'sha256')));
        if (! in_array($algo, hash_algos(), true)) {
            return '';
        }

        if ($this->flag($params, 'trim')) {
            $value = trim($value);
        }
        if ($this->flag($params, 'lowercase')) {
            $value = function_exists('mb_strtolower') ? mb_strtolower($value, 'UTF-8') : strtolower($value);
        }

        $hash = hash($algo, $value);
        $length = $this->intParam($params, 'length');

        return ($length !== null && $length > 0) ? substr($hash, 0, $length) : $hash;
    }
}
