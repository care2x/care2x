<?php
/**
* CARE2X Integrated Hospital Information System
* Table de langue française : plugin Calculateur de calendrier vaccinal
* (plugins/immune_scheduler/, par Dr. S. B. Bhattacharyya, Sudisa)
*
* define('LANG_FILE','immscheduler.php') dans le script appelant charge
* language/<lang>/lang_<lang>_immscheduler.php via
* inc_front_chain_lang.php, avec repli sur la langue par défaut.
* Les noms des vaccins, les notes sur les doses et les libellés des
* calendriers sont des tableaux indexés par clé ;
* im_sch_schedules.inc stocke les clés.
*/

$LDImmSchTitle='Calcul du calendrier vaccinal communément recommandé';
$LDImmSchFormTitle='Calendrier vaccinal';
$LDImmSchChildIs='Le sexe de votre enfant est';
$LDImmSchMale='Masculin';
$LDImmSchFemale='Féminin';
$LDImmSchBirthdate='La date de naissance de votre enfant est';
$LDImmSchSchedule='Calendrier vaccinal';
$LDImmSchCalculate='Calculer';
$LDImmSchMonth[1]='janvier';
$LDImmSchMonth[2]='février';
$LDImmSchMonth[3]='mars';
$LDImmSchMonth[4]='avril';
$LDImmSchMonth[5]='mai';
$LDImmSchMonth[6]='juin';
$LDImmSchMonth[7]='juillet';
$LDImmSchMonth[8]='août';
$LDImmSchMonth[9]='septembre';
$LDImmSchMonth[10]='octobre';
$LDImmSchMonth[11]='novembre';
$LDImmSchMonth[12]='décembre';

$LDImmSchScheduleLabel['iap2025']='IAP-ACVIP 2025 (Académie indienne de pédiatrie)';
$LDImmSchScheduleLabel['uip']='UIP - Programme universel de vaccination de l\'Inde (gouvernement, gratuit)';
$LDImmSchScheduleLabel['legacy2003']='Ancien calendrier 2003 (calendrier original du plugin, IAP vers 2003)';
$LDImmSchScheduleLabel['tanzania']='Tanzania EPI/IVD - calendrier national de vaccination';

$LDImmSchInvalidDate='La date saisie n\'est PAS valide. Réessayez...';
$LDImmSchWrongBirthDate='Date de naissance incorrecte';
$LDImmSchHe='Il';
$LDImmSchShe='Elle';
$LDImmSchRecommended='Le calendrier vaccinal recommandé pour votre enfant est le suivant :';
$LDImmSchScheduleIs='Calendrier :';
$LDImmSchDobIs='La date de naissance de votre enfant est le';
$LDImmSchIsNow='a maintenant';
$LDImmSchYearsAndMonths='an(s) et';
$LDImmSchMonthsOld='mois';
$LDImmSchVaccineName='Nom du vaccin';
$LDImmSchFirstDose='Date prévue de la première dose';
$LDImmSchSecondDose='Date prévue de la deuxième dose';
$LDImmSchThirdDose='Date prévue de la troisième dose';
$LDImmSchFourthDose='Date prévue de la quatrième dose';
$LDImmSchFifthDose='Date prévue de la cinquième dose';
$LDImmSchMissed='Si vous avez manqué l\'une de ces vaccinations, veuillez consulter sans tarder le pédiatre de votre enfant';
$LDImmSchRedDates='Les dates en <font color=#FF0033>rouge</font> signifient qu\'elles sont déjà passées à ce jour';
$LDImmSchDoctorFinal='N\'oubliez pas que la décision du médecin est définitive. Toute modification ou tout ajout suggéré par le médecin fait foi';
$LDImmSchControversial='N. B. Certains vaccins sont controversés et peuvent donc ne pas être administrés du tout';
$LDImmSchPrint='Vous pouvez imprimer ce calendrier à l\'aide du bouton d\'impression';
$LDImmSchRepeat='Refaire le calcul';
$LDImmSchCreditTitle='Calculateur de calendrier vaccinal';
$LDImmSchWrittenBy='Écrit par Dr. S. B. Bhattacharyya';
$LDImmSchCopyright='&copy; Sudisa Consultancy Services, Faridabad, Inde &mdash; 2003&ndash;2014';
$LDImmSchContributed='Contribution sous forme de plugin à Care2X.';
$LDImmSchFormCopyright='&copy; Sudisa - 2004 à 2014';

