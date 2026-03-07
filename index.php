<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tab Slides in Action</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&family=Titillium+Web:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">

    <style>
        /* =============================================
           STYLE GUIDE VARIABLES
        ============================================= */
        :root {
            --brand-primary:   #c4351e;
            --brand-secondary: #11324d;
            --brand-fourth:    #64b4c8;
            --gray:            #696969;
            --gray-light:      #adadad;
            --gray-lighter:    #d4d3d8;
            --gray-white:      #f6f6f6;
            --brand-white:     #ffffff;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Open Sans', sans-serif;
            background: var(--brand-secondary);
            color: var(--brand-white);
        }

        /* =============================================
           SECTION WRAPPER
        ============================================= */
        .dla-section {
            background: var(--brand-secondary);
            padding: 60px 0 0;
        }

        .dla-section .section-title {
            font-family: 'Titillium Web', sans-serif;
            font-size: 40px;
            font-weight: 700;
            color: var(--brand-white);
            text-align: center;
            margin-bottom: 16px;
            line-height: 1.2;
        }

        .dla-section .section-desc {
            font-size: 16px;
            color: var(--gray-light);
            text-align: center;
            max-width: 600px;
            margin: 0 auto 40px;
            line-height: 1.625;
        }

        /* =============================================
           THREE-COLUMN LAYOUT
        ============================================= */
        .dla-columns {
            display: flex;
            align-items: stretch;
            width: 100%;
        }

        /* ---- Column 1: Tabs ---- */
        .col-tabs {
            width: 30%;
            background: var(--gray-white);
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            position: relative;
        }

        .tab-item {
            display: flex;
            align-items: center;
            gap: 16px;
            background: var(--brand-white);
            border: none;
            border-radius: 6px;
            padding: 18px 20px;
            cursor: pointer;
            transition: all 0.25s ease;
            width: 100%;
            text-align: left;
            box-shadow: 0 1px 4px rgba(0,0,0,0.08);
            position: relative;
        }

        .tab-item:hover {
            box-shadow: 0 3px 10px rgba(0,0,0,0.14);
        }

        .tab-item.active {
            box-shadow: 0 3px 14px rgba(0,0,0,0.18);
        }

        /* Arrow indicator on active tab */
        .tab-item.active::after {
            content: '';
            position: absolute;
            right: -14px;
            top: 50%;
            transform: translateY(-50%);
            width: 0; height: 0;
            border-top: 14px solid transparent;
            border-bottom: 14px solid transparent;
            border-left: 14px solid var(--brand-fourth);
            z-index: 10;
        }

        .tab-item .tab-icon {
            width: 48px;
            height: 48px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .tab-item .tab-name {
            font-family: 'Titillium Web', sans-serif;
            font-size: 20px;
            font-weight: 600;
            color: #2e3439;
        }

        /* ---- Column 2: Slider ---- */
        .col-slider {
            width: 38%;
            background: var(--brand-fourth);
            position: relative;
            overflow: hidden;
            min-height: 400px;
        }

        .slider-wrapper {
            position: relative;
            width: 100%;
            height: 100%;
        }

        .slide-panel {
            display: none;
            flex-direction: column;
            justify-content: center;
            padding: 48px 40px 80px;
            height: 100%;
            min-height: 400px;
            position: relative;
        }

        .slide-panel.active {
            display: flex;
        }

        .slide-tag {
            display: inline-block;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1.5px;
            color: rgba(255,255,255,0.85);
            border: 1px solid rgba(255,255,255,0.6);
            padding: 4px 12px;
            border-radius: 3px;
            text-transform: uppercase;
            margin-bottom: 22px;
            width: fit-content;
        }

        .slide-title {
            font-family: 'Titillium Web', sans-serif;
            font-size: 26px;
            font-weight: 700;
            color: var(--brand-white);
            line-height: 1.35;
            margin-bottom: 28px;
        }

        .slide-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 15px;
            font-weight: 700;
            color: var(--brand-white);
            text-decoration: none;
            letter-spacing: 0.5px;
            transition: gap 0.2s;
        }

        .slide-link:hover { gap: 14px; color: var(--brand-white); }

        .slide-link img { width: 20px; }

        /* Slider dots */
        .slider-dots {
            position: absolute;
            bottom: 28px;
            left: 40px;
            display: flex;
            gap: 10px;
        }

        .dot {
            width: 12px; height: 12px;
            border-radius: 50%;
            background: rgba(255,255,255,0.45);
            cursor: pointer;
            border: none;
            transition: background 0.2s;
        }

        .dot.active { background: var(--brand-white); }

        /* Slider prev/next (hidden — controls via dots) */
        .slider-controls {
            position: absolute;
            bottom: 18px;
            right: 20px;
            display: flex;
            gap: 8px;
        }

        .slider-btn {
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
            width: 32px; height: 32px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s;
        }

        .slider-btn:hover { background: rgba(255,255,255,0.4); }

        /* ---- Column 3: Image ---- */
        .col-image {
            width: 32%;
            position: relative;
            overflow: hidden;
        }

        .col-image img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: opacity 0.4s ease;
        }

        .col-image img.hidden {
            opacity: 0;
        }

        /* =============================================
           MOBILE: Accordion layout
        ============================================= */
        @media (max-width: 767px) {
            .dla-section { padding: 40px 0 0; }

            .dla-section .section-title { font-size: 30px; }

            .dla-columns { flex-direction: column; }

            /* Hide desktop columns */
            .col-tabs, .col-image { display: none; }

            .col-slider { width: 100%; display: none; }

            /* Mobile accordion */
            .mobile-accordion { display: block; width: 100%; }

            .accordion-item-dla {
                background: var(--brand-white);
                border-bottom: 1px solid var(--gray-lighter);
            }

            .accordion-header-dla {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 16px;
                padding: 18px 20px;
                cursor: pointer;
                background: var(--brand-white);
            }

            .accordion-header-left {
                display: flex;
                align-items: center;
                gap: 14px;
            }

            .accordion-header-dla .tab-icon {
                width: 44px; height: 44px;
                object-fit: contain;
            }

            .accordion-header-dla .tab-name {
                font-family: 'Titillium Web', sans-serif;
                font-size: 18px;
                font-weight: 600;
                color: #2e3439;
            }

            .accordion-toggle-icon {
                width: 28px; height: 28px;
                flex-shrink: 0;
            }

            .accordion-body-dla {
                display: none;
                overflow: hidden;
            }

            .accordion-body-dla.open { display: block; }

            /* Mobile slider inside accordion */
            .mobile-slide-wrapper {
                position: relative;
                overflow: hidden;
            }

            .mobile-slide {
                display: none;
                position: relative;
                min-height: 280px;
                padding: 36px 24px 70px;
                background: var(--brand-fourth);
                flex-direction: column;
                justify-content: center;
            }

            .mobile-slide.active { display: flex; }

            /* Background image behind content */
            .mobile-slide::before {
                content: '';
                position: absolute;
                inset: 0;
                background-size: cover;
                background-position: center;
                opacity: 0.18;
            }

            .mobile-slide .slide-content {
                position: relative;
                z-index: 1;
            }

            .mobile-slide .slide-tag { margin-bottom: 16px; font-size: 10px; }
            .mobile-slide .slide-title { font-size: 22px; margin-bottom: 20px; }
        }

        @media (min-width: 768px) {
            .mobile-accordion { display: none !important; }
        }

        /* =============================================
           LOADING SKELETON
        ============================================= */
        .skeleton {
            background: linear-gradient(90deg, rgba(255,255,255,0.05) 25%, rgba(255,255,255,0.12) 50%, rgba(255,255,255,0.05) 75%);
            background-size: 400% 100%;
            animation: shimmer 1.4s infinite;
            border-radius: 4px;
        }

        @keyframes shimmer {
            0%   { background-position: 100% 0; }
            100% { background-position: -100% 0; }
        }

        .loading-placeholder {
            height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(255,255,255,0.4);
            font-size: 15px;
        }
    </style>
