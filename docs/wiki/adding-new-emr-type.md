# Adding new EMR type

> Recovered historical documentation from the old Care2X help wiki (Wikicare). Snapshot 2007-05-18 of http://www.care2x.org:80/wiki/index.php/Adding_new_EMR_type ([Wayback](https://web.archive.org/web/20070518031230/http://www.care2x.org:80/wiki/index.php/Adding_new_EMR_type)). Content is dated (mostly ~2010) and may not reflect current Care2X.

### From Care2x Documentation

Note: Adding a new EMR type in version 1.1.0 can only be done directly in the databank.

Note: All EMR types are stored in the table care\_type\_notes.

How to add a new EMR type

1. Start the phpmysql program.

2. Select the care\_type\_notes table.

![emr_table.png](http://care2002.sourceforge.net/docs/img/emr_table.png)

3. Select "Insert" option.

Sample new EMR type:

```
EMR name: Immune reaction 
EMR type ID: immune_reaction 
EMR internal type number: 100 
EMR internal variable name: LDImmuneReaction
```

4. Type the data in the input fields.

5. Leave the sort and status fields blank.

![emr_insert.png](http://care2002.sourceforge.net/docs/img/emr_insert.png)

Important notes for some data used.

* EMR internal ID: immune\_reaction = Must have no special characters and no spaces. Must be very similar to the normal EMR name if not exact duplicate.

* EMR internal type number: 100 = We recommend that all user created EMR type number must be above 99. Type numbers below 99 are reserved for the developers' types.

* EMR internal variable name: LDImmuneReaction = We recommend to start it with "LD" concatenated with the normal name without spaces. This variable is very important for the multi-language capability of the program.

6. Click "Save" button to save the new EMR type.

<< Return to [Global configurations - technical](/wiki/index.php/Global_configurations_-_technical "Global configurations - technical")
