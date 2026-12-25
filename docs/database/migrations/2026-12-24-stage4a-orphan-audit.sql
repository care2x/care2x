-- Care2X Stage 4a orphan/sentinel audit -- READ ONLY, run on a COPY first.
-- Gate for 4c: every 'orphans' count must be 0. Sentinel (0/'') rows are
-- counted separately: appointment.encounter_nr sentinel -> NULL in 4b;
-- other sentinel rows BLOCK their FK until cleaned by hand (never auto-delete).
SET SESSION sql_mode='';
SELECT 'care_billing_archive.encounter_nr' rel, 0 non_numeric, COALESCE(SUM(encounter_nr>0 AND encounter_nr NOT IN (SELECT encounter_nr FROM care_encounter)),0) orphans, COALESCE(SUM(encounter_nr=0),0) sentinel FROM care_billing_archive
UNION ALL
SELECT 'care_encounter_appointment.encounter_nr' rel, 0 non_numeric, COALESCE(SUM(encounter_nr>0 AND encounter_nr NOT IN (SELECT encounter_nr FROM care_encounter)),0) orphans, COALESCE(SUM(encounter_nr=0),0) sentinel FROM care_encounter_appointment
UNION ALL
SELECT 'care_encounter_custom_ddc.encounter_nr' rel, 0 non_numeric, COALESCE(SUM(encounter_nr>0 AND encounter_nr NOT IN (SELECT encounter_nr FROM care_encounter)),0) orphans, COALESCE(SUM(encounter_nr=0),0) sentinel FROM care_encounter_custom_ddc
UNION ALL
SELECT 'care_encounter_custom_inout.encounter_nr' rel, 0 non_numeric, COALESCE(SUM(encounter_nr>0 AND encounter_nr NOT IN (SELECT encounter_nr FROM care_encounter)),0) orphans, COALESCE(SUM(encounter_nr=0),0) sentinel FROM care_encounter_custom_inout
UNION ALL
SELECT 'care_encounter_custom_noc.encounter_nr' rel, 0 non_numeric, COALESCE(SUM(encounter_nr>0 AND encounter_nr NOT IN (SELECT encounter_nr FROM care_encounter)),0) orphans, COALESCE(SUM(encounter_nr=0),0) sentinel FROM care_encounter_custom_noc
UNION ALL
SELECT 'care_encounter_custom_tc.encounter_nr' rel, 0 non_numeric, COALESCE(SUM(encounter_nr>0 AND encounter_nr NOT IN (SELECT encounter_nr FROM care_encounter)),0) orphans, COALESCE(SUM(encounter_nr=0),0) sentinel FROM care_encounter_custom_tc
UNION ALL
SELECT 'care_encounter_diagnosis.encounter_nr' rel, 0 non_numeric, COALESCE(SUM(encounter_nr>0 AND encounter_nr NOT IN (SELECT encounter_nr FROM care_encounter)),0) orphans, COALESCE(SUM(encounter_nr=0),0) sentinel FROM care_encounter_diagnosis
UNION ALL
SELECT 'care_encounter_diagnostics_report.encounter_nr' rel, 0 non_numeric, COALESCE(SUM(encounter_nr>0 AND encounter_nr NOT IN (SELECT encounter_nr FROM care_encounter)),0) orphans, COALESCE(SUM(encounter_nr=0),0) sentinel FROM care_encounter_diagnostics_report
UNION ALL
SELECT 'care_encounter_drg_intern.encounter_nr' rel, 0 non_numeric, COALESCE(SUM(encounter_nr>0 AND encounter_nr NOT IN (SELECT encounter_nr FROM care_encounter)),0) orphans, COALESCE(SUM(encounter_nr=0),0) sentinel FROM care_encounter_drg_intern
UNION ALL
SELECT 'care_encounter_event_signaller.encounter_nr' rel, 0 non_numeric, COALESCE(SUM(encounter_nr>0 AND encounter_nr NOT IN (SELECT encounter_nr FROM care_encounter)),0) orphans, COALESCE(SUM(encounter_nr=0),0) sentinel FROM care_encounter_event_signaller
UNION ALL
SELECT 'care_encounter_financial_class.encounter_nr' rel, 0 non_numeric, COALESCE(SUM(encounter_nr>0 AND encounter_nr NOT IN (SELECT encounter_nr FROM care_encounter)),0) orphans, COALESCE(SUM(encounter_nr=0),0) sentinel FROM care_encounter_financial_class
UNION ALL
SELECT 'care_encounter_image.encounter_nr' rel, 0 non_numeric, COALESCE(SUM(encounter_nr>0 AND encounter_nr NOT IN (SELECT encounter_nr FROM care_encounter)),0) orphans, COALESCE(SUM(encounter_nr=0),0) sentinel FROM care_encounter_image
UNION ALL
SELECT 'care_encounter_immunization.encounter_nr' rel, 0 non_numeric, COALESCE(SUM(encounter_nr>0 AND encounter_nr NOT IN (SELECT encounter_nr FROM care_encounter)),0) orphans, COALESCE(SUM(encounter_nr=0),0) sentinel FROM care_encounter_immunization
UNION ALL
SELECT 'care_encounter_location.encounter_nr' rel, 0 non_numeric, COALESCE(SUM(encounter_nr>0 AND encounter_nr NOT IN (SELECT encounter_nr FROM care_encounter)),0) orphans, COALESCE(SUM(encounter_nr=0),0) sentinel FROM care_encounter_location
UNION ALL
SELECT 'care_encounter_measurement.encounter_nr' rel, 0 non_numeric, COALESCE(SUM(encounter_nr>0 AND encounter_nr NOT IN (SELECT encounter_nr FROM care_encounter)),0) orphans, COALESCE(SUM(encounter_nr=0),0) sentinel FROM care_encounter_measurement
UNION ALL
SELECT 'care_encounter_notes.encounter_nr' rel, 0 non_numeric, COALESCE(SUM(encounter_nr>0 AND encounter_nr NOT IN (SELECT encounter_nr FROM care_encounter)),0) orphans, COALESCE(SUM(encounter_nr=0),0) sentinel FROM care_encounter_notes
UNION ALL
SELECT 'care_encounter_op.encounter_nr' rel, 0 non_numeric, COALESCE(SUM(encounter_nr>0 AND encounter_nr NOT IN (SELECT encounter_nr FROM care_encounter)),0) orphans, COALESCE(SUM(encounter_nr=0),0) sentinel FROM care_encounter_op
UNION ALL
SELECT 'care_encounter_prescription.encounter_nr' rel, 0 non_numeric, COALESCE(SUM(encounter_nr>0 AND encounter_nr NOT IN (SELECT encounter_nr FROM care_encounter)),0) orphans, COALESCE(SUM(encounter_nr=0),0) sentinel FROM care_encounter_prescription
UNION ALL
SELECT 'care_encounter_procedure.encounter_nr' rel, 0 non_numeric, COALESCE(SUM(encounter_nr>0 AND encounter_nr NOT IN (SELECT encounter_nr FROM care_encounter)),0) orphans, COALESCE(SUM(encounter_nr=0),0) sentinel FROM care_encounter_procedure
UNION ALL
SELECT 'care_encounter_sickconfirm.encounter_nr' rel, 0 non_numeric, COALESCE(SUM(encounter_nr>0 AND encounter_nr NOT IN (SELECT encounter_nr FROM care_encounter)),0) orphans, COALESCE(SUM(encounter_nr=0),0) sentinel FROM care_encounter_sickconfirm
UNION ALL
SELECT 'care_img_diagnostic.encounter_nr' rel, 0 non_numeric, COALESCE(SUM(encounter_nr>0 AND encounter_nr NOT IN (SELECT encounter_nr FROM care_encounter)),0) orphans, COALESCE(SUM(encounter_nr=0),0) sentinel FROM care_img_diagnostic
UNION ALL
SELECT 'care_neonatal.encounter_nr' rel, 0 non_numeric, COALESCE(SUM(encounter_nr>0 AND encounter_nr NOT IN (SELECT encounter_nr FROM care_encounter)),0) orphans, COALESCE(SUM(encounter_nr=0),0) sentinel FROM care_neonatal
UNION ALL
SELECT 'care_op_med_doc.encounter_nr' rel, 0 non_numeric, COALESCE(SUM(encounter_nr>0 AND encounter_nr NOT IN (SELECT encounter_nr FROM care_encounter)),0) orphans, COALESCE(SUM(encounter_nr=0),0) sentinel FROM care_op_med_doc
UNION ALL
SELECT 'care_pregnancy.encounter_nr' rel, 0 non_numeric, COALESCE(SUM(encounter_nr>0 AND encounter_nr NOT IN (SELECT encounter_nr FROM care_encounter)),0) orphans, COALESCE(SUM(encounter_nr=0),0) sentinel FROM care_pregnancy
UNION ALL
SELECT 'care_target_test.encounter_nr' rel, COALESCE(SUM(encounter_nr NOT REGEXP '^[0-9]+$'),0) non_numeric, COALESCE(SUM(encounter_nr REGEXP '^[0-9]+$' AND CAST(encounter_nr AS UNSIGNED)>0 AND CAST(encounter_nr AS UNSIGNED) NOT IN (SELECT encounter_nr FROM care_encounter)),0) orphans, COALESCE(SUM(encounter_nr IN ('','0')),0) sentinel FROM care_target_test
UNION ALL
SELECT 'care_test_findings_baclabor.encounter_nr' rel, 0 non_numeric, COALESCE(SUM(encounter_nr>0 AND encounter_nr NOT IN (SELECT encounter_nr FROM care_encounter)),0) orphans, COALESCE(SUM(encounter_nr=0),0) sentinel FROM care_test_findings_baclabor
UNION ALL
SELECT 'care_test_findings_baclabor_sub.encounter_nr' rel, 0 non_numeric, COALESCE(SUM(encounter_nr>0 AND encounter_nr NOT IN (SELECT encounter_nr FROM care_encounter)),0) orphans, COALESCE(SUM(encounter_nr=0),0) sentinel FROM care_test_findings_baclabor_sub
UNION ALL
SELECT 'care_test_findings_chemlab.encounter_nr' rel, 0 non_numeric, COALESCE(SUM(encounter_nr>0 AND encounter_nr NOT IN (SELECT encounter_nr FROM care_encounter)),0) orphans, COALESCE(SUM(encounter_nr=0),0) sentinel FROM care_test_findings_chemlab
UNION ALL
SELECT 'care_test_findings_chemlabor_sub.encounter_nr' rel, 0 non_numeric, COALESCE(SUM(encounter_nr>0 AND encounter_nr NOT IN (SELECT encounter_nr FROM care_encounter)),0) orphans, COALESCE(SUM(encounter_nr=0),0) sentinel FROM care_test_findings_chemlabor_sub
UNION ALL
SELECT 'care_test_findings_patho.encounter_nr' rel, 0 non_numeric, COALESCE(SUM(encounter_nr>0 AND encounter_nr NOT IN (SELECT encounter_nr FROM care_encounter)),0) orphans, COALESCE(SUM(encounter_nr=0),0) sentinel FROM care_test_findings_patho
UNION ALL
SELECT 'care_test_findings_radio.encounter_nr' rel, 0 non_numeric, COALESCE(SUM(encounter_nr>0 AND encounter_nr NOT IN (SELECT encounter_nr FROM care_encounter)),0) orphans, COALESCE(SUM(encounter_nr=0),0) sentinel FROM care_test_findings_radio
UNION ALL
SELECT 'care_test_request_baclabor.encounter_nr' rel, 0 non_numeric, COALESCE(SUM(encounter_nr>0 AND encounter_nr NOT IN (SELECT encounter_nr FROM care_encounter)),0) orphans, COALESCE(SUM(encounter_nr=0),0) sentinel FROM care_test_request_baclabor
UNION ALL
SELECT 'care_test_request_baclabor_sub.encounter_nr' rel, 0 non_numeric, COALESCE(SUM(encounter_nr>0 AND encounter_nr NOT IN (SELECT encounter_nr FROM care_encounter)),0) orphans, COALESCE(SUM(encounter_nr=0),0) sentinel FROM care_test_request_baclabor_sub
UNION ALL
SELECT 'care_test_request_blood.encounter_nr' rel, 0 non_numeric, COALESCE(SUM(encounter_nr>0 AND encounter_nr NOT IN (SELECT encounter_nr FROM care_encounter)),0) orphans, COALESCE(SUM(encounter_nr=0),0) sentinel FROM care_test_request_blood
UNION ALL
SELECT 'care_test_request_chemlabor.encounter_nr' rel, 0 non_numeric, COALESCE(SUM(encounter_nr>0 AND encounter_nr NOT IN (SELECT encounter_nr FROM care_encounter)),0) orphans, COALESCE(SUM(encounter_nr=0),0) sentinel FROM care_test_request_chemlabor
UNION ALL
SELECT 'care_test_request_chemlabor_sub.encounter_nr' rel, 0 non_numeric, COALESCE(SUM(encounter_nr>0 AND encounter_nr NOT IN (SELECT encounter_nr FROM care_encounter)),0) orphans, COALESCE(SUM(encounter_nr=0),0) sentinel FROM care_test_request_chemlabor_sub
UNION ALL
SELECT 'care_test_request_generic.encounter_nr' rel, 0 non_numeric, COALESCE(SUM(encounter_nr>0 AND encounter_nr NOT IN (SELECT encounter_nr FROM care_encounter)),0) orphans, COALESCE(SUM(encounter_nr=0),0) sentinel FROM care_test_request_generic
UNION ALL
SELECT 'care_test_request_patho.encounter_nr' rel, 0 non_numeric, COALESCE(SUM(encounter_nr>0 AND encounter_nr NOT IN (SELECT encounter_nr FROM care_encounter)),0) orphans, COALESCE(SUM(encounter_nr=0),0) sentinel FROM care_test_request_patho
UNION ALL
SELECT 'care_test_request_radio.encounter_nr' rel, 0 non_numeric, COALESCE(SUM(encounter_nr>0 AND encounter_nr NOT IN (SELECT encounter_nr FROM care_encounter)),0) orphans, COALESCE(SUM(encounter_nr=0),0) sentinel FROM care_test_request_radio
UNION ALL
SELECT 'care_yellow_paper.encounter_nr' rel, 0 non_numeric, COALESCE(SUM(encounter_nr>0 AND encounter_nr NOT IN (SELECT encounter_nr FROM care_encounter)),0) orphans, COALESCE(SUM(encounter_nr=0),0) sentinel FROM care_yellow_paper
UNION ALL
SELECT 'care_encounter_appointment.pid' rel, 0, COALESCE(SUM(pid>0 AND pid NOT IN (SELECT pid FROM care_person)),0) orphans, COALESCE(SUM(pid=0),0) sentinel FROM care_encounter_appointment
UNION ALL
SELECT 'care_billing_bill_item.pid' rel, 0, COALESCE(SUM(pid>0 AND pid NOT IN (SELECT pid FROM care_person)),0) orphans, COALESCE(SUM(pid=0),0) sentinel FROM care_billing_bill_item
UNION ALL
SELECT 'care_img_diagnostic.pid' rel, 0, COALESCE(SUM(pid>0 AND pid NOT IN (SELECT pid FROM care_person)),0) orphans, COALESCE(SUM(pid=0),0) sentinel FROM care_img_diagnostic
UNION ALL
SELECT 'care_person_insurance.pid' rel, 0, COALESCE(SUM(pid>0 AND pid NOT IN (SELECT pid FROM care_person)),0) orphans, COALESCE(SUM(pid=0),0) sentinel FROM care_person_insurance
UNION ALL
SELECT 'care_person_other_number.pid' rel, 0, COALESCE(SUM(pid>0 AND pid NOT IN (SELECT pid FROM care_person)),0) orphans, COALESCE(SUM(pid=0),0) sentinel FROM care_person_other_number
UNION ALL
SELECT 'care_neonatal.pid' rel, 0, COALESCE(SUM(pid>0 AND pid NOT IN (SELECT pid FROM care_person)),0) orphans, COALESCE(SUM(pid=0),0) sentinel FROM care_neonatal
UNION ALL
SELECT 'care_staff.pid' rel, 0, COALESCE(SUM(pid>0 AND pid NOT IN (SELECT pid FROM care_person)),0) orphans, COALESCE(SUM(pid=0),0) sentinel FROM care_staff
UNION ALL
SELECT 'care_phone.pid' rel, 0, COALESCE(SUM(pid>0 AND pid NOT IN (SELECT pid FROM care_person)),0) orphans, COALESCE(SUM(pid=0),0) sentinel FROM care_phone
UNION ALL
SELECT 'care_personell.pid' rel, 0, COALESCE(SUM(pid>0 AND pid NOT IN (SELECT pid FROM care_person)),0) orphans, COALESCE(SUM(pid=0),0) sentinel FROM care_personell
UNION ALL
SELECT 'care_neonatal.parent_encounter_nr' rel,0,COALESCE(SUM(parent_encounter_nr>0 AND parent_encounter_nr NOT IN (SELECT encounter_nr FROM care_encounter)),0),COALESCE(SUM(parent_encounter_nr=0),0) FROM care_neonatal
UNION ALL
SELECT 'care_encounter_prescription_notes.prescription_nr' rel,0,COALESCE(SUM(prescription_nr>0 AND prescription_nr NOT IN (SELECT nr FROM care_encounter_prescription)),0),COALESCE(SUM(prescription_nr=0),0) FROM care_encounter_prescription_notes
UNION ALL
SELECT 'care_drg_quicklist.dept_nr' rel,0,COALESCE(SUM(dept_nr>0 AND dept_nr NOT IN (SELECT nr FROM care_department)),0),COALESCE(SUM(dept_nr=0),0) FROM care_drg_quicklist
UNION ALL
SELECT 'care_dutyplan_oncall.dept_nr' rel,0,COALESCE(SUM(dept_nr>0 AND dept_nr NOT IN (SELECT nr FROM care_department)),0),COALESCE(SUM(dept_nr=0),0) FROM care_dutyplan_oncall
UNION ALL
SELECT 'care_encounter_drg_intern.dept_nr' rel,0,COALESCE(SUM(dept_nr>0 AND dept_nr NOT IN (SELECT nr FROM care_department)),0),COALESCE(SUM(dept_nr=0),0) FROM care_encounter_drg_intern
UNION ALL
SELECT 'care_encounter_op.dept_nr' rel,0,COALESCE(SUM(dept_nr>0 AND dept_nr NOT IN (SELECT nr FROM care_department)),0),COALESCE(SUM(dept_nr=0),0) FROM care_encounter_op
UNION ALL
SELECT 'care_encounter_prescription.dept_nr' rel,0,COALESCE(SUM(dept_nr>0 AND dept_nr NOT IN (SELECT nr FROM care_department)),0),COALESCE(SUM(dept_nr=0),0) FROM care_encounter_prescription
UNION ALL
SELECT 'care_encounter_sickconfirm.dept_nr' rel,0,COALESCE(SUM(dept_nr>0 AND dept_nr NOT IN (SELECT nr FROM care_department)),0),COALESCE(SUM(dept_nr=0),0) FROM care_encounter_sickconfirm
UNION ALL
SELECT 'care_med_ordercatalog.dept_nr' rel,0,COALESCE(SUM(dept_nr>0 AND dept_nr NOT IN (SELECT nr FROM care_department)),0),COALESCE(SUM(dept_nr=0),0) FROM care_med_ordercatalog
UNION ALL
SELECT 'care_med_orderlist.dept_nr' rel,0,COALESCE(SUM(dept_nr>0 AND dept_nr NOT IN (SELECT nr FROM care_department)),0),COALESCE(SUM(dept_nr=0),0) FROM care_med_orderlist
UNION ALL
SELECT 'care_news_article.dept_nr' rel,0,COALESCE(SUM(dept_nr>0 AND dept_nr NOT IN (SELECT nr FROM care_department)),0),COALESCE(SUM(dept_nr=0),0) FROM care_news_article
UNION ALL
SELECT 'care_op_med_doc.dept_nr' rel,0,COALESCE(SUM(dept_nr>0 AND dept_nr NOT IN (SELECT nr FROM care_department)),0),COALESCE(SUM(dept_nr=0),0) FROM care_op_med_doc
UNION ALL
SELECT 'care_pharma_ordercatalog.dept_nr' rel,0,COALESCE(SUM(dept_nr>0 AND dept_nr NOT IN (SELECT nr FROM care_department)),0),COALESCE(SUM(dept_nr=0),0) FROM care_pharma_ordercatalog
UNION ALL
SELECT 'care_pharma_orderlist.dept_nr' rel,0,COALESCE(SUM(dept_nr>0 AND dept_nr NOT IN (SELECT nr FROM care_department)),0),COALESCE(SUM(dept_nr=0),0) FROM care_pharma_orderlist
UNION ALL
SELECT 'care_phone.dept_nr' rel,0,COALESCE(SUM(dept_nr>0 AND dept_nr NOT IN (SELECT nr FROM care_department)),0),COALESCE(SUM(dept_nr=0),0) FROM care_phone
UNION ALL
SELECT 'care_room.dept_nr' rel,0,COALESCE(SUM(dept_nr>0 AND dept_nr NOT IN (SELECT nr FROM care_department)),0),COALESCE(SUM(dept_nr=0),0) FROM care_room
UNION ALL
SELECT 'care_tech_repair_done.dept_nr' rel,0,COALESCE(SUM(dept_nr>0 AND dept_nr NOT IN (SELECT nr FROM care_department)),0),COALESCE(SUM(dept_nr=0),0) FROM care_tech_repair_done
UNION ALL
SELECT 'care_test_findings_baclabor.dept_nr' rel,0,COALESCE(SUM(dept_nr>0 AND dept_nr NOT IN (SELECT nr FROM care_department)),0),COALESCE(SUM(dept_nr=0),0) FROM care_test_findings_baclabor
UNION ALL
SELECT 'care_test_findings_patho.dept_nr' rel,0,COALESCE(SUM(dept_nr>0 AND dept_nr NOT IN (SELECT nr FROM care_department)),0),COALESCE(SUM(dept_nr=0),0) FROM care_test_findings_patho
UNION ALL
SELECT 'care_test_findings_radio.dept_nr' rel,0,COALESCE(SUM(dept_nr>0 AND dept_nr NOT IN (SELECT nr FROM care_department)),0),COALESCE(SUM(dept_nr=0),0) FROM care_test_findings_radio
UNION ALL
SELECT 'care_test_request_baclabor.dept_nr' rel,0,COALESCE(SUM(dept_nr>0 AND dept_nr NOT IN (SELECT nr FROM care_department)),0),COALESCE(SUM(dept_nr=0),0) FROM care_test_request_baclabor
UNION ALL
SELECT 'care_test_request_blood.dept_nr' rel,0,COALESCE(SUM(dept_nr>0 AND dept_nr NOT IN (SELECT nr FROM care_department)),0),COALESCE(SUM(dept_nr=0),0) FROM care_test_request_blood
UNION ALL
SELECT 'care_test_request_chemlabor.dept_nr' rel,0,COALESCE(SUM(dept_nr>0 AND dept_nr NOT IN (SELECT nr FROM care_department)),0),COALESCE(SUM(dept_nr=0),0) FROM care_test_request_chemlabor
UNION ALL
SELECT 'care_test_request_patho.dept_nr' rel,0,COALESCE(SUM(dept_nr>0 AND dept_nr NOT IN (SELECT nr FROM care_department)),0),COALESCE(SUM(dept_nr=0),0) FROM care_test_request_patho
UNION ALL
SELECT 'care_test_request_radio.dept_nr' rel,0,COALESCE(SUM(dept_nr>0 AND dept_nr NOT IN (SELECT nr FROM care_department)),0),COALESCE(SUM(dept_nr=0),0) FROM care_test_request_radio
UNION ALL
SELECT 'care_ward.dept_nr' rel,0,COALESCE(SUM(dept_nr>0 AND dept_nr NOT IN (SELECT nr FROM care_department)),0),COALESCE(SUM(dept_nr=0),0) FROM care_ward
UNION ALL
SELECT 'care_encounter.current_dept_nr' rel,0,COALESCE(SUM(current_dept_nr>0 AND current_dept_nr NOT IN (SELECT nr FROM care_department)),0),COALESCE(SUM(current_dept_nr=0),0) FROM care_encounter
UNION ALL
SELECT 'care_encounter.current_ward_nr' rel,0,COALESCE(SUM(current_ward_nr>0 AND current_ward_nr NOT IN (SELECT nr FROM care_ward)),0),COALESCE(SUM(current_ward_nr=0),0) FROM care_encounter
UNION ALL
SELECT 'care_room.ward_nr' rel,0,COALESCE(SUM(ward_nr>0 AND ward_nr NOT IN (SELECT nr FROM care_ward)),0),COALESCE(SUM(ward_nr=0),0) FROM care_room
UNION ALL
SELECT 'care_encounter.insurance_firm_id' rel,0,COALESCE(SUM(insurance_firm_id NOT IN ('','0') AND insurance_firm_id NOT IN (SELECT firm_id FROM care_insurance_firm)),0),COALESCE(SUM(insurance_firm_id IN ('','0')),0) FROM care_encounter
UNION ALL
SELECT 'care_person_insurance.firm_id' rel,0,COALESCE(SUM(firm_id NOT IN ('','0') AND firm_id NOT IN (SELECT firm_id FROM care_insurance_firm)),0),COALESCE(SUM(firm_id IN ('','0')),0) FROM care_person_insurance
UNION ALL
SELECT 'negative keys (must be 0 before unsigned alignment)' rel,0,(SELECT COUNT(*) FROM care_yellow_paper WHERE encounter_nr<0)+(SELECT COUNT(*) FROM care_encounter_appointment WHERE pid<0 OR encounter_nr<0)+(SELECT COUNT(*) FROM care_billing_bill_item WHERE pid<0)+(SELECT COUNT(*) FROM care_img_diagnostic WHERE pid<0 OR encounter_nr<0),0
UNION ALL
SELECT 'discharge before admission (CHECK gate)' rel,0,COUNT(*),0 FROM care_encounter WHERE discharge_date IS NOT NULL AND encounter_date IS NOT NULL AND discharge_date<encounter_date;
