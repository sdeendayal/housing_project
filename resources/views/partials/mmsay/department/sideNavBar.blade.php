@php

    $isActive = fn(array|string $patterns) => collect((array) $patterns)->contains(
        fn($pattern) => request()->is($pattern),
    );

    $menuClass = function (array|string $patterns) use ($isActive) {
        return $isActive($patterns)
            ? 'border-indigo-100 bg-indigo-50 text-indigo-600 shadow-sm'
            : 'border-transparent text-slate-600 hover:bg-slate-50 hover:text-slate-900';
    };

    $iconClass = function (array|string $patterns) use ($isActive) {
        return $isActive($patterns)
            ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-200'
            : 'bg-slate-100 text-slate-500 group-hover:bg-indigo-50 group-hover:text-indigo-600';
    };

    $cmsRoutes = [
        'mmsay-department-add-banner*',

        'mmsay-department-add-news*',

        'add-news*',

        'upload-notice*',

        'manage-notice*',

        'upload-tender*',

        'manage-tender*',
    ];

    $cmsIsActive = $isActive($cmsRoutes);

    $dashboardFilters = array_filter(
        request()->only(['district_id', 'city_id', 'sector_id']),

        fn($value) => $value !== null && $value !== '',
    );

    $filteredUrl = fn(string $path) => url($path) .
        ($dashboardFilters ? '?' . http_build_query($dashboardFilters) : '');
@endphp

@php

    $propertyView = request('property_view', 'registration');

    $propertyUrl = function (string $view) use ($dashboardFilters) {
        return url('mmsay-department-property-registration') .
            '?' .
            http_build_query(
                array_merge($dashboardFilters, [
                    'property_view' => $view,
                ]),
            );
    };

    $propertyMenuClass = function (string $view) use ($propertyView) {
        return request()->is('mmsay-department-property-registration*') && $propertyView === $view
            ? 'border-indigo-100 bg-indigo-50 text-indigo-600 shadow-sm'
            : 'border-transparent text-slate-600 hover:bg-slate-50 hover:text-slate-900';
    };

    $propertyIconClass = function (string $view) use ($propertyView) {
        return request()->is('mmsay-department-property-registration*') && $propertyView === $view
            ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-200'
            : 'bg-slate-100 text-slate-500 group-hover:bg-indigo-50 group-hover:text-indigo-600';
    };

@endphp

<style>
    /* Clean, crisp sidebar navigation styles (zero heavy animation overhead) */
    .sidebar-scroll {
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 transparent;
    }

    .sidebar-scroll::-webkit-scrollbar {
        width: 4px;
    }

    .sidebar-scroll::-webkit-scrollbar-track {
        background: transparent;
    }

    .sidebar-scroll::-webkit-scrollbar-thumb {
        background-color: #cbd5e1;
        border-radius: 9999px;
    }

    .sidebar-scroll a {
        position: relative;
    }

    .sidebar-scroll a.bg-indigo-50::after {
        content: '';
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 3px;
        height: 55%;
        border-radius: 0 9999px 9999px 0;
        background: linear-gradient(180deg, #4f46e5, #2563eb);
    }

    #departmentSidebar {
        width: 17.5rem;
        max-width: calc(100vw - 3rem);
        transform: translateX(-100%);
        transition: transform 240ms cubic-bezier(.4, 0, .2, 1);
        will-change: transform;
    }

    #departmentSidebar.is-mobile-open {
        transform: translateX(0);
    }

    #departmentSidebarOverlay {
        opacity: 0;
        visibility: hidden;
        transition: opacity 200ms ease, visibility 200ms ease;
    }

    #departmentSidebarOverlay.is-mobile-open {
        opacity: 1;
        visibility: visible;
    }

    @media (min-width: 1024px) {
        #departmentSidebar {
            width: 13rem;
            max-width: none;
            transform: translateX(0);
        }

        #departmentSidebarOverlay,
        #departmentSidebarToggle,
        #departmentSidebarClose {
            display: none !important;
        }
    }

    @media (max-width: 1023.98px) {
        body .ml-52 {
            margin-left: 0 !important;
        }

        body .left-52 {
            left: 0 !important;
        }
    }
</style>

