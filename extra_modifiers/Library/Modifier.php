<?php

namespace Ignetic\ExtraModifiers\Library;

use ExpressionEngine\Service\Template\Variables\ModifierInterface;

/**
 * Base class for every Extra Modifiers modifier: parameter helpers shared by guards and formatters.
 */
abstract class Modifier implements ModifierInterface
{
    /**
     * A parameter as a string, or $fallback when it isn't set.
     */
    protected function param($params, $name, $fallback = '')
    {
        if (! is_array($params) || ! isset($params[$name]) || is_array($params[$name]) || is_object($params[$name])) {
            return $fallback;
        }

        return (string) $params[$name];
    }

    /**
     * A yes/no parameter: y, yes, 1, true and on are yes; n, no, 0, false and off are no;
     * anything else (or not set) gives $fallback.
     */
    protected function flag($params, $name, $fallback = false)
    {
        $value = self::boolean($this->param($params, $name));

        return $value === null ? $fallback : $value;
    }

    /**
     * true for y, yes, true, 1 and on; false for n, no, false, 0 and off (any case,
     * surrounding spaces ignored); null for anything else.
     */
    public static function boolean($value)
    {
        $value = strtolower(trim((string) $value));

        if (in_array($value, array('y', 'yes', 'true', '1', 'on'), true)) {
            return true;
        }
        if (in_array($value, array('n', 'no', 'false', '0', 'off'), true)) {
            return false;
        }

        return null;
    }

    /**
     * A whole-number parameter, or null when it isn't set or isn't a whole number.
     */
    protected function intParam($params, $name)
    {
        $value = trim($this->param($params, $name));

        if (! preg_match('/^[+-]?[0-9]{1,18}$/D', $value)) {
            return null;
        }

        return (int) $value;
    }

    /**
     * A list parameter, split on any of $separators, trimmed, without empty items;
     * $fallback when the parameter isn't set.
     */
    protected function listParam($params, $name, array $fallback = array(), $separators = '|')
    {
        if (! is_array($params) || ! array_key_exists($name, $params)) {
            return $fallback;
        }

        return self::splitList($this->param($params, $name), $separators);
    }

    /**
     * Split a string on any of the characters in $separators; items are trimmed and empty ones dropped.
     */
    protected static function splitList($value, $separators)
    {
        if ($separators === '') {
            $separators = '|';
        }

        $items = preg_split('/[' . preg_quote($separators, '/') . ']/u', (string) $value);
        if ($items === false) {
            $items = explode(substr($separators, 0, 1), (string) $value);
        }

        return array_values(array_filter(array_map('trim', $items), function ($item) {
            return $item !== '';
        }));
    }

    /**
     * Join list items, wrapping each in quotes when quote="single" or quote="double".
     * A quote character inside an item is doubled, as SQL expects ('it''s').
     *
     * EE trims parameter values, so output_separator=", " arrives as ","; entities are
     * decoded so ",&#32;" can stand for a comma and a space.
     */
    protected function joinList(array $items, array $params, $defaultSeparator = '|')
    {
        $separator = html_entity_decode($this->param($params, 'output_separator', $defaultSeparator), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $quote = strtolower(trim($this->param($params, 'quote')));
        $char = $quote === 'single' ? "'" : ($quote === 'double' ? '"' : '');

        if ($char !== '') {
            $items = array_map(function ($item) use ($char) {
                return $char . str_replace($char, $char . $char, $item) . $char;
            }, $items);
        }

        return implode($separator, $items);
    }
}
