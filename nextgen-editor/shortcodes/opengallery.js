window.nextgenEditor.addHook('hookInit', () => {
  window.nextgenEditor.addShortcodePlugin('opengallery', {
    title: 'OpenGallery',
  });

  window.nextgenEditor.addButtonGroup('opengallery', {
    icon: '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>',
    label: 'OpenGallery',
  });
});

window.nextgenEditor.addShortcode('gallery', {
  type: 'block',
  plugin: 'opengallery',
  title: 'OpenGallery',
  button: {
    group: 'opengallery',
    label: 'Gallery',
    icon: '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>',
  },
  attributes: {
    layout: {
      type: String,
      title: 'Layout',
      widget: {
        type: 'select',
        values: [
          { value: 'justified', label: 'Justified' },
          { value: 'grid', label: 'Grid' },
        ],
      },
      default: 'justified',
    },
    source: {
      type: String,
      title: 'Image source',
      widget: {
        type: 'select',
        values: [
          { value: 'content', label: 'Content images' },
          { value: 'page', label: 'Page media' },
          { value: 'both', label: 'Both' },
        ],
      },
      default: 'content',
    },
    rowHeight: {
      type: Number,
      title: 'Row height',
      widget: 'input-number',
      default: 200,
    },
    margins: {
      type: Number,
      title: 'Gap',
      widget: 'input-number',
      default: 4,
    },
    columns: {
      type: Number,
      title: 'Grid columns (0=auto)',
      widget: 'input-number',
      default: 0,
    },
    lastRow: {
      type: String,
      title: 'Last row',
      widget: {
        type: 'select',
        values: [
          { value: 'nojustify', label: 'Left' },
          { value: 'justify', label: 'Justify' },
          { value: 'center', label: 'Center' },
          { value: 'right', label: 'Right' },
          { value: 'hide', label: 'Hide' },
        ],
      },
      default: 'nojustify',
    },
    captions: {
      type: String,
      title: 'Hover captions',
      widget: {
        type: 'select',
        values: [
          { value: 'false', label: 'Off' },
          { value: 'true', label: 'On' },
        ],
      },
      default: 'false',
    },
    include: {
      type: String,
      title: 'Include filter',
      widget: 'input-text',
      default: '',
    },
    exclude: {
      type: String,
      title: 'Exclude filter',
      widget: 'input-text',
      default: '',
    },
    limit: {
      type: Number,
      title: 'Limit (0=all)',
      widget: 'input-number',
      default: 0,
    },
    sort: {
      type: String,
      title: 'Sort',
      widget: {
        type: 'select',
        values: [
          { value: 'name', label: 'Name' },
          { value: 'date', label: 'Date' },
          { value: 'random', label: 'Random' },
        ],
      },
      default: 'name',
    },
    lightbox: {
      type: String,
      title: 'Lightbox',
      widget: {
        type: 'select',
        values: [
          { value: 'true', label: 'On' },
          { value: 'false', label: 'Off' },
        ],
      },
      default: 'true',
    },
    download: {
      type: String,
      title: 'Download button',
      widget: {
        type: 'select',
        values: [
          { value: 'false', label: 'Off' },
          { value: 'true', label: 'On' },
        ],
      },
      default: 'false',
    },
    radius: {
      type: Number,
      title: 'Corner radius',
      widget: 'input-number',
      default: 0,
    },
    class: {
      type: String,
      title: 'CSS class',
      widget: 'input-text',
      default: '',
    },
  },
  titlebar({ attributes }) {
    const layout = attributes.layout || 'justified';
    const source = attributes.source || 'content';
    return `${layout} · ${source}`;
  },
  content() {
    return `<div class="og-nextgen-placeholder"><p><strong>OpenGallery</strong></p><p>Add Markdown images here, or set source to <em>page</em> to use page media.</p><div>{{content_editable}}</div></div>`;
  },
});
