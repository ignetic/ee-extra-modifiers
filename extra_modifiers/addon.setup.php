<?php

/**
 * Extra Modifiers for ExpressionEngine 7+
 *
 * Adds variable modifiers that work on any template variable: custom fields,
 * embed parameters, early-parsed variables from other add-ons ({get:...}), etc.
 * EE registers them for every add-on folder present, so no install step is needed.
 */

if (! defined('EXTRA_MODIFIERS_VERSION')) {
    define('EXTRA_MODIFIERS_VERSION', '1.0.0');
}

return array(
    'author'      => 'Ignetic Media',
    'author_url'  => 'https://github.com/ignetic/ee-extra-modifiers',
    'docs_url'    => 'https://github.com/ignetic/ee-extra-modifiers#readme',
    'name'        => 'Extra Modifiers',
    'description' => 'Extra variable modifiers, starting with :integer, a whole-number guard for values used in SQL, URLs and parameters.',
    'version'     => EXTRA_MODIFIERS_VERSION,
    'namespace'   => 'Ignetic\ExtraModifiers',
    'settings_exist' => false,
    'modifiers'   => array(
        'integer',
    ),
);
