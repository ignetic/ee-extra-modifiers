<?php

namespace Ignetic\ExtraModifiers\Modifiers;

use Ignetic\ExtraModifiers\Library\Formatter;

/**
 * :strip_tags — removes HTML tags, leaving the text.
 *
 * For meta descriptions, plain-text excerpts and alt text. Unlike PHP's strip_tags(),
 * text after a bare "<" survives ("x <3 y" stays as it is), the contents of script,
 * style, template and noscript elements are removed, and block tags and line breaks
 * become spaces, so "<p>One</p><p>Two</p>" gives "One Two" rather than "OneTwo".
 * Entities such as &amp; are left as they are.
 *
 *   <meta name="description" content="{body:strip_tags:attr_safe}">
 *   {body:strip_tags allow="em|strong"}
 *
 * Parameters:
 *   allow            tags to keep, such as "em|strong|a". Kept tags lose their attributes
 *                    unless keep_attributes="yes"
 *   keep_attributes  "yes" = kept tags keep their attributes. Only for trusted content:
 *                    attributes can carry links and JavaScript (onclick, href="javascript:...")
 *   collapse         "no" = keep the original spacing; by default runs of whitespace become one space
 *                    and the ends are trimmed
 */
class Strip_tags extends Formatter
{
    const BLOCK_TAGS = 'address|article|aside|blockquote|br|dd|div|dl|dt|figcaption|figure|footer|h[1-6]|header|hr|li|main|nav|ol|p|pre|section|table|tbody|td|tfoot|th|thead|tr|ul';

    protected function format($value, array $params)
    {
        $allow = array_filter(array_map(function ($tag) {
            return preg_replace('/[^a-z0-9]/', '', strtolower($tag));
        }, $this->listParam($params, 'allow')));

        return self::strip($value, $allow, $this->flag($params, 'keep_attributes'), $this->flag($params, 'collapse', true));
    }

    /**
     * Remove tags as described above. Shared with :word_limit and :word_count.
     *
     * @param string $value
     * @param array  $allow          lower-case tag names to keep
     * @param bool   $keepAttributes kept tags keep their attributes
     * @param bool   $collapse       runs of whitespace become one space, ends trimmed
     * @return string
     */
    public static function strip($value, array $allow = array(), $keepAttributes = false, $collapse = true)
    {
        // Elements whose content isn't text, comments, CDATA and doctype/processing instructions
        $value = preg_replace('/<(script|style|template|noscript)\b[^>]*>.*?(?:<\/\1\s*>|$)/is', ' ', (string) $value);
        if ($value !== null) {
            $value = preg_replace('/<!--.*?(?:-->|$)|<!\[CDATA\[.*?(?:\]\]>|$)|<[!?][^>]*>/s', '', $value);
        }
        if ($value === null) {
            return '';
        }

        $value = preg_replace_callback('/<(\/?)([a-zA-Z][a-zA-Z0-9-]*)\b[^>]*>/', function ($m) use ($allow, $keepAttributes) {
            $name = strtolower($m[2]);

            if (in_array($name, $allow, true)) {
                return $keepAttributes ? $m[0] : '<' . $m[1] . $name . '>';
            }

            return preg_match('/^(?:' . self::BLOCK_TAGS . ')$/', $name) ? ' ' : '';
        }, $value);

        if ($value === null) {
            return '';
        }

        if ($collapse) {
            $collapsed = preg_replace('/[\s\x{00A0}]+/u', ' ', $value);
            $value = trim($collapsed === null ? preg_replace('/\s+/', ' ', $value) : $collapsed);
        }

        return $value;
    }
}
