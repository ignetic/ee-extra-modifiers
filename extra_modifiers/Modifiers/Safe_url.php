<?php

namespace Ignetic\ExtraModifiers\Modifiers;

use Ignetic\ExtraModifiers\Library\Guard;

/**
 * :safe_url — outputs the value only when it is a well-formed http or https URL; otherwise a fallback.
 *
 * For links and redirects taken from parameters or the request. Rejected:
 * javascript:, data: and every other scheme; addresses with a user name (https://good.com@evil.com);
 * spaces, quotes, angle brackets, backslashes, braces and other characters a URL can't
 * contain unencoded; and protocol-relative //evil.com. The output is safe in an href.
 *
 *   <a href="{embed:link:safe_url default='/'}">
 *   {get:return:safe_url relative="yes" domains="example.com|*.example.com" default="/"}
 *
 * Parameters (plus default, min_length and max_length, shared by every guard):
 *   schemes   allowed schemes; default "http|https"
 *   relative  "yes" = also allow paths on this site, starting with a single / ("/shop?page=2")
 *   domains   only these hosts, separated by |. "*.example.com" also matches subdomains
 *             (but not example.com itself). Relative paths aren't affected
 */
class Safe_url extends Guard
{
    // Characters a URL can contain: RFC 3986 unreserved and reserved characters, and %,
    // minus the apostrophe, so the output is also safe inside quotes
    const URL_CHARS = '/^[A-Za-z0-9\-._~:\/?#\[\]@!$&()*+,;=%]+$/D';

    protected function check($value, array $params)
    {
        if (! preg_match(self::URL_CHARS, $value) || preg_match('/%(?![0-9A-Fa-f]{2})/', $value)) {
            return null;
        }

        // A path on this site: one /, not // (another host) or /\ (treated as // by browsers)
        if ($value[0] === '/') {
            return ($this->flag($params, 'relative') && ! preg_match('#^/[/\\\\]#', $value)) ? $value : null;
        }

        $parts = parse_url($value);
        if ($parts === false || empty($parts['scheme']) || empty($parts['host'])) {
            return null;
        }

        $schemes = array_map('strtolower', $this->listParam($params, 'schemes', array('http', 'https')));
        if (! in_array(strtolower($parts['scheme']), $schemes, true)) {
            return null;
        }

        // The scheme must be followed by //host, so "https:evil.com" isn't read loosely
        if (! preg_match('#^[A-Za-z][A-Za-z0-9+.\-]*://#', $value)) {
            return null;
        }

        // No user name or password: https://good.example@evil.example goes to evil.example
        $rest = substr($value, strpos($value, '://') + 3);
        $authority = substr($rest, 0, strcspn($rest, '/?#'));
        if (isset($parts['user']) || isset($parts['pass']) || strpos($authority, '@') !== false) {
            return null;
        }

        $host = strtolower($parts['host']);
        if (! $this->validHost($host)) {
            return null;
        }

        $domains = $this->listParam($params, 'domains');
        if ($domains && ! $this->hostAllowed($host, $domains)) {
            return null;
        }

        return $value;
    }

    private function validHost($host)
    {
        // An IPv6 address in brackets
        if ($host !== '' && $host[0] === '[') {
            return (bool) filter_var(trim($host, '[]'), FILTER_VALIDATE_IP, FILTER_FLAG_IPV6);
        }

        return (bool) preg_match('/^(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)*[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?$/D', $host);
    }

    private function hostAllowed($host, array $domains)
    {
        foreach ($domains as $domain) {
            $domain = strtolower($domain);
            if (strpos($domain, '*.') === 0) {
                $suffix = substr($domain, 1);
                if (strlen($host) > strlen($suffix) && substr($host, -strlen($suffix)) === $suffix) {
                    return true;
                }
            } elseif ($host === $domain) {
                return true;
            }
        }

        return false;
    }
}
