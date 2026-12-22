-- Care2X Stage 2: MyISAM -> InnoDB, main installer tables only.
-- Backup + audit first. Run ONE table at a time on a copy, click-test,
-- then live. Reference tables first, menus/personell last (quiet window).
-- Rollback: ALTER TABLE x ENGINE=MyISAM; (only before any FKs exist)
-- Zero-date defaults (e.g. care_personell.create_time) raise ERROR 1067
-- under strict sql_mode; proven on restore copy 2026-12-22. Relax for
-- this session only -- fixing the defaults themselves is Stage 3.
SET SESSION sql_mode='';
ALTER TABLE `care_icd10_it` ENGINE=InnoDB;
ALTER TABLE `care_icd10_en` ENGINE=InnoDB;
ALTER TABLE `care_icd10_bg` ENGINE=InnoDB;
ALTER TABLE `care_icd10_bs` ENGINE=InnoDB;
ALTER TABLE `care_icd10_de` ENGINE=InnoDB;
ALTER TABLE `care_icd10_es` ENGINE=InnoDB;
ALTER TABLE `care_icd10_pt_br` ENGINE=InnoDB;
ALTER TABLE `care_icd10_tr` ENGINE=InnoDB;
ALTER TABLE `care_ops301_it` ENGINE=InnoDB;
ALTER TABLE `care_ops301_es` ENGINE=InnoDB;
ALTER TABLE `care_ops301_de` ENGINE=InnoDB;
ALTER TABLE `care_personell_assignment` ENGINE=InnoDB;
ALTER TABLE `care_personell` ENGINE=InnoDB;
ALTER TABLE `care_menu_main` ENGINE=InnoDB;
ALTER TABLE `care_menu_sub` ENGINE=InnoDB;
-- TZ schema MyISAM tables: separate later migration, not bulk here.
