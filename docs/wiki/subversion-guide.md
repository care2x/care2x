# Subversion Guide

> Recovered historical documentation from the old Care2X help wiki (Wikicare). Snapshot 2011-04-21 of http://wiki.care2x.org:80/index.php/Subversion_Guide ([Wayback](https://web.archive.org/web/20110421082038/http://wiki.care2x.org:80/index.php/Subversion_Guide)). Content is dated (mostly ~2010) and may not reflect current Care2X.

# Introduction

Subversion (SVN) is the replacement for CVS and will be used for Care2002 project latest development. This document covers basic requirements and command for developers and user to use subversion.

Online Subversion user guide can be access from [http://svnbook.red-bean.com/svnbook/](http://svnbook.red-bean.com/svnbook/ "http://svnbook.red-bean.com/svnbook/") .

## Why Subversion?

* Single revision
  + CVS only tracks revisions of individual files, SVN versions files and directories with a revision applying to the entire directory tree.
* Single atomic commit
  + SVN supports atomic commits, that is, a group of modifications are committed or none are. CVS supports per file commits.
* Easy access
  + SVN repository access is http based, or via its own simple protocol.
* No setup env
  + There is no CVSROOT equivalent for SVN, all paths are fully qualified URLs instead
* And more�

# Starting up

Subversion is accessed from your client machine over http. All paths are URLs. No specific environment setup is needed. Latest Linux versions have subversion installed with all dependency. For Windows o/s, you can use Tortoise SVN client which can download from [http://tortoisesvn.tigris.org/](http://tortoisesvn.tigris.org/ "http://tortoisesvn.tigris.org/")

[http://care2002.sourceforge.net/docs/sshots/svn\_guide/tortoise.png](http://care2002.sourceforge.net/docs/sshots/svn_guide/tortoise.png "http://care2002.sourceforge.net/docs/sshots/svn_guide/tortoise.png")

If your operating system is Linux, you can use following document command prompt options for each step. If it is windows, it menu based operation as shown below:

[http://care2002.sourceforge.net/docs/sshots/svn\_guide/tortoise2.png](http://care2002.sourceforge.net/docs/sshots/svn_guide/tortoise2.png "http://care2002.sourceforge.net/docs/sshots/svn_guide/tortoise2.png")

The care2002 subversion repository adopts a project sub-directory naming convention of 'trunk' for the mainline of the source, 'branches' directory which contains all branches (eg 'branches/mybranch'), and 'tags' directory to contained all tagged copies. ie

```
Care2002/ 
        trunk/ 
        branches/          
        tags/
```

Repository can browse with following link: [http://svn.sourceforge.net/viewcvs.cgi/care2002/](http://svn.sourceforge.net/viewcvs.cgi/care2002/ "http://svn.sourceforge.net/viewcvs.cgi/care2002/")

# Checkout source

To checkout the care2002 project trunk (main branch) into a directory './care2002':

```
svn co https://svn.sourceforge.net/svnroot/care2002/trunk care2002
```

If you are in Windows environment, Right click in windows explorer folder and select �SVN Checkout�, It popup following windows:

[http://care2002.sourceforge.net/docs/sshots/svn\_guide/tortoise3.png](http://care2002.sourceforge.net/docs/sshots/svn_guide/tortoise3.png "http://care2002.sourceforge.net/docs/sshots/svn_guide/tortoise3.png")

If you want to checkout branches or tags, that also same way, you have to specify correct URL.

```
svn co https://svn.sourceforge.net/svnroot/care2002/branches/billing_customize_branch
svn co https://svn.sourceforge.net/svnroot/care2002/tags/2.0_beta_release
```

(Tags should not use for any further development work)

# Working on files and directories

## Create a File or Directory

Create a file, and then add it to the subversion with following command:

```
svn add config.php
```

Adding directory mytest and all its contents:

```
svn add mytest
```

Add an existing directory mytest without its contents adding:

```
svn add -N mytest
```

To commit either a new file or directory:

```
svn commit
```

(To commit changes, you should have access rights, login with sourceforge userid and password)

## Rename/Move file and Directories

To rename a directory:

```
svn move OldDir NewDir
```

To rename a file:

```
svn move OldFile.php NewFile.php
```

## Update checkout files

To update an out of date file with the latest version in the repository:

```
svn update config.php
```

Or (if you want to update current directories and sub directories)

```
svn update
```

## Set file executable permissions

For a file to have executable permission set on Unix:

```
svn propset svn:executable ON mycommand.sh
```

## Undo/Revert file changes

If you want to undo all changes made to a file:

```
svn revert config.php
```

# Branches

Branches will be use for feature implementation or any customization work.

## List existing branches

To see the current list of branches:

```
svn ls https://svn.sourceforge.net/svnroot/care2002/branches/
```

Result will be like follows:

```
2.0.1-billing _customize_branch/
2.0.0-beta_testing_branch/
```

## Create a Branch

To create a branch off the **trunk** called **testbranch**:

```
svn cp https://svn.sourceforge.net/svnroot/care2002/trunk https://svn.sourceforge.net/svnroot/care2002/branches/testbranch
```

To create a branch off of **oldbranch** called **newfeature-branch**:

```
svn cp https://svn.sourceforge.net/svnroot/care2002/branches/oldbranch https://svn.sourceforge.net/svnroot/care2002/branches/newfeature-branch
```

## Retire a branch

A branch will typically exist for the duration of a specific set of changes, such as the set of stories in a particular iteration. Once a branch has been committed to the main trunk it should be retired, and possibly a new branch created in its place for the next iteration or set of changes.

To remove a branch (which is at revision 20):

```
svn delete https://svn.sourceforge.net/svnroot/care2002/branches/testbranch -m "completed all branch task and merged to trunk"
```

To recover a deleted branch, use the last revision of the branch:

```
svn cp -r 20 https://svn.sourceforge.net/svnroot/care2002/branches/testbranch https://svn.sourceforge.net/svnroot/care2002/branches/testbranch
```

# Tags

Revisions within a repository are snapshot of the entire file system after each commit and act as a primitive tag point for a set of changes (or *changeset*). � Read only copy.

## List existing tags

To see the list of current tags on the care2002 project:

```
svn ls https://svn.sourceforge.net/svnroot/care2002/tags/
```

Result will be like follows

```
2.0.0-release1/ 
2.0.1-beta_release/
```

## Tag the Trunk

If you are working on a main trunk copy of the source and wish to set a tag then:

```
svn copy https://svn.sourceforge.net/svnroot/care2002/trunk https://svn.sourceforge.net/svnroot/care2002/tags/MY-TAG -m "new tag release"
```

## Tag a Branch

If you are working on a branch called mybranch, then to set a tag on the head of the branch:

```
svn copy https://svn.sourceforge.net/svnroot/care2002/branches/mybranch https://svn.sourceforge.net/svnroot/care2002/tags/MY-BRANCH-TAG -m "new tag release"
```

# Views

## Get status of changed files

To view all the files under your checkout working directory which have been locally modified or not:

```
svn status
```

## Viewing repository log history

To view the log history on the current branch, ie all logs which were checked out with the branch and/or subsequently created on the branch:

```
svn log
```

# Revisions

## Find change details with a given revision

Issue the log command on the top directory of the svn repository

```
svn log -v �r49 https://svn.sourceforge.net/svnroot/care2002/
```
