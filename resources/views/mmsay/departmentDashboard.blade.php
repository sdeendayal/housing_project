@extends('layouts.mmsayDepartmentAuth')
@section('title', 'MMSAY Department Dashboard')
@section('content')

    <style>
        @property --dashboard-orbit-angle {
            syntax: '<angle>';
            initial-value: 0deg;
            inherits: false;
        }

        .dashboard-orbit-card {
            position: relative;
            isolation: isolate;
        }

        .dashboard-orbit-card::before {
            content: '';
            position: absolute;
            inset: 0;
            z-index: 20;
            border-radius: inherit;
            padding: 2px;
            pointer-events: none;
            opacity: 0;
            background: conic-gradient(from var(--dashboard-orbit-angle),
                    #7c3aed,
                    #2563eb,
                    #06b6d4,
                    #10b981,
                    #f59e0b,
                    #f43f5e,
                    #7c3aed);
            -webkit-mask:
                linear-gradient(#000 0 0) content-box,
                linear-gradient(#000 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            transition: opacity 180ms ease;
        }

        .dashboard-orbit-card:hover::before,
        .dashboard-orbit-card:focus-visible::before {
            opacity: 1;
            animation: dashboard-border-orbit 1.6s linear infinite;
        }

        @keyframes dashboard-border-orbit {
            to {
                --dashboard-orbit-angle: 360deg;
            }
        }

        #dashboardCardTooltip {
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            max-width: 240px;
            transform: translate(-50%, calc(-100% - 14px)) scale(.96);
            border: 1px solid rgba(148, 163, 184, .28);
            border-radius: 10px;
            padding: 7px 11px;
            background: rgba(15, 23, 42, .94);
            box-shadow: 0 10px 28px rgba(15, 23, 42, .22);
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            line-height: 1.2;
            letter-spacing: .01em;
            white-space: nowrap;
            pointer-events: none;
            opacity: 0;
            visibility: hidden;
            transition: opacity 140ms ease, transform 140ms ease, visibility 140ms ease;
        }

        #dashboardCardTooltip::after {
            content: '';
            position: absolute;
            left: 50%;
            bottom: -5px;
            width: 9px;
            height: 9px;
            background: rgba(15, 23, 42, .94);
            transform: translateX(-50%) rotate(45deg);
        }

        #dashboardCardTooltip.is-visible {
            opacity: 1;
            visibility: visible;
            transform: translate(-50%, calc(-100% - 14px)) scale(1);
        }

        @media (prefers-reduced-motion: reduce) {
            .dashboard-orbit-card:hover::before,
            .dashboard-orbit-card:focus-visible::before {
                animation: none;
            }
        }
    </style>

    @if (session('success'))
        <div id="successToast" class="success-toast">
            <span class="material-symbols-outlined me-2">
                check_circle
            </span>

            {{ session('success') }}
        </div>
    @endif
    <main class="ml-52 pt-[72px] px-3 sm:px-4 pb-4 min-h-screen">
        <div class="max-w-container-max mx-auto space-y-2.5">
            {{-- Compact Dashboard Filters --}}
            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <form method="GET" action="{{ url()->current() }}" id="dashboardFilterForm" class="px-3 py-2.5">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-violet-50 text-violet-600">
                                <span class="material-symbols-outlined text-[15px]">filter_alt</span>
                            </span>
                            <h2 class="text-xs font-bold text-slate-800 leading-none">Dashboard Filters</h2>
                            <span class="hidden sm:inline text-[11px] text-slate-400">· Filter by location</span>
                        </div>

                        @if ($districtId || $cityId || $sectorId)
                            <div class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[10px] font-semibold text-emerald-600">
                                <span class="material-symbols-outlined text-[13px]">check_circle</span>
                                Filter applied
                            </div>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_minmax(0,1fr)_auto] items-end">
                        {{-- District --}}
                        <div>
                            <label for="district_id"
                                class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">
                                District
                            </label>
                            <div class="relative">
                                <span
                                    class="material-symbols-outlined pointer-events-none absolute left-2.5 top-1/2 -translate-y-1/2 text-[16px] text-slate-400">
                                    location_city
                                </span>
                                <select name="district_id" id="district_id"
                                    class="h-9 w-full appearance-none rounded-lg border border-slate-200 bg-slate-50 py-1.5 pl-8 pr-8 text-xs font-medium text-slate-700 outline-none transition
                                    hover:border-violet-300 focus:border-violet-500 focus:bg-white focus:ring-2 focus:ring-violet-100">
                                    <option value="">All Districts</option>
                                    @foreach ($districts as $district)
                                        <option value="{{ $district->DistrictId }}" @selected((string) $districtId === (string) $district->DistrictId)>
                                            {{ $district->DistrictName }}
                                        </option>
                                    @endforeach
                                </select>
                                <span
                                    class="material-symbols-outlined pointer-events-none absolute right-2 top-1/2 -translate-y-1/2 text-[16px] text-slate-400">
                                    expand_more
                                </span>
                            </div>
                        </div>

                        {{-- City --}}
                        <div>
                            <label for="city_id"
                                class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">
                                Block/Town
                            </label>
                            <div class="relative">
                                <span
                                    class="material-symbols-outlined pointer-events-none absolute left-2.5 top-1/2 -translate-y-1/2 text-[16px] text-slate-400">
                                    apartment
                                </span>
                                <select name="city_id" id="city_id" @disabled(!$districtId)
                                    class="h-9 w-full appearance-none rounded-lg border border-slate-200 bg-slate-50 py-1.5 pl-8 pr-8 text-xs font-medium text-slate-700 outline-none transition
                                    hover:border-violet-300 focus:border-violet-500 focus:bg-white focus:ring-2 focus:ring-violet-100
                                    disabled:cursor-not-allowed disabled:border-slate-100 disabled:bg-slate-100 disabled:text-slate-400">
                                    <option value="">
                                        {{ $districtId ? 'All Cities' : 'Select district first' }}
                                    </option>
                                    @foreach ($cities as $city)
                                        <option value="{{ $city->CityId }}" @selected((string) $cityId === (string) $city->CityId)>
                                            {{ $city->CityName }}
                                        </option>
                                    @endforeach
                                </select>
                                <span
                                    class="material-symbols-outlined pointer-events-none absolute right-2 top-1/2 -translate-y-1/2 text-[16px] text-slate-400">
                                    expand_more
                                </span>
                            </div>
                        </div>

                        {{-- Sector --}}
                        <div>
                            <label for="sector_id"
                                class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">
                                Village/Ward
                            </label>
                            <div class="relative">
                                <span
                                    class="material-symbols-outlined pointer-events-none absolute left-2.5 top-1/2 -translate-y-1/2 text-[16px] text-slate-400">
                                    grid_view
                                </span>
                                <select name="sector_id" id="sector_id" @disabled(!$cityId)
                                    class="h-9 w-full appearance-none rounded-lg border border-slate-200 bg-slate-50 py-1.5 pl-8 pr-8 text-xs font-medium text-slate-700 outline-none transition
                                    hover:border-violet-300 focus:border-violet-500 focus:bg-white focus:ring-2 focus:ring-violet-100
                                    disabled:cursor-not-allowed disabled:border-slate-100 disabled:bg-slate-100 disabled:text-slate-400">
                                    <option value="">
                                        {{ $cityId ? 'All Sectors' : 'Select city first' }}
                                    </option>
                                    @foreach ($sectors as $sector)
                                        <option value="{{ $sector->SectorId }}" @selected((string) $sectorId === (string) $sector->SectorId)>
                                            {{ $sector->SectorName }}
                                        </option>
                                    @endforeach
                                </select>
                                <span
                                    class="material-symbols-outlined pointer-events-none absolute right-2 top-1/2 -translate-y-1/2 text-[16px] text-slate-400">
                                    expand_more
                                </span>
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="flex items-center gap-1.5 sm:col-span-2 lg:col-span-1">
                            <button type="submit"
                                class="inline-flex h-9 flex-1 lg:flex-none items-center justify-center gap-1.5 rounded-lg bg-violet-600 px-4 text-xs font-semibold text-white shadow-sm transition
                                hover:bg-violet-700 hover:shadow focus:outline-none focus:ring-2 focus:ring-violet-200 whitespace-nowrap">
                                <span class="material-symbols-outlined text-[16px]">filter_alt</span>
                                Apply
                            </button>

                            <a href="{{ url()->current() }}" title="Reset filters"
                                class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-500 transition
                                hover:border-red-200 hover:bg-red-50 hover:text-red-500 focus:outline-none focus:ring-2 focus:ring-red-100">
                                <span class="material-symbols-outlined text-[17px]">restart_alt</span>
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Top Summary Row (2 compact horizontal cards) --}}
            <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                {{-- Registration --}}
                <a href="{{ route(
                    'old-registrations.index',
                    array_filter([
                        'district_id' => $districtId,
                        'city_id' => $cityId,
                        'sector_id' => $sectorId,
                    ]),
                ) }}"
                    data-card-name="Property Registration"
                    class="dashboard-orbit-card group flex items-center justify-between gap-3 rounded-xl border border-indigo-100 bg-white px-3.5 py-2.5 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-indigo-200 hover:shadow-md">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600 transition group-hover:bg-indigo-100">
                            <span class="material-symbols-outlined text-[19px]">person_add</span>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500 truncate">Registration</p>
                            <div class="flex items-baseline gap-2 flex-wrap">
                                <h3 class="text-xl font-extrabold leading-tight text-slate-800">
                                    {{ number_format($totalApplications ?? 0) }}
                                </h3>
                                <span class="text-[10px] text-slate-400">Total registrations</span>
                            </div>
                        </div>
                    </div>
                    <span class="material-symbols-outlined shrink-0 text-[18px] text-slate-300 transition group-hover:translate-x-0.5 group-hover:text-indigo-500">arrow_outward</span>
                </a>

                {{-- Allotted --}}
                <a href="{{ url('mmsay-department-property-registration') }}?{{ http_build_query(
                    array_filter([
                        'property_view' => 'allotted',
                        'district_id' => $districtId ?? null,
                        'city_id' => $cityId ?? null,
                        'sector_id' => $sectorId ?? null,
                    ]),
                ) }}"
                    data-card-name="Plots Allotted in Year 2024"
                    class="dashboard-orbit-card group flex items-center justify-between gap-3 rounded-xl border border-orange-100 bg-white px-3.5 py-2.5 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-orange-200 hover:shadow-md">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-orange-50 text-orange-600 transition group-hover:bg-orange-100">
                            <span class="material-symbols-outlined text-[19px]">apartment</span>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500 truncate">Plots Allotted in Year 2024</p>
                            <div class="flex items-baseline gap-2 flex-wrap">
                                <h3 class="text-xl font-extrabold leading-tight text-orange-600">
                                    {{ number_format($allottedUnits ?? 0) }}
                                </h3>
                                <span class="text-[10px] text-slate-400">Plot assigned</span>
                            </div>
                        </div>
                    </div>
                    <span class="material-symbols-outlined shrink-0 text-[18px] text-slate-300 transition group-hover:translate-x-0.5 group-hover:text-orange-500">arrow_outward</span>
                </a>
            </div>

            {{-- Status Cards Row (3 spacious equal-width cards) --}}
            <div class="grid grid-cols-1 gap-2.5 md:grid-cols-2 xl:grid-cols-3">
                {{-- Physical Verification Status --}}
                <div data-card-name="Physical Verification Status"
                    class="dashboard-orbit-card overflow-hidden rounded-xl border border-sky-100 bg-white shadow-sm">
                    <div class="flex items-center justify-between gap-2 border-b border-slate-100 px-3 py-2">
                        <div class="flex items-center gap-2 min-w-0">
                            <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-sky-50 text-sky-600">
                                <span class="material-symbols-outlined text-[16px]">fact_check</span>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[10px] font-bold uppercase tracking-wide text-slate-700 leading-tight truncate">
                                    Verification (15,256 Plots)
                                </p>
                                <p class="text-[9.5px] text-slate-400 leading-tight truncate">Allottee eligibility report</p>
                            </div>
                        </div>
                        <span class="shrink-0 rounded-full bg-sky-50 px-2 py-0.5 text-[9px] font-semibold text-sky-600 whitespace-nowrap">
                            Verification
                        </span>
                    </div>

                    <div class="grid grid-cols-2 divide-x divide-slate-100">
                        {{-- Eligible --}}
                        <a href="{{ route(
                            'verification-allottees.index',
                            array_filter([
                                'eligibility' => 'eligible',
                                'district_id' => $districtId ?? null,
                                'city_id' => $cityId ?? null,
                                'sector_id' => $sectorId ?? null,
                            ]),
                        ) }}"
                            class="group min-w-0 px-3 py-2.5 transition hover:bg-emerald-50/60">
                            <div class="flex items-center gap-1">
                                <span class="material-symbols-outlined shrink-0 text-[15px] text-emerald-600">verified_user</span>
                                <p class="text-[9.5px] font-bold uppercase tracking-wide text-slate-500 leading-tight">
                                    Eligible Allottees
                                </p>
                            </div>
                            <div class="mt-1.5 flex items-end justify-between gap-1">
                                <div class="min-w-0">
                                    <h3 class="text-lg font-extrabold leading-none text-emerald-600">
                                        {{ number_format($eligibleAllottees ?? 0) }}
                                    </h3>
                                    <p class="mt-1 text-[9.5px] leading-tight text-slate-400">Verification eligible</p>
                                </div>
                                <span class="material-symbols-outlined shrink-0 text-[15px] text-slate-300 transition group-hover:translate-x-0.5 group-hover:text-emerald-500">arrow_forward</span>
                            </div>
                        </a>

                        {{-- Not Eligible --}}
                        <a href="{{ route(
                            'verification-allottees.index',
                            array_filter([
                                'eligibility' => 'not-eligible',
                                'district_id' => $districtId ?? null,
                                'city_id' => $cityId ?? null,
                                'sector_id' => $sectorId ?? null,
                            ]),
                        ) }}"
                            class="group min-w-0 px-3 py-2.5 transition hover:bg-rose-50/60">
                            <div class="flex items-center gap-1">
                                <span class="material-symbols-outlined shrink-0 text-[15px] text-rose-500">person_cancel</span>
                                <p class="text-[9.5px] font-bold uppercase tracking-wide text-slate-500 leading-tight">
                                    Not Eligible
                                </p>
                            </div>
                            <div class="mt-1.5 flex items-end justify-between gap-1">
                                <div class="min-w-0">
                                    <h3 class="text-lg font-extrabold leading-none text-rose-600">
                                        {{ number_format($notEligibleAllottees ?? 0) }}
                                    </h3>
                                    <p class="mt-1 text-[9.5px] leading-tight text-slate-400">Verification not eligible</p>
                                </div>
                                <span class="material-symbols-outlined shrink-0 text-[15px] text-slate-300 transition group-hover:translate-x-0.5 group-hover:text-rose-500">arrow_forward</span>
                            </div>
                        </a>
                    </div>
                </div>

                {{-- EMI Payment Status --}}
                <div data-card-name="EMI Payment Status"
                    class="dashboard-orbit-card overflow-hidden rounded-xl border border-amber-100 bg-white shadow-sm">
                    <div class="flex items-center justify-between gap-2 border-b border-slate-100 px-3 py-2">
                        <div class="flex items-center gap-2 min-w-0">
                            <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                                <span class="material-symbols-outlined text-[16px]">payments</span>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[10px] font-bold uppercase tracking-wide text-slate-700 leading-tight truncate">
                                    EMI Payment Status
                                </p>
                                <p class="text-[9.5px] text-slate-400 leading-tight truncate">Property payment summary</p>
                            </div>
                        </div>
                        <span class="shrink-0 rounded-full bg-amber-50 px-2 py-0.5 text-[9px] font-semibold text-amber-600 whitespace-nowrap">
                            Payments
                        </span>
                    </div>

                    <div class="grid grid-cols-2 divide-x divide-slate-100">
                        <a href="{{ url('full-paid-properties') .
                            '?' .
                            http_build_query(
                                array_filter([
                                    'district_id' => $districtId,
                                    'city_id' => $cityId,
                                    'sector_id' => $sectorId,
                                ]),
                            ) }}"
                            class="group min-w-0 px-3 py-2.5 transition hover:bg-emerald-50/60">
                            <div class="flex items-center gap-1">
                                <span class="material-symbols-outlined shrink-0 text-[15px] text-emerald-600">task_alt</span>
                                <p class="text-[9.5px] font-bold uppercase tracking-wide text-slate-500 leading-tight">
                                    Full Payment
                                </p>
                            </div>
                            <div class="mt-1.5 flex items-end justify-between gap-1">
                                <div class="min-w-0">
                                    <h3 class="text-lg font-extrabold leading-none text-emerald-600">
                                        {{ number_format($paymentStats->total_paid_properties ?? 0) }}
                                    </h3>
                                    <p class="mt-1 text-[9.5px] leading-tight text-slate-400">Payment completed</p>
                                </div>
                                <span class="material-symbols-outlined shrink-0 text-[15px] text-slate-300 transition group-hover:translate-x-0.5 group-hover:text-emerald-500">arrow_forward</span>
                            </div>
                        </a>

                        <a href="{{ url('partial-paid-properties') .
                            '?' .
                            http_build_query(
                                array_filter([
                                    'district_id' => $districtId,
                                    'city_id' => $cityId,
                                    'sector_id' => $sectorId,
                                ]),
                            ) }}"
                            class="group min-w-0 px-3 py-2.5 transition hover:bg-amber-50/60">
                            <div class="flex items-center gap-1">
                                <span class="material-symbols-outlined shrink-0 text-[15px] text-amber-600">pending_actions</span>
                                <p class="text-[9.5px] font-bold uppercase tracking-wide text-slate-500 leading-tight">
                                    Partial Payment
                                </p>
                            </div>
                            <div class="mt-1.5 flex items-end justify-between gap-1">
                                <div class="min-w-0">
                                    <h3 class="text-lg font-extrabold leading-none text-amber-600">
                                        {{ number_format($paymentStats->pending_properties ?? 0) }}
                                    </h3>
                                    <p class="mt-1 text-[9.5px] leading-tight text-slate-400">Payment pending</p>
                                </div>
                                <span class="material-symbols-outlined shrink-0 text-[15px] text-slate-300 transition group-hover:translate-x-0.5 group-hover:text-amber-500">arrow_forward</span>
                            </div>
                        </a>
                    </div>
                </div>

                {{-- Physical Possession --}}
                <div data-card-name="Physical Possession"
                    class="dashboard-orbit-card overflow-hidden rounded-xl border border-violet-100 bg-white shadow-sm md:col-span-2 xl:col-span-1">
                    <div class="flex items-center justify-between gap-2 border-b border-slate-100 px-3 py-2">
                        <div class="flex items-center gap-2 min-w-0">
                            <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-violet-50 text-violet-600">
                                <span class="material-symbols-outlined text-[16px]">real_estate_agent</span>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[10px] font-bold uppercase tracking-wide text-slate-700 leading-tight truncate">
                                    Physical Possession
                                </p>
                                <p class="text-[9.5px] text-slate-400 leading-tight truncate">Payment eligibility</p>
                            </div>
                        </div>

                        @php
                            $ppSummary = $possessionEligibility ?? \App\Services\PossessionEligibilityService::summary();
                        @endphp
                        {{-- title="₹{{ number_format($ppSummary['initial_deposit']) }} + {{ $ppSummary['months'] }} months × ₹{{ number_format($ppSummary['monthly_amount']) }} (Oct 2024 – {{ $ppSummary['cutoff_label'] }})" --}}
                        <span class="shrink-0 rounded-full bg-violet-50 px-2 py-0.5 text-[9px] font-semibold text-violet-600 whitespace-nowrap">
                            {{ $ppSummary['formatted_amount'] }} min
                        </span>
                    </div>

                    <div class="grid grid-cols-2 divide-x divide-slate-100">
                        <a href="{{ route(
                            'physical.possession.index',
                            array_filter([
                                'district_id' => $districtId ?? null,
                                'city_id' => $cityId ?? null,
                                'sector_id' => $sectorId ?? null,
                            ]),
                        ) }}"
                            class="group min-w-0 px-3 py-2.5 transition hover:bg-emerald-50/60">
                            <div class="flex items-center gap-1">
                                <span class="material-symbols-outlined shrink-0 text-[15px] text-emerald-600">task_alt</span>
                                <p class="text-[9.5px] font-bold uppercase tracking-wide text-slate-500 leading-tight">
                                    Eligible
                                </p>
                            </div>
                            <div class="mt-1.5 flex items-end justify-between gap-1">
                                <div class="min-w-0">
                                    <h3 class="text-lg font-extrabold leading-none text-emerald-600">
                                        {{ number_format($eligiblePhysicalPossession ?? 0) }}
                                    </h3>
                                    <p class="mt-1 text-[9.5px] leading-tight text-slate-400">
                                        {{ $ppSummary['formatted_amount'] }} or more
                                    </p>
                                </div>
                                <span class="material-symbols-outlined shrink-0 text-[15px] text-slate-300 transition group-hover:translate-x-0.5 group-hover:text-emerald-500">arrow_forward</span>
                            </div>
                        </a>

                        <a href="{{ route(
                            'physical.possession.not-eligible',
                            array_filter([
                                'district_id' => $districtId ?? null,
                                'city_id' => $cityId ?? null,
                                'sector_id' => $sectorId ?? null,
                            ]),
                        ) }}"
                            class="group min-w-0 px-3 py-2.5 transition hover:bg-rose-50/60">
                            <div class="flex items-center gap-1">
                                <span class="material-symbols-outlined shrink-0 text-[15px] text-rose-500">pending_actions</span>
                                <p class="text-[9.5px] font-bold uppercase tracking-wide text-slate-500 leading-tight">
                                    Not Eligible
                                </p>
                            </div>
                            <div class="mt-1.5 flex items-end justify-between gap-1">
                                <div class="min-w-0">
                                    <h3 class="text-lg font-extrabold leading-none text-rose-600">
                                        {{ number_format($notEligiblePhysicalPossession ?? 0) }}
                                    </h3>
                                    <p class="mt-1 text-[9.5px] leading-tight text-slate-400">
                                        Below {{ $ppSummary['formatted_amount'] }}
                                    </p>
                                </div>
                                <span class="material-symbols-outlined shrink-0 text-[15px] text-slate-300 transition group-hover:translate-x-0.5 group-hover:text-rose-500">arrow_forward</span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Latest Physical Possession Applications --}}
            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-3.5 py-2.5">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-violet-50 text-violet-600">
                            <span class="material-symbols-outlined text-[18px]">real_estate_agent</span>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-xs sm:text-sm font-bold text-slate-800 leading-tight truncate">
                                Latest Scheduled Possession Applications
                            </h3>
                            <p class="text-[10px] text-slate-400 leading-tight">
                                Latest 10 applications with a citizen-selected visit slot
                            </p>
                        </div>
                    </div>

                    <a href="{{ route(
                        'physical.possession.index',
                        array_filter([
                            'district_id' => $districtId ?? null,
                            'city_id' => $cityId ?? null,
                            'sector_id' => $sectorId ?? null,
                        ]),
                    ) }}"
                        class="inline-flex h-8 shrink-0 items-center justify-center gap-1 rounded-lg border border-violet-100 bg-violet-50 px-3 text-[11px] font-semibold text-violet-600 transition hover:bg-violet-100 whitespace-nowrap">
                        View All
                        <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[820px] text-left text-[11px]">
                        <thead class="border-b border-slate-200 bg-slate-50">
                            <tr class="text-[9.5px] font-bold uppercase tracking-wide text-slate-500">
                                <th class="px-3 py-2">Application</th>
                                <th class="px-3 py-2">Applicant</th>
                                <th class="px-3 py-2">Property</th>
                                <th class="px-3 py-2">Location</th>
                                <th class="px-3 py-2 text-right">Received</th>
                                <th class="px-3 py-2">Schedule</th>
                                <th class="px-3 py-2">Status</th>
                                <th class="px-3 py-2 text-right">Action</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @forelse ($latestPhysicalApplications ?? collect() as $application)
                                @php
                                    $currentStatus =
                                        $application->physical_possession_status ?: $application->status ?: 'Pending';

                                    $statusClass = match (strtolower($currentStatus)) {
                                        'verified', 'approved' => 'bg-emerald-50 text-emerald-600',
                                        'site verified' => 'bg-cyan-50 text-cyan-600',
                                        'slot selected' => 'bg-orange-50 text-orange-600',
                                        'visit scheduled' => 'bg-blue-50 text-blue-600',
                                        default => 'bg-amber-50 text-amber-600',
                                    };
                                @endphp

                                <tr class="transition hover:bg-slate-50/70">
                                    <td class="px-3 py-2">
                                        <p class="font-bold text-slate-800 leading-tight">
                                            {{ $application->application_number ?: 'Application #' . $application->id }}
                                        </p>
                                        <p class="mt-0.5 text-[9.5px] text-slate-400">
                                            Asset #{{ $application->asset_id ?: '-' }}
                                        </p>
                                    </td>

                                    <td class="px-3 py-2">
                                        <p class="font-semibold text-slate-800 leading-tight">
                                            {{ $application->applicant_name ?: '-' }}
                                        </p>
                                        <p class="mt-0.5 text-[9.5px] text-slate-400">
                                            {{ $application->mobile ?: '-' }}
                                        </p>
                                    </td>

                                    <td class="px-3 py-2">
                                        <p class="font-medium text-slate-700 leading-tight">
                                            {{ $application->asset_name ?: '-' }}
                                        </p>
                                        <p class="mt-0.5 text-[9.5px] text-slate-400">
                                            {{ $application->asset_size ?: '-' }}
                                            {{ $application->asset_unit ?: '' }}
                                        </p>
                                    </td>

                                    <td class="px-3 py-2">
                                        <p class="font-medium text-slate-700 leading-tight">
                                            {{ $application->district_name ?: '-' }}
                                        </p>
                                        <p class="mt-0.5 text-[9.5px] text-slate-400">
                                            {{ collect([$application->city_name, $application->sector_name])->filter()->implode(' / ') ?: '-' }}
                                        </p>
                                    </td>

                                    <td class="px-3 py-2 text-right whitespace-nowrap">
                                        <p class="font-bold text-emerald-600">
                                            ₹{{ number_format((float) ($application->received_amount ?? 0), 2) }}
                                        </p>
                                    </td>

                                    <td class="px-3 py-2 whitespace-nowrap">
                                        @if ($application->citizen_visit_date)
                                            <p class="font-medium text-slate-700">
                                                {{ \Illuminate\Support\Carbon::parse($application->citizen_visit_date)->format('d M Y, h:i A') }}
                                            </p>
                                        @else
                                            <span class="text-slate-400">Not selected</span>
                                        @endif
                                    </td>

                                    <td class="px-3 py-2 whitespace-nowrap">
                                        <span class="inline-flex rounded-full px-2 py-0.5 text-[9px] font-bold uppercase tracking-wide {{ $statusClass }}">
                                            {{ $currentStatus }}
                                        </span>
                                    </td>

                                    <td class="px-3 py-2 text-right whitespace-nowrap">
                                        <a href="{{ url('mmsay-department-physical-possession/' . $application->asset_id . '/view') }}"
                                            class="inline-flex h-7 items-center justify-center gap-1 rounded-md bg-indigo-50 px-2.5 text-[10px] font-semibold text-indigo-600 transition hover:bg-indigo-100">
                                            <span class="material-symbols-outlined text-[14px]">visibility</span>
                                            View
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-8 text-center">
                                        <span class="material-symbols-outlined text-3xl text-slate-300">inbox</span>
                                        <p class="mt-1.5 text-xs font-medium text-slate-500">
                                            No physical possession applications found.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>   

@endsection