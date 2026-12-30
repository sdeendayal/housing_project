@extends('layouts.mmgayCEOAuth')

@section('title', 'Applicants Report')

@section('content')

    @php
        $rowParams = request()->only(['phase', 'district_id', 'block_id', 'village_id', 'status', 'caste']);
    @endphp

    @php
        $currentFilters = array_filter(
            [
                'phase' => $phase ?? 'all',
                'village_id' => $villageId ?? null,
                'status' => $status ?? null,
                'caste' => $caste ?? null,
                'search' => $search ?? null,
                'per_page' => $perPage ?? 50,
            ],
            static fn($value) => $value !== null && $value !== '',
        );

        $exportFilters = array_merge($currentFilters, [
            'type' => 'applicants',
        ]);
    @endphp

    @php
        $scUrl = route(
            'district.dashboard.applicants',
            array_merge($rowParams, [
                'status' => 'all_applicants',
                'caste' => 'SC',
            ]),
        );
    @endphp

    @php
        $ghumantuUrl = route(
            'district.dashboard.applicants',
            array_merge($rowParams, [
                'status' => 'all_applicants',
                'caste' => 'Ghumantu',
            ]),
        );
    @endphp

    @php
        $widowUrl = route(
            'district.dashboard.applicants',
            array_merge($rowParams, [
                'status' => 'all_applicants',
                'caste' => 'Widow',
            ]),
        );
    @endphp

    @php
        $othersUrl = route(
            'district.dashboard.applicants',
            array_merge($rowParams, [
                'status' => 'all_applicants',
                'caste' => 'Others',
            ]),
        );
    @endphp

    <main class="mt-[68px] min-h-screen bg-slate-50 p-3 lg:ml-[230px] lg:w-[calc(100%-230px)] lg:p-4">

        <div class="mx-auto max-w-[1900px] space-y-3">

            {{-- Combined Compact Header + Filters Card --}}
            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm print:border-0 print:shadow-none">

                {{-- Top Bar --}}
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-4 py-2.5">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-indigo-50 print:hidden">
                            <span class="material-symbols-outlined text-[19px] text-indigo-600">groups</span>
                        </div>

                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <h1 class="text-base font-bold tracking-tight text-slate-900 leading-tight">
                                    Applicants Report
                                </h1>
                                <span class="inline-flex items-center rounded-md bg-blue-50 border border-blue-100 px-2 py-0.5 text-[10px] font-bold text-blue-700 whitespace-nowrap">
                                    {{ ($phase ?? 'all') === 'all' ? 'All Phases' : 'Phase ' . $phase }}
                                </span>
                                @if (!empty($villageId))
                                    @php
                                        $selectedVillage = collect($villages ?? [])->firstWhere('VillageId', $villageId);
                                    @endphp
                                    @if ($selectedVillage)
                                        <span class="inline-flex items-center rounded-md bg-emerald-50 border border-emerald-100 px-2 py-0.5 text-[10px] font-bold text-emerald-700 whitespace-nowrap">
                                            {{ $selectedVillage->VillageName }}
                                        </span>
                                    @endif
                                @endif
                            </div>
                            <p class="mt-0.5 flex flex-wrap items-center gap-1 text-[10.5px] text-slate-500 leading-tight">
                                <a href="{{ url('/district-ceo/dashboard/' . ($phase ?? 'all')) }}" class="hover:text-blue-600 print:hidden">Dashboard</a>
                                <span class="print:hidden">&rsaquo;</span>
                                <span>Applicant, allotment, approval and registry details</span>
                            </p>
                        </div>
                    </div>

                    {{-- Compact Export Buttons --}}
                    <div class="flex flex-wrap shrink-0 items-center gap-1.5 print:hidden">
                        <a href="{{ route('district.dashboard.applicants.excel', request()->query()) }}"
                            class="download-export-link inline-flex h-8 items-center gap-1.5 rounded-lg border border-emerald-200 bg-emerald-50 px-2.5 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-600 hover:text-white whitespace-nowrap">
                            <span class="material-symbols-outlined text-[15px]">description</span>
                            <span>Excel</span>
                        </a>

                        <a href="{{ route('district.dashboard.applicants.csv', request()->query()) }}"
                            class="download-export-link inline-flex h-8 items-center gap-1.5 rounded-lg border border-blue-200 bg-blue-50 px-2.5 text-xs font-semibold text-blue-700 transition hover:bg-blue-600 hover:text-white whitespace-nowrap">
                            <span class="material-symbols-outlined text-[15px]">table_view</span>
                            <span>CSV</span>
                        </a>

                        <a href="{{ route('district.dashboard.applicants.print', $exportFilters) }}" target="_blank"
                            class="inline-flex h-8 items-center gap-1.5 rounded-lg border border-red-200 bg-red-50 px-2.5 text-xs font-semibold text-red-700 transition hover:bg-red-600 hover:text-white whitespace-nowrap">
                            <span class="material-symbols-outlined text-[15px]">picture_as_pdf</span>
                            PDF
                        </a>

                        <div id="exportLoader"
                            class="fixed inset-0 z-[9999] hidden items-center justify-center bg-slate-900/40 backdrop-blur-sm">
                            <div class="flex min-w-[300px] flex-col items-center rounded-2xl bg-white px-8 py-7 shadow-2xl">
                                <div class="h-12 w-12 animate-spin rounded-full border-4 border-slate-200 border-t-indigo-600"></div>
                                <h3 class="mt-4 text-base font-bold text-slate-800">Preparing Download</h3>
                                <p class="mt-1 text-center text-sm text-slate-500">Please wait while your report is being generated.</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Compact Responsive Filters --}}
                <form id="applicantFilterForm" method="GET"
                    action="{{ route('district.dashboard.applicants', ['type' => 'applicants']) }}"
                    class="bg-slate-50/60 px-4 py-2.5 print:hidden">

                    <div class="grid grid-cols-1 items-end gap-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-[minmax(86px,0.7fr)_minmax(115px,1fr)_minmax(115px,1fr)_minmax(90px,0.75fr)_minmax(130px,1.2fr)_minmax(88px,0.7fr)_auto]">

                        {{-- Phase --}}
                        <div class="min-w-0">
                            <label for="phase_filter" class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">
                                Phase
                            </label>
                            <select id="phase_filter" name="phase"
                                class="h-9 w-full rounded-lg border border-slate-300 bg-white px-2.5 pr-8 py-0 text-xs font-medium text-slate-700 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                <option value="all" @selected(($phase ?? 'all') === 'all')>All Phases</option>
                                @foreach ([1, 2, 3] as $phaseOption)
                                    <option value="{{ $phaseOption }}" @selected((string) ($phase ?? 'all') === (string) $phaseOption)>
                                        Phase {{ $phaseOption }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Village --}}
                        <div class="min-w-0">
                            <label for="village_filter" class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">
                                Village
                            </label>
                            <select id="village_filter" name="village_id"
                                class="h-9 w-full rounded-lg border border-slate-300 bg-white px-2.5 pr-8 py-0 text-xs font-medium text-slate-700 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                <option value="">All Villages</option>
                                @foreach ($villages ?? [] as $village)
                                    <option value="{{ $village->VillageId }}" data-phase="{{ $village->phase }}"
                                        @selected((string) ($villageId ?? '') === (string) $village->VillageId)>
                                        {{ $village->VillageName }}
                                        @if (($phase ?? 'all') === 'all')
                                            (Phase {{ $village->phase }})
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Status --}}
                        <div class="min-w-0">
                            <label for="status_filter" class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">
                                Status
                            </label>
                            <select id="status_filter" name="status"
                                class="h-9 w-full rounded-lg border border-slate-300 bg-white px-2.5 pr-8 py-0 text-xs font-medium text-slate-700 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                <option value="all_applicants" @selected(($status ?? 'allotted') === 'all_applicants')>All Applicants</option>
                                <option value="allotted" @selected(($status ?? 'allotted') === 'allotted')>Allotted</option>
                                <option value="approved_paid" @selected(($status ?? '') === 'approved_paid')>Approved &amp; Paid</option>
                                <option value="approved_unpaid" @selected(($status ?? '') === 'approved_unpaid')>Approved &amp; Unpaid</option>
                                <option value="pending" @selected(($status ?? '') === 'pending')>Yet to be Approved</option>
                                <option value="rejected" @selected(($status ?? '') === 'rejected')>Rejected</option>
                                <option value="cancelled" @selected(($status ?? '') === 'cancelled')>Cancelled</option>
                                <option value="registry_allotted" @selected(($status ?? '') === 'registry_allotted')>Registry To Be Done</option>
                                <option value="registry_done" @selected(($status ?? '') === 'registry_done')>Registry Done</option>
                                <option value="registry_pending" @selected(($status ?? '') === 'registry_pending')>Registry Pending</option>
                            </select>
                        </div>

                        {{-- Caste --}}
                        <div class="min-w-0">
                            <label for="caste_filter" class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">
                                Caste
                            </label>
                            <select id="caste_filter" name="caste"
                                class="h-9 w-full rounded-lg border border-slate-300 bg-white px-2.5 pr-8 py-0 text-xs font-medium text-slate-700 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                <option value="">All</option>
                                @foreach (['SC', 'Ghumantu', 'Widow', 'Others'] as $casteOption)
                                    <option value="{{ $casteOption }}" @selected(($caste ?? '') === $casteOption)>
                                        {{ $casteOption }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Search --}}
                        <div class="min-w-0">
                            <label for="search_filter" class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">
                                Search
                            </label>
                            <div class="relative">
                                <span class="material-symbols-outlined pointer-events-none absolute left-2.5 top-1/2 -translate-y-1/2 text-[16px] text-slate-400">
                                    search
                                </span>
                                <input id="search_filter" type="text" name="search" value="{{ $search ?? '' }}"
                                    placeholder="Name, mobile, reg..."
                                    class="h-9 w-full rounded-lg border border-slate-300 bg-white py-0 pl-8 pr-2.5 text-xs text-slate-700 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                            </div>
                        </div>

                        {{-- Per Page --}}
                        <div class="min-w-0">
                            <label for="per_page_filter" class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">
                                Show
                            </label>
                            <select id="per_page_filter" name="per_page"
                                class="h-9 w-full rounded-lg border border-slate-300 bg-white px-2.5 pr-8 py-0 text-xs font-medium text-slate-700 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                @foreach ([25, 50, 100, 200] as $pageSize)
                                    <option value="{{ $pageSize }}" @selected((int) ($perPage ?? 50) === $pageSize)>
                                        {{ $pageSize }} / pg
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Actions --}}
                        <div class="flex items-center gap-1.5 sm:col-span-2 md:col-span-3 lg:col-span-2 xl:col-span-1">
                            <button type="submit"
                                class="inline-flex h-9 flex-1 xl:flex-none items-center justify-center gap-1 rounded-lg bg-blue-600 px-3.5 text-xs font-semibold text-white shadow-sm transition hover:bg-blue-700 whitespace-nowrap">
                                <span class="material-symbols-outlined text-[15px]">filter_alt</span>
                                Apply
                            </button>

                            <a href="{{ route('district.dashboard.report', ['type' => 'applicants', 'phase' => 'all', 'status' => 'allotted']) }}"
                                title="Reset Filters"
                                class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-slate-300 bg-white text-slate-600 transition hover:border-red-300 hover:bg-red-50 hover:text-red-600">
                                <span class="material-symbols-outlined text-[17px]">restart_alt</span>
                            </a>
                        </div>
                    </div>
                </form>
            </section>

            {{-- Status Summary Cards --}}
            @php
                $summaryCards = [
                    [
                        'label' => 'Applicants',
                        'status' => 'all_applicants',
                        'count' => $statusCounts->totalApplicants ?? 0,
                        'icon' => 'groups',
                        'classes' => 'border-slate-200 text-slate-700 bg-white',
                        'icon_classes' => 'bg-slate-100 text-slate-600',
                    ],
                    [
                        'label' => 'Allotted',
                        'status' => 'allotted',
                        'count' => $statusCounts->totalAllotted ?? 0,
                        'icon' => 'home_work',
                        'classes' => 'border-blue-200 text-blue-700 bg-blue-50/40',
                        'icon_classes' => 'bg-blue-100 text-blue-700',
                    ],
                    [
                        'label' => 'Approved & Paid',
                        'status' => 'approved_paid',
                        'count' => $statusCounts->totalApprovedPaid ?? 0,
                        'icon' => 'verified',
                        'classes' => 'border-emerald-200 text-emerald-700 bg-emerald-50/40',
                        'icon_classes' => 'bg-emerald-100 text-emerald-700',
                    ],
                    [
                        'label' => 'Approved & Unpaid',
                        'status' => 'approved_unpaid',
                        'count' => $statusCounts->totalApprovedUnpaid ?? 0,
                        'icon' => 'payments',
                        'classes' => 'border-cyan-200 text-cyan-700 bg-cyan-50/40',
                        'icon_classes' => 'bg-cyan-100 text-cyan-700',
                    ],
                    [
                        'label' => 'Yet to be Approved',
                        'status' => 'pending',
                        'count' => $statusCounts->totalPending ?? 0,
                        'icon' => 'pending_actions',
                        'classes' => 'border-amber-200 text-amber-700 bg-amber-50/40',
                        'icon_classes' => 'bg-amber-100 text-amber-700',
                    ],
                    [
                        'label' => 'Rejected',
                        'status' => 'rejected',
                        'count' => $statusCounts->totalRejected ?? 0,
                        'icon' => 'cancel',
                        'classes' => 'border-rose-200 text-rose-700 bg-rose-50/40',
                        'icon_classes' => 'bg-rose-100 text-rose-700',
                    ],
                    [
                        'label' => 'Cancelled',
                        'status' => 'cancelled',
                        'count' => $statusCounts->totalCancelled ?? 0,
                        'icon' => 'block',
                        'classes' => 'border-slate-300 text-slate-700 bg-slate-50',
                        'icon_classes' => 'bg-slate-200 text-slate-700',
                    ],
                    [
                        'label' => 'Registry To Be Done',
                        'status' => 'registry_allotted',
                        'count' => $statusCounts->totalRegistryAllotted ?? 0,
                        'icon' => 'assignment',
                        'classes' => 'border-indigo-200 text-indigo-700 bg-indigo-50/40',
                        'icon_classes' => 'bg-indigo-100 text-indigo-700',
                    ],
                    [
                        'label' => 'Registry Done',
                        'status' => 'registry_done',
                        'count' => $statusCounts->totalRegistryDone ?? 0,
                        'icon' => 'task_alt',
                        'classes' => 'border-green-200 text-green-700 bg-green-50/40',
                        'icon_classes' => 'bg-green-100 text-green-700',
                    ],
                    [
                        'label' => 'Registry Pending',
                        'status' => 'registry_pending',
                        'count' => $statusCounts->totalRegistryPending ?? 0,
                        'icon' => 'schedule',
                        'classes' => 'border-orange-200 text-orange-700 bg-orange-50/40',
                        'icon_classes' => 'bg-orange-100 text-orange-700',
                    ],
                ];
            @endphp

            <section class="mb-3 grid grid-cols-2 gap-1.5 sm:grid-cols-3 lg:grid-cols-5 2xl:grid-cols-10 print:hidden">
                @foreach ($summaryCards as $card)
                    @php
                        $cardFilters = array_filter(
                            [
                                'phase' => $phase ?? 'all',
                                'village_id' => $villageId ?? null,
                                'status' => $card['status'],
                                'caste' => $caste ?? null,
                                'search' => $search ?? null,
                                'per_page' => $perPage ?? 50,
                            ],
                            static fn($value) => $value !== null && $value !== '',
                        );

                        $isActive = ($status ?? 'allotted') === $card['status'];
                    @endphp

                    <a href="{{ route('district.dashboard.applicants', $cardFilters) }}"
                        class="group flex items-center justify-between gap-2 rounded-lg border px-2.5 py-2 shadow-sm transition hover:-translate-y-0.5 hover:shadow
                            {{ $card['classes'] }}
                            {{ $isActive ? 'ring-2 ring-blue-500 ring-offset-1' : '' }}">
                        <div class="min-w-0">
                            <p class="truncate text-[9px] font-bold uppercase tracking-wide leading-tight">
                                {{ $card['label'] }}
                            </p>
                            <p class="mt-0.5 text-base font-extrabold leading-none tabular-nums">
                                {{ number_format((int) $card['count']) }}
                            </p>
                        </div>

                        <span class="material-symbols-outlined flex h-7 w-7 shrink-0 items-center justify-center rounded-md text-[16px] {{ $card['icon_classes'] }}">
                            {{ $card['icon'] }}
                        </span>
                    </a>
                @endforeach
            </section>

            {{-- Table Meta --}}
            <div class="mb-1.5 flex flex-wrap items-center justify-between gap-2">
                <p class="text-[11px] text-slate-600">
                    Showing
                    <span class="font-semibold text-slate-900 tabular-nums">{{ number_format($applicants->firstItem() ?? 0) }}</span>
                    to
                    <span class="font-semibold text-slate-900 tabular-nums">{{ number_format($applicants->lastItem() ?? 0) }}</span>
                    of
                    <span class="font-semibold text-slate-900 tabular-nums">{{ number_format($applicants->total() ?? 0) }}</span>
                    applicants
                </p>
            </div>

            {{-- Compact Applicant Table (All data preserved, ~50% tighter width) --}}
            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm print:border-0 print:shadow-none">

                <div class="overflow-x-auto">
                    <table id="applicantReportTable" class="w-full table-fixed border-collapse text-[10.5px]">
                        <thead class="bg-gradient-to-r from-slate-900 to-slate-800 text-[9px] font-bold uppercase tracking-wide text-white">
                            <tr>
                                <th class="w-[3.5%] border-r border-slate-700/60 px-1 py-2 text-center">#</th>
                                <th class="w-[11.5%] border-r border-slate-700/60 px-2 py-2 text-left leading-tight">
                                    <div class="flex flex-col gap-0.5">
                                        <span class="text-white">Reg. No.</span>
                                        <span class="text-slate-300">Date</span>
                                    </div>
                                </th>
                                <th class="w-[14%] border-r border-slate-700/60 px-2 py-2 text-left leading-tight">
                                    <div class="flex flex-col gap-0.5">
                                        <span class="text-blue-300">Applicant</span>
                                        <span class="text-slate-300">Guardian</span>
                                    </div>
                                </th>
                                <th class="w-[8.5%] border-r border-slate-700/60 px-1.5 py-2 text-left leading-tight">
                                    <div class="flex flex-col gap-0.5">
                                        <span class="text-cyan-300">Gender</span>
                                        <span class="text-indigo-300">Caste</span>
                                    </div>
                                </th>
                                <th class="w-[11.5%] border-r border-slate-700/60 px-2 py-2 text-left leading-tight">
                                    <div class="flex flex-col gap-0.5">
                                        <span class="text-sky-300">Mobile</span>
                                        <span class="text-violet-300">PPP ID</span>
                                    </div>
                                </th>
                                <th class="w-[12%] border-r border-slate-700/60 px-2 py-2 text-left leading-tight">
                                    <div class="flex flex-col gap-0.5">
                                        <span class="text-teal-300">Village</span>
                                        <span class="text-indigo-300">Phase &middot; Plot</span>
                                    </div>
                                </th>
                                <th class="w-[12%] border-r border-slate-700/60 px-1.5 py-2 text-center leading-tight">
                                    <div class="flex flex-col items-center gap-0.5">
                                        <span class="text-emerald-300">Status</span>
                                        <span class="text-amber-300">Allotment</span>
                                    </div>
                                </th>
                                <th class="w-[11%] border-r border-slate-700/60 px-1.5 py-2 text-center leading-tight">
                                    <div class="flex flex-col items-center gap-0.5">
                                        <span class="text-emerald-300">Payment</span>
                                        <span class="text-orange-300">Registry</span>
                                    </div>
                                </th>
                                <th class="w-[16%] px-2 py-2 text-left leading-tight">
                                    <div class="flex flex-col gap-0.5">
                                        <span class="text-rose-300">Remarks</span>
                                        <span class="text-slate-300">Address</span>
                                    </div>
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @forelse ($applicants as $applicant)
                                @php
                                    $applicantStatus = $applicant->ApplicantStatus ?? 'Yet to be Approved';

                                    $statusClass = match ($applicantStatus) {
                                        'Approved & Paid' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                                        'Approved & Unpaid' => 'bg-cyan-50 text-cyan-700 border border-cyan-200',
                                        'Rejected' => 'bg-red-50 text-red-700 border border-red-200',
                                        'Cancelled' => 'bg-slate-100 text-slate-700 border border-slate-200',
                                        default => 'bg-amber-50 text-amber-700 border border-amber-200',
                                    };

                                    $registryStatus = $applicant->RegistryStatus ?? 'Not Applicable';

                                    $registryClass = match ($registryStatus) {
                                        'Registry Done' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                                        'Registry Pending' => 'bg-orange-50 text-orange-700 border border-orange-200',
                                        default => 'bg-slate-100 text-slate-500 border border-slate-200',
                                    };

                                    $paymentStatus =
                                        (int) ($applicant->IsPaid ?? 0) === 1
                                            ? 'Paid'
                                            : ((int) ($applicant->IsApproved ?? 0) === 1
                                                ? 'Unpaid'
                                                : 'N/A');

                                    $paymentClass = match ($paymentStatus) {
                                        'Paid' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                                        'Unpaid' => 'bg-amber-50 text-amber-700 border border-amber-200',
                                        default => 'bg-slate-100 text-slate-500 border border-slate-200',
                                    };

                                    $normalizedCaste = in_array(strtolower(trim((string) $applicant->Caste)), ['sc', 'ghumantu', 'widow'], true)
                                        ? ucfirst(strtolower(trim((string) $applicant->Caste)))
                                        : 'Others';
                                @endphp

                                <tr class="bg-white transition hover:bg-blue-50/45 align-top">
                                    <td class="border-r border-slate-100 px-1 py-1.5 text-center text-slate-500 tabular-nums">
                                        {{ ($applicants->firstItem() ?? 1) + $loop->index }}
                                    </td>

                                    <td class="border-r border-slate-100 px-2 py-1.5 overflow-hidden">
                                        <p class="font-semibold text-slate-800 leading-tight break-words">{{ $applicant->RegistrationNo ?: '—' }}</p>
                                        <p class="mt-0.5 text-[9.5px] text-slate-400 leading-tight tabular-nums">
                                            {{ !empty($applicant->CreatedDate) ? \Carbon\Carbon::parse($applicant->CreatedDate)->format('d-m-Y') : '—' }}
                                        </p>
                                    </td>

                                    <td class="border-r border-slate-100 px-2 py-1.5 overflow-hidden">
                                        <p class="font-semibold text-slate-900 leading-tight break-words">{{ $applicant->OwnerName ?: '—' }}</p>
                                        <p class="mt-0.5 text-[9.5px] text-slate-500 leading-tight break-words">
                                            {{ $applicant->Relation ? $applicant->Relation . ': ' : '' }}{{ $applicant->FatherHusbandName ?: '—' }}
                                        </p>
                                    </td>

                                    <td class="border-r border-slate-100 px-1.5 py-1.5 overflow-hidden">
                                        <p class="text-[10px] text-slate-700 leading-tight">{{ $applicant->Gender ?: '—' }}</p>
                                        <span class="mt-0.5 inline-flex rounded-full bg-slate-100 px-1.5 py-0.5 text-[9px] font-semibold text-slate-700 leading-none">
                                            {{ $normalizedCaste }}
                                        </span>
                                    </td>

                                    <td class="border-r border-slate-100 px-2 py-1.5 tabular-nums overflow-hidden">
                                        <p class="font-semibold text-slate-800 leading-tight break-all">{{ $applicant->MobileNo ?: '—' }}</p>
                                        <p class="mt-0.5 text-[9px] text-slate-500 leading-tight break-all">
                                            {{ $applicant->PPPId ?: '—' }}
                                            @if ($applicant->MemberId)
                                                <br>M: {{ $applicant->MemberId }}
                                            @endif
                                        </p>
                                    </td>

                                    <td class="border-r border-slate-100 px-2 py-1.5 overflow-hidden">
                                        <p class="font-semibold text-slate-800 leading-tight break-words">{{ $applicant->VillageName ?: '—' }}</p>
                                        <p class="mt-0.5 flex flex-wrap items-center gap-x-1 text-[9px] leading-tight">
                                            <span class="font-semibold text-blue-700">{{ $applicant->Phase ? 'Ph ' . $applicant->Phase : '—' }}</span>
                                            <span class="text-slate-300">|</span>
                                            <span class="font-bold text-indigo-700 break-all">{{ $applicant->FlatNo ?: '—' }}</span>
                                        </p>
                                    </td>

                                    <td class="border-r border-slate-100 px-1.5 py-1.5 text-center overflow-hidden">
                                        <span class="inline-flex max-w-full rounded-full px-1.5 py-0.5 text-[9px] font-semibold leading-tight {{ $statusClass }}">
                                            {{ $applicantStatus }}
                                        </span>
                                        <p class="mt-0.5 text-[9px] text-slate-500 leading-tight">
                                            {{ $applicant->AllotmentStatus ?? 'Not Allotted' }}
                                        </p>
                                    </td>

                                    <td class="border-r border-slate-100 px-1.5 py-1.5 text-center overflow-hidden">
                                        <div class="flex flex-col items-center gap-0.5">
                                            <span class="inline-flex rounded-full px-1.5 py-0.5 text-[8.5px] font-semibold leading-none {{ $paymentClass }}">
                                                Pay: {{ $paymentStatus }}
                                            </span>
                                            <span class="inline-flex rounded-full px-1.5 py-0.5 text-[8.5px] font-semibold leading-tight {{ $registryClass }}">
                                                {{ $registryStatus === 'Not Applicable' ? 'Reg: N/A' : $registryStatus }}
                                            </span>
                                            @if ($registryStatus === 'Registry Done')
                                                @if (!empty($applicant->RegistaryNumber))
                                                    <div class="text-[8.5px] font-bold text-slate-700 leading-tight break-all">
                                                        #{{ $applicant->RegistaryNumber }}
                                                    </div>
                                                @endif
                                                @if (!empty($applicant->RegistaryDate))
                                                    <div class="text-[8px] text-slate-500 leading-tight tabular-nums">
                                                        {{ \Carbon\Carbon::parse($applicant->RegistaryDate)->format('d-m-Y') }}
                                                    </div>
                                                @endif
                                            @endif
                                        </div>
                                    </td>

                                    <td class="px-2 py-1.5 text-[9.5px] leading-snug text-slate-600 overflow-hidden">
                                        @if (!empty($applicant->Remarks))
                                            <div class="line-clamp-1" title="{{ $applicant->Remarks }}">
                                                <span class="font-semibold text-slate-500">R:</span> {{ $applicant->Remarks }}
                                            </div>
                                        @endif
                                        @if (!empty($applicant->DCRemarks))
                                            <div class="line-clamp-1 text-slate-700" title="{{ $applicant->DCRemarks }}">
                                                <span class="font-semibold text-slate-500">DC:</span> {{ $applicant->DCRemarks }}
                                            </div>
                                        @endif
                                        <div class="line-clamp-2 text-slate-500 break-words" title="{{ $applicant->OwnerAddress }}">
                                            {{ $applicant->OwnerAddress ?: '—' }}
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="px-6 py-10 text-center">
                                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100">
                                            <span class="material-symbols-outlined text-[24px] text-slate-400">person_search</span>
                                        </div>
                                        <h3 class="mt-2.5 text-xs font-semibold text-slate-800">No applicants found</h3>
                                        <p class="mt-0.5 text-[11px] text-slate-500">Try changing the selected filters.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($applicants->hasPages())
                    <div class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 bg-slate-50/60 px-4 py-2 print:hidden">
                        <p class="text-[11px] text-slate-500"></p>
                        <div class="overflow-x-auto">
                            {{ $applicants->onEachSide(1)->links('pagination::tailwind') }}
                        </div>
                    </div>
                @endif

            </section>

        </div>

    </main>

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const phaseFilter = document.getElementById('phase_filter');
            const villageFilter = document.getElementById('village_filter');

            if (!phaseFilter || !villageFilter) {
                return;
            }

            phaseFilter.addEventListener('change', function() {
                villageFilter.value = '';
            });
        });

        function printApplicantReport() {
            window.print();
        }
    </script>
@endpush

@push('styles')
    <style>
        @media print {

            aside,
            header,
            nav,
            form,
            button,
            .print\:hidden {
                display: none !important;
            }

            body {
                background: #ffffff !important;
            }

            main {
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                background: #ffffff !important;
            }

            section {
                border: 0 !important;
                box-shadow: none !important;
            }

            #applicantReportTable {
                width: 100% !important;
                min-width: 100% !important;
                font-size: 7px !important;
            }

            #applicantReportTable thead {
                display: table-header-group;
            }

            #applicantReportTable tr {
                page-break-inside: avoid;
            }

            #applicantReportTable th,
            #applicantReportTable td {
                padding: 3px !important;
                white-space: normal !important;
            }

            @page {
                size: A3 landscape;
                margin: 8mm;
            }
        }
    </style>
@endpush
