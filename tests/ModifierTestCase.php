<?php

namespace Ignetic\ExtraModifiers\Tests;

use PHPUnit\Framework\TestCase;

abstract class ModifierTestCase extends TestCase
{
    /**
     * Run a modifier the way EE does: by its template name.
     */
    protected function modify($name, $data, array $params = array())
    {
        $class = 'Ignetic\\ExtraModifiers\\Modifiers\\' . ucfirst($name);

        return (new $class())->modify($data, $params);
    }

    /**
     * Assert each [input, params, expected] case.
     */
    protected function assertCases($name, array $cases)
    {
        foreach ($cases as $label => $case) {
            list($input, $params, $expected) = $case;
            $this->assertSame($expected, $this->modify($name, $input, $params), is_string($label) ? $label : json_encode($case));
        }
    }
}
