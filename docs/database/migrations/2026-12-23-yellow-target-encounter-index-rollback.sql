-- Rollback for 2026-12-23-yellow-target-encounter-index.sql
ALTER TABLE `care_yellow_paper` DROP INDEX `idx_encounter_nr`;
ALTER TABLE `care_target_test` DROP INDEX `idx_encounter_nr`;
