<?php
declare(strict_types=1);

namespace App\DTO;

final readonly class ProductDTO implements \JsonSerializable
{
    public function __construct(
        public string $title = '',
        public string $price = '',
        public string $discount = '',
        public string $category = '',
        public string $rating = '',
        /** @var list<string> */
        public array $images = [],
    ) {}

    public function jsonSerialize(): array
    {
        return [
            'title'    => $this->title,
            'price'    => $this->price,
            'discount' => $this->discount,
            'category' => $this->category,
            'rating'   => $this->rating,
            'images'   => $this->images,
        ];
    }
}
