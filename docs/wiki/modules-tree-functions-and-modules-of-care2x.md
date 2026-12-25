# Modules' Tree Functions and modules of Care2x

> Recovered historical documentation from the old Care2X help wiki (Wikicare). Snapshot 2013-09-26 of http://wiki.care2x.org:80/index.php/Modules'_Tree_Functions_and_modules_of_Care2x ([Wayback](https://web.archive.org/web/20130926091558/http://wiki.care2x.org:80/index.php/Modules'_Tree_Functions_and_modules_of_Care2x)). Content is dated (mostly ~2010) and may not reflect current Care2X.

**Modules and functionalities tree** (deployment 1.1)

* Home
  + Headlines previewer
    - News viewer
    - News editor
    - Working hours viewer
    - Department lister
      * Department news previewer
        + News viewer
        + News editor
    - News previewer of departments
      * News viewer
      * News editor
    - Cafeteria module
      * News previewer
        + News viewer
        + Cafeteria editor
          - Publish news
          - Create products list
          - Create prices list
      * Menu for today display
        + Menu plan viewer
        + Prices viewer
    - Calendar module
      * OR Nurse duty (day)
      * OR Nurse duty (month)
      * Doctor-on-duty (month)
      * OR logbook
      * OR logbook search
      * OR logbook archive
      * Select department
    - Help module
    - Credits viewer
* Appointments
  + List by date
  + List by department
  + List by physician/clinician
    - Edit appointment
    - Start admission
    - Cancel Appointment
    - View person's registration data
