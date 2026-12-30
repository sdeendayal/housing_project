@extends('layouts.mmsayDepartmentAuth')

@section('title',
    $pageTitle ??
    (($eligibility ?? 'eligible') === 'eligible'
    ? 'Eligible Allottees'
    : 'Not Eligible
    Allottees'))

@section('content')
    <main class="ml-52 min-h-screen px-3 sm:px-4 pb-4 pt-[72px]">

        <div class="mx-auto space-y-2.5">

            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

                {{-- Header --}}
                @php
                    $currentEligibility = str_replace(
                        '_',
                        '-',
                        request()->route('eligibility') ?? ($eligibility ?? 'eligible'),
                    );

                    $isEligible = $currentEligibility === 'eligible';

                    $exportParameters = array_merge(request()->except(['page', 'after_id', 'eligibility']), [
                        'eligibility' => $currentEligibility,
                    ]);
                @endphp

                <div
                    class="flex flex-wrap items-center justify-between gap-2.5 border-b border-slate-100 bg-white px-3.5 py-2.5">

                    {{-- Page heading --}}
                    <div class="flex flex-wrap items-center gap-2.5 min-w-0">
                        <div @class([
                            'flex h-8 w-8 shrink-0 items-center justify-center rounded-lg',
                            'bg-emerald-50 text-emerald-600' => $isEligible,
                            'bg-rose-50 text-rose-600' => !$isEligible,
                        ])>
                            <span class="material-symbols-outlined text-[18px]">
                                {{ $isEligible ? 'verified_user' : 'person_alert' }}
                            </span>
                        </div>

                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h1 class="text-base font-bold text-slate-900 leading-tight">
                                    {{ $pageTitle ?? ($isEligible ? 'Eligible Allottees' : 'Not Eligible Allottees') }}
                                </h1>
                                <span
                                    class="inline-flex items-center gap-1 rounded-md border border-slate-200 bg-slate-50 px-2 py-0.5 text-[10px] font-medium text-slate-500">
                                    <span class="material-symbols-outlined text-[13px] text-slate-400">database</span>
                                    <strong class="font-bold text-slate-700">{{ number_format($applications->total()) }}</strong>
                                    records
                                </span>
                                <span @class([
                                    'inline-flex items-center gap-1 rounded-md px-2 py-0.5 text-[10px] font-semibold',
                                    'bg-emerald-50 text-emerald-700' => $isEligible,
                                    'bg-rose-50 text-rose-700' => !$isEligible,
                                ])>
                                    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                    {{ $isEligible ? 'Eligible' : 'Not Eligible' }}
                                </span>
                            </div>
                            <p class="text-[11px] text-slate-500 leading-tight mt-0.5">
                                {{ $pageDescription ?? 'Physical verification allottee records' }}
                            </p>
                        </div>
                    </div>

                    {{-- Export actions --}}
                    <div class="flex shrink-0 items-center gap-1.5">
                        <a href="{{ route('verification-allottees.csv', $exportParameters) }}"
                            class="inline-flex h-8 items-center justify-center gap-1.5 rounded-lg bg-emerald-600 px-3 text-[11px] font-semibold text-white shadow-sm transition hover:bg-emerald-700 whitespace-nowrap">
                            <span class="material-symbols-outlined text-[15px]">download</span>
                            Excel CSV
                        </a>

                        <a href="{{ route('verification-allottees.print', $exportParameters) }}"
                            target="_blank" rel="noopener"
                            class="inline-flex h-8 items-center justify-center gap-1.5 rounded-lg bg-slate-800 px-3 text-[11px] font-semibold text-white shadow-sm transition hover:bg-slate-900 whitespace-nowrap">
                            <span class="material-symbols-outlined text-[15px]">print</span>
                            Print PDF
                        </a>
                    </div>
                </div>

                {{-- Filters --}}
                <form id="verificationAllotteesFilterForm" method="GET"
                    action="{{ route('verification-allottees.index', [
                        'eligibility' => $eligibility,
                    ]) }}"
                    class="grid grid-cols-1 gap-2 border-b border-slate-100 bg-slate-50/50 px-3.5 py-2.5 sm:grid-cols-2 lg:grid-cols-[minmax(190px,1.5fr)_minmax(0,1fr)_minmax(0,1fr)_minmax(0,1fr)_auto]">

                    {{-- Search --}}
                    <input type="search" name="search" value="{{ $search ?? '' }}"
                        placeholder="Application, applicant, mobile..."
                        class="h-8 rounded-lg border border-slate-200 bg-white px-2.5 text-[11px] outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100">

                    {{-- District --}}
                    <select id="district_id" name="district_id"
                        class="h-8 rounded-lg border border-slate-200 bg-white px-2.5 text-[11px] outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100">
                        <option value="">All Districts</option>
                        @foreach ($districts as $district)
                            <option value="{{ $district->DistrictId }}" @selected(($districtId ?? null) == $district->DistrictId)>
                                {{ $district->DistrictName }}
                            </option>
                        @endforeach
                    </select>

                    {{-- City --}}
                    <select id="city_id" name="city_id" @disabled(empty($districtId))
                        class="h-8 rounded-lg border border-slate-200 bg-white px-2.5 text-[11px] outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 disabled:cursor-not-allowed disabled:bg-slate-100 disabled:text-slate-400">
                        <option value="">
                            {{ !empty($districtId) ? 'All Cities' : 'Select district first' }}
                        </option>
                        @foreach ($cities as $city)
                            <option value="{{ $city->CityId }}" @selected(($cityId ?? null) == $city->CityId)>
                                {{ $city->CityName }}
                            </option>
                        @endforeach
                    </select>

                    {{-- Sector --}}
                    <select id="sector_id" name="sector_id" @disabled(empty($cityId))
                        class="h-8 rounded-lg border border-slate-200 bg-white px-2.5 text-[11px] outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 disabled:cursor-not-allowed disabled:bg-slate-100 disabled:text-slate-400">
                        <option value="">
                            {{ !empty($cityId) ? 'All Sectors' : 'Select city first' }}
                        </option>
                        @foreach ($sectors as $sector)
                            <option value="{{ $sector->SectorId }}" @selected(($sectorId ?? null) == $sector->SectorId)>
                                {{ $sector->SectorName }}
                            </option>
                        @endforeach
                    </select>

                    {{-- Actions --}}
                    <div class="flex gap-1.5 sm:col-span-2 lg:col-span-1">
                        <button type="submit"
                            class="inline-flex h-8 flex-1 lg:flex-none items-center justify-center gap-1 rounded-lg bg-indigo-600 px-3.5 text-[11px] font-semibold text-white transition hover:bg-indigo-700 whitespace-nowrap">
                            <span class="material-symbols-outlined text-[15px]">filter_alt</span>
                            Filter
                        </button>

                        <a href="{{ route('verification-allottees.index', [
                            'eligibility' => $eligibility,
                        ]) }}"
                            title="Reset filters"
                            class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-500 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600">
                            <span class="material-symbols-outlined text-[16px]">restart_alt</span>
                        </a>
                    </div>
                </form>

                {{-- Table --}}
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[780px] text-left text-[11px]">

                        <thead class="border-b border-slate-200 bg-slate-50">
                            <tr class="text-[9.5px] font-bold uppercase tracking-wide text-slate-500">
                                <th class="w-10 px-2.5 py-2 whitespace-nowrap">#</th>
                                <th class="px-2.5 py-2 whitespace-nowrap">Application</th>
                                <th class="px-2.5 py-2 whitespace-nowrap">Applicant</th>
                                <th class="px-2.5 py-2 whitespace-nowrap">Property</th>
                                <th class="px-2.5 py-2 whitespace-nowrap">Location</th>
                                <th class="px-2.5 py-2 whitespace-nowrap">Category</th>
                                <th class="px-2.5 py-2 whitespace-nowrap">Status</th>
                                <th class="w-20 px-2.5 py-2 text-right whitespace-nowrap">Action</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @forelse ($applications as $row)
                                <tr class="transition hover:bg-slate-50/70">

                                    <td class="px-2.5 py-2 font-semibold text-slate-500 whitespace-nowrap">
                                        {{ $applications->firstItem() + $loop->index }}
                                    </td>

                                    <td class="px-2.5 py-2 whitespace-nowrap">
                                        <p class="font-bold text-slate-800 leading-tight">
                                            {{ $row->application_number ?: '-' }}
                                        </p>
                                        <p class="mt-0.5 text-[9.5px] text-slate-400">
                                            Asset #{{ $row->asset_id }}
                                        </p>
                                    </td>

                                    <td class="px-2.5 py-2">
                                        <p class="font-semibold text-slate-800 leading-tight">
                                            {{ $row->applicant_name ?: '-' }}
                                        </p>
                                        <p class="mt-0.5 text-[9.5px] text-slate-400 whitespace-nowrap">
                                            {{ $row->mobile ?: '-' }}
                                        </p>
                                    </td>

                                    <td class="px-2.5 py-2">
                                        <p class="font-medium text-slate-700 leading-tight">
                                            {{ $row->asset_name ?: '-' }}
                                        </p>
                                        <p class="mt-0.5 text-[9.5px] text-slate-400 whitespace-nowrap">
                                            {{ $row->asset_size ?: '-' }}
                                            {{ $row->asset_unit ?: '' }}
                                        </p>
                                    </td>

                                    <td class="px-2.5 py-2">
                                        <p class="font-medium text-slate-700 leading-tight">
                                            {{ $row->district_name ?: '-' }}
                                        </p>
                                        <p class="mt-0.5 text-[9.5px] text-slate-400 leading-tight">
                                            {{ collect([$row->city_name, $row->sector_name])->filter()->implode(' / ') ?: '-' }}
                                        </p>
                                    </td>

                                    <td class="px-2.5 py-2 whitespace-nowrap">
                                        <p class="font-medium text-slate-700 leading-tight">
                                            {{ $row->caste_category ?: '-' }}
                                        </p>
                                        <p class="mt-0.5 text-[9.5px] text-slate-400">
                                            {{ $row->marital_status ?: '-' }}
                                        </p>
                                    </td>

                                    <td class="px-2.5 py-2 whitespace-nowrap">
                                        <span @class([
                                            'inline-flex rounded-full px-2 py-0.5 text-[9px] font-bold uppercase',
                                            'bg-emerald-50 text-emerald-600' => $eligibility === 'eligible',
                                            'bg-rose-50 text-rose-600' => $eligibility === 'not-eligible',
                                        ])>
                                            {{ $eligibility === 'eligible' ? ($row->physical_verification ?: 'Eligible') : 'Not Eligible' }}
                                        </span>
                                    </td>

                                    <td class="px-2.5 py-2 text-right whitespace-nowrap">
                                        {{-- Existing common property view --}}
                                        <a href="{{ url('mmsay-department-property-registration/' . $row->asset_id) }}"
                                            class="inline-flex h-7 items-center justify-center gap-1 rounded-md bg-indigo-50 px-2.5 text-[10px] font-semibold text-indigo-600 transition hover:bg-indigo-100 whitespace-nowrap">
                                            <span class="material-symbols-outlined text-[14px]">visibility</span>
                                            View
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-8 text-center text-slate-500">
                                        No records found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if ($applications->hasPages())
                    <div
                        class="flex flex-col gap-2 border-t border-slate-100 bg-white px-3.5 py-2.5 sm:flex-row sm:items-center sm:justify-between">

                        {{-- Record information --}}
                        <p class="text-[11px] text-slate-500">
                            Showing
                            <span class="font-semibold text-slate-800">{{ number_format($applications->firstItem()) }}</span>
                            to
                            <span class="font-semibold text-slate-800">{{ number_format($applications->lastItem()) }}</span>
                            of
                            <span class="font-semibold text-slate-800">{{ number_format($applications->total()) }}</span>
                            records
                        </p>

                        {{-- Pagination controls --}}
                        <nav class="flex flex-wrap items-center gap-1" aria-label="Pagination">

                            {{-- Previous --}}
                            @if ($applications->onFirstPage())
                                <span
                                    class="inline-flex h-8 cursor-not-allowed items-center gap-0.5 rounded-lg border border-slate-200 bg-slate-50 px-2.5 text-[11px] font-medium text-slate-300">
                                    <span class="material-symbols-outlined text-[15px]">chevron_left</span>
                                    <span class="hidden sm:inline">Prev</span>
                                </span>
                            @else
                                <a href="{{ $applications->previousPageUrl() }}" rel="prev"
                                    class="inline-flex h-8 items-center gap-0.5 rounded-lg border border-slate-200 bg-white px-2.5 text-[11px] font-medium text-slate-600 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600">
                                    <span class="material-symbols-outlined text-[15px]">chevron_left</span>
                                    <span class="hidden sm:inline">Prev</span>
                                </a>
                            @endif

                            {{-- First page --}}
                            @if ($applications->currentPage() > 3)
                                <a href="{{ $applications->url(1) }}"
                                    class="inline-flex h-8 min-w-8 items-center justify-center rounded-lg border border-slate-200 bg-white px-1.5 text-[11px] font-medium text-slate-600 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600">
                                    1
                                </a>

                                @if ($applications->currentPage() > 4)
                                    <span class="inline-flex h-8 min-w-6 items-center justify-center text-[11px] text-slate-400">…</span>
                                @endif
                            @endif

                            {{-- Nearby page numbers --}}
                            @foreach ($applications->getUrlRange(max(1, $applications->currentPage() - 2), min($applications->lastPage(), $applications->currentPage() + 2)) as $page => $url)
                                @if ($page === $applications->currentPage())
                                    <span aria-current="page"
                                        class="inline-flex h-8 min-w-8 items-center justify-center rounded-lg bg-indigo-600 px-1.5 text-[11px] font-semibold text-white shadow-sm">
                                        {{ $page }}
                                    </span>
                                @else
                                    <a href="{{ $url }}"
                                        class="inline-flex h-8 min-w-8 items-center justify-center rounded-lg border border-slate-200 bg-white px-1.5 text-[11px] font-medium text-slate-600 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach

                            {{-- Last page --}}
                            @if ($applications->currentPage() < $applications->lastPage() - 2)
                                @if ($applications->currentPage() < $applications->lastPage() - 3)
                                    <span class="inline-flex h-8 min-w-6 items-center justify-center text-[11px] text-slate-400">…</span>
                                @endif

                                <a href="{{ $applications->url($applications->lastPage()) }}"
                                    class="inline-flex h-8 min-w-8 items-center justify-center rounded-lg border border-slate-200 bg-white px-1.5 text-[11px] font-medium text-slate-600 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600">
                                    {{ $applications->lastPage() }}
                                </a>
                            @endif

                            {{-- Next --}}
                            @if ($applications->hasMorePages())
                                <a href="{{ $applications->nextPageUrl() }}" rel="next"
                                    class="inline-flex h-8 items-center gap-0.5 rounded-lg border border-slate-200 bg-white px-2.5 text-[11px] font-medium text-slate-600 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600">
                                    <span class="hidden sm:inline">Next</span>
                                    <span class="material-symbols-outlined text-[15px]">chevron_right</span>
                                </a>
                            @else
                                <span
                                    class="inline-flex h-8 cursor-not-allowed items-center gap-0.5 rounded-lg border border-slate-200 bg-slate-50 px-2.5 text-[11px] font-medium text-slate-300">
                                    <span class="hidden sm:inline">Next</span>
                                    <span class="material-symbols-outlined text-[15px]">chevron_right</span>
                                </span>
                            @endif
                        </nav>
                    </div>
                @endif
            </section>
        </div>
    </main>
@endsection
