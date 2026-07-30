# OpenGallery Plugin

Modern image galleries with fullscreen lightbox for **Grav CMS 2.0**.

A Grav-2.0-ready alternative to [Shortcode Gallery++](https://github.com/sal0max/grav-plugin-shortcode-gallery-plusplus):

- Justified or CSS-grid thumbnails (vanilla JS, no jQuery)
- **[PhotoSwipe 5](https://photoswipe.com/)** fullscreen overlay (swipe, keyboard, pinch-zoom)
- Multiple galleries per page
- Auto-gallery from page media, filters, sort, limit
- **Admin editor buttons** for [Editor Pro](https://getgrav.org/) / Admin Next and [NextGen Editor](https://getgrav.org/premium/nextgen-editor/docs)
- Built on [Shortcode Core](https://learn.getgrav.org/20/content/creating-a-shortcode)

## Requirements

- Grav `>= 2.0`
- [Shortcode Core](https://github.com/getgrav/grav-plugin-shortcode-core)

Optional for toolbar UI:

- **Editor Pro** / Admin Next → shortcode picker with attribute form
- **NextGen Editor** → dedicated Gallery button + settings panel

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

Yes — when one of these editors is installed:

| Editor | How it appears |
|--------|----------------|
| **Editor Pro / Admin Next** | Shortcode picker → **OpenGallery** group → configure layout, source, filters, lightbox options, then insert `[gallery]…[/gallery]` |
| **NextGen Editor** | Toolbar group **OpenGallery** → **Gallery** block with attribute panel |

Classic plain Markdown editors have no native shortcode UI; use the shortcode syntax above or enable Editor Pro / NextGen.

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

## Credits

- [PhotoSwipe](https://photoswipe.com/) by Dmytro Semenov (MIT)
- Inspired by [Shortcode Gallery++](https://github.com/sal0max/grav-plugin-shortcode-gallery-plusplus)
- Grav 2.0 docs: [Plugins](https://learn.getgrav.org/20/plugins/plugin-basics), [Shortcodes](https://learn.getgrav.org/20/content/creating-a-shortcode), [Compatibility](https://learn.getgrav.org/20/plugins/plugin-compatibility)

## License

MIT
