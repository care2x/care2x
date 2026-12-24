-- Care2X Stage 4c foreign keys (tranche 1) -- backup, 4a orphans=0, 4b done, COPY first.
-- RESTRICT/RESTRICT: no clinical cascades. One ALTER per FK: if one fails
-- (orphans), earlier FKs stay applied; fix data, re-run remaining lines only.
-- NOT in tranche 1 (sentinel 0 = none/all, code writes 0): dept_nr catalogs/news/
-- dutyplan, encounter current_dept/ward, room ward/dept (seeded templates use 0),
-- neonatal/phone/staff pid, insurance firm,
-- personell (MyISAM + composite PK, nr not unique alone). See README.
SET SESSION sql_mode='';
ALTER TABLE `care_billing_archive` ADD CONSTRAINT `fk_billing_archive_encounter_nr` FOREIGN KEY (`encounter_nr`) REFERENCES `care_encounter` (`encounter_nr`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_encounter_appointment` ADD CONSTRAINT `fk_encounter_appointment_encounter_nr` FOREIGN KEY (`encounter_nr`) REFERENCES `care_encounter` (`encounter_nr`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_encounter_custom_ddc` ADD CONSTRAINT `fk_encounter_custom_ddc_encounter_nr` FOREIGN KEY (`encounter_nr`) REFERENCES `care_encounter` (`encounter_nr`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_encounter_custom_inout` ADD CONSTRAINT `fk_encounter_custom_inout_encounter_nr` FOREIGN KEY (`encounter_nr`) REFERENCES `care_encounter` (`encounter_nr`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_encounter_custom_noc` ADD CONSTRAINT `fk_encounter_custom_noc_encounter_nr` FOREIGN KEY (`encounter_nr`) REFERENCES `care_encounter` (`encounter_nr`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_encounter_custom_tc` ADD CONSTRAINT `fk_encounter_custom_tc_encounter_nr` FOREIGN KEY (`encounter_nr`) REFERENCES `care_encounter` (`encounter_nr`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_encounter_diagnosis` ADD CONSTRAINT `fk_encounter_diagnosis_encounter_nr` FOREIGN KEY (`encounter_nr`) REFERENCES `care_encounter` (`encounter_nr`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_encounter_diagnostics_report` ADD CONSTRAINT `fk_encounter_diagnostics_report_encounter_nr` FOREIGN KEY (`encounter_nr`) REFERENCES `care_encounter` (`encounter_nr`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_encounter_drg_intern` ADD CONSTRAINT `fk_encounter_drg_intern_encounter_nr` FOREIGN KEY (`encounter_nr`) REFERENCES `care_encounter` (`encounter_nr`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_encounter_event_signaller` ADD CONSTRAINT `fk_encounter_event_signaller_encounter_nr` FOREIGN KEY (`encounter_nr`) REFERENCES `care_encounter` (`encounter_nr`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_encounter_financial_class` ADD CONSTRAINT `fk_encounter_financial_class_encounter_nr` FOREIGN KEY (`encounter_nr`) REFERENCES `care_encounter` (`encounter_nr`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_encounter_image` ADD CONSTRAINT `fk_encounter_image_encounter_nr` FOREIGN KEY (`encounter_nr`) REFERENCES `care_encounter` (`encounter_nr`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_encounter_immunization` ADD CONSTRAINT `fk_encounter_immunization_encounter_nr` FOREIGN KEY (`encounter_nr`) REFERENCES `care_encounter` (`encounter_nr`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_encounter_location` ADD CONSTRAINT `fk_encounter_location_encounter_nr` FOREIGN KEY (`encounter_nr`) REFERENCES `care_encounter` (`encounter_nr`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_encounter_measurement` ADD CONSTRAINT `fk_encounter_measurement_encounter_nr` FOREIGN KEY (`encounter_nr`) REFERENCES `care_encounter` (`encounter_nr`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_encounter_notes` ADD CONSTRAINT `fk_encounter_notes_encounter_nr` FOREIGN KEY (`encounter_nr`) REFERENCES `care_encounter` (`encounter_nr`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_encounter_op` ADD CONSTRAINT `fk_encounter_op_encounter_nr` FOREIGN KEY (`encounter_nr`) REFERENCES `care_encounter` (`encounter_nr`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_encounter_prescription` ADD CONSTRAINT `fk_encounter_prescription_encounter_nr` FOREIGN KEY (`encounter_nr`) REFERENCES `care_encounter` (`encounter_nr`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_encounter_procedure` ADD CONSTRAINT `fk_encounter_procedure_encounter_nr` FOREIGN KEY (`encounter_nr`) REFERENCES `care_encounter` (`encounter_nr`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_encounter_sickconfirm` ADD CONSTRAINT `fk_encounter_sickconfirm_encounter_nr` FOREIGN KEY (`encounter_nr`) REFERENCES `care_encounter` (`encounter_nr`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_img_diagnostic` ADD CONSTRAINT `fk_img_diagnostic_encounter_nr` FOREIGN KEY (`encounter_nr`) REFERENCES `care_encounter` (`encounter_nr`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_neonatal` ADD CONSTRAINT `fk_neonatal_encounter_nr` FOREIGN KEY (`encounter_nr`) REFERENCES `care_encounter` (`encounter_nr`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_op_med_doc` ADD CONSTRAINT `fk_op_med_doc_encounter_nr` FOREIGN KEY (`encounter_nr`) REFERENCES `care_encounter` (`encounter_nr`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_pregnancy` ADD CONSTRAINT `fk_pregnancy_encounter_nr` FOREIGN KEY (`encounter_nr`) REFERENCES `care_encounter` (`encounter_nr`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_target_test` ADD CONSTRAINT `fk_target_test_encounter_nr` FOREIGN KEY (`encounter_nr`) REFERENCES `care_encounter` (`encounter_nr`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_test_findings_baclabor` ADD CONSTRAINT `fk_test_findings_baclabor_encounter_nr` FOREIGN KEY (`encounter_nr`) REFERENCES `care_encounter` (`encounter_nr`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_test_findings_baclabor_sub` ADD CONSTRAINT `fk_test_findings_baclabor_sub_encounter_nr` FOREIGN KEY (`encounter_nr`) REFERENCES `care_encounter` (`encounter_nr`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_test_findings_chemlab` ADD CONSTRAINT `fk_test_findings_chemlab_encounter_nr` FOREIGN KEY (`encounter_nr`) REFERENCES `care_encounter` (`encounter_nr`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_test_findings_chemlabor_sub` ADD CONSTRAINT `fk_test_findings_chemlabor_sub_encounter_nr` FOREIGN KEY (`encounter_nr`) REFERENCES `care_encounter` (`encounter_nr`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_test_findings_patho` ADD CONSTRAINT `fk_test_findings_patho_encounter_nr` FOREIGN KEY (`encounter_nr`) REFERENCES `care_encounter` (`encounter_nr`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_test_findings_radio` ADD CONSTRAINT `fk_test_findings_radio_encounter_nr` FOREIGN KEY (`encounter_nr`) REFERENCES `care_encounter` (`encounter_nr`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_test_request_baclabor` ADD CONSTRAINT `fk_test_request_baclabor_encounter_nr` FOREIGN KEY (`encounter_nr`) REFERENCES `care_encounter` (`encounter_nr`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_test_request_baclabor_sub` ADD CONSTRAINT `fk_test_request_baclabor_sub_encounter_nr` FOREIGN KEY (`encounter_nr`) REFERENCES `care_encounter` (`encounter_nr`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_test_request_blood` ADD CONSTRAINT `fk_test_request_blood_encounter_nr` FOREIGN KEY (`encounter_nr`) REFERENCES `care_encounter` (`encounter_nr`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_test_request_chemlabor` ADD CONSTRAINT `fk_test_request_chemlabor_encounter_nr` FOREIGN KEY (`encounter_nr`) REFERENCES `care_encounter` (`encounter_nr`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_test_request_chemlabor_sub` ADD CONSTRAINT `fk_test_request_chemlabor_sub_encounter_nr` FOREIGN KEY (`encounter_nr`) REFERENCES `care_encounter` (`encounter_nr`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_test_request_generic` ADD CONSTRAINT `fk_test_request_generic_encounter_nr` FOREIGN KEY (`encounter_nr`) REFERENCES `care_encounter` (`encounter_nr`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_test_request_patho` ADD CONSTRAINT `fk_test_request_patho_encounter_nr` FOREIGN KEY (`encounter_nr`) REFERENCES `care_encounter` (`encounter_nr`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_test_request_radio` ADD CONSTRAINT `fk_test_request_radio_encounter_nr` FOREIGN KEY (`encounter_nr`) REFERENCES `care_encounter` (`encounter_nr`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_yellow_paper` ADD CONSTRAINT `fk_yellow_paper_encounter_nr` FOREIGN KEY (`encounter_nr`) REFERENCES `care_encounter` (`encounter_nr`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_encounter_appointment` ADD CONSTRAINT `fk_encounter_appointment_pid` FOREIGN KEY (`pid`) REFERENCES `care_person` (`pid`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_billing_bill_item` ADD CONSTRAINT `fk_billing_bill_item_pid` FOREIGN KEY (`pid`) REFERENCES `care_person` (`pid`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_img_diagnostic` ADD CONSTRAINT `fk_img_diagnostic_pid` FOREIGN KEY (`pid`) REFERENCES `care_person` (`pid`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_person_insurance` ADD CONSTRAINT `fk_person_insurance_pid` FOREIGN KEY (`pid`) REFERENCES `care_person` (`pid`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_person_other_number` ADD CONSTRAINT `fk_person_other_number_pid` FOREIGN KEY (`pid`) REFERENCES `care_person` (`pid`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_encounter_prescription_notes` ADD CONSTRAINT `fk_encounter_prescription_notes_prescription_nr` FOREIGN KEY (`prescription_nr`) REFERENCES `care_encounter_prescription` (`nr`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `care_ward` ADD CONSTRAINT `fk_ward_dept_nr` FOREIGN KEY (`dept_nr`) REFERENCES `care_department` (`nr`) ON DELETE RESTRICT ON UPDATE RESTRICT;
-- CHECK: discharge not before admission. Gate: 4a count must be 0.
ALTER TABLE `care_encounter` ADD CONSTRAINT `chk_encounter_discharge_date` CHECK (`discharge_date` IS NULL OR `encounter_date` IS NULL OR `discharge_date` >= `encounter_date`);
