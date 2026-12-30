@php
    $currentStatus = request()->query('status', 'all_applicants');

    $isDashboardPage =
        request()->routeIs('district.dashboard') &&
        !request()->routeIs('district.dashboard.applicants') &&
        !request()->routeIs('district.dashboard.report');

    $isApplicantsPage = request()->routeIs('district.dashboard.applicants');

    $isVillageReportPage = request()->routeIs('district.dashboard.report') && request()->route('type') === 'villages';

    $sidebarCommonFilters = array_filter(
        [
            'phase' => request()->query('phase', 'all'),
            'village_id' => request()->query('village_id'),
        ],
        static fn($value) => $value !== null && $value !== '',
    );

    $sidebarApplicantUrl = static function (string $status) use ($sidebarCommonFilters) {
        return route('district.dashboard.applicants', array_merge($sidebarCommonFilters, ['status' => $status]));
    };

    $sidebarItemClass = static function (
        bool $active,
        string $activeClasses = 'bg-gradient-to-r from-indigo-500 to-indigo-600 text-white shadow-[0_8px_20px_rgba(79,70,229,.20)]',
    ) {
        return $active
            ? $activeClasses
            : 'text-slate-600 hover:bg-white hover:text-slate-900 hover:shadow-[0_4px_14px_rgba(15,23,42,.05)]';
    };

    $sidebarIconClass = static function (
        bool $active,
        string $activeClasses = 'bg-white/15 text-white'
    ) {
        return $active
            ? $activeClasses
            : 'bg-[#eef3f8] text-slate-500 group-hover:bg-indigo-50 group-hover:text-indigo-600';
    };
