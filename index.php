<?php
require_once 'db.php';

try {
    $tabs = getAllTabs();
    
    $slidesMap = [];
    foreach ($tabs as $tab) {
        $slidesMap[$tab['id']] = getSlidesForTab($tab['id']);
    }
} catch (Exception $e) {
    die("Error loading page: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DelphianLogic in Action</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="index.css" rel="stylesheet">
    <style>
        .admin-btn-floating {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            background-color: var(--brand-primary);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: var(--br-3);
            font-family: var(--font-heading);
            font-weight: 600;
            text-decoration: none;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
            transition: all 0.3s ease;
        }
        .admin-btn-floating:hover {
            background-color: #a82e1a;
            color: white;
            transform: scale(1.05);
        }
    </style>
</head>
<body>

    <a href="admin.php" class="admin-btn-floating">Admin Panel</a>

    <section class="delphian-section">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center text-white">
                    <h2 class="section-title">DelphianLogic in Action</h2>
                    <p class="section-subtitle">Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo</p>
                </div>
            </div>

            <div class="row d-none d-md-flex align-items-stretch">
                <div class="col-md-4 col-lg-3">
                    <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                        <?php foreach ($tabs as $index => $tab): ?>
                            <button class="nav-link <?php echo $index === 0 ? 'active' : ''; ?>" 
                                    id="tab-btn-<?php echo $tab['id']; ?>" 
                                    data-bs-toggle="pill" 
                                    data-bs-target="#tab-pane-<?php echo $tab['id']; ?>" 
                                    type="button" 
                                    role="tab" 
                                    aria-controls="tab-pane-<?php echo $tab['id']; ?>" 
                                    aria-selected="<?php echo $index === 0 ? 'true' : 'false'; ?>">
                                <img src="<?php echo htmlspecialchars($tab['icon']); ?>" class="tab-icon" alt="">
                                <span class="tab-title"><?php echo htmlspecialchars($tab['title']); ?></span>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="col-md-8 col-lg-9">
                    <div class="tab-content" id="v-pills-tabContent">
                        <?php foreach ($tabs as $index => $tab): ?>
                            <?php 
                            $slides = $slidesMap[$tab['id']]; 
                            $hasSlides = !empty($slides);
                            ?>
                            <div class="tab-pane fade <?php echo $index === 0 ? 'show active' : ''; ?>" 
                                 id="tab-pane-<?php echo $tab['id']; ?>" 
                                 role="tabpanel" 
                                 aria-labelledby="tab-btn-<?php echo $tab['id']; ?>">
                                
                                <div class="row g-0 h-100 align-items-stretch">
                                    <?php if ($hasSlides): ?>
                                        <div class="col-md-6">
                                            <div id="carousel-text-<?php echo $tab['id']; ?>" class="carousel slide h-100" data-bs-ride="false" data-bs-interval="false">
                                                <div class="carousel-inner h-100">
                                                    <?php foreach ($slides as $slideIndex => $slide): ?>
                                                        <div class="carousel-item h-100 <?php echo $slideIndex === 0 ? 'active' : ''; ?>">
                                                            <div class="slider-text-column">
                                                                <div class="badge-category"><?php echo htmlspecialchars($slide['pre_header']); ?></div>
                                                                <h3 class="slide-title"><?php echo htmlspecialchars($slide['title']); ?></h3>
                                                                <a href="<?php echo htmlspecialchars($slide['link_url']); ?>" class="slide-link">
                                                                    Learn More 
                                                                    <img src="uploads/arrow-right.svg" alt="Arrow">
                                                                </a>
                                                            </div>
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                                
                                                <div class="carousel-controls">
                                                    <button class="carousel-control-prev" type="button" data-bs-target="#carousel-text-<?php echo $tab['id']; ?>" data-bs-slide="prev">
                                                        <img src="uploads/arrow-right.svg" style="transform: rotate(180deg);" alt="Prev">
                                                    </button>
                                                    
                                                    <div class="carousel-indicators-custom">
                                                        <?php foreach ($slides as $slideIndex => $slide): ?>
                                                            <button class="dot <?php echo $slideIndex === 0 ? 'active' : ''; ?>" 
                                                                    data-bs-target="#carousel-text-<?php echo $tab['id']; ?>" 
                                                                    data-bs-slide-to="<?php echo $slideIndex; ?>">
                                                            </button>
                                                        <?php endforeach; ?>
                                                    </div>
                                                    
                                                    <button class="carousel-control-next" type="button" data-bs-target="#carousel-text-<?php echo $tab['id']; ?>" data-bs-slide="next">
                                                        <img src="uploads/arrow-right.svg" alt="Next">
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div id="carousel-img-<?php echo $tab['id']; ?>" class="carousel slide h-100" data-bs-ride="false" data-bs-interval="false">
                                                <div class="carousel-inner h-100">
                                                    <?php foreach ($slides as $slideIndex => $slide): ?>
                                                        <div class="carousel-item h-100 <?php echo $slideIndex === 0 ? 'active' : ''; ?>">
                                                            <div class="slider-image-column">
                                                                <div class="slider-image-wrapper">
                                                                    <img src="<?php echo htmlspecialchars($slide['image']); ?>" class="slider-img" alt="Slide Image">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <div class="col-12">
                                            <div class="slider-text-column text-center">
                                                <h3 class="slide-title">No slides found for this tab.</h3>
                                                <p>Go to the Admin Panel to add slide content.</p>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>

                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="row d-block d-md-none">
                <div class="col-12">
                    <div class="accordion" id="mobileAccordion">
                        <?php foreach ($tabs as $index => $tab): ?>
                            <?php 
                            $slides = $slidesMap[$tab['id']]; 
                            $hasSlides = !empty($slides);
                            ?>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="heading-<?php echo $tab['id']; ?>">
                                    <button class="accordion-button <?php echo $index === 0 ? '' : 'collapsed'; ?>" 
                                            type="button" 
                                            data-bs-toggle="collapse" 
                                            data-bs-target="#collapse-<?php echo $tab['id']; ?>" 
                                            aria-expanded="<?php echo $index === 0 ? 'true' : 'false'; ?>" 
                                            aria-controls="collapse-<?php echo $tab['id']; ?>">
                                        <img src="<?php echo htmlspecialchars($tab['icon']); ?>" class="tab-icon" alt="">
                                        <span class="tab-title"><?php echo htmlspecialchars($tab['title']); ?></span>
                                        <span class="accordion-icon-toggle"></span>
                                    </button>
                                </h2>
                                
                                <div id="collapse-<?php echo $tab['id']; ?>" 
                                     class="accordion-collapse collapse <?php echo $index === 0 ? 'show' : ''; ?>" 
                                     aria-labelledby="heading-<?php echo $tab['id']; ?>" 
                                     data-bs-parent="#mobileAccordion">
                                    <div class="accordion-body p-0">
                                        <?php if ($hasSlides): ?>
                                            <div id="mobile-carousel-<?php echo $tab['id']; ?>" class="carousel slide mobile-slider" data-bs-ride="false" data-bs-interval="false">
                                                <div class="carousel-inner">
                                                    <?php foreach ($slides as $slideIndex => $slide): ?>
                                                        <div class="carousel-item <?php echo $slideIndex === 0 ? 'active' : ''; ?>">
                                                            <div class="mobile-slide-item" style="background-image: url('<?php echo htmlspecialchars($slide['image']); ?>');">
                                                                <div class="mobile-slide-overlay"></div>
                                                                <div class="mobile-slide-content">
                                                                    <div class="badge-category"><?php echo htmlspecialchars($slide['pre_header']); ?></div>
                                                                    <h3 class="slide-title"><?php echo htmlspecialchars($slide['title']); ?></h3>
                                                                    <a href="<?php echo htmlspecialchars($slide['link_url']); ?>" class="slide-link">
                                                                        Learn More 
                                                                        <img src="uploads/arrow-right.svg" alt="Arrow">
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                                
                                                <div class="carousel-controls">
                                                    <button class="carousel-control-prev" type="button" data-bs-target="#mobile-carousel-<?php echo $tab['id']; ?>" data-bs-slide="prev">
                                                        <img src="uploads/arrow-right.svg" style="transform: rotate(180deg);" alt="Prev">
                                                    </button>
                                                    
                                                    <div class="carousel-indicators-custom">
                                                        <?php foreach ($slides as $slideIndex => $slide): ?>
                                                            <button class="dot <?php echo $slideIndex === 0 ? 'active' : ''; ?>" 
                                                                    data-bs-target="#mobile-carousel-<?php echo $tab['id']; ?>" 
                                                                    data-bs-slide-to="<?php echo $slideIndex; ?>">
                                                            </button>
                                                        <?php endforeach; ?>
                                                    </div>
                                                    
                                                    <button class="carousel-control-next" type="button" data-bs-target="#mobile-carousel-<?php echo $tab['id']; ?>" data-bs-slide="next">
                                                        <img src="uploads/arrow-right.svg" alt="Next">
                                                    </button>
                                                </div>
                                            </div>
                                        <?php else: ?>
                                            <div class="mobile-slide-item text-center justify-content-center bg-dark text-white">
                                                <h3 class="slide-title">No slides found for this tab.</h3>
                                                <p>Go to the Admin Panel to add slide content.</p>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    $(document).ready(function() {
        $('.carousel').on('slide.bs.carousel', function(e) {
            var targetId = $(this).attr('id');
            var slideIndex = e.to;
            
            if (targetId.startsWith('carousel-text-')) {
                var tabId = targetId.replace('carousel-text-', '');
                var imgCarouselId = '#carousel-img-' + tabId;
                
                var imgCarousel = bootstrap.Carousel.getOrCreateInstance($(imgCarouselId)[0]);
                imgCarousel.to(slideIndex);
                
                var container = $(this).closest('.carousel');
                container.find('.carousel-indicators-custom .dot').removeClass('active');
                container.find('.carousel-indicators-custom .dot').eq(slideIndex).addClass('active');
            }
            
            if (targetId.startsWith('mobile-carousel-')) {
                var container = $(this);
                container.find('.carousel-indicators-custom .dot').removeClass('active');
                container.find('.carousel-indicators-custom .dot').eq(slideIndex).addClass('active');
            }
        });

        $('.carousel-indicators-custom .dot').on('click', function(e) {
            e.stopPropagation();
            var targetCarouselId = $(this).attr('data-bs-target');
            var slideTo = parseInt($(this).attr('data-bs-slide-to'));
            
            var targetCarousel = bootstrap.Carousel.getOrCreateInstance($(targetCarouselId)[0]);
            targetCarousel.to(slideTo);
        });

        $('button[data-bs-toggle="pill"]').on('shown.bs.tab', function (e) {
            var targetPaneId = $(e.target).attr('data-bs-target');
            var textCarouselEl = $(targetPaneId).find('.carousel[id^="carousel-text-"]');
            var imgCarouselEl = $(targetPaneId).find('.carousel[id^="carousel-img-"]');
            
            if (textCarouselEl.length) {
                var textCarousel = bootstrap.Carousel.getOrCreateInstance(textCarouselEl[0]);
                textCarousel.to(0);
            }
            if (imgCarouselEl.length) {
                var imgCarousel = bootstrap.Carousel.getOrCreateInstance(imgCarouselEl[0]);
                imgCarousel.to(0);
            }
        });

        $('.accordion').on('shown.bs.collapse', function (e) {
            var mobileCarouselEl = $(e.target).find('.carousel[id^="mobile-carousel-"]');
            if (mobileCarouselEl.length) {
                var mobileCarousel = bootstrap.Carousel.getOrCreateInstance(mobileCarouselEl[0]);
                mobileCarousel.to(0);
            }
        });
    });
    </script>
</body>
</html>
