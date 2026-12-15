# Daxivo Admin Guide

## 1. Signing In

1. Open `/login` on the application host.
2. Enter your work email and password.
3. For local evaluation, demo accounts for all five roles are listed in `demo-credentials.txt` (git-ignored).

## 2. Workspaces & Environments

- Use the **Workspace Switcher** in the top bar to switch between workspaces you belong to.
- Administrators can create new workspaces under **Workspaces & Envs**.
- Administrators and API Managers can add or remove environments (e.g., Production, Staging, Sandbox).

## 3. Roles & Permissions

| Action | Administrator | API Manager | Developer | Reviewer | Read-only |
|---|---|---|---|---|---|
| Users, settings, audit log, leads | Yes | No | No | No | No |
| Create or archive APIs | Yes | Yes | No | No | No |
| Endpoints, versions, tasks, tests | Yes | Yes | Yes | No | No |
| Approve or reject releases | Yes | Yes | No | Yes | No |
| View workspace records | Yes | Yes | Yes | Yes | Yes |

## 4. Managing APIs, Endpoints, Specs & Versions

- **APIs (`/app/apis`):** Register APIs with name, category, optional base URL reference, and lifecycle status (`draft`, `active`, `deprecated`, `archived`).
- **Authentication Configurations:** Inside an API detail page, add a secret reference (e.g., `vault://...`) or an encrypted value. Encrypted values are never shown in plain text after saving.
- **Endpoints (`/app/endpoints`):** Document HTTP method, path, summary, auth type, and parameters.
- **Specifications (`/app/specifications`):** Upload `.json`, `.yaml`/`.yml`, `.pdf`, or `.md` files (max 5 MB). Files are stored in private storage (`storage/app/private/specs/{workspace_id}/`) and served only through authorized downloads.
- **Versions (`/app/versions`):** Track version numbers, release notes, compatibility notes, and deprecation status.

## 5. Integrations, Testing & Releases

- **Integrations (`/app/integrations`):** Group participating APIs, assign team members, set priority and target date.
- **Tasks (`/app/tasks`):** Track integration tasks (`todo`, `in_progress`, `review`, `done`).
- **Tests (`/app/tests`):** Define test cases and record user-entered results (`pass`, `fail`, `blocked`, `skipped`) per environment.
- **Issues (`/app/issues`):** Log defects or documentation gaps with severity and status.
- **Releases (`/app/releases`):** Submit a release with a readiness checklist. Reviewers, API Managers, and Administrators can approve or reject pending releases.

## 6. Usage Reports, Audit Log & Website Leads

- **Usage & Reports (`/app/usage`):** Enter usage figures manually or import a CSV (`api_slug,recorded_date,request_count,error_count,avg_response_ms`). Export recorded data as CSV.
- **Audit Log (`/app/audit-logs`):** Read-only, filterable record of sign-ins, workspace switches, API changes, spec uploads, and release approvals (Administrator only).
- **Website Leads (`/app/leads`):** View and update the status of demo requests submitted via `/contact` (Administrator only).
