@extends('layouts.mmgayCEOAuth')

@section('title', 'Village Wise Report')

@section('content')

    <main class="mt-[68px] min-h-screen bg-slate-50 p-3 lg:ml-[230px] lg:w-[calc(100%-230px)] lg:p-4">

        {{-- Compact Combined Header + Filters Card --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-4 py-2.5">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-700">
                        <span class="material-symbols-outlined text-[18px]">table_view</span>
                    </div>
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 class="text-base font-bold text-slate-800 leading-tight">
                                Village Wise Consolidated Report
                            </h1>
                            <span class="inline-flex items-center rounded-md border border-blue-100 bg-blue-50 px-2 py-0.5 text-[10px] font-bold text-blue-700 tabular-nums whitespace-nowrap">
                                {{ number_format($reportData->count()) }} Records
                            </span>
                        </div>
                        <p class="mt-0.5 text-[11px] text-slate-500 leading-tight">
                            {{ $phase === 'all' ? 'All Phases' : 'Phase ' . $phase }} village status report
                        </p>
                    </div>
                </div>

                <a href="{{ route('district.dashboard', ['phase' => $phase]) }}"
                    class="inline-flex h-8 shrink-0 items-center justify-center gap-1 rounded-lg border border-slate-200 bg-white px-3 text-xs font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 whitespace-nowrap">
                    <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                    Dashboard
                </a>
            </div>

            {{-- Compact Single-Row Filters --}}
            <form method="GET" action="{{ route('district.dashboard.report', ['type' => 'villages']) }}"
                class="bg-slate-50/60 px-4 py-2.5">

                <div class="grid grid-cols-1 items-end gap-2 sm:grid-cols-2 lg:grid-cols-[minmax(100px,0.75fr)_minmax(130px,1.1fr)_minmax(130px,1.1fr)_minmax(105px,0.8fr)_auto]">

                    {{-- Phase --}}
                    <div class="min-w-0">
                        <label class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">
                            Phase
                        </label>
                        <select name="phase"
                            class="h-9 w-full rounded-lg border border-slate-300 bg-white px-2.5 pr-8 py-0 text-xs font-medium text-slate-700 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                            <option value="all" {{ $phase === 'all' ? 'selected' : '' }}>All Phases</option>
                            <option value="1" {{ (string) $phase === '1' ? 'selected' : '' }}>Phase 1</option>
                            <option value="2" {{ (string) $phase === '2' ? 'selected' : '' }}>Phase 2</option>
                            <option value="3" {{ (string) $phase === '3' ? 'selected' : '' }}>Phase 3</option>
                        </select>
                    </div>

                    {{-- Village --}}
                    <div class="min-w-0">
                        <label class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">
                            Village
                        </label>
                        <select name="village_id"
                            class="h-9 w-full rounded-lg border border-slate-300 bg-white px-2.5 pr-8 py-0 text-xs font-medium text-slate-700 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                            <option value="">All Villages</option>
                            @foreach ($villages as $village)
                                <option value="{{ $village->VillageId }}"
                                    {{ (string) $villageId === (string) $village->VillageId ? 'selected' : '' }}>
                                    {{ $village->VillageName }}
                                    @if ($phase === 'all')
                                        (Phase {{ $village->phase }})
                                    @endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Status --}}
                    <div class="min-w-0">
                        <label class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">
                            Status
                        </label>
                        <select name="status"
                            class="h-9 w-full rounded-lg border border-slate-300 bg-white px-2.5 pr-8 py-0 text-xs font-medium text-slate-700 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                            <option value="">All Statuses</option>
                            <option value="approved_paid" {{ $status === 'approved_paid' ? 'selected' : '' }}>Approved &amp; Paid</option>
                            <option value="approved_unpaid" {{ $status === 'approved_unpaid' ? 'selected' : '' }}>Approved &amp; Unpaid</option>
                            <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Yet to be Approved</option>
                            <option value="rejected" {{ $status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                            <option value="cancelled" {{ $status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            <option value="registry_done" {{ $status === 'registry_done' ? 'selected' : '' }}>Registry Done</option>
                            <option value="registry_pending" {{ $status === 'registry_pending' ? 'selected' : '' }}>Registry Yet to be Done</option>
                        </select>
                    </div>

                    {{-- Caste --}}
                    <div class="min-w-0">
                        <label class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">
                            Caste
                        </label>
                        <select name="caste"
                            class="h-9 w-full rounded-lg border border-slate-300 bg-white px-2.5 pr-8 py-0 text-xs font-medium text-slate-700 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                            <option value="">All Castes</option>
                            <option value="SC" {{ $caste === 'SC' ? 'selected' : '' }}>SC</option>
                            <option value="Ghumantu" {{ $caste === 'Ghumantu' ? 'selected' : '' }}>Ghumantu</option>
                            <option value="Widow" {{ $caste === 'Widow' ? 'selected' : '' }}>Widow</option>
                            <option value="General" {{ $caste === 'General' ? 'selected' : '' }}>General</option>
                            <option value="Others" {{ $caste === 'Others' ? 'selected' : '' }}>Others</option>
                        </select>
                    </div>

                    {{-- Buttons --}}
                    <div class="flex items-center gap-1.5 sm:col-span-2 lg:col-span-1">
                        <button type="submit"
                            class="inline-flex h-9 flex-1 lg:flex-none items-center justify-center gap-1 rounded-lg bg-blue-600 px-3.5 text-xs font-semibold text-white shadow-sm transition hover:bg-blue-700 whitespace-nowrap">
                            <span class="material-symbols-outlined text-[16px]">filter_alt</span>
                            Apply
                        </button>

                        <a href="{{ route('district.dashboard.report', ['type' => 'villages']) }}"
                            class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-slate-300 bg-white text-slate-600 transition hover:border-red-300 hover:bg-red-50 hover:text-red-600"
                            title="Reset Filters">
                            <span class="material-symbols-outlined text-[17px]">restart_alt</span>
                        </a>
                    </div>
                </div>
            </form>
        </div>

        {{-- Report Table --}}
        <section class="mt-3 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            {{-- Header --}}
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-4 py-2">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px] text-blue-700">table_chart</span>
                    <div>
                        <h2 class="text-xs font-bold text-slate-800 leading-tight">
                            Village Wise Summary
                        </h2>
                        <p class="text-[10px] text-slate-500 leading-tight">
                            {{ $phase === 'all' ? 'All Phases Village Statistics' : 'Phase ' . $phase . ' Village Statistics' }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <style>
                    .ceo-village-tbl td { padding: 6px 5px !important; }
                    .ceo-village-tbl td a[class*="min-w-"] { min-width: 34px !important; padding: 3px 6px !important; font-size: 10.5px !important; }
                    .ceo-village-tbl .siteDevelopmentBtn { width: 28px !important; height: 28px !important; }
                    .ceo-village-tbl .villageMapBtn { height: 28px !important; padding: 0 7px !important; font-size: 10.5px !important; }
                </style>
                <table class="ceo-village-tbl w-full min-w-[1060px] text-[11px] tabular-nums">
                    <thead>
                        <tr class="bg-slate-800 text-[9.5px] font-bold uppercase tracking-wide text-white">
                            <th class="w-9 px-1.5 py-2 text-center">#</th>
                            <th class="min-w-[190px] px-2 py-2 text-left">Village</th>
                            <th class="px-1.5 py-2 text-center">Ph</th>
                            <th class="px-1.5 py-2 text-center leading-tight">Total<br>Plots</th>
                            <th class="px-1.5 py-2 text-center">Apps</th>
                            <th class="px-1.5 py-2 text-center">Allot</th>
                            <th class="px-1.5 py-2 text-center leading-tight">Appr.<br>Paid</th>
                            <th class="px-1.5 py-2 text-center leading-tight">Appr.<br>Unpaid</th>
                            <th class="px-1.5 py-2 text-center leading-tight">Yet to<br>Appr.</th>
                            <th class="px-1.5 py-2 text-center">Rej.</th>
                            <th class="px-1.5 py-2 text-center">Canc.</th>
                            <th class="px-1.5 py-2 text-center leading-tight">Reg.<br>Done</th>
                            <th class="px-1.5 py-2 text-center leading-tight">Reg.<br>Pend.</th>
                            <th class="px-1.5 py-2 text-center leading-tight">Poss.<br>Elig.</th>
                            <th class="px-1.5 py-2 text-center">SC</th>
                            <th class="px-1.5 py-2 text-center">Ghum.</th>
                            <th class="px-1.5 py-2 text-center">Widow</th>
                            <th class="px-1.5 py-2 text-center">Others</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100 bg-white">

                        @forelse ($reportData as $row)
                            @php
                                /*
                        |--------------------------------------------------------------------------
                        | Common row parameters
                        |--------------------------------------------------------------------------
                        */
                                $rowParams = [
                                    'phase' => $row->Phase ?? 'all',
                                    'village_id' => $row->VillageId,
                                ];

                                /*
                        |--------------------------------------------------------------------------
                        | Village map PDF
                        |--------------------------------------------------------------------------
                        */
                                $mapPdfUrl = !empty($row->PdfFile)
                                    ? asset('phase1_plans_gps_map/' . ltrim($row->PdfFile, '/'))
                                    : null;

                                /*
                        |--------------------------------------------------------------------------
                        | Applicants links
                        |--------------------------------------------------------------------------
                        */
                                $allApplicantsUrl = route(
                                    'district.dashboard.applicants',
                                    array_merge($rowParams, [
                                        'status' => 'all_applicants',
                                    ]),
                                );

                                $allottedUrl = route(
                                    'district.dashboard.applicants',
                                    array_merge($rowParams, [
                                        'status' => 'allotted',
                                    ]),
                                );

                                $approvedPaidUrl = route(
                                    'district.dashboard.applicants',
                                    array_merge($rowParams, [
                                        'status' => 'approved_paid',
                                    ]),
                                );

                                $approvedUnpaidUrl = route(
                                    'district.dashboard.applicants',
                                    array_merge($rowParams, [
                                        'status' => 'approved_unpaid',
                                    ]),
                                );

                                $pendingUrl = route(
                                    'district.dashboard.applicants',
                                    array_merge($rowParams, [
                                        'status' => 'pending',
                                    ]),
                                );

                                $rejectedUrl = route(
                                    'district.dashboard.applicants',
                                    array_merge($rowParams, [
                                        'status' => 'rejected',
                                    ]),
                                );

                                $cancelledUrl = route(
                                    'district.dashboard.applicants',
                                    array_merge($rowParams, [
                                        'status' => 'cancelled',
                                    ]),
                                );

                                $registryDoneUrl = route(
                                    'district.dashboard.applicants',
                                    array_merge($rowParams, [
                                        'status' => 'registry_done',
                                    ]),
                                );

                                $registryPendingUrl = route(
                                    'district.dashboard.applicants',
                                    array_merge($rowParams, [
                                        'status' => 'registry_pending',
                                    ]),
                                );

                                $scUrl = route(
                                    'district.dashboard.applicants',
                                    array_merge($rowParams, [
                                        'status' => 'sc',
                                    ]),
                                );

                                $ghumantuUrl = route(
                                    'district.dashboard.applicants',
                                    array_merge($rowParams, [
                                        'status' => 'ghumantu',
                                    ]),
                                );

                                $widowUrl = route(
                                    'district.dashboard.applicants',
                                    array_merge($rowParams, [
                                        'status' => 'widow',
                                    ]),
                                );

                                $othersUrl = route(
                                    'district.dashboard.applicants',
                                    array_merge($rowParams, [
                                        'status' => 'others',
                                    ]),
                                );

                                /*
                        |--------------------------------------------------------------------------
                        | Possession link
                        |--------------------------------------------------------------------------
                        */
                                $possessionUrl = route(
                                    'district.possession.list',
                                    array_merge(
                                        [
                                            'filter' => 'all',
                                        ],
                                        $rowParams,
                                    ),
                                );

                                /*
                        |--------------------------------------------------------------------------
                        | Village report link for plots
                        |--------------------------------------------------------------------------
                        */
                                $plotsUrl = route('district.dashboard.report', [
                                    'type' => 'villages',
                                    'phase' => $row->Phase ?? 'all',
                                    'village_id' => $row->VillageId,
                                ]);
                            @endphp

                            <tr class="transition hover:bg-blue-50/70">

                                {{-- Sr. No. --}}
                                <td class="px-3 py-3 text-slate-500">
                                    {{ $loop->iteration }}
                                </td>

                                {{-- Village + Site Development + Map --}}
                                <td class="px-3 py-3">

                                    <div class="flex items-center gap-2">

                                        {{-- Site Development --}}
                                        <button type="button" title="Site Development"
                                            class="siteDevelopmentBtn inline-flex
                                           h-9 w-9 shrink-0 items-center
                                           justify-center rounded-lg
                                           bg-cyan-100 text-cyan-700
                                           transition hover:bg-cyan-600
                                           hover:text-white"
                                            data-village-id="{{ $row->VillageId }}"
                                            data-village-name="{{ $row->VillageName }}" data-phase="{{ $row->Phase }}">

                                            <span
                                                class="material-symbols-outlined
                                               text-[18px]">
                                                construction
                                            </span>
                                        </button>

                                        {{-- Map --}}
                                        @if ($mapPdfUrl)
                                            <button type="button" title="View Village Map"
                                                class="villageMapBtn inline-flex h-9
                                               shrink-0 items-center
                                               justify-center gap-1
                                               rounded-lg border
                                               border-indigo-200
                                               bg-indigo-50 px-2.5
                                               text-xs font-semibold
                                               text-indigo-700 transition
                                               hover:border-indigo-600
                                               hover:bg-indigo-600
                                               hover:text-white"
                                                data-pdf-url="{{ $mapPdfUrl }}" data-pdf-name="{{ $row->PdfFile }}"
                                                data-village-name="{{ $row->VillageName }}"
                                                data-phase="{{ $row->Phase }}">

                                                <span
                                                    class="material-symbols-outlined
                                                   text-[17px]">
                                                    map
                                                </span>

                                                Map
                                            </button>
                                        @endif

                                        {{-- Village name --}}
                                        <a href="{{ $allApplicantsUrl }}"
                                            class="min-w-0 rounded-md px-2 py-1
                                           font-bold text-slate-800
                                           transition hover:bg-slate-800
                                           hover:text-white">

                                            {{ $row->VillageName ?? '-' }}
                                        </a>

                                    </div>

                                </td>

                                {{-- Phase --}}
                                <td
                                    class="px-3 py-3 text-center
                                   font-medium text-slate-600">
                                    {{ $row->Phase ?? '-' }}
                                </td>

                                {{-- Total Plots --}}
                                <td class="px-3 py-3 text-center">

                                    <a href="{{ $plotsUrl }}"
                                        class="inline-flex min-w-[58px]
                                       justify-center rounded-md
                                       bg-slate-100 px-2 py-1
                                       font-semibold text-slate-700
                                       transition hover:bg-slate-700
                                       hover:text-white">

                                        {{ number_format($row->TotalPlots ?? 0) }}
                                    </a>

                                </td>

                                {{-- Applicants --}}
                                <td class="px-3 py-3 text-center">

                                    <a href="{{ $allApplicantsUrl }}"
                                        class="inline-flex min-w-[60px]
                                       justify-center rounded-md
                                       bg-blue-50 px-2 py-1
                                       font-semibold text-blue-600
                                       transition hover:bg-blue-600
                                       hover:text-white">

                                        {{ number_format($row->TotalApplicants ?? 0) }}
                                    </a>

                                </td>

                                {{-- Allotted --}}
                                <td class="px-3 py-3 text-center">

                                    <a href="{{ $allottedUrl }}"
                                        class="inline-flex min-w-[60px]
                                       justify-center rounded-md
                                       bg-cyan-50 px-2 py-1
                                       font-bold text-cyan-700
                                       transition hover:bg-cyan-700
                                       hover:text-white">

                                        {{ number_format($row->TotalAllotment ?? 0) }}
                                    </a>

                                </td>

                                {{-- Approved Paid --}}
                                <td class="px-3 py-3 text-center">

                                    <a href="{{ $approvedPaidUrl }}"
                                        class="inline-flex min-w-[60px]
                                       justify-center rounded-md
                                       bg-emerald-50 px-2 py-1
                                       font-semibold text-emerald-700
                                       transition hover:bg-emerald-600
                                       hover:text-white">

                                        {{ number_format($row->ApprovedPaid ?? 0) }}
                                    </a>

                                </td>

                                {{-- Approved Unpaid --}}
                                <td class="px-3 py-3 text-center">

                                    <a href="{{ $approvedUnpaidUrl }}"
                                        class="inline-flex min-w-[60px]
                                       justify-center rounded-md
                                       bg-sky-50 px-2 py-1
                                       font-semibold text-sky-700
                                       transition hover:bg-sky-600
                                       hover:text-white">

                                        {{ number_format($row->ApprovedUnpaid ?? 0) }}
                                    </a>

                                </td>

                                {{-- Pending --}}
                                <td class="px-3 py-3 text-center">

                                    <a href="{{ $pendingUrl }}"
                                        class="inline-flex min-w-[60px]
                                       justify-center rounded-md
                                       bg-amber-50 px-2 py-1
                                       font-semibold text-amber-700
                                       transition hover:bg-amber-600
                                       hover:text-white">

                                        {{ number_format($row->PendingApproval ?? 0) }}
                                    </a>

                                </td>

                                {{-- Rejected --}}
                                <td class="px-3 py-3 text-center">

                                    <a href="{{ $rejectedUrl }}"
                                        class="inline-flex min-w-[60px]
                                       justify-center rounded-md
                                       bg-rose-50 px-2 py-1
                                       font-semibold text-rose-700
                                       transition hover:bg-rose-600
                                       hover:text-white">

                                        {{ number_format($row->Rejected ?? 0) }}
                                    </a>

                                </td>

                                {{-- Cancelled --}}
                                <td class="px-3 py-3 text-center">

                                    <a href="{{ $cancelledUrl }}"
                                        class="inline-flex min-w-[60px]
                                       justify-center rounded-md
                                       bg-slate-100 px-2 py-1
                                       font-semibold text-slate-700
                                       transition hover:bg-slate-700
                                       hover:text-white">

                                        {{ number_format($row->Cancelled ?? 0) }}
                                    </a>

                                </td>

                                {{-- Registry Done --}}
                                <td class="px-3 py-3 text-center">

                                    <a href="{{ $registryDoneUrl }}"
                                        class="inline-flex min-w-[60px]
                                       justify-center rounded-md
                                       bg-green-50 px-2 py-1
                                       font-semibold text-green-700
                                       transition hover:bg-green-600
                                       hover:text-white">

                                        {{ number_format($row->RegistryDone ?? 0) }}
                                    </a>

                                </td>

                                {{-- Registry Pending --}}
                                <td class="px-3 py-3 text-center">

                                    <a href="{{ $registryPendingUrl }}"
                                        class="inline-flex min-w-[60px]
                                       justify-center rounded-md
                                       bg-orange-50 px-2 py-1
                                       font-semibold text-orange-700
                                       transition hover:bg-orange-600
                                       hover:text-white">

                                        {{ number_format($row->RegistryPending ?? 0) }}
                                    </a>

                                </td>

                                {{-- Possession --}}
                                <td class="px-3 py-3 text-center">

                                    <a href="{{ $possessionUrl }}"
                                        class="inline-flex min-w-[60px]
                                       justify-center rounded-md
                                       bg-violet-50 px-2 py-1
                                       font-semibold text-violet-700
                                       transition hover:bg-violet-600
                                       hover:text-white">

                                        {{ number_format($row->Possession ?? 0) }}
                                    </a>

                                </td>

                                {{-- SC --}}
                                <td class="px-3 py-3 text-center">

                                    <a href="{{ route('district.dashboard.applicants', [
                                        'phase' => $row->Phase ?? 'all',
                                        'village_id' => $row->VillageId,
                                        'status' => 'all_applicants',
                                        'caste' => 'SC',
                                    ]) }}"
                                        class="inline-flex min-w-[50px]
                                       justify-center rounded-md
                                       bg-indigo-50 px-2 py-1
                                       font-semibold text-indigo-700
                                       transition hover:bg-indigo-600
                                       hover:text-white">

                                        {{ number_format($row->SC ?? 0) }}
                                    </a>

                                </td>

                                {{-- Ghumantu --}}
                                <td class="px-3 py-3 text-center">

                                    <a href="{{ route('district.dashboard.applicants', [
                                        'phase' => $row->Phase ?? 'all',
                                        'village_id' => $row->VillageId,
                                        'status' => 'all_applicants',
                                        'caste' => 'Ghumantu',
                                    ]) }}"
                                        class="inline-flex min-w-[50px]
                                       justify-center rounded-md
                                       bg-purple-50 px-2 py-1
                                       font-semibold text-purple-700
                                       transition hover:bg-purple-600
                                       hover:text-white">

                                        {{ number_format($row->Ghumantu ?? 0) }}
                                    </a>

                                </td>

                                {{-- Widow --}}
                                <td class="px-3 py-3 text-center">

                                    <a href="{{ route('district.dashboard.applicants', [
                                        'phase' => $row->Phase ?? 'all',
                                        'village_id' => $row->VillageId,
                                        'status' => 'all_applicants',
                                        'caste' => 'Widow',
                                    ]) }}"
                                        class="inline-flex min-w-[50px]
                                       justify-center rounded-md
                                       bg-pink-50 px-2 py-1
                                       font-semibold text-pink-700
                                       transition hover:bg-pink-600
                                       hover:text-white">

                                        {{ number_format($row->Widow ?? 0) }}
                                    </a>

                                </td>

                                {{-- Others --}}
                                <td class="px-3 py-3 text-center">

                                    <a href="{{ route('district.dashboard.applicants', [
                                        'phase' => $row->Phase ?? 'all',
                                        'village_id' => $row->VillageId,
                                        'status' => 'all_applicants',
                                        'caste' => 'Others',
                                    ]) }}"
                                        class="inline-flex min-w-[50px] justify-center rounded-md
                                                bg-yellow-50 px-2 py-1
                                                font-semibold text-yellow-700
                                                transition hover:bg-yellow-600
                                                hover:text-white">

                                        {{ number_format($row->Others ?? 0) }}
                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="18" class="px-6 py-14 text-center">

                                    <div
                                        class="mx-auto flex h-14 w-14
                                       items-center justify-center
                                       rounded-full bg-slate-100">

                                        <span
                                            class="material-symbols-outlined
                                           text-[30px] text-slate-400">
                                            folder_off
                                        </span>
                                    </div>

                                    <p class="mt-3 font-semibold
                                       text-slate-700">
                                        No village records found
                                    </p>

                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                    @if ($reportData->isNotEmpty())
                        <tfoot
                            class="border-t-2 border-slate-300
                           bg-slate-100 font-bold text-slate-800">

                            <tr>

                                <td colspan="3" class="px-3 py-3">
                                    Grand Total
                                </td>

                                <td class="px-3 py-3 text-center">
                                    {{ number_format($totals['totalPlots'] ?? 0) }}
                                </td>

                                <td class="px-3 py-3 text-center">
                                    {{ number_format($totals['totalApplicants'] ?? 0) }}
                                </td>

                                <td class="px-3 py-3 text-center text-cyan-700">
                                    {{ number_format($totals['totalAllotment'] ?? 0) }}
                                </td>

                                <td class="px-3 py-3 text-center
                                   text-emerald-700">
                                    {{ number_format($totals['approvedPaid'] ?? 0) }}
                                </td>

                                <td class="px-3 py-3 text-center text-sky-700">
                                    {{ number_format($totals['approvedUnpaid'] ?? 0) }}
                                </td>

                                <td class="px-3 py-3 text-center
                                   text-amber-700">
                                    {{ number_format($totals['pending'] ?? 0) }}
                                </td>

                                <td class="px-3 py-3 text-center
                                   text-rose-700">
                                    {{ number_format($totals['rejected'] ?? 0) }}
                                </td>

                                <td class="px-3 py-3 text-center">
                                    {{ number_format($totals['cancelled'] ?? 0) }}
                                </td>

                                <td class="px-3 py-3 text-center
                                   text-green-700">
                                    {{ number_format($totals['registryDone'] ?? 0) }}
                                </td>

                                <td class="px-3 py-3 text-center
                                   text-orange-700">
                                    {{ number_format($totals['registryPending'] ?? 0) }}
                                </td>

                                <td class="px-3 py-3 text-center
                                   text-violet-700">
                                    {{ number_format($totals['totalPossession'] ?? 0) }}
                                </td>

                                <td class="px-3 py-3 text-center">
                                    {{ number_format($totals['sc'] ?? 0) }}
                                </td>

                                <td class="px-3 py-3 text-center">
                                    {{ number_format($totals['ghumantu'] ?? 0) }}
                                </td>

                                <td class="px-3 py-3 text-center">
                                    {{ number_format($totals['widow'] ?? 0) }}
                                </td>

                                <td class="px-3 py-3 text-center">
                                    {{ number_format($totals['others'] ?? 0) }}
                                </td>

                            </tr>

                        </tfoot>
                    @endif

                </table>

            </div>

        </section>

    </main>

    {{-- ================================================================ --}}
    {{-- Site Development Modal --}}
    {{-- ================================================================ --}}
    <div id="siteDevelopmentModal" class="fixed inset-0 z-[9999] hidden bg-slate-900/70 p-3 backdrop-blur-sm">
        <div class="flex min-h-full items-center justify-center">

            <div id="siteDevelopmentModalPanel"
                class="w-full max-w-5xl overflow-hidden rounded-3xl bg-slate-50 shadow-2xl">

                {{-- Header --}}
                <div
                    class="flex items-center justify-between bg-gradient-to-r from-cyan-600 to-blue-700 px-5 py-4 text-white">
                    <div class="flex items-center gap-3">

                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white/15">
                            <span class="material-symbols-outlined text-[25px]">
                                construction
                            </span>
                        </div>

                        <div>
                            <h2 id="siteDevelopmentVillageName" class="text-lg font-bold">
                                Village
                            </h2>

                            <p id="siteDevelopmentPhase" class="mt-0.5 text-xs font-medium text-white/90">
                                Phase
                            </p>
                        </div>

                    </div>

                    <button type="button" id="closeSiteDevelopmentModal"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-white/15 transition hover:bg-white/25">
                        <span class="material-symbols-outlined text-[25px]">
                            close
                        </span>
                    </button>
                </div>

                {{-- Loading --}}
                <div id="siteDevelopmentLoading" class="hidden px-6 py-12 text-center">
                    <div class="mx-auto h-9 w-9 animate-spin rounded-full border-4 border-blue-200 border-t-blue-600">
                    </div>

                    <p class="mt-3 text-sm font-semibold text-slate-600">
                        Loading site development details...
                    </p>
                </div>

                {{-- Error --}}
                <div id="siteDevelopmentError" class="hidden px-6 py-12 text-center">
                    <span class="material-symbols-outlined text-[42px] text-red-400">
                        error
                    </span>

                    <p id="siteDevelopmentErrorMessage" class="mt-2 text-sm font-semibold text-red-600">
                        Unable to load data.
                    </p>
                </div>

                {{-- Empty --}}
                <div id="siteDevelopmentEmpty" class="hidden px-6 py-12 text-center">
                    <span class="material-symbols-outlined text-[46px] text-slate-300">
                        construction
                    </span>

                    <h3 class="mt-2 text-base font-bold text-slate-700">
                        No Development Record
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        No Site Development data is currently available for this village.
                    </p>
                </div>

                {{-- Records --}}
                <div id="siteDevelopmentRecords" class="space-y-4 p-4 sm:p-5"></div>

            </div>

        </div>
    </div>
    {{-- ================================================================ --}}
    {{-- Village Map PDF Modal --}}
    {{-- ================================================================ --}}
    <div id="villageMapModal" class="fixed inset-0 z-[10000] hidden bg-slate-950/75
           p-3 backdrop-blur-sm">

        <div class="flex min-h-full items-center justify-center">

            <div
                class="flex h-[94vh] w-full max-w-7xl flex-col
                   overflow-hidden rounded-2xl bg-white shadow-2xl">

                {{-- Header --}}
                <div
                    class="flex shrink-0 flex-col gap-3
                       bg-gradient-to-r from-indigo-700
                       via-blue-700 to-cyan-600 px-5 py-4
                       text-white sm:flex-row sm:items-center
                       sm:justify-between">

                    <div class="flex min-w-0 items-center gap-3">

                        <div
                            class="flex h-11 w-11 shrink-0 items-center
                               justify-center rounded-xl bg-white/15">

                            <span class="material-symbols-outlined text-[24px]">
                                map
                            </span>
                        </div>

                        <div class="min-w-0">

                            <h2 id="villageMapTitle" class="truncate text-lg font-bold">
                                Village Map
                            </h2>

                            <p id="villageMapSubtitle"
                                class="mt-0.5 truncate text-xs
                                   font-medium text-white/90">
                                Site plan PDF
                            </p>

                        </div>

                    </div>

                    <div class="flex items-center gap-2">

                        <a id="downloadVillageMap" href="#" download
                            class="inline-flex h-10 items-center
                               justify-center gap-2 rounded-xl
                               bg-white px-4 text-sm font-semibold
                               text-blue-700 transition
                               hover:bg-blue-50">

                            <span class="material-symbols-outlined text-[19px]">
                                download
                            </span>

                            Download
                        </a>

                        <a id="openVillageMap" href="#" target="_blank" rel="noopener"
                            class="inline-flex h-10 items-center
                               justify-center gap-2 rounded-xl
                               border border-white/30 bg-white/15
                               px-4 text-sm font-semibold text-white
                               transition hover:bg-white/25">

                            <span class="material-symbols-outlined text-[19px]">
                                open_in_new
                            </span>

                            Open
                        </a>

                        <button type="button" id="closeVillageMapModal"
                            class="inline-flex h-10 w-10 items-center
                               justify-center rounded-xl bg-white/15
                               transition hover:bg-white/25">

                            <span class="material-symbols-outlined text-[24px]">
                                close
                            </span>
                        </button>

                    </div>

                </div>

                {{-- Viewer --}}
                <div class="relative min-h-0 flex-1 bg-slate-200">

                    <div id="villageMapLoader"
                        class="absolute inset-0 z-10 flex items-center
                           justify-center bg-slate-100">

                        <div class="text-center">

                            <div
                                class="mx-auto h-11 w-11 animate-spin
                                   rounded-full border-4
                                   border-indigo-200
                                   border-t-indigo-600">
                            </div>

                            <p class="mt-3 text-sm font-semibold
                                   text-slate-600">
                                Loading village map...
                            </p>

                        </div>

                    </div>

                    <iframe id="villageMapFrame" src="" title="Village Map PDF" class="h-full w-full border-0">
                    </iframe>

                </div>

            </div>

        </div>

    </div>

@endsection
