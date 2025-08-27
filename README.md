# Parser

## Установка

Требования: PHP 8.2+, Composer, расширения dom и libxml.

```bash
git clone <repo-url> parser
cd parser
composer install
```

## Запуск

По умолчанию парсер работает с локальным файлом page.html:

```bash
php parse.php
```

Пример результата:

```
App\DTO\ProductDTO Object
(
    [title] => INAWLY Paris Skyline Women's T-Shirt ...
    [price] => 4.55
    [discount] => -50%
    [category] => Women T-Shirts
    [rating] => 4.97
    [images] => Array
        (
            [0] => https://img.ltwebstatic.com/...thumbnail_900x.webp
            ...
        )
)

URL: https://us.shein.com/goods-p-37548052.html
```

## URL

Формирование URL по ID:  
`https://<region>.shein.com/goods-p-<id>.html`  
(например: `https://us.shein.com/goods-p-37548052.html`).

Поддержка разных регионов (us, eu, ru и др.).
