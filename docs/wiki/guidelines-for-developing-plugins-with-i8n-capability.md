# Guidelines for developing plugins with I8N capability

> Recovered historical documentation from the old Care2X help wiki (Wikicare). Snapshot 2013-05-20 of http://wiki.care2x.org:80/index.php/Guidelines_for_developing_plugins_with_I8N_capability ([Wayback](https://web.archive.org/web/20130520090129/http://wiki.care2x.org:80/index.php/Guidelines_for_developing_plugins_with_I8N_capability)). Content is dated (mostly ~2010) and may not reflect current Care2X.

**Note this is under development** (do not use until this line has been removed)

Before you read and follow these guidelines make sure you read and understand first
how to [package a plugin for Care2x](http://www.care2x.org/plugins_howto_package.php "http://www.care2x.org/plugins_howto_package.php").

In the following guidelines we will assume a fictitious plugin called "Navigard" and
use "navigard" as its sample plugin directory.

## 1. Language subdirectory

Create a subdirectory called "language" under the "navigard" directory

* plugins
  + navigard
    - language

## 2. Naming of file containing the language table

The language items must be contained in a file (or files) following these naming conventions:

* **For single file language table**: If the plugin uses a single file for the language items, the file must be named like this:

```
 xx.lang.php
```

Where the "xx" stands for the ISO language code. For example "en" for english, the file will be named ***en.lang.php***

All other language translation files must follow this naming convention, for example: ***tr.lang.php*** for turkish or ***pt.lang.php*** for portuguese.

* **For multiple files language tables**: If the plugin uses multiple files to store the language items, the must files must be named like this:

```
 xx.nnnnnnn.lang.php
```

Where the "nnnnnnn" stands for the unique name of the file (as chosen by the plugin maker). For example "biodata" and "specimentypes" for english language tables, the files must be named ***en.biodata.lang.php*** and ***en.specimentypes.lang.php***

All other language translation files must follow this naming convention, for example: ***tr.biodata.lang.php*** and ***tr.specimentypes.lang.php*** for turkish or ***pt.biodata.lang.php*** and ***pt.specimentypes.lang.php*** for portuguese.

## 3. Placement of the language files

Place all these files inside the "language" subdirectory (see nr. 1 above). For example:

**For single file:**

* plugins
  + navigard
    - language
      * en.lang.php
      * tr.lang.php
      * pt.lang.php

**For multiple files:**

* plugins
  + navigard
    - language
      * en.biodata.lang.php
      * en.specimentypes.lang.php
      * tr.biodata.lang.php
      * tr.specimentypes.lang.php
      * pt.biodata.lang.php
      * pt.specimentypes.lang.php
