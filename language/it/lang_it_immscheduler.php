<?php
/**
* CARE2X Integrated Hospital Information System
* Tabella linguistica italiana: plugin Calcolatore del calendario vaccinale
* (plugins/immune_scheduler/, di Dr. S. B. Bhattacharyya, Sudisa)
*
* define('LANG_FILE','immscheduler.php') nello script chiamante carica
* language/<lang>/lang_<lang>_immscheduler.php tramite
* inc_front_chain_lang.php, con ripiego sulla lingua predefinita.
* I nomi dei vaccini, le note sulle dosi e le etichette dei calendari
* sono array con chiavi; im_sch_schedules.inc memorizza le chiavi.
*/

$LDImmSchTitle='Calcolo del calendario vaccinale comunemente raccomandato';
$LDImmSchFormTitle='Calendario vaccinale';
$LDImmSchChildIs='Il vostro bambino è';
$LDImmSchMale='Maschio';
$LDImmSchFemale='Femmina';
$LDImmSchBirthdate='La data di nascita del vostro bambino è';
$LDImmSchSchedule='Calendario vaccinale';
$LDImmSchCalculate='Calcola';
$LDImmSchMonth[1]='Gennaio';
$LDImmSchMonth[2]='Febbraio';
$LDImmSchMonth[3]='Marzo';
$LDImmSchMonth[4]='Aprile';
$LDImmSchMonth[5]='Maggio';
$LDImmSchMonth[6]='Giugno';
$LDImmSchMonth[7]='Luglio';
$LDImmSchMonth[8]='Agosto';
$LDImmSchMonth[9]='Settembre';
$LDImmSchMonth[10]='Ottobre';
$LDImmSchMonth[11]='Novembre';
$LDImmSchMonth[12]='Dicembre';

$LDImmSchScheduleLabel['iap2025']='IAP-ACVIP 2025 (Indian Academy of Pediatrics)';
$LDImmSchScheduleLabel['uip']='UIP - India Universal Immunization Programme (governativo, gratuito)';
$LDImmSchScheduleLabel['legacy2003']='Legacy 2003 (calendario originale del plugin, IAP circa 2003)';
$LDImmSchScheduleLabel['tanzania']='Tanzania EPI/IVD - calendario vaccinale nazionale';

$LDImmSchInvalidDate='La data inserita NON è valida. Riprovate...';
$LDImmSchWrongBirthDate='Data di nascita errata';
$LDImmSchHe='Lui';
$LDImmSchShe='Lei';
$LDImmSchRecommended='Il calendario vaccinale raccomandato per il vostro bambino è il seguente:';
$LDImmSchScheduleIs='Calendario:';
$LDImmSchDobIs='La data di nascita del vostro bambino è';
$LDImmSchIsNow='ora ha';
$LDImmSchYearsAndMonths='anno/i e';
$LDImmSchMonthsOld='mesi';
$LDImmSchVaccineName='Nome del vaccino';
$LDImmSchFirstDose='Data prevista della prima dose';
$LDImmSchSecondDose='Data prevista della seconda dose';
$LDImmSchThirdDose='Data prevista della terza dose';
$LDImmSchFourthDose='Data prevista della quarta dose';
$LDImmSchFifthDose='Data prevista della quinta dose';
$LDImmSchMissed='Se ne avete saltata qualcuna, consultate senza indugio il pediatra del vostro bambino';
$LDImmSchRedDates='Le date in <font color=#FF0033>rosso</font> significano che sono già trascorse alla data odierna';
$LDImmSchDoctorFinal='Ricordate che la decisione del medico è definitiva. Qualsiasi modifica o aggiunta suggerita dal medico è assoluta';
$LDImmSchControversial='N. B. Alcuni vaccini sono controversi e pertanto potrebbero non essere somministrati affatto';
$LDImmSchPrint='Potete stampare questo calendario utilizzando il pulsante di stampa';
$LDImmSchRepeat='Ripeti i calcoli';
$LDImmSchCreditTitle='Calcolatore del calendario vaccinale';
$LDImmSchWrittenBy='Scritto da Dr. S. B. Bhattacharyya';
$LDImmSchCopyright='&copy; Sudisa Consultancy Services, Faridabad, India &mdash; 2003&ndash;2014';
$LDImmSchContributed='Contribuito come plugin a Care2X.';
$LDImmSchFormCopyright='&copy; Sudisa - 2004 a 2014';

