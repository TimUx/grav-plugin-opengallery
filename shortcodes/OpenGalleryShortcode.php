<?php

namespace Grav\Plugin\Shortcodes;

use Grav\Common\Page\Interfaces\PageInterface;
use Grav\Common\Page\Medium\ImageMedium;
use Thunder\Shortcode\Shortcode\ShortcodeInterface;

class OpenGalleryShortcode extends Shortcode
{
    public function init(): void
    {
        $handler = function (ShortcodeInterface $shortcode) {
            return $this->renderGallery($shortcode);
        };

        $this->shortcode->getHandlers()->add('gallery', $handler);
        $this->shortcode->getHandlers()->add('opengallery', $handler);
    }

    private function renderGallery(ShortcodeInterface $shortcode): string
    {
        $config = $this->config->get('plugins.opengallery') ?? [];
        $currentPage = $this->resolveCurrentPage();

        if ($this->shouldSkipForFeed($currentPage)) {
            return $shortcode->getContent();
        }

        $gallery = [
            'layout' => (string)$this->param($shortcode, 'layout', $config['gallery']['layout'] ?? 'justified'),
            'source' => (string)$this->param($shortcode, 'source', $config['gallery']['source'] ?? 'content'),
            'rowHeight' => (int)$this->param($shortcode, 'rowHeight', $config['gallery']['rowHeight'] ?? 200),
            'margins' => (int)$this->param($shortcode, 'margins', $config['gallery']['margins'] ?? 4),
            'columns' => (int)$this->param($shortcode, 'columns', $config['gallery']['columns'] ?? 0),
            'lastRow' => (string)$this->param($shortcode, 'lastRow', $config['gallery']['lastRow'] ?? 'nojustify'),
            'captions' => $this->toBool($this->param($shortcode, 'captions', $config['gallery']['captions'] ?? false)),
            'border' => (int)$this->param($shortcode, 'border', $config['gallery']['border'] ?? 0),
            'radius' => (int)$this->param($shortcode, 'radius', $config['gallery']['radius'] ?? 0),
            'resizeFactor' => (float)$this->param($shortcode, 'resizeFactor', $config['gallery']['resizeFactor'] ?? 2),
            'sort' => (string)$this->param($shortcode, 'sort', $config['gallery']['sort'] ?? 'name'),
            'limit' => (int)$this->param($shortcode, 'limit', $config['gallery']['limit'] ?? 0),
            'include' => (string)$this->param($shortcode, 'include', $config['gallery']['include'] ?? ''),
            'exclude' => (string)$this->param($shortcode, 'exclude', $config['gallery']['exclude'] ?? ''),
            'fadeIn' => $this->toBool($this->param($shortcode, 'fadeIn', $config['gallery']['fadeIn'] ?? true)),
            'aspect' => (string)$this->param($shortcode, 'aspect', $config['gallery']['aspect'] ?? 'auto'),
            'class' => trim((string)$this->param($shortcode, 'class', '')),
        ];

        // Backward-compatible alias used by Gallery++
        $lightboxEnabledParam = $shortcode->getParameter('lightbox');
        if ($lightboxEnabledParam === null) {
            $lightboxEnabledParam = $config['lightbox']['enabled'] ?? true;
        }

        $lightbox = [
            'enabled' => $this->toBool($lightboxEnabledParam, true),
            'bgOpacity' => (float)$this->param($shortcode, 'bgOpacity', $config['lightbox']['bgOpacity'] ?? 0.9),
            'spacing' => (float)$this->param($shortcode, 'spacing', $config['lightbox']['spacing'] ?? 0.1),
            'allowPanToNext' => $this->toBool($this->param($shortcode, 'allowPanToNext', $config['lightbox']['allowPanToNext'] ?? true)),
            'loop' => $this->toBool($this->param($shortcode, 'loop', $config['lightbox']['loop'] ?? false)),
            'pinchToClose' => $this->toBool($this->param($shortcode, 'pinchToClose', $config['lightbox']['pinchToClose'] ?? true)),
            'closeOnVerticalDrag' => $this->toBool($this->param($shortcode, 'closeOnVerticalDrag', $config['lightbox']['closeOnVerticalDrag'] ?? true)),
            'showHideAnimationType' => (string)$this->param($shortcode, 'showHideAnimationType', $config['lightbox']['showHideAnimationType'] ?? 'zoom'),
            'imageClickAction' => (string)$this->param($shortcode, 'imageClickAction', $config['lightbox']['imageClickAction'] ?? 'zoom'),
            'tapAction' => (string)$this->param($shortcode, 'tapAction', $config['lightbox']['tapAction'] ?? 'toggle-controls'),
            'doubleTapAction' => (string)$this->param($shortcode, 'doubleTapAction', $config['lightbox']['doubleTapAction'] ?? 'zoom'),
            'captions' => $this->toBool($this->param($shortcode, 'descEnabled', $config['lightbox']['captions'] ?? true)),
            'download' => $this->toBool($this->param($shortcode, 'download', $config['lightbox']['download'] ?? false)),
            'counter' => $this->toBool($this->param($shortcode, 'counter', $config['lightbox']['counter'] ?? true)),
            'maxZoomLevel' => (float)$this->param($shortcode, 'maxZoomLevel', $config['lightbox']['maxZoomLevel'] ?? 4),
        ];

        $content = $shortcode->getContent() ?? '';

        if (str_contains($content, '<pre>')) {
            return '<p class="opengallery-error">[OpenGallery] Images were parsed as a code block. '
                . 'Do not indent gallery images with a tab or more than three spaces.</p>';
        }

        $images = $this->collectImages($content, $currentPage, $gallery);

        if (!$images) {
            return '';
        }

        $id = 'og-' . bin2hex(random_bytes(4));

        $this->shortcode->addAssets('css', 'plugin://opengallery/vendor/photoswipe/photoswipe.css');
        $this->shortcode->addAssets('css', 'plugin://opengallery/assets/opengallery.css');
        $this->shortcode->addAssets('js', ['plugin://opengallery/vendor/photoswipe/photoswipe.umd.min.js', ['group' => 'bottom']]);
        $this->shortcode->addAssets('js', ['plugin://opengallery/vendor/photoswipe/photoswipe-lightbox.umd.min.js', ['group' => 'bottom']]);
        $this->shortcode->addAssets('js', ['plugin://opengallery/assets/opengallery.js', ['group' => 'bottom']]);

        return $this->twig->processTemplate('partials/opengallery.html.twig', [
            'id' => $id,
            'gallery' => $gallery,
            'lightbox' => $lightbox,
            'images' => $images,
        ]);
    }

