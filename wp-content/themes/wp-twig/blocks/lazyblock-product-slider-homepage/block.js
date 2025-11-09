
loadjs.ready('swiper', function () {
  new Swiper('.wp-block-lazyblock-product-slider-homepage .swiper-container', {
    direction: 'horizontal',
    slidesPerView: 'auto',
    spaceBetween: 20,
    breakpoints: {
      320: {
          slidesPerView: 1,
          spaceBetween: 10
      },
      768: {
          slidesPerView: 2,
          spaceBetween: 20
      },
      992: {
        slidesPerView: 3,
          spaceBetween: 20
      },
      1024: {
          slidesPerView: 4,
          spaceBetween: 40
      }
  },
    autoHeight: true,
    loop: true,
    pagination: {
      el: '.wp-block-lazyblock-product-slider-homepage .swiper-pagination',
      type: 'bullets',
      clickable: true
    },
  });
});

