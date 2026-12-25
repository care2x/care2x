# WebERP Integration

> Recovered historical documentation from the old Care2X help wiki (Wikicare). Snapshot 2013-05-21 of http://wiki.care2x.org:80/index.php/WebERP_Integration ([Wayback](https://web.archive.org/web/20130521023712/http://wiki.care2x.org:80/index.php/WebERP_Integration)). Content is dated (mostly ~2010) and may not reflect current Care2X.

## WebERP Integration

In webERP all that needs doing is the variable `$DatabaseName` in the
script api/api\_php.php needs to be set to the name of the webERP
database.  
The webERP from [webERP](http://sourceforge.net/projects/web-erp/ "http://sourceforge.net/projects/web-erp/") will work
fine. Here are some instructions for making the link work:

In Care2x there needs to be some changes to :   
`include/care_api_classes/class_weberp.php`

The following lines in the constructor :  
`$this->user = php_xmlrpc_encode("user");  
$this->password = php_xmlrpc_encode("password");`
need to contain a valid user/password for webERP which has admin privileges.

The URL in the line:
`$this->ServerURL = http://localhost/webERP/api/api_xml-rpc.php;`  
needs to point to your webERP installation. (I have run this between
servers at different geographical locations).

For testing purposes:

`$this->DebugLevel` should be set to 2 which will provide a lot of
output in care2c but is good until you have it working. Set to 0 for
normal use.

You need to set the xml-rpc link to on in System Admin/System Admin.
