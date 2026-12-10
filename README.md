# Практическая работа №11. PHP MVC интернет-магазин: рефакторинг, автозагрузка и безопасность

Дисциплина: Технологии разработки программного обеспечения.

Финальная версия учебного магазина (работы №7–№11). Состояние перед рефакторингом отмечено тегом `pr10-done`, итоговая версия — тегом `v1.0`.

## Что сделано в работе 11

- `index.php` теперь только подключает автозагрузку и запускает `Application`. Создание объектов и обработка запроса вынесены в `src/Core/Application.php`.
- Общий базовый класс `App\Core\Controller` (методы `flash()` и `redirect()`), из контроллеров убрано дублирование.
- Название магазина передаётся во все представления один раз через `View::share()`, поэтому контроллеры больше не зависят от `PageData` без необходимости.
- Хелпер `e()` (`src/helpers.php`) для экранирования, во всех представлениях вместо длинного `htmlspecialchars()`.
- Единый обработчик неизвестного маршрута (404), ответ 405 для известного адреса с неподходящим методом и обработчик непредвиденных исключений (500).
- `View` при отсутствии шаблона бросает исключение, а не печатает сообщение.
- Редирект после POST возвращает статус 302, как в `route_tests.csv`.
- В `OrderValidator` убран `mb_strlen`, потому что расширение `mbstring` есть не везде.
- Автоматические проверки в папке `tests` по трём файлам dataset.
- Расширен `.gitignore`.

Технологии: PHP 8, HTML, CSS, Git.

## Запуск

Нужен PHP 8.0 или новее.

```
git clone <ссылка на репозиторий>
cd <папка репозитория>
php -S localhost:8000 -t public
```

Открыть http://localhost:8000/catalog

По умолчанию включён локальный режим: при непредвиденной ошибке на странице 500 показывается текст исключения. Чтобы скрыть детали, запустите с переменной `APP_DEBUG=0` (в Windows: `set APP_DEBUG=0`, потом `php -S ...`). Текст ошибки в любом случае пишется в лог PHP.

## Проверки

Все проверки сразу:

```
php tests/run_all.php
```

Отдельно:

| Команда | Что проверяет | Файл dataset |
|---------|---------------|--------------|
| `php tests/lint.php` | синтаксис всех php-файлов (`php -l`) | — |
| `php tests/check_architecture.php` | пункты архитектурного чек-листа | `architecture_checklist.csv` |
| `php tests/check_routes.php` | метод, адрес и HTTP-статус | `route_tests.csv` |
| `php tests/check_security.php` | экранирование, отрицательное количество, неизвестный id | `security_cases.json` |
| `php tests/check_orders.php` | валидация заказа | `order_cases.json` |
| `php tests/check_cart.php` | операции с корзиной | `cart_scenarios.json` |
| `php tests/check_cases.php` | фильтр и сортировка каталога | `catalog_cases.csv` |

`check_routes.php` и `check_security.php` сами запускают временный сервер PHP на свободном порту, поэтому основной сервер для них не нужен.

## Чек-лист архитектуры (architecture_checklist.csv)

| Пункт | Где реализовано |
|-------|-----------------|
| Single entry point | `public/index.php` — единственный php-файл в `public` |
| Router without HTML | `src/Core/Router.php` только сопоставляет адрес и пару «контроллер — метод», ничего не выводит |
| Controllers choose views | `src/Controller/*`: каждый контроллер вызывает `$this->view->render(...)` или делает redirect |
| Models without HTTP globals | `src/Model`, `src/Repository`, `src/Service`, `src/Validator` не используют `$_GET`, `$_POST`, `$_SESSION`. `CartService` получает массив хранилища через конструктор. |
| Views without data access | `views/*` только выводят подготовленные данные, чтение файлов и репозитории там не используются |
| Namespaces | все классы в `src` лежат в пространстве `App\...` |
| Autoload | `src/autoload.php` (`spl_autoload_register`), подключается в `public/index.php` |
| 404 handler | `ErrorController::notFound()` и `views/error/404.php`, вызывается из `Application::dispatch()` |