</head>
<body>

<?php
require_once 'php/config.php';
$conn = getDBConnection();

// Fetch all categories with slides
$categories = [];
$catRes = $conn->query("SELECT * FROM categories WHERE is_active=1 ORDER BY sort_order ASC");
while ($cat = $catRes->fetch_assoc()) {
    $cid = (int)$cat['id'];
    $slideRes = $conn->query("SELECT * FROM slides WHERE category_id=$cid AND is_active=1 ORDER BY sort_order ASC");
    $cat['slides'] = [];
    while ($s = $slideRes->fetch_assoc()) {
        $cat['slides'][] = $s;
    }
    $categories[] = $cat;
}
$conn->close();
?>

<!-- ============================
     SECTION
     ============================ -->
<section class="dla-section">
    <div class="container-fluid px-0">
        <div class="text-center px-3">
            <h2 class="section-title">DelphianLogic in Action</h2>
            <p class="section-desc">Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo</p>
        </div>

        <!-- ==================
             DESKTOP: 3 Columns
             ================== -->
        <div class="dla-columns" id="desktopLayout">

            <!-- Column 1: Category Tabs -->
            <div class="col-tabs" id="colTabs">
                <?php foreach ($categories as $i => $cat): ?>
                <button
                    class="tab-item <?= $i === 0 ? 'active' : '' ?>"
                    data-cat-index="<?= $i ?>"
                    onclick="switchCategory(<?= $i ?>)"
                >
                    <img
                        src="<?= htmlspecialchars($cat['icon_path']) ?>"
                        alt="<?= htmlspecialchars($cat['name']) ?>"
                        class="tab-icon"
                    >
                    <span class="tab-name"><?= htmlspecialchars($cat['name']) ?></span>
                </button>
                <?php endforeach; ?>
            </div>

            <!-- Column 2: Slider -->
            <div class="col-slider" id="colSlider">
                <?php foreach ($categories as $i => $cat): ?>
                <div
                    class="slider-wrapper cat-slider <?= $i === 0 ? 'active' : '' ?>"
                    data-cat-index="<?= $i ?>"
                    style="<?= $i !== 0 ? 'display:none;' : '' ?>"
                >
                    <?php foreach ($cat['slides'] as $j => $slide): ?>
                    <div class="slide-panel <?= $j === 0 ? 'active' : '' ?>" data-slide-index="<?= $j ?>">
                        <?php if ($slide['tag_label']): ?>
                        <span class="slide-tag"><?= htmlspecialchars($slide['tag_label']) ?></span>
                        <?php endif; ?>
                        <h3 class="slide-title"><?= htmlspecialchars($slide['title']) ?></h3>
                        <a href="<?= htmlspecialchars($slide['learn_more_url']) ?>" class="slide-link">
                            Learn More
                            <img src="assets/arrow-right.svg" alt="→">
                        </a>
                    </div>
                    <?php endforeach; ?>

                    <!-- Dots -->
                    <div class="slider-dots">
                        <?php foreach ($cat['slides'] as $j => $slide): ?>
                        <button
                            class="dot <?= $j === 0 ? 'active' : '' ?>"
                            data-slide="<?= $j ?>"
                            onclick="goToSlide(<?= $i ?>, <?= $j ?>)"
                        ></button>
                        <?php endforeach; ?>
                    </div>

                    <!-- Prev / Next controls -->
                    <div class="slider-controls">
                        <button class="slider-btn" onclick="prevSlide(<?= $i ?>)">&#8249;</button>
                        <button class="slider-btn" onclick="nextSlide(<?= $i ?>)">&#8250;</button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Column 3: Image -->
            <div class="col-image" id="colImage">
                <?php
                // Pre-render all images for all slides across all categories
                $allImages = [];
                foreach ($categories as $i => $cat) {
                    foreach ($cat['slides'] as $j => $slide) {
                        $allImages[] = ['cat' => $i, 'slide' => $j, 'src' => $slide['image_path']];
                    }
                }
                ?>
                <?php foreach ($allImages as $k => $img): ?>
                <img
                    src="<?= htmlspecialchars($img['src']) ?>"
                    alt="Slide image"
                    class="<?= $k === 0 ? '' : 'hidden' ?>"
                    data-cat="<?= $img['cat'] ?>"
                    data-slide="<?= $img['slide'] ?>"
                    id="img-<?= $img['cat'] ?>-<?= $img['slide'] ?>"
                >
                <?php endforeach; ?>
            </div>

        </div><!-- /.dla-columns -->

        <!-- ==================
             MOBILE: Accordion
             ================== -->
        <div class="mobile-accordion" id="mobileAccordion">
            <?php foreach ($categories as $i => $cat): ?>
            <div class="accordion-item-dla" id="acc-item-<?= $i ?>">
                <div
                    class="accordion-header-dla"
                    onclick="toggleAccordion(<?= $i ?>)"
                >
                    <div class="accordion-header-left">
                        <img
                            src="<?= htmlspecialchars($cat['icon_path']) ?>"
                            alt="<?= htmlspecialchars($cat['name']) ?>"
                            class="tab-icon"
                        >
                        <span class="tab-name"><?= htmlspecialchars($cat['name']) ?></span>
                    </div>
                    <img
                        src="<?= $i === 0 ? 'assets/minus-01.svg' : 'assets/plus-01.svg' ?>"
                        alt="toggle"
                        class="accordion-toggle-icon"
                        id="acc-icon-<?= $i ?>"
                    >
                </div>

                <div class="accordion-body-dla <?= $i === 0 ? 'open' : '' ?>" id="acc-body-<?= $i ?>">
                    <div class="mobile-slide-wrapper">
                        <?php foreach ($cat['slides'] as $j => $slide): ?>
                        <div
                            class="mobile-slide <?= $j === 0 ? 'active' : '' ?>"
                            data-mobile-cat="<?= $i ?>"
                            data-mobile-slide="<?= $j ?>"
                            style="--bg-img: url('<?= htmlspecialchars($slide['image_path']) ?>')"
                        >
                            <div class="slide-content">
                                <?php if ($slide['tag_label']): ?>
                                <span class="slide-tag"><?= htmlspecialchars($slide['tag_label']) ?></span>
                                <?php endif; ?>
                                <h3 class="slide-title"><?= htmlspecialchars($slide['title']) ?></h3>
                                <a href="<?= htmlspecialchars($slide['learn_more_url']) ?>" class="slide-link">
                                    Learn More
                                    <img src="assets/arrow-right.svg" alt="→">
                                </a>
                            </div>
                        </div>
                        <?php endforeach; ?>

                        <!-- Mobile dots -->
                        <div class="slider-dots">
                            <?php foreach ($cat['slides'] as $j => $slide): ?>
                            <button
                                class="dot <?= $j === 0 ? 'active' : '' ?>"
                                onclick="goToMobileSlide(<?= $i ?>, <?= $j ?>)"
                            ></button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div><!-- /.mobile-accordion -->

    </div>
