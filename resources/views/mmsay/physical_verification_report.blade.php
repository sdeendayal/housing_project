@extends('layouts.mmsayDepartmentAuth')

@section('title', 'Physical Verification Report')

@section('content')

    <main class="ml-52 min-h-screen bg-slate-50 px-3 sm:px-4 pb-4 pt-[72px]">
        <div class="mx-auto space-y-2.5">

            {{-- Compact Header + Filters Card --}}
            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-3.5 py-2.5">
                    <div class="flex flex-wrap items-center gap-2.5 min-w-0">
                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">
                            <span class="material-symbols-outlined text-[18px]">fact_check</span>
                        </div>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h1 class="text-base font-bold tracking-tight text-slate-900 leading-tight">
                                    Physical Verification Report
                                </h1>
                                <span class="inline-flex items-center gap-1 rounded-md border border-indigo-100 bg-indigo-50 px-2 py-0.5 text-[10px] font-bold text-indigo-700">
                                    Total: {{ number_format($grandTotal->total) }}
                                </span>
                            </div>
                            <p class="text-[11px] text-slate-500 leading-tight mt-0.5">
                                Mukhyamantri Shehri Awas Yojana (MMSAY) - Phase-1 &middot; Category-wise plots allotted
                            </p>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="flex shrink-0 items-center gap-1.5">
                        <a href="{{ route('physical-verification.report.print', request()->query()) }}" target="_blank"
                            class="inline-flex h-8 items-center gap-1.5 rounded-lg bg-red-600 px-3 text-[11px] font-semibold text-white shadow-sm transition hover:bg-red-700 whitespace-nowrap">
                            <span class="material-symbols-outlined text-[15px]">print</span>
                            Print
                        </a>

                        <a href="{{ route('physical-verification.report.csv', request()->query()) }}"
                            class="inline-flex h-8 items-center gap-1.5 rounded-lg bg-emerald-600 px-3 text-[11px] font-semibold text-white shadow-sm transition hover:bg-emerald-700 whitespace-nowrap">
                            <span class="material-symbols-outlined text-[15px]">download</span>
                            CSV
                        </a>
                    </div>
                </div>

                {{-- Compact Filter Form --}}
                <form method="GET" action="{{ route('physical-verification.report') }}"
                    class="grid grid-cols-1 items-end gap-2 bg-slate-50/50 px-3.5 py-2.5 sm:grid-cols-2 lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_minmax(0,1fr)_auto]">

                    {{-- Phase --}}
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

                    {{-- District --}}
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

                    {{-- Town / ULB --}}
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

                    {{-- Actions --}}
                    <div class="flex items-center gap-1.5 sm:col-span-2 lg:col-span-1">
                        <button type="submit"
                            class="inline-flex h-8 flex-1 lg:flex-none items-center justify-center gap-1 rounded-lg bg-orange-600 px-4 text-[11px] font-semibold text-white shadow-sm transition hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-200 whitespace-nowrap">
                            <span class="material-symbols-outlined text-[15px]">filter_alt</span>
                            Apply
                        </button>

                        <a href="{{ route('physical-verification.report') }}" title="Reset Filters"
                            class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-500 transition hover:border-red-200 hover:bg-red-50 hover:text-red-500">
                            <span class="material-symbols-outlined text-[16px]">restart_alt</span>
                        </a>
                    </div>
                </form>
            </div>

            {{-- Compact Report Table Card --}}
            <div class="w-full overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="w-full overflow-x-auto">
                    <table class="w-full min-w-[680px] border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50">
                                <th rowspan="2"
                                    class="w-12 border-b border-r border-slate-200 px-2.5 py-2 text-center align-middle text-[10px] font-bold uppercase tracking-wide text-slate-600 whitespace-nowrap">
                                    S.No.
                                </th>
                                <th rowspan="2"
                                    class="border-b border-r border-slate-200 px-3 py-2 text-left align-middle text-[10px] font-bold uppercase tracking-wide text-slate-600 whitespace-nowrap">
                                    Town / ULB
                                </th>
                                <th colspan="4"
                                    class="border-b border-slate-200 px-3 py-1.5 text-center text-[10.5px] font-bold uppercase tracking-wide text-slate-700">
                                    Category-wise Plots Allotted
                                </th>
                                <th rowspan="2"
                                    class="w-28 border-b border-l border-slate-200 px-3 py-2 text-center align-middle text-[10px] font-bold uppercase tracking-wide text-slate-700 whitespace-nowrap">
                                    Total Allotted
                                </th>
                            </tr>
                            <tr class="bg-slate-50/80">
                                <th class="border-b border-r border-slate-200 px-2.5 py-1.5 text-center text-[11px] font-semibold text-slate-700 whitespace-nowrap">
                                    Ghumantu Jati <span class="text-[10px] font-normal text-slate-400">(1)</span>
                                </th>
                                <th class="border-b border-r border-slate-200 px-2.5 py-1.5 text-center text-[11px] font-semibold text-slate-700 whitespace-nowrap">
                                    Widows <span class="text-[10px] font-normal text-slate-400">(2)</span>
                                </th>
                                <th class="border-b border-r border-slate-200 px-2.5 py-1.5 text-center text-[11px] font-semibold text-slate-700 whitespace-nowrap">
                                    Scheduled Caste <span class="text-[10px] font-normal text-slate-400">(3)</span>
                                </th>
                                <th class="border-b border-slate-200 px-2.5 py-1.5 text-center text-[11px] font-semibold text-slate-700 whitespace-nowrap">
                                    Others <span class="text-[10px] font-normal text-slate-400">(4)</span>
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @forelse($report as $index => $row)
                                <tr class="bg-white transition hover:bg-indigo-50/40">
                                    <td class="border-r border-slate-100 px-2.5 py-1.5 text-center text-[11px] text-slate-500">
                                        {{ $index + 1 }}
                                    </td>

                                    <td class="border-r border-slate-100 px-3 py-1.5">
                                        <span class="text-[11.5px] font-semibold text-slate-800">
                                            {{ $row->town_ulb }}
                                        </span>
                                    </td>

                                    <td class="px-2.5 py-1.5 text-center text-[11.5px] tabular-nums">
                                        @if ($row->ghumantu_jati > 0)
                                            <a href="{{ route('physical-verification.report.details', [
                                                'phase' => request('phase', '1'),
                                                'district_id' => request('district_id'),
                                                'city_id' => $row->CityId,
                                                'category' => 'ghumantu',
                                            ]) }}"
                                                class="font-semibold text-indigo-600 hover:text-indigo-800 hover:underline">
                                                {{ number_format($row->ghumantu_jati) }}
                                            </a>
                                        @else
                                            <span class="text-slate-400">0</span>
                                        @endif
                                    </td>

                                    <td class="px-2.5 py-1.5 text-center text-[11.5px] tabular-nums">
                                        @if ($row->widows > 0)
                                            <a href="{{ route('physical-verification.report.details', [
                                                'phase' => request('phase', '1'),
                                                'district_id' => request('district_id'),
                                                'city_id' => $row->CityId,
                                                'category' => 'widow',
                                            ]) }}"
                                                class="font-semibold text-indigo-600 hover:text-indigo-800 hover:underline">
                                                {{ number_format($row->widows) }}
                                            </a>
                                        @else
                                            <span class="text-slate-400">0</span>
                                        @endif
                                    </td>

                                    <td class="px-2.5 py-1.5 text-center text-[11.5px] tabular-nums">
                                        @if ($row->scheduled_caste > 0)
                                            <a href="{{ route('physical-verification.report.details', [
                                                'phase' => request('phase', '1'),
                                                'district_id' => request('district_id'),
                                                'city_id' => $row->CityId,
                                                'category' => 'scheduled_caste',
                                            ]) }}"
                                                class="font-semibold text-indigo-600 hover:text-indigo-800 hover:underline">
                                                {{ number_format($row->scheduled_caste) }}
                                            </a>
                                        @else
                                            <span class="text-slate-400">0</span>
                                        @endif
                                    </td>

                                    <td class="px-2.5 py-1.5 text-center text-[11.5px] tabular-nums">
                                        @if ($row->others > 0)
                                            <a href="{{ route('physical-verification.report.details', [
                                                'phase' => request('phase', '1'),
                                                'district_id' => request('district_id'),
                                                'city_id' => $row->CityId,
                                                'category' => 'others',
                                            ]) }}"
                                                class="font-semibold text-indigo-600 hover:text-indigo-800 hover:underline">
                                                {{ number_format($row->others) }}
                                            </a>
                                        @else
                                            <span class="text-slate-400">0</span>
                                        @endif
                                    </td>

                                    <td class="border-l border-slate-100 px-3 py-1.5 text-center text-[11.5px] font-bold tabular-nums text-slate-900">
                                        {{ number_format($row->total) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-8 text-center">
                                        <span class="material-symbols-outlined text-3xl text-slate-300">folder_open</span>
                                        <p class="mt-1.5 text-xs font-medium text-slate-500">No records found</p>
                                    </td>
                                </tr>
                            @endforelse

                            {{-- Grand Total --}}
                            <tr class="bg-slate-100/90 font-bold">
                                <td class="border-t-2 border-slate-300 px-2.5 py-2"></td>
                                <td class="border-t-2 border-slate-300 px-3 py-2 text-xs uppercase tracking-wide text-slate-800">
                                    Total
                                </td>
                                <td class="border-t-2 border-slate-300 px-2.5 py-2 text-center text-xs tabular-nums text-slate-900">
                                    {{ number_format($grandTotal->ghumantu_jati) }}
                                </td>
                                <td class="border-t-2 border-slate-300 px-2.5 py-2 text-center text-xs tabular-nums text-slate-900">
                                    {{ number_format($grandTotal->widows) }}
                                </td>
                                <td class="border-t-2 border-slate-300 px-2.5 py-2 text-center text-xs tabular-nums text-slate-900">
                                    {{ number_format($grandTotal->scheduled_caste) }}
                                </td>
                                <td class="border-t-2 border-slate-300 px-2.5 py-2 text-center text-xs tabular-nums text-slate-900">
                                    {{ number_format($grandTotal->others) }}
                                </td>
                                <td class="border-l border-t-2 border-slate-300 px-3 py-2 text-center text-sm font-extrabold tabular-nums text-indigo-700">
                                    {{ number_format($grandTotal->total) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>

@endsection
