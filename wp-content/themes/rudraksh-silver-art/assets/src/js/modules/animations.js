/**
 * Intersection Observer-based scroll animations.
 * Adds `is-visible` to elements with `data-animation` once they enter viewport.
 * Staggered via `data-delay` (integer ms set on element).
 */
export function initAnimations() {
  const elements = document.querySelectorAll( '[data-animation]' );
  if ( ! elements.length ) return;

  const observer = new IntersectionObserver(
    entries => {
      entries.forEach( entry => {
        if ( ! entry.isIntersecting ) return;
        const delay = entry.target.dataset.delay || 0;
        setTimeout( () => entry.target.classList.add( 'is-visible' ), +delay );
        observer.unobserve( entry.target );
      } );
    },
    { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
  );

  elements.forEach( el => observer.observe( el ) );
}
