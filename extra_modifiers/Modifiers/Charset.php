<?php

namespace Ignetic\ExtraModifiers\Modifiers;

use Ignetic\ExtraModifiers\Library\Guard;

/**
 * :charset — outputs the value only when every character is one of the allowed kinds; otherwise a fallback.
 *
 * A flexible guard for codes, search terms, names and references.
 *
 *   {get:q:charset allow="alpha|digits|space" max_length="50"}
 *   {get:ref:charset allow="alnum|dash" min_length="6" max_length="12"}
 *   {embed:name:charset allow="alpha|space|dash" extra="'" unicode="yes"}
 *
 * Parameters (plus default, min_length and max_length, shared by every guard):
 *   allow    kinds of character, separated by |: alpha (A-Z, a-z), digits (0-9), alnum (both),
 *            space (the space character only, not tabs or new lines), dash (-), underscore (_),
 *            dot (.), comma (,)
 *   extra    other characters to allow, written out ("'" or "@+"). Allowing quotes, < > or
 *            braces makes the output unsafe in SQL, HTML or templates
 *   unicode  "yes" = alpha also allows accented and non-Latin letters (é, ß, Ж), and digits
 *            allows other scripts' digits
 */
class Charset extends Guard
{
    protected function check($value, array $params)
    {
        $unicode = $this->flag($params, 'unicode');
        $alpha = $unicode ? '\p{L}\p{M}' : 'A-Za-z';
        $digits = $unicode ? '\p{Nd}' : '0-9';
        $classes = array(
            'alpha' => $alpha,
            'digits' => $digits,
            'alnum' => $alpha . $digits,
            'space' => ' ',
            'dash' => '\-',
            'underscore' => '_',
            'dot' => '\.',
            'comma' => ',',
        );

        $set = '';
        foreach ($this->listParam($params, 'allow') as $name) {
            $name = strtolower($name);
            if (isset($classes[$name])) {
                $set .= $classes[$name];
            }
        }
        $set .= preg_quote(html_entity_decode($this->param($params, 'extra'), ENT_QUOTES | ENT_HTML5, 'UTF-8'), '/');

        if ($set === '') {
            return null;
        }

        return preg_match('/^[' . $set . ']+$/Du', $value) ? $value : null;
    }
}
