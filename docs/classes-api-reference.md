# Care2X — Classes & API Reference

Generated 2026-12-15 by parsing the Care2X codebase (HEAD `059ed4e6`, 2026-12-14). Method: programmatic PHP parse (comments/strings blanked, brace-matched class bodies) cross-checked against grep — **488 class declarations** found both ways (excluding `language/`, `vendor/`, `cache/`): **114 Care2X-authored** (include/, modules/, gui/, installer/, js/) detailed below, and **374 bundled third-party** classes under `classes/` (mostly Smarty) indexed in the appendix. Signatures are as-written in source; legacy classes use PHP 4/5 style (`var $x`, no visibility = public, no type hints). Purpose lines marked from docblocks where present, otherwise summarized from code/tables — verify before clinical use.

## 1. Architecture overview

Care2X is a page-script PHP application (no framework, no autoloader for its own classes): each page under
`modules/<area>/` includes `include/core/inc_environment_global.php`, which establishes the global ADOdb `$db`
connector, session, language tables (`$LD*` globals) and `$root_path`; the page then `include_once`s the
`include/care_api_classes/class_*.php` files it needs and instantiates them directly.

The domain layer is a shallow inheritance tree rooted at **`Core`**: generic SQL helpers
(`Transact()`, insert/update-from-array, result/record-count accessors) operating on a per-class `$coretable`
and field lists, using the global `$db`. Domain classes (`Person`, `Ward`, `Lab`, …) extend `Core` — or an
intermediate (`Encounter extends Notes extends Core`, `Lab extends Encounter`, `DRG extends Encounter`,
`Quicklist extends DRG`, `Charts extends NursingNotes`) — and add table-specific CRUD plus getters.
There is no ORM, no namespacing, no dependency injection: state lives in public `var` properties and globals
(`$db`, `$sid`, `$lang`, `$LD*`). Return conventions are loose: booleans, ADOdb record objects, associative
arrays, or `false`/empty on failure — check each method.

Presentation is Smarty via **`smarty_care`** (`gui/smarty_template/`), instantiated per module
(`new smarty_care('nursing')`), with templates under `gui/smarty_template/templates/<module>/`.
Tanzania modules sit beside originals (pharmacy_tz, stock_tz, prescription_tz, billing/reporting TZ classes)
with separate menu items; originals are untouched. The PHP 8.3 revival added a small modern layer in
`include/core/` (`Database`, `AdodbPdoShim`, `BrowserDetector`, `AccessLog`, `MysqlCompatState`).

## 2. How to use (evident patterns)

```php
// Page bootstrap (typical module page)
require_once($root_path.'include/core/inc_environment_global.php'); // sets $db, session, language
include_once($root_path.'include/care_api_classes/class_person.php');
include_once($root_path.'include/care_api_classes/class_encounter.php');

$person = new Person;                 // or new Person($pid)
$enc_obj = new Encounter($enc_nr);    // encounter number; new Encounter; also common
$smarty = new smarty_care('nursing'); // module template set
$smarty->assign('sTitle', $title);
$smarty->display('nursing.tpl');
```
Rules of thumb: instantiate only after `$db` exists (docblocks say so explicitly); include the class file
yourself (no autoload); expect public properties to be read/written directly; IDs are `pid` (person),
encounter number (`$pn`/`enc_nr`), ward/department numbers. Duplicate class names exist (see §7) — never
include both files defining the same name in one request.

## 3. Class index (Care2X-authored)

| Class | File | Extends | Methods | Properties |
|---|---|---|---:|---:|
| AcceptText | `installer/actions/AcceptText.php` | BaseAction | 4 | 1 |
| Access | `include/care_api_classes/class_access.php` | Core | 24 | 11 |
| AccessLog | `include/core/access_log.php` | — | 3 | 12 |
| ActionSet | `installer/includes/ActionSet.php` | BaseSet | 1 | 0 |
| Address | `include/care_api_classes/class_address.php` | Core | 12 | 2 |
| AdminPasswordConfirmed | `installer/tests/AdminPasswordConfirmed.php` | BaseTest | 3 | 2 |
| AdodbPdoResultShim | `include/core/AdodbPdoShim.php` | — | 13 | 0 |
| AdodbPdoShim | `include/core/AdodbPdoShim.php` | — | 9 | 2 |
| Appointment | `include/care_api_classes/class_appointment.php` | Core | 9 | 6 |
| BaseAction | `installer/actions/BaseAction.php` | — | 10 | 6 |
| BaseError | `installer/includes/ErrorStack.php` | — | 2 | 3 |
| BaseSet | `installer/includes/BaseSet.php` | — | 10 | 4 |
| BaseTest | `installer/tests/BaseTest.php` | — | 5 | 3 |
| BrowserDetector | `include/core/BrowserDetector.php` | — | 5 | 0 |
| Charts | `include/care_api_classes/class_charts.php` | NursingNotes | 26 | 8 |
| Comm | `include/care_api_classes/class_comm.php` | Core | 5 | 2 |
| Core | `include/care_api_classes/class_core.php` | — | 33 | 17 |
| CreateAdmin | `installer/actions/CreateAdmin.php` | SQLAction | 2 | 2 |
| CSVOptions | `installer/actions/CSVOptions.php` | SQLOptions | 3 | 0 |
| Database | `include/core/Database.php` | — | 6 | 0 |
| DBVersionOver | `installer/tests/DBVersionOver.php` | BaseTest | 3 | 5 |
| DBVersionUnder | `installer/tests/DBVersionUnder.php` | BaseTest | 3 | 5 |
| Department | `include/care_api_classes/class_department.php` | Core | 39 | 10 |
| DHTML_Calendar | `js/jscalendar/calendar.php` | — | 12 | 9 |
| Diagnostics | `include/care_api_classes/class_diagnostics.php` | Core | 8 | 17 |
| Diagnostics | `include/care_api_classes/class_tz_diagnostics.php` | Encounter | 26 | 27 |
| DoctorsNotes | `include/care_api_classes/class_notes_doctors.php` | Notes | 9 | 0 |
| DRG | `include/care_api_classes/class_drg.php` | Encounter | 43 | 26 |
| eComBill | `include/care_api_classes/class_ecombill.php` | Core | 23 | 6 |
| Encounter | `include/care_api_classes/class_encounter.php` | Notes | 129 | 29 |
| ErrorStack | `installer/includes/ErrorStack.php` | — | 5 | 0 |
| Field | `installer/includes/Field.php` | — | 3 | 6 |
| FieldSet | `installer/includes/FieldSet.php` | BaseSet | 1 | 0 |
| GlobalConfig | `include/care_api_classes/class_globalconfig.php` | Core | 5 | 6 |
| GuiInputPerson | `include/care_api_classes/class_gui_input_person.php` | — | 6 | 11 |
| GuiPersonShow | `include/care_api_classes/class_gui_person_show.php` | — | 9 | 15 |
| GuiSearchPerson | `include/care_api_classes/class_gui_search_person.php` | — | 9 | 25 |
| Image | `include/care_api_classes/class_image.php` | Core | 18 | 8 |
| Immunization | `include/care_api_classes/class_immunization.php` | Core | 17 | 9 |
| Installer | `installer/Installer.php` | — | 4 | 0 |
| InstallerConfig | `installer/includes/InstallerConfig.php` | — | 6 | 4 |
| InstallerEngine | `installer/includes/InstallerEngine.php` | — | 7 | 5 |
| InstallerSmarty | `installer/includes/InstallerSmarty.php` | Smarty | 1 | 0 |
| Insurance | `include/care_api_classes/class_insurance.php` | Core | 20 | 9 |
| Insurance_tz | `include/care_api_classes/class_tz_insurance.php` | Core | 68 | 6 |
| IXR_Base64 | `modules/hxp/class/xmlrpc/ixr_library.inc.php` | — | 2 | 1 |
| IXR_Client | `modules/hxp/class/xmlrpc/ixr_library.inc.php` | — | 6 | 8 |
| IXR_ClientMulticall | `modules/hxp/class/xmlrpc/ixr_library.inc.php` | IXR_Client | 3 | 1 |
| IXR_Date | `modules/hxp/class/xmlrpc/ixr_library.inc.php` | — | 6 | 6 |
| IXR_Error | `modules/hxp/class/xmlrpc/ixr_library.inc.php` | — | 2 | 2 |
| IXR_IntrospectionServer | `modules/hxp/class/xmlrpc/ixr_library.inc.php` | IXR_Server | 5 | 2 |
| IXR_Message | `modules/hxp/class/xmlrpc/ixr_library.inc.php` | — | 5 | 14 |
| IXR_Request | `modules/hxp/class/xmlrpc/ixr_library.inc.php` | — | 3 | 3 |
| IXR_Server | `modules/hxp/class/xmlrpc/ixr_library.inc.php` | — | 11 | 4 |
| IXR_Value | `modules/hxp/class/xmlrpc/ixr_library.inc.php` | — | 4 | 2 |
| Lab | `include/care_api_classes/class_lab.php` | Encounter | 26 | 11 |
| Language | `include/care_api_classes/class_language.php` | — | 1 | 1 |
| Measurement | `include/care_api_classes/class_measurement.php` | Core | 7 | 9 |
| Medocs | `include/care_api_classes/class_medocs.php` | Notes | 5 | 2 |
| MenuVisibility | `include/care_api_classes/MenuVisibility.php` | — | 3 | 2 |
| multi | `include/care_api_classes/class_multi.php` | Core | 31 | 26 |
| MysqlCompatState | `include/core/mysql_compat.php` | — | 0 | 0 |
| News | `include/care_api_classes/class_news.php` | Core | 15 | 5 |
| Notes | `include/care_api_classes/class_notes.php` | Core | 10 | 7 |
| NursingNotes | `include/care_api_classes/class_notes_nursing.php` | Notes | 12 | 0 |
| Obstetrics | `include/care_api_classes/class_obstetrics.php` | Core | 25 | 15 |
| OPRoom | `include/care_api_classes/class_oproom.php` | Core | 11 | 8 |
| Paginator | `include/care_api_classes/class_paginator.php` | — | 16 | 9 |
| PasswordField | `installer/includes/PasswordField.php` | Field | 1 | 0 |
| PatientPrescription | `modules/prescription_tz/model/class_prescription_module.php` | person | 12 | 11 |
| PatientPrescriptionWebERP | `modules/prescription_tz/model/class_prescription_module.php` | PatientPrescription | 1 | 0 |
| Person | `include/care_api_classes/class_person.php` | Core | 64 | 17 |
| Personell | `include/care_api_classes/class_personell.php` | Core | 43 | 15 |
| PersonInsurance | `include/care_api_classes/class_insurance.php` | Insurance | 7 | 2 |
| PHPDBExtension | `installer/tests/PHPDBExtension.php` | BaseTest | 3 | 1 |
| PHPExtension | `installer/tests/PHPExtension.php` | BaseTest | 2 | 0 |
| PHPMagicQuotes | `installer/tests/PHPMagicQuotes.php` | BaseTest | 2 | 1 |
| PHPMemory | `installer/tests/PHPMemory.php` | BaseTest | 3 | 0 |
| PHPRegisterGlobals | `installer/tests/PHPRegisterGlobals.php` | BaseTest | 2 | 1 |
| PHPVersionOver | `installer/tests/PHPVersionOver.php` | BaseTest | 2 | 0 |
| PHPVersionUnder | `installer/tests/PHPVersionUnder.php` | BaseTest | 2 | 0 |
| Prescription | `include/care_api_classes/class_prescription.php` | Core | 8 | 10 |
| Product | `include/care_api_classes/class_product.php` | Core | 21 | 16 |
| Product | `include/care_api_classes/class_tz_pharmacy.php` | Core | 29 | 9 |
| Quicklist | `include/care_api_classes/class_drg_quicklist.php` | DRG | 5 | 3 |
| Registry | `include/care_api_classes/class_registry.php` | — | 2 | 4 |
| RenameFile | `installer/actions/RenameFile.php` | BaseAction | 3 | 2 |
| ReplaceString | `installer/actions/ReplaceString.php` | BaseAction | 4 | 3 |
| ReplaceString_Replacement | `installer/actions/ReplaceString.php` | — | 3 | 4 |
| report | `include/care_api_classes/class_report.php` | core | 14 | 2 |
| SelectField | `installer/includes/SelectField.php` | Field | 1 | 2 |
| selianreport | `include/care_api_classes/class_tz_reporting.php` | report | 88 | 0 |
| SeparatorField | `installer/includes/SeparatorField.php` | Field | 1 | 0 |
| smarty_care | `gui/smarty_template/smarty_care.class.php` | Smarty | 4 | 13 |
| SQLAction | `installer/actions/SQLAction.php` | BaseAction | 3 | 5 |
| SQLFile | `installer/actions/SQLFile.php` | SQLAction | 6 | 2 |
| SQLOptions | `installer/actions/SQLOptions.php` | SQLFile | 5 | 2 |
| SQLSchema | `installer/actions/SQLSchema.php` | SQLFile | 3 | 1 |
| Stock_tz | `include/care_api_classes/class_tz_stock.php` | Product | 15 | 13 |
| StringParser | `include/care_api_classes/StringParser.php` | — | 4 | 1 |
| StringPermissionParser | `include/care_api_classes/StringPermissionParser.php` | StringParser | 1 | 0 |
| Supplier | `include/care_api_classes/class_supplier.php` | Core | 8 | 4 |
| Target | `include/care_api_classes/class_target.php` | Core | 9 | 6 |
| Template | `include/care_api_classes/class_template.php` | — | 10 | 9 |
| TestSet | `installer/includes/TestSet.php` | BaseSet | 1 | 0 |
| TextField | `installer/includes/TextField.php` | Field | 1 | 0 |
| TimeOut | `include/care_api_classes/class_timeout.php` | GlobalConfig | 3 | 3 |
| UserConfig | `include/care_api_classes/class_userconfig.php` | — | 9 | 8 |
| Version | `installer/includes/Version.php` | — | 10 | 6 |
| VersionCheck | `installer/includes/VersionCheck.php` | — | 3 | 0 |
| VersionSet | `installer/includes/VersionSet.php` | BaseSet | 12 | 1 |
| Ward | `include/care_api_classes/class_ward.php` | Encounter | 37 | 9 |
| WritableLocation | `installer/tests/WritableLocation.php` | BaseTest | 2 | 0 |
| YellowPaper | `include/care_api_classes/class_yellow_paper.php` | Core | 9 | 6 |

## 4. Inheritance tree (Care2X-authored)

- AccessLog
- AdodbPdoResultShim
- AdodbPdoShim
- BaseAction
  - AcceptText
  - RenameFile
  - ReplaceString
  - SQLAction
    - CreateAdmin
    - SQLFile
      - SQLOptions
        - CSVOptions
      - SQLSchema
- BaseError
- BaseSet
  - ActionSet
  - FieldSet
  - TestSet
  - VersionSet
- BaseTest
  - AdminPasswordConfirmed
  - DBVersionOver
  - DBVersionUnder
  - PHPDBExtension
  - PHPExtension
  - PHPMagicQuotes
  - PHPMemory
  - PHPRegisterGlobals
  - PHPVersionOver
  - PHPVersionUnder
  - WritableLocation
- BrowserDetector
- Core
  - Access
  - Address
  - Appointment
  - Comm
  - Department
  - Diagnostics
  - eComBill
  - GlobalConfig
    - TimeOut
  - Image
  - Immunization
  - Insurance
    - PersonInsurance
  - Insurance_tz
  - Measurement
  - multi
  - News
  - Notes
    - DoctorsNotes
    - Encounter
      - Diagnostics
      - DRG
        - Quicklist
      - Lab
      - Ward
    - Medocs
    - NursingNotes
      - Charts
  - Obstetrics
  - OPRoom
  - Person
    - PatientPrescription
      - PatientPrescriptionWebERP
  - Personell
  - Prescription
  - Product
    - Stock_tz
  - Product
    - Stock_tz
  - report
    - selianreport
  - Supplier
  - Target
  - YellowPaper
- Database
- DHTML_Calendar
- ErrorStack
- Field
  - PasswordField
  - SelectField
  - SeparatorField
  - TextField
- GuiInputPerson
- GuiPersonShow
- GuiSearchPerson
- Installer
- InstallerConfig
- InstallerEngine
- InstallerSmarty (extends Smarty)
- IXR_Base64
- IXR_Client
  - IXR_ClientMulticall
- IXR_Date
- IXR_Error
- IXR_Message
- IXR_Request
- IXR_Server
  - IXR_IntrospectionServer
- IXR_Value
- Language
- MenuVisibility
- MysqlCompatState
- Paginator
- Registry
- ReplaceString_Replacement
- smarty_care (extends Smarty)
- StringParser
  - StringPermissionParser
- Template
- UserConfig
- Version
- VersionCheck

## 5. Detailed API by subsystem

### 5.1 Core / system

#### Access

`class Access extends Core` — `include/care_api_classes/class_access.php:15`

User access/permissions, login-related checks.

> Docblock: Class for access authentication routines. Extends the class "Core". Note this class should be instantiated only after a "$db" adodb  connector object has been established by an adodb instance

Tables referenced: `care_user_roles`, `care_users`

Properties: `$tb_user = 'care_users'`, `$tb_role = 'care_user_roles'`, `$user = array()`, `$role = array()`, `$allowedareas = array()`, `$dept_nr`, `$usr_status = FALSE`, `$permit_type_all = TRUE`, `$pw_status = FALSE`, `$lock_status = FALSE`, `$login_id`

| Method | Signature |
|---|---|
| `__construct` | `__construct($login='',$pw='')` |
| `roleAccess` | `roleAccess($id)` |
| `loadAccess` | `loadAccess($login='',$pw='')` |
| `loadRole` | `loadRole($id)` |
| `hasValidPassword` | `hasValidPassword()` |
| `isKnown` | `isKnown()` |
| `isLocked` | `isLocked()` |
| `isNotLocked` | `isNotLocked()` |
| `Name` | `Name()` |
| `LoginName` | `LoginName()` |
| `PermissionAreas` | `PermissionAreas()` |
| `PermittedDepartment` | `PermittedDepartment()` |
| `isPermitted` | `isPermitted($area='')` |
| `setAllowedAreas` | `setAllowedAreas($areas='')` |
| `isPermittedInGroup` | `isPermittedInGroup($user_area='')` |
| `UserExists` | `UserExists($login_id)` |
| `roleExists` | `roleExists($id)` |
| `roleExistsByName` | `roleExistsByName($roleName)` |
| `_changelock` | `_changelock($newlockflag=0)` |
| `Lock` | `Lock()` |
| `UnLock` | `UnLock()` |
| `Delete` | `Delete($login_id)` |
| `roleDelete` | `roleDelete($id)` |
| `loadAllRoles` | `loadAllRoles()` |

#### Core

`class Core` — `include/care_api_classes/class_core.php:16`

Base class for nearly all domain classes: generic SQL transact/insert/update helpers, result handling, last-query/record-count accessors. Requires global ADOdb `$db` established first.

> Docblock: Core methods. Will be extended by other classes. Note this class should be instantiated only after a "$db" adodb  connector object has been established by an adodb instance

Tables referenced: `care_person`

Instantiates/calls: `Database`

Properties: `$coretable`, `$sql = ''`, `$ref_array = array()`, `$data_array = array()`, `$buffer_array = array()`, `$result`, `$where`, `$rec_count`, `$buffer`, `$res = array()`, `$do_intern`, `$ok`, `$is_preloaded = FALSE`, `$error_msg = ''`, `$dead_stat = "'deleted','hidden','inactive','void'"`, `$normal_stat = "'','normal'"`, `$last_insert = ''`

| Method | Signature |
|---|---|
| `setTable` | `setTable($table)` |
| `setRefArray` | `setRefArray(&$array)` |
| `setDataArray` | `setDataArray(&$array)` |
| `_RecordExists` | `_RecordExists($cond='')` |
| `setSQL` | `setSQL(&$sql)` |
| `Transact` | `Transact($sql='')` |
| `_prepSaveArray` | `_prepSaveArray()` |
| `insertDataFromInternalArray` | `insertDataFromInternalArray()` |
| `getAllItemsObject` | `getAllItemsObject(&$items)` |
| `getAllDataObject` | `getAllDataObject()` |
| `getAllItemsArray` | `getAllItemsArray(&$items)` |
| `getAllDataArray` | `getAllDataArray()` |
| `insertDataFromArray` | `insertDataFromArray(&$array)` |
| `updateDataFromArray` | `updateDataFromArray(&$array,$item_nr='',$isnum=TRUE)` |
| `updateDataFromInternalArray` | `updateDataFromInternalArray($item_nr='',$isnum=TRUE)` |
| `getLastQuery` | `getLastQuery()` |
| `getResult` | `getResult()` |
| `getErrorMsg` | `getErrorMsg()` |
| `setWhereCondition` | `setWhereCondition($cond)` |
| `isPreLoaded` | `isPreLoaded()` |
| `LastRecordCount` | `LastRecordCount()` |
| `saveDBCache` | `saveDBCache($id,$data,$bin=FALSE)` |
| `getDBCache` | `getDBCache($id,&$data,$bin=FALSE)` |
| `deleteDBCache` | `deleteDBCache($id)` |
| `deleteOldValues` | `deleteOldValues($batch_nr, $encounter_nr)` |
| `coreFieldNames` | `coreFieldNames()` |
| `FilesListArray` | `FilesListArray($path='',$filter='',$sort='ASC')` |
| `postgre_Insert_ID` | `postgre_Insert_ID($table,$pk,$oid=0)` |
| `LastInsertPK` | `LastInsertPK($pk='',$oid=0)` |
| `ConcatFieldString` | `ConcatFieldString($fieldname,$str='')` |
| `ConcatHistory` | `ConcatHistory($str='')` |
| `ConcatNotes` | `ConcatNotes($str='')` |
| `ReplaceFieldString` | `ReplaceFieldString($fieldname,$str1='',$str2='')` |

#### GlobalConfig

`class GlobalConfig extends Core` — `include/care_api_classes/class_globalconfig.php:17`

Global configuration values (care_config) get/set.

> Docblock: Global configuration methods. Note this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance

Tables referenced: `care_config_global`

Properties: `$tb = 'care_config_global'`, `$result`, `$row`, `$config`, `$condition`, `$ok`

| Method | Signature |
|---|---|
| `__construct` | `__construct(&$handler)` |
| `getConfig` | `getConfig($type='')` |
| `saveConfigItem` | `saveConfigItem($type='',$value='')` |
| `saveConfigArray` | `saveConfigArray(&$data_array,$filter='',$numeric=FALSE,$def_value='',$addslash=FALSE)` |
| `getConfigValue` | `getConfigValue($type='')` |

#### Language

`class Language` — `include/care_api_classes/class_language.php:13`

Language tables/selector: available languages, loading language files.

> Docblock: Language methods. Note this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance

Properties: `$lang_path = 'language/'`

| Method | Signature |
|---|---|
| `createSelectForm` | `createSelectForm($curr_lang)` |

#### MenuVisibility

`class MenuVisibility` — `include/care_api_classes/MenuVisibility.php:10`

Menu show/hide rules (TZ modules switchable in admin).

Instantiates/calls: `StringPermissionParser`

Properties: `$matches = array("Admission"=>"admission", "Medocs"=>"medocs", "Doctors"=>"doctors", "Nursi`, `$strParser`

| Method | Signature |
|---|---|
| `__construct` | `__construct($stringPermissions)` |
| `isAllowed` | `isAllowed($stringMenu)` |
| `isLogged` | `isLogged($user)` |

#### multi

`class multi extends Core` — `include/care_api_classes/class_multi.php:18`

Legacy multi-purpose helper class (lowercase name).

> Docblock: Class for Multiple small functionalities of the system You should initialize "$db" in each db query

Tables referenced: `care_encounter_measurement`, `care_encounter_notes`, `care_encounter_prescription`, `care_test_request_chemlabor`, `care_tz_hospital_doctor_history`

Properties: `$str`, `$sql`, `$enc = ''`, `$notin = '-- UNKNOWN --'`, `$docname = ''`, `$docroom = ''`, `$docpatient = ''`, `$docdept = ''`, `$tb_users = ' `care_users` '`, `$tb_region = ' `care_tz_region` '`, `$tb_ward = ' `care_tz_ward` '`, `$tb_district = ' `care_tz_district` '`, `$tb_room = '`care_tz_hospital_rooms`'`, `$tb_diagnosis = '`care_tz_diagnosis`'`, `$tb_conf = '`care_tz_hospital_rooms_conf`'`, `$tb_chemlabor = 'care_test_request_chemlabor'`, `$tb_measurement = 'care_encounter_measurement'`, `$tb_prescription = 'care_encounter_prescription'`, `$tb_docHistory = '`care_tz_hospital_doctor_history`'`, `$tb_encounter = '`care_encounter`'`, `$tb_notes = 'care_encounter_notes'`, `$tb_doctor_history = 'care_tz_hospital_doctor_history'`, `$Dates = ''`, `$dept = ''`, `$room_display = 'name'`, `$userlist = array()`

| Method | Signature |
|---|---|
| `_saveNumbers` | `_saveNumbers($s)` |
| `__read_hospno` | `__read_hospno()` |
| `__genNumbers` | `__genNumbers()` |
| `_save_Password_Expiring` | `_save_Password_Expiring($s)` |
| `__read_Password_Expiring` | `__read_Password_Expiring()` |
| `SaveRoom` | `SaveRoom($v)` |
| `listRooms` | `listRooms($v)` |
| `GetAllUsers` | `GetAllUsers($jk,$v)` |
| `StripUsers` | `StripUsers($str)` |
| `GetPatientRoom` | `GetPatientRoom($id)` |
| `ListAsignedUsers` | `ListAsignedUsers($n,$d)` |
| `GetRoomsAssigned` | `GetRoomsAssigned($dpt)` |
| `user_RoomLookup` | `user_RoomLookup($users,$dpt)` |
| `unlink_user_assign` | `unlink_user_assign()` |
| `SwapPatientRoom` | `SwapPatientRoom($enc,$rm)` |
| `PrintPatientHistory` | `PrintPatientHistory()` |
| `GetPreviousVisit` | `GetPreviousVisit($n,$id)` |
| `room_GetVisits` | `room_GetVisits($rm)` |
| `create_visits` | `create_visits($kn,$rm)` |
| `get_5_visits` | `get_5_visits($nr)` |
| `doctors_attend_patients` | `doctors_attend_patients($str)` |
| `GetRowsFromRooming` | `GetRowsFromRooming($var,$ca,$cb,$action,$dept)` |
| `doctorSTAT` | `doctorSTAT($docn,$id)` |
| `load_Encounter_info` | `load_Encounter_info($wn)` |
| `Affect` | `Affect($i,$k)` |
| `has_notes` | `has_notes($enc)` |
| `CheckDiagnosis` | `CheckDiagnosis($enc)` |
| `dateDiff` | `dateDiff($dateTimeBegin, $dateTimeEnd)` |
| `GetRegionName` | `GetRegionName($id)` |
| `GetDistrictName` | `GetDistrictName($id)` |
| `GetWardName` | `GetWardName($id)` |

#### Paginator

`class Paginator` — `include/care_api_classes/class_paginator.php:15`

Pagination helper for list pages (search results).

> Docblock: Pagination methods. Handles the pagination of search results or lists with large number of returned rows. Note this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance

Properties: `$max_nr = 20`, `$csx = 0`, `$tcount = 0`, `$blkcount = 0`, `$page = ''`, `$skey = ''`, `$sort_item = ''`, `$sort_dir`, `$rootpath`

| Method | Signature |
|---|---|
| `__construct` | `__construct($x=0,$fwdfile,$sk,$rootpath,$oitem='',$odir='ASC')` |
| `setTotalBlockCount` | `setTotalBlockCount($c=0)` |
| `setTotalDataCount` | `setTotalDataCount($c=0)` |
| `makePrevLink` | `makePrevLink($txt='',$append='')` |
| `makeNextLink` | `makeNextLink($txt='',$append='')` |
| `prevIndex` | `prevIndex()` |
| `nextIndex` | `nextIndex()` |
| `MaxCount` | `MaxCount()` |
| `setMaxCount` | `setMaxCount($max)` |
| `BlockStartIndex` | `BlockStartIndex()` |
| `BlockStartNr` | `BlockStartNr()` |
| `BlockEndNr` | `BlockEndNr()` |
| `SortLink` | `SortLink($txt,$item,$dir,$flag=FALSE,$append='')` |
| `makeSortLink` | `makeSortLink($txt,$item,$oitem,$odir,$append)` |
| `setSortItem` | `setSortItem($item)` |
| `setSortDirection` | `setSortDirection($dir)` |

#### Registry

`class Registry` — `include/care_api_classes/class_registry.php:13`

Registry lookups (e.g. person/encounter registries).

> Docblock: Registry methods. Note this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance

Tables referenced: `care_registry`

Properties: `$tb = 'care_registry'`, `$result`, `$row`, `$id`

| Method | Signature |
|---|---|
| `setID` | `setID($id='')` |
| `get` | `get($type='')` |

#### StringParser

`class StringParser` — `include/care_api_classes/StringParser.php:9`

Parses permission/format strings.

Properties: `$pstring`

| Method | Signature |
|---|---|
| `__construct` | `__construct()` |
| `setString` | `setString($perm)` |
| `getString` | `getString()` |
| `isPresent` | `isPresent($perm)` |

#### StringPermissionParser

`class StringPermissionParser extends StringParser` — `include/care_api_classes/StringPermissionParser.php:7`

Permission-string parsing (extends StringParser).

Instantiates/calls: `StringParser`

| Method | Signature |
|---|---|
| `isPresent` | `isPresent($perm)` |

#### TimeOut

`class TimeOut extends GlobalConfig` — `include/care_api_classes/class_timeout.php:15`

Session timeout handling.

> Docblock: Class for session time out routines. Extends the class "GlobalConfig". Note this class should be instantiated only after a "$db" adodb  connector object has been established by an adodb instance

Properties: `$tostart`, `$tcheck`, `$totime`

| Method | Signature |
|---|---|
| `__construct` | `__construct(&$tostart,$tcheck=TRUE,$totime=10)` |
| `Reset` | `Reset($ts=0)` |
| `isTimedOut` | `isTimedOut($tnow=0)` |

#### UserConfig

`class UserConfig` — `include/care_api_classes/class_userconfig.php:13`

Per-user configuration.

> Docblock: User configuration methods. Note this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance

Tables referenced: `care_config_user`

