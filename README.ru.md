## Mini CRM Widget (Laravel)

Мини-CRM система для сбора и обработки заявок с сайта через универсальный виджет, реализованная на Laravel.

## Live demo

-   Widget page (публичная форма): https://widget.sv2109.com/
-   Dashboard (логин: manager@example.com пароль: password): https://widget.sv2109.com/login

## Требования

-   PHP 8.1+ (проект ориентирован на Laravel 12 / PHP 8.4)
-   Composer
-   Node.js и npm (для сборки фронтенда / Vite)
-   СУБД (MySQL/PostgreSQL/SQLite)

## Установка и запуск

1. Установить зависимости PHP:

```bash
composer install
```

2. Установить JS-зависимости:

```bash
npm install
```

3. Скопировать `.env.example` в `.env` и настроить подключение к БД:

```bash
cp .env.example .env
```

В файле `.env` укажите параметры `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.

4. Сгенерировать ключ приложения:

```bash
php artisan key:generate
```

5. Запустить миграции и сидеры:

```bash
php artisan migrate --seed
```

Это создаст структуру БД, роли, пользователей, клиентов и тикеты.

6. Собрать фронтенд-ассеты (для виджета и панели управления):

```bash
npm run build
```

Для локальной разработки можно использовать:

```bash
npm run dev
```

7. Запустить локальный сервер Laravel:

```bash
php artisan serve
```

По умолчанию приложение будет доступно по адресу `http://127.0.0.1:8000`.

## Тестовые данные и вход в панель управления

После выполнения `php artisan migrate --seed` будут созданы пользователи с ролями:

-   Администратор:
    -   E-mail: `admin@example.com`
    -   Пароль: `password`
-   Менеджер:
    -   E-mail: `manager@example.com`
    -   Пароль: `password`

Вход в панель управления: `http://127.0.0.1:8000/login`

После авторизации (роль `admin` или `manager`) доступен дашборд:

-   Дашборд заявок: `http://127.0.0.1:8000/dashboard`

Также в базе создаются тестовые клиенты и тикеты (через `CustomerSeeder` и `TicketSeeder`).

## Маршруты и функциональность

### Веб-интерфейс

-   Главная страница с примером виджета: `/`
-   Страница виджета: `/widget`
-   Панель управления заявками (для `admin`/`manager`): `/dashboard`
-   Просмотр заявки: `/tickets/{ticket}`
-   Обновление статуса заявки (PATCH): `/tickets/{ticket}/status`

### Виджет

Виджет представляет собой отдельную Blade-страницу `resources/views/widget.blade.php` с формой отправки заявки через AJAX.

Поля формы:

-   `email` (обязательное поле)
-   `name` (для нового клиента)
-   `phone` (для нового клиента, формат E.164)
-   `subject` (обязательное поле)
-   `message` (обязательное поле)
-   `attachments[]` (опционально, несколько файлов)

JS-код внутри виджета отправляет данные на API `POST /api/tickets` с использованием `fetch`, обрабатывает ответы, показывает сообщения об ошибках и об успешной отправке.

#### Пример встраивания виджета через iframe

```html
<iframe
    src="https://your-domain.com/widget"
    width="400"
    height="650"
    frameborder="0"
></iframe>
```

Для локальной разработки:

```html
<iframe
    src="http://127.0.0.1:8000/widget"
    width="400"
    height="650"
    frameborder="0"
></iframe>
```

На главной странице (`/resources/views/welcome.blade.php`) уже есть пример вставки виджета.

## API

Все API-эндпоинты возвращают JSON. Для валидации используется `FormRequest`, для ответов по тикету – `TicketResource`.

### Создание заявки

-   Метод: `POST`
-   URL: `/api/tickets`

#### Обязательные поля

Для существующего клиента (email уже есть в базе):

-   `email` — строка, валидный email
-   `subject` — строка, тема обращения

Для нового клиента (email отсутствует в базе):

-   `email` — строка, валидный email
-   `name` — строка, имя клиента
-   `phone` — строка в формате E.164 (валидируется через `propaganistas/laravel-phone`)
-   `subject` — строка, тема обращения

Дополнительные поля:

-   `message` — текст сообщения
-   `attachments[]` — массив файлов (jpg, jpeg, png, pdf, doc, docx), размером до 2 МБ каждый

#### Ограничение на частоту отправки

Для каждого клиента (по email) действует ограничение: не более одной заявки раз в 24 часа.
Если для этого email уже есть заявка, созданная менее 24 часов назад, API вернёт ошибку валидации 422 с сообщением:

> You can submit only one ticket per 24 hours.

#### Пример запроса (cURL)

