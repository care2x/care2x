# Version Numbers

> Recovered historical documentation from the old Care2X help wiki (Wikicare). Snapshot 2011-04-02 of http://wiki.care2x.org:80/index.php/Version_Numbers ([Wayback](https://web.archive.org/web/20110402020933/http://wiki.care2x.org:80/index.php/Version_Numbers)). Content is dated (mostly ~2010) and may not reflect current Care2X.

Version numbers of [Care2x releases](http://sourceforge.net/project/showfiles.php?group_id=53886&package_id=48463 "http://sourceforge.net/project/showfiles.php?group_id=53886&package_id=48463") follow the notation:

```
 x.y.z.p
```

where:

* **x** stands for *major* version number
* **y** stands for *minor* version number
* **z** stands for *beta* release
* **p** stands for *patch* level

Change in the major version number **x** hints a big (major) feature changes in the internal architecture of the project. The first release of Care2x had version 1.n. At the moment this article is written the current official release of Care2x has version 2.n. The major version number incremented, because the architecture was redesigned to use php classes.

When new major version **x** is released, it has version number **x**.0 - the minor version number is zero. If the next release has version **x**.1 this hints smaller changes compared to the **x**.0 release. These could be some new features or fundamental bugfix, which involves significant changes in the modules.

The release of the next minor version release could be preceded by one or more beta releases. Let's say the current minor version release is 2.1. This could also be considered as version 2.1.0, which means that the beta number is zero. The appearance of the 2.2 minor version release could be preceded by beta releases noted as 2.1.1, 2.1.2 and so on. If new major version has to be released - let's say 3.0 - it could be preceded by several beta releases noted as 2.9.1, 2.9.2 and so on.

Change in the patch level hints minor changes in the corresponding release, which does not affect the functionality of that release. This could be minor bugfixes or improvements in the translation or localization of a certain language. If a release does not have patch level specified, it is assumed that the patch level is 0. The care2x project already has a few patch releases: 1.1.0.1 and 2.1.0.1. If, for example, new language translation is implemented for release 2.1, a patch will be released with version number 2.1.0.2 and so on.

If the patch level is zero, it is omitted in the notation. For example, version number 2.1.3.0 is noted as 2.1.3. The same is true if both patch level and beta number are equal to zero. For example, version number 2.1.0.0 is noted simply as 2.1.

## See also

* [Release Packages Naming Convention](release-packages-naming-convention.md "Release Packages Naming Convention")
