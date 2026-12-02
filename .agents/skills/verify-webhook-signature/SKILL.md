---
name: verify-webhook-signature
description: Draft checks for Go1 webhook signature acceptance and rejection using existing Totara PHPUnit tests. This skill is not verified and has no reviewed L3 registration.
---

# Verify Go1 webhook signatures (draft)

Use this skill only when checking local changes to the Go1 webhook signature
contract. It is a draft based on existing tests. It is not an L3 registration
and has not been run or verified.

## Existing checks

The focused tests are in `tests/webhook_test.php`:

- `contentmarketplace_goonetwo_webhook_test::test_valid_signature_is_accepted`
- `contentmarketplace_goonetwo_webhook_test::test_wrong_secret_is_rejected`
- `contentmarketplace_goonetwo_webhook_test::test_tampered_body_is_rejected`
- `contentmarketplace_goonetwo_webhook_test::test_stale_timestamp_is_rejected`

These cover the valid signature path and rejection of an incorrect secret,
changed request body, and stale timestamp. The test methods use local values
and do not call Go1.

## Runtime and limits

Run these methods only through a PHPUnit command documented by the hosting
Totara 20 checkout. This plugin does not provide its own PHPUnit configuration,
bootstrap, dependency manifest, or standalone test command; do not guess the
invocation or install dependencies to create one.

These unit checks do not establish endpoint deployment behavior, exercise a
live Go1 webhook, or verify completion processing. Do not use production
credentials or live services. Before any L3 use, require a reviewed framework
registration for this exact service and approved tree, plus the framework's
clean-checkout and preinstalled-image prerequisites.
