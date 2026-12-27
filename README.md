# Placement Job Portal

A Job & Application Tracker Portal built during the Placement.pk Full-Stack Web Developer virtual internship.

Stack: **Laravel + Vue 3 + Inertia.js + Tailwind CSS** (Laravel Breeze, Vue starter kit), MySQL.

## Synthetic data policy

This project uses **fake / sample / synthetic seed data only**. Never commit real passwords, private data, API keys, or a real `.env` file. Copy `.env.example` to `.env` locally and fill in your own local values.

## Prerequisites

- PHP 8.3+ (8.4 recommended)
- Composer 2.x
- Node.js 18+ and npm
- MySQL 8.x
- Git

Windows: Laravel Herd or Laragon (all-in-one PHP + MySQL + Composer + Node).
Mac/Linux: Laravel Herd or your standard package manager.

## Setup (exact commands)

Scaffold (already done for this repo; shown for reproducibility):

```bash
composer create-project laravel/laravel placement-job-portal
cd placement-job-portal
composer require laravel/breeze --dev
php artisan breeze:install vue
```

Clone and run:

```bash
git clone <your-repo-url>
cd placement-job-portal
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Create a local MySQL database named `placement_job_portal`, set `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in your local `.env`, then:

```bash
php artisan migrate --seed
npm run build
php artisan serve
```

For frontend development with hot reload, run `npm run dev` in a second terminal instead of `npm run build`.

Open http://127.0.0.1:8000 in your browser.

## Verify the setup

```bash
composer install
npm install
npm run build
php artisan migrate:status
```

All three should complete without errors. `.env`, `vendor/`, and `node_modules/` must never be committed (see `.gitignore`).

## Week 1 deliverables

- `docs/Week1_Schema.md` — database schema design, relationships, constraints, Mermaid ERD, and seed-data rules.
- `database/migrations/` — draft migrations in dependency order.
- `database/seeders/` — fake demo data only (2 demo users, 3 companies, 5 job postings, 4 applications, 2 interviews).
- `.github/PULL_REQUEST_TEMPLATE.md` — pull request template.
- `.env.example` — sanitized environment template with placeholder values only.

## Branching

- `main` — stable
- `develop` — integration branch
- `feat/w1-project-bootstrap` — Week 1 setup branch, merged into `develop` via pull request

Commit style: Conventional Commits, e.g. `chore: bootstrap laravel vue inertia stack`.