* Person
  + Person registration
    - New person registration
    - Search person registration
    - Advanced search for person registration
      * Registration data viewer
        + Update data
        + Admit as inpatient (starts the admission module)
        + Admit as outpatient (starts the admission module)
        + Options to:
          - Schedule appointment
          - View person's EMR
            * Encounter lister
            * Medocs records lister (entry opens Medocs module)
            * DRG records lister (entry opens DRG module)
            * Diagnostic test results and reports lister (entry opens viewer)
            * Prescriptions viewer
            * Notes & Reports records viewer
              + Several [types of notes and report records](https://web.archive.org/web/2015/http://wiki.care2x.org/index.php?title=Types_of_notes_and_report_records&action=edit&redlink=1 "Types of notes and report records (page does not exist)") (default 24)
                - Print notes or report as PDF
            * Immunization lister
            * Measurements lister
            * Birth details viewer
            * Pregnancies lister (for females)
            * Database record's history viewer
            * Print registration data as PDF
* Admission
  + New patient admission
    - Search registered person
  + Search admitted patient
  + Advanced/archive search
    - Admission data viewer
      * Update data
      * Barcode labels generator
      * Wristbands generator
      * Shortcut to ward or clinic
      * Options for this admission:
        + Confirmation of inability to work
          - Confirmation form print generator
        + Charts folder
          - Colored bars visual event signaller
          - Nurse (nursing) report
          - Physician orders
          - Diagnostics reports
          - DRG module
          - Laboratory reports
          - Encounter images
          - Test schedule request generator
          - Chart
            * Temperature chart
            * Blood pressure chart
            * Daily diet plan
            * Allery information
            * Diagnoses (text)
            * Therapy (text)
            * Daily notes
            * Notes Auxilliary diagnosis and therapies
            * Prescriptions, dosage and application
            * Daily medical dosage and application reports
            * Daily IV reports
            * Daily Physical therapy notes
            * Material usage notes
        + Diagnostic results lister
        + Medocs module
        + DRG module
          - DRG group
            * Search a group
            * Group quick list
            * Group to diagnoses/procedures quick resolution
            * Create new group
          - Diagnoses
            * Search diagnosis codes
            * Diagnoses quick list
            * Select category
            * Select localization
          - Therapies
            * Search therapy/procedure codes
            * Procedure codes quick list
            * Select category
            * Select localization
        + Prescriptions
        + Notes & Reports records viewer
          - Several [types of notes and report records] (default 24)
            * Print notes or report as PDF
        + Immunization
        + Measurements
        + Pregnancies (females)
        + Birth details
        + View patient's personal registration data
        + Update patient's personal registration data
        + Database record's history viewer
        + Print admission data as PDF
        + Cancel admission
* Ambulatory
  + Department selector
    - Appointment viewer
    - Pending request processor
    - Department news
      * News previewer
        + News viewer
      * News editor
    - Outpatient clinic
      * Patients waiting list
        + Admit patient
      * Clinic's quick informer
        + Doctor on duty contact info viewer
      * Admitted inpatients list
        + Patient ID photo viewer
        + Start admission data viewer
        + Clinic notes editor
        + Patient transfer
        + Patient discharge
        + Charts folder
          - Chart
            * Temperature chart
            * Blood pressure chart
            * Daily diet plan
            * Allery information
            * Diagnoses (text)
            * Therapy (text)
            * Daily notes
            * Notes Auxilliary dianoses and therapies
            * Prescriptions, dosage and application
            * Daily medical dosage and application reports
            * Daily IV reports
            * Daily Physical therapy notes
            * Material usage notes
* Medocs
  + Create new document
    - Search patient
      * Display document
        + Print medocs document as PDF
  + Search patient
    - Display document
      * Print medocs document as PDF
* Doctors
  + Docs-on-duty quick viewer
    - Doctor's contact info viewer
    - Doctors-on-duty month viewer
      * Doctor's contact info viewer
  + Docs-on-duty scheduler
    - Department selector
    - Doctor selector
    - Doctor's contact info viewer
  + Doctors' list
    - Department selector
    - Search employee/doctor
    - Add new doctor
  + News
    - News previewer
      * News viewer
      * News editor
* Nursing
  + Quick view of wards' occupancy status
    - Nursing ward
  + Nursing wards list
    - Nursing ward
      * Inpatient waiting list
        + Show waiting patients assigned to ward
        + Show all waiting patients
        + Assign inpatient to room and bed
      * Ward's status quick informer
        + Doctor-on-duty list
          - Doctor-on-duty contact info pop-up viewer
      * Ward occupancy
        + Ward rooms
          - Beds
            * Search patient for assigning to bed
              + Assign bed
              + Lock bed
            * Unlock bed
            * Patients list
              + Patient ID photo viewer
              + Start admission data viewer
              + Clinic notes editor
              + Patient transfer
                - Transfer to another room or bed
                - Transfer to another ward or department
              + Patient discharge
              + Charts folder
                - Chart
                  * Temperature chart
                  * Blood pressure chart
                  * Daily diet plan
                  * Allery information
                  * Diagnoses (text)
                  * Therapy (text)
                  * Daily notes
                  * Notes Auxilliary dianoses and therapies
                  * Prescriptions, dosage and application
                  * Daily medical dosage and application reports
                  * Daily IV reports
                  * Daily Physical therapy notes
                  * Material usage notes
                - Nursing report
                  * Nursing report/observation
                  * Report on effectivity of nursing intervention
                - Doctor's Orders
                  * Orders
                  * Inquiry to the doctor
                - Test results
                - DRG composite
                - Fotos
                  * Thumbnail index
                  * Images display
                  * Image manipulation with ImageJ Basicviewer (Java applet)
                  * Image processing with ImageJ (Java applet)
                - Test request form generation and submission
  + Search a patient
  + Archive
    - Calendar
      * Quick view of archived wards' occupancy status
        + Archived ward occupancy
        + Open ward for management
      * Back to archive calendar
  + Ward management
    - Create ward
    - Wards profiles
      * List wards
      * Create rooms and beds
      * Temporary close ward
      * Irreversibly close ward
  + Nurses' list
    - Department selector
    - Search employee/nurse
    - Add new nurse
  + News
    - News previewer
      * News viewer
      * News editor
* OR
  + OR Doctor
    - OR Documentation
      * Create new document
        + Search a patient
        + Change the department
      * Search document
        + Search in one department
        + Search in all departments
        + Update data
        + Change the department
      * Search in archive
        + Update data
        + Change the department
    - Doc-on-duty quick viewer
      * Doctor's contact info viewer
      * Doctors-on-duty month viewer
        + Doctor's contact info viewer
  + OR Nursing
    - OR nursing logbook
      * Document new operation
        + Change department
        + Change operating room
        + Display previous operation documents
        + Search a patient
        + Start documentation
          - Intra-operative diagnosis notes
          - Intra-operative therapy notes
          - OP results notes
          - OP times data
            * Patient's entry and exit times
            * OR start and end times
            * Idle times
              + Select reason/cause of idle times
            * Casting start and end times
            * Reposition start and end times
          - Surgeons, assistants data
          - OR nurse data
          - Type of anesthesia data
          - Anesthetist data
          - DRG module
            * DRG group
              + Search a group
              + Group quick list
              + Group to diagnoses/procedures quick resolution
              + Create new group
            * Diagnoses
              + Search diagnosis codes
              + Diagnoses quick list
              + Select category
              + Select localization
            * Therapies
              + Search therapy/procedure codes
              + Procedure codes quick list
              + Select category
              + Select localization
          - OP Material documentation
            * Search op material
            * Manual material entry
          - Search documents
          - Search in archive
          - Start new operation document
      * Search document
        + Update/edit document
      * Search in archive
        + Update/edit document
    - OR nurse-on-duty quick viewer
      * OR nurse-on-duty contact info viewer
        + OR nurse-on-duty month viewer
          - Nurse-on-duty contact info viewer
          - OR nurse-on-duty scheduler
    - OR nurse-on-duty scheduler
    - Work on standby duty documentation
  + OR Anesthesia Nursing
    - OR Nurse-on-duty quick viewer
    - OR Nurse-on-duty month plan viewer
      * OR Nurse-on-duty scheduler
        + - Nurse list pop-up selector
          - Nurse standby contact info pop-up viewer
    - OR Nurse-on-duty scheduler
      * Nurse list pop-up selector
      * Nurse standby contact info pop-up viewer
* Laboratories
  + Medical laboratory
    - Test request form
      * Search patient
      * Print form
      * Send request
    - Process pending test requests
      * Select request form
      * Print form
      * Enter test results, create results report
        + Results entry form
          - Results viewer
            * Graphic plotter
          - Parameter group selector
      * Mark request as done
    - View test result reports
      * Search patient
        + Results viewer
          - Graphic plotter
    - Create new test results report
      * Search patient
        + Job batch number entry
        + Results entry form
          - Job batch number entry
          - Results viewer
            * Graphic plotter
          - Parameter group selector
  + Pathological laboratory
    - Test request form
      * Search patient
      * Print form
      * Send request
    - Process pending test requests
      * Select request form
      * Print form
      * Enter test results, create results report
        + Results entry form
      * Mark request as done
  + Bacteriological laboratory
    - Test request form
      * Search patient
      * Print form
      * Send request
    - Process pending test requests
      * Select request form
      * Print form
      * Enter test results, create results report
        + Results entry form
      * Mark request as done
  + Blood bank
    - Request blood products
      * Search patient
      * Print form
      * Send request
    - Process pending blood products request
      * Select request form
      * Print form
      * Enter product data
      * Mark as as done
  + Administration
    - Medical laboratory test parameters lister
    - Select parameter group
    - Edit parameter
      * Name
      * Unit or measurement
      * Normal range upper boundary
      * Normal range lower boundary
      * Upper critical level value
      * Lower critical level value
      * Uppor toxic level value
      * Lower toxic level value
* Radiology
  + Test request form
    - Search patient
    - Print form
    - Send request
  + Process pending test requests
    - Select request form
    - Print form
    - Enter test results, create results report
      * Results entry form
      * Print form
    - Mark request as done
  + Dicom viewer
    - Select dicom viewer application
    - Search dicom images
      * View dicom images
  + Upload dicom files
    - Search patient
      * Enter related information
      * Select dicom files
      * Upload files
      * Select number of files to upload
      * Review recently uploaded dicom images with dicom viewer
  + Select dicom viewer application
  + News
    - News previewer
      * News viewer
    - News editor
* Pharmacy
  + Ordering
    - Search product
    - My product catalog viewer
    - Transfer product to order sheet
    - Delete product from order sheet
    - Send order sheet
  + How to order (help)
  + My product catalog
    - Search product
    - Show product information
    - Add product to catalog
  + Order archive
    - Search archived orders
      * Archived order viewer
  + Pharmaceutical products database
    - Enter new product info in the database
    - Search product in the database
    - Product management
      * Search
      * Viewer
      * Update
      * Delete
  + Links to pharmaceutical index
  + Orderbot - automatic order reception
    - New order sheets lister
      * New order sheet viewer
        + Print order sheet
  + News
    - News previewer
      * News viewer
    - News editor
* Medical Depot
  + Ordering
    - Search product
    - My product catalog viewer
    - Transfer product to order sheet
    - Delete product from order sheet
    - Send order sheet
  + How to order (help)
  + My product catalog
    - Search product
    - Show product information
    - Add product to catalog
  + Order archive
    - Search archived orders
      * Archived order viewer
  + Medical products database
    - Enter new product info in the database
    - Search product in the database
    - Product management
      * Search
      * Viewer
      * Update
      * Delete
  + Medibot - automatic order reception
    - New order sheets lister
      * New order sheet viewer
        + Print order sheet
* Telephone Directory
  + Search
  + List directory entries
  + Enter new phone data
* Technical support
  + Request for repair support
  + Activate Repabot - automatic repair request reception
    - New requests lister
      * New request viewer
        + Print request
  + Report finished repair jobs
  + Repair jobs archive
  + Send inquiry to the technical department
    - Sent inquiries lister
      * Sent inquiry/reply viewer
  + Activate Q-Bot - automatic inquiry reception
    - New inquiries lister
      * New inquiry viewer
      * Write reply
* EDP (Electronic data processing) department
  + Access permission
    - Search an employee
    - Create new user
    - List all users
      * Change access permission levels
      * Lock access permission
      * Delete access permission
  + SQL database
    - Start phpmyadmin database administration
  + System Administration
    - Access permission
      * Search an employee
      * Create new user
      * List all users
        + Change access permission levels
        + Lock access permission
        + Delete access permission
    - Manage sql database with phpmyadmin
    - Set date format
    - Currency administration
      * Enter new currency
      * Select main currency
      * Delete currency information
    - Configuration options
      * Main menu items
        + Hide/show menu items
        + Change list order or menu items
      * Main menu display
        + Set/unset main menu frame resize
        + Set main menu frame width in pixels
        + Set border color
        + Allow/disallow multiple language selection
        + Set default language in case of single language mode
      * Data entry forms
        + Hide/show entry form items
      * Select theme of control buttons and images
  + News
    - News previewer
      * News viewer
    - News editor
* Intranet Email
  + Login
    - Create new mail
    - View mails
  + Register new mail account
* Internet Email
* Special tools
  + eComBill
    - Create billable service items
    - Create billable laboratory service items
    - Search patient
    - Enter service bill
    - Enter lab service bill
    - Create final bill
  + Personnel manager
    - Search employee
      * Employment data viewer
        + Assign employee as doctor to a department
        + Assign employee as nurse to a department
        + Add phone and contact information
    - Register new person
      * Search person
    - Person registration viewer
      * Add new employee
        + Employment data viewer
          - Assign employee as doctor to a department
          - Assign employee as nurse to a department
          - Add phone and contact information
  + Insurance company manager
    - Enter new insurance company data
    - Search insurance company
    - List all companies
  + Address manager
    - Enter new address data
    - Search address
    - List all addresses
  + Photolab
    - Search patient/encounter
    - Select image files
    - Select number of image files to upload
    - Upload image files
    - Preview selected or uploaded images files
  + CARE-CAM
  + Video Security
    - Select camera
  + Standby duty documentation
  + Calendar
    - OR Nurse duty (day)
      * OR Nurse duty (month)
    - Doctor-on-duty (month)
    - OR logbook
    - OR logbook search
    - OR logbook archive
      * Select department
  + News
    - News viewer
    - News editor
  + Calculator
  + Clock
  + Configuration options
    - Color configurations
    - Extended color configurations
    - Select/hide/show mascot
    - GUI template selection
    - Alternate display format selection
  + Access Password
    - Change password
  + Ticket support
  + Newsserver
* Login
  + Enter workstation's relevant data
    - Department
    - Ward
    - Ward room or OR room number
    - Room's telephone number
    - Room's intercom number

<< Return to [Developer's Manual](developers-manual.md "Developer's Manual")
