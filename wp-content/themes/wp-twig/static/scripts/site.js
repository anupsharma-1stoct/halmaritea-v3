"use strict";
// Async JS load
loadjs(theme_root + "/static/scripts/vendor/lazyload.min.js", "lazyload");
loadjs(theme_root + "/static/scripts/vendor/bowser.min.js", "bowser");
loadjs(theme_root + "/static/scripts/vendor/swiper.js", "swiper");


var site = {
  lazyload: function () {
    loadjs.ready("lazyload", function () {
      new LazyLoad({
        elements_selector: ".image-lazy",
      });
    });
  },
  addBrowserClass: function () {
    loadjs.ready("bowser", function () {
      var browser = bowser.getParser(window.navigator.userAgent);
      var name = browser.getBrowserName().toLowerCase();
      var nameWithVersion =
        name + "-" + browser.getBrowser().version.split(".")[0];
      var className = name + " " + nameWithVersion;
      jQuery("body").addClass(className);
    });
  },
  commentForm: function () {
    if (jQuery(".reply-button").length) {
      jQuery(".reply-button").on("click", function () {
        jQuery(this).next(".comment-form-wrapper").slideToggle();
      });
    }
  },

  megaMenu: function ($) {
    // Mega menu Start
    // submenu
    let submenuTimeout;

    $(".menu-item-9251").hover(
      function () {
        clearTimeout(submenuTimeout); // Cancel any pending hide action
        $(".js-tea-submenu").fadeIn(300); // Show the submenu
      },
      function () {
        submenuTimeout = setTimeout(function () {
          $(".js-tea-submenu").fadeOut(300); // Hide the submenu after a delay
        }, 700); // Delay to allow moving the cursor to the submenu
      }
    );

    $(".js-tea-submenu").hover(
      function () {
        clearTimeout(submenuTimeout); // Cancel hide action when hovering over the submenu
      },
      function () {
        submenuTimeout = setTimeout(function () {
          $(".js-tea-submenu").fadeOut(300); // Hide the submenu when leaving the submenu
        }, 700); // Delay to allow smooth interaction
      }
    );
    // Mega menu End
  },

  productDetails: function ($) {
    // for product details
    $("li.swiper-slide").on("click", function () {
      var newImageSrc = $(this).find("img").attr("src");
      $("#zoom_01").css("opacity", "0");
      setTimeout(function () {
        $("#zoom_01").attr("src", newImageSrc).css("opacity", "1");
        $("#zoom_01").ezPlus();
      }, 300);
    });
    // Initialize zoom on the first image
    $("#zoom_01").ezPlus();

    // for product-details page slider
    new Swiper(".main-view-page .sideimg .swiper-container", {
      spaceBetween: 10,
      autoHeight: true,
      slidesPerView: 4,
      mousewheel: true,
      breakpoints: {
        320: {
          slidesPerView: 3,
          direction: "horizontal",
        },
        768: {
          slidesPerView: 4,
        },
        992: {
          direction: "vertical",
        },
      },
      navigation: {
        nextEl: ".main-view-page .sideimg .swiper-button-next",
        prevEl: ".main-view-page .sideimg .swiper-button-prev",
      },
    });
  },

  mobileMenu: function ($) {
    $("#menuIcon").click(function () {
      $("#dropdownMenu").slideToggle("fast");
    });
    $("#closeMenu").click(function () {
      $("#dropdownMenu").slideToggle("fast");
    });
  },

  productDetailsProductSelect: function ($) {
    // Function to get URL parameters
    function getUrlParameter(name) {
      name = name.replace(/[\[]/, "\\[").replace(/[\]]/, "\\]");
      var regex = new RegExp("[\\?&]" + name + "=([^&#]*)");
      var results = regex.exec(location.search);
      return results === null
        ? ""
        : decodeURIComponent(results[1].replace(/\+/g, " "));
    }

    // Get the filter parameter from the URL
    var filter = getUrlParameter("filter");

    if (filter) {
      // Store the active button ID in localStorage
      localStorage.setItem("activeButton", "filter-" + filter);
    }

    // Retrieve the active button ID from localStorage
    var activeButtonId = localStorage.getItem("activeButton");

    // Check if an active button ID exists
    if (activeButtonId) {
      // Remove active-btn class from all buttons
      $(".filter-btn").removeClass("active-btn");

      // Add active-btn class to the stored button ID
      $("#" + activeButtonId).addClass("active-btn");
    } else {
      // If no active button is stored, select the first button by default
      $(".filter-btn").first().addClass("active-btn");
    }

    // Add click event to update the URL and store active button ID
    $(".filter-btn").on("click", function (e) {
      // Get the filter from the href
      var href = $(this).attr("href");
      var url = new URL(href);
      var filter = url.searchParams.get("filter");

      // Store the clicked button ID in localStorage
      localStorage.setItem("activeButton", "filter-" + filter);

      // Allow default link behavior to navigate to the URL
      // No need to preventDefault or manually pushState
    });
  },

  productSlider: function ($) {
    // sidebar product slider
    new Swiper(".product-slider-sidebar .swiper-container", {
      direction: "horizontal",
      slidesPerView: 1,
      spaceBetween: 0,
      autoHeight: false,
      loop: true,
      autoplay: {
        delay: 8000,
        disableOnInteraction: false,
      },
      pagination: {
        el: ".product-slider-sidebar .swiper-pagination",
        type: "bullets",
        clickable: true,
      },
    });
  },

  changeUrlForCurrency: function() {
    if (location.search.includes('wmc-currency')) {
      const urlParams = new URLSearchParams(window.location.search);
      var currency = urlParams.get('wmc-currency');
  
      jQuery('body a').each(function() {
          var link = jQuery(this).attr('href');
  
          // Check if the link is a valid URL (exclude mailto, tel, etc.)
          if (link && link.indexOf('http') === 0) {
              var linkUrl = new URL(link);
  
              // Add wmc-currency if it doesn't already exist
              if (!linkUrl.searchParams.has('wmc-currency')) {
                  linkUrl.searchParams.set('wmc-currency', currency);
  
                  // Update the anchor's href with the new URL containing the currency parameter
                  jQuery(this).attr('href', linkUrl.toString());
              }
          }
      });
    }
  }
};

