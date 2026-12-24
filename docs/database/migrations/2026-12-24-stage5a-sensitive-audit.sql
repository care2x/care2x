-- Care2X Stage 5a sensitive-data audit (2026-12-24) -- READ ONLY.
-- COUNTS ONLY: this script never selects a card number, password, or any
-- other sensitive VALUE, so its output is safe to paste back in chat.
-- Run on a COPY first. Gate before 5b: none (5b purges regardless);
-- the counts tell you how much stored card/password material existed.
SET SESSION sql_mode='';

SELECT 'care_billing_payment.payment_creditcard_no nonzero' AS item,
  COUNT(*) AS rows_total,
  COALESCE(SUM(payment_creditcard_no IS NOT NULL AND payment_creditcard_no <> 0) ,0) AS rows_filled
  FROM care_billing_payment
UNION ALL SELECT 'care_billing_archive.creditcard_no filled',
  COUNT(*), COALESCE(SUM(creditcard_no IS NOT NULL AND creditcard_no NOT IN ('','0')) ,0)
  FROM care_billing_archive
UNION ALL SELECT 'care_billing_payment.payment_cheque_no nonzero (kept, not card data)',
  COUNT(*), COALESCE(SUM(payment_cheque_no IS NOT NULL AND payment_cheque_no <> 0) ,0)
  FROM care_billing_payment
UNION ALL SELECT 'care_accesslog.password nonempty (legacy attempted passwords)',
  COUNT(*), COALESCE(SUM(password IS NOT NULL AND password <> '') ,0)
  FROM care_accesslog
UNION ALL SELECT 'care_users.password legacy MD5-format (32 hex, not yet upgraded)',
  COUNT(*), COALESCE(SUM(password REGEXP '^[0-9a-f]{32}$') ,0)
  FROM care_users
UNION ALL SELECT 'care_users.password modern password_hash format',
  COUNT(*), COALESCE(SUM(password LIKE '$2y$%' OR password LIKE '$argon2%') ,0)
  FROM care_users
UNION ALL SELECT 'care_person.religion filled (collect-less review)',
  COUNT(*), COALESCE(SUM(religion IS NOT NULL AND religion <> '') ,0)
  FROM care_person
UNION ALL SELECT 'care_person.ethnic_orig filled (collect-less review)',
  COUNT(*), COALESCE(SUM(ethnic_orig IS NOT NULL AND ethnic_orig <> 0) ,0)
  FROM care_person
UNION ALL SELECT 'care_person.nat_id_nr filled',
  COUNT(*), COALESCE(SUM(nat_id_nr IS NOT NULL AND nat_id_nr <> '') ,0)
  FROM care_person
UNION ALL SELECT 'care_person.sss_nr filled',
  COUNT(*), COALESCE(SUM(sss_nr IS NOT NULL AND sss_nr <> '') ,0)
  FROM care_person
UNION ALL SELECT 'care_person_insurance.insurance_nr filled',
  COUNT(*), COALESCE(SUM(insurance_nr IS NOT NULL AND insurance_nr NOT IN ('','0')) ,0)
  FROM care_person_insurance
UNION ALL SELECT 'care_staff.tax_account_nr filled',
  COUNT(*), COALESCE(SUM(tax_account_nr IS NOT NULL AND tax_account_nr <> '') ,0)
  FROM care_staff
UNION ALL SELECT 'care_personell.tax_account_nr filled',
  COUNT(*), COALESCE(SUM(tax_account_nr IS NOT NULL AND tax_account_nr <> '') ,0)
  FROM care_personell
UNION ALL SELECT 'care_accesslog rows older than 365 days (retention candidate)',
  COUNT(*), COALESCE(SUM(datetime < DATE_SUB(NOW(), INTERVAL 365 DAY)) ,0)
  FROM care_accesslog;
