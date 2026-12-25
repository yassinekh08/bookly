# Bookly: Sprint Plan and Jira Tickets

**A realistic Scrum practice project for a junior Symfony engineer.** Treat it exactly like a job: planning, daily standup, pull requests, code review, sprint review, retrospective.

## 1. The product

**Bookly** is an online appointment booking platform for service providers (clinics, barbers, tutors, coaches). Customers find a provider, pick a service and a free time slot, and book. Providers manage their services, working hours and bookings. Admins supervise the platform.

**Why this subject:** it covers what real backends need: authentication and roles, a catalogue, a non-trivial domain (availability and double-booking), a state machine, background jobs, e-mails, an API, security, performance and deployment.

### Personas

- **Customer:** searches providers, books, cancels, reviews.
- **Provider:** defines services and working hours, confirms or declines bookings.
- **Admin:** approves providers, sees platform statistics, audits actions.

### Tech stack

PHP 8.3, Symfony 7.4, Doctrine ORM + Migrations, PostgreSQL, Twig, Symfony Messenger (async), Scheduler, Mailer, Workflow, Security (voters), PHPUnit, PHPStan, PHP-CS-Fixer, Docker, GitHub Actions.

## 2. Team agreement (copy into your README)

**Definition of Ready (a ticket may enter a sprint only if):** it has a clear story, acceptance criteria, an estimate, and no unanswered questions.

**Definition of Done (a ticket is Done only if):**

- All acceptance criteria are met and demonstrated.
- Unit/integration/functional tests are written and green in CI.
- PHPStan (level 8 target) and PHP-CS-Fixer pass.
- Code reviewed and approved in a pull request (self-review checklist for solo practice).
- Migrations are reviewed and reversible where reasonable.
- No secrets in code, input validated, authorization checked.
- Documentation or README updated when behaviour or setup changed.
- Jira ticket updated with a short comment on what was done.

**Workflow columns:** Backlog → Ready → In Progress → In Review → Testing → Done.\
**Branches:** `feature/BKL-12-provider-profile`, `fix/BKL-30-timezone-bug`. **Commits:** `BKL-12: add provider entity`. **PRs:** small (under about 400 lines), linked to the ticket.

## 3. Roadmap overview

Sprints last **2 weeks**. Suggested capacity for solo practice: **22 to 28 story points** per sprint (Fibonacci scale: 1, 2, 3, 5, 8). Suggested start: **Monday 4 January 2027**.

| Sprint | Dates | Goal | Points |
| --- | --- | --- | --- |
| 0 | 4 to 15 Jan | Foundation: environment, CI, standards, design | 18 |
| 1 | 18 to 29 Jan | Users can register, log in and have roles | 24 |
| 2 | 1 to 12 Feb | Providers publish services and working hours; customers can browse | 27 |
| 3 | 15 to 26 Feb | Customers can book a slot without double-booking | 28 |
| 4 | 1 to 12 Mar | Notifications, reminders and calendar export, all asynchronous | 24 |
| 5 | 15 to 26 Mar | Public JSON API, rate limiting, idempotent booking | 26 |
| 6 | 29 Mar to 9 Apr | Quality: performance, security, dashboard, reviews, release | 27 |

**Epics:** E1 Platform and DevOps · E2 Identity and Access · E3 Providers and Catalogue · E4 Booking Engine · E5 Notifications · E6 API · E7 Quality and Release.

## 4. How to run each sprint (practice routine)

1. **Sprint planning (30 min):** paste the sprint’s tickets into Claude and ask: *“Act as a product owner. Challenge these tickets: what’s unclear, what’s missing, are the estimates realistic?”*
2. **Daily (5 min, written):** Yesterday / Today / Blockers. Write it in a `DAILY.md`. This builds the habit.
3. **Per ticket:** follow the loop: understand → plan → branch → tests → implement → self-review → PR → feedback. Ask Claude to review your diff like a strict senior engineer *after* you wrote it, not before.
4. **Sprint review:** demo the working feature (screen recording or live). Check each acceptance criterion aloud.
5. **Retrospective (20 min):** write *Went well / Went badly / One thing to change next sprint*. Pick exactly one action.
6. **Track velocity:** points completed per sprint. Use it to plan the next one honestly.