<button type="button" id="departmentSidebarToggle" aria-label="Open navigation menu" aria-controls="departmentSidebar"
    aria-expanded="false"
    class="fixed left-3 top-3 z-[60] inline-flex h-10 w-10 items-center justify-center rounded-xl border border-indigo-100 bg-white text-indigo-600 shadow-lg shadow-slate-900/10 transition hover:bg-indigo-50 focus:outline-none focus:ring-2 focus:ring-indigo-200 lg:hidden">
    <span class="material-symbols-outlined text-[21px]">menu</span>
</button>

<div id="departmentSidebarOverlay" class="fixed inset-0 z-40 bg-slate-950/45 backdrop-blur-[2px] lg:hidden"
    aria-hidden="true"></div>

<aside id="departmentSidebar" aria-label="Department navigation"
    class="fixed inset-y-0 left-0 z-50 flex flex-col border-r border-slate-200/90 bg-white shadow-[2px_0_16px_rgba(15,23,42,0.06)]">

    {{-- Brand --}}
    <div class="flex h-16 shrink-0 items-center gap-2.5 border-b border-slate-100 bg-gradient-to-r from-slate-50/70 to-white px-3">
        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-600 to-blue-600 text-white shadow-sm shadow-indigo-200">
            <img src="{{ asset('images/Haryana_emblem.png') }}" alt="Haryana State Emblem"
                class="h-6 w-6 object-contain brightness-0 invert" />
        </div>

        <div class="min-w-0 leading-tight">
            <h1 class="truncate text-[12.5px] font-bold text-slate-800 notranslate" translate="no">
                <span class="lang-show-en">Housing For All</span>
                <span class="lang-show-hi">हाउसिंग फॉर ऑल</span>
            </h1>
            <p class="mt-0.5 text-[9px] font-bold uppercase tracking-wider text-indigo-600">
                Department Portal
            </p>
        </div>

        <button type="button" id="departmentSidebarClose" aria-label="Close navigation menu"
            class="ml-auto inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-700 lg:hidden">
            <span class="material-symbols-outlined text-[19px]">close</span>
        </button>
    </div>

    {{-- Navigation --}}
    <nav class="sidebar-scroll flex-1 overflow-y-auto px-2 py-2.5">

        <p class="mb-1 px-2.5 text-[9px] font-bold uppercase tracking-[0.16em] text-slate-400">
            Overview
        </p>

        {{-- Dashboard --}}
        <a href="{{ url('mmsay-department-dashboard') }}"
            class="group mb-0.5 flex items-center gap-2 rounded-lg border px-2 py-1.5 text-[11.5px] font-medium transition-colors duration-150
               {{ $menuClass('mmsay-department-dashboard*') }}">
            <span class="material-symbols-outlined flex h-7 w-7 shrink-0 items-center justify-center rounded-md text-[16px] transition-colors
                   {{ $iconClass('mmsay-department-dashboard*') }}">
                dashboard
            </span>
            <span class="min-w-0 flex-1 whitespace-normal leading-tight">
                Dashboard
            </span>
            @if ($isActive('mmsay-department-dashboard*'))
                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-indigo-600"></span>
            @endif
        </a>

        <p class="mb-1 mt-3.5 px-2.5 text-[9px] font-bold uppercase tracking-[0.16em] text-slate-400">
            Reports
        </p>

        <a href="{{ route('physical-verification.report') }}"
            class="group mb-0.5 flex items-center gap-2 rounded-lg border px-2 py-1.5 text-[11.5px] font-medium transition-colors duration-150
               {{ $menuClass('physical-verification-report*') }}">
            <span class="material-symbols-outlined flex h-7 w-7 shrink-0 items-center justify-center rounded-md text-[16px] transition-colors
                   {{ $iconClass('physical-verification-report*') }}">
                fact_check
            </span>
            <span class="min-w-0 flex-1 whitespace-normal leading-tight">
                Physical Verification Report
            </span>
            @if ($isActive('physical-verification-report*'))
                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-indigo-600"></span>
            @endif
        </a>

        <a href="{{ route('physical-verification.eligible-caste-wise') }}"
            class="group mb-0.5 flex items-center gap-2 rounded-lg border px-2 py-1.5 text-[11.5px] font-medium transition-colors duration-150
               {{ $menuClass('physical-verification-eligible-caste-wise*') }}">
            <span class="material-symbols-outlined flex h-7 w-7 shrink-0 items-center justify-center rounded-md text-[16px] transition-colors
                   {{ $iconClass('physical-verification-eligible-caste-wise*') }}">
                groups
            </span>
            <span class="min-w-0 flex-1 whitespace-normal leading-tight">
                Caste-wise Eligible Report
            </span>
            @if ($isActive('physical-verification-eligible-caste-wise*'))
                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-indigo-600"></span>
            @endif
        </a>

        <p class="mb-1 mt-3.5 px-2.5 text-[9px] font-bold uppercase tracking-[0.16em] text-slate-400">
            Property
        </p>

        {{-- Property Registration --}}
        @php
            $oldRegistrationActive =
                request()->routeIs('old-registrations.*') || request()->is('mmsay-department-old-registrations*');

            $oldRegistrationUrl = route(
                'old-registrations.index',
                array_filter([
                    'district_id' => request('district_id'),
                    'city_id' => request('city_id'),
                    'sector_id' => request('sector_id'),
                ]),
            );
        @endphp

        <a href="{{ $oldRegistrationUrl }}"
            class="group mb-0.5 flex items-center gap-2 rounded-lg border px-2 py-1.5 text-[11.5px] font-medium transition-colors duration-150
               {{ $oldRegistrationActive
                   ? 'border-indigo-100 bg-indigo-50 text-indigo-600 shadow-sm'
                   : 'border-transparent text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
            <span class="material-symbols-outlined flex h-7 w-7 shrink-0 items-center justify-center rounded-md text-[16px] transition-colors
                   {{ $oldRegistrationActive
                       ? 'bg-indigo-600 text-white shadow-sm'
                       : 'bg-slate-100 text-slate-500 group-hover:bg-indigo-50 group-hover:text-indigo-600' }}">
                app_registration
            </span>
            <span class="min-w-0 flex-1 whitespace-normal leading-tight">
                Property Registration
            </span>
            @if ($oldRegistrationActive)
                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-indigo-600"></span>
            @endif
        </a>

        {{-- Draw --}}
        <a href="{{ $filteredUrl('mmsay-department-draw') }}"
            class="group mb-0.5 flex items-center gap-2 rounded-lg border px-2 py-1.5 text-[11.5px] font-medium transition-colors duration-150
               {{ $menuClass('mmsay-department-draw*') }}">
            <span class="material-symbols-outlined flex h-7 w-7 shrink-0 items-center justify-center rounded-md text-[16px] transition-colors
                   {{ $iconClass('mmsay-department-draw*') }}">
                casino
            </span>
            <span class="min-w-0 flex-1 whitespace-normal leading-tight">
                Draw
            </span>
            @if ($isActive('mmsay-department-draw*'))
                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-indigo-600"></span>
            @endif
        </a>

        {{-- Allotted Properties --}}
        <a href="{{ $propertyUrl('allotted') }}"
            class="group mb-0.5 flex items-center gap-2 rounded-lg border px-2 py-1.5 text-[11.5px] font-medium transition-colors duration-150
               {{ $propertyMenuClass('allotted') }}">
            <span class="material-symbols-outlined flex h-7 w-7 shrink-0 items-center justify-center rounded-md text-[16px] transition-colors
                   {{ $propertyIconClass('allotted') }}">
                location_city
            </span>
            <span class="min-w-0 flex-1 whitespace-normal leading-tight">
                Allotted Properties
            </span>
            @if (request()->is('mmsay-department-property-registration*') && $propertyView === 'allotted')
                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-indigo-600"></span>
            @endif
        </a>

        {{-- EMI Calculation --}}
        <a href="{{ url('mmsay-department-property-emi-calculation') }}"
            class="group mb-0.5 flex items-center gap-2 rounded-lg border px-2 py-1.5 text-[11.5px] font-medium transition-colors duration-150
               {{ $menuClass('mmsay-department-property-emi-calculation*') }}">
            <span class="material-symbols-outlined flex h-7 w-7 shrink-0 items-center justify-center rounded-md text-[16px] transition-colors
                   {{ $iconClass('mmsay-department-property-emi-calculation*') }}">
                calculate
            </span>
            <span class="min-w-0 flex-1 leading-tight">
                EMI Calculation
            </span>
            @if ($isActive('mmsay-department-property-emi-calculation*'))
                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-indigo-600"></span>
            @endif
        </a>

        {{-- Site Engineer --}}
        <a href="{{ url('mmsay-department-add-district-officer') }}"
            class="group mb-0.5 flex items-center gap-2 rounded-lg border px-2 py-1.5 text-[11.5px] font-medium transition-colors duration-150
               {{ $menuClass('mmsay-department-add-district-officer*') }}">
            <span class="material-symbols-outlined flex h-7 w-7 shrink-0 items-center justify-center rounded-md text-[16px] transition-colors
                   {{ $iconClass('mmsay-department-add-district-officer*') }}">
                engineering
            </span>
            <span class="min-w-0 flex-1 whitespace-normal leading-tight">
                Site Engineer
            </span>
            @if ($isActive('mmsay-department-add-district-officer*'))
                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-indigo-600"></span>
            @endif
        </a>

        <p class="mb-1 mt-3.5 px-2.5 text-[9px] font-bold uppercase tracking-[0.16em] text-slate-400">
            Payment Reports
        </p>

        {{-- Full Payment --}}
        <a href="{{ $filteredUrl('full-paid-properties') }}"
            class="group mb-0.5 flex items-center gap-2 rounded-lg border px-2 py-1.5 text-[11.5px] font-medium transition-colors duration-150
               {{ $menuClass('full-paid-properties*') }}">
            <span class="material-symbols-outlined flex h-7 w-7 shrink-0 items-center justify-center rounded-md text-[16px] transition-colors
                   {{ $iconClass('full-paid-properties*') }}">
                task_alt
            </span>
            <span class="min-w-0 flex-1 whitespace-normal leading-tight">Full Payment</span>
            @if ($isActive('full-paid-properties*'))
                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-indigo-600"></span>
            @endif
        </a>

        {{-- Partial Payment --}}
        <a href="{{ $filteredUrl('partial-paid-properties') }}"
            class="group mb-0.5 flex items-center gap-2 rounded-lg border px-2 py-1.5 text-[11.5px] font-medium transition-colors duration-150
               {{ $menuClass(['partial-paid-properties*', 'pending-properties*']) }}">
            <span class="material-symbols-outlined flex h-7 w-7 shrink-0 items-center justify-center rounded-md text-[16px] transition-colors
                   {{ $iconClass(['partial-paid-properties*', 'pending-properties*']) }}">
                pending_actions
            </span>
            <span class="min-w-0 flex-1 whitespace-normal leading-tight">Partial Payment</span>
            @if ($isActive(['partial-paid-properties*', 'pending-properties*']))
                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-indigo-600"></span>
            @endif
        </a>

        <p class="mb-1 mt-3.5 px-2.5 text-[9px] font-bold uppercase tracking-[0.16em] text-slate-400">
            Possession
        </p>

        {{-- Physical Possession Eligible --}}
        <a href="{{ route('physical.possession.index', $dashboardFilters) }}"
            class="group mb-0.5 flex items-center gap-2 rounded-lg border px-2 py-1.5 text-[11.5px] font-medium transition-colors duration-150
               {{ $menuClass('mmsay-department-physical-possession') }}">
            <span class="material-symbols-outlined flex h-7 w-7 shrink-0 items-center justify-center rounded-md text-[16px] transition-colors
                   {{ $iconClass('mmsay-department-physical-possession') }}">
                real_estate_agent
            </span>
            <span class="min-w-0 flex-1 whitespace-normal leading-tight">
                Possession Eligible
            </span>
            @if ($isActive('mmsay-department-physical-possession'))
                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-indigo-600"></span>
            @endif
        </a>

        {{-- Physical Possession Not Eligible --}}
        <a href="{{ route('physical.possession.not-eligible', $dashboardFilters) }}"
            class="group mb-0.5 flex items-center gap-2 rounded-lg border px-2 py-1.5 text-[11.5px] font-medium transition-colors duration-150
               {{ $menuClass('mmsay-department-physical-possession/not-eligible*') }}">
            <span class="material-symbols-outlined flex h-7 w-7 shrink-0 items-center justify-center rounded-md text-[16px] transition-colors
                   {{ $iconClass('mmsay-department-physical-possession/not-eligible*') }}">
                block
            </span>
            <span class="min-w-0 flex-1 whitespace-normal leading-tight">
                Possession Not Eligible
            </span>
            @if ($isActive('mmsay-department-physical-possession/not-eligible*'))
                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-indigo-600"></span>
            @endif
        </a>

        <p class="mb-1 mt-3.5 px-2.5 text-[9px] font-bold uppercase tracking-[0.16em] text-slate-400">
            Management
        </p>

        {{-- CMS Management --}}
        <div x-data="{ cmsOpen: {{ $cmsIsActive ? 'true' : 'false' }} }">
            <button type="button" @click="cmsOpen = !cmsOpen"
                class="group flex w-full items-center gap-2 rounded-lg border px-2 py-1.5 text-left text-[11.5px] font-medium transition-colors duration-150
                   {{ $cmsIsActive
                       ? 'border-indigo-100 bg-indigo-50 text-indigo-600 shadow-sm'
                       : 'border-transparent text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <span class="material-symbols-outlined flex h-7 w-7 shrink-0 items-center justify-center rounded-md text-[16px] transition-colors
                       {{ $cmsIsActive
                           ? 'bg-indigo-600 text-white'
                           : 'bg-slate-100 text-slate-500 group-hover:bg-indigo-50 group-hover:text-indigo-600' }}">
                    edit_square
                </span>
                <span class="min-w-0 flex-1 whitespace-normal leading-tight">
                    CMS Management
                </span>
                <span class="material-symbols-outlined text-[16px] transition-transform duration-200"
                    :class="{ 'rotate-180': cmsOpen }">
                    expand_more
                </span>
            </button>

            {{-- CMS submenu --}}
            <div x-cloak x-show="cmsOpen" x-collapse class="ml-5 mt-1 space-y-0.5 border-l border-slate-200 pl-2.5">
                <a href="{{ url('mmsay-department-add-banner') }}"
                    class="flex items-center gap-2 rounded-md px-2.5 py-1.5 text-[11px] font-medium transition-colors
                       {{ $isActive('mmsay-department-add-banner*')
                           ? 'bg-indigo-50 text-indigo-600'
                           : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800' }}">
                    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                    Add Banner
                </a>

                <a href="{{ url('mmsay-department-add-news') }}"
                    class="flex items-center gap-2 rounded-md px-2.5 py-1.5 text-[11px] font-medium transition-colors
                       {{ $isActive(['mmsay-department-add-news*', 'add-news*'])
                           ? 'bg-indigo-50 text-indigo-600'
                           : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800' }}">
                    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                    Add News
                </a>
            </div>
        </div>
    </nav>

    {{-- Footer --}}
    <div class="shrink-0 border-t border-slate-100 bg-slate-50/70 p-2.5">
        <div class="mb-2 flex items-center gap-2.5 rounded-lg border border-slate-200/80 bg-white px-2.5 py-2">
            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-indigo-600 to-blue-600 text-[11px] font-bold text-white shadow-sm">
                {{ strtoupper(substr(auth()->user()->name ?? 'D', 0, 1)) }}
            </div>
            <div class="min-w-0 leading-tight">
                <p class="truncate text-[11.5px] font-semibold text-slate-800">
                    {{ auth()->user()->name ?? 'Department Admin' }}
                </p>
                <p class="mt-0.5 truncate text-[9px] text-slate-500">
                    MMSAY Management Portal
                </p>
            </div>
        </div>

        <a href="{{ route('logout') }}"
            class="flex h-8 items-center justify-center gap-1.5 rounded-lg border border-red-200 bg-red-50 text-[11px] font-semibold text-red-600 transition hover:border-red-300 hover:bg-red-100">
            <span class="material-symbols-outlined text-[16px]">logout</span>
            Logout
        </a>
    </div>
</aside>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const sidebar = document.getElementById('departmentSidebar');
        const overlay = document.getElementById('departmentSidebarOverlay');
        const openButton = document.getElementById('departmentSidebarToggle');
        const closeButton = document.getElementById('departmentSidebarClose');

        if (!sidebar || !overlay || !openButton || !closeButton) return;

        const openSidebar = () => {
            sidebar.classList.add('is-mobile-open');
            overlay.classList.add('is-mobile-open');
            openButton.setAttribute('aria-expanded', 'true');
            overlay.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            closeButton.focus();
        };

        const closeSidebar = (restoreFocus = true) => {
            sidebar.classList.remove('is-mobile-open');
            overlay.classList.remove('is-mobile-open');
            openButton.setAttribute('aria-expanded', 'false');
            overlay.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';

            if (restoreFocus && window.innerWidth < 1024) openButton.focus();
        };

        openButton.addEventListener('click', openSidebar);
        closeButton.addEventListener('click', () => closeSidebar());
        overlay.addEventListener('click', () => closeSidebar());

        sidebar.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 1024) closeSidebar(false);
            });
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && sidebar.classList.contains('is-mobile-open')) {
                closeSidebar();
            }
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) closeSidebar(false);
        });
    });
</script>
