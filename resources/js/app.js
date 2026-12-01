/**
 * All front-end behaviour. Pages are server rendered and readable without this file;
 * Alpine only adds menus, carousels, the survey and the enquiry modal.
 */
import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';
import carousel from './components/carousel';
import quiz from './components/quiz';
import enquiryModal from './components/enquiry-modal';
import siteHeader from './components/site-header';
import backgroundVideo from './components/background-video';

Alpine.plugin(focus);
Alpine.data('carousel', carousel);
Alpine.data('quiz', quiz);
Alpine.data('enquiryModal', enquiryModal);
Alpine.data('siteHeader', siteHeader);
Alpine.data('backgroundVideo', backgroundVideo);

window.Alpine = Alpine;
Alpine.start();
