# Bookly

An online appointment booking platform built with **PHP 8.3**, **Symfony 7.4**, **Doctrine ORM**, **PostgreSQL 16**, **Twig**, and **Docker** using a modular monolith architecture.

## Quick Start (3 Commands)

> Requires Docker Desktop (with Docker Compose v2). On Windows, use WSL2 / Git Bash for `make`, or run the equivalent `docker compose` commands directly.

```bash
cp .env.local.example .env.local
docker compose up -d --build
docker compose exec php composer install
```

Then open:

- **App:** http://localhost:8080
- **Health endpoint:** http://localhost:8080/health
- **Mailpit UI:** http://localhost:8025

Or with `make`:

```bash
make setup
```

> **Security note:** `.env` intentionally contains **no secrets** (`APP_SECRET=` is empty and `DATABASE_URL` has no password). Always store local overrides in `.env.local`, which is ignored by Git.

## Architecture

Bookly is structured as a **modular monolith** inside `src/`:

```text
src/
├── Identity/       # Users, auth, roles, verification, password reset, profile
├── Catalog/        # Providers, services, working hours, search & filtering
├── Booking/        # Availability engine, concurrency-safe bookings, workflow
├── Notification/   # Async emails, reminders, in-app alerts, .ics export
└── Shared/         # Health check, request-ID logging, home page, cross-cutting code
```

See:
- [Domain Model & ERD](docs/architecture/erd.md)
- [ADR-001: Modular Monolith](docs/adr/ADR-001-modular-monolith.md)
- [Contributing Guide & Definition of Done](CONTRIBUTING.md)

## Quality Gates

Run all checks locally (matching CI):

```bash
make qa
```

Individual commands (inside Docker or local PHP 8.3):

| Check | Command |
| --- | --- |
| Coding style | `vendor/bin/php-cs-fixer fix --dry-run --diff` |
| Static analysis (level 6 → 8 roadmap) | `vendor/bin/phpstan analyse --memory-limit=512M` |
| Module boundaries | `vendor/bin/deptrac analyse --config-file=deptrac.yaml` |
| Tests | `vendor/bin/phpunit` |
| Security audit | `composer audit --locked` |

### GitHub Branch Protection (BKL-2)

The CI workflow lives in [`.github/workflows/ci.yml`](.github/workflows/ci.yml). After pushing to GitHub, enable a branch protection rule on `main` requiring the **`Quality Gates (PHP 8.3)`** status check to pass before merge.

## Logging & Observability (BKL-6)

- Every main HTTP request gets a validated `X-Request-Id` header (inbound values matching `^[A-Za-z0-9._-]{1,64}$` are reused; invalid/missing values generate a random 16-char hex ID).
- `RequestIdProcessor` attaches `extra.request_id` to every Monolog record.
- In `APP_ENV=prod`, Monolog formats logs as JSON (`monolog.formatter.json`) to `php://stderr`.
- `GET /health` pings PostgreSQL with `SELECT 1` and returns `200` (`status: ok`) or `503` (`status: degraded`) without exposing secrets or stack traces.

## Sprint Roadmap

| Sprint | Goal | Status |
| --- | --- | --- |
| Sprint 0 | Foundation: environment, CI, standards, ERD/ADR, logging, layout | Completed |
| Sprint 1 | Identity and Access | Next |
| Sprint 2 | Providers and Catalogue | Planned |
| Sprint 3 | Booking Engine | Planned |
| Sprint 4 | Notifications and Async | Planned |
| Sprint 5 | API and Integrations | Planned |
| Sprint 6 | Quality and Release | Planned |
