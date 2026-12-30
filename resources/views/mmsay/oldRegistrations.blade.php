@extends('layouts.mmsayDepartmentAuth')

@section('title', 'MMSAY - Property Registrations')

@section('content')
    @php
        $propertyDetails = static function ($value): array {
            $decoded = json_decode((string) $value, true);

            if (!is_array($decoded)) {
                return trim((string) $value) !== '' ? [['label' => 'Details', 'value' => trim((string) $value)]] : [];
            }

            $details = [];
            foreach ($decoded as $key => $item) {
                if ($key === 'id' || $item === null || $item === '') {
                    continue;
                }

                $displayValue = is_array($item)
                    ? implode(', ', array_filter(array_map('strval', $item)))
                    : (string) $item;

                if ($displayValue !== '') {
                    $details[] = [
                        'label' => ucwords(str_replace(['_', '-'], ' ', (string) $key)),
                        'value' => $displayValue,
                    ];
                }
            }

            return $details;
        };
    @endphp

    <main class="ml-52 min-h-screen bg-slate-50 px-3 sm:px-4 pb-4 pt-[72px]">
        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-3.5 py-2.5">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-2.5">
                    <div class="flex flex-wrap items-center gap-2 min-w-0">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">
                            <span class="material-symbols-outlined text-[18px]">person_add</span>
                        </span>
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 class="text-base font-bold text-slate-900 leading-tight">Property Registration</h1>
                            <span class="inline-flex items-center gap-1 rounded-md border border-slate-200 bg-slate-50 px-2 py-0.5 text-[10px] font-medium text-slate-500">
                                <strong class="font-bold text-slate-700">{{ number_format($registrations->total()) }}</strong> records
                            </span>
                        </div>
                    </div>

                    <div class="flex shrink-0 items-center gap-1.5">
                        <a href="{{ route('old-registrations.csv', request()->query()) }}"
                            class="inline-flex h-8 items-center justify-center gap-1.5 rounded-lg bg-teal-600 px-3 text-[11px] font-semibold text-white transition hover:bg-teal-700 whitespace-nowrap">
                            <span class="material-symbols-outlined text-[15px]">download</span> CSV
                        </a>

                        <a href="{{ route('old-registrations.print', request()->query()) }}" target="_blank"
                            class="inline-flex h-8 items-center justify-center gap-1.5 rounded-lg bg-slate-800 px-3 text-[11px] font-semibold text-white transition hover:bg-slate-900 whitespace-nowrap">
                            <span class="material-symbols-outlined text-[15px]">print</span> Print
                        </a>
                    </div>
                </div>

                <form method="GET" action="{{ route('old-registrations.index') }}"
                    class="grid grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-[minmax(190px,1.5fr)_minmax(0,1fr)_minmax(0,1fr)_minmax(0,1fr)_auto]">

                    <div class="relative">
                        <span
                            class="material-symbols-outlined pointer-events-none absolute left-2.5 top-1/2 -translate-y-1/2 text-[16px] text-slate-400">search</span>
                        <input type="search" name="search" value="{{ $filters['search'] }}"
                            placeholder="Application, name, mobile..."
                            class="h-8 w-full rounded-lg border border-slate-200 bg-white pl-8 pr-2.5 text-[11px] outline-none transition focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100">
                    </div>

                    <select name="district_id" id="district_id"
                        class="h-8 rounded-lg border border-slate-200 bg-white px-2.5 text-[11px] outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100">
                        <option value="">All Districts</option>
                        @foreach ($districts as $district)
                            <option value="{{ $district->DistrictId }}" @selected($filters['district_id'] == $district->DistrictId)>
                                {{ $district->DistrictName }}
                            </option>
                        @endforeach
                    </select>

                    <select name="city_id" id="city_id" @disabled(!$filters['district_id'])
                        class="h-8 rounded-lg border border-slate-200 bg-white px-2.5 text-[11px] outline-none disabled:bg-slate-100 disabled:text-slate-400 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100">
                        <option value="">{{ $filters['district_id'] ? 'All Cities' : 'Select district first' }}
                        </option>
                        @foreach ($cities as $city)
                            <option value="{{ $city->CityId }}" @selected($filters['city_id'] == $city->CityId)>
                                {{ $city->CityName }}
                            </option>
                        @endforeach
                    </select>

                    <select name="sector_id" id="sector_id" @disabled(!$filters['city_id'])
                        class="h-8 rounded-lg border border-slate-200 bg-white px-2.5 text-[11px] outline-none disabled:bg-slate-100 disabled:text-slate-400 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100">
                        <option value="">{{ $filters['city_id'] ? 'All Sectors' : 'Select city first' }}</option>
                        @foreach ($sectors as $sector)
                            <option value="{{ $sector->SectorId }}" @selected($filters['sector_id'] == $sector->SectorId)>
                                {{ $sector->SectorName }}
                            </option>
                        @endforeach
                    </select>

                    <div class="flex gap-1.5 sm:col-span-2 lg:col-span-1">
                        <button type="submit"
                            class="inline-flex h-8 flex-1 lg:flex-none items-center justify-center gap-1 rounded-lg bg-indigo-600 px-3.5 text-[11px] font-semibold text-white transition hover:bg-indigo-700 whitespace-nowrap">
                            <span class="material-symbols-outlined text-[15px]">filter_alt</span> Filter
                        </button>

                        <a href="{{ route('old-registrations.index') }}" title="Reset"
                            class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-500 transition hover:bg-slate-50">
                            <span class="material-symbols-outlined text-[16px]">restart_alt</span>
                        </a>
                    </div>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-[780px] w-full text-left text-[11px]">
                    <thead
                        class="border-b border-slate-200 bg-slate-50 text-[9.5px] font-bold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="w-12 px-2 py-2 text-center whitespace-nowrap">#</th>
                            <th class="px-2.5 py-2 whitespace-nowrap">ID / App</th>
                            <th class="px-2.5 py-2 whitespace-nowrap">Applicant</th>
                            <th class="px-2.5 py-2 whitespace-nowrap">Location</th>
                            <th class="px-2.5 py-2 whitespace-nowrap">Family / Member</th>
                            <th class="px-2.5 py-2 whitespace-nowrap">Profile</th>
                            <th class="px-2.5 py-2 whitespace-nowrap">Registered</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($registrations as $row)
                            <tr class="transition hover:bg-indigo-50/30">
                                <td class="px-2 py-2 text-center font-semibold text-slate-500 whitespace-nowrap">
                                    {{ number_format(($registrations->firstItem() ?? 1) + $loop->index) }}
                                </td>
                                <td class="px-2.5 py-2 whitespace-nowrap">
                                    <p class="font-bold text-slate-900 leading-tight">{{ $row->application_number ?: '-' }}</p>
                                    <p class="mt-0.5 text-[9.5px] text-slate-400">#{{ $row->id }}</p>
                                </td>
                                <td class="px-2.5 py-2">
                                    <p class="font-semibold text-slate-900 leading-tight">{{ $row->fullName ?: '-' }}</p>
                                    <p class="mt-0.5 text-[9.5px] text-slate-400 whitespace-nowrap">{{ $row->mobileNo ?: '-' }} · Father: {{ $row->fatherFullName ?: '-' }}</p>
                                </td>

                                <td class="px-2.5 py-2">
                                    <p class="font-medium text-slate-700 leading-tight">{{ $row->districtName ?: '-' }}</p>
                                    <p class="mt-0.5 text-[9.5px] text-slate-400 leading-tight">
                                        {{ $row->btName ?: '-' }} / {{ $row->wvName ?: '-' }}
                                    </p>
                                </td>
                                <td class="px-2.5 py-2 whitespace-nowrap">
                                    <p class="font-medium text-slate-700 leading-tight">{{ $row->family_id ?: '-' }}</p>
                                    <p class="mt-0.5 text-[9.5px] text-slate-400">{{ $row->memberID ?: '-' }}</p>
                                </td>
                                <td class="px-2.5 py-2">
                                    <p class="font-medium text-slate-700 leading-tight">
                                        {{ $row->gender ?: '-' }} · {{ $row->age ?: '-' }}y
                                    </p>
                                    <p class="mt-0.5 text-[9.5px] text-slate-400 leading-tight">
                                        {{ $row->casteCategoryName ?: '-' }} · {{ $row->occupationName ?: '-' }}
                                    </p>
                                </td>
                                <td class="px-2.5 py-2 whitespace-nowrap">
                                    <p class="font-medium text-slate-700 leading-tight">
                                        {{ $row->created_at ? \Carbon\Carbon::parse($row->created_at)->format('d M Y') : '-' }}
                                    </p>
                                    <p class="mt-0.5 text-[9.5px] text-slate-400">PIN: {{ $row->pinCode ?: '-' }}</p>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-10 text-center text-xs text-slate-400">
                                    No registration record found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($registrations->hasPages())
                <div
                    class="flex flex-col gap-3 border-t border-slate-100 bg-white px-5 py-4
               sm:flex-row sm:items-center sm:justify-between">

                    {{-- Record count --}}
                    <p class="text-xs text-slate-500">
                        Showing
                        <span class="font-semibold text-slate-800">
                            {{ number_format($registrations->firstItem()) }}
                        </span>
                        to
                        <span class="font-semibold text-slate-800">
                            {{ number_format($registrations->lastItem()) }}
                        </span>
                        of
                        <span class="font-semibold text-slate-800">
                            {{ number_format($registrations->total()) }}
                        </span>
                        records
                    </p>

                    <nav class="flex flex-wrap items-center gap-1" aria-label="Pagination">

                        {{-- Previous --}}
                        @if ($registrations->onFirstPage())
                            <span
                                class="inline-flex h-9 cursor-not-allowed items-center gap-1 rounded-lg
                           border border-slate-200 bg-slate-50 px-3 text-xs font-medium
                           text-slate-300">
                                <span class="material-symbols-outlined text-[16px]">
                                    chevron_left
                                </span>
                                Previous
                            </span>
                        @else
                            <a href="{{ $registrations->previousPageUrl() }}"
                                class="inline-flex h-9 items-center gap-1 rounded-lg border border-slate-200
                           bg-white px-3 text-xs font-medium text-slate-600 transition
                           hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600">
                                <span class="material-symbols-outlined text-[16px]">
                                    chevron_left
                                </span>
                                Previous
                            </a>
                        @endif

                        {{-- First page --}}
                        @if ($registrations->currentPage() > 3)
                            <a href="{{ $registrations->url(1) }}"
                                class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg
                           border border-slate-200 bg-white px-2 text-xs font-medium
                           text-slate-600 hover:border-indigo-200 hover:bg-indigo-50">
                                1
                            </a>

                            @if ($registrations->currentPage() > 4)
                                <span class="inline-flex h-9 min-w-7 items-center justify-center text-slate-400">
                                    &hellip;
                                </span>
                            @endif
                        @endif

                        {{-- Nearby pages --}}
                        @foreach ($registrations->getUrlRange(max(1, $registrations->currentPage() - 2), min($registrations->lastPage(), $registrations->currentPage() + 2)) as $page => $url)
                            @if ($page === $registrations->currentPage())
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
                        @if ($registrations->currentPage() < $registrations->lastPage() - 2)
                            @if ($registrations->currentPage() < $registrations->lastPage() - 3)
                                <span class="inline-flex h-9 min-w-7 items-center justify-center text-slate-400">
                                    &hellip;
                                </span>
                            @endif

                            <a href="{{ $registrations->url($registrations->lastPage()) }}"
                                class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg
                           border border-slate-200 bg-white px-2 text-xs font-medium
                           text-slate-600 hover:border-indigo-200 hover:bg-indigo-50">
                                {{ $registrations->lastPage() }}
                            </a>
                        @endif

                        {{-- Next --}}
                        @if ($registrations->hasMorePages())
                            <a href="{{ $registrations->nextPageUrl() }}"
                                class="inline-flex h-9 items-center gap-1 rounded-lg border border-slate-200
                           bg-white px-3 text-xs font-medium text-slate-600 transition
                           hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600">
                                Next
                                <span class="material-symbols-outlined text-[16px]">
                                    chevron_right
                                </span>
                            </a>
                        @else
                            <span
                                class="inline-flex h-9 cursor-not-allowed items-center gap-1 rounded-lg
                           border border-slate-200 bg-slate-50 px-3 text-xs font-medium
                           text-slate-300">
                                Next
                                <span class="material-symbols-outlined text-[16px]">
                                    chevron_right
                                </span>
                            </span>
                        @endif
                    </nav>
                </div>
            @endif
        </section>
    </main>


@endsection
