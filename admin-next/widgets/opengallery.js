/**
 * OpenGallery TinyMCE enhancer for Admin Next / modern-editor.
 *
 * Registered as an auto-loading floating widget (showFab: false).
 * Patches window.tinymce.init to inject the OpenGallery toolbar button
 * into Modern Editor (and any other TinyMCE instance on the page).
 */
(function () {
  'use strict';

  if (window.__OPENGALLERY_TINYMCE_BOOTED) {
    return;
  }
  window.__OPENGALLERY_TINYMCE_BOOTED = true;

  var DEFAULTS = (window.__OPENGALLERY_ADMIN__ && window.__OPENGALLERY_ADMIN__.defaults) || {
    layout: 'justified',
    source: 'page',
    rowHeight: 200,
    margins: 4,
    columns: 0,
    lastRow: 'nojustify',
    captions: false,
    sort: 'name',
    limit: 0,
    radius: 0,
    lightbox: true,
    download: false,
    loop: false
  };

  function boolLabel(value) {
    return value ? 'true' : 'false';
  }

  function buildShortcode(data, innerHtml) {
    var attrs = [];
    var pairs = [
      ['layout', data.layout, DEFAULTS.layout],
      ['source', data.source, DEFAULTS.source],
      ['rowHeight', String(data.rowHeight || DEFAULTS.rowHeight), String(DEFAULTS.rowHeight)],
      ['margins', String(data.margins || DEFAULTS.margins), String(DEFAULTS.margins)],
      ['columns', String(data.columns || 0), '0'],
      ['lastRow', data.lastRow, DEFAULTS.lastRow],
      ['captions', data.captions, boolLabel(DEFAULTS.captions)],
      ['sort', data.sort, DEFAULTS.sort],
      ['limit', String(data.limit || 0), '0'],
      ['radius', String(data.radius || 0), '0'],
      ['lightbox', data.lightbox, boolLabel(DEFAULTS.lightbox)],
      ['download', data.download, boolLabel(DEFAULTS.download)],
      ['loop', data.loop, boolLabel(DEFAULTS.loop)],
      ['include', data.include || '', ''],
      ['exclude', data.exclude || '', ''],
      ['class', data.className || '', '']
    ];

    pairs.forEach(function (pair) {
      var key = pair[0];
      var value = pair[1];
      var def = pair[2];
      if (value === undefined || value === null || value === '') {
        return;
      }
      if (String(value) === String(def) && key !== 'source' && key !== 'layout') {
        return;
      }
      attrs.push(key + '="' + String(value).replace(/"/g, '&quot;') + '"');
    });

    var open = attrs.length ? '[gallery ' + attrs.join(' ') + ']' : '[gallery]';
    var body = (innerHtml || '').trim();
    if (!body && data.source === 'content') {
      body = '<!-- Add images here, or switch source to "page" -->';
    }
    return open + (body ? '\n' + body + '\n' : '\n') + '[/gallery]';
  }

  function registerPlugin(tinymce) {
    if (tinymce.PluginManager.get('opengallery')) {
      return;
    }

    tinymce.PluginManager.add('opengallery', function (editor) {
      function openDialog() {
        var selected = editor.selection.getContent({ format: 'html' }) || '';

        editor.windowManager.open({
          title: 'OpenGallery',
          size: 'medium',
          body: {
            type: 'panel',
            items: [
              {
                type: 'selectbox',
                name: 'source',
                label: 'Image source',
                items: [
                  { text: 'Page media (recommended)', value: 'page' },
                  { text: 'Images in shortcode / selection', value: 'content' },
                  { text: 'Both', value: 'both' }
                ]
              },
              {
                type: 'selectbox',
                name: 'layout',
                label: 'Layout',
                items: [
                  { text: 'Justified', value: 'justified' },
                  { text: 'Grid', value: 'grid' }
                ]
              },
              {
                type: 'input',
                name: 'rowHeight',
                label: 'Row / thumb height (px)',
                inputMode: 'numeric'
              },
              {
                type: 'input',
                name: 'margins',
                label: 'Gap (px)',
                inputMode: 'numeric'
              },
              {
                type: 'input',
                name: 'columns',
                label: 'Grid columns (0 = auto)',
                inputMode: 'numeric'
              },
              {
                type: 'selectbox',
                name: 'lastRow',
                label: 'Last row',
                items: [
                  { text: 'Left (nojustify)', value: 'nojustify' },
                  { text: 'Justify', value: 'justify' },
                  { text: 'Center', value: 'center' },
                  { text: 'Right', value: 'right' },
                  { text: 'Hide', value: 'hide' }
                ]
              },
              {
                type: 'selectbox',
                name: 'sort',
                label: 'Sort',
                items: [
                  { text: 'Name', value: 'name' },
                  { text: 'Date', value: 'date' },
                  { text: 'Random', value: 'random' }
                ]
              },
              {
                type: 'input',
                name: 'include',
                label: 'Include filter (e.g. *.jpg, hero-*)'
              },
              {
                type: 'input',
                name: 'exclude',
                label: 'Exclude filter (e.g. banner*)'
              },
              {
                type: 'input',
                name: 'limit',
                label: 'Limit (0 = all)',
                inputMode: 'numeric'
              },
              {
                type: 'input',
                name: 'radius',
                label: 'Corner radius (px)',
                inputMode: 'numeric'
              },
              {
                type: 'selectbox',
                name: 'captions',
                label: 'Hover captions',
                items: [
                  { text: 'Off', value: 'false' },
                  { text: 'On', value: 'true' }
                ]
              },
              {
                type: 'selectbox',
                name: 'lightbox',
                label: 'Lightbox',
                items: [
                  { text: 'On', value: 'true' },
                  { text: 'Off', value: 'false' }
                ]
              },
              {
                type: 'selectbox',
                name: 'download',
                label: 'Download button',
                items: [
                  { text: 'Off', value: 'false' },
                  { text: 'On', value: 'true' }
                ]
              },
              {
                type: 'selectbox',
                name: 'loop',
                label: 'Loop slides',
                items: [
                  { text: 'Off', value: 'false' },
                  { text: 'On', value: 'true' }
                ]
              },
              {
                type: 'input',
                name: 'className',
                label: 'CSS class'
              }
            ]
          },
          initialData: {
            // Prefer page media in TinyMCE — no need to paste images into the shortcode.
            source: 'page',
            layout: DEFAULTS.layout || 'justified',
            rowHeight: String(DEFAULTS.rowHeight || 200),
            margins: String(DEFAULTS.margins || 4),
            columns: String(DEFAULTS.columns || 0),
            lastRow: DEFAULTS.lastRow || 'nojustify',
            sort: DEFAULTS.sort || 'name',
            include: '',
            exclude: '',
            limit: '0',
            radius: String(DEFAULTS.radius || 0),
            captions: boolLabel(DEFAULTS.captions),
            lightbox: boolLabel(DEFAULTS.lightbox !== false),
            download: boolLabel(DEFAULTS.download),
            loop: boolLabel(DEFAULTS.loop),
            className: ''
          },
          buttons: [
            { type: 'cancel', text: 'Cancel' },
            { type: 'submit', text: 'Insert gallery', buttonType: 'primary' }
          ],
          onSubmit: function (api) {
            var data = api.getData();
            var shortcode = buildShortcode(data, '');
            var openClose = shortcode.split('\n');
            var open = openClose[0] || '[gallery]';
            var close = '[/gallery]';
            var html;

            if ((data.source === 'content' || data.source === 'both') && selected) {
              // Wrap the current selection (typically <img> tags) with the shortcode.
              html =
                '<p>' +
                editor.dom.encode(open) +
                '</p>' +
                selected +
                '<p>' +
                editor.dom.encode(close) +
                '</p>';
            } else {
              // Empty gallery (page media) — one line per paragraph for Markdown round-trips.
              html = shortcode
                .split('\n')
                .filter(Boolean)
                .map(function (line) {
                  return '<p>' + editor.dom.encode(line) + '</p>';
                })
                .join('');
            }

            editor.insertContent(html);
            api.close();
          }
        });
      }

      editor.ui.registry.addIcon(
        'opengallery',
        '<svg width="24" height="24" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1" fill="none" stroke="currentColor" stroke-width="1.5"/><rect x="14" y="3" width="7" height="7" rx="1" fill="none" stroke="currentColor" stroke-width="1.5"/><rect x="3" y="14" width="7" height="7" rx="1" fill="none" stroke="currentColor" stroke-width="1.5"/><rect x="14" y="14" width="7" height="7" rx="1" fill="none" stroke="currentColor" stroke-width="1.5"/></svg>'
      );

      editor.ui.registry.addButton('opengallery', {
        icon: 'opengallery',
        tooltip: 'Insert OpenGallery',
        onAction: openDialog
      });

      editor.ui.registry.addMenuItem('opengallery', {
        icon: 'opengallery',
        text: 'OpenGallery',
        onAction: openDialog
      });
    });
  }

  function ensurePluginInSettings(settings) {
    settings = settings || {};

    var plugins = settings.plugins;
    if (Array.isArray(plugins)) {
      if (plugins.indexOf('opengallery') === -1) {
        plugins = plugins.concat(['opengallery']);
      }
      settings.plugins = plugins;
    } else {
      plugins = String(plugins || '');
      if (plugins.indexOf('opengallery') === -1) {
        settings.plugins = (plugins ? plugins + ' ' : '') + 'opengallery';
      }
    }

    var toolbar = settings.toolbar;
    if (Array.isArray(toolbar)) {
      settings.toolbar = toolbar.map(function (row, index) {
        if (String(row).indexOf('opengallery') !== -1) {
          return row;
        }
        // Append to last toolbar row
        if (index === toolbar.length - 1) {
          return String(row) + ' | opengallery';
        }
        return row;
      });
    } else {
      toolbar = String(toolbar || '');
      if (toolbar.indexOf('opengallery') === -1) {
        settings.toolbar = (toolbar ? toolbar + ' | ' : '') + 'opengallery';
      }
    }

    return settings;
  }

  function patchTinyMCE(tinymce) {
    if (!tinymce || tinymce.__opengalleryPatched) {
      return;
    }
    tinymce.__opengalleryPatched = true;
    registerPlugin(tinymce);

    var originalInit = tinymce.init.bind(tinymce);
    tinymce.init = function (settings) {
      if (Array.isArray(settings)) {
        return originalInit(settings.map(ensurePluginInSettings));
      }
      return originalInit(ensurePluginInSettings(settings));
    };
  }

  function watchForTinyMCE() {
    if (window.tinymce) {
      patchTinyMCE(window.tinymce);
    }

    var tries = 0;
    var timer = setInterval(function () {
      tries += 1;
      if (window.tinymce) {
        patchTinyMCE(window.tinymce);
      }
      // Keep watching a while — modern-editor loads TinyMCE lazily per field.
      if (tries > 300) {
        clearInterval(timer);
      }
    }, 200);

    // Also patch whenever a new editor is added after late load.
    var desc = Object.getOwnPropertyDescriptor(window, 'tinymce');
    if (!desc || desc.configurable) {
      var current = window.tinymce;
      try {
        Object.defineProperty(window, 'tinymce', {
          configurable: true,
          enumerable: true,
          get: function () {
            return current;
          },
          set: function (value) {
            current = value;
            if (value) {
              patchTinyMCE(value);
            }
          }
        });
        if (current) {
          patchTinyMCE(current);
        }
      } catch (e) {
        // ignore — polling above is enough
      }
    }
  }

  watchForTinyMCE();

  // Admin Next widget contract (showFab: false enhancer).
  var TAG = window.__GRAV_WIDGET_TAG;
  if (TAG && !customElements.get(TAG)) {
    customElements.define(
      TAG,
      class extends HTMLElement {
        connectedCallback() {
          this.style.display = 'none';
          watchForTinyMCE();
        }
      }
    );
  }
})();
