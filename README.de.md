# OpenGallery Plugin

[English](README.md) · **Deutsch**

Moderne Bildergalerien mit Fullscreen-Lightbox für **Grav CMS 1.7 und 2.0**.

- Justified- oder CSS-Grid-Thumbnails (vanilla JS, ohne jQuery)
- **[PhotoSwipe 5](https://photoswipe.com/)** Fullscreen-Overlay (Swipe, Tastatur, Pinch-Zoom)
- Mehrere Galerien pro Seite
- Auto-Galerie aus Seitenmedien, Filter, Sortierung, Limit
- **Admin-Editor-Buttons** für Editor Pro, NextGen Editor und TinyMCE ([modern-editor](https://github.com/PeopleInside/modern-editor) / [tinymce-editor](https://github.com/newbthenewbd/grav-plugin-tinymce-editor))
- Basiert auf [Shortcode Core](https://learn.getgrav.org/20/content/creating-a-shortcode)
- Deklarierte Grav-Kompatibilität: `1.7` + `2.0` ([Compatibility-Flag](https://learn.getgrav.org/20/plugins/plugin-compatibility))
- Mehrsprachige UI: Englisch, Deutsch, Französisch, Spanisch, Italienisch

## Voraussetzungen

- Grav `>= 1.7.0` (getestet mit **1.7** und **2.0**)
- PHP `>= 7.3.6` unter Grav 1.7 · PHP `>= 8.3` unter Grav 2.0
- [Shortcode Core](https://github.com/getgrav/grav-plugin-shortcode-core)

Optional für die Toolbar-UI:

- **Editor Pro** (Grav 2.0) → Shortcode-Picker mit Attribut-Formular
- **NextGen Editor** → eigener Gallery-Button mit Einstellungs-Panel
- **modern-editor** (Admin Next / TinyMCE, Grav 2.0) → OpenGallery-Button in der TinyMCE-Toolbar
- **tinymce-editor** (klassisches Admin, Grav 1.7) → derselbe TinyMCE-Button über Admin-Assets

## Installation

Diesen Ordner nach hier kopieren:

```text
user/plugins/opengallery
```

Plugin (und Shortcode Core) unter Admin → Plugins aktivieren.

## Verwendung

### Markdown-Bilder im Shortcode

```markdown
[gallery]
![See](lake.jpg "Abendlicht")
![Berg](mountain.jpg)
![Wald](forest.jpg)
[/gallery]
```

### Alle Bilder der Seite (ohne Markdown-Liste)

```markdown
[gallery source="page" sort="date" exclude="banner*"]
[/gallery]
```

Oder einen leeren `[gallery]…[/gallery]`-Block über den Admin-Button einfügen — leerer Inhalt fällt auf die Seitenmedien zurück.

### Mehrere Galerien / Overrides pro Galerie

```markdown
[gallery rowHeight=180 margins=8 captions="true"]
![A](a.jpg)
![B](b.jpg)
[/gallery]

[gallery layout="grid" columns=3 radius=8 download="true"]
![C](c.jpg)
![D](d.jpg)
![E](e.jpg)
[/gallery]
```

Aliase: `[gallery]` und `[opengallery]`.

### Markdown-Hinweise

- Bilder **nicht** einrücken (Tab / 4 Leerzeichen), sonst wird daraus ein Codeblock
- **Alt-Text** → Hover-Beschriftung (`captions=true`)
- **Title** → Lightbox-Beschriftung (`![alt](datei.jpg "Lightbox-Text")`)

## Admin-Editor-Button

| Editor | Darstellung |
|--------|-------------|
| **[modern-editor](https://github.com/PeopleInside/modern-editor)** (Admin Next + TinyMCE) | Toolbar-Button **OpenGallery** → Dialog → fügt Shortcode ein (Standard: Seitenmedien) |
| **[tinymce-editor](https://github.com/newbthenewbd/grav-plugin-tinymce-editor)** | Derselbe TinyMCE-Button (klassische Admin-Assets) |
| **Editor Pro** | Shortcode-Picker → Gruppe **OpenGallery** mit Attribut-Formular |
| **NextGen Editor** | Toolbar-Gruppe **OpenGallery** → Block **Gallery** |
| Plain Markdown (Admin2-Standard) | Kein Button — Shortcode manuell tippen |

### TinyMCE-Tipp

Mit modern-editor am besten **Bildquelle → Seitenmedien** wählen, Bilder auf die Seite hochladen und dann die Galerie einfügen. Alternativ vorhandene `<img>`-Tags im Editor markieren und **Bilder im Shortcode / Auswahl** wählen, um sie zu umschließen.

## Shortcode-Parameter

| Parameter | Werte | Beschreibung |
|-----------|--------|-------------|
| `layout` | `justified`, `grid` | Thumbnail-Layout |
| `source` | `content`, `page`, `both` | Herkunft der Bilder |
| `rowHeight` | px | Zeilen- / Zellenhöhe |
| `margins` | px | Abstand |
| `columns` | Zahl | Feste Grid-Spalten (`0` = auto) |
| `lastRow` | `justify`, `nojustify`, `hide`, `center`, `right` | Verhalten der letzten Zeile |
| `captions` | `true`/`false` | Hover-Beschriftungen (Alt) |
| `include` | Globs | z. B. `*.jpg,hero-*` |
| `exclude` | Globs | z. B. `banner*` |
| `limit` | Zahl | Max. Bilder (`0` = alle) |
| `sort` | `name`, `date`, `random` | Sortierung |
| `radius` | px | Eckenradius der Thumbnails |
| `border` | px | Innenabstand der Galerie (`-1` = wie margins) |
| `resizeFactor` | `1`–`3` | Thumbnail-Dichte |
| `fadeIn` | `true`/`false` | Einblenden beim Scrollen |
| `aspect` | `auto`, `4 / 3`, `16 / 9`, … | Grid-Zuschneideverhältnis |
| `class` | CSS-Klasse | Zusätzliche Klasse am Wrapper |
| `lightbox` | `true`/`false` | PhotoSwipe aktivieren |
| `loop` | `true`/`false` | Slides wiederholen |
| `download` | `true`/`false` | Download-Button in der Lightbox |
| `counter` | `true`/`false` | Anzeige `3 / 12` |
| `bgOpacity` | `0`–`1` | Overlay-Deckkraft |
| `showHideAnimationType` | `zoom`, `fade`, `none` | Animation |
| `descEnabled` | `true`/`false` | Lightbox-Beschriftungen |

Defaults: Admin → Plugins → OpenGallery.

## Mehrsprachigkeit

UI-Texte (Admin-Blueprints, Editor-Dialoge, Lightbox-Download, ARIA) stehen in `languages.yaml` für **en**, **de**, **fr**, **es** und **it**. Grav nutzt automatisch die aktive Sprache; weitere Locales können unter `PLUGIN_OPENGALLERY` ergänzt werden.

## Credits

- [PhotoSwipe](https://photoswipe.com/) von Dmytro Semenov (MIT)
- Grav-Dokumentation: [Plugins](https://learn.getgrav.org/20/plugins/plugin-basics), [Shortcodes](https://learn.getgrav.org/20/content/creating-a-shortcode), [Compatibility](https://learn.getgrav.org/20/plugins/plugin-compatibility)

## Lizenz

MIT
