<?php

namespace Ignetic\ExtraModifiers\Library;

/**
 * Base class for guards: modifiers that output a value only when it passes a check,
 * and otherwise output the "default" parameter (empty unless set).
 *
 * Guards reject rather than reshape. Before checking, HTML entities are decoded
 * (some add-ons hand over values already encoded, a quote as &#039;) and surrounding
 * whitespace is trimmed.
 *
 * Every guard accepts:
 *   default     output when the value fails; default empty
 *   min_length  fewer characters than this fails (counted after decoding and trimming)
 *   max_length  more characters than this fails
 */
abstract class Guard extends Modifier
{
    public function modify($data, $params = array(), $tagdata = false)
    {
        $params = is_array($params) ? $params : array();
        $default = $this->param($params, 'default');

        if (is_array($data) || is_object($data)) {
            return $default;
        }

        $value = Text::decodeAndTrim((string) $data);

        if ($value === '') {
            return $default;
        }

        $length = Text::length($value);
        $min = $this->intParam($params, 'min_length');
        $max = $this->intParam($params, 'max_length');
        if (($min !== null && $length < $min) || ($max !== null && $length > $max)) {
            return $default;
        }

        $result = $this->check($value, $params);

        return $result === null ? $default : (string) $result;
    }

    /**
     * Check a decoded, trimmed, non-empty value.
     *
     * @return string|null The value to output, or null when it fails
     */
    abstract protected function check($value, array $params);
}
