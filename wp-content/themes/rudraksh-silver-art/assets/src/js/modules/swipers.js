/**
 * Initialise Swiper sliders — hero, shop coverflow, testimonials, data-swiper configs.
 * Swiper CSS is enqueued via PHP (theme-assets.php); do not dynamic-import CSS here
 * (Vite resolves those paths to site root and breaks preload on WordPress).
 */
import Swiper from 'swiper';
import { Navigation, Pagination, Autoplay, EffectFade, EffectCoverflow } from 'swiper/modules';

Swiper.use( [ Navigation, Pagination, Autoplay, EffectFade, EffectCoverflow ] );

const pad = n => String( n ).padStart( 2, '0' );

export function initSwipers() {
  const hasHero         = document.querySelectorAll( '.rsa-hero-swiper' ).length;
  const hasShop         = document.querySelectorAll( '.rsa-shop-coverflow__swiper' ).length;
  const hasDataSwipers  = document.querySelectorAll( '[data-swiper]' ).length;
  const hasTestimonials = document.querySelectorAll( '.rsa-testimonial-slider' ).length;

  if ( ! hasHero && ! hasShop && ! hasDataSwipers && ! hasTestimonials ) return;

  document.querySelectorAll( '.rsa-hero-swiper' ).forEach( el => {
    const wrap       = el.closest( '.rsa-hero-swiper-wrap' );
    const fraction   = wrap?.querySelector( '.rsa-hero-swiper__fraction-current' );
    const slideCount = parseInt( wrap?.dataset.slideCount || '0', 10 );

    new Swiper( el, {
      slidesPerView: 1,
      loop: slideCount > 1,
      speed: 900,
      effect: 'fade',
      fadeEffect: { crossFade: true },
      watchOverflow: true,
      autoplay: slideCount > 1 ? {
        delay: 6500,
        disableOnInteraction: false,
        pauseOnMouseEnter: true,
      } : false,
      pagination: {
        el: el.querySelector( '.rsa-hero-swiper__pagination' ),
        clickable: true,
        renderBullet( index, className ) {
          return `<span class="${ className }" aria-label="Slide ${ index + 1 }"></span>`;
        },
      },
      navigation: {
        nextEl: el.querySelector( '.swiper-button-next' ),
        prevEl: el.querySelector( '.swiper-button-prev' ),
      },
      on: {
        init( swiper ) {
          if ( fraction ) {
            fraction.textContent = pad( swiper.realIndex + 1 );
          }
        },
        slideChange( swiper ) {
          if ( fraction ) {
            fraction.textContent = pad( swiper.realIndex + 1 );
          }
        },
      },
    } );
  } );

  document.querySelectorAll( '.rsa-shop-coverflow' ).forEach( wrap => {
    const el = wrap.querySelector( '.rsa-shop-coverflow__swiper' );
    if ( ! el ) return;
    const slideCount = el.querySelectorAll( '.swiper-slide' ).length;

    new Swiper( el, {
      effect: 'coverflow',
      grabCursor: true,
      centeredSlides: true,
      slidesPerView: 'auto',
      loop: slideCount > 3,
      speed: 650,
      coverflowEffect: {
        rotate: 0,
        stretch: -28,
        depth: 140,
        modifier: 1.15,
        slideShadows: false,
      },
      autoplay: slideCount > 2 ? {
        delay: 3800,
        disableOnInteraction: false,
        pauseOnMouseEnter: true,
      } : false,
      navigation: {
        nextEl: wrap.querySelector( '.rsa-shop-coverflow__nav--next' ),
        prevEl: wrap.querySelector( '.rsa-shop-coverflow__nav--prev' ),
      },
      breakpoints: {
        0: {
          coverflowEffect: { stretch: -18, depth: 110, modifier: 1 },
        },
        768: {
          coverflowEffect: { stretch: -24, depth: 130, modifier: 1.1 },
        },
        1200: {
          coverflowEffect: { stretch: -32, depth: 150, modifier: 1.2 },
        },
      },
    } );
  } );

  document.querySelectorAll( '[data-swiper]' ).forEach( el => {
    const config   = JSON.parse( el.dataset.swiper || '{}' );
    const swiperEl = el.querySelector( '.swiper' ) || el;
    new Swiper( swiperEl, config );
  } );

  document.querySelectorAll( '.rsa-testimonial-slider' ).forEach( el => {
    new Swiper( el, {
      slidesPerView: 1,
      spaceBetween: 16,
      loop: true,
      autoplay: { delay: 5500, disableOnInteraction: false },
      pagination: {
        el: el.querySelector( '.swiper-pagination' ),
        clickable: true,
      },
      navigation: {
        nextEl: el.querySelector( '.swiper-button-next' ),
        prevEl: el.querySelector( '.swiper-button-prev' ),
      },
      breakpoints: {
        480:  { spaceBetween: 20 },
        768:  { slidesPerView: 2, spaceBetween: 24 },
        1200: { slidesPerView: 3, spaceBetween: 28 },
        1920: { slidesPerView: 3, spaceBetween: 32 },
      },
    } );
  } );
}
