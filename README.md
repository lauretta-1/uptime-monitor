# Uptime Monitor

A Laravel 13 API that monitors a set of URLs for uptime/downtime, keeps a history of checks, and sends email notifications when a site goes down or recovers.

---

## Requirements

| Requirement | Version |
|---|---|
| PHP | 8.4+ |
| Composer | 2.x |
| Database | MySQL 8+ / PostgreSQL 14+ / SQLite 3 |
| Queue driver | `database` (default) or `redis` |

---

## Setup

### 1. Clone & install dependencies

```bash
git clone <repo-url> uptime-monitor
cd uptime-monitor
composer install
```

### 2. Configure environment

```bash
cp .env.example .env
php artisan key:generate
```

Open `.env` and set the following values:

```env
# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=uptime_monitor
DB_USERNAME=root
DB_PASSWORD=secret

# Mail (use SMTP, Mailgun, etc. in production)
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_FROM_ADDRESS="noreply@yourdomain.com"
MAIL_FROM_NAME="Uptime Monitor"

# Alert recipient — all down/recovery emails go here
NOTIFICATION_EMAIL=alerts@yourdomain.com

# Queue (database driver is pre-configured)
QUEUE_CONNECTION=database
```

> **SQLite (quick local testing):** Leave `DB_CONNECTION=sqlite` and run `touch database/database.sqlite`

### 3. Run migrations

```bash
php artisan migrate
```

This creates:
- `monitors` — registered URLs and their current state
- `check_results` — full history of every HTTP check
- `jobs` / `cache` / `sessions` — Laravel internals

### 4. Start the queue worker

The worker processes `CheckMonitorJob` jobs dispatched by the scheduler:

```bash
php artisan queue:work --sleep=3 --tries=1
```

For production, use [Supervisor](https://laravel.com/docs/queues#supervisor-configuration) to keep the worker running.

### 5. Start the scheduler

The scheduler runs `monitors:dispatch` every minute, which dispatches a check job for every monitor that is due.

**Development** — run the scheduler in the foreground:

```bash
php artisan schedule:work
```

**Production** — add a single cron entry:

```
* * * * * cd /path/to/uptime-monitor && php artisan schedule:run >> /dev/null 2>&1
```

### 6. Start the development server

```bash
php artisan serve
```

---

## API Reference

All endpoints are prefixed with `/api`.

### `POST /api/monitors`

Register a new URL to monitor.

**Request body:**

```json
{
  "url": "https://example.com",
  "check_interval": 5,
  "threshold": 3
}
```

| Field | Type | Required | Default | Notes |
|---|---|---|---|---|
| `url` | string | Yes | — | Valid, unique HTTP/HTTPS URL |
| `check_interval` | integer | No | `5` | Minutes between checks (1–60) |
| `threshold` | integer | No | `3` | Consecutive failures before marking as down (min 1) |

**201 Created:**

```json
{
  "data": {
    "id": 1,
    "url": "https://example.com",
    "check_interval": 5,
    "threshold": 3,
    "status": "pending",
    "last_checked_at": null,
    "uptime_percentage": null,
    "created_at": "2026-05-15T10:00:00.000000Z"
  }
}
```

**422 Unprocessable Entity** (validation failure or duplicate URL):

```json
{
  "message": "The url field is required.",
  "errors": { "url": ["The url field is required."] }
}
```

---

### `GET /api/monitors`

List all monitors with their current status and uptime percentage.

**200 OK:**

```json
{
  "data": [
    {
      "id": 1,
      "url": "https://example.com",
      "check_interval": 5,
      "threshold": 3,
      "status": "up",
      "last_checked_at": "2026-05-15T10:05:00.000000Z",
      "uptime_percentage": 99.5,
      "created_at": "2026-05-15T10:00:00.000000Z"
    }
  ]
}
```

`status` is one of: `pending`, `up`, `down`.
`uptime_percentage` is `null` until the first check runs.

---

### `GET /api/monitors/{id}/history`

Fetch the paginated check history for a specific monitor, ordered by most recent first.

**Query parameters:**

| Param | Type | Default | Max |
|---|---|---|---|
| `page` | integer | `1` | — |
| `per_page` | integer | `15` | `100` |

**200 OK:**

```json
{
  "data": [
    {
      "id": 1,
      "monitor_id": 1,
      "status_code": 200,
      "response_time_ms": 245,
      "is_up": true,
      "checked_at": "2026-05-15T10:05:00.000000Z"
    }
  ],
  "meta": {
    "current_page": 1,
    "per_page": 15,
    "total": 50
  }
}
```

**Notes:**
- `is_up` is `true` for 2xx and 3xx HTTP status codes.
- `status_code` is `0` and `response_time_ms` is `null` when the request timed out or failed to connect.

**404 Not Found:**

```json
{ "message": "Monitor not found." }
```

---

## Architecture

```
app/
├── Console/Commands/DispatchMonitorChecks.php  <- Artisan command (runs every minute)
├── Enums/MonitorStatus.php                     <- pending | up | down
├── Http/
│   ├── Controllers/Api/
│   │   ├── MonitorController.php               <- index, store
│   │   └── MonitorHistoryController.php        <- index (paginated history)
│   ├── Requests/StoreMonitorRequest.php        <- validation
│   └── Resources/
│       ├── MonitorResource.php
│       └── CheckResultResource.php
├── Jobs/CheckMonitorJob.php                    <- queued; calls MonitorCheckService
├── Mail/
│   ├── SiteDownMail.php
│   └── SiteUpMail.php
├── Models/
│   ├── Monitor.php
│   └── CheckResult.php
└── Services/MonitorCheckService.php            <- HTTP check + state transitions + notifications
```

### How checks work

1. **Scheduler** fires `monitors:dispatch` every minute.
2. The command loads all monitors in chunks and dispatches a `CheckMonitorJob` for each one that is due (`last_checked_at + check_interval <= now`).
3. The job calls `MonitorCheckService::check()`:
   - Makes an HTTP GET request (30 s timeout, 10 s connect timeout).
   - Records a `CheckResult` row with the status code, response time, and `is_up` flag.
   - Updates the monitor's `consecutive_failures`, `last_checked_at`, and `status`.
   - Sends a **site-down** email when `consecutive_failures` reaches the threshold for the first time.
   - Sends a **site-recovered** email when a previously-down site responds successfully.

### Uptime percentage

Computed on-the-fly from the `check_results` table using aggregate counts loaded via `withCount()` — no stored column, no N+1 queries.

---

## Running Tests

```bash
php artisan test
```
