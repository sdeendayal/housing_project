@extends('layouts.mmsayDepartmentAuth')
@section('title', 'Physical Possession Not Eligible')

@section('content')
@php
    $filters = [
        'search' => request('search', ''),
        'district_id' => request('district_id'),
        'city_id' => request('city_id'),
        'sector_id' => request('sector_id'),
    ];
@endphp
<main class="ml-52 min-h-screen bg-slate-50 px-3 sm:px-4 pb-4 pt-[72px]">
    <div class="mx-auto max-w-[1800px] space-y-2.5">
        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-3.5 py-2.5">
                <div class="flex flex-wrap items-center gap-2 min-w-0">
                    @php
                        $ppSummary = $possessionEligibility ?? \App\Services\PossessionEligibilityService::summary();
                    @endphp
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-rose-50 text-rose-600">
                        <span class="material-symbols-outlined text-[18px]">person_cancel</span>
                    </span>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 class="text-base font-bold text-slate-900 leading-tight">Physical Possession Not Eligible</h1>
                            <span class="inline-flex items-center gap-1 rounded-md border border-slate-200 bg-slate-50 px-2 py-0.5 text-[10px] font-medium text-slate-500">
                                <strong class="font-bold text-slate-700">{{ number_format($applications->total()) }}</strong> records
                            </span>
                        </div>
                        {{-- <p class="mt-0.5 text-xs text-slate-500">
                            Candidates with total received amount below {{ $ppSummary['formatted_amount'] }} (₹{{ number_format($ppSummary['initial_deposit']) }} + {{ $ppSummary['months'] }} months × ₹{{ number_format($ppSummary['monthly_amount']) }}, Oct 2024 – {{ $ppSummary['cutoff_label'] }})
                        </p> --}}
                    </div>
                </div>

                <div class="flex shrink-0 items-center gap-1.5">
                    <a href="{{ route('physical.possession.not-eligible.csv', request()->query()) }}"
                        class="inline-flex h-8 items-center gap-1.5 rounded-lg bg-emerald-600 px-3 text-[11px] font-semibold text-white hover:bg-emerald-700 whitespace-nowrap">
                        <span class="material-symbols-outlined text-[15px]">download</span>
                        Excel CSV
                    </a>
                    <a href="{{ route('physical.possession.not-eligible.print', request()->query()) }}" target="_blank"
                        class="inline-flex h-8 items-center gap-1.5 rounded-lg bg-slate-800 px-3 text-[11px] font-semibold text-white hover:bg-slate-900 whitespace-nowrap">
                        <span class="material-symbols-outlined text-[15px]">print</span>
                        Print
                    </a>
                </div>
            </div>

            <form method="GET" action="{{ route('physical.possession.not-eligible') }}"
                class="grid grid-cols-1 gap-2 bg-slate-50/50 px-3.5 py-2.5 sm:grid-cols-2 lg:grid-cols-[minmax(190px,1.5fr)_minmax(0,1fr)_minmax(0,1fr)_minmax(0,1fr)_auto]">

                <input type="search" name="search" value="{{ $filters['search'] }}"
                    placeholder="Asset, applicant, mobile..."
                    class="h-8 rounded-lg border border-slate-200 bg-white px-2.5 text-[11px] outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100">

                <select name="district_id" id="district_id"
                    onchange="document.getElementById('city_id').value=''; document.getElementById('sector_id').value=''; this.form.submit();"
                    class="h-8 rounded-lg border border-slate-200 bg-white px-2.5 text-[11px] outline-none focus:border-indigo-400">
                    <option value="">All Districts</option>
                    @foreach ($districts as $district)
                        <option value="{{ $district->DistrictId }}" @selected($filters['district_id'] == $district->DistrictId)>
                            {{ $district->DistrictName }}
                        </option>
                    @endforeach
                </select>

                <select name="city_id" id="city_id"
                    onchange="document.getElementById('sector_id').value=''; this.form.submit();"
                    @disabled(!$filters['district_id'])
                    class="h-8 rounded-lg border border-slate-200 bg-white px-2.5 text-[11px] outline-none focus:border-indigo-400 disabled:cursor-not-allowed disabled:bg-slate-100 disabled:text-slate-400">
                    <option value="">
                        {{ $filters['district_id'] ? 'All Cities' : 'Select district first' }}
                    </option>
                    @foreach ($cities as $city)
                        <option value="{{ $city->CityId }}" @selected($filters['city_id'] == $city->CityId)>
                            {{ $city->CityName }}
                        </option>
                    @endforeach
                </select>

                <select name="sector_id" id="sector_id"
                    @disabled(!$filters['city_id'])
                    class="h-8 rounded-lg border border-slate-200 bg-white px-2.5 text-[11px] outline-none focus:border-indigo-400 disabled:cursor-not-allowed disabled:bg-slate-100 disabled:text-slate-400">
                    <option value="">
                        {{ $filters['city_id'] ? 'All Villages / Sectors' : 'Select city first' }}
                    </option>
                    @foreach ($sectors as $sector)
                        <option value="{{ $sector->SectorId }}" @selected($filters['sector_id'] == $sector->SectorId)>
                            {{ $sector->SectorName }}
                        </option>
                    @endforeach
                </select>

                <div class="flex gap-1.5 sm:col-span-2 lg:col-span-1">
                    <button class="flex h-8 flex-1 lg:flex-none items-center justify-center gap-1 rounded-lg bg-indigo-600 px-3.5 text-[11px] font-semibold text-white hover:bg-indigo-700 whitespace-nowrap">
                        <span class="material-symbols-outlined text-[15px]">filter_alt</span>
                        Filter
                    </button>
                    <a href="{{ route('physical.possession.not-eligible') }}"
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-500 hover:bg-slate-50">
                        <span class="material-symbols-outlined text-[16px]">restart_alt</span>
                    </a>
                </div>
            </form>

            <div class="overflow-x-auto border-t border-slate-100">
                <table class="w-full min-w-[760px] text-left">
                    <thead class="border-b border-slate-200 bg-slate-50 text-[9.5px] font-bold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-2.5 py-2 whitespace-nowrap">ID / App</th>
                            <th class="px-2.5 py-2 whitespace-nowrap">Applicant</th>
                            <th class="px-2.5 py-2 whitespace-nowrap">Property</th>
                            <th class="px-2.5 py-2 whitespace-nowrap">Location</th>
                            <th class="px-2.5 py-2 text-right whitespace-nowrap">Total Cost</th>
                            <th class="px-2.5 py-2 text-right whitespace-nowrap">Received</th>
                            <th class="px-2.5 py-2 text-right whitespace-nowrap">Pending</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-[11px]">
                        @forelse ($applications as $application)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-2.5 py-2 whitespace-nowrap">
                                    <p class="font-bold text-slate-800 leading-tight">Asset #{{ $application->asset_id }}</p>
                                    <p class="mt-0.5 text-[9.5px] text-slate-400">
                                        App:
                                        {{ data_get($application, 'purchaser_application_number')
                                            ?: data_get($application, 'application_number')
                                            ?: '-' }}
                                    </p>
                                </td>
                                <td class="px-2.5 py-2">
                                    <p class="font-semibold text-slate-800 leading-tight">{{ $application->applicant_name ?: '-' }}</p>
                                    <p class="mt-0.5 text-[9.5px] text-slate-400 whitespace-nowrap">{{ $application->mobile ?: '-' }}</p>
                                </td>
                                <td class="px-2.5 py-2">
                                    <p class="font-medium text-slate-700 leading-tight">{{ $application->asset_name ?: '-' }}</p>
                                    <p class="mt-0.5 text-[9.5px] text-slate-400 whitespace-nowrap">
                                        {{ $application->asset_size }} {{ $application->asset_unit }}
                                    </p>
                                </td>
                                <td class="px-2.5 py-2 text-slate-600">
                                    <p class="font-medium text-slate-700 leading-tight">{{ $application->district_name ?: '-' }}</p>
                                    <p class="mt-0.5 text-[9.5px] text-slate-400 leading-tight">
                                        {{ $application->city_name }} / {{ $application->sector_name }}
                                    </p>
                                </td>
                                <td class="px-2.5 py-2 text-right font-semibold text-slate-700 whitespace-nowrap">
                                    ₹{{ number_format($application->flat_cost ?? 0, 2) }}
                                </td>
                                <td class="px-2.5 py-2 text-right whitespace-nowrap">
                                    <p class="font-bold text-emerald-600">
                                        ₹{{ number_format($application->received_amount ?? 0, 2) }}
                                    </p>
                                    <p class="mt-0.5 text-[9px] text-slate-400">Initial + receipts</p>
                                </td>
                                <td class="px-2.5 py-2 text-right font-bold text-rose-600 whitespace-nowrap">
                                    ₹{{ number_format($application->pending_amount ?? 0, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-10 text-center text-xs text-slate-400">
                                    No not-eligible candidates found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($applications->hasPages())
                <div
                    class="flex flex-col gap-3 border-t border-slate-100 bg-white px-4 py-3
                    sm:flex-row sm:items-center sm:justify-between">

                    <p class="text-xs text-slate-500">
                        Showing
                        <span class="font-semibold text-slate-700">
                            {{ number_format($applications->firstItem()) }}
                        </span>
                        to
                        <span class="font-semibold text-slate-700">
                            {{ number_format($applications->lastItem()) }}
                        </span>
                        of
                        <span class="font-semibold text-slate-700">
                            {{ number_format($applications->total()) }}
                        </span>
                        records
                    </p>

                    <nav class="flex flex-wrap items-center gap-1" aria-label="Pagination">
                        @if ($applications->onFirstPage())
                            <span
                                class="inline-flex h-8 cursor-not-allowed items-center gap-1 rounded-lg
                                border border-slate-200 bg-slate-50 px-2.5 text-xs font-medium text-slate-300">
                                <span class="material-symbols-outlined text-[16px]">chevron_left</span>
                                <span class="hidden sm:inline">Previous</span>
                            </span>
                        @else
                            <a href="{{ $applications->previousPageUrl() }}"
                                class="inline-flex h-8 items-center gap-1 rounded-lg border border-slate-200
                                bg-white px-2.5 text-xs font-medium text-slate-600 transition
                                hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600">
                                <span class="material-symbols-outlined text-[16px]">chevron_left</span>
                                <span class="hidden sm:inline">Previous</span>
                            </a>
                        @endif

                        @if ($applications->currentPage() > 3)
                            <a href="{{ $applications->url(1) }}"
                                class="inline-flex h-8 min-w-8 items-center justify-center rounded-lg
                                border border-slate-200 bg-white px-2 text-xs font-medium text-slate-600
                                transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600">
                                1
                            </a>

                            @if ($applications->currentPage() > 4)
                                <span class="inline-flex h-8 min-w-8 items-center justify-center text-xs text-slate-400">
                                    …
                                </span>
                            @endif
                        @endif

                        @foreach ($applications->getUrlRange(
                            max(1, $applications->currentPage() - 2),
                            min($applications->lastPage(), $applications->currentPage() + 2)
                        ) as $page => $url)
                            @if ($page == $applications->currentPage())
                                <span aria-current="page"
                                    class="inline-flex h-8 min-w-8 items-center justify-center rounded-lg
                                    bg-indigo-600 px-2 text-xs font-semibold text-white shadow-sm">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}"
                                    class="inline-flex h-8 min-w-8 items-center justify-center rounded-lg
                                    border border-slate-200 bg-white px-2 text-xs font-medium text-slate-600
                                    transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach

                        @if ($applications->currentPage() < $applications->lastPage() - 2)
                            @if ($applications->currentPage() < $applications->lastPage() - 3)
                                <span class="inline-flex h-8 min-w-8 items-center justify-center text-xs text-slate-400">
                                    …
                                </span>
                            @endif

                            <a href="{{ $applications->url($applications->lastPage()) }}"
                                class="inline-flex h-8 min-w-8 items-center justify-center rounded-lg
                                border border-slate-200 bg-white px-2 text-xs font-medium text-slate-600
                                transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600">
                                {{ $applications->lastPage() }}
                            </a>
                        @endif

                        @if ($applications->hasMorePages())
                            <a href="{{ $applications->nextPageUrl() }}"
                                class="inline-flex h-8 items-center gap-1 rounded-lg border border-slate-200
                                bg-white px-2.5 text-xs font-medium text-slate-600 transition
                                hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600">
                                <span class="hidden sm:inline">Next</span>
                                <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                            </a>
                        @else
                            <span
                                class="inline-flex h-8 cursor-not-allowed items-center gap-1 rounded-lg
                                border border-slate-200 bg-slate-50 px-2.5 text-xs font-medium text-slate-300">
                                <span class="hidden sm:inline">Next</span>
                                <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                            </span>
                        @endif
                    </nav>
                </div>
            @endif
        </section>
    </div>
</main>

@endsection