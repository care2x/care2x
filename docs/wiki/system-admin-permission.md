# System Admin permission

> Recovered historical documentation from the old Care2X help wiki (Wikicare). Snapshot 2011-03-25 of http://wiki.care2x.org:80/index.php/System_Admin_permission ([Wayback](https://web.archive.org/web/20110325124945/http://wiki.care2x.org:80/index.php/System_Admin_permission)). Content is dated (mostly ~2010) and may not reflect current Care2X.

Starting from beta version 1.0.09, the passwords are md5 encrypted. To add a system admin user, you need to use a script supplied in the release package.

: **create\_admin.php** </dt> </dd>

**IMPORTANT!** Do not leave this script in your installation once you are finished in inserting a system admin user.

**IMPORTANT!** Do not use this script in creating user permissions.

How to use it:

1. Copy the *create\_admin.php* script in the active server root directory of care2x
2. Type **http://your\_host\_address/create\_admin.php** in your browser
3. Enter the needed information
4. Press "Create" button
5. **DELETE THIS SCRIPT** after creating the system admin access. Otherwise, another person could create a system admin permission for himself.

* Care2x will also refuse to run if the *create\_admin.php* script is not deleted.

<< Return to [Administrator's Manual](administrators-manual.md "Administrator's Manual")
