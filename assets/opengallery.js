(function () {
  'use strict';

  if (window.OpenGalleryInitialized) {
    return;
  }
  window.OpenGalleryInitialized = true;

  var DOWNLOAD_ICON =
    '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v12"/><path d="m7 11 5 5 5-5"/><path d="M5 21h14"/></svg>';

  function parseOptions(el) {
    try {
      return JSON.parse(el.getAttribute('data-og-lightbox') || '{}');
    } catch (e) {
      return {};
    }
  }

  function parseI18n(el) {
    try {
      return JSON.parse(el.getAttribute('data-og-i18n') || '{}');
    } catch (e) {
      return {};
    }
  }

  function itemAspect(item) {
    var img = item.querySelector('img');
    var w = parseFloat(item.getAttribute('data-pswp-width') || 0);
    var h = parseFloat(item.getAttribute('data-pswp-height') || 0);

    if (img && img.naturalWidth && img.naturalHeight) {
      return img.naturalWidth / img.naturalHeight;
    }
    if (w > 0 && h > 0) {
      return w / h;
    }
    return 1;
  }

  function justify(container) {
    var rowHeight = parseFloat(container.getAttribute('data-og-row-height') || 200);
    var margin = parseFloat(container.getAttribute('data-og-margins') || 4);
    var lastRow = container.getAttribute('data-og-last-row') || 'nojustify';
    var items = Array.prototype.slice.call(container.querySelectorAll('.opengallery__item'));
    var containerWidth = container.clientWidth;

    if (!items.length || containerWidth <= 0) {
      return;
    }

    items.forEach(function (item) {
      item.style.display = '';
      item.style.marginRight = '';
      item.style.marginBottom = '';
      item.style.marginLeft = '';
      item.style.width = '';
      item.style.height = '';
    });

    var rows = [];
    var row = [];

    items.forEach(function (item) {
      var entry = { el: item, aspect: itemAspect(item) };
      var tentative = row.concat([entry]);
      var width = tentative.reduce(function (sum, current, index) {
        return sum + current.aspect * rowHeight + (index ? margin : 0);
      }, 0);

      if (row.length && width > containerWidth) {
        rows.push(row);
        row = [entry];
      } else {
        row = tentative;
      }
    });

    if (row.length) {
      rows.push(row);
    }

    rows.forEach(function (currentRow, rowIndex) {
      var isLast = rowIndex === rows.length - 1;
      var naturalInner = currentRow.reduce(function (sum, entry) {
        return sum + entry.aspect * rowHeight;
      }, 0);
      var naturalWidth = naturalInner + margin * (currentRow.length - 1);

      if (isLast && lastRow === 'hide' && naturalWidth < containerWidth * 0.9 && rows.length > 1) {
        currentRow.forEach(function (entry) {
          entry.el.style.display = 'none';
        });
        return;
      }

      var justifyRow = !isLast || lastRow === 'justify';
      var scale = justifyRow && naturalInner > 0
        ? (containerWidth - margin * (currentRow.length - 1)) / naturalInner
        : 1;
      var height = rowHeight * scale;
      var used = 0;

      currentRow.forEach(function (entry, index) {
        var width = entry.aspect * height;
        entry.el.style.display = 'block';
        entry.el.style.width = width + 'px';
        entry.el.style.height = height + 'px';
        entry.el.style.marginBottom = margin + 'px';
        entry.el.style.marginRight = index < currentRow.length - 1 ? margin + 'px' : '0';
        entry.el.style.marginLeft = '0';
        used += width + (index < currentRow.length - 1 ? margin : 0);
      });

      if (isLast && !justifyRow && (lastRow === 'center' || lastRow === 'right')) {
        var leftover = Math.max(0, containerWidth - used);
        currentRow[0].el.style.marginLeft = (lastRow === 'center' ? leftover / 2 : leftover) + 'px';
      }
    });
  }

  function layoutGallery(container) {
    if (container.getAttribute('data-og-layout') === 'justified') {
      justify(container);
    }
  }

  function ensureDimensions(link) {
    if (link.getAttribute('data-pswp-width') && link.getAttribute('data-pswp-height')) {
      return;
    }

    var image = new Image();
    image.onload = function () {
      link.setAttribute('data-pswp-width', String(image.naturalWidth));
      link.setAttribute('data-pswp-height', String(image.naturalHeight));
    };
    image.onerror = function () {
      link.setAttribute('data-pswp-width', '1600');
      link.setAttribute('data-pswp-height', '1200');
    };
    image.src = link.getAttribute('href');
  }

  function observeFade(container) {
    if (!container.classList.contains('opengallery--fade')) {
      return;
    }

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      container.querySelectorAll('.opengallery__item').forEach(function (item) {
        item.classList.add('is-visible');
      });
      return;
    }

    if (!('IntersectionObserver' in window)) {
      container.querySelectorAll('.opengallery__item').forEach(function (item) {
        item.classList.add('is-visible');
      });
      return;
    }

    var observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
          }
        });
      },
      { rootMargin: '40px 0px', threshold: 0.08 }
    );

    container.querySelectorAll('.opengallery__item').forEach(function (item) {
      observer.observe(item);
    });
  }

  function applyLightboxOptions(lightbox, opts) {
    [
      'bgOpacity',
      'spacing',
      'allowPanToNext',
      'loop',
      'pinchToClose',
      'closeOnVerticalDrag',
      'showHideAnimationType',
      'imageClickAction',
      'tapAction',
      'doubleTapAction',
      'maxZoomLevel'
    ].forEach(function (key) {
      if (typeof opts[key] !== 'undefined') {
        lightbox.options[key] = opts[key];
      }
    });
  }

  function initLightbox() {
    if (typeof PhotoSwipeLightbox === 'undefined' || typeof PhotoSwipe === 'undefined') {
      return;
    }

    if (!document.querySelector('.opengallery a.opengallery__item')) {
      return;
    }

    var lightbox = new PhotoSwipeLightbox({
      gallery: '.opengallery',
      children: 'a.opengallery__item',
      pswpModule: PhotoSwipe,
      bgOpacity: 0.9,
      spacing: 0.1,
      allowPanToNext: true,
      loop: false,
      pinchToClose: true,
      closeOnVerticalDrag: true,
      showHideAnimationType: 'zoom',
      imageClickAction: 'zoom',
      tapAction: 'toggle-controls',
      doubleTapAction: 'zoom',
      maxZoomLevel: 4,
      padding: { top: 20, bottom: 48, left: 20, right: 20 }
    });

    lightbox.on('uiRegister', function () {
      lightbox.pswp.ui.registerElement({
        name: 'og-caption',
        order: 9,
        isButton: false,
        appendTo: 'root',
        html: '',
        onInit: function (el, pswp) {
          function update() {
            var caption = '';
            var slide = pswp.currSlide;
            if (slide && slide.data && slide.data.element) {
              var gallery = slide.data.element.closest('.opengallery');
              var opts = gallery ? parseOptions(gallery) : {};
              if (opts.captions !== false) {
                var captionEl = slide.data.element.querySelector('.opengallery__lb-caption');
                caption = captionEl ? captionEl.innerHTML : '';
              }
            }
            el.className = 'pswp__og-caption';
            el.innerHTML = caption;
            el.style.display = caption ? 'block' : 'none';
          }
          pswp.on('change', update);
          pswp.on('afterInit', update);
        }
      });

      lightbox.pswp.ui.registerElement({
        name: 'og-counter',
        order: 5,
        isButton: false,
        appendTo: 'root',
        html: '',
        onInit: function (el, pswp) {
          function update() {
            var gallery = pswp.currSlide && pswp.currSlide.data && pswp.currSlide.data.element
              ? pswp.currSlide.data.element.closest('.opengallery')
              : null;
            var opts = gallery ? parseOptions(gallery) : {};
            if (opts.counter === false) {
              el.style.display = 'none';
              return;
            }
            el.className = 'pswp__og-counter';
            el.style.display = 'block';
            el.textContent = pswp.currIndex + 1 + ' / ' + pswp.getNumItems();
          }
          pswp.on('change', update);
          pswp.on('afterInit', update);
        }
      });

      lightbox.pswp.ui.registerElement({
        name: 'og-download',
        order: 8,
        isButton: true,
        tagName: 'a',
        html: DOWNLOAD_ICON,
        onInit: function (el, pswp) {
          el.classList.add('pswp__button', 'pswp__button--og-download');
          el.setAttribute('download', '');
          el.setAttribute('target', '_blank');
          el.setAttribute('rel', 'noopener');

          function update() {
            var gallery = pswp.currSlide && pswp.currSlide.data && pswp.currSlide.data.element
              ? pswp.currSlide.data.element.closest('.opengallery')
              : null;
            var opts = gallery ? parseOptions(gallery) : {};
            var i18n = gallery ? parseI18n(gallery) : {};
            var downloadLabel = i18n.download || 'Download';
            el.setAttribute('aria-label', downloadLabel);
            el.setAttribute('title', downloadLabel);
            if (opts.download !== true) {
              el.style.display = 'none';
              return;
            }
            el.style.display = '';
            el.href = pswp.currSlide ? pswp.currSlide.data.src : '#';
          }

          pswp.on('change', update);
          pswp.on('afterInit', update);
        }
      });
    });

    document.addEventListener(
      'click',
      function (event) {
        var link = event.target.closest && event.target.closest('.opengallery a.opengallery__item');
        if (!link) {
          return;
        }
        var gallery = link.closest('.opengallery');
        if (!gallery) {
          return;
        }
        var opts = parseOptions(gallery);
        if (opts.enabled === false) {
          return;
        }
        applyLightboxOptions(lightbox, opts);
      },
      true
    );

    lightbox.addFilter('isClickableElement', function (isClickable, el) {
      var gallery = el && el.closest ? el.closest('.opengallery') : null;
      if (!gallery) {
        return isClickable;
      }
      var opts = parseOptions(gallery);
      return opts.enabled === false ? false : isClickable;
    });

    lightbox.init();

    document.querySelectorAll('.opengallery a.opengallery__item').forEach(ensureDimensions);
  }

  function whenImagesReady(container) {
    var images = Array.prototype.slice.call(container.querySelectorAll('img'));
    return Promise.all(
      images.map(function (img) {
        if (img.complete && img.naturalWidth) {
          return Promise.resolve();
        }
        return new Promise(function (resolve) {
          img.addEventListener('load', resolve, { once: true });
          img.addEventListener('error', resolve, { once: true });
        });
      })
    );
  }

  function boot() {
    var galleries = document.querySelectorAll('.opengallery');
    var tasks = Array.prototype.map.call(galleries, function (gallery) {
      return whenImagesReady(gallery).then(function () {
        layoutGallery(gallery);
        observeFade(gallery);
      });
    });

    Promise.all(tasks).then(initLightbox);

    var resizeTimer;
    window.addEventListener('resize', function () {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(function () {
        document.querySelectorAll('.opengallery').forEach(layoutGallery);
      }, 100);
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})();
