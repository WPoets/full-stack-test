<!DOCTYPE html>
<html>
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WPoets Assignment</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <link rel="stylesheet" href="../public/css/slider.css">
</head>
<body class="main-bg">

<div class="container-fluid main-section">
  <div class="content-wrapper">

    <h1 class="p-2 mt-4 text-center text-white mb-2">DelphianLogic in Action</h1>
    <p class="text-center text-light mb-4">
      Lorem ipsum dolor sit amet, consectetuer adipiscing elit.
    </p>

    <!-- DESKTOP -->
  <div class="container custom-layout d-none d-md-flex">
      <div class="row w-100 align-items-stretch g-0 custom-row">
          <!-- LEFT: TABS -->
          <div class="col-md-3 tabs-container" id="tabs"></div>

          <!-- MIDDLE: SLIDER -->
          <div class="col-md-5 slider-container">
              <div id="slider"></div>
          </div>

          <!-- RIGHT: IMAGE -->
          <div class="col-md-4 image-container">
                  <div id="mainImage" class="image-box"></div>
          </div>
      </div>
  </div>

<!-- MOBILE -->
<div class="d-md-none" id="mobileAccordion"></div>

  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="../public/js/slider.js"></script>

</body>
</html>