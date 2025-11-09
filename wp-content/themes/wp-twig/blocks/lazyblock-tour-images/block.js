var autoSlideInterval;

function startAutoSlide() {
  autoSlideInterval = setInterval(function () {
    if ($.magnificPopup.instance.isOpen) {
      $.magnificPopup.instance.next(); // Move to the next image automatically
    }
  }, 3000); // Auto-slide every 3 seconds
}

function stopAutoSlide() {
  clearInterval(autoSlideInterval); // Stop auto-sliding
}

jQuery(document).ready(function ($) {
  $('.image_box').magnificPopup({
    delegate: 'a',
    type: 'image',
    gallery: {
      enabled: true,
      navigateByImgClick: true,
      preload: [0, 1], // Preload the next image for a smoother transition
      tCounter: '%curr% of %total%' // Custom text for the counter
    },
    image: {
      titleSrc: 'title' // Image title
    },
    mainClass: 'mfp-fade mfp-with-zoom', // Optional: adding zoom and fade effect classes
    removalDelay: 400, // Delay for the animation when closing the popup
    zoom: {
      enabled: true, // Zoom effect enabled when opening and switching images
      duration: 300, // Duration of the zoom effect
      easing: 'ease-in-out', // Smoother transition with easing
      opener: function (element) {
        return element.is('img') ? element : element.find('img');
      }
    },
    callbacks: {
      open: function () {
        startAutoSlide(); // Start auto-sliding when the popup is opened
      },
      close: function () {
        stopAutoSlide(); // Stop auto-sliding when the popup is closed
      },
      imageLoadComplete: function () {
        // Add custom effect on image load complete (fade-in for example)
        var $image = this.content.find('img');
        $image.hide(); // Hide the image initially
        $image.fadeIn(600); // Fade in the image smoothly over 600ms
      }
    }
  });
});
