/* =====================================================================
   Slide admin — CRUD against ../api/index.php
   ===================================================================== */
(function ($) {
  'use strict';

  var API = '../api/index.php';
  var modal, $form, tabsCache = [];

  // pagination state
  var page = 1;
  var perPage = 10;
  var lastMeta = { page: 1, per_page: 10, total: 0, total_pages: 1, offset: 0 };

  function esc(s) {
    return $('<div>').text(s == null ? '' : String(s)).html();
  }

  // Colored pill per tab (consistent colour from the brand palette).
  var TAB_COLORS = [
    { bg: '#e6f2f6', fg: '#2b6b80' }, // teal
    { bg: '#ece9f4', fg: '#504682' }, // purple
    { bg: '#fbe9e6', fg: '#c4351e' }, // red
    { bg: '#fdf3e0', fg: '#9a7212' }  // amber
  ];
  var TAB_COLOR_MAP = {
    'Learning':      TAB_COLORS[0],
    'Technology':    TAB_COLORS[1],
    'Communication': TAB_COLORS[2]
  };
  function tabColor(name) {
    if (TAB_COLOR_MAP[name]) { return TAB_COLOR_MAP[name]; }
    var sum = 0;
    String(name || '').split('').forEach(function (c) { sum += c.charCodeAt(0); });
    return TAB_COLORS[sum % TAB_COLORS.length];
  }
  function tabBadge(name) {
    var c = tabColor(name);
    return '<span class="tab-badge" style="background:' + c.bg + ';color:' + c.fg + '">' +
      esc(name) + '</span>';
  }

  function alertBox(type, msg) {
    $('#alert-area').html(
      '<div class="alert alert-' + type + ' alert-dismissible fade show" role="alert">' +
      esc(msg) +
      '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>'
    );
  }

  // ---- load + render list ---------------------------------------------
  function loadTabs() {
    return $.getJSON(API + '?resource=tabs').done(function (resp) {
      tabsCache = (resp && resp.data) || [];
      var $sel = $('select[name="tab_id"]').empty();
      tabsCache.forEach(function (t) {
        $sel.append($('<option>', { value: t.id, text: t.name }));
      });
    });
  }

  function loadSlides() {
    $.getJSON(API + '?resource=slides&page=' + page + '&per_page=' + perPage)
      .done(function (resp) {
        var rows = (resp && resp.data) || [];
        var meta = (resp && resp.meta) || lastMeta;
        lastMeta = meta;
        page = meta.page; // server may clamp the page (e.g. after deletes)

        var $tbody = $('#rows').empty();
        if (!rows.length) {
          $tbody.append('<tr><td colspan="7" class="text-center text-muted py-4">No slides yet.</td></tr>');
          renderPager(meta);
          return;
        }
        rows.forEach(function (s, i) {
          var img = s.image
            ? '<img class="thumb" src="../' + esc(s.image) + '" alt="">'
            : '<span class="thumb-empty">▣</span>';
          // Sequential row number across pages (offset + position); the
          // permanent DB id is shown muted beneath it.
          var numCell =
            '<div class="rownum">' + (meta.offset + i + 1) + '</div>' +
            '<div class="rowid">ID ' + esc(s.id) + '</div>';
          var $tr = $(
            '<tr>' +
            '<td>' + numCell + '</td>' +
            '<td>' + img + '</td>' +
            '<td>' + tabBadge(s.tab_name) + '</td>' +
            '<td class="eyebrow-cell text-truncate">' + (s.eyebrow ? esc(s.eyebrow) : '—') + '</td>' +
            '<td class="title-cell text-truncate" title="' + esc(s.title) + '">' + esc(s.title) + '</td>' +
            '<td><span class="order-pill">' + esc(s.sort_order) + '</span></td>' +
            '<td class="text-end text-nowrap">' +
              '<button class="btn btn-sm btn-outline-secondary btn-icon me-1 js-edit" title="Edit">✎</button>' +
              '<button class="btn btn-sm btn-outline-danger btn-icon js-delete" title="Delete">🗑</button>' +
            '</td>' +
            '</tr>'
          );
          $tr.data('slide', s);
          $tbody.append($tr);
        });
        renderPager(meta);
      })
      .fail(function (xhr) {
        alertBox('danger', 'Failed to load slides. ' + readError(xhr));
      });
  }

  // build the "Showing X–Y of Z" text + numbered page buttons
  function renderPager(meta) {
    var from = meta.total ? meta.offset + 1 : 0;
    var to = Math.min(meta.offset + meta.per_page, meta.total);
    $('#page-info').text('Showing ' + from + '–' + to + ' of ' + meta.total);
    $('#count-badge').text(meta.total + (meta.total === 1 ? ' slide' : ' slides'));

    var $pager = $('#pager').empty();
    var addItem = function (label, target, opts) {
      opts = opts || {};
      var $li = $('<li>', { 'class': 'page-item' + (opts.disabled ? ' disabled' : '') + (opts.active ? ' active' : '') });
      var $a = $('<button>', { type: 'button', 'class': 'page-link', html: label });
      if (!opts.disabled && !opts.active && target) {
        $a.on('click', function () { page = target; loadSlides(); });
      }
      $li.append($a);
      $pager.append($li);
    };

    addItem('&laquo;', meta.page - 1, { disabled: meta.page <= 1 });

    // windowed page numbers (max 5 around current)
    var start = Math.max(1, meta.page - 2);
    var end = Math.min(meta.total_pages, start + 4);
    start = Math.max(1, end - 4);
    if (start > 1) { addItem('1', 1, {}); if (start > 2) { addItem('&hellip;', null, { disabled: true }); } }
    for (var p = start; p <= end; p++) { addItem(String(p), p, { active: p === meta.page }); }
    if (end < meta.total_pages) {
      if (end < meta.total_pages - 1) { addItem('&hellip;', null, { disabled: true }); }
      addItem(String(meta.total_pages), meta.total_pages, {});
    }

    addItem('&raquo;', meta.page + 1, { disabled: meta.page >= meta.total_pages });
  }

  function readError(xhr) {
    try { return (JSON.parse(xhr.responseText) || {}).error || ''; }
    catch (e) { return ''; }
  }

  // ---- form handling ---------------------------------------------------
  function clearErrors() {
    $form.find('.is-invalid').removeClass('is-invalid');
    $form.find('.invalid-feedback').text('');
  }

  function showFieldErrors(fields) {
    Object.keys(fields || {}).forEach(function (name) {
      $form.find('[name="' + name + '"]').addClass('is-invalid');
      $form.find('.invalid-feedback[data-for="' + name + '"]').text(fields[name]);
    });
  }

  function openCreate() {
    clearErrors();
    $form[0].reset();
    $form.find('[name="id"]').val('');
    $form.find('[name="link_text"]').val('Learn More');
    $('#modal-title').text('New slide');
    modal.show();
  }

  function openEdit(slide) {
    clearErrors();
    $form[0].reset();
    Object.keys(slide).forEach(function (k) {
      $form.find('[name="' + k + '"]').val(slide[k]);
    });
    $('#modal-title').text('Edit slide #' + slide.id);
    modal.show();
  }

  function submitForm(e) {
    e.preventDefault();
    clearErrors();

    var id = $form.find('[name="id"]').val();
    var payload = {
      tab_id:      $form.find('[name="tab_id"]').val(),
      eyebrow:     $form.find('[name="eyebrow"]').val(),
      title:       $form.find('[name="title"]').val(),
      description: $form.find('[name="description"]').val(),
      link_text:   $form.find('[name="link_text"]').val(),
      link_url:    $form.find('[name="link_url"]').val(),
      image:       $form.find('[name="image"]').val(),
      sort_order:  $form.find('[name="sort_order"]').val()
    };

    var url = API + '?resource=slides' + (id ? '&id=' + encodeURIComponent(id) : '');

    $.ajax({
      url: url,
      method: id ? 'PUT' : 'POST',
      contentType: 'application/json',
      data: JSON.stringify(payload)
    })
      .done(function () {
        modal.hide();
        alertBox('success', id ? 'Slide updated.' : 'Slide created.');
        loadSlides();
      })
      .fail(function (xhr) {
        if (xhr.status === 422) {
          var body = {};
          try { body = JSON.parse(xhr.responseText); } catch (e2) {}
          showFieldErrors(body.fields);
        } else {
          alertBox('danger', 'Save failed. ' + readError(xhr));
        }
      });
  }

  function deleteSlide(slide) {
    if (!window.confirm('Delete slide #' + slide.id + '? This cannot be undone.')) { return; }
    $.ajax({ url: API + '?resource=slides&id=' + encodeURIComponent(slide.id), method: 'DELETE' })
      .done(function () {
        alertBox('success', 'Slide deleted.');
        loadSlides();
      })
      .fail(function (xhr) {
        alertBox('danger', 'Delete failed. ' + readError(xhr));
      });
  }

  // ---- init ------------------------------------------------------------
  $(function () {
    modal = new bootstrap.Modal(document.getElementById('slide-modal'));
    $form = $('#slide-form');

    $('#btn-new').on('click', openCreate);
    $form.on('submit', submitForm);
    $('#rows').on('click', '.js-edit', function () {
      openEdit($(this).closest('tr').data('slide'));
    });
    $('#rows').on('click', '.js-delete', function () {
      deleteSlide($(this).closest('tr').data('slide'));
    });
    $('#per-page').on('change', function () {
      perPage = parseInt(this.value, 10) || 10;
      page = 1; // jump back to the first page when page size changes
      loadSlides();
    });

    loadTabs().always(loadSlides);
  });
})(jQuery);
