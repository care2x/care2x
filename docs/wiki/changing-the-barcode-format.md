# Changing the barcode format

> Recovered historical documentation from the old Care2X help wiki (Wikicare). Snapshot 2012-07-17 of http://wiki.care2x.org:80/index.php/Changing_the_barcode_format ([Wayback](https://web.archive.org/web/20120717085957/http://wiki.care2x.org:80/index.php/Changing_the_barcode_format)). Content is dated (mostly ~2010) and may not reflect current Care2X.

* Open the /classes/barcode/image.php script.
* On this script (Care2x >= 2.0.0) you will see the following embedded instructions. Follow the instructions.

Note
:   for versions < 2.0.0 you can still follow these instructions.

```
/*
#
# If you want to use a different barcode format , activate the appropriate line of variable "$type" 
# by removing  the "#" at the start
# The default format is i2or5 when all lines here are deactivated.
#
# Take note that when you use a format other than i2of5, the barcode becomes 
# longer (about twice the length of  i2of5)  so that you might need to either tweak 
# the actual scripts to accomodate the new barcode length
# or use a finer  bar line resolution (1 pixel wide) by activating the line 
# for the resolution variable "$xres".  The latter is recommended for its simplicity 
# but you need to use at least a laser printer to print out your barcodes.
#
# Take note: When you have used different a format before, delete all the cached barcodes from the
#  /cache/barcodes/
# directory to enable the generation of the new barcode images
#
*/

# Code Interleaved 2 of 5 (default, you do not need to activate the line below if you use this format)
# $type = 'I25';

# Code 39 (activate the following line)
#  $type = 'C39';

# Code 128-A (activate the following line)
# $type = 'C128A';

# Code 128-B (activate the following line)
# $type = 'C128B';

# Code 128-C (activate the following line)
# $type = 'C128C';

# If you have chosen a format other that I25, you might need to activate this line too! 
# To use a finer barcode line and a narrower barcode image.
# Do not forget to delete all cached barcode images from /cache/barcodes/ 
# before you start using the new resolution!
#  $xres = 1;
```

<< back to [Barcodes](barcodes.md "Barcodes")
