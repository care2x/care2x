# Switching the font rendering - TTF or System

> Recovered historical documentation from the old Care2X help wiki (Wikicare). Snapshot 2011-04-01 of http://wiki.care2x.org:80/index.php/Switching_the_font_rendering_-_TTF_or_System ([Wayback](https://web.archive.org/web/20110401223947/http://wiki.care2x.org:80/index.php/Switching_the_font_rendering_-_TTF_or_System)). Content is dated (mostly ~2010) and may not reflect current Care2X.

Switching font rendering

* Open the /include/inc\_ttf\_check.php file
* Locate the $ttf\_render variable declaration
* Set the $ttf\_render to:

```
$ttf_render = TRUE;  <=== Sets the TTF rendering on
$ttf_render = FALSE; <=== Sets the system fonts rendering on (TTF is off)
```

<< Return to [Global configurations - technical](global-configurations-technical.md "Global configurations - technical")
