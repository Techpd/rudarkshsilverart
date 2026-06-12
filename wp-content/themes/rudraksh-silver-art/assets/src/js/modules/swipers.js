/**
 * Initialise all Swiper instances declared with data-swiper JSON config.
 */
export async function initSwipers() {
  const els = document.querySelectorAll( '[data-swiper]' );
  if ( ! els.length ) return;

  const { Swiper, Navigation, Pagination, Autoplay, EffectFade } = await import( 'swiper' );
  await import( 'swiper/css' );
  await import( 'swiper/css/pagination' );
  await import( 'swiper/css/navigation' );

  Swiper.use( [ Navigation, Pagination, Autoplay, EffectFade ] );

  els.forEach( el => {
    const config  = JSON.parse( el.dataset.swiper || '{}' );
    const swiperEl = el.querySelector( '.swiper' ) || el;
    new Swiper( swiperEl, config );
  } );
}
