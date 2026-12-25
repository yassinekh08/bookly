# Contributing to Bookly

Welcome to the Bookly engineering team! This guide defines how we collaborate, branch, commit, review, and ship code.

## Workflow Columns

Every Jira ticket moves through these columns in order:

```
Backlog -> Ready -> In Progress -> In Review -> Testing -> Done
```

## Definition of Ready

A ticket may enter a sprint only if:

- It has a clear user story or task description.
- It has testable acceptance criteria (Given / When / Then where applicable).
- It has a story point estimate (Fibonacci: 1, 2, 3, 5, 8).
- It has no unanswered blocking questions.

## Definition of Done

A ticket is **Done** only if:

- All acceptance criteria are met and demonstrated.
- Unit / integration / functional tests are written and green in CI.
- PHPStan (level 6 now, level 8 target), Deptrac, and PHP-CS-Fixer pass.
- Code is reviewed and approved in a pull request (use the self-review checklist for solo practice).
- Migrations are reviewed and reversible where reasonable.
- No secrets in code, input is validated, authorization is checked.
- Documentation or `README.md` is updated when behaviour or setup changed.
- Jira ticket is updated with a short comment on what was done.

## Branch Naming

Always branch from an up-to-date `main`:

- Features: `feature/BKL-12-provider-profile`
- Bug fixes: `fix/BKL-30-timezone-bug`
- Chores / Docs / Infra: `chore/BKL-3-contributing-guide`

## Commit Messages

Keep commits small and focused. Use the ticket key and an imperative summary:

```
BKL-12: add provider entity
BKL-30: convert booking slot display to customer timezone
```

## Pull Requests

- One concern per PR; aim for **under ~400 changed lines**.
- Link the PR to its Jira ticket (`BKL-XX`).
- Fill out `.github/PULL_REQUEST_TEMPLATE.md` completely.
- Do not commit secrets, `.env.local`, `vendor/`, or generated artefacts.
- All CI checks (`PHPUnit`, `PHPStan`, `PHP-CS-Fixer`, `Deptrac`, `composer audit`) must pass before merging.

## Coding Standards

- PHP 8.3+ with `declare(strict_types=1);` in every PHP file.
- Strict parameter, return, and property types; avoid `mixed`.
- Follow PSR-1, PSR-4, PSR-12, and the ruleset in `.php-cs-fixer.dist.php`.
- Editor formatting is enforced via `.editorconfig` (UTF-8, LF line endings, 4 spaces for PHP/Twig, 2 spaces for YAML/JSON, tabs for `Makefile`).
- Keep controllers thin; put business rules in domain objects and application services.
- Respect module boundaries enforced by `deptrac.yaml`.

## Local Quality Gate Command

Run the same checks CI runs before opening a PR:

```bash
make qa
```
