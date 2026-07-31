<?php

namespace Grav\Plugin;

use Grav\Common\Plugin;
use RocketTheme\Toolbox\Event\Event;

/**
 * OpenGallery — justified/grid galleries + PhotoSwipe for Grav 1.7 and 2.0
 */
class OpengalleryPlugin extends Plugin
{
    /** @var \Grav\Common\Page\Interfaces\PageInterface|\Grav\Common\Page\Page|null */
    private $currentPage = null;

    /**
     * @return array
     */
    public static function getSubscribedEvents()
    {
        return [
            'onPluginsInitialized' => ['onPluginsInitialized', 0],
        ];
    }

    public function onPluginsInitialized()
    {
        // API/Admin2 hooks must register outside isAdmin() — JWT API requests are not "admin".
        // Harmless on Grav 1.7 if those events never fire.
        $this->enable([
            'onApiFloatingWidgets' => ['onApiFloatingWidgets', 0],
            'onEditorProShortcodeRegister' => ['onEditorProShortcodeRegister', 0],
            'registerNextGenEditorPlugin' => ['registerNextGenEditorPlugin', 0],
        ]);

        if ($this->isAdmin()) {
            $this->enable([
                'onAssetsInitialized' => ['onAdminAssets', 0],
            ]);
            return;
        }

        $this->enable([
            'onShortcodeHandlers' => ['onShortcodeHandlers', 0],
            'onTwigTemplatePaths' => ['onTwigTemplatePaths', 0],
            'onPageContentRaw' => ['onPageContentRaw', 1000],
            'onPageContentProcessed' => ['onPageContentProcessed', 1000],
        ]);
    }

    /**
     * Admin2 auto-loading enhancer: patches TinyMCE used by modern-editor.
     * Only relevant on Grav 2.0 + Admin2; ignored on Grav 1.7.
     *
     * @param Event $event
     */
    public function onApiFloatingWidgets(Event $event)
    {
        $widgets = isset($event['widgets']) ? $event['widgets'] : [];
        $widgets[] = [
            'id' => 'opengallery-tinymce',
            'plugin' => 'opengallery',
            'label' => $this->t('ADMIN.WIDGET_LABEL', 'OpenGallery TinyMCE'),
            'icon' => 'images',
            'showFab' => false,
            'autoLoad' => true,
            'priority' => 5,
        ];
        $event['widgets'] = $widgets;
    }

    /**
     * Classic Admin asset injection (tinymce-editor / Admin 1.x / Admin2 when assets render).
     */
    public function onAdminAssets()
    {
        if (!$this->isAdmin()) {
            return;
        }

        $config = $this->config->get('plugins.opengallery', []);
        if (!is_array($config)) {
            $config = [];
        }
        $gallery = isset($config['gallery']) && is_array($config['gallery']) ? $config['gallery'] : [];
        $lightbox = isset($config['lightbox']) && is_array($config['lightbox']) ? $config['lightbox'] : [];

        $base = $this->grav['locator']->findResource('plugin://opengallery', false);
        $baseUrl = rtrim((string)$this->grav['base_url'], '/');
        if (!empty($this->grav['base_url_relative'])) {
            $baseUrl = rtrim((string)$this->grav['base_url_relative'], '/');
        }
        if ($base) {
            $baseUrl .= '/' . ltrim(str_replace('\\', '/', (string)$base), '/');
        }

        $payload = [
            'baseUrl' => $baseUrl,
            'lang' => $this->activeLanguage(),
            'i18n' => $this->adminI18n(),
            'defaults' => [
                'layout' => isset($gallery['layout']) ? $gallery['layout'] : 'justified',
                'source' => isset($gallery['source']) ? $gallery['source'] : 'page',
                'rowHeight' => (int)(isset($gallery['rowHeight']) ? $gallery['rowHeight'] : 200),
                'margins' => (int)(isset($gallery['margins']) ? $gallery['margins'] : 4),
                'columns' => (int)(isset($gallery['columns']) ? $gallery['columns'] : 0),
                'lastRow' => isset($gallery['lastRow']) ? $gallery['lastRow'] : 'nojustify',
                'captions' => !empty($gallery['captions']),
                'sort' => isset($gallery['sort']) ? $gallery['sort'] : 'name',
                'limit' => (int)(isset($gallery['limit']) ? $gallery['limit'] : 0),
                'radius' => (int)(isset($gallery['radius']) ? $gallery['radius'] : 0),
                'lightbox' => !isset($lightbox['enabled']) || $lightbox['enabled'] !== false,
                'download' => !empty($lightbox['download']),
                'loop' => !empty($lightbox['loop']),
            ],
        ];

        $assets = $this->grav['assets'];
        // Positional args for Grav 1.7 Asset Manager compatibility.
        $assets->addInlineJs(
            'window.__OPENGALLERY_ADMIN__ = ' . json_encode($payload) . ';',
            90
        );
        $assets->addJs('plugin://opengallery/admin/tinymce/opengallery-boot.js', 91);
    }

