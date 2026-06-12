/**
 * LightGallery for gallery masonry and product images.
 */
export async function initLightbox() {
  const { default: lgPlugin } = await import( 'lightgallery' );
  const { default: lgZoom }   = await import( 'lightgallery/plugins/zoom' );

  document.querySelectorAll( '.rsa-gallery-masonry, .rsa-product-gallery-lightbox' ).forEach( container => {
    lgPlugin( container, {
      selector:  '.rsa-gallery-link, a[data-lightbox]',
      plugins:   [ lgZoom ],
      speed:     500,
      download:  false,
      counter:   true,
      mobileSettings: { controls: true, showCloseIcon: true, download: false },
    } );
  } );
}
