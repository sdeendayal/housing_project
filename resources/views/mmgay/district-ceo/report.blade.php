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
                    .ceo-village-tbl { width: 100%; table-layout: fixed; border-collapse: collapse; font-variant-numeric: tabular-nums; }
                    .ceo-village-tbl thead th { padding: 8px 4px !important; font-size: 9px !important; font-weight: 700; letter-spacing: 0.03em; text-transform: uppercase; vertical-align: middle; }
                    .ceo-village-tbl tbody tr:nth-child(even) { background-color: #f8fafc; }
                    .ceo-village-tbl tbody tr:hover { background-color: #eff6ff !important; }
                    .ceo-village-tbl tbody td { padding: 6px 5px !important; vertical-align: middle; }
                    .ceo-village-tbl tfoot td { padding: 7px 5px !important; font-size: 10.5px; }
                    .ceo-pill {
                        display: inline-flex;
                        align-items: center;
                        justify-content: space-between;
                        gap: 5px;
                        width: 100%;
                        min-width: 58px;
                        max-width: 82px;
                        padding: 2px 6px;
                        border-radius: 6px;
                        font-size: 10.5px;
                        font-weight: 700;
                        line-height: 1.25;
                        transition: all .15s ease;
                    }
                    .ceo-pill-lbl {
                        font-size: 8.5px;
                        font-weight: 700;
                        opacity: .72;
                        text-transform: uppercase;
                        letter-spacing: 0.02em;
                    }
                    .ceo-village-tbl .siteDevelopmentBtn { width: 22px !important; height: 22px !important; border-radius: 6px !important; }
                    .ceo-village-tbl .siteDevelopmentBtn .material-symbols-outlined { font-size: 13px !important; }
                    .ceo-village-tbl .villageMapBtn { height: 22px !important; padding: 0 5px !important; font-size: 9.5px !important; border-radius: 6px !important; }
                    .ceo-village-tbl .villageMapBtn .material-symbols-outlined { font-size: 12px !important; }
                </style>
                <table class="ceo-village-tbl w-full text-[11px]">
                    <colgroup>
                        <col style="width: 4%;">
                        <col style="width: 10.8%;">
                        <col style="width: 10.65%;">
                        <col style="width: 10.65%;">
                        <col style="width: 10.65%;">
                        <col style="width: 10.65%;">
                        <col style="width: 10.65%;">
                        <col style="width: 10.65%;">
                        <col style="width: 10.65%;">
                        <col style="width: 10.65%;">
                    </colgroup>
                    <thead>
                        <tr class="bg-gradient-to-r from-slate-900 to-slate-800 text-white">
                            <th class="text-center">#</th>
                            <th class="text-center">Village</th>
                            <th class="text-center leading-tight">
                                <div class="flex flex-col items-center gap-0.5">
                                    <span class="text-slate-300">Plots</span>
                                    <span class="text-blue-300">Applicants</span>
                                </div>
                            </th>
                            <th class="text-center leading-tight">
                                <div class="flex flex-col items-center gap-0.5">
                                    <span class="text-cyan-300">Allotted</span>
                                    <span class="text-emerald-300">Paid</span>
                                </div>
                            </th>
                            <th class="text-center leading-tight">
                                <div class="flex flex-col items-center gap-0.5">
                                    <span class="text-sky-300">Unpaid</span>
                                    <span class="text-amber-300">Pending</span>
                                </div>
                            </th>
                            <th class="text-center leading-tight">
                                <div class="flex flex-col items-center gap-0.5">
                                    <span class="text-rose-300">Rejected</span>
                                    <span class="text-slate-300">Cancelled</span>
                                </div>
                            </th>
                            <th class="text-center leading-tight">
                                <div class="flex flex-col items-center gap-0.5">
                                    <span class="text-green-300">Reg. Done</span>
                                    <span class="text-orange-300">Reg. Pend.</span>
                                </div>
                            </th>
                            <th class="text-center text-violet-300 leading-tight">
                                Possession<br>Eligible
                            </th>
                            <th class="text-center leading-tight">
                                <div class="flex flex-col items-center gap-0.5">
                                    <span class="text-indigo-300">SC</span>
                                    <span class="text-purple-300">Ghumantu</span>
                                </div>
                            </th>
                            <th class="text-center leading-tight">
                                <div class="flex flex-col items-center gap-0.5">
                                    <span class="text-pink-300">Widow</span>
                                    <span class="text-yellow-300">Others</span>
                                </div>
                            </th>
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

                            <tr class="border-b border-slate-100">

                                {{-- Sr. No. --}}
                                <td class="text-center font-semibold text-slate-500">
                                    {{ $loop->iteration }}
                                </td>

                                {{-- Village + Phase Badge + Site Development + Map --}}
                                <td>
                                    <div class="flex flex-col gap-1 min-w-0">
                                        <a href="{{ $allApplicantsUrl }}" title="{{ $row->VillageName ?? '-' }}"
                                            class="block break-words rounded px-1 py-0.5 text-[10.5px] font-bold leading-tight text-slate-800 transition hover:bg-slate-800 hover:text-white">
                                            {{ $row->VillageName ?? '-' }}
                                        </a>
                                        <div class="flex flex-wrap items-center gap-1 px-0.5">
                                            <span class="inline-flex rounded bg-violet-50 px-1.5 py-0.5 text-[8.5px] font-bold text-violet-700 leading-none">
                                                P{{ $row->Phase ?? '-' }}
                                            </span>
                                            {{-- Site Development --}}
                                            <button type="button" title="Site Development"
                                                class="siteDevelopmentBtn inline-flex shrink-0 items-center justify-center bg-cyan-100 text-cyan-700 transition hover:bg-cyan-600 hover:text-white"
                                                data-village-id="{{ $row->VillageId }}"
                                                data-village-name="{{ $row->VillageName }}" data-phase="{{ $row->Phase }}">
                                                <span class="material-symbols-outlined">construction</span>
                                            </button>

                                            {{-- Map --}}
                                            @if ($mapPdfUrl)
                                                <button type="button" title="View Village Map"
                                                    class="villageMapBtn inline-flex shrink-0 items-center justify-center gap-0.5 border border-indigo-200 bg-indigo-50 font-semibold text-indigo-700 transition hover:border-indigo-600 hover:bg-indigo-600 hover:text-white"
                                                    data-pdf-url="{{ $mapPdfUrl }}" data-pdf-name="{{ $row->PdfFile }}"
                                                    data-village-name="{{ $row->VillageName }}"
                                                    data-phase="{{ $row->Phase }}">
                                                    <span class="material-symbols-outlined">map</span>
                                                    Map
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                {{-- Plots & Applicants (stacked color-coded pills, no slash) --}}
                                <td>
                                    <div class="flex flex-col items-center gap-1">
                                        <a href="{{ $plotsUrl }}" title="Total Plots"
                                            class="ceo-pill bg-slate-100 text-slate-700 border border-slate-200 hover:bg-slate-700 hover:text-white">
                                            <span class="ceo-pill-lbl">Pl</span>
                                            <span>{{ number_format($row->TotalPlots ?? 0) }}</span>
                                        </a>
                                        <a href="{{ $allApplicantsUrl }}" title="Applicants"
                                            class="ceo-pill bg-blue-50 text-blue-700 border border-blue-200 hover:bg-blue-600 hover:text-white">
                                            <span class="ceo-pill-lbl">Ap</span>
                                            <span>{{ number_format($row->TotalApplicants ?? 0) }}</span>
                                        </a>
                                    </div>
                                </td>

                                {{-- Allotted & Approved Paid --}}
                                <td>
                                    <div class="flex flex-col items-center gap-1">
                                        <a href="{{ $allottedUrl }}" title="Allotted"
                                            class="ceo-pill bg-cyan-50 text-cyan-800 border border-cyan-200 hover:bg-cyan-700 hover:text-white">
                                            <span class="ceo-pill-lbl">Al</span>
                                            <span>{{ number_format($row->TotalAllotment ?? 0) }}</span>
                                        </a>
                                        <a href="{{ $approvedPaidUrl }}" title="Approved & Paid"
                                            class="ceo-pill bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-600 hover:text-white">
                                            <span class="ceo-pill-lbl">Pd</span>
                                            <span>{{ number_format($row->ApprovedPaid ?? 0) }}</span>
                                        </a>
                                    </div>
                                </td>

                                {{-- Unpaid & Pending --}}
                                <td>
                                    <div class="flex flex-col items-center gap-1">
                                        <a href="{{ $approvedUnpaidUrl }}" title="Approved & Unpaid"
                                            class="ceo-pill bg-sky-50 text-sky-700 border border-sky-200 hover:bg-sky-600 hover:text-white">
                                            <span class="ceo-pill-lbl">Up</span>
                                            <span>{{ number_format($row->ApprovedUnpaid ?? 0) }}</span>
                                        </a>
                                        <a href="{{ $pendingUrl }}" title="Yet to be Approved"
                                            class="ceo-pill bg-amber-50 text-amber-700 border border-amber-200 hover:bg-amber-600 hover:text-white">
                                            <span class="ceo-pill-lbl">Pn</span>
                                            <span>{{ number_format($row->PendingApproval ?? 0) }}</span>
                                        </a>
                                    </div>
                                </td>

                                {{-- Rejected & Cancelled --}}
                                <td>
                                    <div class="flex flex-col items-center gap-1">
                                        <a href="{{ $rejectedUrl }}" title="Rejected"
                                            class="ceo-pill bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-600 hover:text-white">
                                            <span class="ceo-pill-lbl">Rj</span>
                                            <span>{{ number_format($row->Rejected ?? 0) }}</span>
                                        </a>
                                        <a href="{{ $cancelledUrl }}" title="Cancelled"
                                            class="ceo-pill bg-slate-100 text-slate-600 border border-slate-300 hover:bg-slate-700 hover:text-white">
                                            <span class="ceo-pill-lbl">Cn</span>
                                            <span>{{ number_format($row->Cancelled ?? 0) }}</span>
                                        </a>
                                    </div>
                                </td>

                                {{-- Registry Done & Pending --}}
                                <td>
                                    <div class="flex flex-col items-center gap-1">
                                        <a href="{{ $registryDoneUrl }}" title="Registry Done"
                                            class="ceo-pill bg-green-50 text-green-700 border border-green-200 hover:bg-green-600 hover:text-white">
                                            <span class="ceo-pill-lbl">Dn</span>
                                            <span>{{ number_format($row->RegistryDone ?? 0) }}</span>
                                        </a>
                                        <a href="{{ $registryPendingUrl }}" title="Registry Pending"
                                            class="ceo-pill bg-orange-50 text-orange-700 border border-orange-200 hover:bg-orange-600 hover:text-white">
                                            <span class="ceo-pill-lbl">Pn</span>
                                            <span>{{ number_format($row->RegistryPending ?? 0) }}</span>
                                        </a>
                                    </div>
                                </td>

                                {{-- Possession Eligible --}}
                                <td class="text-center">
                                    <a href="{{ $possessionUrl }}" title="Possession Eligible"
                                        class="inline-flex min-w-[44px] items-center justify-center rounded-md border border-violet-200 bg-violet-50 px-2.5 py-1.5 text-[11px] font-bold text-violet-700 transition hover:bg-violet-600 hover:text-white">
                                        {{ number_format($row->Possession ?? 0) }}
                                    </a>
                                </td>

                                {{-- SC & Ghumantu --}}
                                <td>
                                    <div class="flex flex-col items-center gap-1">
                                        <a href="{{ route('district.dashboard.applicants', [
                                            'phase' => $row->Phase ?? 'all',
                                            'village_id' => $row->VillageId,
                                            'status' => 'all_applicants',
                                            'caste' => 'SC',
                                        ]) }}" title="SC"
                                            class="ceo-pill bg-indigo-50 text-indigo-700 border border-indigo-200 hover:bg-indigo-600 hover:text-white">
                                            <span class="ceo-pill-lbl">SC</span>
                                            <span>{{ number_format($row->SC ?? 0) }}</span>
                                        </a>
                                        <a href="{{ route('district.dashboard.applicants', [
                                            'phase' => $row->Phase ?? 'all',
                                            'village_id' => $row->VillageId,
                                            'status' => 'all_applicants',
                                            'caste' => 'Ghumantu',
                                        ]) }}" title="Ghumantu"
                                            class="ceo-pill bg-purple-50 text-purple-700 border border-purple-200 hover:bg-purple-600 hover:text-white">
                                            <span class="ceo-pill-lbl">Gh</span>
                                            <span>{{ number_format($row->Ghumantu ?? 0) }}</span>
                                        </a>
                                    </div>
                                </td>

                                {{-- Widow & Others --}}
                                <td>
                                    <div class="flex flex-col items-center gap-1">
                                        <a href="{{ route('district.dashboard.applicants', [
                                            'phase' => $row->Phase ?? 'all',
                                            'village_id' => $row->VillageId,
                                            'status' => 'all_applicants',
                                            'caste' => 'Widow',
                                        ]) }}" title="Widow"
                                            class="ceo-pill bg-pink-50 text-pink-700 border border-pink-200 hover:bg-pink-600 hover:text-white">
                                            <span class="ceo-pill-lbl">Wd</span>
                                            <span>{{ number_format($row->Widow ?? 0) }}</span>
                                        </a>
                                        <a href="{{ route('district.dashboard.applicants', [
                                            'phase' => $row->Phase ?? 'all',
                                            'village_id' => $row->VillageId,
                                            'status' => 'all_applicants',
                                            'caste' => 'Others',
                                        ]) }}" title="Others"
                                            class="ceo-pill bg-yellow-50 text-yellow-700 border border-yellow-200 hover:bg-yellow-600 hover:text-white">
                                            <span class="ceo-pill-lbl">Ot</span>
                                            <span>{{ number_format($row->Others ?? 0) }}</span>
                                        </a>
                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="10" class="px-6 py-12 text-center">
                                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100">
                                        <span class="material-symbols-outlined text-[26px] text-slate-400">folder_off</span>
                                    </div>
                                    <p class="mt-2.5 text-xs font-semibold text-slate-700">No village records found</p>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                    @if ($reportData->isNotEmpty())
                        <tfoot class="border-t-2 border-slate-300 bg-slate-100 font-bold text-slate-800">
                            <tr>
                                <td colspan="2" class="px-3 py-2 text-[10.5px] font-extrabold uppercase tracking-wide text-slate-700">
                                    Grand Total
                                </td>
                                <td>
                                    <div class="flex flex-col items-center gap-0.5 text-[10px]">
                                        <span class="text-slate-700">{{ number_format($totals['totalPlots'] ?? 0) }}</span>
                                        <span class="text-blue-700">{{ number_format($totals['totalApplicants'] ?? 0) }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="flex flex-col items-center gap-0.5 text-[10px]">
                                        <span class="text-cyan-700">{{ number_format($totals['totalAllotment'] ?? 0) }}</span>
                                        <span class="text-emerald-700">{{ number_format($totals['approvedPaid'] ?? 0) }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="flex flex-col items-center gap-0.5 text-[10px]">
                                        <span class="text-sky-700">{{ number_format($totals['approvedUnpaid'] ?? 0) }}</span>
                                        <span class="text-amber-700">{{ number_format($totals['pending'] ?? 0) }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="flex flex-col items-center gap-0.5 text-[10px]">
                                        <span class="text-rose-700">{{ number_format($totals['rejected'] ?? 0) }}</span>
                                        <span class="text-slate-600">{{ number_format($totals['cancelled'] ?? 0) }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="flex flex-col items-center gap-0.5 text-[10px]">
                                        <span class="text-green-700">{{ number_format($totals['registryDone'] ?? 0) }}</span>
                                        <span class="text-orange-700">{{ number_format($totals['registryPending'] ?? 0) }}</span>
                                    </div>
                                </td>
                                <td class="text-center text-violet-700">
                                    {{ number_format($totals['totalPossession'] ?? 0) }}
                                </td>
                                <td>
                                    <div class="flex flex-col items-center gap-0.5 text-[10px]">
                                        <span class="text-indigo-700">{{ number_format($totals['sc'] ?? 0) }}</span>
                                        <span class="text-purple-700">{{ number_format($totals['ghumantu'] ?? 0) }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="flex flex-col items-center gap-0.5 text-[10px]">
                                        <span class="text-pink-700">{{ number_format($totals['widow'] ?? 0) }}</span>
                                        <span class="text-yellow-700">{{ number_format($totals['others'] ?? 0) }}</span>
                                    </div>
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
