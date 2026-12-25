# Bookly Domain Model (ERD & Module Layout)

> Status: Sprint 0 baseline (BKL-4). Entities will be implemented incrementally starting in Sprint 1.

## Entity Relationship Diagram

```mermaid
erDiagram
    USERS {
        uuid id PK
        string email UK
        string password_hash
        string first_name
        string last_name
        string phone "nullable"
        string timezone "IANA, default UTC"
        json roles
        bool is_verified
        timestamptz created_at
        timestamptz updated_at
    }

    PROVIDERS {
        uuid id PK
        uuid user_id FK, UK
        string business_name
        string slug UK
        text description
        string city
        string category
        string photo_path "nullable"
        string timezone "IANA, required"
        string status "pending | approved | rejected | suspended"
        text rejection_reason "nullable"
        timestamptz approved_at "nullable"
        timestamptz created_at
        timestamptz updated_at
    }

    SERVICES {
        uuid id PK
        uuid provider_id FK
        string name
        text description
        int duration_minutes "positive, step of 5"
        int price_minor_units "integer cents, never float"
        string currency "ISO 4217, e.g. EUR"
        int buffer_minutes "default 0"
        bool is_active
        timestamptz created_at
        timestamptz updated_at
    }

    WORKING_HOURS {
        uuid id PK
        uuid provider_id FK
        smallint day_of_week "1=Mon .. 7=Sun"
        time start_time "local to provider.timezone"
        time end_time "local to provider.timezone"
    }

    WORKING_HOUR_EXCEPTIONS {
        uuid id PK
        uuid provider_id FK
        date exception_date
        bool is_closed
        time start_time "nullable if closed"
        time end_time "nullable if closed"
        string reason "nullable"
    }

    BOOKINGS {
        uuid id PK
        uuid customer_id FK
        uuid provider_id FK
        uuid service_id FK
        timestamptz starts_at "stored in UTC"
        timestamptz ends_at "stored in UTC"
        int price_snapshot_minor_units "snapshot at booking time"
        string currency_snapshot "ISO 4217 snapshot"
        string service_name_snapshot "snapshot at booking time"
        string status "requested | confirmed | completed | declined | cancelled | no_show"
        text decline_or_cancel_reason "nullable"
        timestamptz reminder_sent_at "nullable"
        timestamptz created_at
        timestamptz updated_at
    }

    USERS ||--o| PROVIDERS : "may own"
    PROVIDERS ||--o{ SERVICES : "offers"
    PROVIDERS ||--o{ WORKING_HOURS : "defines"
    PROVIDERS ||--o{ WORKING_HOUR_EXCEPTIONS : "overrides"
    USERS ||--o{ BOOKINGS : "books as customer"
    PROVIDERS ||--o{ BOOKINGS : "receives"
    SERVICES ||--o{ BOOKINGS : "is booked for"
```

### Key Modeling Decisions

- **Money as integer minor units:** `price_minor_units` avoids floating-point rounding bugs.
- **UTC storage (`timestamptz`):** All booking instants are stored in UTC and converted to the customer's or provider's IANA timezone only at the edges (input parsing and display).
- **Recurring schedule in local time:** `working_hours` stores wall-clock `time` interpreted in `providers.timezone`, so DST transitions work correctly when generating slots in Sprint 3.
- **Booking snapshots:** `service_name_snapshot`, `price_snapshot_minor_units`, and `currency_snapshot` preserve historical integrity even if the provider later edits or deactivates the service.
- **Double-booking prevention (preview for Sprint 3 / BKL-23):** PostgreSQL will enforce non-overlapping active bookings per provider at the database layer using a GiST exclusion constraint (`btree_gist`), backed by transactional checks in application code.

## Module Layout (`src/`)

Bookly follows a **modular monolith** layout grouped by bounded context (see [ADR-001](../adr/ADR-001-modular-monolith.md)):

```text
src/
├── Kernel.php
├── Identity/       # Users, auth, registration, verification, password reset, roles, profile
├── Catalog/        # Providers, services, working hours, exceptions, public browsing
├── Booking/        # Availability engine, booking lifecycle, double-booking prevention
├── Notification/   # Async emails, reminders, in-app notifications, .ics export
└── Shared/         # Health check, base controllers, logging processors, clock, cross-cutting helpers
```

### Allowed Dependency Direction

Enforced automatically via `deptrac.yaml`:

```text
Notification -> Shared, Booking (read/events), Identity (IDs/email), Catalog (read)
Booking      -> Shared, Identity (references), Catalog (references)
Catalog      -> Shared, Identity (references)
Identity     -> Shared
Shared       -> (no other domain module)
```

Notably, **`Catalog` must never depend on `Booking`**, keeping service/provider management decoupled from booking mechanics.
