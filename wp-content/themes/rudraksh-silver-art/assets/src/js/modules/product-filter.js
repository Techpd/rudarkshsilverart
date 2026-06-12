/**
 * Client-side product category filter.
 * Filters by data-filter attribute on item elements.
 */
export function initProductFilter() {
  document.querySelectorAll( '.rsa-filter-bar' ).forEach( bar => {
    const grid = bar.nextElementSibling;
    if ( ! grid ) return;

    bar.querySelectorAll( '.rsa-filter-btn' ).forEach( btn => {
      btn.addEventListener( 'click', () => {
        const filter = btn.dataset.filter;

        // Active button
        bar.querySelectorAll( '.rsa-filter-btn' ).forEach( b => b.classList.remove( 'active' ) );
        btn.classList.add( 'active' );

        // Show/hide items
        grid.querySelectorAll( '.rsa-product-item' ).forEach( item => {
          if ( filter === '*' ) {
            item.style.display = '';
          } else {
            const hasFilter = item.classList.contains( filter );
            item.style.display = hasFilter ? '' : 'none';
          }
        } );
      } );
    } );
  } );
}
