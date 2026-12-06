# Center Booking Management System

A Laravel application for managing centers, spaces, employees, customers, and customer reservations. The web dashboard is available to super administrators and employees. Customer registration, browsing, and booking operations are provided through a Sanctum-protected REST API.

## Requirements

- PHP 8.3 or newer
- Composer
- SQLite (`pdo_sqlite`) or MySQL / MariaDB (`pdo_mysql`)

## Installation

1. Clone or extract the project and open its directory.
2. Install PHP dependencies:

   ```bash
   composer install
   ```

3. Copy `.env.example` to `.env` if you are setting up a fresh copy:

   ```bash
   cp .env.example .env
   ```

   On Windows PowerShell use `Copy-Item .env.example .env`.
4. Set up the database. For SQLite, keep `DB_CONNECTION=sqlite` and create an empty `database/database.sqlite` file if it is missing. For MySQL or MariaDB, start the database server, create a database named `center_booking`, and set `DB_CONNECTION=mysql`, `DB_DATABASE=center_booking`, and the connection credentials in `.env`.
5. Generate the application key if `.env` has an empty `APP_KEY`:

   ```bash
   php artisan key:generate
   ```
6. Run migrations and seed sample data:

   ```bash
   php artisan migrate --seed
   ```
7. Start the local server:

   ```bash
   php artisan serve
   ```

Open the URL shown by Artisan. The seeded super administrator is `admin@gmail.com` with password `password`. Change this password before using the application outside a local demo environment.

## Web features

- Unified web login for `super_admin` and `employee` accounts.
- Dashboard statistics and recent bookings.
- Employee CRUD for super administrators only.
- Center and space CRUD for both super administrators and employees.
- Booking list, search, status/date filters, booking details, confirmation, and rejection for super administrators and employees.
- Booking confirmation checks the center and space status, capacity, date/time validity, and overlapping confirmed bookings.

## API

Use the URL shown by Artisan with `/api` appended. Send `Accept: application/json` on API requests. Send `Authorization: Bearer YOUR_TOKEN` on requests that require a customer token.

### Authentication

| Method | Endpoint | Access | Purpose |
|---|---|---|---|
| POST | `/register` | Public | Register a customer with `password_confirmation` and receive a Sanctum token |
| POST | `/login` | Public | Sign in as a customer and receive a Sanctum token |
| POST | `/logout` | Customer token | Revoke current token |
| GET | `/user` | Customer token | Current customer profile |

### Centers and spaces

| Method | Endpoint | Access | Purpose |
|---|---|---|---|
| GET | `/centers` | Customer token | List all active centers |
| GET | `/centers/{center}` | Customer token | View active center details and available spaces |
| GET | `/centers/{center}/spaces` | Customer token | List all available spaces in a center |
| GET | `/spaces/{space}` | Customer token | View available space details |
| GET | `/spaces/available` | Customer token | Search by booking date, start time, end time, and number of people |

### Bookings

| Method | Endpoint | Access | Purpose |
|---|---|---|---|
| POST | `/bookings` | Customer token | Create a pending booking with the total calculated by the server |
| GET | `/bookings` | Customer token | List the authenticated customer's bookings, 10 per page |
| GET | `/bookings/{booking}` | Customer token | View own booking details |
| PATCH | `/bookings/{booking}/cancel` | Customer token | Cancel own pending or confirmed booking |

### Booking request example

```json
{
  "space_id": 1,
  "booking_date": "2030-06-01",
  "start_time": "10:00",
  "end_time": "12:00",
  "number_of_people": 8
}
```

Use a future booking date and an available space with enough capacity. The server assigns the authenticated customer, sets the status to `Pending`, and calculates the total from the duration and the hourly price.

### Available-space search example

`GET /api/spaces/available?booking_date=2030-06-01&start_time=10:00&end_time=12:00&number_of_people=8`

### Postman

Import [the Postman collection](Center_Booking_API.postman_collection.json) for request and response examples for all 13 endpoints.

1. Set `base_url` to the running application's API base URL.
2. Run **Register customer** with a new email, or **Login customer** with an existing account. Copy the returned token into the `token` collection variable.
3. Use **List active centers** to find `center_id`, then **Spaces in center** to find `space_id`.
4. Set `booking_date` to a future date. Run **Search available spaces** and use a returned `space_id` for **Create booking**.
5. Set `booking_id` from the created booking to try its details and cancellation requests. Run **Logout** when finished.

## Roles and access rules

- `super_admin` has access to the web dashboard, employees, centers, spaces, and bookings. The seeder creates one account if needed, and the database prevents a second account with this type.
- `employee`: web dashboard, centers, spaces, and booking management.
- `customer`: API only; cannot sign in to the web dashboard.
- API authentication uses Laravel Sanctum personal access tokens.

## Tests

Run `php artisan test`. The tests use an in-memory SQLite database.

## Important notes

- Do not run `php artisan migrate:fresh` on a database containing data you want to keep.
- The included seeders create sample records. Running seeders again may add sample records unless the individual seeder uses idempotent creation.
- When upgrading an existing database, run `php artisan migrate`. If it already contains multiple `super_admin` accounts, decide which one to keep and resolve the duplicate account types before rerunning the migration.
- Configure a strong administrator password and production environment settings before deployment.
