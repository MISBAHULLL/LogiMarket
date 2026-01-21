# Logistics Market

> Modern logistics marketplace with Laravel 11 + Inertia.js + React TypeScript

## Screenshots

### Login Page
![Login Page](/login.png)

### Register Page
![Register Page](/signup.png)
### Landing Page
![Landing Page](/landingPage.png)


## Tech Stack

- **Backend**: Laravel 11 + PostgreSQL
- **Frontend**: React 18 + TypeScript + Inertia.js
- **Styling**: Tailwind CSS v4
- **Authentication**: Laravel Sanctum + Google OAuth
- **Email**: OTP verification

## Features

- Email/Password + Google OAuth login
- OTP email verification
- Role-based access (admin/user)
- User & Admin dashboards
- Profile management
- Custom UI component library

## Prerequisites

- PHP 8.2+, Composer
- Node.js 18+, npm
- PostgreSQL 14+
- SMTP server
- Google OAuth credentials

## Installation

```bash
# 1. Setup
git clone <repository-url>
cd Logistics-Market
copy .env.example .env
php artisan key:generate

# 2. Configure .env
DB_CONNECTION=pgsql
DB_DATABASE=databasepost
DB_USERNAME=postgres
DB_PASSWORD=admin

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password

GOOGLE_CLIENT_ID=your-client-id
GOOGLE_CLIENT_SECRET=your-client-secret

ADMIN_EMAIL=admin@logistics-market.com

# 3. Install & Run
composer install
npm install
php artisan migrate:fresh

# 4. Start servers
npm run dev          # Terminal 1
php artisan serve --port=3090  # Terminal 2
```

**Access**: http://127.0.0.1:3090

## Project Structure

```
app/Http/Controllers/
├── InertiaAuthController.php    # Auth
├── SocialAuthController.php     # Google OAuth
├── DashboardController.php      # Dashboard
└── AdminController.php          # Admin

resources/js/
├── Pages/Auth/                  # Login, Register, Verify
├── Pages/                       # Dashboard, Profile
├── Layouts/                     # Guest, App, Admin
├── components/ui/               # UI components
└── app.tsx                      # Entry point

routes/
├── web.php                      # Inertia routes
└── api.php                      # API endpoints
```

## Commands

```bash
# Development
npm run dev
php artisan serve --port=3090

# Production
npm run build
php artisan optimize

# Clear cache
php artisan optimize:clear
```

## Default Admin

- **Filament**: http://127.0.0.1:3090/admin
- **Custom**: http://127.0.0.1:3090/admin/dashboard
- **Email**: Set via `ADMIN_EMAIL` in .env

## License

MIT License
