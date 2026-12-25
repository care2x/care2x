<?php
/**
* CARE2X Integrated Hospital Information System
* Sprachdatei: Plugin zur Berechnung des Impfplans
* (plugins/immune_scheduler/, von Dr. S. B. Bhattacharyya, Sudisa)
*
* define('LANG_FILE','immscheduler.php') im aufrufenden Skript lädt
* language/<lang>/lang_<lang>_immscheduler.php über
* inc_front_chain_lang.php, mit Rückgriff auf die Standardsprache.
* Impfstoffnamen, Anmerkungen zu den Dosen und Bezeichnungen der
* Impfpläne sind Arrays mit Schlüsseln; im_sch_schedules.inc speichert
* die Schlüssel.
*/

$LDImmSchTitle='Berechnung des allgemein empfohlenen Impfplans';
$LDImmSchFormTitle='Impfplan';
$LDImmSchChildIs='Ihr Kind ist';
$LDImmSchMale='männlich';
$LDImmSchFemale='weiblich';
$LDImmSchBirthdate='Das Geburtsdatum Ihres Kindes ist';
$LDImmSchSchedule='Impfplan';
$LDImmSchCalculate='Berechnen';
$LDImmSchMonth[1]='Januar';
$LDImmSchMonth[2]='Februar';
$LDImmSchMonth[3]='März';
$LDImmSchMonth[4]='April';
$LDImmSchMonth[5]='Mai';
$LDImmSchMonth[6]='Juni';
$LDImmSchMonth[7]='Juli';
$LDImmSchMonth[8]='August';
$LDImmSchMonth[9]='September';
$LDImmSchMonth[10]='Oktober';
$LDImmSchMonth[11]='November';
$LDImmSchMonth[12]='Dezember';

$LDImmSchScheduleLabel['iap2025']='IAP-ACVIP 2025 (Indian Academy of Pediatrics)';
$LDImmSchScheduleLabel['uip']='UIP - India Universal Immunization Programme (staatlich, kostenlos)';
$LDImmSchScheduleLabel['legacy2003']='Legacy 2003 (ursprünglicher Impfplan des Plugins, IAP um 2003)';
$LDImmSchScheduleLabel['tanzania']='Tanzania EPI/IVD - nationaler Impfplan';

$LDImmSchInvalidDate='Das eingegebene Datum ist NICHT gültig. Bitte versuchen Sie es erneut...';
$LDImmSchWrongBirthDate='Falsches Geburtsdatum';
$LDImmSchHe='Er';
$LDImmSchShe='Sie';
$LDImmSchRecommended='Der empfohlene Impfplan für Ihr Kind lautet wie folgt:';
$LDImmSchScheduleIs='Impfplan:';
$LDImmSchDobIs='Das Geburtsdatum Ihres Kindes ist';
$LDImmSchIsNow='ist jetzt';
$LDImmSchYearsAndMonths='Jahr(e) und';
$LDImmSchMonthsOld='Monate alt';
$LDImmSchVaccineName='Name des Impfstoffs';
$LDImmSchFirstDose='Fälligkeitsdatum der ersten Dosis';
$LDImmSchSecondDose='Fälligkeitsdatum der zweiten Dosis';
$LDImmSchThirdDose='Fälligkeitsdatum der dritten Dosis';
$LDImmSchFourthDose='Fälligkeitsdatum der vierten Dosis';
$LDImmSchFifthDose='Fälligkeitsdatum der fünften Dosis';
$LDImmSchMissed='Wenn Sie eine dieser Impfungen versäumt haben, wenden Sie sich bitte unverzüglich an den Kinderarzt Ihres Kindes';
$LDImmSchRedDates='Die Daten in <font color=#FF0033>Rot</font> bedeuten, dass sie zum heutigen Zeitpunkt bereits verstrichen sind';
$LDImmSchDoctorFinal='Bitte beachten Sie, dass die Entscheidung des Arztes endgültig ist. Alle vom Arzt vorgeschlagenen Änderungen/Ergänzungen sind verbindlich';
$LDImmSchControversial='Hinweis: Bestimmte Impfstoffe sind umstritten und werden daher möglicherweise gar nicht gegeben';
$LDImmSchPrint='Sie können diesen Impfplan über die Schaltfläche zum Drucken ausdrucken';
$LDImmSchRepeat='Berechnung wiederholen';
$LDImmSchCreditTitle='Impfplan-Rechner';
$LDImmSchWrittenBy='Geschrieben von Dr. S. B. Bhattacharyya';
$LDImmSchCopyright='&copy; Sudisa Consultancy Services, Faridabad, Indien &mdash; 2003&ndash;2014';
$LDImmSchContributed='Als Plugin zu Care2X beigetragen.';
$LDImmSchFormCopyright='&copy; Sudisa - 2004 bis 2014';

