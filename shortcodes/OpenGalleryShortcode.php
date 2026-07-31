<?php

namespace Grav\Plugin\Shortcodes;

use Grav\Common\Page\Medium\ImageMedium;
use Thunder\Shortcode\Shortcode\ShortcodeInterface;

class OpenGalleryShortcode extends Shortcode
{
    public function init()
    {
        $handler = function (ShortcodeInterface $shortcode) {
            return $this->renderGallery($shortcode);
        };

        $this->shortcode->getHandlers()->add('gallery', $handler);
        $this->shortcode->getHandlers()->add('opengallery', $handler);
    }

    /**
     * @param ShortcodeInterface $shortcode
     * @return string
     */
    private function renderGallery(ShortcodeInterface $shortcode)
    {
        $config = $this->config->get('plugins.opengallery', []);
        if (!is_array($config)) {
            $config = [];
        }
        $galleryCfg = isset($config['gallery']) && is_array($config['gallery']) ? $config['gallery'] : [];
        $lightboxCfg = isset($config['lightbox']) && is_array($config['lightbox']) ? $config['lightbox'] : [];

        $currentPage = $this->resolveCurrentPage();

        if ($this->shouldSkipForFeed($currentPage)) {
            return (string)$shortcode->getContent();
        }

        $gallery = [
            'layout' => (string)$this->param($shortcode, 'layout', $this->arr($galleryCfg, 'layout', 'justified')),
            'source' => (string)$this->param($shortcode, 'source', $this->arr($galleryCfg, 'source', 'content')),
            'rowHeight' => (int)$this->param($shortcode, 'rowHeight', $this->arr($galleryCfg, 'rowHeight', 200)),
            'margins' => (int)$this->param($shortcode, 'margins', $this->arr($galleryCfg, 'margins', 4)),
            'columns' => (int)$this->param($shortcode, 'columns', $this->arr($galleryCfg, 'columns', 0)),
            'lastRow' => (string)$this->param($shortcode, 'lastRow', $this->arr($galleryCfg, 'lastRow', 'nojustify')),
            'captions' => $this->toBool($this->param($shortcode, 'captions', $this->arr($galleryCfg, 'captions', false))),
            'border' => (int)$this->param($shortcode, 'border', $this->arr($galleryCfg, 'border', 0)),
            'radius' => (int)$this->param($shortcode, 'radius', $this->arr($galleryCfg, 'radius', 0)),
            'resizeFactor' => (float)$this->param($shortcode, 'resizeFactor', $this->arr($galleryCfg, 'resizeFactor', 2)),
            'sort' => (string)$this->param($shortcode, 'sort', $this->arr($galleryCfg, 'sort', 'name')),
            'limit' => (int)$this->param($shortcode, 'limit', $this->arr($galleryCfg, 'limit', 0)),
            'include' => (string)$this->param($shortcode, 'include', $this->arr($galleryCfg, 'include', '')),
            'exclude' => (string)$this->param($shortcode, 'exclude', $this->arr($galleryCfg, 'exclude', '')),
            'fadeIn' => $this->toBool($this->param($shortcode, 'fadeIn', $this->arr($galleryCfg, 'fadeIn', true))),
            'aspect' => (string)$this->param($shortcode, 'aspect', $this->arr($galleryCfg, 'aspect', 'auto')),
            'class' => trim((string)$this->param($shortcode, 'class', '')),
        ];

        $lightboxEnabledParam = $shortcode->getParameter('lightbox');
        if ($lightboxEnabledParam === null) {
            $lightboxEnabledParam = $this->arr($lightboxCfg, 'enabled', true);
        }

        $lightbox = [
            'enabled' => $this->toBool($lightboxEnabledParam, true),
            'bgOpacity' => (float)$this->param($shortcode, 'bgOpacity', $this->arr($lightboxCfg, 'bgOpacity', 0.9)),
            'spacing' => (float)$this->param($shortcode, 'spacing', $this->arr($lightboxCfg, 'spacing', 0.1)),
            'allowPanToNext' => $this->toBool($this->param($shortcode, 'allowPanToNext', $this->arr($lightboxCfg, 'allowPanToNext', true))),
            'loop' => $this->toBool($this->param($shortcode, 'loop', $this->arr($lightboxCfg, 'loop', false))),
            'pinchToClose' => $this->toBool($this->param($shortcode, 'pinchToClose', $this->arr($lightboxCfg, 'pinchToClose', true))),
            'closeOnVerticalDrag' => $this->toBool($this->param($shortcode, 'closeOnVerticalDrag', $this->arr($lightboxCfg, 'closeOnVerticalDrag', true))),
            'showHideAnimationType' => (string)$this->param($shortcode, 'showHideAnimationType', $this->arr($lightboxCfg, 'showHideAnimationType', 'zoom')),
            'imageClickAction' => (string)$this->param($shortcode, 'imageClickAction', $this->arr($lightboxCfg, 'imageClickAction', 'zoom')),
            'tapAction' => (string)$this->param($shortcode, 'tapAction', $this->arr($lightboxCfg, 'tapAction', 'toggle-controls')),
            'doubleTapAction' => (string)$this->param($shortcode, 'doubleTapAction', $this->arr($lightboxCfg, 'doubleTapAction', 'zoom')),
            'captions' => $this->toBool($this->param($shortcode, 'descEnabled', $this->arr($lightboxCfg, 'captions', true))),
            'download' => $this->toBool($this->param($shortcode, 'download', $this->arr($lightboxCfg, 'download', false))),
            'counter' => $this->toBool($this->param($shortcode, 'counter', $this->arr($lightboxCfg, 'counter', true))),
            'maxZoomLevel' => (float)$this->param($shortcode, 'maxZoomLevel', $this->arr($lightboxCfg, 'maxZoomLevel', 4)),
        ];

        $content = $shortcode->getContent();
        if ($content === null) {
            $content = '';
        }

        if (strpos($content, '<pre>') !== false) {
            $message = $this->translate(
                'PLUGIN_OPENGALLERY.FRONTEND.ERROR_CODE_BLOCK',
                '[OpenGallery] Images were parsed as a code block. Do not indent gallery images with a tab or more than three spaces.'
            );
            return '<p class="opengallery-error">' . htmlspecialchars($message, ENT_QUOTES | ENT_HTML5, 'UTF-8') . '</p>';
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
            'i18n' => [
                'aria_gallery' => $this->translate('PLUGIN_OPENGALLERY.FRONTEND.ARIA_GALLERY', 'Gallery'),
                'download' => $this->translate('PLUGIN_OPENGALLERY.FRONTEND.DOWNLOAD', 'Download'),
            ],
        ]);
    }

    /**
     * @param string $key
     * @param string $default
     * @return string
     */
    private function translate($key, $default = '')
    {
        if (isset($this->grav['language'])) {
            $translated = $this->grav['language']->translate($key);
            if (is_string($translated) && $translated !== '' && $translated !== $key) {
                return $translated;
            }
        }

        return $default !== '' ? $default : $key;
    }

    /**
     * @param string $content
     * @param object|null $page
     * @param array $gallery
     * @return array
     */
    private function collectImages($content, $page, array $gallery)
    {
        $fromContent = [];
        $fromPage = [];

        if (in_array($gallery['source'], ['content', 'both'], true)) {
            $fromContent = $this->parseContentImages($content, $page, $gallery);
        }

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
     * @param string $content
     * @param object|null $page
     * @param array $gallery
     * @return array
     */
    private function parseContentImages($content, $page, array $gallery)
    {
        $content = preg_replace('#</?p>#i', '', $content);
        if ($content === null) {
            $content = '';
        }
        preg_match_all('#<img\b[^>]*>#i', $content, $matches);

        $images = [];
        foreach ($matches[0] as $imgTag) {
            $src = $this->attribute($imgTag, 'src');
            if ($src === null || $src === '') {
                continue;
            }

            $alt = $this->attribute($imgTag, 'alt');
            if ($alt === null) {
                $alt = '';
            }
            $titleRaw = $this->attribute($imgTag, 'title');
            $built = $this->buildImageItem($src, $alt, $titleRaw, $page, $gallery, $imgTag);
            if ($built) {
                $images[] = $built;
            }
        }

        return $images;
    }

    /**
     * @param object $page
     * @param array $gallery
     * @return array
     */
    private function parsePageMedia($page, array $gallery)
    {
        $images = [];

        if (!method_exists($page, 'media')) {
            return $images;
        }

        $mediaBag = $page->media();
        if (!$mediaBag || !method_exists($mediaBag, 'images')) {
            return $images;
        }

        foreach ($mediaBag->images() as $name => $medium) {
            if (!$medium instanceof ImageMedium) {
                continue;
            }

            $filename = basename((string)$name);
            $alt = pathinfo($filename, PATHINFO_FILENAME);
            $title = null;

            try {
                if (method_exists($medium, 'meta')) {
                    $meta = $medium->meta();
                    if (is_array($meta) || $meta instanceof \ArrayAccess) {
                        if (!empty($meta['alt'])) {
                            $alt = (string)$meta['alt'];
                        }
                        if (!empty($meta['title'])) {
                            $title = (string)$meta['title'];
                        }
                    }
                }
            } catch (\Exception $e) {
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
     * @param string $src
     * @param string $alt
     * @param string|null $titleRaw
     * @param object|null $page
     * @param array $gallery
     * @param string|null $fallbackImg
     * @param ImageMedium|null $media
     * @param string|null $filename
     * @return array|null
     */
    private function buildImageItem(
        $src,
        $alt,
        $titleRaw,
        $page,
        array $gallery,
        $fallbackImg = null,
        ?ImageMedium $media = null,
        $filename = null
    ) {
        $caption = ($titleRaw !== null && $titleRaw !== '')
            ? html_entity_decode($titleRaw, ENT_QUOTES | ENT_HTML5, 'UTF-8')
            : '';
        $captionPlain = '';
        if ($caption !== '') {
            $captionPlain = trim(strip_tags(preg_replace('/<br\s*\/?>/i', ' | ', $caption)));
            $captionPlain = preg_replace('/\s*\|\s*/', ' | ', $captionPlain);
            $captionPlain = is_string($captionPlain) ? trim($captionPlain) : '';
        }

        if ($media === null) {
            $media = $this->resolveMedia($src, $page);
        }
        $fullUrl = $src;
        $thumbHtml = null;
        $width = null;
        $height = null;
        $mtime = 0;
        $pathPart = parse_url($src, PHP_URL_PATH);
        $name = $filename !== null ? $filename : rawurldecode(basename((string)($pathPart ? $pathPart : $src)));

        if ($media instanceof ImageMedium) {
            $fullUrl = $media->url();
            $width = (int)$media->get('width');
            $height = (int)$media->get('height');
            $mtime = (int)$media->get('modified');
            $mediaFilename = $media->get('filename');
            if ($mediaFilename) {
                $name = (string)$mediaFilename;
            }

            if ($width > 0 && $height > 0) {
                $thumbWidth = max(1, (int)round($width * $gallery['rowHeight'] / $height));
                $derivativeWidth = max(1, (int)round($thumbWidth * $gallery['resizeFactor']));
                try {
                    $resized = $media
                        ->resize($derivativeWidth)
                        ->width($thumbWidth)
                        ->height((int)$gallery['rowHeight']);

                    // Grav 1.7+ may expose lazy-loading via magic ->loading
                    if (is_object($resized)) {
                        $withLoading = @$resized->loading;
                        if (is_object($withLoading)) {
                            $resized = $withLoading;
                        }
                    }

                    $thumbHtml = $resized->html(
                        $captionPlain !== '' ? $captionPlain : null,
                        $alt
                    );
                } catch (\Exception $e) {
                    $thumbHtml = null;
                }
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
     * @param array $a
     * @param array $b
     * @return array
     */
    private function mergeUnique(array $a, array $b)
    {
        $seen = [];
        $out = [];

        foreach (array_merge($a, $b) as $image) {
            $key = isset($image['filename']) ? $image['filename'] : $image['src'];
            if (isset($seen[$key])) {
                continue;
            }
            $seen[$key] = true;
            $out[] = $image;
        }

        return $out;
    }

    /**
     * @param array $images
     * @param string $include
     * @param string $exclude
     * @return array
     */
    private function filterImages(array $images, $include, $exclude)
    {
        $includePatterns = $this->splitPatterns($include);
        $excludePatterns = $this->splitPatterns($exclude);

        return array_values(array_filter($images, function (array $image) use ($includePatterns, $excludePatterns) {
            $name = isset($image['filename']) ? (string)$image['filename'] : basename((string)$image['src']);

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
     * @param array $images
     * @param string $sort
     * @return array
     */
    private function sortImages(array $images, $sort)
    {
        if ($sort === 'random') {
            shuffle($images);
            return $images;
        }

        usort($images, function (array $a, array $b) use ($sort) {
            if ($sort === 'date') {
                $am = isset($a['mtime']) ? (int)$a['mtime'] : 0;
                $bm = isset($b['mtime']) ? (int)$b['mtime'] : 0;
                if ($am === $bm) {
                    return 0;
                }
                return ($bm < $am) ? -1 : 1;
            }

            $af = isset($a['filename']) ? (string)$a['filename'] : '';
            $bf = isset($b['filename']) ? (string)$b['filename'] : '';
            return strnatcasecmp($af, $bf);
        });

        return $images;
    }

    /**
     * @param string $value
     * @return array
     */
    private function splitPatterns($value)
    {
        if (trim((string)$value) === '') {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', (string)$value))));
    }

    /**
     * @param string $name
     * @param array $patterns
     * @return bool
     */
    private function matchesAny($name, array $patterns)
    {
        foreach ($patterns as $pattern) {
            if (fnmatch($pattern, $name, FNM_CASEFOLD)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return object|null
     */
    private function resolveCurrentPage()
    {
        $plugin = $this->grav['plugins']->getPlugin('opengallery');
        if ($plugin && method_exists($plugin, 'getCurrentPage')) {
            $page = $plugin->getCurrentPage();
            if (is_object($page)) {
                return $page;
            }
        }

        return isset($this->grav['page']) ? $this->grav['page'] : null;
    }

    /**
     * @param object|null $currentPage
     * @return bool
     */
    private function shouldSkipForFeed($currentPage)
    {
        $type = $this->grav['uri']->extension();
        $feedConfig = $this->grav['config']->get('plugins.feed');
        $feedTypes = ['rss', 'atom'];

        if ($feedConfig && !empty($feedConfig['enable_json_feed'])) {
            $feedTypes[] = 'json';
        }

        $cacheDisabled = false;
        if ($currentPage && method_exists($currentPage, 'header')) {
            $header = $currentPage->header();
            if (isset($header->cache_enable) && !$header->cache_enable) {
                $cacheDisabled = true;
            }
        }
        if (!$this->grav['config']->get('system.cache.enabled')) {
            $cacheDisabled = true;
        }

        $page = isset($this->grav['page']) ? $this->grav['page'] : null;

        return $cacheDisabled
            && $feedConfig
            && !empty($feedConfig['enabled'])
            && $page
            && method_exists($page, 'header')
            && isset($page->header()->content)
            && in_array($type, $feedTypes, true);
    }

    /**
     * @param string $src
     * @param object|null $page
     * @return ImageMedium|null
     */
    private function resolveMedia($src, $page)
    {
        if (!$page || !method_exists($page, 'media')) {
            return null;
        }

        $path = $src;
        $baseUrl = rtrim((string)$this->grav['base_url'], '/');
        $prefix = $baseUrl . '/';
        if ($baseUrl !== '' && strpos($path, $prefix) === 0) {
            $path = substr($path, strlen($baseUrl));
        }

        $parsed = parse_url($path, PHP_URL_PATH);
        $path = $parsed ? $parsed : $path;
        $filename = rawurldecode(basename((string)$path));

        $mediaBag = $page->media();
        if (isset($mediaBag[$filename]) && $mediaBag[$filename] instanceof ImageMedium) {
            return $mediaBag[$filename];
        }

        if (method_exists($mediaBag, 'images')) {
            foreach ($mediaBag->images() as $name => $candidate) {
                if ($candidate instanceof ImageMedium && basename((string)$name) === $filename) {
                    return $candidate;
                }
            }
        }

        return null;
    }

    /**
     * @param string $tag
     * @param string $name
     * @return string|null
     */
    private function attribute($tag, $name)
    {
        if (preg_match('/\b' . preg_quote($name, '/') . '\s*=\s*(["\'])(.*?)\1/i', $tag, $m)) {
            return html_entity_decode($m[2], ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }

        return null;
    }

    /**
     * @param ShortcodeInterface $shortcode
     * @param string $name
     * @param mixed $default
     * @return mixed
     */
    private function param(ShortcodeInterface $shortcode, $name, $default = null)
    {
        $value = $shortcode->getParameter($name);
        return ($value === null || $value === '') ? $default : $value;
    }

    /**
     * @param array $arr
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    private function arr(array $arr, $key, $default = null)
    {
        return array_key_exists($key, $arr) ? $arr[$key] : $default;
    }

    /**
     * @param mixed $value
     * @param bool $default
     * @return bool
     */
    private function toBool($value, $default = false)
    {
        if ($value === null || $value === '') {
            return (bool)$default;
        }

        if (is_bool($value)) {
            return $value;
        }

        $parsed = filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
        return $parsed === null ? (bool)$default : $parsed;
    }
}
