# ADR-001: Use a Modular Monolith Architecture

- **Status:** Accepted
- **Date:** 2026-12-25
- **Ticket:** BKL-4

## Context

Bookly is a Symfony 7.4 appointment booking platform with five clear functional areas:

1. **Identity** — registration, login, verification, password reset, roles, profiles.
2. **Catalog** — provider profiles, services, working hours, search/filtering.
3. **Booking** — availability calculation, transactional booking creation, lifecycle workflow.
4. **Notification** — async emails, 24-hour reminders, in-app notifications, `.ics` calendar export.
5. **Shared** — cross-cutting infrastructure (health endpoint, request-ID logging, error handling, base layout).

The team is small (a solo junior engineer practicing real-world engineering workflows) and the application shares one PostgreSQL database. We need a structure that keeps boundaries clean and easy to reason about without introducing unnecessary operational overhead.

## Decision

We will build Bookly as a **modular monolith** inside a single Symfony application:

- Organize `src/` by bounded context (`Identity`, `Catalog`, `Booking`, `Notification`, `Shared`) instead of top-level technical folders (`Controller/`, `Entity/`, `Service/`).
- Within each module, keep familiar Symfony subfolders (`Controller`, `Entity`, `Repository`, `Service`, `Dto`, `Form`, `Event`, `Message`) as that module grows.
- Enforce module dependency rules automatically in CI using **Deptrac** (`deptrac.yaml`). Specifically, `Catalog` may not depend on `Booking`, and `Shared` may not depend on any domain module.
- Communicate across modules through clear public services, DTOs, or domain events (via Symfony Messenger / EventDispatcher) rather than reaching directly into another module's internals.
- Deploy as a single application backed by one PostgreSQL database and async Messenger worker(s).

## Alternatives Considered

### 1. Microservices

Splitting Identity, Catalog, Booking, and Notification into separate deployable services with their own databases.

- **Rejected because:** it adds severe operational and cognitive overhead (distributed transactions, service discovery, separate CI/CD pipelines, eventual consistency bugs, network failures, duplicated auth) with zero real scaling need right now. Preventing double-booking across services would become dramatically harder than a single PostgreSQL transaction + exclusion constraint.

### 2. Traditional Symfony Type-Based Layering (`src/Controller`, `src/Entity`, `src/Service`)

Putting all controllers together, all entities together, and all services together in flat folders.

- **Rejected because:** as features grow across 6 sprints, unrelated code mixes together in the same directories, making it hard to see which parts belong together and easy to introduce tangled circular dependencies (for example, `Catalog` calling `Booking` services directly). It also hides domain boundaries during onboarding and code review.

## Consequences

### Positive

- Single codebase, single deployment, and simple local development (`docker compose up`).
- Strong ACID transactions across booking creation and provider/service lookups in PostgreSQL.
- Code belonging to one feature lives together, making navigation and PR reviews easier.
- Automated architectural guardrails via Deptrac prevent accidental coupling early.
- If a module (such as `Notification` or `Booking`) ever truly needs independent scaling later, clear boundaries make extraction far cheaper.

### Negative / Trade-offs

- Requires discipline (and Deptrac) to prevent shortcuts across module namespaces.
- Slightly more setup up front for Doctrine mapping and service discovery (configured once in `config/`).
- Shared database schema means developers must still review cross-module foreign keys carefully.

## References

- [Module Layout & ERD](../architecture/erd.md)
- `deptrac.yaml` (automated boundary checks)