// Function to handle the active state for buttons and wrapper class
function setActiveButtonAndWrapper() {
  jQuery(".js-prod-varient").on("click", function () {
    // Remove active state from all buttons
    jQuery(".js-prod-varient").removeClass("active");

    // Add active state to the clicked button
    jQuery(this).addClass("active");

    // Remove 'selected' class from all product boxes
    jQuery(".product-box").removeClass("selected");

    // Add 'selected' class to the closest product box of the clicked button
    jQuery(this).closest(".product-box").addClass("selected");

    // Get the product ID and update the select element
    const productVar = jQuery(this).attr("data-product-id");
    let weight = jQuery(`[data-product-id=${productVar}]`)
      .text()
      .trim()
      .toLowerCase()
      .replace(/\s/g, "-");
    jQuery("select#pa_weight option").val(weight).change();
  });
}

// Set the default active button and wrapper class on page load
function setDefaultActiveButton() {
  if (jQuery("select#pa_weight option:selected").length === 0) {
    return;
  }
  const selectedWeight = jQuery("select#pa_weight option:selected")
    .val()
    .toLowerCase()
    .replace(/\s/g, "-");

  // Loop through each button to find the default active one
  jQuery(".js-prod-varient").each(function () {
    let buttonWeight = jQuery(this)
      .text()
      .trim()
      .toLowerCase()
      .replace(/\s/g, "-");

    if (buttonWeight === selectedWeight) {
      jQuery(this).addClass("active");
      jQuery(this).closest(".product-box").addClass("selected");
    }
  });
}

jQuery(document).ready(function ($) {
  loadjs(
    theme_root + "/static/scripts/vendor/magnific-popup.min.js",
    "magnific-popup"
  );
  site.changeUrlForCurrency();
  site.commentForm();
  site.megaMenu($);
  site.productDetails($);
  site.mobileMenu($);
  site.addBrowserClass();
  site.productDetailsProductSelect($);
  site.productSlider($);
  setDefaultActiveButton(); // Set the default active button
  setActiveButtonAndWrapper(); // Add click handling for buttons
});

