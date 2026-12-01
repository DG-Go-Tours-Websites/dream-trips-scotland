{{--
    Google Tag Manager, only when a container id is saved in the site settings.
    Consent Mode starts with everything refused unless the visitor already chose otherwise.
--}}
@php $gtm = site('gtm_id'); @endphp
@if ($gtm && preg_match('/^GTM-[A-Z0-9]+$/', $gtm))
    <script>
        window.dataLayer = window.dataLayer || [];
        (function () {
            function gtag() { window.dataLayer.push(arguments); }
            var choice = (document.cookie.match(/(?:^|; )dts_consent=(a[01]m[01])/) || [])[1] || 'a0m0';
            var analytics = choice.charAt(1) === '1' ? 'granted' : 'denied';
            var marketing = choice.charAt(3) === '1' ? 'granted' : 'denied';
            gtag('consent', 'default', {
                analytics_storage: analytics, ad_storage: marketing,
                ad_user_data: marketing, ad_personalization: marketing, wait_for_update: 500
            });
        })();
    </script>
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','{{ $gtm }}');</script>
@endif
