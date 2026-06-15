/**
 * Inquiry form — AJAX submission with validation.
 */
export function initForms() {
  document.querySelectorAll( '.rsa-inquiry-form' ).forEach( form => {
    form.addEventListener( 'submit', handleFormSubmit );
  } );
}

async function handleFormSubmit( e ) {
  e.preventDefault();
  const form     = e.currentTarget;
  const btn      = form.querySelector( '.rsa-inquiry-submit, #rsa-inquiry-submit' );
  const response = form.querySelector( '.rsa-form-response, .rsa-form-message' );

  if ( ! validateForm( form ) ) return;

  // Loading state
  setLoading( btn, true );

  try {
    const data = new FormData( form );
    const res  = await fetch( window.RSA?.ajaxUrl || '/wp-admin/admin-ajax.php', {
      method: 'POST',
      body:   data,
      credentials: 'same-origin',
    } );

    const result = await res.json();

    if ( result.success ) {
      showMessage( response, result.data?.message || window.RSA?.i18n?.inquirySuccess || 'Thank you! We will be in touch soon.', 'success' );
      form.reset();
      // Fire GA4 event
      if ( window.gtag ) gtag( 'event', 'inquiry_submitted', { form_type: form.dataset.formType } );
    } else {
      showMessage( response, result.data?.message || window.RSA?.i18n?.inquiryError || 'Something went wrong.', 'error' );
    }
  } catch ( err ) {
    showMessage( response, window.RSA?.i18n?.inquiryError || 'Network error. Please call us directly.', 'error' );
  } finally {
    setLoading( btn, false );
  }
}

function validateForm( form ) {
  let valid = true;
  form.querySelectorAll( '[required]' ).forEach( field => {
    if ( ! field.value.trim() ) {
      field.classList.add( 'is-invalid' );
      valid = false;
    } else {
      field.classList.remove( 'is-invalid' );
    }
  } );

  const email = form.querySelector( 'input[type="email"]' );
  if ( email && email.value && ! /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test( email.value ) ) {
    email.classList.add( 'is-invalid' );
    valid = false;
  }

  return valid;
}

function setLoading( btn, loading ) {
  if ( ! btn ) return;
  const text    = btn.querySelector( '.rsa-btn__text' );
  const spinner = btn.querySelector( '.rsa-btn__loading' );
  if ( loading ) {
    btn.disabled = true;
    text?.style && ( text.style.display = 'none' );
    spinner?.style && ( spinner.style.display = 'flex' );
  } else {
    btn.disabled = false;
    text?.style && ( text.style.display = '' );
    spinner?.style && ( spinner.style.display = 'none' );
  }
}

function showMessage( el, msg, type ) {
  if ( ! el ) return;
  el.textContent = msg;
  el.className   = ( el.classList.contains( 'rsa-form-message' ) ? 'rsa-form-message' : 'rsa-form-response' ) + ' ' + type;
  el.scrollIntoView( { behavior: 'smooth', block: 'nearest' } );
}
