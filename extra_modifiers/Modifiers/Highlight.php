<?php

namespace Ignetic\ExtraModifiers\Modifiers;

use Ignetic\ExtraModifiers\Library\Formatter;
use Ignetic\ExtraModifiers\Library\Text;

/**
 * :highlight — wraps search words in the text in <mark>, for search results.
 *
 * Matching ignores case and works in any script. Only text is searched: tags, entities
 * and {variables} are left alone, so a search for "href" doesn't break links. The marked
 * text comes from the value itself, so a search phrase from the request can't add HTML.
 *
 *   {title:highlight phrase="{get:q}"}
 *   {excerpt:highlight phrase="{embed:keywords}" tag="strong" class="hit"}
 *   {title:highlight phrase="red lamp" exact="yes"}
 *
 * Parameters:
 *   phrase      what to highlight. Each word is highlighted separately, ignoring words
 *               shorter than min_letters
 *   exact       "yes" = highlight only the whole phrase
 *   min_letters shortest word to highlight; default 2
 *   tag         mark (default), strong, em, b or span
 *   class       a class for the tag
 */
class Highlight extends Formatter
{
    const TAGS = array('mark', 'strong', 'em', 'b', 'span');

    protected function format($value, array $params)
    {
        $phrase = trim(html_entity_decode($this->param($params, 'phrase'), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        if ($phrase === '') {
            return $value;
        }

        if ($this->flag($params, 'exact')) {
            $terms = array($phrase);
        } else {
            $min = $this->intParam($params, 'min_letters');
            $min = $min === null ? 2 : max(1, $min);
            $terms = array_filter(preg_split('/\s+/u', $phrase) ?: array(), function ($word) use ($min) {
                return Text::length($word) >= $min;
            });
        }
        if (! $terms) {
            return $value;
        }

        // Longest first, so "lamps" is preferred over "lamp" where both match
        usort($terms, function ($a, $b) {
            return strlen($b) - strlen($a);
        });
        $pattern = '/(' . implode('|', array_map(function ($term) {
            return preg_quote($term, '/');
        }, $terms)) . ')/iu';

        $tag = strtolower(trim($this->param($params, 'tag', 'mark')));
        $tag = in_array($tag, self::TAGS, true) ? $tag : 'mark';
        $class = preg_replace('/[^A-Za-z0-9_\- ]/', '', $this->param($params, 'class'));
        $open = '<' . $tag . ($class !== '' ? ' class="' . $class . '"' : '') . '>';
        $close = '</' . $tag . '>';

        return Text::mapText($value, function ($piece, $protected) use ($pattern, $open, $close) {
            if ($protected) {
                return $piece;
            }
            $marked = preg_replace($pattern, $open . '$1' . $close, $piece);
            return $marked === null ? $piece : $marked;
        });
    }
}
