<?php

namespace App\Support;

/** Built-in line icons (24x24), used by <x-icon> and offered in the admin. */
class Icons
{
    public const PATHS = [
        'phone' => '<path d="M5 3h4l2 5-2.5 1.5a11 11 0 0 0 6 6L16 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 2-2z"/>',
        'step-quote' => '<path d="M6 3h9l4 4v14H6z"/><path d="M15 3v4h4"/><path d="m8.500 11 1 1 1.500-1.700M13 11.500h3M8.500 15.500l1 1 1.500-1.700M13 16h2"/><path d="m14.500 19.500 5-5 1.200 1.200-5 5-1.700.500z"/>',
        'step-itinerary' => '<rect x="5" y="4.500" width="14" height="17" rx="1.500"/><path d="M9 4.500V3h6v1.500M9 3h6v2.500H9z"/><path d="m8 10 1 1 2-2M13 10.500h3M8 15l1 1 2-2M13 15.500h3"/>',
        'step-travel' => '<rect x="2.500" y="10" width="9" height="11" rx="1.500"/><path d="M5.500 10V8h3v2M5.500 13v5M8.500 13v5M4 21v1M10 21v1"/><g transform="translate(11.500 1.500) scale(.52)" stroke-width="1.700"><path d="M17.800 19.200 16 11l3.500-3.500C21 6 21.500 4 21 3c-1-.5-3 0-4.500 1.500L13 8 4.800 6.200c-.5-.1-.9.100-1.100.5l-.3.500c-.2.500-.1 1 .3 1.300L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.500 5.300c.3.400.8.500 1.300.3l.5-.2c.4-.3.6-.7.5-1.200z"/></g>',
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
        'map-pin' => '<path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.800-7 11-7 11z"/><circle cx="12" cy="10" r="2.500"/>',
        'flag-outline' => '<path d="M5 21V3"/><path d="M5 4.500c4-2.500 7 2.500 14 0v9c-7 2.500-10-2.500-14 0"/>',
        'heart' => '<path d="M12 20.500S3.500 15.200 3.500 9A4.500 4.500 0 0 1 12 7.200 4.500 4.500 0 0 1 20.500 9c0 6.200-8.500 11.500-8.500 11.500z"/>',
        'service-bell' => '<path d="M4 17.500a8 8 0 0 1 16 0M2.500 17.500h19v3h-19zM12 9.500v-2M10 7.500h4M5 8l1.200 1.200M19 8l-1.200 1.200"/>',
        'hourglass' => '<path d="M6.5 3h11M6.5 21h11M8 3v3.5c0 1.7.8 3.2 2.2 4.2L12 12l1.8-1.3A5.2 5.2 0 0 0 16 6.5V3M8 21v-3.5c0-1.7.8-3.2 2.2-4.2L12 12l1.8 1.3a5.2 5.2 0 0 1 2.2 4.2V21"/>',
        'award' => '<path d="M8 3h8v5.500a4 4 0 0 1-8 0z"/><path d="M8 5H4v1.500A3.500 3.500 0 0 0 8 10M16 5h4v1.500A3.500 3.500 0 0 1 16 10M12 12.500V17M9 21h6M10 17h4v4h-4zM19 14l.600 1.400L21 16l-1.400.600L19 18l-.600-1.400L17 16l1.400-.600z"/>',
        'shield-lock' => '<path d="M12 3 4 6v6c0 5 3.500 8 8 9 4.500-1 8-4 8-9V6z"/><rect x="8.500" y="11" width="7" height="5.500" rx="1"/><path d="M10 11V9.500a2 2 0 0 1 4 0V11"/>',
        'timer' => '<circle cx="12" cy="13.500" r="7.500"/><path d="M12 9.500v4l2.500 1.500M9.500 2.500h5M12 2.500V6M19 6.500l1.200-1.200"/>',
        'map-fold' => '<path d="M3 6.500 9 4l6 2.500L21 4v13.500L15 20l-6-2.500L3 20z"/><path d="M9 4v13.500M15 6.500V20"/>',
        'saltire' => '<rect x="2" y="5" width="20" height="14" rx="1" fill="currentColor" stroke="none"/><path d="M2 5l20 14M22 5L2 19" stroke="#fff" stroke-width="2.2"/>',
        'flag' => '<path fill="currentColor" d="M5 3v18M5 4h12l-2 4 2 4H5z"/>',
        'star' => '<path fill="currentColor" stroke="none" d="m12 2 3 6.300 6.900.900-5 4.800 1.300 6.800L12 17.500l-6.200 3.300L7.100 14l-5-4.800L9 8.300z"/>',
        'star-outline' => '<path d="m12 3 2.700 5.700 6.300.800-4.600 4.300 1.200 6.200L12 17l-5.600 3 1.200-6.200L3 9.500l6.300-.800z"/>',
        'check' => '<path d="m4 12.500 5 5L20 6.500"/>',
        'clock' => '<circle cx="12" cy="12" r="10" fill="currentColor" stroke="none"/><path stroke="#fff" d="M12 7v5l3 2"/>',
        'users' => '<g fill="currentColor" stroke="none"><circle cx="9" cy="8" r="4"/><path d="M1 20c0-4 3.600-6 8-6s8 2 8 6z"/><circle cx="17.500" cy="9" r="3"/><path d="M18 13.500c3 .300 5 2.200 5 5.500h-4c0-2.300-.800-4-2.400-5.200z"/></g>',
        'lock' => '<rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>',
        'check-circle' => '<circle cx="12" cy="12" r="9"/><path d="m8 12.500 3 3 5-6"/>',
        'x-circle' => '<circle cx="12" cy="12" r="9"/><path d="m9 9 6 6M15 9l-6 6"/>',
        'headset' => '<path d="M4 14v-2a8 8 0 0 1 16 0v2"/><rect x="3" y="13" width="4" height="6" rx="1.500"/><rect x="17" y="13" width="4" height="6" rx="1.500"/><path d="M19 19c0 1.500-2 2.500-5 2.500"/>',
        'chevron-down' => '<path d="m6 9 6 6 6-6"/>',
        'chevron-left' => '<path d="m15 5-7 7 7 7"/>',
        'chevron-right' => '<path d="m9 5 7 7-7 7"/>',
        'menu' => '<path d="M4 6h16M4 12h16M4 18h16"/>',
        'close' => '<path d="M6 6l12 12M18 6 6 18"/>',
        'calendar' => '<rect x="4" y="5" width="16" height="16" rx="2"/><path d="M4 10h16M8 3v4M16 3v4"/>',
        'arrow-right' => '<path d="M3 12h17M15 7l5 5-5 5"/>',
        'price' => '<rect x="5" y="3" width="14" height="18" rx="1"/><path d="M8 7h5M8 11h3M8 15h5M16 9v8M18 11h-3c-1 0-1 2 0 2h2c1 0 1 2 0 2h-3"/>',
        'phone-device' => '<rect x="6" y="2" width="12" height="20" rx="2"/><path d="M11 18h2M10 12l4-4M11 8h3v3"/>',
        'shield' => '<path d="M12 3 4 6v6c0 5 3.500 8 8 9 4.500-1 8-4 8-9V6z"/><path d="M12 7 8 8.500V12c0 2.500 1.500 4.500 4 5.500 2.500-1 4-3 4-5.500V8.500z"/>',
        'bookmark' => '<path d="M6 3h12v18l-6-4-6 4z"/>',
        'cash' => '<rect x="2" y="6" width="20" height="12" rx="1"/><circle cx="12" cy="12" r="3"/><path d="M5 9v6M19 9v6"/>',
        'quote' => '<path fill="currentColor" stroke="none" d="M3 5h8v7c0 4-2 6.500-6 7.500v-3c2-.700 3-2 3-3.500H3zm10 0h8v7c0 4-2 6.500-6 7.500v-3c2-.700 3-2 3-3.500h-5z"/>',
        // Survey tiles
        'flower' => '<circle cx="12" cy="9" r="2.500"/><path d="M12 6.500C10 1 15 1 12 6.500zM14.500 8c5-3 6 2 0 2M13.500 11c3 5-2 6-1.500.500M10.500 11c-3 5-7 1-1-1.500M9.500 8C4 5 8 1 11 6.800M12 12v10M12 18c-2-3-5-2-5-2s1 3 5 2"/>',
        'sun' => '<circle cx="12" cy="12" r="4"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M5 5l2 2M17 17l2 2M19 5l-2 2M7 17l-2 2"/>',
        'leaf' => '<path d="M20 4C9 4 5 9 5 14a5 5 0 0 0 5 5c8 0 10-9 10-15zM4 21c3-6 7-9 11-11"/>',
        'snow' => '<path d="M12 2v20M3.500 7l17 10M3.500 17l17-10M9 3.500 12 6l3-2.500M9 20.500 12 18l3 2.500M3 11l3.500-.500L5.500 7M21 13l-3.500.500 1 3.500M5.500 17l1-3.500L3 13M18.500 7l-1 3.500 3.500.500"/>',
        'bus' => '<rect x="4" y="3" width="16" height="15" rx="3"/><path d="M4 11h16M8 3v8M16 3v8M7 21v-3M17 21v-3"/><circle cx="8" cy="14.500" r=".8"/><circle cx="16" cy="14.500" r=".8"/>',
        'car' => '<path d="M3 16v-4l2.500-6h13L21 12v4zM3 12h18M6 16v3M18 16v3"/><circle cx="7" cy="14" r=".8"/><circle cx="17" cy="14" r=".8"/>',
        'wheel' => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="2.500"/><path d="M3.500 10.500 9.500 12M20.500 10.500 14.500 12M12 14.500V21"/>',
        'question' => '<circle cx="12" cy="12" r="9"/><path d="M9 9.500a3 3 0 1 1 4 2.800c-.700.300-1 .900-1 1.700M12 17.500v.1"/>',
        'money-1' => '<rect x="3" y="7" width="18" height="10" rx="1.500"/><circle cx="12" cy="12" r="2.500"/>',
        'money-2' => '<rect x="3" y="9" width="16" height="9" rx="1.500"/><path d="M6 6h15v9"/><circle cx="11" cy="13.500" r="2"/>',
        'money-3' => '<rect x="2" y="10" width="15" height="9" rx="1.500"/><path d="M5 7h15v9M8 4h14v9"/><circle cx="9.500" cy="14.500" r="2"/>',
        'thumbs-up' => '<path d="M7 11v10H3V11zM7 11l5-8c2 0 2.500 1.500 2 3.500L13 10h6a2 2 0 0 1 2 2.500l-2 7a2 2 0 0 1-2 1.500H7"/>',
        'scale' => '<path d="M12 3v18M7 21h10M4 7h16M4 7l-2 6a3 3 0 0 0 6 0zM20 7l-2 6a3 3 0 0 0 6 0z"/>',
        'search' => '<circle cx="10.500" cy="10.500" r="6.500"/><path d="m15.500 15.500 5 5"/>',
    ];

    /** Built-in names followed by the artwork files in public/images/icons. */
    public static function names(): array
    {
        $files = array_map(fn ($file) => basename($file, '.svg'), glob(public_path('images/icons/*.svg')) ?: []);

        return array_values(array_unique([...array_keys(self::PATHS), ...$files]));
    }
}
