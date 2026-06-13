<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WPoets Content Slider</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Slick Slider CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css"/>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom Style -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <!-- Header Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3 mb-5 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4" href="index.php">
                <i class="fa-solid fa-layer-group text-primary me-2"></i>WPoets Slider
            </a>
            <div class="ms-auto">
                <a href="index.php?route=admin" class="btn btn-primary btn-admin rounded-pill px-4">
                    <i class="fa-solid fa-lock me-1"></i> Admin Panel
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content Container -->
    <main class="container mb-5">
        
        <!-- ========================================== -->
        <!-- DESKTOP VIEW (3-Column Layout)             -->
        <!-- ========================================== -->
        <div class="d-none d-md-block">
            <div class="row g-4 align-items-stretch">
                
                <!-- Column 1: Left Tab Section (Categories) -->
                <div class="col-md-3">
                    <div class="categories-tab-wrapper h-100">
                        <h5 class="fw-bold mb-4 text-secondary text-uppercase tracking-wider">Categories</h5>
                        <div class="nav flex-column nav-pills category-tabs-list" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                            <?php $isFirst = true; ?>
                            <?php foreach ($categories as $cat): ?>
                                <button class="nav-link category-tab-item <?php echo $isFirst ? 'active' : ''; ?> mb-3 text-start d-flex align-items-center" 
                                        id="v-pills-cat-<?php echo $cat['id']; ?>-tab" 
                                        data-bs-toggle="pill" 
                                        data-bs-target="#v-pills-cat-<?php echo $cat['id']; ?>" 
                                        type="button" 
                                        role="tab" 
                                        aria-controls="v-pills-cat-<?php echo $cat['id']; ?>" 
                                        aria-selected="<?php echo $isFirst ? 'true' : 'false'; ?>">
                                    
                                    <?php if (!empty($cat['icon'])): ?>
                                        <img src="uploads/<?php echo Helper::escape($cat['icon']); ?>" alt="" class="cat-tab-icon me-3">
                                    <?php else: ?>
                                        <div class="cat-tab-icon d-flex align-items-center justify-content-center me-3 text-muted">
                                            <i class="fa-solid fa-table-cells-large"></i>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <span class="cat-tab-title fw-bold"><?php echo Helper::escape($cat['title']); ?></span>
                                    
                                    <span class="active-bar"></span>
                                </button>
                                <?php $isFirst = false; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Column 2 (Content Slider) & Column 3 (Image Panel) Wrapper -->
                <div class="col-md-9">
                    <div class="tab-content h-100" id="v-pills-tabContent">
                        <?php $isFirst = true; ?>
                        <?php foreach ($categories as $cat): ?>
                            <?php $catSlides = $categorySlides[$cat['id']] ?? []; ?>
                            
                            <div class="tab-pane fade <?php echo $isFirst ? 'show active' : ''; ?> h-100" 
                                 id="v-pills-cat-<?php echo $cat['id']; ?>" 
                                 role="tabpanel" 
                                 aria-labelledby="v-pills-cat-<?php echo $cat['id']; ?>-tab">
                                
                                <div class="row g-4 h-100">
                                    
                                    <!-- Column 2: Middle Column (Content Slider) -->
                                    <div class="col-md-7 d-flex flex-column justify-content-center">
                                        <div class="slider-content-container p-4">
                                            <?php if (empty($catSlides)): ?>
                                                <div class="text-center py-5 text-muted">
                                                    <i class="fa-regular fa-image fa-3x mb-3 text-secondary"></i>
                                                    <p class="mb-0">No slides active in this category.</p>
                                                </div>
                                            <?php else: ?>
                                                <!-- The Slick Slider element -->
                                                <div class="slick-slider-desktop" id="slick-desktop-<?php echo $cat['id']; ?>">
                                                    <?php foreach ($catSlides as $slide): ?>
                                                        <div class="slide-item-desktop" 
                                                             data-image="uploads/<?php echo Helper::escape($slide['image']); ?>">
                                                            
                                                            <?php if (!empty($slide['badge'])): ?>
                                                                <span class="badge bg-primary-subtle text-primary badge-pill text-uppercase mb-3 px-3 py-2 fw-semibold">
                                                                    <?php echo Helper::escape($slide['badge']); ?>
                                                                </span>
                                                            <?php endif; ?>
                                                            
                                                            <h2 class="slide-title fw-bold mt-2 mb-3 text-dark">
                                                                <?php echo Helper::escape($slide['title']); ?>
                                                            </h2>
                                                            
                                                            <p class="slide-description text-muted lead mb-4">
                                                                <?php echo Helper::escape($slide['description']); ?>
                                                            </p>
                                                            
                                                            <?php if (!empty($slide['button_text'])): ?>
                                                                <a href="<?php echo Helper::escape($slide['button_link'] ?? '#'); ?>" class="btn btn-primary slide-cta-btn rounded-pill px-4 py-2 fw-semibold">
                                                                    <?php echo Helper::escape($slide['button_text']); ?> <i class="fa-solid fa-arrow-right ms-1"></i>
                                                                </a>
                                                            <?php endif; ?>
                                                            
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                                
                                                <!-- Navigation Controls Anchor -->
                                                <div class="slider-controls-wrapper d-flex align-items-center mt-4">
                                                    <button class="slider-arrow-btn prev-btn-desktop me-2" id="prev-desktop-<?php echo $cat['id']; ?>">
                                                        <img src="uploads/minus-01.svg" class="arrow-svg" alt="-">
                                                    </button>
                                                    <button class="slider-arrow-btn next-btn-desktop" id="next-desktop-<?php echo $cat['id']; ?>">
                                                        <img src="uploads/plus-01.svg" class="arrow-svg" alt="+">
                                                    </button>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <!-- Column 3: Right Column (Image Panel) -->
                                    <div class="col-md-5 d-flex align-items-center justify-content-center">
                                        <div class="image-panel-container w-100">
                                            <div class="ratio ratio-1x1 square-image-wrapper shadow">
                                                <?php 
                                                $firstSlideImage = !empty($catSlides) ? 'uploads/' . $catSlides[0]['image'] : 'assets/images/placeholder.png';
                                                ?>
                                                <img src="<?php echo Helper::escape($firstSlideImage); ?>" 
                                                     alt="Active Slide Preview" 
                                                     class="sync-slide-image rounded-4 img-fluid" 
                                                     id="image-sync-<?php echo $cat['id']; ?>">
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <?php $isFirst = false; ?>
                        <?php endforeach; ?>
                    </div>
                </div>

            </div>
        </div>

        <!-- ========================================== -->
        <!-- MOBILE & TABLET VIEW (Accordion Layout)    -->
        <!-- ========================================== -->
        <div class="d-block d-md-none">
            <div class="accordion mobile-category-accordion" id="mobileCategoryAccordion">
                <?php $isFirst = true; ?>
                <?php foreach ($categories as $cat): ?>
                    <?php $catSlides = $categorySlides[$cat['id']] ?? []; ?>
                    
                    <div class="accordion-item mb-3 border-0 rounded-4 shadow-sm overflow-hidden">
                        <h2 class="accordion-header" id="heading-cat-<?php echo $cat['id']; ?>">
                            <button class="accordion-button <?php echo $isFirst ? '' : 'collapsed'; ?> d-flex align-items-center" 
                                    type="button" 
                                    data-bs-toggle="collapse" 
                                    data-bs-target="#collapse-cat-<?php echo $cat['id']; ?>" 
                                    aria-expanded="<?php echo $isFirst ? 'true' : 'false'; ?>" 
                                    aria-controls="collapse-cat-<?php echo $cat['id']; ?>">
                                
                                <?php if (!empty($cat['icon'])): ?>
                                    <img src="uploads/<?php echo Helper::escape($cat['icon']); ?>" alt="" class="cat-accordion-icon me-3">
                                <?php else: ?>
                                    <div class="cat-accordion-icon d-flex align-items-center justify-content-center me-3 text-muted">
                                        <i class="fa-solid fa-table-cells-large"></i>
                                    </div>
                                <?php endif; ?>
                                
                                <span class="fw-bold"><?php echo Helper::escape($cat['title']); ?></span>
                            </button>
                        </h2>
                        
                        <div id="collapse-cat-<?php echo $cat['id']; ?>" 
                             class="accordion-collapse collapse <?php echo $isFirst ? 'show' : ''; ?>" 
                             aria-labelledby="heading-cat-<?php echo $cat['id']; ?>" 
                             data-bs-parent="#mobileCategoryAccordion">
                            
                            <div class="accordion-body p-0">
                                <?php if (empty($catSlides)): ?>
                                    <div class="text-center py-4 text-muted">No slides in this category.</div>
                                <?php else: ?>
                                    <!-- Mobile Slider Container -->
                                    <div class="slick-slider-mobile" id="slick-mobile-<?php echo $cat['id']; ?>">
                                        <?php foreach ($catSlides as $slide): ?>
                                            <div class="slide-item-mobile position-relative" 
                                                 style="background-image: linear-gradient(180deg, rgba(0, 0, 0, 0.2) 0%, rgba(0, 0, 0, 0.8) 100%), url('uploads/<?php echo Helper::escape($slide['image']); ?>');">
                                                
                                                <div class="mobile-slide-content p-4 text-white">
                                                    <?php if (!empty($slide['badge'])): ?>
                                                        <span class="badge bg-primary text-uppercase mb-2">
                                                            <?php echo Helper::escape($slide['badge']); ?>
                                                        </span>
                                                    <?php endif; ?>
                                                    
                                                    <h3 class="fw-bold"><?php echo Helper::escape($slide['title']); ?></h3>
                                                    <p class="small text-white-50"><?php echo Helper::escape($slide['description']); ?></p>
                                                    
                                                    <?php if (!empty($slide['button_text'])): ?>
                                                        <a href="<?php echo Helper::escape($slide['button_link'] ?? '#'); ?>" class="btn btn-primary btn-sm rounded-pill mt-2">
                                                            <?php echo Helper::escape($slide['button_text']); ?> <i class="fa-solid fa-arrow-right ms-1"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                </div>
                                                
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php $isFirst = false; ?>
                <?php endforeach; ?>
            </div>
        </div>

    </main>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Slick Slider JS -->
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
    <!-- Custom Application JS -->
    <script src="assets/js/app.js"></script>
</body>
</html>
