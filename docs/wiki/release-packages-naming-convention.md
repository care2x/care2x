# Release Packages Naming Convention

> Recovered historical documentation from the old Care2X help wiki (Wikicare). Snapshot 2012-04-13 of http://wiki.care2x.org:80/index.php/Release_Packages_Naming_Convention ([Wayback](https://web.archive.org/web/20120413211307/http://wiki.care2x.org:80/index.php/Release_Packages_Naming_Convention)). Content is dated (mostly ~2010) and may not reflect current Care2X.

Release packages have two names: *package name* and *file name*. The package name visually presents which version is released, while the file name gives the unique name of the package file.

There two kinds of release packages: [Full Packs](#Full_Pack_Releases) and [Patches](#Patch_Releases)

## Full Pack Releases

A Full Pack Release contains all necessary components for deployment of a working Care2X system.
The package name is defined by the following formula:

```
 <generation> <status> <version> FULL PACK
```

where:

* <generation> is the Generation of the release according to the [Care2X Roadmap](http://care2x.org/home_timetable.php?c2x_lang=en "http://care2x.org/home_timetable.php?c2x_lang=en"). If it is 1st Generation, then this part of the package name is omitted. If it is 2nd Generation, then it is noted as "2G". The 3rd Generation should be noted as "3G".
* <status> is the deployment status of the release, which can be:
  + beta - for beta releases, which are not recommended for productive usage.
  + Deployment - for official releases, which are recommended for productive usage.
* <version> is the [version number](version-numbers.md "Version Numbers") of the release.

Examples:

* Deployment 1.1 FULL PACK
* 2G beta 2.1.1 FULL PACK

The file name is defined by the following formula:

```
 care2x_<status><version>_full.<extension>
```

where:

* <status> is the deployment status of the release, which can be:
  + b - for beta releases, which are not recommended for productive usage.
  + d - for official releases, which are recommended for productive usage.
* <version> is the [version number](version-numbers.md "Version Numbers") of the release, but without the dots.
* <extension> is extension type of the archive, which can be:
  + zip - for ZIP archives
  + tar.gz - for TAR archives with GZip compression.

Examples:

* Download care2x\_d11\_full.tar.gz
* Download care2x\_b211.zip

## Patch Releases

A Patch Release contains only the changed files compared to the last patch level of the corresponding release.

The package name is defined by the following formula:

```
 PATCHES <status>-<version>
```

where:

* <status> is the deployment status of the release, which can be:
  + B - for beta releases, which are not recommended for productive usage.
  + D - for official releases, which are recommended for productive usage.
* <version> is the [version number](version-numbers.md "Version Numbers") of the release.

Examples:

* PATCHES D-1.1.0.1
* PATCHES B-2.1.1.2

The file name is defined by the following formula:

```
 care2x_<status><version>_patch.<extension>
```

where:

* <status> is the deployment status of the release, which can be:
  + b - for beta releases, which are not recommended for productive usage.
  + d - for official releases, which are recommended for productive usage.
* <version> is the [version number](version-numbers.md "Version Numbers") of the release, but without the dots.
* <extension> is extension type of the archive, which can be:
  + zip - for ZIP archives
  + tar.gz - for TAR archives with GZip compression.

Examples:

* Download care2x\_d1101\_patch.tar.gz
* Download care2x\_d2102\_patch.zip

## See also

* [Version Numbers](version-numbers.md "Version Numbers")