Все пункты автоматически проверяет `tests/check_architecture.php`.

## Схема MVC и зависимости

```
public/index.php
   |  autoload, session_start, APP_DEBUG
   v
Application (src/Core)  - создаёт объекты и запускает запрос
   |-- Router            routes.csv -> [контроллер, метод]; 404 / 405
   |-- View              render(): шаблон + layout, общие данные (share)
   |
   |-- HomeController      <- View, PageData
   |-- CatalogController   <- View, ProductRepository, CategoryRepository
   |-- CartController      <- View, CartService
   |-- CheckoutController  <- View, CartService, DeliveryMethodRepository,
   |                          OrderService, OrderRepository
   |-- ErrorController     <- View
   |     (все наследуют App\Core\Controller: flash(), redirect())
   |
   |-- CartService         <- массив хранилища ($_SESSION), ProductRepository
   |-- OrderService        <- OrderRepository, DeliveryMethodRepository
   |-- OrderValidator      <- список способов доставки
   |
   |-- ProductRepository   <- products.json, CategoryRepository
   |-- CategoryRepository  <- categories.json
   |-- DeliveryMethodRepository <- delivery_methods.json
   |-- OrderRepository     <- orders.json (начальные данные orders_seed.json)
   |
   `-- Модели: Product, Category, DeliveryMethod, CheckoutData, Order, PageData
```

Путь запроса: `Router` -> контроллер -> сервис, репозиторий или валидатор -> модель -> `View::render()` -> шаблон и `layout.php`.

## Структура

```
public/              index.php, assets
src/autoload.php     автозагрузка
src/helpers.php      функция e()
src/Core/            Application, Router, View, Controller, Csrf
src/Controller/      Home, Catalog, Cart, Checkout, Error
src/Model/           Product, Category, DeliveryMethod, CheckoutData, Order, CartService, PageData
src/Repository/      Product, Category, DeliveryMethod, Order
src/Service/         OrderService
src/Validator/       OrderValidator
views/               шаблоны (layout, home, catalog, cart, checkout, error)
data/                routes.csv и остальные JSON/CSV из dataset
tests/               проверки
docs/                результаты проверки
```

## Безопасность

- Все выводимые значения экранируются через `e()` (`ENT_QUOTES`, UTF-8), в том числе значения, возвращаемые в форму после ошибки.
- Состояние магазина меняется только через POST: `/cart/add`, `/cart/update`, `/cart/remove`, `/checkout`. GET на эти адреса возвращает 405.
- После POST выполняется redirect (302), повторное обновление страницы не повторяет действие.
- Количество проверяется как целое число больше нуля, неизвестный id товара даёт 404 или сообщение об ошибке.
- В форме заказа есть CSRF-токен.
- Адрес возврата после добавления в корзину принимается только если он начинается с одного `/`.
- В Git нет паролей и ключей, `.env`, логи и `data/orders.json` добавлены в `.gitignore`.

## Ограничения проекта

Это учебная версия, а не production-решение:

- данные хранятся в JSON-файлах, а не в базе данных. Конкурентная запись защищена только блокировкой файла.
- нет авторизации и личного кабинета, заказ не привязан к пользователю.
- CSRF-токен есть только в форме заказа. Формы корзины его не используют.
- нет оплаты и отправки писем, подтверждение заказа показывается только на странице.
- нет склада: остаток товара не уменьшается при заказе.
- нет пагинации каталога и кэширования, каждый запрос заново читает JSON.
- маршруты задаются точными адресами в `routes.csv`, параметры передаются через query string.
- нет Composer, автозагрузка своя, учебная.
- нет юнит-тестов на PHPUnit, проверки сделаны простыми скриптами.
- для боевого запуска нужен настоящий веб-сервер, HTTPS, настройки cookie сессии (`Secure`, `HttpOnly`, `SameSite`) и `APP_DEBUG=0`.

Результаты проверки — в `docs/check.md`.
