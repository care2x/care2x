-- Care2X Stage 5b card purge + token columns (2026-12-24)
-- BACKUP FIRST, run on a COPY, click-test, only then live.
-- IRREVERSIBLE by design: stored card numbers are destroyed, not moved.
-- They cannot be tokenised after the fact -- payment_creditcard_no is
-- INT (real PANs overflowed/clamped) and archive creditcard_no is
-- VARCHAR(10) (truncated), so what is stored is mangled plaintext that
-- cannot be used for refunds and must not be kept (PCI DSS).
-- last4 is deliberately NOT backfilled from those mangled values:
-- the last 4 digits of a clamped/truncated number are not the card's
-- last 4. New payments record last4 + processor token/reference only.
-- Old columns are zeroed but kept so current code keeps running;
-- drop them with 5c AFTER the code changes in the Stage 5 README.
SET SESSION sql_mode='';
SET SESSION innodb_strict_mode=0;

-- Token columns (idempotent add; MySQL 8 has no ADD COLUMN IF NOT EXISTS).
SET @s = (SELECT IF(COUNT(*)=0,
  'ALTER TABLE `care_billing_payment` ADD COLUMN `payment_card_last4` CHAR(4) NULL DEFAULT NULL, ADD COLUMN `payment_card_token` VARCHAR(64) NULL DEFAULT NULL, ADD COLUMN `payment_card_brand` VARCHAR(20) NULL DEFAULT NULL',
  'SELECT ''care_billing_payment token columns already exist''')
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='care_billing_payment'
    AND COLUMN_NAME='payment_card_last4');
PREPARE stmt FROM @s; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @s = (SELECT IF(COUNT(*)=0,
  'ALTER TABLE `care_billing_archive` ADD COLUMN `card_last4` CHAR(4) NULL DEFAULT NULL, ADD COLUMN `card_token` VARCHAR(64) NULL DEFAULT NULL',
  'SELECT ''care_billing_archive token columns already exist''')
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='care_billing_archive'
    AND COLUMN_NAME='card_last4');
PREPARE stmt FROM @s; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Purge stored card numbers.
UPDATE care_billing_payment SET payment_creditcard_no = 0
  WHERE payment_creditcard_no IS NOT NULL AND payment_creditcard_no <> 0;
UPDATE care_billing_archive SET creditcard_no = '0'
  WHERE creditcard_no IS NOT NULL AND creditcard_no NOT IN ('','0');

-- Purge legacy attempted passwords from the access log.
-- Current code already writes '' (Phase 1); this clears pre-Phase-1 rows.
UPDATE care_accesslog SET password = ''
  WHERE password IS NOT NULL AND password <> '';

-- Read-audit table for sensitive modules (additive, unused until code
-- hooks land -- see README). No clinical values, only who read what.
CREATE TABLE IF NOT EXISTS `care_sensitive_access_log` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `datetime` DATETIME NOT NULL,
  `userid` VARCHAR(35) NOT NULL DEFAULT '',
  `module` VARCHAR(60) NOT NULL DEFAULT '',
  `action` VARCHAR(30) NOT NULL DEFAULT 'read',
  `pid` INT UNSIGNED NULL DEFAULT NULL,
  `encounter_nr` BIGINT UNSIGNED NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_datetime` (`datetime`),
  KEY `idx_userid` (`userid`),
  KEY `idx_pid` (`pid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