@endphp
<aside
    class="fixed left-0 top-0 z-40 flex h-full w-[230px] flex-col
           border-r border-slate-200/80
           bg-gradient-to-b from-[#fbfcff] via-[#f7f9fd] to-[#f3f6fb]
           shadow-[8px_0_30px_rgba(15,23,42,0.035)]">
    <!-- Sidebar Brand (aligned flush with 68px top header) -->
    <div class="flex h-[68px] shrink-0 items-center border-b border-slate-200/70 bg-white/80 px-3.5 backdrop-blur-sm">
        <div class="flex items-center gap-2.5 min-w-0">
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-blue-600 to-indigo-600 text-white shadow-sm shadow-indigo-200">
                <span class="material-symbols-outlined text-[20px]" style="font-variation-settings:'FILL' 1;">
                    home_work
                </span>
            </div>
            <div class="min-w-0">
                <h1 class="truncate text-[14px] font-extrabold leading-tight text-slate-900">
                    MMGAY CEO
                </h1>
                <p class="mt-0.5 truncate text-[8.5px] font-extrabold uppercase tracking-[0.14em] text-indigo-500">
                    Management Portal
                </p>
            </div>
        </div>
    </div>

    <!-- Navigation (All sections compact so items fit cleanly on laptop screens) -->
    <nav class="ceo-sidebar-scroll flex-1 overflow-y-auto bg-transparent px-2 py-2.5">

        {{-- ================= Master ================= --}}
        <div class="mb-2.5">
            <p class="mb-1 px-2.5 text-[9px] font-extrabold uppercase tracking-[0.14em] text-slate-400">
                Master
            </p>

            <div class="space-y-0.5">

                {{-- Dashboard --}}
                @php
                    $dashboardActive = $isDashboardPage;
                @endphp

                <a href="{{ route('district.dashboard') }}"
                    class="group flex items-center gap-2 rounded-lg px-2 py-1.5 text-[11.5px] transition-all duration-150
                           {{ $dashboardActive
                               ? 'bg-gradient-to-r from-indigo-500 to-indigo-600 text-white shadow-sm shadow-indigo-200'
                               : 'text-slate-600 hover:bg-white hover:text-slate-900 hover:shadow-sm'
                           }}">
                    <span class="material-symbols-outlined flex h-6 w-6 shrink-0 items-center justify-center rounded-md text-[15px]
                               {{ $dashboardActive
                                   ? 'bg-white/20 text-white'
                                   : 'bg-[#eef3f8] text-slate-500 group-hover:bg-indigo-50 group-hover:text-indigo-600'
                               }}"
                        style="font-variation-settings:'FILL' 1;">
                        dashboard
                    </span>
                    <span class="flex-1 truncate font-semibold leading-tight">Dashboard</span>
                    @if ($dashboardActive)
                        <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-white"></span>
                    @endif
                </a>

                {{-- Village Report --}}
                @php
                    $villageReportActive = $isVillageReportPage;
                @endphp

                <a href="{{ route('district.dashboard.report', array_merge($sidebarCommonFilters, ['type' => 'villages'])) }}"
                    class="group flex items-center gap-2 rounded-lg px-2 py-1.5 text-[11.5px] transition-all duration-150
                    {{ $sidebarItemClass(
                        $villageReportActive,
                        'bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-100 shadow-sm',
                    ) }}">
                    <span class="material-symbols-outlined flex h-6 w-6 shrink-0 items-center justify-center rounded-md text-[15px]
                        {{ $sidebarIconClass($villageReportActive, 'bg-blue-600 text-white') }}">
                        holiday_village
                    </span>
                    <span class="flex-1 truncate font-medium leading-tight">Village Report</span>
                    @if ($villageReportActive)
                        <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-blue-600"></span>
                    @endif
                </a>

                {{-- Applicants Report --}}
                @php
                    $allApplicantsActive = $isApplicantsPage && $currentStatus === 'all_applicants';
                @endphp

                <a href="{{ $sidebarApplicantUrl('all_applicants') }}"
                    class="group flex items-center gap-2 rounded-lg px-2 py-1.5 text-[11.5px] transition-all duration-150
                    {{ $sidebarItemClass(
                        $allApplicantsActive,
                        'bg-indigo-50 text-indigo-700 ring-1 ring-inset ring-indigo-100 shadow-sm',
                    ) }}">
                    <span class="material-symbols-outlined flex h-6 w-6 shrink-0 items-center justify-center rounded-md text-[15px]
                        {{ $sidebarIconClass($allApplicantsActive, 'bg-indigo-600 text-white') }}">
                        groups
                    </span>
                    <span class="flex-1 truncate font-medium leading-tight">Applicants Report</span>
                    @if ($allApplicantsActive)
                        <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-indigo-600"></span>
                    @endif
                </a>

            </div>
        </div>

        {{-- ================= Allotment ================= --}}
        <div class="mb-2.5">
            <p class="mb-1 px-2.5 text-[9px] font-extrabold uppercase tracking-[0.14em] text-slate-400">
                Allotment
            </p>

            <div class="space-y-0.5">

                @php
                    $allotmentLinks = [
                        [
                            'status' => 'allotted',
                            'label' => 'Allotted Applicants',
                            'icon' => 'home_work',
                            'active_item' => 'bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-100 shadow-sm',
                            'active_icon' => 'bg-blue-600 text-white',
                            'dot' => 'bg-blue-600',
                        ],
                        [
                            'status' => 'approved_paid',
                            'label' => 'Approved & Paid',
                            'icon' => 'paid',
                            'active_item' => 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-100 shadow-sm',
                            'active_icon' => 'bg-emerald-600 text-white',
                            'dot' => 'bg-emerald-600',
                        ],
                        [
                            'status' => 'approved_unpaid',
                            'label' => 'Approved & Unpaid',
                            'icon' => 'pending_actions',
                            'active_item' => 'bg-cyan-50 text-cyan-700 ring-1 ring-inset ring-cyan-100 shadow-sm',
                            'active_icon' => 'bg-cyan-600 text-white',
                            'dot' => 'bg-cyan-600',
                        ],
                        [
                            'status' => 'pending',
                            'label' => 'Yet to be Approved',
                            'icon' => 'hourglass_top',
                            'active_item' => 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-100 shadow-sm',
                            'active_icon' => 'bg-amber-500 text-white',
                            'dot' => 'bg-amber-500',
                        ],
                        [
                            'status' => 'rejected',
                            'label' => 'Rejected',
                            'icon' => 'cancel',
                            'active_item' => 'bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-100 shadow-sm',
                            'active_icon' => 'bg-rose-600 text-white',
                            'dot' => 'bg-rose-600',
                        ],
                        [
                            'status' => 'cancelled',
                            'label' => 'Cancelled',
                            'icon' => 'block',
                            'active_item' => 'bg-slate-100 text-slate-800 ring-1 ring-inset ring-slate-200 shadow-sm',
                            'active_icon' => 'bg-slate-700 text-white',
                            'dot' => 'bg-slate-700',
                        ],
                    ];
                @endphp

                @foreach ($allotmentLinks as $item)
                    @php
                        $active = $isApplicantsPage && $currentStatus === $item['status'];
                    @endphp

                    <a href="{{ $sidebarApplicantUrl($item['status']) }}"
                        class="group flex items-center gap-2 rounded-lg px-2 py-1.5 text-[11.5px] transition-all duration-150
                        {{ $sidebarItemClass($active, $item['active_item']) }}">
                        <span class="material-symbols-outlined flex h-6 w-6 shrink-0 items-center justify-center rounded-md text-[15px]
                            {{ $sidebarIconClass($active, $item['active_icon']) }}">
                            {{ $item['icon'] }}
                        </span>
                        <span class="flex-1 truncate font-medium leading-tight">{{ $item['label'] }}</span>
                        @if ($active)
                            <span class="h-1.5 w-1.5 shrink-0 rounded-full {{ $item['dot'] }}"></span>
                        @endif
                    </a>
                @endforeach

            </div>
        </div>

        {{-- ================= Registration ================= --}}
        <div class="mb-2.5">
            <p class="mb-1 px-2.5 text-[9px] font-extrabold uppercase tracking-[0.14em] text-slate-400">
                Registration
            </p>

            <div class="space-y-0.5">

                @php
                    $registrationLinks = [
                        [
                            'status' => 'registry_allotted',
                            'label' => 'Registry To Be Done',
                            'icon' => 'assignment',
                            'active_item' => 'bg-violet-50 text-violet-700 ring-1 ring-inset ring-violet-100 shadow-sm',
                            'active_icon' => 'bg-violet-600 text-white',
                            'dot' => 'bg-violet-600',
                        ],
                        [
                            'status' => 'registry_done',
                            'label' => 'Registry Done',
                            'icon' => 'task_alt',
                            'active_item' => 'bg-green-50 text-green-700 ring-1 ring-inset ring-green-100 shadow-sm',
                            'active_icon' => 'bg-green-600 text-white',
                            'dot' => 'bg-green-600',
                        ],
                        [
                            'status' => 'registry_pending',
                            'label' => 'Registry Pending',
                            'icon' => 'link_off',
                            'active_item' => 'bg-orange-50 text-orange-700 ring-1 ring-inset ring-orange-100 shadow-sm',
                            'active_icon' => 'bg-orange-600 text-white',
                            'dot' => 'bg-orange-600',
                        ],
                    ];
                @endphp

                @foreach ($registrationLinks as $item)
                    @php
                        $active = $isApplicantsPage && $currentStatus === $item['status'];
                    @endphp

                    <a href="{{ $sidebarApplicantUrl($item['status']) }}"
                        class="group flex items-center gap-2 rounded-lg px-2 py-1.5 text-[11.5px] transition-all duration-150
                        {{ $sidebarItemClass($active, $item['active_item']) }}">
                        <span class="material-symbols-outlined flex h-6 w-6 shrink-0 items-center justify-center rounded-md text-[15px]
                            {{ $sidebarIconClass($active, $item['active_icon']) }}">
                            {{ $item['icon'] }}
                        </span>
                        <span class="flex-1 truncate font-medium leading-tight">{{ $item['label'] }}</span>
                        @if ($active)
                            <span class="h-1.5 w-1.5 shrink-0 rounded-full {{ $item['dot'] }}"></span>
                        @endif
                    </a>
                @endforeach

            </div>
        </div>

        {{-- ================= Possession ================= --}}
        <div>
            <p class="mb-1 px-2.5 text-[9px] font-extrabold uppercase tracking-[0.14em] text-slate-400">
                Possession
            </p>

            <div class="space-y-0.5">
                @php
                    $possessionReportActive = request()->routeIs('district.possession.list');

                    $sidebarPossessionParams = array_filter(
                        [
                            'filter' => request()->query('filter', 'all'),
                            'phase' => request()->query('phase', 'all'),
                            'village_id' => request()->query('village_id'),
                        ],
                        static fn($value) => $value !== null && $value !== '',
                    );
                @endphp

                <a href="{{ route('district.possession.list', $sidebarPossessionParams) }}"
                    class="group flex items-center gap-2 rounded-lg px-2 py-1.5 text-[11.5px] transition-all duration-150
                    {{ $possessionReportActive
                        ? 'bg-gradient-to-r from-violet-500 to-purple-600 text-white shadow-sm shadow-violet-200'
                        : 'text-slate-600 hover:bg-white hover:text-slate-900 hover:shadow-sm'
                    }}">
                    <span class="material-symbols-outlined flex h-6 w-6 shrink-0 items-center justify-center rounded-md text-[15px]
                        {{ $possessionReportActive
                            ? 'bg-white/20 text-white'
                            : 'bg-[#eef3f8] text-slate-500 group-hover:bg-violet-50 group-hover:text-violet-600'
                        }}"
                        style="font-variation-settings:'FILL' 1;">
                        key
                    </span>
                    <span class="flex-1 truncate font-medium leading-tight">Possession Report</span>
                    @if ($possessionReportActive)
                        <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-white"></span>
                    @endif
                </a>
            </div>
        </div>

    </nav>

    <!-- Footer -->
    <div class="mt-auto border-t border-slate-200/80 bg-white/50 p-2.5 backdrop-blur-sm">
        <div class="rounded-xl border border-slate-200/90 bg-white px-2.5 py-2 shadow-sm">
            <div class="flex items-center gap-2.5">
                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-indigo-600 to-blue-600 text-[10px] font-bold text-white">
                    CEO
                </div>
                <div class="min-w-0">
                    <p class="truncate text-xs font-bold text-slate-800 leading-tight">
                        {{ Auth::user()->name ?? 'District CEO' }}
                    </p>
                    <p class="mt-0.5 flex items-center gap-0.5 truncate text-[9.5px] font-medium text-slate-500 leading-tight">
                        <span class="material-symbols-outlined text-[11px]">location_on</span>
                        {{ Auth::user()->district_name ?? 'District Office' }}
                    </p>
                </div>
            </div>
        </div>

        <form action="{{ route('mmgay.logout') }}" method="POST" class="mt-2">
            @csrf
            <button type="submit"
                class="flex h-8 w-full items-center justify-center gap-1.5 rounded-lg border border-red-200 bg-red-50 text-xs font-semibold text-red-600 transition hover:bg-red-100">
                <span class="material-symbols-outlined text-[16px]">logout</span>
                Logout
            </button>
        </form>
    </div>
</aside>



<style>
    .ceo-sidebar-scroll {
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 transparent;
    }

    .ceo-sidebar-scroll::-webkit-scrollbar {
        width: 4px;
    }

    .ceo-sidebar-scroll::-webkit-scrollbar-track {
        background: transparent;
    }

    .ceo-sidebar-scroll::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 999px;
    }

    .ceo-sidebar-scroll::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
