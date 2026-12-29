(function () {
  'use strict';

  // 1) Для современных браузеров: нативная ленивка для картинок
  document.querySelectorAll('img[loading="lazy"]').forEach(function (img) {
    img.decoding = img.decoding || 'async';
  });

  // Хелперы
  function loadElement(el) {
    // IMG / PICTURE
    if (el.tagName === 'IMG' || el.tagName === 'PICTURE') {
      if (el.dataset.srcset) {
        if (el.tagName === 'IMG') {
          el.srcset = el.dataset.srcset;
        } else {
          var img = el.querySelector('img');
          if (img) img.srcset = el.dataset.srcset;
        }
      }
      if (el.dataset.src) {
        if (el.tagName === 'IMG') {
          el.src = el.dataset.src;
        } else {
          var picImg = el.querySelector('img');
          if (picImg) picImg.src = el.dataset.src;
        }
      }
    }

    // Фон
    if (el.classList.contains('lazy-bg') && el.dataset.bg) {
      el.style.backgroundImage = 'url("' + el.dataset.bg + '")';
    }

    // IFRAME
    if (el.tagName === 'IFRAME' && el.dataset.src) {
      el.src = el.dataset.src;
    }

    // очистка data-*
    cleanup(el);
  }

  function cleanup(el) {
    el.removeAttribute('data-src');
    el.removeAttribute('data-srcset');
    el.removeAttribute('data-bg');
    el.classList.remove('lazy', 'lazy-bg', 'lazy-iframe');
  }

  function isLoaded(el) {
    return !el.classList.contains('lazy') &&
           !el.classList.contains('lazy-bg') &&
           !el.classList.contains('lazy-iframe') &&
           !el.hasAttribute('data-src') &&
           !el.hasAttribute('data-srcset') &&
           !el.hasAttribute('data-bg');
  }

  var lazies = Array.prototype.slice.call(
    document.querySelectorAll('.lazy, .lazy-bg, iframe.lazy-iframe')
  );

  if (!lazies.length) return;

  // 2) IntersectionObserver путь
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          var el = entry.target;
          io.unobserve(el);
          loadElement(el);
        }
      });
    }, {
      rootMargin: '200px 0px',
      threshold: 0.01
    });

    lazies.forEach(function (el) {
      if (isLoaded(el)) return;
      io.observe(el);
    });
    return;
  }

  // 3) Fallback: без IO
  var ticking = false;

  function onScroll() {
    if (ticking) return;
    ticking = true;
    requestAnimationFrame(check);
  }

  function inViewport(el) {
    var rect = el.getBoundingClientRect();
    var vh = window.innerHeight || document.documentElement.clientHeight;
    var vw = window.innerWidth || document.documentElement.clientWidth;
    return rect.top <= vh + 200 && rect.left <= vw && rect.bottom >= -200 && rect.right >= 0;
  }

  function check() {
    lazies = lazies.filter(function (el) {
      if (isLoaded(el)) return false;
      if (inViewport(el)) {
        loadElement(el);
        return false;
      }
      return true;
    });

    if (!lazies.length) {
      window.removeEventListener('scroll', onScroll, passive);
      window.removeEventListener('resize', onScroll, passive);
      window.removeEventListener('orientationchange', onScroll, passive);
    }
    ticking = false;
  }

  var passive = { passive: true };
  window.addEventListener('scroll', onScroll, passive);
  window.addEventListener('resize', onScroll, passive);
  window.addEventListener('orientationchange', onScroll, passive);
  check();
})();
