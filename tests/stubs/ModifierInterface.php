<?php

/*
 * Stand-in for ExpressionEngine's interface, so the tests run without EE installed.
 * Matches system/ee/ExpressionEngine/Service/Template/Variables/ModifierInterface.php (EE 7.5).
 */

namespace ExpressionEngine\Service\Template\Variables;

interface ModifierInterface
{
    public function modify($data, $params = array(), $tagdata = false);
}
