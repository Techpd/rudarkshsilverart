/**
 * Product single — synced main/thumbnail Swiper + hover magnifier lens.
 */
import Swiper from 'swiper';
import { Navigation, Thumbs, Zoom, FreeMode } from 'swiper/modules';

Swiper.use( [ Navigation, Thumbs, Zoom, FreeMode ] );

const LENS_SIZE  = 140;
const LENS_ZOOM  = 2.4;
const DESKTOP_MQ = window.matchMedia( '(min-width: 992px)' );

function bindHoverLens( gallery ) {
  if ( ! DESKTOP_MQ.matches ) {
    return;
  }

  gallery.querySelectorAll( '.rsa-product-gallery__slide-inner' ).forEach( slideInner => {
    const img  = slideInner.querySelector( 'img' );
    const lens = slideInner.querySelector( '.rsa-product-gallery__lens' );
    if ( ! img || ! lens ) {
      return;
    }

    const showLens = () => {
      lens.hidden = false;
      slideInner.classList.add( 'is-lens-active' );
    };

    const hideLens = () => {
      lens.hidden = true;
      slideInner.classList.remove( 'is-lens-active' );
    };

    const moveLens = event => {
      const rect = slideInner.getBoundingClientRect();
      const x      = Math.max( 0, Math.min( event.clientX - rect.left, rect.width ) );
      const y      = Math.max( 0, Math.min( event.clientY - rect.top, rect.height ) );
      const src    = img.dataset.full || img.currentSrc || img.src;

      lens.style.width           = `${ LENS_SIZE }px`;
      lens.style.height          = `${ LENS_SIZE }px`;
      lens.style.left            = `${ x - LENS_SIZE / 2 }px`;
      lens.style.top             = `${ y - LENS_SIZE / 2 }px`;
      lens.style.backgroundImage = `url("${ src }")`;
      lens.style.backgroundSize  = `${ LENS_ZOOM * 100 }%`;
      lens.style.backgroundPosition = `${ ( x / rect.width ) * 100 }% ${ ( y / rect.height ) * 100 }%`;
    };

    slideInner.addEventListener( 'mouseenter', showLens );
    slideInner.addEventListener( 'mouseleave', hideLens );
    slideInner.addEventListener( 'mousemove', moveLens );
  } );
}

export function initProductGallery() {
  document.querySelectorAll( '[data-product-gallery]' ).forEach( gallery => {
    const mainEl  = gallery.querySelector( '.rsa-product-gallery__main' );
    const thumbsEl = gallery.querySelector( '.rsa-product-gallery__thumbs' );
    if ( ! mainEl ) {
      return;
    }

    let thumbsSwiper = null;

    if ( thumbsEl ) {
      thumbsSwiper = new Swiper( thumbsEl, {
        spaceBetween: 12,
        slidesPerView: 'auto',
        freeMode: true,
        watchSlidesProgress: true,
        breakpoints: {
          0:    { spaceBetween: 8 },
          768:  { spaceBetween: 12 },
        },
      } );
    }

    new Swiper( mainEl, {
      spaceBetween: 10,
      speed: 450,
      zoom: {
        maxRatio: 3,
        toggle: true,
      },
      navigation: {
        nextEl: mainEl.querySelector( '.swiper-button-next' ),
        prevEl: mainEl.querySelector( '.swiper-button-prev' ),
      },
      thumbs: thumbsSwiper ? { swiper: thumbsSwiper } : undefined,
      on: {
        init() {
          bindHoverLens( gallery );
        },
      },
    } );

    DESKTOP_MQ.addEventListener( 'change', () => bindHoverLens( gallery ) );
  } );
}
