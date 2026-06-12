/**
 * Product single page — thumbnail gallery switcher.
 */
export function initProductGallery() {
  const thumbs = document.querySelectorAll( '.rsa-single-product__thumb' );
  if ( ! thumbs.length ) return;

  const mainImg = document.querySelector( '.rsa-single-product__main-img img' );
  if ( ! mainImg ) return;

  thumbs.forEach( thumb => {
    thumb.addEventListener( 'click', () => {
      const src = thumb.querySelector( 'img' )?.src;
      if ( src ) {
        mainImg.style.opacity = '0';
        setTimeout( () => {
          mainImg.src         = src;
          mainImg.style.opacity = '1';
        }, 150 );
      }
      thumbs.forEach( t => t.classList.remove( 'active' ) );
      thumb.classList.add( 'active' );
    } );
  } );
}