Properties: `$tb = 'care_config_user'`, `$result`, `$row`, `$buffer`, `$bool = FALSE`, `$is_preloaded = FALSE`, `$sql`, `$ok`

| Method | Signature |
|---|---|
| `Transact` | `Transact($sql='')` |
| `_getDefault` | `_getDefault()` |
| `getDefault` | `getDefault()` |
| `getConfig` | `getConfig($user_id='default')` |
| `exists` | `exists($user_id='')` |
| `saveConfig` | `saveConfig($user_id,&$data)` |
| `replaceItem` | `replaceItem($user_id='default',$type='',$value='')` |
| `isPreLoaded` | `isPreLoaded()` |
| `getConfigData` | `getConfigData()` |

### 5.2 Core infrastructure (revival)

#### AccessLog

`class AccessLog` — `include/core/access_log.php:13`

Access-log writing (revival fix).

Instantiates/calls: `ADODB_Pager`

Properties: `$conn`, `$TB = "care_accesslog"`, `$ID = "ID"`, `$DT = "DATETIME"`, `$IP = "IP"`, `$LG = "LOGNOTE"`, `$UI = "USERID"`, `$UN = "USERNAME"`, `$PA = "PASSWORD"`, `$TF = "THISFILE"`, `$FF = "FILEFORWARD"`, `$LS = "LOGIN_SUCCESS"`

| Method | Signature |
|---|---|
| `__construct` | `__construct()` |
| `RenderLogsTable` | `RenderLogsTable($sql)` |
| `writeline` | `writeline($datetime = '', $ip = '', $lognote = '', $userid = '', $username = '', $password = '', $thisfile = '', $fileforward = '', $loginsuccess = '0')` |

#### AdodbPdoResultShim

`class AdodbPdoResultShim` — `include/core/AdodbPdoShim.php:68`

Result-set shim companion to AdodbPdoShim.

| Method | Signature |
|---|---|
| `__construct` | `__construct(array $rows)` |
| `RecordCount` | `RecordCount()` |
| `Affected_Rows` | `Affected_Rows()` |
| `numRows` | `numRows()` |
| `FetchRow` | `FetchRow()` |
| `GetArray` | `GetArray($nrows = -1)` |
| `GetRows` | `GetRows($nrows = -1)` |
| `MoveFirst` | `MoveFirst()` |
| `MoveNext` | `MoveNext()` |
| `Fields` | `Fields($col)` |
| `FieldCount` | `FieldCount()` |
| `FetchObject` | `FetchObject()` |
| `Close` | `Close()` |

#### AdodbPdoShim

`class AdodbPdoShim` — `include/core/AdodbPdoShim.php:2`

ADOdb-over-PDO compatibility shim (revival) so legacy $db calls work on PHP 8.3.

Instantiates/calls: `AdodbPdoResultShim`, `PDO`

Properties: `$lastError = ''`, `$debug = false`

| Method | Signature |
|---|---|
| `__construct` | `__construct(PDO $pdo)` |
| `Execute` | `Execute($sql, $params=null)` |
| `SelectLimit` | `SelectLimit($sql, $maxrows= -1, $offset= -1)` |
| `BeginTrans` | `BeginTrans()` |
| `CommitTrans` | `CommitTrans()` |
| `RollbackTrans` | `RollbackTrans()` |
| `Affected_Rows` | `Affected_Rows()` |
| `Insert_ID` | `Insert_ID()` |
| `ErrorMsg` | `ErrorMsg()` |

#### BrowserDetector

`class BrowserDetector` — `include/core/BrowserDetector.php:4`

User-agent/browser detection.

| Method | Signature |
|---|---|
| `__construct` | `__construct(?string $uaString = null)` |
| `browser` | `browser()` |
| `version` | `version()` |
| `platform` | `platform()` |
| `isMobile` | `isMobile()` |

#### Database

`class Database` — `include/core/Database.php:6`

Modern DB wrapper (PHP 8.3 revival).

> Docblock: Lightweight PDO factory and helper for transitioning from mysql_* and ADODB to PDO. Provides simple query/prepare wrappers and legacy-style fetch helpers.

Instantiates/calls: `PDO`, `RuntimeException`

| Method | Signature |
|---|---|
| `init` | `static init(string $host, string $dbname, string $user, string $pass, string $charset = 'utf8mb4')` |
| `pdo` | `static pdo()` |
| `query` | `static query(string $sql, array $params = [])` |
| `fetchAll` | `static fetchAll(string $sql, array $params = [])` |
| `fetchOne` | `static fetchOne(string $sql, array $params = [])` |
| `exec` | `static exec(string $sql, array $params = [])` |

#### MysqlCompatState

`class MysqlCompatState` — `include/core/mysql_compat.php:10`

MySQL compatibility state (sql_mode etc., revival).

_No methods declared (properties/markers only)._

### 5.3 Registration / person

#### Address

`class Address extends Core` — `include/care_api_classes/class_address.php:18`

Addresses, city/town lookups.

> Docblock: Address methods. Note this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance.

Tables referenced: `care_address_citytown`

Properties: `$tb_citytown = 'care_address_citytown'`, `$fld_citytown = array( 'nr', 'unece_modifier', 'unece_locode', 'name', 'zip_code', 'iso_country_`

| Method | Signature |
|---|---|
| `__construct` | `__construct()` |
| `_useCityTown` | `_useCityTown()` |
| `getAllActiveCityTown` | `getAllActiveCityTown()` |
| `getLimitActiveCityTown` | `getLimitActiveCityTown($len=30,$so=0,$oitem='name',$odir='ASC')` |
| `countAllActiveCityTown` | `countAllActiveCityTown()` |
| `CityTownExists` | `CityTownExists($name='',$country='')` |
| `getCityTownInfo` | `getCityTownInfo($nr='')` |
| `saveCityTownInfoFromArray` | `saveCityTownInfoFromArray(&$data)` |
| `updateCityTownInfoFromArray` | `updateCityTownInfoFromArray($nr,&$data)` |
| `searchActiveCityTown` | `searchActiveCityTown($key)` |
| `searchLimitActiveCityTown` | `searchLimitActiveCityTown($key,$len=30,$so=0,$oitem='name',$odir='ASC')` |
| `searchCountActiveCityTown` | `searchCountActiveCityTown($key)` |

#### Person

`class Person extends Core` — `include/care_api_classes/class_person.php:17`

Patient/person master record (care_person): create/update, PID resolution, demographics getters, search/preload.

> Docblock: Person methods. Note this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance

Tables referenced: `care_address_citytown`, `care_encounter`, `care_person`, `care_personell`, `care_type_ethnic_orig`

Instantiates/calls: `Database`, `GlobalConfig`, `PDO`, `class`

Properties: `$tb_person = 'care_person'`, `$tb_citytown = 'care_address_citytown'`, `$tb_ethnic_orig = 'care_type_ethnic_orig'`, `$tb_enc = 'care_encounter'`, `$tb_employ = 'care_personell'`, `$sql`, `$pid`, `$result`, `$ok`, `$data_array`, `$buffer`, `$row`, `$person = array()`, `$is_preloaded = false`, `$is_nr = false`, `$basic_list = 'pid,title,name_first,name_last,name_2,name_3,name_middle,name_maiden,name_other`, `$elems_array = array( 'pid', 'title', 'date_reg', 'name_last', 'name_first', 'date_birth', 'sex`

| Method | Signature |
|---|---|
| `__construct` | `__construct($pid='')` |
| `setPID` | `setPID($pid)` |
| `internResolvePID` | `internResolvePID($pid)` |
| `InitPIDExists` | `InitPIDExists($init_nr)` |
| `prepInsertArray` | `prepInsertArray()` |
| `Transact` | `Transact($sql='')` |
| `insertDataFromArray` | `insertDataFromArray(&$array)` |
| `insertDataFromInternalArray` | `insertDataFromInternalArray()` |
| `getAllInfoObject` | `getAllInfoObject($pid='')` |
| `getAllInfoArray` | `getAllInfoArray($pid='')` |
| `getValue` | `getValue($item,$pid='')` |
| `getValueByList` | `getValueByList($list,$pid='')` |
| `preloadPersonInfo` | `preloadPersonInfo($pid)` |
| `FirstName` | `FirstName()` |
| `LastName` | `LastName()` |
| `SecondName` | `SecondName()` |
| `ThirdName` | `ThirdName()` |
| `MiddleName` | `MiddleName()` |
| `MaidenName` | `MaidenName()` |
| `OtherName` | `OtherName()` |
| `BirthDate` | `BirthDate()` |
| `StreetNr` | `StreetNr()` |
| `StreetName` | `StreetName()` |
| `ZIPCode` | `ZIPCode()` |
| `isValidAddress` | `isValidAddress()` |
| `CityTownCode` | `CityTownCode()` |
| `Citizenship` | `Citizenship()` |
| `FirstPhoneAreaCode` | `FirstPhoneAreaCode()` |
| `FirstPhoneNumber` | `FirstPhoneNumber()` |
| `SecondPhoneAreaCode` | `SecondPhoneAreaCode()` |
| `SecondPhoneNumber` | `SecondPhoneNumber()` |
| `FirstCellphoneNumber` | `FirstCellphoneNumber()` |
| `SecondCellphoneNumber` | `SecondCellphoneNumber()` |
| `FaxNumber` | `FaxNumber()` |
| `EmailAddress` | `EmailAddress()` |
| `Sex` | `Sex()` |
| `Title` | `Title()` |
| `PhotoFilename` | `PhotoFilename()` |
| `EthnicOrigin` | `EthnicOrigin()` |
| `OrgID` | `OrgID()` |
| `SSSNumber` | `SSSNumber()` |
| `NationalIDNumber` | `NationalIDNumber()` |
| `Religion` | `Religion()` |
| `MotherPID` | `MotherPID()` |
| `FatherPID` | `FatherPID()` |
| `DeathDate` | `DeathDate()` |
| `DeathCause` | `DeathCause()` |
| `OtherHospNrList` | `OtherHospNrList()` |
| `OtherHospNrSet` | `OtherHospNrSet($org='',$other_nr='',$user='system')` |
| `RecordStatus` | `RecordStatus()` |
| `RecordHistory` | `RecordHistory()` |
| `DeathEncounterNumber` | `DeathEncounterNumber()` |
| `CityTownName` | `CityTownName($code_nr='')` |
| `BasicDataArray` | `BasicDataArray($pid)` |
| `setHistorySeen` | `setHistorySeen($encoder='',$pid='')` |
| `CurrentEncounter` | `CurrentEncounter($pid)` |
| `EncounterList` | `EncounterList($pid)` |
| `Persons` | `Persons($searchkey='',$order_item='name_last',$order_dir='ASC')` |
| `SearchSelect` | `SearchSelect($searchkey='',$maxcount=100,$offset=0,$oitem='name_last',$odir='ASC',$fname=FALSE)` |
| `CurrentEmployment` | `CurrentEmployment($pid)` |
| `setDeathInfo` | `setDeathInfo($pid,&$data)` |
| `postgre_PIDbyOID` | `postgre_PIDbyOID($oid=0)` |
| `PIDbyData` | `PIDbyData(&$data,$deadtoo=FALSE)` |
| `setPhotoFilename` | `setPhotoFilename($pid='',$fn='')` |

#### Personell

`class Personell extends Core` — `include/care_api_classes/class_personell.php:16`

Personnel/employees (sic — historic spelling "Personell" is the API name).

> Docblock: Personnel methods. Note this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance

Tables referenced: `care_address_citytown`, `care_dutyplan_oncall`, `care_person`, `care_personell`, `care_personell_assignment`, `care_phone`

Properties: `$tb = 'care_personell'`, `$tb_assign = 'care_personell_assignment'`, `$tb_person = 'care_person'`, `$tb_dpoc = 'care_dutyplan_oncall'`, `$tb_cphone = 'care_phone'`, `$tb_citytown = 'care_address_citytown'`, `$result`, `$is_loaded = 'FALSE'`, `$row`, `$depts`, `$record_count`, `$personell_data`, `$dpoc_fields = array('nr', 'dept_nr', 'role_nr', 'year', 'month', 'duty_1_txt', 'duty_2_txt', '`, `$assign_fields = array('nr', 'personell_nr', 'role_nr', 'location_type_nr', 'location_nr', 'date_`, `$personell_fields = array('nr', 'short_id', 'pid', 'job_type_nr', 'job_function_title', 'date_join',`

| Method | Signature |
|---|---|
| `__construct` | `__construct()` |
| `useDutyplanTable` | `useDutyplanTable()` |
| `useAssignmentTable` | `useAssignmentTable()` |
| `usePersonellTable` | `usePersonellTable()` |
| `InitPersonellNrExists` | `InitPersonellNrExists($init_nr)` |
| `getDoctorsOfDept` | `getDoctorsOfDept($dept_nr=0)` |
| `getNursesOfDept` | `getNursesOfDept($dept_nr=0)` |
| `_getAllPersonell` | `_getAllPersonell($loc_type_nr,$role_nr=0,$dept_nr)` |
| `_getPersonellById` | `_getPersonellById($personell_nr)` |
| `_getAllPersonellByRole` | `_getAllPersonellByRole($role_nr=0)` |
| `_OCDutyplanExists` | `_OCDutyplanExists($role_nr,$dept_nr=0,$year=0,$month=0)` |
| `DOCDutyplanExists` | `DOCDutyplanExists($dept_nr,$year,$month)` |
| `NOCDutyplanExists` | `NOCDutyplanExists($dept_nr,$year,$month)` |
| `_getOCDutyplan` | `_getOCDutyplan($role_nr,$dept_nr=0,$year=0,$month=0,$elems='*')` |
| `getDOCDutyplan` | `getDOCDutyplan($dept_nr,$year,$month,$elems='*')` |
| `getNOCDutyplan` | `getNOCDutyplan($dept_nr,$year,$month,$elems='*')` |
| `getPersonellInfo` | `getPersonellInfo($nr)` |
| `_getOCQuicklist` | `_getOCQuicklist($role_nr,$year=0,$month=0)` |
| `getDOCQuicklist` | `getDOCQuicklist(&$depts,$year,$month)` |
| `getNOCQuicklist` | `getNOCQuicklist(&$depts,$year,$month)` |
| `searchPersonellBasicInfo` | `searchPersonellBasicInfo($key,$oitem='name_last',$odir='ASC',$limit=FALSE,$len=30,$so=0)` |
| `searchLimitPersonellBasicInfo` | `searchLimitPersonellBasicInfo($key,$len,$so,$oitem,$odir)` |
| `Exists` | `Exists($pid=0)` |
| `loadPersonellData` | `loadPersonellData($nr=0)` |
| `Title` | `Title()` |
| `LastName` | `LastName()` |
| `FirstName` | `FirstName()` |
| `BirthDate` | `BirthDate()` |
| `Profession` | `Profession()` |
| `RoomNr` | `RoomNr()` |
| `PhoneKey` | `PhoneKey()` |
| `InPhone1` | `InPhone1()` |
| `InPhone2` | `InPhone2()` |
| `InPhone3` | `InPhone3()` |
| `ExPhone1` | `ExPhone1()` |
| `ExPhone2` | `ExPhone2()` |
| `ExPhone3` | `ExPhone3()` |
| `Dept1` | `Dept1()` |
| `Dept2` | `Dept2()` |
| `Beeper1` | `Beeper1()` |
| `Beeper2` | `Beeper2()` |
| `formattedAddress_DE` | `formattedAddress_DE()` |
| `PID` | `PID()` |

### 5.4 Admission / encounter / wards

#### Appointment

`class Appointment extends Core` — `include/care_api_classes/class_appointment.php:18`

Appointments/scheduling records.

> Docblock: Appointment methods. Note this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance.

Tables referenced: `care_encounter_appointment`, `care_person`

Properties: `$tb_appt = 'care_encounter_appointment'`, `$tb_person = 'care_person'`, `$pid`, `$result`, `$count`, `$tabfields = array('nr', 'pid', 'date', 'time', 'to_dept_id', 'to_dept_nr', 'to_staff_nr', 't`

| Method | Signature |
|---|---|
| `__construct` | `__construct($pid='')` |
| `getPersonsAppointmentsObj` | `getPersonsAppointmentsObj($pid='')` |
| `getAllObject` | `getAllObject($pid)` |
| `getAppointment` | `getAppointment($nr)` |
| `_getAll` | `_getAll($y=0,$m=0,$d=0,$by='',$val='')` |
| `getAllByDateObj` | `getAllByDateObj($y=0,$m=0,$d=0)` |
| `getAllByDeptObj` | `getAllByDeptObj($y=0,$m=0,$d=0,$nr)` |
| `getAllByDocObj` | `getAllByDocObj($y=0,$m=0,$d=0,$doc)` |
| `cancelAppointment` | `cancelAppointment($nr='',$reason='',$by='')` |

#### Department

`class Department extends Core` — `include/care_api_classes/class_department.php:17`

Hospital departments/clinics metadata and lookups.

> Docblock: Department methods. Note this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance.

Tables referenced: `care_department`, `care_phone`, `care_room`, `care_type_department`

Properties: `$tb = 'care_department'`, `$tb_types = 'care_type_department'`, `$tb_cphone = 'care_phone'`, `$tb_room = 'care_room'`, `$result`, `$preload_dept`, `$is_preloaded = FALSE`, `$dept_count`, `$dept_nr`, `$tabfields = array('nr', 'id', 'type', 'name_formal', 'name_short', 'name_alternate', 'LD_var`

| Method | Signature |
|---|---|
| `__construct` | `__construct($nr=0)` |
| `_getalldata` | `_getalldata($cond='1',$sort='',$ret_type='')` |
| `getAllNoCondition` | `getAllNoCondition($sort='')` |
| `getAll` | `getAll()` |
| `getAllActive` | `getAllActive()` |
| `getAllSubDepts` | `getAllSubDepts($dept_nr)` |
| `getAllActiveObject` | `getAllActiveObject()` |
| `getAllSort` | `getAllSort($sort='')` |
| `getAllActiveSort` | `getAllActiveSort($sort='')` |
| `getAllMedical` | `getAllMedical()` |
| `getAllPharmacy` | `getAllPharmacy()` |
| `getPharmaAllInfo` | `getPharmaAllInfo($nr)` |
| `getPharmaOfDept` | `getPharmaOfDept($nr)` |
| `getAllMedicalObject` | `getAllMedicalObject()` |
| `getAllMedicalWithOnCall` | `getAllMedicalWithOnCall()` |
| `getAllSupporting` | `getAllSupporting()` |
| `getAllNewsGroup` | `getAllNewsGroup()` |
| `getAllActiveWithDOC` | `getAllActiveWithDOC()` |
| `getAllActiveWithNOC` | `getAllActiveWithNOC()` |
| `getAllActiveWithSurgery` | `getAllActiveWithSurgery()` |
| `getTypes` | `getTypes()` |
| `getTypeInfo` | `getTypeInfo($type_nr)` |
| `getDeptAllInfo` | `getDeptAllInfo($nr)` |
| `preloadDept` | `preloadDept($nr=0)` |
| `unloadDept` | `unloadDept()` |
| `Nr` | `Nr()` |
| `ID` | `ID()` |
| `Type` | `Type()` |
| `FormalName` | `FormalName($nr=0)` |
| `ShortName` | `ShortName()` |
| `Address` | `Address($nr=0)` |
| `SignatureStamp` | `SignatureStamp($nr=0)` |
| `LDvar` | `LDvar($nr=0)` |
| `_getItem` | `_getItem($item='', $retname='')` |
| `getPhoneInfo` | `getPhoneInfo($nr)` |
| `setDeptNr` | `setDeptNr($nr)` |
| `getAllActiveORNrs` | `getAllActiveORNrs()` |
| `isSurgery` | `isSurgery($dept_nr=0)` |
| `isOR` | `isOR($room_nr=0)` |

#### Encounter

`class Encounter extends Notes` — `include/care_api_classes/class_encounter.php:17`

Patient encounter/admission (inpatient & outpatient): admit/discharge/transfer, ward/room/bed, encounter data. Extends Notes, so inherits note handling.

> Docblock: Patient encounter. Note this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance.

Tables referenced: `care_address_citytown`, `care_class_encounter`, `care_class_financial`, `care_class_insurance`, `care_department`, `care_encounter`, `care_encounter_appointment`, `care_encounter_financial_class`, `care_encounter_location`, `care_encounter_sickconfirm`, `care_insurance_firm`, `care_person`, `care_type_discharge`, `care_type_encounter`

Instantiates/calls: `Database`

Properties: `$tb_enc = 'care_encounter'`, `$tb_fc = 'care_class_financial'`, `$tb_enc_fc = 'care_encounter_financial_class'`, `$tb_ec = 'care_class_encounter'`, `$tb_ic = 'care_class_insurance'`, `$tb_person = 'care_person'`, `$tb_citytown = 'care_address_citytown'`, `$tb_location = 'care_encounter_location'`, `$tb_dis_type = 'care_type_discharge'`, `$tb_sickconfirm = 'care_encounter_sickconfirm'`, `$tb_dept = 'care_department'`, `$tb_insco = 'care_insurance_firm'`, `$tb_appt = 'care_encounter_appointment'`, `$tb_enc_type = 'care_type_encounter'`, `$enc_nr`, `$encoder`, `$ignore_status = FALSE`, `$entire_record = FALSE`, `$encounter`, `$is_loaded = FALSE`, `$single_result = FALSE`, `$record_count`, `$type_nr`, `$loc_nr`, `$group_nr`, `$date`, `$time`, `$tabfields = array('encounter_nr', 'pid', 'encounter_date', 'encounter_class_nr', 'encounter_`, `$fld_sickconfirm = array( 'nr', 'encounter_nr', 'date_confirm', 'date_start', 'date_end', 'date_cre`

| Method | Signature |
|---|---|
| `__construct` | `__construct($enc_nr='')` |
| `setEncounterNr` | `setEncounterNr($enc_nr='')` |
| `setEncoder` | `setEncoder($encoder='')` |
| `setIgnoreStatus` | `setIgnoreStatus($bool=FALSE)` |
| `setGetEntireRecord` | `setGetEntireRecord($bool=FALSE)` |
| `setCoreTable` | `setCoreTable($table)` |
| `setSingleResult` | `setSingleResult($bool=FALSE)` |
| `getNewEncounterNr` | `getNewEncounterNr($ref_nr,$enc_class_nr)` |
| `internResolveEncounterNr` | `internResolveEncounterNr($enc_nr='')` |
| `getServiceClass` | `getServiceClass($type,$enc_nr)` |
| `CareServiceClass` | `CareServiceClass($enc_nr='')` |
| `RoomServiceClass` | `RoomServiceClass($enc_nr='')` |
| `AttDrServiceClass` | `AttDrServiceClass($enc_nr='')` |
| `saveServiceClass` | `saveServiceClass($type, &$val_array,$enc_nr='')` |
| `saveCareServiceClass` | `saveCareServiceClass(&$val_array,$enc_nr)` |
| `saveRoomServiceClass` | `saveRoomServiceClass(&$val_array,$enc_nr)` |
| `saveAttDrServiceClass` | `saveAttDrServiceClass(&$val_array,$enc_nr)` |
| `updateServiceClass` | `updateServiceClass($type, &$val_array)` |
| `updateCareServiceClass` | `updateCareServiceClass(&$val_array)` |
| `updateRoomServiceClass` | `updateRoomServiceClass(&$val_array,$nr)` |
| `updateAttDrServiceClass` | `updateAttDrServiceClass(&$val_array,$nr)` |
| `getAllServiceClassesObject` | `getAllServiceClassesObject($type='')` |
| `AllCareServiceClassesObject` | `AllCareServiceClassesObject()` |
| `AllRoomServiceClassesObject` | `AllRoomServiceClassesObject()` |
| `AllAttDrServiceClassesObject` | `AllAttDrServiceClassesObject()` |
| `AllEncounterClassesObject` | `AllEncounterClassesObject()` |
| `loadEncounterData` | `loadEncounterData($enc_nr='')` |
| `LastName` | `LastName($enr=0)` |
| `FirstName` | `FirstName($enr=0)` |
| `BirthDate` | `BirthDate($enr=0)` |
| `PID` | `PID($enr=0)` |
| `BloodGroup` | `BloodGroup($enr=0)` |
| `EncounterDate` | `EncounterDate($enr=0)` |
| `EncounterClass` | `EncounterClass($enr=0)` |
| `FinancialClass` | `FinancialClass($enr=0)` |
| `BillingClass` | `BillingClass($enr=0)` |
| `RefererDiagnosis` | `RefererDiagnosis($enr=0)` |
| `ReferredDoctor` | `ReferredDoctor($enr=0)` |
| `RefererRecomTherapy` | `RefererRecomTherapy($enr=0)` |
| `RefererNotes` | `RefererNotes($enr=0)` |
| `Referer` | `Referer($enr=0)` |
| `RefererDept` | `RefererDept($enr=0)` |
| `RefererInstitution` | `RefererInstitution($enr=0)` |
| `InsuranceNr` | `InsuranceNr($enr=0)` |
| `InsuranceFirmID` | `InsuranceFirmID($enr=0)` |
| `CurrentWardNr` | `CurrentWardNr($enr=0)` |
| `CurrentRoomNr` | `CurrentRoomNr($enr=0)` |
| `CurrentDeptNr` | `CurrentDeptNr($enr=0)` |
| `CurrentFirmNr` | `CurrentFirmNr($enr=0)` |
| `CurrentAttDrNr` | `CurrentAttDrNr($enr=0)` |
| `In_Ward` | `In_Ward($enr=0)` |
| `In_Dept` | `In_Dept($enr=0)` |
| `Is_Discharged` | `Is_Discharged($enr=0)` |
| `EncounterStatus` | `EncounterStatus($enr=0)` |
| `EncounterType` | `EncounterType($enr=0)` |
| `ConsultingDr` | `ConsultingDr($enr=0)` |
| `FollowUpDate` | `FollowUpDate($enr=0)` |
| `FollowUpResponsibility` | `FollowUpResponsibility($enr=0)` |
| `PostEncounterNotes` | `PostEncounterNotes($enr=0)` |
| `RecordStatus` | `RecordStatus($enr=0)` |
| `RecordHistory` | `RecordHistory($enr=0)` |
| `RecordModifierID` | `RecordModifierID($enr=0)` |
| `RecordCreatorID` | `RecordCreatorID($enr=0)` |
| `PhotoFilename` | `PhotoFilename($enr=0)` |
| `updateEncounterFromInternalArray` | `updateEncounterFromInternalArray($item_nr='')` |
| `isCurrentlyAdmitted` | `isCurrentlyAdmitted($nr,$type='_ENC')` |
| `isPIDCurrentlyAdmitted` | `isPIDCurrentlyAdmitted($nr)` |
| `isENCCurrentlyAdmitted` | `isENCCurrentlyAdmitted($nr)` |
| `setHistorySeen` | `setHistorySeen($encoder='',$enc_nr='')` |
| `getEncounterClassInfo` | `getEncounterClassInfo($class_nr)` |
| `getEncounterType` | `getEncounterType()` |
| `getInsuranceClassInfo` | `getInsuranceClassInfo($class_nr)` |
| `_searchAdmissionBasicInfo` | `_searchAdmissionBasicInfo($key,$enc_class=0,$add_opt='',$limit=FALSE,$len=30,$so=0)` |
| `searchInpatientBasicInfo` | `searchInpatientBasicInfo($key)` |
| `searchOutpatientBasicInfo` | `searchOutpatientBasicInfo($key)` |
| `searchEncounterBasicInfo` | `searchEncounterBasicInfo($key,$sortitem='',$order='')` |
| `searchLimitEncounterBasicInfo` | `searchLimitEncounterBasicInfo($key,$len,$so,$sortitem='',$order='ASC')` |
| `searchInpatientNotInWardBasicInfo` | `searchInpatientNotInWardBasicInfo($key)` |
| `EncounterExists` | `EncounterExists($enc_nr)` |
| `_InLocation` | `_InLocation($type_nr)` |
| `InWard` | `InWard($enr,$loc_nr)` |
| `InRoom` | `InRoom($enr,$loc_nr)` |
| `InBed` | `InBed($enr,$loc_nr)` |
| `InDept` | `InDept($enr,$loc_nr)` |
| `_setLocation` | `_setLocation($enr=0,$type_nr=0,$loc_nr=0,$group_nr=0,$date='',$time='')` |
| `assignInWard` | `assignInWard($enr,$loc_nr,$group_nr,$date,$time)` |
| `assignInRoom` | `assignInRoom($enr,$loc_nr,$group_nr,$date,$time)` |
| `assignInBed` | `assignInBed($enr,$loc_nr,$group_nr,$date,$time)` |
| `assignInDept` | `assignInDept($enr,$loc_nr,$group_nr,$date,$time)` |
| `AdmitInWard` | `AdmitInWard($enr,$ward_nr,$room_nr,$bed_nr)` |
| `_setCurrentAssignment` | `_setCurrentAssignment($enr,$data='',$act='Modified')` |
| `setCurrentWard` | `setCurrentWard($enr,$assign_nr)` |
| `setCurrentWardInWard` | `setCurrentWardInWard($enr,$assign_nr)` |
| `setCurrentRoom` | `setCurrentRoom($enr,$assign_nr)` |
| `setCurrentDept` | `setCurrentDept($enr,$assign_nr)` |
| `setCurrentDeptInDept` | `setCurrentDeptInDept($enr,$assign_nr)` |
| `setCurrentFirm` | `setCurrentFirm($enr,$assign_nr)` |
| `setCurrentAttdDr` | `setCurrentAttdDr($enr,$assign_nr)` |
| `resetCurrentWard` | `resetCurrentWard($enr)` |
| `resetCurrentDept` | `resetCurrentDept($enr)` |
| `setInWard` | `setInWard($enr)` |
| `setNotInWard` | `setNotInWard($enr)` |
| `setInDept` | `setInDept($enr)` |
| `setNotInDept` | `setNotInDept($enr)` |
| `setAdmittedInWard` | `setAdmittedInWard($enr,$ward_nr,$room_nr,$bed_nr)` |
| `ResetAllCurrentPlaces` | `ResetAllCurrentPlaces($enr)` |
| `Cancel` | `Cancel($enc_nr=0,$by='')` |
| `ReplaceWard` | `ReplaceWard($enr,$ward_nr)` |
| `setIsDischarged` | `setIsDischarged($enr,$date,$time)` |
| `getDischargeTypesData` | `getDischargeTypesData()` |
| `_discharge` | `_discharge($enr,$loc_types,$d_type_nr,$date='',$time='')` |
| `Discharge` | `Discharge($enr,$d_type_nr,$date='',$time='')` |
| `DischargeFromDept` | `DischargeFromDept($enr,$d_type_nr,$date='',$time='',$rst_enc=1)` |
| `DischargeFromWard` | `DischargeFromWard($enr,$d_type_nr,$date='',$time='')` |
| `DischargeFromRoom` | `DischargeFromRoom($enr,$d_type_nr,$date='',$time='')` |
| `DischargeFromBed` | `DischargeFromBed($enr,$d_type_nr,$date='',$time='')` |
| `saveDischargeNotesFromArray` | `saveDischargeNotesFromArray(&$data_array)` |
| `getLoadedEncounterData` | `getLoadedEncounterData()` |
| `getBasic4Data` | `getBasic4Data($enc_nr)` |
| `useSicknessConfirm` | `useSicknessConfirm()` |
| `getSicknessConfirm` | `getSicknessConfirm($nr=0)` |
| `allSicknessConfirm` | `allSicknessConfirm($dept_nr=0,$enc_nr=0)` |
| `saveSicknessConfirm` | `saveSicknessConfirm(&$data)` |
| `EncounterInsuranceData` | `EncounterInsuranceData($enc_nr=0)` |
| `markAppointmentDone` | `markAppointmentDone($appt_nr=0,$class_nr=0,$enc_nr=0)` |
| `OutPatientsBasic` | `OutPatientsBasic($dept_nr=0)` |
| `createWaitingOutpatientList` | `createWaitingOutpatientList($dept_nr=0)` |
| `AllStatus` | `AllStatus($enc_nr=0)` |
| `getValue` | `getValue($item, $enr='',$person=FALSE)` |

