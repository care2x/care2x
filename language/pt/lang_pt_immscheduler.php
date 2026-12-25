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

$LDImmSchTitle='Calculando o calendário de imunização comumente recomendado';
$LDImmSchFormTitle='Calendário de imunização';
$LDImmSchChildIs='Seu filho é um';
$LDImmSchMale='Menino';
$LDImmSchFemale='Menina';
$LDImmSchBirthdate='A data de nascimento do seu filho é';
$LDImmSchSchedule='Calendário de imunização';
$LDImmSchCalculate='Calcular';
$LDImmSchMonth[1]='Janeiro';
$LDImmSchMonth[2]='Fevereiro';
$LDImmSchMonth[3]='Março';
$LDImmSchMonth[4]='Abril';
$LDImmSchMonth[5]='Maio';
$LDImmSchMonth[6]='Junho';
$LDImmSchMonth[7]='Julho';
$LDImmSchMonth[8]='Agosto';
$LDImmSchMonth[9]='Setembro';
$LDImmSchMonth[10]='Outubro';
$LDImmSchMonth[11]='Novembro';
$LDImmSchMonth[12]='Dezembro';

$LDImmSchScheduleLabel['iap2025']='IAP-ACVIP 2025 (Academia Indiana de Pediatria)';
$LDImmSchScheduleLabel['uip']='UIP - Programa Universal de Imunização da Índia (governamental, gratuito)';
$LDImmSchScheduleLabel['legacy2003']='Legado 2003 (calendário original do plugin, IAP por volta de 2003)';
$LDImmSchScheduleLabel['tanzania']='EPI/IVD da Tanzânia - calendário nacional de imunização';

$LDImmSchInvalidDate='A data inserida NÃO é válida. Tente novamente...';
$LDImmSchWrongBirthDate='Data de nascimento errada';
$LDImmSchHe='Ele';
$LDImmSchShe='Ela';
$LDImmSchRecommended='O calendário de imunização recomendado para seu filho é o seguinte:';
$LDImmSchScheduleIs='Calendário:';
$LDImmSchDobIs='A data de nascimento do seu filho é';
$LDImmSchIsNow='agora tem';
$LDImmSchYearsAndMonths='ano(s) e';
$LDImmSchMonthsOld='meses de idade';
$LDImmSchVaccineName='Nome da vacina';
$LDImmSchFirstDose='Data prevista da primeira dose';
$LDImmSchSecondDose='Data prevista da segunda dose';
$LDImmSchThirdDose='Data prevista da terceira dose';
$LDImmSchFourthDose='Data prevista da quarta dose';
$LDImmSchFifthDose='Data prevista da quinta dose';
$LDImmSchMissed='Se você perdeu alguma delas, consulte o pediatra do seu filho sem demora';
$LDImmSchRedDates='As datas em <font color=#FF0033>vermelho</font> significam que já passaram até hoje';
$LDImmSchDoctorFinal='Lembre-se de que a decisão do médico é final. Quaisquer alterações/adições sugeridas pelo médico são absolutas';
$LDImmSchControversial='Obs.: certas vacinas são controversas e, portanto, podem não ser aplicadas';
$LDImmSchPrint='Você pode imprimir este calendário usando o botão de impressão';
$LDImmSchRepeat='Repetir cálculos';
$LDImmSchCreditTitle='Calculadora de calendário de imunização';
$LDImmSchWrittenBy='Escrito pelo Dr. S. B. Bhattacharyya';
$LDImmSchCopyright='&copy; Sudisa Consultancy Services, Faridabad, India &mdash; 2003&ndash;2014';
$LDImmSchContributed='Contribuído como plugin para o Care2X.';
$LDImmSchFormCopyright='&copy; Sudisa - 2004 a 2014';

