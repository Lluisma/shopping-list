# Supermarket Shopping List

[![Software License][ico-license]](LICENSE.md)
[![PHP Version][ico-php-version]](https://hub.docker.com/_/php)


A simple shopping list

## List mode

* Shows all items, grouped by categories

* Click on any item marks it as pre-selected (it will be appear on *shop mode*)

* *Another click returns it to non selected status*

* [**+**] button allows you to add a new item to any category

* [&check;] button removes all pre-selections


## Shop mode

* Shows only the items pre-selected on *list mode*, grouped by categories

* Click on any item marks it as buyed

* *Another click returns it to pre-selected status*

## Docker execution

> docker build -t app-shopping-list . --no-cache
> docker run -d --rm --name shoplist -p 8080:80 -v "$(pwd)":/var/www/html app-shopping-list

(docker run --rm --user "$(id -u):$(id -g)" -v "$PWD:/app" -w /app composer:2 install)


## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.

[ico-license]: https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square
[ico-php-version]: https://img.shields.io/badge/PHP-7.4--fpm-blue?style=flat-square


