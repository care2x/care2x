# The Care2X Database: Design and Structure

**A formal description of the Care2X hospital information system database schema, its design principles, relationships, conventions, and known limitations**

| | |
|---|---|
| System | Care2X — open-source hospital information system (revival codebase, PHP 8.3 / MySQL 5.7) |
| Schema sources | `installer/db/sql/mysqli_dump.sql` (main installer), Tanzania export `care2x_tz/installer/db/sql/care2x_tz.sql`, application code (`include/care_api_classes/`, modules) |
| Companion document | `docs/classes-api-reference.md` (classes and APIs) |
| Date | 16 December 2026 |

## Abstract

Care2X stores all hospital data in a single MySQL database (conventionally named
`care2x`). The main installer defines **147 tables with 2,391 columns**; the
Tanzania (TZ) distribution defines a further **104 tables** (227 in total in its
dump, including three DHIS reporting views) that are not part of the main
installer but are required by the Tanzania modules now integrated beside the
originals. The schema is a classic early-2000s web-application design: a
person-centred registry (`care_person`, keyed by `pid`) and an
encounter-centred clinical record (`care_encounter`, keyed by `encounter_nr`)
form the core, around which departmental subsystems — nursing, pharmacy,
laboratory, billing, personnel, communication — attach their own tables.
Relationships are **logical, not declared**: the schema contains **no foreign
key constraints at all**, so referential integrity is maintained (or not) by
application code. A uniform audit pattern (`status`, `history`, `create_id`,
`create_time`, `modify_id`, `modify_time`) appears in roughly three quarters of
the tables, and multilingual labels are resolved through language variables
(`LD_var`) rather than translated columns. This document describes the design,
inventories every table by domain, maps the logical relationships, and records
the conventions and hazards that anyone maintaining, migrating, or extending
the database must know.

## Contents

1. Scope, sources and method
2. Architectural overview
3. The core model: person and encounter
4. Table groups by domain
5. Relationships and logical foreign keys
6. Naming conventions
7. Data types, engines and character sets
8. Keys, indexes and number generation
9. Integrity: constraints present and absent
10. Audit, history and soft-delete patterns
11. Configuration, menus, access control and multilingual data
12. Seed and reference data
13. The Tanzania schema extension
14. Known hazards and recommendations
15. Entity–relationship diagrams
Appendix A — Data dictionary: main installer (147 tables)
Appendix B — Data dictionary: Tanzania-only tables (104 tables)
Appendix C — Tables referenced in code but absent from both dumps
Appendix D — Cross-source discrepancies

---

## 1. Scope, sources and method

This document describes the database as defined by three sources, cross-checked
against each other:

1. **The main installer schema**, `installer/db/sql/mysqli_dump.sql` in the
   revival clone — 147 `CREATE TABLE` statements. Three companion files
   (`care_address_citytown.sql`, `care_drg_intern.sql`,
   `care_pharma_products_main.sql`) carry seed data for tables already defined
   in the main dump.
2. **The Tanzania export**, `care2x_tz/installer/db/sql/care2x_tz.sql` — the
   schema of the ELCT/Tanzania distribution, 227 tables/views, of which 123
   overlap the main installer and 104 do not (Appendix B).
3. **The application code** — table-name references across all PHP files
   (excluding vendor, language packs and caches) and the `$tb_*` table bindings
   in `include/care_api_classes/`. This reveals tables the code expects but no
   dump defines (Appendix C) and confirms which installer tables are actually
   used: 34 installer tables are not referenced by name anywhere in the current
   code (mostly per-language ICD-10/OPS catalogues reached through dynamically
   constructed names, and legacy tables such as `care_staff`).

No live database was available in the analysis environment, so row counts are
reported as *seed* counts from the installer rather than production volumes.
Column-level detail in the appendices is generated mechanically from the DDL
and is therefore exact; purpose statements are written from table/column
names, code usage, and the companion class reference, and should be verified
before clinical or migration decisions.

## 2. Architectural overview

Care2X is a page-script PHP application with no ORM, no migrations framework,
and no database abstraction beyond ADOdb. The database is consequently the
system's integration point: modules communicate by reading and writing shared
tables, above all `care_person` and `care_encounter`. Design characteristics:

- **Single database, single prefix.** Every table except a handful of TZ
  legacy tables (`mems_*`, `sessions`, `stockitemproperties`) carries the
  `care_` prefix; Tanzania additions carry `care_tz_`.
- **Surrogate numeric keys.** 106 of 147 main tables use an `AUTO_INCREMENT`
  primary key, most commonly named `nr` (68 tables) — the German *Nummer*
  inherited from the project's origin.
- **Denormalized current-state fields.** Frequently read state (current ward,
  room, department, attending doctor, discharge flag) is duplicated onto
  `care_encounter` for fast list rendering, while the full history is kept in
  satellite tables such as `care_encounter_location`.
- **Lookup-driven behaviour.** Some 40 `care_type_*` / `care_class_*` /
  `care_category_*` tables hold the controlled vocabularies (encounter types,
  discharge types, note types, insurance classes …) that drive forms and
  reports; labels are language variables, not text.
- **Parallel original/TZ subsystems.** Following the revival rule that
  Tanzania modules sit *beside* the originals, the TZ schema duplicates
  pharmacy/stock, billing/insurance, laboratory and diagnosis structures under
  `care_tz_*` rather than extending the original tables. The two families
  share only the person/encounter core.
- **Configuration in the database.** Menus, module visibility, global and
  per-user settings, and access permissions are rows, edited through the
  system-admin module — a deployment's behaviour cannot be reproduced from
  code alone.

## 3. The core model: person and encounter

### 3.1 `care_person` — the registry

`care_person` (55 columns, PK `pid`) is the master registry of every human the
hospital knows: patients, but also relatives and contacts, who are referenced
by `mother_pid`, `father_pid`, `contact_pid` and `guarantor_pid` (on the
encounter). It holds names (seven name fields, including maiden and other
names), birth date, blood group, address (with `addr_citytown_nr` referencing
`care_address_citytown`), phones, email, civil status, sex, photo filename,
citizenship, ethnic origin, religion, national/SSS numbers, death data
(`death_date`, `death_encounter_nr`, `death_cause`), and the standard audit
block. Secondary indexes exist on `name_last`, `name_first` and `date_reg` —
the person search paths. The `pid` is the universal person identifier quoted
throughout the user interface.

### 3.2 `care_encounter` — the clinical episode

`care_encounter` (45 columns, PK `encounter_nr`, index on `pid`) represents
one admission or outpatient visit. It records class (inpatient/outpatient,
`encounter_class_nr` → `care_class_encounter`), type, status, referrer data,
triage, financial class and insurance (primary and secondary), current
location (`current_ward_nr`, `current_room_nr`, `current_dept_nr`, `in_ward`,
`in_dept`), attending/consulting doctors, and discharge state
(`is_discharged`, `discharge_date/time`, follow-up). Forty-two tables carry an
`encounter_nr` column and eleven carry `pid` directly; these two columns are
the spine of the whole schema.

### 3.3 Satellites

Clinical content hangs off the encounter in typed satellite tables:
diagnoses, procedures, prescriptions (+ sub-items and notes), measurements,
notes, immunizations, images, OP documentation, location history, financial
class history, sick confirmations, DRG assignment, diagnostic reports and
event signallers, plus four `care_encounter_custom_*` tables backing
site-defined data-capture forms. Laboratory and radiology work is modelled as
request/findings pairs per discipline (`care_test_request_*` /
`care_test_findings_*`, each with `_sub` line tables).

## 4. Table groups by domain


### Person & registration (8 tables)

| Table | Purpose | Cols | PK |
|---|---|---|---|
| `care_address_citytown` | City/town reference data with UN/LOCODE and zip codes. | 16 | nr |
| `care_person` | Master person/patient registry; one row per registered person, keyed by pid. | 55 | pid |
| `care_person_insurance` | Insurance memberships held by a person. | 13 | item_nr |
| `care_person_other_number` | Alternative identifiers/numbers for a person. | 10 | nr |
| `care_personell` | Employees/personnel master data (note legacy spelling "personell"). | 27 | nr, pid, job_type_nr |
| `care_personell_assignment` | Assignment of personnel to departments/wards/roles. | 15 | nr |
| `care_registry` | Registry entries. | 12 | registry_id |
| `care_role_person` | Care2X table: role person. | 10 | nr, group_nr |

### Encounter & admission (25 tables)

| Table | Purpose | Cols | PK |
|---|---|---|---|
| `care_class_encounter` | Classification values: encounter classes. | 12 | class_nr |
| `care_encounter` | Master encounter (admission/visit) record; one row per inpatient admission or outpatient visit, keyed by encounter_nr, linked to care_person by pid. | 45 | encounter_nr |
| `care_encounter_appointment` | Appointments scheduled against a person, optionally linked to a resulting encounter. | 26 | nr |
| `care_encounter_custom_ddc` | Custom encounter data-capture form data (DDC). | 10 | nr |
| `care_encounter_custom_inout` | Custom encounter data-capture form data (INOUT). | 15 | nr |
| `care_encounter_custom_noc` | Custom encounter data-capture form data (NOC). | 8 | nr |
| `care_encounter_custom_tc` | Custom encounter data-capture form data (TC). | 7 | nr |
| `care_encounter_diagnosis` | Diagnoses recorded for an encounter (ICD-coded). | 20 | diagnosis_nr |
| `care_encounter_diagnostics_report` | Diagnostic reports attached to an encounter. | 14 | item_nr, report_nr |
| `care_encounter_drg_intern` | Internal DRG assignment for an encounter. | 12 | nr |
| `care_encounter_event_signaller` | Visual signalling flags/events raised on an encounter (alerts). | 44 | encounter_nr |
| `care_encounter_financial_class` | Financial class assignment history for an encounter. | 12 | nr |
| `care_encounter_image` | Images (e.g. diagnostic scans/photos) attached to an encounter. | 14 | nr |
| `care_encounter_immunization` | Immunizations given/recorded for an encounter. | 17 | nr |
| `care_encounter_location` | Ward/room/department location history of an encounter (transfers). | 16 | nr, location_nr |
| `care_encounter_measurement` | Vital-signs and other measurements for an encounter. | 16 | nr |
| `care_encounter_notes` | Clinical and administrative notes attached to an encounter, typed by care_type_notes. | 30 | nr |
| `care_encounter_obstetric` | Care2X table: encounter obstetric. | 14 | encounter_nr |
| `care_encounter_op` | Operating-theatre (OP) documentation for an encounter. | 41 | nr |
| `care_encounter_prescription` | Prescriptions issued during an encounter (header). | 12 | nr |
| `care_encounter_prescription_notes` | Notes on prescriptions. | 11 | nr |
| `care_encounter_prescription_sub` | Prescription line items / sub-entries. | 18 | nr |
| `care_encounter_procedure` | Procedures performed during an encounter (OPS-coded). | 19 | procedure_nr |
| `care_encounter_sickconfirm` | Sick-leave confirmations issued for an encounter. | 14 | nr |
| `care_type_encounter` | Lookup/reference values: encounter types (LD_var = localized label variable). | 12 | type_nr |

### Nursing, wards & duty (7 tables)

| Table | Purpose | Cols | PK |
|---|---|---|---|
| `care_dutyplan_oncall` | On-call duty plans. | 15 | nr |
| `care_room` | Rooms within wards. | 17 | nr, type_nr, ward_nr, dept_nr |
| `care_standby_duty_report` | Standby duty reports. | 18 | report_nr |
| `care_target_test` | Target/goal test definitions (wide legacy table). | 84 | nr |
| `care_type_room` | Lookup/reference values: room types (LD_var = localized label variable). | 10 | nr |
| `care_ward` | Wards (nursing stations) with bed/room configuration. | 18 | nr |
| `care_yellow_paper` | Yellow-paper (nursing chart) documentation. | 50 | nr |

### Pharmacy, products & stock (10 tables)

| Table | Purpose | Cols | PK |
|---|---|---|---|
| `care_cafe_menu` | Cafeteria menu. | 8 | — |
| `care_cafe_prices` | Cafeteria prices. | 12 | — |
| `care_med_ordercatalog` | Medical-supply order catalogue entries. | 10 | item_no |
| `care_med_orderlist` | Medical-supply orders. | 18 | order_nr |
| `care_med_products_main` | Medical-supply product catalogue (main). | 26 | bestellnum |
| `care_op_med_doc` | Care2X table: op med doc. | 22 | nr |
| `care_pharma_ordercatalog` | Pharmacy order catalogue entries. | 11 | — |
| `care_pharma_orderlist` | Pharmacy orders (header/list). | 18 | order_nr, dept_nr |
| `care_pharma_products_main` | Pharmacy product catalogue (main). | 27 | bestellnum |
| `care_steri_products_main` | Sterile-supplies product catalogue. | 16 | — |

### Laboratory & diagnostics (18 tables)

| Table | Purpose | Cols | PK |
|---|---|---|---|
| `care_category_diagnosis` | Categories: diagnosis. | 14 | nr |
| `care_diagnosis_localcode` | Local diagnosis codes. | 20 | localcode |
| `care_img_diagnostic` | Care2X table: img diagnostic. | 16 | nr |
| `care_test_findings_baclabor` | Bacteriology findings/results. | 23 | batch_nr, encounter_nr, room_nr, dept_nr |
| `care_test_findings_baclabor_sub` | Care2X table: test findings baclabor sub. | 15 | sub_id |
| `care_test_findings_chemlab` | Chemistry laboratory findings/results. | 15 | batch_nr, encounter_nr, job_id |
| `care_test_findings_chemlabor_sub` | Care2X table: test findings chemlabor sub. | 12 | sub_id |
| `care_test_findings_patho` | Pathology findings/results. | 18 | batch_nr, encounter_nr, room_nr, dept_nr |
| `care_test_findings_radio` | Radiology findings/results. | 15 | batch_nr, encounter_nr |
| `care_test_param` | Laboratory test parameter definitions (reference ranges, units, groups). | 48 | nr, group_id |
| `care_test_request_baclabor` | Bacteriology laboratory test requests. | 16 | batch_nr |
| `care_test_request_baclabor_sub` | Care2X table: test request baclabor sub. | 7 | sub_id |
| `care_test_request_blood` | Blood-bank / transfusion requests. | 70 | batch_nr |
| `care_test_request_chemlabor` | Chemistry laboratory test requests. | 18 | batch_nr |
| `care_test_request_chemlabor_sub` | Care2X table: test request chemlabor sub. | 5 | sub_id |
| `care_test_request_generic` | Generic diagnostic test requests. | 17 | batch_nr |
| `care_test_request_patho` | Pathology test requests. | 40 | batch_nr |
| `care_test_request_radio` | Radiology test requests. | 33 | batch_nr |

### Billing, insurance & eComBill (11 tables)

| Table | Purpose | Cols | PK |
|---|---|---|---|
| `care_billing_archive` | Archived billing records. | 11 | bill_no |
| `care_billing_bill` | eComBill bills (header). | 5 | bill_bill_no |
| `care_billing_bill_item` | eComBill bill line items. | 10 | bill_item_id |
| `care_billing_final` | Finalized billing records. | 9 | final_id |
| `care_billing_item` | Billable items catalogue for eComBill. | 5 | item_code |
| `care_billing_payment` | Payments received against bills. | 10 | payment_id |
| `care_class_financial` | Classification values: financial classes. | 14 | class_nr |
| `care_class_insurance` | Classification values: insurance classes. | 11 | class_nr |
| `care_currency` | Currencies and exchange configuration. | 9 | — |
| `care_insurance_firm` | Insurance companies/firms. | 24 | firm_id |
| `care_type_insurance` | Lookup/reference values: insurance types (LD_var = localized label variable). | 11 | type_nr |

### Coding & classification (ICD/OPS/DRG) (18 tables)

| Table | Purpose | Cols | PK |
|---|---|---|---|
| `care_category_disease` | Categories: disease. | 10 | nr |
| `care_category_procedure` | Categories: procedure. | 14 | nr |
| `care_classif_neonatal` | Care2X table: classif neonatal. | 10 | nr |
| `care_complication` | Care2X table: complication. | 11 | nr |
| `care_drg_intern` | Internal DRG catalogue. | 14 | nr |
| `care_drg_quicklist` | DRG quick-pick list. | 12 | nr |
| `care_drg_related_codes` | Codes related to a DRG. | 12 | nr |
| `care_icd10_bg` | ICD-10 diagnosis catalogue, language variant 'bg'. | 12 | diagnosis_code |
| `care_icd10_bs` | ICD-10 diagnosis catalogue, language variant 'bs'. | 12 | diagnosis_code |
| `care_icd10_de` | ICD-10 diagnosis catalogue, language variant 'de'. | 12 | diagnosis_code |
| `care_icd10_en` | ICD-10 diagnosis catalogue, language variant 'en'. | 12 | diagnosis_code |
| `care_icd10_es` | ICD-10 diagnosis catalogue, language variant 'es'. | 12 | diagnosis_code |
| `care_icd10_it` | ICD-10 diagnosis catalogue, language variant 'it'. | 12 | diagnosis_code |
| `care_icd10_pt_br` | ICD-10 diagnosis catalogue, language variant 'pt_br'. | 12 | diagnosis_code |
| `care_icd10_tr` | ICD-10 diagnosis catalogue, language variant 'tr'. | 12 | diagnosis_code |
| `care_ops301_de` | OPS-301 procedure catalogue, language variant 'de'. | 8 | — |
| `care_ops301_es` | OPS-301 procedure catalogue, language variant 'es'. | 8 | — |
| `care_ops301_it` | OPS-301 procedure catalogue, language variant 'it'. | 8 | — |

### Obstetrics & neonatal (7 tables)

| Table | Purpose | Cols | PK |
|---|---|---|---|
| `care_method_induction` | Care2X table: method induction. | 11 | nr |
| `care_mode_delivery` | Care2X table: mode delivery. | 11 | nr |
| `care_neonatal` | Neonatal records. | 33 | nr |
| `care_pregnancy` | Pregnancy records. | 36 | nr, encounter_nr |
| `care_type_anaesthesia` | Lookup/reference values: anaesthesia types (LD_var = localized label variable). | 10 | nr |
| `care_type_feeding` | Lookup/reference values: feeding types (LD_var = localized label variable). | 11 | nr |
| `care_type_perineum` | Lookup/reference values: perineum types (LD_var = localized label variable). | 10 | nr |

### Personnel & departments (4 tables)

| Table | Purpose | Cols | PK |
|---|---|---|---|
| `care_department` | Hospital departments; LD_var holds the language-variable name for the localized label. | 32 | nr |
| `care_staff` | Staff records (newer parallel to care_personell). | 27 | nr, pid, job_type_nr |
| `care_staff_assignment` | Staff assignments (newer parallel table). | 15 | nr, staff_nr, role_nr, location_type_nr, location_nr |
| `care_type_department` | Lookup/reference values: department types (LD_var = localized label variable). | 10 | nr |

### System, menu, access & configuration (12 tables)

| Table | Purpose | Cols | PK |
|---|---|---|---|
| `care_accesslog` | Login/access audit log (including failed attempts). | 10 | id |
| `care_cache` | Application cache entries. | 4 | id |
| `care_config_global` | Global application configuration key/value pairs. | 9 | type |
| `care_config_user` | Per-user configuration key/value pairs. | 9 | user_id |
| `care_group` | User/permission groups. | 10 | nr |
| `care_mail_private_users` | Recipients/participants of private mail. | 17 | email |
| `care_menu_main` | Main navigation menu definition (drives the module menu; LD_var = language variable for label). | 10 | nr |
| `care_menu_sub` | Sub-menu entries under care_menu_main; s_url is the target script, s_is_visible/s_hide_by control visibility. | 15 | — |
| `care_sessions` | Database-backed session storage (legacy). | 4 | SESSKEY |
| `care_user_roles` | User role definitions (revival-era addition). | 8 | id |
| `care_users` | Application user accounts, passwords, permissions and role assignment. | 19 | login_id |
| `care_version` | Installed Care2X version marker. | 7 | — |

### Communication & intranet (6 tables)

| Table | Purpose | Cols | PK |
|---|---|---|---|
| `care_mail_private` | Intranet private mail messages. | 20 | — |
| `care_news_article` | Intranet news articles. | 22 | nr |
| `care_phone` | Internal phone directory. | 26 | item_nr, pid, staff_nr, dept_nr |
| `care_tech_questions` | Technical-support questions. | 19 | batch_nr |
| `care_tech_repair_done` | Completed technical repairs. | 18 | batch_nr, dept_nr |
| `care_tech_repair_job` | Technical repair jobs/requests. | 23 | batch_nr |

### Reference / lookup types (21 tables)

| Table | Purpose | Cols | PK |
|---|---|---|---|
| `care_class_ethnic_orig` | Classification values: ethnic orig classes. | 8 | nr |
| `care_class_therapy` | Classification values: therapy classes. | 11 | nr |
| `care_effective_day` | Care2X table: effective day. | 9 | eff_day_nr |
| `care_type_application` | Lookup/reference values: application types (LD_var = localized label variable). | 11 | nr |
| `care_type_assignment` | Lookup/reference values: assignment types (LD_var = localized label variable). | 10 | type |
| `care_type_cause_opdelay` | Lookup/reference values: cause opdelay types (LD_var = localized label variable). | 9 | type_nr |
| `care_type_color` | Lookup/reference values: color types (LD_var = localized label variable). | 6 | color_id |
| `care_type_discharge` | Lookup/reference values: discharge types (LD_var = localized label variable). | 9 | nr |
| `care_type_duty` | Lookup/reference values: duty types (LD_var = localized label variable). | 10 | type_nr |
| `care_type_ethnic_orig` | Lookup/reference values: ethnic orig types (LD_var = localized label variable). | 9 | nr |
| `care_type_immunization` | Lookup/reference values: immunization types (LD_var = localized label variable). | 17 | nr |
| `care_type_localization` | Lookup/reference values: localization types (LD_var = localized label variable). | 14 | nr |
| `care_type_location` | Lookup/reference values: location types (LD_var = localized label variable). | 10 | nr |
| `care_type_measurement` | Lookup/reference values: measurement types (LD_var = localized label variable). | 9 | nr |
| `care_type_notes` | Lookup/reference values: notes types (LD_var = localized label variable). | 10 | nr |
| `care_type_outcome` | Lookup/reference values: outcome types (LD_var = localized label variable). | 11 | nr |
| `care_type_prescription` | Lookup/reference values: prescription types (LD_var = localized label variable). | 9 | nr |
| `care_type_test` | Lookup/reference values: test types (LD_var = localized label variable). | 10 | type_nr |
| `care_type_time` | Lookup/reference values: time types (LD_var = localized label variable). | 10 | nr |
| `care_type_unit_measurement` | Lookup/reference values: unit measurement types (LD_var = localized label variable). | 10 | nr |
| `care_unit_measurement` | Care2X table: unit measurement. | 12 | nr |

## 5. Relationships and logical foreign keys

**No foreign key, check, or (with ten exceptions) unique constraint is declared
anywhere in either dump.** Every relationship below is logical: a column whose
values are understood, by convention and by the queries that join on it, to
reference another table's key. Deleting or renumbering a parent row orphans its
children silently; the application instead relies on soft deletion (§10).

Principal logical relationships:

| Child column | References | Used by (examples) |
|---|---|---|
| `pid` | `care_person.pid` | `care_encounter`, `care_encounter_appointment`, `care_person_insurance`, `care_person_other_number`, TZ billing/ARV tables |
| `encounter_nr` | `care_encounter.encounter_nr` | 42 tables: diagnoses, procedures, prescriptions, notes, measurements, location, lab requests, billing |
| `dept_nr` / `current_dept_nr` | `care_department.nr` | encounter, users, appointments, duty plans (25 tables carry `dept_nr`) |
| `current_ward_nr` / `ward_nr` | `care_ward.nr` | encounter, rooms, personnel assignment |
| `current_room_nr` / `room_nr` | `care_room.nr` | encounter, location history |
| `insurance_firm_id` | `care_insurance_firm.nr` | encounter, person insurance |
| `encounter_class_nr` | `care_class_encounter.nr` | encounter, appointments |
| `financial_class_nr` | `care_class_financial.nr` | encounter |
| `addr_citytown_nr` | `care_address_citytown.nr` | person |
| `mother_pid`, `father_pid`, `contact_pid`, `guarantor_pid` | `care_person.pid` | person, encounter (self-references) |
| `batch_nr` | request/prescription batch headers | 17 tables (lab and prescription grouping) |
| `group_nr` | test/product groups | 14 tables |
| `s_main_nr` | `care_menu_main.nr` | `care_menu_sub` (menu hierarchy) |
| `login_id` / `create_id` / `modify_id` | `care_users.login_id` | audit columns in ~110 tables (by value, not enforced) |
| `Drugsandservices_id`, `Stock_place_id`, `Supplier_id` | `care_tz_drugsandservices.item_id`, `care_tz_stock_place.ID`, `care_tz_stock_suppliers.ID` | TZ stock/pharmacy tables |

Two naming generations coexist: the original schema uses lower-case
`nr`-style keys, while the TZ stock/pharmacy tables use capitalised
`ID`-style keys (`ID`, `Supplier_item_id1`, `Timestamp`) — a visible seam
between the two development lineages.

## 6. Naming conventions

- **Tables:** `care_` + domain noun(s), snake_case; Tanzania: `care_tz_`.
  Legacy German survives in column names (`bestellnum`, `artikelname` in the
  product catalogues) and in `nr` (number). Misspellings are load-bearing and
  must not be "corrected" casually: `care_personell`, `care_tz_supplier_deatail`.
- **Keys:** `nr` (68 tables), `pid` (person), `encounter_nr`, `id` (12 tables,
  mostly newer/TZ), natural keys for configuration (`care_config_global.type`,
  `care_users.login_id`).
- **Audit block:** `status`, `history`, `create_id`, `create_time`,
  `modify_id`, `modify_time` (§10).
- **Labels:** `LD_var` (41 tables) stores the *name of a language variable*
  (e.g. `$LDPharmacy`); the displayed text comes from the active language
  pack, so reference data is language-neutral.
- **Request/findings pairs:** `care_test_request_<discipline>` and
  `care_test_findings_<discipline>`, with `_sub` for line items.
- **Per-language catalogues:** `care_icd10_<lang>` (8 variants) and
  `care_ops301_<lang>` (3) duplicate the code catalogue per language instead
  of carrying a language column.

## 7. Data types, engines and character sets

Column types across the 147 main tables (2,391 columns): `varchar` 1,040;
`text` 286; `timestamp` 233; `tinyint` 211; `int` 190; `smallint` 87;
`tinytext` 82; `date` 79; `datetime` 31; `float` 31; `time` 30; `char` 26;
`mediumint` 22; `bigint` 17; `decimal` only 9; `double` 5; `longtext` 5;
`blob`/`tinyblob` 4; one `enum`, one `year`. Money is therefore frequently
held in `float`/`varchar` columns — a known precision hazard for billing.

Engines: **InnoDB 131 tables, MyISAM 15** (the ICD-10/OPS catalogues,
`care_menu_main`, `care_menu_sub`, `care_personell`,
`care_personell_assignment`), and `care_accesslog` declares no engine and
inherits the server default. MyISAM tables have no transactions and, in older
MySQL, table-level locking; the menu tables being MyISAM is operationally
visible because every page render reads them.

Character sets: `utf8` (i.e. utf8mb3) for 138 tables, `latin1` for 7
(menus, personnel, lab sub-tables), `utf8mb4` for exactly one
(`care_personell_assignment`, a revival-era table). Column-level collations
mix `utf8_unicode_ci` and `latin1_general_ci` even inside utf8 tables.
Four-byte characters (emoji, some scripts) will be truncated or rejected in
utf8mb3 columns, and strict-mode servers reject the 195 columns whose default
is a zero date (`'0000-00-00'`) unless `sql_mode` is relaxed — the revival
runs MySQL 5.7 with `sql_mode=''` for this reason.

## 8. Keys, indexes and number generation

- 136 of 147 tables declare a primary key; **11 declare none**:
  `care_cafe_menu`, `care_cafe_prices`, `care_currency`, `care_mail_private`,
  `care_ops301_de/es/it`, `care_pharma_ordercatalog`, `care_steri_products_main`,
  `care_version`, `care_menu_sub`. Rows in these tables have no stable identity
  for updates or replication.
- 80 tables declare secondary indexes; only 10 declare unique constraints.
  Indexing follows the obvious access paths (`pid`, `encounter_nr`, names,
  dates) but many logical-FK columns are unindexed, so joins on them scan.
- Number generation is `AUTO_INCREMENT` (106 tables) read back through
  ADOdb `Insert_ID()` (`Core::LastInsertPK`); there are no sequence tables.
  `pid` and `encounter_nr` are thus server-assigned and monotonic, which the
  UI relies on (newest patient/encounter = highest number). The legacy
  PostgreSQL path (`postgre_Insert_ID`) remains in code but is unused.

## 9. Integrity: constraints present and absent

Present: primary keys (mostly), `NOT NULL` on key and audit columns, defaults
(often empty string or zero date), a few uniques. Absent: foreign keys, check
constraints, cascades, triggers, stored procedures, and (except in the TZ
dump) views. Consequences:

1. Orphaned children are possible and, in long-lived deployments, likely;
   reports must use `LEFT JOIN` defensively.
2. Multi-table writes (admission = encounter + location + insurance …) are
   not atomic unless the code opens a transaction, which legacy code rarely
   does; a failure mid-write leaves partial records.
3. Domain rules (valid status values, discharge after admission, non-negative
   stock) live only in PHP; direct SQL writes bypass them.
4. The `status` vocabulary is conventional, not enumerated in DDL.

## 10. Audit, history and soft-delete patterns

The schema's most consistent design feature is its audit block, present in
about 110 of 147 tables: `create_id`/`create_time`, `modify_id`/`modify_time`
(the latter usually `timestamp ... ON UPDATE CURRENT_TIMESTAMP`), a `status`
varchar (108 tables) and a `history` text (77 tables). Deletion is normally
soft: code sets `status` to a "dead" value (the `Core` class filters
`status NOT IN (dead_stat)` on reads) and appends a line to `history`, which
accumulates a human-readable, append-only change log inside the row. This
gives a crude but effective audit trail without history tables — at the cost
of unbounded text growth and no machine-queryable change history. Login
activity is separately logged in `care_accesslog` (which, notably, stores the
attempted password in plain text — see §14).

## 11. Configuration, menus, access control and multilingual data

- **Menus as data.** `care_menu_main` (58 seed rows) and `care_menu_sub`
  define the navigation tree: label language variable, target script
  (`s_url`), icon, visibility (`s_is_visible`, `s_hide_by`). Module
  show/hide — including the revival's TZ menu items beside the originals —
  is done by editing these rows, and a wrong `s_url` produces the
  "url not found" class of fault seen during click-testing.
- **Access control.** `care_users` holds login id, password, department,
  permission string and role; `care_user_roles` and `care_group` define
  roles/groups; permission checks parse the permission string in code
  (`StringPermissionParser`). Passwords in legacy rows may be weakly hashed;
  verify before any exposure.
- **Configuration.** `care_config_global` (key/value by `type`) and
  `care_config_user` hold settings edited in system admin; database
  credentials themselves live in `include/core/inc_init_main.php`, not the DB.
- **Multilingual data.** Reference tables store `LD_var` names resolved
  against the active language pack (13 languages in the revival), so one
  database serves all languages. The exceptions are the duplicated
  per-language ICD-10/OPS catalogues and free-text clinical fields, which are
  stored in whatever language was typed.

## 12. Seed and reference data

The installer seeds little beyond structure: menu definitions (58 + 27 rows),
41 departments, 22 city/town rows, 20 pharmacy products, a handful of test
parameters and DRGs, one insurance class and the version row — a few hundred
rows in total. Everything else (wards, rooms, users beyond the initial admin,
lookup values beyond defaults, ICD/OPS catalogue content) is created during
site setup or imported separately; a fresh install is therefore a skeleton,
not a working hospital. The TZ dump, by contrast, is a production-shaped
schema with extensive reference data for its programme tables.

## 13. The Tanzania schema extension

The TZ dump defines 227 tables/views: 123 shared with the main installer and
**104 additional** (Appendix B), of which 87 are `care_tz_*`. Groups:

- **Pharmacy/stock:** `care_tz_drugsandservices` (the TZ drug/service
  catalogue, with prices), stock places/types, item amounts/properties,
  transfers, suppliers and supplier item lists (the last two are referenced
  by revival code but defined in neither dump — Appendix C).
- **Billing/insurance:** `care_tz_billing` + elements, archive + elements,
  advance-payment variants, `care_tz_company`, `care_tz_insurance`,
  insurance types/admin, person-insurance link.
- **HIV/ARV (CTC) programme:** ~37 `care_tz_arv_*` tables — registration,
  visits, regimen, adherence, eligibility, functional/TB status, laboratory,
  treatment supporters, plus paired `*_code` lookup tables.
- **Eye clinic:** 13 `care_tz_eye_*` examination tables.
- **Laboratory:** `care_tz_laboratory` + params/types/tests, diagnosis and
  ICD-10 quicklist, MTUHA reporting categories.
- **Reporting:** DHIS elements/periods and three views
  (`care_dhis_view`, `_above5`, `_under5`) — the only views in either schema.
- **Geography/organisation:** region(s) (both spellings exist), district,
  ward, tribes, religion, hospital rooms and configuration, doctor history.
