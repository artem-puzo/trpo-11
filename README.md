# Практическая работа №8. PHP MVC интернет-магазин: модели каталога и источник данных

Дисциплина: Технологии разработки программного обеспечения.

Это продолжение репозитория работы №7 (тот же проект, новые коммиты поверх старых).

## Что сделано

- Модели `Product` (id, название, цена, категория, остаток) и `Category` (id, название).
- Товар связан с категорией через поле `category`: там лежит объект `Category`, который находится по `category_id` из `products.json`.
- `CategoryRepository` и `ProductRepository` читают JSON и возвращают объекты моделей. HTML они не формируют.
- `CatalogController` получает репозитории через конструктор и сам JSON не открывает.
- Каталог берёт данные из `products.json` и `categories.json` (тестового массива больше нет).
- Фильтр по категории и сортировка (по названию, по цене, по цене убыванием). Режимы хранятся в URL.
- Карточка товара `/product?id=5`, для неизвестного id возвращается 404.
- Namespace `App\...` и автозагрузка через `spl_autoload_register` (`src/autoload.php`).

Технологии: PHP 8, HTML, CSS, Git.

## Запуск

Нужен PHP 8.0 или новее.

```
git clone <ссылка на репозиторий>
cd <папка репозитория>
php -S localhost:8000 -t public
```

Открыть http://localhost:8000/catalog

Проверка сценариев из `catalog_cases.csv`:

```
php tests/check_cases.php
```

## Структура

```
public/              index.php (точка входа), assets
src/autoload.php     автозагрузка классов
src/Core/            Router, View
src/Controller/      HomeController, CatalogController, ErrorController
src/Model/           Product, Category, PageData
src/Repository/      ProductRepository, CategoryRepository
views/               шаблоны
data/                routes.csv, pages.json, products.json, categories.json, catalog_cases.csv
tests/               check_cases.php
docs/                результаты проверки
```

## Схема MVC и путь запроса

```
GET /catalog?category=1&sort=price
   |
public/index.php
   |  Router::match()  -> ['CatalogController', 'index']   (маршрут из data/routes.csv)
   v
CatalogController::index()      читает category и sort из $_GET и проверяет их
   |  ProductRepository::findAll(1, 'price')
   v
ProductRepository               читает data/products.json, делает объекты Product,
   |                            категорию берёт из CategoryRepository (categories.json),
   |                            фильтрует и сортирует
   v
CatalogController               кладёт массив Product[] и ссылки в массив данных
   |  View::render('catalog/index', [...])
   v
views/catalog/index.php + layout.php   только цикл foreach и вывод HTML
```

- **Router** находит пару «контроллер — метод», HTML не выводит.
- **Controller** принимает параметры, обращается к репозиторию и выбирает представление.
- **Repository** знает про формат хранения (JSON) и возвращает модели.
- **Model** описывает сущность и умеет форматировать цену (`getPriceText()`).
- **View** выводит уже подготовленные данные и не открывает файлы.

Если заменить JSON на базу данных, придётся переписать только репозиторий.

## Маршруты

| Маршрут | Контроллер | Метод | Представление | Статус |
|---------|------------|-------|---------------|--------|
| GET / | HomeController | index | home/index.php | 200 |
| GET /catalog | CatalogController | index | catalog/index.php | 200 |
| GET /about | HomeController | about | home/about.php | 200 |
| GET /missing | ErrorController | notFound | error/404.php | 404 |
| GET /product?id=N | CatalogController | show | catalog/show.php или catalog/not-found.php | 200 / 404 |

Параметры `/catalog`: `category` — id категории, `sort` — `name`, `price` или `price_desc`.

## Обработка ошибок

- неизвестная категория (например, 99) -> пустой каталог с сообщением, а не ошибка;
- неправильное значение `category` или `sort` -> используются значения по умолчанию;
- неизвестный или неверный id товара -> страница «Товар не найден» со статусом 404;
- `products.json` или `categories.json` отсутствует или повреждён -> сообщение на странице и статус 500, без PHP warning.

Результаты проверки — в `docs/check.md`.