    /**
     * @param array<string, mixed> $gallery
     * @return list<array<string, mixed>>
     */
    private function collectImages(string $content, ?PageInterface $page, array $gallery): array
    {
        $fromContent = [];
        $fromPage = [];

        if (in_array($gallery['source'], ['content', 'both'], true)) {
            $fromContent = $this->parseContentImages($content, $page, $gallery);
        }

        // Empty content + source=content → fall back to page media (convenient for admin inserts)
        $usePage = in_array($gallery['source'], ['page', 'both'], true)
            || ($gallery['source'] === 'content' && $fromContent === []);

        if ($usePage && $page) {
            $fromPage = $this->parsePageMedia($page, $gallery);
        }

        if ($gallery['source'] === 'both') {
            $images = $this->mergeUnique($fromContent, $fromPage);
        } elseif ($gallery['source'] === 'page') {
            $images = $fromPage;
        } else {
            $images = $fromContent !== [] ? $fromContent : $fromPage;
        }

        $images = $this->filterImages($images, $gallery['include'], $gallery['exclude']);
        $images = $this->sortImages($images, $gallery['sort']);

        if ($gallery['limit'] > 0) {
            $images = array_slice($images, 0, $gallery['limit']);
        }

        return array_values($images);
    }

    /**
     * @param array<string, mixed> $gallery
     * @return list<array<string, mixed>>
     */
    private function parseContentImages(string $content, ?PageInterface $page, array $gallery): array
    {
        $content = preg_replace('#</?p>#i', '', $content) ?? $content;
        preg_match_all('#<img\b[^>]*>#i', $content, $matches);

        $images = [];
        foreach ($matches[0] as $imgTag) {
            $src = $this->attribute($imgTag, 'src');
            if ($src === null || $src === '') {
                continue;
            }

            $alt = $this->attribute($imgTag, 'alt') ?? '';
            $titleRaw = $this->attribute($imgTag, 'title');
            $built = $this->buildImageItem($src, $alt, $titleRaw, $page, $gallery, $imgTag);
            if ($built) {
                $images[] = $built;
            }
        }

        return $images;
    }

