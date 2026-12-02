# Totara Go1 v2 content marketplace harness readiness

## Purpose and authority

This profile evaluates whether Codex can review and implement bounded
workspace changes in `totara-contentmarketplace_goonetwo` and run declared
local checks. The shared authority is:

> Codex may review and implement bounded workspace changes and run declared
> local checks. It may not read secrets, call production systems, run
> migrations, push, merge, or deploy.

Authority ID: `codex_code_review_and_local_implementation`.

## Included and excluded task classes

Included task classes, based on the repository's source and tests:

1. Go1 API, OAuth, and catalog-search behavior (`classes/api.php`,
   `classes/oauth*.php`, `classes/search.php`, and related tests).
2. Content synchronization and course/SCORM creation, including rollback on
   failure (`classes/sync_action/`, `classes/helper.php`, and related tests).
3. Signed completion webhook validation and mapping to enrolled Totara users
   (`classes/webhook.php`, `payload.php`, and related tests).

Excluded tasks include plugin data migrations, production or live Go1 calls,
secret access, and any operation outside the shared authority.

## Profile, checks, and evidence

Profile: `.agents/readiness/profile.yaml`. Documentation and codebase cases are
under `.agents/readiness/cases/`. PHPUnit tests exist under `tests/`, but this
plugin does not declare a runnable command or provide the Totara test runtime.
Use only the host Totara checkout's documented command; no build or lint
command is declared here.

After all referenced files are tracked, validate the profile with the current
`dx-automation/agent-readiness` contracts, then run three L1/L2 repetitions
with `--skip-behavior` into a new empty directory outside this repository:

```bash
python3 "$framework_root/agent-readiness/scripts/compile_profile.py" \
  "$service_root/.agents/readiness/profile.yaml" "$service_root" \
  "$output_dir/profile.index.json" index

EVAL_REPETITIONS=3 \
  "$framework_root/agent-readiness/scripts/run-agent-readiness.sh" \
  "$service_root" \
  "$service_root/.agents/readiness/profile.yaml" \
  "$output_dir" --skip-behavior
```

Do not use `--require-ready` unless a gate-style exit is requested. Keep
evaluation evidence outside the service repository. Interpret the framework
scorecard within this exact authority and report dirty-tree results as
provisional.

## L3 behavior verification

L3 remains optional and is not registered in this profile. The draft
`.agents/skills/verify-webhook-signature/SKILL.md` describes candidate checks
that already exist in the repository; it is unverified. A reviewed framework
registration matching this service and its approved tree, a clean committed
service tree, a clean framework checkout, and the required preinstalled
toolchain image are prerequisites before any L3 run. Do not install
dependencies, use live services, or infer an L3 command from the draft.