- **Legacy non-prefixed:** `mems_*` (medical stores), `sessions`,
  `stockitemproperties`.

The TZ tables use capitalised `ID` keys and Unix-timestamp integers in places
(stock transfers), lack the audit block more often, and duplicate concepts
that exist in the original schema (billing, insurance, laboratory, diagnosis)
— deliberately, so originals remain untouched. Any integration (e.g. the
planned billing_tz/reporting_tz) must bridge two billing and two insurance
models that share only `pid`/`encounter_nr`.

## 14. Known hazards and recommendations

1. **No referential integrity.** Add foreign keys only after orphan cleanup;
   until then, treat deletes as soft deletes everywhere and audit orphans
   with `LEFT JOIN ... IS NULL` reports per logical FK in §5.
2. **Zero-date defaults (195 columns) and relaxed `sql_mode`.** Migrating to
   MySQL 8 / strict mode requires converting defaults to `NULL` or real
   dates; this is the single largest upgrade blocker.
3. **utf8mb3 + latin1 mixture.** Convert to utf8mb4 table by table, menus and
   personnel first; expect index-length and collation-sort changes.
4. **MyISAM remnants** (menus, personnel, catalogues): convert to InnoDB for
   transactions and crash safety; `care_menu_sub` also lacks a primary key.
5. **Money in float/varchar.** Billing and TZ price columns should move to
   `DECIMAL(12,2)` with a data-cleaning pass.
6. **`care_accesslog.password` stores attempted passwords in plain text.**
   Stop storing the value (log success/failure only) and purge history.
7. **Tables without primary keys** (11) block row-based replication and safe
   updates; add surrogate keys.
8. **Duplicate/parallel structures** (`care_staff` vs `care_personell`,
   `care_tz_region` vs `care_tz_regions`, original vs TZ billing/lab):
   document which is authoritative per deployment; do not merge casually.
9. **Code–schema drift.** Appendix C lists tables the code references that no
   dump defines (notably TZ stock suppliers); a fresh install from the main
   dump alone cannot run the TZ modules. The installer should ship the TZ
   DDL as an optional, versioned add-on.
10. **History text growth.** The in-row `history` log is unbounded; archive
    or cap it in long-lived deployments.

## 15. Entity–relationship diagrams

Core model (logical relationships; no FKs are declared):

```mermaid
erDiagram
    care_person ||--o{ care_encounter : "pid"
    care_person ||--o{ care_person_insurance : "pid"
    care_person ||--o{ care_encounter_appointment : "pid"
    care_address_citytown ||--o{ care_person : "addr_citytown_nr"
    care_encounter ||--o{ care_encounter_diagnosis : "encounter_nr"
    care_encounter ||--o{ care_encounter_procedure : "encounter_nr"
    care_encounter ||--o{ care_encounter_prescription : "encounter_nr"
    care_encounter_prescription ||--o{ care_encounter_prescription_sub : "batch_nr"
    care_encounter ||--o{ care_encounter_notes : "encounter_nr"
    care_encounter ||--o{ care_encounter_measurement : "encounter_nr"
    care_encounter ||--o{ care_encounter_location : "encounter_nr"
    care_ward ||--o{ care_room : "ward_nr"
    care_ward ||--o{ care_encounter : "current_ward_nr"
    care_department ||--o{ care_encounter : "current_dept_nr"
    care_insurance_firm ||--o{ care_encounter : "insurance_firm_id"
    care_encounter ||--o{ care_billing_bill : "encounter_nr"
    care_billing_bill ||--o{ care_billing_bill_item : "bill_nr"
    care_billing_bill ||--o{ care_billing_payment : "bill_nr"
    care_menu_main ||--o{ care_menu_sub : "s_main_nr"
    care_users ||--o{ care_accesslog : "login_id (by value)"
```

Tanzania extension (shares only the person/encounter core):

```mermaid
erDiagram
    care_person ||--o{ care_tz_billing : "pid"
    care_tz_billing ||--o{ care_tz_billing_elem : "billing_id"
    care_tz_drugsandservices ||--o{ care_tz_billing_elem : "item_id"
    care_tz_drugsandservices ||--o{ care_tz_stock_item_amount : "Drugsandservices_id"
    care_tz_stock_place ||--o{ care_tz_stock_item_amount : "Stock_place_id"
    care_tz_stock_place ||--o{ care_tz_stock_transfer : "from/to place"
    care_person ||--o{ care_tz_arv_registration : "pid"
    care_tz_arv_registration ||--o{ care_tz_arv_visit : "registration"
    care_encounter ||--o{ care_tz_diagnosis : "encounter_nr"
```

---


## Appendix A — Data dictionary: main installer (147 tables)

Generated from `installer/db/sql/mysqli_dump.sql`. PK = primary key, AI = AUTO_INCREMENT.


### A. Person & registration

#### `care_address_citytown`