</section>

<!-- Embed category/slide data as JSON for JS -->
<script>
    const DLA_DATA = <?= json_encode($categories) ?>;
</script>

<!-- jQuery + Bootstrap JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>

<script>
/* ============================================
   STATE
   ============================================ */
let currentCat = 0;
const currentSlide = {};  // { catIndex: slideIndex }
DLA_DATA.forEach((_, i) => currentSlide[i] = 0);

/* ============================================
   DESKTOP: Switch Category (Tab click)
   ============================================ */
function switchCategory(catIndex) {
    if (catIndex === currentCat) return;

    // Update tab active state
    document.querySelectorAll('.tab-item').forEach(t => t.classList.remove('active'));
    document.querySelector(`.tab-item[data-cat-index="${catIndex}"]`).classList.add('active');

    // Hide old slider, show new
    document.querySelectorAll('.cat-slider').forEach(s => {
        s.style.display = 'none';
        s.classList.remove('active');
    });
    const newSlider = document.querySelector(`.cat-slider[data-cat-index="${catIndex}"]`);
    newSlider.style.display = 'block';
    newSlider.classList.add('active');

    currentCat = catIndex;

    // Update image to match current slide of new category
    updateImage(catIndex, currentSlide[catIndex]);
}

/* ============================================
   DESKTOP: Navigate slides
   ============================================ */