#### Obstetrics

`class Obstetrics extends Core` — `include/care_api_classes/class_obstetrics.php:15`

Obstetrics/pregnancy records.

> Docblock: Obstetrics methods. Note this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance

Tables referenced: `care_category_disease`, `care_classif_neonatal`, `care_encounter`, `care_encounter_neonatal`, `care_encounter_pregnancy`, `care_method_induction`, `care_mode_delivery`, `care_person`, `care_type_anaesthesia`, `care_type_feeding`, `care_type_outcome`, `care_type_perineum`

Properties: `$tb_neonatal = 'care_encounter_neonatal'`, `$tb_person = 'care_person'`, `$tb_enc = 'care_encounter'`, `$tb_diseases = 'care_category_disease'`, `$tb_outcomes = 'care_type_outcome'`, `$tb_dmodes = 'care_mode_delivery'`, `$tb_feeds = 'care_type_feeding'`, `$tb_preg = 'care_encounter_pregnancy'`, `$tb_indmethod = 'care_method_induction'`, `$tb_perineum = 'care_type_perineum'`, `$tb_classif = 'care_classif_neonatal'`, `$tb_anest = 'care_type_anaesthesia'`, `$bd`, `$fld_neonatal = array( 'nr', 'pid', 'parent_encounter_nr', 'delivery_nr', 'encounter_nr', 'deliv`, `$fld_preg = array( 'nr', 'encounter_nr', 'this_pregnancy_nr', 'delivery_date', 'delivery_tim`

| Method | Signature |
|---|---|
| `__construct` | `__construct($nr=0)` |
| `BirthDetails` | `BirthDetails($pid)` |
| `DiseaseCategories` | `DiseaseCategories()` |
| `FeedingTypes` | `FeedingTypes()` |
| `Outcomes` | `Outcomes()` |
| `DeliveryModes` | `DeliveryModes()` |
| `deactivateBirthDetails` | `deactivateBirthDetails($pid)` |
| `getDiseaseCategory` | `getDiseaseCategory($nr)` |
| `getFeedingType` | `getFeedingType($nr)` |
| `getOutcome` | `getOutcome($nr)` |
| `getDeliveryMode` | `getDeliveryMode($nr)` |
| `Pregnancies` | `Pregnancies($nr,$nr_type='_ENC')` |
| `usePregnancy` | `usePregnancy()` |
| `deactivatePregnancy` | `deactivatePregnancy($nr)` |
| `InductionMethods` | `InductionMethods($grp=1)` |
| `getInductionMethod` | `getInductionMethod($nr)` |
| `Perineums` | `Perineums()` |
| `getPerineum` | `getPerineum($nr=0)` |
| `Classifications` | `Classifications()` |
| `getClassification` | `getClassification($nr=0)` |
| `AnaesthesiaTypes` | `AnaesthesiaTypes()` |
| `getAnaesthesia` | `getAnaesthesia($nr=0)` |
| `EncounterPregnancyExists` | `EncounterPregnancyExists($nr=0)` |
| `ChildNrAtParent` | `ChildNrAtParent($child_nr=0,$parent_nr=0)` |
| `AddChildNrToParent` | `AddChildNrToParent($child_nr=0,$parent_nr=0,&$birth)` |

#### OPRoom

`class OPRoom extends Core` — `include/care_api_classes/class_oproom.php:26`

Operating rooms / OR scheduling data.

> Docblock: Operating Room methods. OR = Operating room OP = Operation, operating Note: this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance.

Tables referenced: `care_department`, `care_room`, `care_ward`

Properties: `$tb_room = 'care_room'`, `$tb_dept = 'care_department'`, `$tb_ward = 'care_ward'`, `$room_nr = 0`, `$OR_typenr = 2`, `$is_allpreloaded = FALSE`, `$allpreloaded_OR`, `$fld_room = array('nr', 'type_nr', 'date_create', 'date_close', 'is_temp_closed', 'room_nr',`

| Method | Signature |
|---|---|
| `__construct` | `__construct($rm_nr=0)` |
| `ORNrExists` | `ORNrExists($rm_nr)` |
| `ORInfo` | `ORInfo($nr=0,$rec_key=FALSE)` |
| `ORRecordInfo` | `ORRecordInfo($nr=0)` |
| `AllORInfo` | `AllORInfo($sort='',$cond='')` |
| `preloadAllORInfo` | `preloadAllORInfo()` |
| `AllActiveORInfo` | `AllActiveORInfo($sort='')` |
| `ORTypeNr` | `ORTypeNr()` |
| `LastORNr` | `LastORNr()` |
| `NewORNr` | `NewORNr()` |
| `CombinedORNrs` | `CombinedORNrs()` |

#### Ward

`class Ward extends Encounter` — `include/care_api_classes/class_ward.php:17`

Wards, rooms, beds: occupancy, assignment, ward metadata.

> Docblock: Ward methods. Note this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance.

Tables referenced: `care_department`, `care_encounter_notes`, `care_room`, `care_ward`

Properties: `$tb_ward = 'care_ward'`, `$tb_dept = 'care_department'`, `$tb_room = 'care_room'`, `$tb_notes = 'care_encounter_notes'`, `$ward_nr`, `$dept_nr`, `$techinfo`, `$fld_ward = array('nr', 'ward_id', 'name', 'is_temp_closed', 'date_create', 'date_close', 'd`, `$fld_room = array('nr', 'type_nr', 'date_create', 'date_close', 'is_temp_closed', 'room_nr',`

| Method | Signature |
|---|---|
| `__construct` | `__construct($ward_nr=0)` |
| `setDeptNr` | `setDeptNr($dept_nr)` |
| `_useWard` | `_useWard()` |
| `getAllWardsItemsObject` | `getAllWardsItemsObject(&$items, $dept_nr='0')` |
| `getAllWardsDataObject` | `getAllWardsDataObject()` |
| `getAllWardsItemsArray` | `getAllWardsItemsArray(&$items)` |
| `getAllWardsDataArray` | `getAllWardsDataArray()` |
| `WardName` | `WardName($nr)` |
| `getWardInfo` | `getWardInfo($ward_nr)` |
| `getRoomInfo` | `getRoomInfo($ward_nr,$s_nr,$e_nr)` |
| `getWardNrFromID` | `getWardNrFromID($ward_id)` |
| `_getWardOccupants` | `_getWardOccupants($ward_nr,$date)` |
| `getDayWardOccupants` | `getDayWardOccupants($ward_nr,$date='')` |
| `exitBed` | `exitBed($loc_nr)` |
| `exitRoom` | `exitRoom($loc_nr)` |
| `exitWard` | `exitWard($loc_nr)` |
| `closeBed` | `closeBed($ward_nr,$room_nr,$bed_nr)` |
| `openBed` | `openBed($ward_nr,$room_nr,$bed_nr)` |
| `saveWard` | `saveWard(&$data)` |
| `updateWard` | `updateWard($nr,&$data)` |
| `IDExists` | `IDExists($id)` |
| `hasPatient` | `hasPatient($nr)` |
| `_setIsTemporaryClosed` | `_setIsTemporaryClosed($nr,$flag=1)` |
| `closeWardTemporary` | `closeWardTemporary($nr)` |
| `reOpenWard` | `reOpenWard($nr)` |
| `closeWardNonReversible` | `closeWardNonReversible($nr)` |
| `getAllActiveWards` | `getAllActiveWards()` |
| `countCreatedRooms` | `countCreatedRooms()` |
| `getRoomsData` | `getRoomsData($ward_nr=0)` |
| `saveWardRoomInfoFromArray` | `saveWardRoomInfoFromArray(&$data)` |
| `RoomExists` | `RoomExists($room_nr=0,$ward_nr=0)` |
| `_getActiveRoomInfo` | `_getActiveRoomInfo($room_nr=0,$ward_nr=0)` |
| `getAllActiveRoomsInfo` | `getAllActiveRoomsInfo($ward_nr=0)` |
| `getActiveRoomInfo` | `getActiveRoomInfo($room_nr=0,$ward_nr=0)` |
| `countBeds` | `countBeds($ward_nr)` |
| `createWaitingInpatientList` | `createWaitingInpatientList($ward_nr=0)` |
| `EncounterLocationsInfo` | `EncounterLocationsInfo($enc_nr)` |

### 5.5 Nursing / clinical notes

#### Charts

`class Charts extends NursingNotes` — `include/care_api_classes/class_charts.php:20`

Nursing charts/observations built on NursingNotes.

> Docblock: Charts methods. Note this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance.

Tables referenced: `care_enc_prescnotes`, `care_encounter_measurement`, `care_encounter_prescription`, `care_encounter_prescription_notes`, `care_encounter_prescription_sub`

Properties: `$tb_measure = 'care_encounter_measurement'`, `$tb_prescription = 'care_encounter_prescription'`, `$tb_prescription_sub = 'care_encounter_prescription_sub'`, `$tb_presc_notes = 'care_encounter_prescription_notes'`, `$fld_measure = array( 'nr', 'msr_date', 'msr_time', 'encounter_nr', 'msr_type_nr', 'value', 'un`, `$fld_prescription = array( 'nr', 'encounter_nr', 'prescription_type_nr', 'article', 'drug_class', 'o`, `$fld_prescription_sub = array('nr', 'prescription_nr', 'prescription_type_nr', 'bestellnum', 'article', `, `$fld_presc_notes = array( 'nr', 'date', 'prescription_nr', 'notes', 'short_notes', 'status', 'histo`

| Method | Signature |
|---|---|
| `__construct` | `__construct()` |
| `_usePrescriptionTable` | `_usePrescriptionTable()` |
| `getDiagnosis` | `getDiagnosis($enr)` |
| `saveDiagnosisFromArray` | `saveDiagnosisFromArray(&$data_array)` |
| `getChartNotes` | `getChartNotes($enr,$type_nr)` |
| `saveChartNotesFromArray` | `saveChartNotesFromArray(&$data_array,$type_nr)` |
| `getDayChartNotes` | `getDayChartNotes($enr,$type_nr,$date)` |
| `_prepareSaveMeasurement` | `_prepareSaveMeasurement()` |
| `saveBPFromArray` | `saveBPFromArray(&$data)` |
| `saveTemperatureFromArray` | `saveTemperatureFromArray(&$data)` |
| `getDayBP` | `getDayBP($enr,$date)` |
| `getDayTemperature` | `getDayTemperature($enr,$date)` |
| `savePrescriptionFromArray` | `savePrescriptionFromArray(&$data)` |
| `updatePrescriptionFromArray` | `updatePrescriptionFromArray($nr,&$data)` |
| `EndPrescription` | `EndPrescription($nr)` |
| `getAllCurrentPrescription` | `getAllCurrentPrescription($enr)` |
| `getDayPrescriptionNotes` | `getDayPrescriptionNotes($enr,$date)` |
| `savePrescriptionNotesFromArray` | `savePrescriptionNotesFromArray(&$data)` |
| `updatePrescriptionNotesFromArray` | `updatePrescriptionNotesFromArray($nr,&$data)` |
| `_getChartDailyData` | `_getChartDailyData($enr,$notes_id,$type_nr,$start,$end)` |
| `getChartDailyDietPlans` | `getChartDailyDietPlans($enr,$start,$end)` |
| `getChartDailyMainNotes` | `getChartDailyMainNotes($enr,$start,$end)` |
| `getChartDailyEtcNotes` | `getChartDailyEtcNotes($enr,$start,$end)` |
| `getChartDailyAnticoagNotes` | `getChartDailyAnticoagNotes($enr,$start,$end)` |
| `getChartDailyIVNotes` | `getChartDailyIVNotes($enr,$start,$end)` |
| `getChartDailyPrescriptionNotes` | `getChartDailyPrescriptionNotes($enr,$start,$end)` |

#### DoctorsNotes

`class DoctorsNotes extends Notes` — `include/care_api_classes/class_notes_doctors.php:26`

Doctor notes for an encounter.

> Docblock: Doctor's notes. Note this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance.

| Method | Signature |
|---|---|
| `__construct` | `__construct()` |
| `DirectiveExists` | `DirectiveExists($enr)` |
| `InquiryExists` | `InquiryExists($enr)` |
| `getDirectives` | `getDirectives($enr)` |
| `getInquiries` | `getInquiries($enr)` |
| `getDirectivesAndInquiries` | `getDirectivesAndInquiries($enr)` |
| `saveDirective` | `saveDirective(&$data)` |
| `saveInquiry` | `saveInquiry(&$data)` |
| `getDoctorsDirectivesDateRange` | `getDoctorsDirectivesDateRange($enr)` |

#### Measurement

`class Measurement extends Core` — `include/care_api_classes/class_measurement.php:16`

Measurements/vital-signs types and values.

> Docblock: Measurement methods. Note this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance

Tables referenced: `care_encounter_measurement`, `care_type_measurement`, `care_type_unit_measurement`, `care_unit_measurement`

Properties: `$tb = 'care_encounter_measurement'`, `$tb_msr_types = 'care_type_measurement'`, `$tb_units = 'care_unit_measurement'`, `$tb_unit_types = 'care_type_unit_measurement'`, `$result`, `$preload_dept`, `$is_preloaded = false`, `$dept_count`, `$tabfields = array('nr', 'msr_date', 'msr_time', 'encounter_nr', 'msr_type_nr', 'value', 'uni`

| Method | Signature |
|---|---|
| `__construct` | `__construct()` |
| `getAllMsrTypes` | `getAllMsrTypes()` |
| `_getUnits` | `_getUnits($cond='',$ret_obj=FALSE)` |
| `getUnits` | `getUnits()` |
| `VolumeUnits` | `VolumeUnits()` |
| `WeightUnits` | `WeightUnits()` |
| `LengthUnits` | `LengthUnits()` |

#### Medocs

`class Medocs extends Notes` — `include/care_api_classes/class_medocs.php:16`

Medical documentation (medocs) records for an encounter.

> Docblock: Medocs methods. Medocs = Textual documentation for diagnosis and therapy procedures as opposite of the DRG (code based documentation). Note this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance

Tables referenced: `care_person`, `care_type_feeding`

Properties: `$tb_medocs = 'care_type_feeding'`, `$tb_person = 'care_person'`

| Method | Signature |
|---|---|
| `__construct` | `__construct($nr=0)` |
| `_getMedocsList` | `_getMedocsList($nr,$nr_type='_ENC')` |
| `encMedocsList` | `encMedocsList($nr)` |
| `pidMedocsList` | `pidMedocsList($nr)` |
| `getMedocsDocument` | `getMedocsDocument($nr)` |

#### Notes

`class Notes extends Core` — `include/care_api_classes/class_notes.php:17`

Generic clinical notes storage/retrieval; parent of Encounter, Medocs, DoctorsNotes, NursingNotes.

> Docblock: Notes methods. Note: this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance.

Tables referenced: `care_encounter`, `care_encounter_notes`, `care_type_notes`

Properties: `$tb_notes = 'care_encounter_notes'`, `$tb_types = 'care_type_notes'`, `$tb_enc = 'care_encounter'`, `$result`, `$preload_dept`, `$is_preloaded = false`, `$fld_notes = array('nr', 'encounter_nr', 'type_nr', 'notes', 'short_notes', 'aux_notes', 'ref`

| Method | Signature |
|---|---|
| `__construct` | `__construct()` |
| `_Exists` | `_Exists($enr,$type_nr)` |
| `getAllTypesSort` | `getAllTypesSort($sort='')` |
| `getAllTypes` | `getAllTypes()` |
| `getType` | `getType($nr=1)` |
| `_getNotes` | `_getNotes($cond,$order='ORDER BY date,time DESC')` |
| `_insertNotesFromInternalArray` | `_insertNotesFromInternalArray($type_nr='')` |
| `_updateNotesFromInternalArray` | `_updateNotesFromInternalArray($nr)` |
| `_getNotesDateRange` | `_getNotesDateRange($enr='',$type_nr=0,$cond='')` |
| `getEncounterNotes` | `getEncounterNotes($nr)` |

#### NursingNotes

`class NursingNotes extends Notes` — `include/care_api_classes/class_notes_nursing.php:23`

Nursing notes; parent of Charts.

> Docblock: Nursing Notes and Documentation methods. Note this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance.

| Method | Signature |
|---|---|
| `__construct` | `__construct()` |
| `Exists` | `Exists($enr)` |
| `EffectivityExists` | `EffectivityExists($enr)` |
| `DailyWardNotesExists` | `DailyWardNotesExists($enr)` |
| `getNursingReport` | `getNursingReport($enr)` |
| `getEffectivityReport` | `getEffectivityReport($enr)` |
| `getNursingAndEffectivityReport` | `getNursingAndEffectivityReport($enr)` |
| `saveNursingReport` | `saveNursingReport(&$data)` |
| `saveEffectivityReport` | `saveEffectivityReport(&$data)` |
| `getNursingReportDateRange` | `getNursingReportDateRange($enr)` |
| `getDailyWardNotes` | `getDailyWardNotes($enr)` |
| `saveDailyWardNotes` | `saveDailyWardNotes(&$data)` |

#### Target

`class Target extends Core` — `include/care_api_classes/class_target.php:17`

Targets/goals (nursing care planning).

> Docblock: Notes methods. Note: this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance.

Tables referenced: `care_encounter`, `care_target_test`

Properties: `$tb_notes = 'care_target_test'`, `$tb_enc = 'care_encounter'`, `$result`, `$preload_dept`, `$is_preloaded = false`, `$fld_notes = array('nr', 'encounter_nr', 'personell_nr', 'personell_name', 'location_id', 'hi`

| Method | Signature |
|---|---|
| `__construct` | `__construct()` |
| `_Exists` | `_Exists($enr,$type_nr)` |
| `_getNotes` | `_getNotes($cond,$order='ORDER BY create_time DESC')` |
| `_insertNotesFromInternalArray` | `_insertNotesFromInternalArray($type_nr='')` |
| `_updateNotesFromInternalArray` | `_updateNotesFromInternalArray($nr)` |
| `getEncounterNotes` | `getEncounterNotes($nr)` |
| `saveDailyWardNotes` | `saveDailyWardNotes(&$data)` |
| `updateDailyWardNotes` | `updateDailyWardNotes(&$data)` |
| `getDailyWardNotes` | `getDailyWardNotes($enr)` |

#### YellowPaper

`class YellowPaper extends Core` — `include/care_api_classes/class_yellow_paper.php:17`

Yellow-paper (prescription/notes form) handling.

> Docblock: Notes methods. Note: this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance.

Tables referenced: `care_encounter`, `care_encounter_yellow_paper`

Properties: `$tb_notes = 'care_encounter_yellow_paper'`, `$tb_enc = 'care_encounter'`, `$result`, `$preload_dept`, `$is_preloaded = false`, `$fld_notes = array('nr', 'encounter_nr', 'personell_nr', 'personell_name', 'location_id', 'hi`

| Method | Signature |
|---|---|
| `__construct` | `__construct()` |
| `_Exists` | `_Exists($enr,$type_nr)` |
| `_getNotes` | `_getNotes($cond,$order='ORDER BY create_time DESC')` |
| `_insertNotesFromInternalArray` | `_insertNotesFromInternalArray($type_nr='')` |
| `_updateNotesFromInternalArray` | `_updateNotesFromInternalArray($nr)` |
| `getEncounterNotes` | `getEncounterNotes($nr)` |
| `saveDailyWardNotes` | `saveDailyWardNotes(&$data)` |
| `updateDailyWardNotes` | `updateDailyWardNotes(&$data)` |
| `getDailyWardNotes` | `getDailyWardNotes($enr)` |

### 5.6 Laboratory / diagnostics / DRG

#### Diagnostics

`class Diagnostics extends Core` — `include/care_api_classes/class_diagnostics.php:17`

Diagnoses/procedures (ICD) recording for encounters. NOTE duplicate name with TZ Diagnostics.

> Docblock: Diagnostics. Note this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance.

Tables referenced: `care_test_findings_baclabor`, `care_test_findings_baclabor_sub`, `care_test_request_`, `care_test_request_baclabor`, `care_test_request_baclabor_sub`, `care_test_request_blood`, `care_test_request_chemlabor`, `care_test_request_chemlabor_sub`, `care_test_request_generic`, `care_test_request_patho`, `care_test_request_radio`

Properties: `$tb_req_chem = 'care_test_request_chemlabor'`, `$tb_req_chem_sub = 'care_test_request_chemlabor_sub'`, `$tb_req_bac = 'care_test_request_baclabor'`, `$tb_find_bac_sub = 'care_test_findings_baclabor_sub'`, `$tb_find_bac = 'care_test_findings_baclabor'`, `$tb_req_bac_sub = 'care_test_request_baclabor_sub'`, `$tb_req_blood = 'care_test_request_blood'`, `$tb_req_generic = 'care_test_request_generic'`, `$tb_req_patho = 'care_test_request_patho'`, `$tb_req_radio = 'care_test_request_radio'`, `$result`, `$chemlabor = array('batch_nr', 'encounter_nr', 'room_nr', 'dept_nr', 'parameters', 'doctor_si`, `$chemlabor_sub = array('batch_nr', 'encounter_nr', 'paramater_name', 'parameter_value')`, `$baclabor = array('batch_nr', 'encounter_nr', 'dept_nr', 'material', 'test_type', 'material_`, `$baclabor_sub = array('batch_nr', 'encounter_nr', 'test_type', 'test_type_value', 'material', 'm`, `$baclaborFindings = array('batch_nr', 'encounter_nr', 'room_nr', 'dept_nr', 'notes', 'findings_init'`, `$baclaborFindings_sub = array('batch_nr', 'encounter_nr', 'type_general', 'resist_anaerob', 'resist_aero`

| Method | Signature |
|---|---|
| `useChemLabRequestTable` | `useChemLabRequestTable()` |
| `useChemLabRequestSubTable` | `useChemLabRequestSubTable()` |
| `useBacLabRequestTable` | `useBacLabRequestTable()` |
| `useBacLabRequestSubTable` | `useBacLabRequestSubTable()` |
| `useBacLabFindingsTable` | `useBacLabFindingsTable()` |
| `useBacLabFindingsSubTable` | `useBacLabFindingsSubTable()` |
| `useRequestTable` | `useRequestTable($index)` |
| `setWhereCond` | `setWhereCond($cond)` |

#### Diagnostics

`class Diagnostics extends Encounter` — `include/care_api_classes/class_tz_diagnostics.php:16`

Diagnoses/procedures (ICD) recording for encounters. NOTE duplicate name with TZ Diagnostics.

> Docblock: Diagnostics. Note this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance.

Properties: `$tbl_temp = "tmp_search_results"`, `$sql = ""`, `$tbl = "care_icd10_en"`, `$tbl_col_code = "diagnosis_code"`, `$tbl_col_content = "description"`, `$tbl_groups = "care_tz_icd10_quicklist"`, `$tbl_groups_id = "ID"`, `$tbl_groups_parent = "parent"`, `$tbl_groups_description = "description"`, `$tbl_groups_code = "diagnosis_code"`, `$tbl_diagnosis = "care_tz_diagnosis"`, `$tbl_diagnosis_casenr = "case_nr"`, `$tbl_diagnosis_parent_casenr = "parent_case_nr"`, `$tbl_diagnosis_PID = "PID"`, `$tbl_diagnosis_encounter_nr = "encounter_nr"`, `$tbl_diagnosis_timestamp = "timestamp"`, `$tbl_diagnosis_ICD_10_code = "ICD_10_code"`, `$tbl_diagnosis_ICD_10_description = "ICD_10_description"`, `$tbl_diagnosis_comment = "comment"`, `$tbl_diagnosis_type = "type"`, `$tbl_diagnosis_doctor_name = "doctor_name"`, `$counter`, `$arr_keyword = array()`, `$arr_nice_factor = array()`, `$nice_factor = 0`, `$levenshtein = 0`, `$methaphone = ""`

| Method | Signature |
|---|---|
| `get_array_search_results` | `get_array_search_results($keyword)` |
| `get_array_fuzzysearch_results` | `get_array_fuzzysearch_results($keyword)` |
| `GetAllCasesFromPID` | `GetAllCasesFromPID($pid)` |
| `GetAllCasesFromPIDbyDate` | `GetAllCasesFromPIDbyDate($pid)` |
| `get_icd10_description_from_array` | `get_icd10_description_from_array($rs)` |
| `get_icd10_description_from_code` | `get_icd10_description_from_code($code)` |
| `GetDiagnosisGroups` | `GetDiagnosisGroups()` |
| `GetDiagnosisGroupName` | `GetDiagnosisGroupName($id)` |
| `GetDiagnosisGroupItems` | `GetDiagnosisGroupItems($grupID)` |
| `AddDiagnosisGroupName` | `AddDiagnosisGroupName($group_description)` |
| `AddDiagnosisCodeToGroup` | `AddDiagnosisCodeToGroup($parent, $code)` |
| `AddDiagnosisListToGroup` | `AddDiagnosisListToGroup($parent, $items)` |
| `DeleteDiagnosisGroup` | `DeleteDiagnosisGroup($parent)` |
| `get_parent_diagnosis_casenr` | `get_parent_diagnosis_casenr($encounter_nr, $ICD10_code)` |
| `EnterNewCase` | `EnterNewCase($dataarray)` |
| `GetCase` | `GetCase($id)` |
| `insert_diagnosis_as_new` | `insert_diagnosis_as_new($pid, $encounter_nr, $ICD10_code, $ICD10_description, $comment, $type, $doctor)` |
| `insert_diagnosis_as_revisit` | `insert_diagnosis_as_revisit($parent_case_nr, $pid, $encounter_nr, $ICD10_code, $ICD10_description, $comment, $type, $doctor)` |
| `Display_Quicklist_Elements` | `Display_Quicklist_Elements($selected)` |
| `Display_Quicklist_Elements_Items` | `Display_Quicklist_Elements_Items($id)` |
| `Display_Selected_Elements` | `Display_Selected_Elements($array)` |
| `Display_Search_Results` | `Display_Search_Results($keyword,$search_mode)` |
| `Display_Group_Name` | `Display_Group_Name($id)` |
| `Display_Case` | `Display_Case($id)` |
| `Display_Selected_Diagnoses` | `Display_Selected_Diagnoses($encounter, $itemlist, $pid)` |
| `Display_Archived_Diagnoses` | `Display_Archived_Diagnoses($pid)` |

#### DRG

`class DRG extends Encounter` — `include/care_api_classes/class_drg.php:19`

DRG grouping/coding on top of Encounter.

> Docblock: DRG = Diagnosis related groups. Methods for Diagnosis and Procedure codes (ICD and OPS) Note this class should be instantiated only after a "$db" adodb  connector object has been established by an adodb instance

Tables referenced: `care_category_diagnosis`, `care_category_procedure`, `care_diagnosis_localcode`, `care_drg_intern`, `care_drg_ops_intern`, `care_drg_quicklist`, `care_drg_related_codes`, `care_encounter_diagnosis`, `care_encounter_drg_intern`, `care_encounter_procedure`, `care_icd`, `care_icd10_sq`, `care_ops`, `care_ops301_sq`, `care_type_localization`

Properties: `$tb_diagnosis = 'care_encounter_diagnosis'`, `$tb_procedure = 'care_encounter_procedure'`, `$tb_localcode = 'care_diagnosis_localcode'`, `$tb_intern = 'care_drg_ops_intern'`, `$tb_qlist = 'care_drg_quicklist'`, `$tb_related = 'care_drg_related_codes'`, `$tb_cat_diag = 'care_category_diagnosis'`, `$tb_cat_proc = 'care_category_procedure'`, `$tb_type_loc = 'care_type_localization'`, `$tb_enc_drg = 'care_encounter_drg_intern'`, `$tb_drg = 'care_drg_intern'`, `$dept_nr`, `$sel_limit = 50`, `$fld_diagnosis = array( 'diagnosis_nr', 'encounter_nr', 'op_nr', 'date', 'code', 'code_parent', '`, `$fld_procedure = array( 'procedure_nr', 'encounter_nr', 'op_nr', 'date', 'code', 'code_parent', '`, `$fld_enc_drg = array( 'nr', 'encounter_nr', 'date', 'group_nr', 'clinician', 'dept_nr', 'status`, `$fld_drg = array( 'nr', 'code', 'description', 'synonyms', 'notes', 'std_code', 'sub_level'`, `$fld_qlist = array( 'nr', 'code', 'code_parent', 'dept_nr', 'qlist_type', 'rank', 'status', '`, `$icd_version = '10'`, `$ops_version = '301'`, `$tb_diag_codes`, `$tb_proc_codes`, `$tb_icd_default = 'care_icd10_sq'`, `$tb_icpm_default = 'care_ops301_sq'`, `$tb_lang_icd = 'en,de,pt-br,es,bs,bg,tr,sq'`, `$tb_lang_icpm = 'en,de,es,it,sq'`

