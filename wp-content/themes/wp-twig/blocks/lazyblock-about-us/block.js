function openFullscreen(elem) {
  if (elem.requestFullscreen) {
    elem.requestFullscreen();
  } else if (elem.webkitRequestFullscreen) { /* Safari */
    elem.webkitRequestFullscreen();
  } else if (elem.msRequestFullscreen) { /* IE11 */
    elem.msRequestFullscreen();
  }
}

jQuery(document).ready(function ($) {
  $(".popup-youtube").magnificPopup({
    type: "iframe",
    mainClass: "mfp-fade video-popup",
    removalDelay: 160,
    preloader: false,
    fixedContentPos: true,
    callbacks:  {

      open: function() {
        var elm = document.querySelector('.video-popup iframe');
        openFullscreen(elm);
      }
      
    }
  });
});