function goToSlide(catIndex, slideIndex) {
    const slider = document.querySelector(`.cat-slider[data-cat-index="${catIndex}"]`);
    if (!slider) return;

    const slides = slider.querySelectorAll('.slide-panel');
    const dots   = slider.querySelectorAll('.dot');

    slides.forEach(s => s.classList.remove('active'));
    dots.forEach(d => d.classList.remove('active'));

    slides[slideIndex].classList.add('active');
    dots[slideIndex].classList.add('active');

    currentSlide[catIndex] = slideIndex;
    updateImage(catIndex, slideIndex);
}

function nextSlide(catIndex) {
    const total = DLA_DATA[catIndex].slides.length;
    const next  = (currentSlide[catIndex] + 1) % total;
    goToSlide(catIndex, next);
}

function prevSlide(catIndex) {
    const total = DLA_DATA[catIndex].slides.length;
    const prev  = (currentSlide[catIndex] - 1 + total) % total;
    goToSlide(catIndex, prev);
}

/* ============================================
   DESKTOP: Update Column 3 Image
   ============================================ */
function updateImage(catIndex, slideIndex) {
    // Hide all images
    document.querySelectorAll('#colImage img').forEach(img => img.classList.add('hidden'));
    // Show correct one
    const target = document.getElementById(`img-${catIndex}-${slideIndex}`);
    if (target) target.classList.remove('hidden');
}

