# Stage 5 — Privacy / governance, tranche 1 (prepared 2026-12-24, NOT applied to live, NOT committed)

Prerequisite: backup. Run on a COPY first, click-test, then live.
Order:

1. `2026-12-24-stage5a-sensitive-audit.sql` — READ ONLY, **counts only**
   (never selects a card number/password/value, safe to paste in chat):
   stored card numbers, legacy access-log passwords, MD5 vs modern
   `care_users` password formats, religion/ethnic/nat-id/sss/insurance/
   tax filled counts, access-log rows >365 days.
2. `2026-12-24-stage5b-card-purge-token-columns.sql` — **irreversible
   purge**: zeroes `care_billing_payment.payment_creditcard_no` and
   `care_billing_archive.creditcard_no`, blanks legacy
   `care_accesslog.password` values. Adds token columns
   (`payment_card_last4/token/brand`, archive `card_last4/card_token`)
   and additive `care_sensitive_access_log` read-audit table.
   Old columns kept (zeroed) so current code keeps running.
3. Code changes below, deployed and click-tested.
4. `2026-12-24-stage5c-drop-card-password-columns.sql` — **GATED**:
   drops the three legacy columns. Only after step 3; before that it
   breaks payment posting and login logging.
5. `2026-12-24-stage5-rollback.sql` — re-adds empty legacy columns if
   5c ran. Purged values are **not** restored (by design; only a
   pre-Stage-5 backup has them, and restoring them re-creates the
   liability). Token/audit additions left in place (commented drops).

## Why purge, not tokenise the stored values
`payment_creditcard_no` is INT (a real 13–19 digit PAN overflows/clamps)
and archive `creditcard_no` is VARCHAR(10) (truncated). Stored values
are mangled plaintext: unusable for refunds, still PCI DSS liability.
`last4` is deliberately **not** backfilled — the last 4 digits of a
clamped/truncated number are not the card's last 4. Tokenisation is
forward-only: a payment processor returns token + last4 + brand, the
app stores those three, never the PAN. Do not widen the card columns.

## Code changes needed (before 5c; none done in this tranche)
- `gui/smarty_template/templates/default/ecombill/bill_payment_header_payment.tpl`
  — replace full card-number input (`cdno`) with last-4-only field
  (or processor token field); never accept a full PAN.
- `gui/.../ecombill/bill_payment_header_payment_creditcard.tpl`,
  `modules/ecombill/confirmpayment.php` — carry/display last4 only,
  masked (`•••• 1234`), no hidden full number.
- `modules/ecombill/patient_payment.php` — JS validation: 4 digits,
  not `isNaN(cdno)` on a full number.
- `modules/ecombill/postpayment.php` — pass last4/token, drop `$cdno`.
- `include/care_api_classes/class_ecombill.php::createPaymentItem()` —
  write `payment_card_last4/token/brand` instead of
  `payment_creditcard_no`. (`postfinalbill.php` passes '0' — update call.)
- `modules/ecombill/showpayment.php` — display masked last4 + amount.
- `include/core/access_log.php` — remove PASSWORD from INSERT (and the
  unused `$password` parameter); callers already pass ''.
  `modules/system_admin/access.php` already never selects it.
- Extract allowlist: remove `cdno` if listed, add new field names.
- Read-audit hooks (optional, policy-led): log reads of sensitive
  modules (ARV/HIV first) into `care_sensitive_access_log` —
  userid/module/pid/encounter only, no clinical values.
- Installer `mysqli_dump.sql`: fresh installs should not recreate the
  dropped columns (separate change, with the code change).

## Deliberately NOT in tranche 1 (policy decisions for Elpidio)
- Religion/ethnicity/tax/nat-id/sss fields: collect-less review —
  audit counts first, then decide per field (hide vs drop). No data
  deleted here.
- Retention/erasure: access-log >365d count is reported; deleting is a
  policy choice, not scripted. Same for history text/sessions.
- Column-level encryption of clinical fields: not justified while v4
  tablespace encryption + access control cover at-rest; revisit if a
  field must be hidden from DB admins.
- Duplicate-patient merge tooling, DB TLS/non-root app user: separate
  work (TLS only if DB ever leaves localhost/VPN).
- Cheque numbers kept (not card data); int type loses leading zeros —
  widen to VARCHAR in a later type pass if cheque use is real.
- TZ tables: separate pass, as with Stages 3–4.

## VM test 2026-12-24 (MariaDB 10.11, fresh installer import 147 tables,
seeded fake card/accesslog/user/person rows)
- 5a exit 0: counts correct (card 1/1, accesslog pw 1, MD5 1, modern 1,
  religion/ethnic/nat/sss 1 each, >365d 1); empty tables report 0.
- 5b exit 0, re-run exit 0 (idempotent): card values 0/'0', cheque
  numbers untouched, accesslog passwords blank, token columns present
  and NULL, `care_sensitive_access_log` created.
- 5c exit 0, re-run exit 0: all 3 legacy columns gone (count 0).
- Rollback exit 0, re-run exit 0: 3 columns re-added empty (values 0).
- NOT tested: live iMac data, MySQL 8 itself, TZ tables, app
  click-test (code changes above not yet made — 5c must wait for them).

## Code changes DONE 2026-12-24 (uncommitted, VM-tested; 5c now unblocked)
- eComBill form: `cdno` full-number input replaced by `card_last4`
  (maxlength 4, numeric); brand radios now submit
  Mastercard/Visa/American Express (`R1`). Label shows "(last 4)".
- `confirmpayment.php` / `postpayment.php` / `class_ecombill::
  createPaymentItem()`: only an exact 4-digit last4 survives at every
  layer — a full card number submitted anyway is discarded (NULL),
  never truncated or stored. Brand whitelist; optional processor
  token parameter (server-side only, not a browser field).
  `createPaymentItem()` writes `payment_card_last4/brand/token`;
  `postfinalbill.php` passes null. Requires 5b columns (or fresh
  installer) — deploy code only after 5b.
- `showpayment.php`: masked display `Visa •••• 1234` + amount.
- `access_log.php`: PASSWORD column no longer referenced in INSERT
  (`$password` parameter kept, ignored, for positional callers).
- Extract allowlist: `cdno` removed, `card_last4`/`card_brand` added.
- Installer dump: legacy card/password columns removed, token
  columns added (fresh installs match post-5c schema; 5b purge
  UPDATEs assume pre-5c schema and are not needed on fresh installs).
- VM test (MariaDB 10.11): fresh installer import 147 tables, 5c
  idempotent-skip; simulated legacy columns + seeded card/password,
  5b purged, 5c dropped (0 legacy columns left); PHP harness —
  valid last4/brand stored, full PAN discarded to NULL, bogus brand
  nulled, null (final-bill) insert ok, AccessLog writeline inserts
  with no password column. php -l clean on all touched PHP.
- Still NOT done: read-audit hooks (optional/policy), iMac
  click-test, commit. Order on iMac: install code package, click-test
  billing + login, then run 5c SQL, re-test.
