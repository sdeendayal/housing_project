@extends('layouts.mmsayDepartmentAuth')

@section('title', 'MMSAY - Partial Paid Properties')

@section('content')
    @php
        $districts = $districts ?? collect();
        $cities = $cities ?? collect();
        $sectors = $sectors ?? collect();
        $districtId = $districtId ?? request('district_id');
        $cityId = $cityId ?? request('city_id');
        $sectorId = $sectorId ?? request('sector_id');
        $search = $search ?? request('search', '');
    @endphp

    <main class="ml-52 min-h-screen bg-slate-50 px-3 sm:px-4 pb-4 pt-[72px]">
        <div class="mx-auto max-w-[1800px] space-y-2.5">
            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div
                    class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-3.5 py-2.5">
                    <div class="flex flex-wrap items-center gap-2 min-w-0">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                            <span class="material-symbols-outlined text-[18px]">pending_actions</span>
                        </span>
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h1 class="text-base font-bold text-slate-900 leading-tight">Partial Paid Properties</h1>
                                <span class="inline-flex items-center gap-1 rounded-md border border-slate-200 bg-slate-50 px-2 py-0.5 text-[10px] font-medium text-slate-500">
                                    <strong class="font-bold text-slate-700">{{ number_format($properties->total()) }}</strong> records
                                </span>
                            </div>
                            <p class="text-[11px] text-slate-500 leading-tight mt-0.5">
                                Properties where total received amount is below the plot cost
                            </p>
                        </div>
                    </div>

                    <div class="flex shrink-0 items-center gap-1.5">
                        <a href="{{ route('partial-paid-properties.csv', request()->query()) }}"
                            class="inline-flex h-8 items-center gap-1.5 rounded-lg bg-emerald-600 px-3 text-[11px] font-semibold text-white transition hover:bg-emerald-700 whitespace-nowrap">
                            <span class="material-symbols-outlined text-[15px]">download</span>
                            Excel CSV
                        </a>

                        <a href="{{ route('partial-paid-properties.print', request()->query()) }}" target="_blank"
                            class="inline-flex h-8 items-center gap-1.5 rounded-lg bg-slate-800 px-3 text-[11px] font-semibold text-white transition hover:bg-slate-900 whitespace-nowrap">
                            <span class="material-symbols-outlined text-[15px]">print</span>
                            Print
                        </a>
                    </div>
                </div>

                <form method="GET" action="{{ route('partial-paid-properties') }}"
                    class="grid grid-cols-1 gap-2 bg-slate-50/50 px-3.5 py-2.5 sm:grid-cols-2 lg:grid-cols-[minmax(190px,1.5fr)_minmax(0,1fr)_minmax(0,1fr)_minmax(0,1fr)_auto]">
                    <input type="search" name="search" value="{{ request('search', '') }}"
                        placeholder="Asset, applicant, application, mobile..."
                        class="h-8 rounded-lg border border-slate-200 bg-white px-2.5 text-[11px] outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100">

                    <select name="district_id" id="district_id"
                        onchange="document.getElementById('city_id').value=''; document.getElementById('sector_id').value=''; this.form.submit();"
                        class="h-8 rounded-lg border border-slate-200 bg-white px-2.5 text-[11px] outline-none focus:border-indigo-400">
                        <option value="">All Districts</option>
                        @foreach ($districts as $district)
                            <option value="{{ $district->DistrictId }}" @selected((string) request('district_id') === (string) $district->DistrictId)>
                                {{ $district->DistrictName }}
                            </option>
                        @endforeach
                    </select>

                    <select name="city_id" id="city_id"
                        onchange="document.getElementById('sector_id').value=''; this.form.submit();"
                        @disabled(!request()->filled('district_id'))
                        class="h-8 rounded-lg border border-slate-200 bg-white px-2.5 text-[11px] outline-none focus:border-indigo-400 disabled:cursor-not-allowed disabled:bg-slate-100 disabled:text-slate-400">
                        <option value="">
                            {{ request()->filled('district_id') ? 'All Cities' : 'Select district first' }}
                        </option>
                        @foreach ($cities as $city)
                            <option value="{{ $city->CityId }}" @selected((string) request('city_id') === (string) $city->CityId)>
                                {{ $city->CityName }}
                            </option>
                        @endforeach
                    </select>

                    <select name="sector_id" id="sector_id" @disabled(!request()->filled('city_id'))
                        class="h-8 rounded-lg border border-slate-200 bg-white px-2.5 text-[11px] outline-none focus:border-indigo-400 disabled:cursor-not-allowed disabled:bg-slate-100 disabled:text-slate-400">
                        <option value="">
                            {{ request()->filled('city_id') ? 'All Villages / Sectors' : 'Select city first' }}
                        </option>
                        @foreach ($sectors as $sector)
                            <option value="{{ $sector->SectorId }}" @selected((string) request('sector_id') === (string) $sector->SectorId)>
                                {{ $sector->SectorName }}
                            </option>
                        @endforeach
                    </select>

                    <div class="flex gap-1.5 sm:col-span-2 lg:col-span-1">
                        <button type="submit"
                            class="inline-flex h-8 flex-1 lg:flex-none items-center justify-center gap-1 rounded-lg bg-indigo-600 px-3.5 text-[11px] font-semibold text-white transition hover:bg-indigo-700 whitespace-nowrap">
                            <span class="material-symbols-outlined text-[15px]">filter_alt</span>
                            Apply
                        </button>
                        <a href="{{ route('partial-paid-properties') }}"
                            class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-500 transition hover:bg-slate-50">
                            <span class="material-symbols-outlined text-[16px]">restart_alt</span>
                        </a>
                    </div>
                </form>

                <div class="overflow-x-auto border-t border-slate-100">
                    <table class="w-full min-w-[780px] text-left">
                        <thead class="border-b border-slate-200 bg-slate-50 text-[9.5px] font-bold uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-2.5 py-2 whitespace-nowrap">ID / App</th>
                                <th class="px-2.5 py-2 whitespace-nowrap">Applicant</th>
                                <th class="px-2.5 py-2 whitespace-nowrap">Property</th>
                                <th class="px-2.5 py-2 whitespace-nowrap">Location</th>
                                <th class="px-2.5 py-2 text-right whitespace-nowrap">Plot Cost</th>
                                <th class="px-2.5 py-2 text-right whitespace-nowrap">Total Paid</th>
                                <th class="px-2.5 py-2 text-right whitespace-nowrap">Pending</th>
                                <th class="w-20 px-2.5 py-2 text-right whitespace-nowrap">Action</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100 text-[11px]">
                            @forelse ($properties as $row)
                                @php
                                    $assetId = data_get($row, 'asset_id') ?? data_get($row, 'AssetId');
                                    $applicationNumber =
                                        data_get($row, 'application_number') ?? data_get($row, 'ApplicationNo');
                                    $applicantName =
                                        data_get($row, 'applicant_name') ?? data_get($row, 'PrivatePurchaserName');
                                    $mobile = data_get($row, 'mobile') ?? data_get($row, 'MobileNo');
                                    $assetName = data_get($row, 'asset_name') ?? data_get($row, 'AssetName');
                                    $assetSize = data_get($row, 'asset_size') ?? data_get($row, 'AssetSize');
                                    $assetUnit = data_get($row, 'asset_unit') ?? data_get($row, 'Unit');
                                    $districtName = data_get($row, 'district_name') ?? data_get($row, 'DistrictName');
                                    $cityName = data_get($row, 'city_name') ?? data_get($row, 'CityName');
                                    $sectorName = data_get($row, 'sector_name') ?? data_get($row, 'SectorName');
                                    $flatCost =
                                        (float) (data_get($row, 'flat_cost') ?? (data_get($row, 'FlatCost') ?? 0));
                                    $totalPaid =
                                        (float) (data_get($row, 'total_paid') ??
                                            (data_get($row, 'total_received') ?? 0));
                                    $pendingAmount =
                                        (float) (data_get($row, 'pending_amount') ?? max($flatCost - $totalPaid, 0));
                                @endphp

                                <tr class="transition hover:bg-slate-50/70">
                                    <td class="px-2.5 py-2 whitespace-nowrap">
                                        <p class="font-bold text-slate-800 leading-tight">Asset #{{ $assetId ?: '-' }}</p>
                                        <p class="mt-0.5 text-[9.5px] text-slate-400">App: {{ $applicationNumber ?: '-' }}</p>
                                    </td>
                                    <td class="px-2.5 py-2">
                                        <p class="font-semibold text-slate-800 leading-tight">{{ $applicantName ?: 'Not allotted' }}</p>
                                        <p class="mt-0.5 text-[9.5px] text-slate-400 whitespace-nowrap">{{ $mobile ?: '-' }}</p>
                                    </td>
                                    <td class="px-2.5 py-2">
                                        <p class="font-medium text-slate-700 leading-tight">{{ $assetName ?: '-' }}</p>
                                        <p class="mt-0.5 text-[9.5px] text-slate-400 whitespace-nowrap">
                                            {{ $assetSize ?: '-' }} {{ $assetUnit }}
                                        </p>
                                    </td>
                                    <td class="px-2.5 py-2 text-slate-600">
                                        <p class="font-medium text-slate-700 leading-tight">{{ $districtName ?: '-' }}</p>
                                        <p class="mt-0.5 text-[9.5px] text-slate-400 leading-tight">
                                            {{ $cityName ?: '-' }} / {{ $sectorName ?: '-' }}
                                        </p>
                                    </td>
                                    <td class="px-2.5 py-2 text-right font-semibold text-slate-700 whitespace-nowrap">
                                        ₹{{ number_format($flatCost, 2) }}
                                    </td>
                                    <td class="px-2.5 py-2 text-right whitespace-nowrap">
                                        <p class="font-bold text-emerald-600">₹{{ number_format($totalPaid, 2) }}</p>
                                        <p class="mt-0.5 text-[9px] text-slate-400">Initial + receipts</p>
                                    </td>
                                    <td class="px-2.5 py-2 text-right font-bold text-rose-600 whitespace-nowrap">
                                        ₹{{ number_format($pendingAmount, 2) }}
                                    </td>
                                    <td class="px-2.5 py-2 text-right whitespace-nowrap">
                                        <a href="{{ route('properties.show', $assetId) }}"
                                            class="inline-flex h-7 items-center gap-1 rounded-md bg-indigo-50 px-2.5 text-[10px] font-semibold text-indigo-600 transition hover:bg-indigo-100 whitespace-nowrap">
                                            <span class="material-symbols-outlined text-[14px]">visibility</span>
                                            View
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-10 text-center text-xs text-slate-400">
                                        No partial paid property found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($properties->hasPages())
                    <div
                        class="flex flex-col gap-3 border-t border-slate-100 bg-white px-4 py-3
               sm:flex-row sm:items-center sm:justify-between">

                        {{-- Record information --}}
                        <p class="text-xs text-slate-500">
                            Showing
                            <span class="font-semibold text-slate-800">
                                {{ number_format($properties->firstItem()) }}
                            </span>
                            to
                            <span class="font-semibold text-slate-800">
                                {{ number_format($properties->lastItem()) }}
                            </span>
                            of
                            <span class="font-semibold text-slate-800">
                                {{ number_format($properties->total()) }}
                            </span>
                            records
                        </p>

                        <nav class="flex flex-wrap items-center gap-1" aria-label="Pagination">

                            {{-- Previous --}}
                            @if ($properties->onFirstPage())
                                <span
                                    class="inline-flex h-9 cursor-not-allowed items-center gap-1 rounded-lg
                           border border-slate-200 bg-slate-50 px-3 text-xs font-medium text-slate-300">
                                    <span class="material-symbols-outlined text-[16px]">
                                        chevron_left
                                    </span>
                                    <span class="hidden sm:inline">Previous</span>
                                </span>
                            @else
                                <a href="{{ $properties->previousPageUrl() }}"
                                    class="inline-flex h-9 items-center gap-1 rounded-lg border border-slate-200
                           bg-white px-3 text-xs font-medium text-slate-600 transition
                           hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600">
                                    <span class="material-symbols-outlined text-[16px]">
                                        chevron_left
                                    </span>
                                    <span class="hidden sm:inline">Previous</span>
                                </a>
                            @endif

                            {{-- First page --}}
                            @if ($properties->currentPage() > 3)
                                <a href="{{ $properties->url(1) }}"
                                    class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg
                           border border-slate-200 bg-white px-2 text-xs font-medium
                           text-slate-600 transition hover:border-indigo-200
                           hover:bg-indigo-50 hover:text-indigo-600">
                                    1
                                </a>

                                @if ($properties->currentPage() > 4)
                                    <span
                                        class="inline-flex h-9 min-w-7 items-center justify-center text-xs text-slate-400">
                                        &hellip;
                                    </span>
                                @endif
                            @endif

                            {{-- Nearby pages --}}
                            @foreach ($properties->getUrlRange(max(1, $properties->currentPage() - 2), min($properties->lastPage(), $properties->currentPage() + 2)) as $page => $url)
                                @if ($page === $properties->currentPage())
                                    <span aria-current="page"
                                        class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg
                               bg-indigo-600 px-2 text-xs font-semibold text-white shadow-sm">
                                        {{ $page }}
                                    </span>
                                @else
                                    <a href="{{ $url }}"
                                        class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg
                               border border-slate-200 bg-white px-2 text-xs font-medium
                               text-slate-600 transition hover:border-indigo-200
                               hover:bg-indigo-50 hover:text-indigo-600">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach

                            {{-- Last page --}}
                            @if ($properties->currentPage() < $properties->lastPage() - 2)
                                @if ($properties->currentPage() < $properties->lastPage() - 3)
                                    <span
                                        class="inline-flex h-9 min-w-7 items-center justify-center text-xs text-slate-400">
                                        &hellip;
                                    </span>
                                @endif

                                <a href="{{ $properties->url($properties->lastPage()) }}"
                                    class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg
                           border border-slate-200 bg-white px-2 text-xs font-medium
                           text-slate-600 transition hover:border-indigo-200
                           hover:bg-indigo-50 hover:text-indigo-600">
                                    {{ $properties->lastPage() }}
                                </a>
                            @endif

                            {{-- Next --}}
                            @if ($properties->hasMorePages())
                                <a href="{{ $properties->nextPageUrl() }}"
                                    class="inline-flex h-9 items-center gap-1 rounded-lg border border-slate-200
                           bg-white px-3 text-xs font-medium text-slate-600 transition
                           hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600">
                                    <span class="hidden sm:inline">Next</span>
                                    <span class="material-symbols-outlined text-[16px]">
                                        chevron_right
                                    </span>
                                </a>
                            @else
                                <span
                                    class="inline-flex h-9 cursor-not-allowed items-center gap-1 rounded-lg
                           border border-slate-200 bg-slate-50 px-3 text-xs font-medium text-slate-300">
                                    <span class="hidden sm:inline">Next</span>
                                    <span class="material-symbols-outlined text-[16px]">
                                        chevron_right
                                    </span>
                                </span>
                            @endif
                        </nav>
                    </div>
                @endif
            </section>
        </div>
    </main>
@endsection
