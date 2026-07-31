(function () {
  'use strict';

  var I18N_FALLBACK = {
    en: {
      EDITOR_TITLE: 'OpenGallery',
      EDITOR_GROUP: 'OpenGallery',
      SOURCE: 'Image source',
      SOURCE_PAGE: 'Page media',
      SOURCE_CONTENT: 'Content images',
      SOURCE_BOTH: 'Both',
      LAYOUT: 'Layout',
      LAYOUT_JUSTIFIED: 'Justified',
      LAYOUT_GRID: 'Grid',
      ROW_HEIGHT: 'Row height',
      MARGINS: 'Gap',
      COLUMNS: 'Grid columns (0=auto)',
      LAST_ROW: 'Last row',
      LAST_ROW_LEFT: 'Left',
      LAST_ROW_JUSTIFY: 'Justify',
      LAST_ROW_CENTER: 'Center',
      LAST_ROW_RIGHT: 'Right',
      LAST_ROW_HIDE: 'Hide',
      SORT: 'Sort',
      SORT_NAME: 'Name',
      SORT_DATE: 'Date',
      SORT_RANDOM: 'Random',
      INCLUDE: 'Include filter',
      EXCLUDE: 'Exclude filter',
      LIMIT: 'Limit (0=all)',
      RADIUS: 'Corner radius',
      CAPTIONS: 'Hover captions',
      LIGHTBOX: 'Lightbox',
      DOWNLOAD: 'Download button',
      CLASS: 'CSS class',
      ON: 'On',
      OFF: 'Off',
      PLACEHOLDER_HINT: 'Add Markdown images here, or set source to page to use page media.'
    },
    de: {
      EDITOR_TITLE: 'OpenGallery',
      EDITOR_GROUP: 'OpenGallery',
      SOURCE: 'Bildquelle',
      SOURCE_PAGE: 'Seitenmedien',
      SOURCE_CONTENT: 'Inhaltsbilder',
      SOURCE_BOTH: 'Beides',
      LAYOUT: 'Layout',
      LAYOUT_JUSTIFIED: 'Justified',
      LAYOUT_GRID: 'Grid',
      ROW_HEIGHT: 'Zeilenhöhe',
      MARGINS: 'Abstand',
      COLUMNS: 'Grid-Spalten (0=auto)',
      LAST_ROW: 'Letzte Zeile',
      LAST_ROW_LEFT: 'Links',
      LAST_ROW_JUSTIFY: 'Justify',
      LAST_ROW_CENTER: 'Zentriert',
      LAST_ROW_RIGHT: 'Rechts',
      LAST_ROW_HIDE: 'Ausblenden',
      SORT: 'Sortierung',
      SORT_NAME: 'Name',
      SORT_DATE: 'Datum',
      SORT_RANDOM: 'Zufällig',
      INCLUDE: 'Include-Filter',
      EXCLUDE: 'Exclude-Filter',
      LIMIT: 'Limit (0=alle)',
      RADIUS: 'Eckenradius',
      CAPTIONS: 'Hover-Beschriftungen',
      LIGHTBOX: 'Lightbox',
      DOWNLOAD: 'Download-Button',
      CLASS: 'CSS-Klasse',
      ON: 'An',
      OFF: 'Aus',
      PLACEHOLDER_HINT: 'Hier Markdown-Bilder einfügen oder Quelle auf page setzen, um Seitenmedien zu nutzen.'
    },
    fr: {
      EDITOR_TITLE: 'OpenGallery',
      EDITOR_GROUP: 'OpenGallery',
      SOURCE: "Source des images",
      SOURCE_PAGE: 'Médias de la page',
      SOURCE_CONTENT: 'Images du contenu',
      SOURCE_BOTH: 'Les deux',
      LAYOUT: 'Disposition',
      LAYOUT_JUSTIFIED: 'Justified',
      LAYOUT_GRID: 'Grille',
      ROW_HEIGHT: 'Hauteur de ligne',
      MARGINS: 'Écart',
      COLUMNS: 'Colonnes (0=auto)',
      LAST_ROW: 'Dernière ligne',
      LAST_ROW_LEFT: 'Gauche',
      LAST_ROW_JUSTIFY: 'Justify',
      LAST_ROW_CENTER: 'Centre',
      LAST_ROW_RIGHT: 'Droite',
      LAST_ROW_HIDE: 'Masquer',
      SORT: 'Tri',
      SORT_NAME: 'Nom',
      SORT_DATE: 'Date',
      SORT_RANDOM: 'Aléatoire',
      INCLUDE: "Filtre d'inclusion",
      EXCLUDE: "Filtre d'exclusion",
      LIMIT: 'Limite (0=toutes)',
      RADIUS: 'Rayon des coins',
      CAPTIONS: 'Légendes au survol',
      LIGHTBOX: 'Lightbox',
      DOWNLOAD: 'Bouton de téléchargement',
      CLASS: 'Classe CSS',
      ON: 'Oui',
      OFF: 'Non',
      PLACEHOLDER_HINT: 'Ajoutez des images Markdown ici, ou définissez source sur page pour utiliser les médias de la page.'
    },
    es: {
      EDITOR_TITLE: 'OpenGallery',
      EDITOR_GROUP: 'OpenGallery',
      SOURCE: 'Fuente de imágenes',
      SOURCE_PAGE: 'Medios de la página',
      SOURCE_CONTENT: 'Imágenes del contenido',
      SOURCE_BOTH: 'Ambos',
      LAYOUT: 'Diseño',
      LAYOUT_JUSTIFIED: 'Justified',
      LAYOUT_GRID: 'Cuadrícula',
      ROW_HEIGHT: 'Altura de fila',
      MARGINS: 'Separación',
      COLUMNS: 'Columnas (0=auto)',
      LAST_ROW: 'Última fila',
      LAST_ROW_LEFT: 'Izquierda',
      LAST_ROW_JUSTIFY: 'Justify',
      LAST_ROW_CENTER: 'Centro',
      LAST_ROW_RIGHT: 'Derecha',
      LAST_ROW_HIDE: 'Ocultar',
      SORT: 'Orden',
      SORT_NAME: 'Nombre',
      SORT_DATE: 'Fecha',
      SORT_RANDOM: 'Aleatorio',
      INCLUDE: 'Filtro de inclusión',
      EXCLUDE: 'Filtro de exclusión',
      LIMIT: 'Límite (0=todas)',
      RADIUS: 'Radio de esquina',
      CAPTIONS: 'Leyendas al pasar el ratón',
      LIGHTBOX: 'Lightbox',
      DOWNLOAD: 'Botón de descarga',
      CLASS: 'Clase CSS',
      ON: 'Sí',
      OFF: 'No',
      PLACEHOLDER_HINT: 'Añade imágenes Markdown aquí o usa source=page para los medios de la página.'
    },
    it: {
      EDITOR_TITLE: 'OpenGallery',
      EDITOR_GROUP: 'OpenGallery',
      SOURCE: 'Origine immagini',
      SOURCE_PAGE: 'Media della pagina',
      SOURCE_CONTENT: 'Immagini del contenuto',
      SOURCE_BOTH: 'Entrambi',
      LAYOUT: 'Layout',
      LAYOUT_JUSTIFIED: 'Justified',
      LAYOUT_GRID: 'Griglia',
      ROW_HEIGHT: 'Altezza riga',
      MARGINS: 'Spazio',
      COLUMNS: 'Colonne (0=auto)',
      LAST_ROW: 'Ultima riga',
      LAST_ROW_LEFT: 'Sinistra',
      LAST_ROW_JUSTIFY: 'Justify',
      LAST_ROW_CENTER: 'Centro',
      LAST_ROW_RIGHT: 'Destra',
      LAST_ROW_HIDE: 'Nascondi',
      SORT: 'Ordinamento',
      SORT_NAME: 'Nome',
      SORT_DATE: 'Data',
      SORT_RANDOM: 'Casuale',
      INCLUDE: 'Filtro include',
      EXCLUDE: 'Filtro exclude',
      LIMIT: 'Limite (0=tutte)',
      RADIUS: 'Raggio angoli',
      CAPTIONS: 'Didascalie al passaggio',
      LIGHTBOX: 'Lightbox',
      DOWNLOAD: 'Pulsante download',
      CLASS: 'Classe CSS',
      ON: 'Sì',
      OFF: 'No',
      PLACEHOLDER_HINT: 'Aggiungi qui immagini Markdown oppure imposta source=page per i media della pagina.'
    }
  };

  function getI18n() {
    var fromPhp = window.__OPENGALLERY_ADMIN__ && window.__OPENGALLERY_ADMIN__.i18n;
    if (fromPhp && typeof fromPhp === 'object') {
      return fromPhp;
    }
    var lang = (
      (window.__OPENGALLERY_ADMIN__ && window.__OPENGALLERY_ADMIN__.lang) ||
      document.documentElement.lang ||
      navigator.language ||
      'en'
    )
      .toLowerCase()
      .slice(0, 2);
    return I18N_FALLBACK[lang] || I18N_FALLBACK.en;
  }

  var t = getI18n();
  var icon =
    '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>';

  window.nextgenEditor.addHook('hookInit', function () {
    var i18n = getI18n();
    window.nextgenEditor.addShortcodePlugin('opengallery', {
      title: i18n.EDITOR_TITLE || 'OpenGallery',
    });

    window.nextgenEditor.addButtonGroup('opengallery', {
      icon: icon,
      label: i18n.EDITOR_GROUP || 'OpenGallery',
    });
  });

  window.nextgenEditor.addShortcode('gallery', {
    type: 'block',
    plugin: 'opengallery',
    title: t.EDITOR_TITLE || 'OpenGallery',
    button: {
      group: 'opengallery',
      label: t.EDITOR_TITLE || 'Gallery',
      icon: icon,
    },
    attributes: {
      layout: {
        type: String,
        title: t.LAYOUT,
        widget: {
          type: 'select',
          values: [
            { value: 'justified', label: t.LAYOUT_JUSTIFIED },
            { value: 'grid', label: t.LAYOUT_GRID },
          ],
        },
        default: 'justified',
      },
      source: {
        type: String,
        title: t.SOURCE,
        widget: {
          type: 'select',
          values: [
            { value: 'content', label: t.SOURCE_CONTENT },
            { value: 'page', label: t.SOURCE_PAGE },
            { value: 'both', label: t.SOURCE_BOTH },
          ],
        },
        default: 'content',
      },
      rowHeight: {
        type: Number,
        title: t.ROW_HEIGHT,
        widget: 'input-number',
        default: 200,
      },
      margins: {
        type: Number,
        title: t.MARGINS,
        widget: 'input-number',
        default: 4,
      },
      columns: {
        type: Number,
        title: t.COLUMNS,
        widget: 'input-number',
        default: 0,
      },
      lastRow: {
        type: String,
        title: t.LAST_ROW,
        widget: {
          type: 'select',
          values: [
            { value: 'nojustify', label: t.LAST_ROW_LEFT },
            { value: 'justify', label: t.LAST_ROW_JUSTIFY },
            { value: 'center', label: t.LAST_ROW_CENTER },
            { value: 'right', label: t.LAST_ROW_RIGHT },
            { value: 'hide', label: t.LAST_ROW_HIDE },
          ],
        },
        default: 'nojustify',
      },
      captions: {
        type: String,
        title: t.CAPTIONS,
        widget: {
          type: 'select',
          values: [
            { value: 'false', label: t.OFF },
            { value: 'true', label: t.ON },
          ],
        },
        default: 'false',
      },
      include: {
        type: String,
        title: t.INCLUDE,
        widget: 'input-text',
        default: '',
      },
      exclude: {
        type: String,
        title: t.EXCLUDE,
        widget: 'input-text',
        default: '',
      },
      limit: {
        type: Number,
        title: t.LIMIT,
        widget: 'input-number',
        default: 0,
      },
      sort: {
        type: String,
        title: t.SORT,
        widget: {
          type: 'select',
          values: [
            { value: 'name', label: t.SORT_NAME },
            { value: 'date', label: t.SORT_DATE },
            { value: 'random', label: t.SORT_RANDOM },
          ],
        },
        default: 'name',
      },
      lightbox: {
        type: String,
        title: t.LIGHTBOX,
        widget: {
          type: 'select',
          values: [
            { value: 'true', label: t.ON },
            { value: 'false', label: t.OFF },
          ],
        },
        default: 'true',
      },
      download: {
        type: String,
        title: t.DOWNLOAD,
        widget: {
          type: 'select',
          values: [
            { value: 'false', label: t.OFF },
            { value: 'true', label: t.ON },
          ],
        },
        default: 'false',
      },
      radius: {
        type: Number,
        title: t.RADIUS,
        widget: 'input-number',
        default: 0,
      },
      class: {
        type: String,
        title: t.CLASS,
        widget: 'input-text',
        default: '',
      },
    },
    titlebar: function (ctx) {
      var attributes = (ctx && ctx.attributes) || {};
      var layout = attributes.layout || 'justified';
      var source = attributes.source || 'content';
      return layout + ' · ' + source;
    },
    content: function () {
      var i18n = getI18n();
      return (
        '<div class="og-nextgen-placeholder"><p><strong>' +
        (i18n.EDITOR_TITLE || 'OpenGallery') +
        '</strong></p><p>' +
        (i18n.PLACEHOLDER_HINT || '') +
        '</p><div>{{content_editable}}</div></div>'
      );
    },
  });
})();