$LDImmSchVaccine['bcg']='BCG';
$LDImmSchVaccine['opv_oral']='OPV (polio orale)';
$LDImmSchVaccine['opv']='OPV';
$LDImmSchVaccine['hepb']='Hépatite B';
$LDImmSchVaccine['hepb_birth']='Hépatite B (dose à la naissance)';
$LDImmSchVaccine['dtp']='DTP (DTwP/DTaP)';
$LDImmSchVaccine['dpt']='DPT';
$LDImmSchVaccine['dpt_booster']='Rappel DPT';
$LDImmSchVaccine['ipv']='IPV (polio injectable)';
$LDImmSchVaccine['fipv']='fIPV (IPV fractionné)';
$LDImmSchVaccine['hib']='Hib';
$LDImmSchVaccine['hib_titre']='Titre d\'anticorps Hib';
$LDImmSchVaccine['rotavirus']='Rotavirus';
$LDImmSchVaccine['rotavirus_rotarix']='Rotavirus (Rotarix RV1)';
$LDImmSchVaccine['pcv']='PCV (pneumocoque)';
$LDImmSchVaccine['influenza']='Grippe';
$LDImmSchVaccine['tcv']='Vaccin conjugué contre la typhoïde (TCV)';
$LDImmSchVaccine['typhoid']='Typhoïde';
$LDImmSchVaccine['mmr']='MMR';
$LDImmSchVaccine['mr']='MR (rougeole-rubéole)';
$LDImmSchVaccine['measles']='Rougeole';
$LDImmSchVaccine['rubella']='Rubéole';
$LDImmSchVaccine['hepa']='Hépatite A';
$LDImmSchVaccine['varicella']='Varicelle';
$LDImmSchVaccine['chicken_pox']='Varicelle';
$LDImmSchVaccine['meningitis']='Méningite';
$LDImmSchVaccine['je']='Encéphalite japonaise (districts endémiques)';
$LDImmSchVaccine['pentavalent_in']='Pentavalent (DPT+HepB+Hib)';
$LDImmSchVaccine['pentavalent_tz']='Pentavalent (DTP-HepB-Hib)';
$LDImmSchVaccine['hpv_girls']='HPV (filles)';
$LDImmSchVaccine['hpv_boys']='HPV (garçons)';
$LDImmSchVaccine['tdap_td']='Tdap / Td';
$LDImmSchVaccine['td']='Td';
$LDImmSchVaccine['tt']='TT';
$LDImmSchVaccine['hepb_booster']='Rappel hépatite B';
$LDImmSchVaccine['opv_booster']='Rappel OPV';
$LDImmSchVaccine['dt_booster']='Rappel DT';

$LDImmSchNote['at_birth']='à la naissance';
$LDImmSchNote['birth_dose']='dose à la naissance';
$LDImmSchNote['opv0_at_birth']='OPV-0, à la naissance';
$LDImmSchNote['within_24h']='dans les 24 heures';
$LDImmSchNote['within']='dans les';
$LDImmSchNote['hepb_4th_combination']='4e dose autorisée en vaccin combiné';
$LDImmSchNote['booster']='rappel';
$LDImmSchNote['booster1_16_18m']='rappel 1, 16-18 mois';
$LDImmSchNote['booster2_4_6y']='rappel 2, 4-6 ans';
$LDImmSchNote['booster_16_18m']='rappel, 16-18 mois';
$LDImmSchNote['booster_16_24m']='rappel, 16-24 mois';
$LDImmSchNote['booster1_16_24m']='rappel 1, 16-24 mois';
$LDImmSchNote['booster2_5_6y']='rappel 2, 5-6 ans';
$LDImmSchNote['booster_9_12m']='rappel, 9-12 mois';
$LDImmSchNote['rv1_no_third']='non nécessaire pour le RV1 en 2 doses';
$LDImmSchNote['rotarix_2dose']='schéma en 2 doses, pas de dose à 14 semaines';
$LDImmSchNote['flu_yearly']='puis chaque année jusqu\'à 5 ans';
$LDImmSchNote['tcv_single']='6-9 mois, dose unique, pas de rappel';
$LDImmSchNote['mmr_4_6y']='4-6 ans';
$LDImmSchNote['hepa_note']='1 dose de vaccin vivant ; 2e à 18-19 mois si vaccin inactivé';
$LDImmSchNote['varicella_2nd']='18-19 mois';
$LDImmSchNote['hpv_girls_iap']='dose unique, 9-15 ans';
$LDImmSchNote['hpv_boys_1']='dose 1, 9-15 ans';
$LDImmSchNote['hpv_boys_2']='dose 2, 6 mois après la dose 1';
$LDImmSchNote['tdap_preferred']='Tdap de préférence';
$LDImmSchNote['td_16_18y']='Td ou Tdap, 16-18 ans';
$LDImmSchNote['with_mr1']='avec MR-1';
$LDImmSchNote['window_9_12m']='9-12 mois';
$LDImmSchNote['window_16_24m']='16-24 mois';
$LDImmSchNote['single_dose']='dose unique';
$LDImmSchNote['hepb_approx_1m']='environ 1 mois après la dose 1';
$LDImmSchNote['hepb_approx_6m']='environ 6 mois après la dose 2';
$LDImmSchNote['typhoid_every_3y']='Puis tous les trois ans';
$LDImmSchNote['tt_every_10y']='Une fois tous les 10 ans';
$LDImmSchNote['ipv2_39w']='dose 2 à 39 semaines, introduite en 2025';
$LDImmSchNote['hpv_tz']='dose unique ; les filles vivant avec le VIH reçoivent 3 doses';
