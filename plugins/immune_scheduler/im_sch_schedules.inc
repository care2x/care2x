<?php
/**
 * Immunisation schedule definitions for the immune_scheduler plugin.
 *
 * Data-driven engine: each schedule is a list of vaccines, each with a
 * list of doses. A dose is array(offset, unit, note) where offset is
 * added to the date of birth; unit is 'd' (days), 'w' (weeks),
 * 'm' (months) or 'y' (years). A dose may instead be a plain string,
 * shown as-is (e.g. recurring boosters). 'sex' => 'female'/'male'
 * restricts a vaccine row. Vaccine names, dose notes and schedule
 * labels are keys into $LDImmSchVaccine/$LDImmSchNote/
 * $LDImmSchScheduleLabel in lang_<lang>_immscheduler.php.
 *
 * Sources:
 *  - iap2025: IAP-ACVIP Recommended Immunization Schedule 2025
 *    (Indian Pediatrics 2026;63:311-324).
 *  - uip: India Universal Immunization Programme, National
 *    Immunization Schedule (MoHFW), incl. fIPV-3 (2023) and HPV
 *    for 14-year-old girls (2026).
 *  - legacy2003: the plugin's original calculations by
 *    Dr. S. B. Bhattacharyya (Sudisa), based on the IAP timetable
 *    circa 2003 with author additions. Preserved unchanged.
 *  - tanzania: Tanzania national immunisation schedule (EPI/IVD):
 *    BCG + OPV-0 at birth; OPV, pentavalent (DTP-HepB-Hib), PCV at
 *    6/10/14 weeks; rotavirus (Rotarix RV1, 2 doses) at 6/10 weeks;
 *    IPV at 14 weeks and 9 months (39 weeks; 2nd dose introduced
 *    2025, WHO/UNICEF WUENIC 2025 revision); MR at 9 and 18 months;
 *    HPV single dose for girls at 9 years (routine since 2025,
 *    after the April 2024 single-dose switch and 9-14 catch-up;
 *    girls living with HIV receive 3 doses). No routine HepB birth
 *    dose and no malaria vaccine in the national schedule as of
 *    2026. Verify against current IVD guidance before clinical use.
 */

$im_sch_schedules = array(

'iap2025' => array(
  'vaccines' => array(
    array('bcg', array(array(0,'d','at_birth'))),
    array('opv_oral', array(array(0,'d','birth_dose'))),
    array('hepb', array(array(0,'d','within_24h'),array(6,'w'),array(10,'w'),array(14,'w','hepb_4th_combination'))),
    array('dtp', array(array(6,'w'),array(10,'w'),array(14,'w'),array(16,'m','booster1_16_18m'),array(4,'y','booster2_4_6y'))),
    array('ipv', array(array(6,'w'),array(10,'w'),array(14,'w'),array(16,'m','booster1_16_18m'),array(4,'y','booster2_4_6y'))),
    array('hib', array(array(6,'w'),array(10,'w'),array(14,'w'),array(16,'m','booster_16_18m'))),
    array('rotavirus', array(array(6,'w'),array(10,'w'),array(14,'w','rv1_no_third'))),
    array('pcv', array(array(6,'w'),array(10,'w'),array(14,'w'),array(15,'m','booster'))),
    array('influenza', array(array(6,'m'),array(7,'m','flu_yearly'))),
    array('tcv', array(array(6,'m','tcv_single'))),
    array('mmr', array(array(9,'m'),array(15,'m'),array(4,'y','mmr_4_6y'))),
    array('hepa', array(array(12,'m','hepa_note'))),
    array('varicella', array(array(15,'m'),array(18,'m','varicella_2nd'))),
    array('hpv_girls', array(array(9,'y','hpv_girls_iap')), 'sex'=>'female'),
    array('hpv_boys', array(array(9,'y','hpv_boys_1'),array(9,'y','hpv_boys_2')), 'sex'=>'male'),
    array('tdap_td', array(array(10,'y','tdap_preferred'),array(16,'y','td_16_18y'))),
  ),
),

'uip' => array(
  'vaccines' => array(
    array('bcg', array(array(0,'d','at_birth'))),
    array('opv_oral', array(array(0,'d','birth_dose'),array(6,'w'),array(10,'w'),array(14,'w'),array(16,'m','booster_16_24m'))),
    array('hepb_birth', array(array(0,'d','within_24h'))),
    array('pentavalent_in', array(array(6,'w'),array(10,'w'),array(14,'w'))),
    array('rotavirus', array(array(6,'w'),array(10,'w'),array(14,'w'))),
    array('fipv', array(array(6,'w'),array(14,'w'),array(9,'m','with_mr1'))),
    array('pcv', array(array(6,'w'),array(14,'w'),array(9,'m','booster_9_12m'))),
    array('mr', array(array(9,'m','window_9_12m'),array(16,'m','window_16_24m'))),
    array('je', array(array(9,'m','window_9_12m'),array(16,'m','window_16_24m'))),
    array('dpt_booster', array(array(16,'m','booster1_16_24m'),array(5,'y','booster2_5_6y'))),
    array('td', array(array(10,'y'),array(16,'y'))),
    array('hpv_girls', array(array(14,'y','single_dose')), 'sex'=>'female'),
  ),
),

'legacy2003' => array(
  'vaccines' => array(
    array('bcg', array(array(3,'m','within'))),
    array('opv', array(array(2,'d'),array(47,'d'),array(77,'d'),array(107,'d'),array(137,'d'))),
    array('dpt', array(array(47,'d'),array(77,'d'),array(107,'d'))),
    array('hepb', array(array(2,'d'),array(1,'m','hepb_approx_1m'),array(7,'m','hepb_approx_6m'))),
    array('hib_titre', array(array(2,'m'),array(4,'m'),array(6,'m'),array(15,'m'))),
    array('measles', array(array(9,'m'))),
    array('mmr', array(array(15,'m'))),
    array('typhoid', array(array(24,'m'),'typhoid_every_3y')),
    array('meningitis', array(array(12,'m'))),
    array('chicken_pox', array(array(12,'m'))),
    array('rubella', array(array(12,'y'))),
    array('hepa', array(array(60,'m'),array(61,'m'),array(66,'m'))),
    array('hepb_booster', array(array(12,'m'),array(10,'y'))),
    array('opv_booster', array(array(18,'m'),array(54,'m'))),
    array('dpt_booster', array(array(18,'m'),array(54,'m'))),
    array('dt_booster', array(array(8,'y'))),
    array('tt', array('tt_every_10y')),
  ),
),

'tanzania' => array(
  'vaccines' => array(
    array('bcg', array(array(0,'d','at_birth'))),
    array('opv_oral', array(array(0,'d','opv0_at_birth'),array(6,'w'),array(10,'w'),array(14,'w'))),
    array('pentavalent_tz', array(array(6,'w'),array(10,'w'),array(14,'w'))),
    array('pcv', array(array(6,'w'),array(10,'w'),array(14,'w'))),
    array('rotavirus_rotarix', array(array(6,'w'),array(10,'w','rotarix_2dose'))),
    array('ipv', array(array(14,'w'),array(9,'m','ipv2_39w'))),
    array('mr', array(array(9,'m'),array(18,'m'))),
    array('hpv_girls', array(array(9,'y','hpv_tz')), 'sex'=>'female'),
  ),
),

);
