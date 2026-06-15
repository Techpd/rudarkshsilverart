/**
 * Rudraksh Silver Art — Main JS Entry
 * Lazy-loads feature modules for optimal performance.
 */

import '../scss/main.scss';
import 'bootstrap/js/dist/dropdown';
import 'bootstrap/js/dist/collapse';
import 'bootstrap/js/dist/modal';

import { initLoader }        from './modules/loader.js';
import { initHeader }        from './modules/header.js';
import { initAnimations }    from './modules/animations.js';
import { initCounters }      from './modules/counters.js';
import { initForms }         from './modules/forms.js';
import { initProductFilter } from './modules/product-filter.js';
import { initLightbox }      from './modules/lightbox.js';
import { initSwipers }       from './modules/swipers.js';
import { initProductGallery }from './modules/product-gallery.js';
import { initFaq }           from './modules/faq.js';

document.addEventListener( 'DOMContentLoaded', () => {
  initLoader();
  initHeader();
  initAnimations();
  initCounters();
  initForms();
  initFaq();
  initProductFilter();
  initSwipers();
  initProductGallery();

  // Lightbox — lazy load only when gallery exists
  if ( document.querySelector( '.rsa-gallery-link' ) ) {
    initLightbox();
  }
} );