    public function onTwigTemplatePaths()
    {
        $this->grav['twig']->twig_paths[] = __DIR__ . '/templates';
    }

    /**
     * @param Event $event
     */
    public function onPageContentRaw(Event $event)
    {
        $this->currentPage = $event['page'];
    }

    /**
     * @param Event $event
     */
    public function onPageContentProcessed(Event $event)
    {
        $this->currentPage = $event['page'];
    }

    /**
     * @return \Grav\Common\Page\Interfaces\PageInterface|\Grav\Common\Page\Page|null
     */
    public function getCurrentPage()
    {
        return $this->currentPage;
    }

    public function onShortcodeHandlers()
    {
        $this->grav['shortcode']->registerAllShortcodes(__DIR__ . '/shortcodes');
    }

    /**
     * NextGen Editor toolbar button + attribute UI.
     *
     * @param Event $event
     * @return Event
     */
    public function registerNextGenEditorPlugin(Event $event)
    {
        $plugins = $event['plugins'];
        $plugins['js'][] = 'plugin://opengallery/nextgen-editor/shortcodes/opengallery.js';
        $plugins['css'][] = 'plugin://opengallery/nextgen-editor/shortcodes/opengallery.css';
        $event['plugins'] = $plugins;

        return $event;
    }

    /**
     * Editor Pro shortcode picker with configurable attributes.
     *
     * @param Event $event
     */
    public function onEditorProShortcodeRegister(Event $event)
    {
        $shortcodes = $event['shortcodes'];
        $config = $this->config->get('plugins.opengallery', []);
        if (!is_array($config)) {
            $config = [];
        }
        $gallery = isset($config['gallery']) && is_array($config['gallery']) ? $config['gallery'] : [];
        $lightbox = isset($config['lightbox']) && is_array($config['lightbox']) ? $config['lightbox'] : [];
        $a = $this->adminI18n();

        $icon = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>';

        $shortcodes[] = [
            'name' => 'gallery',
            'title' => $a['EDITOR_TITLE'],
            'description' => $a['EDITOR_DESCRIPTION'],
            'type' => 'block',
            'hasContent' => true,
            'category' => 'media',
            'group' => $a['EDITOR_GROUP'],
            'icon' => $icon,
            'plugin' => 'opengallery',
            'titleBarAttributes' => ['layout', 'source', 'rowHeight'],
            'attributes' => [
                'layout' => [
                    'type' => 'select',
                    'title' => $a['LAYOUT'],
                    'options' => ['justified', 'grid'],
                    'default' => isset($gallery['layout']) ? $gallery['layout'] : 'justified',
                ],
                'source' => [
                    'type' => 'select',
                    'title' => $a['SOURCE'],
                    'options' => ['content', 'page', 'both'],
                    'default' => isset($gallery['source']) ? $gallery['source'] : 'content',
                    'description' => $this->t('SOURCE_HELP', 'content = Markdown images inside the shortcode; page = all page media; both = merge'),
                ],
                'rowHeight' => [
                    'type' => 'number',
                    'title' => $a['ROW_HEIGHT'],
                    'default' => (int)(isset($gallery['rowHeight']) ? $gallery['rowHeight'] : 200),
                    'min' => 40,
                ],
                'margins' => [
                    'type' => 'number',
                    'title' => $a['MARGINS'],
                    'default' => (int)(isset($gallery['margins']) ? $gallery['margins'] : 4),
                    'min' => 0,
                ],
                'columns' => [
                    'type' => 'number',
                    'title' => $a['COLUMNS'],
                    'default' => (int)(isset($gallery['columns']) ? $gallery['columns'] : 0),
                    'min' => 0,
                    'description' => $this->t('COLUMNS_HELP', '0 = auto-fill (grid layout only)'),
                ],
                'lastRow' => [
                    'type' => 'select',
                    'title' => $a['LAST_ROW'],
                    'options' => ['justify', 'nojustify', 'hide', 'center', 'right'],
                    'default' => isset($gallery['lastRow']) ? $gallery['lastRow'] : 'nojustify',
                ],
                'captions' => [
                    'type' => 'select',
                    'title' => $a['CAPTIONS'],
                    'options' => ['false', 'true'],
                    'default' => !empty($gallery['captions']) ? 'true' : 'false',
                ],
                'include' => [
                    'type' => 'string',
                    'title' => $this->t('INCLUDE', 'Include filter'),
                    'default' => '',
                    'description' => $this->t('INCLUDE_HELP', 'Comma-separated globs, e.g. *.jpg, hero-*'),
                ],
                'exclude' => [
                    'type' => 'string',
                    'title' => $this->t('EXCLUDE', 'Exclude filter'),
                    'default' => '',
                ],
                'limit' => [
                    'type' => 'number',
                    'title' => $this->t('LIMIT', 'Limit'),
                    'default' => 0,
                    'min' => 0,
                    'description' => $this->t('LIMIT_HELP', '0 = no limit'),
                ],
                'sort' => [
                    'type' => 'select',
                    'title' => $a['SORT'],
                    'options' => ['name', 'date', 'random'],
                    'default' => isset($gallery['sort']) ? $gallery['sort'] : 'name',
                ],
                'lightbox' => [
                    'type' => 'select',
                    'title' => $a['LIGHTBOX'],
                    'options' => ['true', 'false'],
                    'default' => 'true',
                ],
                'loop' => [
                    'type' => 'select',
                    'title' => $a['LOOP'],
                    'options' => ['false', 'true'],
                    'default' => !empty($lightbox['loop']) ? 'true' : 'false',
                ],
                'download' => [
                    'type' => 'select',
                    'title' => $a['DOWNLOAD'],
                    'options' => ['false', 'true'],
                    'default' => !empty($lightbox['download']) ? 'true' : 'false',
                ],
                'radius' => [
                    'type' => 'number',
                    'title' => $a['RADIUS'],
                    'default' => (int)(isset($gallery['radius']) ? $gallery['radius'] : 0),
                    'min' => 0,
                ],
                'class' => [
                    'type' => 'string',
                    'title' => $a['CLASS'],
                    'default' => '',
                ],
            ],
        ];

        $event['shortcodes'] = $shortcodes;
    }

