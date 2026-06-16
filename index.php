<?php
/**
 * Public page — renders the "DelphianLogic in Action" section.
 * Content is fetched from the PHP/MySQL API (api/?resource=content) by jQuery
 * and rendered into the web (tabs + synced slider) and mobile (accordion) views.
 */
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>DelphianLogic in Action</title>

  <!-- Bootstrap 5 -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
    crossorigin="anonymous">

  <!-- Titillium Web (headings) + Open Sans (body) per the styleguide -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&family=Titillium+Web:wght@400;600;700;900&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

  <section class="dl-section">
    <div class="container">

      <header class="dl-header text-center">
        <span class="dl-kicker">Our Capabilities</span>
        <h2 class="dl-title">DelphianLogic in Action</h2>
        <p class="dl-subtitle">Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo</p>
      </header>

      <!-- Loading / error states -->
      <div id="dl-status" class="dl-status" role="status" aria-live="polite">
        <div class="spinner-border text-light" role="status" aria-hidden="true"></div>
        <span class="ms-2">Loading content…</span>
      </div>

      <!-- ============ WEB VIEW (>= lg) ============ -->
      <div id="dl-web" class="dl-web d-none">
        <div class="dl-grid">
          <!-- Column 1: tabs -->
          <nav class="dl-tabs" id="dl-tabs" role="tablist" aria-label="Categories"></nav>

          <!-- Column 2: slider (content + controls) -->
          <div class="dl-slider" id="dl-slider" aria-live="polite">
            <div class="dl-slide-body">
              <span class="dl-eyebrow" id="dl-eyebrow"></span>
              <h3 class="dl-slide-title" id="dl-slide-title"></h3>
              <a class="dl-learn-more" id="dl-learn-more" href="#">
                <span>Learn More</span>
                <img src="assets/images/arrow-right.svg" alt="" aria-hidden="true">
              </a>
            </div>
            <div class="dl-controls">
              <button type="button" class="dl-arrow dl-prev" aria-label="Previous slide">&#8249;</button>
              <div class="dl-dots" id="dl-dots" role="tablist" aria-label="Slides"></div>
              <button type="button" class="dl-arrow dl-next" aria-label="Next slide">&#8250;</button>
              <span class="dl-counter" id="dl-counter" aria-hidden="true"></span>
            </div>
            <div class="dl-progress" aria-hidden="true"><span class="dl-progress-bar" id="dl-progress-bar"></span></div>
          </div>

          <!-- Column 3: synced 1:1 image (two layers for crossfade) -->
          <div class="dl-figure" id="dl-figure">
            <img src="" alt="" id="dl-figure-img" class="dl-figure-img is-current">
            <img src="" alt="" id="dl-figure-img2" class="dl-figure-img" aria-hidden="true">
          </div>
        </div>
      </div>

      <!-- ============ MOBILE VIEW (< lg) ============ -->
      <div id="dl-mobile" class="dl-mobile d-none">
        <div class="dl-accordion" id="dl-accordion"></div>
      </div>

    </div>
  </section>

  <!-- Templates rendered by app.js -->
  <template id="tpl-tab">
    <button type="button" class="dl-tab" role="tab">
      <img class="dl-tab-icon" src="" alt="" aria-hidden="true">
      <span class="dl-tab-name"></span>
    </button>
  </template>

  <script
    src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="
    crossorigin="anonymous"></script>
  <script src="assets/js/app.js"></script>
</body>
</html>
