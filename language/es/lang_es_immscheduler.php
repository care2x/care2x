<?php
/**
* CARE2X Integrated Hospital Information System
* Tabla de idioma en español: complemento Calculadora del calendario
* de vacunación (plugins/immune_scheduler/, por Dr. S. B. Bhattacharyya, Sudisa)
*
* define('LANG_FILE','immscheduler.php') en el script que lo llama carga
* language/<lang>/lang_<lang>_immscheduler.php mediante
* inc_front_chain_lang.php, recurriendo al idioma predeterminado si falta.
* Los nombres de las vacunas, las notas sobre las dosis y las etiquetas
* de los calendarios son matrices indexadas por clave;
* im_sch_schedules.inc almacena las claves.
*/

$LDImmSchTitle='Cálculo del calendario de vacunación comúnmente recomendado';
$LDImmSchFormTitle='Calendario de vacunación';
$LDImmSchChildIs='Su hijo/a es';
$LDImmSchMale='Masculino';
$LDImmSchFemale='Femenino';
$LDImmSchBirthdate='La fecha de nacimiento de su hijo/a es';
$LDImmSchSchedule='Calendario de vacunación';
$LDImmSchCalculate='Calcular';
$LDImmSchMonth[1]='Enero';
$LDImmSchMonth[2]='Febrero';
$LDImmSchMonth[3]='Marzo';
$LDImmSchMonth[4]='Abril';
$LDImmSchMonth[5]='Mayo';
$LDImmSchMonth[6]='Junio';
$LDImmSchMonth[7]='Julio';
$LDImmSchMonth[8]='Agosto';
$LDImmSchMonth[9]='Septiembre';
$LDImmSchMonth[10]='Octubre';
$LDImmSchMonth[11]='Noviembre';
$LDImmSchMonth[12]='Diciembre';

$LDImmSchScheduleLabel['iap2025']='IAP-ACVIP 2025 (Academia India de Pediatría)';
$LDImmSchScheduleLabel['uip']='UIP - Programa Universal de Inmunización de la India (gubernamental, gratuito)';
$LDImmSchScheduleLabel['legacy2003']='Legado 2003 (calendario original del complemento, IAP hacia 2003)';
$LDImmSchScheduleLabel['tanzania']='Tanzania EPI/IVD - calendario nacional de vacunación';

$LDImmSchInvalidDate='La fecha introducida NO es válida. Inténtelo de nuevo...';
$LDImmSchWrongBirthDate='Fecha de nacimiento incorrecta';
$LDImmSchHe='Él';
$LDImmSchShe='Ella';
$LDImmSchRecommended='El calendario de vacunación recomendado para su hijo/a es el siguiente:';
$LDImmSchScheduleIs='Calendario:';
$LDImmSchDobIs='La fecha de nacimiento de su hijo/a es';
$LDImmSchIsNow='tiene ahora';
$LDImmSchYearsAndMonths='año(s) y';
$LDImmSchMonthsOld='meses de edad';
$LDImmSchVaccineName='Nombre de la vacuna';
$LDImmSchFirstDose='Fecha prevista de la primera dosis';
$LDImmSchSecondDose='Segunda fecha prevista';
$LDImmSchThirdDose='Tercera fecha prevista';
$LDImmSchFourthDose='Cuarta fecha prevista';
$LDImmSchFifthDose='Quinta fecha prevista';
$LDImmSchMissed='Si ha omitido alguna de estas, consulte sin demora al pediatra de su hijo/a';
$LDImmSchRedDates='Las fechas en <font color=#FF0033>rojo</font> significan que ya han vencido a día de hoy';
$LDImmSchDoctorFinal='Recuerde que la decisión del médico es definitiva. Cualquier modificación o adición sugerida por el médico es absoluta';
$LDImmSchControversial='N. B. Ciertas vacunas son controvertidas y, por lo tanto, es posible que no se administren en absoluto';
$LDImmSchPrint='Puede imprimir este calendario con el botón de imprimir';
$LDImmSchRepeat='Repetir los cálculos';
$LDImmSchCreditTitle='Calculadora del calendario de vacunación';
$LDImmSchWrittenBy='Escrito por Dr. S. B. Bhattacharyya';
$LDImmSchCopyright='&copy; Sudisa Consultancy Services, Faridabad, India &mdash; 2003&ndash;2014';
$LDImmSchContributed='Aportado como complemento a Care2X.';
$LDImmSchFormCopyright='&copy; Sudisa - 2004 a 2014';