**Ticket template:**

```
Title:
Type: Story | Task | Bug | Spike
As a ... I want ... so that ...
Acceptance criteria (Given / When / Then):
Technical notes:
Out of scope:
Dependencies:
Estimate (SP):
```

---

# Sprint 0: Foundation

**Goal:** a reproducible environment and automated quality gates before any feature code.

**BKL-1 · Task · 3 SP · Highest: Project skeleton and Docker environment** (E1)

- Create the Symfony 7.4 project, a `docker-compose.yml` (php-fpm, nginx, postgres, mailpit) and a Makefile (`make up`, `make test`).
- AC: a new developer runs 3 commands and sees the Symfony welcome page. `.env` contains no secrets; `.env.local` is ignored.
- Notes: pin PHP and Postgres versions; document setup in README.

**BKL-2 · Task · 3 SP · Highest: CI pipeline (GitHub Actions)** (E1)

- AC: on every PR the pipeline runs PHPUnit, PHPStan, PHP-CS-Fixer (dry run) and `composer audit`. A failing step blocks merge. Composer cache is used.
- Notes: start with one trivial test so the pipeline is green.

**BKL-3 · Task · 2 SP · High: Coding standards and contribution guide** (E1)

- AC: `CONTRIBUTING.md` (branch, commit, PR rules), PR template with a checklist (tests, security, migration), Definition of Done copied in, `.editorconfig` added.

**BKL-4 · Spike · 3 SP · High: Domain model and architecture decision** (E1)

- Time-box: 1 day. Produce an ERD (users, providers, services, working hours, bookings), the module layout (`Identity`, `Catalog`, `Booking`, `Notification`, `Shared`) and ADR-001 explaining “modular monolith”.
- AC: ERD and ADR committed in `/docs`; two alternatives considered and rejected with reasons.

**BKL-5 · Task · 2 SP · Medium: Static analysis and architecture rules** (E1)

- AC: PHPStan level 6 passing now with a plan to reach 8; a rule (PHPat or Deptrac) prevents `Catalog` from depending on `Booking`.

**BKL-6 · Task · 3 SP · Medium: Logging, error pages and health endpoint** (E1)

- AC: `GET /health` returns 200 with DB status; custom 404/500 pages; Monolog writes JSON logs with a request ID in prod config.

**BKL-7 · Task · 2 SP · Medium: Base layout and design system** (E1)

- AC: a Twig base layout with navigation, flash messages and a form theme; consistent page structure for later tickets.

---

# Sprint 1: Identity and Access

**Goal:** people can create an account, verify it, log in safely and have the right permissions.

**BKL-8 · Story · 3 SP · Highest: Customer registration** (E2)

- *As a visitor I want to create an account so that I can book appointments.*
- AC: form with first name, last name, e-mail, password (min 12 chars); duplicate e-mail shows a clear error; password stored hashed; the user is created with `ROLE_CUSTOMER` and unverified status; invalid data is never saved.
- Notes: DTO or entity + Validator constraints; unique constraint in the database too.

**BKL-9 · Story · 3 SP · Highest: Login and logout with throttling** (E2)

- AC: valid credentials log in; invalid show a generic error (no account enumeration); 5 failed attempts in a minute are throttled; remember-me optional; logout works with CSRF protection.

**BKL-10 · Story · 5 SP · High: E-mail verification** (E2)

- AC: after registration a verification e-mail is queued through Messenger; the link is signed and expires after 24 h; unverified users cannot book; resending is possible but rate-limited.
- Notes: use `symfonycasts/verify-email-bundle`; view the mail in Mailpit.

