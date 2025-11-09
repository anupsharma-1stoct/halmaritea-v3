loadjs.ready('swiper', function () {
  const swiperEffect = window.innerWidth <= 991 ? 'slide' : 'cube';

  // Store the Swiper instance in a variable
  const swiper = new Swiper('.wp-block-lazyblock-slider-v1 .swiper-container', {
    direction: 'horizontal',
    lazy: true,
    slidesPerView: 1,
    spaceBetween: 0,
    autoHeight: true,
    loop: true,
    effect: swiperEffect,
    grabCursor: true,
    cubeEffect: {
      shadow: false,
      slideShadows: false,
    },
    pagination: {
      el: '.wp-block-lazyblock-slider-v1 .swiper-pagination-custom',
      clickable: true,
      renderBullet: function (index, className) {
        return `<div class="${className}"><span>${('0' + (index + 1)).slice(-2)}</span></div>`;
      },
    },
    autoplay: {
      delay: 6000,
      disableOnInteraction: false,
    },
  });

});

