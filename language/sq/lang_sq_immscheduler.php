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

$LDImmSchTitle='Llogaritja e kalendarit të imunizimit të rekomanduar zakonisht';
$LDImmSchFormTitle='Kalendar i imunizimit';
$LDImmSchChildIs='Fëmija juaj është';
$LDImmSchMale='Mashkull';
$LDImmSchFemale='Femër';
$LDImmSchBirthdate='Data e lindjes së fëmijës suaj është';
$LDImmSchSchedule='Kalendar i imunizimit';
$LDImmSchCalculate='Llogarit';
$LDImmSchMonth[1]='Janar';
$LDImmSchMonth[2]='Shkurt';
$LDImmSchMonth[3]='Mars';
$LDImmSchMonth[4]='Prill';
$LDImmSchMonth[5]='Maj';
$LDImmSchMonth[6]='Qershor';
$LDImmSchMonth[7]='Korrik';
$LDImmSchMonth[8]='Gusht';
$LDImmSchMonth[9]='Shtator';
$LDImmSchMonth[10]='Tetor';
$LDImmSchMonth[11]='Nëntor';
$LDImmSchMonth[12]='Dhjetor';

$LDImmSchScheduleLabel['iap2025']='IAP-ACVIP 2025 (Indian Academy of Pediatrics)';
$LDImmSchScheduleLabel['uip']='UIP - India Universal Immunization Programme (qeveritar, falas)';
$LDImmSchScheduleLabel['legacy2003']='Legacy 2003 (kalendari origjinal i plugin-it, IAP rreth vitit 2003)';
$LDImmSchScheduleLabel['tanzania']='Tanzania EPI/IVD - kalendari kombëtar i imunizimit';

$LDImmSchInvalidDate='Data e futur NUK është e vlefshme. Provoni përsëri...';
$LDImmSchWrongBirthDate='Data e gabuar e lindjes';
$LDImmSchHe='Ai';
$LDImmSchShe='Ajo';
$LDImmSchRecommended='Kalendar i imunizimit i rekomanduar për fëmijën tuaj është si më poshtë:';
$LDImmSchScheduleIs='Kalendar:';
$LDImmSchDobIs='Data e lindjes së fëmijës suaj është';
$LDImmSchIsNow='është tani';
$LDImmSchYearsAndMonths='vjeç dhe';
$LDImmSchMonthsOld='muajsh';
$LDImmSchVaccineName='Emri i vaksinës';
$LDImmSchFirstDose='Data e dozës së parë';
$LDImmSchSecondDose='Data e dytë';
$LDImmSchThirdDose='Data e tretë';
$LDImmSchFourthDose='Data e katërt';
$LDImmSchFifthDose='Data e pestë';
$LDImmSchMissed='Nëse keni humbur ndonjërën prej këtyre, ju lutemi konsultohuni pa vonesë me pediatrin e fëmijës suaj';
$LDImmSchRedDates='Datat me <font color=#FF0033>të kuqe</font> do të thonë se kanë kaluar deri sot';
$LDImmSchDoctorFinal='Ju lutemi mbani mend se vendimi i mjekut është përfundimtar. Çdo ndryshim/shtesë e sugjeruar nga mjeku është absolute';
$LDImmSchControversial='Shënim: Disa vaksina janë të diskutueshme dhe për këtë arsye mund të mos jepen fare';
$LDImmSchPrint='Mund ta printoni këtë kalendar duke përdorur butonin e printimit';
$LDImmSchRepeat='Përsërit llogaritjet';
$LDImmSchCreditTitle='Llogaritësi i kalendarit të imunizimit';
$LDImmSchWrittenBy='Shkruar nga Dr. S. B. Bhattacharyya';
$LDImmSchCopyright='&copy; Sudisa Consultancy Services, Faridabad, India &mdash; 2003&ndash;2014';
$LDImmSchContributed='Kontribuar si plugin për Care2X.';
$LDImmSchFormCopyright='&copy; Sudisa - 2004 deri në 2014';

