@extends('layouts.mmsayDepartmentAuth')

@section('title', 'Physical Verification - Caste Wise')

@section('content')

    <main class="ml-52 min-h-screen bg-slate-50 px-3 sm:px-4 pb-4 pt-[72px]">

        <div class="mx-auto space-y-2.5">

            {{-- Compact Header + Filters Card --}}
            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-3.5 py-2.5">
                    <div class="flex flex-wrap items-center gap-2.5 min-w-0">
                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">
                            <span class="material-symbols-outlined text-[18px]">group</span>
                        </div>
                        <div class="min-w-0">
                            <h1 class="text-base font-bold tracking-tight text-slate-900 leading-tight">
                                Physical Verification Report (Caste Wise)
                            </h1>
                            <p class="text-[11px] text-slate-500 leading-tight mt-0.5">
                                MMSAY (1st Phase) - One Marla Plots Allotment done in June 2024
                            </p>
                        </div>
                    </div>

                    <div class="flex shrink-0 items-center gap-1.5">
                        <a href="{{ route('physical-verification.eligible-caste-wise.print', request()->query()) }}"
                            target="_blank"
                            class="inline-flex h-8 items-center gap-1.5 rounded-lg bg-red-600 px-3 text-[11px] font-semibold text-white shadow-sm transition hover:bg-red-700 whitespace-nowrap">
                            <span class="material-symbols-outlined text-[15px]">print</span>
                            Print
                        </a>

                        <a href="{{ route('physical-verification.eligible-caste-wise.csv', request()->query()) }}"
                            class="inline-flex h-8 items-center gap-1.5 rounded-lg bg-emerald-600 px-3 text-[11px] font-semibold text-white shadow-sm transition hover:bg-emerald-700 whitespace-nowrap">
                            <span class="material-symbols-outlined text-[15px]">download</span>
                            CSV
                        </a>
                    </div>
                </div>

                {{-- Compact Filter Form --}}
                <form method="GET" action="{{ route('physical-verification.eligible-caste-wise') }}"
                    class="grid grid-cols-1 items-end gap-2 bg-slate-50/50 px-3.5 py-2.5 sm:grid-cols-2 lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_minmax(0,1fr)_auto]">

                    {{-- PHASE --}}
                    <div>
                        <label for="phase" class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">
                            Phase
                        </label>
                        <div class="relative">
                            <span class="material-symbols-outlined pointer-events-none absolute left-2.5 top-1/2 z-10 -translate-y-1/2 text-[16px] text-indigo-500">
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
                            <span class="material-symbols-outlined pointer-events-none absolute left-2.5 top-1/2 z-10 -translate-y-1/2 text-[16px] text-indigo-500">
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

                    {{-- TOWN / ULB - DEPENDENT ON DISTRICT --}}
                    <div>
                        <label for="city_id" class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">
                            Town / ULB
                        </label>
                        <div class="relative">
                            <span class="material-symbols-outlined pointer-events-none absolute left-2.5 top-1/2 z-10 -translate-y-1/2 text-[16px] text-indigo-500">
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

                    {{-- ACTIONS --}}
                    <div class="flex items-center gap-1.5 sm:col-span-2 lg:col-span-1">
                        <button type="submit"
                            class="inline-flex h-8 flex-1 lg:flex-none items-center justify-center gap-1 rounded-lg bg-orange-600 px-4 text-[11px] font-semibold text-white shadow-sm transition hover:bg-orange-700 whitespace-nowrap">
                            <span class="material-symbols-outlined text-[15px]">filter_alt</span>
                            Apply
                        </button>

                        <a href="{{ route('physical-verification.eligible-caste-wise') }}" title="Reset Filters"
                            class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-500 transition hover:border-red-200 hover:bg-red-50 hover:text-red-500">
                            <span class="material-symbols-outlined text-[16px]">restart_alt</span>
                        </a>
                    </div>
                </form>
            </div>

            {{-- REPORT --}}
            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

                {{-- Compact Report Header + Inline KPIs --}}
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 px-3.5 py-2">
                    <div class="min-w-0">
                        <h2 class="text-xs font-bold text-slate-800 leading-tight">
                            Status after verification of {{ number_format($grandTotalPlots) }} plots
                        </h2>
                        <p class="text-[10px] text-slate-500 leading-tight mt-0.5">
                            Eligible caste-wise count and final not eligible count
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-1.5">
                        <div class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1">
                            <span class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Total Plots</span>
                            <span class="text-xs font-bold text-slate-900 tabular-nums">{{ number_format($grandTotalPlots) }}</span>
                        </div>
                        <div class="inline-flex items-center gap-1.5 rounded-lg border border-emerald-200 bg-emerald-50 px-2.5 py-1">
                            <span class="text-[10px] font-semibold uppercase tracking-wide text-emerald-700">Eligible</span>
                            <span class="text-xs font-bold text-emerald-700 tabular-nums">{{ number_format($grandEligible) }}</span>
                        </div>
                        <div class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 bg-red-50 px-2.5 py-1">
                            <span class="text-[10px] font-semibold uppercase tracking-wide text-red-700">Not Eligible</span>
                            <span class="text-xs font-bold text-red-700 tabular-nums">{{ number_format($grandNotEligible) }}</span>
                        </div>
                    </div>
                </div>

                {{-- TABLE --}}
                <div class="w-full overflow-x-auto">
                    <table class="w-full min-w-[700px] border-collapse text-[11px]">
                        <thead>
                            <tr class="bg-slate-50 text-[10px] font-bold uppercase tracking-wide text-slate-600">
                                <th rowspan="2" class="w-11 whitespace-nowrap border border-slate-200 px-2 py-2 text-center">
                                    S.N.
                                </th>
                                <th rowspan="2" class="border border-slate-200 px-2.5 py-2 text-left">
                                    Towns
                                </th>
                                <th rowspan="2" class="border border-slate-200 px-2 py-2 text-center leading-tight">
                                    Plots Allotted<br><span class="font-medium text-slate-400">Year 2024</span>
                                </th>
                                <th colspan="5" class="border border-slate-200 px-2 py-1.5 text-center bg-indigo-50/50 text-indigo-800">
                                    Eligible Allottees - Caste Wise
                                </th>
                                <th rowspan="2" class="border border-slate-200 px-2 py-2 text-center text-red-700">
                                    Not Eligible
                                </th>
                            </tr>

                            <tr class="bg-slate-50 text-[10px] font-semibold text-slate-600">
                                <th class="border border-slate-200 px-2 py-1.5 text-center">Ghumantu</th>
                                <th class="border border-slate-200 px-2 py-1.5 text-center">Widow</th>
                                <th class="border border-slate-200 px-2 py-1.5 text-center">SC</th>
                                <th class="border border-slate-200 px-2 py-1.5 text-center">Others</th>
                                <th class="border border-slate-200 px-2 py-1.5 text-center text-emerald-700 bg-emerald-50/40">Total Eligible</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @forelse ($rows as $index => $row)
                                @php
                                    /*
                                    |--------------------------------------------------------------------------
                                    | Common parameters for this Town
                                    |--------------------------------------------------------------------------
                                    */
                                    $townParams = [
                                        'phase' => request('phase', '1'),
                                        'district_id' => $row->DistrictId,
                                        'city_id' => $row->CityId,
                                    ];

                                    /*
                                    |--------------------------------------------------------------------------
                                    | Category URL Helper
                                    |--------------------------------------------------------------------------
                                    */
                                    $detailUrl = function ($category) use ($townParams) {
                                        return route(
                                            'physical-verification.report.details',
                                            array_merge($townParams, [
                                                'category' => $category,
                                            ]),
                                        );
                                    };
                                @endphp

                                <tr class="transition hover:bg-indigo-50/30">
                                    <td class="border border-slate-200 px-2 py-1.5 text-center text-slate-500 tabular-nums">
                                        {{ $index + 1 }}
                                    </td>

                                    <td class="border border-slate-200 px-2.5 py-1.5 font-medium text-slate-800 whitespace-nowrap">
                                        <a href="{{ $detailUrl('all') }}"
                                            class="font-semibold text-indigo-600 hover:text-indigo-800 hover:underline">
                                            {{ $row->CityName }}
                                        </a>
                                    </td>

                                    <td class="border border-slate-200 px-2 py-1.5 text-center font-semibold tabular-nums">
                                        <a href="{{ $detailUrl('all') }}"
                                            class="font-bold text-indigo-600 hover:text-indigo-800 hover:underline">
                                            {{ number_format($row->plots_allotted) }}
                                        </a>
                                    </td>

                                    <td class="border border-slate-200 px-2 py-1.5 text-center tabular-nums">
                                        <a href="{{ $detailUrl('ghumantu') }}"
                                            class="font-semibold text-indigo-600 hover:text-indigo-800 hover:underline">
                                            {{ number_format($row->ghumantu) }}
                                        </a>
                                    </td>

                                    <td class="border border-slate-200 px-2 py-1.5 text-center tabular-nums">
                                        <a href="{{ $detailUrl('widow') }}"
                                            class="font-semibold text-indigo-600 hover:text-indigo-800 hover:underline">
                                            {{ number_format($row->widow) }}
                                        </a>
                                    </td>

                                    <td class="border border-slate-200 px-2 py-1.5 text-center tabular-nums">
                                        <a href="{{ $detailUrl('scheduled_caste') }}"
                                            class="font-semibold text-indigo-600 hover:text-indigo-800 hover:underline">
                                            {{ number_format($row->scheduled_caste) }}
                                        </a>
                                    </td>

                                    <td class="border border-slate-200 px-2 py-1.5 text-center tabular-nums">
                                        <a href="{{ $detailUrl('others') }}"
                                            class="font-semibold text-indigo-600 hover:text-indigo-800 hover:underline">
                                            {{ number_format($row->others) }}
                                        </a>
                                    </td>

                                    <td class="border border-slate-200 px-2 py-1.5 text-center font-bold bg-emerald-50/20 tabular-nums">
                                        <a href="{{ $detailUrl('eligible') }}"
                                            class="font-bold text-emerald-600 hover:text-emerald-800 hover:underline">
                                            {{ number_format($row->eligible_total) }}
                                        </a>
                                    </td>

                                    <td class="border border-slate-200 px-2 py-1.5 text-center font-bold tabular-nums">
                                        <a href="{{ $detailUrl('not_eligible') }}"
                                            class="font-bold text-red-600 hover:text-red-800 hover:underline">
                                            {{ number_format($row->not_eligible) }}
                                        </a>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="9" class="border border-slate-200 px-4 py-6 text-center text-xs text-slate-500">
                                        No records found.
                                    </td>
                                </tr>
                            @endforelse

                            {{-- GRAND TOTAL --}}
                            <tr class="bg-slate-100 font-bold">
                                <td colspan="2" class="border border-slate-200 px-2.5 py-2 text-center text-slate-800 uppercase tracking-wide text-[10px]">
                                    Total
                                </td>

                                <td class="border border-slate-200 px-2 py-2 text-center tabular-nums">
                                    <a href="{{ route('physical-verification.report.details', array_merge(request()->query(), ['category' => 'all'])) }}"
                                        class="font-bold text-indigo-700 hover:text-indigo-900 hover:underline">
                                        {{ number_format($grandTotalPlots) }}
                                    </a>
                                </td>

                                <td class="border border-slate-200 px-2 py-2 text-center tabular-nums">
                                    <a href="{{ route('physical-verification.report.details', array_merge(request()->query(), ['category' => 'ghumantu'])) }}"
                                        class="font-bold text-indigo-700 hover:text-indigo-900 hover:underline">
                                        {{ number_format($grandGhumantu) }}
                                    </a>
                                </td>

                                <td class="border border-slate-200 px-2 py-2 text-center tabular-nums">
                                    <a href="{{ route('physical-verification.report.details', array_merge(request()->query(), ['category' => 'widow'])) }}"
                                        class="font-bold text-indigo-700 hover:text-indigo-900 hover:underline">
                                        {{ number_format($grandWidow) }}
                                    </a>
                                </td>

                                <td class="border border-slate-200 px-2 py-2 text-center tabular-nums">
                                    <a href="{{ route(
                                        'physical-verification.report.details',
                                        array_merge(request()->query(), ['category' => 'scheduled_caste']),
                                    ) }}"
                                        class="font-bold text-indigo-700 hover:text-indigo-900 hover:underline">
                                        {{ number_format($grandScheduledCaste) }}
                                    </a>
                                </td>

                                <td class="border border-slate-200 px-2 py-2 text-center tabular-nums">
                                    <a href="{{ route('physical-verification.report.details', array_merge(request()->query(), ['category' => 'others'])) }}"
                                        class="font-bold text-indigo-700 hover:text-indigo-900 hover:underline">
                                        {{ number_format($grandOthers) }}
                                    </a>
                                </td>

                                <td class="border border-slate-200 px-2 py-2 text-center bg-emerald-50/50 tabular-nums">
                                    <a href="{{ route('physical-verification.report.details', array_merge(request()->query(), ['category' => 'eligible'])) }}"
                                        class="font-bold text-emerald-700 hover:text-emerald-900 hover:underline">
                                        {{ number_format($grandEligible) }}
                                    </a>
                                </td>

                                <td class="border border-slate-200 px-2 py-2 text-center tabular-nums">
                                    <a href="{{ route(
                                        'physical-verification.report.details',
                                        array_merge(request()->query(), ['category' => 'not_eligible']),
                                    ) }}"
                                        class="font-bold text-red-700 hover:text-red-900 hover:underline">
                                        {{ number_format($grandNotEligible) }}
                                    </a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>


    {{-- DISTRICT -> CITY DEPENDENCY --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const district = document.getElementById('district_id');
            const city = document.getElementById('city_id');

            if (!district || !city) {
                return;
            }

            const selectedCity =
                @json((string) request('city_id'));

            function filterCities() {

                const districtId = district.value;

                let selectedStillValid = false;

                Array.from(city.options).forEach(function(option) {

                    if (option.value === '') {
                        option.hidden = false;
                        return;
                    }

                    const optionDistrict =
                        option.dataset.district || '';

                    const visible =
                        districtId === '' ||
                        optionDistrict === districtId;

                    option.hidden = !visible;

                    if (
                        visible &&
                        option.value === selectedCity
                    ) {
                        selectedStillValid = true;
                    }

                });

                if (
                    districtId !== '' &&
                    city.value !== '' &&
                    !selectedStillValid
                ) {
                    city.value = '';
                }
            }

            filterCities();

            district.addEventListener(
                'change',
                function() {
                    filterCities();
                }
            );

        });
    </script>

@endsection