| Method | Signature |
|---|---|
| `__construct` | `__construct($enc_nr=0,$dept_nr=0)` |
| `useDiagnosis` | `useDiagnosis()` |
| `useProcedure` | `useProcedure()` |
| `useInternalDRG` | `useInternalDRG()` |
| `useInternalDRGCodes` | `useInternalDRGCodes()` |
| `useQuicklistCodes` | `useQuicklistCodes()` |
| `ICDVersion` | `ICDVersion()` |
| `OPSVersion` | `OPSVersion()` |
| `DiagnosisCodes` | `DiagnosisCodes($grp_nr=0,$enc_nr=0)` |
| `ProcedureCodes` | `ProcedureCodes($grp_nr=0,$enc_nr=0)` |
| `InternDRGGroups` | `InternDRGGroups($enc_nr)` |
| `deleteDiagnosis` | `deleteDiagnosis($diag_nr=0)` |
| `deleteProcedure` | `deleteProcedure($proc_nr=0)` |
| `deleteEncounterDRGGroup` | `deleteEncounterDRGGroup($drg_nr=0)` |
| `setDiagnosisCategory` | `setDiagnosisCategory($enc_nr,$diag_nr=0,$cat_nr=0)` |
| `setDiagnosisLocalization` | `setDiagnosisLocalization($diag_nr=0,$loc='')` |
| `setProcedureCategory` | `setProcedureCategory($enc_nr,$proc_nr=0,$cat_nr=0)` |
| `setProcedureLocalization` | `setProcedureLocalization($proc_nr=0,$loc='')` |
| `DiagnosisCategories` | `DiagnosisCategories()` |
| `ProcedureCategories` | `ProcedureCategories()` |
| `LocalizationTypes` | `LocalizationTypes()` |
| `nongroupedDiagnosisExists` | `nongroupedDiagnosisExists($enc_nr)` |
| `nongroupedProcedureExists` | `nongroupedProcedureExists($enc_nr)` |
| `searchGroup` | `searchGroup($key,$order='description')` |
| `EncounterDRGGroupExists` | `EncounterDRGGroupExists($grp_nr,$enc_nr=0)` |
| `groupNonGroupedItems` | `groupNonGroupedItems($grp_nr,$enc_nr)` |
| `ungroupDiagnoses` | `ungroupDiagnoses($grp_nr,$enc_nr)` |
| `ungroupProcedures` | `ungroupProcedures($grp_nr,$enc_nr)` |
| `internResolveDeptNr` | `internResolveDeptNr($dept_nr='')` |
| `DeptQuicklist` | `DeptQuicklist($type='',$dept_nr=0)` |
| `QuickCodeExists` | `QuickCodeExists($code=0)` |
| `upRankQuickCode` | `upRankQuickCode($code=0,$step=1)` |
| `addQuickCode` | `addQuickCode(&$data)` |
| `DRGRelatedCodeExists` | `DRGRelatedCodeExists($group_nr=0,$relcode=0,$code_type=0)` |
| `upRankDRGRelatedCode` | `upRankDRGRelatedCode($group_nr=0,$relcode=0,$code_type=0,$step=1)` |
| `addDRGRelatedCode` | `addDRGRelatedCode(&$data)` |
| `RelatedDiagnoses` | `RelatedDiagnoses($group_nr=0)` |
| `RelatedProcedures` | `RelatedProcedures($group_nr=0)` |
| `OPDiagnosisCodes` | `OPDiagnosisCodes($op_nr=0,$enc_nr=0)` |
| `OPProcedureCodes` | `OPProcedureCodes($op_nr=0,$enc_nr=0)` |
| `_getDRGList` | `_getDRGList($nr,$nr_type='_ENC')` |
| `encDRGList` | `encDRGList($nr)` |
| `pidDRGList` | `pidDRGList($nr)` |

#### Image

`class Image extends Core` — `include/care_api_classes/class_image.php:17`

Patient/encounter images (fotolab) metadata.

> Docblock: Image methods. Note this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance

Tables referenced: `care_encounter_image`, `care_encounter_img_diagnostic`, `care_person`

Properties: `$tb_image = 'care_encounter_image'`, `$tb_img_diag = 'care_encounter_img_diagnostic'`, `$mimefilter = 'jpg,jpeg,gif,png,bmp,webp'`, `$ul_img_ext = ''`, `$def_root_path = 'uploads/photos/encounter/'`, `$tb_person = 'care_person'`, `$fld_image = array('nr', 'encounter_nr', 'shot_date', 'shot_nr', 'mime_type', 'upload_date', `, `$fld_img_diag = array('nr', 'pid', 'encounter_nr', 'doc_ref_ids', 'img_type', 'max_nr', 'upload_`

| Method | Signature |
|---|---|
| `__construct` | `__construct()` |
| `ImageNotesExists` | `ImageNotesExists(&$data)` |
| `updateImageNotes` | `updateImageNotes(&$data)` |
| `getImageData` | `getImageData(&$data)` |
| `getLastShotNr` | `getLastShotNr(&$data)` |
| `saveImageData` | `saveImageData(&$data)` |
| `getAllImageData` | `getAllImageData($enc_nr,$shot_date=0)` |
| `isValidUploadedImage` | `isValidUploadedImage(&$img,$mfilter='')` |
| `UploadedImageMimeType` | `UploadedImageMimeType()` |
| `saveUploadedImage` | `saveUploadedImage(&$img,$fpath='',$fname='')` |
| `DicomImages` | `DicomImages($key='')` |
| `getDicomImage` | `getDicomImage($nr='')` |
| `useImgDiagnostic` | `useImgDiagnostic()` |
| `saveImgDiagnosticData` | `saveImgDiagnosticData(&$data)` |
| `__delete` | `__delete($nr)` |
| `setImgMaxNr` | `setImgMaxNr($nr=0,$count)` |
| `ImgNotes` | `ImgNotes($nr=0)` |
| `gd_version` | `gd_version()` |

#### Immunization

`class Immunization extends Core` — `include/care_api_classes/class_immunization.php:18`

Immunization records/schedules.

> Docblock: Immunization methods. Note this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance

Tables referenced: `care_encounter_immunization`, `care_type_application`, `care_type_immunization`

Properties: `$tb = 'care_encounter_immunization'`, `$tb_type = 'care_type_immunization'`, `$tb_types = 'care_type_application'`, `$result`, `$preload_dept`, `$is_preloaded = false`, `$dept_count`, `$tabfields = array('nr', 'encounter_nr', 'date', 'type', 'medicine', 'dosage', 'application_t`, `$tabfields_type = array('nr', 'type', 'name', 'LD_var', 'period', 'tolerance', 'dosage', 'medicine`

| Method | Signature |
|---|---|
| `__construct` | `__construct()` |
| `ImmunizationType` | `ImmunizationType()` |
| `_getalldata` | `_getalldata($cond='1',$sort='')` |
| `getAllNoCondition` | `getAllNoCondition($sort='')` |
| `getAll` | `getAll()` |
| `getAllSort` | `getAllSort($sort='')` |
| `getAllActiveSort` | `getAllActiveSort($sort='')` |
| `getAppTypes` | `getAppTypes()` |
| `getTypeInfo` | `getTypeInfo($type_nr)` |
| `saveImmuInfoFromArray` | `saveImmuInfoFromArray(&$data)` |
| `ImmuExists` | `ImmuExists($name='')` |
| `getImmuTypeInfo` | `getImmuTypeInfo($immu_id)` |
| `updateImmuInfoFromArray` | `updateImmuInfoFromArray($nr,&$data)` |
| `getLimitActiveImmuInfo` | `getLimitActiveImmuInfo($len=30,$so=0,$sortby='name',$sortdir='ASC')` |
| `countAllActiveImmu` | `countAllActiveImmu()` |
| `searchLimitActiveImmu` | `searchLimitActiveImmu($key,$len=30,$so=0,$oitem='name',$odir='ASC')` |
| `searchCountActiveImmu` | `searchCountActiveImmu($key)` |

#### Lab

`class Lab extends Encounter` — `include/care_api_classes/class_lab.php:16`

Laboratory requests/results tied to an encounter (extends Encounter).

> Docblock: Laboratory methods. Note this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance

Tables referenced: `care_test_findings_chemlab`, `care_test_findings_chemlabor_sub`, `care_test_group`, `care_test_param`, `care_test_request_chemlabor`

Properties: `$tb_req_chemlab = 'care_test_request_chemlabor'`, `$tb_find_chemlab = 'care_test_findings_chemlab'`, `$tb_find_chemlab_sub = 'care_test_findings_chemlabor_sub'`, `$tb_test_param = 'care_test_param'`, `$tb_test_group = 'care_test_group'`, `$en_prepend`, `$tparams`, `$tgroups`, `$fld_find_chemlab = array( 'batch_nr', 'encounter_nr', 'test_date', 'test_time', 'lab_notes', 'job_i`, `$fld_find_chemlab_sub = array( 'batch_nr', 'job_id', 'encounter_nr', 'paramater_name', 'parameter_value'`, `$fld_test_param = array( 'nr', 'group_id', 'name', 'id', 'msr_unit', 'median', 'hi_bound', 'lo_bou`

| Method | Signature |
|---|---|
| `__construct` | `__construct($enc_nr='', $subTable = false)` |
| `useTestParams` | `useTestParams()` |
| `createResultsList` | `createResultsList($enc_nr)` |
| `BatchNr` | `BatchNr($enc_nr,$job_id,$grp_id)` |
| `JobIDExists` | `JobIDExists($enc_nr,$job_id,$grp_id)` |
| `hideResultIfExists` | `hideResultIfExists($enc_nr,$job_id)` |
| `getBatchResult` | `getBatchResult($bn)` |
| `getTestResult` | `getTestResult($job_id,$grp_id,$enc_nr='')` |
| `getAllResults` | `getAllResults($enc_nr='')` |
| `TestParams` | `TestParams($group_id='')` |
| `TestParamsAdmin` | `TestParamsAdmin($group_id='')` |
| `GetTestsToDo` | `GetTestsToDo($id='')` |
| `GetTestUrgent` | `GetTestUrgent($id='')` |
| `TestParamsDetails` | `TestParamsDetails($id='')` |
| `TestParamsGroupsDetails` | `TestParamsGroupsDetails($id='')` |
| `TestParamsDetailsByNr` | `TestParamsDetailsByNr($nr='')` |
| `TestGroups` | `TestGroups($nr='')` |
| `TestActiveGroups` | `TestActiveGroups()` |
| `ResultExists` | `ResultExists($enc_nr='')` |
| `getTestParam` | `getTestParam($nr=0,$id='')` |
| `searchEncounterLabResults` | `searchEncounterLabResults($key='',$add_opt='',$limit=FALSE,$len=30,$so=0)` |
| `searchLimitEncounterLabResults` | `searchLimitEncounterLabResults($key,$len,$so,$sortitem='',$order='ASC')` |
| `getLastModifyTime` | `getLastModifyTime($enc_nr=0)` |
| `moveUp` | `moveUp($nr,$sortnr)` |
| `moveDown` | `moveDown($nr,$sortnr)` |
| `getGroupName` | `getGroupName($id)` |

#### Quicklist

`class Quicklist extends DRG` — `include/care_api_classes/class_drg_quicklist.php:17`

DRG quicklist favourites (extends DRG).

> Docblock: Quicklist for DRG codes. Note this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance.

Tables referenced: `care_drg_quicklist`

Properties: `$tb_qlist = 'care_drg_quicklist'`, `$dept_nr`, `$fld_qlist = array( 'nr', 'code', 'dept_nr', 'type', 'rank', 'status', 'history', 'modify_id'`

| Method | Signature |
|---|---|
| `__construct` | `__construct($enc_nr,$dept_nr)` |
| `internResolveDeptNr` | `internResolveDeptNr($dept_nr='')` |
| `DeptQuicklist` | `DeptQuicklist($type='',$dept_nr=0)` |
| `QuickCodeExists` | `QuickCodeExists($code=0)` |
| `upRank` | `upRank($code=0,$step=1)` |

### 5.7 Pharmacy / products

#### Prescription

`class Prescription extends Core` — `include/care_api_classes/class_prescription.php:16`

Prescriptions (original module): prescribe, pending/dispensed lists.

> Docblock: Prescription methods. Note this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance

Tables referenced: `care_encounter_prescription`, `care_encounter_prescription_sub`, `care_type_application`, `care_type_prescription`

Properties: `$tb = 'care_encounter_prescription'`, `$tb_sub = 'care_encounter_prescription_sub'`, `$tb_app_types = 'care_type_application'`, `$tb_pres_types = 'care_type_prescription'`, `$result`, `$preload_dept`, `$is_preloaded = false`, `$dept_count`, `$tabfields = array('nr', 'encounter_nr', 'prescribe_date', 'prescriber', 'notes', 'status', '`, `$tabfields_sub = array('nr', 'prescription_nr', 'prescription_type_nr', 'bestellnum', 'article', `

| Method | Signature |
|---|---|
| `__construct` | `__construct()` |
| `usePrescription` | `usePrescription($type)` |
| `getPrescriptionTypes` | `getPrescriptionTypes()` |
| `getAppTypes` | `getAppTypes()` |
| `getAppTypeInfo` | `getAppTypeInfo($type_nr)` |
| `getPrescriptionTypeInfo` | `getPrescriptionTypeInfo($type_nr)` |
| `getAllPrescriptionById` | `getAllPrescriptionById($nr)` |
| `setPrescriptionStatus` | `setPrescriptionStatus($prescriptionNr,$status)` |

#### Product

`class Product extends Core` — `include/care_api_classes/class_product.php:17`

Pharmacy/product catalogue (original pharmacy): items, stock-related product data. NOTE duplicate class name with TZ pharmacy Product — do not load both.

> Docblock: Product methods. Note this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance

Tables referenced: `care_encounter_prescription`, `care_encounter_prescription_sub`, `care_med_ordercatalog`, `care_med_orderlist`, `care_med_products_main`, `care_med_products_main_sub`, `care_pharma_ordercatalog`, `care_pharma_orderlist`, `care_pharma_orderlist_sub`, `care_pharma_products_main`, `care_pharma_products_main_sub`

Properties: `$tb_polist = 'care_pharma_orderlist'`, `$tb_polist_sub = 'care_pharma_orderlist_sub'`, `$tb_pocat = 'care_pharma_ordercatalog'`, `$tb_pmain = 'care_pharma_products_main'`, `$tb_molist = 'care_med_orderlist'`, `$tb_mocat = 'care_med_ordercatalog'`, `$tb_mmain = 'care_med_products_main'`, `$tb_mmain_sub = 'care_med_products_main_sub'`, `$tb_pmain_sub = 'care_pharma_products_main_sub'`, `$tb_prescription = 'care_encounter_prescription'`, `$tb_prescription_sub = 'care_encounter_prescription_sub'`, `$fld_ocat = array('item_no', 'dept_nr', 'hit', 'artikelname', 'bestellnum', 'minorder', 'max`, `$fld_prodmain = array('bestellnum', 'artikelnum', 'industrynum', 'artikelname', 'generic', 'desc`, `$fld_prodmain_sub = array('id', 'pcs', 'expiry_date', 'price', 'bestellnum', 'idcare_supply', 'creat`, `$fld_pharmamain_sub = array('id', 'pcs', 'expiry_date', 'price', 'bestellnum', 'idcare_pharma', 'creat`, `$fld_presc_sub = array('nr', 'prescription_nr', 'prescription_type_nr', 'bestellnum', 'article', `

| Method | Signature |
|---|---|
| `__construct` | `__construct()` |
| `useOrderList` | `useOrderList($type)` |
| `useOrderCatalog` | `useOrderCatalog($type)` |
| `useProduct` | `useProduct($type)` |
| `DeleteOrder` | `DeleteOrder($order_nr,$type)` |
| `DeleteOrderSupplier` | `DeleteOrderSupplier($idcare_supply,$type)` |
| `ActualOrderCatalog` | `ActualOrderCatalog($dept_nr,$type='')` |
| `ActualOrderCatalogPharma` | `ActualOrderCatalogPharma($type='',$bestellnum, $pharma)` |
| `ActualOrderCatalogProducts` | `ActualOrderCatalogProducts($type='',$bestellnum)` |
| `ActualOrderCatalogSupply` | `ActualOrderCatalogSupply($supplier_nr,$type='')` |
| `SaveCatalogItem` | `SaveCatalogItem(&$data,$type)` |
| `SaveCatalogItemSupply` | `SaveCatalogItemSupply(&$data,$type)` |
| `DeleteCatalogItem` | `DeleteCatalogItem($item_nr,$type)` |
| `OrderDrafts` | `OrderDrafts($dept_nr,$type)` |
| `OrderDraftsSupplier` | `OrderDraftsSupplier($supplier_nr,$type)` |
| `PendingOrders` | `PendingOrders($type)` |
| `ProductExists` | `ProductExists($nr=0,$type='')` |
| `ProductNameExists` | `ProductNameExists($artikelname='',$table='')` |
| `ProductInformation` | `ProductInformation($idsub='',$type)` |
| `getWaitingDeptOrders` | `getWaitingDeptOrders($dept_nr)` |
| `updatePrescriptionPrices` | `updatePrescriptionPrices($dept_nr)` |

#### Product

`class Product extends Core` — `include/care_api_classes/class_tz_pharmacy.php:18`

Pharmacy/product catalogue (original pharmacy): items, stock-related product data. NOTE duplicate class name with TZ pharmacy Product — do not load both.

