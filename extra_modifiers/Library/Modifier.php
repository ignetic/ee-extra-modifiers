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
        $value = strtolower(trim($this->param($params, $name)));

        if (in_array($value, array('y', 'yes', '1', 'true', 'on'), true)) {
            return true;
        }
        if (in_array($value, array('n', 'no', '0', 'false', 'off'), true)) {
            return false;
        }

        return $fallback;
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
     * A pipe-separated list parameter, trimmed, without empty items; $fallback when not set.
     */
    protected function listParam($params, $name, array $fallback = array())
    {
        if (! is_array($params) || ! array_key_exists($name, $params)) {
            return $fallback;
        }

        $items = array_map('trim', explode('|', $this->param($params, $name)));

        return array_values(array_filter($items, function ($item) {
            return $item !== '';
        }));
    }
}
