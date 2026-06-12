/**
 * Animated number counter.
 * Usage: <span class="rsa-counter" data-target="5000">5000</span>
 */
export function initCounters() {
  const counters = document.querySelectorAll( '.rsa-counter' );
  if ( ! counters.length ) return;

  const observer = new IntersectionObserver( entries => {
    entries.forEach( entry => {
      if ( ! entry.isIntersecting ) return;
      animateCounter( entry.target );
      observer.unobserve( entry.target );
    } );
  }, { threshold: 0.5 } );

  counters.forEach( el => observer.observe( el ) );
}

function animateCounter( el ) {
  const raw    = el.dataset.target || el.textContent;
  const suffix = raw.replace( /[0-9]/g, '' ).trim();       // "+", "k", etc.
  const target = parseInt( raw.replace( /[^0-9]/g, '' ), 10 );
  if ( isNaN( target ) ) return;

  const duration = 1800;
  const startTime = performance.now();

  const update = ( currentTime ) => {
    const elapsed  = currentTime - startTime;
    const progress = Math.min( elapsed / duration, 1 );
    const eased    = easeOutExpo( progress );
    const current  = Math.floor( eased * target );

    el.textContent = current.toLocaleString( 'en-IN' ) + suffix;

    if ( progress < 1 ) requestAnimationFrame( update );
  };

  requestAnimationFrame( update );
}

function easeOutExpo( t ) {
  return t === 1 ? 1 : 1 - Math.pow( 2, -10 * t );
}
