# Global variable names and values - programming

> Recovered historical documentation from the old Care2X help wiki (Wikicare). Snapshot 2012-04-23 of http://wiki.care2x.org:80/index.php/Global_variable_names_and_values_-_programming ([Wayback](https://web.archive.org/web/20120423092552/http://wiki.care2x.org:80/index.php/Global_variable_names_and_values_-_programming)). Content is dated (mostly ~2010) and may not reflect current Care2X.

Global variable names and values of Care2x:

**$cfg**

: array containing several configuration values </dt> </dd>

: $cfg['top\_bgcolor'] = background color of the top title/toolbar block </dt>: $cfg['top\_txtcolor'] = text color of the top title </dd>: $cfg['body\_bgcolor'] = background color of the main frame </dd>: $cfg['body\_txtcolor'] = text color of the main frame </dd>: $cfg['bottom\_bgcolor'] = background color of the bottom block </dd>: $cfg['bottom\_txtcolor'] = text color of the bottom block </dd>: $cfg['lang'] = user's language code </dd> </dd>

: **Care2x >= B2.0.01** </dt>: $cfg['css\_theme'] = the user's CSS theme </dd>: $cfg['smarty\_template'] = the user's smarty template for GUI </dd> </dd>

**$date\_format**

: contains the local date format string </dt>: example: dd/mm/yyyy </dd> </dd>

**$dbf\_nodate** (Care2x >= B2.0.0)

: the equivalent of DBF\_NODATE </dt> </dd>

**$dbf\_nodatetime** (Care2x >= B2.0.0)

: the equivalent of DBF\_NODATETIME </dt> </dd>

**$dbhost** = contains the database host

**$dbpassword** = contains the database password

**$dbtype** = contains the type of database based on the ADODB types

**$dbusername** = contains the database username

**$sql\_LIKE** (Care2x >= B2.0.0)

: contains the LIKE or ILIKE string depending on the database type used </dt>: LIKE = for MySQL </dd>: ILIKE = for PostgreSQL </dd> </dd>

<< Return to [Global configurations - technical](global-configurations-technical.md "Global configurations - technical")
