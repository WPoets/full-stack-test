<?php
// admin.php
// Administration Panel for CRUD operations on Tabs and Slides

require_once 'db.php';

$message = '';
$error = '';

// Helper function for file uploads
function handleFileUpload($fileField, $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp']) {
    if (!isset($_FILES[$fileField]) || $_FILES[$fileField]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    
    if ($_FILES[$fileField]['error'] !== UPLOAD_ERR_OK) {
        throw new Exception("File upload failed with error code: " . $_FILES[$fileField]['error']);
    }
    
    $file = $_FILES[$fileField];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (!in_array($ext, $allowedTypes)) {
        throw new Exception("Invalid file extension: $ext. Allowed extensions are: " . implode(', ', $allowedTypes));
    }
    
    // Ensure directory exists
    $uploadDir = __DIR__ . '/uploads';
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    
    $fileName = uniqid() . '.' . $ext;
    $dest = $uploadDir . '/' . $fileName;
    
    if (move_uploaded_file($file['tmp_name'], $dest)) {
        return 'uploads/' . $fileName;
    }
    
    throw new Exception("Failed to move uploaded file to target directory.");
}

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    try {
        $pdo = getPDO();
        
        // --- ADD TAB ---
        if ($action === 'add_tab') {
            $title = trim($_POST['title'] ?? '');
            if (empty($title)) throw new Exception("Tab title is required.");
            
            $iconPath = handleFileUpload('icon');
            if (empty($iconPath)) throw new Exception("Tab icon is required.");
            
            $stmt = $pdo->prepare("INSERT INTO tabs (title, icon) VALUES (?, ?)");
            $stmt->execute([$title, $iconPath]);
            $message = "Tab added successfully!";
        }
        
        // --- EDIT TAB ---
        elseif ($action === 'edit_tab') {
            $id = intval($_POST['id'] ?? 0);
            $title = trim($_POST['title'] ?? '');
            if (empty($title)) throw new Exception("Tab title is required.");
            
            // Get current icon
            $stmt = $pdo->prepare("SELECT icon FROM tabs WHERE id = ?");
            $stmt->execute([$id]);
            $currentIcon = $stmt->fetchColumn();
            
            $newIconPath = handleFileUpload('icon');
            $iconPath = !empty($newIconPath) ? $newIconPath : $currentIcon;
            
            // Delete old file if new file is uploaded
            if (!empty($newIconPath) && !empty($currentIcon) && file_exists(__DIR__ . '/' . $currentIcon)) {
                @unlink(__DIR__ . '/' . $currentIcon);
            }
            
            $stmt = $pdo->prepare("UPDATE tabs SET title = ?, icon = ? WHERE id = ?");
            $stmt->execute([$title, $iconPath, $id]);
            $message = "Tab updated successfully!";
        }
        
        // --- DELETE TAB ---
        elseif ($action === 'delete_tab') {
            $id = intval($_POST['id'] ?? 0);
            
            // Delete associated slide images and tab icon
            $stmt = $pdo->prepare("SELECT icon FROM tabs WHERE id = ?");
            $stmt->execute([$id]);
            $tabIcon = $stmt->fetchColumn();
            if (!empty($tabIcon) && file_exists(__DIR__ . '/' . $tabIcon)) {
                @unlink(__DIR__ . '/' . $tabIcon);
            }
            
            $stmt = $pdo->prepare("SELECT image FROM slides WHERE tab_id = ?");
            $stmt->execute([$id]);
            $slides = $stmt->fetchAll(PDO::FETCH_COLUMN);
            foreach ($slides as $img) {
                if (!empty($img) && file_exists(__DIR__ . '/' . $img)) {
                    @unlink(__DIR__ . '/' . $img);
                }
            }
            
            $stmt = $pdo->prepare("DELETE FROM tabs WHERE id = ?");
            $stmt->execute([$id]);
            $message = "Tab and its slides deleted successfully!";
        }
        
        // --- ADD SLIDE ---
        elseif ($action === 'add_slide') {
            $tab_id = intval($_POST['tab_id'] ?? 0);
            $pre_header = trim($_POST['pre_header'] ?? '');
            $title = trim($_POST['title'] ?? '');
            $link_url = trim($_POST['link_url'] ?? '#');
            $sort_order = intval($_POST['sort_order'] ?? 0);
            
            if (empty($title)) throw new Exception("Slide title is required.");
            if (empty($pre_header)) throw new Exception("Slide pre-header is required.");
            if (empty($tab_id)) throw new Exception("Please select a parent tab.");
            
            $imagePath = handleFileUpload('image');
            if (empty($imagePath)) throw new Exception("Slide image is required.");
            
            $stmt = $pdo->prepare("INSERT INTO slides (tab_id, pre_header, title, link_url, image, sort_order) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$tab_id, $pre_header, $title, $link_url, $imagePath, $sort_order]);
            $message = "Slide added successfully!";
        }
        
        // --- EDIT SLIDE ---
        elseif ($action === 'edit_slide') {
            $id = intval($_POST['id'] ?? 0);
            $tab_id = intval($_POST['tab_id'] ?? 0);
            $pre_header = trim($_POST['pre_header'] ?? '');
            $title = trim($_POST['title'] ?? '');
            $link_url = trim($_POST['link_url'] ?? '#');
            $sort_order = intval($_POST['sort_order'] ?? 0);
            
            if (empty($title)) throw new Exception("Slide title is required.");
            if (empty($pre_header)) throw new Exception("Slide pre-header is required.");
            if (empty($tab_id)) throw new Exception("Please select a parent tab.");
            
            // Get current image
            $stmt = $pdo->prepare("SELECT image FROM slides WHERE id = ?");
            $stmt->execute([$id]);
            $currentImage = $stmt->fetchColumn();
            
            $newImagePath = handleFileUpload('image');
            $imagePath = !empty($newImagePath) ? $newImagePath : $currentImage;
            
            // Delete old file if new file uploaded
            if (!empty($newImagePath) && !empty($currentImage) && file_exists(__DIR__ . '/' . $currentImage)) {
                @unlink(__DIR__ . '/' . $currentImage);
            }
            
            $stmt = $pdo->prepare("UPDATE slides SET tab_id = ?, pre_header = ?, title = ?, link_url = ?, image = ?, sort_order = ? WHERE id = ?");
            $stmt->execute([$tab_id, $pre_header, $title, $link_url, $imagePath, $sort_order, $id]);
            $message = "Slide updated successfully!";
        }
        
        // --- DELETE SLIDE ---
        elseif ($action === 'delete_slide') {
            $id = intval($_POST['id'] ?? 0);
            
            // Delete image file
            $stmt = $pdo->prepare("SELECT image FROM slides WHERE id = ?");
            $stmt->execute([$id]);
            $image = $stmt->fetchColumn();
            if (!empty($image) && file_exists(__DIR__ . '/' . $image)) {
                @unlink(__DIR__ . '/' . $image);
            }
            
            $stmt = $pdo->prepare("DELETE FROM slides WHERE id = ?");
            $stmt->execute([$id]);
            $message = "Slide deleted successfully!";
        }
        
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

// Fetch all records for management display
try {
    $pdo = getPDO();
    $tabs = $pdo->query("SELECT * FROM tabs ORDER BY id ASC")->fetchAll();
    
    // Fetch slides with parent tab title
    $slides = $pdo->query("
        SELECT s.*, t.title as tab_title 
        FROM slides s 
        JOIN tabs t ON s.tab_id = t.id 
        ORDER BY s.tab_id ASC, s.sort_order ASC, s.id ASC
    ")->fetchAll();
} catch (Exception $e) {
    die("Database access error: " . $e->getMessage());
}

// Check if we are in Edit Mode
$editTab = null;
$editSlide = null;
$editMode = $_GET['edit'] ?? '';
$editId = intval($_GET['id'] ?? 0);

if ($editMode === 'tab' && $editId > 0) {
    $stmt = $pdo->prepare("SELECT * FROM tabs WHERE id = ?");
    $stmt->execute([$editId]);
    $editTab = $stmt->fetch();
} elseif ($editMode === 'slide' && $editId > 0) {
    $stmt = $pdo->prepare("SELECT * FROM slides WHERE id = ?");
    $stmt->execute([$editId]);
    $editSlide = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - DelphianLogic CRUD</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="index.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            color: #333;
        }
        .admin-header {
            background-color: var(--brand-secondary);
            color: white;
            padding: 20px 0;
            margin-bottom: 40px;
        }
        .admin-card {
            background-color: white;
            border-radius: var(--br-10);
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }
        .table-thumb {
            width: 40px;
            height: 40px;
            object-fit: cover;
            border-radius: var(--br-3);
            border: 1px solid var(--gray-lighter);
        }
        .table-icon-thumb {
            width: 32px;
            height: 32px;
            background-color: var(--gray-white);
            border-radius: var(--br-50);
            padding: 4px;
        }
    </style>
</head>
<body>

    <!-- Header Banner -->
    <header class="admin-header">
        <div class="container d-flex justify-content-between align-items-center">
            <div>
                <h1 class="h3 mb-0">DelphianLogic Admin Dashboard</h1>
                <p class="mb-0 text-white-50">Manage Slider Tabs & Slide Content</p>
            </div>
            <a href="index.php" class="btn btn-outline-light">View Website &rarr;</a>
        </div>
    </header>

    <div class="container">
        <!-- Status Messages -->
        <?php if (!empty($message)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> <?php echo htmlspecialchars($message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error!</strong> <?php echo htmlspecialchars($error); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- EDIT MODULE SECTION -->
        <?php if ($editTab): ?>
            <div class="admin-card border border-warning">
                <h3 class="h4 mb-4 text-warning">Edit Tab: <?php echo htmlspecialchars($editTab['title']); ?></h3>
                <form action="admin.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="edit_tab">
                    <input type="hidden" name="id" value="<?php echo $editTab['id']; ?>">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="edit_tab_title" class="form-label">Tab Title</label>
                            <input type="text" class="form-control" id="edit_tab_title" name="title" value="<?php echo htmlspecialchars($editTab['title']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_tab_icon" class="form-label">Tab Icon (SVG / PNG / JPG) - Optional</label>
                            <input type="file" class="form-control" id="edit_tab_icon" name="icon" accept=".svg,.png,.jpg,.jpeg">
                            <div class="form-text">Leave blank to keep current icon.</div>
                        </div>
                        <div class="col-12 mt-3">
                            <button type="submit" class="btn btn-warning text-dark px-4">Update Tab</button>
                            <a href="admin.php" class="btn btn-secondary px-4 ms-2">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        <?php endif; ?>

        <?php if ($editSlide): ?>
            <div class="admin-card border border-warning">
                <h3 class="h4 mb-4 text-warning">Edit Slide: <?php echo htmlspecialchars($editSlide['title']); ?></h3>
                <form action="admin.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="edit_slide">
                    <input type="hidden" name="id" value="<?php echo $editSlide['id']; ?>">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="edit_slide_tab" class="form-label">Parent Tab</label>
                            <select class="form-select" id="edit_slide_tab" name="tab_id" required>
                                <?php foreach ($tabs as $t): ?>
                                    <option value="<?php echo $t['id']; ?>" <?php echo $t['id'] == $editSlide['tab_id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($t['title']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="edit_slide_pre" class="form-label">Pre-Header / Category</label>
                            <input type="text" class="form-control" id="edit_slide_pre" name="pre_header" value="<?php echo htmlspecialchars($editSlide['pre_header']); ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label for="edit_slide_sort" class="form-label">Sort Order</label>
                            <input type="number" class="form-control" id="edit_slide_sort" name="sort_order" value="<?php echo $editSlide['sort_order']; ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="edit_slide_title" class="form-label">Slide Title</label>
                            <input type="text" class="form-control" id="edit_slide_title" name="title" value="<?php echo htmlspecialchars($editSlide['title']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_slide_url" class="form-label">Link URL</label>
                            <input type="text" class="form-control" id="edit_slide_url" name="link_url" value="<?php echo htmlspecialchars($editSlide['link_url']); ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="edit_slide_img" class="form-label">Slide Image (JPG / PNG / WEBP) - Optional</label>
                            <input type="file" class="form-control" id="edit_slide_img" name="image" accept=".jpg,.jpeg,.png,.webp">
                            <div class="form-text">Leave blank to keep current image.</div>
                        </div>
                        <div class="col-12 mt-3">
                            <button type="submit" class="btn btn-warning text-dark px-4">Update Slide</button>
                            <a href="admin.php" class="btn btn-secondary px-4 ms-2">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        <?php endif; ?>

        <!-- MAIN DASHBOARD CONTENT -->
        <div class="row">
            <!-- Left Side: Manage Tabs -->
            <div class="col-lg-5">
                <!-- Add Tab Form -->
                <div class="admin-card">
                    <h2 class="h5 mb-4 border-bottom pb-2">Add New Tab</h2>
                    <form action="admin.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="add_tab">
                        <div class="mb-3">
                            <label for="tab_title" class="form-label">Tab Title</label>
                            <input type="text" class="form-control" id="tab_title" name="title" placeholder="e.g. Innovation" required>
                        </div>
                        <div class="mb-3">
                            <label for="tab_icon" class="form-label">Tab Icon (SVG / PNG)</label>
                            <input type="file" class="form-control" id="tab_icon" name="icon" accept=".svg,.png" required>
                        </div>
                        <button type="submit" class="btn btn-primary-custom w-100">Create Tab</button>
                    </form>
                </div>

                <!-- Tabs List -->
                <div class="admin-card">
                    <h2 class="h5 mb-4 border-bottom pb-2">Tabs List</h2>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Icon</th>
                                    <th>Title</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($tabs)): ?>
                                    <tr>
                                        <td colspan="3" class="text-center text-muted">No tabs created yet.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($tabs as $t): ?>
                                        <tr>
                                            <td>
                                                <img src="<?php echo htmlspecialchars($t['icon']); ?>" class="table-icon-thumb" alt="">
                                            </td>
                                            <td class="fw-semibold"><?php echo htmlspecialchars($t['title']); ?></td>
                                            <td class="text-end">
                                                <a href="admin.php?edit=tab&id=<?php echo $t['id']; ?>" class="btn btn-sm btn-outline-warning">Edit</a>
                                                <form action="admin.php" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this tab? This will also delete all associated slides.');">
                                                    <input type="hidden" name="action" value="delete_tab">
                                                    <input type="hidden" name="id" value="<?php echo $t['id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger ms-1">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Right Side: Manage Slides -->
            <div class="col-lg-7">
                <!-- Add Slide Form -->
                <div class="admin-card">
                    <h2 class="h5 mb-4 border-bottom pb-2">Add New Slide</h2>
                    <form action="admin.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="add_slide">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="slide_tab" class="form-label">Parent Tab</label>
                                <select class="form-select" id="slide_tab" name="tab_id" required>
                                    <option value="" disabled selected>Select tab...</option>
                                    <?php foreach ($tabs as $t): ?>
                                        <option value="<?php echo $t['id']; ?>"><?php echo htmlspecialchars($t['title']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="slide_pre" class="form-label">Pre-Header / Badge Text</label>
                                <input type="text" class="form-control" id="slide_pre" name="pre_header" placeholder="e.g. DIGITAL ARCHITECTURE" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="slide_title" class="form-label">Slide Main Title</label>
                            <input type="text" class="form-control" id="slide_title" name="title" placeholder="Enter slide title text" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="slide_url" class="form-label">Learn More URL</label>
                                <input type="text" class="form-control" id="slide_url" name="link_url" value="#" placeholder="e.g. # or URL">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="slide_sort" class="form-label">Sort Order (Optional)</label>
                                <input type="number" class="form-control" id="slide_sort" name="sort_order" value="0">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="slide_img" class="form-label">Slide Image (1:1 aspect ratio suggested)</label>
                            <input type="file" class="form-control" id="slide_img" name="image" accept=".jpg,.jpeg,.png,.webp" required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary-custom px-5">Add Slide</button>
                    </form>
                </div>

                <!-- Slides List -->
                <div class="admin-card">
                    <h2 class="h5 mb-4 border-bottom pb-2">Slides List</h2>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Tab</th>
                                    <th>Slide Title</th>
                                    <th>Sort</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($slides)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">No slides created yet. Select a tab and upload a slide image to start.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($slides as $s): ?>
                                        <tr>
                                            <td>
                                                <img src="<?php echo htmlspecialchars($s['image']); ?>" class="table-thumb" alt="">
                                            </td>
                                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($s['tab_title']); ?></span></td>
                                            <td class="fw-semibold text-truncate" style="max-width: 200px;" title="<?php echo htmlspecialchars($s['title']); ?>">
                                                <?php echo htmlspecialchars($s['title']); ?>
                                            </td>
                                            <td><?php echo $s['sort_order']; ?></td>
                                            <td class="text-end">
                                                <a href="admin.php?edit=slide&id=<?php echo $s['id']; ?>" class="btn btn-sm btn-outline-warning">Edit</a>
                                                <form action="admin.php" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this slide?');">
                                                    <input type="hidden" name="action" value="delete_slide">
                                                    <input type="hidden" name="id" value="<?php echo $s['id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger ms-1">Delete</button>
                                                </form>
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

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
