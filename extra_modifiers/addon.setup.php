<?php

/**
 * Extra Modifiers for ExpressionEngine 7+
 *
 * Adds variable modifiers that work on any template variable: custom fields,
 * embed parameters, early-parsed variables from other add-ons ({get:...}), etc.
 * EE registers them for every add-on folder present, so no install step is needed.
 *
 * Each name below maps to Modifiers/Ucfirst_name.php. Names must be valid PHP class
 * names once the first letter is uppercased, and not PHP reserved words (see CONTRIBUTING.md).
 */

if (! defined('EXTRA_MODIFIERS_VERSION')) {
    define('EXTRA_MODIFIERS_VERSION', '1.1.0');
}

return array(
    'author'      => 'Ignetic Media',
    'author_url'  => 'https://github.com/ignetic/ee-extra-modifiers',
    'docs_url'    => 'https://github.com/ignetic/ee-extra-modifiers#readme',
    'name'        => 'Extra Modifiers',
    'description' => 'Extra variable modifiers: guards that output a value only when it is valid (:integer, :email, :not_empty), and formatters (:lowercase, :title_case and more).',
    'version'     => EXTRA_MODIFIERS_VERSION,
    'namespace'   => 'Ignetic\ExtraModifiers',
    'settings_exist' => false,
    'modifiers'   => array(
        // Guards
        'integer',
        'email',
        'not_empty',
        'has_content',
        'fallback',
        // Formatters
        'lowercase',
        'uppercase',
        'ucfirst',
        'title_case',
        'sentence_case',
    ),
);
