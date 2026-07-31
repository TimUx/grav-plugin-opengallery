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
            'label' => 'OpenGallery TinyMCE',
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

        $icon = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>';

        $shortcodes[] = [
            'name' => 'gallery',
            'title' => 'OpenGallery',
            'description' => 'Justified/grid image gallery with fullscreen PhotoSwipe lightbox',
            'type' => 'block',
            'hasContent' => true,
            'category' => 'media',
            'group' => 'OpenGallery',
            'icon' => $icon,
            'plugin' => 'opengallery',
            'titleBarAttributes' => ['layout', 'source', 'rowHeight'],
            'attributes' => [
                'layout' => [
                    'type' => 'select',
                    'title' => 'Layout',
                    'options' => ['justified', 'grid'],
                    'default' => isset($gallery['layout']) ? $gallery['layout'] : 'justified',
                ],
                'source' => [
                    'type' => 'select',
                    'title' => 'Image source',
                    'options' => ['content', 'page', 'both'],
                    'default' => isset($gallery['source']) ? $gallery['source'] : 'content',
                    'description' => 'content = Markdown images inside the shortcode; page = all page media; both = merge',
                ],
                'rowHeight' => [
                    'type' => 'number',
                    'title' => 'Row / thumb height',
                    'default' => (int)(isset($gallery['rowHeight']) ? $gallery['rowHeight'] : 200),
                    'min' => 40,
                ],
                'margins' => [
                    'type' => 'number',
                    'title' => 'Gap (px)',
                    'default' => (int)(isset($gallery['margins']) ? $gallery['margins'] : 4),
                    'min' => 0,
                ],
                'columns' => [
                    'type' => 'number',
                    'title' => 'Grid columns',
                    'default' => (int)(isset($gallery['columns']) ? $gallery['columns'] : 0),
                    'min' => 0,
                    'description' => '0 = auto-fill (grid layout only)',
                ],
                'lastRow' => [
                    'type' => 'select',
                    'title' => 'Last row',
                    'options' => ['justify', 'nojustify', 'hide', 'center', 'right'],
                    'default' => isset($gallery['lastRow']) ? $gallery['lastRow'] : 'nojustify',
                ],
                'captions' => [
                    'type' => 'select',
                    'title' => 'Hover captions',
                    'options' => ['false', 'true'],
                    'default' => !empty($gallery['captions']) ? 'true' : 'false',
                ],
                'include' => [
                    'type' => 'string',
                    'title' => 'Include filter',
                    'default' => '',
                    'description' => 'Comma-separated globs, e.g. *.jpg, hero-*',
                ],
                'exclude' => [
                    'type' => 'string',
                    'title' => 'Exclude filter',
                    'default' => '',
                ],
                'limit' => [
                    'type' => 'number',
                    'title' => 'Limit',
                    'default' => 0,
                    'min' => 0,
                    'description' => '0 = no limit',
                ],
                'sort' => [
                    'type' => 'select',
                    'title' => 'Sort',
                    'options' => ['name', 'date', 'random'],
                    'default' => isset($gallery['sort']) ? $gallery['sort'] : 'name',
                ],
                'lightbox' => [
                    'type' => 'select',
                    'title' => 'Lightbox',
                    'options' => ['true', 'false'],
                    'default' => 'true',
                ],
                'loop' => [
                    'type' => 'select',
                    'title' => 'Loop slides',
                    'options' => ['false', 'true'],
                    'default' => !empty($lightbox['loop']) ? 'true' : 'false',
                ],
                'download' => [
                    'type' => 'select',
                    'title' => 'Download button',
                    'options' => ['false', 'true'],
                    'default' => !empty($lightbox['download']) ? 'true' : 'false',
                ],
                'radius' => [
                    'type' => 'number',
                    'title' => 'Corner radius (px)',
                    'default' => (int)(isset($gallery['radius']) ? $gallery['radius'] : 0),
                    'min' => 0,
                ],
                'class' => [
                    'type' => 'string',
                    'title' => 'CSS class',
                    'default' => '',
                ],
            ],
        ];

        $event['shortcodes'] = $shortcodes;
    }
}
