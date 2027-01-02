# v1.3.4
## 01/02/2027

1. [](#improved)
    * Removed the Dependabot configuration, as the repository contains no manifests to monitor
    * Plugin version in `blueprints.yaml` matches the release again (it was still 1.3.2 in v1.3.3)

# v1.3.3
## 10/23/2026

1. [](#improved)
    * Added a Dependabot configuration (repository maintenance only, no changes to the plugin code)

# v1.3.2
## 07/31/2026

1. [](#new)
    * Multilanguage support via `languages.yaml` (**en**, **de**, **fr**, **es**, **it**)
    * Frontend strings (ARIA label, lightbox download, parser error) follow the active Grav language
    * Admin / TinyMCE / Editor Pro / NextGen UI labels are translated

# v1.3.1
## 07/31/2026

1. [](#improved)
    * Documentation in English (`README.md`) and German (`README.de.md`)

# v1.3.0
## 07/31/2026

1. [](#improved)
    * Dual compatibility for **Grav 1.7** and **Grav 2.0** (`compatibility.grav: [1.7, 2.0]`, dependency `>=1.7.0`)
    * PHP 7.3+/7.4-safe code paths (no `str_contains` / `str_starts_with` / nested `??` notices)
    * Safer Grav 1.7 Asset Manager calls and ImageMedium thumbnail generation

# v1.2.0
## 07/30/2026

1. [](#new)
    * TinyMCE toolbar button for [modern-editor](https://github.com/PeopleInside/modern-editor) (Admin Next) via auto-loading Admin2 widget enhancer
    * Compatibility boot script for classic [tinymce-editor](https://github.com/newbthenewbd/grav-plugin-tinymce-editor)
    * Insert dialog: source, layout, filters, lightbox options; wraps selected images when source=content

# v1.1.0
## 07/30/2026

1. [](#new)
    * Editor Pro / Admin Next shortcode registration with attribute form
    * NextGen Editor toolbar button + settings panel
    * Image source modes: content, page media, or both
    * Include/exclude globs, sort (name/date/random), limit
    * Grid columns, aspect ratio, corner radius
    * Lightbox download button, image counter, max zoom
    * Optional lightbox disable, scroll fade-in, reduced-motion support
2. [](#improved)
    * Richer Admin config blueprints (EN/DE)
    * Empty `[gallery]` falls back to page media for quick Admin inserts

# v1.0.0
## 07/30/2026

1. [](#new)
    * Initial release for Grav 2.0
    * `[gallery]` / `[opengallery]` shortcodes
    * Justified + grid layouts, PhotoSwipe 5 lightbox
