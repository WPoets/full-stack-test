<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin – Tab Slides in Action</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&family=Titillium+Web:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
    <style>
        :root {
            --brand-primary:   #c4351e;
            --brand-secondary: #11324d;
            --brand-fourth:    #64b4c8;
            --gray-white:      #f6f6f6;
        }
        body { font-family: 'Open Sans', sans-serif; background: var(--gray-white); }

        /* Sidebar */
        .admin-sidebar {
            background: var(--brand-secondary);
            min-height: 100vh;
            width: 240px;
            position: fixed;
            top: 0; left: 0;
            padding: 30px 0;
            z-index: 100;
        }
        .sidebar-brand {
            font-family: 'Titillium Web', sans-serif;
            font-size: 18px;
            font-weight: 700;
            color: #fff;
            padding: 0 24px 30px;
            border-bottom: 1px solid rgba(255,255,255,0.12);
            margin-bottom: 20px;
        }
        .sidebar-nav a {
            display: block;
            padding: 12px 24px;
            color: rgba(255,255,255,0.75);
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.2s;
        }
        .sidebar-nav a:hover, .sidebar-nav a.active {
            background: rgba(255,255,255,0.1);
            color: #fff;
            border-left: 3px solid var(--brand-fourth);
        }

        /* Main content */
        .admin-main {
            margin-left: 240px;
            padding: 32px;
        }
        .page-header {
            font-family: 'Titillium Web', sans-serif;
            font-size: 28px;
            font-weight: 700;
            color: var(--brand-secondary);
            margin-bottom: 24px;
        }
        .card-admin {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 1px 6px rgba(0,0,0,0.08);
            padding: 24px;
            margin-bottom: 24px;
        }
        .card-admin h5 {
            font-family: 'Titillium Web', sans-serif;
            font-weight: 700;
            color: var(--brand-secondary);
            margin-bottom: 18px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--gray-white);
        }

        /* Table */
        .table th { font-size: 12px; text-transform: uppercase; letter-spacing: 0.7px; color: #696969; }
        .badge-cat {
            background: var(--brand-fourth);
            color: #fff;
            font-size: 11px;
            padding: 3px 8px;
            border-radius: 10px;
        }
        .btn-primary-brand {
            background: var(--brand-secondary);
            border: none;
            color: #fff;
            font-weight: 600;
            font-size: 13px;
        }
        .btn-primary-brand:hover { background: #0d2438; color:#fff; }
        .btn-danger-brand { background: var(--brand-primary); border: none; color:#fff; font-size:12px; }
        .btn-danger-brand:hover { background: #a02c18; color:#fff; }

        /* Notifications */
        #toast-container {
            position: fixed; top: 20px; right: 20px; z-index: 9999;
        }

        /* View toggle */
        .view-section { display: none; }
        .view-section.active { display: block; }

        .img-thumb { width: 48px; height: 48px; object-fit: cover; border-radius: 4px; }
        .icon-thumb { width: 36px; height: 36px; object-fit: contain; }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="admin-sidebar">
    <div class="sidebar-brand">DL Admin Panel</div>
    <nav class="sidebar-nav">
        <a href="#" class="active" onclick="showView('categories', this)">📂 Categories</a>
        <a href="#" onclick="showView('slides', this)">🖼️ Slides</a>
        <a href="../index.php" target="_blank">🌐 View Site</a>
    </nav>
</div>

<!-- Main -->
<div class="admin-main">

    <!-- ========================
         CATEGORIES VIEW
         ======================== -->
    <div id="view-categories" class="view-section active">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="page-header mb-0">Categories</h1>
            <button class="btn btn-primary-brand" onclick="openCatModal()">+ Add Category</button>
        </div>

        <div class="card-admin">
            <h5>All Categories</h5>
            <table class="table table-hover align-middle" id="catTable">
                <thead>
                    <tr>
                        <th>Icon</th>
                        <th>Name</th>
                        <th>Sort Order</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="catTableBody">
                    <tr><td colspan="5" class="text-center text-muted py-4">Loading...</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ========================
         SLIDES VIEW
         ======================== -->
    <div id="view-slides" class="view-section">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="page-header mb-0">Slides</h1>
            <button class="btn btn-primary-brand" onclick="openSlideModal()">+ Add Slide</button>
        </div>

        <div class="card-admin mb-3">
            <div class="row g-2 align-items-end">
                <div class="col-auto">
                    <label class="form-label fw-semibold small">Filter by Category</label>
                    <select class="form-select form-select-sm" id="filterCat" onchange="loadSlides()">
                        <option value="">All Categories</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="card-admin">
            <h5>All Slides</h5>
            <table class="table table-hover align-middle" id="slideTable">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Category</th>
                        <th>Tag</th>
                        <th>Title</th>
                        <th>Order</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="slideTableBody">
                    <tr><td colspan="6" class="text-center text-muted py-4">Loading...</td></tr>
                </tbody>
            </table>
        </div>
    </div>

</div><!-- /.admin-main -->

<!-- ========================
     CATEGORY MODAL
     ======================== -->
<div class="modal fade" id="catModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="catModalTitle">Add Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="catId">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Name *</label>
                    <input type="text" class="form-control" id="catName" placeholder="e.g. Learning">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Icon Path</label>
                    <input type="text" class="form-control" id="catIcon" placeholder="assets/DL-learning.svg">
                    <div class="form-text">Relative path from project root</div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Sort Order</label>
                    <input type="number" class="form-control" id="catOrder" value="0" min="0">
                </div>
                <div class="mb-3" id="catActiveWrap" style="display:none;">
                    <label class="form-label fw-semibold">Status</label>
                    <select class="form-select" id="catActive">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-primary-brand" onclick="saveCategory()">Save</button>
            </div>
        </div>
    </div>
</div>

<!-- ========================
     SLIDE MODAL
     ======================== -->
<div class="modal fade" id="slideModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="slideModalTitle">Add Slide</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="slideId">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Category *</label>
                        <select class="form-select" id="slideCat"></select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Sort Order</label>
                        <input type="number" class="form-control" id="slideOrder" value="0" min="0">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Tag Label</label>
                        <input type="text" class="form-control" id="slideTag" placeholder="e.g. DIGITAL LEARNING INFRASTRUCTURE">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Title *</label>
                        <textarea class="form-control" id="slideTitle" rows="3" placeholder="Slide heading text..."></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Learn More URL</label>
                        <input type="text" class="form-control" id="slideUrl" value="#" placeholder="#">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Image Path</label>
                        <input type="text" class="form-control" id="slideImage" placeholder="assets/ai.jpg">
                    </div>
                    <div class="col-12" id="slideActiveWrap" style="display:none;">
                        <label class="form-label fw-semibold">Status</label>
                        <select class="form-select" id="slideActive">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-primary-brand" onclick="saveSlide()">Save</button>
            </div>
        </div>
    </div>
</div>

<!-- Toast -->
<div id="toast-container"></div>

<!-- jQuery + Bootstrap -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>

<script>
const API_BASE = '../api/';
let allCategories = [];

/* ========================
   TOAST NOTIFICATIONS
   ======================== */
function toast(msg, type='success') {
    const id = 'toast_' + Date.now();
    const color = type === 'success' ? '#11324d' : '#c4351e';
    $('#toast-container').append(`
        <div id="${id}" style="background:${color};color:#fff;padding:12px 20px;border-radius:6px;
             margin-bottom:8px;font-size:14px;font-weight:600;min-width:240px;
             box-shadow:0 4px 12px rgba(0,0,0,0.2);transition:opacity 0.3s;">
            ${msg}
        </div>
    `);
    setTimeout(() => { $(`#${id}`).fadeOut(300, function(){ $(this).remove(); }); }, 3000);
}

/* ========================
   VIEW SWITCHING
   ======================== */
function showView(name, el) {
    $('.view-section').removeClass('active');
    $(`#view-${name}`).addClass('active');
    $('.sidebar-nav a').removeClass('active');
    $(el).addClass('active');
    if (name === 'slides') loadSlides();
}

/* ========================
   CATEGORIES
   ======================== */
function loadCategories() {
    $.get(API_BASE + 'categories.php', function(data) {
        allCategories = data;
        const tbody = $('#catTableBody');
        tbody.empty();
        if (!data.length) {
            tbody.append('<tr><td colspan="5" class="text-center text-muted py-4">No categories found.</td></tr>');
            return;
        }
        data.forEach(cat => {
            const icon = cat.icon_path
                ? `<img src="../${cat.icon_path}" class="icon-thumb" alt="">`
                : '—';
            tbody.append(`
                <tr>
                    <td>${icon}</td>
                    <td><strong>${cat.name}</strong></td>
                    <td>${cat.sort_order}</td>
                    <td><span class="badge ${cat.is_active == 1 ? 'bg-success' : 'bg-secondary'}">${cat.is_active == 1 ? 'Active' : 'Inactive'}</span></td>
                    <td>
                        <button class="btn btn-sm btn-outline-secondary me-1" onclick="editCategory(${cat.id})">Edit</button>
                        <button class="btn btn-sm btn-danger-brand" onclick="deleteCategory(${cat.id}, '${cat.name}')">Delete</button>
                    </td>
                </tr>
            `);
        });
        // Populate filter + slide modal category dropdown
        populateCatDropdowns(data);
    });
}

function populateCatDropdowns(cats) {
    const filter = $('#filterCat');
    const slideCat = $('#slideCat');
    const filterVal = filter.val();
    filter.empty().append('<option value="">All Categories</option>');
    slideCat.empty();
    cats.forEach(c => {
        filter.append(`<option value="${c.id}">${c.name}</option>`);
        slideCat.append(`<option value="${c.id}">${c.name}</option>`);
    });
    if (filterVal) filter.val(filterVal);
}

function openCatModal(data) {
    $('#catId').val('');
    $('#catName').val('');
    $('#catIcon').val('');
    $('#catOrder').val(0);
    $('#catActive').val(1);
    $('#catActiveWrap').hide();
    $('#catModalTitle').text('Add Category');
    if (data) {
        $('#catId').val(data.id);
        $('#catName').val(data.name);
        $('#catIcon').val(data.icon_path);
        $('#catOrder').val(data.sort_order);
        $('#catActive').val(data.is_active);
        $('#catActiveWrap').show();
        $('#catModalTitle').text('Edit Category');
    }
    new bootstrap.Modal('#catModal').show();
}

function editCategory(id) {
    $.get(API_BASE + 'categories.php?id=' + id, data => openCatModal(data));
}

function saveCategory() {
    const id   = $('#catId').val();
    const name = $('#catName').val().trim();
    if (!name) { toast('Name is required', 'error'); return; }
    const payload = {
        name:       name,
        icon_path:  $('#catIcon').val().trim(),
        sort_order: parseInt($('#catOrder').val()) || 0,
        is_active:  parseInt($('#catActive').val())
    };
    const method = id ? 'PUT' : 'POST';
    const url    = API_BASE + 'categories.php' + (id ? '?id=' + id : '');
    $.ajax({ url, method, contentType:'application/json', data: JSON.stringify(payload),
        success: () => {
            bootstrap.Modal.getInstance('#catModal').hide();
            toast(id ? 'Category updated!' : 'Category created!');
            loadCategories();
        },
        error: () => toast('Error saving category', 'error')
    });
}

function deleteCategory(id, name) {
    if (!confirm(`Delete category "${name}"? All its slides will also be hidden.`)) return;
    $.ajax({ url: API_BASE + 'categories.php?id=' + id, method: 'DELETE',
        success: () => { toast('Category deleted'); loadCategories(); },
        error:   () => toast('Error deleting', 'error')
    });
}

/* ========================
   SLIDES
   ======================== */
function loadSlides() {
    const catId = $('#filterCat').val();
    const url   = API_BASE + 'slides.php' + (catId ? '?category_id=' + catId : '');
    $.get(url, function(data) {
        // If no filter, data is nested; if filtered, flat
        let slides = [];
        if (catId) {
            slides = data;
        } else {
            // Flatten nested
            if (Array.isArray(data) && data[0] && data[0].slides !== undefined) {
                data.forEach(cat => cat.slides.forEach(s => { s._catName = cat.name; slides.push(s); }));
            } else {
                slides = data;
            }
        }

        const tbody = $('#slideTableBody');
        tbody.empty();
        if (!slides.length) {
            tbody.append('<tr><td colspan="6" class="text-center text-muted py-4">No slides found.</td></tr>');
            return;
        }

        slides.forEach(s => {
            const img  = s.image_path ? `<img src="../${s.image_path}" class="img-thumb" alt="">` : '—';
            const cat  = s._catName || (allCategories.find(c => c.id == s.category_id) || {}).name || s.category_id;
            tbody.append(`
                <tr>
                    <td>${img}</td>
                    <td><span class="badge-cat">${cat}</span></td>
                    <td><small class="text-muted">${s.tag_label || '—'}</small></td>
                    <td style="max-width:240px;">${s.title}</td>
                    <td>${s.sort_order}</td>
                    <td>
                        <button class="btn btn-sm btn-outline-secondary me-1" onclick="editSlide(${s.id})">Edit</button>
                        <button class="btn btn-sm btn-danger-brand" onclick="deleteSlide(${s.id})">Delete</button>
                    </td>
                </tr>
            `);
        });
    });
}

function openSlideModal(data) {
    $('#slideId').val('');
    $('#slideTag').val('');
    $('#slideTitle').val('');
    $('#slideUrl').val('#');
    $('#slideImage').val('');
    $('#slideOrder').val(0);
    $('#slideActive').val(1);
    $('#slideActiveWrap').hide();
    $('#slideModalTitle').text('Add Slide');
    if (data) {
        $('#slideId').val(data.id);
        $('#slideCat').val(data.category_id);
        $('#slideTag').val(data.tag_label);
        $('#slideTitle').val(data.title);
        $('#slideUrl').val(data.learn_more_url);
        $('#slideImage').val(data.image_path);
        $('#slideOrder').val(data.sort_order);
        $('#slideActive').val(data.is_active);
        $('#slideActiveWrap').show();
        $('#slideModalTitle').text('Edit Slide');
    }
    new bootstrap.Modal('#slideModal').show();
}

function editSlide(id) {
    $.get(API_BASE + 'slides.php?id=' + id, data => openSlideModal(data));
}

function saveSlide() {
    const id    = $('#slideId').val();
    const title = $('#slideTitle').val().trim();
    const catId = $('#slideCat').val();
    if (!title || !catId) { toast('Category and Title are required', 'error'); return; }
    const payload = {
        category_id:    parseInt(catId),
        tag_label:      $('#slideTag').val().trim(),
        title,
        learn_more_url: $('#slideUrl').val().trim() || '#',
        image_path:     $('#slideImage').val().trim(),
        sort_order:     parseInt($('#slideOrder').val()) || 0,
        is_active:      parseInt($('#slideActive').val())
    };
    const method = id ? 'PUT' : 'POST';
    const url    = API_BASE + 'slides.php' + (id ? '?id=' + id : '');
    $.ajax({ url, method, contentType:'application/json', data: JSON.stringify(payload),
        success: () => {
            bootstrap.Modal.getInstance('#slideModal').hide();
            toast(id ? 'Slide updated!' : 'Slide created!');
            loadSlides();
        },
        error: () => toast('Error saving slide', 'error')
    });
}

function deleteSlide(id) {
    if (!confirm('Delete this slide?')) return;
    $.ajax({ url: API_BASE + 'slides.php?id=' + id, method: 'DELETE',
        success: () => { toast('Slide deleted'); loadSlides(); },
        error:   () => toast('Error deleting', 'error')
    });
}

/* ========================
   INIT
   ======================== */
$(document).ready(function() {
    loadCategories();
});
</script>
</body>
</html>
