/* =====================================================================
   DelphianLogic in Action — public page controller (jQuery)

   - Fetches tabs + slides from the PHP/MySQL API.
   - Web view : Column 1 tabs switch the Column 2 slider; Column 3 image
                stays synced to the active slide. Each tab keeps its own
                slider position ("each tab is a separate slider").
   - Mobile   : Column 1 becomes an accordion; the open item reveals a
                slider whose background is the Column 3 image.
   ===================================================================== */
(function ($) {
  'use strict';

  var API = 'api/index.php?resource=content';

  // ---- shared state ----------------------------------------------------
  var tabs = [];        // [{ id, name, icon, slides:[...] }]
  var activeTab = 0;    // index into tabs
  var pos = [];         // per-tab current slide index (separate sliders)

  // ---- helpers ---------------------------------------------------------
  function currentTab() { return tabs[activeTab] || null; }

  function currentSlide() {
    var t = currentTab();
    if (!t || !t.slides.length) { return null; }
    return t.slides[pos[activeTab]];
  }

  function clampPos() {
    tabs.forEach(function (t, i) {
      var n = t.slides.length || 1;
      pos[i] = Math.min(Math.max(pos[i] || 0, 0), n - 1);
    });
  }

  function goTo(index) {
    var t = currentTab();
    if (!t || !t.slides.length) { return; }
    var n = t.slides.length;
    pos[activeTab] = (index % n + n) % n; // wrap both directions
    render();
  }

  function step(delta) { goTo((pos[activeTab] || 0) + delta); }

  // ---- autoplay (web view only) ---------------------------------------
  var AUTOPLAY_MS = 6000;
  var autoplayTimer = null;
  var autoplayPaused = false;

  function clearAutoplay() {
    if (autoplayTimer) { window.clearTimeout(autoplayTimer); autoplayTimer = null; }
  }

  function restartAutoplay() {
    clearAutoplay();
    var $bar = $('#dl-progress-bar');
    $bar.removeClass('is-running').css({ transition: 'none', width: '0%' });

    var t = currentTab();
    var onWeb = window.innerWidth >= 992;
    if (autoplayPaused || !onWeb || !t || t.slides.length < 2) { return; }

    // animate the progress bar across the dwell time, then advance
    window.requestAnimationFrame(function () {
      window.requestAnimationFrame(function () {
        $bar.css('transition', 'width ' + AUTOPLAY_MS + 'ms linear')
            .addClass('is-running')
            .css('width', '100%');
      });
    });
    autoplayTimer = window.setTimeout(function () { step(1); }, AUTOPLAY_MS);
  }

  function pauseAutoplay() {
    autoplayPaused = true;
    clearAutoplay();
    var $bar = $('#dl-progress-bar');
    var total = $bar.parent().width() || 1;
    $bar.css({ transition: 'none', width: ($bar.width() / total * 100) + '%' });
  }

  function resumeAutoplay() {
    autoplayPaused = false;
    restartAutoplay();
  }

  // ---- web view rendering ---------------------------------------------
  function buildTabs() {
    var $tabs = $('#dl-tabs').empty();
    var tpl = document.getElementById('tpl-tab');

    tabs.forEach(function (t, i) {
      var node = tpl.content.firstElementChild.cloneNode(true);
      var $btn = $(node);
      $btn.toggleClass('is-active', i === activeTab);
      $btn.attr('aria-selected', i === activeTab ? 'true' : 'false');
      $btn.find('.dl-tab-icon').attr('src', t.icon).attr('alt', t.name);
      $btn.find('.dl-tab-name').text(t.name);
      $btn.on('click', function () {
        activeTab = i;
        render();
      });
      $tabs.append($btn);
    });
  }

  function buildDots(container) {
    var $dots = $(container).empty();
    var t = currentTab();
    if (!t) { return; }
    t.slides.forEach(function (_, i) {
      var $dot = $('<button>', {
        type: 'button',
        'class': 'dl-dot' + (i === pos[activeTab] ? ' is-active' : ''),
        'aria-label': 'Go to slide ' + (i + 1)
      }).on('click', function () { goTo(i); });
      $dots.append($dot);
    });
  }

  function animateBody($body, fill) {
    $body.addClass('is-animating');
    window.setTimeout(function () {
      fill();
      $body.removeClass('is-animating');
    }, 180);
  }

  // crossfade the Column 3 image between two stacked layers
  function setFigure(src, alt) {
    var $cur = $('#dl-figure .dl-figure-img.is-current');
    var $next = $('#dl-figure .dl-figure-img').not($cur).first();
    if (!$next.length) { $next = $cur; }
    if (($cur.attr('src') || '') === (src || '')) { return; }
    $next.attr('src', src || '').attr('alt', alt || '');
    // restart ken-burns by toggling the class on the incoming layer
    $next.removeClass('is-current');
    // force reflow so the animation re-runs
    void $next[0].offsetWidth;
    $next.addClass('is-current');
    $cur.removeClass('is-current');
  }

  function pad(n) { return (n < 10 ? '0' : '') + n; }

  function renderWeb() {
    buildTabs();

    var t = currentTab();
    var slide = currentSlide();
    var $body = $('#dl-slider .dl-slide-body');

    animateBody($body, function () {
      $('#dl-eyebrow').text(slide ? slide.eyebrow : '').toggle(!!(slide && slide.eyebrow));
      $('#dl-slide-title').text(slide ? slide.title : '');
      $('#dl-learn-more')
        .attr('href', slide ? slide.link_url : '#')
        .find('span').text(slide ? slide.link_text : 'Learn More');
      setFigure(slide ? slide.image : '', slide ? slide.title : '');
    });

    // counter "01 / 03" (total dimmed)
    if (t && t.slides.length) {
      $('#dl-counter').html(
        pad(pos[activeTab] + 1) +
        ' <span class="dl-counter-total">/ ' + pad(t.slides.length) + '</span>'
      );
    } else {
      $('#dl-counter').empty();
    }

    buildDots('#dl-dots');
    restartAutoplay();
  }

  // ---- mobile (accordion) rendering -----------------------------------
  function buildAccordion() {
    var $acc = $('#dl-accordion').empty();

    tabs.forEach(function (t, i) {
      var open = i === activeTab;
      var slide = (t.slides[pos[i]] || null);

      var $item = $('<div>', { 'class': 'dl-acc-item' + (open ? ' is-open' : '') });

      // head
      var $head = $('<button>', { type: 'button', 'class': 'dl-acc-head', 'aria-expanded': open })
        .append($('<img>', { 'class': 'dl-acc-icon', src: t.icon, alt: '' }))
        .append($('<span>', { 'class': 'dl-acc-name', text: t.name }))
        .append($('<span>', { 'class': 'dl-acc-toggle' }).append(
          $('<img>', {
            src: open ? 'assets/images/minus-01.svg' : 'assets/images/plus-01.svg',
            alt: open ? 'Collapse' : 'Expand'
          })
        ))
        .on('click', function () {
          activeTab = i; // one item open at a time, matching the design
          render();
        });
      $item.append($head);

      // panel
      var $panel = $('<div>', { 'class': 'dl-acc-panel' });
      if (slide && slide.image) {
        $panel.css('background-image', 'url("' + slide.image + '")');
      }
      var $body = $('<div>', { 'class': 'dl-acc-body' });
      var $sb = $('<div>', { 'class': 'dl-slide-body' })
        .append($('<span>', { 'class': 'dl-eyebrow', text: slide ? slide.eyebrow : '' }))
        .append($('<h3>', { 'class': 'dl-slide-title', text: slide ? slide.title : '' }))
        .append(
          $('<a>', { 'class': 'dl-learn-more', href: slide ? slide.link_url : '#' })
            .append($('<span>', { text: slide ? slide.link_text : 'Learn More' }))
            .append($('<img>', { src: 'assets/images/arrow-right.svg', alt: '' }))
        );
      $body.append($sb);

      // controls
      var $controls = $('<div>', { 'class': 'dl-controls' });
      $controls.append($('<button>', { type: 'button', 'class': 'dl-arrow dl-prev', 'aria-label': 'Previous slide', text: '‹' })
        .on('click', function (e) { e.stopPropagation(); step(-1); }));
      var $dots = $('<div>', { 'class': 'dl-dots' });
      t.slides.forEach(function (_, k) {
        $dots.append($('<button>', {
          type: 'button',
          'class': 'dl-dot' + (k === pos[i] ? ' is-active' : ''),
          'aria-label': 'Go to slide ' + (k + 1)
        }).on('click', function (e) { e.stopPropagation(); goTo(k); }));
      });
      $controls.append($dots);
      $controls.append($('<button>', { type: 'button', 'class': 'dl-arrow dl-next', 'aria-label': 'Next slide', text: '›' })
        .on('click', function (e) { e.stopPropagation(); step(1); }));
      $body.append($controls);

      $panel.append($body);
      $item.append($panel);
      $acc.append($item);
    });
  }

  function render() {
    clampPos();
    renderWeb();
    buildAccordion();
  }

  // ---- wiring ----------------------------------------------------------
  function bindWebControls() {
    $('#dl-slider').on('click', '.dl-next', function () { step(1); });
    $('#dl-slider').on('click', '.dl-prev', function () { step(-1); });

    // pause autoplay while the user is interacting with column 2 / 3
    $('#dl-slider, #dl-figure')
      .on('mouseenter', pauseAutoplay)
      .on('mouseleave', resumeAutoplay);

    // keyboard arrows
    $(document).on('keydown', function (e) {
      if (e.key === 'ArrowRight') { step(1); }
      if (e.key === 'ArrowLeft') { step(-1); }
    });

    // pause when the tab is not visible, re-arm the cadence on resize
    $(document).on('visibilitychange', function () {
      document.hidden ? clearAutoplay() : restartAutoplay();
    });
    var rt;
    $(window).on('resize', function () {
      window.clearTimeout(rt);
      rt = window.setTimeout(restartAutoplay, 200);
    });
  }

  function showError(msg) {
    $('#dl-status')
      .addClass('dl-error')
      .html('<span>' + msg + '</span>');
  }

  function init() {
    bindWebControls();

    $.getJSON(API)
      .done(function (resp) {
        tabs = (resp && resp.data) || [];
        if (!tabs.length) {
          showError('No content found. Did you import sql/schema.sql?');
          return;
        }
        pos = tabs.map(function () { return 0; });
        $('#dl-status').hide();
        $('#dl-web').addClass('is-ready');
        $('#dl-mobile').addClass('is-ready');
        render();
      })
      .fail(function (xhr) {
        var detail = '';
        try { detail = (JSON.parse(xhr.responseText) || {}).error || ''; } catch (e) {}
        showError('Could not load content from the API. ' + (detail || 'Is MySQL running and configured?'));
      });
  }

  $(init);
})(jQuery);
