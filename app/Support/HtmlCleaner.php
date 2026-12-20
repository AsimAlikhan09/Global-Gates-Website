<?php

namespace App\Support;

use DOMDocument;

/**
 * Keeps the formatting an article needs and drops everything else, so text pasted
 * from Word or another site cannot bring styles or scripts onto the public page.
 */
class HtmlCleaner
{
    private const TAGS = 'p|h2|h3|h4|ul|ol|li|strong|b|em|i|u|a|blockquote|br|hr|table|thead|tbody|tr|th|td';

    private const DROPPED = 'script|style|iframe|object|embed|form|svg|math|template|noscript|title|head';

    public static function clean(string $html): string
    {
        if (trim(strip_tags($html)) === '') {
            return '';
        }

        $html = preg_replace('~<('.self::DROPPED.')\b.*?</\1\s*>|<!--.*?-->~is', '', self::balanced($html));
        $html = strip_tags($html, '<'.str_replace('|', '><', self::TAGS).'>');

        // Rebuild every tag bare; a link keeps its address when it is a safe one.
        $html = preg_replace_callback('~<(/?)('.self::TAGS.')\b([^>]*)>~i', function (array $tag): string {
            $safe = strtolower($tag[2]) === 'a'
                && preg_match('~\shref="((?:https?://|mailto:|tel:|/(?!/)|\#)[^"]*)"~i', $tag[3], $href);

            return '<'.$tag[1].strtolower($tag[2]).($safe ? ' href="'.e($href[1], false).'"' : '').'>';
        }, $html);

        // Anything else that still looks like a tag becomes plain text.
        return trim(preg_replace('~<(?!/?(?:'.self::TAGS.')(?:>| href="))~', '&lt;', $html));
    }

    /**
     * Close tags left open, so an article can never break the page around it.
     */
    private static function balanced(string $html): string
    {
        $document = new DOMDocument;
        $document->loadHTML('<?xml encoding="UTF-8"><div id="article">'.$html.'</div>', LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET);

        return $document->saveHTML($document->getElementById('article')) ?: '';
    }
}
