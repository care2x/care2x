-- Care2X Stage 5c drop card/password columns (2026-12-24)
-- *** GATED: run ONLY after the code changes in the Stage 5 README are
-- deployed (eComBill stops reading/writing payment_creditcard_no and
-- creditcard_no; AccessLog stops inserting into PASSWORD). Running
-- this before the code change breaks payment posting and login logging.
-- BACKUP FIRST, COPY first. Idempotent: skips columns already dropped.
SET SESSION sql_mode='';
SET SESSION innodb_strict_mode=0;

SET @s = (SELECT IF(COUNT(*)>0,
  'ALTER TABLE `care_billing_payment` DROP COLUMN `payment_creditcard_no`',
  'SELECT ''payment_creditcard_no already dropped''')
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='care_billing_payment'
    AND COLUMN_NAME='payment_creditcard_no');
PREPARE stmt FROM @s; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @s = (SELECT IF(COUNT(*)>0,
  'ALTER TABLE `care_billing_archive` DROP COLUMN `creditcard_no`',
  'SELECT ''creditcard_no already dropped''')
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='care_billing_archive'
    AND COLUMN_NAME='creditcard_no');
PREPARE stmt FROM @s; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @s = (SELECT IF(COUNT(*)>0,
  'ALTER TABLE `care_accesslog` DROP COLUMN `password`',
  'SELECT ''care_accesslog.password already dropped''')
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='care_accesslog'
    AND COLUMN_NAME='password');
PREPARE stmt FROM @s; EXECUTE stmt; DEALLOCATE PREPARE stmt;
