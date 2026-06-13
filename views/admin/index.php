<?php
Helper::startSession();
$csrfToken = Helper::generateCsrfToken();

// Fetch quick stats
$db = Database::getConnection();
$totalCategories = $db->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$totalSlides = $db->query("SELECT COUNT(*) FROM slides")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - WPoets Content Slider</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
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
            transition: transform 0.3s;
        }
        .card-custom:hover {
            transform: translateY(-5px);
        }
        .stat-card-1 {
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
            color: white;
        }
        .stat-card-2 {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
        }
        .header-title {
            font-weight: 700;
            color: #1e293b;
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
                    <a class="nav-link active" href="index.php?route=admin"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?route=admin/categories"><i class="fa-solid fa-list"></i> Categories</a>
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
                        <li class="nav-item"><a class="nav-link active" href="index.php?route=admin">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="index.php?route=admin/categories">Categories</a></li>
                        <li class="nav-item"><a class="nav-link" href="index.php?route=admin/slides">Slides</a></li>
                        <li class="nav-item"><a class="nav-link text-warning" href="index.php">View Website</a></li>
                    </ul>
                </div>
            </nav>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="header-title mb-0">Dashboard Overview</h2>
                <a href="index.php" class="btn btn-outline-primary"><i class="fa-solid fa-eye me-1"></i> Visit Public Site</a>
            </div>

            <!-- Stats Row -->
            <div class="row g-4 mb-5">
                <div class="col-md-6 col-xl-4">
                    <div class="card card-custom stat-card-1 p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-white-50 text-uppercase fw-semibold mb-1">Total Categories</h6>
                                <h2 class="fw-bold mb-0"><?php echo $totalCategories; ?></h2>
                            </div>
                            <div class="fs-1 text-white-50"><i class="fa-solid fa-list"></i></div>
                        </div>
                        <div class="mt-3">
                            <a href="index.php?route=admin/categories" class="text-white text-decoration-none fw-medium"><i class="fa-solid fa-arrow-right me-1"></i> Manage Categories</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-xl-4">
                    <div class="card card-custom stat-card-2 p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-white-50 text-uppercase fw-semibold mb-1">Total Slides</h6>
                                <h2 class="fw-bold mb-0"><?php echo $totalSlides; ?></h2>
                            </div>
                            <div class="fs-1 text-white-50"><i class="fa-regular fa-image"></i></div>
                        </div>
                        <div class="mt-3">
                            <a href="index.php?route=admin/slides" class="text-white text-decoration-none fw-medium"><i class="fa-solid fa-arrow-right me-1"></i> Manage Slides</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card card-custom p-4 bg-white">
                <h4 class="fw-bold text-dark mb-4">System Information</h4>
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tbody>
                                <tr>
                                    <td class="text-muted" style="width: 150px;">PHP Version:</td>
                                    <td class="fw-semibold"><?php echo phpversion(); ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">MySQL Version:</td>
                                    <td class="fw-semibold">8.0 (PDO)</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Database:</td>
                                    <td class="fw-semibold">wpoets_assignment</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <div class="alert alert-info border-0 rounded-4">
                            <h5 class="fw-bold"><i class="fa-solid fa-circle-info me-2"></i>Developer Tip</h5>
                            <p class="mb-0 small text-dark-50">To reorder categories or slides, you can edit the sort order directly in the tables or use the up/down arrows. Click on the Toggle switch to activate/deactivate items instantly without full-page reloads.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Bootstrap 5 Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
