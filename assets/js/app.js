/**
 * WPoets Content Slider Client Logic
 * Slick Slider configurations & sync events
 */

$(document).ready(function() {

    // -------------------------------------------------------------
    // DESKTOP SLIDER CONFIGURATION
    // -------------------------------------------------------------
    
    // Initialize desktop sliders individually to link custom arrows
    $('.slick-slider-desktop').each(function() {
        const slider = $(this);
        const catId = slider.attr('id').split('-').pop();
        
        slider.slick({
            infinite: true,
            slidesToShow: 1,
            slidesToScroll: 1,
            arrows: true,
            prevArrow: $(`#prev-desktop-${catId}`),
            nextArrow: $(`#next-desktop-${catId}`),
            dots: true,
            fade: true,
            speed: 350,
            cssEase: 'ease-in-out'
        });

        // Sync right image panel on slide change
        slider.on('beforeChange', function(event, slick, currentSlide, nextSlide) {
            const nextSlideElement = $(slick.$slides[nextSlide]);
            const imagePath = nextSlideElement.attr('data-image');
            const syncImg = $(`#image-sync-${catId}`);

            if (imagePath && syncImg.length > 0) {
                // Smooth cross-fade transition
                syncImg.animate({ opacity: 0.1 }, 150, function() {
                    syncImg.attr('src', imagePath);
                    syncImg.animate({ opacity: 1 }, 200);
                });
            }
        });
    });

    // Refresh Slick layout on tab change (fixes width:0 issues in hidden tabs)
    $('button[data-bs-toggle="pill"]').on('shown.bs.tab', function(e) {
        const targetSelector = $(e.target).attr('data-bs-target');
        const activeSlider = $(targetSelector).find('.slick-slider-desktop');
        
        if (activeSlider.length > 0) {
            activeSlider.slick('setPosition');
            
            // Re-sync image panel to the current slide of the newly shown tab
            const currentSlick = activeSlider.slick('getSlick');
            const currentSlideIndex = currentSlick.currentSlide;
            const currentSlideElement = $(currentSlick.$slides[currentSlideIndex]);
            const imagePath = currentSlideElement.attr('data-image');
            const catId = activeSlider.attr('id').split('-').pop();
            const syncImg = $(`#image-sync-${catId}`);
            
            if (imagePath && syncImg.length > 0) {
                syncImg.attr('src', imagePath);
            }
        }
    });


    // -------------------------------------------------------------
    // MOBILE SLIDER CONFIGURATION
    // -------------------------------------------------------------

    // Initialize mobile sliders
    $('.slick-slider-mobile').each(function() {
        $(this).slick({
            infinite: true,
            slidesToShow: 1,
            slidesToScroll: 1,
            arrows: false,
            dots: true,
            autoplay: false,
            swipe: true
        });
    });

    // Refresh Slick layout when accordion opens
    $('#mobileCategoryAccordion').on('shown.bs.collapse', function(e) {
        const accordionContent = $(e.target);
        const mobileSlider = accordionContent.find('.slick-slider-mobile');
        
        if (mobileSlider.length > 0) {
            mobileSlider.slick('setPosition');
        }
    });

});
