-- Care2X Stage 5 rollback (2026-12-24)
-- Purged card numbers and access-log passwords are NOT restored --
-- that is the point of Stage 5; only a pre-Stage-5 backup has them,
-- and restoring them re-creates the liability. This rollback only
-- removes the additive pieces and re-adds empty legacy columns if 5c
-- was already run, so old code can run again.
SET SESSION sql_mode='';
SET SESSION innodb_strict_mode=0;

SET @s = (SELECT IF(COUNT(*)=0,
  'ALTER TABLE `care_billing_payment` ADD COLUMN `payment_creditcard_no` INT NULL DEFAULT 0',
  'SELECT ''payment_creditcard_no still exists''')
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='care_billing_payment'
    AND COLUMN_NAME='payment_creditcard_no');
PREPARE stmt FROM @s; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @s = (SELECT IF(COUNT(*)=0,
  'ALTER TABLE `care_billing_archive` ADD COLUMN `creditcard_no` VARCHAR(10) NOT NULL DEFAULT ''0''',
  'SELECT ''creditcard_no still exists''')
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='care_billing_archive'
    AND COLUMN_NAME='creditcard_no');
PREPARE stmt FROM @s; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @s = (SELECT IF(COUNT(*)=0,
  'ALTER TABLE `care_accesslog` ADD COLUMN `password` VARCHAR(255) NOT NULL DEFAULT ''''',
  'SELECT ''care_accesslog.password still exists''')
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='care_accesslog'
    AND COLUMN_NAME='password');
PREPARE stmt FROM @s; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Token columns and the read-audit table are additive and harmless;
-- drop them only if you are sure no code writes to them yet.
-- ALTER TABLE care_billing_payment
--   DROP COLUMN payment_card_last4, DROP COLUMN payment_card_token,
--   DROP COLUMN payment_card_brand;
-- ALTER TABLE care_billing_archive
--   DROP COLUMN card_last4, DROP COLUMN card_token;
-- DROP TABLE IF EXISTS care_sensitive_access_log;
