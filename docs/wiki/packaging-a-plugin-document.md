# Packaging a plugin document

> Recovered historical documentation from the old Care2X help wiki (Wikicare). Snapshot 2012-04-23 of http://wiki.care2x.org:80/index.php/Packaging_a_plugin_document ([Wayback](https://web.archive.org/web/20120423092628/http://wiki.care2x.org:80/index.php/Packaging_a_plugin_document)). Content is dated (mostly ~2010) and may not reflect current Care2X.

**NOTE:** This is available in Care2x versions >= 2.0.2

* Create a directory with a name relevant to the document

:   e.g "user\_manual\_pdf" for a user's manual in pdf format

* Place the document inside this directory
* Create a php script and save it as "tags.php" inside this directory
* Edit the script and add the following variables with the appropriate values as shown by the following :example:

:   $sPluginDocsName = 'User manual (PDF)';
:   $sPluginDocsHref = '../docs/plugins/user\_manual\_pdf/usermanual.pdf';
:   $sPluginDocsDescription = "";

NOTES

* The value of $sPluginDocsName is the menu item that will be shown on the index frame of the help window.
* The value of the $sPluginDocsHref must be the path to the target document relative to the care2x's /main/ subdirectory.

:   OR it must be a complete http URL in case of an online document (internet or intranet).

* The value of $sPluginDocsDescription is reserved for future features and is not shown in the help's index frame.
* If you want to offer your plugin document package for downloading, make a compressed version of the directory and its contents and upload the package.

[How to add a plugin document into Care2x?](https://web.archive.org/web/2015/http://wiki.care2x.org/index.php?title=How_to_add_a_plugin_document_into_Care2x%3F&action=edit&redlink=1 "How to add a plugin document into Care2x? (page does not exist)")

<< Return to [Developer's Manual](developers-manual.md "Developer's Manual")
