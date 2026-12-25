# Stage 4 — Foreign keys / key alignment, tranche 1 (prepared 2026-12-24, NOT applied to live, NOT committed)

Prerequisite: Stage 2 (InnoDB) + Stage 3 applied. Backup first, run on a
COPY first, click-test between steps. Order:

1. `2026-12-24-stage4a-orphan-audit.sql` — READ ONLY. 82 relationships:
   orphans, sentinel (0/'') counts, non-numeric target_test keys, negative
   keys, discharge-before-admission. **Gate: orphans / non_numeric /
   negative / discharge counts must all be 0 before 4c.** Sentinel rows in
   mandatory child tables (e.g. a notes row with encounter_nr=0) also block
   that table's FK — clean by hand, never auto-delete clinical rows.
2. `2026-12-24-stage4b-key-alignment.sql` — widen child keys to parent
   exact type/sign (InnoDB FK rule): 40 encounter_nr children ->
   BIGINT UNSIGNED (incl. care_target_test varchar->bigint, yellow_paper
   signed->unsigned), pid children -> INT UNSIGNED, 24 dept_nr ->
   MEDIUMINT UNSIGNED, appointment.to_dept_nr, department parent/pharma
   dept, current_dept/ward type-align, prescription_notes -> INT,
   insurance firm ids -> VARCHAR(40). Sentinel->NULL only where "none" is
   a real state: appointment.encounter_nr (not yet admitted),
   encounter.insurance_firm_id, person_insurance.firm_id.
3. `2026-12-24-stage4c-foreign-keys.sql` — 47 FKs, RESTRICT/RESTRICT
   (no clinical cascades): 40 encounter children, 5 pid children
   (appointment, billing_bill_item, img_diagnostic, person_insurance,
   person_other_number), prescription_notes, ward->department.
   Plus CHECK discharge_date >= encounter_date.
   One ALTER per FK: if one fails on orphans, earlier FKs stay applied;
   fix data and re-run only the remaining lines.
4. `2026-12-24-stage4-rollback.sql` — drops the 47 FKs + CHECK.
   Key widening is harmless and not reverted; sentinel NULLs stay NULL.

Already existing FKs (installer): care_encounter.pid -> care_person,
prescription_sub -> prescription. Total after Stage 4: 49.

## Deliberately NOT in tranche 1 (sentinel 0 = none/all; FK would break code)
- dept_nr in catalogs/news/dutyplan/test tables (0 = all departments),
  encounter current_dept_nr/current_ward_nr (class_encounter writes 0 on
  reset — FK needs code change to NULL first), care_room ward/dept
  (15 seeded template rooms use 0/0), neonatal/phone/staff pid
  (0 = no person record), insurance firm ids (external/free values
  possible), care_users.dept_nr (TEXT multi-dept list).
- care_personell: MyISAM in installer + composite PK (nr,pid,job_type_nr)
  — nr alone is not unique, cannot be FK target until PK is fixed.
- care_encounter_obstetric.encounter_nr is its own AUTO_INCREMENT PK,
  not a child of care_encounter — excluded.
- TZ tables (12 MyISAM on iMac) not in installer schema — separate pass;
  MyISAM cannot hold FKs.
- MySQL 8 strict mode / ONLY_FULL_GROUP_BY / int display widths:
  still deferred (code audit, not a migration script).

## Risks / click-test after applying on copy
- Any workflow inserting a child row before its encounter/person exists,
  or with encounter_nr=0, will now fail loudly instead of silently
  orphaning. Test: registration, appointment schedule -> admit,
  admission, notes, prescription, lab request, ward assign/transfer,
  discharge, billing.
- Appointment encounter_nr is now NULL until admitted (was 0). Code search
  found no SQL `encounter_nr=0` checks; PHP loose `==0` still matches NULL.
- Deleting a person/encounter with children is now blocked (RESTRICT) —
  intended; merge/delete tooling must reassign children first.

## VM test 2026-12-24 (MariaDB 10.11, fresh installer import 147 tables,
Stage 2 InnoDB + Stage 3a/b/c applied first, seeded person/encounter/
appointment/notes/ward)
- 4a audit exit 0: orphans 0 everywhere; sentinel only where expected
  (appointment encounter 1, room dept/ward 15/15, current_ward 1,
  insurance_firm_id 1).
- 4b exit 0; appointment encounter_nr 0->NULL, insurance_firm_id '0'->NULL.
- 4c exit 0; FK count 49 (47 new + 2 pre-existing).
- Negative tests: orphan notes insert ERROR 1452; delete parent encounter
  ERROR 1451; discharge before admission CHECK ERROR 4025; valid child
  insert OK; current_ward/dept reset to 0 still OK (no FK, by design).
- Rollback exit 0 (back to 2 FKs); 4c re-apply exit 0; 4b re-run exit 0.
- NOT tested: live iMac data (orphan/sentinel counts there decide),
  MySQL 8 itself, TZ tables, app click-test.
- Side finding: Stage 2 indexes script now stops at line 21 on a fresh
  installer import (duplicate idx_encounter_nr on care_yellow_paper,
  added to installer 2026-12-23) — later indexes/PKs in that file do not
  apply on fresh installs. Pre-existing, not Stage 4 scope; fix separately.
