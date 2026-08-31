# Laravel URL Shortener

Небольшое тестовое приложение на Laravel для сокращения ссылок и просмотра статистики переходов.

## Идея проекта

Пользователь регистрируется, входит в личный кабинет и создаёт короткую ссылку из обычного URL.

Например:

```text
https://example.com/some/long/page
        ↓
http://localhost:8080/aB12cD
```

## Стек

- PHP 8.3
- Laravel 13
- Breeze(Регистрация, вход, выход, профиль и т.д)
- phpUnit(Тесты)
- PostgreSQL 16
- Adminer(Веб морда для работы с БД)
- Blade
- Tailwind CSS
- Docker Compose
- Nginx

## Быстрый запуск

После `git clone`:

```bash
Переименовать .env.example в .env
Запуск -> docker compose up --build -d
Тесты -> docker exec -it laravel-shortener-main-php-1 php artisan test --testsuite=Unit
Остановить -> docker compose down -v (Флаг -v отвечает за удаление томов)
```

Приложение после запуска:

```text
Главная страница, на которой можно будет зарегистрироваться или войти.
http://localhost:8080

После регистрации и входа в профиль перед вами будет интуитивно понятный интерфейс.
- Создание короткой ссылки
- Список ваших коротких ссылок с мета информацией.
- Просмотр статистики конкретной короткой ссылки
- Удаление короткой ссылки.
```

Swagger UI(Документация):

```text
http://localhost:8080/docs
```

## Как работает создание ссылки

`POST /links` получает исходный URL.

Дальше:

```text
LinkController
    ↓
StoreLinkRequest
    ↓
LinkCreationService
    ↓
ShortCodeService
    ↓
INSERT в links
```

`short_code` имеет уникальное ограничение в PostgreSQL.

Приложение не делает отдельный `SELECT exists()` перед вставкой. Если БД сообщает о конфликте уникальности, сервис генерирует другой код и повторяет вставку.

Это важно при параллельных запросах: сама БД остаётся источником истины по уникальности.

## Как работает переход по ссылке

Запрос:

```text
GET /aB12cD
```

проходит в `RedirectController`.

Дальше:

```text
shortCode
    ↓
Link
    ↓
ClickTrackingService
    ↓
запись IP + времени
    ↓
302 Redirect
```

## Как работает статистика

`GET /links/{link}/statistics` доступен только автору ссылки.

`LinkPolicy` проверяет владельца.

На странице показываются:

- общее количество переходов;
- IP-адрес;
- дата и время перехода.

## Архитектура

Проект не использует избыточный Clean Architecture. Границы ответственности простые:

```text
HTTP Request
     ↓
Controller
     ↓
Form Request / Policy
     ↓
Service
     ↓
Eloquent Model
     ↓
PostgreSQL
```

### Controllers

Принимают HTTP-запрос и возвращают HTTP-ответ.

### Form Requests

Проверяют входные данные.

### Policies

Проверяют права пользователя на конкретную модель.

Например, пользователь может удалить только свою `Link`.

### Services

Содержат отдельную бизнес-логику.

Например:

- `ShortCodeService` — генерация короткого кода;
- `LinkCreationService` — создание ссылки;
- `ClickTrackingService` — регистрация перехода.

### Models

Eloquent-модели `User`, `Link` и `Click` описывают данные и связи между ними.
