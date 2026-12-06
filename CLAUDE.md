# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Overview

Personal portfolio site built on the Laravel Livewire starter kit: Laravel 13, Livewire 4 (single-file components), Flux UI 2 (a paid package; CI needs `FLUX_USERNAME`/`FLUX_LICENSE_KEY` secrets), Tailwind 4 and Vite. It runs locally under Laravel Herd. Images are stored on Cloudinary (`kazeeem/cloudinary-laravel`, configured through `CLOUDINARY_URL`). Tests use Pest 4.

## Commands

```bash
composer setup                 # install, copy .env, key:generate, migrate, npm install+build
composer dev                   # artisan serve + queue:listen + vite (concurrently)
npm run dev / npm run build    # Vite only
composer lint                  # Pint (fix)
composer lint:check            # Pint (check only)
composer test                  # config:clear + pint --test + artisan test
php artisan test --filter=SomeTest          # single test by name
php artisan test tests/Feature/ExampleTest.php
```

Feature tests use `RefreshDatabase` (set in `tests/Pest.php`). `phpunit.xml` sets the database for tests. The local `.env` uses MySQL; `.env.example` defaults to SQLite.

## Architecture

**Pages are Livewire single-file components**, not controllers. Routes in `routes/web.php` use `Route::livewire('/path', 'pages::name')`, which maps to `resources/views/pages/⚡name.blade.php`. Each file holds an anonymous `new class extends Component` followed by its Blade markup. The `⚡` prefix in file names is part of the Livewire 4 convention, so keep it when you add pages or components. All pages render inside `resources/views/layouts/app.blade.php`.

- **Public pages:** `main` (`/`), `tech-stack` (the route path is spelled `/tect-stack`), `certificates`, `experiences`.
- **Admin:** login is at the obscured path `/nigol` (guest only). `edit` and `experience-edit/{experience}` require auth. `/logout` is a GET route. The only user is created by `DatabaseSeeder`.
- **Display components** live in `resources/views/components/*.blade.php`. They are anonymous Blade components that take data as props from the page. The admin edit forms live in `components/edit_form/`. One interactive Livewire component sits there too: `components/inputs/⚡display-picture.blade.php`.

**Data sources are split:**
- DB-backed (Eloquent, `#[Guarded(['id'])]`): `PersonalInfo` (a single row; `edit` does `firstOrCreate`), `Certificate`, `Experience`.
- Config-backed: the tech stack and recent projects come from arrays in `config/app.php` (`tech_stack_main`, `recent_projects`, and so on). The `TechStack` and `Project` models and their migrations exist, but nothing uses them yet.

**Edit pattern:**
- **Autosave on change.** Livewire Form objects (`app/Livewire/Forms/*Form.php`) autosave each field as it changes. The page's `updated($property, $value)` hook sends whitelisted properties (for example `personalInfoForm.name`) to `Form::update()`. That method strips the form prefix and calls `$model->update([$field => $value])`.
- **Create and delete actions** for certificates and experiences live in `app/Traits/ComponentTrait.php`, which pages mix in.
- **Feedback.** Success and error feedback uses `Flux::toast(...)` inside a try/catch.
- **Cloudinary images.** Rows store both `*_url` (the secure URL) and `*_public_id`. Deleting or replacing an image must call `Cloudinary::destroy($publicId)` before the DB change.

## Deployment

`Dockerfile` builds a `php:8.4-apache` image: `composer install --no-dev`, `npm run build`, `storage:link`, with `apache.conf` serving `public/`. The PHP extensions installed target MySQL (`pdo_mysql`). In production, `AppServiceProvider` blocks destructive DB commands and enforces strong password defaults.
