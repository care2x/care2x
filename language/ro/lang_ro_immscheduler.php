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

$LDImmSchTitle='Calcularea schemei de imunizare recomandate în mod obișnuit';
$LDImmSchFormTitle='Schema de imunizare';
$LDImmSchChildIs='Copilul dumneavoastră este de sex';
$LDImmSchMale='Masculin';
$LDImmSchFemale='Feminin';
$LDImmSchBirthdate='Data nașterii copilului dumneavoastră este';
$LDImmSchSchedule='Schema de imunizare';
$LDImmSchCalculate='Calculează';
$LDImmSchMonth[1]='Ianuarie';
$LDImmSchMonth[2]='Februarie';
$LDImmSchMonth[3]='Martie';
$LDImmSchMonth[4]='Aprilie';
$LDImmSchMonth[5]='Mai';
$LDImmSchMonth[6]='Iunie';
$LDImmSchMonth[7]='Iulie';
$LDImmSchMonth[8]='August';
$LDImmSchMonth[9]='Septembrie';
$LDImmSchMonth[10]='Octombrie';
$LDImmSchMonth[11]='Noiembrie';
$LDImmSchMonth[12]='Decembrie';

$LDImmSchScheduleLabel['iap2025']='IAP-ACVIP 2025 (Academia Indiană de Pediatrie)';
$LDImmSchScheduleLabel['uip']='UIP - Programul Universal de Imunizare din India (guvernamental, gratuit)';
$LDImmSchScheduleLabel['legacy2003']='Versiunea veche 2003 (schema inițială a modulului, IAP circa 2003)';
$LDImmSchScheduleLabel['tanzania']='Tanzania EPI/IVD - schema națională de imunizare';

$LDImmSchInvalidDate='Data introdusă NU este validă. Încercați din nou...';
$LDImmSchWrongBirthDate='Dată de naștere incorectă';
$LDImmSchHe='El';
$LDImmSchShe='Ea';
$LDImmSchRecommended='Schema de imunizare recomandată pentru copilul dumneavoastră este următoarea:';
$LDImmSchScheduleIs='Schema:';
$LDImmSchDobIs='Data nașterii copilului dumneavoastră este';
$LDImmSchIsNow='are acum';
$LDImmSchYearsAndMonths='an(i) și';
$LDImmSchMonthsOld='luni';
$LDImmSchVaccineName='Numele vaccinului';
$LDImmSchFirstDose='Data scadentă pentru prima doză';
$LDImmSchSecondDose='Data scadentă pentru a doua doză';
$LDImmSchThirdDose='Data scadentă pentru a treia doză';
$LDImmSchFourthDose='Data scadentă pentru a patra doză';
$LDImmSchFifthDose='Data scadentă pentru a cincea doză';
$LDImmSchMissed='Dacă ați omis oricare dintre acestea, consultați fără întârziere medicul pediatru al copilului dumneavoastră';
$LDImmSchRedDates='Datele cu <font color=#FF0033>roșu</font> înseamnă că au trecut deja până astăzi';
$LDImmSchDoctorFinal='Vă rugăm să rețineți că decizia medicului este definitivă. Orice modificări/adăugări recomandate de medic sunt absolute';
$LDImmSchControversial='N. B. Anumite vaccinuri sunt controversate și, prin urmare, este posibil să nu fie administrate deloc';
$LDImmSchPrint='Puteți imprima această schemă folosind butonul de imprimare';
$LDImmSchRepeat='Repetă calculele';
$LDImmSchCreditTitle='Calculator pentru schema de imunizare';
$LDImmSchWrittenBy='Scris de Dr. S. B. Bhattacharyya';
$LDImmSchCopyright='&copy; Sudisa Consultancy Services, Faridabad, India &mdash; 2003&ndash;2014';
$LDImmSchContributed='Contribuit ca modul la Care2X.';
$LDImmSchFormCopyright='&copy; Sudisa - 2004 to 2014';

