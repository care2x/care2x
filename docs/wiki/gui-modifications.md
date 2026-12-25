# GUI modifications

> Recovered historical documentation from the old Care2X help wiki (Wikicare). Snapshot 2011-05-12 of http://wiki.care2x.org:80/index.php/GUI_modifications ([Wayback](https://web.archive.org/web/20110512214145/http://wiki.care2x.org:80/index.php/GUI_modifications)). Content is dated (mostly ~2010) and may not reflect current Care2X.

**Changing the news body width**

1. Click "System Admin" on the left main menu.
2. Click "System Admin" on the subsequent submenu.
3. Authenticate if prompted.
4. Locate the "GUI" item on the Admin index frame.
5. Click the "News display" menu item.
6. On the right frame, locate the "News display width (in pixel or %)" item.
7. Enter 100% if you want the news body width to expand to the whole frame, or enter the width value in pixels e.g. 500 (for 500 pixels wide).

**Changing the logo on the left main menu frame**

* The logo image is stored either in the ff: directory paths

: /gui/img/logos/default/ </dt>: /gui/img/logos/lopo/ </dd> </dd>

* Rename the original logo image file to save it. For example:

: care\_logo.gif => care\_logo\_orig.gif </dt> </dd>

* Move your own logo image named as care\_logo.gif to this directory.

**Showing or hiding the "Page generation time" information from the page's bottom**

* **NOTE:**

: To do this, you need to edit the */include/inc\_environment\_global.php* script. </dt> </dd>

1. Open the */include/inc\_environment\_global.php* script with an editor.
2. To **hide** the generation time define the constant "USE\_PAGE\_GEN\_TIME" to FALSE :

* + define ( 'USE\_PAGE\_GEN\_TIME', **FALSE** );

1. To **show** the generation time define the constant "USE\_PAGE\_GEN\_TIME" to TRUE :

* + define ( 'USE\_PAGE\_GEN\_TIME', **TRUE**);

<< Return to [Administrator's Manual](administrators-manual.md "Administrator's Manual")