</style>

<!-- TOP HEADER -->
<header
    class="fixed right-0 top-0 z-50 flex h-[68px] w-[calc(100%-230px)] items-center justify-between overflow-hidden bg-gradient-to-r from-indigo-700 via-blue-700 to-blue-600 px-5 shadow-md">
    <!-- Decorative -->
    <div class="pointer-events-none absolute -left-14 -top-20 h-40 w-40 rounded-full bg-white/10 blur-3xl"></div>

    <div class="pointer-events-none absolute -bottom-24 right-1/3 h-44 w-44 rounded-full bg-indigo-300/10 blur-3xl">
    </div>

    <!-- Left -->
    <div class="relative flex min-w-0 items-center gap-3">

        <div
            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/15 text-white backdrop-blur-sm">
            <span class="material-symbols-outlined text-[23px]" style="font-variation-settings: 'FILL' 1;">
                space_dashboard
            </span>
        </div>

        <div class="min-w-0">

            <h2 class="truncate text-lg font-bold leading-tight text-white">
                District CEO Dashboard
            </h2>

            <p class="mt-0.5 truncate text-[11px] font-medium text-blue-100">
                Mukhyamantri Gramin Awas Yojana Monitoring System
            </p>

        </div>

    </div>

    <!-- Right -->
    <div class="relative flex shrink-0 items-center gap-2.5">
        <div id="google_translate_element" class="notranslate shrink-0" translate="no"></div>

        <!-- Date -->
        <div
            class="hidden items-center gap-2 rounded-xl border border-white/15 bg-white/10 px-3 py-2 text-white backdrop-blur-sm md:flex">
            <span class="material-symbols-outlined text-[19px]">
                calendar_month
            </span>

            <span class="text-xs font-semibold">
                {{ now()->format('d M Y') }}
            </span>
        </div>

        <!-- Notification -->
        <button type="button"
            class="relative flex h-10 w-10 items-center justify-center rounded-xl border border-white/15 bg-white/10 text-white transition hover:bg-white/20">
            <span class="material-symbols-outlined text-[21px]">
                notifications
            </span>

            <span class="absolute right-1.5 top-1.5 h-2 w-2 rounded-full bg-rose-400 ring-2 ring-blue-600"></span>
        </button>

        <!-- CEO Profile -->
        <div
            class="flex items-center gap-2.5 rounded-xl border border-white/15 bg-white/10 px-2.5 py-1.5 text-white backdrop-blur-sm">
            <div
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white text-xs font-bold text-indigo-700">
                CEO
            </div>

            <div class="hidden min-w-0 sm:block">

                <p class="max-w-[120px] truncate text-xs font-bold leading-tight">
                    {{ Auth::user()->name ?? 'District CEO' }}
                </p>

                <p class="mt-0.5 max-w-[120px] truncate text-[10px] font-medium text-blue-100">
                    {{ Auth::user()->district_name ?? 'MMGAY Portal' }}
                </p>

            </div>

        </div>

    </div>
</header>