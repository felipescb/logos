# AGENTS.md — Rede Logos LMS

## Project Overview

Rede Logos is a Learning Management System (LMS) for a Brazilian university program. Three user roles — **Admin**, **Professor**, **Student** — each with their own dashboard, routes, middleware, and UI. Primary locale is `pt_BR` with English as secondary.

## Tech Stack

| Layer       | Technology                                         |
| ----------- | -------------------------------------------------- |
| Backend     | PHP 8.2+, Laravel 12                               |
| Realtime UI | Livewire 3, Livewire Volt (single-file components) |
| Components  | Flux UI 2.x (`<flux:*>` Blade components)          |
| Styling     | Tailwind CSS 4 (via `@theme` in app.css)           |
| Data Tables | Livewire PowerGrid 6.x                             |
| JS          | Alpine.js 3 (provided by Flux)                     |
| Build       | Vite 7                                             |
| Database    | MySQL (prod), SQLite (dev/test)                    |
| Email       | SendGrid (custom transport)                        |
| Testing     | Pest 3 + PHPUnit                                   |
| Code Style  | Laravel Pint (PSR-12)                              |

## Directory Map

```
app/
├── Console/Commands/       # Artisan commands (backfill, convert, diagnose)
├── Constants/              # UserMetadata (territories, universities, etc.)
├── Events/                 # Domain events → matched Listeners → Notifications
├── Http/
│   ├── Controllers/        # Minimal — most UI is Livewire
│   └── Middleware/          # Admin, Professor, Student, SetLocale, RegistrationEnabled
├── Listeners/              # Notification dispatchers (check NotificationService first)
├── Livewire/
│   ├── Admin/              # Admin components + PowerGrid tables
│   ├── Professor/          # Professor components
│   ├── Student/            # Student components
│   ├── Settings/           # User settings (AvatarUpload)
│   ├── Components/         # Shared (FileUpload)
│   └── Actions/            # Invokable (Logout)
├── Models/                 # Eloquent models
├── Notifications/          # Queued notifications (mail + database)
├── Observers/              # SubmissionObserver, LessonProgressObserver
├── PowerGrid/              # Custom Tailwind theme
├── Rules/                  # CpfValidation, CepValidation
└── Services/               # NotificationService (singleton)

resources/views/
├── components/             # Blade components (layouts, avatar, modal, loading)
├── livewire/{role}/        # Role-specific Livewire views
├── flux/                   # Flux icon overrides
└── vendor/                 # Mail templates

routes/web.php              # All routes (no API). Prefixed: /admin, /professor, /student
database/migrations/        # ~38 migrations
database/seeders/           # LmsSeeder creates default users
```

## Domain Models

| Model                | Key Notes                                                                            |
| -------------------- | ------------------------------------------------------------------------------------ |
| **User**             | Roles via `role` column. SoftDeletes. Brazilian metadata (CPF, address, university). |
| **Course**           | Route key = `slug`. Two structures: `single` / `modular` — check `isModular()`.     |
| **Module**           | Only in modular courses. Has `primaryProfessor`.                                     |
| **Lesson**           | Belongs to Course or Module. Ordered. Video/image support.                           |
| **Assignment**       | Optional `lesson_id`. `responsibleTeacher` via hierarchy. `fileAttachments` (morph). |
| **Submission**       | Scopes: `graded`, `ungraded`. `fileAttachments` (morph). Decimal grade.              |
| **FileAttachment**   | Polymorphic. Auto-deletes file on model delete. Signed download URLs.                |
| **CourseUser**       | Pivot model. Roles: `professor`, `student`.                                          |
| **Announcement**     | Scopes: `active`, `forCourse`, `byType`, `byPriority`.                              |
| **LessonProgress**   | Tracks completion, watch time, timestamps.                                           |
| **StudentActivity**  | Static loggers for audit trail.                                                      |
| **NotificationPref** | Opt-out model (no preference = enabled).                                             |

## Route Structure

| Area      | Prefix       | Middleware          | Examples                                    |
| --------- | ------------ | ------------------- | ------------------------------------------- |
| Public    | `/`          | SetLocale           | `/`, `/sobre`, `/manual`                    |
| Auth      | —            | guest / auth        | `/login`, `/register` (if enabled)          |
| Admin     | `/admin`     | auth, admin         | `/admin/dashboard`, `/admin/users`          |
| Professor | `/professor` | auth, professor     | `/professor/dashboard`, `/professor/course/{slug}` |
| Student   | `/student`   | auth, student       | `/student/dashboard`, `/student/course/{slug}` |
| Settings  | `/settings`  | auth                | `/settings/profile`, `/settings/password`   |

## Development

```bash
composer dev          # Laravel server + queue + Vite
composer test         # Pest tests
./vendor/bin/pint     # Code style
php artisan migrate:fresh --seed   # Reset DB with seed data
```

## Gotchas

- **Registration disabled by default** — `REGISTRATION_ENABLED` env var.
- **No API routes** — fully server-rendered Livewire app.
- **Default locale is `pt_BR`**, not `en`. Always provide both translation files.
- **Timezone**: store UTC, display `America/Sao_Paulo`.
- **Flux UI is paid** — CI needs `FLUX_USERNAME` + `FLUX_LICENSE_KEY` secrets.
- **PowerGrid theme**: custom `App\PowerGrid\Themes\TailwindApp`.
- **Admin / student / professor dashboard layouts** share the same **white top navbar** (brand + dark text links + rounded gradient “Meu perfil”). See `blade-views.mdc` → “Role dashboard shells”.
- **`/old` routes** exist during UI redesigns — target the default (non-`/old`) views.
- **Debug routes** (`/debug/*`, `/attachments/*/debug`) should be removed before production.

## Cursor Rules

Detailed, file-specific coding patterns are in `.cursor/rules/`:

| Rule File                  | Scope                           | What It Covers                                  |
| -------------------------- | ------------------------------- | ----------------------------------------------- |
| `general.mdc`              | Always                          | Stack, roles, locale, UI, auth, code style      |
| `livewire-components.mdc`  | `app/Livewire/**/*.php`         | mount() auth, validation, traits, events, modals |
| `blade-views.mdc`          | `resources/views/**/*.blade.php`| Flux UI, translations, layouts, loading states  |
| `eloquent-models.mdc`      | `app/Models/**/*.php`           | Fillable, relationships, slugs, scopes, helpers |
| `migrations.mdc`           | `database/migrations/**/*.php`  | Column naming, FKs, indexes, schema patterns    |
| `pest-tests.mdc`           | `tests/**/*.php`                | Pest style, Volt testing, role-based tests      |
| `translations.mdc`         | `resources/lang/**/*`           | Bilingual sync, key format, placeholders        |
| `routes.mdc`               | `routes/**/*.php`               | Prefixes, naming, slug routes, Volt, feature flags |
| `events-notifications.mdc` | `app/Events,Listeners,Notifications` | Event→Listener→Notification pipeline       |
