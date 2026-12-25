-- Care2X Stage 1 audit — READ-ONLY (SELECT only). Safe on live, copy first preferred.
-- Run in phpMyAdmin SQL tab or: mysql care2x < audit-2026-12-22.sql
-- Send the counts back; they decide Stage 2-4 scope.

-- Inventory: engines / charsets / PK-less tables
SELECT ENGINE, COUNT(*) AS tables_count FROM information_schema.TABLES
 WHERE TABLE_SCHEMA = DATABASE() GROUP BY ENGINE;
SELECT TABLE_NAME FROM information_schema.TABLES t
 WHERE TABLE_SCHEMA = DATABASE() AND TABLE_TYPE='BASE TABLE'
   AND NOT EXISTS (SELECT 1 FROM information_schema.TABLE_CONSTRAINTS c
    WHERE c.TABLE_SCHEMA=t.TABLE_SCHEMA AND c.TABLE_NAME=t.TABLE_NAME
      AND c.CONSTRAINT_TYPE='PRIMARY KEY');

-- Orphans: encounter without person (excluding sentinel pid=0)
SELECT COUNT(*) AS encounter_orphan_pid FROM care_encounter e
 LEFT JOIN care_person p ON p.pid = e.pid
 WHERE e.pid <> 0 AND p.pid IS NULL;
SELECT COUNT(*) AS encounter_sentinel_pid0 FROM care_encounter WHERE pid = 0;
SELECT COUNT(*) AS person_insurance_orphan FROM care_person_insurance i
 LEFT JOIN care_person p ON p.pid = i.pid
 WHERE i.pid <> 0 AND p.pid IS NULL;

-- Orphans: clinical children without encounter (representative set;
-- extend per table list in safety analysis before adding any FK)
SELECT 'care_encounter_notes' AS tbl, COUNT(*) AS orphans FROM care_encounter_notes c
 LEFT JOIN care_encounter e ON e.encounter_nr = c.encounter_nr
 WHERE c.encounter_nr <> 0 AND e.encounter_nr IS NULL
UNION ALL SELECT 'care_encounter_prescription', COUNT(*) FROM care_encounter_prescription c
 LEFT JOIN care_encounter e ON e.encounter_nr = c.encounter_nr
 WHERE c.encounter_nr <> 0 AND e.encounter_nr IS NULL
UNION ALL SELECT 'care_encounter_diagnosis', COUNT(*) FROM care_encounter_diagnosis c
 LEFT JOIN care_encounter e ON e.encounter_nr = c.encounter_nr
 WHERE c.encounter_nr <> 0 AND e.encounter_nr IS NULL
UNION ALL SELECT 'care_billing_bill_item', COUNT(*) FROM care_billing_bill_item c
 LEFT JOIN care_encounter e ON e.encounter_nr = c.bill_item_encounter_nr
 WHERE c.bill_item_encounter_nr <> 0 AND e.encounter_nr IS NULL;

-- Duplicates
SELECT hospital_file_nr, COUNT(*) AS n FROM care_person
 WHERE hospital_file_nr IS NOT NULL AND hospital_file_nr <> ''
 GROUP BY hospital_file_nr HAVING n > 1 ORDER BY n DESC LIMIT 50;
SELECT name_last, name_first, date_birth, COUNT(*) AS n FROM care_person
 WHERE date_birth <> '0000-00-00'
 GROUP BY name_last, name_first, date_birth HAVING n > 1 ORDER BY n DESC LIMIT 50;

-- Zero dates / sentinels / impossible values
SELECT COUNT(*) AS person_zero_birth FROM care_person WHERE date_birth = '0000-00-00';
SELECT COUNT(*) AS encounter_zero_date FROM care_encounter
 WHERE encounter_date = '0000-00-00 00:00:00';
SELECT COUNT(*) AS discharged_no_date FROM care_encounter
 WHERE is_discharged = 1 AND (discharge_date IS NULL OR discharge_date = '0000-00-00');

-- Stage 2 PK pre-checks: must return 0 rows before adding those PKs
SELECT item, COUNT(*) AS n FROM care_cafe_menu GROUP BY item HAVING n > 1;
SELECT item, COUNT(*) AS n FROM care_cafe_prices GROUP BY item HAVING n > 1;
SELECT item_no, COUNT(*) AS n FROM care_currency GROUP BY item_no HAVING n > 1;
SELECT item_no, COUNT(*) AS n FROM care_pharma_ordercatalog GROUP BY item_no HAVING n > 1;
SELECT s_nr, COUNT(*) AS n FROM care_menu_sub GROUP BY s_nr HAVING n > 1 LIMIT 20;
