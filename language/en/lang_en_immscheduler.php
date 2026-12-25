<?php
/**
* CARE2X Integrated Hospital Information System
* Language table: Immunisation Schedule Calculator plugin
* (plugins/immune_scheduler/, by Dr. S. B. Bhattacharyya, Sudisa)
*
* define('LANG_FILE','immscheduler.php') in the calling script loads
* language/<lang>/lang_<lang>_immscheduler.php via
* inc_front_chain_lang.php, falling back to the default language.
* Vaccine names, dose notes and schedule labels are keyed arrays;
* im_sch_schedules.inc stores the keys.
*/

$LDImmSchTitle='Calculating the Commonly Recommended Immunisation Schedule';
$LDImmSchFormTitle='Immunisation Schedule';
$LDImmSchChildIs='Your child is a';
$LDImmSchMale='Male';
$LDImmSchFemale='Female';
$LDImmSchBirthdate='Your child\'s birthdate is';
$LDImmSchSchedule='Immunisation schedule';
$LDImmSchCalculate='Calculate';
$LDImmSchMonth[1]='January';
$LDImmSchMonth[2]='February';
$LDImmSchMonth[3]='March';
$LDImmSchMonth[4]='April';
$LDImmSchMonth[5]='May';
$LDImmSchMonth[6]='June';
$LDImmSchMonth[7]='July';
$LDImmSchMonth[8]='August';
$LDImmSchMonth[9]='September';
$LDImmSchMonth[10]='October';
$LDImmSchMonth[11]='November';
$LDImmSchMonth[12]='December';

$LDImmSchScheduleLabel['iap2025']='IAP-ACVIP 2025 (Indian Academy of Pediatrics)';
$LDImmSchScheduleLabel['uip']='UIP - India Universal Immunization Programme (government, free)';
$LDImmSchScheduleLabel['legacy2003']='Legacy 2003 (original plugin schedule, IAP circa 2003)';
$LDImmSchScheduleLabel['tanzania']='Tanzania EPI/IVD - national immunisation schedule';

$LDImmSchInvalidDate='The date entered is NOT a valid one. Try again...';
$LDImmSchWrongBirthDate='Wrong Birth Date';
$LDImmSchHe='He';
$LDImmSchShe='She';
$LDImmSchRecommended='The recommended immunisation schedule of your child is as follows:';
$LDImmSchScheduleIs='Schedule:';
$LDImmSchDobIs='Your child\'s date of birth is';
$LDImmSchIsNow='is now';
$LDImmSchYearsAndMonths='year(s) and';
$LDImmSchMonthsOld='months old';
$LDImmSchVaccineName='Vaccine Name';
$LDImmSchFirstDose='First Dose Due Date';
$LDImmSchSecondDose='Second Due Date';
$LDImmSchThirdDose='Third Due Date';
$LDImmSchFourthDose='Fourth Due Date';
$LDImmSchFifthDose='Fifth Due Date';
$LDImmSchMissed='If you have missed any of these, please consult your child\'s paediatrician without delay';
$LDImmSchRedDates='The dates in <font color=#FF0033>red</font> mean they have elapsed as on today';
$LDImmSchDoctorFinal='Please remember that the doctor\'s decision is final. Any alterations/additions suggested by the doctor is absolute';
$LDImmSchControversial='N. B. Certain vaccines are controversial and therefore may not be given at all';
$LDImmSchPrint='You may print out this schedule by using the print button';
$LDImmSchRepeat='Repeat Calculations';
$LDImmSchCreditTitle='Immunisation Schedule Calculator';
$LDImmSchWrittenBy='Written by Dr. S. B. Bhattacharyya';
$LDImmSchCopyright='&copy; Sudisa Consultancy Services, Faridabad, India &mdash; 2003&ndash;2014';
$LDImmSchContributed='Contributed as a plugin to Care2X.';
$LDImmSchFormCopyright='&copy; Sudisa - 2004 to 2014';

