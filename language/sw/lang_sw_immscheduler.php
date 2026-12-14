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

$LDImmSchTitle='Kukokotoa Ratiba ya Chanjo Inayopendekezwa kwa Kawaida';
$LDImmSchFormTitle='Ratiba ya Chanjo';
$LDImmSchChildIs='Mtoto wako ni';
$LDImmSchMale='Kiume';
$LDImmSchFemale='Kike';
$LDImmSchBirthdate='Tarehe ya kuzaliwa ya mtoto wako ni';
$LDImmSchSchedule='Ratiba ya chanjo';
$LDImmSchCalculate='Kokotoa';
$LDImmSchMonth[1]='Januari';
$LDImmSchMonth[2]='Februari';
$LDImmSchMonth[3]='Machi';
$LDImmSchMonth[4]='Aprili';
$LDImmSchMonth[5]='Mei';
$LDImmSchMonth[6]='Juni';
$LDImmSchMonth[7]='Julai';
$LDImmSchMonth[8]='Agosti';
$LDImmSchMonth[9]='Septemba';
$LDImmSchMonth[10]='Oktoba';
$LDImmSchMonth[11]='Novemba';
$LDImmSchMonth[12]='Desemba';

$LDImmSchScheduleLabel['iap2025']='IAP-ACVIP 2025 (Chuo cha Madaktari wa Watoto cha India)';
$LDImmSchScheduleLabel['uip']='UIP - Mpango wa Chanjo kwa Wote wa India (serikali, bure)';
$LDImmSchScheduleLabel['legacy2003']='Ya Zamani 2003 (ratiba ya awali ya programu-jalizi, IAP takriban 2003)';
$LDImmSchScheduleLabel['tanzania']='Tanzania EPI/IVD - ratiba ya kitaifa ya chanjo';

$LDImmSchInvalidDate='Tarehe iliyoingizwa SI sahihi. Jaribu tena...';
$LDImmSchWrongBirthDate='Tarehe ya Kuzaliwa Si Sahihi';
$LDImmSchHe='Yeye (kiume)';
$LDImmSchShe='Yeye (kike)';
$LDImmSchRecommended='Ratiba ya chanjo inayopendekezwa kwa mtoto wako ni kama ifuatavyo:';
$LDImmSchScheduleIs='Ratiba:';
$LDImmSchDobIs='Tarehe ya kuzaliwa ya mtoto wako ni';
$LDImmSchIsNow='sasa ana';
$LDImmSchYearsAndMonths='mwaka (miaka) na';
$LDImmSchMonthsOld='miezi';
$LDImmSchVaccineName='Jina la Chanjo';
$LDImmSchFirstDose='Tarehe ya Dozi ya Kwanza';
$LDImmSchSecondDose='Tarehe ya Dozi ya Pili';
$LDImmSchThirdDose='Tarehe ya Dozi ya Tatu';
$LDImmSchFourthDose='Tarehe ya Dozi ya Nne';
$LDImmSchFifthDose='Tarehe ya Dozi ya Tano';
$LDImmSchMissed='Ikiwa umekosa yoyote kati ya hizi, tafadhali wasiliana na daktari wa watoto wa mtoto wako bila kuchelewa';
$LDImmSchRedDates='Tarehe zilizo katika <font color=#FF0033>nyekundu</font> zinamaanisha zimepita kufikia leo';
$LDImmSchDoctorFinal='Tafadhali kumbuka kuwa uamuzi wa daktari ni wa mwisho. Mabadiliko/nyongeza yoyote yanayopendekezwa na daktari ni ya lazima';
$LDImmSchControversial='Tanbihi: Chanjo fulani zina utata na kwa hiyo huenda zisitolewe kabisa';
$LDImmSchPrint='Unaweza kuchapisha ratiba hii kwa kutumia kitufe cha kuchapisha';
$LDImmSchRepeat='Rudia Mahesabu';
$LDImmSchCreditTitle='Kikokotoo cha Ratiba ya Chanjo';
$LDImmSchWrittenBy='Imeandikwa na Dkt. S. B. Bhattacharyya';
$LDImmSchCopyright='&copy; Sudisa Consultancy Services, Faridabad, India &mdash; 2003&ndash;2014';
$LDImmSchContributed='Imetolewa kama programu-jalizi kwa Care2X.';
$LDImmSchFormCopyright='&copy; Sudisa - 2004 hadi 2014';

