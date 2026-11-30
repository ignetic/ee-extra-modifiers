<?php

namespace Ignetic\ExtraModifiers\Modifiers;

use Ignetic\ExtraModifiers\Library\Formatter;

/**
 * :external_links — adds target, rel and a class to links that go to other sites.
 *
 * A link is external when its href is an http(s) URL (or protocol-relative //host) whose
 * host isn't this site. This site is the site URL's host in EE (or the request's host),
 * plus any hosts in "domains". Links that already have a target keep it; rel values are
 * added to any already there.
 *
 *   {body:external_links}
 *   {body:external_links class="external" domains="shop.example.com|*.example.com"}
 *   {body:external_links target="" rel="nofollow"}        rel only, same window
 *
 * Parameters:
 *   target   default "_blank"; target="" adds none
 *   rel      default "noopener noreferrer"; rel="" adds none
 *   class    a class to add
 *   domains  more hosts that count as this site, separated by |. "*.example.com" matches subdomains
 */
class External_links extends Formatter
{
    protected function format($value, array $params)
    {
        $own = array_map('strtolower', $this->listParam($params, 'domains'));
        $siteHost = $this->siteHost();
        if ($siteHost !== '') {
            $own[] = $siteHost;
        }

        $target = $this->param($params, 'target', '_blank');
        $rel = preg_split('/\s+/', strtolower(trim($this->param($params, 'rel', 'noopener noreferrer'))), -1, PREG_SPLIT_NO_EMPTY);
        $class = preg_replace('/[^A-Za-z0-9_\- ]/', '', trim($this->param($params, 'class')));

        $result = preg_replace_callback('/<a\b([^>]*)>/i', function ($m) use ($own, $target, $rel, $class) {
            $attrs = $m[1];
            if (! preg_match('/\shref\s*=\s*("([^"]*)"|\'([^\']*)\'|([^\s>]+))/i', ' ' . $attrs, $href)) {
                return $m[0];
            }
            $url = html_entity_decode(isset($href[4]) && $href[4] !== '' ? $href[4] : (isset($href[3]) && $href[3] !== '' ? $href[3] : $href[2]), ENT_QUOTES | ENT_HTML5, 'UTF-8');

            // The host: after any user info (user@host goes to host), before any port
            if (! preg_match('#^(?:https?:)?//([^/?\#]+)#i', trim($url), $authority)) {
                return $m[0];
            }
            $host = $authority[1];
            if (($at = strrpos($host, '@')) !== false) {
                $host = substr($host, $at + 1);
            }
            $host = strtolower(preg_replace('/:\d*$/', '', $host));
            if ($host === '' || self::isOwn($host, $own)) {
                return $m[0];
            }

            if ($target !== '' && ! preg_match('/\starget\s*=/i', ' ' . $attrs)) {
                $attrs .= ' target="' . htmlspecialchars($target, ENT_QUOTES) . '"';
            }
            if ($rel) {
                $attrs = self::mergeAttribute($attrs, 'rel', $rel);
            }
            if ($class !== '') {
                $attrs = self::mergeAttribute($attrs, 'class', preg_split('/\s+/', $class, -1, PREG_SPLIT_NO_EMPTY));
            }

            return '<a' . $attrs . '>';
        }, $value);

        return $result === null ? $value : $result;
    }

    private function siteHost()
    {
        $url = '';
        if (function_exists('ee')) {
            try {
                $url = (string) ee()->config->item('site_url');
            } catch (\Throwable $e) {
                $url = '';
            }
        }
        $host = $url !== '' ? parse_url($url, PHP_URL_HOST) : null;
        if (! $host && isset($_SERVER['HTTP_HOST'])) {
            $host = preg_replace('/:\d+$/', '', (string) $_SERVER['HTTP_HOST']);
        }

        return strtolower((string) $host);
    }

    private static function isOwn($host, array $own)
    {
        foreach ($own as $domain) {
            if ($domain === $host) {
                return true;
            }
            if (strpos($domain, '*.') === 0) {
                $suffix = substr($domain, 1);
                if (strlen($host) > strlen($suffix) && substr($host, -strlen($suffix)) === $suffix) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Add tokens to a space-separated attribute (rel, class), creating it if missing.
     */
    private static function mergeAttribute($attrs, $name, array $tokens)
    {
        $pattern = '/(\s' . $name . '\s*=\s*)("([^"]*)"|\'([^\']*)\')/i';
        if (preg_match($pattern, ' ' . $attrs, $m)) {
            $existing = isset($m[4]) && $m[4] !== '' ? $m[4] : $m[3];
            $merged = array_unique(array_merge(preg_split('/\s+/', trim($existing), -1, PREG_SPLIT_NO_EMPTY), $tokens));
            $replacement = $m[1] . '"' . htmlspecialchars(implode(' ', $merged), ENT_QUOTES) . '"';

            return substr(preg_replace($pattern, $replacement, ' ' . $attrs, 1), 1);
        }

        return $attrs . ' ' . $name . '="' . htmlspecialchars(implode(' ', $tokens), ENT_QUOTES) . '"';
    }
}
