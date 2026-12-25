# Admission status codes

> Recovered historical documentation from the old Care2X help wiki (Wikicare). Snapshot 2012-09-19 of http://wiki.care2x.org:80/index.php/Admission_status_codes ([Wayback](https://web.archive.org/web/20120919035320/http://wiki.care2x.org:80/index.php/Admission_status_codes)). Content is dated (mostly ~2010) and may not reflect current Care2X.

**table: *care\_encounter***

* status: pre-admission

|  |  |
| --- | --- |
| *Field* | *Content* |
| encounter\_date | Date (YYYY-MM-dd) |
| encounter\_status | empty |
| is\_discharged | 0 (or empty) |
| in\_ward | 0 (or empty) |
| in\_dept | 0 (or empty) |
| is\_discharged | 0 (or empty) |
| status | empty (or "normal") |

* status: cancelled

|  |  |
| --- | --- |
| *Field* | *Content* |
| encounter\_status | "cancelled" |
| status | "void" (or "inactive") |

* status: admitted

|  |  |
| --- | --- |
| *Field* | *Content* |
| encounter\_status | "disallow\_cancel" |
| in\_ward | 1 |
| in\_dept | 0 |

* status: outpatient (acknowledged admission)

|  |  |
| --- | --- |
| *Field* | *Content* |
| encounter\_status | "disallow\_cancel" |
| in\_ward | 0 |
| in\_dept | 1 |

* status: post-admission(or discharged)

|  |  |
| --- | --- |
| *Field* | *Content* |
| encounter\_status | "disallow\_cancel" |
| is\_discharged | 1 |
| discharge\_date | Date (YYYY-MM-dd) |
| discharge\_time | Time (HH:mm:ss) |

Cancellation of admission is only possible between the "preadmission" and "admitted" phases because the table field
"encounter\_status" is still empty at this time, otherwise the patient can only be discharged.

<< Return to [Developer's Manual](developers-manual.md "Developer's Manual")

[\_pw9\_]

[nvnv](http://nvnv2006.com/ "http://nvnv2006.com/")