$LDImmSchVaccine['bcg']='BCG';
$LDImmSchVaccine['opv_oral']='OPV (oral polio)';
$LDImmSchVaccine['opv']='OPV';
$LDImmSchVaccine['hepb']='Hepatitis B';
$LDImmSchVaccine['hepb_birth']='Hepatitis B (birth dose)';
$LDImmSchVaccine['dtp']='DTP (DTwP/DTaP)';
$LDImmSchVaccine['dpt']='DPT';
$LDImmSchVaccine['dpt_booster']='DPT booster';
$LDImmSchVaccine['ipv']='IPV (injectable polio)';
$LDImmSchVaccine['fipv']='fIPV (fractional IPV)';
$LDImmSchVaccine['hib']='Hib';
$LDImmSchVaccine['hib_titre']='HIB Titre';
$LDImmSchVaccine['rotavirus']='Rotavirus';
$LDImmSchVaccine['rotavirus_rotarix']='Rotavirus (Rotarix RV1)';
$LDImmSchVaccine['pcv']='PCV (pneumococcal)';
$LDImmSchVaccine['influenza']='Influenza';
$LDImmSchVaccine['tcv']='Typhoid conjugate (TCV)';
$LDImmSchVaccine['typhoid']='Typhoid';
$LDImmSchVaccine['mmr']='MMR';
$LDImmSchVaccine['mr']='MR (measles-rubella)';
$LDImmSchVaccine['measles']='Measles';
$LDImmSchVaccine['rubella']='Rubella';
$LDImmSchVaccine['hepa']='Hepatitis A';
$LDImmSchVaccine['varicella']='Varicella (chicken pox)';
$LDImmSchVaccine['chicken_pox']='Chicken Pox';
$LDImmSchVaccine['meningitis']='Meningitis';
$LDImmSchVaccine['je']='Japanese encephalitis (endemic districts)';
$LDImmSchVaccine['pentavalent_in']='Pentavalent (DPT+HepB+Hib)';
$LDImmSchVaccine['pentavalent_tz']='Pentavalent (DTP-HepB-Hib)';
$LDImmSchVaccine['hpv_girls']='HPV (girls)';
$LDImmSchVaccine['hpv_boys']='HPV (boys)';
$LDImmSchVaccine['tdap_td']='Tdap / Td';
$LDImmSchVaccine['td']='Td';
$LDImmSchVaccine['tt']='TT';
$LDImmSchVaccine['hepb_booster']='Hepatitis B booster';
$LDImmSchVaccine['opv_booster']='OPV booster';
$LDImmSchVaccine['dt_booster']='DT booster';

$LDImmSchNote['at_birth']='at birth';
$LDImmSchNote['birth_dose']='birth dose';
$LDImmSchNote['opv0_at_birth']='OPV-0, at birth';
$LDImmSchNote['within_24h']='within 24 hours';
$LDImmSchNote['within']='within';
$LDImmSchNote['hepb_4th_combination']='4th dose permitted in combination';
$LDImmSchNote['booster']='booster';
$LDImmSchNote['booster1_16_18m']='booster 1, 16-18 months';
$LDImmSchNote['booster2_4_6y']='booster 2, 4-6 years';
$LDImmSchNote['booster_16_18m']='booster, 16-18 months';
$LDImmSchNote['booster_16_24m']='booster, 16-24 months';
$LDImmSchNote['booster1_16_24m']='booster 1, 16-24 months';
$LDImmSchNote['booster2_5_6y']='booster 2, 5-6 years';
$LDImmSchNote['booster_9_12m']='booster, 9-12 months';
$LDImmSchNote['rv1_no_third']='not needed for 2-dose RV1';
$LDImmSchNote['rotarix_2dose']='2-dose series, no 14-week dose';
$LDImmSchNote['flu_yearly']='then yearly until 5 years';
$LDImmSchNote['tcv_single']='6-9 months, single dose, no booster';
$LDImmSchNote['mmr_4_6y']='4-6 years';
$LDImmSchNote['hepa_note']='1 dose live vaccine; 2nd at 18-19 months if inactivated';
$LDImmSchNote['varicella_2nd']='18-19 months';
$LDImmSchNote['hpv_girls_iap']='single dose, 9-15 years';
$LDImmSchNote['hpv_boys_1']='dose 1, 9-15 years';
$LDImmSchNote['hpv_boys_2']='dose 2, 6 months after dose 1';
$LDImmSchNote['tdap_preferred']='Tdap preferred';
$LDImmSchNote['td_16_18y']='Td or Tdap, 16-18 years';
$LDImmSchNote['with_mr1']='with MR-1';
$LDImmSchNote['window_9_12m']='9-12 months';
$LDImmSchNote['window_16_24m']='16-24 months';
$LDImmSchNote['single_dose']='single dose';
$LDImmSchNote['hepb_approx_1m']='approx. 1 month after dose 1';
$LDImmSchNote['hepb_approx_6m']='approx. 6 months after dose 2';
$LDImmSchNote['typhoid_every_3y']='Every three years thereafter';
$LDImmSchNote['tt_every_10y']='Once every 10 years';
$LDImmSchNote['ipv2_39w']='dose 2 at 39 weeks, introduced 2025';
$LDImmSchNote['hpv_tz']='single dose; girls living with HIV receive 3 doses';
