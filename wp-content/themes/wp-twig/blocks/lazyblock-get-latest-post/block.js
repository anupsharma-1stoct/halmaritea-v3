
loadjs.ready('swiper', function () {
  new Swiper('.wp-block-lazyblock-get-latest-post .swiper-container', {
    direction: 'horizontal',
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
      }
  },
  navigation: {
    nextEl: '.wp-block-lazyblock-get-latest-post .swiper-button-next',
    prevEl: '.wp-block-lazyblock-get-latest-post .swiper-button-prev',
  },
    autoHeight: true,
    loop: true,
  });
});

