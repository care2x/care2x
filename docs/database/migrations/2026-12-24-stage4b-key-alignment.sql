-- Care2X Stage 4b key alignment -- backup + 4a audit first, COPY first.
-- Widens child key columns to parent exact type/sign (InnoDB FK rule).
-- Widening only; no values change except sentinel->NULL where noted.
-- Precondition: 4a negative-key count = 0, target_test non_numeric = 0.
SET SESSION sql_mode='';
-- encounter_nr children -> BIGINT UNSIGNED (parent care_encounter.encounter_nr).
-- care_encounter_obstetric excluded: its encounter_nr is its own AUTO_INCREMENT PK.
ALTER TABLE `care_billing_archive` MODIFY `encounter_nr` BIGINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_encounter_appointment` MODIFY `encounter_nr` BIGINT UNSIGNED NULL DEFAULT NULL;
UPDATE `care_encounter_appointment` SET `encounter_nr`=NULL WHERE `encounter_nr`=0;
ALTER TABLE `care_encounter_custom_ddc` MODIFY `encounter_nr` BIGINT UNSIGNED NOT NULL;
ALTER TABLE `care_encounter_custom_inout` MODIFY `encounter_nr` BIGINT UNSIGNED NOT NULL;
ALTER TABLE `care_encounter_custom_noc` MODIFY `encounter_nr` BIGINT UNSIGNED NOT NULL;
ALTER TABLE `care_encounter_custom_tc` MODIFY `encounter_nr` BIGINT UNSIGNED NOT NULL;
ALTER TABLE `care_encounter_diagnosis` MODIFY `encounter_nr` BIGINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_encounter_diagnostics_report` MODIFY `encounter_nr` BIGINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_encounter_drg_intern` MODIFY `encounter_nr` BIGINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_encounter_event_signaller` MODIFY `encounter_nr` BIGINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_encounter_financial_class` MODIFY `encounter_nr` BIGINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_encounter_image` MODIFY `encounter_nr` BIGINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_encounter_immunization` MODIFY `encounter_nr` BIGINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_encounter_location` MODIFY `encounter_nr` BIGINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_encounter_measurement` MODIFY `encounter_nr` BIGINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_encounter_notes` MODIFY `encounter_nr` BIGINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_encounter_op` MODIFY `encounter_nr` BIGINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_encounter_prescription` MODIFY `encounter_nr` BIGINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_encounter_procedure` MODIFY `encounter_nr` BIGINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_encounter_sickconfirm` MODIFY `encounter_nr` BIGINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_img_diagnostic` MODIFY `encounter_nr` BIGINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_neonatal` MODIFY `encounter_nr` BIGINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_op_med_doc` MODIFY `encounter_nr` BIGINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_pregnancy` MODIFY `encounter_nr` BIGINT UNSIGNED NOT NULL DEFAULT 0;
UPDATE `care_target_test` SET `encounter_nr`='0' WHERE `encounter_nr`='';
ALTER TABLE `care_target_test` MODIFY `encounter_nr` BIGINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_test_findings_baclabor` MODIFY `encounter_nr` BIGINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_test_findings_baclabor_sub` MODIFY `encounter_nr` BIGINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_test_findings_chemlab` MODIFY `encounter_nr` BIGINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_test_findings_chemlabor_sub` MODIFY `encounter_nr` BIGINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_test_findings_patho` MODIFY `encounter_nr` BIGINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_test_findings_radio` MODIFY `encounter_nr` BIGINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_test_request_baclabor` MODIFY `encounter_nr` BIGINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_test_request_baclabor_sub` MODIFY `encounter_nr` BIGINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_test_request_blood` MODIFY `encounter_nr` BIGINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_test_request_chemlabor` MODIFY `encounter_nr` BIGINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_test_request_chemlabor_sub` MODIFY `encounter_nr` BIGINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_test_request_generic` MODIFY `encounter_nr` BIGINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_test_request_patho` MODIFY `encounter_nr` BIGINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_test_request_radio` MODIFY `encounter_nr` BIGINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_yellow_paper` MODIFY `encounter_nr` BIGINT UNSIGNED NOT NULL;
ALTER TABLE `care_neonatal` MODIFY `parent_encounter_nr` BIGINT UNSIGNED NOT NULL DEFAULT 0;
-- pid children -> INT UNSIGNED (parent care_person.pid). care_personell excluded (MyISAM, composite PK).
ALTER TABLE `care_encounter_appointment` MODIFY `pid` INT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_billing_bill_item` MODIFY `pid` INT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_img_diagnostic` MODIFY `pid` INT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_person_insurance` MODIFY `pid` INT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_person_other_number` MODIFY `pid` INT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_neonatal` MODIFY `pid` INT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_staff` MODIFY `pid` INT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_phone` MODIFY `pid` INT UNSIGNED NOT NULL DEFAULT 0;
-- dept_nr children -> MEDIUMINT UNSIGNED (parent care_department.nr).
-- care_users.dept_nr is TEXT (multi-dept list) -- excluded, needs code decision.
ALTER TABLE `care_drg_quicklist` MODIFY `dept_nr` MEDIUMINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_dutyplan_oncall` MODIFY `dept_nr` MEDIUMINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_encounter_drg_intern` MODIFY `dept_nr` MEDIUMINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_encounter_op` MODIFY `dept_nr` MEDIUMINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_encounter_prescription` MODIFY `dept_nr` MEDIUMINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_encounter_sickconfirm` MODIFY `dept_nr` MEDIUMINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_med_ordercatalog` MODIFY `dept_nr` MEDIUMINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_med_orderlist` MODIFY `dept_nr` MEDIUMINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_news_article` MODIFY `dept_nr` MEDIUMINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_op_med_doc` MODIFY `dept_nr` MEDIUMINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_pharma_ordercatalog` MODIFY `dept_nr` MEDIUMINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_pharma_orderlist` MODIFY `dept_nr` MEDIUMINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_phone` MODIFY `dept_nr` MEDIUMINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_room` MODIFY `dept_nr` MEDIUMINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_tech_repair_done` MODIFY `dept_nr` MEDIUMINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_test_findings_baclabor` MODIFY `dept_nr` MEDIUMINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_test_findings_patho` MODIFY `dept_nr` MEDIUMINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_test_findings_radio` MODIFY `dept_nr` MEDIUMINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_test_request_baclabor` MODIFY `dept_nr` MEDIUMINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_test_request_blood` MODIFY `dept_nr` MEDIUMINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_test_request_chemlabor` MODIFY `dept_nr` MEDIUMINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_test_request_patho` MODIFY `dept_nr` MEDIUMINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_test_request_radio` MODIFY `dept_nr` MEDIUMINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_ward` MODIFY `dept_nr` MEDIUMINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_encounter_appointment` MODIFY `to_dept_nr` MEDIUMINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_department` MODIFY `parent_dept_nr` MEDIUMINT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE `care_department` MODIFY `pharma_dept_nr` MEDIUMINT UNSIGNED NOT NULL DEFAULT 0;
-- current location: align types only, NO FK (code writes 0 = none; FK needs code change to NULL first).
ALTER TABLE `care_encounter` MODIFY `current_dept_nr` MEDIUMINT UNSIGNED NULL DEFAULT 0;
ALTER TABLE `care_encounter` MODIFY `current_ward_nr` SMALLINT UNSIGNED NULL DEFAULT 0;
-- prescription notes -> INT (parent care_encounter_prescription.nr is signed INT).
ALTER TABLE `care_encounter_prescription_notes` MODIFY `prescription_nr` INT NOT NULL DEFAULT 0;
-- insurance firm ids: length-align to parent VARCHAR(40), sentinel->NULL. No FK yet (external/free values possible).
ALTER TABLE `care_encounter` MODIFY `insurance_firm_id` VARCHAR(40) NULL DEFAULT NULL;
UPDATE `care_encounter` SET `insurance_firm_id`=NULL WHERE `insurance_firm_id` IN ('','0');
ALTER TABLE `care_person_insurance` MODIFY `firm_id` VARCHAR(40) NULL DEFAULT NULL;
UPDATE `care_person_insurance` SET `firm_id`=NULL WHERE `firm_id` IN ('','0');
