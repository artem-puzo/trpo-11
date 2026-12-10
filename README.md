# Практическая работа №7. PHP MVC интернет-магазин

Дисциплина: Технологии разработки программного обеспечения.
Тема: каркас приложения, маршрутизация и контроллеры.

## Что сделано

Каркас учебного интернет-магазина на чистом PHP (без фреймворка) по схеме MVC:

- единая точка входа `public/index.php`;
- класс `Router`, который читает таблицу маршрутов из `data/routes.csv`;
- контроллеры `HomeController`, `CatalogController`, `ErrorController`;
- представления с общим `layout.php`;
- собственная страница 404 с HTTP-статусом 404;
- базовый CSS.

Используемые технологии: PHP 8, HTML, CSS, Git.

## Запуск

Нужен PHP 8.0 или новее.

```
git clone <ссылка на репозиторий>
cd trpo-pr07-student
php -S localhost:8000 -t public
```

После этого открыть в браузере http://localhost:8000/

## Структура

```
public/          index.php (точка входа), assets (css, логотип)
src/Core/        Router, View
src/Controller/  контроллеры
src/Model/       Product, PageData
views/           шаблоны (layout, home, catalog, error)
data/            routes.csv и pages.json из dataset
docs/            результаты проверки
```

## Где используется dataset

- `data/routes.csv` читает `Router::loadRoutes()`, из него берутся все маршруты.
- `data/pages.json` читает `PageData::load()`. Название магазина, описание и преимущества выводятся на главной, в шапке и на странице «О магазине».
- `public/assets/shop-logo.svg` показывается на главной странице.

## Как работает запрос

`index.php` -> `Router::match()` -> контроллер -> `View::render()` -> `layout.php` + шаблон страницы.

Router только находит пару «контроллер — метод» и ничего не выводит. Контроллер готовит данные. View только выводит HTML и не знает про маршруты.

## Таблица маршрутов

| Маршрут | Контроллер | Метод | Представление | Статус |
|---------|------------|-------|---------------|--------|
| GET / | HomeController | index | views/home/index.php | 200 |
| GET /catalog | CatalogController | index | views/catalog/index.php | 200 |
| GET /about | HomeController | about | views/home/about.php | 200 |
| GET /missing | ErrorController | notFound | views/error/404.php | 404 |
| любой другой адрес | ErrorController | notFound | views/error/404.php | 404 |

## Обработка ошибок

- неизвестный адрес -> страница 404, а не PHP warning;
- нет файла `pages.json` или он сломан -> берутся значения по умолчанию, сайт не падает;
- пустой список товаров или преимуществ -> выводится сообщение «пока нет».

Результаты ручной проверки — в `docs/check.md`.

## Что не сделано (будет в следующих работах)

Настоящая модель и хранение товаров. Пока в каталоге три тестовых товара прямо в `CatalogController`.
