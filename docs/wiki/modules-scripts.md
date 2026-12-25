# Modules' Scripts

> Recovered historical documentation from the old Care2X help wiki (Wikicare). Snapshot 2012-07-06 of http://wiki.care2x.org:80/index.php/Modules'_Scripts ([Wayback](https://web.archive.org/web/20120706042951/http://wiki.care2x.org:80/index.php/Modules'_Scripts)). Content is dated (mostly ~2010) and may not reflect current Care2X.

This is the listing of the modules and the scripts that correspond to the functions.

### Patient/Person registration

:   Module's directory :

    /modules/registration\_admission

    </dd>

|  |  |  |  |  |  |
| --- | --- | --- | --- | --- | --- |
| **Module name** | **Function** | **Filename** | **Auxillary**(included) file | **Language table files** | **Help file** |
| Patient registration | Module's directory | /modules/registration\_admission |  |  |  |
|  | Password checker | patient\_register\_pass.php | [(see pass checker files)](https://web.archive.org/web/2015/http://wiki.care2x.org/index.php?title=(see_pass_checker_files)&action=edit&redlink=1 "(see pass checker files) (page does not exist)") |  |  |
|  | New patient data entry | patient\_register.php |  |  |  |
|  | Patient search | patient\_register\_search.php |  |  |  |
|  | Archive search | patient\_register\_archive.php |  |  |  |
|  | Show patient/person's registration data | patient\_register\_show.php |  |  |  |

### Patient admission (inpatient & outpatient)

:   Module's directory :

    /modules/registration\_admission

    </dd>

|  |  |  |  |  |  |
| --- | --- | --- | --- | --- | --- |
| **Module name** | **Function** | **Filename** | **Auxillary**(included) file | **Language table files** | **Help file** |
| Patient admission | Module's directory | /modules/registration\_admission |  |  |  |
|  | Password checker | aufnahme\_pass.php | [(see pass checker files)](https://web.archive.org/web/2015/http://wiki.care2x.org/index.php?title=(see_pass_checker_files)&action=edit&redlink=1 "(see pass checker files) (page does not exist)") |  |  |
|  | New admission data entry | aufnahme\_start.php |  |  |  |
|  | Admissions search | aufnahme\_daten\_such.php |  |  |  |
|  | Archived admissions search | aufnahme\_list.php |  |  |  |
|  | Show admission's data | aufnahme\_daten\_zeigen.php |  |  |  |

### Nursing ward (station)

:   Module's directory :

    /modules/nursing

    </dd>

|  |  |  |  |  |  |
| --- | --- | --- | --- | --- | --- |
| **Module name** | **Function** | **Filename** | **Auxillary**(included) file | **Language table files** | **Help file** |
| Nursing ward (station) | Module's directory | /modules/nursing |  |  |  |
|  | Submenu page | nursing.php |  |  |  |
|  | Password checker | nursing-station-pass.php | [(see pass checker files)](https://web.archive.org/web/2015/http://wiki.care2x.org/index.php?title=(see_pass_checker_files)&action=edit&redlink=1 "(see pass checker files) (page does not exist)") |  |  |
|  | Patient's chart folder pop-up | nursing-station-patientdaten-kurve.php | (see [Patient's chart folder](https://web.archive.org/web/2015/http://wiki.care2x.org/index.php?title=Patient%27s_chart_folder&action=edit&redlink=1 "Patient's chart folder (page does not exist)")) |  |  |
|  | Ward's remark/notes on patient | nursing-station-remarks.php |  |  |  |
|  | Transfer patient | nursing-station-transfer-select.php | nursing-station-transfer-save.php |  |  |
|  | Discharge patient | nursing-station-patient-release.php |  |  |  |

<< Return to [Developer's Manual](developers-manual.md "Developer's Manual")
