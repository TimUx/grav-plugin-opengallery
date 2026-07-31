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

  var I18N_FALLBACK = {
    en: {
      EDITOR_TITLE: 'OpenGallery',
      BUTTON_TOOLTIP: 'Insert OpenGallery',
      INSERT: 'Insert gallery',
      CANCEL: 'Cancel',
      SOURCE: 'Image source',
      SOURCE_PAGE: 'Page media (recommended)',
      SOURCE_CONTENT: 'Images in shortcode / selection',
      SOURCE_BOTH: 'Both',
      LAYOUT: 'Layout',
      LAYOUT_JUSTIFIED: 'Justified',
      LAYOUT_GRID: 'Grid',
      ROW_HEIGHT: 'Row / thumb height (px)',
      MARGINS: 'Gap (px)',
      COLUMNS: 'Grid columns (0 = auto)',
      LAST_ROW: 'Last row',
      LAST_ROW_LEFT: 'Left (nojustify)',
      LAST_ROW_JUSTIFY: 'Justify',
      LAST_ROW_CENTER: 'Center',
      LAST_ROW_RIGHT: 'Right',
      LAST_ROW_HIDE: 'Hide',
      SORT: 'Sort',
      SORT_NAME: 'Name',
      SORT_DATE: 'Date',
      SORT_RANDOM: 'Random',
      INCLUDE: 'Include filter (e.g. *.jpg, hero-*)',
      EXCLUDE: 'Exclude filter (e.g. banner*)',
      LIMIT: 'Limit (0 = all)',
      RADIUS: 'Corner radius (px)',
      CAPTIONS: 'Hover captions',
      LIGHTBOX: 'Lightbox',
      DOWNLOAD: 'Download button',
      LOOP: 'Loop slides',
      CLASS: 'CSS class',
      ON: 'On',
      OFF: 'Off'
    },
    de: {
      EDITOR_TITLE: 'OpenGallery',
      BUTTON_TOOLTIP: 'OpenGallery einfügen',
      INSERT: 'Galerie einfügen',
      CANCEL: 'Abbrechen',
      SOURCE: 'Bildquelle',
      SOURCE_PAGE: 'Seitenmedien (empfohlen)',
      SOURCE_CONTENT: 'Bilder im Shortcode / Auswahl',
      SOURCE_BOTH: 'Beides',
      LAYOUT: 'Layout',
      LAYOUT_JUSTIFIED: 'Justified',
      LAYOUT_GRID: 'Grid',
      ROW_HEIGHT: 'Zeilen- / Thumbnail-Höhe (px)',
      MARGINS: 'Abstand (px)',
      COLUMNS: 'Grid-Spalten (0 = auto)',
      LAST_ROW: 'Letzte Zeile',
      LAST_ROW_LEFT: 'Links (nojustify)',
      LAST_ROW_JUSTIFY: 'Justify',
      LAST_ROW_CENTER: 'Zentriert',
      LAST_ROW_RIGHT: 'Rechts',
      LAST_ROW_HIDE: 'Ausblenden',
      SORT: 'Sortierung',
      SORT_NAME: 'Name',
      SORT_DATE: 'Datum',
      SORT_RANDOM: 'Zufällig',
      INCLUDE: 'Include-Filter (z. B. *.jpg, hero-*)',
      EXCLUDE: 'Exclude-Filter (z. B. banner*)',
      LIMIT: 'Limit (0 = alle)',
      RADIUS: 'Eckenradius (px)',
      CAPTIONS: 'Hover-Beschriftungen',
      LIGHTBOX: 'Lightbox',
      DOWNLOAD: 'Download-Button',
      LOOP: 'Slides wiederholen',
      CLASS: 'CSS-Klasse',
      ON: 'An',
      OFF: 'Aus'
    },
    fr: {
      EDITOR_TITLE: 'OpenGallery',
      BUTTON_TOOLTIP: 'Insérer OpenGallery',
      INSERT: 'Insérer la galerie',
      CANCEL: 'Annuler',
      SOURCE: "Source des images",
      SOURCE_PAGE: 'Médias de la page (recommandé)',
      SOURCE_CONTENT: 'Images dans le shortcode / sélection',
      SOURCE_BOTH: 'Les deux',
      LAYOUT: 'Disposition',
      LAYOUT_JUSTIFIED: 'Justified',
      LAYOUT_GRID: 'Grille',
      ROW_HEIGHT: 'Hauteur de ligne (px)',
      MARGINS: 'Écart (px)',
      COLUMNS: 'Colonnes (0 = auto)',
      LAST_ROW: 'Dernière ligne',
      LAST_ROW_LEFT: 'Gauche (nojustify)',
      LAST_ROW_JUSTIFY: 'Justify',
      LAST_ROW_CENTER: 'Centre',
      LAST_ROW_RIGHT: 'Droite',
      LAST_ROW_HIDE: 'Masquer',
      SORT: 'Tri',
      SORT_NAME: 'Nom',
      SORT_DATE: 'Date',
      SORT_RANDOM: 'Aléatoire',
      INCLUDE: "Filtre d'inclusion (ex. *.jpg, hero-*)",
      EXCLUDE: "Filtre d'exclusion (ex. banner*)",
      LIMIT: 'Limite (0 = toutes)',
      RADIUS: 'Rayon des coins (px)',
      CAPTIONS: 'Légendes au survol',
      LIGHTBOX: 'Lightbox',
      DOWNLOAD: 'Bouton de téléchargement',
      LOOP: 'Boucler les diapositives',
      CLASS: 'Classe CSS',
      ON: 'Oui',
      OFF: 'Non'
    },
    es: {
      EDITOR_TITLE: 'OpenGallery',
      BUTTON_TOOLTIP: 'Insertar OpenGallery',
      INSERT: 'Insertar galería',
      CANCEL: 'Cancelar',
      SOURCE: 'Fuente de imágenes',
      SOURCE_PAGE: 'Medios de la página (recomendado)',
      SOURCE_CONTENT: 'Imágenes en el shortcode / selección',
      SOURCE_BOTH: 'Ambos',
      LAYOUT: 'Diseño',
      LAYOUT_JUSTIFIED: 'Justified',
      LAYOUT_GRID: 'Cuadrícula',
      ROW_HEIGHT: 'Altura de fila (px)',
      MARGINS: 'Separación (px)',
      COLUMNS: 'Columnas (0 = auto)',
      LAST_ROW: 'Última fila',
      LAST_ROW_LEFT: 'Izquierda (nojustify)',
      LAST_ROW_JUSTIFY: 'Justify',
      LAST_ROW_CENTER: 'Centro',
      LAST_ROW_RIGHT: 'Derecha',
      LAST_ROW_HIDE: 'Ocultar',
      SORT: 'Orden',
      SORT_NAME: 'Nombre',
      SORT_DATE: 'Fecha',
      SORT_RANDOM: 'Aleatorio',
      INCLUDE: 'Filtro de inclusión (p. ej. *.jpg, hero-*)',
      EXCLUDE: 'Filtro de exclusión (p. ej. banner*)',
      LIMIT: 'Límite (0 = todas)',
      RADIUS: 'Radio de esquina (px)',
      CAPTIONS: 'Leyendas al pasar el ratón',
      LIGHTBOX: 'Lightbox',
      DOWNLOAD: 'Botón de descarga',
      LOOP: 'Repetir diapositivas',
      CLASS: 'Clase CSS',
      ON: 'Sí',
      OFF: 'No'
    },
    it: {
      EDITOR_TITLE: 'OpenGallery',
      BUTTON_TOOLTIP: 'Inserisci OpenGallery',
      INSERT: 'Inserisci galleria',
      CANCEL: 'Annulla',
      SOURCE: 'Origine immagini',
      SOURCE_PAGE: 'Media della pagina (consigliato)',
      SOURCE_CONTENT: 'Immagini nello shortcode / selezione',
      SOURCE_BOTH: 'Entrambi',
      LAYOUT: 'Layout',
      LAYOUT_JUSTIFIED: 'Justified',
      LAYOUT_GRID: 'Griglia',
      ROW_HEIGHT: 'Altezza riga (px)',
      MARGINS: 'Spazio (px)',
      COLUMNS: 'Colonne (0 = auto)',
      LAST_ROW: 'Ultima riga',
      LAST_ROW_LEFT: 'Sinistra (nojustify)',
      LAST_ROW_JUSTIFY: 'Justify',
      LAST_ROW_CENTER: 'Centro',
      LAST_ROW_RIGHT: 'Destra',
      LAST_ROW_HIDE: 'Nascondi',
      SORT: 'Ordinamento',
      SORT_NAME: 'Nome',
      SORT_DATE: 'Data',
      SORT_RANDOM: 'Casuale',
      INCLUDE: 'Filtro include (es. *.jpg, hero-*)',
      EXCLUDE: 'Filtro exclude (es. banner*)',
      LIMIT: 'Limite (0 = tutte)',
      RADIUS: 'Raggio angoli (px)',
      CAPTIONS: 'Didascalie al passaggio',
      LIGHTBOX: 'Lightbox',
      DOWNLOAD: 'Pulsante download',
      LOOP: 'Loop slide',
      CLASS: 'Classe CSS',
      ON: 'Sì',
      OFF: 'No'
    }
  };

  function detectLang() {
    var fromPhp = window.__OPENGALLERY_ADMIN__ && window.__OPENGALLERY_ADMIN__.lang;
    if (fromPhp) {
      return String(fromPhp).toLowerCase().slice(0, 2);
    }
    var htmlLang = (document.documentElement.lang || navigator.language || 'en').toLowerCase();
    return htmlLang.slice(0, 2);
  }

  function getI18n() {
    var fromPhp = window.__OPENGALLERY_ADMIN__ && window.__OPENGALLERY_ADMIN__.i18n;
    if (fromPhp && typeof fromPhp === 'object') {
      return fromPhp;
    }
    return I18N_FALLBACK[detectLang()] || I18N_FALLBACK.en;
  }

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
        var t = getI18n();

        editor.windowManager.open({
          title: t.EDITOR_TITLE || 'OpenGallery',
          size: 'medium',
          body: {
            type: 'panel',
            items: [
              {
                type: 'selectbox',
                name: 'source',
                label: t.SOURCE,
                items: [
                  { text: t.SOURCE_PAGE, value: 'page' },
                  { text: t.SOURCE_CONTENT, value: 'content' },
                  { text: t.SOURCE_BOTH, value: 'both' }
                ]
              },
              {
                type: 'selectbox',
                name: 'layout',
                label: t.LAYOUT,
                items: [
                  { text: t.LAYOUT_JUSTIFIED, value: 'justified' },
                  { text: t.LAYOUT_GRID, value: 'grid' }
                ]
              },
              {
                type: 'input',
                name: 'rowHeight',
                label: t.ROW_HEIGHT,
                inputMode: 'numeric'
              },
              {
                type: 'input',
                name: 'margins',
                label: t.MARGINS,
                inputMode: 'numeric'
              },
              {
                type: 'input',
                name: 'columns',
                label: t.COLUMNS,
                inputMode: 'numeric'
              },
              {
                type: 'selectbox',
                name: 'lastRow',
                label: t.LAST_ROW,
                items: [
                  { text: t.LAST_ROW_LEFT, value: 'nojustify' },
                  { text: t.LAST_ROW_JUSTIFY, value: 'justify' },
                  { text: t.LAST_ROW_CENTER, value: 'center' },
                  { text: t.LAST_ROW_RIGHT, value: 'right' },
                  { text: t.LAST_ROW_HIDE, value: 'hide' }
                ]
              },
              {
                type: 'selectbox',
                name: 'sort',
                label: t.SORT,
                items: [
                  { text: t.SORT_NAME, value: 'name' },
                  { text: t.SORT_DATE, value: 'date' },
                  { text: t.SORT_RANDOM, value: 'random' }
                ]
              },
              {
                type: 'input',
                name: 'include',
                label: t.INCLUDE
              },
              {
                type: 'input',
                name: 'exclude',
                label: t.EXCLUDE
              },
              {
                type: 'input',
                name: 'limit',
                label: t.LIMIT,
                inputMode: 'numeric'
              },
              {
                type: 'input',
                name: 'radius',
                label: t.RADIUS,
                inputMode: 'numeric'
              },
              {
                type: 'selectbox',
                name: 'captions',
                label: t.CAPTIONS,
                items: [
                  { text: t.OFF, value: 'false' },
                  { text: t.ON, value: 'true' }
                ]
              },
              {
                type: 'selectbox',
                name: 'lightbox',
                label: t.LIGHTBOX,
                items: [
                  { text: t.ON, value: 'true' },
                  { text: t.OFF, value: 'false' }
                ]
              },
              {
                type: 'selectbox',
                name: 'download',
                label: t.DOWNLOAD,
                items: [
                  { text: t.OFF, value: 'false' },
                  { text: t.ON, value: 'true' }
                ]
              },
              {
                type: 'selectbox',
                name: 'loop',
                label: t.LOOP,
                items: [
                  { text: t.OFF, value: 'false' },
                  { text: t.ON, value: 'true' }
                ]
              },
              {
                type: 'input',
                name: 'className',
                label: t.CLASS
              }
            ]
          },
          initialData: {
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
            { type: 'cancel', text: t.CANCEL },
            { type: 'submit', text: t.INSERT, buttonType: 'primary' }
          ],
          onSubmit: function (api) {
            var data = api.getData();
            var shortcode = buildShortcode(data, '');
            var openClose = shortcode.split('\n');
            var open = openClose[0] || '[gallery]';
            var close = '[/gallery]';
            var html;

            if ((data.source === 'content' || data.source === 'both') && selected) {
              html =
                '<p>' +
                editor.dom.encode(open) +
                '</p>' +
                selected +
                '<p>' +
                editor.dom.encode(close) +
                '</p>';
            } else {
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

      var t = getI18n();
      editor.ui.registry.addButton('opengallery', {
        icon: 'opengallery',
        tooltip: t.BUTTON_TOOLTIP || 'Insert OpenGallery',
        onAction: openDialog
      });

      editor.ui.registry.addMenuItem('opengallery', {
        icon: 'opengallery',
        text: t.EDITOR_TITLE || 'OpenGallery',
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
        if (index === toolbar.length - 1) {
          return String(row) + ' | opengallery';
        }
        return row;
      });
    } else {
      toolbar = String(toolbar || '');
      if (toolbar.indexOf('opengallery') !== -1) {
        // already present
      } else {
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
      if (tries > 300) {
        clearInterval(timer);
      }
    }, 200);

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
