# Program Flowcharts

> Recovered historical documentation from the old Care2X help wiki (Wikicare). Snapshot 2012-04-23 of http://wiki.care2x.org:80/index.php/Program_Flowcharts ([Wayback](https://web.archive.org/web/20120423092634/http://wiki.care2x.org:80/index.php/Program_Flowcharts)). Content is dated (mostly ~2010) and may not reflect current Care2X.

Version deployment 1.1.0

* Modules
  + [MP 1.0 - Person registration](mp-1-0-person-registration.md "MP 1.0 - Person registration")
    - [MP 1.1 - Login](mp-1-1-login.md "MP 1.1 - Login")
    - [MP 1.2 - Initializations and mode check](mp-1-2-initializations-and-mode-check.md "MP 1.2 - Initializations and mode check")
      * MP 1.2.1 - Environment, script lock, initializations, objects creation
      * MP 1.2.2 - Validate inputs
      * MP 1.2.3 - Update data
      * MP 1.2.4 - Insert new data
      * MP 1.2.5 - Get person data
      * MP 1.2.6 - Get insurance data
    - [MP 1.3 - Load GUI mediator script](mp-1-3-load-gui-mediator-script.md "MP 1.3 - Load GUI mediator script")
  + [MP 2.0 - Person search](mp-2-0-person-search.md "MP 2.0 - Person search")
  + [MP 3.0 - Person advanced search](mp-3-0-person-advanced-search.md "MP 3.0 - Person advanced search")
  + [MA 1.0 - Patient admission](ma-1-0-patient-admission.md "MA 1.0 - Patient admission")
    - [MA 1.3 - Load GUI mediator](ma-1-3-load-gui-mediator.md "MA 1.3 - Load GUI mediator")
  + [MA 2.0 - Patient admission search](ma-2-0-patient-admission-search.md "MA 2.0 - Patient admission search")
  + [MA 3.0 - Archived admission search](ma-3-0-archived-admission-search.md "MA 3.0 - Archived admission search")
  + [MA 4.0 - Admission data display](ma-4-0-admission-data-display.md "MA 4.0 - Admission data display")
    - [MA 4.3 - Show admission options](https://web.archive.org/web/2015/http://wiki.care2x.org/index.php?title=MA_4.3_-_Show_admission_options&action=edit&redlink=1 "MA 4.3 - Show admission options (page does not exist)")

Environment

* [E 1.0 - Load global environment](e-1-0-load-global-environment.md "E 1.0 - Load global environment")
* E 2.0 - Resolving global variables
* E 3.0 - Load user configurations
* E 4.0 - Load language tables

Authentication

* [AU 1.0 - Password check routine](au-1-0-password-check-routine.md "AU 1.0 - Password check routine")
  + AU 1.1 - Initialization
  + AU 1.2 - Resetting 2nd level lock cookie
  + AU 1.3 - Checking if already logged in globally
  + AU 1.4 - Checking authentication data

Database

* [DB 1.0 - Establishing a db connection](db-1-0-establishing-a-db-connection.md "DB 1.0 - Establishing a db connection")
* [DB 2.1 - Load db error message language table](db-2-1-load-db-error-message-language-table.md "DB 2.1 - Load db error message language table")
* DB 2.3 - Load db specific functions

User Interface

* GUI 1.1 - Loading copyright notice
* GUI 2.0 - Header tags for password check routine (AU 1.0)
* GUI 2.1 - Additional user interface for AU 1.0
* GUI 2.2 - Login interface
* GUI 3.0 - Load character set function
* GUI 5.0 - Load image functions
* GUI 6.0 - Load patient search key input mask

Protection

* [PR 4.0 - Script self-run protection](pr-4-0-script-self-run-protection.md "PR 4.0 - Script self-run protection")
* PR 5.0 - Time out check routine

Script locking

* [SL 1.0 - Script locking routine](sl-1-0-script-locking-routine.md "SL 1.0 - Script locking routine")
* SL 1.1 - Initial & decrypt sid cookie

Checkers

* CH 1.0 - Browser language check

<< Return to [Developer's Manual](developers-manual.md "Developer's Manual")