**BKL-11 · Story · 3 SP · High: Forgot and reset password** (E2)

- AC: a reset request always shows the same message whether or not the e-mail exists; token valid for 1 hour and single-use; old sessions are invalidated after a reset.

**BKL-12 · Story · 5 SP · High: Roles and authorization (voters)** (E2)

- AC: roles `ROLE_CUSTOMER`, `ROLE_PROVIDER`, `ROLE_ADMIN` with hierarchy; `/admin` is admin-only; a `BookingVoter` skeleton exists; functional tests prove each role gets 200 or 403 on a route matrix.

**BKL-13 · Story · 3 SP · Medium: Profile management** (E2)

- AC: a user can edit name, phone and time zone, and change the password (requires the current password); changes are validated and tested.

**BKL-14 · Task · 2 SP · Medium: Create-admin console command and fixtures** (E2)

- AC: `app:user:create-admin` works non-interactively; Foundry fixtures create demo users for each role.

---

# Sprint 2: Providers and Catalogue

**Goal:** providers publish what they offer and when they work; customers can browse.

**BKL-15 · Story · 5 SP · Highest: Provider profile and onboarding** (E3)

- *As a provider I want a public profile so that customers can find me.*
- AC: a user can apply as a provider (business name, description, city, photo); status starts as `pending`; only `approved` providers appear publicly; slug is unique and URL-safe.

**BKL-16 · Story · 5 SP · Highest: Manage services** (E3)

- AC: CRUD for services (name, description, duration in minutes with a 5-min step, price in minor units, active flag); a provider can edit only their own services (voter); deleting a service that has bookings is blocked with a clear message.

**BKL-17 · Story · 8 SP · Highest: Working hours and days off** (E3)

- AC: weekly schedule with multiple intervals per day (for example 09:00 to 12:00 and 14:00 to 18:00); exceptions for specific dates (day off, special hours); overlapping intervals are rejected; all times are stored with the provider’s time zone.
- Notes: model this carefully, since the availability engine in Sprint 3 depends on it. Add unit tests for validation.

**BKL-18 · Story · 5 SP · High: Public provider listing with search and filters** (E3)

- AC: list approved providers; filter by city and service category; text search by name; pagination of 12 per page; a query-count assertion test proves there is no N+1.

**BKL-19 · Story · 2 SP · Medium: Provider detail page** (E3)

- AC: shows profile, active services with prices and durations, and a “Book” call to action; returns 404 for pending or suspended providers.

**BKL-20 · Story · 3 SP · Medium: Admin moderation of providers** (E3)

- AC: admin list filtered by status; approve, reject (with reason) and suspend actions; each action is stored in an audit trail (who, when, what); the provider gets an e-mail on decision.

---

# Sprint 3: Booking Engine

**Goal:** a customer books a free slot, and two people can never get the same slot.

**BKL-21 · Story · 8 SP · Highest: Availability engine (slot generation)** (E4)

- *As a customer I want to see only free slots so that I never pick a taken time.*
- AC: given a provider, a service and a date range, return free start times from working hours, minus exceptions, minus existing active bookings, respecting service duration and a buffer; results are in the customer’s time zone; at least 15 unit tests including DST changes, back-to-back bookings and past times.
- Notes: pure domain service with no database access (receive data, return slots). This is the most testable and most valuable ticket of the project.

**BKL-22 · Story · 5 SP · Highest: Slot picker UI** (E4)

- AC: choose a service, then a date, then a slot; unavailable days are disabled; loading and empty states are handled; works on mobile.

**BKL-23 · Story · 8 SP · Highest: Create a booking (no double-booking)** (E4)

- AC: booking is created in a transaction after re-checking availability; two simultaneous requests for the same slot result in exactly one success and one clear conflict message; enforced by a database constraint (for example a PostgreSQL exclusion constraint) as well as application code; an integration test simulates the race.
- Notes: write the ADR for the chosen concurrency strategy.

