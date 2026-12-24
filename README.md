# Care2X

**Open Source Hospital Information Management**

Care2X is an integrated, open-source hospital information system (HIS). It brings admissions, clinical documentation, nursing, surgery, pharmacy, laboratories, and administration into one modular, browser-based platform that hospitals, clinics, and practices can adapt and extend.

## Current status

**Version 3.0.1 beta** (2026-12-23) is the current revival package. It runs on
**PHP 8.3 with MySQL 5.7**, with security hardening, a centralized CSS
design system (Mac/Capsule menu styles, desktop gallery, frosted cards,
modal search/help), CSS capsule buttons replacing the old image buttons,
**13 languages** (Albanian, Arabic, German, Greek, English, Spanish,
French, Italian, Portuguese, Romanian, Swahili, Vietnamese, and
Simplified Chinese), and the Tanzania modules (Pharmacy TZ, Stock TZ,
prescription) restored beside the originals. Original workflow charts
and ER diagrams are recovered under `docs/`.

**This beta is not considered a stable release yet.** A stable release is
coming later. Testing and feedback are welcome; please do not deploy this
in production yet.

## Mission and vision

We strive to develop the most useful and practical integrated healthcare information system which is open for others to develop further.

It is our vision to see Open Source Hospital Information Systems in wide use.

## Overview

Many hospitals run separate programs for each department. Those systems often cannot share data, depend on different platforms, and force staff to learn many interfaces.

Care2X addresses that with a single application and a single database, used through a standard web browser. Modules run on the server, so updates do not require new client software. The interface follows one design across departments and is meant to adapt to existing staff workflows.

It can run on a single computer, a hospital intranet, or a wider network of hospitals, clinics, laboratories, and practitioners.

## Modules

- **Patient care:** admission (search, archive, labels and barcodes); Medocs documentation for inpatients and outpatients; nursing (wards, occupancy, folders, monitoring, and planning); and operating rooms (surgery, anesthesia, and nursing documentation, duty planning, and ICD/OPS coding).
- **Clinical services:** laboratories (medical lab is the mature module; pathology and bacteriology were under development); radiology (historically a demo); pharmacy; and a central medical depot.
- **Operations:** hospital news pages, telephone directory, physicians' duty planner, technical support, email, and an EDP module for access rights and database administration.
- **Special tools:** document editors, duty and time-clock functions, news publishing, display options, photolab, and optional intranet camera surveillance.

## Features

- Smart data validation that corrects common entry errors, especially dates and times, and checks clinical consistency, such as a single primary surgeon.
- Explicit, password-protected access rights, with logging of access attempts. Viewing or changing patient data requires the appropriate rights.
- Configurable colors and display modes, plus a workstation identity that can pre-fill location-specific fields.
- Multilingual interface in 13 languages: Albanian, Arabic (with right-to-left layout), German, Greek, English, Spanish, French, Italian, Portuguese, Romanian, Swahili, Vietnamese, and Simplified Chinese. Newer translations are machine-produced and await native-speaker review before clinical use.
- Shortcuts, frequency-sorted "quick lists," and online editors for news and similar content.

## Architecture

The core stack is Apache, PHP, and MySQL, used from a JavaScript-capable browser. Auxiliary services can include DNS, FTP, and mail. Authorized users can reach the system over an intranet or, where policy allows, the internet. Historically supported platforms include Windows, macOS, Linux, and other Unix-like systems.

The Care2X infrastructure has been described as four independently installable components: a Hospital Information System (HIS), a practice or office management system, a Central Data Server (CDS), and the Health Xchange Protocol (HXP) for data exchange with other applications.

## History

The project began as Care 2002. A SourceForge project was registered on 19 May 2002, and Elpidio Latorilla is the original author and maintainer. The name changed to Care2X during beta work in 2003. The first official release, version 1.1, appeared on 12 January 2004. Later public releases include 2.6.27 (January 2012) and 2.7 alpha (March 2015).

## Documentation

The historical Care2X help wiki (251 pages: User's, Administrator's, Developer's and Technical manuals, clinical and configuration topics), recovered from the Wayback Machine after wiki.care2x.org went offline, lives in [docs/wiki/](docs/wiki/README.md). Note: the content dates from ~2010 and predates PHP 8.

## License

Care2X is free software: you can redistribute it and/or modify it under the terms of the GNU General Public License as published by the Free Software Foundation, either version 2 of the License, or (at your option) any later version. See [LICENSE](LICENSE) for the full text.

## Credits

Special thanks to Tim Schofield ([@timschofield](https://github.com/timschofield)) for maintaining [care2x/care2x](https://github.com/care2x/care2x) and for his work modernizing Care2X for PHP 8. His commits are included in this repository's history with his authorship preserved.

Thanks as well to everyone who has contributed to Care2X over the years. The full list is in the commit history and on the repository's contributors page.

## Contributing

Contributions are welcome. Please open an issue to discuss a change, or submit a pull request with a clear description of the work.

Questions, announcements, and development talk happen in [GitHub Discussions](https://github.com/elpidiolatorilla/Care2X/discussions), which replaces the former SourceForge mailing lists. Documentation and background remain at [care2x.org](https://www.care2x.org/).
