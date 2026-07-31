/**
 * Classic Admin / tinymce-editor bootstrapping.
 * Same TinyMCE patch as Admin Next widget, for Grav Admin 1.x style asset loading.
 */
(function () {
  'use strict';

  // Reuse the Admin Next widget script if somehow already present.
  if (window.__OPENGALLERY_TINYMCE_BOOTED) {
    return;
  }

  // Inline a minimal loader that pulls the shared implementation when possible,
  // otherwise duplicates the patch here for classic admin pages.
  var script = document.currentScript;
  var base = '';
  if (script && script.src) {
    base = script.src.replace(/\/admin\/tinymce\/opengallery-boot\.js.*$/, '');
  } else if (window.__OPENGALLERY_ADMIN__ && window.__OPENGALLERY_ADMIN__.baseUrl) {
    base = window.__OPENGALLERY_ADMIN__.baseUrl;
  }

  if (base) {
    var s = document.createElement('script');
    s.src = base + '/admin-next/widgets/opengallery.js';
    s.defer = true;
    document.head.appendChild(s);
    return;
  }

  // Fallback: wait and patch without dialog sophistication if URL unknown.
  function patch(tinymce) {
    if (!tinymce || tinymce.__opengalleryPatched) return;
    tinymce.__opengalleryPatched = true;
    var i18n = (window.__OPENGALLERY_ADMIN__ && window.__OPENGALLERY_ADMIN__.i18n) || {};
    tinymce.PluginManager.add('opengallery', function (editor) {
      editor.ui.registry.addButton('opengallery', {
        text: i18n.EDITOR_TITLE || 'Gallery',
        tooltip: i18n.BUTTON_TOOLTIP || 'Insert OpenGallery',
        onAction: function () {
          editor.insertContent('<p>[gallery source="page"]</p><p>[/gallery]</p>');
        }
      });
    });
    var orig = tinymce.init.bind(tinymce);
    tinymce.init = function (settings) {
      settings = settings || {};
      var plugins = String(settings.plugins || '');
      if (plugins.indexOf('opengallery') === -1) {
        settings.plugins = (plugins ? plugins + ' ' : '') + 'opengallery';
      }
      var toolbar = String(settings.toolbar || '');
      if (toolbar.indexOf('opengallery') === -1) {
        settings.toolbar = (toolbar ? toolbar + ' | ' : '') + 'opengallery';
      }
      return orig(settings);
    };
  }

  var n = 0;
  var t = setInterval(function () {
    if (window.tinymce) {
      patch(window.tinymce);
      clearInterval(t);
    }
    if (++n > 300) clearInterval(t);
  }, 200);
})();
