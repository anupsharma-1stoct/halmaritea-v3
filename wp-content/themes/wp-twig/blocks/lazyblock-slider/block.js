
loadjs.ready('swiper', function () {
  var autoSlide = +jQuery('.wp-block-lazyblock-slider-v1 .swiper-container').attr('data-auto-slide');
  const swiper = new Swiper('.wp-block-lazyblock-slider-v1 .swiper-container', {
    direction: 'horizontal',
    navigation: {
      nextEl: '.swiper-button-next',
      prevEl: '.swiper-button-prev',
    },
    autoplay: autoSlide ? {
      delay: jQuery('.wp-block-lazyblock-slider-v1 .swiper-container').attr('data-slide-change-interval'),
      disableOnInteraction: false
    } : false,
    autoHeight: true,
    loop: true,
    pagination: {
      el: '.wp-block-lazyblock-slider-v1 .swiper-pagination',
      type: 'bullets',
      clickable: true
    },
  });
});
