<?php
Helper::startSession();
$csrfToken = Helper::generateCsrfToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Slides - Admin Dashboard</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- SweetAlert2 -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #f4f6fa;
            color: #333;
        }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            color: #fff;
            padding-top: 20px;
        }
        .sidebar .nav-link {
            color: #94a3b8;
            padding: 12px 20px;
            font-weight: 500;
            border-radius: 8px;
            margin: 4px 15px;
            transition: all 0.3s;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: #fff;
            background-color: rgba(255, 255, 255, 0.1);
        }
        .sidebar .nav-link i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        .main-content {
            padding: 30px;
        }
        .card-custom {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }
        .slide-thumbnail {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }
        .form-switch .form-check-input {
            width: 2.5em;
            height: 1.25em;
            cursor: pointer;
        }
        .badge-custom {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 sidebar d-none d-md-block">
            <div class="text-center mb-4 px-3">
                <h4 class="fw-bold text-white"><i class="fa-solid fa-sliders me-2 text-indigo"></i>WPoets Admin</h4>
                <hr class="border-secondary">
            </div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link" href="index.php?route=admin"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?route=admin/categories"><i class="fa-solid fa-list"></i> Categories</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="index.php?route=admin/slides"><i class="fa-regular fa-image"></i> Slides</a>
                </li>
                <li class="nav-item mt-4">
                    <a class="nav-link text-warning" href="index.php"><i class="fa-solid fa-globe"></i> View Website</a>
                </li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="col-md-9 col-lg-10 main-content">
            <!-- Top Nav Mobile -->
            <nav class="navbar navbar-expand-md navbar-light bg-white d-md-none rounded shadow-sm mb-4 px-3">
                <a class="navbar-brand fw-bold" href="#"><i class="fa-solid fa-sliders text-primary me-2"></i>WPoets Admin</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mobileMenu">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="mobileMenu">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0 mt-2">
                        <li class="nav-item"><a class="nav-link" href="index.php?route=admin">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="index.php?route=admin/categories">Categories</a></li>
                        <li class="nav-item"><a class="nav-link active" href="index.php?route=admin/slides">Slides</a></li>
                        <li class="nav-item"><a class="nav-link text-warning" href="index.php">View Website</a></li>
                    </ul>
                </div>
            </nav>

            <!-- Title Header -->
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
                <div>
                    <h2 class="fw-bold text-dark mb-1">Slides Management</h2>
                    <p class="text-muted mb-0">Create, edit, reorder or toggle status of content slides.</p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <div class="category-filter-container" style="min-width: 200px;">
                        <select id="categoryFilter" class="form-select rounded-pill">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>"><?php echo Helper::escape($cat['title']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button class="btn btn-primary rounded-pill px-4 text-nowrap" data-bs-toggle="modal" data-bs-target="#addSlideModal">
                        <i class="fa-solid fa-plus me-1"></i> Add Slide
                    </button>
                </div>
            </div>

            <!-- Slides Table Card -->
            <div class="card card-custom bg-white p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="slidesTable">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 80px;">Sort</th>
                                <th style="width: 80px;">ID</th>
                                <th style="width: 100px;">Image</th>
                                <th>Category</th>
                                <th>Badge</th>
                                <th>Title</th>
                                <th style="width: 120px;">Sort Order</th>
                                <th style="width: 100px;">Status</th>
                                <th style="width: 150px;" class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="slideList">
                            <?php if (empty($slides)): ?>
                                <tr>
                                    <td colspan="9" class="text-center py-5 text-muted">No slides found. Click 'Add Slide' to create one.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($slides as $slide): ?>
                                    <tr data-id="<?php echo $slide['id']; ?>" data-category-id="<?php echo $slide['category_id']; ?>">
                                        <td>
                                            <div class="d-flex flex-column gap-1">
                                                <button class="btn btn-sm btn-outline-secondary py-0 px-1 sort-slide-up" title="Move Up"><i class="fa-solid fa-chevron-up text-xs"></i></button>
                                                <button class="btn btn-sm btn-outline-secondary py-0 px-1 sort-slide-down" title="Move Down"><i class="fa-solid fa-chevron-down text-xs"></i></button>
                                            </div>
                                        </td>
                                        <td class="fw-semibold text-secondary">#<?php echo $slide['id']; ?></td>
                                        <td>
                                            <?php if (!empty($slide['image'])): ?>
                                                <img src="uploads/<?php echo Helper::escape($slide['image']); ?>" alt="" class="slide-thumbnail">
                                            <?php else: ?>
                                                <div class="slide-thumbnail d-flex align-items-center justify-content-center text-muted"><i class="fa-regular fa-image"></i></div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="fw-bold text-dark"><?php echo Helper::escape($slide['category_title']); ?></td>
                                        <td><span class="badge bg-secondary badge-custom"><?php echo Helper::escape($slide['badge']); ?></span></td>
                                        <td class="fw-bold text-dark"><?php echo Helper::escape($slide['title']); ?></td>
                                        <td>
                                            <input type="number" class="form-control form-control-sm sort-order-slide-input" style="width: 80px;" value="<?php echo (int)$slide['sort_order']; ?>" data-id="<?php echo $slide['id']; ?>">
                                        </td>
                                        <td>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input status-slide-toggle" type="checkbox" data-id="<?php echo $slide['id']; ?>" <?php echo $slide['status'] == 1 ? 'checked' : ''; ?>>
                                            </div>
                                        </td>
                                        <td class="text-end">
                                            <button class="btn btn-sm btn-outline-primary me-1 edit-slide-btn" data-id="<?php echo $slide['id']; ?>"><i class="fa-solid fa-pen-to-square"></i></button>
                                            <button class="btn btn-sm btn-outline-danger delete-slide-btn" data-id="<?php echo $slide['id']; ?>"><i class="fa-solid fa-trash-can"></i></button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Slide Modal -->
<div class="modal fade" id="addSlideModal" tabindex="-1" aria-labelledby="addSlideModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form class="modal-content" id="addSlideForm" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
            <input type="hidden" name="action" value="create">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="addSlideModalLabel">Add New Slide</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="addCategorySelect" class="form-label fw-semibold">Category</label>
                        <select class="form-select" id="addCategorySelect" name="category_id" required>
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>"><?php echo Helper::escape($cat['title']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="addBadge" class="form-label fw-semibold">Badge / Label</label>
                        <input type="text" class="form-control" id="addBadge" name="badge" placeholder="e.g. TECHNOLOGY">
                    </div>
                </div>
                <div class="mb-3">
                    <label for="addSlideTitle" class="form-label fw-semibold">Slide Title</label>
                    <input type="text" class="form-control" id="addSlideTitle" name="title" required placeholder="e.g. Scalable Infrastructures">
                </div>
                <div class="mb-3">
                    <label for="addDescription" class="form-label fw-semibold">Description</label>
                    <textarea class="form-control" id="addDescription" name="description" rows="3" placeholder="Enter slide description details..."></textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="addBtnText" class="form-label fw-semibold">CTA Button Text</label>
                        <input type="text" class="form-control" id="addBtnText" name="button_text" placeholder="e.g. Learn More">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="addBtnLink" class="form-label fw-semibold">CTA Button Link</label>
                        <input type="text" class="form-control" id="addBtnLink" name="button_link" placeholder="e.g. # or https://example.com">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="addSlideImage" class="form-label fw-semibold">Slide Image (1:1 square recommended)</label>
                        <input type="file" class="form-control" id="addSlideImage" name="image" accept=".png,.jpg,.jpeg,.svg" required>
                        <div class="form-text">Max 2MB. Valid formats: JPG, PNG, SVG.</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="addSlideSort" class="form-label fw-semibold">Sort Order</label>
                        <input type="number" class="form-control" id="addSlideSort" name="sort_order" value="0">
                    </div>
                </div>
                <div class="mb-3">
                    <div class="form-check form-switch pt-2">
                        <input class="form-check-input" type="checkbox" id="addSlideStatus" name="status" value="1" checked>
                        <label class="form-check-label fw-semibold ms-2" for="addSlideStatus">Active Status</label>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary rounded-pill px-4">Save Slide</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Slide Modal -->
<div class="modal fade" id="editSlideModal" tabindex="-1" aria-labelledby="editSlideModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form class="modal-content" id="editSlideForm" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="editSlideId">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="editSlideModalLabel">Edit Slide</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="editCategorySelect" class="form-label fw-semibold">Category</label>
                        <select class="form-select" id="editCategorySelect" name="category_id" required>
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>"><?php echo Helper::escape($cat['title']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="editBadge" class="form-label fw-semibold">Badge / Label</label>
                        <input type="text" class="form-control" id="editBadge" name="badge">
                    </div>
                </div>
                <div class="mb-3">
                    <label for="editSlideTitle" class="form-label fw-semibold">Slide Title</label>
                    <input type="text" class="form-control" id="editSlideTitle" name="title" required>
                </div>
                <div class="mb-3">
                    <label for="editDescription" class="form-label fw-semibold">Description</label>
                    <textarea class="form-control" id="editDescription" name="description" rows="3"></textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="editBtnText" class="form-label fw-semibold">CTA Button Text</label>
                        <input type="text" class="form-control" id="editBtnText" name="button_text">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="editBtnLink" class="form-label fw-semibold">CTA Button Link</label>
                        <input type="text" class="form-control" id="editBtnLink" name="button_link">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold d-block">Current Image</label>
                        <div id="currentSlideImageContainer" class="mb-2"></div>
                        <label for="editSlideImage" class="form-label fw-semibold">Upload New Image (optional)</label>
                        <input type="file" class="form-control" id="editSlideImage" name="image" accept=".png,.jpg,.jpeg,.svg">
                        <div class="form-text">Max 2MB. Valid formats: JPG, PNG, SVG.</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="editSlideSort" class="form-label fw-semibold">Sort Order</label>
                        <input type="number" class="form-control" id="editSlideSort" name="sort_order">
                    </div>
                </div>
                <div class="mb-3">
                    <div class="form-check form-switch pt-2">
                        <input class="form-check-input" type="checkbox" id="editSlideStatus" name="status" value="1">
                        <label class="form-check-label fw-semibold ms-2" for="editSlideStatus">Active Status</label>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary rounded-pill px-4">Update Slide</button>
            </div>
        </form>
    </div>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Bootstrap 5 Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Admin AJAX Scripts -->
<script src="assets/js/admin.js"></script>
</body>
</html>
