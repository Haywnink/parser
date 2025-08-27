<?php
declare(strict_types=1);

namespace App\Parsers;

use App\DTO\ProductDTO;
use App\Support\Dom;

final class SheinProductParser
{
    public function parse(string $html): ProductDTO
    {
        $xp = Dom::xp($html);

        $title    = $this->parseTitle($xp);
        $price    = $this->parsePrice($xp);
        $discount = $this->parseDiscount($xp);
        $category = $this->parseCategory($xp);
        $rating   = $this->parseRating($xp);
        $images   = $this->parseImages($xp);

        return new ProductDTO($title, $price, $discount, $category, $rating, $images);
    }

    private function parseTitle(\DOMXPath $xp): string
    {
        return Dom::oneText($xp, '//span[contains(@class,"fsp-element")][1]');
    }

    private function parsePrice(\DOMXPath $xp): string
    {
        $html = Dom::oneHtml($xp, '//*[@id="productMainPriceId"][1]');
        if ($html && preg_match('~\$.*?<span[^>]*>(\d+)</span>\s*\.?\s*(\d{1,2})~is', $html, $m)) {
            return "{$m[1]}.{$m[2]}";
        }
        $text = Dom::oneText($xp, '//*[@id="productMainPriceId"][1]');
        $text = str_replace(',', '.', $text);
        if (preg_match('~(\d+)\s*\.\s*(\d{1,2})~', $text, $m)) return "{$m[1]}.{$m[2]}";
        if (preg_match('~\d+(?:\.\d{1,2})?~', $text, $m)) return $m[0];
        return '';
    }

    private function parseDiscount(\DOMXPath $xp): string
    {
        $afterPrice = Dom::oneText(
            $xp,
            '((//*[@id="productMainPriceId"])[1]/following::*[contains(@class,"productDiscountPercent")])[1]'
        );
        return $afterPrice !== ''
            ? $afterPrice
            : Dom::oneText($xp, '//*[contains(@class,"productDiscountPercent")][1]');
    }

    private function parseCategory(\DOMXPath $xp): string
    {
        return Dom::oneText(
            $xp,
            '(//div[contains(@class,"bread-crumb__inner")]//a[contains(@class,"bread-crumb__item-link")])[last()]'
        );
    }

    private function parseRating(\DOMXPath $xp): string
    {
        $selectors = [
            '(//div[contains(@class,"rate-num")])[1]',
            '//*[@aria-label[contains(.,"Average Rating")]][1]/@aria-label',
            '//div[contains(@class,"product-intro__head-reviews")]//div[contains(@class,"common-rate")]//text()',
            '//div[contains(@class,"bsc-common-rate")]//text()',
            '//span[contains(@class,"rating")]//text()',
            '//div[contains(@class,"reviews")]//span[contains(@class,"rating")]//text()',
            '//div[contains(@class,"product-rating")]//text()'
        ];
        
        foreach ($selectors as $selector) {
            $r = Dom::oneText($xp, $selector);
            if ($r !== '') {
                if (str_contains($selector, 'aria-label') && preg_match('~Average Rating\s*([0-9]+(?:\.[0-9]+)?)~i', $r, $m)) {
                    return $m[1];
                }

                if (preg_match('~\d+(?:\.\d+)?~', str_replace(',', '.', $r), $m)) {
                    return $m[0];
                }
            }
        }
        
        return '';
    }

    /** @return list<string> */
    private function parseImages(\DOMXPath $xp): array
    {
        $candidates = [
            ...Dom::allAttr($xp, '//div[contains(@class,"crop-image-container")]/@data-before-crop-src'),
            ...Dom::allAttr($xp, '//div[contains(@class,"normal-picture")]//img/@data-src'),
            ...Dom::allAttr($xp, '//div[contains(@class,"normal-picture")]//img/@src'),
            ...Dom::allAttr($xp, '//ul[contains(@class,"thumbs-picture")]//img/@src'),
        ];

        $urls = [];
        foreach ($candidates as $u) {
            $u = trim(str_starts_with($u, '//') ? 'https:' . $u : $u);
            if (!preg_match('~^https?://~i', $u)) continue;
            if (stripos($u, 'placeholder') !== false || stripos($u, 'bg-grey') !== false) continue;
            $urls[$u] = true;
        }
        $urls = array_keys($urls);

        $prefer = array_values(array_filter($urls, fn($u) => str_contains($u, 'thumbnail_900x')));
        return $prefer ?: $urls;
    }
}
