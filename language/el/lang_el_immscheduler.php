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

$LDImmSchTitle='Υπολογισμός του συνήθως συνιστώμενου προγράμματος εμβολιασμού';
$LDImmSchFormTitle='Πρόγραμμα εμβολιασμού';
$LDImmSchChildIs='Το παιδί σας είναι';
$LDImmSchMale='αγόρι';
$LDImmSchFemale='κορίτσι';
$LDImmSchBirthdate='Η ημερομηνία γέννησης του παιδιού σας είναι';
$LDImmSchSchedule='Πρόγραμμα εμβολιασμού';
$LDImmSchCalculate='Υπολογισμός';
$LDImmSchMonth[1]='Ιανουάριος';
$LDImmSchMonth[2]='Φεβρουάριος';
$LDImmSchMonth[3]='Μάρτιος';
$LDImmSchMonth[4]='Απρίλιος';
$LDImmSchMonth[5]='Μάιος';
$LDImmSchMonth[6]='Ιούνιος';
$LDImmSchMonth[7]='Ιούλιος';
$LDImmSchMonth[8]='Αύγουστος';
$LDImmSchMonth[9]='Σεπτέμβριος';
$LDImmSchMonth[10]='Οκτώβριος';
$LDImmSchMonth[11]='Νοέμβριος';
$LDImmSchMonth[12]='Δεκέμβριος';

$LDImmSchScheduleLabel['iap2025']='IAP-ACVIP 2025 (Ινδική Ακαδημία Παιδιατρικής)';
$LDImmSchScheduleLabel['uip']='UIP - Καθολικό Πρόγραμμα Εμβολιασμού της Ινδίας (κυβερνητικό, δωρεάν)';
$LDImmSchScheduleLabel['legacy2003']='Παλαιό 2003 (αρχικό πρόγραμμα του πρόσθετου, IAP περίπου 2003)';
$LDImmSchScheduleLabel['tanzania']='Τανζανία EPI/IVD - εθνικό πρόγραμμα εμβολιασμού';

$LDImmSchInvalidDate='Η ημερομηνία που εισαγάγατε ΔΕΝ είναι έγκυρη. Δοκιμάστε ξανά...';
$LDImmSchWrongBirthDate='Λάθος ημερομηνία γέννησης';
$LDImmSchHe='Αυτός';
$LDImmSchShe='Αυτή';
$LDImmSchRecommended='Το συνιστώμενο πρόγραμμα εμβολιασμού του παιδιού σας είναι το εξής:';
$LDImmSchScheduleIs='Πρόγραμμα:';
$LDImmSchDobIs='Η ημερομηνία γέννησης του παιδιού σας είναι';
$LDImmSchIsNow='είναι τώρα';
$LDImmSchYearsAndMonths='έτους/ετών και';
$LDImmSchMonthsOld='μηνών';
$LDImmSchVaccineName='Ονομασία εμβολίου';
$LDImmSchFirstDose='Ημερομηνία πρώτης δόσης';
$LDImmSchSecondDose='Ημερομηνία δεύτερης δόσης';
$LDImmSchThirdDose='Ημερομηνία τρίτης δόσης';
$LDImmSchFourthDose='Ημερομηνία τέταρτης δόσης';
$LDImmSchFifthDose='Ημερομηνία πέμπτης δόσης';
$LDImmSchMissed='Εάν έχετε χάσει κάποια από αυτές, συμβουλευτείτε χωρίς καθυστέρηση τον παιδίατρο του παιδιού σας';
$LDImmSchRedDates='Οι ημερομηνίες με <font color=#FF0033>κόκκινο</font> σημαίνουν ότι έχουν παρέλθει μέχρι σήμερα';
$LDImmSchDoctorFinal='Παρακαλώ θυμηθείτε ότι η απόφαση του γιατρού είναι τελική. Οποιεσδήποτε αλλαγές/προσθήκες προτείνει ο γιατρός ισχύουν απόλυτα';
$LDImmSchControversial='Σημ.: Ορισμένα εμβόλια είναι αμφιλεγόμενα και επομένως ενδέχεται να μην χορηγηθούν καθόλου';
$LDImmSchPrint='Μπορείτε να εκτυπώσετε αυτό το πρόγραμμα χρησιμοποιώντας το κουμπί εκτύπωσης';
$LDImmSchRepeat='Επανάληψη υπολογισμών';
$LDImmSchCreditTitle='Υπολογιστής προγράμματος εμβολιασμού';
$LDImmSchWrittenBy='Συγγραφέας: Dr. S. B. Bhattacharyya';
$LDImmSchCopyright='&copy; Sudisa Consultancy Services, Faridabad, Ινδία &mdash; 2003&ndash;2014';
$LDImmSchContributed='Προσφέρθηκε ως πρόσθετο στο Care2X.';
$LDImmSchFormCopyright='&copy; Sudisa - 2004 έως 2014';

