# Stage 3 — Types (prepared 2026-12-24, NOT applied to live, NOT committed)

Order, each on a copy first, backup before each, click-test between:
1. `2026-12-24-stage3a-money-decimal.sql` — 24 money FLOAT/DOUBLE columns
   -> DECIMAL(14,2) (archive bill_amt DECIMAL(16,4)), cafe price
   varchar -> DECIMAL(10,2). Record the commented SUM checks before/after.
   Measurement floats (weight, length, blood_loss, hours) deliberately
   untouched. TZ/eComBill tables not in installer schema: separate pass.
2. `2026-12-24-stage3b-zero-dates-null.sql` — 195 date/datetime/timestamp
   columns: default zero-date -> NULL, existing zero values -> NULL.
   Code that compares against '0000-00-00' must be checked per module
   (bed-list NULL fix 2026-12-23 is the pattern). Rollback = backup restore.
3. `2026-12-24-stage3c-utf8mb4.sql` — GATED. Convert 147 installer tables
   to utf8mb4. Only together with switching the app connection charset
   (Database.php latin1 -> utf8mb4) in the same release; converting tables
   alone re-creates the collation-mix errors seen on MySQL 8. Watch
   care_target_test row size and long varchar indexes.
Rollback: `2026-12-24-stage3-rollback.sql` (money/charset only).

Not in Stage 3: card-number columns (care_billing_archive.creditcard_no,
care_billing_payment.payment_creditcard_no) — purge/tokenise needs
Elpidio's decision; int display widths (MySQL 8.4, Stage 4);
CHECK constraints (enforced only MySQL 8.0.16+, Stage 4).

VM test 2026-12-24 (MariaDB 10.11, fresh installer import, 147 tables):
3a exit 0, re-run exit 0, 0 float/double money columns left, seed
123.456 -> 123.46. 3b exit 0, no zero-date defaults left (2 false
positives: decimal 0.0000, year 0000). 3c first failed ERROR 1118 on
care_target_test; fixed with 79 varchar(255)->TEXT pre-step, then
exit 0, all 147 tables utf8mb4_general_ci, 0 non-utf8mb4 columns.
Strict-mode insert with Arabic name stored correctly, date_birth NULL.
Rollback script exit 0 (bill_amount back to float(10,2)).
NOT tested: live iMac data, TZ tables, app click-test, MySQL 8 itself.
