<?php

namespace Ignetic\ExtraModifiers\Library;

/**
 * Base class for formatters: modifiers that change how a value reads.
 * Arrays and objects give an empty string.
 */
abstract class Formatter extends Modifier
{
    public function modify($data, $params = array(), $tagdata = false)
    {
        if (is_array($data) || is_object($data)) {
            return '';
        }

        return (string) $this->format((string) $data, is_array($params) ? $params : array());
    }

    /**
     * @param string $value
     * @param array  $params
     * @return string
     */
    abstract protected function format($value, array $params);
}
