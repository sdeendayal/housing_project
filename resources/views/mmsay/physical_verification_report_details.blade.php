@extends('layouts.mmsayDepartmentAuth')

@section('title', 'Physical Verification Beneficiary Details')

@section('content')

    @php
        $categoryLabels = [
            'all' => 'All Allottees',
            'ghumantu' => 'Eligible - Ghumantu Jati',
            'widow' => 'Eligible - Widow',
            'scheduled_caste' => 'Eligible - Scheduled Caste',
            'others' => 'Eligible - Others',
            'eligible' => 'Total Eligible Allottees',
            'not_eligible' => 'Not Eligible Allottees',
        ];

        $currentCategory = $categoryLabels[$category ?? 'all'] ?? 'All Allottees';

        $totalLabel = match ($category ?? 'all') {
            'ghumantu' => 'Eligible Ghumantu',
            'widow' => 'Eligible Widow',
            'scheduled_caste' => 'Eligible SC',
            'others' => 'Eligible Others',
            'eligible' => 'Total Eligible',
            'not_eligible' => 'Not Eligible',
            default => 'Total Allottees',
        };

        $selectedPhase = request('phase');
        $selectedDistrict = $districts->firstWhere('DistrictId', request('district_id'));
        $selectedCity = $cities->firstWhere('CityId', request('city_id'));
        $selectedSector = $sectors->firstWhere('SectorId', request('sector_id'));

        $totalCount = $beneficiaries instanceof \Illuminate\Pagination\LengthAwarePaginator
            ? $beneficiaries->total()
            : $beneficiaries->count();
    @endphp

    <main class="ml-52 min-h-screen bg-slate-50 px-3 sm:px-4 pb-4 pt-[72px]">

        <div class="mx-auto space-y-2.5">

            {{-- Compact Combined Header + Filters Card --}}
            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

                {{-- Top Bar: Title, Category, Active Summary Chips, Count & Actions --}}
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-3.5 py-2.5">
                    <div class="flex items-start sm:items-center gap-2.5 min-w-0">
                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">
                            <span class="material-symbols-outlined text-[18px]">fact_check</span>
                        </div>

                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <h1 class="text-base font-bold tracking-tight text-slate-900 leading-tight">
                                    Physical Verification Details
                                </h1>

                                <span class="inline-flex items-center rounded-md border border-indigo-100 bg-indigo-50 px-2 py-0.5 text-[10px] font-bold text-indigo-700 whitespace-nowrap">
                                    {{ $currentCategory }}
                                </span>

                                <span class="inline-flex items-center gap-1 rounded-md border border-slate-200 bg-slate-50 px-2 py-0.5 text-[10px] font-semibold text-slate-600 whitespace-nowrap">
                                    {{ $totalLabel }}:
                                    <strong class="font-bold text-slate-900 tabular-nums">{{ number_format($totalCount) }}</strong>
                                </span>
                            </div>

                            <div class="mt-1 flex flex-wrap items-center gap-1.5 text-[10px] text-slate-500">
                                <span>MMSAY Phase-1</span>

                                @if ($selectedPhase)
                                    <span class="inline-flex items-center gap-0.5 rounded bg-slate-100 px-1.5 py-0.5 font-medium text-slate-600">
                                        <span class="material-symbols-outlined text-[12px]">layers</span>
                                        Phase {{ $selectedPhase }}
                                    </span>
                                @endif

                                @if ($selectedDistrict)
                                    <span class="inline-flex items-center gap-0.5 rounded bg-slate-100 px-1.5 py-0.5 font-medium text-slate-600">
                                        <span class="material-symbols-outlined text-[12px]">location_on</span>
                                        {{ $selectedDistrict->DistrictName }}
                                    </span>
                                @endif

                                @if ($selectedCity)
                                    <span class="inline-flex items-center gap-0.5 rounded bg-indigo-50 px-1.5 py-0.5 font-semibold text-indigo-700">
                                        <span class="material-symbols-outlined text-[12px]">location_city</span>
                                        {{ $selectedCity->CityName }}
                                    </span>
                                @endif

                                @if ($selectedSector)
                                    <span class="inline-flex items-center gap-0.5 rounded bg-slate-100 px-1.5 py-0.5 font-medium text-slate-600">
                                        <span class="material-symbols-outlined text-[12px]">apartment</span>
                                        {{ $selectedSector->SectorName }}
                                    </span>
                                @endif

                                @if (!$selectedDistrict && !$selectedCity && !$selectedSector)
                                    <span class="inline-flex items-center rounded bg-slate-100 px-1.5 py-0.5 font-medium text-slate-500">
                                        All Locations
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="flex shrink-0 items-center gap-1.5">
                        <a href="{{ route('physical-verification.report', request()->except('category')) }}"
                            class="inline-flex h-8 items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 text-[11px] font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 whitespace-nowrap">
                            <span class="material-symbols-outlined text-[15px]">arrow_back</span>
                            Back
                        </a>

                        <a href="{{ route('physical-verification.report.details.print', request()->query()) }}" target="_blank"
                            class="inline-flex h-8 items-center gap-1 rounded-lg bg-red-600 px-3 text-[11px] font-semibold text-white shadow-sm transition hover:bg-red-700 whitespace-nowrap">
                            <span class="material-symbols-outlined text-[15px]">print</span>
                            Print
                        </a>

                        <a href="{{ route('physical-verification.report.details.csv', request()->query()) }}"
                            class="inline-flex h-8 items-center gap-1 rounded-lg bg-emerald-600 px-3 text-[11px] font-semibold text-white shadow-sm transition hover:bg-emerald-700 whitespace-nowrap">
                            <span class="material-symbols-outlined text-[15px]">download</span>
                            CSV
                        </a>
                    </div>
                </div>

                {{-- Single-Row Responsive Filter Bar --}}
                <form method="GET" action="{{ route('physical-verification.report.details') }}"
                    class="grid grid-cols-1 items-end gap-2 bg-slate-50/60 px-3.5 py-2.5 sm:grid-cols-2 lg:grid-cols-[minmax(0,0.65fr)_minmax(0,1fr)_minmax(0,1.15fr)_minmax(0,1fr)_auto]">

                    <input type="hidden" name="category" value="{{ request('category') }}">

                    {{-- PHASE --}}
                    <div>
                        <label for="phase" class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">
                            Phase
                        </label>
                        <div class="relative">
                            <span class="material-symbols-outlined pointer-events-none absolute left-2.5 top-1/2 z-10 -translate-y-1/2 text-[15px] text-indigo-500">
                                layers
                            </span>
                            <select name="phase" id="phase"
                                class="h-8 w-full rounded-lg border border-slate-200 bg-white pl-8 pr-7 text-[11px] font-medium text-slate-700 outline-none transition hover:border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                                <option value="">All Phases</option>
                                @foreach ($phases as $phase)
                                    <option value="{{ $phase }}" @selected(request('phase') == $phase)>
                                        {{ $phase }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- DISTRICT --}}
                    <div>
                        <label for="district_id" class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">
                            District
                        </label>
                        <div class="relative">
                            <span class="material-symbols-outlined pointer-events-none absolute left-2.5 top-1/2 z-10 -translate-y-1/2 text-[15px] text-indigo-500">
                                location_on
                            </span>
                            <select name="district_id" id="district_id"
                                class="h-8 w-full rounded-lg border border-slate-200 bg-white pl-8 pr-7 text-[11px] font-medium text-slate-700 outline-none transition hover:border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                                <option value="">All Districts</option>
                                @foreach ($districts as $district)
                                    <option value="{{ $district->DistrictId }}" @selected(request('district_id') == $district->DistrictId)>
                                        {{ $district->DistrictName }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- TOWN / ULB --}}
                    <div>
                        <label for="city_id" class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">
                            Town / ULB
                        </label>
                        <div class="relative">
                            <span class="material-symbols-outlined pointer-events-none absolute left-2.5 top-1/2 z-10 -translate-y-1/2 text-[15px] text-indigo-500">
                                location_city
                            </span>
                            <select name="city_id" id="city_id"
                                class="h-8 w-full rounded-lg border border-slate-200 bg-white pl-8 pr-7 text-[11px] font-medium text-slate-700 outline-none transition hover:border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                                <option value="">All Towns / ULBs</option>
                                @foreach ($cities as $city)
                                    <option value="{{ $city->CityId }}" data-district="{{ $city->DistrictId }}"
                                        @selected(request('city_id') == $city->CityId)>
                                        {{ $city->CityName }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- SECTOR --}}
                    <div>
                        <label for="sector_id" class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">
                            Sector
                        </label>
                        <div class="relative">
                            <span class="material-symbols-outlined pointer-events-none absolute left-2.5 top-1/2 z-10 -translate-y-1/2 text-[15px] text-indigo-500">
                                apartment
                            </span>
                            <select name="sector_id" id="sector_id"
                                class="h-8 w-full rounded-lg border border-slate-200 bg-white pl-8 pr-7 text-[11px] font-medium text-slate-700 outline-none transition hover:border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                                <option value="">All Sectors</option>
                                @foreach ($sectors as $sector)
                                    <option value="{{ $sector->SectorId }}" @selected(request('sector_id') == $sector->SectorId)>
                                        {{ $sector->SectorName }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- FILTER ACTIONS --}}
                    <div class="flex items-center gap-1.5 sm:col-span-2 lg:col-span-1">
                        <button type="submit"
                            class="inline-flex h-8 flex-1 lg:flex-none items-center justify-center gap-1 rounded-lg bg-orange-600 px-3.5 text-[11px] font-semibold text-white shadow-sm transition hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-200 whitespace-nowrap">
                            <span class="material-symbols-outlined text-[15px]">filter_alt</span>
                            Apply
                        </button>

                        <a href="{{ route('physical-verification.report.details', ['category' => request('category')]) }}"
                            title="Reset Filters"
                            class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-500 transition hover:border-red-200 hover:bg-red-50 hover:text-red-500">
                            <span class="material-symbols-outlined text-[16px]">restart_alt</span>
                        </a>
                    </div>
                </form>
            </section>

            {{-- Table Card --}}
            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

                <div class="w-full overflow-x-auto">
                    <table class="w-full min-w-[960px] border-collapse text-[11px]">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50 text-[10px] font-bold uppercase tracking-wide text-slate-600">
                                <th class="w-11 whitespace-nowrap border-r border-slate-200 px-2 py-2 text-center">S.No</th>
                                <th class="whitespace-nowrap border-r border-slate-200 px-2.5 py-2 text-left">Name</th>
                                <th class="whitespace-nowrap border-r border-slate-200 px-2.5 py-2 text-left">Father Name</th>
                                <th class="whitespace-nowrap border-r border-slate-200 px-2 py-2 text-left">Reg. No.</th>
                                <th class="whitespace-nowrap border-r border-slate-200 px-2 py-2 text-left">Caste</th>
                                <th class="whitespace-nowrap border-r border-slate-200 px-2 py-2 text-left">Mobile</th>
                                <th class="border-r border-slate-200 px-2.5 py-2 text-left">Address</th>
                                <th class="whitespace-nowrap border-r border-slate-200 px-2 py-2 text-left">Asset Name</th>
                                <th class="whitespace-nowrap border-r border-slate-200 px-2 py-2 text-left">District</th>
                                <th class="whitespace-nowrap border-r border-slate-200 px-2 py-2 text-left">City / ULB</th>
                                <th class="whitespace-nowrap border-r border-slate-200 px-2 py-2 text-left">Sector</th>
                                <th class="whitespace-nowrap border-r border-slate-200 px-2 py-2 text-right">Flat Cost</th>
                                <th class="whitespace-nowrap px-2.5 py-2 text-right">Total Paid</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @forelse ($beneficiaries as $index => $beneficiary)
                                <tr class="bg-white transition hover:bg-indigo-50/35">
                                    <td class="whitespace-nowrap border-r border-slate-100 px-2 py-1.5 text-center text-slate-500 tabular-nums">
                                        {{ $beneficiaries instanceof \Illuminate\Pagination\LengthAwarePaginator
                                            ? (int) $beneficiaries->firstItem() + $loop->index
                                            : $loop->iteration }}
                                    </td>

                                    <td class="border-r border-slate-100 px-2.5 py-1.5 font-semibold text-slate-800 whitespace-nowrap">
                                        {{ $beneficiary->PrivatePurchaserName ?? '-' }}
                                    </td>

                                    <td class="border-r border-slate-100 px-2.5 py-1.5 text-slate-700 whitespace-nowrap">
                                        {{ $beneficiary->PurchaserFatherName ?? '-' }}
                                    </td>

                                    <td class="border-r border-slate-100 px-2 py-1.5 font-medium text-slate-700 whitespace-nowrap tabular-nums">
                                        {{ $beneficiary->ApplicationNo ?? '-' }}
                                    </td>

                                    <td class="border-r border-slate-100 px-2 py-1.5 text-slate-700 whitespace-nowrap">
                                        {{ $beneficiary->CasteCategoryName ?? '-' }}
                                    </td>

                                    <td class="border-r border-slate-100 px-2 py-1.5 text-slate-700 whitespace-nowrap tabular-nums">
                                        {{ $beneficiary->MobileNo ?? '-' }}
                                    </td>

                                    <td class="min-w-[160px] max-w-[220px] border-r border-slate-100 px-2.5 py-1.5 text-[10.5px] leading-snug text-slate-600">
                                        {{ $beneficiary->Address ?? '-' }}
                                    </td>

                                    <td class="border-r border-slate-100 px-2 py-1.5 font-medium text-slate-800 whitespace-nowrap">
                                        {{ $beneficiary->AssetName ?? '-' }}
                                    </td>

                                    <td class="border-r border-slate-100 px-2 py-1.5 text-[10.5px] text-slate-700 whitespace-nowrap">
                                        {{ $beneficiary->DistrictName ?? '-' }}
                                    </td>

                                    <td class="border-r border-slate-100 px-2 py-1.5 text-[10.5px] text-slate-700 whitespace-nowrap">
                                        {{ $beneficiary->CityName ?? '-' }}
                                    </td>

                                    <td class="border-r border-slate-100 px-2 py-1.5 text-[10.5px] text-slate-700 whitespace-nowrap">
                                        {{ $beneficiary->SectorName ?? '-' }}
                                    </td>

                                    <td class="border-r border-slate-100 px-2 py-1.5 text-right font-semibold tabular-nums text-slate-800 whitespace-nowrap">
                                        ₹{{ number_format((float) ($beneficiary->FlatCost ?? 0), 2) }}
                                    </td>

                                    <td class="px-2.5 py-1.5 text-right font-bold tabular-nums text-emerald-600 whitespace-nowrap">
                                        ₹{{ number_format((float) ($beneficiary->TotalPaid ?? 0), 2) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="13" class="px-5 py-10 text-center">
                                        <div class="flex flex-col items-center justify-center">
                                            <span class="material-symbols-outlined text-4xl text-slate-300">
                                                folder_open
                                            </span>
                                            <p class="mt-1.5 text-xs font-medium text-slate-500">
                                                No beneficiaries found
                                            </p>
                                            <p class="mt-0.5 text-[11px] text-slate-400">
                                                Try changing the selected filters.
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Compact Pagination Footer --}}
                @if ($beneficiaries instanceof \Illuminate\Pagination\LengthAwarePaginator)
                    <div class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 bg-slate-50/50 px-3.5 py-2">
                        <div class="text-[11px] text-slate-500">
                            Showing
                            <span class="font-semibold text-slate-700 tabular-nums">{{ number_format($beneficiaries->firstItem() ?? 0) }}</span>
                            to
                            <span class="font-semibold text-slate-700 tabular-nums">{{ number_format($beneficiaries->lastItem() ?? 0) }}</span>
                            of
                            <span class="font-semibold text-slate-700 tabular-nums">{{ number_format($beneficiaries->total()) }}</span>
                            records
                        </div>

                        @if ($beneficiaries->hasPages())
                            <div class="flex items-center gap-1">
                                @if ($beneficiaries->onFirstPage())
                                    <span class="inline-flex h-7 items-center gap-0.5 rounded-lg border border-slate-200 bg-slate-50 px-2 text-[11px] font-medium text-slate-300">
                                        <span class="material-symbols-outlined text-[15px]">chevron_left</span>
                                        Prev
                                    </span>
                                @else
                                    <a href="{{ $beneficiaries->previousPageUrl() }}"
                                        class="inline-flex h-7 items-center gap-0.5 rounded-lg border border-slate-200 bg-white px-2 text-[11px] font-medium text-slate-600 transition hover:bg-slate-50">
                                        <span class="material-symbols-outlined text-[15px]">chevron_left</span>
                                        Prev
                                    </a>
                                @endif

                                @php
                                    $currentPage = $beneficiaries->currentPage();
                                    $lastPage = $beneficiaries->lastPage();
                                    $startPage = max(1, $currentPage - 1);
                                    $endPage = min($lastPage, $currentPage + 1);
                                    if ($currentPage === 1) {
                                        $endPage = min($lastPage, 3);
                                    }
                                    if ($currentPage === $lastPage) {
                                        $startPage = max(1, $lastPage - 2);
                                    }
                                @endphp

                                @for ($page = $startPage; $page <= $endPage; $page++)
                                    @if ($page == $currentPage)
                                        <span class="inline-flex h-7 min-w-7 items-center justify-center rounded-lg bg-indigo-600 px-2 text-[11px] font-semibold text-white shadow-sm tabular-nums">
                                            {{ $page }}
                                        </span>
                                    @else
                                        <a href="{{ $beneficiaries->url($page) }}"
                                            class="inline-flex h-7 min-w-7 items-center justify-center rounded-lg border border-slate-200 bg-white px-2 text-[11px] font-medium text-slate-600 transition hover:bg-slate-50 tabular-nums">
                                            {{ $page }}
                                        </a>
                                    @endif
                                @endfor

                                @if ($beneficiaries->hasMorePages())
                                    <a href="{{ $beneficiaries->nextPageUrl() }}"
                                        class="inline-flex h-7 items-center gap-0.5 rounded-lg border border-slate-200 bg-white px-2 text-[11px] font-medium text-slate-600 transition hover:bg-slate-50">
                                        Next
                                        <span class="material-symbols-outlined text-[15px]">chevron_right</span>
                                    </a>
                                @else
                                    <span class="inline-flex h-7 items-center gap-0.5 rounded-lg border border-slate-200 bg-slate-50 px-2 text-[11px] font-medium text-slate-300">
                                        Next
                                        <span class="material-symbols-outlined text-[15px]">chevron_right</span>
                                    </span>
                                @endif
                            </div>
                        @endif
                    </div>
                @endif
            </section>
        </div>
    </main>


    {{-- =========================================================
        CITY FILTER SCRIPT
    ========================================================== --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const districtSelect = document.getElementById('district_id');
            const citySelect = document.getElementById('city_id');

            if (!districtSelect || !citySelect) {
                return;
            }

            function filterCities() {

                const districtId = districtSelect.value;

                Array.from(citySelect.options).forEach(function(option) {

                    if (!option.value) {
                        option.hidden = false;
                        return;
                    }

                    const optionDistrict =
                        option.getAttribute('data-district');

                    option.hidden =
                        districtId !== '' &&
                        optionDistrict !== districtId;

                });


                const selectedOption =
                    citySelect.options[citySelect.selectedIndex];

                if (
                    selectedOption &&
                    selectedOption.hidden
                ) {
                    citySelect.value = '';
                }

            }


            districtSelect.addEventListener(
                'change',
                filterCities
            );


            filterCities();

        });
    </script>

@endsection
