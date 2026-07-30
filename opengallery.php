<?php

namespace Grav\Plugin;

use Grav\Common\Page\Interfaces\PageInterface;
use Grav\Common\Plugin;
use RocketTheme\Toolbox\Event\Event;

/**
 * OpenGallery — modern justified/grid galleries + PhotoSwipe for Grav 2.0
 */
class OpengalleryPlugin extends Plugin
{
    /** @var PageInterface|null */
    private $currentPage = null;

    public static function getSubscribedEvents(): array
    {
        return [
            'onPluginsInitialized' => ['onPluginsInitialized', 0],
        ];
    }

    public function onPluginsInitialized(): void
    {
        // API/Admin2 hooks must register outside isAdmin() — JWT API requests are not "admin".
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
     *
     * @see https://learn.getgrav.org/20/api/endpoints/admin-integration
     */
    public function onApiFloatingWidgets(Event $event): void
    {
        $widgets = $event['widgets'] ?? [];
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
     * Classic Admin asset injection (tinymce-editor / Admin 1.x).
     * Also provides defaults for the TinyMCE dialog when assets render.
     */
    public function onAdminAssets(): void
    {
        if (!$this->isAdmin()) {
            return;
        }

        $config = $this->config->get('plugins.opengallery') ?? [];
        $base = $this->grav['locator']->findResource('plugin://opengallery', false);
        $baseUrl = rtrim((string)($this->grav['base_url_relative'] ?? $this->grav['base_url'] ?? ''), '/');
        if ($base) {
            $baseUrl .= '/' . ltrim(str_replace('\\', '/', (string)$base), '/');
        }

        $payload = [
            'baseUrl' => $baseUrl,
            'defaults' => [
                'layout' => $config['gallery']['layout'] ?? 'justified',
                'source' => $config['gallery']['source'] ?? 'page',
                'rowHeight' => (int)($config['gallery']['rowHeight'] ?? 200),
                'margins' => (int)($config['gallery']['margins'] ?? 4),
                'columns' => (int)($config['gallery']['columns'] ?? 0),
                'lastRow' => $config['gallery']['lastRow'] ?? 'nojustify',
                'captions' => !empty($config['gallery']['captions']),
                'sort' => $config['gallery']['sort'] ?? 'name',
                'limit' => (int)($config['gallery']['limit'] ?? 0),
                'radius' => (int)($config['gallery']['radius'] ?? 0),
                'lightbox' => ($config['lightbox']['enabled'] ?? true) !== false,
                'download' => !empty($config['lightbox']['download']),
                'loop' => !empty($config['lightbox']['loop']),
            ],
        ];

        $assets = $this->grav['assets'];
        $assets->addInlineJs(
            'window.__OPENGALLERY_ADMIN__ = ' . json_encode($payload, JSON_UNESCAPED_SLASHES) . ';',
            ['priority' => 90]
        );
        $assets->addJs('plugin://opengallery/admin/tinymce/opengallery-boot.js', [
            'loading' => 'defer',
            'priority' => 91,
        ]);
    }

    public function onTwigTemplatePaths(): void
    {
        $this->grav['twig']->twig_paths[] = __DIR__ . '/templates';
    }

    public function onPageContentRaw(Event $event): void
    {
        $this->currentPage = $event['page'];
    }

    public function onPageContentProcessed(Event $event): void
    {
        $this->currentPage = $event['page'];
    }

    public function getCurrentPage(): ?PageInterface
    {
        return $this->currentPage;
    }

    public function onShortcodeHandlers(): void
    {
        $this->grav['shortcode']->registerAllShortcodes(__DIR__ . '/shortcodes');
    }

    /**
     * NextGen Editor toolbar button + attribute UI.
     */
    public function registerNextGenEditorPlugin(Event $event): Event
    {
        $plugins = $event['plugins'];
        $plugins['js'][] = 'plugin://opengallery/nextgen-editor/shortcodes/opengallery.js';
        $plugins['css'][] = 'plugin://opengallery/nextgen-editor/shortcodes/opengallery.css';
        $event['plugins'] = $plugins;

        return $event;
    }

    /**
     * Editor Pro / Admin Next shortcode picker with configurable attributes.
     */
    public function onEditorProShortcodeRegister(Event $event): void
    {
        $shortcodes = $event['shortcodes'];
        $config = $this->config->get('plugins.opengallery');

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
                    'default' => $config['gallery']['layout'] ?? 'justified',
                ],
                'source' => [
                    'type' => 'select',
                    'title' => 'Image source',
                    'options' => ['content', 'page', 'both'],
                    'default' => $config['gallery']['source'] ?? 'content',
                    'description' => 'content = Markdown images inside the shortcode; page = all page media; both = merge',
                ],
                'rowHeight' => [
                    'type' => 'number',
                    'title' => 'Row / thumb height',
                    'default' => (int)($config['gallery']['rowHeight'] ?? 200),
                    'min' => 40,
                ],
                'margins' => [
                    'type' => 'number',
                    'title' => 'Gap (px)',
                    'default' => (int)($config['gallery']['margins'] ?? 4),
                    'min' => 0,
                ],
                'columns' => [
                    'type' => 'number',
                    'title' => 'Grid columns',
                    'default' => (int)($config['gallery']['columns'] ?? 0),
                    'min' => 0,
                    'description' => '0 = auto-fill (grid layout only)',
                ],
                'lastRow' => [
                    'type' => 'select',
                    'title' => 'Last row',
                    'options' => ['justify', 'nojustify', 'hide', 'center', 'right'],
                    'default' => $config['gallery']['lastRow'] ?? 'nojustify',
                ],
                'captions' => [
                    'type' => 'select',
                    'title' => 'Hover captions',
                    'options' => ['false', 'true'],
                    'default' => !empty($config['gallery']['captions']) ? 'true' : 'false',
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
                    'default' => $config['gallery']['sort'] ?? 'name',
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
                    'default' => !empty($config['lightbox']['loop']) ? 'true' : 'false',
                ],
                'download' => [
                    'type' => 'select',
                    'title' => 'Download button',
                    'options' => ['false', 'true'],
                    'default' => !empty($config['lightbox']['download']) ? 'true' : 'false',
                ],
                'radius' => [
                    'type' => 'number',
                    'title' => 'Corner radius (px)',
                    'default' => (int)($config['gallery']['radius'] ?? 0),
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
