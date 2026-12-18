# Daxivo — AI-Powered API Governance & Daxivo Console

**Daxivo** is an AI-powered API Portfolio, Endpoint Documentation, Integration Delivery, and Release Governance platform built with **Laravel 13**, **MySQL/MariaDB**, **Tailwind CSS v4**, **Vue.js 3**, and **Alpine.js**.

- **Website:** [https://daxivo.net](https://daxivo.net)
- **Daxivo Console (Sign In):** [https://daxivo.net/login](https://daxivo.net/login)
- **Create Workspace (Register):** [https://daxivo.net/register](https://daxivo.net/register)
- **NIM Concept Demo (Endpoint Explorer):** [https://daxivo.net/nim-demo](https://daxivo.net/nim-demo)
- **Repository:** [https://github.com/daxivo/daxivo-ai](https://github.com/daxivo/daxivo-ai)

---

## Platform Architecture

### 1. Public Website (`/`, `/platform`, `/products/*`, `/use-cases/*`, `/plans`, `/blog`, `/contact`, `/nim-demo`)
- Built with **Laravel Blade**, **Tailwind CSS v4** (`resources/css/public.css`), **Vue.js 3** (`resources/js/public.js`), **Lottie**, and **Heroicons**.
- Features Light / Dark / Auto theme switching (defaulting to Dark), mega menu navigation, interactive 6-product tabs, FAQ accordions, technical blog articles, animated SVG architecture diagrams, and the simulated **Daxivo Endpoint Explorer** (`/nim-demo`).
- Demo request form (`/contact`) persists inquiries to `leads`, supports **Cloudflare Turnstile** verification (`TURNSTILE_SITE_KEY` / `TURNSTILE_SECRET_KEY`), honeypot + rate limiting, and **SMTP** email notifications (`DAXIVO_LEAD_RECIPIENT`).

### 2. Daxivo Console (`/login`, `/register`, `/app/*`)
- **Authentication & Isolation:**
  - `/login` with rate-limited session auth (`5` attempts / `60s`), `EnsureActiveUser` middleware (`Cache-Control: no-store` back-button protection), and audit logging.
  - `/register` provisions an isolated `Organization`, `Primary Workspace`, `Production`/`Staging` environments, and `Administrator` account.
  - Multi-workspace switching via `BelongsToWorkspace` query scoping.
- **5-Role Policy Gate (`app/Policies/*`):**
  - `Administrator`, `API Manager`, `Developer`, `Reviewer`, and `Read-only` roles enforced server-side on every action.
- **Core Console Modules:**
  - **Dashboard (`/app/dashboard`):** KPI cards, 14-day recorded usage SVG bar chart, API lifecycle distribution, version spread, test execution stats, and global workspace search.
  - **APIs & Auth Configs (`/app/apis`):** Full CRUD, archival, and encrypted `auth_configs` (masked in UI).
  - **Endpoints (`/app/endpoints`) & Versions (`/app/versions`):** Method/path/parameter documentation and version lifecycle tracking.
  - **Specifications (`/app/specifications`):** Private storage (`storage/app/private/specs/{workspace_id}/`) for JSON, YAML, PDF, and Markdown files (up to 5 MB) with authorized downloads.
  - **Integrations, Tasks, Tests, Issues & Releases (`/app/integrations`, `/app/tasks`, `/app/tests`, `/app/issues`, `/app/releases`):** Project coordination, manual test result logging, defect tracking, and readiness checklists with Reviewer sign-off.
  - **Usage & Reports (`/app/usage`):** Manual entry, validated CSV import, summary charts, and CSV export.
  - **Administration (`/app/users`, `/app/workspaces`, `/app/audit-logs`, `/app/leads`, `/app/settings`):** User/role management, environment setup, immutable audit log, and website lead tracking.

---

## Local Development Setup

```powershell
composer install
npm install
npm run build
php artisan migrate --seed
php artisan test
php artisan serve
```

- Configure your MySQL database in `.env` (`DB_DATABASE=altitude1_daxivo`).
- `DemoSeeder` creates a demo workspace (`6` APIs, `30` endpoints, `2` integration projects) and `5` role accounts in the git-ignored `demo-credentials.txt` file.

---

## cPanel Deployment & Maintenance

- **GitHub Actions Delta-Diff Deploy (`.github/workflows/deploy.yml`):** On every push to `main`, builds production Composer dependencies and Vite assets (`public/build/`), then syncs changed files via FTPS (`SamKirkland/FTP-Deploy-Action`) using `FTP_SERVER`, `FTP_USERNAME`, and `FTP_PASSWORD` secrets while preserving `.env` and runtime `storage/` files.
- **Root `.htaccess`:** Routes incoming requests into `public/` and blocks direct HTTP access to `.env`, `.git`, `storage/`, `vendor/`, and internal directories.
- **Stateless Deploy Console (`/_deploy?token=...`):** Token-restricted maintenance UI (`DAXIVO_DEPLOY_TOKEN` in `.env`) for running migrations, seeding, clearing caches, and inspecting environment status without SSH.

---

## Organization

**Daxivo Analytics Solutions (Pvt) Ltd**  
Founded May 29, 2023 by Aaradhya Senthilnathan  
No. 33, Station Road, Matara, 81000, Sri Lanka
