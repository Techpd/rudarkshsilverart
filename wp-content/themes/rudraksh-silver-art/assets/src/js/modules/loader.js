export function initLoader() {
  const loader = document.getElementById( 'rsa-loader' );
  if ( ! loader ) return;

  window.addEventListener( 'load', () => {
    loader.classList.add( 'hidden' );
    document.body.classList.add( 'rsa-loaded' );
    setTimeout( () => loader.remove(), 500 );
  } );
}
