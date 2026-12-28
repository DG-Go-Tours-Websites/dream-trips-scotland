/**
 * All front-end behaviour. Pages are server rendered and readable without this file;
 * Alpine only adds menus, carousels, the survey and the enquiry modal.
 */
import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';
import carousel from './components/carousel';
import packagePager from './components/package-pager';
import quiz from './components/quiz';
import enquiryModal from './components/enquiry-modal';
import enquiryForm from './components/enquiry-form';
import cookieBanner from './components/cookie-banner';
import siteHeader from './components/site-header';
import backgroundVideo from './components/background-video';

Alpine.plugin(focus);
Alpine.data('carousel', carousel);
Alpine.data('packagePager', packagePager);
Alpine.data('quiz', quiz);
Alpine.data('enquiryModal', enquiryModal);
Alpine.data('enquiryForm', enquiryForm);
Alpine.data('cookieBanner', cookieBanner);
Alpine.data('siteHeader', siteHeader);
Alpine.data('backgroundVideo', backgroundVideo);

// Links that open the quote pop-up (<x-enquiry-link>). One listener serves them all.
document.addEventListener('click', (event) => {
    const link = event.target.closest('a[data-enquiry]');
    if (!link || event.ctrlKey || event.metaKey || event.shiftKey) return;

    event.preventDefault();
    window.dispatchEvent(new CustomEvent('open-enquiry', { detail: JSON.parse(link.dataset.enquiry) }));
});

window.Alpine = Alpine;
Alpine.start();
