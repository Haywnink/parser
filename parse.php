<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use App\Parsers\SheinProductParser;
use App\Support\UrlBuilder;

$htmlFile = __DIR__ . '/page.html';
if (!file_exists($htmlFile)) {
    fwrite(STDERR, "Файл HTML не найден: {$htmlFile}\n");
    exit(1);
}

$html = file_get_contents($htmlFile) ?: '';

$parser = new SheinProductParser();
$product = $parser->parse($html);

$id = UrlBuilder::extractIdFromHtml($html);
$bonusUrl = $id ? UrlBuilder::productById($id, 'us') : null;

echo "<pre>";
print_r($product);
echo "\nURL: " . ($bonusUrl ?? 'ID не найден в HTML') . "\n";
echo "</pre>";