> Docblock: Pharmacy methods for tanzania (the product-module is completely rewritten by Robert Meggle. Note this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance

Tables referenced: `care_tz_drugsandservices`, `care_tz_drugsandservices_description`

Properties: `$tbl_product_items = 'care_tz_drugsandservices'`, `$tbl_pricedefinition = 'care_tz_drugsandservices_description'`, `$tbl_temp = "tmp_search_results"`, `$fields_tbl_product = array( 'item_number', 'partcode', 'is_pediatric', 'is_adult', 'is_other', 'is_co`, `$fields_tbl_price = array ( 'Fieldname', 'ShowDescription', 'FullDescription', 'is_insurance_price',`, `$result`, `$elem`, `$rs`, `$rs_fuzziness`

| Method | Signature |
|---|---|
| `Product` | `Product()` |
| `check_form_variable` | `check_form_variable($me)` |
| `useProductTable` | `useProductTable()` |
| `usePriceDescriptionTable` | `usePriceDescriptionTable()` |
| `item_number_exists` | `item_number_exists($item_number)` |
| `item_id_exists` | `item_id_exists($item_id)` |
| `_updatePharmacyDataFromArray` | `_updatePharmacyDataFromArray(&$array,$item_nr='',$isnum=TRUE)` |
| `_updatePricingDataFromArray` | `_updatePricingDataFromArray(&$array,$field_nr='',$isnum=TRUE)` |
| `updatePharmacyDataFromInternalArray` | `updatePharmacyDataFromInternalArray($item_nr='',$isnum=TRUE)` |
| `updatePricingDataFromInternalArray` | `updatePricingDataFromInternalArray($item_nr='',$isnum=TRUE)` |
| `delete_item` | `delete_item($item_id)` |
| `get_array_search_results` | `get_array_search_results($keyword, $result_filter)` |
| `get_all_items` | `get_all_items($result_filter='all')` |
| `get_all_categories` | `get_all_categories()` |
| `get_all_items_in_category` | `get_all_items_in_category($keyword)` |
| `get_description` | `get_description($item_id)` |
| `get_itemnumber` | `get_itemnumber($item_id)` |
| `get_item_peadric` | `get_item_peadric($item_id)` |
| `get_item_adult` | `get_item_adult($item_id)` |
| `get_item_other` | `get_item_other($item_id)` |
| `get_item_consumable` | `get_item_consumable($item_id)` |
| `get_selians_item_description` | `get_selians_item_description($item_id)` |
| `get_items_full_description` | `get_items_full_description($item_id)` |
| `get_item_classification` | `get_item_classification($item_id)` |
| `get_item_subclass` | `get_item_subclass($item_id)` |
| `get_partcode` | `get_partcode($item_id)` |
| `get_selians_item_price` | `get_selians_item_price($item_id)` |
| `get_selians_item_alt_price` | `get_selians_item_alt_price($item_id, $NUMBER)` |
| `get_all_prices` | `get_all_prices($item_id)` |

#### Supplier

`class Supplier extends Core` — `include/care_api_classes/class_supplier.php:17`

Suppliers/dealers for pharmacy & stock.

> Docblock: Supplier methods. Note this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance

Tables referenced: `care_supplier`

Properties: `$tb_mmain = 'care_supplier'`, `$tb = 'care_supplier'`, `$supplier_count`, `$fld_furnmain = array('idcare_supplier', 'supplier', 'address', 'telephone', 'fax', 'postal_code`

| Method | Signature |
|---|---|
| `__construct` | `__construct()` |
| `useSupplier` | `useSupplier($type)` |
| `_getalldata` | `_getalldata($cond='1',$sort='',$ret_type='')` |
| `getAllSupplier` | `getAllSupplier()` |
| `SaveSupplierItem` | `SaveSupplierItem(&$data,$type)` |
| `SupplierExists` | `SupplierExists($nr=0,$type='')` |
| `FormalName` | `FormalName($nr=0)` |
| `ReturnSupplierData` | `ReturnSupplierData($nr=0)` |

### 5.8 Billing / insurance

#### eComBill

`class eComBill extends Core` — `include/care_api_classes/class_ecombill.php:17`

eComBill billing: billable items, patient bills, payments (Dilip Bharatee/EcomScience module).

> Docblock: Billing Methods methods. Note this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance.

Tables referenced: `care_billing_archive`, `care_billing_bill`, `care_billing_bill_item`, `care_billing_final`, `care_billing_item`, `care_billing_payment`

Properties: `$billingArchive = 'care_billing_archive'`, `$billingBill = 'care_billing_bill'`, `$billItem = 'care_billing_bill_item'`, `$finalBill = 'care_billing_final'`, `$billableItem = 'care_billing_item'`, `$billPayment = 'care_billing_payment'`

| Method | Signature |
|---|---|
| `createBillableItem` | `createBillableItem($testCode, $testName, $testPrice, $testType, $testDiscount)` |
| `listServiceItemsByType` | `listServiceItemsByType($type)` |
| `listServiceItems` | `listServiceItems()` |
| `listServiceItemsByCode` | `listServiceItemsByCode($code)` |
| `updateServiceItem` | `updateServiceItem($itemDescription, $itemCost, $itemDiscount, $itemCode)` |
| `checkFinalBillExist` | `checkFinalBillExist($patient_no)` |
| `listBillsByEncounter` | `listBillsByEncounter($patient_no)` |
| `checkBillExist` | `checkBillExist($patient_no)` |
| `checkBillByBillId` | `checkBillByBillId($billid)` |
| `checkPaymentExist` | `checkPaymentExist($patient_no)` |
| `listPayments` | `listPayments()` |
| `listFinalBills` | `listFinalBills()` |
| `getBilledItemsByEncounter` | `getBilledItemsByEncounter($patientno)` |
| `createBillItem` | `createBillItem($patientno, $labcode, $unitcost, $no_units, $totalamt, $presdatetime)` |
| `createPaymentItem` | `createPaymentItem($patientno,$receipt_no,$presdatetime,$amtcash,$chkno,$amtcheque,$cdno,$amtcc,$totalamount)` |
| `createBill` | `createBill($patientno,$presdatetime,$totalamt,$outstanding)` |
| `createFinalBill` | `createFinalBill($patientno, $final_bill_no, $presdate, $totalbill,$discount, $paidamt,$amtdue,$currentamt)` |
| `listCurrentPayments` | `listCurrentPayments($patient_no)` |
| `listCurrentPaymentsByRecipeNr` | `listCurrentPaymentsByRecipeNr($receiptid)` |
| `billAmountPaymentbyEncounter` | `billAmountPaymentbyEncounter($patientno)` |
| `billAmountByEncounter` | `billAmountByEncounter($patientno)` |
| `listCurrentBills` | `listCurrentBills($patient_no)` |
| `listAllBills` | `listAllBills()` |

#### Insurance

`class Insurance extends Core` — `include/care_api_classes/class_insurance.php:16`

Insurance companies/coverage types.

> Docblock: Insurance methods. Note this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance

Tables referenced: `care_class_insurance`, `care_insurance_firm`

Properties: `$tb_class = 'care_class_insurance'`, `$tb_insurance = 'care_insurance_firm'`, `$result`, `$row`, `$firm_id`, `$buffer`, `$sql`, `$ok`, `$fld_insurance = array( 'firm_id', 'name', 'iso_country_id', 'sub_area', 'type_nr', 'addr', 'addr`

| Method | Signature |
|---|---|
| `__construct` | `__construct($firm_id='')` |
| `setFirmID` | `setFirmID($firm_id='')` |
| `_internResolveFirmID` | `_internResolveFirmID($firm_id='')` |
| `_useInsurance` | `_useInsurance()` |
| `getInsuranceClassInfoObject` | `getInsuranceClassInfoObject($items='class_nr,class_id,name,LD_var AS "LD_var", description,status,history')` |
| `getInsuranceClassInfoArray` | `getInsuranceClassInfoArray($items='class_nr,class_id,name,LD_var AS "LD_var", description,status,history')` |
| `Firm_exists` | `Firm_exists($firm_id='')` |
| `FirmIDExists` | `FirmIDExists($firm_id)` |
| `getUseFrequency` | `getUseFrequency($firm_id='')` |
| `updateUseFrequency` | `updateUseFrequency($firm_id='',$step=1)` |
| `getFirmName` | `getFirmName($firm_id)` |
| `getFirmInfo` | `getFirmInfo($firm_id)` |
| `saveFirmInfoFromArray` | `saveFirmInfoFromArray(&$data)` |
| `updateFirmInfoFromArray` | `updateFirmInfoFromArray($nr,&$data)` |
| `getAllActiveFirmsInfo` | `getAllActiveFirmsInfo($sortby='name')` |
| `getLimitActiveFirmsInfo` | `getLimitActiveFirmsInfo($len=30,$so=0,$sortby='name',$sortdir='ASC')` |
| `countAllActiveFirms` | `countAllActiveFirms()` |
| `searchActiveFirm` | `searchActiveFirm($key)` |
| `searchLimitActiveFirm` | `searchLimitActiveFirm($key,$len=30,$so=0,$oitem='name',$odir='ASC')` |
| `searchCountActiveFirm` | `searchCountActiveFirm($key)` |

#### PersonInsurance

`class PersonInsurance extends Insurance` — `include/care_api_classes/class_insurance.php:492`

A person's insurance membership (extends Insurance).

> Docblock: Personinsurance methods. Note this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance

Tables referenced: `care_person_insurance`

Properties: `$tb_person_insurance = 'care_person_insurance'`, `$pid`

| Method | Signature |
|---|---|
| `__construct` | `__construct($pid=0)` |
| `setPID` | `setPID($pid)` |
| `internResolvePID` | `internResolvePID($pid)` |
| `updateDataFromArray` | `updateDataFromArray(&$array,$item_nr='', $isnum = true)` |
| `insertDataFromArray` | `insertDataFromArray(&$array)` |
| `getPersonInsuranceObject` | `getPersonInsuranceObject($pid='')` |
| `getInsuranceClassInfo` | `getInsuranceClassInfo($class_nr)` |

### 5.9 Tanzania (TZ) modules

#### Insurance_tz

`class Insurance_tz extends Core` — `include/care_api_classes/class_tz_insurance.php:16`

Tanzania insurance (NHIF etc.) — TZ module class.

> Docblock: Insurance methods for tanzania (the product-module is completely rewritten by Alexander Irro) Note this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance

Tables referenced: `care_tz_company`

Properties: `$tbl_company = 'care_tz_company'`, `$tbl_temp = "tmp_search_results"`, `$fields_tbl_company = array('id','name','contact','email', 'phone_code', 'phone_nr', 'po_box', 'city',`, `$result`, `$rs_fuzziness`, `$pid`

| Method | Signature |
|---|---|
| `__construct` | `__construct()` |
| `CheckForValidContract` | `CheckForValidContract($PID,$timestamp=0,$company_id=0)` |
| `GetCompanyIDFromContract` | `GetCompanyIDFromContract($contract)` |
| `GetCompanyFromPID` | `GetCompanyFromPID($PID)` |
| `GetCompanyFromParent` | `GetCompanyFromParent($parent,$start)` |
| `GetAllInsurancesAsArray` | `GetAllInsurancesAsArray($JUST_CONTRACTED=FALSE,$hide_flag=FALSE)` |
| `GetContractsForCompanyAsArray` | `GetContractsForCompanyAsArray($company_id)` |
| `GetContractMemberFromTimestamp` | `GetContractMemberFromTimestamp($PID, $time)` |
| `GetActualContractForCompanyAsArray` | `GetActualContractForCompanyAsArray($company_id)` |
| `GetContractForCompanyAsArray` | `GetContractForCompanyAsArray($company_id)` |
| `GetContractsByIDAsArray` | `GetContractsByIDAsArray($contract_id)` |
| `GetInsuranceTypesAsArray` | `GetInsuranceTypesAsArray()` |
| `GetInsuranceTypeAsArray` | `GetInsuranceTypeAsArray($id)` |
| `GetInsuranceAsArray` | `GetInsuranceAsArray($id)` |
| `GetPlanForPID` | `GetPlanForPID($pid)` |
| `GetInsuranceIDByCompanyID` | `GetInsuranceIDByCompanyID($id)` |
| `CreateInsuranceRoot` | `CreateInsuranceRoot($id)` |
| `CreateInsuranceContract` | `CreateInsuranceContract($company_id, $plan, $start, $end)` |
| `RenewContractMembers` | `RenewContractMembers($new_id, $old_id, $company_id)` |
| `GetInsuranceContractsAsArray` | `GetInsuranceContractsAsArray($id,$timestamp,$guilty=0)` |
| `GetMembersOfContractID` | `GetMembersOfContractID($id)` |
| `InsertNewInsuranceCompany` | `InsertNewInsuranceCompany($dataarray)` |
| `UpdateInsuranceCompany` | `UpdateInsuranceCompany($dataarray)` |
| `UpdateInsuranceType` | `UpdateInsuranceType($dataarray)` |
| `InsertInsuranceType` | `InsertInsuranceType($dataarray)` |
| `ConcludeContractForPID` | `ConcludeContractForPID($pid, $parent, $company_id, $startup_subtraction, $plan, $companycredit)` |
| `UpdateContractsArray` | `UpdateContractsArray($dataarray)` |
| `CancelContractForPID` | `CancelContractForPID($id)` |
| `EnableContractForPID` | `EnableContractForPID($id)` |
| `EnablePaymentForContract` | `EnablePaymentForContract($id)` |
| `CancelPaymentForContract` | `CancelPaymentForContract($id)` |
| `SetContractPlanForPID` | `SetContractPlanForPID($id,$value)` |
| `SetContractStartupsubstractionForPID` | `SetContractStartupsubstractionForPID($id,$value)` |
| `ShowListOfContractedMembers` | `ShowListOfContractedMembers($company_id)` |
| `ShowInsuranceList` | `ShowInsuranceList($mode,$SHOWALL)` |
| `ShowMemberBillsOfContract` | `ShowMemberBillsOfContract($contract_id, $show_company_info)` |
| `CalculateSummaryForInsuranceId` | `CalculateSummaryForInsuranceId($insurance_id)` |
| `ShowContractsOfCompany` | `ShowContractsOfCompany($company_id)` |
| `ReportContractsOfCompany` | `ReportContractsOfCompany($company_id)` |
| `CheckCurrentContractValidity` | `CheckCurrentContractValidity($company_id)` |
| `CheckContractValidity` | `CheckContractValidity($company_id, $start_date, $end_date)` |
| `NewContractForm` | `NewContractForm($company_id)` |
| `ShowInsuranceTypesList` | `ShowInsuranceTypesList()` |
| `ShowInsuranceTypesDropDown` | `ShowInsuranceTypesDropDown($name,$selected,$FLAG)` |
| `ShowInsuranceHeadline` | `ShowInsuranceHeadline($company_id)` |
| `ShowInsurancesDropDown` | `ShowInsurancesDropDown($name,$selected)` |
| `ShowMemberForms` | `ShowMemberForms($array)` |
| `ShowAllInsurancesForQuotatuion` | `ShowAllInsurancesForQuotatuion()` |
| `getPlanOfContractAsString` | `getPlanOfContractAsString($contract_id)` |
| `GetPlanOfCompanyIDAsString` | `GetPlanOfCompanyIDAsString($company_id)` |
| `is_company_just_invoiced` | `is_company_just_invoiced($company_id)` |
| `is_poor_people_company` | `is_poor_people_company($company_id)` |
| `is_patient_insured` | `is_patient_insured($pid)` |
| `GetName_insurance_from_pid` | `GetName_insurance_from_pid($pid)` |
| `GetName_insurance_from_id` | `GetName_insurance_from_id($id)` |
| `is_contract_cancelled` | `is_contract_cancelled($pid)` |
| `allocatePrescriptionsToinsurance` | `allocatePrescriptionsToinsurance($bill_number, $prescriptions_nr, $insurance_payment,$insurance_id)` |
| `allocateLaboratoryItemsToinsurance` | `allocateLaboratoryItemsToinsurance($bill_number, $labtest_nr, $insurance_payment,$insurance_id)` |
| `allocateRadiologyItemsToinsurance` | `allocateRadiologyItemsToinsurance($bill_number,$radtest_nr, $insurance_payment,$insurance_id)` |
| `GetNumberOfMembers` | `GetNumberOfMembers($company_id,$year=0)` |
| `GetCompanylistWithValidContracts` | `GetCompanylistWithValidContracts()` |
| `GetMaximumCeilingForCompany` | `GetMaximumCeilingForCompany($company_id, $year)` |
| `GetUsedAmountForCompany` | `GetUsedAmountForCompany($company_id, $year)` |
| `GetMembersOfCompany` | `GetMembersOfCompany($company_id, $year)` |
| `Display_Header` | `Display_Header($Title)` |
| `Display_Headline` | `Display_Headline($Headline, $Help_file, $Help_Tag)` |
| `Display_Footer` | `Display_Footer($Headline, $Help_file, $Help_Tag)` |
| `Display_Credits` | `Display_Credits()` |

#### selianreport

`class selianreport extends report` — `include/care_api_classes/class_tz_reporting.php:32`

Tanzania (Selian) reporting queries.

> Docblock: Class and its members..

Tables referenced: `care_person`, `care_tz_diagnosis`, `care_tz_insurance`

Instantiates/calls: `Bill`, `report`

| Method | Signature |
|---|---|
| `class_selianreport` | `class_selianreport()` |
| `GetPIDOfLaspedContract` | `GetPIDOfLaspedContract($days='')` |
| `Display_OPD_Diagnostic` | `Display_OPD_Diagnostic($start,$end)` |
| `Display_OPD_ICD10` | `Display_OPD_ICD10($start_timeframe,$end_timeframe)` |
| `Display_OPD_Diagnostic_month` | `Display_OPD_Diagnostic_month($start, $end)` |
| `Display_OPD_Summary` | `Display_OPD_Summary($start,$end)` |
| `GetAllLaboratorySections` | `GetAllLaboratorySections()` |
| `Display_Billing_Summary` | `Display_Billing_Summary()` |
| `DisplayBillingTableHead` | `DisplayBillingTableHead()` |
| `DisplayCashBillingTableHead` | `DisplayCashBillingTableHead($admission)` |
| `DisplayCashReceiptsTableHead` | `DisplayCashReceiptsTableHead($admission)` |
| `DisplayInsuranceBillingTableHead` | `DisplayInsuranceBillingTableHead($admission)` |
| `DisplayInsuranceCompanyBillingTableHead` | `DisplayInsuranceCompanyBillingTableHead($insurance_id,$admission)` |
| `DisplayCompaniesBillingTableHead` | `DisplayCompaniesBillingTableHead($admission)` |
| `DisplayPendingQuotationsTableHead` | `DisplayPendingQuotationsTableHead($admission,$pricelist)` |
| `DisplayDeletedQuotationsTableHead` | `DisplayDeletedQuotationsTableHead($pricelist)` |
| `DisplayPrepaidFinancialTableHead` | `DisplayPrepaidFinancialTableHead()` |
| `DisplayDentalPrepaidFinancialTableHead` | `DisplayDentalPrepaidFinancialTableHead()` |
| `DisplayARVBillingTableHead` | `DisplayARVBillingTableHead()` |
| `DisplayTBBillingTableHead` | `DisplayTBBillingTableHead()` |
| `_get_requested_day` | `_get_requested_day($start_time_frame, $day)` |
| `_get_amount_of` | `_get_amount_of($start_timeframe,$day,$filter,$total_summary)` |
| `_get_cash_amount_of` | `_get_cash_amount_of($start_timeframe,$day,$filter,$total_summary)` |
| `_get_insurance_amount_of` | `_get_insurance_amount_of($start_timeframe,$day,$filter,$total_summary)` |
| `_get_arv_amount_of` | `_get_arv_amount_of($start_timeframe,$day,$encounternr,$filter,$total_summary)` |
| `_get_bill_amount_of` | `_get_bill_amount_of($start_timeframe,$admission,$day,$billnr,$filter,$total_summary)` |
| `_get_prepaid_amount_of` | `_get_prepaid_amount_of($start_timeframe,$day,$insuranceid,$filter,$total_summary)` |
| `_get_insurance_company_amount_of` | `_get_insurance_company_amount_of($start_timeframe,$day,$encounternr,$insuranceid,$filter,$total_summary)` |
| `_get_insurance_company_total` | `_get_insurance_company_total($start_timeframe,$day,$insuranceid,$filter,$total_summary)` |
| `_get_dental_prepaid_amount_of` | `_get_dental_prepaid_amount_of($start_timeframe,$day,$insuranceid,$filter,$total_summary)` |
| `_get_advance_amount_of` | `_get_advance_amount_of($start_timeframe,$day,$filter,$total_summary)` |
| `_get_bill_advance_amount_of` | `_get_bill_advance_amount_of($start_timeframe,$admission,$day,$billnr,$filter,$total_summary)` |
| `_get_insurance_company_advance_amount` | `_get_insurance_company_advance_amount($start_timeframe,$day,$encounternr,$insuranceid,$total_summary)` |
| `_get_insurance_company_advance_total` | `_get_insurance_company_advance_total($start_timeframe,$day,$insuranceid,$total_summary)` |
| `_get_pending_amount_of` | `_get_pending_amount_of($start_timeframe,$day,$filter,$pricelist,$total_summary)` |
| `_Create_financial_tmp_master_table` | `_Create_financial_tmp_master_table($start_timeframe,$end_timeframe)` |
| `_Create_Cash_financial_tmp_master_table` | `_Create_Cash_financial_tmp_master_table($start_timeframe,$end_timeframe, $admission)` |
| `_Create_Cash_receipts_tmp_master_table` | `_Create_Cash_receipts_tmp_master_table($start_timeframe,$end_timeframe, $admission)` |
| `_Create_insurance_financial_tmp_master_table` | `_Create_insurance_financial_tmp_master_table($start_timeframe,$end_timeframe, $admission)` |
| `_Create_prepaid_tmp_master_table` | `_Create_prepaid_tmp_master_table($start_timeframe,$end_timeframe)` |
| `_Create_art_financial_tmp_master_table` | `_Create_art_financial_tmp_master_table($start_timeframe,$end_timeframe)` |
| `_Create_tb_financial_tmp_master_table` | `_Create_tb_financial_tmp_master_table($start_timeframe,$end_timeframe)` |
| `_Create_pending_quotations_tmp_master_table` | `_Create_pending_quotations_tmp_master_table($start_timeframe,$end_timeframe,$admission)` |
| `_Create_deleted_quotations_tmp_master_table` | `_Create_deleted_quotations_tmp_master_table($start_timeframe,$end_timeframe)` |
| `DisplayBillingTestSummary` | `DisplayBillingTestSummary($start_timeframe, $end_timeframe)` |
| `DisplayBillingResultRows` | `DisplayBillingResultRows($start_timeframe, $end_timeframe)` |
| `DisplayCashBillingTestSummary` | `DisplayCashBillingTestSummary($start_timeframe, $end_timeframe, $admission)` |
| `DisplayCashBillingResultRows` | `DisplayCashBillingResultRows($start_timeframe, $end_timeframe)` |
| `DisplayCashReceiptsTestSummary` | `DisplayCashReceiptsTestSummary($start_timeframe, $end_timeframe, $admission)` |
| `DisplayCashReceiptsRows` | `DisplayCashReceiptsRows()` |
| `DisplayInsuranceBillingTestSummary` | `DisplayInsuranceBillingTestSummary($start_timeframe, $end_timeframe, $admission)` |
| `DisplayInsuranceBillingResultRows` | `DisplayInsuranceBillingResultRows($start_timeframe, $end_timeframe)` |
| `DisplayInsuranceCompanyTestSummary` | `DisplayInsuranceCompanyTestSummary($start_timeframe, $end_timeframe, $insuranceid, $admission)` |
| `DisplayInsuranceCompanyResultRows` | `DisplayInsuranceCompanyResultRows($start_timeframe, $end_timeframe , $insurance_id)` |
| `DisplayCompaniesBillingTestSummary` | `DisplayCompaniesBillingTestSummary($start_timeframe, $end_timeframe, $admission)` |
| `DisplayCompaniesBillingResultRows` | `DisplayCompaniesBillingResultRows($start_timeframe, $end_timeframe, $admission)` |
| `DisplayPrepaidBillingTestSummary` | `DisplayPrepaidBillingTestSummary($start_timeframe, $end_timeframe)` |
| `DisplayPrepaidBillingResultRows` | `DisplayPrepaidBillingResultRows($start_timeframe, $end_timeframe)` |
| `DisplayDentalPrepaidBillingTestSummary` | `DisplayDentalPrepaidBillingTestSummary($start_timeframe, $end_timeframe)` |
| `DisplayDentalPrepaidBillingResultRows` | `DisplayDentalPrepaidBillingResultRows($start_timeframe, $end_timeframe)` |
| `DisplayARVBillingTestSummary` | `DisplayARVBillingTestSummary($start_timeframe, $end_timeframe)` |
| `DisplayTBBillingTestSummary` | `DisplayTBBillingTestSummary($start_timeframe, $end_timeframe)` |
| `DisplayTBBillingResultRows` | `DisplayTBBillingResultRows($start_timeframe, $end_timeframe)` |
| `DisplayPendingQuotationsSummary` | `DisplayPendingQuotationsSummary($start_timeframe, $end_timeframe,$admission,$pricelist)` |
| `DisplayPendingQuotationsResultRows` | `DisplayPendingQuotationsResultRows($start_timeframe, $end_timeframe)` |
| `GetDeletedQuotations` | `GetDeletedQuotations()` |
| `DisplayDeletedQuotationsSummary` | `DisplayDeletedQuotationsSummary($start_timeframe, $end_timeframe,$pricelist)` |
| `DisplayDeletedQuotationsResultRows` | `DisplayDeletedQuotationsResultRows()` |
| `DisplayCompanyTableHead` | `DisplayCompanyTableHead()` |
| `DisplayCompanyTestSummary` | `DisplayCompanyTestSummary($start_timeframe, $end_timeframe)` |
| `DisplayCompanyResultRows` | `DisplayCompanyResultRows($start_timeframe, $end_timeframe)` |
| `Get_Visits_Count` | `Get_Visits_Count()` |
| `Get_FirstTime_Reg_Count` | `Get_FirstTime_Reg_Count()` |
| `Get_New_Reg_Count` | `Get_New_Reg_Count()` |
| `Get_Return_Reg_Count` | `Get_Return_Reg_Count()` |
| `DisplayPharmacyTableHead` | `DisplayPharmacyTableHead($class,$admission,$bill)` |
| `DisplayServicesTableHead` | `DisplayServicesTableHead($class,$admission,$bill)` |
| `DisplayLaboratoryTableHead` | `DisplayLaboratoryTableHead($admission)` |
| `DisplayServiceTableHead` | `DisplayServiceTableHead($admission,$bill)` |
| `_GetSumOfItemAmount` | `_GetSumOfItemAmount($item_number)` |
| `_GetTotalSumOfItems` | `_GetTotalSumOfItems($class)` |
| `_GetTotalSumOfItemAmount` | `_GetTotalSumOfItemAmount($item_number)` |
| `DisplayPharmacyResultRows` | `DisplayPharmacyResultRows($start_timeframe, $end_timeframe, $p_class, $admission, $bill)` |
| `DisplayLaboratoryResultRows` | `DisplayLaboratoryResultRows($start_timeframe, $end_timeframe, $admission, $bill)` |
| `DisplayServiceResultRows` | `DisplayServiceResultRows($start_timeframe, $end_timeframe, $admission, $bill)` |
| `SetReportingLink_OPDAdmission` | `SetReportingLink_OPDAdmission($tbl1,$tbl1_key,$tbl1_key1, $tbl2,$tbl2_key,$tbl2_key1)` |
| `SetReportingLink_Admissions` | `SetReportingLink_Admissions($tbl1, $tbl1_key, $tbl1_key1, $tbl2, $tbl2_key, $start, $end, $admission)` |
| `Detailed_Revenue` | `Detailed_Revenue($date_from,$date_to,$company,$admission,$in_out_patient)` |

#### Stock_tz

`class Stock_tz extends Product` — `include/care_api_classes/class_tz_stock.php:17`

Tanzania stock/inventory module class.

> Docblock: Stock methods for tanzania (the product-module is completely rewritten by Alexander Irro) Note this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance

Properties: `$test`, `$arr_nice_factor = array()`, `$arr_keywords = array()`, `$arr_tbl_col_content = array()`, `$avg_levensthein = 0`, `$arr_levenshtein = array()`, `$nice_factor = 0`, `$nice = 0`, `$EXACT_MATCH = FALSE`, `$rs_tbl = null`, `$row_elem = null`, `$rs = null`, `$elem = null`

| Method | Signature |
|---|---|
| `Stock_tz` | `Stock_tz()` |
| `get_order_array_search_results` | `get_order_array_search_results($keyword, $supplier)` |
| `get_all_order_items` | `get_all_order_items($supplier)` |
| `get_order_description` | `get_order_description($Supplier_item_id1)` |
| `get_stock_suppliers` | `get_stock_suppliers()` |
| `get_all_stock_amounts` | `get_all_stock_amounts($orderby, $purchasing_class='all')` |
| `get_stock_amounts_of_drugsandservices_id` | `get_stock_amounts_of_drugsandservices_id($drugsandservices_id)` |
| `get_pending_transfers` | `get_pending_transfers()` |
| `transfer_insert_into_stock` | `transfer_insert_into_stock($id)` |
| `transfer_update` | `transfer_update($id,$newdrugid,$amount)` |
| `transfer_cancel` | `transfer_cancel($id)` |
| `create_new_transfer` | `create_new_transfer($Drugsandservices_id, $Transfer_from, $Transfer_to)` |
| `get_all_stocks` | `get_all_stocks()` |
| `get_all_stocktypes` | `get_all_stocktypes()` |
| `stock_update` | `stock_update($id, $description, $type, $trigger)` |

### 5.10 Communication / reporting

#### Comm

`class Comm extends Core` — `include/care_api_classes/class_comm.php:18`

Internal communication/messages (intranet email).

> Docblock: Communication, Phone, beeper information methods. Note this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance.

Tables referenced: `care_phone`

Properties: `$tb_phone = 'care_phone'`, `$fld_phone = array('item_nr', 'title', 'name', 'vorname', 'pid', 'personell_nr', 'dept_nr', '`

| Method | Signature |
|---|---|
| `__construct` | `__construct()` |
| `DeptInfoExists` | `DeptInfoExists($dept_nr,$retinfo=FALSE)` |
| `DeptInfo` | `DeptInfo($dept_nr)` |
| `getData` | `getData($nr=0,$fields='*')` |
| `deleteData` | `deleteData($nr=0)` |

#### News

`class News extends Core` — `include/care_api_classes/class_news.php:16`

Intranet news items.

> Docblock: News methods. Note this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance

Tables referenced: `care_news_article`

Properties: `$tb = 'care_news_article'`, `$result`, `$row`, `$buffer`, `$headnrs = array()`

| Method | Signature |
|---|---|
| `__construct` | `__construct()` |
| `getItem` | `getItem($nr=0,$item='')` |
| `getTitle` | `getTitle($nr=0)` |
| `getPreface` | `getPreface($nr=0)` |
| `getBody` | `getBody($nr)` |
| `getAuthor` | `getAuthor($nr)` |
| `getPublishDate` | `getPublishDate($nr)` |
| `getSubmitDate` | `getSubmitDate($nr)` |
| `getPicMime` | `getPicMime($nr)` |
| `getNews` | `getNews($nr)` |
| `getHeadlinesPreview` | `getHeadlinesPreview($dept_nr=0,$count)` |
| `getArchiveList` | `getArchiveList($dept_nr=0,&$heads)` |
| `getList` | `getList($dept_nr=0)` |
| `getShortPreviewList` | `getShortPreviewList($dept_nr=0)` |
| `saveNews` | `saveNews($dept_nr=0, &$news)` |

#### report

`class report extends core` — `include/care_api_classes/class_report.php:25`

Reporting queries (legacy lowercase class name).

> Docblock: Class and its members..

Tables referenced: `care_encounter`, `care_person`, `care_tz_insurance`

Properties: `$tmp_tbl_name = "rep_tbl"`, `$sql = ""`

| Method | Signature |
|---|---|
| `__construct` | `__construct()` |
| `_SetColumnNamesAsString` | `_SetColumnNamesAsString($tbl_name,$arr_fields)` |
| `_isTemporaryTable` | `_isTemporaryTable($tbl)` |
| `_DropOutNotAllowedFields` | `_DropOutNotAllowedFields($t, $f)` |
| `_ColumnNames` | `_ColumnNames()` |
| `DisconnectReportingTable` | `DisconnectReportingTable($tbl='')` |
| `SetReportingTable` | `SetReportingTable($tbl='')` |
| `GetFieldnames` | `GetFieldnames($tbl='')` |
| `GetPrimaryIndexField` | `GetPrimaryIndexField($tbl='')` |
| `is_primary_index` | `is_primary_index($tbl,$keyfiled)` |
| `SetReportingLink` | `SetReportingLink($tbl1,$tbl1_key, $tbl2,$tbl2_key)` |
| `RowCount` | `RowCount($tbl)` |
| `GroupBy` | `GroupBy($table,$field)` |
| `TMP_GroupBy` | `TMP_GroupBy($table,$field)` |

### 5.11 GUI / Templates

#### GuiInputPerson

`class GuiInputPerson` — `include/care_api_classes/class_gui_input_person.php:28`

GUI: person input form rendering.

Tables referenced: `care_person`

Instantiates/calls: `Address`, `DHTML_Calendar`, `GlobalConfig`, `Image`, `Person`, `PersonInsurance`, `smarty_care`

Properties: `$langfiles = array('emr.php', 'person.php', 'date_time.php', 'aufnahme.php')`, `$default_photo_path = 'uploads/photos/registration'`, `$thisfile = ''`, `$pid = 0`, `$toggle = 0`, `$error_fontcolor = '#ff0000'`, `$pretext = ''`, `$posttext = ''`, `$displayfile = ''`, `$smarty`, `$bReturnOnly = FALSE`

| Method | Signature |
|---|---|
| `__construct` | `__construct($filename = '')` |
| `setPID` | `setPID($pid=0)` |
| `setDisplayFile` | `setDisplayFile($fn='')` |
| `createTR` | `createTR($error_handler, $input_name, $ld_text, $input_val, $colspan = 1, $input_size = 35,$red=FALSE)` |
| `display` | `display()` |
| `create` | `create()` |

#### GuiPersonShow

`class GuiPersonShow` — `include/care_api_classes/class_gui_person_show.php:20`

GUI: person display rendering.

Instantiates/calls: `GlobalConfig`, `Person`, `PersonInsurance`, `smarty_care`

Properties: `$langfiles = array('prompt.php','person.php','aufnahme.php')`, `$fallbackfile = ''`, `$default_photo_path = 'uploads/photos/registration'`, `$photo_filename = 'nopic'`, `$thisfile = ''`, `$pid = 0`, `$pretext = ''`, `$posttext = ''`, `$current_encounter = 0`, `$data = array()`, `$data_obj`, `$person_obj`, `$is_loaded`, `$bReturnOnly = FALSE`, `$smarty`

| Method | Signature |
|---|---|
| `__construct` | `__construct($pid=0, $filename='', $fallbackfile='')` |
| `setFallbackFile` | `setFallbackFile($target)` |
| `setPID` | `setPID($nr)` |
| `DeathDate` | `DeathDate()` |
| `CurrentEncounter` | `CurrentEncounter()` |
| `_load` | `_load()` |
| `createTR` | `createTR($ld_text, $input_val, $colspan = 1, $vidata = FALSE)` |
| `display` | `display($pid=0)` |
| `create` | `create()` |

#### GuiSearchPerson

`class GuiSearchPerson` — `include/care_api_classes/class_gui_search_person.php:26`

GUI: person search form/results rendering.

Instantiates/calls: `GlobalConfig`, `Paginator`, `Person`, `smarty_care`

Properties: `$max_block_rows = 30`, `$show_firstname_controller = TRUE`, `$show_sqlquery = FALSE`, `$auto_show_bynumeric = FALSE`, `$auto_show_byalphanumeric = FALSE`, `$langfile = array( 'aufnahme.php', 'personell.php')`, `$toggle = 0`, `$mode = ''`, `$searchmask_bgcolor = '#f3f3f3'`, `$entry_block_bgcolor = '#fff3f3'`, `$entry_border_bgcolor = '#66ee66'`, `$entry_body_bgcolor = '#ffffff'`, `$searchkey = ''`, `$targetappend = ''`, `$pretext = ''`, `$posttext = ''`, `$script_vars = array()`, `$showtips = TRUE`, `$closefile = 'main/startframe.php'`, `$thisfile = ''`, `$cancelfile = 'main/startframe.php'`, `$targetfile = ''`, `$searchfile = ''`, `$smarty`, `$bReturnOnly = FALSE`

| Method | Signature |
|---|---|
| `__construct` | `__construct($target='',$filename='',$cancelfile='')` |
| `setTargetFile` | `setTargetFile($target)` |
| `setThisFile` | `setThisFile($target)` |
| `setSearchFile` | `setSearchFile($target)` |
| `setCancelFile` | `setCancelFile($target)` |
| `appendTargetUrl` | `appendTargetUrl($str)` |
| `setPrompt` | `setPrompt($str)` |
| `display` | `display($skey='')` |
| `create` | `create($skey='')` |

#### smarty_care

`class smarty_care extends Smarty` — `gui/smarty_template/smarty_care.class.php:16`

Care2X Smarty wrapper: template dirs per module, assign/display helpers. Instantiate with module name, e.g. new smarty_care('nursing').

Instantiates/calls: `GlobalConfig`

Properties: `$bInitGUI = TRUE`, `$bShowCopyright = TRUE`, `$bLoadJS = TRUE`, `$templatedir`, `$default_template = 'default'`, `$sDocRoot`, `$templateCache`, `$root_path`, `$LDCloseAlt`, `$cfg`, `$lang`, `$pgt`, `$debug`

| Method | Signature |
|---|---|
| `__construct` | `__construct($dirname, $bInit = TRUE, $bShowCopy = TRUE, $bLoadJS = TRUE)` |
| `InitializeGUI` | `InitializeGUI()` |
| `Copyright` | `Copyright()` |
| `PageTime` | `PageTime()` |

#### Template

`class Template` — `include/care_api_classes/class_template.php:13`

Legacy template helper (pre-Smarty).

> Docblock: Template methods. Note this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance.

Properties: `$filename`, `$template`, `$default_path = 'gui/html_template/'`, `$default_theme = 'default'`, `$tp_dirs = array()`, `$tp_root`, `$tp_path`, `$tp_main_path`, `$tp_theme`

| Method | Signature |
|---|---|
| `__construct` | `__construct($root='./',$path='',$theme='default')` |
| `setPath` | `setPath($path='')` |
| `setTheme` | `setTheme($theme='')` |
| `useMainPath` | `useMainPath()` |
| `_getTemplates` | `_getTemplates()` |
| `load` | `load($tp_fn)` |
| `createSelectForm` | `createSelectForm($curr_theme)` |
| `createRadioSelect` | `createRadioSelect($name,$curr_theme)` |
| `getTemplateList` | `getTemplateList()` |
| `neutralize` | `neutralize(&$str)` |

### 5.12 Modules — Prescription TZ

#### PatientPrescription

`class PatientPrescription extends person implements StockMethod` — `modules/prescription_tz/model/class_prescription_module.php:24`

prescription_tz module: prescribe-to-pending workflow.

> Docblock: *********************** Core class of all prescription work - what is been different handled will be overwritten by interface methods

Tables referenced: `care_tz_drugsandservices`

Instantiates/calls: `smarty_care`

Properties: `$my_druglist_table = 'care_tz_drugsandservices'`, `$encounter_nr`, `$pid`, `$root_path = ''`, `$top_dir`, `$debug`, `$lang_tables = array('aufnahme.php','pharmacy.php')`, `$weberp_obj`, `$arr_purchasing_class_filter = array('supplies','supplies_laboratory')`, `$tpd = 10`, `$d = 120`

| Method | Signature |
|---|---|
| `__construct` | `__construct($encounter_nr=NULL)` |
| `GetPidFromEncounter` | `GetPidFromEncounter($encounter_nr)` |
| `GetArrayOfAllPurchasingClasses` | `GetArrayOfAllPurchasingClasses()` |
| `GetItemDetailsByID` | `GetItemDetailsByID($item_array)` |
| `GetArticleArray` | `GetArticleArray($cat='')` |
| `ShowPrescriptions` | `ShowPrescriptions()` |
| `CreatePrescription` | `CreatePrescription($task='preselection', $item_array=array())` |
| `SavePrescription` | `SavePrescription($items=array())` |
| `ShowSaveConfirmation` | `ShowSaveConfirmation($result)` |
| `UpdatePrescription` | `UpdatePrescription($item_array=array())` |
| `DeletePrescription` | `DeletePrescription()` |

Non-public: `private gui_init()`

#### PatientPrescriptionWebERP

`class PatientPrescriptionWebERP extends PatientPrescription implements StockMethod` — `modules/prescription_tz/model/class_prescription_module.php:489`

prescription_tz webERP bridge variant.

> Docblock: ****************** Place here the methods what are different to handle when webERP is enabled and add the method declaration to the interface section at the top of this file

| Method | Signature |
|---|---|
| `GetItemDetailsByID` | `GetItemDetailsByID($item_array)` |

### 5.13 Modules — HXP / XML-RPC (bundled IXR)

#### IXR_Base64

`class IXR_Base64` — `modules/hxp/class/xmlrpc/ixr_library.inc.php:641`

Properties: `$data`

| Method | Signature |
|---|---|
| `IXR_Base64` | `IXR_Base64($data)` |
| `getXml` | `getXml()` |

#### IXR_Client

`class IXR_Client` — `modules/hxp/class/xmlrpc/ixr_library.inc.php:461`

Instantiates/calls: `IXR_Error`, `IXR_Message`, `IXR_Request`

Properties: `$server`, `$port`, `$path`, `$useragent`, `$response`, `$message = false`, `$debug = false`, `$error = false`

| Method | Signature |
|---|---|
| `IXR_Client` | `IXR_Client($server, $path = false, $port = 80)` |
| `query` | `query()` |
| `getResponse` | `getResponse()` |
| `isError` | `isError()` |
| `getErrorCode` | `getErrorCode()` |
| `getErrorMessage` | `getErrorMessage()` |

#### IXR_ClientMulticall

`class IXR_ClientMulticall extends IXR_Client` — `modules/hxp/class/xmlrpc/ixr_library.inc.php:797`

Properties: `$calls = array()`

| Method | Signature |
|---|---|
| `IXR_ClientMulticall` | `IXR_ClientMulticall($server, $path = false, $port = 80)` |
| `addCall` | `addCall()` |
| `query` | `query()` |

#### IXR_Date

`class IXR_Date` — `modules/hxp/class/xmlrpc/ixr_library.inc.php:598`

Properties: `$year`, `$month`, `$day`, `$hour`, `$minute`, `$second`

| Method | Signature |
|---|---|
| `IXR_Date` | `IXR_Date($time)` |
| `parseTimestamp` | `parseTimestamp($timestamp)` |
| `parseIso` | `parseIso($iso)` |
| `getIso` | `getIso()` |
| `getXml` | `getXml()` |
| `getTimestamp` | `getTimestamp()` |

#### IXR_Error

`class IXR_Error` — `modules/hxp/class/xmlrpc/ixr_library.inc.php:566`

Properties: `$code`, `$message`

| Method | Signature |
|---|---|
| `IXR_Error` | `IXR_Error($code, $message)` |
| `getXml` | `getXml()` |

#### IXR_IntrospectionServer

`class IXR_IntrospectionServer extends IXR_Server` — `modules/hxp/class/xmlrpc/ixr_library.inc.php:652`

Instantiates/calls: `IXR_Base64`, `IXR_Date`, `IXR_Error`

Properties: `$signatures`, `$help`

| Method | Signature |
|---|---|
| `IXR_IntrospectionServer` | `IXR_IntrospectionServer()` |
| `addCallback` | `addCallback($method, $callback, $args, $help)` |
| `call` | `call($methodname, $args)` |
| `methodSignature` | `methodSignature($method)` |
| `methodHelp` | `methodHelp($method)` |

#### IXR_Message

`class IXR_Message` — `modules/hxp/class/xmlrpc/ixr_library.inc.php:119`

Instantiates/calls: `IXR_Date`

Properties: `$message`, `$messageType`, `$faultCode`, `$faultString`, `$methodName`, `$params`, `$_arraystructs = array()`, `$_arraystructstypes = array()`, `$_currentStructName = array()`, `$_param`, `$_value`, `$_currentTag`, `$_currentTagContents`, `$_parser`

| Method | Signature |
|---|---|
| `IXR_Message` | `IXR_Message($message)` |
| `parse` | `parse()` |
| `tag_open` | `tag_open($parser, $tag, $attr)` |
| `cdata` | `cdata($parser, $cdata)` |
| `tag_close` | `tag_close($parser, $tag)` |

#### IXR_Request

`class IXR_Request` — `modules/hxp/class/xmlrpc/ixr_library.inc.php:430`

Instantiates/calls: `IXR_Value`

Properties: `$method`, `$args`, `$xml`

| Method | Signature |
|---|---|
| `IXR_Request` | `IXR_Request($method, $args)` |
| `getLength` | `getLength()` |
| `getXml` | `getXml()` |

#### IXR_Server

`class IXR_Server` — `modules/hxp/class/xmlrpc/ixr_library.inc.php:274`

Instantiates/calls: `IXR_Error`, `IXR_Message`, `IXR_Value`

Properties: `$data`, `$callbacks = array()`, `$message`, `$capabilities`

| Method | Signature |
|---|---|
| `IXR_Server` | `IXR_Server($callbacks = false, $data = false)` |
| `serve` | `serve($data = false)` |
| `call` | `call($methodname, $args)` |
| `error` | `error($error, $message = false)` |
| `output` | `output($xml)` |
| `hasMethod` | `hasMethod($method)` |
| `setCapabilities` | `setCapabilities()` |
| `getCapabilities` | `getCapabilities($args)` |
| `setCallbacks` | `setCallbacks()` |
| `listMethods` | `listMethods($args)` |
| `multiCall` | `multiCall($methodcalls)` |

#### IXR_Value

`class IXR_Value` — `modules/hxp/class/xmlrpc/ixr_library.inc.php:12`

Properties: `$data`, `$type`

| Method | Signature |
|---|---|
| `IXR_Value` | `IXR_Value($data, $type = false)` |
| `calculateType` | `calculateType()` |
| `getXml` | `getXml()` |
| `isStruct` | `isStruct($array)` |

### 5.14 Installer

#### AcceptText

`class AcceptText extends BaseAction` — `installer/actions/AcceptText.php:8`

Instantiates/calls: `ErrorStack`, `Installer`

Properties: `$file_name`

| Method | Signature |
|---|---|
| `__construct` | `__construct($title, $params)` |
| `perform` | `perform()` |
| `getHTML` | `getHTML($smarty)` |
| `dataSubmitted` | `dataSubmitted()` |

#### ActionSet

`class ActionSet extends BaseSet` — `installer/includes/ActionSet.php:9`

| Method | Signature |
|---|---|
| `__construct` | `__construct()` |

#### AdminPasswordConfirmed

`class AdminPasswordConfirmed extends BaseTest` — `installer/tests/AdminPasswordConfirmed.php:8`

Instantiates/calls: `ErrorStack`

Properties: `$password`, `$confirm`

| Method | Signature |
|---|---|
| `__construct` | `__construct($params)` |
| `prepareParameters` | `prepareParameters()` |
| `perform` | `perform()` |

#### BaseAction

`class BaseAction` — `installer/actions/BaseAction.php:13`

Properties: `$title`, `$result = INSTALLER_ACTION_FAIL`, `$result_message = 'Action not yet ran.'`, `$params`, `$interactive = false`, `$grouping = true`

| Method | Signature |
|---|---|
| `__construct` | `__construct($title, $params)` |
| `perform` | `perform()` |
| `isInteractive` | `isInteractive()` |
| `getHTML` | `getHTML($smarty)` |
| `dataSubmitted` | `dataSubmitted()` |
| `allowGrouping` | `allowGrouping()` |
| `getResult` | `getResult()` |
| `getResultMessage` | `getResultMessage()` |
| `success` | `success()` |
| `getTitle` | `getTitle()` |

#### BaseError

`class BaseError` — `installer/includes/ErrorStack.php:71`

Instantiates/calls: `ErrorStack`

Properties: `$message = ''`, `$level = ERRORSTACK_ERROR`, `$class_name = ''`

| Method | Signature |
|---|---|
| `__construct` | `__construct($message, $level, $class_name)` |
| `toString` | `toString()` |

#### BaseSet

`class BaseSet` — `installer/includes/BaseSet.php:9`

Properties: `$items`, `$type`, `$current_index`, `$errors`

| Method | Signature |
|---|---|
| `__construct` | `__construct($type)` |
| `add` | `add($item)` |
| `removeAt` | `removeAt($index)` |
| `_compressArray` | `_compressArray()` |
| `&get` | `&get()` |
| `reset` | `reset()` |
| `_addError` | `_addError($message)` |
| `getErrors` | `getErrors()` |
| `getErrorsHTML` | `getErrorsHTML()` |
| `clearErrors` | `clearErrors()` |

#### BaseTest

`class BaseTest` — `installer/tests/BaseTest.php:13`

Properties: `$result`, `$result_message`, `$params`

| Method | Signature |
|---|---|
| `__construct` | `__construct($params)` |
| `perform` | `perform()` |
| `getResult` | `getResult()` |
| `getResultMessage` | `getResultMessage()` |
| `success` | `success()` |

#### CreateAdmin

`class CreateAdmin extends SQLAction` — `installer/actions/CreateAdmin.php:7`

Properties: `$admin_user`, `$admin_pass`

| Method | Signature |
|---|---|
| `perform` | `perform()` |
| `prepareParameters` | `prepareParameters()` |

#### CSVOptions

`class CSVOptions extends SQLOptions` — `installer/actions/CSVOptions.php:8`

| Method | Signature |
|---|---|
| `__construct` | `__construct($title, $params)` |
| `perform` | `perform()` |
| `prepareParameters` | `prepareParameters()` |

#### DBVersionOver

`class DBVersionOver extends BaseTest` — `installer/tests/DBVersionOver.php:8`

Instantiates/calls: `ErrorStack`

Properties: `$server`, `$username`, `$password`, `$type`, `$version`

| Method | Signature |
|---|---|
| `__construct` | `__construct($params)` |
| `prepareParameters` | `prepareParameters()` |
| `perform` | `perform()` |

#### DBVersionUnder

`class DBVersionUnder extends BaseTest` — `installer/tests/DBVersionUnder.php:8`

Instantiates/calls: `ErrorStack`

Properties: `$server`, `$username`, `$password`, `$type`, `$version`

| Method | Signature |
|---|---|
| `__construct` | `__construct($params)` |
| `prepareParameters` | `prepareParameters()` |
| `perform` | `perform()` |

#### ErrorStack

`class ErrorStack` — `installer/includes/ErrorStack.php:15`

Instantiates/calls: `BaseError`

| Method | Signature |
|---|---|
| `__construct` | `__construct()` |
| `addError` | `addError($message, $level = ERRORSTACK_ERROR, $class_name = '')` |
| `errorsExist` | `errorsExist()` |
| `levelToString` | `levelToString($level)` |
| `errorsAsHTML` | `errorsAsHTML()` |

#### Field

`class Field` — `installer/includes/Field.php:8`

Instantiates/calls: `Installer`

Properties: `$name`, `$label`, `$type`, `$value`, `$default`, `$completed`

| Method | Signature |
|---|---|
| `__construct` | `__construct($name, $label, $type, $default)` |
| `getHTML` | `getHTML($smarty)` |
| `saveField` | `saveField()` |

#### FieldSet

`class FieldSet extends BaseSet` — `installer/includes/FieldSet.php:9`

| Method | Signature |
|---|---|
| `__construct` | `__construct()` |

#### Installer

`class Installer` — `installer/Installer.php:34`

Web installer entry/orchestration.

Instantiates/calls: `ErrorStack`

| Method | Signature |
|---|---|
| `__construct` | `__construct()` |
| `getTemplatePath` | `static getTemplatePath($template_name)` |
| `getTestPath` | `static getTestPath($class_name)` |
| `getActionPath` | `static getActionPath($class_name)` |

#### InstallerConfig

`class InstallerConfig` — `installer/includes/InstallerConfig.php:8`

Instantiates/calls: `ErrorStack`

Properties: `$file_name = ''`, `$version_file_name = ''`, `$errors`, `$settings`

| Method | Signature |
|---|---|
| `__construct` | `__construct($file_name)` |
| `parse` | `parse()` |
| `parseVersionFile` | `parseVersionFile()` |
| `getErrors` | `getErrors()` |
| `getErrorsHTML` | `getErrorsHTML()` |
| `&getSetting` | `&getSetting($name)` |

#### InstallerEngine

`class InstallerEngine` — `installer/includes/InstallerEngine.php:9`

Instantiates/calls: `ErrorStack`, `Installer`

Properties: `$config`, `$phase`, `$action_title`, `$old_version = FALSE`, `$special_actions = FALSE`

| Method | Signature |
|---|---|
| `__construct` | `__construct($config)` |
| `run` | `run()` |
| `&getSetting` | `&getSetting($name)` |
| `&getField` | `&getField($name)` |
| `previousStep` | `previousStep()` |
| `nextStep` | `nextStep()` |
| `getPhaseName` | `getPhaseName()` |

#### InstallerSmarty

`class InstallerSmarty extends Smarty` — `installer/includes/InstallerSmarty.php:11`

| Method | Signature |
|---|---|
| `__construct` | `__construct()` |

#### PasswordField

`class PasswordField extends Field` — `installer/includes/PasswordField.php:8`

| Method | Signature |
|---|---|
| `__construct` | `__construct($name, $label, $default)` |

#### PHPDBExtension

`class PHPDBExtension extends BaseTest` — `installer/tests/PHPDBExtension.php:9`

Instantiates/calls: `ErrorStack`

Properties: `$type`

| Method | Signature |
|---|---|
| `__construct` | `__construct($params)` |
| `prepareParameters` | `prepareParameters()` |
| `perform` | `perform()` |

#### PHPExtension

`class PHPExtension extends BaseTest` — `installer/tests/PHPExtension.php:9`

Instantiates/calls: `ErrorStack`

| Method | Signature |
|---|---|
| `__construct` | `__construct($params)` |
| `perform` | `perform()` |

#### PHPMagicQuotes

`class PHPMagicQuotes extends BaseTest` — `installer/tests/PHPMagicQuotes.php:8`

Instantiates/calls: `ErrorStack`

Properties: `$desired_state`

| Method | Signature |
|---|---|
| `__construct` | `__construct($params)` |
| `perform` | `perform()` |

#### PHPMemory

`class PHPMemory extends BaseTest` — `installer/tests/PHPMemory.php:8`

Instantiates/calls: `ErrorStack`

| Method | Signature |
|---|---|
| `__construct` | `__construct($params)` |
| `perform` | `perform()` |
| `return_bytes` | `return_bytes($val)` |

#### PHPRegisterGlobals

`class PHPRegisterGlobals extends BaseTest` — `installer/tests/PHPRegisterGlobals.php:8`

Instantiates/calls: `ErrorStack`

Properties: `$desired_state`

| Method | Signature |
|---|---|
| `__construct` | `__construct($params)` |
| `perform` | `perform()` |

#### PHPVersionOver

`class PHPVersionOver extends BaseTest` — `installer/tests/PHPVersionOver.php:8`

Instantiates/calls: `ErrorStack`

| Method | Signature |
|---|---|
| `__construct` | `__construct($params)` |
| `perform` | `perform()` |

#### PHPVersionUnder

`class PHPVersionUnder extends BaseTest` — `installer/tests/PHPVersionUnder.php:8`

Instantiates/calls: `ErrorStack`

| Method | Signature |
|---|---|
| `__construct` | `__construct($params)` |
| `perform` | `perform()` |

#### RenameFile

`class RenameFile extends BaseAction` — `installer/actions/RenameFile.php:7`

Instantiates/calls: `ReplaceString_Replacement`

Properties: `$file_list`, `$message`

| Method | Signature |
|---|---|
| `__construct` | `__construct($title, $params)` |
| `perform` | `perform()` |
| `prepareParameters` | `prepareParameters()` |

#### ReplaceString

`class ReplaceString extends BaseAction` — `installer/actions/ReplaceString.php:9`

Instantiates/calls: `ReplaceString_Replacement`

Properties: `$file_list`, `$replacements`, `$message`

| Method | Signature |
|---|---|
| `__construct` | `__construct($title, $params)` |
| `perform` | `perform()` |
| `getReplacementArrays` | `getReplacementArrays()` |
| `prepareParameters` | `prepareParameters()` |

#### ReplaceString_Replacement

`class ReplaceString_Replacement` — `installer/actions/ReplaceString.php:117`

Properties: `$marker`, `$field`, `$string`, `$value`

| Method | Signature |
|---|---|
| `ReplaceString_Replacement` | `ReplaceString_Replacement($marker, $field = '', $string = '')` |
| `setupReplacement` | `setupReplacement()` |
| `getReplacement` | `getReplacement()` |

#### SelectField

`class SelectField extends Field` — `installer/includes/SelectField.php:8`

Properties: `$options`, `$values`

| Method | Signature |
|---|---|
| `__construct` | `__construct($name, $label, $options, $values, $default)` |

#### SeparatorField

`class SeparatorField extends Field` — `installer/includes/SeparatorField.php:8`

| Method | Signature |
|---|---|
| `__construct` | `__construct($label)` |

#### SQLAction

`class SQLAction extends BaseAction` — `installer/actions/SQLAction.php:14`

Properties: `$server`, `$username`, `$password`, `$type`, `$db_name`

| Method | Signature |
|---|---|
| `__construct` | `__construct($title, $params)` |
| `prepareDBParameters` | `prepareDBParameters()` |
| `connect` | `connect()` |

#### SQLFile

`class SQLFile extends SQLAction` — `installer/actions/SQLFile.php:8`

Instantiates/calls: `Installer`

Properties: `$file_list`, `$loop`

| Method | Signature |
|---|---|
| `__construct` | `__construct($title, $params)` |
| `perform` | `perform()` |
| `prepareParameters` | `prepareParameters()` |
| `splitMySqlFile` | `splitMySqlFile(&$ret, $sql)` |
| `getHTML` | `getHTML($smarty)` |
| `dataSubmitted` | `dataSubmitted()` |

#### SQLOptions

`class SQLOptions extends SQLFile` — `installer/actions/SQLOptions.php:8`

Instantiates/calls: `Installer`

Properties: `$params_prepared = false`, `$file = ""`

| Method | Signature |
|---|---|
| `__construct` | `__construct($title, $params)` |
| `perform` | `perform()` |
| `prepareParameters` | `prepareParameters()` |
| `getHTML` | `getHTML($smarty)` |
| `dataSubmitted` | `dataSubmitted()` |

#### SQLSchema

`class SQLSchema extends SQLFile` — `installer/actions/SQLSchema.php:7`

Instantiates/calls: `adoSchema`

Properties: `$schema_file`

| Method | Signature |
|---|---|
| `__construct` | `__construct($title, $params)` |
| `perform` | `perform()` |
| `prepareParameters` | `prepareParameters()` |

#### TestSet

`class TestSet extends BaseSet` — `installer/includes/TestSet.php:9`

| Method | Signature |
|---|---|
| `__construct` | `__construct()` |

#### TextField

`class TextField extends Field` — `installer/includes/TextField.php:8`

| Method | Signature |
|---|---|
| `__construct` | `__construct($name, $label, $default)` |

#### Version

`class Version` — `installer/includes/Version.php:11`

Instantiates/calls: `ActionSet`, `FieldSet`, `Installer`, `PasswordField`, `SelectField`, `SeparatorField`, `TestSet`, `TextField`

Properties: `$version`, `$long_version`, `$actions`, `$finalAction`, `$tests`, `$fields`

| Method | Signature |
|---|---|
| `__construct` | `__construct($version, $long_version)` |
| `addTest` | `addTest($class_name, $params)` |
| `addAction` | `addAction($class_name, $title, $params)` |
| `addFinalAction` | `addFinalAction($class_name, $title, $params)` |
| `getVersion` | `getVersion()` |
| `getLongVersion` | `getLongVersion()` |
| `collectText` | `collectText($name, $label, $default = '')` |
| `collectPassword` | `collectPassword($name, $label, $default = '')` |
| `collectOption` | `collectOption($name, $label, $options, $values, $default)` |
| `addSeparator` | `addSeparator($label)` |

#### VersionCheck

`class VersionCheck` — `installer/includes/VersionCheck.php:7`

| Method | Signature |
|---|---|
| `__construct` | `__construct()` |
| `getCurrentVersion` | `getCurrentVersion()` |
| `getSpecialActions` | `getSpecialActions($old_version)` |

#### VersionSet

`class VersionSet extends BaseSet` — `installer/includes/VersionSet.php:9`

Properties: `$complete = null`

| Method | Signature |
|---|---|
| `__construct` | `__construct()` |
| `validate` | `validate()` |
| `complete` | `complete()` |
| `&getTestsForUpgrade` | `&getTestsForUpgrade($old_version)` |
| `&getNextActionsForUpgrade` | `&getNextActionsForUpgrade($old_version)` |
| `&getFieldsForUpgrade` | `&getFieldsForUpgrade($old_version)` |
| `testsComplete` | `testsComplete($old_version)` |
| `actionsComplete` | `actionsComplete($old_version)` |
| `&getField` | `&getField($name)` |
| `&getFinalAction` | `&getFinalAction($old_version)` |
| `getNewestVersion` | `getNewestVersion()` |
| `getNewestLongVersion` | `getNewestLongVersion()` |

#### WritableLocation

`class WritableLocation extends BaseTest` — `installer/tests/WritableLocation.php:9`

Instantiates/calls: `ErrorStack`

| Method | Signature |
|---|---|
| `__construct` | `__construct($params)` |
| `perform` | `perform()` |

### 5.15 Other Care2X classes

#### DHTML_Calendar

`class DHTML_Calendar` — `js/jscalendar/calendar.php:19`

Bundled JSCalendar PHP helper (js/jscalendar).

Properties: `$calendar_lib_path`, `$calendar_file`, `$calendar_lang_file`, `$calendar_setup_file`, `$calendar_theme_file`, `$calendar_options`, `$lang`, `$set_datetime = 'setdatetime.js'`, `$check_date = 'checkdate.js'`

| Method | Signature |
|---|---|
| `__construct` | `__construct($calendar_lib_path = 'jscalendar', $lang = 'en', $theme = 'calendar-win2k-1', $stripped = true)` |
| `set_option` | `set_option($name, $value)` |
| `load_files` | `load_files()` |
| `get_load_files_code` | `get_load_files_code()` |
| `_make_calendar` | `_make_calendar($other_options = array())` |
| `show_calendar` | `show_calendar($calendar,$date_format,$input_field,$value='')` |
| `make_input_field` | `make_input_field($cal_options = array(), $field_attributes = array(), $date_format)` |
| `_field_id` | `_field_id($id)` |
| `_trigger_id` | `_trigger_id($id)` |
| `_gen_id` | `_gen_id()` |
| `_make_js_hash` | `_make_js_hash($array)` |
| `_make_html_attr` | `_make_html_attr($array)` |

## 6. Naming conventions

- Files: `include/care_api_classes/class_<lowercase>.php`, one main class per file (exceptions:
  `class_insurance.php` also defines `PersonInsurance`; TZ files define the TZ variants).
- Class names: PascalCase mostly (`Person`, `Encounter`), with legacy exceptions kept verbatim:
  `eComBill`, `multi`, `report`, `selianreport`, `smarty_care`, `Personell` (sic).
- Methods: mixed eras — `camelCase` (`getAllInfoArray`), `PascalCase` getters (`FirstName()`),
  `snake_case` in TZ/installer code. Constructor is `__construct` in revived files; some legacy
  classes still rely on same-name-as-class constructors or an `init`-style method — check before use.
- Properties: public `var $name`; table-name properties prefixed `$tb_`; SQL holder `$sql`;
  result holder `$result`; status lists include `'deleted','hidden','inactive','void'` ($dead_stat).
- Language strings are `$LD*` globals from `language/<lang>/lang_<lang>_*.php`, not class constants.

## 7. Legacy / deprecated / hazards

- **Duplicate class names** (fatal if both files loaded): `base`, `bcpluginwrapper`, `block`, `debug`, `diagnostics`, `ixr_base64`, `ixr_client`, `ixr_clientmulticall`, `ixr_date`, `ixr_error`, `ixr_introspectionserver`, `ixr_message`, `ixr_request`, `ixr_server`, `ixr_value`, `product`, `smarty`, `template`. Care2X-relevant: `Diagnostics` (original vs TZ), `Product` (pharmacy vs pharmacy_tz). The rest are bundled-library variants (Smarty/IXR versions).
- **No visibility/types**: almost every method/property is effectively public; treat "private" docblock
  notes as intent, not enforcement. Only 1 private/protected method exists in Care2X-authored code.
- **Globals**: `$db`, `$sid`, `$lang`, `$root_path`, `$LD*` — classes fail or misbehave without page bootstrap.
- **SQL**: string-built queries throughout; `Transact()` executes raw SQL. Escape/validate inputs at call sites.
- **Return values** are inconsistent (bool / recordset / array / false); several getters echo or set globals.
- **Deprecated**: `Template` (pre-Smarty), `multi`, installer `PHPMagicQuotes`/`PHPRegisterGlobals` tests
  (PHP 4/5 era checks), IXR XML-RPC under modules/hxp. Credits/legal language files remain English in new languages.
- **Undocumented**: many methods lack docblocks; parameter meanings above are signature-only where so.
  TZ classes (`class_tz_*`) are thinner documented than originals; verify against module pages.

## 8. Appendix — bundled third-party classes (`classes/`, 374)

Not Care2X-authored; listed for completeness. Main bundles: Smarty (344 declarations incl. plugins/compiler), XML-RPC, barcode, FPDF/PHP-PDF, phpSniff, calendar, thumbnail, PEAR bits. Full method signatures are in the bundled sources; method names below.

| Class | File | Extends | #Methods | Public methods |
|---|---|---|---:|---|
| BarcodeObject | `classes/barcode/barcode.php` | — | 19 | __construct, DrawObject, DrawBorder, DrawChar, DrawText, DrawSingleBar, GetError, GetFontHeight, GetFontWidth, SetFont, GetStyle, SetStyle, FlushObject, FlushObject2File, FlushObject2PnFile, FlushObject2FormFile, FlushOb… |
| C128AObject | `classes/barcode/c128aobject.php` | BarcodeObject | 9 | __construct, GetCharIndex, GetBarSize, GetSize, GetCheckCharValue, DrawStart, DrawStop, DrawCheckChar, DrawObject |
| C128BObject | `classes/barcode/c128bobject.php` | BarcodeObject | 9 | __construct, GetCharIndex, GetBarSize, GetSize, GetCheckCharValue, DrawStart, DrawStop, DrawCheckChar, DrawObject |
| C128CObject | `classes/barcode/c128cobject.php` | BarcodeObject | 9 | __construct, GetCharIndex, GetBarSize, GetSize, GetCheckCharValue, DrawStart, DrawStop, DrawCheckChar, DrawObject |
| C39Object | `classes/barcode/c39object.php` | BarcodeObject | 6 | __construct, GetCharIndex, GetSize, DrawStart, DrawStop, DrawObject |
| I25Object | `classes/barcode/i25object.php` | BarcodeObject | 5 | __construct, GetSize, DrawStart, DrawStop, DrawObject |
| Calendar | `classes/calendar_jl/class.calendar.php` | — | 3 | activateFutureDay, deactivateFutureDay, mkCalendar |
| dateTimeManager | `classes/datetimemanager/class.dateTimeManager.php` | — | 2 | __construct, shift_dates |
| FPDF | `classes/fpdf/fpdf.php` | — | 75 | FPDF, SetMargins, SetLeftMargin, SetTopMargin, SetRightMargin, SetAutoPageBreak, SetDisplayMode, SetCompression, SetTitle, SetSubject, SetAuthor, SetKeywords, SetCreator, AliasNbPages, Error, Open, Close, AddPage, Header… |
| ladezeit | `classes/ladezeit/ladezeitclass.php` | — | 3 | start, ende, ausgabe |
| Crypt_HCEMD5 | `classes/pear/crypt/hcemd5.php` | — | 10 | __construct, encrypt, decrypt, encodeMime, decodeMime, encodeMimeSelfRand, decodeMimeSelfRand, binmd5, array2pack, newKey |
| phpSniff | `classes/phpSniff/phpSniff.class.php` | phpSniff_core | 1 | __construct |
| phpSniff_core | `classes/phpSniff/phpSniff.core.php` | — | 24 | init, property, get_property, is, browser_is, language_is, has_feature, has_quirk, _perform_browser_search, _perform_language_search, _get_languages, _get_os_info, _get_browser_info, _get_ip, _build_regex, _get_short_nam… |
| phpTimer | `classes/phpSniff/phpTimer.class.php` | — | 4 | __construct, start, stop, get_current |
| Cezpdf | `classes/phppdf/class.ezpdf.php` | Cpdf | 31 | __construct, ezSetCmMargins, ezColumnsStart, ezColumnsStop, ezInsertMode, ezNewPage, ezSetMargins, ezGetCurrentPageNumber, ezStartPageNumbers, ezWhatPageNumber, ezStopPageNumbers, ezPRVTpageNumberSearch, ezPRVTaddPageNum… |
| Cpdf | `classes/phppdf/class.pdf.php` | — | 74 | __construct, o_destination, o_viewerPreferences, o_catalog, o_pages, o_outlines, o_font, o_fontDescriptor, o_fontEncoding, o_procset, o_info, o_action, o_annotation, o_page, o_contents, o_image, o_encryption, md5_16, enc… |
| Creport | `classes/phppdf/readme.php` | Cezpdf | 3 | Creport, rf, dots |
| chart | `classes/pie_chart/chart.class.php` | — | 1 | calculate |
| piechart | `classes/pie_chart/piechart.class.php` | — | 5 | __construct, calculate, createimage, draw, out |
| Smarty_CacheResource_Apc | `classes/smarty/demo/plugins/cacheresource.apc.php` | Smarty_CacheResource_KeyValueStore | 5 | __construct |
| Smarty_CacheResource_Memcache | `classes/smarty/demo/plugins/cacheresource.memcache.php` | Smarty_CacheResource_KeyValueStore | 5 | __construct |
| Smarty_CacheResource_Mysql | `classes/smarty/demo/plugins/cacheresource.mysql.php` | Smarty_CacheResource_Custom | 5 | __construct |
| Smarty_CacheResource_Pdo | `classes/smarty/demo/plugins/cacheresource.pdo.php` | Smarty_CacheResource_Custom | 9 | __construct |
| Smarty_CacheResource_Pdo_Gzip | `classes/smarty/demo/plugins/cacheresource.pdo_gzip.php` | Smarty_CacheResource_Pdo | 2 |  |
| Smarty_Resource_Extendsall | `classes/smarty/demo/plugins/resource.extendsall.php` | Smarty_Internal_Resource_Extends | 2 | populate, checkTimestamps |
| Smarty_Resource_Mysql | `classes/smarty/demo/plugins/resource.mysql.php` | Smarty_Resource_Custom | 3 | __construct |
| Smarty_Resource_Mysqls | `classes/smarty/demo/plugins/resource.mysqls.php` | Smarty_Resource_Custom | 2 | __construct |
| Smarty_Autoloader | `classes/smarty/libs/Autoloader.php` | — | 3 | registerBC, register, autoload |
| Config_File | `classes/smarty/libs/Config_File.class.php` | — | 13 | Config_File, set_path, get, &get_key, get_file_names, get_section_names, get_var_names, clear, load_file, set_file_contents, parse_contents, _set_config_var, _trigger_error_msg |
| Smarty | `classes/smarty/libs/Smarty.class.php` | Smarty_Internal_TemplateBase | 48 | __construct, muteExpectedErrors, unmuteExpectedErrors, templateExists, enableSecurity, disableSecurity, addTemplateDir, getTemplateDir, setTemplateDir, addConfigDir, getConfigDir, setConfigDir, addPluginsDir, getPluginsD… |
| SmartyBC | `classes/smarty/libs/SmartyBC.class.php` | Smarty | 35 | __construct, assign_by_ref, append_by_ref, clear_assign, register_function, unregister_function, register_object, unregister_object, register_block, unregister_block, register_compiler_function, unregister_compiler_funct… |
| Smarty_Compiler | `classes/smarty/libs/Smarty_Compiler.class.php` | Smarty | 35 | Smarty_Compiler, _compile_file, _compile_tag, _compile_compiler_tag, _compile_block_tag, _compile_custom_tag, _compile_registered_object_tag, _compile_insert_tag, _compile_include_tag, _compile_include_php_tag, _compile_… |
| Smarty_CacheResource | `classes/smarty/libs/sysplugins/smarty_cacheresource.php` | — | 13 | populate, populateTimestamp, process, writeCachedContent, readCachedContent, getCachedContent, clearAll, clear, locked, hasLock, acquireLock, releaseLock, load |
| Smarty_CacheResource_Custom | `classes/smarty/libs/sysplugins/smarty_cacheresource_custom.php` | Smarty_CacheResource | 14 | populate, populateTimestamp, process, writeCachedContent, readCachedContent, clearAll, clear, hasLock, acquireLock, releaseLock |
| Smarty_CacheResource_KeyValueStore | `classes/smarty/libs/sysplugins/smarty_cacheresource_keyvaluestore.php` | Smarty_CacheResource | 22 | populate, populateTimestamp, process, writeCachedContent, readCachedContent, clearAll, clear, hasLock, acquireLock, releaseLock |
| Smarty_Data | `classes/smarty/libs/sysplugins/smarty_data.php` | Smarty_Internal_Data | 1 | __construct |
| Smarty_Internal_Block | `classes/smarty/libs/sysplugins/smarty_internal_block.php` | — | 2 | __construct, callBlock |
| Smarty_Internal_CacheResource_File | `classes/smarty/libs/sysplugins/smarty_internal_cacheresource_file.php` | Smarty_CacheResource | 10 | populate, populateTimestamp, process, writeCachedContent, readCachedContent, clearAll, clear, hasLock, acquireLock, releaseLock |
| Smarty_Internal_Compile_Append | `classes/smarty/libs/sysplugins/smarty_internal_compile_append.php` | Smarty_Internal_Compile_Assign | 1 | compile |
| Smarty_Internal_Compile_Assign | `classes/smarty/libs/sysplugins/smarty_internal_compile_assign.php` | Smarty_Internal_CompileBase | 1 | compile |
| Smarty_Internal_Compile_Block | `classes/smarty/libs/sysplugins/smarty_internal_compile_block.php` | Smarty_Internal_Compile_Shared_Inheritance | 1 | compile |
| Smarty_Internal_Compile_Blockclose | `classes/smarty/libs/sysplugins/smarty_internal_compile_block.php` | Smarty_Internal_Compile_Shared_Inheritance | 1 | compile |
| Smarty_Internal_Compile_Block_Child | `classes/smarty/libs/sysplugins/smarty_internal_compile_block_child.php` | Smarty_Internal_Compile_Child | 0 |  |
| Smarty_Internal_Compile_Block_Parent | `classes/smarty/libs/sysplugins/smarty_internal_compile_block_parent.php` | Smarty_Internal_Compile_Child | 0 |  |
| Smarty_Internal_Compile_Break | `classes/smarty/libs/sysplugins/smarty_internal_compile_break.php` | Smarty_Internal_CompileBase | 2 | compile, checkLevels |
| Smarty_Internal_Compile_Call | `classes/smarty/libs/sysplugins/smarty_internal_compile_call.php` | Smarty_Internal_CompileBase | 1 | compile |
| Smarty_Internal_Compile_Capture | `classes/smarty/libs/sysplugins/smarty_internal_compile_capture.php` | Smarty_Internal_CompileBase | 2 | compileSpecialVariable, compile |
| Smarty_Internal_Compile_CaptureClose | `classes/smarty/libs/sysplugins/smarty_internal_compile_capture.php` | Smarty_Internal_CompileBase | 1 | compile |
| Smarty_Internal_Compile_Child | `classes/smarty/libs/sysplugins/smarty_internal_compile_child.php` | Smarty_Internal_CompileBase | 1 | compile |
| Smarty_Internal_Compile_Config_Load | `classes/smarty/libs/sysplugins/smarty_internal_compile_config_load.php` | Smarty_Internal_CompileBase | 1 | compile |
| Smarty_Internal_Compile_Continue | `classes/smarty/libs/sysplugins/smarty_internal_compile_continue.php` | Smarty_Internal_Compile_Break | 0 |  |
| Smarty_Internal_Compile_Debug | `classes/smarty/libs/sysplugins/smarty_internal_compile_debug.php` | Smarty_Internal_CompileBase | 1 | compile |
| Smarty_Internal_Compile_Eval | `classes/smarty/libs/sysplugins/smarty_internal_compile_eval.php` | Smarty_Internal_CompileBase | 1 | compile |
| Smarty_Internal_Compile_Extends | `classes/smarty/libs/sysplugins/smarty_internal_compile_extends.php` | Smarty_Internal_Compile_Shared_Inheritance | 4 | compile, extendsSourceArrayCode |
| Smarty_Internal_Compile_For | `classes/smarty/libs/sysplugins/smarty_internal_compile_for.php` | Smarty_Internal_CompileBase | 1 | compile |
| Smarty_Internal_Compile_Forclose | `classes/smarty/libs/sysplugins/smarty_internal_compile_for.php` | Smarty_Internal_CompileBase | 1 | compile |
| Smarty_Internal_Compile_Forelse | `classes/smarty/libs/sysplugins/smarty_internal_compile_for.php` | Smarty_Internal_CompileBase | 1 | compile |
| Smarty_Internal_Compile_Foreach | `classes/smarty/libs/sysplugins/smarty_internal_compile_foreach.php` | Smarty_Internal_Compile_Private_ForeachSection | 2 | compile, compileRestore |
| Smarty_Internal_Compile_Foreachclose | `classes/smarty/libs/sysplugins/smarty_internal_compile_foreach.php` | Smarty_Internal_CompileBase | 1 | compile |
| Smarty_Internal_Compile_Foreachelse | `classes/smarty/libs/sysplugins/smarty_internal_compile_foreach.php` | Smarty_Internal_CompileBase | 1 | compile |
| Smarty_Internal_Compile_Function | `classes/smarty/libs/sysplugins/smarty_internal_compile_function.php` | Smarty_Internal_CompileBase | 1 | compile |
| Smarty_Internal_Compile_Functionclose | `classes/smarty/libs/sysplugins/smarty_internal_compile_function.php` | Smarty_Internal_CompileBase | 2 | compile, removeNocache |
| Smarty_Internal_Compile_Else | `classes/smarty/libs/sysplugins/smarty_internal_compile_if.php` | Smarty_Internal_CompileBase | 1 | compile |
| Smarty_Internal_Compile_Elseif | `classes/smarty/libs/sysplugins/smarty_internal_compile_if.php` | Smarty_Internal_CompileBase | 1 | compile |
| Smarty_Internal_Compile_If | `classes/smarty/libs/sysplugins/smarty_internal_compile_if.php` | Smarty_Internal_CompileBase | 1 | compile |
| Smarty_Internal_Compile_Ifclose | `classes/smarty/libs/sysplugins/smarty_internal_compile_if.php` | Smarty_Internal_CompileBase | 1 | compile |
| Smarty_Internal_Compile_Include | `classes/smarty/libs/sysplugins/smarty_internal_compile_include.php` | Smarty_Internal_CompileBase | 2 | compile, compileInlineTemplate |
| Smarty_Internal_Compile_Include_Php | `classes/smarty/libs/sysplugins/smarty_internal_compile_include_php.php` | Smarty_Internal_CompileBase | 1 | compile |
| Smarty_Internal_Compile_Insert | `classes/smarty/libs/sysplugins/smarty_internal_compile_insert.php` | Smarty_Internal_CompileBase | 1 | compile |
| Smarty_Internal_Compile_Ldelim | `classes/smarty/libs/sysplugins/smarty_internal_compile_ldelim.php` | Smarty_Internal_CompileBase | 1 | compile |
| Smarty_Internal_Compile_Make_Nocache | `classes/smarty/libs/sysplugins/smarty_internal_compile_make_nocache.php` | Smarty_Internal_CompileBase | 1 | compile |
| Smarty_Internal_Compile_Nocache | `classes/smarty/libs/sysplugins/smarty_internal_compile_nocache.php` | Smarty_Internal_CompileBase | 1 | compile |
| Smarty_Internal_Compile_Nocacheclose | `classes/smarty/libs/sysplugins/smarty_internal_compile_nocache.php` | Smarty_Internal_CompileBase | 1 | compile |
| Smarty_Internal_Compile_Parent | `classes/smarty/libs/sysplugins/smarty_internal_compile_parent.php` | Smarty_Internal_Compile_Child | 0 |  |
| Smarty_Internal_Compile_Private_Block_Plugin | `classes/smarty/libs/sysplugins/smarty_internal_compile_private_block_plugin.php` | Smarty_Internal_CompileBase | 2 | compile, setup |
| Smarty_Internal_Compile_Private_ForeachSection | `classes/smarty/libs/sysplugins/smarty_internal_compile_private_foreachsection.php` | Smarty_Internal_CompileBase | 7 | scanForProperties, buildPropertyPreg, matchProperty, matchTemplateSource, matchParentTemplateSource, matchBlockSource, compileSpecialVariable |
| Smarty_Internal_Compile_Private_Function_Plugin | `classes/smarty/libs/sysplugins/smarty_internal_compile_private_function_plugin.php` | Smarty_Internal_CompileBase | 1 | compile |
| Smarty_Internal_Compile_Private_Modifier | `classes/smarty/libs/sysplugins/smarty_internal_compile_private_modifier.php` | Smarty_Internal_CompileBase | 1 | compile |
| Smarty_Internal_Compile_Private_Object_Block_Function | `classes/smarty/libs/sysplugins/smarty_internal_compile_private_object_block_function.php` | Smarty_Internal_Compile_Private_Block_Plugin | 1 | setup |
| Smarty_Internal_Compile_Private_Object_Function | `classes/smarty/libs/sysplugins/smarty_internal_compile_private_object_function.php` | Smarty_Internal_CompileBase | 1 | compile |
| Smarty_Internal_Compile_Private_Php | `classes/smarty/libs/sysplugins/smarty_internal_compile_private_php.php` | Smarty_Internal_CompileBase | 3 | compile, parsePhp |
| Smarty_Internal_Compile_Private_Print_Expression | `classes/smarty/libs/sysplugins/smarty_internal_compile_private_print_expression.php` | Smarty_Internal_CompileBase | 2 | compile |
| Smarty_Internal_Compile_Private_Registered_Block | `classes/smarty/libs/sysplugins/smarty_internal_compile_private_registered_block.php` | Smarty_Internal_Compile_Private_Block_Plugin | 1 | setup |
| Smarty_Internal_Compile_Private_Registered_Function | `classes/smarty/libs/sysplugins/smarty_internal_compile_private_registered_function.php` | Smarty_Internal_CompileBase | 1 | compile |
| Smarty_Internal_Compile_Private_Special_Variable | `classes/smarty/libs/sysplugins/smarty_internal_compile_private_special_variable.php` | Smarty_Internal_CompileBase | 1 | compile |
| Smarty_Internal_Compile_Rdelim | `classes/smarty/libs/sysplugins/smarty_internal_compile_rdelim.php` | Smarty_Internal_Compile_Ldelim | 1 | compile |
| Smarty_Internal_Compile_Section | `classes/smarty/libs/sysplugins/smarty_internal_compile_section.php` | Smarty_Internal_Compile_Private_ForeachSection | 1 | compile |
| Smarty_Internal_Compile_Sectionclose | `classes/smarty/libs/sysplugins/smarty_internal_compile_section.php` | Smarty_Internal_CompileBase | 1 | compile |
| Smarty_Internal_Compile_Sectionelse | `classes/smarty/libs/sysplugins/smarty_internal_compile_section.php` | Smarty_Internal_CompileBase | 1 | compile |
| Smarty_Internal_Compile_Setfilter | `classes/smarty/libs/sysplugins/smarty_internal_compile_setfilter.php` | Smarty_Internal_CompileBase | 1 | compile |
| Smarty_Internal_Compile_Setfilterclose | `classes/smarty/libs/sysplugins/smarty_internal_compile_setfilter.php` | Smarty_Internal_CompileBase | 1 | compile |
| Smarty_Internal_Compile_Shared_Inheritance | `classes/smarty/libs/sysplugins/smarty_internal_compile_shared_inheritance.php` | Smarty_Internal_CompileBase | 2 | postCompile, registerInit |
| Smarty_Internal_Compile_While | `classes/smarty/libs/sysplugins/smarty_internal_compile_while.php` | Smarty_Internal_CompileBase | 1 | compile |
| Smarty_Internal_Compile_Whileclose | `classes/smarty/libs/sysplugins/smarty_internal_compile_while.php` | Smarty_Internal_CompileBase | 1 | compile |
| Smarty_Internal_CompileBase | `classes/smarty/libs/sysplugins/smarty_internal_compilebase.php` | — | 3 | getAttributes, openTag, closeTag |
| Smarty_Internal_Config_File_Compiler | `classes/smarty/libs/sysplugins/smarty_internal_config_file_compiler.php` | — | 3 | __construct, compileTemplate, trigger_config_file_error |
| Smarty_Internal_Configfilelexer | `classes/smarty/libs/sysplugins/smarty_internal_configfilelexer.php` | — | 38 | __construct, replace, PrintTrace, yylex, yypushstate, yypopstate, yybegin, yylex1, yy_r1_1, yy_r1_2, yy_r1_3, yy_r1_4, yy_r1_5, yy_r1_6, yy_r1_7, yy_r1_8, yylex2, yy_r2_1, yy_r2_2, yy_r2_3, yy_r2_4, yy_r2_5, yy_r2_6, yy_… |
| Smarty_Internal_Configfileparser | `classes/smarty/libs/sysplugins/smarty_internal_configfileparser.php` | — | 40 | __construct, yy_destructor, parse_single_quoted_string, parse_double_quoted_string, parse_tripple_double_quoted_string, Trace, PrintTrace, tokenName, yy_pop_parser_stack, __destruct, yy_get_expected_tokens, yy_is_expecte… |
| TPC_yyStackEntry | `classes/smarty/libs/sysplugins/smarty_internal_configfileparser.php` | — | 0 |  |
| Smarty_Internal_Data | `classes/smarty/libs/sysplugins/smarty_internal_data.php` | — | 14 | __construct, assign, append, assignGlobal, appendByRef, assignByRef, getTemplateVars, getVariable, _mergeVars, _isDataObj, _isTplObj, _isSmartyObj, _getSmartyObj, __call |
| Smarty_Internal_Debug | `classes/smarty/libs/sysplugins/smarty_internal_debug.php` | Smarty_Internal_Data | 15 | start_template, end_template, start_compile, end_compile, start_render, end_render, start_cache, end_cache, register_template, register_data, display_debug, get_debug_vars, ignore, debugUrl |
| Smarty_Internal_ErrorHandler | `classes/smarty/libs/sysplugins/smarty_internal_errorhandler.php` | — | 2 | muteExpectedErrors, mutingErrorHandler |
| Smarty_Internal_Extension_Clear | `classes/smarty/libs/sysplugins/smarty_internal_extension_clear.php` | — | 1 | clear |
| Smarty_Internal_Extension_Handler | `classes/smarty/libs/sysplugins/smarty_internal_extension_handler.php` | — | 5 | _callExternalMethod, upperCase, __get, __set, __call |
| Smarty_Internal_Method_AddAutoloadFilters | `classes/smarty/libs/sysplugins/smarty_internal_method_addautoloadfilters.php` | Smarty_Internal_Method_SetAutoloadFilters | 1 | addAutoloadFilters |
| Smarty_Internal_Method_AddDefaultModifiers | `classes/smarty/libs/sysplugins/smarty_internal_method_adddefaultmodifiers.php` | — | 1 | addDefaultModifiers |
| Smarty_Internal_Method_Append | `classes/smarty/libs/sysplugins/smarty_internal_method_append.php` | — | 1 | append |
| Smarty_Internal_Method_AppendByRef | `classes/smarty/libs/sysplugins/smarty_internal_method_appendbyref.php` | — | 1 | appendByRef |
| Smarty_Internal_Method_AssignByRef | `classes/smarty/libs/sysplugins/smarty_internal_method_assignbyref.php` | — | 1 | assignByRef |
| Smarty_Internal_Method_AssignGlobal | `classes/smarty/libs/sysplugins/smarty_internal_method_assignglobal.php` | — | 1 | assignGlobal |
| Smarty_Internal_Method_ClearAllAssign | `classes/smarty/libs/sysplugins/smarty_internal_method_clearallassign.php` | — | 1 | clearAllAssign |
| Smarty_Internal_Method_ClearAllCache | `classes/smarty/libs/sysplugins/smarty_internal_method_clearallcache.php` | — | 1 | clearAllCache |
| Smarty_Internal_Method_ClearAssign | `classes/smarty/libs/sysplugins/smarty_internal_method_clearassign.php` | — | 1 | clearAssign |
| Smarty_Internal_Method_ClearCache | `classes/smarty/libs/sysplugins/smarty_internal_method_clearcache.php` | — | 1 | clearCache |
| Smarty_Internal_Method_ClearCompiledTemplate | `classes/smarty/libs/sysplugins/smarty_internal_method_clearcompiledtemplate.php` | — | 1 | clearCompiledTemplate |
| Smarty_Internal_Method_ClearConfig | `classes/smarty/libs/sysplugins/smarty_internal_method_clearconfig.php` | — | 1 | clearConfig |
| Smarty_Internal_Method_CompileAllConfig | `classes/smarty/libs/sysplugins/smarty_internal_method_compileallconfig.php` | Smarty_Internal_Method_CompileAllTemplates | 1 | compileAllConfig |
| Smarty_Internal_Method_CompileAllTemplates | `classes/smarty/libs/sysplugins/smarty_internal_method_compilealltemplates.php` | — | 2 | compileAllTemplates |
| Smarty_Internal_Method_ConfigLoad | `classes/smarty/libs/sysplugins/smarty_internal_method_configload.php` | — | 6 | configLoad, _loadConfigFile, _loadConfigVars, _assignConfigVars, _updateVarStack, _getConfigVariable |
| Smarty_Internal_Method_CreateData | `classes/smarty/libs/sysplugins/smarty_internal_method_createdata.php` | — | 1 | createData |
| Smarty_Internal_Method_GetAutoloadFilters | `classes/smarty/libs/sysplugins/smarty_internal_method_getautoloadfilters.php` | Smarty_Internal_Method_SetAutoloadFilters | 1 | getAutoloadFilters |
| Smarty_Internal_Method_GetConfigVariable | `classes/smarty/libs/sysplugins/smarty_internal_method_getconfigvariable.php` | — | 1 | getConfigVariable |
| Smarty_Internal_Method_GetConfigVars | `classes/smarty/libs/sysplugins/smarty_internal_method_getconfigvars.php` | — | 1 | getConfigVars |
| Smarty_Internal_Method_GetDebugTemplate | `classes/smarty/libs/sysplugins/smarty_internal_method_getdebugtemplate.php` | — | 1 | getDebugTemplate |
| Smarty_Internal_Method_GetDefaultModifiers | `classes/smarty/libs/sysplugins/smarty_internal_method_getdefaultmodifiers.php` | — | 1 | getDefaultModifiers |
| Smarty_Internal_Method_GetGlobal | `classes/smarty/libs/sysplugins/smarty_internal_method_getglobal.php` | — | 1 | getGlobal |
| Smarty_Internal_Method_GetRegisteredObject | `classes/smarty/libs/sysplugins/smarty_internal_method_getregisteredobject.php` | — | 1 | getRegisteredObject |
| Smarty_Internal_Method_GetStreamVariable | `classes/smarty/libs/sysplugins/smarty_internal_method_getstreamvariable.php` | — | 1 | getStreamVariable |
| Smarty_Internal_Method_GetTags | `classes/smarty/libs/sysplugins/smarty_internal_method_gettags.php` | — | 1 | getTags |
| Smarty_Internal_Method_GetTemplateVars | `classes/smarty/libs/sysplugins/smarty_internal_method_gettemplatevars.php` | — | 2 | getTemplateVars, _getVariable |
| Smarty_Internal_Method_Literals | `classes/smarty/libs/sysplugins/smarty_internal_method_literals.php` | — | 4 | getLiterals, addLiterals, setLiterals |
| Smarty_Internal_Method_LoadFilter | `classes/smarty/libs/sysplugins/smarty_internal_method_loadfilter.php` | — | 2 | loadFilter, _checkFilterType |
| Smarty_Internal_Method_LoadPlugin | `classes/smarty/libs/sysplugins/smarty_internal_method_loadplugin.php` | — | 1 | loadPlugin |
| Smarty_Internal_Method_MustCompile | `classes/smarty/libs/sysplugins/smarty_internal_method_mustcompile.php` | — | 1 | mustCompile |
| Smarty_Internal_Method_RegisterCacheResource | `classes/smarty/libs/sysplugins/smarty_internal_method_registercacheresource.php` | — | 1 | registerCacheResource |
| Smarty_Internal_Method_RegisterClass | `classes/smarty/libs/sysplugins/smarty_internal_method_registerclass.php` | — | 1 | registerClass |
| Smarty_Internal_Method_RegisterDefaultConfigHandler | `classes/smarty/libs/sysplugins/smarty_internal_method_registerdefaultconfighandler.php` | — | 1 | registerDefaultConfigHandler |
| Smarty_Internal_Method_RegisterDefaultPluginHandler | `classes/smarty/libs/sysplugins/smarty_internal_method_registerdefaultpluginhandler.php` | — | 1 | registerDefaultPluginHandler |
| Smarty_Internal_Method_RegisterDefaultTemplateHandler | `classes/smarty/libs/sysplugins/smarty_internal_method_registerdefaulttemplatehandler.php` | — | 2 | registerDefaultTemplateHandler, _getDefaultTemplate |
| Smarty_Internal_Method_RegisterFilter | `classes/smarty/libs/sysplugins/smarty_internal_method_registerfilter.php` | — | 3 | registerFilter, _getFilterName, _checkFilterType |
| Smarty_Internal_Method_RegisterObject | `classes/smarty/libs/sysplugins/smarty_internal_method_registerobject.php` | — | 1 | registerObject |
| Smarty_Internal_Method_RegisterPlugin | `classes/smarty/libs/sysplugins/smarty_internal_method_registerplugin.php` | — | 1 | registerPlugin |
| Smarty_Internal_Method_RegisterResource | `classes/smarty/libs/sysplugins/smarty_internal_method_registerresource.php` | — | 1 | registerResource |
| Smarty_Internal_Method_SetAutoloadFilters | `classes/smarty/libs/sysplugins/smarty_internal_method_setautoloadfilters.php` | — | 2 | setAutoloadFilters, _checkFilterType |
| Smarty_Internal_Method_SetDebugTemplate | `classes/smarty/libs/sysplugins/smarty_internal_method_setdebugtemplate.php` | — | 1 | setDebugTemplate |
| Smarty_Internal_Method_SetDefaultModifiers | `classes/smarty/libs/sysplugins/smarty_internal_method_setdefaultmodifiers.php` | — | 1 | setDefaultModifiers |
| Smarty_Internal_Method_UnloadFilter | `classes/smarty/libs/sysplugins/smarty_internal_method_unloadfilter.php` | Smarty_Internal_Method_LoadFilter | 1 | unloadFilter |
| Smarty_Internal_Method_UnregisterCacheResource | `classes/smarty/libs/sysplugins/smarty_internal_method_unregistercacheresource.php` | — | 1 | unregisterCacheResource |
| Smarty_Internal_Method_UnregisterFilter | `classes/smarty/libs/sysplugins/smarty_internal_method_unregisterfilter.php` | Smarty_Internal_Method_RegisterFilter | 1 | unregisterFilter |
| Smarty_Internal_Method_UnregisterObject | `classes/smarty/libs/sysplugins/smarty_internal_method_unregisterobject.php` | — | 1 | unregisterObject |
| Smarty_Internal_Method_UnregisterPlugin | `classes/smarty/libs/sysplugins/smarty_internal_method_unregisterplugin.php` | — | 1 | unregisterPlugin |
| Smarty_Internal_Method_UnregisterResource | `classes/smarty/libs/sysplugins/smarty_internal_method_unregisterresource.php` | — | 1 | unregisterResource |
| Smarty_Internal_Nocache_Insert | `classes/smarty/libs/sysplugins/smarty_internal_nocache_insert.php` | — | 1 | compile |
| Smarty_Internal_ParseTree | `classes/smarty/libs/sysplugins/smarty_internal_parsetree.php` | — | 2 | to_smarty_php, __destruct |
| Smarty_Internal_ParseTree_Code | `classes/smarty/libs/sysplugins/smarty_internal_parsetree_code.php` | Smarty_Internal_ParseTree | 2 | __construct, to_smarty_php |
| Smarty_Internal_ParseTree_Dq | `classes/smarty/libs/sysplugins/smarty_internal_parsetree_dq.php` | Smarty_Internal_ParseTree | 3 | __construct, append_subtree, to_smarty_php |
| Smarty_Internal_ParseTree_DqContent | `classes/smarty/libs/sysplugins/smarty_internal_parsetree_dqcontent.php` | Smarty_Internal_ParseTree | 2 | __construct, to_smarty_php |
| Smarty_Internal_ParseTree_Tag | `classes/smarty/libs/sysplugins/smarty_internal_parsetree_tag.php` | Smarty_Internal_ParseTree | 3 | __construct, to_smarty_php, assign_to_var |
| Smarty_Internal_ParseTree_Template | `classes/smarty/libs/sysplugins/smarty_internal_parsetree_template.php` | Smarty_Internal_ParseTree | 6 | __construct, append_subtree, append_array, prepend_array, to_smarty_php |
| Smarty_Internal_ParseTree_Text | `classes/smarty/libs/sysplugins/smarty_internal_parsetree_text.php` | Smarty_Internal_ParseTree | 3 | __construct, isToBeStripped, to_smarty_php |
| Smarty_Internal_Resource_Eval | `classes/smarty/libs/sysplugins/smarty_internal_resource_eval.php` | Smarty_Resource_Recompiled | 5 | populate, getContent, buildUniqueResourceName, getBasename |
| Smarty_Internal_Resource_Extends | `classes/smarty/libs/sysplugins/smarty_internal_resource_extends.php` | Smarty_Resource | 5 | populate, populateTimestamp, getContent, getBasename, checkTimestamps |
| Smarty_Internal_Resource_File | `classes/smarty/libs/sysplugins/smarty_internal_resource_file.php` | Smarty_Resource | 5 | populate, populateTimestamp, getContent, getBasename |
| Smarty_Internal_Resource_Php | `classes/smarty/libs/sysplugins/smarty_internal_resource_php.php` | Smarty_Internal_Resource_File | 4 | __construct, getContent, populateCompiledFilepath, renderUncompiled |
| Smarty_Internal_Resource_Registered | `classes/smarty/libs/sysplugins/smarty_internal_resource_registered.php` | Smarty_Resource | 5 | populate, populateTimestamp, getTemplateTimestamp, getContent, getBasename |
| Smarty_Internal_Resource_Stream | `classes/smarty/libs/sysplugins/smarty_internal_resource_stream.php` | Smarty_Resource_Recompiled | 3 | populate, getContent, buildUniqueResourceName |
| Smarty_Internal_Resource_String | `classes/smarty/libs/sysplugins/smarty_internal_resource_string.php` | Smarty_Resource | 6 | populate, getContent, buildUniqueResourceName, getBasename, checkTimestamps |
| Smarty_Internal_Runtime_CacheModify | `classes/smarty/libs/sysplugins/smarty_internal_runtime_cachemodify.php` | — | 1 | cacheModifiedCheck |
| Smarty_Internal_Runtime_CacheResourceFile | `classes/smarty/libs/sysplugins/smarty_internal_runtime_cacheresourcefile.php` | — | 1 | clear |
| Smarty_Internal_Runtime_Capture | `classes/smarty/libs/sysplugins/smarty_internal_runtime_capture.php` | — | 7 | open, startRender, close, error, getBuffer, endRender |
| Smarty_Internal_Runtime_CodeFrame | `classes/smarty/libs/sysplugins/smarty_internal_runtime_codeframe.php` | — | 1 | create |
| Smarty_Internal_Runtime_FilterHandler | `classes/smarty/libs/sysplugins/smarty_internal_runtime_filterhandler.php` | — | 1 | runFilter |
| Smarty_Internal_Runtime_Foreach | `classes/smarty/libs/sysplugins/smarty_internal_runtime_foreach.php` | — | 3 | init, count, restore |
| Smarty_Internal_Runtime_GetIncludePath | `classes/smarty/libs/sysplugins/smarty_internal_runtime_getincludepath.php` | — | 3 | isNewIncludePath, getIncludePathDirs, getIncludePath |
| Smarty_Internal_Runtime_Hhvm | `classes/smarty/libs/sysplugins/smarty_internal_runtime_hhvm.php` | — | 1 | includeHhvm |
| Smarty_Internal_Runtime_Inheritance | `classes/smarty/libs/sysplugins/smarty_internal_runtime_inheritance.php` | — | 7 | init, endChild, instanceBlock, process, callChild, callParent, callBlock |
| Smarty_Internal_Runtime_Make_Nocache | `classes/smarty/libs/sysplugins/smarty_internal_runtime_make_nocache.php` | — | 2 | save, store |
| Smarty_Internal_Runtime_SubTemplate | `classes/smarty/libs/sysplugins/smarty_internal_runtime_subtemplate.php` | — | 2 | render, registerSubTemplates |
| Smarty_Internal_Runtime_TplFunction | `classes/smarty/libs/sysplugins/smarty_internal_runtime_tplfunction.php` | — | 6 | callTemplateFunction, registerTplFunctions, getTplFunction, addTplFuncToCache, saveTemplateVariables, restoreTemplateVariables |
| Smarty_Internal_Runtime_UpdateCache | `classes/smarty/libs/sysplugins/smarty_internal_runtime_updatecache.php` | — | 5 | cacheModifiedCheck, updateCache, removeNoCacheHash, writeCachedContent, write |
| Smarty_Internal_Runtime_UpdateScope | `classes/smarty/libs/sysplugins/smarty_internal_runtime_updatescope.php` | — | 4 | _updateScope, _getAffectedScopes, _updateVariableInOtherScope, _updateVarStack |
| Smarty_Internal_Runtime_ValidateCompiled | `classes/smarty/libs/sysplugins/smarty_internal_runtime_validatecompiled.php` | — | 1 | decodeProperties |
| Smarty_Internal_Runtime_Var | `classes/smarty/libs/sysplugins/smarty_internal_runtime_var.php` | — | 1 | createLocalArrayVariable |
| Smarty_Internal_Runtime_WriteFile | `classes/smarty/libs/sysplugins/smarty_internal_runtime_writefile.php` | — | 1 | writeFile |
| Smarty_Internal_SmartyTemplateCompiler | `classes/smarty/libs/sysplugins/smarty_internal_smartytemplatecompiler.php` | Smarty_Internal_TemplateCompilerBase | 4 | __construct, registerPostCompileCallback, unregisterPostCompileCallback |
| Smarty_Internal_Template | `classes/smarty/libs/sysplugins/smarty_internal_template.php` | Smarty_Internal_TemplateBase | 21 | __construct, render, _subTemplateRender, _subTemplateRegister, _isSubTpl, _assignInScope, _checkPlugins, _decodeProperties, compileTemplateSource, writeCachedContent, _getTemplateId, capture_error, loadCompiled, loadCach… |
| Smarty_Internal_TemplateBase | `classes/smarty/libs/sysplugins/smarty_internal_templatebase.php` | Smarty_Internal_Data | 13 | fetch, display, isCached, registerPlugin, loadFilter, registerFilter, registerObject, setCompileCheck, setCaching, setCacheLifetime, setCompileId, setCacheId |
| Smarty_Internal_TemplateCompilerBase | `classes/smarty/libs/sysplugins/smarty_internal_templatecompilerbase.php` | — | 45 | __construct, compileTemplate, compileTemplateSource, postFilter, preFilter, compileTag, compileVariable, compileConfigVariable, compilePHPFunctionCall, processText, callTagCompiler, getTagCompiler, getPlugin, getPluginFr… |
| Smarty_Internal_Templatelexer | `classes/smarty/libs/sysplugins/smarty_internal_templatelexer.php` | — | 93 | __construct, PrintTrace, replace, isAutoLiteral, yylex, yypushstate, yypopstate, yybegin, yylex1, yy_r1_1, yy_r1_2, yy_r1_4, yy_r1_8, yy_r1_10, yy_r1_12, yy_r1_14, yy_r1_16, yy_r1_19, yylex2, yy_r2_1, yy_r2_4, yy_r2_6, y… |
| Smarty_Internal_Templateparser | `classes/smarty/libs/sysplugins/smarty_internal_templateparser.php` | — | 161 | __construct, yy_destructor, insertPhpCode, errorRunDown, mergePrefixCode, Trace, PrintTrace, tokenName, yy_pop_parser_stack, __destruct, yy_get_expected_tokens, yy_is_expected_token, yy_find_shift_action, yy_find_reduce_… |
| TP_yyStackEntry | `classes/smarty/libs/sysplugins/smarty_internal_templateparser.php` | — | 0 |  |
| Smarty_Internal_TestInstall | `classes/smarty/libs/sysplugins/smarty_internal_testinstall.php` | — | 1 | testInstall |
| Smarty_Internal_Undefined | `classes/smarty/libs/sysplugins/smarty_internal_undefined.php` | — | 3 | __construct, decodeProperties, __call |
| Smarty_Resource | `classes/smarty/libs/sysplugins/smarty_resource.php` | — | 10 | load, parseResourceName, getUniqueTemplateName, source, getContent, populate, populateTimestamp, buildUniqueResourceName, getBasename, checkTimestamps |
| Smarty_Resource_Custom | `classes/smarty/libs/sysplugins/smarty_resource_custom.php` | Smarty_Resource | 5 | populate, getContent, getBasename |
| Smarty_Resource_Recompiled | `classes/smarty/libs/sysplugins/smarty_resource_recompiled.php` | Smarty_Resource | 3 | process, populateCompiledFilepath, checkTimestamps |
| Smarty_Resource_Uncompiled | `classes/smarty/libs/sysplugins/smarty_resource_uncompiled.php` | Smarty_Resource | 1 | populateCompiledFilepath |
| Smarty_Security | `classes/smarty/libs/sysplugins/smarty_security.php` | — | 19 | __construct, isTrustedPhpFunction, isTrustedStaticClass, isTrustedStaticClassAccess, isTrustedPhpModifier, isTrustedTag, isTrustedSpecialSmartyVar, isTrustedModifier, isTrustedConstant, isTrustedStream, isTrustedResource… |
| Smarty_Template_Cached | `classes/smarty/libs/sysplugins/smarty_template_cached.php` | Smarty_Template_Resource_Base | 6 | __construct, load, render, isCached, process, read |
| Smarty_Template_Compiled | `classes/smarty/libs/sysplugins/smarty_template_compiled.php` | Smarty_Template_Resource_Base | 8 | load, populateCompiledFilepath, render, process, compileTemplateSource, write, read |
| Smarty_Template_Config | `classes/smarty/libs/sysplugins/smarty_template_config.php` | Smarty_Template_Source | 1 | load |
| Smarty_Template_Resource_Base | `classes/smarty/libs/sysplugins/smarty_template_resource_base.php` | — | 3 | process, getRenderedTemplateCode, getTimeStamp |
| Smarty_Template_Source | `classes/smarty/libs/sysplugins/smarty_template_source.php` | — | 4 | __construct, load, getTimeStamp, getContent |
| Smarty_Undefined_Variable | `classes/smarty/libs/sysplugins/smarty_undefined_variable.php` | Smarty_Variable | 2 | __get, __toString |
| Smarty_Variable | `classes/smarty/libs/sysplugins/smarty_variable.php` | — | 2 | __construct, __toString |
| SmartyCompilerException | `classes/smarty/libs/sysplugins/smartycompilerexception.php` | SmartyException | 1 | __toString |
| SmartyException | `classes/smarty/libs/sysplugins/smartyexception.php` | Exception | 1 | __toString |
| Base | `classes/smarty/src/BlockHandler/Base.php` | — | 2 | handle, isCacheable |
| BlockPluginWrapper | `classes/smarty/src/BlockHandler/BlockPluginWrapper.php` | Base | 2 | __construct, handle |
| TextFormat | `classes/smarty/src/BlockHandler/TextFormat.php` | — | 2 | handle, isCacheable |
| Base | `classes/smarty/src/Cacheresource/Base.php` | — | 11 | populate, populateTimestamp, process, storeCachedContent, retrieveCachedContent, clearAll, clear, locked, hasLock, acquireLock, releaseLock |
| Custom | `classes/smarty/src/Cacheresource/Custom.php` | Base | 14 | populate, populateTimestamp, process, storeCachedContent, retrieveCachedContent, clearAll, clear, hasLock, acquireLock, releaseLock |
| File | `classes/smarty/src/Cacheresource/File.php` | Base | 10 | populate, populateTimestamp, process, storeCachedContent, retrieveCachedContent, clearAll, clear, hasLock, acquireLock, releaseLock |
| KeyValueStore | `classes/smarty/src/Cacheresource/KeyValueStore.php` | Base | 22 | populate, populateTimestamp, process, storeCachedContent, retrieveCachedContent, clearAll, clear, hasLock, acquireLock, releaseLock |
| Base | `classes/smarty/src/Compile/Base.php` | — | 7 | isCacheable, compile |
| BlockCompiler | `classes/smarty/src/Compile/BlockCompiler.php` | Base | 8 | compile, compileChild, compileParent |
| DefaultHandlerBlockCompiler | `classes/smarty/src/Compile/DefaultHandlerBlockCompiler.php` | BlockCompiler | 3 |  |
| DefaultHandlerFunctionCallCompiler | `classes/smarty/src/Compile/DefaultHandlerFunctionCallCompiler.php` | Base | 1 | compile |
| FunctionCallCompiler | `classes/smarty/src/Compile/FunctionCallCompiler.php` | Base | 1 | compile |
| BCPluginWrapper | `classes/smarty/src/Compile/Modifier/BCPluginWrapper.php` | Base | 2 | __construct, compile |
| Base | `classes/smarty/src/Compile/Modifier/Base.php` | — | 2 | compile |
| CatModifierCompiler | `classes/smarty/src/Compile/Modifier/CatModifierCompiler.php` | Base | 1 | compile |
| CountCharactersModifierCompiler | `classes/smarty/src/Compile/Modifier/CountCharactersModifierCompiler.php` | Base | 1 | compile |
| CountParagraphsModifierCompiler | `classes/smarty/src/Compile/Modifier/CountParagraphsModifierCompiler.php` | Base | 1 | compile |
| CountSentencesModifierCompiler | `classes/smarty/src/Compile/Modifier/CountSentencesModifierCompiler.php` | Base | 1 | compile |
| CountWordsModifierCompiler | `classes/smarty/src/Compile/Modifier/CountWordsModifierCompiler.php` | Base | 1 | compile |
| DefaultModifierCompiler | `classes/smarty/src/Compile/Modifier/DefaultModifierCompiler.php` | Base | 1 | compile |
| EmptyModifierCompiler | `classes/smarty/src/Compile/Modifier/EmptyModifierCompiler.php` | Base | 1 | compile |
| EscapeModifierCompiler | `classes/smarty/src/Compile/Modifier/EscapeModifierCompiler.php` | Base | 1 | compile |
| FromCharsetModifierCompiler | `classes/smarty/src/Compile/Modifier/FromCharsetModifierCompiler.php` | Base | 1 | compile |
| IndentModifierCompiler | `classes/smarty/src/Compile/Modifier/IndentModifierCompiler.php` | Base | 1 | compile |
| IsArrayModifierCompiler | `classes/smarty/src/Compile/Modifier/IsArrayModifierCompiler.php` | Base | 1 | compile |
| IssetModifierCompiler | `classes/smarty/src/Compile/Modifier/IssetModifierCompiler.php` | Base | 1 | compile |
| JsonEncodeModifierCompiler | `classes/smarty/src/Compile/Modifier/JsonEncodeModifierCompiler.php` | Base | 1 | compile |
| LowerModifierCompiler | `classes/smarty/src/Compile/Modifier/LowerModifierCompiler.php` | Base | 1 | compile |
| Nl2brModifierCompiler | `classes/smarty/src/Compile/Modifier/Nl2brModifierCompiler.php` | Base | 1 | compile |
| NoPrintModifierCompiler | `classes/smarty/src/Compile/Modifier/NoPrintModifierCompiler.php` | Base | 1 | compile |
| RawModifierCompiler | `classes/smarty/src/Compile/Modifier/RawModifierCompiler.php` | Base | 1 | compile |
| RoundModifierCompiler | `classes/smarty/src/Compile/Modifier/RoundModifierCompiler.php` | Base | 1 | compile |
| StrRepeatModifierCompiler | `classes/smarty/src/Compile/Modifier/StrRepeatModifierCompiler.php` | Base | 1 | compile |
| StringFormatModifierCompiler | `classes/smarty/src/Compile/Modifier/StringFormatModifierCompiler.php` | Base | 1 | compile |
| StripModifierCompiler | `classes/smarty/src/Compile/Modifier/StripModifierCompiler.php` | Base | 1 | compile |
| StripTagsModifierCompiler | `classes/smarty/src/Compile/Modifier/StripTagsModifierCompiler.php` | Base | 1 | compile |
| StrlenModifierCompiler | `classes/smarty/src/Compile/Modifier/StrlenModifierCompiler.php` | Base | 1 | compile |
| SubstrModifierCompiler | `classes/smarty/src/Compile/Modifier/SubstrModifierCompiler.php` | Base | 1 | compile |
| ToCharsetModifierCompiler | `classes/smarty/src/Compile/Modifier/ToCharsetModifierCompiler.php` | Base | 1 | compile |
| UnescapeModifierCompiler | `classes/smarty/src/Compile/Modifier/UnescapeModifierCompiler.php` | Base | 1 | compile |
| UpperModifierCompiler | `classes/smarty/src/Compile/Modifier/UpperModifierCompiler.php` | Base | 1 | compile |
| WordWrapModifierCompiler | `classes/smarty/src/Compile/Modifier/WordWrapModifierCompiler.php` | Base | 1 | compile |
| ModifierCompiler | `classes/smarty/src/Compile/ModifierCompiler.php` | Base | 2 | compile, canCompileForModifier |
| ObjectMethodBlockCompiler | `classes/smarty/src/Compile/ObjectMethodBlockCompiler.php` | BlockCompiler | 3 |  |
| ObjectMethodCallCompiler | `classes/smarty/src/Compile/ObjectMethodCallCompiler.php` | Base | 1 | compile |
| PrintExpressionCompiler | `classes/smarty/src/Compile/PrintExpressionCompiler.php` | Base | 1 | compile |
| SpecialVariableCompiler | `classes/smarty/src/Compile/SpecialVariableCompiler.php` | Base | 1 | compile |
| Append | `classes/smarty/src/Compile/Tag/Append.php` | Assign | 1 | compile |
| Assign | `classes/smarty/src/Compile/Tag/Assign.php` | Base | 1 | compile |
| BCPluginWrapper | `classes/smarty/src/Compile/Tag/BCPluginWrapper.php` | Base | 2 | __construct, compile |
| Block | `classes/smarty/src/Compile/Tag/Block.php` | Inheritance | 1 | compile |
| BlockClose | `classes/smarty/src/Compile/Tag/BlockClose.php` | Inheritance | 1 | compile |
| BreakTag | `classes/smarty/src/Compile/Tag/BreakTag.php` | Base | 2 | compile, checkLevels |
| Call | `classes/smarty/src/Compile/Tag/Call.php` | Base | 1 | compile |
| Capture | `classes/smarty/src/Compile/Tag/Capture.php` | Base | 2 | compileSpecialVariable, compile |
| CaptureClose | `classes/smarty/src/Compile/Tag/CaptureClose.php` | Base | 1 | compile |
| ConfigLoad | `classes/smarty/src/Compile/Tag/ConfigLoad.php` | Base | 1 | compile |
| ContinueTag | `classes/smarty/src/Compile/Tag/ContinueTag.php` | BreakTag | 0 |  |
| Debug | `classes/smarty/src/Compile/Tag/Debug.php` | Base | 1 | compile |
| ElseIfTag | `classes/smarty/src/Compile/Tag/ElseIfTag.php` | Base | 1 | compile |
| ElseTag | `classes/smarty/src/Compile/Tag/ElseTag.php` | Base | 1 | compile |
| EvalTag | `classes/smarty/src/Compile/Tag/EvalTag.php` | Base | 1 | compile |
| ExtendsTag | `classes/smarty/src/Compile/Tag/ExtendsTag.php` | Inheritance | 2 | compile |
| ForClose | `classes/smarty/src/Compile/Tag/ForClose.php` | Base | 1 | compile |
| ForElse | `classes/smarty/src/Compile/Tag/ForElse.php` | Base | 1 | compile |
| ForTag | `classes/smarty/src/Compile/Tag/ForTag.php` | Base | 1 | compile |
| ForeachClose | `classes/smarty/src/Compile/Tag/ForeachClose.php` | Base | 1 | compile |
| ForeachElse | `classes/smarty/src/Compile/Tag/ForeachElse.php` | Base | 1 | compile |
| ForeachSection | `classes/smarty/src/Compile/Tag/ForeachSection.php` | Base | 6 | compileSpecialVariable |
| ForeachTag | `classes/smarty/src/Compile/Tag/ForeachTag.php` | ForeachSection | 3 | compile, compileRestore |
| FunctionClose | `classes/smarty/src/Compile/Tag/FunctionClose.php` | Base | 2 | compile, removeNocache |
| FunctionTag | `classes/smarty/src/Compile/Tag/FunctionTag.php` | Base | 1 | compile |
| IfClose | `classes/smarty/src/Compile/Tag/IfClose.php` | Base | 1 | compile |
| IfTag | `classes/smarty/src/Compile/Tag/IfTag.php` | Base | 1 | compile |
| IncludeTag | `classes/smarty/src/Compile/Tag/IncludeTag.php` | Base | 1 | compile |
| Inheritance | `classes/smarty/src/Compile/Tag/Inheritance.php` | Base | 2 | postCompile, registerInit |
| Ldelim | `classes/smarty/src/Compile/Tag/Ldelim.php` | Base | 1 | compile |
| Nocache | `classes/smarty/src/Compile/Tag/Nocache.php` | Base | 1 | compile |
| NocacheClose | `classes/smarty/src/Compile/Tag/NocacheClose.php` | Base | 1 | compile |
| Rdelim | `classes/smarty/src/Compile/Tag/Rdelim.php` | Ldelim | 1 | compile |
| Section | `classes/smarty/src/Compile/Tag/Section.php` | ForeachSection | 1 | compile |
| SectionClose | `classes/smarty/src/Compile/Tag/SectionClose.php` | Base | 1 | compile |
| SectionElse | `classes/smarty/src/Compile/Tag/SectionElse.php` | Base | 1 | compile |
| Setfilter | `classes/smarty/src/Compile/Tag/Setfilter.php` | Base | 1 | compile |
| SetfilterClose | `classes/smarty/src/Compile/Tag/SetfilterClose.php` | Base | 1 | compile |
| WhileClose | `classes/smarty/src/Compile/Tag/WhileClose.php` | Base | 1 | compile |
| WhileTag | `classes/smarty/src/Compile/Tag/WhileTag.php` | Base | 1 | compile |
| BaseCompiler | `classes/smarty/src/Compiler/BaseCompiler.php` | — | 1 | getSmarty |
| CodeFrame | `classes/smarty/src/Compiler/CodeFrame.php` | — | 3 | __construct, create, insertLocalVariables |
| Configfile | `classes/smarty/src/Compiler/Configfile.php` | BaseCompiler | 3 | __construct, compileTemplate, trigger_config_file_error |
| Template | `classes/smarty/src/Compiler/Template.php` | BaseCompiler | 60 | __construct, compileTemplate, compileTemplateSource, compileTag, compileModifier, compileVariable, compileConfigVariable, processText, getTagCompiler, getModifierCompiler, getPluginFromDefaultHandler, appendCode, process… |
| CompilerException | `classes/smarty/src/CompilerException.php` | Exception | 3 | __construct, __toString, setLine |
| Data | `classes/smarty/src/Data.php` | — | 25 | __construct, assign, append, assignGlobal, getTemplateVars, _getVariable, getVariable, setVariable, hasVariable, getValue, assignConfigVars, getSmarty, clearAssign, clearAllAssign, clearConfig, getConfigVariable, hasConf… |
| Debug | `classes/smarty/src/Debug.php` | Data | 16 | start_template, end_template, start_compile, end_compile, start_render, end_render, start_cache, end_cache, register_template, register_data, display_debug, ignore, debugUrl |
| ErrorHandler | `classes/smarty/src/ErrorHandler.php` | — | 3 | activate, deactivate, handleError |
| Exception | `classes/smarty/src/Exception.php` | \Exception | 1 | __toString |
| BCPluginsAdapter | `classes/smarty/src/Extension/BCPluginsAdapter.php` | Base | 21 | __construct, getTagCompiler, getFunctionHandler, getBlockHandler, getModifierCallback, getModifierCompiler, getPreFilters, addPreFilter, addCallableAsPreFilter, removePrefilter, getPostFilters, addPostFilter, addCallable… |
| Base | `classes/smarty/src/Extension/Base.php` | — | 8 | getTagCompiler, getModifierCompiler, getFunctionHandler, getBlockHandler, getModifierCallback, getPreFilters, getPostFilters, getOutputFilters |
| CallbackWrapper | `classes/smarty/src/Extension/CallbackWrapper.php` | — | 2 | __construct, handle |
| CoreExtension | `classes/smarty/src/Extension/CoreExtension.php` | Base | 1 | getTagCompiler |
| DefaultExtension | `classes/smarty/src/Extension/DefaultExtension.php` | Base | 22 | getModifierCompiler, getModifierCallback, getFunctionHandler, getBlockHandler, smarty_modifier_spacify, smarty_modifier_capitalize, smarty_modifier_count, smarty_modifier_date_format, smarty_modifier_debug_print_var, sma… |
| FilterPluginWrapper | `classes/smarty/src/Filter/FilterPluginWrapper.php` | — | 2 | __construct, filter |
| TrimWhitespace | `classes/smarty/src/Filter/Output/TrimWhitespace.php` | — | 1 | filter |
| BCPluginWrapper | `classes/smarty/src/FunctionHandler/BCPluginWrapper.php` | Base | 2 | __construct, handle |
| Base | `classes/smarty/src/FunctionHandler/Base.php` | — | 2 | isCacheable, handle |
| Count | `classes/smarty/src/FunctionHandler/Count.php` | Base | 1 | handle |
| Counter | `classes/smarty/src/FunctionHandler/Counter.php` | Base | 1 | handle |
| Cycle | `classes/smarty/src/FunctionHandler/Cycle.php` | Base | 1 | handle |
| Fetch | `classes/smarty/src/FunctionHandler/Fetch.php` | Base | 1 | handle |
| HtmlBase | `classes/smarty/src/FunctionHandler/HtmlBase.php` | Base | 1 |  |
| HtmlCheckboxes | `classes/smarty/src/FunctionHandler/HtmlCheckboxes.php` | HtmlBase | 1 | handle |
| HtmlImage | `classes/smarty/src/FunctionHandler/HtmlImage.php` | Base | 1 | handle |
| HtmlOptions | `classes/smarty/src/FunctionHandler/HtmlOptions.php` | Base | 3 | handle |
| HtmlRadios | `classes/smarty/src/FunctionHandler/HtmlRadios.php` | HtmlBase | 1 | handle |
| HtmlSelectDate | `classes/smarty/src/FunctionHandler/HtmlSelectDate.php` | Base | 1 | handle |
| HtmlSelectTime | `classes/smarty/src/FunctionHandler/HtmlSelectTime.php` | Base | 1 | handle |
| HtmlTable | `classes/smarty/src/FunctionHandler/HtmlTable.php` | Base | 2 | handle |
| Mailto | `classes/smarty/src/FunctionHandler/Mailto.php` | Base | 1 | handle |
| Math | `classes/smarty/src/FunctionHandler/Math.php` | Base | 1 | handle |
| ConfigfileLexer | `classes/smarty/src/Lexer/ConfigfileLexer.php` | — | 38 | __construct, replace, PrintTrace, yylex, yypushstate, yypopstate, yybegin, yylex1, yy_r1_1, yy_r1_2, yy_r1_3, yy_r1_4, yy_r1_5, yy_r1_6, yy_r1_7, yy_r1_8, yylex2, yy_r2_1, yy_r2_2, yy_r2_3, yy_r2_4, yy_r2_5, yy_r2_6, yy_… |
| TemplateLexer | `classes/smarty/src/Lexer/TemplateLexer.php` | — | 90 | __construct, PrintTrace, replace, isAutoLiteral, yylex, yypushstate, yypopstate, yybegin, yylex1, yy_r1_1, yy_r1_2, yy_r1_4, yy_r1_6, yy_r1_8, yy_r1_10, yy_r1_12, yylex2, yy_r2_1, yy_r2_4, yy_r2_6, yy_r2_8, yy_r2_10, yy_… |
| Base | `classes/smarty/src/ParseTree/Base.php` | — | 1 | to_smarty_php |
| Code | `classes/smarty/src/ParseTree/Code.php` | Base | 2 | __construct, to_smarty_php |
| Dq | `classes/smarty/src/ParseTree/Dq.php` | Base | 3 | __construct, append_subtree, to_smarty_php |
| DqContent | `classes/smarty/src/ParseTree/DqContent.php` | Base | 2 | __construct, to_smarty_php |
| Tag | `classes/smarty/src/ParseTree/Tag.php` | Base | 3 | __construct, to_smarty_php, assign_to_var |
| Template | `classes/smarty/src/ParseTree/Template.php` | Base | 6 | __construct, append_subtree, append_array, prepend_array, to_smarty_php |
| Text | `classes/smarty/src/ParseTree/Text.php` | Base | 3 | __construct, isToBeStripped, to_smarty_php |
| ConfigfileParser | `classes/smarty/src/Parser/ConfigfileParser.php` | — | 40 | __construct, parse_single_quoted_string, parse_double_quoted_string, parse_tripple_double_quoted_string, Trace, PrintTrace, tokenName, yy_destructor, yy_pop_parser_stack, __destruct, yy_get_expected_tokens, yy_is_expecte… |
| TemplateParser | `classes/smarty/src/Parser/TemplateParser.php` | — | 164 | __construct, insertPhpCode, errorRunDown, Trace, PrintTrace, tokenName, yy_destructor, yy_pop_parser_stack, __destruct, yy_get_expected_tokens, yy_is_expected_token, yy_find_shift_action, yy_find_reduce_action, yy_shift,… |
| BasePlugin | `classes/smarty/src/Resource/BasePlugin.php` | — | 7 | supportsCompiledTemplates, checkTimestamps, load, getContent, populate, populateTimestamp, getBasename |
| CustomPlugin | `classes/smarty/src/Resource/CustomPlugin.php` | BasePlugin | 6 | populate, getContent, getBasename |
| ExtendsPlugin | `classes/smarty/src/Resource/ExtendsPlugin.php` | BasePlugin | 5 | populate, populateTimestamp, getContent, getBasename, checkTimestamps |
| FilePlugin | `classes/smarty/src/Resource/FilePlugin.php` | BasePlugin | 6 | populate, populateTimestamp, getContent, getBasename, getFilePath, getResourceNameTimestamp |
| RecompiledPlugin | `classes/smarty/src/Resource/RecompiledPlugin.php` | BasePlugin | 2 | supportsCompiledTemplates, checkTimestamps |
| StreamPlugin | `classes/smarty/src/Resource/StreamPlugin.php` | RecompiledPlugin | 2 | populate, getContent |
| StringEval | `classes/smarty/src/Resource/StringEval.php` | RecompiledPlugin | 4 | populate, getContent, getBasename |
| StringPlugin | `classes/smarty/src/Resource/StringPlugin.php` | BasePlugin | 5 | populate, getContent, getBasename, checkTimestamps |
| Block | `classes/smarty/src/Runtime/Block.php` | — | 2 | __construct, callBlock |
| CaptureRuntime | `classes/smarty/src/Runtime/CaptureRuntime.php` | — | 7 | open, startRender, close, error, getBuffer, endRender |
| DefaultPluginHandlerRuntime | `classes/smarty/src/Runtime/DefaultPluginHandlerRuntime.php` | — | 3 | __construct, hasPlugin, getCallback |
| ForeachRuntime | `classes/smarty/src/Runtime/ForeachRuntime.php` | — | 3 | init, count, restore |
| InheritanceRuntime | `classes/smarty/src/Runtime/InheritanceRuntime.php` | — | 7 | init, endChild, instanceBlock, callChild, callParent, callBlock |
| TplFunctionRuntime | `classes/smarty/src/Runtime/TplFunctionRuntime.php` | — | 4 | callTemplateFunction, registerTplFunctions, getTplFunction |
| Security | `classes/smarty/src/Security.php` | — | 16 | __construct, isTrustedStaticClass, isTrustedStaticClassAccess, isTrustedTag, isTrustedSpecialSmartyVar, isTrustedModifier, isTrustedConstant, isTrustedStream, isTrustedResourceDir, isTrustedUri, enableSecurity, startTemp… |
| Smarty | `classes/smarty/src/Smarty.php` | \Smarty\TemplateBase | 90 | __construct, addExtension, getExtensions, setExtensions, templateExists, enableSecurity, disableSecurity, addTemplateDir, getTemplateDir, setTemplateDir, prependTemplateDir, addConfigDir, getConfigDir, setConfigDir, regi… |
| Template | `classes/smarty/src/Template.php` | TemplateBase | 36 | __construct, renderSubTemplate, _isSubTpl, assign, compileTemplateSource, getCachedContent, writeCachedContent, getTemplateId, capture_error, getCompiled, getCached, getInheritance, setInheritance, getCompiler, createCod… |
| Cached | `classes/smarty/src/Template/Cached.php` | GeneratedPhpFile | 13 | setValid, __construct, render, isCached, readCache, writeCache, getSource, setSource, getContent, isFresh |
| Compiled | `classes/smarty/src/Template/Compiled.php` | GeneratedPhpFile | 11 | load, render, compileAndWrite, isFresh, _decodeProperties |
| Config | `classes/smarty/src/Template/Config.php` | Source | 2 | createCompiler, getDefaultHandlerFunc |
| GeneratedPhpFile | `classes/smarty/src/Template/GeneratedPhpFile.php` | — | 5 | getTimeStamp, getNocacheCode, setNocacheCode |
| Source | `classes/smarty/src/Template/Source.php` | — | 13 | __construct, load, getDefaultHandlerFunc, getTimeStamp, getContent, _getDefaultTemplate, createCompiler, getSmarty, getBasename, getResourceName, getFullResourceName, getFilepath, isConfig |
| TemplateBase | `classes/smarty/src/TemplateBase.php` | Data | 22 | registerObject, unregisterObject, getCompileCheck, setCompileCheck, setCaching, setCacheLifetime, setCompileId, setCacheId, createData, getDebugTemplate, getDebug, getRegisteredObject, getLiterals, addLiterals, setLitera… |
| TestInstall | `classes/smarty/src/TestInstall.php` | — | 1 | testInstall |
| UndefinedVariable | `classes/smarty/src/UndefinedVariable.php` | Variable | 1 | __toString |
| Variable | `classes/smarty/src/Variable.php` | — | 8 | setValue, setNocache, __construct, getValue, __toString, preIncDec, postIncDec, isNocache |
| Thumbnail | `classes/thumbnail/thumbnail.class.php` | Image | 5 | setImgSource, setMaxSize, getImageData, getThumbData, Create |
| IXR_Base64 | `classes/xmlrpc/ixr_library.inc.php` | — | 2 | IXR_Base64, getXml |
| IXR_Client | `classes/xmlrpc/ixr_library.inc.php` | — | 6 | IXR_Client, query, getResponse, isError, getErrorCode, getErrorMessage |
| IXR_ClientMulticall | `classes/xmlrpc/ixr_library.inc.php` | IXR_Client | 3 | IXR_ClientMulticall, addCall, query |
| IXR_Date | `classes/xmlrpc/ixr_library.inc.php` | — | 6 | IXR_Date, parseTimestamp, parseIso, getIso, getXml, getTimestamp |
| IXR_Error | `classes/xmlrpc/ixr_library.inc.php` | — | 2 | IXR_Error, getXml |
| IXR_IntrospectionServer | `classes/xmlrpc/ixr_library.inc.php` | IXR_Server | 5 | IXR_IntrospectionServer, addCallback, call, methodSignature, methodHelp |
| IXR_Message | `classes/xmlrpc/ixr_library.inc.php` | — | 5 | IXR_Message, parse, tag_open, cdata, tag_close |
| IXR_Request | `classes/xmlrpc/ixr_library.inc.php` | — | 3 | IXR_Request, getLength, getXml |
| IXR_Server | `classes/xmlrpc/ixr_library.inc.php` | — | 11 | IXR_Server, serve, call, error, output, hasMethod, setCapabilities, getCapabilities, setCallbacks, listMethods, multiCall |
| IXR_Value | `classes/xmlrpc/ixr_library.inc.php` | — | 4 | IXR_Value, calculateType, getXml, isStruct |

---
Totals: 488 classes (114 Care2X-authored, 374 bundled); 1346 methods in Care2X-authored classes; 2339 in bundled classes. Generated programmatically; purposes for major classes hand-summarized.
