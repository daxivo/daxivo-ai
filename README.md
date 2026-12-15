# Daxivo & Daxivo Console

Daxivo is an AI-powered API portfolio, documentation, and release governance platform built with Laravel 13, MySQL/MariaDB, Tailwind CSS v4, Vue.js 3, and Alpine.js.

## Architecture Overview

- **Public Website (`/`, `/platform`, `/products/*`, `/use-cases/*`, `/plans`, `/blog`, `/contact`, `/nim-demo`):**
  - Rendered with Laravel Blade, Tailwind CSS v4 (`resources/css/public.css`), Vue.js 3 (`resources/js/public.js`), and `lottie-web`.
  - Includes Light / Dark / Auto theme switching (defaulting to Dark), mega menu navigation, 6-product tabs, FAQ accordions, blog articles, demo request lead capture (`leads` table with honeypot + rate limiting), and the simulated **Daxivo Endpoint Explorer** (`/nim-demo`).
- **Daxivo Console (`/login` & `/app/*`):**
  - Authenticated web application and admin dashboard built with Blade, Tailwind CSS v4 (`resources/css/app.css`), Alpine.js (`resources/js/app.js`), and Heroicons.

## `/login` & Daxivo Console Technical Details

### 1. Authentication & Session Security (`AuthController` & `EnsureActiveUser`)
- **Login (`/login`):** Session-based authentication (`Auth::attempt`) restricted to active accounts (`is_active = true`).
- **Rate Limiting:** Protected by `RateLimiter` (`5` attempts per `60` seconds keyed by lowercase email + IP address).
- **Session Hardening:** Regenerates the session ID on sign-in, invalidates the session and regenerates the CSRF token on `POST /logout`, and records `auth.login` / `auth.logout` events in `audit_logs`.
- **Middleware (`App\Http\Middleware\EnsureActiveUser`):** Runs on all `/app/*` routes to verify `is_active`, ensure an active workspace is selected, and attach `Cache-Control: no-store, no-cache, must-revalidate, max-age=0` headers so browser Back navigation cannot expose cached private pages after logout.

### 2. Workspace Isolation
- Users belong to an `Organization` and one or more `Workspaces` (`workspace_user` pivot), with a switchable `current_workspace_id` (`POST /app/workspace/switch`).
- Domain models use the `App\Models\Concerns\BelongsToWorkspace` trait (`scopeForWorkspace`), and all queries and policies verify that the requested record belongs to the user's active workspace.

### 3. Five-Role Authorization Matrix (`app/Policies/*`)
Permissions are enforced server-side via Laravel Policies (in addition to UI gating):

| Capability | Administrator | API Manager | Developer | Reviewer | Read-only |
|---|---|---|---|---|---|
| Users, settings, audit log, website leads | Yes | No | No | No | No |
| Create or archive APIs, manage auth configs | Yes | Yes | No | No | No |
| Endpoints, specs, versions, tasks, tests, usage | Yes | Yes | Yes | No | No |
| Approve or reject releases | Yes | Yes | No | Yes | No |
| View workspace records | Yes | Yes | Yes | Yes | Yes |

### 4. Key Console Modules (`/app/*`)
- **Dashboard (`/app/dashboard`):** Portfolio counts, API lifecycle status split, version spread, open tasks, recent audit activity, and workspace-scoped search (`?q=`).
- **APIs & Auth Configs (`/app/apis`):** Full inventory CRUD, soft-delete archival, and `auth_configs` using Laravel's `encrypted` cast (`encrypted_value` is hidden from serialization and never displayed in plain text after saving).
- **Endpoints (`/app/endpoints`) & Versions (`/app/versions`):** Structured HTTP method, path, parameter, and version lifecycle tracking (`draft`, `active`, `deprecated`, `retired`).
- **Specifications (`/app/specifications`):** Uploads `.json`, `.yaml`/`.yml`, `.pdf`, and `.md` files (max 5 MB) to private local storage (`storage/app/private/specs/{workspace_id}/`) with authorized streamed downloads.
- **Integrations, Tasks, Tests, Issues & Releases (`/app/integrations`, `/app/tasks`, `/app/tests`, `/app/issues`, `/app/releases`):** Project coordination, manual test result logging, issue tracking, and release readiness checklists with Reviewer/Manager approval.
- **Usage & Reports (`/app/usage`):** Manual usage entry, validated CSV import (`api_slug,recorded_date,request_count,error_count,avg_response_ms`), summary bars, and CSV export.
- **Administration (`/app/users`, `/app/workspaces`, `/app/audit-logs`, `/app/leads`, `/app/settings`):** User role assignment/deactivation, workspace & environment management, read-only audit log, and website demo lead management.

## Local Development Setup

```powershell
composer install
npm install
npm run build
php artisan migrate --seed
php artisan test
php artisan serve
```

- Configure MySQL in `.env` (`DB_DATABASE=altitude1_daxivo`).
- `DemoSeeder` generates 1 demo workspace, 6 APIs, 30 endpoints, 2 integration projects, and 5 role accounts in the git-ignored `demo-credentials.txt` file.

## cPanel Deployment (GitHub Actions Delta-Diff + `.htaccess`)

- **Auto-Deploy Workflow (`.github/workflows/deploy.yml`):** On every push to `main`, GitHub Actions installs production Composer dependencies, builds Vite assets (`public/build/`), and deploys only changed files over FTPS using `SamKirkland/FTP-Deploy-Action@v4.3.5` with `FTP_SERVER`, `FTP_USERNAME`, and `FTP_PASSWORD` secrets (preserving `.env` and `storage/`).
- **Document Root Routing (`.htaccess`):** The root `.htaccess` routes all web traffic into `public/` and blocks direct HTTP access to `.env`, `.git`, `storage/`, `vendor/`, and configuration directories.
