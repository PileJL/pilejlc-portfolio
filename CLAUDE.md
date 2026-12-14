# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Overview

Personal portfolio site built on the Laravel Livewire starter kit: Laravel 13, Livewire 4 (single-file components), Flux UI 2 (a paid package; CI needs `FLUX_USERNAME`/`FLUX_LICENSE_KEY` secrets), Tailwind 4 and Vite. It runs locally under Laravel Herd. Tests use Pest 4. All site content lives in the database and is edited at `/edit`.

## Commands

```bash
composer setup                 # install, copy .env, key:generate, migrate, npm install+build
composer dev                   # artisan serve + queue:listen + vite (concurrently)
npm run dev / npm run build    # Vite only
composer lint                  # Pint (fix)
composer lint:check            # Pint (check only)
composer test                  # config:clear + pint --test + artisan test
php artisan test --filter=SomeTest          # single test by name
php artisan test tests/Feature/PortfolioTest.php
php artisan migrate:fresh --seed            # rebuild DB with the initial portfolio content
```

Under Git Bash, `php` and `composer` aren't on PATH; use PowerShell, or `/c/Users/admin/.config/herd/bin/php.bat`.

Feature tests use `RefreshDatabase` with in-memory SQLite (`phpunit.xml`). The local `.env` points at the production Postgres database (Neon, via Vercel), so local edits in `/edit` and `php artisan migrate` affect the live site; `.env.example` defaults to SQLite.

## Architecture

**Pages are Livewire single-file components**, not controllers. Routes in `routes/web.php` use `Route::livewire('/path', 'pages::name')`, which maps to `resources/views/pages/⚡name.blade.php`. Each file holds an anonymous `new class extends Component` followed by its Blade markup. The `⚡` prefix in file names is part of the Livewire 4 convention, so keep it when you add pages or components. Nested Livewire components live under `resources/views/components/` as `⚡name.blade.php` and are used as `<livewire:dir.name />`. All pages render inside `resources/views/layouts/app.blade.php`.

- **Public pages:** `main` (`/`), `tech-stack` (the route path is spelled `/tect-stack`), `certificates`, `experiences`, `projects`. The home page shows only the first two certificates and projects, with "View All" linking to the full page. They load models and pass them as props to anonymous Blade display components in `resources/views/components/*.blade.php`.
- **Admin:** login is at the obscured path `/nigol` (guest only). `/edit` requires auth. `/logout` is a GET route. The admin user is created by `DatabaseSeeder` from `ADMIN_NAME`, `ADMIN_EMAIL` and `ADMIN_PASSWORD` in `.env`.
- **`/edit`** is a shell page that mounts one Livewire component per section: `components/edit/⚡{personal-info,experiences,certificates,tech-stack,projects,social-links}.blade.php`, plus `components/inputs/⚡display-picture.blade.php`.

**Models:** `PersonalInfo` (single row, always read through `PersonalInfo::current()`), `Experience`, `Certificate`, `TechStack` (grouped by `category`; keys in `TechStack::CATEGORIES`), `Project`, `SocialLink` (`icon` is a key of `SocialLink::ICONS`, rendered by `x-social-icon` from `components/icons/{key}`). All use `#[Guarded(['id'])]`.

**Ordering:** every list model uses `App\Models\Concerns\Sortable`: a `sort_order` column, `ordered()` scope, auto-append on create, and `moveTo($position)` scoped by `sortGroupColumn()`. Edit sections reorder with Livewire's `wire:sort` / `wire:sort:item`, calling a `sort($id, $position)` method. Always query lists with `->ordered()`.

**Edit patterns:**
- **Autosave form.** Personal Info uses a Livewire Form object (`app/Livewire/Forms/PersonalInfoForm.php`). The component's `updated($property, $value)` hook calls `Form::update()`, which strips the form prefix, checks the field against `FIELDS`, runs `validateOnly()` and then saves that one column. Inputs use `wire:model.live.debounce.750ms` (the user prefers saving while typing, not on blur).
- **List sections.** Experiences, certificates, tech stack, projects and social links use `App\Livewire\Concerns\EditsSortableRecords`. It gives a shared add/edit form (`editingId` switches between Add and Update), `save`, `edit`, `cancelEdit`, `delete` and `sort`. A component supplies `recordClass()`, `fields()`, `rules()` and `label()`, and overrides `persist()` for extra work (certificate image upload, tech category moves).
- **Feedback** uses `Flux::toast(...)`. `x-confirm-delete` is the shared delete-confirmation modal.

**Images:** `App\Support\Media` shrinks uploads (longest side per folder in `Media::DIRECTORIES`) and saves them as WebP, then stores them on the disk named by `config('filesystems.media')` (`MEDIA_DISK`: `public` locally, `r2` for Cloudflare R2 in production; the `r2` disk is defined in `config/filesystems.php`). Models store only the relative path (`display_pic_path`, `image_path`), and URL accessors (`display_pic_url`, `image_url`) call `Media::url()`, which returns a `/media/{path}` URL on our own domain. That route (`routes/media.php`, loaded from `bootstrap/app.php` outside the `web` middleware group, so it has no session or cookies) streams the file from the disk with long-lived cache headers. Never link to the `r2.dev` URL directly: many phone and ISP filters block `*.r2.dev`. Uploads must stay in one of `Media::DIRECTORIES` to be served. When replacing or deleting an image, delete the old file with `Media::delete()`; `Certificate` does this automatically on delete.

**Seeding:** `Database\Seeders\PortfolioSeeder` holds the initial content. It seeds a section only while that table is empty, so re-running it is safe. It seeds no images; the display picture and certificate images are uploaded through `/edit`.

## Deployment

Hosted on Render's free plan from the `Dockerfile`: a `php:8.4-apache` image with `composer install --no-dev`, `npm run build`, `storage:link` and `apache.conf` serving `public/`. It installs `pdo_pgsql` (plus `pdo_mysql`), builds GD with JPEG and WebP support (needed for upload shrinking) and raises PHP's upload limit to 12 MB. Render's filesystem is wiped on every deploy and idle restart, and the free plan has no shell, so run migrations from a local machine. That wipe is also why images go to R2. Production needs `MEDIA_DISK=r2` and the `R2_*` variables (see `.env.example`). In production, `AppServiceProvider` blocks destructive DB commands (so `migrate:fresh` is refused) and enforces strong password defaults.
