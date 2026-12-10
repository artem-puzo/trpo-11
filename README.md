# Практическая работа №9. PHP MVC интернет-магазин: корзина, session и контроллер действий

Дисциплина: Технологии разработки программного обеспечения.

Продолжение репозитория работ №7 и №8. Состояние после работы 8 отмечено тегом `pr08-done`.

## Что сделано

- Корзина на основе `$_SESSION`: добавление, изменение количества, удаление, итоговая сумма.
- `CartService` (`src/Model/CartService.php`) содержит всю логику корзины. Подход выбран один: сервис, а не модель корзины. Он работает с массивом из сессии и берёт сведения о товарах из `ProductRepository`.
- `CartController` принимает POST-запросы, меняет корзину через сервис и делает redirect.
- Представления: `cart/index.php` (таблица), `cart/empty.php` (пустая корзина).
- Кнопка «В корзину» в каталоге и на странице товара.
- Счётчик корзины в шапке (`layout.php`) и flash-сообщения.
- `session_start()` вызывается один раз в `public/index.php`.

Технологии: PHP 8, HTML, CSS, Git.

## Запуск

Нужен PHP 8.0 или новее.

```
git clone <ссылка на репозиторий>
cd <папка репозитория>
php -S localhost:8000 -t public
```

Открыть http://localhost:8000/catalog

Проверка сценариев из `cart_scenarios.json` и каталога:

```
php tests/check_cart.php
php tests/check_cases.php
```

## Структура

```
public/              index.php (точка входа и session_start), assets
src/Core/            Router, View
src/Controller/      Home, Catalog, Cart, Error
src/Model/           Product, Category, CartService, PageData
src/Repository/      ProductRepository, CategoryRepository
views/               шаблоны (layout, home, catalog, cart, error)
data/                routes.csv, products.json, cart_scenarios.json, pages.json,
                     categories.json, products-catalog.json, catalog_cases.csv
tests/               check_cart.php, check_cases.php
docs/                результаты проверки
```

`products.json` теперь берётся из dataset работы 9 (4 товара без категорий). Набор из работы 8 (24 товара) сохранён как `products-catalog.json`, на нём работает `check_cases.php`.

## Маршруты

| Маршрут | Контроллер | Метод | Результат |
|---------|------------|-------|-----------|
| GET /cart | CartController | index | таблица корзины или «Корзина пуста» |
| POST /cart/add | CartController | add | добавляет товар, redirect на страницу, откуда пришли (по умолчанию /catalog) |
| POST /cart/update | CartController | update | меняет количество, redirect на /cart |
| POST /cart/remove | CartController | remove | удаляет позицию, redirect на /cart |

Остальные маршруты описаны в `data/routes.csv`. GET-запрос на `/cart/add` даёт 404, потому что такого маршрута для GET нет.

## Что хранится в session

- `$_SESSION['cart']` — массив `[id товара => количество]`, например `[1 => 2, 4 => 1]`. Названия и цены в сессию не копируются, они берутся из `ProductRepository` при каждом показе корзины. Если цена в `products.json` изменится, в корзине она тоже изменится.
- `$_SESSION['flash']` — сообщение для пользователя. `index.php` забирает его в начале запроса и сразу удаляет, поэтому оно показывается один раз.

## Почему изменения делаются через POST

GET-запрос должен только показывать данные. Если добавление было бы ссылкой GET, его мог бы выполнить поисковый робот или предзагрузка страницы браузером. После POST выполняется redirect (303), поэтому обновление страницы повторяет уже GET, а не добавление товара ещё раз.

## Где считается сумма

Только в `CartService`: `lines()` считает сумму позиции (цена × количество), `total()` — общую сумму. В `cart/index.php` суммы не считаются, там только вывод. Счётчик в шапке — `CartService::count()`.

## Обработка ошибок

- прямой переход на `/cart` в новой сессии -> «Корзина пуста», без warning (ключ `cart` создаётся в конструкторе `CartService`);
- количество 0, отрицательное или не число -> корзина не меняется, сообщение об ошибке;
- несуществующий id товара -> «Не удалось добавить товар»;
- адрес возврата `back` принимается только если он начинается с одного `/` (защита от перехода на чужой сайт);
- повреждённый `products.json` -> сообщение на странице, статус 500.

Результаты проверки — в `docs/check.md`.
