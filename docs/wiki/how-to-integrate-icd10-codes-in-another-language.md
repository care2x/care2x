# How to integrate ICD10 codes in another language

> Recovered historical documentation from the old Care2X help wiki (Wikicare). Snapshot 2013-01-05 of http://wiki.care2x.org:80/index.php/How_to_integrate_ICD10_codes_in_another_language ([Wayback](https://web.archive.org/web/20130105041803/http://wiki.care2x.org:80/index.php/How_to_integrate_ICD10_codes_in_another_language)). Content is dated (mostly ~2010) and may not reflect current Care2X.

The ICD10 codes are stored in the database in separate table for each language. The table is named care\_icd10\_*xx*, where *xx* has to be substituted with the language code (e.g. for French this is *fr*).

The structure of the table is as follows:

```
Field           Type 
=============================
diagnosis_code  varchar(12)
description     text
class_sub       varchar(5)
type            varchar(10)
inclusive       text
exclusive       text
notes           text
std_code        char(1)
sub_level       tinyint(4)
remarks         text
extra_codes     text
extra_subclass  text
```

The three most important fields are:

* diagnosis\_code - the icd10 code, e.g. "A00"
* description - description of the icd10 code, e.g. "Cholera"
* sub\_level - determines the number of digits/signs in the code.

E.g., for *A00* the sub\_level is *3*, for *A00.0*, the sub\_level is *4*.

The database table is filled during the installation by a corresponding CSV (comma-separated-values) file: icd10\_xx.csv

The location of the icd10 csv files in the Subversion repository is:

```
/trunk/Care2002/installer/db/icd10
```

If you want to introduce icd10 codes for new language there are two approaches:

1. You have the translation already (for example by a healthcare institution) in some data format (ex. Excel). You have to convert the data to a CSV file.
2. You want to translate icd10 from scratch. In this case you take an existing CSV file (ex. icd10\_en.csv) and translate the text in the new language.

In both cases you end up with new icd10\_xx.csv file. Then you have to submit the file in the Subversion repository.

You have to also update the sql dumps that create the database structure - to create the care\_icd10\_xx table that will hold the icd10 data for the new xx language. The location of the sql dumps in Subversion is:

```
/trunk/Care2002/installer/db/sql
```

For French language you have to add the following in the mysql\_dump.sql:

```
CREATE TABLE care_icd10_fr (
    diagnosis_code varchar(12) NOT NULL,
    description text NOT NULL,
    class_sub varchar(5) NOT NULL,
    type varchar(10) NOT NULL,
    inclusive text NOT NULL,
    exclusive text NOT NULL,
    notes text NOT NULL,
    std_code char(1) NOT NULL,
    sub_level tinyint(4) DEFAULT '0' NOT NULL,
    remarks text NOT NULL,
    extra_codes text NOT NULL,
    extra_subclass text NOT NULL,
    KEY diagnosis_code (diagnosis_code),
    PRIMARY KEY (diagnosis_code)
);
```

and in the postgres7\_dump.sql:

```
CREATE TABLE "care_icd10_bg" (
    "diagnosis_code" character varying(12),
    "description" text,
    "class_sub" character varying(5),
    "type" character varying(10),
    "inclusive" text,
    "exclusive" text,
    "notes" text,
    "std_code" character(1),
    "sub_level" smallint DEFAULT '0',
    "remarks" text,
    "extra_codes" text,
    "extra_subclass" text
); 

CREATE INDEX icd10bg_code ON care_icd10_bg USING btree (diagnosis_code);
```

Updating the sql dumps and adding the csv file will automatically update the installer to give the possibility to install the icd10 codes for the new language.