$LDImmSchVaccine['bcg']='BCG';
$LDImmSchVaccine['opv_oral']='OPV (orale Polioimpfung)';
$LDImmSchVaccine['opv']='OPV';
$LDImmSchVaccine['hepb']='Hepatitis B';
$LDImmSchVaccine['hepb_birth']='Hepatitis B (Geburtsdosis)';
$LDImmSchVaccine['dtp']='DTP (DTwP/DTaP)';
$LDImmSchVaccine['dpt']='DPT';
$LDImmSchVaccine['dpt_booster']='DPT-Auffrischimpfung';
$LDImmSchVaccine['ipv']='IPV (injizierbare Polioimpfung)';
$LDImmSchVaccine['fipv']='fIPV (fraktionierte IPV)';
$LDImmSchVaccine['hib']='Hib';
$LDImmSchVaccine['hib_titre']='Hib-Titer';
$LDImmSchVaccine['rotavirus']='Rotavirus';
$LDImmSchVaccine['rotavirus_rotarix']='Rotavirus (Rotarix RV1)';
$LDImmSchVaccine['pcv']='PCV (Pneumokokken)';
$LDImmSchVaccine['influenza']='Influenza';
$LDImmSchVaccine['tcv']='Typhus-Konjugatimpfstoff (TCV)';
$LDImmSchVaccine['typhoid']='Typhus';
$LDImmSchVaccine['mmr']='MMR';
$LDImmSchVaccine['mr']='MR (Masern-Röteln)';
$LDImmSchVaccine['measles']='Masern';
$LDImmSchVaccine['rubella']='Röteln';
$LDImmSchVaccine['hepa']='Hepatitis A';
$LDImmSchVaccine['varicella']='Varizellen (Windpocken)';
$LDImmSchVaccine['chicken_pox']='Windpocken';
$LDImmSchVaccine['meningitis']='Meningitis';
$LDImmSchVaccine['je']='Japanische Enzephalitis (endemische Distrikte)';
$LDImmSchVaccine['pentavalent_in']='Pentavalentimpfstoff (DPT+HepB+Hib)';
$LDImmSchVaccine['pentavalent_tz']='Pentavalentimpfstoff (DTP-HepB-Hib)';
$LDImmSchVaccine['hpv_girls']='HPV (Mädchen)';
$LDImmSchVaccine['hpv_boys']='HPV (Jungen)';
$LDImmSchVaccine['tdap_td']='Tdap / Td';
$LDImmSchVaccine['td']='Td';
$LDImmSchVaccine['tt']='TT';
$LDImmSchVaccine['hepb_booster']='Hepatitis-B-Auffrischimpfung';
$LDImmSchVaccine['opv_booster']='OPV-Auffrischimpfung';
$LDImmSchVaccine['dt_booster']='DT-Auffrischimpfung';

$LDImmSchNote['at_birth']='bei der Geburt';
$LDImmSchNote['birth_dose']='Geburtsdosis';
$LDImmSchNote['opv0_at_birth']='OPV-0, bei der Geburt';
$LDImmSchNote['within_24h']='innerhalb von 24 Stunden';
$LDImmSchNote['within']='innerhalb von';
$LDImmSchNote['hepb_4th_combination']='4. Dosis in Kombination zulässig';
$LDImmSchNote['booster']='Auffrischimpfung';
$LDImmSchNote['booster1_16_18m']='Auffrischimpfung 1, 16-18 Monate';
$LDImmSchNote['booster2_4_6y']='Auffrischimpfung 2, 4-6 Jahre';
$LDImmSchNote['booster_16_18m']='Auffrischimpfung, 16-18 Monate';
$LDImmSchNote['booster_16_24m']='Auffrischimpfung, 16-24 Monate';
$LDImmSchNote['booster1_16_24m']='Auffrischimpfung 1, 16-24 Monate';
$LDImmSchNote['booster2_5_6y']='Auffrischimpfung 2, 5-6 Jahre';
$LDImmSchNote['booster_9_12m']='Auffrischimpfung, 9-12 Monate';
$LDImmSchNote['rv1_no_third']='für RV1 mit 2 Dosen nicht erforderlich';
$LDImmSchNote['rotarix_2dose']='Serie mit 2 Dosen, keine Dosis in der 14. Woche';
$LDImmSchNote['flu_yearly']='danach jährlich bis zum Alter von 5 Jahren';
$LDImmSchNote['tcv_single']='6-9 Monate, Einzeldosis, keine Auffrischimpfung';
$LDImmSchNote['mmr_4_6y']='4-6 Jahre';
$LDImmSchNote['hepa_note']='1 Dosis Lebendimpfstoff; 2. Dosis mit 18-19 Monaten, wenn inaktiviert';
$LDImmSchNote['varicella_2nd']='18-19 Monate';
$LDImmSchNote['hpv_girls_iap']='Einzeldosis, 9-15 Jahre';
$LDImmSchNote['hpv_boys_1']='Dosis 1, 9-15 Jahre';
$LDImmSchNote['hpv_boys_2']='Dosis 2, 6 Monate nach Dosis 1';
$LDImmSchNote['tdap_preferred']='Tdap bevorzugt';
$LDImmSchNote['td_16_18y']='Td oder Tdap, 16-18 Jahre';
$LDImmSchNote['with_mr1']='mit MR-1';
$LDImmSchNote['window_9_12m']='9-12 Monate';
$LDImmSchNote['window_16_24m']='16-24 Monate';
$LDImmSchNote['single_dose']='Einzeldosis';
$LDImmSchNote['hepb_approx_1m']='ca. 1 Monat nach Dosis 1';
$LDImmSchNote['hepb_approx_6m']='ca. 6 Monate nach Dosis 2';
$LDImmSchNote['typhoid_every_3y']='Danach alle drei Jahre';
$LDImmSchNote['tt_every_10y']='Einmal alle 10 Jahre';
$LDImmSchNote['ipv2_39w']='Dosis 2 in der 39. Woche, eingeführt 2025';
$LDImmSchNote['hpv_tz']='Einzeldosis; Mädchen, die mit HIV leben, erhalten 3 Dosen';