$LDImmSchVaccine['bcg']='BCG';
$LDImmSchVaccine['opv_oral']='OPV (polio orale)';
$LDImmSchVaccine['opv']='OPV';
$LDImmSchVaccine['hepb']='Epatite B';
$LDImmSchVaccine['hepb_birth']='Epatite B (dose alla nascita)';
$LDImmSchVaccine['dtp']='DTP (DTwP/DTaP)';
$LDImmSchVaccine['dpt']='DPT';
$LDImmSchVaccine['dpt_booster']='Richiamo DPT';
$LDImmSchVaccine['ipv']='IPV (polio iniettabile)';
$LDImmSchVaccine['fipv']='fIPV (IPV frazionata)';
$LDImmSchVaccine['hib']='Hib';
$LDImmSchVaccine['hib_titre']='Titolo HIB';
$LDImmSchVaccine['rotavirus']='Rotavirus';
$LDImmSchVaccine['rotavirus_rotarix']='Rotavirus (Rotarix RV1)';
$LDImmSchVaccine['pcv']='PCV (pneumococcico)';
$LDImmSchVaccine['influenza']='Influenza';
$LDImmSchVaccine['tcv']='Coniugato antitifico (TCV)';
$LDImmSchVaccine['typhoid']='Tifo';
$LDImmSchVaccine['mmr']='MMR';
$LDImmSchVaccine['mr']='MR (morbillo-rosolia)';
$LDImmSchVaccine['measles']='Morbillo';
$LDImmSchVaccine['rubella']='Rosolia';
$LDImmSchVaccine['hepa']='Epatite A';
$LDImmSchVaccine['varicella']='Varicella';
$LDImmSchVaccine['chicken_pox']='Varicella';
$LDImmSchVaccine['meningitis']='Meningite';
$LDImmSchVaccine['je']='Encefalite giapponese (distretti endemici)';
$LDImmSchVaccine['pentavalent_in']='Pentavalente (DPT+HepB+Hib)';
$LDImmSchVaccine['pentavalent_tz']='Pentavalente (DTP-HepB-Hib)';
$LDImmSchVaccine['hpv_girls']='HPV (ragazze)';
$LDImmSchVaccine['hpv_boys']='HPV (ragazzi)';
$LDImmSchVaccine['tdap_td']='Tdap / Td';
$LDImmSchVaccine['td']='Td';
$LDImmSchVaccine['tt']='TT';
$LDImmSchVaccine['hepb_booster']='Richiamo epatite B';
$LDImmSchVaccine['opv_booster']='Richiamo OPV';
$LDImmSchVaccine['dt_booster']='Richiamo DT';

$LDImmSchNote['at_birth']='alla nascita';
$LDImmSchNote['birth_dose']='dose alla nascita';
$LDImmSchNote['opv0_at_birth']='OPV-0, alla nascita';
$LDImmSchNote['within_24h']='entro 24 ore';
$LDImmSchNote['within']='entro';
$LDImmSchNote['hepb_4th_combination']='4ª dose consentita in combinazione';
$LDImmSchNote['booster']='richiamo';
$LDImmSchNote['booster1_16_18m']='richiamo 1, 16-18 mesi';
$LDImmSchNote['booster2_4_6y']='richiamo 2, 4-6 anni';
$LDImmSchNote['booster_16_18m']='richiamo, 16-18 mesi';
$LDImmSchNote['booster_16_24m']='richiamo, 16-24 mesi';
$LDImmSchNote['booster1_16_24m']='richiamo 1, 16-24 mesi';
$LDImmSchNote['booster2_5_6y']='richiamo 2, 5-6 anni';
$LDImmSchNote['booster_9_12m']='richiamo, 9-12 mesi';
$LDImmSchNote['rv1_no_third']='non necessaria per RV1 a 2 dosi';
$LDImmSchNote['rotarix_2dose']='ciclo di 2 dosi, nessuna dose a 14 settimane';
$LDImmSchNote['flu_yearly']='poi ogni anno fino a 5 anni';
$LDImmSchNote['tcv_single']='6-9 mesi, dose singola, nessun richiamo';
$LDImmSchNote['mmr_4_6y']='4-6 anni';
$LDImmSchNote['hepa_note']='1 dose di vaccino vivo; 2ª a 18-19 mesi se inattivato';
$LDImmSchNote['varicella_2nd']='18-19 mesi';
$LDImmSchNote['hpv_girls_iap']='dose singola, 9-15 anni';
$LDImmSchNote['hpv_boys_1']='dose 1, 9-15 anni';
$LDImmSchNote['hpv_boys_2']='dose 2, 6 mesi dopo la dose 1';
$LDImmSchNote['tdap_preferred']='Tdap preferita';
$LDImmSchNote['td_16_18y']='Td o Tdap, 16-18 anni';
$LDImmSchNote['with_mr1']='con MR-1';
$LDImmSchNote['window_9_12m']='9-12 mesi';
$LDImmSchNote['window_16_24m']='16-24 mesi';
$LDImmSchNote['single_dose']='dose singola';
$LDImmSchNote['hepb_approx_1m']='circa 1 mese dopo la dose 1';
$LDImmSchNote['hepb_approx_6m']='circa 6 mesi dopo la dose 2';
$LDImmSchNote['typhoid_every_3y']='Successivamente ogni tre anni';
$LDImmSchNote['tt_every_10y']='Una volta ogni 10 anni';
$LDImmSchNote['ipv2_39w']='dose 2 a 39 settimane, introdotta nel 2025';
$LDImmSchNote['hpv_tz']='dose singola; le ragazze che vivono con l\'HIV ricevono 3 dosi';