City/town reference data with UN/LOCODE and zip codes.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 16; primary key: `nr`; indexes: `KEY `name` (`name`)`; seed INSERT statements in installer: 22; referenced from 12 PHP file(s); bound in code as `$tb_citytown` (include/care_api_classes/class_address.php), `$tb_citytown` (include/care_api_classes/class_encounter.php), `$tb_citytown` (include/care_api_classes/class_person.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | mediumint(8) unsigned | NO | — | PK, AI |
| `unece_modifier` | char(2) | YES | NULL |  |
| `unece_locode` | varchar(15) | YES | NULL |  |
| `name` | varchar(100) | NO | '' |  |
| `zip_code` | varchar(25) | YES | NULL |  |
| `iso_country_id` | char(3) | NO | '' |  |
| `unece_locode_type` | tinyint(3) unsigned | YES | NULL |  |
| `unece_coordinates` | varchar(25) | YES | NULL |  |
| `info_url` | varchar(255) | YES | NULL |  |
| `use_frequency` | bigint(20) unsigned | NO | '0' |  |
| `status` | varchar(25) | YES | NULL |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | '' |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | '' |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_person`

Master person/patient registry; one row per registered person, keyed by pid.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 55; primary key: `pid`; indexes: `KEY `name_last` (`name_last`)`; `KEY `name_first` (`name_first`)`; `KEY `date_reg` (`date_reg`)`; `KEY `date_birth` (`date_birth`)`; `KEY `pid` (`pid`)`; referenced from 52 PHP file(s); bound in code as `$tb_person` (include/care_api_classes/class_appointment.php), `$tb_person` (include/care_api_classes/class_encounter.php), `$tb_person` (include/care_api_classes/class_image.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `pid` | int(11) unsigned | NO | — | PK, AI |
| `hospital_file_nr` | varchar(50) | YES | NULL |  |
| `date_reg` | datetime | YES | '0000-00-00 00:00:00' |  |
| `name_first` | varchar(60) | YES | NULL |  |
| `name_2` | varchar(60) | YES | NULL |  |
| `name_3` | varchar(60) | YES | NULL |  |
| `name_middle` | varchar(60) | YES | NULL |  |
| `name_last` | varchar(60) | YES | NULL |  |
| `name_maiden` | varchar(60) | YES | NULL |  |
| `name_others` | text | YES | — |  |
| `date_birth` | date | YES | '0000-00-00' |  |
| `blood_group` | char(2) | YES | NULL |  |
| `addr_str` | varchar(60) | YES | NULL |  |
| `addr_str_nr` | varchar(10) | YES | NULL |  |
| `addr_zip` | varchar(15) | YES | NULL |  |
| `addr_citytown_nr` | mediumint(8) unsigned | YES | '0' |  |
| `addr_is_valid` | tinyint(1) | YES | '0' |  |
| `citizenship` | varchar(35) | YES | NULL |  |
| `phone_1_code` | varchar(15) | YES | '0' |  |
| `phone_1_nr` | varchar(35) | YES | NULL |  |
| `phone_2_code` | varchar(15) | YES | '0' |  |
| `phone_2_nr` | varchar(35) | YES | NULL |  |
| `cellphone_1_nr` | varchar(35) | YES | NULL |  |
| `cellphone_2_nr` | varchar(35) | YES | NULL |  |
| `fax` | varchar(35) | YES | NULL |  |
| `email` | varchar(60) | YES | NULL |  |
| `civil_status` | varchar(35) | YES | NULL |  |
| `sex` | char(1) | YES | NULL |  |
| `title` | varchar(25) | YES | NULL |  |
| `photo` | blob | YES | — |  |
| `photo_filename` | varchar(60) | YES | NULL |  |
| `ethnic_orig` | mediumint(8) unsigned | YES | NULL |  |
| `org_id` | varchar(60) | YES | NULL |  |
| `sss_nr` | varchar(60) | YES | NULL |  |
| `nat_id_nr` | varchar(60) | YES | NULL |  |
| `religion` | varchar(125) | YES | NULL |  |
| `mother_pid` | int(10) unsigned | YES | '0' |  |
| `father_pid` | int(10) unsigned | YES | '0' |  |
| `contact_person` | varchar(255) | YES | NULL |  |
| `contact_pid` | int(10) unsigned | YES | '0' |  |
| `contact_relation` | varchar(25) | YES | '0' |  |
| `death_date` | date | YES | '0000-00-00' |  |
| `death_encounter_nr` | int(10) unsigned | YES | '0' |  |
| `death_cause` | varchar(255) | YES | NULL |  |
| `death_cause_code` | varchar(15) | YES | NULL |  |
| `date_update` | datetime | YES | NULL |  |
| `status` | varchar(20) | YES | NULL |  |
| `history` | text | YES | — |  |
| `modify_id` | varchar(35) | YES | NULL |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | YES | NULL |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |
| `relative_name_first` | varchar(60) | YES | NULL |  |
| `relative_name_last` | varchar(60) | YES | NULL |  |
| `relative_phone` | varchar(35) | YES | NULL |  |

#### `care_person_insurance`

Insurance memberships held by a person.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 13; primary key: `item_nr`; referenced from 1 PHP file(s); bound in code as `$tb_person_insurance` (include/care_api_classes/class_insurance.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `item_nr` | int(10) unsigned | NO | — | PK, AI |
| `pid` | int(10) unsigned | NO | '0' |  |
| `type` | varchar(60) | NO | — |  |
| `insurance_nr` | varchar(50) | NO | '0' |  |
| `firm_id` | varchar(60) | NO | — |  |
| `class_nr` | tinyint(2) unsigned | NO | '0' |  |
| `is_void` | tinyint(1) unsigned | NO | '0' |  |
| `status` | varchar(25) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_person_other_number`

Alternative identifiers/numbers for a person.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 10; primary key: `nr`; indexes: `KEY `pid` (`pid`)`; `KEY `other_nr` (`other_nr`)`; referenced from 1 PHP file(s).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | int(10) unsigned | NO | — | PK, AI |
| `pid` | int(11) unsigned | NO | '0' |  |
| `other_nr` | varchar(30) | NO | — |  |
| `org` | varchar(35) | NO | — |  |
| `status` | varchar(25) | NO | — |  |
| `history` | text | YES | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_personell`

Employees/personnel master data (note legacy spelling "personell").

Source: main installer. Engine: MyISAM; charset: latin1; columns: 27; primary key: `nr`, `pid`, `job_type_nr`; indexes: `KEY `pid` (`pid`)`; referenced from 5 PHP file(s); bound in code as `$tb_employ` (include/care_api_classes/class_person.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | int(11) | NO | — | PK, AI |
| `short_id` | varchar(10) | YES | NULL |  |
| `pid` | int(11) | NO | '0' | PK |
| `job_type_nr` | int(11) | NO | '0' | PK |
| `job_function_title` | smallint(60) | NO | — |  |
| `date_join` | date | YES | NULL |  |
| `date_exit` | date | YES | NULL |  |
| `contract_class` | varchar(35) | NO | '0' |  |
| `contract_start` | date | YES | NULL |  |
| `contract_end` | date | YES | NULL |  |
| `is_discharged` | tinyint(1) | NO | '0' |  |
| `pay_class` | varchar(25) | NO | '' |  |
| `pay_class_sub` | varchar(25) | NO | '' |  |
| `local_premium_id` | varchar(5) | NO | '' |  |
| `tax_account_nr` | varchar(60) | NO | '' |  |
| `ir_code` | varchar(25) | NO | '' |  |
| `nr_workday` | tinyint(1) | NO | '0' |  |
| `nr_weekhour` | float(10,2) | NO | '0.00' |  |
| `nr_vacation_day` | tinyint(2) | NO | '0' |  |
| `multiple_employer` | tinyint(1) | NO | '0' |  |
| `nr_dependent` | tinyint(2) unsigned | NO | '0' |  |
| `status` | varchar(25) | NO | '' |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | '' |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | '' |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_personell_assignment`

Assignment of personnel to departments/wards/roles.

Source: main installer. Engine: MyISAM; charset: utf8mb4; columns: 15; primary key: `nr`; referenced from 1 PHP file(s); bound in code as `$tb_assign` (include/care_api_classes/class_personell.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | int(11) | NO | — | PK, AI |
| `personell_nr` | int(11) | NO | 0 |  |
| `role_nr` | int(11) | NO | 0 |  |
| `location_type_nr` | int(11) | NO | 0 |  |
| `location_nr` | int(11) | NO | 0 |  |
| `date_start` | date | NO | '1970-01-01' |  |
| `date_end` | date | NO | '1970-01-01' |  |
| `is_temporary` | tinyint(1) | NO | 0 |  |
| `list_frequency` | int(11) | NO | 0 |  |
| `status` | varchar(20) | NO | '' |  |
| `history` | text | YES | — |  |
| `modify_id` | varchar(35) | NO | '' |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | '' |  |
| `create_time` | timestamp | NO | CURRENT_TIMESTAMP |  |

#### `care_registry`

Registry entries.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 12; primary key: `registry_id`; referenced from 3 PHP file(s).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `registry_id` | varchar(35) | NO | — | PK |
| `module_start_script` | varchar(60) | NO | — |  |
| `news_start_script` | varchar(60) | NO | — |  |
| `news_editor_script` | varchar(255) | NO | — |  |
| `news_reader_script` | varchar(255) | NO | — |  |
| `passcheck_script` | varchar(255) | NO | — |  |
| `composite` | text | NO | — |  |
| `status` | varchar(25) | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_role_person`

Care2X table: role person.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 10; primary key: `nr`, `group_nr`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | smallint(5) unsigned | NO | — | PK, AI |
| `group_nr` | tinyint(3) unsigned | NO | '0' | PK |
| `role` | varchar(35) | NO | — |  |
| `name` | varchar(35) | NO | — |  |
| `LD_var` | varchar(35) | NO | — |  |
| `status` | varchar(25) | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |


### A. Encounter & admission

#### `care_class_encounter`

Classification values: encounter classes.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 12; primary key: `class_nr`; referenced from 1 PHP file(s); bound in code as `$tb_ec` (include/care_api_classes/class_encounter.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `class_nr` | smallint(6) unsigned | NO | '0' | PK |
| `class_id` | varchar(35) | NO | — |  |
| `name` | varchar(35) | NO | — |  |
| `LD_var` | varchar(25) | NO | — |  |
| `description` | varchar(255) | NO | — |  |
| `hide_from` | tinyint(4) | NO | '0' |  |
| `status` | varchar(25) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_encounter`

Master encounter (admission/visit) record; one row per inpatient admission or outpatient visit, keyed by encounter_nr, linked to care_person by pid.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 45; primary key: `encounter_nr`; indexes: `KEY `pid` (`pid`)`; `KEY `encounter_date` (`encounter_date`)`; referenced from 47 PHP file(s); bound in code as `$tb_enc` (include/care_api_classes/class_encounter.php), `$tb_enc` (include/care_api_classes/class_notes.php), `$tb_enc` (include/care_api_classes/class_obstetrics.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `encounter_nr` | bigint(11) unsigned | NO | — | PK, AI |
| `pid` | int(10) unsigned | NO | '0' |  |
| `encounter_date` | datetime | YES | '0000-00-00 00:00:00' |  |
| `encounter_class_nr` | smallint(5) unsigned | YES | '0' |  |
| `encounter_type` | varchar(35) | YES | NULL |  |
| `encounter_status` | varchar(35) | YES | NULL |  |
| `referrer_diagnosis` | varchar(255) | YES | NULL |  |
| `referrer_recom_therapy` | varchar(255) | YES | NULL |  |
| `referrer_dr` | varchar(60) | YES | NULL |  |
| `referrer_dept` | varchar(255) | YES | NULL |  |
| `referrer_institution` | varchar(255) | YES | NULL |  |
| `referrer_notes` | text | YES | — |  |
| `regional_code` | varchar(60) | YES | NULL |  |
| `triage` | varchar(20) | YES | 'white' |  |
| `admit_type` | int(10) | YES | '0' |  |
| `financial_class_nr` | tinyint(3) unsigned | YES | '0' |  |
| `insurance_nr` | varchar(25) | YES | '0' |  |
| `insurance_firm_id` | varchar(25) | YES | '0' |  |
| `insurance_class_nr` | tinyint(3) unsigned | YES | '0' |  |
| `insurance_2_nr` | varchar(25) | YES | '0' |  |
| `insurance_2_firm_id` | varchar(25) | YES | '0' |  |
| `guarantor_pid` | int(11) | YES | '0' |  |
| `contact_pid` | int(11) | YES | '0' |  |
| `contact_relation` | varchar(35) | YES | NULL |  |
| `current_ward_nr` | smallint(3) unsigned | YES | '0' |  |
| `current_room_nr` | smallint(5) unsigned | YES | '0' |  |
| `in_ward` | tinyint(1) | YES | '0' |  |
| `current_dept_nr` | smallint(3) unsigned | YES | '0' |  |
| `in_dept` | tinyint(1) | YES | '0' |  |
| `current_firm_nr` | smallint(5) unsigned | YES | '0' |  |
| `current_att_dr_nr` | int(10) | YES | '0' |  |
| `consulting_dr` | varchar(60) | YES | NULL |  |
| `extra_service` | varchar(25) | YES | NULL |  |
| `is_discharged` | tinyint(1) unsigned | YES | '0' |  |
| `discharge_date` | date | YES | NULL |  |
| `discharge_time` | time | YES | NULL |  |
| `followup_date` | date | YES | '0000-00-00' |  |
| `followup_responsibility` | varchar(255) | YES | NULL |  |
| `post_encounter_notes` | text | YES | — |  |
| `status` | varchar(25) | YES | NULL |  |
| `history` | text | YES | — |  |
| `modify_id` | varchar(35) | YES | NULL |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | YES | NULL |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_encounter_appointment`

Appointments scheduled against a person, optionally linked to a resulting encounter.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 26; primary key: `nr`; indexes: `KEY `pid` (`pid`)`; referenced from 3 PHP file(s); bound in code as `$tb_appt` (include/care_api_classes/class_appointment.php), `$tb_appt` (include/care_api_classes/class_encounter.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | bigint(20) unsigned | NO | — | PK, AI |
| `pid` | int(11) | NO | '0' |  |
| `date` | date | NO | '0000-00-00' |  |
| `time` | time | NO | '00:00:00' |  |
| `to_dept_id` | varchar(25) | NO | — |  |
| `to_dept_nr` | smallint(5) unsigned | NO | '0' |  |
| `to_staff_nr` | int(11) | NO | '0' |  |
| `to_staff_name` | varchar(60) | YES | NULL |  |
| `purpose` | text | NO | — |  |
| `urgency` | tinyint(2) unsigned | NO | '0' |  |
| `remind` | tinyint(1) unsigned | NO | '0' |  |
| `remind_email` | tinyint(1) unsigned | NO | '0' |  |
| `remind_mail` | tinyint(1) unsigned | NO | '0' |  |
| `remind_phone` | tinyint(1) unsigned | NO | '0' |  |
| `appt_status` | varchar(35) | NO | 'pending' |  |
| `cancel_by` | varchar(255) | NO | — |  |
| `cancel_date` | date | YES | NULL |  |
| `cancel_reason` | varchar(255) | YES | NULL |  |
| `encounter_class_nr` | int(1) | NO | '0' |  |
| `encounter_nr` | int(11) | NO | '0' |  |
| `status` | varchar(25) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_encounter_custom_ddc`

Custom encounter data-capture form data (DDC).

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 10; primary key: `nr`; referenced from 1 PHP file(s).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | int(11) | NO | — | PK, AI |
| `encounter_nr` | int(11) | NO | — |  |
| `indatetime` | datetime | NO | — |  |
| `urinesugar` | varchar(35) | NO | — |  |
| `acetone` | varchar(35) | NO | — |  |
| `bloodsugar` | decimal(10,2) | NO | — |  |
| `tablets` | varchar(35) | NO | — |  |
| `insulin` | decimal(10,2) | NO | — |  |
| `createid` | varchar(64) | NO | — |  |
| `createtime` | timestamp | YES | CURRENT_TIMESTAMP |  |

#### `care_encounter_custom_inout`

Custom encounter data-capture form data (INOUT).

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 15; primary key: `nr`; referenced from 1 PHP file(s).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | int(11) | NO | — | PK, AI |
| `encounter_nr` | int(11) | NO | — |  |
| `indatetime` | datetime | NO | — |  |
| `pint` | decimal(10,2) | NO | — |  |
| `solution` | varchar(32) | NO | — |  |
| `solutionamount` | decimal(10,2) | NO | — |  |
| `initial` | varchar(6) | NO | — |  |
| `oralfluid` | varchar(32) | NO | — |  |
| `oralfluidamount` | decimal(10,2) | NO | — |  |
| `urinetime` | time | NO | — |  |
| `urineamount` | decimal(10,2) | NO | — |  |
| `rta` | decimal(10,2) | NO | — |  |
| `drain` | decimal(10,2) | NO | — |  |
| `createid` | varchar(64) | NO | — |  |
| `createtime` | timestamp | YES | CURRENT_TIMESTAMP |  |

#### `care_encounter_custom_noc`

Custom encounter data-capture form data (NOC).

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 8; primary key: `nr`; referenced from 1 PHP file(s).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | int(11) | NO | — | PK, AI |
| `encounter_nr` | int(11) | NO | — |  |
| `indatetime` | datetime | NO | — |  |
| `verbal` | tinyint(1) | NO | — |  |
| `moton` | tinyint(1) | NO | — |  |
| `eyes` | tinyint(1) | NO | — |  |
| `createid` | varchar(64) | NO | — |  |
| `createtime` | timestamp | YES | CURRENT_TIMESTAMP |  |

#### `care_encounter_custom_tc`

Custom encounter data-capture form data (TC).

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 7; primary key: `nr`; referenced from 1 PHP file(s).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | int(11) | NO | — | PK, AI |
| `encounter_nr` | int(11) | NO | — |  |
| `createid` | varchar(64) | NO | — |  |
| `createtime` | timestamp | YES | CURRENT_TIMESTAMP |  |
| `indatetime` | datetime | NO | — |  |
| `time` | time | NO | — |  |
| `position` | varchar(32) | NO | — |  |

#### `care_encounter_diagnosis`

Diagnoses recorded for an encounter (ICD-coded).

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 20; primary key: `diagnosis_nr`; indexes: `KEY `encounter_nr` (`encounter_nr`)`; referenced from 2 PHP file(s); bound in code as `$tb_diagnosis` (include/care_api_classes/class_drg.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `diagnosis_nr` | int(11) | NO | — | PK, AI |
| `encounter_nr` | int(11) | NO | '0' |  |
| `op_nr` | int(10) unsigned | NO | '0' |  |
| `date` | datetime | NO | '0000-00-00 00:00:00' |  |
| `code` | varchar(25) | NO | — |  |
| `code_parent` | varchar(25) | NO | — |  |
| `group_nr` | mediumint(8) unsigned | NO | '0' |  |
| `code_version` | tinyint(4) | NO | '0' |  |
| `localcode` | varchar(35) | NO | — |  |
| `category_nr` | tinyint(3) unsigned | NO | '0' |  |
| `type` | varchar(35) | NO | — |  |
| `localization` | varchar(35) | NO | — |  |
| `diagnosing_clinician` | varchar(60) | NO | — |  |
| `diagnosing_dept_nr` | smallint(5) unsigned | NO | '0' |  |
| `status` | varchar(25) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_encounter_diagnostics_report`

Diagnostic reports attached to an encounter.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 14; primary key: `item_nr`, `report_nr`; indexes: `KEY `report_nr` (`report_nr`)`; referenced from 3 PHP file(s).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `item_nr` | int(11) | NO | — | PK, AI |
| `report_nr` | int(11) | NO | '0' | PK |
| `reporting_dept_nr` | smallint(5) unsigned | NO | '0' |  |
| `reporting_dept` | varchar(100) | NO | — |  |
| `report_date` | date | NO | '0000-00-00' |  |
| `report_time` | time | NO | '00:00:00' |  |
| `encounter_nr` | int(10) | NO | '0' |  |
| `script_call` | varchar(255) | NO | — |  |
| `status` | varchar(25) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_encounter_drg_intern`

Internal DRG assignment for an encounter.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 12; primary key: `nr`; indexes: `KEY `encounter_nr` (`encounter_nr`)`; referenced from 1 PHP file(s); bound in code as `$tb_enc_drg` (include/care_api_classes/class_drg.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | int(11) | NO | — | PK, AI |
| `encounter_nr` | int(11) | NO | '0' |  |
| `date` | datetime | NO | '0000-00-00 00:00:00' |  |
| `group_nr` | mediumint(8) unsigned | NO | '0' |  |
| `clinician` | varchar(60) | NO | — |  |
| `dept_nr` | smallint(5) unsigned | NO | '0' |  |
| `status` | varchar(25) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_encounter_event_signaller`

Visual signalling flags/events raised on an encounter (alerts).

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 44; primary key: `encounter_nr`; referenced from 3 PHP file(s).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `encounter_nr` | int(10) unsigned | NO | '0' | PK |
| `yellow` | tinyint(1) | NO | '0' |  |
| `black` | tinyint(1) | NO | '0' |  |
| `blue_pale` | tinyint(1) | NO | '0' |  |
| `brown` | tinyint(1) | NO | '0' |  |
| `pink` | tinyint(1) | NO | '0' |  |
| `yellow_pale` | tinyint(1) | NO | '0' |  |
| `red` | tinyint(1) | NO | '0' |  |
| `green_pale` | tinyint(1) | NO | '0' |  |
| `violet` | tinyint(1) | NO | '0' |  |
| `blue` | tinyint(1) | NO | '0' |  |
| `biege` | tinyint(1) | NO | '0' |  |
| `orange` | tinyint(1) | NO | '0' |  |
| `green_1` | tinyint(1) | NO | '0' |  |
| `green_2` | tinyint(1) | NO | '0' |  |
| `green_3` | tinyint(1) | NO | '0' |  |
| `green_4` | tinyint(1) | NO | '0' |  |
| `green_5` | tinyint(1) | NO | '0' |  |
| `green_6` | tinyint(1) | NO | '0' |  |
| `green_7` | tinyint(1) | NO | '0' |  |
| `rose_1` | tinyint(1) | NO | '0' |  |
| `rose_2` | tinyint(1) | NO | '0' |  |
| `rose_3` | tinyint(1) | NO | '0' |  |
| `rose_4` | tinyint(1) | NO | '0' |  |
| `rose_5` | tinyint(1) | NO | '0' |  |
| `rose_6` | tinyint(1) | NO | '0' |  |
| `rose_7` | tinyint(1) | NO | '0' |  |
| `rose_8` | tinyint(1) | NO | '0' |  |
| `rose_9` | tinyint(1) | NO | '0' |  |
| `rose_10` | tinyint(1) | NO | '0' |  |
| `rose_11` | tinyint(1) | NO | '0' |  |
| `rose_12` | tinyint(1) | NO | '0' |  |
| `rose_13` | tinyint(1) | NO | '0' |  |
| `rose_14` | tinyint(1) | NO | '0' |  |
| `rose_15` | tinyint(1) | NO | '0' |  |
| `rose_16` | tinyint(1) | NO | '0' |  |
| `rose_17` | tinyint(1) | NO | '0' |  |
| `rose_18` | tinyint(1) | NO | '0' |  |
| `rose_19` | tinyint(1) | NO | '0' |  |
| `rose_20` | tinyint(1) | NO | '0' |  |
| `rose_21` | tinyint(1) | NO | '0' |  |
| `rose_22` | tinyint(1) | NO | '0' |  |
| `rose_23` | tinyint(1) | NO | '0' |  |
| `rose_24` | tinyint(1) | NO | '0' |  |

#### `care_encounter_financial_class`

Financial class assignment history for an encounter.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 12; primary key: `nr`; referenced from 3 PHP file(s); bound in code as `$tb_enc_fc` (include/care_api_classes/class_encounter.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | bigint(20) unsigned | NO | — | PK, AI |
| `encounter_nr` | int(11) | NO | '0' |  |
| `class_nr` | smallint(3) unsigned | NO | '0' |  |
| `date_start` | date | YES | NULL |  |
| `date_end` | date | YES | NULL |  |
| `date_create` | datetime | NO | '0000-00-00 00:00:00' |  |
| `status` | varchar(25) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_encounter_image`

Images (e.g. diagnostic scans/photos) attached to an encounter.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 14; primary key: `nr`; indexes: `KEY `encounter_nr` (`encounter_nr`)`; referenced from 3 PHP file(s); bound in code as `$tb_image` (include/care_api_classes/class_image.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | bigint(20) | NO | — | PK, AI |
| `encounter_nr` | int(11) | NO | '0' |  |
| `shot_date` | date | NO | '0000-00-00' |  |
| `shot_nr` | smallint(6) | NO | '0' |  |
| `mime_type` | varchar(10) | NO | — |  |
| `upload_date` | date | NO | '0000-00-00' |  |
| `notes` | text | NO | — |  |
| `graphic_script` | text | NO | — |  |
| `status` | varchar(25) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_encounter_immunization`

Immunizations given/recorded for an encounter.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 17; primary key: `nr`; referenced from 3 PHP file(s).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | int(10) unsigned | NO | — | PK, AI |
| `encounter_nr` | int(11) | NO | '0' |  |
| `date` | date | NO | '0000-00-00' |  |
| `type` | varchar(60) | NO | — |  |
| `medicine` | varchar(60) | NO | — |  |
| `dosage` | varchar(60) | YES | NULL |  |
| `application_type_nr` | smallint(5) unsigned | NO | '0' |  |
| `application_by` | varchar(60) | YES | NULL |  |
| `titer` | varchar(15) | YES | NULL |  |
| `refresh_date` | date | YES | NULL |  |
| `notes` | text | YES | — |  |
| `status` | varchar(25) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_encounter_location`

Ward/room/department location history of an encounter (transfers).

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 16; primary key: `nr`, `location_nr`; indexes: `KEY `type` (`type_nr`)`; `KEY `location_id` (`location_nr`)`; `KEY `encounter_nr` (`encounter_nr`)`; `KEY `location_nr` (`location_nr`)`; referenced from 4 PHP file(s); bound in code as `$tb_location` (include/care_api_classes/class_encounter.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | int(11) | NO | — | PK, AI |
| `encounter_nr` | int(11) unsigned | NO | '0' |  |
| `type_nr` | smallint(5) unsigned | NO | '0' |  |
| `location_nr` | smallint(5) unsigned | NO | '0' | PK |
| `group_nr` | smallint(5) unsigned | NO | '0' |  |
| `date_from` | date | NO | '0000-00-00' |  |
| `date_to` | date | NO | '0000-00-00' |  |
| `time_from` | time | YES | '00:00:00' |  |
| `time_to` | time | YES | NULL |  |
| `discharge_type_nr` | tinyint(3) unsigned | NO | '0' |  |
| `status` | varchar(25) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_encounter_measurement`

Vital-signs and other measurements for an encounter.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 16; primary key: `nr`; indexes: `KEY `type` (`msr_type_nr`)`; `KEY `encounter_nr` (`encounter_nr`)`; referenced from 5 PHP file(s); bound in code as `$tb_measure` (include/care_api_classes/class_charts.php), `$tb_measurement` (include/care_api_classes/class_multi.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | int(11) unsigned | NO | — | PK, AI |
| `msr_date` | date | NO | '0000-00-00' |  |
| `msr_time` | float(4,2) | NO | '0.00' |  |
| `encounter_nr` | int(11) unsigned | NO | '0' |  |
| `msr_type_nr` | tinyint(3) unsigned | NO | '0' |  |
| `value` | varchar(255) | YES | NULL |  |
| `unit_nr` | smallint(5) unsigned | YES | NULL |  |
| `unit_type_nr` | tinyint(2) unsigned | NO | '0' |  |
| `notes` | varchar(255) | YES | NULL |  |
| `measured_by` | varchar(35) | NO | — |  |
| `status` | varchar(25) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_encounter_notes`

Clinical and administrative notes attached to an encounter, typed by care_type_notes.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 30; primary key: `nr`; indexes: `KEY `encounter_nr` (`encounter_nr`)`; `KEY `type_nr` (`type_nr`)`; referenced from 8 PHP file(s); bound in code as `$tb_notes` (include/care_api_classes/class_notes.php), `$tb_notes` (include/care_api_classes/class_ward.php), `$tb_notes` (include/care_api_classes/class_multi.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | int(10) unsigned | NO | — | PK, AI |
| `encounter_nr` | int(10) unsigned | NO | '0' |  |
| `type_nr` | smallint(5) unsigned | NO | '0' |  |
| `notes` | text | NO | — |  |
| `short_notes` | varchar(25) | YES | NULL |  |
| `aux_notes` | varchar(255) | YES | NULL |  |
| `ref_notes_nr` | int(10) unsigned | NO | '0' |  |
| `staff_nr` | int(10) unsigned | NO | '0' |  |
| `staff_name` | varchar(60) | NO | — |  |
| `send_to_pid` | int(11) | NO | '0' |  |
| `send_to_name` | varchar(60) | YES | NULL |  |
| `date` | date | YES | NULL |  |
| `time` | time | YES | NULL |  |
| `location_type` | varchar(35) | YES | NULL |  |
| `location_type_nr` | tinyint(3) | NO | '0' |  |
| `location_nr` | mediumint(8) unsigned | NO | '0' |  |
| `location_id` | varchar(60) | YES | NULL |  |
| `ack_short_id` | varchar(10) | NO | — |  |
| `date_ack` | datetime | YES | NULL |  |
| `date_checked` | datetime | YES | NULL |  |
| `date_printed` | datetime | YES | NULL |  |
| `send_by_mail` | tinyint(1) | YES | NULL |  |
| `send_by_email` | tinyint(1) | YES | NULL |  |
| `send_by_fax` | tinyint(1) | YES | NULL |  |
| `status` | varchar(25) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_encounter_obstetric`

Care2X table: encounter obstetric.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 14; primary key: `encounter_nr`; indexes: `KEY `encounter_nr` (`pregnancy_nr`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `encounter_nr` | int(11) unsigned | NO | — | PK, AI |
| `pregnancy_nr` | int(11) unsigned | NO | '0' |  |
| `hospital_adm_nr` | int(11) unsigned | NO | '0' |  |
| `patient_class` | varchar(60) | NO | — |  |
| `is_discharged_not_in_labour` | tinyint(1) | YES | NULL |  |
| `is_re_admission` | tinyint(1) | YES | NULL |  |
| `referral_status` | varchar(60) | YES | NULL |  |
| `referral_reason` | text | YES | — |  |
| `status` | varchar(25) | NO | — |  |
| `history` | text | YES | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_encounter_op`

Operating-theatre (OP) documentation for an encounter.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 41; primary key: `nr`; indexes: `KEY `dept` (`dept_nr`)`; `KEY `op_room` (`op_room`)`; `KEY `op_date` (`op_date`)`; referenced from 13 PHP file(s).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | int(11) | NO | — | PK, AI |
| `year` | varchar(4) | NO | '0' |  |
| `dept_nr` | smallint(5) unsigned | NO | '0' |  |
| `op_room` | varchar(10) | NO | '0' |  |
| `op_nr` | mediumint(9) | NO | '0' |  |
| `op_date` | date | NO | '0000-00-00' |  |
| `op_src_date` | varchar(8) | NO | — |  |
| `encounter_nr` | int(10) unsigned | NO | '0' |  |
| `diagnosis` | text | NO | — |  |
| `operator` | text | NO | — |  |
| `assistant` | text | NO | — |  |
| `scrub_nurse` | text | NO | — |  |
| `rotating_nurse` | text | NO | — |  |
| `anesthesia` | varchar(30) | NO | — |  |
| `an_doctor` | text | NO | — |  |
| `op_therapy` | text | NO | — |  |
| `result_info` | text | NO | — |  |
| `entry_time` | varchar(5) | NO | — |  |
| `cut_time` | varchar(5) | NO | — |  |
| `close_time` | varchar(5) | NO | — |  |
| `exit_time` | varchar(5) | NO | — |  |
| `entry_out` | text | NO | — |  |
| `cut_close` | text | NO | — |  |
| `wait_time` | text | NO | — |  |
| `bandage_time` | text | NO | — |  |
| `repos_time` | text | NO | — |  |
| `encoding` | longtext | NO | — |  |
| `doc_date` | varchar(10) | NO | — |  |
| `doc_time` | varchar(5) | NO | — |  |
| `duty_type` | varchar(15) | NO | — |  |
| `material_codedlist` | text | NO | — |  |
| `container_codedlist` | text | NO | — |  |
| `icd_code` | text | NO | — |  |
| `ops_code` | text | NO | — |  |
| `ops_intern_code` | text | NO | — |  |
| `status` | varchar(25) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_encounter_prescription`

Prescriptions issued during an encounter (header).

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 12; primary key: `nr`; indexes: `KEY `encounter_nr` (`encounter_nr`)`; referenced from 11 PHP file(s); bound in code as `$tb_prescription` (include/care_api_classes/class_charts.php), `$tb_prescription` (include/care_api_classes/class_product.php), `$tb_prescription` (include/care_api_classes/class_multi.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | int(11) | NO | — | PK, AI |
| `encounter_nr` | int(10) unsigned | NO | '0' |  |
| `prescribe_date` | date | YES | NULL |  |
| `notes` | text | YES | — |  |
| `status` | varchar(25) | NO | — |  |
| `prescriber` | varchar(60) | NO | — |  |
| `dept_nr` | int(11) | NO | '0' |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_encounter_prescription_notes`

Notes on prescriptions.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 11; primary key: `nr`; referenced from 1 PHP file(s); bound in code as `$tb_presc_notes` (include/care_api_classes/class_charts.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | bigint(20) unsigned | NO | — | PK, AI |
| `date` | date | NO | '0000-00-00' |  |
| `prescription_nr` | int(10) unsigned | NO | '0' |  |
| `notes` | varchar(35) | YES | NULL |  |
| `short_notes` | varchar(25) | YES | NULL |  |
| `status` | varchar(25) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_encounter_prescription_sub`

Prescription line items / sub-entries.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 18; primary key: `nr`; indexes: `KEY `prescription_nr` (`prescription_nr`)`; referenced from 7 PHP file(s); bound in code as `$tb_prescription_sub` (include/care_api_classes/class_charts.php), `$tb_sub` (include/care_api_classes/class_prescription.php), `$tb_prescription_sub` (include/care_api_classes/class_product.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | int(11) | NO | — | PK, AI |
| `prescription_nr` | int(11) | NO | '0' |  |
| `prescription_type_nr` | smallint(5) | NO | '0' |  |
| `bestellnum` | varchar(20) | NO | '0' |  |
| `article` | varchar(100) | NO | — |  |
| `drug_class` | varchar(60) | NO | — |  |
| `dosage` | varchar(255) | NO | — |  |
| `admin_time` | varchar(50) | NO | '00' |  |
| `quantity` | varchar(10) | NO | '0' |  |
| `application_type_nr` | smallint(5) | NO | '0' |  |
| `sub_speed` | double(5,3) | YES | NULL |  |
| `notes_sub` | text | YES | — |  |
| `color_marker` | varchar(10) | NO | — |  |
| `is_stopped` | tinyint(1) | NO | '0' |  |
| `stop_date` | date | YES | NULL |  |
| `status` | varchar(25) | NO | — |  |
| `companion` | varchar(50) | NO | '-1' |  |
| `price` | decimal(10,2) | NO | '0.00' |  |

#### `care_encounter_procedure`

Procedures performed during an encounter (OPS-coded).

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 19; primary key: `procedure_nr`; indexes: `KEY `encounter_nr` (`encounter_nr`)`; referenced from 2 PHP file(s); bound in code as `$tb_procedure` (include/care_api_classes/class_drg.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `procedure_nr` | int(11) | NO | — | PK, AI |
| `encounter_nr` | int(11) | NO | '0' |  |
| `op_nr` | int(11) | NO | '0' |  |
| `date` | datetime | NO | '0000-00-00 00:00:00' |  |
| `code` | varchar(25) | NO | — |  |
| `code_parent` | varchar(25) | NO | — |  |
| `group_nr` | mediumint(8) unsigned | NO | '0' |  |
| `code_version` | tinyint(4) | NO | '0' |  |
| `localcode` | varchar(35) | NO | — |  |
| `category_nr` | tinyint(3) unsigned | NO | '0' |  |
| `localization` | varchar(35) | NO | — |  |
| `responsible_clinician` | varchar(60) | NO | — |  |
| `responsible_dept_nr` | smallint(5) unsigned | NO | '0' |  |
| `status` | varchar(25) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_encounter_sickconfirm`

Sick-leave confirmations issued for an encounter.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 14; primary key: `nr`; indexes: `KEY `encounter_nr` (`encounter_nr`)`; referenced from 1 PHP file(s); bound in code as `$tb_sickconfirm` (include/care_api_classes/class_encounter.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | int(11) | NO | — | PK, AI |
| `encounter_nr` | int(11) | NO | '0' |  |
| `date_confirm` | date | NO | '0000-00-00' |  |
| `date_start` | date | NO | '0000-00-00' |  |
| `date_end` | date | NO | '0000-00-00' |  |
| `date_create` | date | NO | '0000-00-00' |  |
| `diagnosis` | text | NO | — |  |
| `dept_nr` | smallint(6) | NO | '0' |  |
| `status` | varchar(25) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_type_encounter`

Lookup/reference values: encounter types (LD_var = localized label variable).

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 12; primary key: `type_nr`; referenced from 1 PHP file(s); bound in code as `$tb_enc_type` (include/care_api_classes/class_encounter.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `type_nr` | int(10) unsigned | NO | — | PK, AI |
| `type` | varchar(35) | NO | — |  |
| `name` | varchar(35) | NO | — |  |
| `LD_var` | varchar(25) | NO | '0' |  |
| `description` | varchar(255) | NO | — |  |
| `hide_from` | tinyint(4) | NO | '0' |  |
| `status` | varchar(25) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |


### A. Nursing, wards & duty

#### `care_dutyplan_oncall`

On-call duty plans.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 15; primary key: `nr`; indexes: `KEY `dept_nr` (`dept_nr`)`; referenced from 2 PHP file(s); bound in code as `$tb_dpoc` (include/care_api_classes/class_personell.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | bigint(20) unsigned | NO | — | PK, AI |
| `dept_nr` | int(10) unsigned | NO | '0' |  |
| `role_nr` | tinyint(3) unsigned | NO | '0' |  |
| `year` | year(4) | NO | '0000' |  |
| `month` | char(2) | NO | — |  |
| `duty_1_txt` | text | NO | — |  |
| `duty_2_txt` | text | NO | — |  |
| `duty_1_pnr` | text | NO | — |  |
| `duty_2_pnr` | text | NO | — |  |
| `status` | varchar(25) | NO | — |  |
| `history` | text | YES | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_room`

Rooms within wards.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 17; primary key: `nr`, `type_nr`, `ward_nr`, `dept_nr`; indexes: `KEY `room_nr` (`room_nr`)`; `KEY `ward_nr` (`ward_nr`)`; `KEY `dept_nr` (`dept_nr`)`; referenced from 5 PHP file(s); bound in code as `$tb_room` (include/care_api_classes/class_department.php), `$tb_room` (include/care_api_classes/class_oproom.php), `$tb_room` (include/care_api_classes/class_ward.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | int(8) unsigned | NO | — | PK, AI |
| `type_nr` | tinyint(3) unsigned | NO | '0' | PK |
| `date_create` | date | NO | '0000-00-00' |  |
| `date_close` | date | NO | '0000-00-00' |  |
| `is_temp_closed` | tinyint(1) | YES | '0' |  |
| `room_nr` | smallint(5) unsigned | NO | '0' |  |
| `ward_nr` | smallint(5) unsigned | NO | '0' | PK |
| `dept_nr` | smallint(5) unsigned | NO | '0' | PK |
| `nr_of_beds` | tinyint(3) unsigned | NO | '1' |  |
| `closed_beds` | varchar(255) | NO | — |  |
| `info` | varchar(60) | YES | NULL |  |
| `status` | varchar(25) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_standby_duty_report`

Standby duty reports.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 18; primary key: `report_nr`; indexes: `KEY `report_nr` (`report_nr`)`; referenced from 1 PHP file(s).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `report_nr` | int(11) | NO | — | PK, AI |
| `dept` | varchar(15) | NO | — |  |
| `date` | date | NO | '0000-00-00' |  |
| `standby_name` | varchar(35) | NO | — |  |
| `standby_start` | time | NO | '00:00:00' |  |
| `standby_end` | time | NO | '00:00:00' |  |
| `oncall_name` | varchar(35) | NO | — |  |
| `oncall_start` | time | NO | '00:00:00' |  |
| `oncall_end` | time | NO | '00:00:00' |  |
| `op_room` | char(2) | NO | — |  |
| `diagnosis_therapy` | text | NO | — |  |
| `encoding` | text | NO | — |  |
| `status` | varchar(20) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_target_test`

Target/goal test definitions (wide legacy table).

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 84; primary key: `nr`; unique: `UNIQUE KEY `nr` (`nr`)`; referenced from 1 PHP file(s); bound in code as `$tb_notes` (include/care_api_classes/class_target.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | bigint(20) | NO | — | PK, AI |
| `encounter_nr` | varchar(20) | NO | — |  |
| `staff_nr` | varchar(20) | NO | — |  |
| `staff_name` | varchar(255) | YES | NULL |  |
| `location_id` | varchar(20) | NO | — |  |
| `history` | varchar(255) | NO | — |  |
| `modify_id` | varchar(255) | NO | — |  |
| `modify_time` | varchar(255) | NO | — |  |
| `create_id` | varchar(255) | NO | — |  |
| `create_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `tipo_costituzionale` | varchar(255) | YES | NULL |  |
| `condizioni_generali` | varchar(255) | YES | NULL |  |
| `stato_nutrizione` | varchar(255) | YES | NULL |  |
| `decubito` | varchar(255) | YES | NULL |  |
| `psiche` | varchar(255) | YES | NULL |  |
| `cute` | varchar(255) | YES | NULL |  |
| `descrizione_mucose` | varchar(255) | YES | NULL |  |
| `annessi_cutanei` | varchar(255) | YES | NULL |  |
| `edemi` | varchar(255) | YES | NULL |  |
| `sottocutaneo_descrizione` | varchar(255) | YES | NULL |  |
| `temperatura` | varchar(255) | YES | NULL |  |
| `polso_battiti` | varchar(255) | YES | NULL |  |
| `polso` | varchar(255) | YES | NULL |  |
| `pressione_max` | varchar(255) | YES | NULL |  |
| `pressione_min` | varchar(255) | YES | NULL |  |
| `linfoghiandolare_descrizione` | varchar(255) | YES | NULL |  |
| `capo_descrizione` | varchar(255) | YES | NULL |  |
| `globi_oculari` | varchar(255) | YES | NULL |  |
| `sclere_descrizione` | varchar(255) | YES | NULL |  |
| `pupille` | varchar(255) | YES | NULL |  |
| `riflesso_corneale` | varchar(255) | YES | NULL |  |
| `orecchie` | varchar(255) | YES | NULL |  |
| `naso` | varchar(255) | YES | NULL |  |
| `cavo_orofaringeo` | varchar(255) | YES | NULL |  |
| `lingua` | varchar(255) | YES | NULL |  |
| `dentatura` | varchar(255) | YES | NULL |  |
| `tonsille` | varchar(255) | YES | NULL |  |
| `collo_forma` | varchar(255) | YES | NULL |  |
| `mobilita` | varchar(255) | YES | NULL |  |
| `atteggiamento` | varchar(255) | YES | NULL |  |
| `giugulari_turgide` | varchar(255) | YES | NULL |  |
| `tiroide_normale` | varchar(255) | YES | NULL |  |
| `collo_descrizione` | varchar(255) | YES | NULL |  |
| `mammelle` | varchar(255) | YES | NULL |  |
| `torace_forma` | varchar(255) | YES | NULL |  |
| `reperti_torace` | varchar(255) | YES | NULL |  |
| `ispezione_respiratoria` | varchar(255) | YES | NULL |  |
| `palpazione_respiratoria` | varchar(255) | YES | NULL |  |
| `percussione_respiratoria` | varchar(255) | YES | NULL |  |
| `ascoltazione_respiratoria` | varchar(255) | YES | NULL |  |
| `reperti_respiratoria` | varchar(255) | YES | NULL |  |
| `fegato_descrizione` | varchar(255) | YES | NULL |  |
| `epatomegalia` | varchar(255) | YES | NULL |  |
| `murphy` | varchar(255) | YES | NULL |  |
| `colecisti_palpabile` | varchar(255) | YES | NULL |  |
| `reperti_fegato` | varchar(255) | YES | NULL |  |
| `milza_descrizione` | varchar(255) | YES | NULL |  |
| `reperti_milza` | varchar(255) | YES | NULL |  |
| `urogenitale_descrizione` | varchar(255) | YES | NULL |  |
| `esplorazione_vaginale` | varchar(255) | YES | NULL |  |
| `reperti_genitale` | varchar(255) | YES | NULL |  |
| `osteoarticolare_descrizione` | varchar(255) | YES | NULL |  |
| `muscolare_descrizione` | varchar(255) | YES | NULL |  |
| `reperti_muscolare` | varchar(255) | YES | NULL |  |
| `nervoso_descrizione` | varchar(255) | YES | NULL |  |
| `nervi_cranici` | varchar(255) | YES | NULL |  |
| `riflessi_superficiali` | varchar(255) | YES | NULL |  |
| `reperti_nervoso` | varchar(255) | YES | NULL |  |
| `ispezione_cuore` | varchar(255) | YES | NULL |  |
| `palpazione_cuore` | varchar(255) | YES | NULL |  |
| `percussione_cuore` | varchar(255) | YES | NULL |  |
| `ascoltazione_cuore` | varchar(255) | YES | NULL |  |
| `reperti_cuore` | varchar(255) | YES | NULL |  |
| `vasi_periferici_descrizione` | varchar(255) | YES | NULL |  |
| `arterie` | varchar(255) | YES | NULL |  |
| `vene` | varchar(255) | YES | NULL |  |
| `reperti_vasi` | varchar(255) | YES | NULL |  |
| `addome_descrizione` | varchar(255) | YES | NULL |  |
| `addome_ispezione` | varchar(255) | YES | NULL |  |
| `addome_palpazione` | varchar(255) | YES | NULL |  |
| `addome_percussione` | varchar(255) | YES | NULL |  |
| `addome_ascoltazione` | varchar(255) | YES | NULL |  |
| `rettale` | varchar(255) | YES | NULL |  |
| `reperti_addome` | varchar(255) | YES | NULL |  |

#### `care_type_room`

Lookup/reference values: room types (LD_var = localized label variable).

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 10; primary key: `nr`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | smallint(5) unsigned | NO | — | PK, AI |
| `type` | varchar(35) | NO | — |  |
| `name` | varchar(35) | NO | — |  |
| `LD_var` | varchar(35) | NO | — |  |
| `description` | varchar(255) | NO | — |  |
| `status` | varchar(25) | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_ward`

Wards (nursing stations) with bed/room configuration.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 18; primary key: `nr`; indexes: `KEY `ward_id` (`ward_id`)`; referenced from 10 PHP file(s); bound in code as `$tb_ward` (include/care_api_classes/class_oproom.php), `$tb_ward` (include/care_api_classes/class_ward.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | smallint(5) unsigned | NO | — | PK, AI |
| `ward_id` | varchar(35) | NO | — |  |
| `name` | varchar(35) | NO | — |  |
| `is_temp_closed` | tinyint(1) | NO | '0' |  |
| `date_create` | date | NO | '0000-00-00' |  |
| `date_close` | date | NO | '0000-00-00' |  |
| `description` | text | YES | — |  |
| `info` | tinytext | YES | — |  |
| `dept_nr` | smallint(5) unsigned | NO | '0' |  |
| `room_nr_start` | smallint(6) | NO | '0' |  |
| `room_nr_end` | smallint(6) | NO | '0' |  |
| `roomprefix` | varchar(4) | YES | NULL |  |
| `status` | varchar(25) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(25) | NO | '0' |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(25) | NO | '0' |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_yellow_paper`

Yellow-paper (nursing chart) documentation.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 50; primary key: `nr`; unique: `UNIQUE KEY `nr` (`nr`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `encounter_nr` | bigint(20) | NO | — |  |
| `staff_name` | varchar(20) | YES | NULL |  |
| `location_id` | varchar(20) | YES | NULL |  |
| `history` | text | YES | — |  |
| `create_id` | varchar(20) | YES | NULL |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |
| `sunto_anamnestico` | text | YES | — |  |
| `stato_presente` | text | YES | — |  |
| `altezza` | double(15,3) | YES | NULL |  |
| `peso` | double(15,3) | YES | NULL |  |
| `norm` | varchar(20) | YES | NULL |  |
| `dati_urine` | varchar(20) | YES | NULL |  |
| `dati_sangue` | varchar(20) | YES | NULL |  |
| `dati_altro` | varchar(20) | YES | NULL |  |
| `diagnosi` | text | YES | — |  |
| `terapia` | text | YES | — |  |
| `malattie_ereditarie` | text | YES | — |  |
| `padre` | text | YES | — |  |
| `madre` | text | YES | — |  |
| `fratelli` | text | YES | — |  |
| `coniuge` | text | YES | — |  |
| `figli` | text | YES | — |  |
| `paesi_esteri` | text | YES | — |  |
| `abitazione` | text | YES | — |  |
| `lavoro_pregresso` | text | YES | — |  |
| `lavoro_presente` | text | YES | — |  |
| `lavoro_attuale` | text | YES | — |  |
| `ambiente_lavoro` | text | YES | — |  |
| `gas_lavoro` | text | YES | — |  |
| `tossiche_lavoro` | text | YES | — |  |
| `conviventi` | text | YES | — |  |
| `prematuro` | varchar(4) | YES | NULL |  |
| `eutocico` | varchar(4) | YES | NULL |  |
| `fisiologici_normali` | varchar(4) | YES | NULL |  |
| `fisiologici_tardivi` | varchar(4) | YES | NULL |  |
| `mestruazione` | text | YES | — |  |
| `gravidanze` | text | YES | — |  |
| `militare` | text | YES | — |  |
| `alcolici` | varchar(20) | YES | NULL |  |
| `caffe` | varchar(20) | YES | NULL |  |
| `fumo` | varchar(20) | YES | NULL |  |
| `droghe` | varchar(20) | YES | NULL |  |
| `sete` | varchar(20) | YES | NULL |  |
| `alvo` | varchar(20) | YES | NULL |  |
| `diuresi` | varchar(20) | YES | NULL |  |
| `anamnesi_remota` | text | YES | — |  |
| `anamnesi_prossima` | text | YES | — |  |
| `nr` | bigint(20) | NO | — | PK, AI |
| `modify_id` | text | YES | — |  |
| `modify_time` | timestamp | NO | '0000-00-00 00:00:00' |  |


### A. Pharmacy, products & stock

#### `care_cafe_menu`

Cafeteria menu.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 8; primary key: **none declared**; indexes: `KEY `item` (`item`,`lang`)`; `KEY `cdate` (`cdate`)`; unique: `UNIQUE KEY `item_2` (`item`)`; referenced from 3 PHP file(s).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `item` | int(11) | NO | — | AI |
| `lang` | varchar(10) | NO | 'en' |  |
| `cdate` | date | NO | '0000-00-00' |  |
| `menu` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_cafe_prices`

Cafeteria prices.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 12; primary key: **none declared**; indexes: `KEY `item` (`item`)`; `KEY `lang` (`lang`)`; referenced from 4 PHP file(s).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `item` | int(11) | NO | — | AI |
| `lang` | varchar(10) | NO | 'en' |  |
| `productgroup` | tinytext | NO | — |  |
| `article` | tinytext | NO | — |  |
| `description` | tinytext | NO | — |  |
| `price` | varchar(10) | NO | — |  |
| `unit` | tinytext | NO | — |  |
| `pic_filename` | tinytext | NO | — |  |
| `modify_id` | varchar(25) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(25) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_med_ordercatalog`

Medical-supply order catalogue entries.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 10; primary key: `item_no`; indexes: `KEY `item_no` (`item_no`)`; referenced from 5 PHP file(s); bound in code as `$tb_mocat` (include/care_api_classes/class_product.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `item_no` | int(11) | NO | — | PK, AI |
| `dept_nr` | int(3) | NO | '0' |  |
| `hit` | int(11) | NO | '0' |  |
| `artikelname` | tinytext | NO | — |  |
| `bestellnum` | varchar(20) | NO | — |  |
| `minorder` | int(4) | NO | '0' |  |
| `maxorder` | int(4) | NO | '0' |  |
| `proorder` | tinytext | NO | — |  |
| `dose` | tinytext | YES | — |  |
| `packing` | tinytext | YES | — |  |

#### `care_med_orderlist`

Medical-supply orders.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 18; primary key: `order_nr`; indexes: `KEY `item_nr` (`order_nr`)`; `KEY `dept` (`dept_nr`)`; referenced from 9 PHP file(s); bound in code as `$tb_molist` (include/care_api_classes/class_product.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `order_nr` | int(11) | NO | — | PK, AI |
| `dept_nr` | int(3) | NO | '0' |  |
| `order_date` | date | NO | '0000-00-00' |  |
| `order_time` | time | NO | '00:00:00' |  |
| `articles` | text | NO | — |  |
| `extra1` | tinytext | NO | — |  |
| `extra2` | text | NO | — |  |
| `validator` | tinytext | NO | — |  |
| `ip_addr` | tinytext | NO | — |  |
| `priority` | tinytext | NO | — |  |
| `status` | varchar(25) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |
| `sent_datetime` | datetime | NO | '0000-00-00 00:00:00' |  |
| `process_datetime` | datetime | NO | '0000-00-00 00:00:00' |  |

#### `care_med_products_main`

Medical-supply product catalogue (main).

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 26; primary key: `bestellnum`; indexes: `KEY `bestellnum` (`bestellnum`)`; referenced from 8 PHP file(s); bound in code as `$tb_mmain` (include/care_api_classes/class_product.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `bestellnum` | varchar(25) | NO | — | PK |
| `artikelnum` | tinytext | NO | — |  |
| `industrynum` | tinytext | NO | — |  |
| `artikelname` | tinytext | NO | — |  |
| `generic` | tinytext | NO | — |  |
| `description` | text | NO | — |  |
| `packing` | tinytext | NO | — |  |
| `dose` | tinytext | YES | — |  |
| `minorder` | int(4) | NO | '0' |  |
| `maxorder` | int(4) | NO | '0' |  |
| `proorder` | tinytext | NO | — |  |
| `picfile` | tinytext | NO | — |  |
| `encoder` | tinytext | NO | — |  |
| `enc_date` | tinytext | NO | — |  |
| `enc_time` | tinytext | NO | — |  |
| `lock_flag` | tinyint(1) | NO | '0' |  |
| `medgroup` | text | NO | — |  |
| `cave` | tinytext | NO | — |  |
| `status` | varchar(20) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |
| `depot` | tinytext | YES | — |  |
| `minpcs` | int(99) unsigned | NO | '0' |  |

#### `care_op_med_doc`

Care2X table: op med doc.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 22; primary key: `nr`; indexes: `KEY `encounter_nr` (`encounter_nr`)`; referenced from 3 PHP file(s).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | bigint(20) unsigned | NO | — | PK, AI |
| `op_date` | varchar(12) | NO | — |  |
| `operator` | tinytext | NO | — |  |
| `encounter_nr` | int(11) unsigned | NO | '0' |  |
| `dept_nr` | smallint(5) unsigned | NO | '0' |  |
| `diagnosis` | text | NO | — |  |
| `localize` | text | NO | — |  |
| `therapy` | text | NO | — |  |
| `special` | text | NO | — |  |
| `class_s` | tinyint(4) | NO | '0' |  |
| `class_m` | tinyint(4) | NO | '0' |  |
| `class_l` | tinyint(4) | NO | '0' |  |
| `op_start` | varchar(8) | NO | — |  |
| `op_end` | varchar(8) | NO | — |  |
| `scrub_nurse` | varchar(70) | NO | — |  |
| `op_room` | varchar(10) | NO | — |  |
| `status` | varchar(15) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_pharma_ordercatalog`

Pharmacy order catalogue entries.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 11; primary key: **none declared**; indexes: `KEY `item_no` (`item_no`)`; referenced from 5 PHP file(s); bound in code as `$tb_pocat` (include/care_api_classes/class_product.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `item_no` | int(11) | NO | — | AI |
| `dept_nr` | int(3) | NO | '0' |  |
| `hit` | int(11) | NO | '0' |  |
| `artikelname` | tinytext | NO | — |  |
| `bestellnum` | varchar(20) | NO | — |  |
| `minorder` | int(4) | NO | '0' |  |
| `maxorder` | int(4) | NO | '0' |  |
| `proorder` | tinytext | NO | — |  |
| `dose` | tinytext | YES | — |  |
| `packing` | tinytext | YES | — |  |
| `quantity` | double | NO | '0' |  |

#### `care_pharma_orderlist`

Pharmacy orders (header/list).

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 18; primary key: `order_nr`, `dept_nr`; indexes: `KEY `dept` (`dept_nr`)`; `KEY `order_nr` (`order_nr`)`; referenced from 9 PHP file(s); bound in code as `$tb_polist` (include/care_api_classes/class_product.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `order_nr` | int(11) | NO | — | PK, AI |
| `dept_nr` | int(3) | NO | '0' | PK |
| `order_date` | date | NO | '0000-00-00' |  |
| `order_time` | time | NO | '00:00:00' |  |
| `articles` | text | NO | — |  |
| `extra1` | tinytext | NO | — |  |
| `extra2` | text | NO | — |  |
| `validator` | tinytext | NO | — |  |
| `ip_addr` | tinytext | NO | — |  |
| `priority` | tinytext | NO | — |  |
| `status` | varchar(25) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |
| `sent_datetime` | datetime | NO | '0000-00-00 00:00:00' |  |
| `process_datetime` | datetime | NO | '0000-00-00 00:00:00' |  |

#### `care_pharma_products_main`

Pharmacy product catalogue (main).

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 27; primary key: `bestellnum`; seed INSERT statements in installer: 20; referenced from 10 PHP file(s); bound in code as `$tb_pmain` (include/care_api_classes/class_product.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `bestellnum` | varchar(25) | NO | — | PK |
| `id_sub` | int(11) | NO | — |  |
| `artikelnum` | tinytext | NO | — |  |
| `industrynum` | tinytext | NO | — |  |
| `artikelname` | tinytext | NO | — |  |
| `generic` | tinytext | NO | — |  |
| `description` | text | NO | — |  |
| `packing` | tinytext | NO | — |  |
| `dose` | tinytext | NO | — |  |
| `minorder` | int(4) | NO | '0' |  |
| `maxorder` | int(4) | NO | '0' |  |
| `proorder` | tinytext | NO | — |  |
| `picfile` | tinytext | NO | — |  |
| `encoder` | tinytext | NO | — |  |
| `enc_date` | tinytext | NO | — |  |
| `enc_time` | tinytext | NO | — |  |
| `lock_flag` | tinyint(1) | NO | '0' |  |
| `medgroup` | text | NO | — |  |
| `cave` | tinytext | NO | — |  |
| `status` | varchar(20) | NO | — |  |
| `minpcs` | int(99) unsigned | NO | '0' |  |
| `depot` | tinytext | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_steri_products_main`

Sterile-supplies product catalogue.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 16; primary key: **none declared**; referenced from 1 PHP file(s).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `bestellnum` | int(15) unsigned | NO | '0' |  |
| `containernum` | varchar(15) | NO | — |  |
| `industrynum` | tinytext | NO | — |  |
| `containername` | varchar(40) | NO | — |  |
| `description` | text | NO | — |  |
| `packing` | tinytext | NO | — |  |
| `minorder` | int(4) unsigned | NO | '0' |  |
| `maxorder` | int(4) unsigned | NO | '0' |  |
| `proorder` | tinytext | NO | — |  |
| `picfile` | tinytext | NO | — |  |
| `encoder` | tinytext | NO | — |  |
| `enc_date` | tinytext | NO | — |  |
| `enc_time` | tinytext | NO | — |  |
| `lock_flag` | tinyint(1) | NO | '0' |  |
| `medgroup` | text | NO | — |  |
| `cave` | tinytext | NO | — |  |


### A. Laboratory & diagnostics

#### `care_category_diagnosis`

Categories: diagnosis.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 14; primary key: `nr`; referenced from 2 PHP file(s); bound in code as `$tb_cat_diag` (include/care_api_classes/class_drg.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | tinyint(3) unsigned | NO | '0' | PK |
| `category` | varchar(35) | NO | — |  |
| `name` | varchar(35) | NO | — |  |
| `LD_var` | varchar(35) | NO | — |  |
| `short_code` | char(1) | NO | — |  |
| `LD_var_short_code` | varchar(25) | NO | — |  |
| `description` | varchar(255) | NO | — |  |
| `hide_from` | varchar(255) | NO | '0' |  |
| `status` | varchar(25) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_diagnosis_localcode`

Local diagnosis codes.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 20; primary key: `localcode`; indexes: `KEY `diagnosis_code` (`localcode`)`; referenced from 1 PHP file(s); bound in code as `$tb_localcode` (include/care_api_classes/class_drg.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `localcode` | varchar(12) | NO | — | PK |
| `description` | text | NO | — |  |
| `class_sub` | varchar(5) | NO | — |  |
| `type` | varchar(10) | NO | — |  |
| `inclusive` | text | NO | — |  |
| `exclusive` | text | NO | — |  |
| `notes` | text | NO | — |  |
| `std_code` | char(1) | NO | — |  |
| `sub_level` | tinyint(4) | NO | '0' |  |
| `remarks` | text | NO | — |  |
| `extra_codes` | text | NO | — |  |
| `extra_subclass` | text | NO | — |  |
| `search_keys` | varchar(255) | NO | — |  |
| `use_frequency` | int(11) | NO | '0' |  |
| `status` | varchar(25) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_img_diagnostic`

Care2X table: img diagnostic.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 16; primary key: `nr`; indexes: `KEY `encounter_nr` (`pid`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | bigint(20) | NO | — | PK, AI |
| `pid` | int(11) | NO | '0' |  |
| `encounter_nr` | int(11) | NO | '0' |  |
| `doc_ref_ids` | varchar(255) | YES | NULL |  |
| `img_type` | varchar(10) | NO | — |  |
| `max_nr` | tinyint(2) | YES | '0' |  |
| `upload_date` | date | NO | '0000-00-00' |  |
| `cancel_date` | date | NO | '0000-00-00' |  |
| `cancel_by` | varchar(35) | YES | NULL |  |
| `notes` | text | YES | — |  |
| `status` | varchar(25) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_test_findings_baclabor`

Bacteriology findings/results.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 23; primary key: `batch_nr`, `encounter_nr`, `room_nr`, `dept_nr`; indexes: `KEY `findings_date` (`findings_date`)`; `KEY `rec_date` (`rec_date`)`; referenced from 1 PHP file(s); bound in code as `$tb_find_bac` (include/care_api_classes/class_diagnostics.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `batch_nr` | int(11) | NO | '0' | PK |
| `encounter_nr` | int(11) unsigned | NO | '0' | PK |
| `room_nr` | varchar(10) | NO | — | PK |
| `dept_nr` | smallint(5) unsigned | NO | '0' | PK |
| `notes` | varchar(255) | NO | — |  |
| `findings_init` | tinyint(1) | NO | '0' |  |
| `findings_current` | tinyint(1) | NO | '0' |  |
| `findings_final` | tinyint(1) | NO | '0' |  |
| `entry_nr` | varchar(10) | NO | — |  |
| `rec_date` | date | NO | '0000-00-00' |  |
| `type_general` | text | NO | — |  |
| `resist_anaerob` | text | NO | — |  |
| `resist_aerob` | text | NO | — |  |
| `findings` | text | NO | — |  |
| `doctor_id` | varchar(35) | NO | — |  |
| `findings_date` | date | NO | '0000-00-00' |  |
| `findings_time` | time | NO | '00:00:00' |  |
| `status` | varchar(10) | NO | — |  |
| `history` | text | YES | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_test_findings_baclabor_sub`

Care2X table: test findings baclabor sub.

Source: main installer. Engine: InnoDB; charset: latin1; columns: 15; primary key: `sub_id`; referenced from 1 PHP file(s); bound in code as `$tb_find_bac_sub` (include/care_api_classes/class_diagnostics.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `sub_id` | int(40) | NO | — | PK, AI |
| `batch_nr` | int(11) | NO | '0' |  |
| `encounter_nr` | int(11) | NO | '0' |  |
| `type_general` | varchar(255) | NO | '0' |  |
| `resist_anaerob` | varchar(255) | NO | '0' |  |
| `resist_aerob` | varchar(255) | NO | '0' |  |
| `findings` | varchar(255) | NO | '0' |  |
| `findings_date` | date | NO | '0000-00-00' |  |
| `findings_time` | time | NO | '00:00:00' |  |
| `status` | varchar(255) | YES | NULL |  |
| `history` | text | YES | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | YES | NULL |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_test_findings_chemlab`

Chemistry laboratory findings/results.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 15; primary key: `batch_nr`, `encounter_nr`, `job_id`; referenced from 1 PHP file(s); bound in code as `$tb_find_chemlab` (include/care_api_classes/class_lab.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `batch_nr` | int(11) | NO | — | PK, AI |
| `encounter_nr` | int(11) | NO | '0' | PK |
| `job_id` | varchar(25) | NO | — | PK |
| `test_date` | date | NO | '0000-00-00' |  |
| `test_time` | time | NO | '00:00:00' |  |
| `group_id` | varchar(30) | NO | — |  |
| `serial_value` | text | NO | — |  |
| `validator` | varchar(15) | NO | — |  |
| `validate_dt` | datetime | NO | '0000-00-00 00:00:00' |  |
| `status` | varchar(20) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_test_findings_chemlabor_sub`

Care2X table: test findings chemlabor sub.

Source: main installer. Engine: InnoDB; charset: latin1; columns: 12; primary key: `sub_id`; referenced from 1 PHP file(s); bound in code as `$tb_find_chemlab_sub` (include/care_api_classes/class_lab.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `sub_id` | int(40) | NO | — | PK, AI |
| `batch_nr` | int(11) | NO | '0' |  |
| `job_id` | varchar(25) | NO | '0' |  |
| `encounter_nr` | int(11) | NO | '0' |  |
| `paramater_name` | varchar(255) | YES | '0' |  |
| `parameter_value` | varchar(255) | YES | '0' |  |
| `status` | varchar(255) | YES | NULL |  |
| `history` | text | YES | — |  |
| `test_date` | date | NO | '0000-00-00' |  |
| `test_time` | time | YES | NULL |  |
| `create_id` | varchar(35) | YES | NULL |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_test_findings_patho`

Pathology findings/results.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 18; primary key: `batch_nr`, `encounter_nr`, `room_nr`, `dept_nr`; indexes: `KEY `send_date` (`findings_date`)`; `KEY `findings_date` (`findings_date`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `batch_nr` | int(11) | NO | '0' | PK |
| `encounter_nr` | int(11) unsigned | NO | '0' | PK |
| `room_nr` | varchar(10) | NO | — | PK |
| `dept_nr` | smallint(5) unsigned | NO | '0' | PK |
| `material` | text | NO | — |  |
| `macro` | text | NO | — |  |
| `micro` | text | NO | — |  |
| `findings` | text | NO | — |  |
| `diagnosis` | text | NO | — |  |
| `doctor_id` | varchar(35) | NO | — |  |
| `findings_date` | date | NO | '0000-00-00' |  |
| `findings_time` | time | NO | '00:00:00' |  |
| `status` | varchar(10) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_test_findings_radio`

Radiology findings/results.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 15; primary key: `batch_nr`, `encounter_nr`; indexes: `KEY `send_date` (`findings_date`)`; `KEY `findings_date` (`findings_date`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `batch_nr` | int(11) unsigned | NO | '0' | PK |
| `encounter_nr` | int(11) unsigned | NO | '0' | PK |
| `room_nr` | smallint(5) unsigned | NO | '0' |  |
| `dept_nr` | smallint(5) unsigned | NO | '0' |  |
| `findings` | text | NO | — |  |
| `diagnosis` | text | NO | — |  |
| `doctor_id` | varchar(35) | NO | — |  |
| `findings_date` | date | NO | '0000-00-00' |  |
| `findings_time` | time | NO | '00:00:00' |  |
| `status` | varchar(10) | NO | — |  |
| `history` | text | YES | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_test_param`

Laboratory test parameter definitions (reference ranges, units, groups).

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 48; primary key: `nr`, `group_id`; seed INSERT statements in installer: 3; referenced from 1 PHP file(s); bound in code as `$tb_test_param` (include/care_api_classes/class_lab.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | smallint(5) unsigned | NO | — | PK, AI |
| `group_id` | varchar(35) | NO | — | PK |
| `name` | varchar(35) | NO | — |  |
| `id` | varchar(50) | NO | — |  |
| `sort_nr` | tinyint(4) | NO | '0' |  |
| `msr_unit` | varchar(15) | NO | — |  |
| `status` | varchar(25) | NO | — |  |
| `median` | varchar(20) | YES | ' ' |  |
| `hi_bound` | varchar(20) | YES | ' ' |  |
| `lo_bound` | varchar(20) | YES | ' ' |  |
| `hi_critical` | varchar(20) | YES | ' ' |  |
| `lo_critical` | varchar(20) | YES | ' ' |  |
| `hi_toxic` | varchar(20) | YES | ' ' |  |
| `lo_toxic` | varchar(20) | YES | ' ' |  |
| `median_f` | varchar(20) | YES | ' ' |  |
| `hi_bound_f` | varchar(20) | YES | ' ' |  |
| `lo_bound_f` | varchar(20) | YES | ' ' |  |
| `hi_critical_f` | varchar(20) | YES | ' ' |  |
| `lo_critical_f` | varchar(20) | YES | ' ' |  |
| `hi_toxic_f` | varchar(20) | YES | ' ' |  |
| `lo_toxic_f` | varchar(20) | YES | ' ' |  |
| `median_n` | varchar(20) | YES | ' ' |  |
| `hi_bound_n` | varchar(20) | YES | ' ' |  |
| `lo_bound_n` | varchar(20) | YES | ' ' |  |
| `hi_critical_n` | varchar(20) | YES | ' ' |  |
| `lo_critical_n` | varchar(20) | YES | ' ' |  |
| `hi_toxic_n` | varchar(20) | YES | ' ' |  |
| `lo_toxic_n` | varchar(20) | YES | ' ' |  |
| `median_y` | varchar(20) | YES | ' ' |  |
| `hi_bound_y` | varchar(20) | YES | ' ' |  |
| `lo_bound_y` | varchar(20) | YES | ' ' |  |
| `hi_critical_y` | varchar(20) | YES | ' ' |  |
| `lo_critical_y` | varchar(20) | YES | ' ' |  |
| `hi_toxic_y` | varchar(20) | YES | ' ' |  |
| `lo_toxic_y` | varchar(20) | YES | ' ' |  |
| `median_c` | varchar(20) | YES | ' ' |  |
| `hi_bound_c` | varchar(20) | YES | ' ' |  |
| `lo_bound_c` | varchar(20) | YES | ' ' |  |
| `hi_critical_c` | varchar(20) | YES | ' ' |  |
| `lo_critical_c` | varchar(20) | YES | ' ' |  |
| `hi_toxic_c` | varchar(20) | YES | ' ' |  |
| `lo_toxic_c` | varchar(20) | YES | ' ' |  |
| `method` | varchar(255) | YES | ' ' |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_test_request_baclabor`

Bacteriology laboratory test requests.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 16; primary key: `batch_nr`; indexes: `KEY `send_date` (`send_date`)`; referenced from 1 PHP file(s); bound in code as `$tb_req_bac` (include/care_api_classes/class_diagnostics.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `batch_nr` | int(11) | NO | — | PK, AI |
| `encounter_nr` | int(11) unsigned | NO | '0' |  |
| `dept_nr` | smallint(5) unsigned | NO | '0' |  |
| `material` | text | NO | — |  |
| `test_type` | text | NO | — |  |
| `material_note` | tinytext | NO | — |  |
| `diagnosis_note` | tinytext | NO | — |  |
| `immune_supp` | tinyint(4) | NO | '0' |  |
| `send_date` | date | NO | '0000-00-00' |  |
| `sample_date` | date | NO | '0000-00-00' |  |
| `status` | varchar(10) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_test_request_baclabor_sub`

Care2X table: test request baclabor sub.

Source: main installer. Engine: InnoDB; charset: latin1; columns: 7; primary key: `sub_id`; referenced from 1 PHP file(s); bound in code as `$tb_req_bac_sub` (include/care_api_classes/class_diagnostics.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `sub_id` | int(40) | NO | — | PK, AI |
| `batch_nr` | int(11) | NO | '0' |  |
| `encounter_nr` | int(11) | NO | '0' |  |
| `test_type` | varchar(255) | NO | '0' |  |
| `test_type_value` | varchar(255) | NO | '0' |  |
| `material` | varchar(255) | NO | '0' |  |
| `material_value` | varchar(255) | NO | '0' |  |

#### `care_test_request_blood`

Blood-bank / transfusion requests.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 70; primary key: `batch_nr`; indexes: `KEY `send_date` (`send_date`)`; referenced from 2 PHP file(s); bound in code as `$tb_req_blood` (include/care_api_classes/class_diagnostics.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `batch_nr` | int(11) | NO | — | PK, AI |
| `encounter_nr` | int(11) unsigned | NO | '0' |  |
| `dept_nr` | smallint(5) unsigned | NO | '0' |  |
| `blood_group` | varchar(10) | NO | — |  |
| `rh_factor` | varchar(10) | NO | — |  |
| `kell` | varchar(10) | NO | — |  |
| `date_protoc_nr` | varchar(45) | NO | — |  |
| `pure_blood` | varchar(15) | NO | — |  |
| `red_blood` | varchar(15) | NO | — |  |
| `leukoless_blood` | varchar(15) | NO | — |  |
| `washed_blood` | varchar(15) | NO | — |  |
| `prp_blood` | varchar(15) | NO | — |  |
| `thrombo_con` | varchar(15) | NO | — |  |
| `ffp_plasma` | varchar(15) | NO | — |  |
| `transfusion_dev` | varchar(15) | NO | — |  |
| `match_sample` | tinyint(4) | NO | '0' |  |
| `transfusion_date` | date | NO | '0000-00-00' |  |
| `diagnosis` | tinytext | NO | — |  |
| `notes` | tinytext | NO | — |  |
| `send_date` | date | NO | '0000-00-00' |  |
| `doctor` | varchar(35) | NO | — |  |
| `phone_nr` | varchar(40) | NO | — |  |
| `status` | varchar(10) | NO | — |  |
| `blood_pb` | tinytext | NO | — |  |
| `blood_rb` | tinytext | NO | — |  |
| `blood_llrb` | tinytext | NO | — |  |
| `blood_wrb` | tinytext | NO | — |  |
| `blood_prp` | tinyblob | NO | — |  |
| `blood_tc` | tinytext | NO | — |  |
| `blood_ffp` | tinytext | NO | — |  |
| `b_group_count` | mediumint(9) | NO | '0' |  |
| `b_group_price` | float(10,2) | NO | '0.00' |  |
| `a_subgroup_count` | mediumint(9) | NO | '0' |  |
| `a_subgroup_price` | float(10,2) | NO | '0.00' |  |
| `extra_factors_count` | mediumint(9) | NO | '0' |  |
| `extra_factors_price` | float(10,2) | NO | '0.00' |  |
| `coombs_count` | mediumint(9) | NO | '0' |  |
| `coombs_price` | float(10,2) | NO | '0.00' |  |
| `ab_test_count` | mediumint(9) | NO | '0' |  |
| `ab_test_price` | float(10,2) | NO | '0.00' |  |
| `crosstest_count` | mediumint(9) | NO | '0' |  |
| `crosstest_price` | float(10,2) | NO | '0.00' |  |
| `ab_diff_count` | mediumint(9) | NO | '0' |  |
| `ab_diff_price` | float(10,2) | NO | '0.00' |  |
| `x_test_1_code` | mediumint(9) | NO | '0' |  |
| `x_test_1_name` | varchar(35) | NO | — |  |
| `x_test_1_count` | mediumint(9) | NO | '0' |  |
| `x_test_1_price` | float(10,2) | NO | '0.00' |  |
| `x_test_2_code` | mediumint(9) | NO | '0' |  |
| `x_test_2_name` | varchar(35) | NO | — |  |
| `x_test_2_count` | mediumint(9) | NO | '0' |  |
| `x_test_2_price` | float(10,2) | NO | '0.00' |  |
| `x_test_3_code` | mediumint(9) | NO | '0' |  |
| `x_test_3_name` | varchar(35) | NO | — |  |
| `x_test_3_count` | mediumint(9) | NO | '0' |  |
| `x_test_3_price` | float(10,2) | NO | '0.00' |  |
| `lab_stamp` | datetime | NO | '0000-00-00 00:00:00' |  |
| `release_via` | varchar(20) | NO | — |  |
| `receipt_ack` | varchar(20) | NO | — |  |
| `mainlog_nr` | varchar(7) | NO | — |  |
| `lab_nr` | varchar(7) | NO | — |  |
| `mainlog_date` | date | NO | '0000-00-00' |  |
| `lab_date` | date | NO | '0000-00-00' |  |
| `mainlog_sign` | varchar(20) | NO | — |  |
| `lab_sign` | varchar(20) | NO | — |  |
| `history` | text | YES | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_test_request_chemlabor`

Chemistry laboratory test requests.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 18; primary key: `batch_nr`; indexes: `KEY `encounter_nr` (`encounter_nr`)`; referenced from 5 PHP file(s); bound in code as `$tb_req_chem` (include/care_api_classes/class_diagnostics.php), `$tb_req_chemlab` (include/care_api_classes/class_lab.php), `$tb_chemlabor` (include/care_api_classes/class_multi.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `batch_nr` | int(11) | NO | — | PK, AI |
| `encounter_nr` | int(11) unsigned | NO | '0' |  |
| `room_nr` | varchar(10) | NO | — |  |
| `dept_nr` | smallint(5) unsigned | NO | '0' |  |
| `parameters` | text | NO | — |  |
| `doctor_sign` | varchar(35) | NO | — |  |
| `highrisk` | smallint(1) | NO | '0' |  |
| `notes` | tinytext | NO | — |  |
| `send_date` | datetime | NO | '0000-00-00 00:00:00' |  |
| `sample_time` | time | NO | '00:00:00' |  |
| `urgent` | tinyint(4) | NO | '0' |  |
| `sample_weekday` | smallint(1) | NO | '0' |  |
| `status` | varchar(15) | NO | — |  |
| `history` | text | YES | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | YES | '0000-00-00 00:00:00' |  |

#### `care_test_request_chemlabor_sub`

Care2X table: test request chemlabor sub.

Source: main installer. Engine: InnoDB; charset: latin1; columns: 5; primary key: `sub_id`; referenced from 2 PHP file(s); bound in code as `$tb_req_chem_sub` (include/care_api_classes/class_diagnostics.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `sub_id` | int(40) | NO | — | PK, AI |
| `batch_nr` | int(11) | NO | '0' |  |
| `encounter_nr` | int(11) | NO | '0' |  |
| `paramater_name` | varchar(255) | YES | '0' |  |
| `parameter_value` | varchar(255) | YES | '0' |  |

#### `care_test_request_generic`

Generic diagnostic test requests.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 17; primary key: `batch_nr`; indexes: `KEY `batch_nr` (`batch_nr`,`encounter_nr`)`; `KEY `send_date` (`send_date`)`; referenced from 1 PHP file(s); bound in code as `$tb_req_generic` (include/care_api_classes/class_diagnostics.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `batch_nr` | int(11) | NO | '0' | PK |
| `encounter_nr` | int(11) unsigned | NO | '0' |  |
| `testing_dept` | varchar(35) | NO | — |  |
| `visit` | tinyint(1) | NO | '0' |  |
| `order_patient` | tinyint(1) | NO | '0' |  |
| `diagnosis_quiry` | text | NO | — |  |
| `send_date` | date | NO | '0000-00-00' |  |
| `send_doctor` | varchar(35) | NO | — |  |
| `result` | text | NO | — |  |
| `result_date` | date | NO | '0000-00-00' |  |
| `result_doctor` | varchar(35) | NO | — |  |
| `status` | varchar(10) | NO | — |  |
| `history` | text | YES | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_test_request_patho`

Pathology test requests.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 40; primary key: `batch_nr`; indexes: `KEY `encounter_nr` (`encounter_nr`)`; `KEY `send_date` (`send_date`)`; referenced from 1 PHP file(s); bound in code as `$tb_req_patho` (include/care_api_classes/class_diagnostics.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `batch_nr` | int(11) unsigned | NO | — | PK, AI |
| `encounter_nr` | int(11) unsigned | NO | '0' |  |
| `dept_nr` | smallint(5) unsigned | NO | '0' |  |
| `quick_cut` | tinyint(4) | NO | '0' |  |
| `qc_phone` | varchar(40) | NO | — |  |
| `quick_diagnosis` | tinyint(4) | NO | '0' |  |
| `qd_phone` | varchar(40) | NO | — |  |
| `material_type` | varchar(25) | NO | — |  |
| `material_desc` | text | NO | — |  |
| `localization` | tinytext | NO | — |  |
| `clinical_note` | tinytext | NO | — |  |
| `extra_note` | tinytext | NO | — |  |
| `repeat_note` | tinytext | NO | — |  |
| `gyn_last_period` | varchar(25) | NO | — |  |
| `gyn_period_type` | varchar(25) | NO | — |  |
| `gyn_gravida` | varchar(25) | NO | — |  |
| `gyn_menopause_since` | varchar(25) | NO | '0' |  |
| `gyn_hysterectomy` | varchar(25) | NO | '0' |  |
| `gyn_contraceptive` | varchar(25) | NO | '0' |  |
| `gyn_iud` | varchar(25) | NO | — |  |
| `gyn_hormone_therapy` | varchar(25) | NO | — |  |
| `doctor_sign` | varchar(35) | NO | — |  |
| `op_date` | date | NO | '0000-00-00' |  |
| `send_date` | datetime | NO | '0000-00-00 00:00:00' |  |
| `status` | varchar(10) | NO | — |  |
| `entry_date` | date | NO | '0000-00-00' |  |
| `journal_nr` | varchar(15) | NO | — |  |
| `blocks_nr` | int(11) | NO | '0' |  |
| `deep_cuts` | int(11) | NO | '0' |  |
| `special_dye` | varchar(35) | NO | — |  |
| `immune_histochem` | varchar(35) | NO | — |  |
| `hormone_receptors` | varchar(35) | NO | — |  |
| `specials` | varchar(35) | NO | — |  |
| `history` | text | YES | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |
| `process_id` | varchar(35) | NO | — |  |
| `process_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_test_request_radio`

Radiology test requests.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 33; primary key: `batch_nr`; indexes: `KEY `batch_nr` (`batch_nr`,`encounter_nr`)`; `KEY `send_date` (`xray_time`)`; unique: `UNIQUE KEY `batch_nr_2` (`batch_nr`)`; referenced from 2 PHP file(s); bound in code as `$tb_req_radio` (include/care_api_classes/class_diagnostics.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `batch_nr` | int(11) | NO | '0' | PK |
| `encounter_nr` | int(11) unsigned | NO | '0' |  |
| `dept_nr` | smallint(5) unsigned | NO | '0' |  |
| `xray` | tinyint(1) | NO | '0' |  |
| `ct` | tinyint(1) | NO | '0' |  |
| `sono` | tinyint(1) | NO | '0' |  |
| `mammograph` | tinyint(1) | NO | '0' |  |
| `mrt` | tinyint(1) | NO | '0' |  |
| `nuclear` | tinyint(1) | NO | '0' |  |
| `if_patmobile` | tinyint(1) | NO | '0' |  |
| `if_allergy` | tinyint(1) | NO | '0' |  |
| `if_hyperten` | tinyint(1) | NO | '0' |  |
| `if_pregnant` | tinyint(1) | NO | '0' |  |
| `clinical_info` | text | NO | — |  |
| `test_request` | text | NO | — |  |
| `send_date` | date | NO | '0000-00-00' |  |
| `send_doctor` | varchar(35) | NO | '0' |  |
| `xray_nr` | varchar(9) | NO | '0' |  |
| `r_cm_2` | varchar(15) | NO | — |  |
| `mtr` | varchar(35) | NO | — |  |
| `xray_date` | date | NO | '0000-00-00' |  |
| `xray_time` | time | NO | '00:00:00' |  |
| `results` | text | NO | — |  |
| `results_date` | date | NO | '0000-00-00' |  |
| `results_doctor` | varchar(35) | NO | — |  |
| `status` | varchar(10) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |
| `process_id` | varchar(35) | NO | — |  |
| `process_time` | timestamp | NO | '0000-00-00 00:00:00' |  |


### A. Billing, insurance & eComBill

#### `care_billing_archive`

Archived billing records.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 11; primary key: `bill_no`; referenced from 1 PHP file(s).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `bill_no` | bigint(20) | NO | '0' | PK |
| `encounter_nr` | int(10) | NO | '0' |  |
| `patient_name` | tinytext | NO | — |  |
| `vorname` | varchar(35) | NO | '0' |  |
| `bill_date_time` | datetime | NO | '0000-00-00 00:00:00' |  |
| `bill_amt` | double(16,4) | NO | '0.0000' |  |
| `payment_date_time` | datetime | NO | '0000-00-00 00:00:00' |  |
| `payment_mode` | text | NO | — |  |
| `cheque_no` | varchar(10) | NO | '0' |  |
| `creditcard_no` | varchar(10) | NO | '0' |  |
| `paid_by` | varchar(15) | NO | '0' |  |

#### `care_billing_bill`

eComBill bills (header).

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 5; primary key: `bill_bill_no`; indexes: `KEY `index_bill_patnum` (`bill_encounter_nr`)`; referenced from 5 PHP file(s).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `bill_bill_no` | bigint(20) | NO | '0' | PK |
| `bill_encounter_nr` | int(10) unsigned | NO | '0' |  |
| `bill_date_time` | date | YES | NULL |  |
| `bill_amount` | float(10,2) | YES | NULL |  |
| `bill_outstanding` | float(10,2) | YES | NULL |  |

#### `care_billing_bill_item`

eComBill bill line items.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 10; primary key: `bill_item_id`; indexes: `KEY `index_bill_item_patnum` (`bill_item_encounter_nr`)`; `KEY `index_bill_item_bill_no` (`bill_item_bill_no`)`; referenced from 3 PHP file(s).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `bill_item_id` | int(11) | NO | — | PK, AI |
| `pid` | INT(10) | NO | 0 |  |
| `bill_item_encounter_nr` | int(10) unsigned | NO | '0' |  |
| `bill_item_code` | varchar(20) | YES | NULL |  |
| `bill_item_unit_cost` | float(10,2) | YES | '0.00' |  |
| `bill_item_units` | tinyint(4) | YES | NULL |  |
| `bill_item_amount` | float(10,2) | YES | NULL |  |
| `bill_item_date` | datetime | YES | NULL |  |
| `bill_item_status` | enum('0','1') | YES | '0' |  |
| `bill_item_bill_no` | int(11) | NO | '0' |  |

#### `care_billing_final`

Finalized billing records.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 9; primary key: `final_id`; indexes: `KEY `index_final_patnum` (`final_encounter_nr`)`; referenced from 3 PHP file(s).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `final_id` | tinyint(3) | NO | — | PK, AI |
| `final_encounter_nr` | int(10) unsigned | NO | '0' |  |
| `final_bill_no` | int(11) | YES | NULL |  |
| `final_date` | date | YES | NULL |  |
| `final_total_bill_amount` | float(10,2) | YES | NULL |  |
| `final_discount` | tinyint(4) | YES | NULL |  |
| `final_total_receipt_amount` | float(10,2) | YES | NULL |  |
| `final_amount_due` | float(10,2) | YES | NULL |  |
| `final_amount_recieved` | float(10,2) | YES | NULL |  |

#### `care_billing_item`

Billable items catalogue for eComBill.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 5; primary key: `item_code`; referenced from 1 PHP file(s).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `item_code` | varchar(5) | NO | — | PK |
| `item_description` | varchar(100) | YES | NULL |  |
| `item_unit_cost` | float(10,2) | YES | '0.00' |  |
| `item_type` | tinytext | YES | — |  |
| `item_discount_max_allowed` | tinyint(4) unsigned | YES | '0' |  |

#### `care_billing_payment`

Payments received against bills.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 10; primary key: `payment_id`; indexes: `KEY `index_payment_patnum` (`payment_encounter_nr`)`; `KEY `index_payment_receipt_no` (`payment_receipt_no`)`; referenced from 3 PHP file(s).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `payment_id` | tinyint(5) | NO | — | PK, AI |
| `payment_encounter_nr` | int(10) unsigned | NO | '0' |  |
| `payment_receipt_no` | int(11) | NO | '0' |  |
| `payment_date` | datetime | YES | '0000-00-00 00:00:00' |  |
| `payment_cash_amount` | float(10,2) | YES | '0.00' |  |
| `payment_cheque_no` | int(11) | YES | '0' |  |
| `payment_cheque_amount` | float(10,2) | YES | '0.00' |  |
| `payment_creditcard_no` | int(25) | YES | '0' |  |
| `payment_creditcard_amount` | float(10,2) | YES | '0.00' |  |
| `payment_amount_total` | float(10,2) | YES | '0.00' |  |

#### `care_class_financial`

Classification values: financial classes.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 14; primary key: `class_nr`; indexes: `KEY `class_2` (`class_id`)`; referenced from 1 PHP file(s); bound in code as `$tb_fc` (include/care_api_classes/class_encounter.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `class_nr` | smallint(5) unsigned | NO | — | PK, AI |
| `class_id` | varchar(15) | NO | '0' |  |
| `type` | varchar(25) | NO | '0' |  |
| `code` | varchar(5) | NO | — |  |
| `name` | varchar(35) | NO | — |  |
| `LD_var` | varchar(25) | NO | — |  |
| `description` | varchar(255) | NO | — |  |
| `policy` | text | NO | — |  |
| `status` | varchar(25) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_class_insurance`

Classification values: insurance classes.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 11; primary key: `class_nr`; seed INSERT statements in installer: 1; referenced from 2 PHP file(s); bound in code as `$tb_ic` (include/care_api_classes/class_encounter.php), `$tb_class` (include/care_api_classes/class_insurance.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `class_nr` | smallint(5) unsigned | NO | — | PK, AI |
| `class_id` | varchar(35) | NO | — |  |
| `name` | varchar(35) | NO | — |  |
| `LD_var` | varchar(25) | NO | — |  |
| `description` | varchar(255) | NO | — |  |
| `status` | varchar(25) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_currency`

Currencies and exchange configuration.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 9; primary key: **none declared**; indexes: `KEY `item_no` (`item_no`)`; `KEY `short_name` (`short_name`)`; referenced from 4 PHP file(s).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `item_no` | smallint(5) unsigned | NO | — | AI |
| `short_name` | varchar(5) | NO | — |  |
| `long_name` | varchar(20) | NO | — |  |
| `info` | varchar(50) | NO | — |  |
| `status` | varchar(5) | NO | — |  |
| `modify_id` | varchar(20) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(20) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_insurance_firm`

Insurance companies/firms.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 24; primary key: `firm_id`; indexes: `KEY `name` (`name`)`; referenced from 5 PHP file(s); bound in code as `$tb_insco` (include/care_api_classes/class_encounter.php), `$tb_insurance` (include/care_api_classes/class_insurance.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `firm_id` | varchar(40) | NO | — | PK |
| `name` | varchar(60) | NO | — |  |
| `iso_country_id` | char(3) | NO | — |  |
| `sub_area` | varchar(60) | NO | — |  |
| `type_nr` | smallint(5) unsigned | NO | '0' |  |
| `addr` | varchar(255) | YES | NULL |  |
| `addr_mail` | varchar(200) | YES | NULL |  |
| `addr_billing` | varchar(200) | YES | NULL |  |
| `addr_email` | varchar(60) | YES | NULL |  |
| `phone_main` | varchar(35) | YES | NULL |  |
| `phone_aux` | varchar(35) | YES | NULL |  |
| `fax_main` | varchar(35) | YES | NULL |  |
| `fax_aux` | varchar(35) | YES | NULL |  |
| `contact_person` | varchar(60) | YES | NULL |  |
| `contact_phone` | varchar(35) | YES | NULL |  |
| `contact_fax` | varchar(35) | YES | NULL |  |
| `contact_email` | varchar(60) | YES | NULL |  |
| `use_frequency` | bigint(20) unsigned | NO | '0' |  |
| `status` | varchar(25) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_type_insurance`

Lookup/reference values: insurance types (LD_var = localized label variable).

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 11; primary key: `type_nr`; indexes: `KEY `type` (`type`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `type_nr` | int(11) | NO | — | PK, AI |
| `type` | varchar(35) | NO | — |  |
| `name` | varchar(60) | NO | — |  |
| `LD_var` | varchar(35) | NO | — |  |
| `description` | varchar(255) | NO | — |  |
| `status` | varchar(25) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |


### A. Coding & classification (ICD/OPS/DRG)

#### `care_category_disease`

Categories: disease.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 10; primary key: `nr`; referenced from 1 PHP file(s); bound in code as `$tb_diseases` (include/care_api_classes/class_obstetrics.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | tinyint(3) unsigned | NO | — | PK, AI |
| `group_nr` | tinyint(3) unsigned | NO | '0' |  |
| `category` | varchar(35) | NO | — |  |
| `name` | varchar(35) | NO | — |  |
| `LD_var` | varchar(35) | NO | — |  |
| `status` | varchar(25) | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_category_procedure`

Categories: procedure.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 14; primary key: `nr`; referenced from 2 PHP file(s); bound in code as `$tb_cat_proc` (include/care_api_classes/class_drg.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | tinyint(3) unsigned | NO | '0' | PK |
| `category` | varchar(35) | NO | — |  |
| `name` | varchar(35) | NO | — |  |
| `LD_var` | varchar(35) | NO | — |  |
| `short_code` | char(1) | NO | — |  |
| `LD_var_short_code` | varchar(25) | NO | — |  |
| `description` | varchar(255) | NO | — |  |
| `hide_from` | varchar(255) | NO | '0' |  |
| `status` | varchar(25) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_classif_neonatal`

Care2X table: classif neonatal.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 10; primary key: `nr`; unique: `UNIQUE KEY `id` (`id`)`; referenced from 1 PHP file(s); bound in code as `$tb_classif` (include/care_api_classes/class_obstetrics.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | smallint(2) unsigned | NO | — | PK, AI |
| `id` | varchar(35) | NO | — |  |
| `name` | varchar(35) | NO | — |  |
| `LD_var` | varchar(35) | NO | — |  |
| `description` | varchar(255) | YES | NULL |  |
| `status` | varchar(25) | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_complication`

Care2X table: complication.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 11; primary key: `nr`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | int(10) unsigned | NO | — | PK, AI |
| `group_nr` | int(11) unsigned | NO | '0' |  |
| `name` | varchar(35) | NO | — |  |
| `LD_var` | varchar(35) | NO | — |  |
| `code` | varchar(25) | YES | NULL |  |
| `description` | varchar(255) | NO | — |  |
| `status` | varchar(25) | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_drg_intern`

Internal DRG catalogue.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 14; primary key: `nr`; indexes: `KEY `nr` (`nr`)`; `KEY `code` (`code`)`; seed INSERT statements in installer: 3; referenced from 1 PHP file(s); bound in code as `$tb_drg` (include/care_api_classes/class_drg.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | int(11) | NO | — | PK, AI |
| `code` | varchar(12) | NO | — |  |
| `description` | text | NO | — |  |
| `synonyms` | text | NO | — |  |
| `notes` | text | YES | — |  |
| `std_code` | char(1) | NO | — |  |
| `sub_level` | tinyint(1) | NO | '0' |  |
| `parent_code` | varchar(12) | NO | — |  |
| `status` | varchar(25) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(25) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(25) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_drg_quicklist`

DRG quick-pick list.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 12; primary key: `nr`; referenced from 2 PHP file(s); bound in code as `$tb_qlist` (include/care_api_classes/class_drg.php), `$tb_qlist` (include/care_api_classes/class_drg_quicklist.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | int(11) | NO | — | PK, AI |
| `code` | varchar(25) | NO | — |  |
| `code_parent` | varchar(25) | NO | — |  |
| `dept_nr` | smallint(5) unsigned | NO | '0' |  |
| `qlist_type` | varchar(25) | NO | '0' |  |
| `rank` | int(11) | NO | '0' |  |
| `status` | varchar(15) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(25) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(25) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_drg_related_codes`

Codes related to a DRG.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 12; primary key: `nr`; referenced from 1 PHP file(s); bound in code as `$tb_related` (include/care_api_classes/class_drg.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | int(11) | NO | — | PK, AI |
| `group_nr` | int(11) unsigned | NO | '0' |  |
| `code` | varchar(15) | NO | — |  |
| `code_parent` | varchar(15) | NO | — |  |
| `code_type` | varchar(15) | NO | — |  |
| `rank` | int(11) | NO | '0' |  |
| `status` | varchar(15) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(25) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(25) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_icd10_bg`

ICD-10 diagnosis catalogue, language variant 'bg'.

Source: main installer. Engine: MyISAM; charset: utf8 (utf8_unicode_ci); columns: 12; primary key: `diagnosis_code`; indexes: `KEY `diagnosis_code` (`diagnosis_code`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `diagnosis_code` | varchar(12) | NO | — | PK |
| `description` | text | NO | — |  |
| `class_sub` | varchar(5) | NO | — |  |
| `type` | varchar(10) | NO | — |  |
| `inclusive` | text | NO | — |  |
| `exclusive` | text | NO | — |  |
| `notes` | text | NO | — |  |
| `std_code` | char(1) | NO | — |  |
| `sub_level` | tinyint(4) | NO | '0' |  |
| `remarks` | text | NO | — |  |
| `extra_codes` | text | NO | — |  |
| `extra_subclass` | text | NO | — |  |

#### `care_icd10_bs`

ICD-10 diagnosis catalogue, language variant 'bs'.

Source: main installer. Engine: MyISAM; charset: utf8 (utf8_unicode_ci); columns: 12; primary key: `diagnosis_code`; indexes: `KEY `diagnosis_code` (`diagnosis_code`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `diagnosis_code` | varchar(12) | NO | — | PK |
| `description` | text | NO | — |  |
| `class_sub` | varchar(5) | NO | — |  |
| `type` | varchar(10) | NO | — |  |
| `inclusive` | text | NO | — |  |
| `exclusive` | text | NO | — |  |
| `notes` | text | NO | — |  |
| `std_code` | char(1) | NO | — |  |
| `sub_level` | tinyint(4) | NO | '0' |  |
| `remarks` | text | NO | — |  |
| `extra_codes` | text | NO | — |  |
| `extra_subclass` | text | NO | — |  |

#### `care_icd10_de`

ICD-10 diagnosis catalogue, language variant 'de'.

Source: main installer. Engine: MyISAM; charset: utf8 (utf8_unicode_ci); columns: 12; primary key: `diagnosis_code`; indexes: `KEY `diagnosis_code` (`diagnosis_code`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `diagnosis_code` | varchar(12) | NO | — | PK |
| `description` | text | NO | — |  |
| `class_sub` | varchar(5) | NO | — |  |
| `type` | varchar(10) | NO | — |  |
| `inclusive` | text | NO | — |  |
| `exclusive` | text | NO | — |  |
| `notes` | text | NO | — |  |
| `std_code` | char(1) | NO | — |  |
| `sub_level` | tinyint(4) | NO | '0' |  |
| `remarks` | text | NO | — |  |
| `extra_codes` | text | NO | — |  |
| `extra_subclass` | text | NO | — |  |

#### `care_icd10_en`

ICD-10 diagnosis catalogue, language variant 'en'.

Source: main installer. Engine: MyISAM; charset: utf8 (utf8_unicode_ci); columns: 12; primary key: `diagnosis_code`; indexes: `KEY `diagnosis_code` (`diagnosis_code`)`; referenced from 2 PHP file(s).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `diagnosis_code` | varchar(12) | NO | — | PK |
| `description` | text | NO | — |  |
| `class_sub` | varchar(5) | NO | — |  |
| `type` | varchar(10) | NO | — |  |
| `inclusive` | text | NO | — |  |
| `exclusive` | text | NO | — |  |
| `notes` | text | NO | — |  |
| `std_code` | char(1) | NO | — |  |
| `sub_level` | tinyint(4) | NO | '0' |  |
| `remarks` | text | NO | — |  |
| `extra_codes` | text | NO | — |  |
| `extra_subclass` | text | NO | — |  |

#### `care_icd10_es`

ICD-10 diagnosis catalogue, language variant 'es'.

Source: main installer. Engine: MyISAM; charset: utf8 (utf8_unicode_ci); columns: 12; primary key: `diagnosis_code`; indexes: `KEY `diagnosis_code` (`diagnosis_code`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `diagnosis_code` | varchar(12) | NO | — | PK |
| `description` | text | NO | — |  |
| `class_sub` | varchar(5) | NO | — |  |
| `type` | varchar(10) | NO | — |  |
| `inclusive` | text | NO | — |  |
| `exclusive` | text | NO | — |  |
| `notes` | text | NO | — |  |
| `std_code` | char(1) | NO | — |  |
| `sub_level` | tinyint(4) | NO | '0' |  |
| `remarks` | text | NO | — |  |
| `extra_codes` | text | NO | — |  |
| `extra_subclass` | text | NO | — |  |

#### `care_icd10_it`

ICD-10 diagnosis catalogue, language variant 'it'.

Source: main installer. Engine: MyISAM; charset: utf8 (utf8_unicode_ci); columns: 12; primary key: `diagnosis_code`; indexes: `KEY `diagnosis_code` (`diagnosis_code`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `diagnosis_code` | varchar(12) | NO | — | PK |
| `description` | text | NO | — |  |
| `class_sub` | varchar(5) | NO | — |  |
| `type` | varchar(10) | NO | — |  |
| `inclusive` | text | NO | — |  |
| `exclusive` | text | NO | — |  |
| `notes` | text | NO | — |  |
| `std_code` | char(1) | NO | — |  |
| `sub_level` | tinyint(4) | NO | '0' |  |
| `remarks` | text | NO | — |  |
| `extra_codes` | text | NO | — |  |
| `extra_subclass` | text | NO | — |  |

#### `care_icd10_pt_br`

ICD-10 diagnosis catalogue, language variant 'pt_br'.

Source: main installer. Engine: MyISAM; charset: utf8 (utf8_unicode_ci); columns: 12; primary key: `diagnosis_code`; indexes: `KEY `diagnosis_code` (`diagnosis_code`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `diagnosis_code` | varchar(12) | NO | — | PK |
| `description` | text | NO | — |  |
| `class_sub` | varchar(5) | NO | — |  |
| `type` | varchar(10) | NO | — |  |
| `inclusive` | text | NO | — |  |
| `exclusive` | text | NO | — |  |
| `notes` | text | NO | — |  |
| `std_code` | char(1) | NO | — |  |
| `sub_level` | tinyint(4) | NO | '0' |  |
| `remarks` | text | NO | — |  |
| `extra_codes` | text | NO | — |  |
| `extra_subclass` | text | NO | — |  |

#### `care_icd10_tr`

ICD-10 diagnosis catalogue, language variant 'tr'.

Source: main installer. Engine: MyISAM; charset: utf8 (utf8_unicode_ci); columns: 12; primary key: `diagnosis_code`; indexes: `KEY `diagnosis_code` (`diagnosis_code`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `diagnosis_code` | varchar(12) | NO | — | PK |
| `description` | text | NO | — |  |
| `class_sub` | varchar(5) | NO | — |  |
| `type` | varchar(10) | NO | — |  |
| `inclusive` | text | NO | — |  |
| `exclusive` | text | NO | — |  |
| `notes` | text | NO | — |  |
| `std_code` | char(1) | NO | — |  |
| `sub_level` | tinyint(4) | NO | '0' |  |
| `remarks` | text | NO | — |  |
| `extra_codes` | text | NO | — |  |
| `extra_subclass` | text | NO | — |  |

#### `care_ops301_de`

OPS-301 procedure catalogue, language variant 'de'.

Source: main installer. Engine: MyISAM; charset: utf8 (utf8_unicode_ci); columns: 8; primary key: **none declared**; indexes: `KEY `code` (`code`)`; referenced from 1 PHP file(s).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `code` | varchar(12) | NO | — |  |
| `description` | text | NO | — |  |
| `inclusive` | text | NO | — |  |
| `exclusive` | text | NO | — |  |
| `notes` | text | NO | — |  |
| `std_code` | char(1) | NO | — |  |
| `sub_level` | tinyint(4) | NO | '0' |  |
| `remarks` | text | NO | — |  |

#### `care_ops301_es`

OPS-301 procedure catalogue, language variant 'es'.

Source: main installer. Engine: MyISAM; charset: utf8 (utf8_unicode_ci); columns: 8; primary key: **none declared**; indexes: `KEY `code` (`code`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `code` | varchar(12) | NO | — |  |
| `description` | text | NO | — |  |
| `inclusive` | text | NO | — |  |
| `exclusive` | text | NO | — |  |
| `notes` | text | NO | — |  |
| `std_code` | char(1) | NO | — |  |
| `sub_level` | tinyint(4) | NO | '0' |  |
| `remarks` | text | NO | — |  |

#### `care_ops301_it`

OPS-301 procedure catalogue, language variant 'it'.

Source: main installer. Engine: MyISAM; charset: utf8 (utf8_unicode_ci); columns: 8; primary key: **none declared**; indexes: `KEY `code` (`code`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `code` | varchar(12) | NO | — |  |
| `description` | text | NO | — |  |
| `inclusive` | text | NO | — |  |
| `exclusive` | text | NO | — |  |
| `notes` | text | NO | — |  |
| `std_code` | char(1) | NO | — |  |
| `sub_level` | tinyint(4) | NO | '0' |  |
| `remarks` | text | NO | — |  |


### A. Obstetrics & neonatal

#### `care_method_induction`

Care2X table: method induction.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 11; primary key: `nr`; referenced from 1 PHP file(s); bound in code as `$tb_indmethod` (include/care_api_classes/class_obstetrics.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | smallint(5) unsigned | NO | — | PK, AI |
| `group_nr` | tinyint(3) unsigned | NO | '0' |  |
| `method` | varchar(35) | NO | — |  |
| `name` | varchar(35) | NO | — |  |
| `LD_var` | varchar(35) | NO | — |  |
| `description` | varchar(255) | NO | — |  |
| `status` | varchar(25) | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_mode_delivery`

Care2X table: mode delivery.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 11; primary key: `nr`; referenced from 1 PHP file(s); bound in code as `$tb_dmodes` (include/care_api_classes/class_obstetrics.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | smallint(5) unsigned | NO | — | PK, AI |
| `group_nr` | tinyint(3) unsigned | NO | '0' |  |
| `mode` | varchar(35) | NO | — |  |
| `name` | varchar(35) | NO | — |  |
| `LD_var` | varchar(35) | NO | — |  |
| `description` | varchar(255) | YES | NULL |  |
| `status` | varchar(25) | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_neonatal`

Neonatal records.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 33; primary key: `nr`; indexes: `KEY `pid` (`pid`)`; `KEY `pregnancy_nr` (`parent_encounter_nr`)`; `KEY `encounter_nr` (`encounter_nr`)`; referenced from 1 PHP file(s).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | int(11) unsigned | NO | — | PK, AI |
| `pid` | int(11) unsigned | NO | '0' |  |
| `delivery_date` | date | NO | '0000-00-00' |  |
| `parent_encounter_nr` | int(11) unsigned | NO | '0' |  |
| `delivery_nr` | tinyint(4) | NO | '0' |  |
| `encounter_nr` | int(11) unsigned | NO | '0' |  |
| `delivery_place` | varchar(60) | NO | — |  |
| `delivery_mode` | tinyint(2) | NO | '0' |  |
| `c_s_reason` | text | YES | — |  |
| `born_before_arrival` | tinyint(1) | YES | '0' |  |
| `face_presentation` | tinyint(1) | NO | '0' |  |
| `posterio_occipital_position` | tinyint(1) | NO | '0' |  |
| `delivery_rank` | tinyint(2) unsigned | NO | '1' |  |
| `apgar_1_min` | tinyint(4) | NO | '0' |  |
| `apgar_5_min` | tinyint(4) | NO | '0' |  |
| `apgar_10_min` | tinyint(4) | NO | '0' |  |
| `time_to_spont_resp` | tinyint(2) | YES | NULL |  |
| `condition` | varchar(60) | YES | '0' |  |
| `weight` | float(8,2) unsigned | YES | NULL |  |
| `length` | float(8,2) unsigned | YES | NULL |  |
| `head_circumference` | float(8,2) unsigned | YES | NULL |  |
| `scored_gestational_age` | float(4,2) unsigned | YES | NULL |  |
| `feeding` | tinyint(4) | NO | '0' |  |
| `congenital_abnormality` | varchar(125) | NO | — |  |
| `classification` | varchar(255) | NO | '0' |  |
| `disease_category` | tinyint(2) | NO | '0' |  |
| `outcome` | tinyint(2) | NO | '0' |  |
| `status` | varchar(25) | NO | — |  |
| `history` | text | YES | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_pregnancy`

Pregnancy records.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 36; primary key: `nr`, `encounter_nr`; indexes: `KEY `encounter_nr` (`encounter_nr`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | int(10) unsigned | NO | — | PK, AI |
| `encounter_nr` | int(11) unsigned | NO | '0' | PK |
| `this_pregnancy_nr` | int(11) unsigned | NO | '0' |  |
| `delivery_date` | date | NO | '0000-00-00' |  |
| `delivery_time` | time | NO | '00:00:00' |  |
| `gravida` | tinyint(2) unsigned | YES | NULL |  |
| `para` | tinyint(2) unsigned | YES | NULL |  |
| `pregnancy_gestational_age` | tinyint(2) unsigned | YES | NULL |  |
| `nr_of_fetuses` | tinyint(2) unsigned | YES | NULL |  |
| `child_encounter_nr` | varchar(255) | NO | — |  |
| `is_booked` | tinyint(1) | NO | '0' |  |
| `vdrl` | char(1) | YES | NULL |  |
| `rh` | tinyint(1) | YES | NULL |  |
| `delivery_mode` | tinyint(2) | NO | '0' |  |
| `delivery_by` | varchar(60) | YES | NULL |  |
| `bp_systolic_high` | smallint(4) unsigned | YES | NULL |  |
| `bp_diastolic_high` | smallint(4) unsigned | YES | NULL |  |
| `proteinuria` | tinyint(1) | YES | NULL |  |
| `labour_duration` | smallint(3) unsigned | YES | NULL |  |
| `induction_method` | tinyint(2) | NO | '0' |  |
| `induction_indication` | varchar(125) | YES | NULL |  |
| `anaesth_type_nr` | tinyint(2) | NO | '0' |  |
| `is_epidural` | char(1) | YES | NULL |  |
| `complications` | varchar(255) | YES | NULL |  |
| `perineum` | tinyint(2) | NO | '0' |  |
| `blood_loss` | float(8,2) unsigned | YES | NULL |  |
| `blood_loss_unit` | varchar(10) | YES | NULL |  |
| `is_retained_placenta` | char(1) | NO | — |  |
| `post_labour_condition` | varchar(35) | YES | NULL |  |
| `outcome` | varchar(35) | NO | — |  |
| `status` | varchar(25) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_type_anaesthesia`

Lookup/reference values: anaesthesia types (LD_var = localized label variable).

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 10; primary key: `nr`; unique: `UNIQUE KEY `id` (`id`)`; referenced from 1 PHP file(s); bound in code as `$tb_anest` (include/care_api_classes/class_obstetrics.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | smallint(2) unsigned | NO | — | PK, AI |
| `id` | varchar(35) | NO | — |  |
| `name` | varchar(35) | NO | — |  |
| `LD_var` | varchar(35) | NO | — |  |
| `description` | varchar(255) | YES | NULL |  |
| `status` | varchar(25) | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_type_feeding`

Lookup/reference values: feeding types (LD_var = localized label variable).

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 11; primary key: `nr`; referenced from 2 PHP file(s); bound in code as `$tb_medocs` (include/care_api_classes/class_medocs.php), `$tb_feeds` (include/care_api_classes/class_obstetrics.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | smallint(2) unsigned | NO | — | PK, AI |
| `group_nr` | tinyint(3) unsigned | NO | '0' |  |
| `type` | varchar(35) | NO | — |  |
| `name` | varchar(35) | NO | — |  |
| `LD_var` | varchar(35) | NO | — |  |
| `description` | varchar(255) | YES | NULL |  |
| `status` | varchar(25) | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_type_perineum`

Lookup/reference values: perineum types (LD_var = localized label variable).

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 10; primary key: `nr`; unique: `UNIQUE KEY `id` (`id`)`; referenced from 1 PHP file(s); bound in code as `$tb_perineum` (include/care_api_classes/class_obstetrics.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | smallint(2) unsigned | NO | — | PK, AI |
| `id` | varchar(35) | NO | — |  |
| `name` | varchar(35) | NO | — |  |
| `LD_var` | varchar(35) | NO | — |  |
| `description` | varchar(255) | NO | — |  |
| `status` | varchar(25) | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |


### A. Personnel & departments

#### `care_department`

Hospital departments; LD_var holds the language-variable name for the localized label.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 32; primary key: `nr`; unique: `UNIQUE KEY `id` (`id`)`; seed INSERT statements in installer: 41; referenced from 15 PHP file(s); bound in code as `$tb_dept` (include/care_api_classes/class_encounter.php), `$tb_dept` (include/care_api_classes/class_oproom.php), `$tb_dept` (include/care_api_classes/class_ward.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | mediumint(8) unsigned | NO | — | PK, AI |
| `id` | varchar(60) | NO | — |  |
| `type` | varchar(25) | NO | — |  |
| `name_formal` | varchar(60) | NO | — |  |
| `name_short` | varchar(35) | NO | — |  |
| `name_alternate` | varchar(225) | YES | NULL |  |
| `LD_var` | varchar(35) | NO | — |  |
| `description` | text | NO | — |  |
| `admit_inpatient` | tinyint(1) | NO | '0' |  |
| `admit_outpatient` | tinyint(1) | NO | '0' |  |
| `has_oncall_doc` | tinyint(1) | NO | '1' |  |
| `has_oncall_nurse` | tinyint(1) | NO | '1' |  |
| `does_surgery` | tinyint(1) | NO | '0' |  |
| `this_institution` | tinyint(1) | NO | '1' |  |
| `is_sub_dept` | tinyint(1) | NO | '0' |  |
| `parent_dept_nr` | tinyint(3) unsigned | NO | '0' |  |
| `work_hours` | varchar(100) | YES | NULL |  |
| `consult_hours` | varchar(100) | YES | NULL |  |
| `is_inactive` | tinyint(1) | NO | '0' |  |
| `sort_order` | tinyint(3) unsigned | NO | '0' |  |
| `address` | text | YES | — |  |
| `sig_line` | varchar(60) | YES | NULL |  |
| `sig_stamp` | text | YES | — |  |
| `logo_mime_type` | varchar(5) | YES | NULL |  |
| `status` | varchar(25) | NO | — |  |
| `history` | text | YES | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |
| `is_pharmacy` | tinyint(4) | NO | — |  |
| `pharma_dept_nr` | tinyint(3) unsigned | YES | '0' |  |

#### `care_staff`

Staff records (newer parallel to care_personell).

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 27; primary key: `nr`, `pid`, `job_type_nr`; indexes: `KEY `pid` (`pid`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | int(11) | NO | — | PK, AI |
| `short_id` | varchar(10) | YES | NULL |  |
| `pid` | int(11) | NO | '0' | PK |
| `job_type_nr` | int(11) | NO | '0' | PK |
| `job_function_title` | varchar(60) | YES | NULL |  |
| `date_join` | date | YES | NULL |  |
| `date_exit` | date | YES | NULL |  |
| `contract_class` | varchar(35) | NO | '0' |  |
| `contract_start` | date | YES | NULL |  |
| `contract_end` | date | YES | NULL |  |
| `is_discharged` | tinyint(1) | NO | '0' |  |
| `pay_class` | varchar(25) | NO | — |  |
| `pay_class_sub` | varchar(25) | NO | — |  |
| `local_premium_id` | varchar(5) | NO | — |  |
| `tax_account_nr` | varchar(60) | NO | — |  |
| `ir_code` | varchar(25) | NO | — |  |
| `nr_workday` | tinyint(1) | NO | '0' |  |
| `nr_weekhour` | float(10,2) | NO | '0.00' |  |
| `nr_vacation_day` | tinyint(2) | NO | '0' |  |
| `multiple_employer` | tinyint(1) | NO | '0' |  |
| `nr_dependent` | tinyint(2) unsigned | NO | '0' |  |
| `status` | varchar(25) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_staff_assignment`

Staff assignments (newer parallel table).

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 15; primary key: `nr`, `staff_nr`, `role_nr`, `location_type_nr`, `location_nr`; indexes: `KEY `staff_nr` (`staff_nr`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | int(10) unsigned | NO | — | PK, AI |
| `staff_nr` | int(11) unsigned | NO | '0' | PK |
| `role_nr` | smallint(5) unsigned | NO | '0' | PK |
| `location_type_nr` | smallint(5) unsigned | NO | '0' | PK |
| `location_nr` | smallint(5) unsigned | NO | '0' | PK |
| `date_start` | date | NO | '0000-00-00' |  |
| `date_end` | date | NO | '0000-00-00' |  |
| `is_temporary` | tinyint(1) unsigned | YES | NULL |  |
| `list_frequency` | int(11) unsigned | NO | '0' |  |
| `status` | varchar(25) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_type_department`

Lookup/reference values: department types (LD_var = localized label variable).

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 10; primary key: `nr`; indexes: `KEY `type` (`type`)`; referenced from 1 PHP file(s); bound in code as `$tb_types` (include/care_api_classes/class_department.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | smallint(5) unsigned | NO | — | PK, AI |
| `type` | varchar(35) | NO | — |  |
| `name` | varchar(35) | NO | — |  |
| `LD_var` | varchar(35) | NO | — |  |
| `description` | varchar(255) | NO | — |  |
| `status` | varchar(25) | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |


### A. System, menu, access & configuration

#### `care_accesslog`

Login/access audit log (including failed attempts).

Source: main installer. Engine: not specified (server default); charset: not specified; columns: 10; primary key: `id`; referenced from 2 PHP file(s).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `id` | int(11) | NO | — | PK, AI |
| `datetime` | datetime | NO | — |  |
| `ip` | varchar(255) | NO | — |  |
| `lognote` | text | NO | — |  |
| `userid` | varchar(255) | NO | — |  |
| `username` | varchar(255) | NO | — |  |
| `password` | varchar(255) | NO | — |  |
| `thisfile` | text | NO | — |  |
| `fileforward` | text | NO | — |  |
| `login_success` | int(1) | NO | '1' |  |

#### `care_cache`

Application cache entries.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 4; primary key: `id`; referenced from 1 PHP file(s).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `id` | varchar(125) | NO | — | PK |
| `ctext` | text | YES | — |  |
| `cbinary` | blob | YES | — |  |
| `tstamp` | timestamp | NO | CURRENT_TIMESTAMP |  |

#### `care_config_global`

Global application configuration key/value pairs.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 9; primary key: `type`; referenced from 35 PHP file(s).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `type` | varchar(60) | NO | — | PK |
| `value` | varchar(255) | YES | NULL |  |
| `notes` | varchar(255) | YES | NULL |  |
| `status` | varchar(25) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_config_user`

Per-user configuration key/value pairs.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 9; primary key: `user_id`; referenced from 1 PHP file(s).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `user_id` | varchar(100) | NO | — | PK |
| `serial_config_data` | text | NO | — |  |
| `notes` | varchar(255) | YES | NULL |  |
| `status` | varchar(25) | NO | — |  |
| `history` | text | YES | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_group`

User/permission groups.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 10; primary key: `nr`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | smallint(5) unsigned | NO | — | PK, AI |
| `id` | varchar(35) | NO | — |  |
| `name` | varchar(35) | NO | — |  |
| `LD_var` | varchar(35) | NO | — |  |
| `description` | varchar(255) | NO | — |  |
| `status` | varchar(25) | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_mail_private_users`

Recipients/participants of private mail.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 17; primary key: `email`; referenced from 7 PHP file(s).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `user_name` | varchar(60) | NO | — |  |
| `email` | varchar(60) | NO | — | PK |
| `alias` | varchar(60) | NO | — |  |
| `pw` | varchar(255) | NO | — |  |
| `inbox` | longtext | NO | — |  |
| `sent` | longtext | NO | — |  |
| `drafts` | longtext | NO | — |  |
| `trash` | longtext | NO | — |  |
| `lastcheck` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `lock_flag` | tinyint(4) | NO | '0' |  |
| `addr_book` | text | NO | — |  |
| `addr_quick` | tinytext | NO | — |  |
| `secret_q` | tinytext | NO | — |  |
| `secret_q_ans` | tinytext | NO | — |  |
| `public` | tinyint(4) | NO | '0' |  |
| `sig` | tinytext | NO | — |  |
| `append_sig` | tinyint(4) | NO | '0' |  |

#### `care_menu_main`

Main navigation menu definition (drives the module menu; LD_var = language variable for label).

Source: main installer. Engine: MyISAM; charset: latin1 (latin1_general_ci); columns: 10; primary key: `nr`; seed INSERT statements in installer: 58; referenced from 10 PHP file(s).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | tinyint(3) unsigned | NO | '0' | PK |
| `sort_nr` | tinyint(2) | NO | '0' |  |
| `name` | varchar(35) | NO | '' |  |
| `LD_var` | varchar(35) | NO | '' |  |
| `url` | varchar(255) | NO | '' |  |
| `is_visible` | tinyint(1) unsigned | NO | '1' |  |
| `hide_by` | text | YES | — |  |
| `status` | varchar(25) | NO | '' |  |
| `modify_id` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `modify_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_menu_sub`

Sub-menu entries under care_menu_main; s_url is the target script, s_is_visible/s_hide_by control visibility.

Source: main installer. Engine: MyISAM; charset: latin1 (latin1_general_ci); columns: 15; primary key: **none declared**; seed INSERT statements in installer: 27; referenced from 1 PHP file(s).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `s_nr` | int(11) | NO | '0' |  |
| `s_sort_nr` | int(11) | NO | '0' |  |
| `s_main_nr` | int(11) | NO | '0' |  |
| `s_ebene` | int(11) | NO | '0' |  |
| `s_name` | varchar(100) | NO | '' |  |
| `s_LD_var` | varchar(100) | NO | '' |  |
| `s_url` | varchar(100) | NO | '' |  |
| `s_url_ext` | varchar(100) | NO | '' |  |
| `s_image` | varchar(100) | NO | '' |  |
| `s_open_image` | varchar(100) | NO | '' |  |
| `s_is_visible` | varchar(100) | NO | '' |  |
| `s_hide_by` | varchar(100) | NO | '' |  |
| `s_status` | varchar(100) | NO | '' |  |
| `s_modify_id` | varchar(100) | NO | '' |  |
| `s_modify_time` | datetime | NO | '0000-00-00 00:00:00' |  |

#### `care_sessions`

Database-backed session storage (legacy).

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 4; primary key: `SESSKEY`; indexes: `KEY `EXPIRY` (`EXPIRY`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `SESSKEY` | varchar(32) | NO | — | PK |
| `EXPIRY` | int(11) unsigned | NO | '0' |  |
| `expireref` | varchar(64) | NO | — |  |
| `DATA` | text | NO | — |  |

#### `care_user_roles`

User role definitions (revival-era addition).

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 8; primary key: `id`; referenced from 5 PHP file(s); bound in code as `$tb_role` (include/care_api_classes/class_access.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `id` | int(11) | NO | — | PK, AI |
| `role_name` | varchar(50) | NO | 'no_name' |  |
| `permission` | text | YES | — |  |
| `history` | text | YES | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_users`

Application user accounts, passwords, permissions and role assignment.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 19; primary key: `login_id`; indexes: `KEY `login_id` (`login_id`)`; `KEY `user_role` (`user_role`)`; referenced from 15 PHP file(s); bound in code as `$tb_user` (include/care_api_classes/class_access.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `name` | varchar(60) | NO | — |  |
| `login_id` | varchar(35) | NO | — | PK |
| `password` | varchar(255) | YES | NULL |  |
| `staff_nr` | int(10) unsigned | NO | '0' |  |
| `lockflag` | tinyint(3) unsigned | YES | '0' |  |
| `permission` | text | NO | — |  |
| `exc` | tinyint(1) | NO | '0' |  |
| `s_date` | date | NO | '0000-00-00' |  |
| `s_time` | time | NO | '00:00:00' |  |
| `expire_date` | date | NO | '0000-00-00' |  |
| `expire_time` | time | NO | '00:00:00' |  |
| `dept_nr` | text | NO | — |  |
| `user_role` | tinyint(4) | NO | '0' |  |
| `status` | varchar(15) | NO | '' |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | '' |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | '' |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_version`

Installed Care2X version marker.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 7; primary key: **none declared**; seed INSERT statements in installer: 1.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `name` | varchar(20) | NO | — |  |
| `type` | varchar(20) | NO | — |  |
| `number` | varchar(10) | NO | — |  |
| `build` | varchar(5) | NO | — |  |
| `date` | date | NO | '0000-00-00' |  |
| `time` | time | NO | '00:00:00' |  |
| `releaser` | varchar(30) | NO | — |  |


### A. Communication & intranet

#### `care_mail_private`

Intranet private mail messages.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 20; primary key: **none declared**; indexes: `KEY `recipient` (`recipient`)`; referenced from 3 PHP file(s).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `recipient` | varchar(60) | NO | — |  |
| `sender` | varchar(60) | NO | — |  |
| `sender_ip` | varchar(60) | NO | — |  |
| `cc` | varchar(255) | NO | — |  |
| `bcc` | varchar(255) | NO | — |  |
| `subject` | varchar(255) | NO | — |  |
| `body` | text | NO | — |  |
| `sign` | varchar(255) | NO | — |  |
| `ask4ack` | tinyint(4) | NO | '0' |  |
| `reply2` | varchar(255) | NO | — |  |
| `attachment` | varchar(255) | NO | — |  |
| `attach_type` | varchar(30) | NO | — |  |
| `read_flag` | tinyint(4) | NO | '0' |  |
| `mailgroup` | varchar(60) | NO | — |  |
| `maildir` | varchar(60) | NO | — |  |
| `exec_level` | tinyint(4) | NO | '0' |  |
| `exclude_addr` | text | NO | — |  |
| `send_dt` | datetime | NO | '0000-00-00 00:00:00' |  |
| `send_stamp` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `uid` | varchar(255) | NO | — |  |

#### `care_news_article`

Intranet news articles.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 22; primary key: `nr`; indexes: `KEY `item_no` (`nr`)`; referenced from 3 PHP file(s).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | int(11) | NO | — | PK, AI |
| `lang` | varchar(10) | NO | 'en' |  |
| `dept_nr` | smallint(5) unsigned | NO | '0' |  |
| `category` | tinytext | NO | — |  |
| `status` | varchar(10) | NO | 'pending' |  |
| `title` | varchar(255) | NO | — |  |
| `preface` | text | NO | — |  |
| `body` | text | NO | — |  |
| `pic` | blob | YES | — |  |
| `pic_mime` | varchar(4) | YES | NULL |  |
| `art_num` | tinyint(1) | NO | '0' |  |
| `head_file` | tinytext | NO | — |  |
| `main_file` | tinytext | NO | — |  |
| `pic_file` | tinytext | NO | — |  |
| `author` | varchar(30) | NO | — |  |
| `submit_date` | datetime | NO | '0000-00-00 00:00:00' |  |
| `encode_date` | datetime | NO | '0000-00-00 00:00:00' |  |
| `publish_date` | date | NO | '0000-00-00' |  |
| `modify_id` | varchar(30) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(30) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_phone`

Internal phone directory.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 26; primary key: `item_nr`, `pid`, `staff_nr`, `dept_nr`; indexes: `KEY `name` (`name`)`; `KEY `vorname` (`vorname`)`; referenced from 8 PHP file(s); bound in code as `$tb_phone` (include/care_api_classes/class_comm.php), `$tb_cphone` (include/care_api_classes/class_department.php), `$tb_cphone` (include/care_api_classes/class_personell.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `item_nr` | bigint(20) unsigned | NO | — | PK, AI |
| `title` | varchar(25) | YES | NULL |  |
| `name` | varchar(45) | NO | — |  |
| `vorname` | varchar(45) | NO | — |  |
| `pid` | int(11) unsigned | NO | '0' | PK |
| `staff_nr` | int(10) unsigned | NO | '0' | PK |
| `dept_nr` | smallint(3) unsigned | NO | '0' | PK |
| `beruf` | varchar(25) | YES | NULL |  |
| `bereich1` | varchar(25) | YES | NULL |  |
| `bereich2` | varchar(25) | YES | NULL |  |
| `inphone1` | varchar(15) | YES | NULL |  |
| `inphone2` | varchar(15) | YES | NULL |  |
| `inphone3` | varchar(15) | YES | NULL |  |
| `exphone1` | varchar(25) | YES | NULL |  |
| `exphone2` | varchar(25) | YES | NULL |  |
| `funk1` | varchar(15) | YES | NULL |  |
| `funk2` | varchar(15) | YES | NULL |  |
| `roomnr` | varchar(10) | YES | NULL |  |
| `date` | date | NO | '0000-00-00' |  |
| `time` | time | NO | '00:00:00' |  |
| `status` | varchar(15) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_tech_questions`

Technical-support questions.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 19; primary key: `batch_nr`; indexes: `KEY `batch_nr` (`batch_nr`)`; referenced from 2 PHP file(s).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `batch_nr` | int(11) | NO | — | PK, AI |
| `dept` | varchar(60) | NO | — |  |
| `query` | text | NO | — |  |
| `inquirer` | varchar(25) | NO | — |  |
| `tphone` | varchar(30) | NO | — |  |
| `tdate` | date | NO | '0000-00-00' |  |
| `ttime` | time | NO | '00:00:00' |  |
| `tid` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `reply` | text | NO | — |  |
| `answered` | tinyint(1) | NO | '0' |  |
| `ansby` | varchar(25) | NO | — |  |
| `astamp` | varchar(16) | NO | — |  |
| `archive` | tinyint(1) | NO | '0' |  |
| `status` | varchar(15) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | '0000-00-00 00:00:00' |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_tech_repair_done`

Completed technical repairs.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 18; primary key: `batch_nr`, `dept_nr`; referenced from 3 PHP file(s).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `batch_nr` | int(11) | NO | — | PK, AI |
| `dept` | varchar(15) | YES | NULL |  |
| `dept_nr` | tinyint(3) unsigned | NO | '0' | PK |
| `job_id` | varchar(15) | NO | '0' |  |
| `job` | text | NO | — |  |
| `reporter` | varchar(25) | NO | — |  |
| `id` | varchar(15) | NO | — |  |
| `tdate` | date | NO | '0000-00-00' |  |
| `ttime` | time | NO | '00:00:00' |  |
| `tid` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `seen` | tinyint(1) | NO | '0' |  |
| `d_idx` | varchar(8) | NO | — |  |
| `status` | varchar(15) | NO | — |  |
| `history` | text | YES | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | '0000-00-00 00:00:00' |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_tech_repair_job`

Technical repair jobs/requests.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 23; primary key: `batch_nr`; indexes: `KEY `batch_nr` (`batch_nr`)`; referenced from 4 PHP file(s).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `batch_nr` | tinyint(4) | NO | — | PK, AI |
| `dept` | varchar(15) | NO | — |  |
| `job` | text | NO | — |  |
| `reporter` | varchar(25) | NO | — |  |
| `id` | varchar(15) | NO | — |  |
| `tphone` | varchar(30) | NO | — |  |
| `tdate` | date | NO | '0000-00-00' |  |
| `ttime` | time | NO | '00:00:00' |  |
| `tid` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `done` | tinyint(1) | NO | '0' |  |
| `seen` | tinyint(1) | NO | '0' |  |
| `seenby` | varchar(25) | NO | — |  |
| `sstamp` | varchar(16) | NO | — |  |
| `doneby` | varchar(25) | NO | — |  |
| `dstamp` | varchar(16) | NO | — |  |
| `d_idx` | varchar(8) | NO | — |  |
| `archive` | tinyint(1) | NO | '0' |  |
| `status` | varchar(20) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | '0000-00-00 00:00:00' |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |


### A. Reference / lookup types

#### `care_class_ethnic_orig`

Classification values: ethnic orig classes.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 8; primary key: `nr`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | smallint(5) unsigned | NO | — | PK, AI |
| `name` | varchar(35) | NO | — |  |
| `LD_var` | varchar(35) | NO | — |  |
| `status` | varchar(25) | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_class_therapy`

Classification values: therapy classes.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 11; primary key: `nr`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | smallint(5) unsigned | NO | — | PK, AI |
| `group_nr` | tinyint(3) unsigned | NO | '0' |  |
| `class` | varchar(35) | NO | — |  |
| `name` | varchar(35) | NO | — |  |
| `LD_var` | varchar(25) | NO | — |  |
| `description` | varchar(255) | NO | — |  |
| `status` | varchar(25) | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_effective_day`

Care2X table: effective day.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 9; primary key: `eff_day_nr`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `eff_day_nr` | tinyint(4) | NO | — | PK, AI |
| `name` | varchar(25) | NO | — |  |
| `description` | varchar(255) | NO | — |  |
| `status` | varchar(25) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_type_application`

Lookup/reference values: application types (LD_var = localized label variable).

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 11; primary key: `nr`; referenced from 3 PHP file(s); bound in code as `$tb_types` (include/care_api_classes/class_immunization.php), `$tb_app_types` (include/care_api_classes/class_prescription.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | int(11) | NO | — | PK, AI |
| `group_nr` | tinyint(3) unsigned | NO | '0' |  |
| `type` | varchar(35) | NO | — |  |
| `name` | varchar(35) | NO | — |  |
| `LD_var` | varchar(35) | NO | — |  |
| `description` | varchar(255) | YES | NULL |  |
| `status` | varchar(25) | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_type_assignment`

Lookup/reference values: assignment types (LD_var = localized label variable).

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 10; primary key: `type`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `type_nr` | int(10) unsigned | NO | '0' |  |
| `type` | varchar(35) | NO | — | PK |
| `name` | varchar(35) | NO | — |  |
| `LD_var` | varchar(25) | NO | '0' |  |
| `status` | varchar(25) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_type_cause_opdelay`

Lookup/reference values: cause opdelay types (LD_var = localized label variable).

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 9; primary key: `type_nr`; indexes: `KEY `type` (`type`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `type_nr` | smallint(5) unsigned | NO | — | PK, AI |
| `type` | varchar(35) | NO | — |  |
| `cause` | varchar(255) | NO | — |  |
| `LD_var` | varchar(35) | NO | — |  |
| `status` | varchar(25) | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_type_color`

Lookup/reference values: color types (LD_var = localized label variable).

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 6; primary key: `color_id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `color_id` | varchar(25) | NO | — | PK |
| `name` | varchar(35) | NO | — |  |
| `LD_var` | varchar(35) | NO | — |  |
| `status` | varchar(25) | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |

#### `care_type_discharge`

Lookup/reference values: discharge types (LD_var = localized label variable).

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 9; primary key: `nr`; referenced from 1 PHP file(s); bound in code as `$tb_dis_type` (include/care_api_classes/class_encounter.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | smallint(3) unsigned | NO | — | PK, AI |
| `type` | varchar(35) | NO | — |  |
| `name` | varchar(100) | NO | — |  |
| `LD_var` | varchar(35) | NO | — |  |
| `status` | varchar(25) | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_type_duty`

Lookup/reference values: duty types (LD_var = localized label variable).

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 10; primary key: `type_nr`; indexes: `KEY `type` (`type`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `type_nr` | smallint(5) unsigned | NO | — | PK, AI |
| `type` | varchar(35) | NO | — |  |
| `name` | varchar(35) | NO | — |  |
| `LD_var` | varchar(35) | NO | — |  |
| `description` | varchar(255) | NO | — |  |
| `status` | varchar(25) | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_type_ethnic_orig`

Lookup/reference values: ethnic orig types (LD_var = localized label variable).

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 9; primary key: `nr`; indexes: `KEY `type` (`class_nr`)`; referenced from 3 PHP file(s); bound in code as `$tb_ethnic_orig` (include/care_api_classes/class_person.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | smallint(5) unsigned | NO | — | PK, AI |
| `class_nr` | tinyint(3) unsigned | NO | '0' |  |
| `name` | varchar(35) | NO | — |  |
| `LD_var` | varchar(35) | NO | — |  |
| `status` | varchar(25) | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_type_immunization`

Lookup/reference values: immunization types (LD_var = localized label variable).

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 17; primary key: `nr`; referenced from 3 PHP file(s); bound in code as `$tb_type` (include/care_api_classes/class_immunization.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | smallint(5) unsigned | NO | — | PK, AI |
| `type` | varchar(20) | NO | '' |  |
| `name` | varchar(20) | NO | '' |  |
| `LD_var` | varchar(35) | NO | '' |  |
| `period` | smallint(6) | YES | '0' |  |
| `tolerance` | smallint(3) | YES | '0' |  |
| `dosage` | text | YES | — |  |
| `medicine` | text | NO | — |  |
| `titer` | text | YES | — |  |
| `note` | text | YES | — |  |
| `application` | tinyint(3) | YES | '0' |  |
| `status` | varchar(25) | NO | 'normal' |  |
| `history` | text | YES | — |  |
| `modify_id` | varchar(35) | YES | NULL |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | '' |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_type_localization`

Lookup/reference values: localization types (LD_var = localized label variable).

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 14; primary key: `nr`; referenced from 3 PHP file(s); bound in code as `$tb_type_loc` (include/care_api_classes/class_drg.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | tinyint(3) unsigned | NO | — | PK, AI |
| `category` | varchar(35) | NO | — |  |
| `name` | varchar(35) | NO | — |  |
| `LD_var` | varchar(35) | NO | — |  |
| `short_code` | char(1) | NO | — |  |
| `LD_var_short_code` | varchar(25) | NO | — |  |
| `description` | varchar(255) | NO | — |  |
| `hide_from` | varchar(255) | NO | '0' |  |
| `status` | varchar(25) | NO | — |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_type_location`

Lookup/reference values: location types (LD_var = localized label variable).

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 10; primary key: `nr`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | smallint(5) unsigned | NO | — | PK, AI |
| `type` | varchar(35) | NO | — |  |
| `name` | varchar(35) | NO | — |  |
| `LD_var` | varchar(35) | NO | — |  |
| `description` | varchar(255) | NO | — |  |
| `status` | varchar(25) | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_type_measurement`

Lookup/reference values: measurement types (LD_var = localized label variable).

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 9; primary key: `nr`; referenced from 1 PHP file(s); bound in code as `$tb_msr_types` (include/care_api_classes/class_measurement.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | smallint(5) unsigned | NO | — | PK, AI |
| `type` | varchar(35) | NO | — |  |
| `name` | varchar(35) | NO | — |  |
| `LD_var` | varchar(35) | NO | — |  |
| `status` | varchar(25) | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_type_notes`

Lookup/reference values: notes types (LD_var = localized label variable).

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 10; primary key: `nr`; unique: `UNIQUE KEY `type` (`type`)`; referenced from 1 PHP file(s); bound in code as `$tb_types` (include/care_api_classes/class_notes.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | smallint(5) unsigned | NO | — | PK, AI |
| `type` | varchar(35) | NO | — |  |
| `name` | varchar(35) | NO | — |  |
| `LD_var` | varchar(35) | NO | — |  |
| `sort_nr` | smallint(6) | NO | '0' |  |
| `status` | varchar(25) | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_type_outcome`

Lookup/reference values: outcome types (LD_var = localized label variable).

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 11; primary key: `nr`; referenced from 1 PHP file(s); bound in code as `$tb_outcomes` (include/care_api_classes/class_obstetrics.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | smallint(2) unsigned | NO | — | PK, AI |
| `group_nr` | tinyint(3) unsigned | NO | '0' |  |
| `type` | varchar(35) | NO | — |  |
| `name` | varchar(35) | NO | — |  |
| `LD_var` | varchar(35) | NO | — |  |
| `description` | varchar(255) | NO | — |  |
| `status` | varchar(25) | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_type_prescription`

Lookup/reference values: prescription types (LD_var = localized label variable).

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 9; primary key: `nr`; referenced from 1 PHP file(s); bound in code as `$tb_pres_types` (include/care_api_classes/class_prescription.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | smallint(5) unsigned | NO | — | PK, AI |
| `type` | varchar(35) | NO | — |  |
| `name` | varchar(35) | NO | — |  |
| `LD_var` | varchar(35) | NO | — |  |
| `status` | varchar(25) | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_type_test`

Lookup/reference values: test types (LD_var = localized label variable).

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 10; primary key: `type_nr`; indexes: `KEY `type` (`type`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `type_nr` | smallint(5) unsigned | NO | — | PK, AI |
| `type` | varchar(35) | NO | — |  |
| `name` | varchar(35) | NO | — |  |
| `LD_var` | varchar(35) | NO | — |  |
| `description` | varchar(255) | NO | — |  |
| `status` | varchar(25) | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_type_time`

Lookup/reference values: time types (LD_var = localized label variable).

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 10; primary key: `nr`; indexes: `KEY `type` (`type`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | smallint(5) unsigned | NO | — | PK, AI |
| `type` | varchar(35) | NO | — |  |
| `name` | varchar(35) | NO | — |  |
| `LD_var` | varchar(35) | NO | — |  |
| `description` | varchar(255) | NO | — |  |
| `status` | varchar(25) | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_type_unit_measurement`

Lookup/reference values: unit measurement types (LD_var = localized label variable).

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 10; primary key: `nr`; indexes: `KEY `type` (`type`)`; referenced from 1 PHP file(s); bound in code as `$tb_unit_types` (include/care_api_classes/class_measurement.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | smallint(5) unsigned | NO | — | PK, AI |
| `type` | varchar(35) | NO | — |  |
| `name` | varchar(35) | NO | — |  |
| `LD_var` | varchar(35) | NO | — |  |
| `description` | varchar(255) | NO | — |  |
| `status` | varchar(25) | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_unit_measurement`

Care2X table: unit measurement.

Source: main installer. Engine: InnoDB; charset: utf8 (utf8_unicode_ci); columns: 12; primary key: `nr`; unique: `UNIQUE KEY `id` (`id`)`; referenced from 1 PHP file(s); bound in code as `$tb_units` (include/care_api_classes/class_measurement.php).

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | smallint(5) unsigned | NO | — | PK, AI |
| `unit_type_nr` | smallint(2) unsigned | NO | '0' |  |
| `id` | varchar(15) | NO | — |  |
| `name` | varchar(35) | NO | — |  |
| `LD_var` | varchar(35) | NO | — |  |
| `sytem` | varchar(35) | NO | — |  |
| `use_frequency` | bigint(20) | YES | NULL |  |
| `status` | varchar(25) | NO | — |  |
| `modify_id` | varchar(35) | NO | — |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | — |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |


## Appendix B — Data dictionary: Tanzania-only tables (104 tables)

Defined in the Tanzania export (`care2x_tz/installer/db/sql/care2x_tz.sql`) but **not** in the main installer. Required by the TZ modules; a main-installer-only database will fail when TZ code queries them.


### B. Tanzania (TZ) modules

#### `care_tz_arv_adher_code`

Tanzania HIV/ARV (CTC) programme table: adher code.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 4; primary key: `care_tz_arv_adher_code_id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `care_tz_arv_adher_code_id` | bigint(20) | NO | — | PK, AI |
| `code` | char(1) | YES | NULL |  |
| `description` | varchar(40) | YES | NULL |  |
| `other` | tinyint(1) | NO | — |  |

#### `care_tz_arv_adher_reas`

Tanzania HIV/ARV (CTC) programme table: adher reas.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 4; primary key: `care_tz_arv_adher_reas_id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `care_tz_arv_adher_reas_id` | bigint(20) | NO | — | PK, AI |
| `care_tz_arv_visit_2_id` | bigint(20) | NO | — |  |
| `care_tz_arv_adher_reas_code_id` | int(10) unsigned | NO | — |  |
| `other` | varchar(60) | YES | NULL |  |

#### `care_tz_arv_adher_reas_code`

Tanzania HIV/ARV (CTC) programme table: adher reas code.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 4; primary key: `care_tz_arv_adher_reas_code_id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `care_tz_arv_adher_reas_code_id` | int(10) unsigned | NO | — | PK, AI |
| `code` | tinyint(3) unsigned | YES | NULL |  |
| `description` | varchar(40) | YES | NULL |  |
| `other` | tinyint(1) | NO | — |  |

#### `care_tz_arv_allergies`

Tanzania HIV/ARV (CTC) programme table: allergies.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 3; primary key: `care_tz_arv_allergies_id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `care_tz_arv_allergies_id` | int(10) unsigned | NO | — | PK, AI |
| `care_tz_arv_registration_id` | bigint(20) | YES | NULL |  |
| `description` | varchar(60) | YES | NULL |  |

#### `care_tz_arv_case`

Tanzania HIV/ARV (CTC) programme table: case.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 19; primary key: `care_tz_arv_case_id`; indexes: `UNIQUE KEY `pid` (`pid`)`; `UNIQUE KEY `arv_pid` (`arv_pid`)`; `UNIQUE KEY `arv_pid_2` (`arv_pid`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `care_tz_arv_case_id` | bigint(20) unsigned | NO | — | PK, AI |
| `pid` | int(11) unsigned | NO | — |  |
| `datetime_first_hivtest` | datetime | YES | NULL |  |
| `datetime_start_arv` | datetime | YES | NULL |  |
| `arv_pid` | bigint(20) | NO | — |  |
| `district` | varchar(80) | YES | NULL |  |
| `village` | varchar(60) | YES | NULL |  |
| `street` | varchar(60) | YES | NULL |  |
| `balozi` | varchar(80) | YES | NULL |  |
| `chairman_of_village` | varchar(80) | YES | NULL |  |
| `head_of_family` | varchar(80) | YES | NULL |  |
| `name_of_secretary` | varchar(80) | YES | NULL |  |
| `secretary_phone` | varchar(10) | YES | NULL |  |
| `secretary_adress` | varchar(100) | YES | NULL |  |
| `history` | text | YES | — |  |
| `create_id` | timestamp | YES | NULL |  |
| `create_time` | bigint(20) | YES | NULL |  |
| `modify_id` | varchar(35) | YES | NULL |  |
| `modify_time` | timestamp | YES | CURRENT_TIMESTAMP |  |

#### `care_tz_arv_chairman`

Tanzania HIV/ARV (CTC) programme table: chairman.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 7; primary key: `care_tz_arv_chairman_id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `care_tz_arv_chairman_id` | int(10) unsigned | NO | — | PK, AI |
| `care_tz_arv_registration_id` | bigint(20) | YES | NULL |  |
| `vname` | varchar(60) | YES | NULL |  |
| `nname` | varchar(60) | YES | NULL |  |
| `street` | varchar(60) | YES | NULL |  |
| `village` | varchar(60) | YES | NULL |  |
| `hamlet` | varchar(60) | YES | NULL |  |

#### `care_tz_arv_co_medi`

Tanzania HIV/ARV (CTC) programme table: co medi.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 4; primary key: `care_tz_arv_co_medi_id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `care_tz_arv_co_medi_id` | int(11) | NO | — | PK, AI |
| `care_tz_arv_co_medi_other_id` | int(10) unsigned | YES | NULL |  |
| `item_id` | bigint(20) | YES | NULL |  |
| `care_tz_arv_visit_2_id` | bigint(20) | NO | — |  |

#### `care_tz_arv_co_medi_other`

Tanzania HIV/ARV (CTC) programme table: co medi other.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 2; primary key: `care_tz_arv_co_medi_other_id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `care_tz_arv_co_medi_other_id` | int(10) unsigned | NO | — | PK, AI |
| `description` | varchar(60) | YES | NULL |  |

#### `care_tz_arv_education`

Tanzania HIV/ARV (CTC) programme table: education.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 10; primary key: `care_tz_arv_education_id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `care_tz_arv_education_id` | int(10) unsigned | NO | — | PK, AI |
| `care_tz_arv_education_topic_id` | bigint(20) | NO | — |  |
| `care_tz_arv_registration_id` | bigint(20) | NO | — |  |
| `comment` | text | YES | — |  |
| `comment_date` | date | YES | NULL |  |
| `create_id` | varchar(35) | YES | NULL |  |
| `modify_id` | varchar(35) | YES | NULL |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `history` | text | NO | — |  |
| `care_tz_arv_education_group_id` | int(10) unsigned | NO | — |  |

#### `care_tz_arv_education_group`

Tanzania HIV/ARV (CTC) programme table: education group.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 2; primary key: `care_tz_arv_education_group_id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `care_tz_arv_education_group_id` | int(10) unsigned | NO | — | PK, AI |
| `description` | varchar(255) | YES | NULL |  |

#### `care_tz_arv_education_topic`

Tanzania HIV/ARV (CTC) programme table: education topic.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 3; primary key: `care_tz_arv_education_topic_id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `care_tz_arv_education_topic_id` | bigint(20) | NO | — | PK, AI |
| `care_tz_arv_education_group_id` | int(10) unsigned | NO | — |  |
| `description` | varchar(255) | YES | NULL |  |

#### `care_tz_arv_eligible_reason`

Tanzania HIV/ARV (CTC) programme table: eligible reason.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 4; primary key: `care_tz_arv_eligible_reason_id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `care_tz_arv_eligible_reason_id` | int(10) unsigned | NO | — | PK, AI |
| `care_tz_arv_eligible_reason_code_id` | int(10) unsigned | NO | — |  |
| `care_tz_arv_registration_id` | bigint(20) | NO | — |  |
| `care_tz_arv_lab_id` | bigint(20) | YES | NULL |  |

#### `care_tz_arv_eligible_reason_code`

Tanzania HIV/ARV (CTC) programme table: eligible reason code.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 2; primary key: `care_tz_arv_eligible_reason_code_id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `care_tz_arv_eligible_reason_code_id` | int(10) unsigned | NO | — | PK, AI |
| `description` | varchar(60) | YES | NULL |  |

#### `care_tz_arv_events`

Tanzania HIV/ARV (CTC) programme table: events.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 3; primary key: `care_tz_arv_events_id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `care_tz_arv_events_id` | bigint(20) | NO | — | PK, AI |
| `care_tz_arv_events_code_id` | bigint(20) | NO | — |  |
| `care_tz_arv_visit_id` | bigint(20) | NO | — |  |

#### `care_tz_arv_events_code`

Tanzania HIV/ARV (CTC) programme table: events code.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 4; primary key: `care_tz_arv_events_code_id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `care_tz_arv_events_code_id` | bigint(20) | NO | — | PK, AI |
| `who_code` | int(10) unsigned | YES | NULL |  |
| `who_code_text` | varchar(256) | YES | NULL |  |
| `parent` | int(4) | YES | NULL |  |

#### `care_tz_arv_exposure`

Tanzania HIV/ARV (CTC) programme table: exposure.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 2; primary key: `care_tz_arv_exposure_id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `care_tz_arv_exposure_id` | int(10) unsigned | NO | — | PK, AI |
| `description` | varchar(50) | YES | NULL |  |

#### `care_tz_arv_follow_status`

Tanzania HIV/ARV (CTC) programme table: follow status.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 4; primary key: `care_tz_arv_follow_status_id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `care_tz_arv_follow_status_id` | int(10) unsigned | NO | — | PK, AI |
| `care_tz_arv_follow_status_code_id` | int(10) unsigned | YES | NULL |  |
| `care_tz_arv_visit_2_id` | bigint(20) | NO | — |  |
| `other` | varchar(60) | YES | NULL |  |

#### `care_tz_arv_follow_status_code`

Tanzania HIV/ARV (CTC) programme table: follow status code.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 4; primary key: `care_tz_arv_follow_status_code_id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `care_tz_arv_follow_status_code_id` | int(10) unsigned | NO | — | PK, AI |
| `code` | varchar(8) | YES | NULL |  |
| `description` | varchar(80) | YES | NULL |  |
| `other` | tinyint(1) | NO | — |  |

#### `care_tz_arv_functional_status`

Tanzania HIV/ARV (CTC) programme table: functional status.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 4; primary key: `care_tz_arv_functional_status_id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `care_tz_arv_functional_status_id` | int(10) unsigned | NO | — | PK, AI |
| `code` | char(1) | YES | NULL |  |
| `description` | varchar(60) | YES | NULL |  |
| `other` | tinyint(1) | NO | — |  |

#### `care_tz_arv_illness`

Tanzania HIV/ARV (CTC) programme table: illness.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 4; primary key: `care_tz_arv_illness_id`; indexes: `KEY `care_tz_arv_events_FKIndex2` (`care_tz_arv_visit_2_id`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `care_tz_arv_illness_id` | int(10) unsigned | NO | — | PK, AI |
| `care_tz_arv_illness_code_id` | bigint(20) | NO | — |  |
| `care_tz_arv_visit_2_id` | bigint(20) | NO | — |  |
| `other` | varchar(80) | YES | NULL |  |

#### `care_tz_arv_illness_code`

Tanzania HIV/ARV (CTC) programme table: illness code.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 4; primary key: `care_tz_arv_illness_code_id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `care_tz_arv_illness_code_id` | bigint(20) | NO | — | PK, AI |
| `code` | varchar(10) | NO | — |  |
| `description` | varchar(256) | NO | — |  |
| `other` | tinyint(1) | NO | — |  |

#### `care_tz_arv_lab`

Tanzania HIV/ARV (CTC) programme table: lab.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 5; primary key: `care_tz_arv_lab_id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `care_tz_arv_lab_id` | bigint(20) | NO | — | PK, AI |
| `nr` | bigint(20) | NO | — |  |
| `care_tz_arv_visit_2_id` | bigint(20) | YES | NULL |  |
| `value` | varchar(6) | YES | NULL |  |
| `date_analyse` | int(10) unsigned | YES | NULL |  |

#### `care_tz_arv_lab_param`

Tanzania HIV/ARV (CTC) programme table: lab param.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 5; primary key: `care_tz_arv_lab_param_id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `care_tz_arv_lab_param_id` | bigint(20) | NO | — | PK, AI |
| `lab_param` | int(10) unsigned | YES | NULL |  |
| `unit` | varchar(20) | YES | NULL |  |
| `param_upper` | int(10) unsigned | YES | NULL |  |
| `param_lower` | int(10) unsigned | YES | NULL |  |

#### `care_tz_arv_referred`

Tanzania HIV/ARV (CTC) programme table: referred.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 4; primary key: `care_tz_arv_referred_id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `care_tz_arv_referred_id` | bigint(20) | NO | — | PK, AI |
| `care_tz_arv_referred_code_id` | bigint(20) | YES | NULL |  |
| `care_tz_arv_visit_2_id` | bigint(20) | NO | — |  |
| `other` | varchar(60) | YES | NULL |  |

#### `care_tz_arv_referred_code`

Tanzania HIV/ARV (CTC) programme table: referred code.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 4; primary key: `care_tz_arv_referred_code_id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `care_tz_arv_referred_code_id` | bigint(20) | NO | — | PK, AI |
| `code` | tinyint(3) unsigned | YES | NULL |  |
| `description` | varchar(60) | YES | NULL |  |
| `other` | tinyint(1) | NO | — |  |

#### `care_tz_arv_referred_from`

Tanzania HIV/ARV (CTC) programme table: referred from.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 4; primary key: `care_tz_arv_referred_from_id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `care_tz_arv_referred_from_id` | int(10) unsigned | NO | — | PK, AI |
| `care_tz_arv_referred_from_code_id` | int(10) unsigned | NO | — |  |
| `care_tz_arv_registration_id` | bigint(20) | NO | — |  |
| `other` | varchar(60) | YES | NULL |  |

#### `care_tz_arv_referred_from_code`

Tanzania HIV/ARV (CTC) programme table: referred from code.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 2; primary key: `care_tz_arv_referred_from_code_id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `care_tz_arv_referred_from_code_id` | int(10) unsigned | NO | — | PK, AI |
| `description` | varchar(30) | YES | NULL |  |

#### `care_tz_arv_regimen`

Tanzania HIV/ARV (CTC) programme table: regimen.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 5; primary key: `care_tz_arv_regimen_id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `care_tz_arv_regimen_id` | int(10) unsigned | NO | — | PK, AI |
| `care_tz_arv_regimen_code_id` | bigint(20) | YES | NULL |  |
| `care_tz_arv_visit_2_id` | bigint(20) | NO | — |  |
| `other` | varchar(80) | YES | NULL |  |
| `regimen_days` | int(3) unsigned | YES | NULL |  |

#### `care_tz_arv_regimen_code`

Tanzania HIV/ARV (CTC) programme table: regimen code.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 5; primary key: `care_tz_arv_regimen_code_id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `care_tz_arv_regimen_code_id` | bigint(20) | NO | — | PK, AI |
| `code` | varchar(10) | YES | NULL |  |
| `description` | varchar(60) | YES | NULL |  |
| `parent` | int(10) unsigned | YES | NULL |  |
| `other` | tinyint(1) | NO | — |  |

#### `care_tz_arv_registration`

Tanzania HIV/ARV (CTC) programme table: registration.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 21; primary key: `care_tz_arv_registration_id`; indexes: `UNIQUE KEY `pid` (`pid`)`; `UNIQUE KEY `ctc_id` (`ctc_id`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `care_tz_arv_registration_id` | bigint(20) | NO | — | PK, AI |
| `care_tz_arv_lab_id` | bigint(20) | YES | NULL |  |
| `care_tz_arv_functional_status_id` | int(10) unsigned | YES | NULL |  |
| `care_tz_arv_exposure_id` | int(10) unsigned | YES | NULL |  |
| `pid` | int(11) unsigned | NO | — |  |
| `ctc_id` | varchar(10) | NO | — |  |
| `ten_cell_leader` | varchar(60) | YES | NULL |  |
| `head_of_household` | varchar(60) | YES | NULL |  |
| `date_first_hiv_test` | datetime | YES | NULL |  |
| `date_confirmed_hiv` | datetime | YES | NULL |  |
| `date_eligible` | datetime | YES | NULL |  |
| `date_enrolled` | datetime | YES | NULL |  |
| `date_ready` | datetime | YES | NULL |  |
| `date_start_art` | datetime | YES | NULL |  |
| `status_clinical_stage` | int(10) unsigned | YES | NULL |  |
| `status_weight` | double | YES | NULL |  |
| `create_id` | varchar(35) | YES | NULL |  |
| `create_time` | bigint(35) | YES | NULL |  |
| `modify_id` | varchar(35) | YES | NULL |  |
| `modify_time` | timestamp | YES | NULL |  |
| `history` | text | YES | — |  |

#### `care_tz_arv_status`

Tanzania HIV/ARV (CTC) programme table: status.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 4; primary key: `care_tz_arv_status_id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `care_tz_arv_status_id` | bigint(20) | NO | — | PK, AI |
| `code` | tinyint(1) | NO | — |  |
| `description` | varchar(10) | YES | NULL |  |
| `other` | tinyint(1) | NO | — |  |

#### `care_tz_arv_status_txt`

Tanzania HIV/ARV (CTC) programme table: status txt.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 4; primary key: `care_tz_arv_status_txt_id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `care_tz_arv_status_txt_id` | bigint(20) unsigned | NO | — | PK, AI |
| `care_tz_arv_visit_2_id` | bigint(20) | NO | — |  |
| `care_tz_arv_status_txt_code_id` | bigint(50) | NO | — |  |
| `other` | varchar(60) | YES | NULL |  |

#### `care_tz_arv_status_txt_code`

Tanzania HIV/ARV (CTC) programme table: status txt code.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 5; primary key: `care_tz_arv_status_txt_code_id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `care_tz_arv_status_txt_code_id` | bigint(50) | NO | — | PK, AI |
| `code` | tinyint(3) unsigned | NO | — |  |
| `description` | varchar(50) | NO | — |  |
| `parent` | int(4) | NO | — |  |
| `other` | tinyint(1) | NO | — |  |

#### `care_tz_arv_tb_status`

Tanzania HIV/ARV (CTC) programme table: tb status.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 4; primary key: `care_tz_arv_tb_status_id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `care_tz_arv_tb_status_id` | bigint(20) | NO | — | PK, AI |
| `code` | varchar(10) | YES | NULL |  |
| `description` | varchar(70) | YES | NULL |  |
| `other` | tinyint(1) | NO | — |  |

#### `care_tz_arv_treatment_supporter`

Tanzania HIV/ARV (CTC) programme table: treatment supporter.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 8; primary key: `care_tz_arv_treatment_supporter_id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `care_tz_arv_treatment_supporter_id` | int(10) unsigned | NO | — | PK, AI |
| `care_tz_arv_registration_id` | bigint(20) | YES | NULL |  |
| `vname` | varchar(60) | YES | NULL |  |
| `nname` | varchar(60) | YES | NULL |  |
| `street` | varchar(60) | YES | NULL |  |
| `village` | varchar(60) | YES | NULL |  |
| `telephone` | varchar(10) | YES | NULL |  |
| `organisation` | varchar(30) | YES | NULL |  |

#### `care_tz_arv_visit`

Tanzania HIV/ARV (CTC) programme table: visit.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 22; primary key: `care_tz_arv_visit_2_id`; indexes: `KEY `care_tz_arv_visit_FKIndex1` (`care_tz_arv_functional_status_id`)`; `KEY `care_tz_arv_visit_FKIndex2` (`care_tz_arv_tb_status_id`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `care_tz_arv_visit_2_id` | bigint(20) | NO | — | PK, AI |
| `care_tz_arv_registration_id` | bigint(20) | NO | — |  |
| `care_tz_arv_adher_code_id` | bigint(20) | YES | NULL |  |
| `care_tz_arv_functional_status_id` | int(10) unsigned | YES | NULL |  |
| `care_tz_arv_tb_status_id` | bigint(20) | YES | NULL |  |
| `care_tz_arv_status_id` | bigint(20) | YES | NULL |  |
| `encounter_nr` | bigint(20) | NO | — |  |
| `visit_date` | datetime | YES | NULL |  |
| `weight` | double | YES | NULL |  |
| `height` | double | YES | NULL |  |
| `clinical_stage` | tinyint(3) unsigned | YES | NULL |  |
| `pregnant` | tinyint(1) | YES | NULL |  |
| `date_of_delivery` | date | YES | NULL |  |
| `cotrim` | tinyint(1) | YES | '-1' |  |
| `diflucan` | tinyint(1) | YES | '-1' |  |
| `nutrition_support` | tinyint(1) unsigned | YES | NULL |  |
| `next_visit_date` | date | YES | NULL |  |
| `create_id` | varchar(35) | YES | NULL |  |
| `create_time` | bigint(20) | YES | NULL |  |
| `modify_id` | varchar(35) | YES | NULL |  |
| `modify_time` | timestamp | YES | CURRENT_TIMESTAMP |  |
| `history` | text | NO | — |  |

#### `care_tz_arv_visit_2`

Tanzania HIV/ARV (CTC) programme table: visit 2.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 22; primary key: `care_tz_arv_visit_2_id`; indexes: `KEY `care_tz_arv_visit_FKIndex1` (`care_tz_arv_functional_status_id`)`; `KEY `care_tz_arv_visit_FKIndex2` (`care_tz_arv_tb_status_id`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `care_tz_arv_visit_2_id` | bigint(20) | NO | — | PK, AI |
| `care_tz_arv_registration_id` | bigint(20) | NO | — |  |
| `care_tz_arv_adher_code_id` | bigint(20) | YES | NULL |  |
| `care_tz_arv_functional_status_id` | int(10) unsigned | YES | NULL |  |
| `care_tz_arv_tb_status_id` | bigint(20) | YES | NULL |  |
| `care_tz_arv_status_id` | bigint(20) | YES | NULL |  |
| `encounter_nr` | bigint(20) | NO | — |  |
| `visit_date` | datetime | YES | NULL |  |
| `weight` | double | YES | NULL |  |
| `height` | double | YES | NULL |  |
| `clinical_stage` | tinyint(3) unsigned | YES | NULL |  |
| `pregnant` | tinyint(1) | YES | NULL |  |
| `date_of_delivery` | date | YES | NULL |  |
| `cotrim` | tinyint(1) | YES | '-1' |  |
| `diflucan` | tinyint(1) | YES | '-1' |  |
| `nutrition_support` | tinyint(1) unsigned | YES | NULL |  |
| `next_visit_date` | date | YES | NULL |  |
| `create_id` | varchar(35) | YES | NULL |  |
| `create_time` | bigint(20) | YES | NULL |  |
| `modify_id` | varchar(35) | YES | NULL |  |
| `modify_time` | timestamp | YES | CURRENT_TIMESTAMP |  |
| `history` | text | NO | — |  |

#### `care_tz_billing`

Tanzania module table: billing.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 5; primary key: `nr`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | bigint(20) | NO | — | PK, AI |
| `encounter_nr` | bigint(20) | NO | '0' |  |
| `first_date` | bigint(20) | NO | '0' |  |
| `create_id` | varchar(35) | NO | '' |  |
| `creation_date` | bigint(20) | NO | '0' |  |

#### `care_tz_billing_archive`

Tanzania module table: billing archive.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 6; primary key: `id`; indexes: `KEY `nr` (`nr`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `id` | bigint(20) | NO | — | PK, AI |
| `nr` | bigint(20) | NO | '0' |  |
| `encounter_nr` | bigint(20) | NO | '0' |  |
| `first_date` | bigint(20) | NO | '0' |  |
| `create_id` | varchar(35) | NO | '' |  |
| `creation_date` | bigint(20) | NO | '0' |  |

#### `care_tz_billing_archive_elem`

Tanzania module table: billing archive elem.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 20; primary key: `ID`; indexes: `KEY `nr` (`nr`)`; `KEY `prescriptions_nr` (`prescriptions_nr`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `ID` | bigint(20) | NO | — | PK, AI |
| `nr` | bigint(20) | NO | '0' |  |
| `date_change` | bigint(20) | NO | '0' |  |
| `is_labtest` | tinyint(4) | NO | '0' |  |
| `is_medicine` | tinyint(4) | NO | '0' |  |
| `is_radio_test` | tinyint(4) | NO | '0' |  |
| `is_comment` | tinyint(4) | NO | '0' |  |
| `is_paid` | tinyint(4) | NO | '0' |  |
| `amount` | bigint(20) | NO | '0' |  |
| `times_per_day` | smallint(10) | NO | — |  |
| `days` | smallint(10) | NO | — |  |
| `price` | varchar(255) | NO | '' |  |
| `balanced_insurance` | varchar(20) | YES | NULL |  |
| `insurance_id` | bigint(20) | YES | '0' |  |
| `description` | varchar(255) | NO | '' |  |
| `item_number` | bigint(20) | NO | '0' |  |
| `prescriptions_nr` | bigint(20) | NO | '0' |  |
| `User_Id` | varchar(100) | NO | — |  |
| `signed_by_follower` | tinyint(1) | NO | '0' |  |
| `is_transmit2ERP` | tinyint(4) | NO | '1' |  |

#### `care_tz_billing_archive_elem_advance`

Tanzania module table: billing archive elem advance.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 20; primary key: `ID`; indexes: `KEY `nr` (`nr`)`; `KEY `prescriptions_nr` (`prescriptions_nr`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `ID` | bigint(20) | NO | — | PK, AI |
| `nr` | bigint(20) | NO | '0' |  |
| `date_change` | bigint(20) | NO | '0' |  |
| `is_labtest` | tinyint(4) | NO | '0' |  |
| `is_medicine` | tinyint(4) | NO | '0' |  |
| `is_radio_test` | tinyint(4) | NO | '0' |  |
| `is_comment` | tinyint(4) | NO | '0' |  |
| `is_paid` | tinyint(4) | NO | '0' |  |
| `amount` | bigint(20) | NO | '0' |  |
| `times_per_day` | smallint(10) | NO | — |  |
| `days` | smallint(10) | NO | — |  |
| `price` | varchar(255) | NO | '' |  |
| `balanced_insurance` | varchar(20) | YES | NULL |  |
| `insurance_id` | bigint(20) | YES | '0' |  |
| `description` | varchar(255) | NO | '' |  |
| `item_number` | bigint(20) | NO | '0' |  |
| `prescriptions_nr` | bigint(20) | NO | '0' |  |
| `User_Id` | varchar(100) | NO | — |  |
| `signed_by_follower` | tinyint(1) | NO | '0' |  |
| `is_transmit2ERP` | tinyint(4) | NO | '1' |  |

#### `care_tz_billing_elem`

Tanzania module table: billing elem.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 20; primary key: `ID`; indexes: `KEY `nr` (`nr`)`; `KEY `prescriptions_nr` (`prescriptions_nr`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `ID` | bigint(20) | NO | — | PK, AI |
| `nr` | bigint(20) | NO | '0' |  |
| `date_change` | bigint(20) | NO | '0' |  |
| `is_labtest` | tinyint(4) | NO | '0' |  |
| `is_radio_test` | tinyint(4) | NO | '0' |  |
| `is_medicine` | tinyint(4) | NO | '0' |  |
| `is_comment` | tinyint(4) | NO | '0' |  |
| `is_paid` | tinyint(4) | NO | '0' |  |
| `amount` | bigint(20) | NO | '0' |  |
| `amount_doc` | bigint(20) | NO | '0' |  |
| `times_per_day` | smallint(10) | NO | — |  |
| `days` | smallint(10) | NO | — |  |
| `price` | varchar(255) | NO | '' |  |
| `balanced_insurance` | varchar(20) | YES | NULL |  |
| `insurance_id` | bigint(20) | YES | NULL |  |
| `description` | varchar(255) | NO | '' |  |
| `notes` | varchar(255) | NO | '' |  |
| `item_number` | bigint(20) | NO | '0' |  |
| `prescriptions_nr` | bigint(20) | NO | '0' |  |
| `User_Id` | varchar(100) | NO | — |  |

#### `care_tz_billing_elem_advance`

Tanzania module table: billing elem advance.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 20; primary key: `ID`; indexes: `KEY `nr` (`nr`)`; `KEY `prescriptions_nr` (`prescriptions_nr`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `ID` | bigint(20) | NO | — | PK, AI |
| `nr` | bigint(20) | NO | '0' |  |
| `date_change` | bigint(20) | NO | '0' |  |
| `is_labtest` | tinyint(4) | NO | '0' |  |
| `is_medicine` | tinyint(4) | NO | '0' |  |
| `is_radio_test` | tinyint(4) | NO | '0' |  |
| `is_comment` | tinyint(4) | NO | '0' |  |
| `is_paid` | tinyint(4) | NO | '0' |  |
| `amount` | bigint(20) | NO | '0' |  |
| `times_per_day` | smallint(10) | NO | — |  |
| `days` | smallint(10) | NO | — |  |
| `price` | varchar(255) | NO | '' |  |
| `balanced_insurance` | varchar(20) | YES | NULL |  |
| `insurance_id` | bigint(20) | YES | '0' |  |
| `description` | varchar(255) | NO | '' |  |
| `item_number` | bigint(20) | NO | '0' |  |
| `prescriptions_nr` | bigint(20) | NO | '0' |  |
| `User_Id` | varchar(100) | NO | — |  |
| `signed_by_follower` | tinyint(1) | NO | '0' |  |
| `is_transmit2ERP` | tinyint(4) | NO | '1' |  |

#### `care_tz_company`

Tanzania module table: company.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 14; primary key: `id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `id` | bigint(20) | NO | — | PK, AI |
| `name` | varchar(255) | NO | '' |  |
| `contact` | varchar(255) | NO | '' |  |
| `email` | varchar(60) | YES | '' |  |
| `phone_code` | bigint(15) | NO | '0' |  |
| `phone_nr` | varchar(35) | NO | '' |  |
| `po_box` | varchar(255) | NO | '' |  |
| `city` | varchar(255) | NO | '' |  |
| `start_date` | bigint(20) | NO | '0' |  |
| `end_date` | bigint(20) | NO | '0' |  |
| `invoice_flag` | tinyint(4) | NO | '0' |  |
| `credit_preselection_flag` | tinyint(4) | NO | '0' |  |
| `hide_company_flag` | tinyint(4) | NO | '0' |  |
| `prepaid_amount` | int(11) | NO | — |  |

#### `care_tz_dhis_element`

Tanzania module table: dhis element.

Source: TZ export only. Engine: InnoDB; charset: utf8; columns: 7; primary key: `codeid`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `codeid` | int(10) | NO | — | PK, AI |
| `icd_code` | char(10) | YES | NULL |  |
| `dataelement_id` | int(10) | YES | NULL |  |
| `icd_desease_name` | text | YES | — |  |
| `dhis_dataelement` | text | YES | — |  |
| `dhis_under5` | text | YES | — |  |
| `dhis_under5id` | int(10) | YES | NULL |  |

#### `care_tz_dhis_period`

Tanzania module table: dhis period.

Source: TZ export only. Engine: InnoDB; charset: utf8; columns: 4; primary key: `periodid`; indexes: `UNIQUE KEY `periodtypeid` (`periodtypeid`,`startdate`,`enddate`)`; `KEY `fk_period_periodtypeid` (`periodtypeid`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `periodid` | int(11) | NO | — | PK, AI |
| `periodtypeid` | int(11) | YES | NULL |  |
| `startdate` | date | NO | — |  |
| `enddate` | date | NO | — |  |

#### `care_tz_diagnosis`

Tanzania module table: diagnosis.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 10; primary key: `case_nr`; indexes: `KEY `parent_case_nr` (`parent_case_nr`,`PID`,`encounter_nr`,`timestamp`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `case_nr` | bigint(20) | NO | — | PK, AI |
| `parent_case_nr` | bigint(20) | NO | '-1' |  |
| `PID` | bigint(20) | NO | '0' |  |
| `encounter_nr` | bigint(20) | NO | '0' |  |
| `timestamp` | bigint(20) | NO | '0' |  |
| `ICD_10_code` | varchar(10) | NO | '' |  |
| `ICD_10_description` | varchar(50) | NO | '' |  |
| `type` | varchar(25) | NO | '' |  |
| `comment` | varchar(255) | YES | NULL |  |
| `doctor_name` | varchar(50) | YES | NULL |  |

#### `care_tz_district`

Tanzania module table: district.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 4; primary key: `district_id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `district_id` | int(11) | NO | — | PK, AI |
| `district_code` | int(10) | NO | — |  |
| `district_name` | varchar(100) | NO | — |  |
| `is_additional` | tinyint(4) | NO | — |  |

#### `care_tz_drugliststruc`

Tanzania module table: drugliststruc.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 16; primary key: `item_number`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `item_id` | bigint(20) | NO | '0' |  |
| `item_number` | varchar(5) | NO | '' | PK |
| `is_pediatric` | smallint(6) | NO | '0' |  |
| `is_adult` | smallint(6) | NO | '0' |  |
| `is_other` | smallint(6) | NO | '0' |  |
| `is_consumable` | smallint(6) | NO | '0' |  |
| `mems_item_code` | varchar(255) | NO | '' |  |
| `mems_item_description` | varchar(255) | NO | '' |  |
| `mems_pack_size` | varchar(255) | NO | '' |  |
| `mems_price_per_pack_size` | double | NO | '0' |  |
| `mems_sizes` | varchar(50) | NO | '' |  |
| `item_description` | varchar(100) | YES | NULL |  |
| `item_full_description` | varchar(255) | NO | '' |  |
| `dosage` | varchar(50) | NO | '' |  |
| `unit_price` | varchar(50) | YES | '0.00' |  |
| `purchasing_class` | varchar(50) | NO | '' |  |

#### `care_tz_drugsandservices`

Tanzania module table: drugsandservices.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 21; primary key: `item_id`; indexes: `KEY `IX_ITEM_NUMBER` (`item_number`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `item_id` | bigint(20) | NO | — | PK, AI |
| `item_number` | varchar(50) | NO | '' |  |
| `partcode` | varchar(50) | NO | — |  |
| `is_pediatric` | smallint(6) | NO | '0' |  |
| `is_adult` | smallint(6) | NO | '0' |  |
| `is_other` | smallint(6) | NO | '0' |  |
| `is_consumable` | smallint(6) | NO | '0' |  |
| `is_labtest` | tinyint(4) | NO | '0' |  |
| `is_radio_test` | tinyint(4) | NO | '0' |  |
| `item_description` | varchar(255) | NO | '' |  |
| `item_full_description` | varchar(255) | NO | '' |  |
| `unit_price` | varchar(50) | NO | '' |  |
| `unit_price_1` | varchar(50) | YES | NULL |  |
| `unit_price_2` | varchar(50) | YES | NULL |  |
| `unit_price_3` | varchar(50) | YES | NULL |  |
| `purchasing_class` | varchar(50) | NO | '' |  |
| `sub_class` | varchar(50) | NO | — |  |
| `not_in_use` | int(1) | NO | '0' |  |
| `unit_price_4` | varchar(50) | NO | '0' |  |
| `unit_price_5` | varchar(50) | NO | '0' |  |
| `unit_price_6` | varchar(50) | NO | '0' |  |

#### `care_tz_eye_anterior_segment`

Tanzania eye-clinic examination table: anterior segment.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 18; primary key: `id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `id` | int(11) | NO | — | PK, AI |
| `pid` | int(30) | YES | NULL |  |
| `right_eye_test1` | varchar(100) | YES | NULL |  |
| `right_eye_test2` | varchar(100) | YES | NULL |  |
| `right_eye_test3` | varchar(100) | YES | NULL |  |
| `right_eye_test4` | varchar(100) | YES | NULL |  |
| `right_eye_test5` | varchar(100) | YES | NULL |  |
| `right_eye_test6` | varchar(100) | YES | NULL |  |
| `right_eye_test7` | varchar(100) | YES | NULL |  |
| `left_eye_test1` | varchar(100) | YES | NULL |  |
| `left_eye_test2` | varchar(100) | YES | NULL |  |
| `left_eye_test3` | varchar(100) | YES | NULL |  |
| `left_eye_test4` | varchar(100) | YES | NULL |  |
| `left_eye_test5` | varchar(100) | YES | NULL |  |
| `left_eye_test6` | varchar(100) | YES | NULL |  |
| `left_eye_test7` | varchar(100) | YES | NULL |  |
| `Signature` | varchar(100) | YES | NULL |  |
| `Examination_date` | date | YES | NULL |  |

#### `care_tz_eye_conjunctiva`

Tanzania eye-clinic examination table: conjunctiva.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 20; primary key: `id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `id` | int(11) | NO | — | PK, AI |
| `pid` | int(30) | YES | NULL |  |
| `right_eye_test1` | varchar(100) | YES | NULL |  |
| `right_eye_test2` | varchar(100) | YES | NULL |  |
| `right_eye_test3` | varchar(100) | YES | NULL |  |
| `right_eye_test4` | varchar(100) | YES | NULL |  |
| `right_eye_test5` | varchar(100) | YES | NULL |  |
| `right_eye_test6` | varchar(100) | YES | NULL |  |
| `right_eye_test7` | varchar(100) | YES | NULL |  |
| `right_eye_test8` | varchar(100) | YES | NULL |  |
| `left_eye_test1` | varchar(100) | YES | NULL |  |
| `left_eye_test2` | varchar(100) | YES | NULL |  |
| `left_eye_test3` | varchar(100) | YES | NULL |  |
| `left_eye_test4` | varchar(100) | YES | NULL |  |
| `left_eye_test5` | varchar(100) | YES | NULL |  |
| `left_eye_test6` | varchar(100) | YES | NULL |  |
| `left_eye_test7` | varchar(100) | YES | NULL |  |
| `left_eye_test8` | varchar(100) | YES | NULL |  |
| `Signature` | varchar(100) | YES | NULL |  |
| `Examination_date` | date | YES | NULL |  |

#### `care_tz_eye_cornea`

Tanzania eye-clinic examination table: cornea.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 18; primary key: `id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `id` | int(11) | NO | — | PK, AI |
| `pid` | int(30) | YES | NULL |  |
| `right_eye_test1` | varchar(100) | YES | NULL |  |
| `right_eye_test2` | varchar(100) | YES | NULL |  |
| `right_eye_test3` | varchar(100) | YES | NULL |  |
| `right_eye_test4` | varchar(100) | YES | NULL |  |
| `right_eye_test5` | varchar(100) | YES | NULL |  |
| `right_eye_test6` | varchar(100) | YES | NULL |  |
| `right_eye_test7` | varchar(100) | YES | NULL |  |
| `left_eye_test1` | varchar(100) | YES | NULL |  |
| `left_eye_test2` | varchar(100) | YES | NULL |  |
| `left_eye_test3` | varchar(100) | YES | NULL |  |
| `left_eye_test4` | varchar(100) | YES | NULL |  |
| `left_eye_test5` | varchar(100) | YES | NULL |  |
| `left_eye_test6` | varchar(100) | YES | NULL |  |
| `left_eye_test7` | varchar(100) | YES | NULL |  |
| `Signature` | varchar(100) | YES | NULL |  |
| `Examination_date` | date | YES | NULL |  |

#### `care_tz_eye_eyelids`

Tanzania eye-clinic examination table: eyelids.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 22; primary key: `id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `id` | int(11) | NO | — | PK, AI |
| `pid` | int(30) | YES | NULL |  |
| `right_eye_test1` | varchar(100) | YES | NULL |  |
| `right_eye_test2` | varchar(100) | YES | NULL |  |
| `right_eye_test3` | varchar(100) | YES | NULL |  |
| `right_eye_test4` | varchar(100) | YES | NULL |  |
| `right_eye_test5` | varchar(100) | YES | NULL |  |
| `right_eye_test6` | varchar(100) | YES | NULL |  |
| `right_eye_test7` | varchar(100) | YES | NULL |  |
| `right_eye_test8` | varchar(100) | YES | NULL |  |
| `right_eye_test9` | varchar(100) | YES | NULL |  |
| `left_eye_test1` | varchar(100) | YES | NULL |  |
| `left_eye_test2` | varchar(100) | YES | NULL |  |
| `left_eye_test3` | varchar(100) | YES | NULL |  |
| `left_eye_test4` | varchar(100) | YES | NULL |  |
| `left_eye_test5` | varchar(100) | YES | NULL |  |
| `left_eye_test6` | varchar(100) | YES | NULL |  |
| `left_eye_test7` | varchar(100) | YES | NULL |  |
| `left_eye_test8` | varchar(100) | YES | NULL |  |
| `left_eye_test9` | varchar(100) | YES | NULL |  |
| `Signature` | varchar(100) | YES | NULL |  |
| `Examination_date` | date | YES | NULL |  |

#### `care_tz_eye_facial_ocular_orbitalsymmetry`

Tanzania eye-clinic examination table: facial ocular orbitalsymmetry.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 18; primary key: `id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `id` | int(11) | NO | — | PK, AI |
| `pid` | int(30) | YES | NULL |  |
| `right_eye_test1` | varchar(100) | YES | NULL |  |
| `right_eye_test2` | varchar(100) | YES | NULL |  |
| `right_eye_test3` | varchar(100) | YES | NULL |  |
| `right_eye_test4` | varchar(100) | YES | NULL |  |
| `right_eye_test5` | varchar(100) | YES | NULL |  |
| `right_eye_test6` | varchar(100) | YES | NULL |  |
| `right_eye_test7` | varchar(100) | YES | NULL |  |
| `left_eye_test1` | varchar(100) | YES | NULL |  |
| `left_eye_test2` | varchar(100) | YES | NULL |  |
| `left_eye_test3` | varchar(100) | YES | NULL |  |
| `left_eye_test4` | varchar(100) | YES | NULL |  |
| `left_eye_test5` | varchar(100) | YES | NULL |  |
| `left_eye_test6` | varchar(100) | YES | NULL |  |
| `left_eye_test7` | varchar(100) | YES | NULL |  |
| `Signature` | varchar(100) | YES | NULL |  |
| `Examination_date` | date | YES | NULL |  |

#### `care_tz_eye_intraocularpressure`

Tanzania eye-clinic examination table: intraocularpressure.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 7; primary key: `id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `id` | int(11) | NO | — | PK, AI |
| `pid` | int(30) | YES | NULL |  |
| `right_eye_test1` | varchar(100) | YES | NULL |  |
| `left_eye_test1` | varchar(100) | YES | NULL |  |
| `test3` | varchar(100) | YES | NULL |  |
| `Signature` | varchar(100) | YES | NULL |  |
| `Examination_date` | date | YES | NULL |  |

#### `care_tz_eye_lens`

Tanzania eye-clinic examination table: lens.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 22; primary key: `id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `id` | int(11) | NO | — | PK, AI |
| `pid` | int(30) | YES | NULL |  |
| `right_eye_test1` | varchar(100) | YES | NULL |  |
| `right_eye_test2` | varchar(100) | YES | NULL |  |
| `right_eye_test3` | varchar(100) | YES | NULL |  |
| `right_eye_test4` | varchar(100) | YES | NULL |  |
| `right_eye_test5` | varchar(100) | YES | NULL |  |
| `right_eye_test6` | varchar(100) | YES | NULL |  |
| `right_eye_test7` | varchar(100) | YES | NULL |  |
| `right_eye_test8` | varchar(100) | YES | NULL |  |
| `right_eye_test9` | varchar(100) | YES | NULL |  |
| `left_eye_test1` | varchar(100) | YES | NULL |  |
| `left_eye_test2` | varchar(100) | YES | NULL |  |
| `left_eye_test3` | varchar(100) | YES | NULL |  |
| `left_eye_test4` | varchar(100) | YES | NULL |  |
| `left_eye_test5` | varchar(100) | YES | NULL |  |
| `left_eye_test6` | varchar(100) | YES | NULL |  |
| `left_eye_test7` | varchar(100) | YES | NULL |  |
| `left_eye_test8` | varchar(100) | YES | NULL |  |
| `left_eye_test9` | varchar(100) | YES | NULL |  |
| `Signature` | varchar(100) | YES | NULL |  |
| `Examination_date` | date | YES | NULL |  |

#### `care_tz_eye_optic_disc`

Tanzania eye-clinic examination table: optic disc.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 16; primary key: `id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `id` | int(11) | NO | — | PK, AI |
| `pid` | int(30) | YES | NULL |  |
| `right_eye_test1` | varchar(100) | YES | NULL |  |
| `right_eye_test2` | varchar(100) | YES | NULL |  |
| `right_eye_test3` | varchar(100) | YES | NULL |  |
| `right_eye_test4` | varchar(100) | YES | NULL |  |
| `right_eye_test5` | varchar(100) | YES | NULL |  |
| `right_eye_test6` | varchar(100) | YES | NULL |  |
| `left_eye_test1` | varchar(100) | YES | NULL |  |
| `left_eye_test2` | varchar(100) | YES | NULL |  |
| `left_eye_test3` | varchar(100) | YES | NULL |  |
| `left_eye_test4` | varchar(100) | YES | NULL |  |
| `left_eye_test5` | varchar(100) | YES | NULL |  |
| `left_eye_test6` | varchar(100) | YES | NULL |  |
| `Signature` | varchar(100) | YES | NULL |  |
| `Examination_date` | date | YES | NULL |  |

#### `care_tz_eye_posterior_segment`

Tanzania eye-clinic examination table: posterior segment.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 22; primary key: `id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `id` | int(11) | NO | — | PK, AI |
| `pid` | int(30) | YES | NULL |  |
| `right_eye_test1` | varchar(100) | YES | NULL |  |
| `right_eye_test2` | varchar(100) | YES | NULL |  |
| `right_eye_test3` | varchar(100) | YES | NULL |  |
| `right_eye_test4` | varchar(100) | YES | NULL |  |
| `right_eye_test5` | varchar(100) | YES | NULL |  |
| `right_eye_test6` | varchar(100) | YES | NULL |  |
| `right_eye_test7` | varchar(100) | YES | NULL |  |
| `right_eye_test8` | varchar(100) | YES | NULL |  |
| `right_eye_test9` | varchar(100) | YES | NULL |  |
| `left_eye_test1` | varchar(100) | YES | NULL |  |
| `left_eye_test2` | varchar(100) | YES | NULL |  |
| `left_eye_test3` | varchar(100) | YES | NULL |  |
| `left_eye_test4` | varchar(100) | YES | NULL |  |
| `left_eye_test5` | varchar(100) | YES | NULL |  |
| `left_eye_test6` | varchar(100) | YES | NULL |  |
| `left_eye_test7` | varchar(100) | YES | NULL |  |
| `left_eye_test8` | varchar(100) | YES | NULL |  |
| `left_eye_test9` | varchar(100) | YES | NULL |  |
| `Signature` | varchar(100) | YES | NULL |  |
| `Examination_date` | date | YES | NULL |  |

#### `care_tz_eye_pupils`

Tanzania eye-clinic examination table: pupils.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 18; primary key: `id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `id` | int(11) | NO | — | PK, AI |
| `pid` | int(30) | YES | NULL |  |
| `right_eye_test1` | varchar(100) | YES | NULL |  |
| `right_eye_test2` | varchar(100) | YES | NULL |  |
| `right_eye_test3` | varchar(100) | YES | NULL |  |
| `right_eye_test4` | varchar(100) | YES | NULL |  |
| `right_eye_test5` | varchar(100) | YES | NULL |  |
| `right_eye_test6` | varchar(100) | YES | NULL |  |
| `right_eye_test7` | varchar(100) | YES | NULL |  |
| `left_eye_test1` | varchar(100) | YES | NULL |  |
| `left_eye_test2` | varchar(100) | YES | NULL |  |
| `left_eye_test3` | varchar(100) | YES | NULL |  |
| `left_eye_test4` | varchar(100) | YES | NULL |  |
| `left_eye_test5` | varchar(100) | YES | NULL |  |
| `left_eye_test6` | varchar(100) | YES | NULL |  |
| `left_eye_test7` | varchar(100) | YES | NULL |  |
| `Signature` | varchar(100) | YES | NULL |  |
| `Examination_date` | date | YES | NULL |  |

#### `care_tz_eye_squint_strabismus`

Tanzania eye-clinic examination table: squint strabismus.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 14; primary key: `id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `id` | int(11) | NO | — | PK, AI |
| `pid` | int(30) | YES | NULL |  |
| `right_eye_test1` | varchar(100) | YES | NULL |  |
| `right_eye_test2` | varchar(100) | YES | NULL |  |
| `right_eye_test3` | varchar(100) | YES | NULL |  |
| `right_eye_test4` | varchar(100) | YES | NULL |  |
| `right_eye_test5` | varchar(100) | YES | NULL |  |
| `left_eye_test1` | varchar(100) | YES | NULL |  |
| `left_eye_test2` | varchar(100) | YES | NULL |  |
| `left_eye_test3` | varchar(100) | YES | NULL |  |
| `left_eye_test4` | varchar(100) | YES | NULL |  |
| `left_eye_test5` | varchar(100) | YES | NULL |  |
| `Signature` | varchar(100) | YES | NULL |  |
| `Examination_date` | date | YES | NULL |  |

#### `care_tz_eye_trauma`

Tanzania eye-clinic examination table: trauma.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 28; primary key: `id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `id` | int(11) | NO | — | PK, AI |
| `pid` | int(30) | YES | NULL |  |
| `right_eye_test1` | varchar(100) | YES | NULL |  |
| `right_eye_test2` | varchar(100) | YES | NULL |  |
| `right_eye_test3` | varchar(100) | YES | NULL |  |
| `right_eye_test4` | varchar(100) | YES | NULL |  |
| `right_eye_test5` | varchar(100) | YES | NULL |  |
| `right_eye_test6` | varchar(100) | YES | NULL |  |
| `right_eye_test7` | varchar(100) | YES | NULL |  |
| `right_eye_test8` | varchar(100) | YES | NULL |  |
| `right_eye_test9` | varchar(100) | YES | NULL |  |
| `right_eye_test10` | varchar(100) | YES | NULL |  |
| `right_eye_test11` | varchar(100) | YES | NULL |  |
| `right_eye_test12` | varchar(100) | YES | NULL |  |
| `left_eye_test1` | varchar(100) | YES | NULL |  |
| `left_eye_test2` | varchar(100) | YES | NULL |  |
| `left_eye_test3` | varchar(100) | YES | NULL |  |
| `left_eye_test4` | varchar(100) | YES | NULL |  |
| `left_eye_test5` | varchar(100) | YES | NULL |  |
| `left_eye_test6` | varchar(100) | YES | NULL |  |
| `left_eye_test7` | varchar(100) | YES | NULL |  |
| `left_eye_test8` | varchar(100) | YES | NULL |  |
| `left_eye_test9` | varchar(100) | YES | NULL |  |
| `left_eye_test10` | varchar(100) | YES | NULL |  |
| `left_eye_test11` | varchar(100) | YES | NULL |  |
| `left_eye_test12` | varchar(100) | YES | NULL |  |
| `Signature` | varchar(100) | YES | NULL |  |
| `Examination_date` | date | YES | NULL |  |

#### `care_tz_eye_visualacuity`

Tanzania eye-clinic examination table: visualacuity.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 10; primary key: `id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `id` | int(11) | NO | — | PK, AI |
| `pid` | int(30) | YES | NULL |  |
| `right_eye_test1` | varchar(100) | YES | NULL |  |
| `right_eye_test2` | varchar(100) | YES | NULL |  |
| `right_eye_test3` | varchar(100) | YES | NULL |  |
| `left_eye_test1` | varchar(100) | YES | NULL |  |
| `left_eye_test2` | varchar(100) | YES | NULL |  |
| `left_eye_test3` | varchar(100) | YES | NULL |  |
| `Signature` | varchar(100) | YES | NULL |  |
| `Examination_date` | date | YES | NULL |  |

#### `care_tz_hospital_doctor_history`

Tanzania module table: hospital doctor history.

Source: TZ export only. Engine: InnoDB; charset: latin1; columns: 6; primary key: `date`, `doctor`, `dept`, `room`; indexes: `KEY `date` (`date`)`; `KEY `doctor` (`doctor`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `date` | date | NO | '0000-00-00' | PK |
| `doctor` | varchar(45) | NO | ' ' | PK |
| `dept` | int(11) unsigned | NO | '0' | PK |
| `room` | varchar(450) | NO | — | PK |
| `attend` | int(11) unsigned | NO | '0' |  |
| `patients` | text | NO | — |  |

#### `care_tz_hospital_rooms`

Tanzania module table: hospital rooms.

Source: TZ export only. Engine: InnoDB; charset: latin1; columns: 6; primary key: `name`, `dpt`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `name` | varchar(20) | NO | — | PK |
| `notes` | varchar(250) | NO | — |  |
| `active` | int(1) unsigned | NO | — |  |
| `dpt` | int(11) | NO | '0' | PK |
| `createdby` | varchar(45) | NO | — |  |
| `createdate` | date | NO | '0000-00-00' |  |

#### `care_tz_hospital_rooms_conf`

Tanzania module table: hospital rooms conf.

Source: TZ export only. Engine: InnoDB; charset: latin1; columns: 4; primary key: `name`, `dpt`, `date`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `name` | varchar(45) | NO | — | PK |
| `dpt` | varchar(45) | NO | — | PK |
| `users` | text | NO | — |  |
| `date` | date | NO | '0000-00-00' | PK |

#### `care_tz_icd10_quicklist`

Tanzania module table: icd10 quicklist.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 4; primary key: `ID`; indexes: `KEY `parent` (`parent`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `ID` | bigint(20) | NO | — | PK, AI |
| `parent` | bigint(20) | NO | '0' |  |
| `description` | varchar(50) | YES | NULL |  |
| `diagnosis_code` | varchar(50) | YES | NULL |  |

#### `care_tz_insurance`

Tanzania module table: insurance.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 14; primary key: `id`; indexes: `KEY `parent` (`parent`,`company_id`,`PID`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `id` | bigint(20) | NO | — | PK, AI |
| `parent` | bigint(20) | NO | '0' |  |
| `company_parent` | int(11) | NO | — |  |
| `company_id` | bigint(20) | NO | '0' |  |
| `PID` | bigint(20) | NO | '0' |  |
| `ceiling` | varchar(255) | NO | '' |  |
| `ceiling_startup_subtraction` | varchar(20) | NO | '' |  |
| `plan` | varchar(255) | NO | '' |  |
| `start_date` | bigint(20) | NO | '0' |  |
| `end_date` | bigint(20) | NO | '0' |  |
| `timestamp` | bigint(20) | NO | — |  |
| `cancel_flag` | tinyint(4) | NO | '0' |  |
| `paid_flag` | tinyint(4) | NO | '0' |  |
| `gets_company_credit` | tinyint(4) | NO | '0' |  |

#### `care_tz_insurance_types`

Tanzania module table: insurance types.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 6; primary key: `id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `id` | bigint(20) | NO | — | PK, AI |
| `ceiling` | varchar(20) | NO | '0' |  |
| `prepaid_amount` | int(11) | NO | — |  |
| `name` | varchar(30) | NO | '' |  |
| `comment` | varchar(255) | NO | '' |  |
| `is_disabled` | tinyint(4) | NO | '0' |  |

#### `care_tz_insurances_admin`

Tanzania module table: insurances admin.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 20; primary key: `insurance_ID`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `insurance_ID` | smallint(5) | NO | — | PK, AI |
| `insurer` | smallint(5) | NO | '-1' |  |
| `name` | varchar(30) | YES | NULL |  |
| `max_pay` | int(10) | YES | NULL |  |
| `deleted` | tinyint(1) | NO | '0' |  |
| `creation` | text | NO | — |  |
| `id_insurer_hist` | text | YES | — |  |
| `name_hist` | text | YES | — |  |
| `max_pay_hist` | text | YES | — |  |
| `deleted_hist` | text | YES | — |  |
| `contact_person` | varchar(60) | YES | NULL |  |
| `contact_person_hist` | text | NO | — |  |
| `po_box` | varchar(50) | YES | NULL |  |
| `po_box_hist` | text | NO | — |  |
| `city` | varchar(60) | YES | NULL |  |
| `city_hist` | text | NO | — |  |
| `phone` | varchar(35) | YES | NULL |  |
| `phone_hist` | text | NO | — |  |
| `email` | varchar(60) | YES | NULL |  |
| `email_hist` | text | NO | — |  |

#### `care_tz_laboratory`

Tanzania module table: laboratory.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 4; primary key: `id`; indexes: `KEY `encounter_nr` (`encounter_nr`)`; `KEY `care_tz_laboratory_tests_id` (`care_tz_laboratory_tests_id`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `id` | bigint(20) | NO | — | PK, AI |
| `encounter_nr` | bigint(20) | NO | '0' |  |
| `care_tz_laboratory_tests_id` | bigint(20) | NO | '0' |  |
| `timestamp` | bigint(20) | NO | '0' |  |

#### `care_tz_laboratory_param`

Tanzania module table: laboratory param.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 57; primary key: `nr`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | bigint(20) unsigned | NO | — | PK, AI |
| `item_id` | bigint(20) | NO | — |  |
| `group_id` | varchar(35) | NO | '' |  |
| `name` | varchar(35) | NO | '' |  |
| `shortname` | varchar(10) | NO | — |  |
| `sort_nr` | tinyint(4) | NO | '0' |  |
| `id` | varchar(100) | NO | — |  |
| `msr_unit` | varchar(15) | NO | '' |  |
| `median` | varchar(20) | YES | NULL |  |
| `hi_bound` | varchar(20) | YES | NULL |  |
| `lo_bound` | varchar(20) | YES | NULL |  |
| `hi_critical` | varchar(20) | YES | NULL |  |
| `lo_critical` | varchar(20) | YES | NULL |  |
| `hi_toxic` | varchar(20) | YES | NULL |  |
| `lo_toxic` | varchar(20) | YES | NULL |  |
| `median_f` | varchar(20) | YES | NULL |  |
| `hi_bound_f` | varchar(20) | YES | NULL |  |
| `lo_bound_f` | varchar(20) | YES | NULL |  |
| `hi_critical_f` | varchar(20) | YES | NULL |  |
| `lo_critical_f` | varchar(20) | YES | NULL |  |
| `hi_toxic_f` | varchar(20) | YES | NULL |  |
| `lo_toxic_f` | varchar(20) | YES | NULL |  |
| `median_n` | varchar(20) | YES | NULL |  |
| `hi_bound_n` | varchar(20) | YES | NULL |  |
| `lo_bound_n` | varchar(20) | YES | NULL |  |
| `hi_critical_n` | varchar(20) | YES | NULL |  |
| `lo_critical_n` | varchar(20) | YES | NULL |  |
| `hi_toxic_n` | varchar(20) | YES | NULL |  |
| `lo_toxic_n` | varchar(20) | YES | NULL |  |
| `median_y` | varchar(20) | YES | NULL |  |
| `hi_bound_y` | varchar(20) | YES | NULL |  |
| `lo_bound_y` | varchar(20) | YES | NULL |  |
| `hi_critical_y` | varchar(20) | YES | NULL |  |
| `lo_critical_y` | varchar(20) | YES | NULL |  |
| `hi_toxic_y` | varchar(20) | YES | NULL |  |
| `lo_toxic_y` | varchar(20) | YES | NULL |  |
| `median_c` | varchar(20) | YES | NULL |  |
| `hi_bound_c` | varchar(20) | YES | NULL |  |
| `lo_bound_c` | varchar(20) | YES | NULL |  |
| `hi_critical_c` | varchar(20) | YES | NULL |  |
| `lo_critical_c` | varchar(20) | YES | NULL |  |
| `hi_toxic_c` | varchar(20) | YES | NULL |  |
| `lo_toxic_c` | varchar(20) | YES | NULL |  |
| `method` | varchar(255) | YES | NULL |  |
| `field_type` | varchar(20) | NO | 'input_box' |  |
| `add_type` | varchar(255) | NO | '' |  |
| `add_label` | varchar(255) | NO | '' |  |
| `status` | varchar(25) | NO | '' |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | '' |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | '' |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |
| `price` | varchar(10) | NO | — |  |
| `price_3` | varchar(10) | YES | NULL |  |
| `price_2` | varchar(10) | YES | NULL |  |
| `price_1` | varchar(10) | YES | NULL |  |

#### `care_tz_laboratory_param_type`

Tanzania module table: laboratory param type.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 3; primary key: `id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `id` | int(11) | NO | — | PK, AI |
| `param_id` | varchar(50) | NO | — |  |
| `input_value` | varchar(35) | NO | — |  |

#### `care_tz_laboratory_tests`

Tanzania module table: laboratory tests.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 8; primary key: `id`; indexes: `KEY `parent` (`parent`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `id` | bigint(20) | NO | — | PK, AI |
| `parent` | bigint(20) | NO | '0' |  |
| `name` | varchar(255) | NO | '' |  |
| `is_common` | tinyint(4) | NO | '0' |  |
| `is_comment_required` | tinyint(4) | NO | '0' |  |
| `comment` | varchar(255) | NO | '' |  |
| `price` | double | NO | '0' |  |
| `is_enabled` | tinyint(4) | NO | '1' |  |

#### `care_tz_mtuha_cat`

Tanzania module table: mtuha cat.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 2; primary key: `cat_ID`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `cat_ID` | int(50) | NO | — | PK, AI |
| `description` | varchar(100) | YES | NULL |  |

#### `care_tz_mtuha_cat_key`

Tanzania module table: mtuha cat key.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 2; primary key: **none declared**.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `cat_ID` | int(50) | NO | — |  |
| `icd10_key` | varchar(50) | NO | — |  |

#### `care_tz_person_insurance`

Tanzania module table: person insurance.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 3; primary key: `person_insurance_id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `person_insurance_id` | bigint(20) unsigned | NO | — | PK, AI |
| `insurance` | smallint(5) | NO | — |  |
| `person` | int(11) unsigned | NO | — |  |

#### `care_tz_region`

Tanzania module table: region.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 4; primary key: `region_id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `region_id` | int(11) | NO | — | PK, AI |
| `region_code` | int(10) | NO | — |  |
| `region_name` | varchar(100) | NO | — |  |
| `is_additional` | tinyint(4) | NO | — |  |

#### `care_tz_regions`

Tanzania module table: regions.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 2; primary key: **none declared**.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `CODE` | varchar(6) | YES | NULL |  |
| `NAME` | varchar(30) | YES | NULL |  |

#### `care_tz_religion`

Tanzania module table: religion.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 4; primary key: `nr`; indexes: `KEY `CODE` (`code`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | bigint(20) | NO | — | PK, AI |
| `code` | varchar(6) | YES | NULL |  |
| `name` | varchar(30) | YES | NULL |  |
| `is_additional` | tinyint(4) | NO | '0' |  |

#### `care_tz_stock_item_amount`

Tanzania module table: stock item amount.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 4; primary key: `ID`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `ID` | bigint(20) | NO | — | PK, AI |
| `Drugsandservices_id` | bigint(20) | NO | '0' |  |
| `Amount` | bigint(20) | NO | '0' |  |
| `Stock_place_id` | bigint(20) | NO | '0' |  |

#### `care_tz_stock_item_properties`

Tanzania module table: stock item properties.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 9; primary key: `ID`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `ID` | bigint(20) | NO | — | PK, AI |
| `Drugsandservices_id` | bigint(20) | NO | '0' |  |
| `Stock_place_id` | bigint(20) | NO | '0' |  |
| `UnitOfIssue` | varchar(25) | NO | — |  |
| `Alternatives` | varchar(255) | NO | — |  |
| `Maximumlevel` | bigint(20) | NO | '0' |  |
| `Reorderlevel` | bigint(20) | NO | '0' |  |
| `Minimumlevel` | bigint(20) | NO | '0' |  |
| `Orderquantity` | bigint(20) | NO | '0' |  |

#### `care_tz_stock_place`

Tanzania module table: stock place.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 2; primary key: `ID`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `ID` | bigint(20) | NO | — | PK |
| `Stockname` | varchar(255) | NO | — |  |

#### `care_tz_supplier_deatail`

Tanzania module table: supplier deatail.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 16; primary key: `Suplier_id`; indexes: `KEY `Company_Name` (`Company_Name`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `Suplier_id` | int(11) | NO | — | PK, AI |
| `Company_Name` | varchar(50) | NO | — |  |
| `Contact_Person` | varchar(50) | NO | — |  |
| `Address1` | varchar(150) | NO | — |  |
| `Address2` | varchar(150) | YES | NULL |  |
| `Phone1` | varchar(50) | NO | — |  |
| `Phone2` | varchar(50) | YES | NULL |  |
| `Cell1` | varchar(50) | NO | — |  |
| `Cell2` | varchar(50) | YES | NULL |  |
| `Email` | varchar(75) | NO | — |  |
| `Fax` | varchar(75) | YES | NULL |  |
| `Banker` | varchar(50) | YES | NULL |  |
| `Bank_Details` | varchar(100) | YES | NULL |  |
| `Account_no` | varchar(50) | YES | NULL |  |
| `Credit_Limit` | varchar(50) | YES | NULL |  |
| `Credit_Period` | varchar(50) | YES | NULL |  |

#### `care_tz_tracker`

Tanzania module table: tracker.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 13; primary key: `tracker_ID`; indexes: `KEY `time` (`time`,`session_user`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `tracker_ID` | bigint(20) | NO | — | PK, AI |
| `time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `module` | varchar(255) | NO | — |  |
| `module_id` | bigint(20) | NO | — |  |
| `refering_module` | varchar(255) | NO | — |  |
| `refering_module_id` | bigint(20) | NO | — |  |
| `action` | varchar(255) | NO | — |  |
| `old_value` | varchar(255) | NO | — |  |
| `new_value` | varchar(255) | NO | — |  |
| `value_type` | varchar(255) | NO | — |  |
| `parameters` | varchar(255) | NO | — |  |
| `comment_user` | varchar(255) | NO | — |  |
| `session_user` | varchar(255) | NO | — |  |

#### `care_tz_tribes`

Tanzania module table: tribes.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 4; primary key: `tribe_id`; indexes: `KEY `tribe_id` (`tribe_id`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `tribe_id` | bigint(20) | NO | — | PK, AI |
| `tribe_code` | varchar(10) | NO | '' |  |
| `tribe_name` | varchar(20) | NO | '' |  |
| `is_additional` | tinyint(4) | NO | '0' |  |

#### `care_tz_ward`

Tanzania module table: ward.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 4; primary key: `ward_id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `ward_id` | int(11) | NO | — | PK, AI |
| `ward_code` | int(10) | NO | — |  |
| `ward_name` | varchar(100) | NO | — |  |
| `is_additional` | int(10) | NO | — |  |

#### `mems_drug_list`

Care2X table: drug list.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 10; primary key: `ID`; indexes: `KEY `Item_No` (`Item_No`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `ID` | int(11) | NO | — | PK, AI |
| `Ped_list` | varchar(255) | YES | NULL |  |
| `Adult_list` | varchar(255) | YES | NULL |  |
| `Other` | varchar(255) | YES | NULL |  |
| `Consumables` | varchar(255) | YES | NULL |  |
| `Item_No` | double | YES | NULL |  |
| `Item_Description` | varchar(255) | YES | NULL |  |
| `Pack_Size` | double | YES | NULL |  |
| `Price_Per_Pack_Size` | double | YES | NULL |  |
| `selling_price` | double | YES | NULL |  |

#### `mems_special_other`

Care2X table: special other.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 10; primary key: `ID`; indexes: `KEY `Item_No` (`Item_No`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `ID` | int(11) | NO | — | PK, AI |
| `Ped_list` | varchar(255) | YES | NULL |  |
| `Adult_list` | varchar(255) | YES | NULL |  |
| `Other` | varchar(255) | YES | NULL |  |
| `Consumables` | varchar(255) | YES | NULL |  |
| `Item_No` | double | YES | NULL |  |
| `Item_Description` | varchar(255) | YES | NULL |  |
| `Pack_Size` | varchar(255) | YES | NULL |  |
| `Price_Per_Pack_Size` | double | YES | NULL |  |
| `selling_price` | double | YES | NULL |  |

#### `mems_supplies`

Care2X table: supplies.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 10; primary key: `ID`; indexes: `KEY `Item_No` (`Item_No`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `ID` | int(11) | NO | — | PK, AI |
| `Ped_list` | varchar(255) | YES | NULL |  |
| `Adult_list` | varchar(255) | YES | NULL |  |
| `Other` | varchar(255) | YES | NULL |  |
| `Consumables` | varchar(255) | YES | NULL |  |
| `Item_No` | double | YES | NULL |  |
| `Item_Description` | varchar(255) | YES | NULL |  |
| `Pack_Size` | double | YES | NULL |  |
| `Price_Per_Pack_Size` | double | YES | NULL |  |
| `selling_price` | double | YES | NULL |  |

#### `mems_supplies_labor`

Care2X table: supplies labor.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 10; primary key: `ID`; indexes: `KEY `Item_No` (`Item_No`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `ID` | int(11) | NO | — | PK, AI |
| `Ped_list` | varchar(255) | YES | NULL |  |
| `Adult_list` | varchar(255) | YES | NULL |  |
| `Other` | varchar(255) | YES | NULL |  |
| `Consumables` | varchar(255) | YES | NULL |  |
| `Item_No` | double | YES | NULL |  |
| `Item_Description` | varchar(255) | YES | NULL |  |
| `Pack_Size` | double | YES | NULL |  |
| `Price_Per_Pack_Size` | double | YES | NULL |  |
| `selling_price` | varchar(255) | YES | NULL |  |

#### `stockitemproperties`

Care2X table: itemproperties.

Source: TZ export only. Engine: InnoDB; charset: latin1; columns: 3; primary key: `stockid`, `stkcatpropid`; indexes: `KEY `stockid` (`stockid`)`; `KEY `value` (`value`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `stockid` | varchar(20) | NO | — | PK |
| `stkcatpropid` | int(11) | NO | — | PK |
| `value` | varchar(50) | NO | — |  |


### B. Person & registration

#### `care_personell_jobs`

Care2X table: personell jobs.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 2; primary key: `number`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `number` | int(11) | NO | — | PK, AI |
| `name` | varchar(30) | YES | NULL |  |


### B. Encounter & admission

#### `care_appointment`

Care2X table: appointment.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 26; primary key: `nr`; indexes: `KEY `pid` (`pid`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | bigint(20) unsigned | NO | — | PK, AI |
| `pid` | int(11) | NO | '0' |  |
| `date` | date | NO | '0000-00-00' |  |
| `time` | time | NO | '00:00:00' |  |
| `to_dept_id` | varchar(25) | NO | '' |  |
| `to_dept_nr` | smallint(5) unsigned | NO | '0' |  |
| `to_personell_nr` | int(11) | NO | '0' |  |
| `to_personell_name` | varchar(60) | YES | NULL |  |
| `purpose` | text | NO | — |  |
| `urgency` | tinyint(2) unsigned | NO | '0' |  |
| `remind` | tinyint(1) unsigned | NO | '0' |  |
| `remind_email` | tinyint(1) unsigned | NO | '0' |  |
| `remind_mail` | tinyint(1) unsigned | NO | '0' |  |
| `remind_phone` | tinyint(1) unsigned | NO | '0' |  |
| `appt_status` | varchar(35) | NO | 'pending' |  |
| `cancel_by` | varchar(255) | NO | '' |  |
| `cancel_date` | date | YES | NULL |  |
| `cancel_reason` | varchar(255) | YES | NULL |  |
| `encounter_class_nr` | int(1) | NO | '0' |  |
| `encounter_nr` | int(11) | NO | '0' |  |
| `status` | varchar(25) | NO | '' |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | '' |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | '' |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |


### B. Pharmacy, products & stock

#### `care_med_report`

Care2X table: med report.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 13; primary key: `report_nr`; indexes: `KEY `report_nr` (`report_nr`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `report_nr` | int(11) | NO | — | PK, AI |
| `dept` | varchar(15) | NO | '' |  |
| `report` | text | NO | — |  |
| `reporter` | varchar(25) | NO | '' |  |
| `id_nr` | varchar(15) | NO | '' |  |
| `report_date` | date | NO | '0000-00-00' |  |
| `report_time` | time | NO | '00:00:00' |  |
| `status` | varchar(20) | NO | '' |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | '' |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | '' |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |


### B. Laboratory & diagnostics

#### `care_test_findings_chemlab_copy`

Care2X table: test findings chemlab copy.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 16; primary key: `batch_nr`, `encounter_nr`, `job_id`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `batch_nr` | int(11) | NO | — | PK, AI |
| `encounter_nr` | int(11) | NO | '0' | PK |
| `job_id` | varchar(25) | NO | '' | PK |
| `test_date` | date | NO | '0000-00-00' |  |
| `test_time` | time | NO | '00:00:00' |  |
| `group_id` | varchar(30) | NO | '' |  |
| `serial_value` | text | NO | — |  |
| `add_value` | text | NO | — |  |
| `validator` | varchar(15) | NO | '' |  |
| `validate_dt` | datetime | NO | '0000-00-00 00:00:00' |  |
| `status` | varchar(20) | NO | '' |  |
| `history` | text | NO | — |  |
| `modify_id` | varchar(35) | NO | '' |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | '' |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_test_findings_laboratory`

Care2X table: test findings laboratory.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 11; primary key: `findings_nr`, `task_nr`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `findings_nr` | int(11) | NO | — | PK, AI |
| `parent` | int(11) | YES | NULL |  |
| `task_nr` | int(11) | NO | '-1' | PK |
| `timestamp` | bigint(20) | NO | — |  |
| `finding` | text | NO | — |  |
| `status` | varchar(20) | NO | '' |  |
| `modify_id` | varchar(35) | NO | '' |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `history` | text | NO | — |  |
| `create_id` | varchar(35) | NO | '' |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_test_group`

Care2X table: test group.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 9; primary key: `nr`, `group_id`; indexes: `UNIQUE KEY `group_id` (`group_id`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `nr` | smallint(5) unsigned | NO | — | PK, AI |
| `group_id` | varchar(35) | NO | '' | PK |
| `name` | varchar(35) | NO | '' |  |
| `sort_nr` | tinyint(4) | NO | '0' |  |
| `status` | varchar(25) | NO | '' |  |
| `modify_id` | varchar(35) | NO | '' |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | '' |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_test_request_laboratory`

Care2X table: test request laboratory.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 17; primary key: `batch_nr`; indexes: `KEY `encounter_nr` (`encounter_nr`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `batch_nr` | int(11) | NO | — | PK, AI |
| `encounter_nr` | int(10) unsigned | NO | '0' |  |
| `room_nr` | int(11) unsigned | NO | '0' |  |
| `dept_nr` | smallint(5) unsigned | NO | '0' |  |
| `doctor_sign` | varchar(255) | NO | '' |  |
| `highrisk` | smallint(1) | NO | '0' |  |
| `notes` | varchar(255) | NO | '' |  |
| `send_date` | datetime | NO | '0000-00-00 00:00:00' |  |
| `sample_time` | time | NO | '00:00:00' |  |
| `sample_weekday` | smallint(1) | NO | '0' |  |
| `status` | varchar(15) | NO | '' |  |
| `history` | varchar(255) | NO | '' |  |
| `is_disabled` | varchar(255) | YES | NULL |  |
| `modify_id` | varchar(35) | NO | '' |  |
| `modify_time` | timestamp | NO | CURRENT_TIMESTAMP |  |
| `create_id` | varchar(35) | NO | '' |  |
| `create_time` | timestamp | NO | '0000-00-00 00:00:00' |  |

#### `care_test_request_laboratory_tasks`

Care2X table: test request laboratory tasks.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 8; primary key: `task_nr`; indexes: `KEY `batch_nr` (`batch_nr`)`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `task_nr` | int(11) | NO | — | PK, AI |
| `batch_nr` | int(11) | NO | — |  |
| `test_nr` | int(11) | NO | — |  |
| `bill_number` | bigint(20) | NO | '0' |  |
| `bill_status` | varchar(10) | NO | '' |  |
| `send_date` | datetime | NO | '0000-00-00 00:00:00' |  |
| `status` | varchar(15) | NO | '' |  |
| `is_disabled` | tinyint(4) | YES | '0' |  |


### B. System, menu, access & configuration

#### `sessions`

Care2X table: ons.

Source: TZ export only. Engine: MyISAM; charset: latin1; columns: 4; primary key: `SESSKEY`.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `SESSKEY` | char(32) | NO | — | PK |
| `EXPIRY` | int(11) unsigned | NO | — |  |
| `EXPIREREF` | varchar(64) | YES | NULL |  |
| `DATA` | text | NO | — |  |


### B. Other / unclassified

#### `care_dhis_view`

Care2X table: dhis view.

Source: TZ export only. Engine: MyISAM; charset: not specified; columns: 11; primary key: **none declared**.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `element` | text | YES | — |  |
| `elementid` | int(10) | YES | — |  |
| `id` | int(10) | YES | — |  |
| `dhis_und5` | text | YES | — |  |
| `dhis_und5id` | int(10) | YES | — |  |
| `age` | int(6) | YES | — |  |
| `endate` | datetime | YES | — |  |
| `periodid` | int(11) | YES | — |  |
| `dstart` | date | YES | — |  |
| `edate` | date | YES | — |  |
| `Cases` | bigint(21) | YES | — |  |

#### `care_dhis_view_above5`

Care2X table: dhis view above5.

Source: TZ export only. Engine: MyISAM; charset: not specified; columns: 9; primary key: **none declared**.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `element` | text | YES | — |  |
| `elementid` | int(10) | YES | — |  |
| `id` | int(10) | YES | — |  |
| `age` | int(6) | YES | — |  |
| `endate` | datetime | YES | — |  |
| `periodid` | int(11) | YES | — |  |
| `dstart` | date | YES | — |  |
| `edate` | date | YES | — |  |
| `cases` | decimal(41,0) | YES | — |  |

#### `care_dhis_view_under5`

Care2X table: dhis view under5.

Source: TZ export only. Engine: MyISAM; charset: not specified; columns: 9; primary key: **none declared**.

| Column | Type | Null | Default | Key |
|---|---|---|---|---|
| `element` | text | YES | — |  |
| `elementid` | int(10) | YES | — |  |
| `id` | int(10) | YES | — |  |
| `age` | int(6) | YES | — |  |
| `endate` | datetime | YES | — |  |
| `periodid` | int(11) | YES | — |  |
| `dstart` | date | YES | — |  |
| `edate` | date | YES | — |  |
| `cases` | decimal(41,0) | YES | — |  |


## Appendix C — Tables referenced in code but absent from both dumps

These `care_*` names appear in PHP code but are defined in neither the main installer nor the TZ export. Some are dynamically constructed prefixes or legacy references; the TZ stock supplier tables are live requirements of the integrated Stock TZ module and must be created by hand or by a future installer add-on.

| Name | PHP files referencing | Example |
|---|---|---|
| `care_tz_drugsandservices` | 8 | `include/care_api_classes/class_tz_pharmacy.php` |
| `care_pharma_products_main_sub` | 7 | `include/care_api_classes/class_product.php` |
| `care_admission_patient` | 7 | `modules/fotolab/fotolab-maindata.php` |
| `care_med_products_main_sub` | 6 | `include/care_api_classes/class_product.php` |
| `care_pharma_orderlist_sub` | 4 | `include/care_api_classes/class_product.php` |
| `care_tz_billing_elem` | 3 | `include/care_api_classes/class_tz_insurance.php` |
| `care_tz_insurance` | 3 | `include/care_api_classes/class_report.php` |
| `care_supplier` | 3 | `include/care_api_classes/class_supplier.php` |
| `care_tz_diagnosis` | 3 | `include/care_api_classes/class_multi.php` |
| `care_nursing_station_patients_diagnostics_report` | 3 | `modules/laboratory/includes/inc_diagnostics_report_fx.php` |
| `care_med_orderlist_sub` | 3 | `modules/products/products-archive-orderlist-showcontent.php` |
| `care_tz_billing` | 2 | `include/inc_billing_pending_lister_fx.php` |
| `care_tz_billing_archive_elem` | 2 | `include/care_api_classes/class_tz_insurance.php` |
| `care_tz_billing_archive` | 2 | `include/care_api_classes/class_tz_insurance.php` |
| `care_tz_company` | 2 | `include/care_api_classes/class_tz_insurance.php` |
| `care_tz_drugsandservices_description` | 2 | `include/care_api_classes/class_tz_pharmacy.php` |
| `care_tz_stock_suppliers` | 2 | `include/care_api_classes/class_tz_stock.php` |
| `care_tz_stock_supplier_lists` | 2 | `include/care_api_classes/class_tz_stock.php` |
| `care_enc_prescnotes` | 1 | `include/care_api_classes/class_charts.php` |
| `care_drg_ops_intern` | 1 | `include/care_api_classes/class_drg.php` |
| `care_ops301_sq` | 1 | `include/care_api_classes/class_drg.php` |
| `care_ops302_en` | 1 | `include/care_api_classes/class_drg.php` |
| `care_ops302_de` | 1 | `include/care_api_classes/class_drg.php` |
| `care_icd10_sq` | 1 | `include/care_api_classes/class_drg.php` |
| `care_ops301_en` | 1 | `include/care_api_classes/class_drg.php` |
| `care_encounter_img_diagnostic` | 1 | `include/care_api_classes/class_image.php` |
| `care_test_group` | 1 | `include/care_api_classes/class_lab.php` |
| `care_test_findings_chemlab_sub` | 1 | `include/care_api_classes/class_lab.php` |
| `care_encounter_pregnancy` | 1 | `include/care_api_classes/class_obstetrics.php` |
| `care_encounter_neonatal` | 1 | `include/care_api_classes/class_obstetrics.php` |
| `care_med_pharma_main` | 1 | `include/care_api_classes/class_product.php` |
| `care_tz_insurance_types` | 1 | `include/care_api_classes/class_tz_insurance.php` |
| `care_encounter_yellow_paper` | 1 | `include/care_api_classes/class_yellow_paper.php` |
| `care_tz_district` | 1 | `include/care_api_classes/class_multi.php` |
| `care_tz_ward` | 1 | `include/care_api_classes/class_multi.php` |
| `care_tz_region` | 1 | `include/care_api_classes/class_multi.php` |
| `care_tz_hospital_rooms_conf` | 1 | `include/care_api_classes/class_multi.php` |
| `care_tz_hospital_doctor_history` | 1 | `include/care_api_classes/class_multi.php` |
| `care_tz_hospital_rooms` | 1 | `include/care_api_classes/class_multi.php` |
| `care_tz_stock_place` | 1 | `include/care_api_classes/class_tz_stock.php` |
| `care_tz_stock_place_types` | 1 | `include/care_api_classes/class_tz_stock.php` |
| `care_tz_stock_item_amount` | 1 | `include/care_api_classes/class_tz_stock.php` |
| `care_tz_stock_transfer` | 1 | `include/care_api_classes/class_tz_stock.php` |
| `care_tz_stock_item_properties` | 1 | `include/care_api_classes/class_tz_stock.php` |
| `care_tz_icd10_quicklist` | 1 | `include/care_api_classes/class_tz_diagnostics.php` |
| `care_nursing_station_patients_event_signaller` | 1 | `include/core/inc_visual_signalling_fx.php` |
| `care_patient_encounter` | 1 | `main/imgcreator/barcode-etik.php` |
| `care_med_report` | 1 | `modules/med_depot/medlager-report.php` |
| `care_admission_patient_item` | 1 | `modules/medocs/medocs_data_delete.php` |
| `care_nursing_station_patients_curve` | 1 | `modules/nursing/nursing-getdailyinfo.php` |
| `care_nursing_station_patients` | 1 | `modules/nursing/nursing-station-bettbelegen.php` |
| `care_nursing_station_patients_report` | 1 | `modules/nursing/nursing-station-patientdaten-rootinfo.php` |
| `care_med_products_main_movements` | 1 | `modules/products/products-bestellbot-print.php` |
| `care_pharma_products_main_movements` | 1 | `modules/products/products-bestellbot-print.php` |
| `care_supply_movements` | 1 | `modules/supplier/supply-bestellbot-print.php` |
| `care_tz_insurances_admin` | 1 | `modules/pharmacy_tz/pharmacy_tz_show_prescr.php` |

## Appendix D — Cross-source discrepancies

| # | Discrepancy | Detail |
|---|---|---|
| 1 | Table count | Main installer 147; TZ export 227 (incl. 3 DHIS views); overlap 123; TZ-only 104; main-only 24 |
| 2 | Main-only tables | `care_accesslog`, `care_encounter_appointment`, 4× `care_encounter_custom_*`, `care_encounter_prescription_sub`, 7 non-English ICD-10 + 3 OPS catalogues, `care_staff(_assignment)`, `care_target_test`, lab `_sub` tables, `care_user_roles`, `care_yellow_paper` — revival/newer additions absent from the TZ production schema |
| 3 | TZ code vs dumps | Stock TZ supplier tables (`care_tz_stock_suppliers`, `care_tz_stock_supplier_lists`, `care_tz_stock_place_types`, `care_tz_stock_transfer`, `care_tz_drugsandservices_description`) are queried by integrated code but defined in neither dump |
| 4 | Duplicate concepts | Original vs TZ billing/insurance/laboratory/diagnosis; `care_staff` vs `care_personell`; `care_tz_region` vs `care_tz_regions`; `care_sessions` vs TZ `sessions` |
| 5 | Unreferenced installer tables | 34 main tables never named in code (dynamic ICD/OPS names account for most; remainder legacy) |
| 6 | Engine/charset drift | MyISAM menus/personnel/catalogues; latin1 islands; single utf8mb4 table; `care_accesslog` engine unspecified |

*End of document.*