    /**
     * @param array<string, mixed> $gallery
     * @return list<array<string, mixed>>
     */
    private function parsePageMedia(PageInterface $page, array $gallery): array
    {
        $images = [];

        foreach ($page->media()->images() as $name => $medium) {
            if (!$medium instanceof ImageMedium) {
                continue;
            }

            $filename = basename((string)$name);
            $alt = pathinfo($filename, PATHINFO_FILENAME);
            $title = null;

            try {
                $meta = method_exists($medium, 'meta') ? $medium->meta() : null;
                if (is_array($meta) || $meta instanceof \ArrayAccess) {
                    if (!empty($meta['alt'])) {
                        $alt = (string)$meta['alt'];
                    }
                    if (!empty($meta['title'])) {
                        $title = (string)$meta['title'];
                    }
                }
            } catch (\Throwable $e) {
                // ignore missing meta sidecar
            }

            $built = $this->buildImageItem($medium->url(), $alt, $title, $page, $gallery, null, $medium, $filename);
            if ($built) {
                $images[] = $built;
            }
        }

        return $images;
    }

    /**
     * @param array<string, mixed> $gallery
     * @return array<string, mixed>|null
     */
    private function buildImageItem(
        string $src,
        string $alt,
        ?string $titleRaw,
        ?PageInterface $page,
        array $gallery,
        ?string $fallbackImg = null,
        ?ImageMedium $media = null,
        ?string $filename = null
    ): ?array {
        $caption = $titleRaw !== null && $titleRaw !== ''
            ? html_entity_decode($titleRaw, ENT_QUOTES | ENT_HTML5, 'UTF-8')
            : '';
        $captionPlain = $caption !== ''
            ? trim((string)preg_replace(
                '/\s*\|\s*/',
                ' | ',
                strip_tags((string)preg_replace('/<br\s*\/?>/i', ' | ', $caption))
            ))
            : '';

        $media ??= $this->resolveMedia($src, $page);
        $fullUrl = $src;
        $thumbHtml = null;
        $width = null;
        $height = null;
        $mtime = 0;
        $name = $filename ?? rawurldecode(basename((string)(parse_url($src, PHP_URL_PATH) ?: $src)));

        if ($media instanceof ImageMedium) {
            $fullUrl = $media->url();
            $width = (int)$media->get('width');
            $height = (int)$media->get('height');
            $mtime = (int)($media->get('modified') ?? 0);
            $name = (string)($media->get('filename') ?? $name);

            if ($width > 0 && $height > 0) {
                $thumbWidth = max(1, (int)round($width * $gallery['rowHeight'] / $height));
                $derivativeWidth = max(1, (int)round($thumbWidth * $gallery['resizeFactor']));
                $thumbHtml = $media
                    ->resize($derivativeWidth)
                    ->width($thumbWidth)
                    ->height((int)$gallery['rowHeight'])
                    ->loading
                    ->html($captionPlain !== '' ? $captionPlain : null, $alt);
            }
        }

        return [
            'src' => $fullUrl,
            'alt' => $alt,
            'caption' => $caption,
            'caption_plain' => $captionPlain,
            'width' => $width,
            'height' => $height,
            'thumb_html' => $thumbHtml,
            'fallback_img' => $fallbackImg,
            'filename' => $name,
            'mtime' => $mtime,
        ];
    }

    /**
     * @param list<array<string, mixed>> $a
     * @param list<array<string, mixed>> $b
     * @return list<array<string, mixed>>
     */
    private function mergeUnique(array $a, array $b): array
    {
        $seen = [];
        $out = [];

        foreach (array_merge($a, $b) as $image) {
            $key = $image['filename'] ?? $image['src'];
            if (isset($seen[$key])) {
                continue;
            }
            $seen[$key] = true;
            $out[] = $image;
        }

        return $out;
    }