$LDImmSchVaccine['bcg']='BCG';
$LDImmSchVaccine['opv_oral']='OPV (polio ya mdomoni)';
$LDImmSchVaccine['opv']='OPV';
$LDImmSchVaccine['hepb']='Homa ya ini B';
$LDImmSchVaccine['hepb_birth']='Homa ya ini B (dozi ya kuzaliwa)';
$LDImmSchVaccine['dtp']='DTP (DTwP/DTaP)';
$LDImmSchVaccine['dpt']='DPT';
$LDImmSchVaccine['dpt_booster']='DPT ya nyongeza';
$LDImmSchVaccine['ipv']='IPV (polio ya sindano)';
$LDImmSchVaccine['fipv']='fIPV (IPV ya sehemu)';
$LDImmSchVaccine['hib']='Hib';
$LDImmSchVaccine['hib_titre']='Titre ya Hib';
$LDImmSchVaccine['rotavirus']='Rotavirus';
$LDImmSchVaccine['rotavirus_rotarix']='Rotavirus (Rotarix RV1)';
$LDImmSchVaccine['pcv']='PCV (nimonia ya pneumococcal)';
$LDImmSchVaccine['influenza']='Mafua makali (Influenza)';
$LDImmSchVaccine['tcv']='Chanjo ya homa ya matumbo (TCV)';
$LDImmSchVaccine['typhoid']='Homa ya matumbo';
$LDImmSchVaccine['mmr']='MMR';
$LDImmSchVaccine['mr']='MR (surua-rubela)';
$LDImmSchVaccine['measles']='Surua';
$LDImmSchVaccine['rubella']='Rubela';
$LDImmSchVaccine['hepa']='Homa ya ini A';
$LDImmSchVaccine['varicella']='Varicella (tetekuwanga)';
$LDImmSchVaccine['chicken_pox']='Tetekuwanga';
$LDImmSchVaccine['meningitis']='Homa ya uti wa mgongo';
$LDImmSchVaccine['je']='Encephalitis ya Kijapani (wilaya zenye ugonjwa huo)';
$LDImmSchVaccine['pentavalent_in']='Pentavalenti (DPT+HepB+Hib)';
$LDImmSchVaccine['pentavalent_tz']='Pentavalenti (DTP-HepB-Hib)';
$LDImmSchVaccine['hpv_girls']='HPV (wasichana)';
$LDImmSchVaccine['hpv_boys']='HPV (wavulana)';
$LDImmSchVaccine['tdap_td']='Tdap / Td';
$LDImmSchVaccine['td']='Td';
$LDImmSchVaccine['tt']='TT';
$LDImmSchVaccine['hepb_booster']='Homa ya ini B ya nyongeza';
$LDImmSchVaccine['opv_booster']='OPV ya nyongeza';
$LDImmSchVaccine['dt_booster']='DT ya nyongeza';

$LDImmSchNote['at_birth']='wakati wa kuzaliwa';
$LDImmSchNote['birth_dose']='dozi ya kuzaliwa';
$LDImmSchNote['opv0_at_birth']='OPV-0, wakati wa kuzaliwa';
$LDImmSchNote['within_24h']='ndani ya saa 24';
$LDImmSchNote['within']='ndani ya';
$LDImmSchNote['hepb_4th_combination']='dozi ya 4 inaruhusiwa ikiwa imechanganywa';
$LDImmSchNote['booster']='dozi ya nyongeza';
$LDImmSchNote['booster1_16_18m']='dozi ya nyongeza 1, miezi 16-18';
$LDImmSchNote['booster2_4_6y']='dozi ya nyongeza 2, miaka 4-6';
$LDImmSchNote['booster_16_18m']='dozi ya nyongeza, miezi 16-18';
$LDImmSchNote['booster_16_24m']='dozi ya nyongeza, miezi 16-24';
$LDImmSchNote['booster1_16_24m']='dozi ya nyongeza 1, miezi 16-24';
$LDImmSchNote['booster2_5_6y']='dozi ya nyongeza 2, miaka 5-6';
$LDImmSchNote['booster_9_12m']='dozi ya nyongeza, miezi 9-12';
$LDImmSchNote['rv1_no_third']='haihitajiki kwa RV1 ya dozi 2';
$LDImmSchNote['rotarix_2dose']='mfululizo wa dozi 2, hakuna dozi ya wiki 14';
$LDImmSchNote['flu_yearly']='kisha kila mwaka hadi miaka 5';
$LDImmSchNote['tcv_single']='miezi 6-9, dozi moja, hakuna dozi ya nyongeza';
$LDImmSchNote['mmr_4_6y']='miaka 4-6';
$LDImmSchNote['hepa_note']='dozi 1 ya chanjo hai; ya 2 ikiwa miezi 18-19 ikiwa si hai';
$LDImmSchNote['varicella_2nd']='miezi 18-19';
$LDImmSchNote['hpv_girls_iap']='dozi moja, miaka 9-15';
$LDImmSchNote['hpv_boys_1']='dozi 1, miaka 9-15';
$LDImmSchNote['hpv_boys_2']='dozi 2, miezi 6 baada ya dozi 1';
$LDImmSchNote['tdap_preferred']='Tdap inapendelewa';
$LDImmSchNote['td_16_18y']='Td au Tdap, miaka 16-18';
$LDImmSchNote['with_mr1']='pamoja na MR-1';
$LDImmSchNote['window_9_12m']='miezi 9-12';
$LDImmSchNote['window_16_24m']='miezi 16-24';
$LDImmSchNote['single_dose']='dozi moja';
$LDImmSchNote['hepb_approx_1m']='takriban mwezi 1 baada ya dozi 1';
$LDImmSchNote['hepb_approx_6m']='takriban miezi 6 baada ya dozi 2';
$LDImmSchNote['typhoid_every_3y']='Kila baada ya miaka mitatu baadaye';
$LDImmSchNote['tt_every_10y']='Mara moja kila miaka 10';
$LDImmSchNote['ipv2_39w']='dozi 2 ikiwa wiki 39, ilianzishwa 2025';
$LDImmSchNote['hpv_tz']='dozi moja; wasichana wanaoishi na HIV hupokea dozi 3';
