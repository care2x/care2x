-- Care2X Stage 1 audit, counts-only version (2026-12-22)
-- READ-ONLY: SELECT only. Run against the restored copy first
-- (care2x_restore_test), not live. No patient names, DOBs, or file
-- numbers in the output -- counts and table names only, safe to paste.
-- Supersedes the duplicate-detail queries in audit-2026-12-22.sql
-- for chat reporting; detail queries stay available locally if needed.

SELECT 'engine' AS check_name, ENGINE AS detail, COUNT(*) AS n
  FROM information_schema.TABLES
 WHERE TABLE_SCHEMA = DATABASE() AND TABLE_TYPE = 'BASE TABLE'
 GROUP BY ENGINE;

SELECT 'pk_less_table' AS check_name, t.TABLE_NAME AS detail, 1 AS n
  FROM information_schema.TABLES t
 WHERE t.TABLE_SCHEMA = DATABASE() AND t.TABLE_TYPE = 'BASE TABLE'
   AND NOT EXISTS (SELECT 1 FROM information_schema.TABLE_CONSTRAINTS c
    WHERE c.TABLE_SCHEMA = t.TABLE_SCHEMA AND c.TABLE_NAME = t.TABLE_NAME
      AND c.CONSTRAINT_TYPE = 'PRIMARY KEY');

SELECT 'encounter_orphan_pid' AS check_name, '' AS detail, COUNT(*) AS n
  FROM care_encounter e LEFT JOIN care_person p ON p.pid = e.pid
 WHERE e.pid <> 0 AND p.pid IS NULL
UNION ALL
SELECT 'encounter_sentinel_pid0', '', COUNT(*) FROM care_encounter WHERE pid = 0
UNION ALL
SELECT 'person_insurance_orphan', '', COUNT(*)
  FROM care_person_insurance i LEFT JOIN care_person p ON p.pid = i.pid
 WHERE i.pid <> 0 AND p.pid IS NULL
UNION ALL
SELECT 'orphans_care_encounter_notes', '', COUNT(*)
  FROM care_encounter_notes c LEFT JOIN care_encounter e
    ON e.encounter_nr = c.encounter_nr
 WHERE c.encounter_nr <> 0 AND e.encounter_nr IS NULL
UNION ALL
SELECT 'orphans_care_encounter_prescription', '', COUNT(*)
  FROM care_encounter_prescription c LEFT JOIN care_encounter e
    ON e.encounter_nr = c.encounter_nr
 WHERE c.encounter_nr <> 0 AND e.encounter_nr IS NULL
UNION ALL
SELECT 'orphans_care_encounter_diagnosis', '', COUNT(*)
  FROM care_encounter_diagnosis c LEFT JOIN care_encounter e
    ON e.encounter_nr = c.encounter_nr
 WHERE c.encounter_nr <> 0 AND e.encounter_nr IS NULL
UNION ALL
SELECT 'orphans_care_billing_bill_item', '', COUNT(*)
  FROM care_billing_bill_item c LEFT JOIN care_encounter e
    ON e.encounter_nr = c.bill_item_encounter_nr
 WHERE c.bill_item_encounter_nr <> 0 AND e.encounter_nr IS NULL
UNION ALL
SELECT 'dup_hospital_file_nr_groups', '', COUNT(*) FROM (
  SELECT hospital_file_nr FROM care_person
   WHERE hospital_file_nr IS NOT NULL AND hospital_file_nr <> ''
   GROUP BY hospital_file_nr HAVING COUNT(*) > 1) d
UNION ALL
SELECT 'dup_name_dob_groups', '', COUNT(*) FROM (
  SELECT name_last, name_first, date_birth FROM care_person
   WHERE date_birth <> '0000-00-00'
   GROUP BY name_last, name_first, date_birth HAVING COUNT(*) > 1) d
UNION ALL
SELECT 'person_zero_birth', '', COUNT(*) FROM care_person
 WHERE date_birth = '0000-00-00'
UNION ALL
SELECT 'encounter_zero_date', '', COUNT(*) FROM care_encounter
 WHERE encounter_date = '0000-00-00 00:00:00'
UNION ALL
SELECT 'discharged_no_date', '', COUNT(*) FROM care_encounter
 WHERE is_discharged = 1
   AND (discharge_date IS NULL OR discharge_date = '0000-00-00')
UNION ALL
SELECT 'stage2_pk_dup_care_cafe_menu', '', COUNT(*) FROM (
  SELECT item FROM care_cafe_menu GROUP BY item HAVING COUNT(*) > 1) d
UNION ALL
SELECT 'stage2_pk_dup_care_cafe_prices', '', COUNT(*) FROM (
  SELECT item FROM care_cafe_prices GROUP BY item HAVING COUNT(*) > 1) d
UNION ALL
SELECT 'stage2_pk_dup_care_currency', '', COUNT(*) FROM (
  SELECT item_no FROM care_currency GROUP BY item_no HAVING COUNT(*) > 1) d
UNION ALL
SELECT 'stage2_pk_dup_care_pharma_ordercatalog', '', COUNT(*) FROM (
  SELECT item_no FROM care_pharma_ordercatalog
   GROUP BY item_no HAVING COUNT(*) > 1) d
UNION ALL
SELECT 'stage2_pk_dup_care_menu_sub_s_nr', '', COUNT(*) FROM (
  SELECT s_nr FROM care_menu_sub GROUP BY s_nr HAVING COUNT(*) > 1) d;
