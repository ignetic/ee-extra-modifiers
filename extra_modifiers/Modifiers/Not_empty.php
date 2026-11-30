<?php

namespace Ignetic\ExtraModifiers\Modifiers;

use Ignetic\ExtraModifiers\Library\Modifier;
use Ignetic\ExtraModifiers\Library\Text;

/**
 * :not_empty — outputs the value only when it has visible content; otherwise a fallback.
 *
 * A rich-text field an editor has cleared often still holds <p>&nbsp;</p> or <p><br></p>,
 * which EE treats as content. This treats as empty: whitespace (including &nbsp; and
 * zero-width characters), empty tags and HTML comments. The value itself is output unchanged.
 *
 *   {if "{body:not_empty}"}<section>{body}</section>{/if}
 *   {summary:not_empty default="No summary yet"}
 *
 * Parameters:
 *   default  output when the value is empty; default empty
 *   html     "no" = don't strip tags; only whitespace and &nbsp; count as empty
 *   allow    tags that count as content on their own; default "img|iframe|video|audio|object|embed|svg|canvas"
 *            (allow="" means no tag counts on its own)
 *
 * Also available as :has_content.
 */
class Not_empty extends Modifier
{
    const CONTENT_TAGS = array('img', 'iframe', 'video', 'audio', 'object', 'embed', 'svg', 'canvas');

    public function modify($data, $params = array(), $tagdata = false)
    {
        $params = is_array($params) ? $params : array();
        $default = $this->param($params, $this->defaultParam(), $this->param($params, 'default'));

        if (is_array($data) || is_object($data)) {
            return $default;
        }

        $data = (string) $data;
        $html = $this->flag($params, 'html', $this->htmlByDefault());
        $tags = $this->listParam($params, 'allow', self::CONTENT_TAGS);

        return Text::isBlank($data, $html, $tags) ? $default : $data;
    }

    /**
     * The parameter that holds the fallback output.
     */
    protected function defaultParam()
    {
        return 'default';
    }

    protected function htmlByDefault()
    {
        return true;
    }
}
