/**
 * FAQ accordion — homepage custom markup.
 */
export function initFaq() {
  document.querySelectorAll( '.rsa-faq-accordion' ).forEach( accordion => {
    accordion.querySelectorAll( '.rsa-faq-question' ).forEach( btn => {
      btn.addEventListener( 'click', () => toggleFaqItem( btn ) );
    } );
  } );
}

function toggleFaqItem( btn ) {
  const item   = btn.closest( '.rsa-faq-item' );
  const answer = item?.querySelector( '.rsa-faq-answer' );
  if ( ! item || ! answer ) return;

  const isOpen = btn.getAttribute( 'aria-expanded' ) === 'true';

  item.closest( '.rsa-faq-accordion' )?.querySelectorAll( '.rsa-faq-item' ).forEach( other => {
    if ( other === item ) return;
    other.classList.remove( 'rsa-faq-item--open' );
    const otherBtn = other.querySelector( '.rsa-faq-question' );
    const otherAns = other.querySelector( '.rsa-faq-answer' );
    otherBtn?.setAttribute( 'aria-expanded', 'false' );
    if ( otherAns ) otherAns.hidden = true;
  } );

  btn.setAttribute( 'aria-expanded', String( ! isOpen ) );
  answer.hidden = isOpen;
  item.classList.toggle( 'rsa-faq-item--open', ! isOpen );
}