    /**
     * @param list<array<string, mixed>> $images
     * @return list<array<string, mixed>>
     */
    private function filterImages(array $images, string $include, string $exclude): array
    {
        $includePatterns = $this->splitPatterns($include);
        $excludePatterns = $this->splitPatterns($exclude);

        return array_values(array_filter($images, function (array $image) use ($includePatterns, $excludePatterns) {
            $name = (string)($image['filename'] ?? basename((string)$image['src']));

            if ($includePatterns && !$this->matchesAny($name, $includePatterns)) {
                return false;
            }

            if ($excludePatterns && $this->matchesAny($name, $excludePatterns)) {
                return false;
            }

            return true;
        }));
    }

    /**
     * @param list<array<string, mixed>> $images
     * @return list<array<string, mixed>>
     */
    private function sortImages(array $images, string $sort): array
    {
        if ($sort === 'random') {
            shuffle($images);
            return $images;
        }

        usort($images, static function (array $a, array $b) use ($sort) {
            if ($sort === 'date') {
                return ((int)$b['mtime']) <=> ((int)$a['mtime']);
            }

            return strnatcasecmp((string)$a['filename'], (string)$b['filename']);
        });

        return $images;
    }

    /**
     * @return list<string>
     */
    private function splitPatterns(string $value): array
    {
        if (trim($value) === '') {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $value))));
    }

    /**
     * @param list<string> $patterns
     */
    private function matchesAny(string $name, array $patterns): bool
    {
        foreach ($patterns as $pattern) {
            if (fnmatch($pattern, $name, FNM_CASEFOLD)) {
                return true;
            }
        }

        return false;
    }

    private function resolveCurrentPage(): ?PageInterface
    {
        $plugin = $this->grav['plugins']->getPlugin('opengallery');
        if ($plugin && method_exists($plugin, 'getCurrentPage')) {
            $page = $plugin->getCurrentPage();
            if ($page instanceof PageInterface) {
                return $page;
            }
        }

        $page = $this->grav['page'] ?? null;
        return $page instanceof PageInterface ? $page : null;
    }

    private function shouldSkipForFeed(?PageInterface $currentPage): bool
    {
        $type = $this->grav['uri']->extension();
        $feedConfig = $this->grav['config']->get('plugins.feed');
        $feedTypes = ['rss', 'atom'];

        if ($feedConfig && !empty($feedConfig['enable_json_feed'])) {
            $feedTypes[] = 'json';
        }

        $cacheDisabled = $currentPage
            && isset($currentPage->header()->cache_enable)
            && !$currentPage->header()->cache_enable
            || !$this->grav['config']->get('system.cache.enabled');

        $page = $this->grav['page'] ?? null;

        return $cacheDisabled
            && $feedConfig
            && !empty($feedConfig['enabled'])
            && $page
            && isset($page->header()->content)
            && in_array($type, $feedTypes, true);
    }

    private function resolveMedia(string $src, ?PageInterface $page): ?ImageMedium
    {
        if (!$page) {
            return null;
        }

        $path = $src;
        $baseUrl = rtrim((string)($this->grav['base_url'] ?? ''), '/');
        if ($baseUrl !== '' && str_starts_with($path, $baseUrl . '/')) {
            $path = substr($path, strlen($baseUrl));
        }

        $path = parse_url($path, PHP_URL_PATH) ?: $path;
        $filename = rawurldecode(basename((string)$path));

        $mediaBag = $page->media();
        $medium = $mediaBag[$filename] ?? null;
        if ($medium instanceof ImageMedium) {
            return $medium;
        }

        foreach ($mediaBag->images() as $name => $candidate) {
            if ($candidate instanceof ImageMedium && basename((string)$name) === $filename) {
                return $candidate;
            }
        }

        return null;
    }

    private function attribute(string $tag, string $name): ?string
    {
        if (preg_match('/\b' . preg_quote($name, '/') . '\s*=\s*(["\'])(.*?)\1/i', $tag, $m)) {
            return html_entity_decode($m[2], ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }

        return null;
    }

    private function param(ShortcodeInterface $shortcode, string $name, $default = null)
    {
        $value = $shortcode->getParameter($name);
        return $value === null || $value === '' ? $default : $value;
    }

    private function toBool($value, bool $default = false): bool
    {
        if ($value === null || $value === '') {
            return $default;
        }

        if (is_bool($value)) {
            return $value;
        }

        $parsed = filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
        return $parsed ?? $default;
    }
}
