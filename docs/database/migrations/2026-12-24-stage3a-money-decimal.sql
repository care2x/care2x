-- Care2X Stage 3 3a money FLOAT/DOUBLE -> DECIMAL (2026-12-24)
-- BACKUP FIRST, run on a COPY, click-test, only then live.
-- Generated from installer schema (147 tables) as imported in VM test.
SET SESSION sql_mode='';
SET SESSION innodb_strict_mode=0;

-- Record before/after: SELECT ROUND(SUM(col),2) per column below.
-- cafe price varchar gate, must be 0: SELECT COUNT(*) FROM care_cafe_prices WHERE price NOT REGEXP '^-?[0-9]+(\.[0-9]+)?$';
ALTER TABLE `care_billing_archive` MODIFY `bill_amt` DECIMAL(16,4) NOT NULL DEFAULT 0;
ALTER TABLE `care_billing_bill` MODIFY `bill_amount` DECIMAL(14,2) NULL DEFAULT NULL;
ALTER TABLE `care_billing_bill` MODIFY `bill_outstanding` DECIMAL(14,2) NULL DEFAULT NULL;
ALTER TABLE `care_billing_bill_item` MODIFY `bill_item_unit_cost` DECIMAL(14,2) NULL DEFAULT 0;
ALTER TABLE `care_billing_bill_item` MODIFY `bill_item_amount` DECIMAL(14,2) NULL DEFAULT NULL;
ALTER TABLE `care_billing_final` MODIFY `final_total_bill_amount` DECIMAL(14,2) NULL DEFAULT NULL;
ALTER TABLE `care_billing_final` MODIFY `final_total_receipt_amount` DECIMAL(14,2) NULL DEFAULT NULL;
ALTER TABLE `care_billing_final` MODIFY `final_amount_due` DECIMAL(14,2) NULL DEFAULT NULL;
ALTER TABLE `care_billing_final` MODIFY `final_amount_recieved` DECIMAL(14,2) NULL DEFAULT NULL;
ALTER TABLE `care_billing_item` MODIFY `item_unit_cost` DECIMAL(14,2) NULL DEFAULT 0;
ALTER TABLE `care_billing_payment` MODIFY `payment_cash_amount` DECIMAL(14,2) NULL DEFAULT 0;
ALTER TABLE `care_billing_payment` MODIFY `payment_cheque_amount` DECIMAL(14,2) NULL DEFAULT 0;
ALTER TABLE `care_billing_payment` MODIFY `payment_creditcard_amount` DECIMAL(14,2) NULL DEFAULT 0;
ALTER TABLE `care_billing_payment` MODIFY `payment_amount_total` DECIMAL(14,2) NULL DEFAULT 0;
ALTER TABLE `care_test_request_blood` MODIFY `b_group_price` DECIMAL(14,2) NOT NULL DEFAULT 0;
ALTER TABLE `care_test_request_blood` MODIFY `a_subgroup_price` DECIMAL(14,2) NOT NULL DEFAULT 0;
ALTER TABLE `care_test_request_blood` MODIFY `extra_factors_price` DECIMAL(14,2) NOT NULL DEFAULT 0;
ALTER TABLE `care_test_request_blood` MODIFY `coombs_price` DECIMAL(14,2) NOT NULL DEFAULT 0;
ALTER TABLE `care_test_request_blood` MODIFY `ab_test_price` DECIMAL(14,2) NOT NULL DEFAULT 0;
ALTER TABLE `care_test_request_blood` MODIFY `crosstest_price` DECIMAL(14,2) NOT NULL DEFAULT 0;
ALTER TABLE `care_test_request_blood` MODIFY `ab_diff_price` DECIMAL(14,2) NOT NULL DEFAULT 0;
ALTER TABLE `care_test_request_blood` MODIFY `x_test_1_price` DECIMAL(14,2) NOT NULL DEFAULT 0;
ALTER TABLE `care_test_request_blood` MODIFY `x_test_2_price` DECIMAL(14,2) NOT NULL DEFAULT 0;
ALTER TABLE `care_test_request_blood` MODIFY `x_test_3_price` DECIMAL(14,2) NOT NULL DEFAULT 0;
ALTER TABLE `care_cafe_prices` MODIFY `price` DECIMAL(10,2) NOT NULL DEFAULT 0;