$LDImmSchVaccine['bcg']='BCG';
$LDImmSchVaccine['opv_oral']='OPV (antipoliomielitic oral)';
$LDImmSchVaccine['opv']='OPV';
$LDImmSchVaccine['hepb']='Hepatita B';
$LDImmSchVaccine['hepb_birth']='Hepatita B (doză la naștere)';
$LDImmSchVaccine['dtp']='DTP (DTwP/DTaP)';
$LDImmSchVaccine['dpt']='DPT';
$LDImmSchVaccine['dpt_booster']='DPT rapel';
$LDImmSchVaccine['ipv']='IPV (antipoliomielitic injectabil)';
$LDImmSchVaccine['fipv']='fIPV (IPV fracționat)';
$LDImmSchVaccine['hib']='Hib';
$LDImmSchVaccine['hib_titre']='Titru Hib';
$LDImmSchVaccine['rotavirus']='Rotavirus';
$LDImmSchVaccine['rotavirus_rotarix']='Rotavirus (Rotarix RV1)';
$LDImmSchVaccine['pcv']='PCV (pneumococic)';
$LDImmSchVaccine['influenza']='Gripă';
$LDImmSchVaccine['tcv']='Conjugat tifoidic (TCV)';
$LDImmSchVaccine['typhoid']='Febră tifoidă';
$LDImmSchVaccine['mmr']='MMR';
$LDImmSchVaccine['mr']='MR (rujeolă-rubeolă)';
$LDImmSchVaccine['measles']='Rujeolă';
$LDImmSchVaccine['rubella']='Rubeolă';
$LDImmSchVaccine['hepa']='Hepatita A';
$LDImmSchVaccine['varicella']='Varicelă (vărsat de vânt)';
$LDImmSchVaccine['chicken_pox']='Vărsat de vânt';
$LDImmSchVaccine['meningitis']='Meningită';
$LDImmSchVaccine['je']='Encefalită japoneză (districte endemice)';
$LDImmSchVaccine['pentavalent_in']='Pentavalent (DPT+HepB+Hib)';
$LDImmSchVaccine['pentavalent_tz']='Pentavalent (DTP-HepB-Hib)';
$LDImmSchVaccine['hpv_girls']='HPV (fete)';
$LDImmSchVaccine['hpv_boys']='HPV (băieți)';
$LDImmSchVaccine['tdap_td']='Tdap / Td';
$LDImmSchVaccine['td']='Td';
$LDImmSchVaccine['tt']='TT';
$LDImmSchVaccine['hepb_booster']='Hepatita B rapel';
$LDImmSchVaccine['opv_booster']='OPV rapel';
$LDImmSchVaccine['dt_booster']='DT rapel';

$LDImmSchNote['at_birth']='la naștere';
$LDImmSchNote['birth_dose']='doză la naștere';
$LDImmSchNote['opv0_at_birth']='OPV-0, la naștere';
$LDImmSchNote['within_24h']='în termen de 24 de ore';
$LDImmSchNote['within']='în termen de';
$LDImmSchNote['hepb_4th_combination']='a 4-a doză permisă în combinație';
$LDImmSchNote['booster']='rapel';
$LDImmSchNote['booster1_16_18m']='rapel 1, 16-18 luni';
$LDImmSchNote['booster2_4_6y']='rapel 2, 4-6 ani';
$LDImmSchNote['booster_16_18m']='rapel, 16-18 luni';
$LDImmSchNote['booster_16_24m']='rapel, 16-24 luni';
$LDImmSchNote['booster1_16_24m']='rapel 1, 16-24 luni';
$LDImmSchNote['booster2_5_6y']='rapel 2, 5-6 ani';
$LDImmSchNote['booster_9_12m']='rapel, 9-12 luni';
$LDImmSchNote['rv1_no_third']='nu este necesară pentru RV1 cu 2 doze';
$LDImmSchNote['rotarix_2dose']='serie cu 2 doze, fără doză la 14 săptămâni';
$LDImmSchNote['flu_yearly']='apoi anual până la 5 ani';
$LDImmSchNote['tcv_single']='6-9 luni, doză unică, fără rapel';
$LDImmSchNote['mmr_4_6y']='4-6 ani';
$LDImmSchNote['hepa_note']='1 doză de vaccin viu; a 2-a la 18-19 luni dacă este inactivat';
$LDImmSchNote['varicella_2nd']='18-19 luni';
$LDImmSchNote['hpv_girls_iap']='doză unică, 9-15 ani';
$LDImmSchNote['hpv_boys_1']='doza 1, 9-15 ani';
$LDImmSchNote['hpv_boys_2']='doza 2, la 6 luni după doza 1';
$LDImmSchNote['tdap_preferred']='Tdap preferat';
$LDImmSchNote['td_16_18y']='Td sau Tdap, 16-18 ani';
$LDImmSchNote['with_mr1']='cu MR-1';
$LDImmSchNote['window_9_12m']='9-12 luni';
$LDImmSchNote['window_16_24m']='16-24 luni';
$LDImmSchNote['single_dose']='doză unică';
$LDImmSchNote['hepb_approx_1m']='aproximativ 1 lună după doza 1';
$LDImmSchNote['hepb_approx_6m']='aproximativ 6 luni după doza 2';
$LDImmSchNote['typhoid_every_3y']='Apoi o dată la trei ani';
$LDImmSchNote['tt_every_10y']='O dată la 10 ani';
$LDImmSchNote['ipv2_39w']='doza 2 la 39 de săptămâni, introdusă în 2025';
$LDImmSchNote['hpv_tz']='doză unică; fetele care trăiesc cu HIV primesc 3 doze';
