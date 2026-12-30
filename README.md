# Multi-Vendor E-Commerce Marketplace

A Laravel marketplace for browsing products across stores, placing orders, and managing store operations. It includes customer and admin authentication, store and product management, and Stripe-powered checkout and connected store accounts.

## Core Features

### Customer / Buyer
- Browse products, categories, departments, and stores.
- Manage a cart, check out, and view or update orders.
- Register, verify email, and manage a profile.

### Admin / Store Operations
- Use the admin dashboard to manage stores, products, categories, departments, orders, users, admins, and roles.
- Import products through a queued job.
- Connect stores to Stripe for payment account onboarding.

## Key Technical Highlights

- Separate session guards and providers for `web` users and `admin` accounts.
- Laravel Sanctum personal access tokens and product API routes.
- Socialite-based OAuth routes with Google client configuration.
- Stripe Checkout and Connect account onboarding integrations.
- Role and ability records, category and product policy classes, and a super-admin gate override.
- Migrations for stores, products, carts, orders, order items, addresses, roles, and payments. Orders are associated with a store.
- `OrderCreate` has listeners for product quantity deduction and order notifications.

## Tech Stack

Versions below are the declared constraints in `composer.json` and `package.json`.

| Area | Packages | Version constraints |
| --- | --- | --- |
| Runtime | PHP | `^8.1` |
| Laravel | `laravel/framework` | `^10.10` |
| Laravel packages | `laravel/breeze`, `laravel/fortify`, `laravel/sanctum`, `laravel/socialite`, `laravel/tinker` | `^1.23`, `^1.18`, `^3.3`, `^5.11`, `^2.8` |
| Integrations | `guzzlehttp/guzzle`, `pusher/pusher-php-server`, `stripe/stripe-php`, `symfony/intl` | `^7.2`, `^7.2`, `^18.0`, `^6.3` |
| PHP development and testing | `fakerphp/faker`, `laravel/pint`, `laravel/sail`, `mbezhanov/laravel-faker-provider-collection`, `mockery/mockery`, `nunomaduro/collision`, `pestphp/pest`, `pestphp/pest-plugin-laravel`, `spatie/laravel-ignition` | `^1.9.1`, `^1.0`, `^1.18`, `^2.2`, `^1.4.4`, `^7.0`, `^2.0`, `^2.0`, `^2.0` |
| Frontend build | `vite`, `laravel-vite-plugin`, `tailwindcss`, `autoprefixer`, `postcss` | `^6.3.4`, `^1.2.0`, `^3.1.0`, `^10.4.2`, `^8.4.6` |
| Frontend runtime | `alpinejs`, `axios`, `laravel-echo`, `pusher-js`, `@tailwindcss/forms` | `^3.4.2`, `^1.1.2`, `^1.15.3`, `^8.3.0`, `^0.5.2` |

## Default Seeded Accounts

Run the `AdminSeeder` and `UserSeeder` commands in Local Setup to create these demo accounts. Each account uses the password set in your local `SEEDER_PASSWORD` environment variable.

| Role | Name | Email | Password |
| --- | --- | --- | --- |
| Admin | Demo Admin | `admin@example.com` | `SEEDER_PASSWORD` |
| Customer | Demo Customer | `customer@example.com` | `SEEDER_PASSWORD` |
| User | Demo User | `user@example.com` | `SEEDER_PASSWORD` |

## Local Setup & Installation

1. Clone the repository and install dependencies:

   ```bash
   git clone https://github.com/ibrahem-kezzo/multi-vendor-store.git
   cd multi-vendor-store
   composer install
   npm ci
   ```

2. Create your local environment file and application key:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   Update `.env` with your database connection and a non-empty `SEEDER_PASSWORD`. Integration keys in `.env.example` are blank; set the relevant Google OAuth, Stripe, currency conversion, mail, or broadcasting values only when configuring those services.

3. Build frontend assets and apply migrations:

   ```bash
   npm run build
   php artisan migrate
   ```

4. Create the demo admin and user accounts:

   ```bash
   php artisan db:seed --class=AdminSeeder
   php artisan db:seed --class=UserSeeder
   ```

5. Run the test suite:

   ```bash
   php artisan test
   ```

## Screenshots

<!--
![Marketplace home page](docs/screenshots/home.png)
![Store dashboard](docs/screenshots/dashboard.png)
-->