    /**
     * @param string $key Relative key under PLUGIN_OPENGALLERY, or full PLUGIN_OPENGALLERY.* key
     * @param string $default
     * @return string
     */
    private function t($key, $default = '')
    {
        $full = (strpos($key, 'PLUGIN_OPENGALLERY.') === 0) ? $key : 'PLUGIN_OPENGALLERY.' . $key;
        if (isset($this->grav['language'])) {
            $translated = $this->grav['language']->translate($full);
            if (is_string($translated) && $translated !== '' && $translated !== $full) {
                return $translated;
            }
        }

        return $default !== '' ? $default : $full;
    }

    /**
     * @return string
     */
    private function activeLanguage()
    {
        if (isset($this->grav['language']) && method_exists($this->grav['language'], 'getLanguage')) {
            $lang = (string)$this->grav['language']->getLanguage();
            if ($lang !== '') {
                return $lang;
            }
        }

        return 'en';
    }

    /**
     * Flat ADMIN UI strings for TinyMCE / Editor Pro / NextGen.
     *
     * @return array
     */
    private function adminI18n()
    {
        $keys = [
            'WIDGET_LABEL' => 'OpenGallery TinyMCE',
            'EDITOR_TITLE' => 'OpenGallery',
            'EDITOR_GROUP' => 'OpenGallery',
            'EDITOR_DESCRIPTION' => 'Justified/grid image gallery with fullscreen PhotoSwipe lightbox',
            'BUTTON_TOOLTIP' => 'Insert OpenGallery',
            'INSERT' => 'Insert gallery',
            'CANCEL' => 'Cancel',
            'SOURCE' => 'Image source',
            'SOURCE_PAGE' => 'Page media (recommended)',
            'SOURCE_CONTENT' => 'Images in shortcode / selection',
            'SOURCE_BOTH' => 'Both',
            'LAYOUT' => 'Layout',
            'LAYOUT_JUSTIFIED' => 'Justified',
            'LAYOUT_GRID' => 'Grid',
            'ROW_HEIGHT' => 'Row / thumb height (px)',
            'MARGINS' => 'Gap (px)',
            'COLUMNS' => 'Grid columns (0 = auto)',
            'LAST_ROW' => 'Last row',
            'LAST_ROW_LEFT' => 'Left (nojustify)',
            'LAST_ROW_JUSTIFY' => 'Justify',
            'LAST_ROW_CENTER' => 'Center',
            'LAST_ROW_RIGHT' => 'Right',
            'LAST_ROW_HIDE' => 'Hide',
            'SORT' => 'Sort',
            'SORT_NAME' => 'Name',
            'SORT_DATE' => 'Date',
            'SORT_RANDOM' => 'Random',
            'INCLUDE' => 'Include filter (e.g. *.jpg, hero-*)',
            'EXCLUDE' => 'Exclude filter (e.g. banner*)',
            'LIMIT' => 'Limit (0 = all)',
            'RADIUS' => 'Corner radius (px)',
            'CAPTIONS' => 'Hover captions',
            'LIGHTBOX' => 'Lightbox',
            'DOWNLOAD' => 'Download button',
            'LOOP' => 'Loop slides',
            'CLASS' => 'CSS class',
            'ON' => 'On',
            'OFF' => 'Off',
            'PLACEHOLDER_HINT' => 'Add Markdown images here, or set source to page to use page media.',
        ];

        $out = [];
        foreach ($keys as $key => $default) {
            $out[$key] = $this->t('ADMIN.' . $key, $default);
        }

        return $out;
    }
}
