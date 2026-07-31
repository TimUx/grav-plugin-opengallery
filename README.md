# OpenGallery Plugin

**English** · [Deutsch](README.de.md)

Modern image galleries with fullscreen lightbox for **Grav CMS 1.7 and 2.0**.

- Justified or CSS-grid thumbnails (vanilla JS, no jQuery)
- **[PhotoSwipe 5](https://photoswipe.com/)** fullscreen overlay (swipe, keyboard, pinch-zoom)
- Multiple galleries per page
- Auto-gallery from page media, filters, sort, limit
- **Admin editor buttons** for Editor Pro, NextGen Editor, and TinyMCE ([modern-editor](https://github.com/PeopleInside/modern-editor) / [tinymce-editor](https://github.com/newbthenewbd/grav-plugin-tinymce-editor))
- Built on [Shortcode Core](https://learn.getgrav.org/20/content/creating-a-shortcode)
- Declared Grav compatibility: `1.7` + `2.0` ([compatibility flag](https://learn.getgrav.org/20/plugins/plugin-compatibility))
- Multilanguage UI: English, German, French, Spanish, Italian

## Requirements

- Grav `>= 1.7.0` (tested on **1.7** and **2.0**)
- PHP `>= 7.3.6` on Grav 1.7 · PHP `>= 8.3` on Grav 2.0
- [Shortcode Core](https://github.com/getgrav/grav-plugin-shortcode-core)

Optional for toolbar UI:

- **Editor Pro** (Grav 2.0) → shortcode picker with attribute form
- **NextGen Editor** → dedicated Gallery button + settings panel
- **modern-editor** (Admin Next / TinyMCE, Grav 2.0) → OpenGallery button in the TinyMCE toolbar
- **tinymce-editor** (classic Admin, Grav 1.7) → same TinyMCE button via asset boot script

## Installation

Copy this folder to:

```text
user/plugins/opengallery
```

Enable the plugin (and Shortcode Core) in Admin → Plugins.

## Usage

### Markdown images inside the shortcode

```markdown
[gallery]
![Lake](lake.jpg "Evening light")
![Mountain](mountain.jpg)
![Forest](forest.jpg)
[/gallery]
```

### All images from the page (no Markdown list needed)

```markdown
[gallery source="page" sort="date" exclude="banner*"]
[/gallery]
```

Or insert an empty `[gallery]…[/gallery]` via the Admin button — empty content falls back to page media.

### Multiple galleries / per-gallery overrides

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

Aliases: `[gallery]` and `[opengallery]`.

### Markdown tips

- Do **not** indent images (tab / 4 spaces) or Markdown turns them into a code block
- **Alt text** → hover caption (`captions=true`)
- **Title** → lightbox caption (`![alt](file.jpg "Lightbox text")`)

## Admin editor button

| Editor | How it appears |
|--------|----------------|
| **[modern-editor](https://github.com/PeopleInside/modern-editor)** (Admin Next + TinyMCE) | Toolbar button **OpenGallery** → dialog → inserts shortcode (default: page media) |
| **[tinymce-editor](https://github.com/newbthenewbd/grav-plugin-tinymce-editor)** | Same TinyMCE button (classic Admin assets) |
| **Editor Pro** | Shortcode picker → **OpenGallery** group with attribute form |
| **NextGen Editor** | Toolbar group **OpenGallery** → **Gallery** block |
| Plain Markdown (Admin2 default) | No button — type the shortcode manually |

### TinyMCE tip

With modern-editor, prefer **Image source → Page media**, upload images to the page, then insert the gallery. Or select existing `<img>` tags in the editor and choose **Images in shortcode / selection** to wrap them.

## Shortcode parameters

| Parameter | Values | Description |
|-----------|--------|-------------|
| `layout` | `justified`, `grid` | Thumbnail layout |
| `source` | `content`, `page`, `both` | Where images come from |
| `rowHeight` | px | Row / cell size |
| `margins` | px | Gap |
| `columns` | number | Fixed grid columns (`0` = auto) |
| `lastRow` | `justify`, `nojustify`, `hide`, `center`, `right` | Last-row behaviour |
| `captions` | `true`/`false` | Hover captions (alt) |
| `include` | globs | e.g. `*.jpg,hero-*` |
| `exclude` | globs | e.g. `banner*` |
| `limit` | number | Max images (`0` = all) |
| `sort` | `name`, `date`, `random` | Order |
| `radius` | px | Thumbnail corner radius |
| `border` | px | Gallery padding (`-1` = margins) |
| `resizeFactor` | `1`–`3` | Thumbnail density |
| `fadeIn` | `true`/`false` | Scroll fade-in |
| `aspect` | `auto`, `4 / 3`, `16 / 9`, … | Grid crop ratio |
| `class` | CSS class | Extra class on wrapper |
| `lightbox` | `true`/`false` | Enable PhotoSwipe |
| `loop` | `true`/`false` | Loop slides |
| `download` | `true`/`false` | Lightbox download button |
| `counter` | `true`/`false` | `3 / 12` indicator |
| `bgOpacity` | `0`–`1` | Overlay opacity |
| `showHideAnimationType` | `zoom`, `fade`, `none` | Animation |
| `descEnabled` | `true`/`false` | Lightbox captions |

Defaults: Admin → Plugins → OpenGallery.

## Multilanguage

UI strings (Admin blueprints, editor dialogs, lightbox download label, ARIA) live in `languages.yaml` for **en**, **de**, **fr**, **es**, and **it**. Grav picks the active language automatically; add further locales by extending that file under `PLUGIN_OPENGALLERY`.

## Credits

- [PhotoSwipe](https://photoswipe.com/) by Dmytro Semenov (MIT)
- Grav docs: [Plugins](https://learn.getgrav.org/20/plugins/plugin-basics), [Shortcodes](https://learn.getgrav.org/20/content/creating-a-shortcode), [Compatibility](https://learn.getgrav.org/20/plugins/plugin-compatibility)

## License

MIT