**BKL-24 · Story · 5 SP · High: Booking lifecycle (Workflow)** (E4)

- AC: states `requested → confirmed → completed`, plus `declined`, `cancelled`, `no_show`; invalid transitions are impossible and tested; every transition is recorded with actor and time.

**BKL-25 · Story · 3 SP · High: Provider confirms or declines** (E4)

- AC: the provider sees pending requests; confirm or decline with an optional reason; only the owning provider can act (voter); a slot is released on decline.

**BKL-26 · Story · 3 SP · Medium: Customer cancels with policy** (E4)

- AC: free cancellation until 24 h before; after that the action is refused with an explanation; the cancellation window is a configurable parameter, not a magic number.

**BKL-27 · Story · 3 SP · Medium: My bookings page** (E4)

- AC: upcoming and past tabs, status badges, pagination, and each user sees only their own bookings.

---

# Sprint 4: Notifications and Async

**Goal:** the platform communicates by itself, and nothing slow runs inside a web request.

**BKL-28 · Story · 5 SP · Highest: Booking e-mails via Messenger** (E5)

- AC: e-mails on request, confirmation, decline and cancellation to the right parties; sending is asynchronous with retries and a failure transport; handlers are idempotent; HTML and text versions.

**BKL-29 · Story · 5 SP · High: 24-hour reminders (Scheduler)** (E5)

- AC: a recurring task finds bookings starting in 24 h (+/- 5 min), sends one reminder each and never twice, even if the task runs twice; covered by a test using a mocked clock.

**BKL-30 · Story · 5 SP · Medium: In-app notifications** (E5)

- AC: a bell with an unread counter; list, mark as read, mark all as read; notifications are created from domain events.

**BKL-31 · Story · 3 SP · Medium: Calendar export (.ics)** (E5)

- AC: download an `.ics` file for a booking; correct time zone and UID; the same link works in Google and Apple Calendar.

**BKL-32 · Story · 3 SP · Medium: Audit log** (E5)

- AC: sensitive actions (provider approval, cancellation, role changes) are stored with actor, IP and before/after data; an admin screen with filters.

**BKL-33 · Bug · 3 SP · High: Wrong slot time for users in another time zone** (E4)

- *Realistic bug for practice.* Reproduce: a customer in Tunis books a provider in Paris; the confirmation shows the wrong hour.
- AC: write a failing test first; fix the root cause (store UTC, convert at the edges); add regression tests for two DST dates; write a short post-mortem in the PR.

---

# Sprint 5: API and Integrations

**Goal:** a secure, documented API that other apps can use safely.

**BKL-34 · Story · 5 SP · Highest: Read-only API v1** (E6)

- AC: `GET /api/v1/providers`, `/providers/{slug}`, `/providers/{slug}/availability?service=&from=&to=`; pagination and filtering through whitelisted parameters; response DTOs (entities never serialized directly); RFC 7807 error format.

**BKL-35 · Story · 5 SP · Highest: API authentication** (E6)

- AC: obtain a token with credentials (JWT with refresh, or access tokens); stateless firewall; expired and invalid tokens return 401; revoking a token works.

**BKL-36 · Story · 5 SP · High: Create and cancel bookings via API** (E6)

- AC: `POST /api/v1/bookings` validates the payload with `#[MapRequestPayload]`; returns 201 with a `Location` header; 409 when the slot is taken; 403 for another user’s booking; tests for every status code.

**BKL-37 · Story · 5 SP · High: Idempotency keys** (E6)

- AC: repeating `POST /bookings` with the same `Idempotency-Key` returns the original result without creating a second booking; keys expire after 24 h; concurrent duplicates are handled.

**BKL-38 · Story · 3 SP · Medium: Rate limiting** (E6)

- AC: limits per user and per IP on login and API routes; `429` with a `Retry-After` header; limits are configurable.