jQuery(window).on("load", function () {
  site.lazyload();
});

if ("serviceWorker" in navigator) {
  if (serviceWorkerEnabled === "activate") {
    navigator.serviceWorker
      .register("/service_worker.js")
      .then((registration) => {
        console.log(
          "Service Worker registered with scope:",
          registration.scope
        );

        registration.onupdatefound = () => {
          const installingWorker = registration.installing;
          installingWorker.onstatechange = () => {
            if (installingWorker.state === "installed") {
              if (navigator.serviceWorker.controller) {
                // New update available
                console.log("New or updated content is available.");
                // Optionally, show a notification to the user to refresh the page
              } else {
                // Content is cached for the first time
                console.log("Content is now available offline!");
              }
            }
          };
        };
      })
      .catch((error) => {
        console.error("Service Worker registration failed:", error);
      });
  } else {
    navigator.serviceWorker
      .getRegistrations()
      .then((registrations) => {
        registrations.forEach((registration) => {
          // Unregister each service worker
          registration.unregister().then((boolean) => {
            if (boolean) {
              console.log("Service Worker uninstall successfully.");
            } else {
              console.log("Service Worker uninstall failed.");
            }
          });
        });
      })
      .catch((error) => {
        console.error("Error fetching service worker registrations:", error);
      });
  }
}

if ("caches" in window) {
  const CACHE_NAME = "857d63b";

  caches
    .keys()
    .then((cacheNames) => {
      console.log("Cache names:", cacheNames);

      // Access the current cache and list its contents
      // Use git commit Id as cache name to identify the version
      // git rev-parse --short HEAD
      const currentCacheName = CACHE_NAME; // Update to match your current cache version
      // if (cacheNames.includes(currentCacheName)) {
      //   caches.open(currentCacheName).then(cache => {
      //     cache.keys().then(requests => {
      //        console.log('Cached files in current cache:', requests.map(req => req.url));
      //     });
      //   });
      // } else {
      //   console.log('Not Matched Cache List', currentCacheName);
      // }

      // Not matched caches delete
      cacheNames.forEach((cacheName) => {
        if (cacheName !== currentCacheName) {
          caches.delete(cacheName);
        }
      });
    })
    .catch((error) => {
      console.error("Error retrieving cache names:", error);
    });
}

loadjs.ready("swiper", function () {
  new Swiper(".footer-main .swiper-container", {
    direction: "horizontal",
    slidesPerView: 3,
    spaceBetween: 20,
    loop: true,
    autoplay: {
      delay: 3000,
      disableOnInteraction: false,
    },
    breakpoints: {
      320: {
        slidesPerView: 3,
        spaceBetween: 15,
      },
      992: {
        slidesPerView: 4,
        spaceBetween: 15,
      },
      1024: {
        slidesPerView: 4,
        spaceBetween: 30,
      },
      1200: {
        slidesPerView: 5,
        spaceBetween: 30,
      },
    },
    autoHeight: true,
    loop: true,
  });
});

loadjs.ready("swiper", function () {
  new Swiper(
    ".wp-block-lazyblock-get-latest-testimonials-tea .swiper-container",
    {
      direction: "horizontal",
      slidesPerView: 3,
      spaceBetween: 30,
      breakpoints: {
        320: {
          slidesPerView: 1,
          spaceBetween: 10,
        },
        576: {
          slidesPerView: 2,
          spaceBetween: 15,
        },
        1024: {
          slidesPerView: 3,
          spaceBetween: 35,
        },
      },
      navigation: {
        nextEl:
          ".wp-block-lazyblock-get-latest-testimonials-tea .swiper-button-next",
        prevEl:
          ".wp-block-lazyblock-get-latest-testimonials-tea .swiper-button-prev",
      },
      autoHeight: true,
      loop: true,
    }
  );
});

