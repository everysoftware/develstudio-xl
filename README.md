<div align="center">
  <img src="docs/screenshots/splash.png" alt="DevelStudio XL splash screen" width="640">
  <h1>DevelStudio XL — Beta 3.1</h1>
  <p>A visual PHP development environment for Windows, powered by SoulEngine.</p>
  <p><a href="https://github.com/everysoftware/develstudio-xl/releases/tag/v3.3.3.1">Download Beta 3.1</a> · <a href="history.txt">Version history</a></p>
</div>

DevelStudio XL lets you build desktop applications with a visual form designer, reusable components, and PHP event handlers. This repository preserves the XL distribution, including the IDE scripts, runtime libraries, and example projects.

**Original version release:** January 27, 2020.

**Internal version:** `3.3.3.1`.

![Visual form designer, component palette, and object inspector](docs/screenshots/form-designer.png)

## Features

- Visual form design with component properties, events, and an object inspector.
- PHP code editor with syntax highlighting, completion, search, and an actions panel.
- Project scripts and an add-on package manager.
- UI, file, system, networking, and multimedia components.
- Application build tools, including an option to combine output into a single executable.
- Bundled demo projects and reusable PHP scripts.

### Changes in Beta 3.1

According to the bundled [changelog](history.txt), this version fixes the code editor actions panel regression introduced in Beta 3, restores the previous text property editor design, and includes minor fixes.

## Getting started

1. Download **DevelStudio XL Beta 3.1.zip** from the [Beta 3.1 release](https://github.com/everysoftware/develstudio-xl/releases/tag/v3.3.3.1).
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

## Screenshots

### PHP code editor

![PHP event handler editor and actions panel](docs/screenshots/php-editor.png)

### Scripts and packages

| Project scripts | Add-on packages |
| --- | --- |
| ![Project script selection](docs/screenshots/project-scripts.png) | ![Installed packages dialog](docs/screenshots/packages.png) |

### Components and credits

| Additional components | About dialog |
| --- | --- |
| ![Additional component palette](docs/screenshots/components.png) | ![DevelStudio XL about dialog](docs/screenshots/about.png) |

Screenshots are supplied as reference images of the interface. Some visible labels and branding may differ from the Beta 3.1 build.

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
| [history.txt](history.txt) | Historical changelog, in Russian |
| [readme.txt](readme.txt) | Distribution credits and licensing notes |

Historical text files may use Windows-1251. Distribution files retain their original line endings.

## Authorship and history

**DevelStudio XL author and modification developer: Ivan Alexandrovich Stasevich (Стасевич Иван Александрович), Every Software.**

Ivan previously used the pseudonym **Dmitry Alekseevich Skripov (Скрипов Дмитрий Алексеевич)**. That name, or the abbreviated credit **Dima Skripov**, may therefore appear in the bundled application, scripts, and historical documentation. These credits refer to the same person.

The original DevelStudio and SoulEngine were created by **Dmitry Gennadyevich Zaytsev (Зайцев Дмитрий Геннадьевич), Dim-S SoftWare**. XL builds on that work. The distribution credits **Nikita Podvirny** and **Andrey Kusov** as modification testers.

Beta 3.1 (internal version `3.3.3.1`) was released on **January 27, 2020**. This version was previously labeled **Final**. The name **Beta 3.1** avoids confusion with a subsequent version.

## Licensing

The bundled [readme.txt](readme.txt) describes the following terms:

| Part | Stated license or terms |
| --- | --- |
| SoulEngine (`core/`) | BSD |
| PHP Devel Studio 3.x (`system/`) | GPL v3.0, with the exceptions below |
| `system/models/compile.phb`, `system/models/codegen.phb`, `system/blanks/loader.phb` | Excluded from the IDE license above; the bundled README permits unrestricted redistribution of these files |

The distribution requires attribution to SoulEngine or DevelStudio and identification of the license in source code when using the engine, IDE, or its PHP modules. Third-party binaries and extensions retain their respective license terms. This summary follows the distribution's licensing notes and does not assign a single license to every bundled file.

Dim-S SoftWare © 2012 · Every Software © 2020.
