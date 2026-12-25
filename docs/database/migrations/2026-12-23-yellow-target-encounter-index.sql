-- Care2X: encounter index for Yellow paper / Target (medical history /
-- physical examination) tables. Idempotent: safe to run whether or not
-- the Stage 2 index migration (2026-12-22) was already applied -- that
-- migration contains the same two indexes. Fresh installs get them from
-- installer/db/sql/mysqli_dump.sql. Backup first, as always.
SET SESSION sql_mode='';
SET @s = (SELECT IF(COUNT(*)=0,
  'ALTER TABLE `care_yellow_paper` ADD INDEX `idx_encounter_nr` (`encounter_nr`)',
  'SELECT ''care_yellow_paper.idx_encounter_nr already exists''')
  FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='care_yellow_paper'
    AND INDEX_NAME='idx_encounter_nr');
PREPARE stmt FROM @s; EXECUTE stmt; DEALLOCATE PREPARE stmt;
SET @s = (SELECT IF(COUNT(*)=0,
  'ALTER TABLE `care_target_test` ADD INDEX `idx_encounter_nr` (`encounter_nr`)',
  'SELECT ''care_target_test.idx_encounter_nr already exists''')
  FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='care_target_test'
    AND INDEX_NAME='idx_encounter_nr');
PREPARE stmt FROM @s; EXECUTE stmt; DEALLOCATE PREPARE stmt;
