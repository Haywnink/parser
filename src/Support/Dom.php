<?php
declare(strict_types=1);

namespace App\Support;

use DOMDocument;
use DOMXPath;

final class Dom
{
    public static function xp(string $html): DOMXPath
    {
        libxml_use_internal_errors(true);
        $dom = new DOMDocument();
        $dom->loadHTML($html);
        libxml_clear_errors();
        return new DOMXPath($dom);
    }

    public static function oneText(DOMXPath $xp, string $xpath): string
    {
        $n = $xp->query($xpath);
        return ($n && $n->length) ? Str::clean($n->item(0)?->textContent ?? '') : '';
    }

    public static function oneHtml(DOMXPath $xp, string $xpath): string
    {
        $n = $xp->query($xpath);
        if (!$n || !$n->length) return '';
        $node = $n->item(0);
        return $node?->ownerDocument?->saveHTML($node) ?: '';
    }

    /** @return list<string> */
    public static function allAttr(DOMXPath $xp, string $xpath): array
    {
        $out = [];
        foreach ($xp->query($xpath) as $attr) {
            $val = trim((string)$attr->nodeValue);
            if ($val !== '') $out[] = $val;
        }
        return $out;
    }
}
