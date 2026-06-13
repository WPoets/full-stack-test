<?php
Helper::startSession();
$csrfToken = Helper::generateCsrfToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories - Admin Dashboard</title>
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
        .category-icon {
            width: 32px;
            height: 32px;
            object-fit: contain;
            background: #f1f5f9;
            padding: 4px;
            border-radius: 6px;
        }
        .form-switch .form-check-input {
            width: 2.5em;
            height: 1.25em;
            cursor: pointer;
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
                    <a class="nav-link active" href="index.php?route=admin/categories"><i class="fa-solid fa-list"></i> Categories</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?route=admin/slides"><i class="fa-regular fa-image"></i> Slides</a>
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
                        <li class="nav-item"><a class="nav-link active" href="index.php?route=admin/categories">Categories</a></li>
                        <li class="nav-item"><a class="nav-link" href="index.php?route=admin/slides">Slides</a></li>
                        <li class="nav-item"><a class="nav-link text-warning" href="index.php">View Website</a></li>
                    </ul>
                </div>
            </nav>

            <!-- Title Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold text-dark mb-1">Categories Management</h2>
                    <p class="text-muted mb-0">Add, edit, reorder or toggle status of categories.</p>
                </div>
                <button class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                    <i class="fa-solid fa-plus me-1"></i> Add Category
                </button>
            </div>

            <!-- Categories Table Card -->
            <div class="card card-custom bg-white p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="categoriesTable">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 80px;">Sort</th>
                                <th style="width: 80px;">ID</th>
                                <th style="width: 100px;">Icon</th>
                                <th>Title</th>
                                <th style="width: 150px;">Sort Order</th>
                                <th style="width: 120px;">Status</th>
                                <th style="width: 150px;" class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="categoryList">
                            <?php if (empty($categories)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">No categories found. Click 'Add Category' to create one.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($categories as $cat): ?>
                                    <tr data-id="<?php echo $cat['id']; ?>">
                                        <td>
                                            <div class="d-flex flex-column gap-1">
                                                <button class="btn btn-sm btn-outline-secondary py-0 px-1 sort-arrow-up" title="Move Up"><i class="fa-solid fa-chevron-up text-xs"></i></button>
                                                <button class="btn btn-sm btn-outline-secondary py-0 px-1 sort-arrow-down" title="Move Down"><i class="fa-solid fa-chevron-down text-xs"></i></button>
                                            </div>
                                        </td>
                                        <td class="fw-semibold text-secondary">#<?php echo $cat['id']; ?></td>
                                        <td>
                                            <?php if (!empty($cat['icon'])): ?>
                                                <img src="uploads/<?php echo Helper::escape($cat['icon']); ?>" alt="" class="category-icon">
                                            <?php else: ?>
                                                <div class="category-icon d-flex align-items-center justify-content-center text-muted"><i class="fa-regular fa-image"></i></div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="fw-bold text-dark"><?php echo Helper::escape($cat['title']); ?></td>
                                        <td>
                                            <input type="number" class="form-control form-control-sm sort-order-input" style="width: 80px;" value="<?php echo (int)$cat['sort_order']; ?>" data-id="<?php echo $cat['id']; ?>">
                                        </td>
                                        <td>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input status-toggle" type="checkbox" data-id="<?php echo $cat['id']; ?>" <?php echo $cat['status'] == 1 ? 'checked' : ''; ?>>
                                            </div>
                                        </td>
                                        <td class="text-end">
                                            <button class="btn btn-sm btn-outline-primary me-1 edit-category-btn" data-id="<?php echo $cat['id']; ?>"><i class="fa-solid fa-pen-to-square"></i></button>
                                            <button class="btn btn-sm btn-outline-danger delete-category-btn" data-id="<?php echo $cat['id']; ?>"><i class="fa-solid fa-trash-can"></i></button>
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

<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" id="addCategoryForm" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
            <input type="hidden" name="action" value="create">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="addCategoryModalLabel">Add New Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="addTitle" class="form-label fw-semibold">Category Title</label>
                    <input type="text" class="form-control" id="addTitle" name="title" required placeholder="e.g. Design">
                </div>
                <div class="mb-3">
                    <label for="addIcon" class="form-label fw-semibold">Icon file (SVG, PNG, JPG)</label>
                    <input type="file" class="form-control" id="addIcon" name="icon" accept=".svg,.png,.jpg,.jpeg">
                    <div class="form-text">SVG format is highly recommended for sharp aesthetics. Max 2MB.</div>
                </div>
                <div class="mb-3">
                    <label for="addSort" class="form-label fw-semibold">Sort Order</label>
                    <input type="number" class="form-control" id="addSort" name="sort_order" value="0">
                </div>
                <div class="mb-3">
                    <div class="form-check form-switch pt-2">
                        <input class="form-check-input" type="checkbox" id="addStatus" name="status" value="1" checked>
                        <label class="form-check-label fw-semibold ms-2" for="addStatus">Active Status</label>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary rounded-pill px-4">Save Category</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Category Modal -->
<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-labelledby="editCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" id="editCategoryForm" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="editId">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="editCategoryModalLabel">Edit Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="editTitle" class="form-label fw-semibold">Category Title</label>
                    <input type="text" class="form-control" id="editTitle" name="title" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold d-block">Current Icon</label>
                    <div id="currentIconContainer" class="mb-2"></div>
                    <label for="editIcon" class="form-label fw-semibold">Upload New Icon (optional)</label>
                    <input type="file" class="form-control" id="editIcon" name="icon" accept=".svg,.png,.jpg,.jpeg">
                    <div class="form-text">SVG format is highly recommended. Max 2MB.</div>
                </div>
                <div class="mb-3">
                    <label for="editSort" class="form-label fw-semibold">Sort Order</label>
                    <input type="number" class="form-control" id="editSort" name="sort_order">
                </div>
                <div class="mb-3">
                    <div class="form-check form-switch pt-2">
                        <input class="form-check-input" type="checkbox" id="editStatus" name="status" value="1">
                        <label class="form-check-label fw-semibold ms-2" for="editStatus">Active Status</label>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary rounded-pill px-4">Update Category</button>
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