$LDImmSchVaccine['bcg']='BCG';
$LDImmSchVaccine['opv_oral']='VOP (poliomielite oral)';
$LDImmSchVaccine['opv']='OPV';
$LDImmSchVaccine['hepb']='Hepatite B';
$LDImmSchVaccine['hepb_birth']='Hepatite B (dose ao nascer)';
$LDImmSchVaccine['dtp']='DTP (DTwP/DTaP)';
$LDImmSchVaccine['dpt']='DPT';
$LDImmSchVaccine['dpt_booster']='Reforço de DPT';
$LDImmSchVaccine['ipv']='VIP (poliomielite injetável)';
$LDImmSchVaccine['fipv']='fIPV (IPV fracionada)';
$LDImmSchVaccine['hib']='Hib';
$LDImmSchVaccine['hib_titre']='Título de Hib';
$LDImmSchVaccine['rotavirus']='Rotavirus';
$LDImmSchVaccine['rotavirus_rotarix']='Rotavirus (Rotarix RV1)';
$LDImmSchVaccine['pcv']='PCV (pneumocócica)';
$LDImmSchVaccine['influenza']='Influenza';
$LDImmSchVaccine['tcv']='Conjugada contra febre tifoide (TCV)';
$LDImmSchVaccine['typhoid']='Febre tifoide';
$LDImmSchVaccine['mmr']='MMR';
$LDImmSchVaccine['mr']='MR (sarampo-rubéola)';
$LDImmSchVaccine['measles']='Sarampo';
$LDImmSchVaccine['rubella']='Rubéola';
$LDImmSchVaccine['hepa']='Hepatite A';
$LDImmSchVaccine['varicella']='Varicela (catapora)';
$LDImmSchVaccine['chicken_pox']='Catapora';
$LDImmSchVaccine['meningitis']='Meningite';
$LDImmSchVaccine['je']='Encefalite japonesa (distritos endêmicos)';
$LDImmSchVaccine['pentavalent_in']='Pentavalente (DPT+HepB+Hib)';
$LDImmSchVaccine['pentavalent_tz']='Pentavalente (DTP-HepB-Hib)';
$LDImmSchVaccine['hpv_girls']='HPV (meninas)';
$LDImmSchVaccine['hpv_boys']='HPV (meninos)';
$LDImmSchVaccine['tdap_td']='Tdap / Td';
$LDImmSchVaccine['td']='Td';
$LDImmSchVaccine['tt']='TT';
$LDImmSchVaccine['hepb_booster']='Reforço de hepatite B';
$LDImmSchVaccine['opv_booster']='Reforço de VOP';
$LDImmSchVaccine['dt_booster']='Reforço de DT';

$LDImmSchNote['at_birth']='ao nascer';
$LDImmSchNote['birth_dose']='dose ao nascer';
$LDImmSchNote['opv0_at_birth']='VOP-0, ao nascer';
$LDImmSchNote['within_24h']='dentro de 24 horas';
$LDImmSchNote['within']='dentro de';
$LDImmSchNote['hepb_4th_combination']='4ª dose permitida em combinação';
$LDImmSchNote['booster']='reforço';
$LDImmSchNote['booster1_16_18m']='reforço 1, 16-18 meses';
$LDImmSchNote['booster2_4_6y']='reforço 2, 4-6 anos';
$LDImmSchNote['booster_16_18m']='reforço, 16-18 meses';
$LDImmSchNote['booster_16_24m']='reforço, 16-24 meses';
$LDImmSchNote['booster1_16_24m']='reforço 1, 16-24 meses';
$LDImmSchNote['booster2_5_6y']='reforço 2, 5-6 anos';
$LDImmSchNote['booster_9_12m']='reforço, 9-12 meses';
$LDImmSchNote['rv1_no_third']='não necessário para RV1 de 2 doses';
$LDImmSchNote['rotarix_2dose']='série de 2 doses, sem dose de 14 semanas';
$LDImmSchNote['flu_yearly']='depois anualmente até os 5 anos';
$LDImmSchNote['tcv_single']='6-9 meses, dose única, sem reforço';
$LDImmSchNote['mmr_4_6y']='4-6 anos';
$LDImmSchNote['hepa_note']='1 dose de vacina viva; 2ª aos 18-19 meses se inativada';
$LDImmSchNote['varicella_2nd']='18-19 meses';
$LDImmSchNote['hpv_girls_iap']='dose única, 9-15 anos';
$LDImmSchNote['hpv_boys_1']='dose 1, 9-15 anos';
$LDImmSchNote['hpv_boys_2']='dose 2, 6 meses após a dose 1';
$LDImmSchNote['tdap_preferred']='Tdap preferencial';
$LDImmSchNote['td_16_18y']='Td ou Tdap, 16-18 anos';
$LDImmSchNote['with_mr1']='com MR-1';
$LDImmSchNote['window_9_12m']='9-12 meses';
$LDImmSchNote['window_16_24m']='16-24 meses';
$LDImmSchNote['single_dose']='dose única';
$LDImmSchNote['hepb_approx_1m']='aprox. 1 mês após a dose 1';
$LDImmSchNote['hepb_approx_6m']='aprox. 6 meses após a dose 2';
$LDImmSchNote['typhoid_every_3y']='A cada três anos depois disso';
$LDImmSchNote['tt_every_10y']='Uma vez a cada 10 anos';
$LDImmSchNote['ipv2_39w']='dose 2 às 39 semanas, introduzida em 2025';
$LDImmSchNote['hpv_tz']='dose única; meninas vivendo com HIV recebem 3 doses';