```bash
curl -X POST "https://your-domain.com/api/tickets" \
  -H "Accept: application/json" \
  -F "email=test@example.com" \
  -F "name=Test User" \
  -F "phone=+380631234567" \
  -F "subject=Need help" \
  -F "message=I have an issue" \
  -F "attachments[]=@/path/to/file1.pdf" \
  -F "attachments[]=@/path/to/screenshot.png"
```

#### Пример успешного ответа (201)

```json
{
    "data": {
        "id": 1,
        "customer_id": 3,
        "subject": "Need help",
        "message": "I have an issue",
        "status": "new"
    }
}
```

При ошибках валидации будет код `422` и структура:

```json
{
    "message": "The given data was invalid.",
    "errors": {
        "email": ["The email field is required."],
        "phone": [
            "The phone number should be in valid format (E.164) example: +1234567890."
        ]
    }
}
```

### Статистика заявок

-   Метод: `GET`
-   URL: `/api/tickets/statistics`

Возвращает количество заявок за разные периоды, рассчитанных через Eloquent scopes в модели `Ticket` (`createdLastDay`, `createdLastWeek`, `createdLastMonth`).

```json
{
    "last_day": 1,
    "last_week": 5,
    "last_month": 20
}
```

## Админ-панель (управление заявками)

Для пользователей с ролями `admin` и `manager` доступен интерфейс управления тикетами:

-   Список заявок: `/dashboard`
    -   Фильтры: статус, имя, email, телефон, дата от/до.
-   Просмотр конкретной заявки: `/tickets/{ticket}`
    -   Отображается клиент, текст сообщения, статус, дата и прикреплённые файлы с возможностью скачивания.
-   Изменение статуса заявки:
    -   Маршрут: `PATCH /tickets/{ticket}/status`
    -   Поле: `status` (одно из `new`, `in_progress`, `done`)

Доступ к этим маршрутам ограничен middleware-ом `auth` и ролями `admin|manager` (через `spatie/laravel-permission`).

## Тесты

Для проверки основной функциональности реализованы feature-тесты в `tests/Feature/TicketTest.php`.

Покрыто:

-   Создание клиента и тикета через API, если клиента не существует.
-   Создание тикета для существующего клиента без дублирования.
-   Получение статистики заявок.
-   Доступ к дашборду для ролей `admin` и `manager`, редирект гостя.
-   Просмотр страницы тикета админом и редирект гостя.
-   Обновление статуса тикета админом, запрет изменения статуса для гостя.

Запуск тестов:

```bash
php artisan test --filter=TicketTest
```

## Основные технологии и библиотеки

-   **Laravel** — основной фреймворк (структура MVC, FormRequest, ресурсы, сервис-контейнер и т.д.).
-   **spatie/laravel-permission** — управление ролями и правами (`admin`, `manager`).
-   **spatie/laravel-medialibrary** — работа с файлами, привязка вложений к тикетам (`Ticket` реализует `HasMedia`).
-   **propaganistas/laravel-phone** — валидация и приведение номера телефона к формату E.164.
-   **Laravel Pint** — автоформатирование кода (PSR-12).

## Краткая архитектура

-   Модели: `User`, `Customer`, `Ticket` (+ enum `TicketStatus`).
-   Сервисы и репозитории:
    -   `TicketRepositoryInterface` / `TicketRepository` — доступ к данным тикетов.
    -   `TicketService` — бизнес-логика создания тикетов, обновления статуса, статистики.
-   Контроллеры:
    -   `App\\Http\\Controllers\\Api\\TicketController` — REST API для создания тикетов и получения статистики.
    -   `App\\Http\\Controllers\\Dushboard` — дашборд заявок.
    -   `App\\Http\\Controllers\\TicketController` — просмотр тикета и изменение статуса.
-   Валидация:
    -   `StoreTicketRequest` — для создания тикета через API (включая проверку ограничения 1 тикет в 24 часа).
    -   `UpdateStatusTicketRequest` — для изменения статуса тикета.
-   Представления:
    -   `resources/views/widget.blade.php` — виджет для встраивания.
    -   `resources/views/dashboard.blade.php` — список заявок и фильтры.
    -   `resources/views/tickets/show.blade.php` — страница отдельного тикета.

## Пример быстрого старта

1. Запустить миграции и сидеры:

```bash
php artisan migrate --seed
```

2. Запустить локальный сервер и сборку ассетов:

```bash
php artisan serve
npm run dev
```

3. Зайти как менеджер:

-   `http://127.0.0.1:8000/login`
-   email: `manager@example.com`
-   password: `password`

4. Открыть виджет:

-   `http://127.0.0.1:8000/widget`

Или встроить его на любую HTML-страницу через `iframe` (как указано выше).
