# Totara Go1 v2 content marketplace review policy

## Overview

Review defects introduced or made newly relevant by the change. For each
finding, name the trigger, affected path, expected behavior, and impact. Cite
tracked evidence. Omit style preferences and unrelated issues.

Use [the active agent guide](AGENTS.md) for local development and check
prerequisites. The guide routes local reviews to this policy.

### Guidance index

- Read [README.md](README.md) for service purpose, supported Totara version,
  setup context, and implementation map.
- Read [EVAL.md](EVAL.md) when changing the readiness profile.
- The active root guide is [AGENTS.md](AGENTS.md). No nested `AGENTS.md`,
  `.dx/REVIEW.md`, `.security/REVIEW.md`, `.dx/CONTEXT.md`,
  `.security/CONTEXT.md`, or root `CONTEXT.md` is present.
- Read [.agents/readiness/profile.yaml](.agents/readiness/profile.yaml) and
  the relevant files in `.agents/readiness/cases/` selectively when reviewing
  harness changes. The profile and cases are advisory evidence, not review
  policy, passing checks, or authority.
- The draft skill
  [.agents/skills/verify-webhook-signature/SKILL.md](.agents/skills/verify-webhook-signature/SKILL.md)
  describes existing signature tests; load it only for relevant changes. It
  has no reviewed L3 registration and is not verified.
- This index does not configure reviewer integrations or make linked files
  preload. For a pull request, use policy from the immutable base revision and
  inspect changed code at the head; proposed policy changes do not review
  themselves. If base content is unavailable, report that limitation.

## Severity

| Tier | Impact | Review effect |
| --- | --- | --- |
| P0 | Critical disclosure, systemic security bypass, or destructive data loss. | Block until fixed. |
| P1 | A protected boundary, core behavior, or supported client contract breaks. | Block until fixed. |
| P2 | Bounded correctness, reliability, compatibility, or test-coverage gap. | Advisory. Explain the impact and next action. |
| P3 | Actionable, low-impact maintainability issue. | Informational. |

Severity describes impact, not certainty. For P1 findings, cite the blocking
rule ID and describe the required fix.

## Blocking rules

### P1

- **`webhook-signature-before-processing`:** Do not process a webhook event
  unless the bounded raw request body passes Go1 signature verification,
  including timestamp validation. Otherwise an unauthenticated or replayed
  request could affect completion records. Keep validation before payload
  handling in [classes/webhook.php](classes/webhook.php) and preserve the
  rejection checks in [tests/webhook_test.php](tests/webhook_test.php).
- **`course-sync-transaction-rollback`:** A failed course or SCORM creation
  must not leave partial course, activity, or marketplace-link records. Keep
  the transaction and rollback behavior in [classes/helper.php](classes/helper.php)
  and its failure assertions in [tests/helper_sync_test.php](tests/helper_sync_test.php).
