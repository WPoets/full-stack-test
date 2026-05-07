let items = [];
let baseUrl = "/WPOET_demo/";
let currentView = $(window).width() < 768 ? "mobile" : "desktop";
let resizeTimer;
function handleLayout() {
    if (currentView === "mobile") {
        initMobile();
    } else {
        initDesktop();
    }
}
$(window).on("resize", function () {

    clearTimeout(resizeTimer);

    resizeTimer = setTimeout(() => {

        let newView = $(window).width() < 768 ? "mobile" : "desktop";

        if (newView !== currentView) {

            currentView = newView;

            console.log("Switched to:", newView); // debug

            // clear UI
            $("#slider").empty();
            $("#tabs").empty();
            $("#mobileAccordion").empty();

            // re-init
            handleLayout();
        }

    }, 250);

});
$(document).ready(function () {
    
    $.get("../routes/sliderRoutes.php", function (data) {

        // Safe JSON parse
        items = typeof data === "string" ? JSON.parse(data) : data;

        if ($(window).width() < 768) {
            initMobile();
        } else {
            initDesktop();
        }

    });

});

  const tabIcons = {
                        "Learning": "public/images/DL-learning.svg",
                        "Technology": "public/images/DL-technology.svg",
                        "Communication": "public/images/DL-communication.svg",
                    };
// ================= DESKTOP (SLICK) =================
function initDesktop() {

    let tabs = [...new Set(items.map(i => i.tab_name))];

    $("#tabs").html("");

    tabs.forEach(tab => {
        let icon = tabIcons[tab] || "public/images/default.svg";

        $("#tabs").append(`
            <div class="tab" data-tab="${tab}">
                <img src="/WPOET_demo/${icon}" class="tab-icon">
                <span class="tab-text">${tab}</span>
            </div>
        `);
    });

    let swiperInstance = null;

    $(document).on("click", ".tab", function () {

        $(".tab").removeClass("active");
        $(this).addClass("active");

        let tab = $(this).data("tab");
        let filtered = items.filter(i => i.tab_name === tab);

        $("#slider").html("");

        let slides = "";

        filtered.forEach(item => {
            slides += `
                <div class="swiper-slide slide-bg"
                     data-img="${item.image}"
                     ">

                    <div class="slide-content">
                        <span class="slide-tag">${item.title}</span>
                        <h3 class="slide-title">${item.description}</h3>
                         <a href="#" class="learn-more">
                                Learn More
                                <img src="${baseUrl}public/images/arrow-right.svg" alt="arrow">
                            </a>
                    </div>

                </div>
            `;
        });

        $("#slider").html(`
            <div class="swiper desktop-swiper">
                <div class="swiper-wrapper">
                    ${slides}
                </div>

                <div class="swiper-pagination"></div>
            </div>
        `);

        // destroy old swiper
        if (swiperInstance) {
            swiperInstance.destroy(true, true);
        }

        // init swiper
        swiperInstance = new Swiper(".desktop-swiper", {
            slidesPerView: 1,
            spaceBetween: 10,
            pagination: {
                el: ".desktop-swiper .swiper-pagination",
                clickable: true
            },

            // ✅ FIX IMAGE CHANGE HERE
            on: {
                slideChange: function () {

                    let active = this.slides[this.activeIndex];

                    if (active) {
                        let img = active.getAttribute("data-img");

                        if (img) {
                          $("#mainImage").css(
                                "background-image",
                                `url('${baseUrl + img}')`
                            );
                        }
                    }
                }
            }
        });

        // set first image
      if (filtered.length > 0) {
            $("#mainImage").css(
                "background-image",
                `url('${baseUrl + filtered[0].image}')`
            );
        }
    });

    $(".tab").first().click();
}

// ================= MOBILE (SWIPER) =================

function initMobile() {

    let grouped = {};

    items.forEach(item => {
        if (!grouped[item.tab_name]) grouped[item.tab_name] = [];
        grouped[item.tab_name].push(item);
    });

    $("#mobileAccordion").html("");
   
    Object.keys(grouped).forEach((tab, i) => {

        let slides = "";
        let icon = tabIcons[tab] || "public/images/default.svg";
        grouped[tab].forEach(item => {
           slides += `<div class="swiper-slide slide-bg"
                        style="background-image:url('${baseUrl + item.image}')">

                        <div class="slide-content">

                            <span class="slide-tag">
                                ${item.title}
                            </span>

                            <h3 class="slide-title">
                                ${item.description}
                            </h3>

                            <a href="#" class="learn-more">
                                Learn More
                                <img src="${baseUrl}public/images/arrow-right.svg" alt="arrow">
                            </a>

                        </div>

                    </div>
                `;
        });

        $("#mobileAccordion").append(`
            <div class="acc-item">

                <div class="acc-header">
                   <div class="left d-flex align-items-center gap-4">
                        <img src="/WPOET_demo/${icon}" class="tab-icon"/>
                        <span class="font-black">${tab}</span>
                    </div>

                    <div class="right">
                        <img src="/WPOET_demo/public/images/plus-01.svg" class="toggle-icon"/>
                    </div>
                </div>

                <div class="acc-body" style="display:none;">
                    
                    <div class="swiper mobile-slider-${i}">
                        <div class="swiper-wrapper">
                            ${slides}
                        </div>

                        <div class="swiper-pagination"></div>
                        
                    </div>

                </div>

            </div>
        `);

        // INIT SWIPER
        setTimeout(() => {
            new Swiper(`.mobile-slider-${i}`, {
                loop: true,
                spaceBetween: 10,

                pagination: {
                    el: `.mobile-slider-${i} .swiper-pagination`,
                    clickable: true
                },
            });
        }, 100);
    });
}


// ================= ACCORDION =================

$(document).on("click", ".acc-header", function () {

    let parent = $(this).parent();
    let isOpen = parent.find(".acc-body").is(":visible");

    // close all
    $(".acc-body").slideUp();
    $(".acc-item").removeClass("active");

    // reset all icons to PLUS
    $(".toggle-icon").attr("src", "/WPOET_demo/public/images/plus-01.svg");

    // if it was NOT open → open it
    if (!isOpen) {

        parent.addClass("active");
        parent.find(".acc-body").slideDown();

        // change THIS icon to MINUS
        $(this).find(".toggle-icon")
               .attr("src", "/WPOET_demo/public/images/minus-01.svg");

        // fix swiper / layout
        setTimeout(() => {
            window.dispatchEvent(new Event('resize'));
        }, 300);

    }
}); 

