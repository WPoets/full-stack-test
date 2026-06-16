<?php
/**
 * Admin CRUD UI for slides. Demonstrates the full Create / Read / Update /
 * Delete cycle against the PHP/MySQL REST API (../api/index.php).
 */
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin · DelphianLogic Slides</title>
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
    crossorigin="anonymous">
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&family=Titillium+Web:wght@600;700&display=swap" rel="stylesheet">
  <style>
    :root{
      --navy:#11324d; --navy-2:#0d2236; --red:#c4351e; --teal:#64b4c8;
      --purple:#504682; --ink:#2e3439; --muted:#8a93a0; --line:#e9edf1;
    }
    body{
      font-family:'Open Sans',sans-serif; color:var(--ink);
      background:linear-gradient(180deg,#eef1f5 0%, #f6f7f9 240px, #f6f7f9 100%);
      min-height:100vh;
    }
    h1,h5,.h-font{font-family:'Titillium Web',sans-serif;}
    .navbar-brand{font-family:'Titillium Web',sans-serif; font-weight:700; letter-spacing:.3px;}

    /* navbar */
    .app-nav{background:linear-gradient(90deg,var(--navy-2),var(--navy)); box-shadow:0 2px 12px rgba(13,34,54,.25);}
    .brand-dot{display:inline-block;width:10px;height:10px;border-radius:50%;background:var(--red);margin-right:10px;vertical-align:middle;}

    /* page card */
    .panel{background:#fff; border:1px solid var(--line); border-radius:14px; box-shadow:0 12px 30px rgba(17,50,77,.06); overflow:hidden;}
    .panel-head{display:flex; flex-wrap:wrap; gap:12px; justify-content:space-between; align-items:center; padding:18px 22px; border-bottom:1px solid var(--line);}
    .count-badge{background:#eef4f7; color:var(--navy); font-weight:600; border-radius:999px; padding:2px 12px; font-size:.85rem;}

    /* buttons */
    .btn-brand{background:var(--red); border-color:var(--red); color:#fff; font-weight:600; border-radius:9px; padding:.5rem 1rem;}
    .btn-brand:hover{background:#a82c18; border-color:#a82c18; color:#fff;}
    .btn-icon{width:34px;height:34px;display:inline-flex;align-items:center;justify-content:center;border-radius:8px;padding:0;line-height:1;}

    /* table */
    .table{margin:0;}
    .table thead th{background:transparent; color:var(--muted); font-family:'Open Sans',sans-serif;
      font-weight:600; font-size:.72rem; letter-spacing:.6px; text-transform:uppercase; border-bottom:1px solid var(--line); padding:14px 16px;}
    .table tbody td{padding:14px 16px; vertical-align:middle; border-bottom:1px solid var(--line);}
    .table tbody tr:last-child td{border-bottom:0;}
    .table tbody tr{transition:background .12s ease;}
    .table tbody tr:hover{background:#f8fafc;}

    .rownum{font-weight:700; font-size:1rem; color:var(--ink); line-height:1.1;}
    .rowid{font-size:.7rem; color:var(--muted);}

    .thumb{width:60px;height:60px;object-fit:cover;border-radius:10px;border:1px solid var(--line);background:#eef1f5;}
    .thumb-empty{width:60px;height:60px;border-radius:10px;border:1px dashed #cfd6de;display:flex;align-items:center;justify-content:center;color:#b7bfc8;font-size:1.2rem;}

    .tab-badge{display:inline-block;font-size:.78rem;font-weight:600;padding:4px 10px;border-radius:999px;}
    .eyebrow-cell{max-width:220px;color:var(--muted);font-size:.82rem;}
    .title-cell{max-width:340px;font-weight:600;}
    .order-pill{display:inline-flex;align-items:center;justify-content:center;min-width:28px;height:24px;border-radius:6px;background:#eef1f5;color:var(--navy);font-weight:600;font-size:.8rem;}

    /* footer / pager */
    .panel-foot{display:flex; flex-wrap:wrap; gap:12px; justify-content:space-between; align-items:center; padding:14px 22px; border-top:1px solid var(--line); background:#fbfcfd;}
    .pagination .page-link{color:var(--navy); border-radius:8px !important; margin:0 2px; border-color:var(--line);}
    .pagination .active .page-link{background:var(--red); border-color:var(--red); color:#fff;}
    .pagination .disabled .page-link{color:#c2c9d1;}

    /* modal */
    .modal-content{border:0;border-radius:14px;overflow:hidden;}
    .modal-header{background:var(--navy);color:#fff;border:0;}
    .modal-header .btn-close{filter:invert(1) grayscale(1) brightness(2);}
    .form-label{font-weight:600;font-size:.85rem;color:var(--navy);}

    .skeleton{height:60px;border-radius:10px;background:linear-gradient(90deg,#eef1f5 25%,#f6f8fa 37%,#eef1f5 63%);background-size:400% 100%;animation:sk 1.2s ease infinite;}
    @keyframes sk{0%{background-position:100% 0}100%{background-position:0 0}}
  </style>
</head>
<body>
  <nav class="navbar navbar-dark app-nav py-3">
    <div class="container">
      <span class="navbar-brand mb-0"><span class="brand-dot"></span>DelphianLogic <span class="fw-light">· Slide Admin</span></span>
      <a class="btn btn-outline-light btn-sm" href="../index.php" target="_blank" rel="noopener">View public page ↗</a>
    </div>
  </nav>

  <main class="container py-4">
    <div id="alert-area"></div>

    <div class="panel">
      <div class="panel-head">
        <div class="d-flex align-items-center gap-2">
          <h1 class="h4 m-0">Slides</h1>
          <span class="count-badge" id="count-badge">0</span>
        </div>
        <button class="btn btn-brand" id="btn-new">
          <span class="me-1">＋</span> New slide
        </button>
      </div>

      <div class="table-responsive">
        <table class="table align-middle">
          <thead>
            <tr>
              <th style="width:80px">#</th>
              <th style="width:84px">Image</th>
              <th>Tab</th>
              <th>Eyebrow</th>
              <th>Title</th>
              <th style="width:70px">Order</th>
              <th style="width:120px" class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody id="rows">
            <tr><td colspan="7" class="p-3"><div class="skeleton"></div></td></tr>
          </tbody>
        </table>
      </div>

      <div class="panel-foot">
        <div class="d-flex align-items-center gap-2">
          <label class="text-muted small mb-0" for="per-page">Rows per page</label>
          <select id="per-page" class="form-select form-select-sm" style="width:auto">
            <option value="5">5</option>
            <option value="10" selected>10</option>
            <option value="25">25</option>
            <option value="50">50</option>
          </select>
          <span id="page-info" class="text-muted small ms-2"></span>
        </div>
        <nav aria-label="Slides pagination">
          <ul class="pagination pagination-sm mb-0" id="pager"></ul>
        </nav>
      </div>
    </div>
  </main>

  <!-- Create / Edit modal -->
  <div class="modal fade" id="slide-modal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <form id="slide-form" novalidate>
          <div class="modal-header">
            <h5 class="modal-title h-font" id="modal-title">New slide</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <input type="hidden" name="id">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Tab <span class="text-danger">*</span></label>
                <select class="form-select" name="tab_id" required></select>
                <div class="invalid-feedback" data-for="tab_id"></div>
              </div>
              <div class="col-md-6">
                <label class="form-label">Sort order</label>
                <input type="number" class="form-control" name="sort_order" value="0">
              </div>
              <div class="col-12">
                <label class="form-label">Eyebrow (small label)</label>
                <input type="text" class="form-control" name="eyebrow" maxlength="180" placeholder="DIGITAL LEARNING INFRASTRUCTURE">
                <div class="invalid-feedback" data-for="eyebrow"></div>
              </div>
              <div class="col-12">
                <label class="form-label">Title <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="title" maxlength="255" required>
                <div class="invalid-feedback" data-for="title"></div>
              </div>
              <div class="col-12">
                <label class="form-label">Description <span class="text-danger">*</span></label>
                <textarea class="form-control" name="description" rows="3" required></textarea>
                <div class="invalid-feedback" data-for="description"></div>
              </div>
              <div class="col-md-6">
                <label class="form-label">Link text</label>
                <input type="text" class="form-control" name="link_text" maxlength="120" value="Learn More">
              </div>
              <div class="col-md-6">
                <label class="form-label">Link URL</label>
                <input type="text" class="form-control" name="link_url" placeholder="#">
              </div>
              <div class="col-12">
                <label class="form-label">Image path (Column 3, 1:1)</label>
                <input type="text" class="form-control" name="image" placeholder="assets/images/DL-Learning-1.jpg">
                <div class="form-text">Relative path to an image under <code>assets/images/</code>.</div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-brand">Save slide</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script
    src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="
    crossorigin="anonymous"></script>
  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>
  <script src="../assets/js/admin.js"></script>
</body>
</html>
