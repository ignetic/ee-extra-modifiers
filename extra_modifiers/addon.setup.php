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
    define('EXTRA_MODIFIERS_VERSION', '1.5.0');
}

return array(
    'author'      => 'Ignetic Media',
    'author_url'  => 'https://github.com/ignetic/ee-extra-modifiers',
    'docs_url'    => 'https://github.com/ignetic/ee-extra-modifiers#readme',
    'name'        => 'Extra Modifiers',
    'description' => 'Extra variable modifiers: guards that output a value only when it is valid (:integer, :one_of, :email, :date, :not_empty and more), and formatters (:strip_tags, :title_case and more).',
    'version'     => EXTRA_MODIFIERS_VERSION,
    'namespace'   => 'Ignetic\ExtraModifiers',
    'settings_exist' => false,
    'modifiers'   => array(
        // Guards
        'integer',
        'integer_list',
        'decimal',
        'one_of',
        'one_of_list',
        'slug',
        'date',
        'email',
        'safe_url',
        'uuid',
        'hex_color',
        'ip',
        'charset',
        'base64',
        'yes_no',
        'is_true',
        'is_false',
        'not_empty',
        'has_content',
        'fallback',
        // Formatters
        'lowercase',
        'uppercase',
        'ucfirst',
        'title_case',
        'sentence_case',
        'strip_tags',
        'random',
        'word_limit',
        'word_count',
        'substr',
        'pad',
        'roman',
        'hash',
        'highlight',
        'nl2br',
        'external_links',
        'encode_email',
        'base64_encode',
        'base64_decode',
    ),
);
