# Security grep-gate counts (fixed patterns, static)

Files scanned: 1150 (*.php/*.tpl first-party, excl. vendor/, classes/, language/, cache/, uploads/, docs/, help/). Patterns: see README.md / count_patterns.py docstring. Comment lines count (grep parity).

## Headline totals

| category | count | files |
|---|---:|---:|
| interpolated_sql | 857 | 122 |
| concatenated_sql | 420 | 92 |
| execute_total | 933 | 210 |
| execute_no_params | 506 | 134 |
| selectlimit_no_params | 22 | 17 |
| addslashes | 26 | 13 |
| echo_var | 9961 | 591 |
| superglobal_echo | 50 | 33 |
| forms_total | 389 | 303 |
| post_forms | 240 | 213 |
| get_action_links | 37 | 27 |
| get_action_handlers | 218 | 141 |
| unserialize_total | 6 | 2 |
| unserialize_no_allowed_classes | 5 | 2 |
| weak_rand | 2 | 1 |
| makerand | 0 | 0 |
| extract_calls | 50 | 30 |
| htmlspecialchars | 114 | 39 |
| header_location_var | 276 | 186 |
| php_eval | 3 | 2 |
| md5_calls | 1 | 1 |
| move_uploaded_file | 4 | 3 |
| javascript_href | 940 | 376 |
| builder_calls | 133 | 51 |
| where_assignments | 7 | 3 |

## Per module

| module | files | interpolated_sql | concatenated_sql | execute_total | execute_no_params | selectlimit_no_params | addslashes | echo_var | superglobal_echo | forms_total | post_forms | get_action_links | get_action_handlers | unserialize_total | unserialize_no_allowed_classes | weak_rand | makerand | extract_calls | htmlspecialchars | header_location_var | php_eval | md5_calls | move_uploaded_file | javascript_href | builder_calls | where_assignments |
|---|---:|---:|---:|---:|---:|---:|---:|---:|---:|---:|---:|---:|---:|---:|---:|---:|---:|---:|---:|---:|---:|---:|---:|---:|---:|---:|
| (root) | 5 | 0 | 0 | 0 | 0 | 0 | 0 | 13 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 |
| css | 9 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 |
| global_conf | 5 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 |
| gui | 162 | 0 | 0 | 0 | 0 | 0 | 0 | 36 | 1 | 32 | 14 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 3 | 0 | 0 | 0 | 0 | 7 | 0 | 0 |
| include | 106 | 632 | 231 | 637 | 314 | 3 | 0 | 565 | 1 | 8 | 5 | 4 | 1 | 6 | 5 | 0 | 0 | 8 | 30 | 6 | 2 | 1 | 1 | 23 | 56 | 7 |
| installer | 64 | 0 | 2 | 4 | 3 | 0 | 0 | 8 | 0 | 2 | 2 | 0 | 0 | 0 | 0 | 2 | 0 | 1 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 |
| js | 1 | 0 | 0 | 0 | 0 | 0 | 0 | 1 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 1 | 0 | 0 | 0 | 0 | 0 | 0 | 0 |
| main | 74 | 12 | 8 | 26 | 25 | 0 | 0 | 394 | 4 | 18 | 10 | 0 | 9 | 0 | 0 | 0 | 0 | 0 | 24 | 16 | 0 | 0 | 0 | 36 | 0 | 0 |
| modules | 1 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 |
| modules/address | 9 | 0 | 0 | 0 | 0 | 0 | 0 | 132 | 0 | 5 | 3 | 0 | 2 | 0 | 0 | 0 | 0 | 1 | 0 | 2 | 0 | 0 | 0 | 6 | 0 | 0 |
| modules/ambulatory | 11 | 0 | 0 | 0 | 0 | 0 | 0 | 322 | 0 | 3 | 3 | 0 | 7 | 0 | 0 | 0 | 0 | 0 | 0 | 5 | 0 | 0 | 0 | 39 | 0 | 0 |
| modules/appointment_scheduler | 7 | 0 | 0 | 0 | 0 | 0 | 0 | 54 | 0 | 1 | 1 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 1 | 0 | 0 | 0 | 2 | 0 | 0 |
| modules/cafeteria | 20 | 14 | 12 | 16 | 13 | 0 | 0 | 202 | 0 | 10 | 5 | 2 | 7 | 0 | 0 | 0 | 0 | 0 | 0 | 4 | 0 | 0 | 0 | 8 | 0 | 0 |
| modules/calendar | 4 | 0 | 0 | 0 | 0 | 0 | 0 | 32 | 0 | 1 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 1 | 0 | 0 | 0 | 6 | 0 | 0 |
| modules/dept_admin | 9 | 0 | 2 | 1 | 1 | 0 | 0 | 206 | 0 | 3 | 3 | 0 | 3 | 0 | 0 | 0 | 0 | 3 | 1 | 3 | 0 | 0 | 2 | 10 | 6 | 0 |
| modules/doctors | 12 | 0 | 0 | 1 | 0 | 0 | 0 | 103 | 0 | 4 | 2 | 0 | 4 | 0 | 0 | 0 | 0 | 0 | 0 | 6 | 0 | 0 | 0 | 19 | 5 | 0 |
| modules/drg | 14 | 7 | 0 | 0 | 0 | 0 | 1 | 510 | 0 | 17 | 7 | 2 | 9 | 0 | 0 | 0 | 0 | 0 | 2 | 12 | 0 | 0 | 0 | 62 | 4 | 0 |
| modules/ecombill | 28 | 0 | 0 | 10 | 3 | 0 | 0 | 79 | 0 | 16 | 15 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 7 | 0 | 0 | 0 | 29 | 0 | 0 |
| modules/fotolab | 14 | 0 | 5 | 4 | 4 | 0 | 2 | 151 | 2 | 7 | 4 | 0 | 1 | 0 | 0 | 0 | 0 | 0 | 1 | 3 | 1 | 0 | 0 | 14 | 0 | 0 |
| modules/hxp | 7 | 4 | 2 | 2 | 2 | 0 | 0 | 4 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 3 | 0 | 0 | 0 | 0 | 0 | 6 | 0 |
| modules/immunization | 9 | 0 | 0 | 0 | 0 | 0 | 0 | 153 | 0 | 5 | 3 | 0 | 2 | 0 | 0 | 0 | 0 | 1 | 0 | 2 | 0 | 0 | 0 | 5 | 0 | 0 |
| modules/insurance_co | 9 | 0 | 0 | 0 | 0 | 0 | 0 | 174 | 0 | 5 | 3 | 0 | 2 | 0 | 0 | 0 | 0 | 1 | 0 | 2 | 0 | 0 | 0 | 6 | 0 | 0 |
| modules/intranet_email | 13 | 28 | 24 | 28 | 27 | 0 | 4 | 222 | 1 | 9 | 5 | 0 | 1 | 0 | 0 | 0 | 0 | 0 | 1 | 5 | 0 | 0 | 0 | 19 | 0 | 0 |
| modules/laboratory | 38 | 3 | 22 | 9 | 0 | 0 | 0 | 494 | 0 | 10 | 5 | 0 | 5 | 0 | 0 | 0 | 0 | 0 | 3 | 17 | 0 | 0 | 0 | 79 | 7 | 0 |
| modules/med_depot | 7 | 1 | 1 | 1 | 1 | 0 | 0 | 67 | 1 | 1 | 0 | 1 | 2 | 0 | 0 | 0 | 0 | 0 | 1 | 1 | 0 | 0 | 0 | 5 | 0 | 0 |
| modules/medocs | 17 | 0 | 1 | 5 | 0 | 0 | 0 | 143 | 0 | 2 | 2 | 0 | 2 | 0 | 0 | 0 | 0 | 0 | 0 | 5 | 0 | 0 | 0 | 8 | 2 | 0 |
| modules/myintranet | 4 | 0 | 1 | 0 | 0 | 0 | 1 | 22 | 0 | 1 | 1 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 2 | 0 | 0 | 0 | 1 | 0 | 0 |
| modules/news | 23 | 2 | 1 | 4 | 4 | 0 | 0 | 110 | 0 | 5 | 2 | 0 | 2 | 0 | 0 | 0 | 0 | 0 | 0 | 2 | 0 | 0 | 0 | 5 | 0 | 0 |
| modules/nursing | 50 | 14 | 21 | 24 | 2 | 5 | 0 | 1515 | 22 | 33 | 25 | 0 | 40 | 0 | 0 | 0 | 0 | 4 | 0 | 47 | 0 | 0 | 0 | 175 | 14 | 0 |
| modules/nursing_or | 12 | 1 | 0 | 1 | 0 | 0 | 0 | 136 | 0 | 2 | 0 | 2 | 4 | 0 | 0 | 0 | 0 | 0 | 0 | 6 | 0 | 0 | 0 | 19 | 5 | 0 |
| modules/op_document | 9 | 15 | 8 | 6 | 6 | 4 | 11 | 296 | 1 | 5 | 5 | 1 | 4 | 0 | 0 | 0 | 0 | 0 | 4 | 5 | 0 | 0 | 0 | 6 | 0 | 0 |
| modules/or | 1 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 |
| modules/or_admin | 5 | 0 | 0 | 0 | 0 | 0 | 0 | 88 | 0 | 2 | 2 | 0 | 4 | 0 | 0 | 0 | 0 | 1 | 0 | 2 | 0 | 0 | 0 | 6 | 2 | 0 |
| modules/or_logbook | 27 | 41 | 17 | 27 | 27 | 2 | 0 | 572 | 7 | 18 | 10 | 5 | 11 | 0 | 0 | 0 | 0 | 0 | 11 | 33 | 0 | 0 | 0 | 50 | 0 | 0 |
| modules/pdfmaker | 26 | 1 | 2 | 2 | 2 | 0 | 0 | 1 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 10 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 |
| modules/personell_admin | 21 | 3 | 0 | 3 | 3 | 3 | 0 | 251 | 0 | 3 | 2 | 0 | 1 | 0 | 0 | 0 | 0 | 4 | 0 | 6 | 0 | 0 | 0 | 14 | 2 | 0 |
| modules/pharmacy | 6 | 0 | 0 | 0 | 0 | 0 | 0 | 11 | 0 | 0 | 0 | 1 | 1 | 0 | 0 | 0 | 0 | 0 | 0 | 1 | 0 | 0 | 0 | 3 | 0 | 0 |
| modules/pharmacy_tz | 29 | 2 | 7 | 23 | 10 | 0 | 0 | 304 | 2 | 6 | 4 | 2 | 6 | 0 | 0 | 0 | 0 | 0 | 0 | 6 | 0 | 0 | 0 | 24 | 1 | 0 |
| modules/phone_directory | 19 | 1 | 0 | 3 | 3 | 0 | 0 | 227 | 1 | 13 | 11 | 0 | 8 | 0 | 0 | 0 | 0 | 1 | 2 | 9 | 0 | 0 | 0 | 10 | 9 | 0 |
| modules/prescription_tz | 4 | 0 | 3 | 8 | 0 | 0 | 0 | 12 | 0 | 3 | 2 | 0 | 4 | 0 | 0 | 0 | 0 | 0 | 0 | 1 | 0 | 0 | 0 | 4 | 0 | 0 |
| modules/products | 25 | 26 | 9 | 11 | 11 | 2 | 2 | 214 | 2 | 24 | 9 | 7 | 12 | 0 | 0 | 0 | 0 | 0 | 0 | 13 | 0 | 0 | 1 | 28 | 1 | 0 |
| modules/radiology | 26 | 0 | 0 | 0 | 0 | 0 | 0 | 253 | 1 | 13 | 2 | 0 | 3 | 0 | 0 | 0 | 0 | 1 | 0 | 4 | 0 | 0 | 0 | 33 | 0 | 0 |
| modules/registration_admission | 86 | 8 | 4 | 14 | 0 | 0 | 0 | 814 | 1 | 23 | 22 | 2 | 18 | 0 | 0 | 0 | 0 | 14 | 0 | 18 | 0 | 0 | 0 | 56 | 12 | 0 |
| modules/stock_tz | 36 | 0 | 0 | 7 | 1 | 0 | 0 | 184 | 0 | 15 | 15 | 0 | 3 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 54 | 0 | 0 |
| modules/supplier | 17 | 24 | 10 | 13 | 13 | 1 | 1 | 128 | 2 | 12 | 6 | 6 | 13 | 0 | 0 | 0 | 0 | 0 | 0 | 1 | 0 | 0 | 0 | 19 | 1 | 0 |
| modules/system_admin | 37 | 5 | 15 | 33 | 21 | 0 | 4 | 562 | 1 | 34 | 20 | 0 | 22 | 0 | 0 | 0 | 0 | 0 | 9 | 19 | 0 | 0 | 0 | 37 | 0 | 0 |
| modules/tech | 13 | 13 | 10 | 10 | 10 | 2 | 0 | 97 | 0 | 14 | 8 | 2 | 5 | 0 | 0 | 0 | 0 | 0 | 13 | 3 | 0 | 0 | 0 | 10 | 0 | 0 |
| modules/tools | 4 | 0 | 0 | 0 | 0 | 0 | 0 | 3 | 0 | 1 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 2 | 0 | 0 |
| modules/video_monitor | 4 | 0 | 0 | 0 | 0 | 0 | 0 | 9 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 1 | 0 | 0 | 0 | 0 | 0 | 0 | 0 |
| plugins | 11 | 0 | 2 | 0 | 0 | 0 | 0 | 87 | 0 | 3 | 2 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 4 | 0 | 0 | 0 | 0 | 1 | 0 | 0 |
| **TOTAL** | 1150 | **857** | **420** | **933** | **506** | **22** | **26** | **9961** | **50** | **389** | **240** | **37** | **218** | **6** | **5** | **2** | **0** | **50** | **114** | **276** | **3** | **1** | **4** | **940** | **133** | **7** |
