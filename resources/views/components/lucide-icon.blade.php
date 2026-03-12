@props(['name', 'size' => 20, 'stroke' => 2, 'class' => '', 'fill' => 'none'])

@php
    $iconClasses = "inline-block {$class}";
@endphp

@switch($name)
    @case('dashboard')
        <svg {{ $attributes->merge(['class' => $iconClasses]) }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="{{ $fill }}" stroke="currentColor" stroke-width="{{ $stroke }}" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="3" width="7" height="7"></rect>
            <rect x="14" y="3" width="7" height="7"></rect>
            <rect x="14" y="14" width="7" height="7"></rect>
            <rect x="3" y="14" width="7" height="7"></rect>
        </svg>
        @break

    @case('globe')
        <svg {{ $attributes->merge(['class' => $iconClasses]) }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="{{ $fill }}" stroke="currentColor" stroke-width="{{ $stroke }}" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"></circle>
            <path d="M2 12h20"></path>
            <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
        </svg>
        @break

    @case('map-pin')
        <svg {{ $attributes->merge(['class' => $iconClasses]) }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="{{ $fill }}" stroke="currentColor" stroke-width="{{ $stroke }}" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
            <circle cx="12" cy="10" r="3"></circle>
        </svg>
        @break

    @case('layers')
        <svg {{ $attributes->merge(['class' => $iconClasses]) }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="{{ $fill }}" stroke="currentColor" stroke-width="{{ $stroke }}" stroke-linecap="round" stroke-linejoin="round">
            <polygon points="12 2 20 7 20 17 12 22 4 17 4 7 12 2"></polygon>
            <polyline points="12 12 20 7"></polyline>
            <polyline points="12 12 12 22"></polyline>
            <polyline points="12 12 4 7"></polyline>
        </svg>
        @break

    @case('building-2')
        <svg {{ $attributes->merge(['class' => $iconClasses]) }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="{{ $fill }}" stroke="currentColor" stroke-width="{{ $stroke }}" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 21h18v-2a6 6 0 0 0-6-6h-6a6 6 0 0 0-6 6v2z"></path>
            <rect x="3" y="5" width="18" height="12"></rect>
            <path d="M9 5V3a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2"></path>
        </svg>
        @break

    @case('school')
        <svg {{ $attributes->merge(['class' => $iconClasses]) }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="{{ $fill }}" stroke="currentColor" stroke-width="{{ $stroke }}" stroke-linecap="round" stroke-linejoin="round">
            <path d="M22 10v6M2 10l10-5 10 5-10 5-10-5z"></path>
            <polyline points="2 10 2 20 22 20 22 10"></polyline>
            <polyline points="2 20 10 14 10 20"></polyline>
            <polyline points="14 14 14 20"></polyline>
        </svg>
        @break

    @case('users')
        <svg {{ $attributes->merge(['class' => $iconClasses]) }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="{{ $fill }}" stroke="currentColor" stroke-width="{{ $stroke }}" stroke-linecap="round" stroke-linejoin="round">
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
            <circle cx="9" cy="7" r="4"></circle>
            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
        </svg>
        @break

    @case('user-check')
        <svg {{ $attributes->merge(['class' => $iconClasses]) }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="{{ $fill }}" stroke="currentColor" stroke-width="{{ $stroke }}" stroke-linecap="round" stroke-linejoin="round">
            <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
            <circle cx="8.5" cy="7" r="4"></circle>
            <polyline points="17 11 19 13 23 9"></polyline>
        </svg>
        @break

    @case('book-open')
        <svg {{ $attributes->merge(['class' => $iconClasses]) }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="{{ $fill }}" stroke="currentColor" stroke-width="{{ $stroke }}" stroke-linecap="round" stroke-linejoin="round">
            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2zM22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
        </svg>
        @break

    @case('graduation-cap')
        <svg {{ $attributes->merge(['class' => $iconClasses]) }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="{{ $fill }}" stroke="currentColor" stroke-width="{{ $stroke }}" stroke-linecap="round" stroke-linejoin="round">
            <polygon points="12 2 15.09 10.26 24 10.27 17.18 16.70 19.34 25.07 12 19.64 4.66 25.07 6.82 16.70 0 10.27 8.91 10.26 12 2"></polygon>
        </svg>
        @break

    @case('hard-hat')
        <svg {{ $attributes->merge(['class' => $iconClasses]) }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="{{ $fill }}" stroke="currentColor" stroke-width="{{ $stroke }}" stroke-linecap="round" stroke-linejoin="round">
            <path d="M6 8h12M4 13v4a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-4"></path>
            <path d="M5.5 13L4 9a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2l-1.5 4"></path>
        </svg>
        @break

    @case('hammer')
        <svg {{ $attributes->merge(['class' => $iconClasses]) }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="{{ $fill }}" stroke="currentColor" stroke-width="{{ $stroke }}" stroke-linecap="round" stroke-linejoin="round">
            <path d="M9 3v6m6 0v6m3-9a2 2 0 1 0-4 0"></path>
            <path d="M9 9h6v3H9zm0-6h6v3H9z"></path>
            <circle cx="12" cy="3" r="2"></circle>
        </svg>
        @break

    @case('eye')
        <svg {{ $attributes->merge(['class' => $iconClasses]) }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="{{ $fill }}" stroke="currentColor" stroke-width="{{ $stroke }}" stroke-linecap="round" stroke-linejoin="round">
            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
            <circle cx="12" cy="12" r="3"></circle>
        </svg>
        @break

    @case('edit')
        <svg {{ $attributes->merge(['class' => $iconClasses]) }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="{{ $fill }}" stroke="currentColor" stroke-width="{{ $stroke }}" stroke-linecap="round" stroke-linejoin="round">
            <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path>
        </svg>
        @break

    @case('trash-2')
        <svg {{ $attributes->merge(['class' => $iconClasses]) }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="{{ $fill }}" stroke="currentColor" stroke-width="{{ $stroke }}" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="3 6 5 6 21 6"></polyline>
            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
            <line x1="10" y1="11" x2="10" y2="17"></line>
            <line x1="14" y1="11" x2="14" y2="17"></line>
        </svg>
        @break

    @case('plus')
        <svg {{ $attributes->merge(['class' => $iconClasses]) }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="{{ $fill }}" stroke="currentColor" stroke-width="{{ $stroke }}" stroke-linecap="round" stroke-linejoin="round">
            <line x1="12" y1="5" x2="12" y2="19"></line>
            <line x1="5" y1="12" x2="19" y2="12"></line>
        </svg>
        @break

    @case('check-circle')
        <svg {{ $attributes->merge(['class' => $iconClasses]) }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="{{ $fill }}" stroke="currentColor" stroke-width="{{ $stroke }}" stroke-linecap="round" stroke-linejoin="round">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
            <polyline points="22 4 12 14.01 9 11.01"></polyline>
        </svg>
        @break

    @case('alert-circle')
        <svg {{ $attributes->merge(['class' => $iconClasses]) }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="{{ $fill }}" stroke="currentColor" stroke-width="{{ $stroke }}" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"></circle>
            <line x1="12" y1="8" x2="12" y2="12"></line>
            <line x1="12" y1="16" x2="12.01" y2="16"></line>
        </svg>
        @break

    @case('chevron-down')
        <svg {{ $attributes->merge(['class' => $iconClasses]) }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="{{ $fill }}" stroke="currentColor" stroke-width="{{ $stroke }}" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="6 9 12 15 18 9"></polyline>
        </svg>
        @break

    @case('settings')
        <svg {{ $attributes->merge(['class' => $iconClasses]) }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="{{ $fill }}" stroke="currentColor" stroke-width="{{ $stroke }}" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="3"></circle>
            <path d="M12 1v6m0 6v6M4.22 4.22l4.24 4.24m3.08 3.08l4.24 4.24M1 12h6m6 0h6m-17.78 7.78l4.24-4.24m3.08-3.08l4.24-4.24"></path>
        </svg>
        @break

    @case('log-out')
        <svg {{ $attributes->merge(['class' => $iconClasses]) }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="{{ $fill }}" stroke="currentColor" stroke-width="{{ $stroke }}" stroke-linecap="round" stroke-linejoin="round">
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
            <polyline points="16 17 21 12 16 7"></polyline>
            <line x1="21" y1="12" x2="9" y2="12"></line>
        </svg>
        @break

    @case('user')
        <svg {{ $attributes->merge(['class' => $iconClasses]) }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="{{ $fill }}" stroke="currentColor" stroke-width="{{ $stroke }}" stroke-linecap="round" stroke-linejoin="round">
            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
            <circle cx="12" cy="7" r="4"></circle>
        </svg>
        @break

    @case('bar-chart')
        <svg {{ $attributes->merge(['class' => $iconClasses]) }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="{{ $fill }}" stroke="currentColor" stroke-width="{{ $stroke }}" stroke-linecap="round" stroke-linejoin="round">
            <line x1="12" y1="20" x2="12" y2="10"></line>
            <line x1="18" y1="20" x2="18" y2="4"></line>
            <line x1="6" y1="20" x2="6" y2="16"></line>
        </svg>
        @break

    @case('inbox')
        <svg {{ $attributes->merge(['class' => $iconClasses]) }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="{{ $fill }}" stroke="currentColor" stroke-width="{{ $stroke }}" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="22 12 18 12 15 21 9 21 6 12 2 12"></polyline>
            <path d="M6 12a6 6 0 0 0 12 0"></path>
        </svg>
        @break

    @case('file-text')
        <svg {{ $attributes->merge(['class' => $iconClasses]) }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="{{ $fill }}" stroke="currentColor" stroke-width="{{ $stroke }}" stroke-linecap="round" stroke-linejoin="round">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
            <polyline points="14 2 14 8 20 8"></polyline>
            <line x1="12" y1="13" x2="12" y2="17"></line>
            <line x1="9" y1="15" x2="15" y2="15"></line>
        </svg>
        @break

    @default
        <!-- Default fallback icon -->
        <svg {{ $attributes->merge(['class' => $iconClasses]) }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="{{ $fill }}" stroke="currentColor" stroke-width="{{ $stroke }}" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"></circle>
            <polyline points="12 6 12 12 16 14"></polyline>
        </svg>
        @break
@endswitch