$LDImmSchVaccine['bcg']='BCG';
$LDImmSchVaccine['opv_oral']='OPV (polio oral)';
$LDImmSchVaccine['opv']='OPV';
$LDImmSchVaccine['hepb']='Hepatitis B';
$LDImmSchVaccine['hepb_birth']='Hepatitis B (doza e lindjes)';
$LDImmSchVaccine['dtp']='DTP (DTwP/DTaP)';
$LDImmSchVaccine['dpt']='DPT';
$LDImmSchVaccine['dpt_booster']='DPT përforcuese';
$LDImmSchVaccine['ipv']='IPV (polio me injeksion)';
$LDImmSchVaccine['fipv']='fIPV (IPV fraksionale)';
$LDImmSchVaccine['hib']='Hib';
$LDImmSchVaccine['hib_titre']='HIB Titre';
$LDImmSchVaccine['rotavirus']='Rotavirus';
$LDImmSchVaccine['rotavirus_rotarix']='Rotavirus (Rotarix RV1)';
$LDImmSchVaccine['pcv']='PCV (pneumokoksike)';
$LDImmSchVaccine['influenza']='Influenza';
$LDImmSchVaccine['tcv']='Konjugati i tifos (TCV)';
$LDImmSchVaccine['typhoid']='Typhoid';
$LDImmSchVaccine['mmr']='MMR';
$LDImmSchVaccine['mr']='MR (measles-rubella)';
$LDImmSchVaccine['measles']='Measles';
$LDImmSchVaccine['rubella']='Rubella';
$LDImmSchVaccine['hepa']='Hepatitis A';
$LDImmSchVaccine['varicella']='Varicella (lia e dhenve)';
$LDImmSchVaccine['chicken_pox']='Chicken Pox';
$LDImmSchVaccine['meningitis']='Meningitis';
$LDImmSchVaccine['je']='Japanese encephalitis (rrethet endemike)';
$LDImmSchVaccine['pentavalent_in']='Pentavalent (DPT+HepB+Hib)';
$LDImmSchVaccine['pentavalent_tz']='Pentavalent (DTP-HepB-Hib)';
$LDImmSchVaccine['hpv_girls']='HPV (vajzat)';
$LDImmSchVaccine['hpv_boys']='HPV (djemtë)';
$LDImmSchVaccine['tdap_td']='Tdap / Td';
$LDImmSchVaccine['td']='Td';
$LDImmSchVaccine['tt']='TT';
$LDImmSchVaccine['hepb_booster']='Hepatitis B përforcuese';
$LDImmSchVaccine['opv_booster']='OPV përforcuese';
$LDImmSchVaccine['dt_booster']='DT përforcuese';

$LDImmSchNote['at_birth']='në lindje';
$LDImmSchNote['birth_dose']='doza e lindjes';
$LDImmSchNote['opv0_at_birth']='OPV-0, në lindje';
$LDImmSchNote['within_24h']='brenda 24 orëve';
$LDImmSchNote['within']='brenda';
$LDImmSchNote['hepb_4th_combination']='doza e 4-t lejohet në kombinim';
$LDImmSchNote['booster']='përforcuese';
$LDImmSchNote['booster1_16_18m']='përforcuese 1, 16-18 muaj';
$LDImmSchNote['booster2_4_6y']='përforcuese 2, 4-6 vjeç';
$LDImmSchNote['booster_16_18m']='përforcuese, 16-18 muaj';
$LDImmSchNote['booster_16_24m']='përforcuese, 16-24 muaj';
$LDImmSchNote['booster1_16_24m']='përforcuese 1, 16-24 muaj';
$LDImmSchNote['booster2_5_6y']='përforcuese 2, 5-6 vjeç';
$LDImmSchNote['booster_9_12m']='përforcuese, 9-12 muaj';
$LDImmSchNote['rv1_no_third']='nuk nevojitet për RV1 me 2 doza';
$LDImmSchNote['rotarix_2dose']='seri me 2 doza, pa dozën e javës së 14-të';
$LDImmSchNote['flu_yearly']='pastaj çdo vit deri në 5 vjeç';
$LDImmSchNote['tcv_single']='6-9 muaj, dozë e vetme, pa përforcuese';
$LDImmSchNote['mmr_4_6y']='4-6 vjeç';
$LDImmSchNote['hepa_note']='1 dozë vaksinë e gjallë; e 2-ta në 18-19 muaj nëse është e inaktivizuar';
$LDImmSchNote['varicella_2nd']='18-19 muaj';
$LDImmSchNote['hpv_girls_iap']='dozë e vetme, 9-15 vjeç';
$LDImmSchNote['hpv_boys_1']='doza 1, 9-15 vjeç';
$LDImmSchNote['hpv_boys_2']='doza 2, 6 muaj pas dozës 1';
$LDImmSchNote['tdap_preferred']='Tdap preferohet';
$LDImmSchNote['td_16_18y']='Td ose Tdap, 16-18 vjeç';
$LDImmSchNote['with_mr1']='me MR-1';
$LDImmSchNote['window_9_12m']='9-12 muaj';
$LDImmSchNote['window_16_24m']='16-24 muaj';
$LDImmSchNote['single_dose']='dozë e vetme';
$LDImmSchNote['hepb_approx_1m']='rreth 1 muaj pas dozës 1';
$LDImmSchNote['hepb_approx_6m']='rreth 6 muaj pas dozës 2';
$LDImmSchNote['typhoid_every_3y']='Çdo tre vjet më pas';
$LDImmSchNote['tt_every_10y']='Një herë çdo 10 vjet';
$LDImmSchNote['ipv2_39w']='doza 2 në javën e 39-të, futur në 2025';
$LDImmSchNote['hpv_tz']='dozë e vetme; vajzat që jetojnë me HIV marrin 3 doza';
