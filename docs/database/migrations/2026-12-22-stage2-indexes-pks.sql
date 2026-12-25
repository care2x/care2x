-- Care2X Stage 2 additive migration — NOT auto-applied. Backup + audit first.
-- Run on a restored COPY, click-test, then live in a quiet window.
-- Indexes only add; they cannot break writes. care_users.dept_nr is TEXT,
-- skipped (needs prefix length / type fix in Stage 3).
-- Zero-date defaults raise ERROR 1067 under strict sql_mode (proven live
-- 2026-12-22); relax for this session only -- fixing defaults is Stage 3.
SET SESSION sql_mode='';
ALTER TABLE `care_billing_bill_item` ADD INDEX `idx_pid` (`pid`); -- INT(10)
ALTER TABLE `care_person_insurance` ADD INDEX `idx_pid` (`pid`); -- int(10)
ALTER TABLE `care_encounter_appointment` ADD INDEX `idx_encounter_nr` (`encounter_nr`); -- int(11)
ALTER TABLE `care_billing_archive` ADD INDEX `idx_encounter_nr` (`encounter_nr`); -- int(10)
ALTER TABLE `care_encounter_custom_ddc` ADD INDEX `idx_encounter_nr` (`encounter_nr`); -- int(11)
ALTER TABLE `care_encounter_custom_inout` ADD INDEX `idx_encounter_nr` (`encounter_nr`); -- int(11)
ALTER TABLE `care_encounter_custom_noc` ADD INDEX `idx_encounter_nr` (`encounter_nr`); -- int(11)
ALTER TABLE `care_encounter_custom_tc` ADD INDEX `idx_encounter_nr` (`encounter_nr`); -- int(11)
ALTER TABLE `care_encounter_diagnostics_report` ADD INDEX `idx_encounter_nr` (`encounter_nr`); -- int(10)
ALTER TABLE `care_encounter_financial_class` ADD INDEX `idx_encounter_nr` (`encounter_nr`); -- int(11)
ALTER TABLE `care_encounter_immunization` ADD INDEX `idx_encounter_nr` (`encounter_nr`); -- int(11)
ALTER TABLE `care_encounter_op` ADD INDEX `idx_encounter_nr` (`encounter_nr`); -- int(10)
ALTER TABLE `care_img_diagnostic` ADD INDEX `idx_encounter_nr` (`encounter_nr`); -- int(11)
ALTER TABLE `care_target_test` ADD INDEX `idx_encounter_nr` (`encounter_nr`); -- varchar(20)
ALTER TABLE `care_test_findings_baclabor_sub` ADD INDEX `idx_encounter_nr` (`encounter_nr`); -- int(11)
ALTER TABLE `care_test_findings_chemlabor_sub` ADD INDEX `idx_encounter_nr` (`encounter_nr`); -- int(11)
ALTER TABLE `care_test_request_baclabor` ADD INDEX `idx_encounter_nr` (`encounter_nr`); -- int(11)
ALTER TABLE `care_test_request_baclabor_sub` ADD INDEX `idx_encounter_nr` (`encounter_nr`); -- int(11)
ALTER TABLE `care_test_request_blood` ADD INDEX `idx_encounter_nr` (`encounter_nr`); -- int(11)
ALTER TABLE `care_test_request_chemlabor_sub` ADD INDEX `idx_encounter_nr` (`encounter_nr`); -- int(11)
ALTER TABLE `care_yellow_paper` ADD INDEX `idx_encounter_nr` (`encounter_nr`); -- bigint(20)
ALTER TABLE `care_drg_quicklist` ADD INDEX `idx_dept_nr` (`dept_nr`); -- smallint(5)
ALTER TABLE `care_encounter_drg_intern` ADD INDEX `idx_dept_nr` (`dept_nr`); -- smallint(5)
ALTER TABLE `care_encounter_prescription` ADD INDEX `idx_dept_nr` (`dept_nr`); -- int(11)
ALTER TABLE `care_encounter_sickconfirm` ADD INDEX `idx_dept_nr` (`dept_nr`); -- smallint(6)
ALTER TABLE `care_med_ordercatalog` ADD INDEX `idx_dept_nr` (`dept_nr`); -- int(3)
ALTER TABLE `care_news_article` ADD INDEX `idx_dept_nr` (`dept_nr`); -- smallint(5)
ALTER TABLE `care_op_med_doc` ADD INDEX `idx_dept_nr` (`dept_nr`); -- smallint(5)
ALTER TABLE `care_pharma_ordercatalog` ADD INDEX `idx_dept_nr` (`dept_nr`); -- int(3)
ALTER TABLE `care_test_findings_radio` ADD INDEX `idx_dept_nr` (`dept_nr`); -- smallint(5)
ALTER TABLE `care_test_request_baclabor` ADD INDEX `idx_dept_nr` (`dept_nr`); -- smallint(5)
ALTER TABLE `care_test_request_blood` ADD INDEX `idx_dept_nr` (`dept_nr`); -- smallint(5)
ALTER TABLE `care_test_request_chemlabor` ADD INDEX `idx_dept_nr` (`dept_nr`); -- smallint(5)
ALTER TABLE `care_test_request_patho` ADD INDEX `idx_dept_nr` (`dept_nr`); -- smallint(5)
ALTER TABLE `care_test_request_radio` ADD INDEX `idx_dept_nr` (`dept_nr`); -- smallint(5)
ALTER TABLE `care_ward` ADD INDEX `idx_dept_nr` (`dept_nr`); -- smallint(5)
ALTER TABLE `care_test_findings_baclabor_sub` ADD INDEX `idx_batch_nr` (`batch_nr`); -- int(11)
ALTER TABLE `care_test_findings_chemlabor_sub` ADD INDEX `idx_batch_nr` (`batch_nr`); -- int(11)
ALTER TABLE `care_test_request_baclabor_sub` ADD INDEX `idx_batch_nr` (`batch_nr`); -- int(11)
ALTER TABLE `care_test_request_chemlabor_sub` ADD INDEX `idx_batch_nr` (`batch_nr`); -- int(11)
ALTER TABLE `care_category_disease` ADD INDEX `idx_group_nr` (`group_nr`); -- tinyint(3)
ALTER TABLE `care_class_therapy` ADD INDEX `idx_group_nr` (`group_nr`); -- tinyint(3)
ALTER TABLE `care_complication` ADD INDEX `idx_group_nr` (`group_nr`); -- int(11)
ALTER TABLE `care_drg_related_codes` ADD INDEX `idx_group_nr` (`group_nr`); -- int(11)
ALTER TABLE `care_encounter_diagnosis` ADD INDEX `idx_group_nr` (`group_nr`); -- mediumint(8)
ALTER TABLE `care_encounter_drg_intern` ADD INDEX `idx_group_nr` (`group_nr`); -- mediumint(8)
ALTER TABLE `care_encounter_location` ADD INDEX `idx_group_nr` (`group_nr`); -- smallint(5)
ALTER TABLE `care_encounter_procedure` ADD INDEX `idx_group_nr` (`group_nr`); -- mediumint(8)
ALTER TABLE `care_method_induction` ADD INDEX `idx_group_nr` (`group_nr`); -- tinyint(3)
ALTER TABLE `care_mode_delivery` ADD INDEX `idx_group_nr` (`group_nr`); -- tinyint(3)
ALTER TABLE `care_type_application` ADD INDEX `idx_group_nr` (`group_nr`); -- tinyint(3)
ALTER TABLE `care_type_feeding` ADD INDEX `idx_group_nr` (`group_nr`); -- tinyint(3)
ALTER TABLE `care_type_outcome` ADD INDEX `idx_group_nr` (`group_nr`); -- tinyint(3)
ALTER TABLE `care_encounter` ADD INDEX `idx_insurance_firm_id` (`insurance_firm_id`); -- varchar(25)
ALTER TABLE `care_personell_assignment` ADD INDEX `idx_personell_nr` (`personell_nr`); -- int(11)
ALTER TABLE `care_encounter_notes` ADD INDEX `idx_staff_nr` (`staff_nr`); -- int(10)
ALTER TABLE `care_target_test` ADD INDEX `idx_staff_nr` (`staff_nr`); -- varchar(20)
ALTER TABLE `care_users` ADD INDEX `idx_staff_nr` (`staff_nr`); -- int(10)

-- Primary keys where auto-increment column already exists.
-- PRECONDITION: Stage 1 audit duplicate checks for these return 0 rows.
ALTER TABLE `care_cafe_menu` ADD PRIMARY KEY (`item`);
ALTER TABLE `care_cafe_prices` ADD PRIMARY KEY (`item`);
ALTER TABLE `care_currency` ADD PRIMARY KEY (`item_no`);
ALTER TABLE `care_pharma_ordercatalog` ADD PRIMARY KEY (`item_no`);
-- Deferred to Stage 2b (surrogate id + code sweep): care_mail_private,
-- care_menu_sub, care_version, care_steri_products_main, care_ops301_*.
