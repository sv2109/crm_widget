## Mini CRM Widget (Laravel)

Mini CRM system for collecting and processing support requests from a website via an embeddable widget, built with Laravel.

## Live demo

-   Widget page (public form): https://widget.sv2109.com/
-   Dashboard (login: manager@example.com password: password): https://widget.sv2109.com/login

## Requirements

-   PHP 8.1+ (project targets Laravel 12 / PHP 8.4)
-   Composer
-   Node.js and npm (for frontend build / Vite)
-   Database (MySQL/PostgreSQL/SQLite)

## Installation & setup

1. Install PHP dependencies:

```bash
composer install
```

2. Install JS dependencies:

```bash
npm install
```

3. Copy `.env.example` to `.env` and configure your database connection:

```bash
cp .env.example .env
```

In the `.env` file set `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.

4. Generate application key:

```bash
php artisan key:generate
```

5. Run migrations and seeders:

```bash
php artisan migrate --seed
```

This will create the database schema, roles, users, customers and tickets.

6. Build frontend assets (for the widget and admin panel):

```bash
npm run build
```

For local development you can use:

```bash
npm run dev
```

7. Start the Laravel development server:

```bash
php artisan serve
```

By default the app will be available at `http://127.0.0.1:8000`.

## Test data & admin access

After running `php artisan migrate --seed` the following users will be created (the same credentials are used on the demo site):

-   Administrator:
    -   E-mail: `admin@example.com`
    -   Password: `password`
-   Manager:
    -   E-mail: `manager@example.com`
    -   Password: `password`

Login page: `http://127.0.0.1:8000/login`

After authentication (role `admin` or `manager`) the dashboard is available at:

-   Tickets dashboard: `http://127.0.0.1:8000/dashboard`

Sample customers and tickets are created by `CustomerSeeder` and `TicketSeeder`.

## Routes & functionality

### Web UI

-   Home page with widget example: `/`
-   Widget page: `/widget`
-   Tickets management dashboard (for `admin` / `manager`): `/dashboard`
-   View single ticket: `/tickets/{ticket}`
-   Update ticket status (PATCH): `/tickets/{ticket}/status`

### Widget

The widget is a dedicated Blade view `resources/views/widget.blade.php` with a feedback form submitted via AJAX.

Form fields:

-   `email` (required)
-   `name` (for a new customer)
-   `phone` (for a new customer, E.164 format)
-   `subject` (required)
-   `message` (required)
-   `attachments[]` (optional, multiple files)

JavaScript inside the widget sends data to the API `POST /api/tickets` using `fetch`, handles validation errors and success messages.

#### Embedding the widget via iframe

```html
<iframe
    src="https://your-domain.com/widget"
    width="400"
    height="650"
    frameborder="0"
></iframe>
```

For local development:

```html
<iframe
    src="http://127.0.0.1:8000/widget"
    width="400"
    height="650"
    frameborder="0"
></iframe>
```

The home page view (`resources/views/welcome.blade.php`) already contains a sample iframe snippet.

## API

All API endpoints return JSON. Validation is handled by `FormRequest` classes, ticket responses use `TicketResource`.

### Create ticket

-   Method: `POST`
-   URL: `/api/tickets`

#### Required fields

For an existing customer (email already in the database):

-   `email` — valid email string
-   `subject` — ticket subject

For a new customer (email not found in the database):

-   `email` — valid email string
-   `name` — customer name
-   `phone` — phone number in E.164 format (validated via `propaganistas/laravel-phone`)
-   `subject` — ticket subject

Optional fields:

-   `message` — ticket message text
-   `attachments[]` — array of files (jpg, jpeg, png, pdf, doc, docx), max 2MB per file

#### Rate limit (1 ticket per 24 hours)

For each customer (by email) the system enforces: no more than one ticket per 24 hours.
If a ticket has already been created for this email in the last 24 hours, the API returns a 422 validation error with message:

> You can submit only one ticket per 24 hours.

#### Example request (cURL)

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

#### Example successful response (201)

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

On validation errors the API returns 422 with structure:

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

### Ticket statistics

-   Method: `GET`
-   URL: `/api/tickets/statistics`

Returns the number of tickets created in different time ranges, using Eloquent scopes on the `Ticket` model (`createdLastDay`, `createdLastWeek`, `createdLastMonth`).

```json
{
    "last_day": 1,
    "last_week": 5,
    "last_month": 20
}
```

## Admin panel (ticket management)

For users with roles `admin` and `manager`, the admin UI provides:

-   Tickets list: `/dashboard`
    -   Filters: status, name, email, phone, date from/to.
-   Single ticket view: `/tickets/{ticket}`
    -   Shows customer info, message, status, created date and attachments with download links.
-   Change ticket status:
    -   Route: `PATCH /tickets/{ticket}/status`
    -   Field: `status` (one of `new`, `in_progress`, `done`)

Access is restricted by `auth` middleware and `role:admin|manager` (via `spatie/laravel-permission`).

## Tests

Core functionality is covered by feature tests in `tests/Feature/TicketTest.php`.

Covered scenarios:

-   Creating a customer and ticket via API when the customer does not yet exist.
-   Creating a ticket for an existing customer without duplicating the customer record.
-   Retrieving tickets statistics.
-   Dashboard access for `admin` and `manager`, redirect for guests.
-   Viewing a ticket page as admin and redirect for guests.
-   Updating ticket status as admin, and preventing status updates for guests.

Run tests:

```bash
php artisan test --filter=TicketTest
```

## Key technologies & libraries

-   **Laravel** — core framework (MVC, FormRequest, Resources, service container, etc.).
-   **spatie/laravel-permission** — roles and permissions management (`admin`, `manager`).
-   **spatie/laravel-medialibrary** — file handling and attachments linked to tickets (`Ticket` implements `HasMedia`).
-   **propaganistas/laravel-phone** — phone validation and normalization to E.164 format.
-   **Laravel Pint** — automatic code formatting (PSR-12).

## High-level architecture

-   Models: `User`, `Customer`, `Ticket` (+ enum `TicketStatus`).
-   Services & repositories:
    -   `TicketRepositoryInterface` / `TicketRepository` — data access for tickets.
    -   `TicketService` — business logic for ticket creation, status updates and statistics.
-   Controllers:
    -   `App\\Http\\Controllers\\Api\\TicketController` — REST API for tickets (create & statistics).
    -   `App\\Http\\Controllers\\Dushboard` — tickets dashboard.
    -   `App\\Http\\Controllers\\TicketController` — ticket view and status update.
-   Validation:
    -   `StoreTicketRequest` — API validation for ticket creation (including 1 ticket per 24 hours rule).
    -   `UpdateStatusTicketRequest` — validation for ticket status updates.
-   Views:
    -   `resources/views/widget.blade.php` — embeddable widget.
    -   `resources/views/dashboard.blade.php` — tickets list with filters.
    -   `resources/views/tickets/show.blade.php` — single ticket page.

## Quick start

1. Run migrations and seeders:

```bash
php artisan migrate --seed
```

2. Start the dev server and frontend build:

```bash
php artisan serve
npm run dev
```

3. Log in as manager:

-   `http://127.0.0.1:8000/login`
-   email: `manager@example.com`
-   password: `password`

4. Open the widget:

-   `http://127.0.0.1:8000/widget`

Or embed it into any HTML page using the iframe snippet above.
