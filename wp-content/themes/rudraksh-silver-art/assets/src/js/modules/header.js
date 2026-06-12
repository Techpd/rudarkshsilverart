export function initHeader() {
  const header = document.getElementById( 'rsa-header' );
  if ( ! header ) return;

  let lastScroll = 0;

  const onScroll = () => {
    const currentScroll = window.scrollY;

    // Scrolled class for shadow
    header.classList.toggle( 'scrolled', currentScroll > 50 );

    // Hide on scroll down, show on scroll up (> 200px threshold)
    if ( currentScroll > 200 ) {
      if ( currentScroll > lastScroll ) {
        header.style.transform = 'translateY(-100%)';
      } else {
        header.style.transform = 'translateY(0)';
      }
    } else {
      header.style.transform = 'translateY(0)';
    }

    lastScroll = currentScroll;
  };

  window.addEventListener( 'scroll', onScroll, { passive: true } );

  // Smooth scroll for anchor links
  document.querySelectorAll( 'a[href^="#"]' ).forEach( anchor => {
    anchor.addEventListener( 'click', e => {
      const targetId = anchor.getAttribute( 'href' ).slice( 1 );
      const target   = document.getElementById( targetId );
      if ( ! target ) return;

      e.preventDefault();
      const headerH = header.offsetHeight;
      const offsetTop = target.getBoundingClientRect().top + window.scrollY - headerH - 16;
      window.scrollTo( { top: offsetTop, behavior: 'smooth' } );
    } );
  } );
}
