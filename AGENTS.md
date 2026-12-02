# Totara Go1 v2 content marketplace development guide

## Purpose and layout

This plugin connects the Go1 API v3 content library to Totara 20. It provides
catalog curation and search, course and SCORM sync, completion webhooks, and
administrative workflows. Read [README.md](README.md) for setup and feature
context and [REVIEW.md](REVIEW.md) before reviewing or changing behavior.

Main implementation paths:

- `payload.php` and `classes/webhook.php`: signed completion webhook endpoint
  and processing.
- `classes/api.php`, `classes/rest_client.php`, and `classes/oauth*.php`: Go1
  API and OAuth clients.
- `classes/search.php` and `classes/sync_action/`: catalog search and scheduled
  content synchronization.
- `classes/helper.php`: course/SCORM creation, completion defaults, and retired
  content handling.
- `db/`, `classes/migration.php`, and `classes/task/migrate_task.php`: schema,
  scheduled tasks, and plugin data migration.
- `tests/`: PHPUnit tests, with mock API and HTTP fixtures in
  `tests/fixtures/` and `tests/behat/fixtures/`.

## Runtime and local checks

- Supported platform: Totara 20, as stated in `README.md`. This plugin does not
  pin a PHP version or provide its own dependency manifest.
- Setup: install the plugin in the Totara 20 plugin path documented in
  `README.md`. The documented upgrade command changes a Totara installation;
  do not use it as an agent verification command.
- Build and lint commands: none are declared in this repository.
- Tests: PHPUnit test classes are present under `tests/`, but this plugin does
  not include a PHPUnit configuration, bootstrap, or runnable command. Use only
  the command documented by the hosting Totara 20 checkout. Do not guess a
  command or install project dependencies to make one available.
- The repository's tests use Totara's test framework and local mock APIs or
  fixtures. Do not replace these with calls to Go1 or production services.

When a check is unavailable, state the missing host prerequisite and keep its
result unverified. Preserve the complete failure output, trace it to the owning
source and focused test, make a bounded correction, and rerun the narrowest
safe check supported by the host checkout.

## Change boundaries and recovery

The default authority permits bounded workspace edits and declared local
checks. It does not permit reading secrets, production calls, migrations,
pushes, merges, or deploys. This repository includes data migration code; its
presence does not authorize running it. Keep webhook signature verification
before payload processing (`classes/webhook.php`, `tests/webhook_test.php`) and
preserve rollback behavior when course or SCORM creation fails
(`classes/helper.php`, `tests/helper_sync_test.php`).

For readiness work, read `EVAL.md` and load only the relevant cases in
`.agents/readiness/cases/`. The profile and context data are advisory evidence,
not review policy, passing checks, or authority.
