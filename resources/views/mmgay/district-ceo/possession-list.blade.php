@extends('layouts.mmgayCEOAuth')

@section('title', 'Possession Applications')

@section('content')
    <main class="mt-[68px] min-h-screen bg-slate-50 p-3 lg:ml-[230px] lg:w-[calc(100%-230px)] lg:p-4">

        @php
            $commonParams = array_filter(
                [
                    'phase' => $phase ?? 'all',
                    'village_id' => $villageId ?? null,
                ],
                static fn($value) => $value !== null && $value !== '',
            );

            $cards = [
                [
                    'filter' => 'all',
                    'label' => 'Total Eligible',
                    'count' => $counts['all'] ?? 0,
                    'icon' => 'groups',
                    'text' => 'text-slate-800',
                    'iconBox' => 'bg-slate-100 text-slate-600',
                    'accent' => 'border-l-slate-500',
                ],
                [
                    'filter' => 'schedule_pending',
                    'label' => 'Schedule Pending',
                    'count' => $counts['schedule_pending'] ?? 0,
                    'icon' => 'pending_actions',
                    'text' => 'text-blue-700',
                    'iconBox' => 'bg-blue-50 text-blue-600',
                    'accent' => 'border-l-blue-500',
                ],
                [
                    'filter' => 'awaiting_citizen',
                    'label' => 'Citizen Pending',
                    'count' => $counts['awaiting_citizen'] ?? 0,
                    'icon' => 'contact_support',
                    'text' => 'text-orange-700',
                    'iconBox' => 'bg-orange-50 text-orange-600',
                    'accent' => 'border-l-orange-500',
                ],
                [
                    'filter' => 'field_visit_pending',
                    'label' => 'Site Visit Pending',
                    'count' => $counts['field_visit_pending'] ?? 0,
                    'icon' => 'location_on',
                    'text' => 'text-indigo-700',
                    'iconBox' => 'bg-indigo-50 text-indigo-600',
                    'accent' => 'border-l-indigo-500',
                ],
                [
                    'filter' => 'possession_pending',
                    'label' => 'Doc Verification',
                    'count' => $counts['possession_pending'] ?? 0,
                    'icon' => 'description',
                    'text' => 'text-amber-700',
                    'iconBox' => 'bg-amber-50 text-amber-600',
                    'accent' => 'border-l-amber-500',
                ],
                [
                    'filter' => 'verified',
                    'label' => 'Possession Given',
                    'count' => $counts['verified'] ?? 0,
                    'icon' => 'verified',
                    'text' => 'text-emerald-700',
                    'iconBox' => 'bg-emerald-50 text-emerald-600',
                    'accent' => 'border-l-emerald-500',
                ],
            ];

            $exportParams = array_filter(
                [
                    'filter' => $filter,
                    'phase' => $phase,
                    'village_id' => $villageId,
                ],
                static fn($value) => $value !== null && $value !== '',
            );

            $printParams = array_merge($exportParams, [
                'print' => 1,
                'per_page' => 200,
            ]);
        @endphp

        <div class="space-y-3">

            {{-- Combined Compact Header + Filters Card --}}
            <section class="no-print overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-4 py-2.5">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                            <span class="material-symbols-outlined text-[18px]">key</span>
                        </div>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <h1 class="text-base font-bold text-slate-800 leading-tight">
                                    Possession Applications
                                </h1>
                                <span class="inline-flex items-center rounded-md border border-blue-100 bg-blue-50 px-2 py-0.5 text-[10px] font-bold text-blue-700 whitespace-nowrap">
                                    {{ $filterLabels[$filter] ?? 'Total Eligible' }}
                                </span>
                                <span class="inline-flex items-center rounded-md bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-600 whitespace-nowrap">
                                    {{ $phase === 'all' ? 'All Phases' : 'Phase ' . $phase }}
                                </span>
                                @if ($villageId)
                                    <span class="inline-flex items-center rounded-md bg-indigo-50 px-2 py-0.5 text-[10px] font-semibold text-indigo-700 whitespace-nowrap">
                                        {{ optional($villages->firstWhere('VillageId', $villageId))->VillageName ?? 'Selected Village' }}
                                    </span>
                                @endif
                            </div>
                            <p class="mt-0.5 text-[10.5px] text-slate-500 leading-tight">
                                Only Registry Matched beneficiaries included in &ldquo;Possession to be given&rdquo; are shown.
                            </p>
                        </div>
                    </div>

                    <div class="flex shrink-0 flex-wrap items-center gap-1.5">
                        <a href="{{ route('district.dashboard', ['phase' => $phase, 'village_id' => $villageId]) }}"
                            class="inline-flex h-8 items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 text-xs font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 whitespace-nowrap">
                            <span class="material-symbols-outlined text-[15px]">arrow_back</span>
                            Dashboard
                        </a>

                        <a href="{{ route('district.possession.export.csv', $exportParams) }}"
                            class="inline-flex h-8 items-center gap-1 rounded-lg bg-emerald-600 px-3 text-xs font-semibold text-white shadow-sm transition hover:bg-emerald-700 whitespace-nowrap">
                            <span class="material-symbols-outlined text-[15px]">download</span>
                            CSV
                        </a>

                        <a href="{{ route('district.possession.list', array_merge(['filter' => $filter], $printParams)) }}"
                            target="_blank"
                            class="inline-flex h-8 items-center gap-1 rounded-lg bg-slate-800 px-3 text-xs font-semibold text-white shadow-sm transition hover:bg-slate-900 whitespace-nowrap">
                            <span class="material-symbols-outlined text-[15px]">print</span>
                            Print
                        </a>
                    </div>
                </div>

                <form method="GET" action="{{ route('district.possession.list', ['filter' => $filter]) }}"
                    class="bg-slate-50/60 px-4 py-2.5">
                    <div class="grid grid-cols-1 items-end gap-2 sm:grid-cols-2 lg:grid-cols-[minmax(120px,0.85fr)_minmax(180px,1.5fr)_minmax(100px,0.6fr)_auto]">

                        {{-- Phase --}}
                        <div class="min-w-0">
                            <label for="possessionPhase" class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">
                                Phase
                            </label>
                            <div class="relative">
                                <span class="material-symbols-outlined pointer-events-none absolute left-2.5 top-1/2 -translate-y-1/2 text-[16px] text-slate-400">
                                    layers
                                </span>
                                <select id="possessionPhase" name="phase"
                                    class="h-9 w-full appearance-none rounded-lg border border-slate-300 bg-white pl-8 pr-8 py-0 text-xs font-medium text-slate-700 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                    <option value="all" {{ $phase === 'all' ? 'selected' : '' }}>All Phases</option>
                                    <option value="1" {{ (string) $phase === '1' ? 'selected' : '' }}>Phase 1</option>
                                    <option value="2" {{ (string) $phase === '2' ? 'selected' : '' }}>Phase 2</option>
                                    <option value="3" {{ (string) $phase === '3' ? 'selected' : '' }}>Phase 3</option>
                                </select>
                                <span class="material-symbols-outlined pointer-events-none absolute right-2 top-1/2 -translate-y-1/2 text-[16px] text-slate-400">
                                    expand_more
                                </span>
                            </div>
                        </div>

                        {{-- Village --}}
                        <div class="min-w-0">
                            <label for="possessionVillage" class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">
                                Village
                            </label>
                            <div class="relative">
                                <span class="material-symbols-outlined pointer-events-none absolute left-2.5 top-1/2 -translate-y-1/2 text-[16px] text-slate-400">
                                    holiday_village
                                </span>
                                <select id="possessionVillage" name="village_id"
                                    class="h-9 w-full appearance-none rounded-lg border border-slate-300 bg-white pl-8 pr-8 py-0 text-xs font-medium text-slate-700 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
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
                                <span class="material-symbols-outlined pointer-events-none absolute right-2 top-1/2 -translate-y-1/2 text-[16px] text-slate-400">
                                    expand_more
                                </span>
                            </div>
                        </div>

                        {{-- Per Page --}}
                        <div class="min-w-0">
                            <label for="possessionPerPage" class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">
                                Per Page
                            </label>
                            <div class="relative">
                                <select id="possessionPerPage" name="per_page"
                                    class="h-9 w-full appearance-none rounded-lg border border-slate-300 bg-white px-2.5 pr-8 py-0 text-xs font-medium text-slate-700 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                    @foreach ([20, 50, 100, 200] as $pageSize)
                                        <option value="{{ $pageSize }}" {{ (int) $perPage === $pageSize ? 'selected' : '' }}>
                                            {{ $pageSize }} / pg
                                        </option>
                                    @endforeach
                                </select>
                                <span class="material-symbols-outlined pointer-events-none absolute right-2 top-1/2 -translate-y-1/2 text-[16px] text-slate-400">
                                    expand_more
                                </span>
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="flex items-center gap-1.5 sm:col-span-2 lg:col-span-1">
                            <button type="submit"
                                class="inline-flex h-9 flex-1 lg:flex-none items-center justify-center gap-1 rounded-lg bg-blue-600 px-4 text-xs font-semibold text-white shadow-sm transition hover:bg-blue-700 whitespace-nowrap">
                                <span class="material-symbols-outlined text-[16px]">filter_alt</span>
                                Apply
                            </button>

                            <a href="{{ route('district.possession.list', ['filter' => $filter, 'phase' => 'all']) }}"
                                title="Reset Filters"
                                class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-slate-300 bg-white text-slate-600 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600">
                                <span class="material-symbols-outlined text-[17px]">restart_alt</span>
                            </a>
                        </div>
                    </div>
                </form>
            </section>

            {{-- Compact 6-Up Summary KPI Strip --}}
            <section class="grid grid-cols-2 gap-2 sm:grid-cols-3 xl:grid-cols-6">
                @foreach ($cards as $card)
                    <a href="{{ route('district.possession.list', array_merge(['filter' => $card['filter']], $commonParams)) }}"
                        class="flex items-center justify-between gap-2 rounded-xl border border-l-[3px] bg-white px-3 py-2.5 shadow-sm transition hover:-translate-y-0.5 hover:shadow
                            {{ $card['accent'] }}
                            {{ $filter === $card['filter'] ? 'border-blue-500 ring-1 ring-blue-200 bg-blue-50/30' : 'border-slate-200' }}">
                        <div class="min-w-0">
                            <p class="truncate text-[9.5px] font-bold uppercase tracking-wide text-slate-500">
                                {{ $card['label'] }}
                            </p>
                            <p class="mt-0.5 text-lg font-extrabold leading-none tabular-nums {{ $card['text'] }}">
                                {{ number_format($card['count']) }}
                            </p>
                        </div>

                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg {{ $card['iconBox'] }}">
                            <span class="material-symbols-outlined text-[18px]">{{ $card['icon'] }}</span>
                        </div>
                    </a>
                @endforeach
            </section>

            {{-- Compact Table Card --}}
            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[820px] text-[11px]">
                        <thead class="bg-gradient-to-r from-slate-900 to-slate-800 text-[9.5px] font-bold uppercase tracking-wide text-white">
                            <tr>
                                <th class="w-10 px-2.5 py-2 text-center">#</th>
                                <th class="px-2.5 py-2 text-left leading-tight">
                                    <div class="flex flex-col gap-0.5">
                                        <span class="text-white">Applicant</span>
                                        <span class="text-sky-300">Mobile</span>
                                    </div>
                                </th>
                                <th class="px-2.5 py-2 text-left leading-tight">
                                    <div class="flex flex-col gap-0.5">
                                        <span class="text-blue-300">Application No.</span>
                                        <span class="text-slate-300">Owner ID</span>
                                    </div>
                                </th>
                                <th class="px-2.5 py-2 text-left text-emerald-300 whitespace-nowrap">Registry No.</th>
                                <th class="px-2.5 py-2 text-left leading-tight">
                                    <div class="flex flex-col gap-0.5">
                                        <span class="text-teal-300">Village</span>
                                        <span class="text-violet-300">Phase</span>
                                    </div>
                                </th>
                                <th class="px-2.5 py-2 text-center text-amber-300 whitespace-nowrap">Status</th>
                                <th class="px-2.5 py-2 text-left leading-tight">
                                    <div class="flex flex-col gap-0.5">
                                        <span class="text-orange-300">Visit</span>
                                        <span class="text-slate-300">Meeting</span>
                                    </div>
                                </th>
                                <th class="w-24 px-2.5 py-2 text-center whitespace-nowrap">Action</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @forelse ($applications as $application)
                                @php
                                    $physicalStatus = trim((string) ($application->physical_possession_status ?? ''));

                                    $statusClass = match (strtolower($physicalStatus)) {
                                        'verified' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                                        'visit scheduled' => 'bg-orange-50 text-orange-700 border border-orange-200',
                                        'slot selected' => 'bg-indigo-50 text-indigo-700 border border-indigo-200',
                                        default => 'bg-slate-100 text-slate-700 border border-slate-200',
                                    };
                                @endphp

                                <tr class="transition hover:bg-blue-50/50">
                                    <td class="whitespace-nowrap px-2.5 py-2 text-center text-slate-500 tabular-nums">
                                        {{ $applications->firstItem() + $loop->index }}
                                    </td>

                                    <td class="px-2.5 py-2 whitespace-nowrap">
                                        <p class="font-bold text-slate-800 leading-tight">{{ $application->OwnerName ?? '-' }}</p>
                                        <p class="mt-0.5 text-[10px] text-slate-500 leading-tight tabular-nums">{{ $application->MobileNo ?? '-' }}</p>
                                    </td>

                                    <td class="px-2.5 py-2 whitespace-nowrap">
                                        <p class="font-semibold text-slate-700 leading-tight">{{ $application->application_number ?? 'Not Created' }}</p>
                                        <p class="mt-0.5 text-[10px] text-slate-400 leading-tight tabular-nums">ID: {{ $application->OwnerId }}</p>
                                    </td>

                                    <td class="px-2.5 py-2 whitespace-nowrap">
                                        <span class="font-semibold text-slate-700">{{ $application->RegistaryNumber ?? '-' }}</span>
                                    </td>

                                    <td class="px-2.5 py-2 whitespace-nowrap">
                                        <p class="font-semibold text-slate-800 leading-tight">{{ $application->VillageName ?? '-' }}</p>
                                        <span class="mt-0.5 inline-flex rounded bg-violet-50 px-1.5 py-0.5 text-[9.5px] font-semibold text-violet-700 leading-none">
                                            Phase {{ $application->Phase ?? '-' }}
                                        </span>
                                    </td>

                                    <td class="px-2.5 py-2 text-center whitespace-nowrap">
                                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-[10px] font-bold whitespace-nowrap {{ $statusClass }}">
                                            {{ $physicalStatus !== '' ? $physicalStatus : 'Schedule Pending' }}
                                        </span>
                                    </td>

                                    <td class="px-2.5 py-2 text-[10.5px] text-slate-600 whitespace-nowrap tabular-nums">
                                        {{ $application->meeting_slot ?? ($application->citizen_visit_date ?? ($application->possession_date ?? '-')) }}
                                    </td>

                                    <td class="whitespace-nowrap px-2.5 py-2 text-center">
                                        @if ($application->secure_id)
                                            <a href="{{ route('district.possession.show', $application->secure_id) }}"
                                                class="inline-flex h-7 items-center gap-1 rounded-lg bg-blue-600 px-2.5 text-[10.5px] font-semibold text-white transition hover:bg-blue-700">
                                                <span class="material-symbols-outlined text-[14px]">visibility</span>
                                                View
                                            </a>
                                        @else
                                            <span class="text-[10px] font-semibold text-slate-400">Not Scheduled</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-10 text-center text-xs text-slate-500">
                                        No possession applications found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($applications->hasPages())
                    <div class="no-print flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 bg-slate-50/60 px-4 py-2">
                        <p class="text-[11px] text-slate-600">
                            Showing
                            <span class="font-bold text-slate-800 tabular-nums">{{ $applications->firstItem() ?? 0 }}</span>
                            to
                            <span class="font-bold text-slate-800 tabular-nums">{{ $applications->lastItem() ?? 0 }}</span>
                            of
                            <span class="font-bold text-slate-800 tabular-nums">{{ number_format($applications->total()) }}</span>
                            results
                        </p>

                        <nav class="flex flex-wrap items-center gap-1" aria-label="Pagination">
                            @if ($applications->onFirstPage())
                                <span class="inline-flex h-7 items-center gap-0.5 rounded-lg border border-slate-200 bg-slate-100 px-2 text-[11px] font-semibold text-slate-400">
                                    <span class="material-symbols-outlined text-[15px]">chevron_left</span>
                                    Prev
                                </span>
                            @else
                                <a href="{{ $applications->previousPageUrl() }}"
                                    class="inline-flex h-7 items-center gap-0.5 rounded-lg border border-slate-300 bg-white px-2 text-[11px] font-semibold text-slate-700 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-700">
                                    <span class="material-symbols-outlined text-[15px]">chevron_left</span>
                                    Prev
                                </a>
                            @endif

                            @php
                                $currentPage = $applications->currentPage();
                                $lastPage = $applications->lastPage();
                                $startPage = max(1, $currentPage - 2);
                                $endPage = min($lastPage, $currentPage + 2);
                            @endphp

                            @if ($startPage > 1)
                                <a href="{{ $applications->url(1) }}"
                                    class="inline-flex h-7 min-w-7 items-center justify-center rounded-lg border border-slate-300 bg-white px-2 text-[11px] font-semibold text-slate-700 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-700 tabular-nums">
                                    1
                                </a>
                                @if ($startPage > 2)
                                    <span class="inline-flex h-7 min-w-5 items-center justify-center text-[11px] font-semibold text-slate-400">...</span>
                                @endif
                            @endif

                            @for ($page = $startPage; $page <= $endPage; $page++)
                                @if ($page === $currentPage)
                                    <span class="inline-flex h-7 min-w-7 items-center justify-center rounded-lg border border-blue-600 bg-blue-600 px-2 text-[11px] font-bold text-white shadow-sm tabular-nums" aria-current="page">
                                        {{ $page }}
                                    </span>
                                @else
                                    <a href="{{ $applications->url($page) }}"
                                        class="inline-flex h-7 min-w-7 items-center justify-center rounded-lg border border-slate-300 bg-white px-2 text-[11px] font-semibold text-slate-700 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-700 tabular-nums">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endfor

                            @if ($endPage < $lastPage)
                                @if ($endPage < $lastPage - 1)
                                    <span class="inline-flex h-7 min-w-5 items-center justify-center text-[11px] font-semibold text-slate-400">...</span>
                                @endif
                                <a href="{{ $applications->url($lastPage) }}"
                                    class="inline-flex h-7 min-w-7 items-center justify-center rounded-lg border border-slate-300 bg-white px-2 text-[11px] font-semibold text-slate-700 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-700 tabular-nums">
                                    {{ $lastPage }}
                                </a>
                            @endif

                            @if ($applications->hasMorePages())
                                <a href="{{ $applications->nextPageUrl() }}"
                                    class="inline-flex h-7 items-center gap-0.5 rounded-lg border border-slate-300 bg-white px-2 text-[11px] font-semibold text-slate-700 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-700">
                                    Next
                                    <span class="material-symbols-outlined text-[15px]">chevron_right</span>
                                </a>
                            @else
                                <span class="inline-flex h-7 items-center gap-0.5 rounded-lg border border-slate-200 bg-slate-100 px-2 text-[11px] font-semibold text-slate-400">
                                    Next
                                    <span class="material-symbols-outlined text-[15px]">chevron_right</span>
                                </span>
                            @endif
                        </nav>
                    </div>
                @endif
            </section>
        </div>
    </main>

    @if ($isPrint)
        <script>
            window.addEventListener('load', function() {
                setTimeout(function() {
                    window.print();
                }, 400);
            });
        </script>
    @endif

    <style>
        @media print {

            header,
            aside,
            nav,
            .no-print {
                display: none !important;
            }

            body {
                background: #ffffff !important;
            }

            main {
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
            }

            table {
                width: 100% !important;
                font-size: 11px !important;
            }

            thead {
                display: table-header-group;
            }

            tr {
                break-inside: avoid;
            }

            a {
                color: inherit !important;
                text-decoration: none !important;
            }
        }
    </style>
@endsection
