export function initHeader() {
  const header = document.getElementById( 'site-header' );
  if ( ! header ) return;

  // Mobile menu toggle
  const toggle    = header.querySelector( '.rsa-nav__toggle' );
  const mobileNav = document.getElementById( 'rsa-mobile-menu' );

  toggle?.addEventListener( 'click', () => {
    const open = toggle.getAttribute( 'aria-expanded' ) === 'true';
    toggle.setAttribute( 'aria-expanded', String( ! open ) );
    mobileNav?.classList.toggle( 'is-open', ! open );
    mobileNav?.setAttribute( 'aria-hidden', String( open ) );
    document.body.style.overflow = open ? '' : 'hidden';
  } );

  mobileNav?.querySelectorAll( 'a' ).forEach( link => {
    link.addEventListener( 'click', () => {
      toggle?.setAttribute( 'aria-expanded', 'false' );
      mobileNav.classList.remove( 'is-open' );
      mobileNav.setAttribute( 'aria-hidden', 'true' );
      document.body.style.overflow = '';
    } );
  } );

  // Scroll shadow
  const onScroll = () => {
    header.classList.toggle( 'scrolled', window.scrollY > 50 );
  };

  window.addEventListener( 'scroll', onScroll, { passive: true } );
  onScroll();

  // Smooth scroll for anchor links
  document.querySelectorAll( 'a[href^="#"]' ).forEach( anchor => {
    anchor.addEventListener( 'click', e => {
      const href = anchor.getAttribute( 'href' );
      if ( ! href || href === '#' ) return;

      const targetId = href.slice( 1 );
      const target   = document.getElementById( targetId );
      if ( ! target ) return;

      e.preventDefault();
      const adminBarH = document.body.classList.contains( 'admin-bar' )
        ? ( window.innerWidth <= 782 ? 46 : 32 )
        : 0;
      const headerH   = header.offsetHeight;
      const offsetTop = target.getBoundingClientRect().top + window.scrollY - headerH - adminBarH - 16;
      window.scrollTo( { top: offsetTop, behavior: 'smooth' } );
    } );
  } );
}
