# Care2X security grep gate

Re-baselined 2026-12-25 after extract allowlist enforce, session timeout,
JS eval sweep, DRG modal rework, and Smarty Composer migration were
confirmed on the iMac. The previous baseline was Stage 0, 2026-12-16
(pre-Stage-1 tree). Never re-baseline just to make a red gate green;
record the reason here when the baseline changes deliberately.

## Scope

First-party code only: `*.php` (incl. `*.inc.php`) and `*.tpl` under the
repo root, excluding `vendor/`, `classes/` (bundled third-party libraries),
`language/`, `cache/` (incl. compiled templates), `uploads/`, `docs/`,
`help/`, `.git/`. `installer/` is first-party and counted.
Files scanned: 1150 (Stage 0 scope, which included
`classes/`, scanned 1705; dead-file quarantine and the
scope change account for the difference). Comment lines count (grep
parity), so a commented-out site still counts.

## Usage

```
python3 docs/security/grep_gate.py            # fails on any increase
python3 docs/security/count_patterns.py --out docs/security   # re-baseline
```

The gate fails (exit 1) if any category total increases OR a new file
enters a category, even if the total went down.

## Old vs new totals

Stage 0 totals included `classes/`; new totals exclude it, so part of
each drop is scope, part is the hardening work. Four categories are new
in this baseline (php_eval, md5_calls, move_uploaded_file,
javascript_href).

| category | 2026-12-16 | 2026-12-25 | delta |
|---|---:|---:|---:|
| addslashes | 104 | 26 | -78 |
| builder_calls | 145 | 133 | -12 |
| concatenated_sql | 716 | 420 | -296 |
| echo_var | 10973 | 9961 | -1012 |
| execute_no_params | 959 | 506 | -453 |
| execute_total | 977 | 933 | -44 |
| extract_calls | 55 | 50 | -5 |
| forms_total | 424 | 389 | -35 |
| get_action_handlers | 240 | 218 | -22 |
| get_action_links | 36 | 37 | +1 |
| header_location_var | 307 | 276 | -31 |
| htmlspecialchars | 239 | 114 | -125 |
| interpolated_sql | 950 | 857 | -93 |
| javascript_href | not counted | 940 | — |
| makerand | 7 | 0 | -7 |
| md5_calls | not counted | 1 | — |
| move_uploaded_file | not counted | 4 | — |
| php_eval | not counted | 3 | — |
| post_forms | 242 | 240 | -2 |
| selectlimit_no_params | 59 | 22 | -37 |
| superglobal_echo | 60 | 50 | -10 |
| unserialize_no_allowed_classes | 42 | 5 | -37 |
| unserialize_total | 43 | 6 | -37 |
| weak_rand | 42 | 2 | -40 |
| where_assignments | 30 | 7 | -23 |

## Residuals, honestly

- `php_eval` 3: all comment mentions (inc_escape.php,
  fotolab-pic-save.php); no live PHP eval.
- `md5_calls` 1: legacy password verification in inc_auth_hardening.php
  (transparent upgrade to password_hash on login).
- `unserialize_no_allowed_classes` 5: comment mentions; the one live
  legacy dual-read uses `allowed_classes=false`.
- `weak_rand` 2: installer/versions.php only.
- `extract_calls` 50: the central register-globals emulation and
  per-module extract sites behind the allowlist/denylist; enforce mode
  confirmed working 2026-12-25.
- `javascript_href` 940: static `javascript:` links/handlers; a strict
  CSP script-src would block them — separate future sweep.
- SQL/echo/form counts remain large: the gate is a ratchet against
  regression, not a claim that residuals are safe. Vendor and bundled
  `classes/` residuals (Smarty 3 fallback, jQuery 1.5, etc.) are out of
  scope here and tracked as library-upgrade work.
- `get_action_links` rose 36 → 37 since Stage 0 (new UI work); recorded
  in this deliberate re-baseline rather than hidden.

Patterns are defined in count_patterns.py (docstring is normative).