**BKL-39 · Task · 3 SP · Medium: OpenAPI documentation** (E6)

- AC: an OpenAPI 3 file generated or hand-maintained, served at `/api/docs`; examples match real responses; a contract test fails if they diverge.

---

# Sprint 6: Quality and Release

**Goal:** make it fast, secure, observable and shippable.

**BKL-40 · Task · 5 SP · Highest: Performance pass** (E7)

- AC: identify the 3 slowest pages with the profiler; fix N+1 queries; add the missing indexes (show `EXPLAIN` before and after); cache the provider listing with tag-based invalidation; record before/after numbers in the PR.

**BKL-41 · Task · 5 SP · Highest: Security review** (E7)

- AC: walk through the OWASP Top 10 checklist and write the results to `docs/security.md`; security headers and CSP set; IDOR tests for bookings, services and notifications; `composer audit` is clean; no sensitive data in logs.

**BKL-42 · Story · 5 SP · High: Admin dashboard** (E7)

- AC: bookings per day (last 30 days), top providers, cancellation rate, new users; aggregated with SQL, not by loading entities; loads in under 500 ms on the demo dataset of 50k bookings.

**BKL-43 · Story · 3 SP · Medium: Reviews and ratings** (E7)

- AC: only customers with a `completed` booking can review it once; rating 1 to 5 with a comment; the provider’s average rating is updated; reviews are moderated by an admin.

**BKL-44 · Task · 3 SP · High: Production Docker image and deployment pipeline** (E1)

- AC: multi-stage image with OPcache and optimized autoloader; CD workflow deploys to staging after a green main branch; migrations run as a separate, controlled step; a rollback procedure is documented.

**BKL-45 · Task · 3 SP · Medium: End-to-end test of the critical journey** (E7)

- AC: register → verify → find a provider → book → provider confirms → customer receives the e-mail, automated in CI.

**BKL-46 · Task · 3 SP · Medium: GDPR: export and delete my data** (E2)

- AC: a user can download their data as JSON; account deletion anonymizes personal data while keeping the aggregate booking history; actions are logged.

**BKL-47 · Task · 2 SP · Low: Release notes and final documentation** (E7)

- AC: `CHANGELOG.md` (version 1.0.0), updated README, architecture diagram, ADR index, and a demo script for the final sprint review.

---

# Product backlog (not yet scheduled)

Practice backlog refinement by estimating and prioritizing these yourself.

- **BKL-48:** Waiting list when a slot is full.
- **BKL-49:** Recurring bookings (weekly).
- **BKL-50:** Deposit payment via Stripe (reuse the gateway pattern from the shop project).
- **BKL-51:** Google Calendar two-way sync.
- **BKL-52:** Multi-language (FR, EN, AR) with right-to-left support.
- **BKL-53:** Provider team members and shared calendars.
- **BKL-54:** Full-text search with Meilisearch.

# Mid-sprint events to simulate (realism training)

Use these to practice handling the unexpected, as in a real job.

- **Sprint 2, day 6:** the product owner asks to add a *category* to services. Practice saying: “Yes, here is the impact on the sprint. What do we remove?”
- **Sprint 3, day 4:** a teammate’s review comment says your availability service is too large. Practice refactoring without breaking tests.
- **Sprint 4, day 3:** a production bug arrives (BKL-33). Practice triage: reproduce, test first, fix, post-mortem.
- **Sprint 5, day 7:** a dependency has a security advisory. Practice upgrading safely and documenting it.

# Success criteria for you

By the end you should be able to: estimate tickets realistically, write tests before code, explain every line you commit, review a diff critically, work with CI, handle a production bug calmly, and present a demo.

**How to use Claude and Copilot in this plan:** Claude as product owner (challenge tickets), architect (design and ADRs), mentor (explain and review). Copilot for typing code you already understand. You are always the engineer who decides and commits.
