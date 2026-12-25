## Summary

- **Ticket:** `BKL-`
- **What & Why:** <!-- Briefly explain the change and the problem it solves -->

## How to Test

1. <!-- Steps for a reviewer to verify the change -->
2. <!-- Manual check or automated command run -->

## Risks & Migration / Rollback Notes

- **Database migration:** <!-- None / Reversible? Describe impact -->
- **Rollback:** <!-- Safe to revert? Any config or env changes? -->

## Checklist

- [ ] Acceptance criteria are met and demonstrated.
- [ ] Tests cover happy path, validation errors, permissions, and key edge cases.
- [ ] `php-cs-fixer` (dry run), `phpstan`, `deptrac`, `phpunit`, and `composer audit` pass.
- [ ] No secrets, debug dumps (`dump`/`var_dump`), or dead code committed.
- [ ] All user input is validated; object-level authorization (Voters) is enforced where relevant.
- [ ] Queries are bounded/indexed and free of N+1 issues; multi-step writes use transactions.
- [ ] Migration (if any) has been generated, read carefully, and tested.
- [ ] Documentation / `README.md` / ADRs updated if behaviour or setup changed.
- [ ] PR is focused and reasonably small (under ~400 lines).