jQuery(document).ready(function ($) {
  // Function to check screen size and scroll position
  function checkScroll() {
    if ($(window).width() <= 767 && $(window).scrollTop() > 200) {
      $('.woocommerce-variation-add-to-cart').addClass('sticky-bottom-mobile');  // Add sticky class after 200px scroll
      $('.sticky-bottom-mobile').show();  // Show sticky section
      var stickyHeight = $('.sticky-bottom-mobile').outerHeight();  // Get the height of the sticky header
      $('.bottom-footer').css('margin-bottom', stickyHeight + 'px'); 
    } else {
      $('.woocommerce-variation-add-to-cart').removeClass('sticky-bottom-mobile');  // Remove sticky class
      $('.sticky-bottom-mobile').hide();  // Hide sticky section
      // Remove the bottom gap when sticky header is not visible
      $('.bottom-footer').css('margin-bottom', '0');  // Reset the bottom margin
    }
  }
  // Check when the page loads
  checkScroll();
  // Check on scroll
  $(window).scroll(function () {
    checkScroll();
  });
  // Re-check on window resize (in case the user resizes the browser)
  $(window).resize(function () {
    checkScroll();
  });

});

jQuery(document).ready(function($) {
    $('.single-product .woocommerce-notices-wrapper').addClass('container');
    function initializeQuantityButtons() {
      // Ensure the wrapper is added
      $('.woocommerce .quantity .qty').wrap('<div class="quantity-wrapper"></div>');
          
      // Add clickable areas for + and -
      $('.quantity-wrapper').append('<div class="increase-area"></div>');
      $('.quantity-wrapper').append('<div class="decrease-area"></div>');

      // Increase value on clicking the right side
      $('.increase-area').on('click', function() {
          let input = $(this).siblings('input');
          let currentValue = parseInt(input.val());
          input.val(currentValue + 1).trigger('change');
      });

      // Decrease value on clicking the left side
      $('.decrease-area').on('click', function() {
          let input = $(this).siblings('input');
          let currentValue = parseInt(input.val());
          let minValue = input.attr('min') ? parseInt(input.attr('min')) : 1;
          if (currentValue > minValue) {
              input.val(currentValue - 1).trigger('change');
          }
      });
    }
     // Initialize the quantity buttons on page load
      initializeQuantityButtons();

      // Re-initialize after cart update (AJAX complete)
      $(document.body).on('updated_cart_totals', function() {
          initializeQuantityButtons();
      });
});


jQuery(document).ready(function($) {
  if ($('#wpadminbar').length) {
      $('#wpadminbar').css({
        'position': 'fixed',
        'left': '0',
        'right': '0',
        'top': '0',
        'overflow': 'hidden',
      })
      $('.mobile-nav .sticky-header').css({
        'position': 'absolute',
        'margin': '0'
      });
      $('mobile-nav').css('margin', '0');
      $('.dropdown-menu-custom').css('padding-top', '46px')
  }

  function changeElementCurrency(currency) {
    var els = $('[data-price="multiple-currency"]');
    els.each(function(el) {
      var price = $(this).data(`${currency.toLowerCase()}`);
      $(this).text(price);
    });
  }

  function changeCurrency(currency) {
    changeElementCurrency(currency);
      localStorage.setItem('wmc_current_currency', currency);
      Cookies.set('wmc_current_currency', currency);
      Cookies.set('wmc_current_currency_old', currency);

      var refreshURL = [
        '/teas',
        'cart',
        '/checkout',
      ];

      refreshURL.some(function(url) {
        if (window.location.href.includes(url)) {
          window.location.reload();
          return true;
        }
      });
  }

  // change currency 
    $('#currency_switcher').on('change', function() {
      var currency = $(this).val();
      changeCurrency(currency);
    });



    if (localStorage.getItem('wmc_current_currency')) {
      var currency = localStorage.getItem('wmc_current_currency');
      $('#currency_switcher').val(currency);
      changeElementCurrency(currency);
    } else {
      $.ajax({
        url: location.origin + '/wp-admin/admin-ajax.php?action=country_code',
        type: 'GET',
        success: function(data) {
         if (data.country_code === 'IN') {
          Cookies.set('wmc_custom_currency', 'INR');
          $('#currency_switcher').val('INR');
          changeCurrency('INR');
         } else {
          Cookies.set('wmc_custom_currency', 'USD');
          $('#currency_switcher').val('USD');
          changeCurrency('USD');
         }
        }
      });
    }

});
