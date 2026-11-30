<?php

namespace Ignetic\ExtraModifiers\Modifiers;

use Ignetic\ExtraModifiers\Library\Formatter;
use Ignetic\ExtraModifiers\Library\Text;

/**
 * :encode_email — hides email addresses from simple scrapers by writing them as HTML entities.
 *
 * Browsers show and follow the addresses as normal; the page source has
 * &#x6e;&#97;... instead of the address. Addresses in text and in mailto: links are
 * both encoded. No JavaScript is needed. It deters simple harvesters, not determined ones.
 *
 *   {body:encode_email}
 *   {contact_text:encode_email link="yes"}       also links plain addresses with mailto:
 *
 * Parameters:
 *   link  "yes" = turn addresses in text (not already in a link) into mailto: links
 */
class Encode_email extends Formatter
{
    const EMAIL = '[A-Za-z0-9._%+\-]+@[A-Za-z0-9](?:[A-Za-z0-9\-]*[A-Za-z0-9])?(?:\.[A-Za-z0-9](?:[A-Za-z0-9\-]*[A-Za-z0-9])?)*\.[A-Za-z]{2,}';

    protected function format($value, array $params)
    {
        $link = $this->flag($params, 'link');
        $inLink = false;
        $email = '/' . self::EMAIL . '/';

        // Text: encode addresses, optionally linking those not already inside a link
        $value = Text::mapText($value, function ($piece, $protected) use ($link, $email, &$inLink) {
            if ($protected) {
                if (preg_match('/^<a\b/i', $piece)) {
                    $inLink = true;
                } elseif (preg_match('/^<\/a\s*>/i', $piece)) {
                    $inLink = false;
                }
                return $piece;
            }

            $result = preg_replace_callback($email, function ($m) use ($link, $inLink) {
                $encoded = self::encode($m[0]);
                return ($link && ! $inLink) ? '<a href="' . self::encode('mailto:') . $encoded . '">' . $encoded . '</a>' : $encoded;
            }, $piece);

            return $result === null ? $piece : $result;
        });

        // Tags: encode mailto: links and addresses in attribute values
        $result = preg_replace_callback('/<[a-zA-Z][^>]*>/', function ($tag) use ($email) {
            $inner = preg_replace_callback('/(?:mailto:)?' . self::EMAIL . '/i', function ($m) {
                return self::encode($m[0]);
            }, $tag[0]);
            return $inner === null ? $tag[0] : $inner;
        }, $value);

        return $result === null ? $value : $result;
    }

    /**
     * Each character as an HTML entity, alternating hex and decimal.
     */
    public static function encode($text)
    {
        $out = '';
        foreach (str_split($text) as $i => $char) {
            $out .= ($i % 2) ? '&#' . ord($char) . ';' : '&#x' . dechex(ord($char)) . ';';
        }

        return $out;
    }
}
