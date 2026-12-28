@props(['name'])
{{-- Thin line icons for the Small Group Tours figures strip (the old page used an icon font): drawn on a 35px grid, 1.5px strokes. --}}
<svg viewBox="0 0 35 35" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes }}>
    @switch($name)
        @case('car')
            <path d="M8.5 15 10.6 8.4c.3-1 1.1-1.7 2.1-1.7h9.6c1 0 1.8.7 2.1 1.7L26.5 15"/>
            <path d="M11.6 14.5 13 9.4h9l1.4 5.1z"/>
            <rect x="3.5" y="14.8" width="28" height="13.2" rx="3"/>
            <path d="M3.5 16.3H1.6v2.2h2M31.5 16.3h1.9v2.2h-2"/>
            <ellipse cx="9.6" cy="21.2" rx="2.6" ry="1.7"/>
            <ellipse cx="25.4" cy="21.2" rx="2.6" ry="1.7"/>
            <rect x="14" y="19.6" width="7" height="5"/>
            <path d="M14 22.1h7M16 19.6v5M19 19.6v5"/>
            <path d="M6.5 28v3h4.2v-3M24.3 28v3h4.2v-3"/>
            <path d="M3.3 1.5v4M1.3 3.5h4M31.7 1.5v4M29.7 3.5h4"/>
        @break
        @case('flag-outline')
            <circle cx="8.5" cy="3.2" r="1.7"/>
            <path d="M8.5 4.9V33.5M5 33.5h7"/>
            <path d="M8.5 6.4h21l-4.6 5.4 4.6 5.4h-21"/>
            <path d="M8.5 10.4h6M8.5 14.4h6"/>
        @break
        @case('users')
            <path d="M5 29V25.6c0-1.6 1-2.9 2.6-3.4l4.1-1.2"/>
            <path d="M12 8.4c-2.4 0-4 1.9-4 4.5 0 2.7 1.6 5.3 4 5.3s4-2.6 4-5.3c0-.9-.2-1.7-.6-2.4C14 9.2 13 8.4 12 8.4z"/>
            <path d="M16.4 20.4l3.4 1.4"/>
            <circle cx="24.2" cy="12.6" r="5.2"/>
            <path d="M19.2 11.8c1.6-.4 3.6-1.3 4.4-3 1.6 1.7 3.6 2.4 5.2 2.6"/>
            <path d="M15.8 33.4v-6.2c0-1.9 1.2-3.4 3-3.9l5.4-1.5 5.4 1.5c1.8.5 3 2 3 3.9v6.2z"/>
            <path d="M21.4 22.9l2.8 3.6 2.8-3.6"/>
        @break
        @case('map-pin')
            <clipPath id="stat-map"><rect x="2" y="9" width="31" height="23" rx="2.4"/></clipPath>
            <rect x="2" y="9" width="31" height="23" rx="2.4"/>
            <g clip-path="url(#stat-map)">
                <path d="M2 32 16 9M9 32 23 9M16 32 30 9M23 32 37 9M-5 32 9 9M2 9l14 23M9 9l14 23M16 9l14 23M23 9l14 23M-5 9l14 23"/>
            </g>
            <path fill="#f0f3f7" d="M8.2 14.4C5.4 10.6 4.6 9.2 4.6 7.3a3.6 3.6 0 017.2 0c0 1.9-.8 3.3-3.6 7.1z"/>
            <circle cx="8.2" cy="7.3" r="1.3" fill="#f0f3f7"/>
            <path fill="#f0f3f7" d="M28.3 18.4c-2.3-3.1-3.1-4.4-3.1-6a3.1 3.1 0 016.2 0c0 1.6-.8 2.9-3.1 6z"/>
            <circle cx="28.3" cy="12.4" r="1.1" fill="#f0f3f7"/>
        @break
    @endswitch
</svg>