$LDImmSchVaccine['bcg']='BCG';
$LDImmSchVaccine['opv_oral']='OPV (polio oral)';
$LDImmSchVaccine['opv']='OPV';
$LDImmSchVaccine['hepb']='Hepatitis B';
$LDImmSchVaccine['hepb_birth']='Hepatitis B (dosis al nacer)';
$LDImmSchVaccine['dtp']='DTP (DTwP/DTaP)';
$LDImmSchVaccine['dpt']='DPT';
$LDImmSchVaccine['dpt_booster']='Refuerzo de DPT';
$LDImmSchVaccine['ipv']='IPV (polio inyectable)';
$LDImmSchVaccine['fipv']='fIPV (IPV fraccionada)';
$LDImmSchVaccine['hib']='Hib';
$LDImmSchVaccine['hib_titre']='Título de HIB';
$LDImmSchVaccine['rotavirus']='Rotavirus';
$LDImmSchVaccine['rotavirus_rotarix']='Rotavirus (Rotarix RV1)';
$LDImmSchVaccine['pcv']='PCV (neumocócica)';
$LDImmSchVaccine['influenza']='Influenza';
$LDImmSchVaccine['tcv']='Conjugada contra la fiebre tifoidea (TCV)';
$LDImmSchVaccine['typhoid']='Fiebre tifoidea';
$LDImmSchVaccine['mmr']='MMR';
$LDImmSchVaccine['mr']='MR (sarampión-rubéola)';
$LDImmSchVaccine['measles']='Sarampión';
$LDImmSchVaccine['rubella']='Rubéola';
$LDImmSchVaccine['hepa']='Hepatitis A';
$LDImmSchVaccine['varicella']='Varicela';
$LDImmSchVaccine['chicken_pox']='Varicela';
$LDImmSchVaccine['meningitis']='Meningitis';
$LDImmSchVaccine['je']='Encefalitis japonesa (distritos endémicos)';
$LDImmSchVaccine['pentavalent_in']='Pentavalente (DPT+HepB+Hib)';
$LDImmSchVaccine['pentavalent_tz']='Pentavalente (DTP-HepB-Hib)';
$LDImmSchVaccine['hpv_girls']='HPV (niñas)';
$LDImmSchVaccine['hpv_boys']='HPV (niños)';
$LDImmSchVaccine['tdap_td']='Tdap / Td';
$LDImmSchVaccine['td']='Td';
$LDImmSchVaccine['tt']='TT';
$LDImmSchVaccine['hepb_booster']='Refuerzo de hepatitis B';
$LDImmSchVaccine['opv_booster']='Refuerzo de OPV';
$LDImmSchVaccine['dt_booster']='Refuerzo de DT';

$LDImmSchNote['at_birth']='al nacer';
$LDImmSchNote['birth_dose']='dosis al nacer';
$LDImmSchNote['opv0_at_birth']='OPV-0, al nacer';
$LDImmSchNote['within_24h']='en las primeras 24 horas';
$LDImmSchNote['within']='dentro de';
$LDImmSchNote['hepb_4th_combination']='4.ª dosis permitida en combinación';
$LDImmSchNote['booster']='refuerzo';
$LDImmSchNote['booster1_16_18m']='refuerzo 1, 16-18 meses';
$LDImmSchNote['booster2_4_6y']='refuerzo 2, 4-6 años';
$LDImmSchNote['booster_16_18m']='refuerzo, 16-18 meses';
$LDImmSchNote['booster_16_24m']='refuerzo, 16-24 meses';
$LDImmSchNote['booster1_16_24m']='refuerzo 1, 16-24 meses';
$LDImmSchNote['booster2_5_6y']='refuerzo 2, 5-6 años';
$LDImmSchNote['booster_9_12m']='refuerzo, 9-12 meses';
$LDImmSchNote['rv1_no_third']='no necesaria para RV1 de 2 dosis';
$LDImmSchNote['rotarix_2dose']='serie de 2 dosis, sin dosis a las 14 semanas';
$LDImmSchNote['flu_yearly']='después anualmente hasta los 5 años';
$LDImmSchNote['tcv_single']='6-9 meses, dosis única, sin refuerzo';
$LDImmSchNote['mmr_4_6y']='4-6 años';
$LDImmSchNote['hepa_note']='1 dosis de vacuna viva; 2.ª a los 18-19 meses si es inactivada';
$LDImmSchNote['varicella_2nd']='18-19 meses';
$LDImmSchNote['hpv_girls_iap']='dosis única, 9-15 años';
$LDImmSchNote['hpv_boys_1']='dosis 1, 9-15 años';
$LDImmSchNote['hpv_boys_2']='dosis 2, 6 meses después de la dosis 1';
$LDImmSchNote['tdap_preferred']='Tdap preferida';
$LDImmSchNote['td_16_18y']='Td o Tdap, 16-18 años';
$LDImmSchNote['with_mr1']='con MR-1';
$LDImmSchNote['window_9_12m']='9-12 meses';
$LDImmSchNote['window_16_24m']='16-24 meses';
$LDImmSchNote['single_dose']='dosis única';
$LDImmSchNote['hepb_approx_1m']='aprox. 1 mes después de la dosis 1';
$LDImmSchNote['hepb_approx_6m']='aprox. 6 meses después de la dosis 2';
$LDImmSchNote['typhoid_every_3y']='Cada tres años a partir de entonces';
$LDImmSchNote['tt_every_10y']='Una vez cada 10 años';
$LDImmSchNote['ipv2_39w']='dosis 2 a las 39 semanas, introducida en 2025';
$LDImmSchNote['hpv_tz']='dosis única; las niñas que viven con VIH reciben 3 dosis';
