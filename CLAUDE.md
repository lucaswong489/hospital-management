# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Stack

Laravel 13 (PHP ^8.3), Blade templates (no SPA framework), Vite + Tailwind CSS + Alpine.js for frontend. This is a full hospital management system: patients, appointments, medical records, prescriptions/vitals, lab tests, pharmacy/inventory, billing, HR (employees/attendance/payroll/shifts), and a public queue display board.

Key packages: `spatie/laravel-permission` (role-based access via `role:X` middleware, not policy classes), `barryvdh/laravel-dompdf` (PDF generation — receipts, payslips), `maatwebsite/excel` (import/export).

## Commands

- Run the full local stack (server + queue worker + logs + Vite): `composer run dev`
- Run tests: `composer test` or `php artisan test` (uses in-memory SQLite regardless of the app's configured DB driver, per `phpunit.xml`)
- Format PHP: `./vendor/bin/pint`
- No linter configured for JS/Blade.

## Database

Schema lives entirely in `database/migrations/` — there is no standalone `.sql` dump. The app's `.env` uses `DB_CONNECTION=mysql` with `DB_DATABASE=hospital_db`, but `.env.example` defaults to sqlite; don't assume which driver is active without checking `.env`. Data access is Eloquent-only — no raw SQL (`DB::raw`, `whereRaw`, etc.) is used anywhere in `app/`; keep new queries consistent with that.

## Routing and auth

Role-gated routes live under `Route::middleware(['auth'])` in `routes/web.php` (lines 28–101), with per-route `role:X` middleware (roles: `Admin`, `Doctor`, `Nurse`, `Pharmacist`, `HR Staff`, `Receptionist`) applied on top. Patients, appointments, medical records, medicines, prescriptions, vitals, lab tests, and queues are inside this group.

`billing/*`, `employees/*`, `attendances/*`, `payrolls/*`, and `shifts/*` routes are wrapped in their own `auth` middleware group (below the main one, since they were historically declared outside it — see git history if that matters). `users/*` (Admin-only via `role:Admin`) and `queue-display` remain outside the `auth` group; `queue-display` is intentionally public per its inline comment, but `users/*` relying on `role:Admin` alone (no `auth`) is worth double-checking if you touch it.

`queue-display` (line 117) is deliberately public per its inline comment — that one's intentional.
