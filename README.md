# Hospital Management System

A full-featured hospital management system built with Laravel 13 — patient records, appointments, medical records, prescriptions & vitals, lab tests, pharmacy/inventory, billing, HR (employees, attendance, payroll, shifts), analytics, and a public patient queue display.

Role-based access control keeps each staff type (Admin, Doctor, Nurse, Pharmacist, HR Staff, Receptionist) scoped to exactly what they need, from the dashboard down to individual actions.

## Features

- **Patients** — records, document uploads, and search
- **Appointments** — scheduling and status tracking
- **Medical Records & Vitals** — per-visit clinical notes and vitals capture
- **Prescriptions** — doctor-issued prescriptions with pharmacist dispensing workflow
- **Lab Tests** — orderable tests with parameter-based results entry
- **Pharmacy / Inventory** — medicines, suppliers, stock in/out with transaction history
- **Billing** — bill creation, payments, cancellations, and PDF receipts
- **Patient Queue** — check-in, call-next, consult, and skip flow, plus a public queue display board
- **HR** — employees, clock-in/out attendance (with GPS), shifts, and payroll with PDF payslips
- **Analytics** — management reporting dashboard with PDF/Excel export
- **Notifications** — in-app, ownership-scoped notifications
- **Role-based access** — six roles enforced via middleware, from route down to individual permission

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | Laravel 13 (PHP ^8.3) |
| Frontend | Blade templates, Alpine.js |
| Styling | Tailwind CSS (via Vite) |
| Auth & Roles | Laravel Breeze + [spatie/laravel-permission](https://spatie.be/docs/laravel-permission) |
| PDF Generation | [barryvdh/laravel-dompdf](https://github.com/barryvdh/laravel-dompdf) (receipts, payslips, reports) |
| Import/Export | [maatwebsite/excel](https://docs.laravel-excel.com/) |
| Database | MySQL (SQLite supported for local/testing) |

## Roles & Permissions

| Role | Access |
|---|---|
| **Admin** | Full access to every module, including user management |
| **Doctor** | Patients, medical records, appointments, vitals, prescriptions |
| **Nurse** | Patients, medical records (create), appointments, attendance |
| **Pharmacist** | Inventory (medicines/suppliers), prescription dispensing, bills |
| **HR Staff** | Employees, attendance, payroll, reports |
| **Receptionist** | Patients, appointments, billing, queue check-in |

Permissions are enforced via `role:*` and `permission:*` middleware on routes — see `routes/web.php`.

## Getting Started

### Requirements

- PHP ^8.3 with the extensions Laravel requires
- Composer
- Node.js + npm
- MySQL (or SQLite for a quick local setup)

### Installation

```bash
git clone https://github.com/lucaswong489/hospital-management.git
cd hospital-management

composer install
npm install

cp .env.example .env
php artisan key:generate
```

Set your database credentials in `.env` (defaults to SQLite; the project's own `.env` typically uses MySQL with `DB_DATABASE=hospital_db` — create that database first if you go that route), then:

```bash
php artisan migrate --seed
npm run build
```

### Running Locally

```bash
composer run dev
```

This starts the app server, queue worker, log tailer, and Vite dev server together.

### Demo Accounts

`AdminSeeder` seeds one account per role for local testing:

| Role | Email | Password |
|---|---|---|
| Admin | admin@hospital.com | admin123456 |
| Doctor | doctor@hospital.com | doctor123456 |
| Nurse | nurse@hospital.com | nurse123456 |
| Pharmacist | pharmacist@hospital.com | pharma123456 |
| HR Staff | hr@hospital.com | hr12345678 |
| Receptionist | receptionist@hospital.com | recept123456 |

> These are seeded demo credentials for local development only — change or remove them before deploying anywhere public.

## Testing

```bash
composer test
```

Tests run against an in-memory SQLite database regardless of your configured driver (see `phpunit.xml`).

## Code Style

```bash
./vendor/bin/pint
```

## Project Structure Highlights

- `app/Http/Controllers/` — one controller per module (Patients, Appointments, Billing, Employees, Payroll, etc.)
- `database/migrations/` — full schema; there is no standalone SQL dump
- `database/seeders/` — roles/permissions (`RoleSeeder`), demo users (`AdminSeeder`), and sample data (`DemoDataSeeder`)
- `resources/views/` — Blade views, organized by module
- `routes/web.php` — all routes, grouped by auth/role/permission requirements
