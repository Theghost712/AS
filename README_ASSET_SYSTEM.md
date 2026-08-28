# Migastl Asset and Stock Management

## Stack

- Laravel 12, PHP 8.2+
- Blade + HTML/CSS/JavaScript
- MySQL on XAMPP (`migadb`) or SQLite for local tests
- Git and GitHub for group collaboration

## Core workflows

1. Register an asset or stock item. Every registration creates a `received` movement.
2. View current stock from the dashboard.
3. Issue an item to an employee. The current holder is stored on `assets.employee_id` and the action is added to `asset_movements`.
4. Return an item. The holder is cleared and a `returned` movement is recorded.
5. Mark an item `lost` or `damaged`; the reason belongs in the movement notes.
6. Use `asset_movements` as the complete audit trail.

## Data model

```mermaid
erDiagram
    USERS ||--o{ ASSET_MOVEMENTS : records
    DEPARTMENTS ||--o{ EMPLOYEES : contains
    DEPARTMENTS ||--o{ ASSETS : owns
    CATEGORIES ||--o{ ASSETS : classifies
    LOCATIONS ||--o{ ASSETS : stores
    EMPLOYEES ||--o{ ASSETS : holds
    ASSETS ||--o{ ASSET_MOVEMENTS : has
```

## Local setup

```powershell
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

For XAMPP MySQL, set `DB_CONNECTION=mysql`, `DB_DATABASE=migadb`, `DB_USERNAME=root`, and `DB_PASSWORD=` in `.env` before migrating.

Dashboard: `http://127.0.0.1:8000/`

## Git workflow

- `main`: presentation-ready code only.
- `develop`: integration branch.
- `feature/<name>`: one task per member, for example `feature/asset-issue`.
- Pull requests require one other member review.
- Commit format: `feat: add asset issuing workflow`, `fix: prevent negative stock`.
- Never commit `.env`, API keys, or passwords.

## Presentation checklist

- Explain the current-state tables versus the immutable movement history.
- Demo register -> issue -> identify holder -> return -> review history.
- Show validation preventing issue above available quantity.
- Show Git branches, pull request review, and test results.
