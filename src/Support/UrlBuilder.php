<?php
declare(strict_types=1);

namespace App\Support;

final class UrlBuilder
{
    public static function productById(int|string $id, string $region = 'us'): string
    {
        $id = (string)$id;
        $region = strtolower($region);
        return "https://{$region}.shein.com/goods-p-{$id}.html";
    }

    public static function extractIdFromHtml(string $html): ?string
    {
        if (preg_match('~p-(\d+)\.html~i', $html, $m)) {
            return $m[1];
        }
        return null;
    }
}
