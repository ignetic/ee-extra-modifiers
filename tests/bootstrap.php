<?php

require __DIR__ . '/../vendor/autoload.php';

if (! interface_exists('ExpressionEngine\Service\Template\Variables\ModifierInterface')) {
    require __DIR__ . '/stubs/ModifierInterface.php';
}
