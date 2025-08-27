<?php
declare(strict_types=1);

namespace App\Support;

final class Str
{
    public static function clean(string $s): string
    {
        $s = html_entity_decode($s, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $s = preg_replace('~\s+~u', ' ', $s) ?? $s;
        return trim($s);
    }
}
