**English** | [Русский](README.ru.md)

<div align="center">
  <img src="docs/screenshots/splash.png" alt="DevelStudio XL splash screen" width="640">
  <h1>DevelStudio XL - Beta 4</h1>
  <p>A visual PHP development environment for Windows, powered by SoulEngine.</p>
  <p><a href="https://github.com/everysoftware/develstudio-xl/releases/tag/v3.4.0.0">Download Beta 4</a> · <a href="CHANGELOG.md">Version history</a></p>
</div>

DevelStudio XL lets you build desktop applications with a visual form designer, reusable components, and PHP event handlers. DevelStudio XL is based on **DevelStudio 3.0.2.0 (Beta 2)**. This repository preserves the XL distribution, including the IDE scripts, runtime libraries, and example projects.

**Original version release:** August 19, 2021.

**Internal version:** `3.4.0.0`.

![Visual form designer, component palette, and object inspector](docs/screenshots/form-designer.png)

## Features

- Visual form design with component properties, events, and an object inspector.
- PHP code editor with syntax highlighting, completion, search, and an actions panel.
- Project scripts and an add-on package manager.
- UI, file, system, networking, and multimedia components.
- Application build tools, including an option to combine output into a single executable.
- Bundled demo projects and reusable PHP scripts.

### Changes in Beta 4

Originally distributed as **21 Release**, Beta 4 introduces the `.dvsxl` project format and updates the editor, debugger, build tools, and components. The combined version history is available in [CHANGELOG.md](CHANGELOG.md), bringing together the original TXT and DOCX changelogs.

- Save projects in the XL-specific `.dvsxl` format alongside the existing `.dvs` format.
- Run projects in debug mode with **F8**.
- Updated code formatting, completion, syntax highlighting, and search/replace behavior.
- Updated UPX to 3.96, Enigma Virtual Box, and the Felty protection API.
- Improved file joining, with combined executables written to a separate `joined/` folder.
- Fixed dependencies for several bundled PHP extensions and corrected component properties and events.
- Bundled optional Blitz3D and Xors3D component packages (`.zipdspak`).

## Getting started

1. Download **DevelStudio XL Beta 4.7z** (the original distribution) or **DevelStudio XL Beta 4.zip** (the repackaged ZIP) from the [Beta 4 release](https://github.com/everysoftware/develstudio-xl/releases/tag/v3.4.0.0).
2. Extract the complete archive to a folder on Windows.
3. Launch `DevelStudio XL.exe` from that folder.
4. Open a `.dvs` example from `demos/`, or create a project, add components, and write PHP event handlers.
5. Run your project from the IDE and use its build tools to produce an application.

Keep the bundled DLLs and the `core/`, `system/`, and `ext/` directories alongside the executable. The distribution includes its PHP runtime; a separate PHP installation is not needed for this workflow. Compatibility with current Windows versions has not been verified. This is a Windows application; native macOS and Linux execution is not provided.

To inspect the distribution and IDE scripts locally:

```sh
git clone https://github.com/everysoftware/develstudio-xl.git
cd develstudio-xl
```

This repository includes prebuilt Windows binaries and historical PHP scripts. It does not provide a verified, complete build procedure for rebuilding all native binaries from source.

## DVSXL project format

Beta 4 adds the `.dvsxl` format for saving project source with XL-specific encoding. Open **File → Save As…** and enter a filename ending in `.dvsxl`, such as `Project1.dvsxl`. These files can be opened in DevelStudio XL starting with Beta 4; the original DevelStudio does not support them. The existing `.dvs` format remains available.

## Screenshots

### PHP code editor

![PHP event handler editor and actions panel](docs/screenshots/php-editor.png)

### Application build options

![Application build dialog with runtime bundling, resource files, compression, and protection settings](docs/screenshots/build-options.png)

### Scripts and packages

| Project scripts | Add-on packages |
| --- | --- |
| ![Project script selection](docs/screenshots/project-scripts.png) | ![Installed packages dialog](docs/screenshots/packages.png) |

### Components and credits

| Additional components | About dialog |
| --- | --- |
| ![Additional component palette](docs/screenshots/components.png) | ![DevelStudio XL about dialog](docs/screenshots/about.png) |

Some screenshots retain the original **21 Release** branding used for Beta 4.

## Repository contents

| Path | Purpose |
| --- | --- |
| `DevelStudio XL.exe` | IDE launcher |
| `soulEngine.exe`, `phpUtils.exe`, `php5ts.dll` | Runtime and supporting tools |
| `core/` | SoulEngine PHP modules and configuration |
| `system/` | IDE forms, scripts, components, and build tools |
| `ext/` | Bundled PHP extensions |
| `demos/` | Example applications |
| `locales/` | Chromium localization resources |
| `docs/screenshots/` | Interface screenshots |
| [CHANGELOG.md](CHANGELOG.md) | Combined XL version history, in Russian |
| `TBlitz3D.zipdspak`, `TXors3D.zipdspak` | Optional game engine component packages |

Historical text files may use Windows-1251. Distribution files retain their original line endings.

## Authorship and history

**DevelStudio XL author and modification developer: Ivan Alexandrovich Stasevich (Стасевич Иван Александрович), Every Software.**

Ivan previously used the pseudonym **Dmitry Alekseevich Skripov (Скрипов Дмитрий Алексеевич)**. That name, or the abbreviated credit **Dima Skripov**, may therefore appear in the bundled application, scripts, and historical documentation. These credits refer to the same person.

The original DevelStudio and SoulEngine were created by **Dmitry Gennadyevich Zaytsev (Зайцев Дмитрий Геннадьевич), Dim-S SoftWare**. XL builds on that work. The distribution credits **Nikita Podvirny**, **Andrey Kusov**, **Vitaly Kotov**, and **Dmitry Larkin** as modification testers.

Beta 4 (internal version `3.4.0.0`) was released on **August 19, 2021**. It was originally distributed under the name **21 Release**.

## Source file encodings

The Windows runtime uses Windows-1251 (CP1251) for legacy scripts and localization. Keep those working files in their original encoding. `.gitattributes` uses Git's `working-tree-encoding` to store them as UTF-8 in the repository and restore CP1251 on checkout, preserving their original line endings. UTF-8 files and binary assets are excluded from this conversion.

Use a current Git client that supports `working-tree-encoding` when cloning or editing this repository. For a ready-to-run distribution, use the release archives linked above: GitHub's automatic source ZIP/TAR downloads contain the repository representation and do not restore runtime encodings. In PyCharm and other JetBrains IDEs, configure Windows-1251 for legacy files listed in `.gitattributes`; keep UTF-8 for Markdown and other UTF-8 files. Reload files in the selected encoding rather than converting their contents. IDE settings remain local and are excluded from Git.

## Licensing

Earlier distribution licensing notes describe the following terms:

| Part | Stated license or terms |
| --- | --- |
| SoulEngine (`core/`) | BSD |
| PHP Devel Studio 3.x (`system/`) | GPL v3.0, with the exceptions below |
| `system/models/compile.phb`, `system/models/codegen.phb`, `system/blanks/loader.phb` | Excluded from the IDE license above; the earlier README permits unrestricted redistribution of these files |

The distribution requires attribution to SoulEngine or DevelStudio and identification of the license in source code when using the engine, IDE, or its PHP modules. Third-party binaries and extensions retain their respective license terms. This summary follows the earlier distribution's licensing notes and does not assign a single license to every bundled file.

Dim-S SoftWare © 2012 · Every Software © 2021.
