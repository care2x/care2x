# Global functions - programming

> Recovered historical documentation from the old Care2X help wiki (Wikicare). Snapshot 2012-04-23 of http://wiki.care2x.org:80/index.php/Global_functions_-_programming ([Wayback](https://web.archive.org/web/20120423092547/http://wiki.care2x.org:80/index.php/Global_functions_-_programming)). Content is dated (mostly ~2010) and may not reflect current Care2X.

Global functions of Care2x:

**createLDImgSrc**(root\_path, filename, border, alternate text )

: returns a string of the image (language dependent) source for the <img> tag </dt> </dd>

**createComIcon**(root\_path, filename, border, alternate text )

: returns a string of the image (non-language dependent source for the <img> tag </dt> </dd>

* The functions **formatDate2STD** and **formatDate2Local** are not automatically global. A lib must be loaded this way:

require($root\_path.'include/inc\_date\_format\_functions.php');

**formatDate2STD**(date, local format, flag, flag )

: converts a local date format to YYYY-MM-DD format </dt> </dd>

**formatDate2Local**(date, local format, flag, flag )

: converts the YYYY-MM-DD formatted date to local format </dt> </dd>

<< Return to [Developer's Manual](developers-manual.md "Developer's Manual")
