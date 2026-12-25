# Daily Standup Log

Write a short entry each working day (5 minutes). This builds the habit used on real engineering teams.

Template:
- **Yesterday:** what I finished or learned
- **Today:** what I plan to work on next
- **Blockers:** anything slowing me down or questions to ask

---

## 2026-12-25 (Sprint 0 — Day 1)

- **Yesterday:** First day on Bookly! Read the Sprint Plan and engineering skill guide.
- **Today:** Started the four Docker services, verified the home and health pages, and ran the local quality checks. Fixed the duplicate database service and made the PHPUnit target select the test environment.
- **Blockers:** GitHub remote/CI and Jira ticket updates still need account access.

## Sprint 0 Retrospective

- **Went well:** The app and database ran locally, the health endpoint returned database status, and the local quality checks passed.
- **Went badly:** Docker initially hit a transient Alpine DNS failure; local port 5432 was already occupied; PHPUnit initially inherited `APP_ENV=dev`.
- **One thing to change for Sprint 1:** Run the documented setup and quality checks early, and verify environment and port settings before starting feature work.
