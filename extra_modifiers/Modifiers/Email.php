<?php

namespace Ignetic\ExtraModifiers\Modifiers;

use Ignetic\ExtraModifiers\Library\Guard;

/**
 * :email — outputs the value only when it is an email address; otherwise a fallback.
 *
 * By default the check is strict: letters, digits and . _ % + - before the @, and a
 * domain of letters, digits and hyphens with a dot. That keeps out quotes, apostrophes,
 * backslashes, spaces, angle brackets and braces, so the output is safe inside a quoted
 * SQL string or an HTML attribute. The cost: a valid address with an apostrophe
 * (o'neil@example.com) gets the fallback.
 *
 *   {get:email:email}
 *   {exp:query sql="SELECT member_id FROM exp_members WHERE email = '{embed:email:email}'"}
 *   {embed:email:email rfc="yes"}      o'neil@example.com gives o&apos;neil@example.com
 *
 * Parameters (plus default, min_length and max_length, shared by every guard):
 *   rfc  "yes" = use PHP's full email validator instead, which also allows ' { } | ~ ! # $ & * = ? ^ `
 *        in the part before the @. Its output is HTML-encoded (quotes, &, < > and braces), so it
 *        is safe to display and in attributes and can't add EE tags; for SQL, escape it properly.
 */
class Email extends Guard
{
    const STRICT_PATTERN = '/^[A-Za-z0-9_%+-]+(?:\.[A-Za-z0-9_%+-]+)*@(?:[A-Za-z0-9](?:[A-Za-z0-9-]{0,61}[A-Za-z0-9])?\.)+[A-Za-z]{2,63}$/D';

    protected function check($value, array $params)
    {
        // 254 is the longest address that fits in an SMTP path
        if (strlen($value) > 254) {
            return null;
        }

        if (filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
            return null;
        }

        if (! $this->flag($params, 'rfc')) {
            return preg_match(self::STRICT_PATTERN, $value) ? $value : null;
        }

        // The value was decoded for checking; encode it again so an apostrophe or brace
        // that arrived encoded doesn't leave this modifier raw
        return str_replace(array('{', '}'), array('&#123;', '&#125;'), htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }
}
