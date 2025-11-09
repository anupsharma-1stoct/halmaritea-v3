
loadjs.ready('swiper', function () {
  new Swiper('.wp-block-lazyblock-get-latest-testimonials .swiper-container', {
    direction: 'horizontal',
    slidesPerView: 3,
    spaceBetween: 20,
    breakpoints: {
      320: {
          slidesPerView: 1,
          spaceBetween: 0
      },
      768: {
          slidesPerView: 2,
          spaceBetween: 0
      },
      1400: {
          slidesPerView: 3,
          spaceBetween: 20
      }
  },
    navigation: {
      nextEl: '.wp-block-lazyblock-get-latest-testimonials .swiper-button-next',
      prevEl: '.wp-block-lazyblock-get-latest-testimonials .swiper-button-prev',
    },
    autoHeight: true,
    loop: true,
  });
});
