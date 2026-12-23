# LogiFlow

LogiFlow is a multi-tenant logistics and dispatch management system built with **Laravel**, **Laravel Breeze** (Blade stack), and **Tailwind CSS**. It supports public shipment tracking, company access requests with plan selection, role-based authentication, and scoped workspaces for company operators, riders, and platform administrators.

## Features

- **Public Pages**
  - Landing page (`GET /`) with dynamic active pricing plans from the database
  - Public shipment tracking (`GET /track?ref=...`) with exact and normalized reference matching, delivery timeline, masked receiver phone, and active SMS OTP preview
  - Company access requests (`GET / POST /request-access`) with plan selection, card/transfer payment UI toggle, and confirmation reference
- **Authentication & Roles**
  - Session-based auth powered by Laravel Breeze (public `/register` disabled in favor of `/request-access`)
  - Role-aware `/dashboard` redirect for `platform_admin`, `rider`, and company roles (`company_owner`, `dispatcher`)
  - Dedicated layout shells (`layouts.guest`, `layouts.auth-card`, `layouts.company`, `layouts.rider`, `layouts.admin`)
- **Reusable UI Components**
  - `<x-status-badge :status="$status" />`
  - `<x-kpi-card />`
  - `<x-toast />` for Laravel session flash messages

## Requirements

- PHP 8.2+ (tested with PHP 8.4)
- Composer
- Node.js & npm
- SQLite (default for local dev) or MySQL/PostgreSQL

## Pull, Setup & Run

1. **Clone and enter the repository**
   ```bash
   git clone <your-repo-url> logiflow
   cd logiflow
   composer install
   npm install
   cp .env.example .env
   php artisan key:generate
   create your database
   update .env
   php artisan migrate --seed
   npm run build
   php artisan serve