$LDImmSchVaccine['bcg']='BCG';
$LDImmSchVaccine['opv_oral']='OPV (από του στόματος κατά της πολιομυελίτιδας)';
$LDImmSchVaccine['opv']='OPV';
$LDImmSchVaccine['hepb']='Ηπατίτιδα B';
$LDImmSchVaccine['hepb_birth']='Ηπατίτιδα B (δόση γέννησης)';
$LDImmSchVaccine['dtp']='DTP (DTwP/DTaP)';
$LDImmSchVaccine['dpt']='DPT';
$LDImmSchVaccine['dpt_booster']='DPT αναμνηστική δόση';
$LDImmSchVaccine['ipv']='IPV (ενέσιμο κατά της πολιομυελίτιδας)';
$LDImmSchVaccine['fipv']='fIPV (κλασματικό IPV)';
$LDImmSchVaccine['hib']='Hib';
$LDImmSchVaccine['hib_titre']='Τίτλος HIB';
$LDImmSchVaccine['rotavirus']='Ροταϊός';
$LDImmSchVaccine['rotavirus_rotarix']='Ροταϊός (Rotarix RV1)';
$LDImmSchVaccine['pcv']='PCV (πνευμονιοκοκκικό)';
$LDImmSchVaccine['influenza']='Γρίπη';
$LDImmSchVaccine['tcv']='Συζευγμένο τυφοειδούς (TCV)';
$LDImmSchVaccine['typhoid']='Τυφοειδής πυρετός';
$LDImmSchVaccine['mmr']='MMR';
$LDImmSchVaccine['mr']='MR (ιλαρά-ερυθρά)';
$LDImmSchVaccine['measles']='Ιλαρά';
$LDImmSchVaccine['rubella']='Ερυθρά';
$LDImmSchVaccine['hepa']='Ηπατίτιδα A';
$LDImmSchVaccine['varicella']='Ανεμοβλογιά';
$LDImmSchVaccine['chicken_pox']='Ανεμοβλογιά';
$LDImmSchVaccine['meningitis']='Μηνιγγίτιδα';
$LDImmSchVaccine['je']='Ιαπωνική εγκεφαλίτιδα (ενδημικές περιοχές)';
$LDImmSchVaccine['pentavalent_in']='Πενταδύναμο (DPT+HepB+Hib)';
$LDImmSchVaccine['pentavalent_tz']='Πενταδύναμο (DTP-HepB-Hib)';
$LDImmSchVaccine['hpv_girls']='HPV (κορίτσια)';
$LDImmSchVaccine['hpv_boys']='HPV (αγόρια)';
$LDImmSchVaccine['tdap_td']='Tdap / Td';
$LDImmSchVaccine['td']='Td';
$LDImmSchVaccine['tt']='TT';
$LDImmSchVaccine['hepb_booster']='Ηπατίτιδα B αναμνηστική δόση';
$LDImmSchVaccine['opv_booster']='OPV αναμνηστική δόση';
$LDImmSchVaccine['dt_booster']='DT αναμνηστική δόση';

$LDImmSchNote['at_birth']='κατά τη γέννηση';
$LDImmSchNote['birth_dose']='δόση γέννησης';
$LDImmSchNote['opv0_at_birth']='OPV-0, κατά τη γέννηση';
$LDImmSchNote['within_24h']='εντός 24 ωρών';
$LDImmSchNote['within']='εντός';
$LDImmSchNote['hepb_4th_combination']='επιτρέπεται 4η δόση σε συνδυασμό';
$LDImmSchNote['booster']='αναμνηστική δόση';
$LDImmSchNote['booster1_16_18m']='αναμνηστική δόση 1, 16-18 μηνών';
$LDImmSchNote['booster2_4_6y']='αναμνηστική δόση 2, 4-6 ετών';
$LDImmSchNote['booster_16_18m']='αναμνηστική δόση, 16-18 μηνών';
$LDImmSchNote['booster_16_24m']='αναμνηστική δόση, 16-24 μηνών';
$LDImmSchNote['booster1_16_24m']='αναμνηστική δόση 1, 16-24 μηνών';
$LDImmSchNote['booster2_5_6y']='αναμνηστική δόση 2, 5-6 ετών';
$LDImmSchNote['booster_9_12m']='αναμνηστική δόση, 9-12 μηνών';
$LDImmSchNote['rv1_no_third']='δεν χρειάζεται για το RV1 2 δόσεων';
$LDImmSchNote['rotarix_2dose']='σειρά 2 δόσεων, χωρίς δόση στις 14 εβδομάδες';
$LDImmSchNote['flu_yearly']='στη συνέχεια ετησίως έως τα 5 έτη';
$LDImmSchNote['tcv_single']='6-9 μηνών, μία δόση, χωρίς αναμνηστική δόση';
$LDImmSchNote['mmr_4_6y']='4-6 ετών';
$LDImmSchNote['hepa_note']='1 δόση ζώντος εμβολίου· 2η στους 18-19 μήνες εάν είναι αδρανοποιημένο';
$LDImmSchNote['varicella_2nd']='18-19 μηνών';
$LDImmSchNote['hpv_girls_iap']='μία δόση, 9-15 ετών';
$LDImmSchNote['hpv_boys_1']='δόση 1, 9-15 ετών';
$LDImmSchNote['hpv_boys_2']='δόση 2, 6 μήνες μετά τη δόση 1';
$LDImmSchNote['tdap_preferred']='προτιμάται το Tdap';
$LDImmSchNote['td_16_18y']='Td ή Tdap, 16-18 ετών';
$LDImmSchNote['with_mr1']='με MR-1';
$LDImmSchNote['window_9_12m']='9-12 μηνών';
$LDImmSchNote['window_16_24m']='16-24 μηνών';
$LDImmSchNote['single_dose']='μία δόση';
$LDImmSchNote['hepb_approx_1m']='περίπου 1 μήνα μετά τη δόση 1';
$LDImmSchNote['hepb_approx_6m']='περίπου 6 μήνες μετά τη δόση 2';
$LDImmSchNote['typhoid_every_3y']='Κάθε τρία χρόνια στη συνέχεια';
$LDImmSchNote['tt_every_10y']='Μία φορά κάθε 10 χρόνια';
$LDImmSchNote['ipv2_39w']='δόση 2 στις 39 εβδομάδες, εισήχθη το 2025';
$LDImmSchNote['hpv_tz']='μία δόση· τα κορίτσια που ζουν με HIV λαμβάνουν 3 δόσεις';