/* ============================================
   MOBILE: Accordion toggle
   ============================================ */
let openAccordion = 0;

function toggleAccordion(index) {
    const body     = document.getElementById(`acc-body-${index}`);
    const icon     = document.getElementById(`acc-icon-${index}`);
    const isOpen   = body.classList.contains('open');

    // Close all
    document.querySelectorAll('.accordion-body-dla').forEach(b => b.classList.remove('open'));
    document.querySelectorAll('.accordion-toggle-icon').forEach(ic => {
        ic.src = 'assets/plus-01.svg';
    });

    if (!isOpen) {
        body.classList.add('open');
        icon.src = 'assets/minus-01.svg';
        openAccordion = index;
    }
}

/* ============================================
   MOBILE: Navigate slides inside accordion
   ============================================ */
function goToMobileSlide(catIndex, slideIndex) {
    const body   = document.getElementById(`acc-body-${catIndex}`);
    const slides = body.querySelectorAll('.mobile-slide');
    const dots   = body.querySelectorAll('.dot');

    slides.forEach(s => s.classList.remove('active'));
    dots.forEach(d => d.classList.remove('active'));

    slides[slideIndex].classList.add('active');
    dots[slideIndex].classList.add('active');
    currentSlide[catIndex] = slideIndex;
}

/* ============================================
   Auto-advance slider (desktop) every 5s
   ============================================ */
setInterval(() => {
    if (window.innerWidth >= 768) {
        nextSlide(currentCat);
    }
}, 5000);

/* ============================================
   Apply background image on mobile slides
   ============================================ */
document.querySelectorAll('.mobile-slide').forEach(slide => {
    const bg = slide.style.getPropertyValue('--bg-img');
    if (bg) {
        slide.style.backgroundImage = bg;
        slide.style.backgroundSize = 'cover';
        slide.style.backgroundPosition = 'center';
    }
});
</script>
</body>
</html>
