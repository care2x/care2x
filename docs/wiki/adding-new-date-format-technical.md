# Adding new date format - technical

> Recovered historical documentation from the old Care2X help wiki (Wikicare). Snapshot 2011-06-01 of http://wiki.care2x.org:80/index.php/Adding_new_date_format_-_technical ([Wayback](https://web.archive.org/web/20110601230928/http://wiki.care2x.org:80/index.php/Adding_new_date_format_-_technical)). Content is dated (mostly ~2010) and may not reflect current Care2X.

Note: Adding new date formats in version 1.1.0 is done directly by editing several scripts.

Adding new date format

Note: We will use the dd/mm/yyyy date format as sample addition.

1. Open the following language table (sample language "en" = English).
/language/en/lang\_en\_edp.php

2. Find the following lines of code:

[http://care2002.sourceforge.net/docs/img/dateformat\_code1.png](http://care2002.sourceforge.net/docs/img/dateformat_code1.png "http://care2002.sourceforge.net/docs/img/dateformat_code1.png")

3. Add the dd/MM/yyyy as element of the $LDDateFormats array. Note: The "MM" are upper case.

[http://care2002.sourceforge.net/docs/img/dateformat\_code2.png](http://care2002.sourceforge.net/docs/img/dateformat_code2.png "http://care2002.sourceforge.net/docs/img/dateformat_code2.png")

4. Add the example text as element of the $LDDateFormatsTxt array. Do not forget the comma!

[http://care2002.sourceforge.net/docs/img/dateformat\_code3.png](http://care2002.sourceforge.net/docs/img/dateformat_code3.png "http://care2002.sourceforge.net/docs/img/dateformat_code3.png")

5. Find the following lines of code:

[http://care2002.sourceforge.net/docs/img/dateformat\_code4.png](http://care2002.sourceforge.net/docs/img/dateformat_code4.png "http://care2002.sourceforge.net/docs/img/dateformat_code4.png")

6. Add the new variable:

* The variable's name is composed of "$LD\_" and the dateformat with the special separator chars converted to normal chars:

:   slash (/) => s
:   hyphen (-) => h
:   point/dot (.) => p

Following the given rule, the dd/mm/yyyy format has the variable $LD\_ddsMMsyyyy

[http://care2002.sourceforge.net/docs/img/dateformat\_code5.png](http://care2002.sourceforge.net/docs/img/dateformat_code5.png "http://care2002.sourceforge.net/docs/img/dateformat_code5.png")

If you followed all of the above correctly, the new date format will appear on the date format selector page.

7. Repeat the same procedure for all the language tables.

<< Return to [Global configurations - technical](global-configurations-technical.md "Global configurations - technical")

[\_pw9\_]

[nvnv](http://nvnv2006.com/ "http://nvnv2006.com/")
