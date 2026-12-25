# Global constants - programming

> Recovered historical documentation from the old Care2X help wiki (Wikicare). Snapshot 2012-04-23 of http://wiki.care2x.org:80/index.php/Global_constants_-_programming ([Wayback](https://web.archive.org/web/20120423092542/http://wiki.care2x.org:80/index.php/Global_constants_-_programming)). Content is dated (mostly ~2010) and may not reflect current Care2X.

Global constants of Care2x

**DBF\_NODATE** Care2x >= D1.1

: Contains the "no date" date value depending the on the database type being used: </dt> </dd>

: '0000-00-00' = for MySQL </dt>: '0001-01-01' = for PostgreSQL </dd> </dd>

**DBF\_NODATETIME** Care2x >= B2.0.0

: Contains the "no date with no time" date-time value depending the on the database type being used: </dt> </dd>

: '0000-00-00 00:00:00' = for MySQL </dt>: '0001-01-01 00:00:00' = for PostgreSQL </dd> </dd>

**URL\_APPEND** Care2x >= B1.0.7

: Contains the string of lang and sid parameter names with their values that will appended to the url links. The actual sid parameter and value will depend on the session transparency directive of the php engine. </dt> </dd>

: **?sid=131341443&lang=en** = when the session id is not transparent </dt>: **?lang=en** = when the session id is transparent </dd> </dd>

: example: echo "<a href=\"nextpage.php".URL\_APPEND."\">To next</a>"; </dt> </dd>

**URL\_REDIRECT\_APPEND** Care2x >= B1.0.07

: Contains the string of lang and sid parameter names with their values that will appended to the redirect header links. The sid and lang parameters and values are always appended. </dt> </dd>

: **?sid=131341443&lang=en** </dt> </dd>

: example: header("Location: nextpage.php".URL\_REDIRECT\_APPEND ); </dt> </dd>

<< Return to [Developer's Manual](developers-manual.md "Developer's Manual")
