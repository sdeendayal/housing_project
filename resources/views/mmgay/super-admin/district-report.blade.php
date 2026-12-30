@extends('layouts.mmgayAdmin')

@section('title', 'District Wise Report - Super Admin')

@section('content')

    <main class="min-h-screen bg-slate-100 px-3.5 pb-5 pt-[76px] sm:px-5 ml-[260px] w-[calc(100%-260px)]">

        <div class="space-y-3">

            {{-- Compact Combined Header + Filters Card --}}
            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

                <div class="flex flex-wrap items-center justify-between gap-2.5 border-b border-slate-100 px-4 py-2.5">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                            <span class="material-symbols-outlined text-[18px]">analytics</span>
                        </div>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-base font-bold text-slate-800 leading-tight">
                                    District Wise Report
                                </h2>
                                <span class="inline-flex items-center gap-1 rounded-md border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-[10px] font-bold text-emerald-700 whitespace-nowrap">
                                    <span class="inline-flex h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                    Report Ready
                                </span>
                            </div>
                            <p class="mt-0.5 text-[11px] text-slate-500 leading-tight">
                                Select phase and district to filter the report.
                            </p>
                        </div>
                    </div>

                    {{-- Export Buttons --}}
                    <div class="flex shrink-0 items-center gap-1.5">
                        <a id="districtCsvExportButton" href="{{ route('admin.district.report.csv', request()->query()) }}"
                            class="inline-flex h-8 items-center justify-center gap-1.5 rounded-lg border border-emerald-200 bg-emerald-50 px-3 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-600 hover:text-white hover:border-emerald-600 whitespace-nowrap">
                            <span class="material-symbols-outlined text-[16px]">table_view</span>
                            Excel
                        </a>

                        <a href="{{ route('admin.district.report.print', request()->query()) }}" target="_blank" rel="noopener"
                            class="inline-flex h-8 items-center justify-center gap-1.5 rounded-lg border border-rose-200 bg-rose-50 px-3 text-xs font-semibold text-rose-700 transition hover:bg-rose-600 hover:text-white hover:border-rose-600 whitespace-nowrap">
                            <span class="material-symbols-outlined text-[16px]">picture_as_pdf</span>
                            PDF
                        </a>
                    </div>
                </div>

                <form id="districtReportFilterForm" method="GET" action="{{ route('admin.district.report') }}"
                    class="bg-slate-50/60 px-4 py-2.5">

                    <div class="grid grid-cols-1 items-end gap-2 sm:grid-cols-2 lg:grid-cols-[minmax(0,0.85fr)_minmax(0,1fr)_auto]">

                        {{-- Phase --}}
                        <div class="min-w-0">
                            <label for="phase" class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">
                                Phase
                            </label>
                            <select id="phase" name="phase"
                                class="h-9 w-full rounded-lg border border-slate-300 bg-white px-2.5 pr-8 py-0 text-xs font-medium text-slate-700 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                <option value="">All Phases</option>
                                <option value="1" {{ request('phase') == '1' ? 'selected' : '' }}>Phase 1</option>
                                <option value="2" {{ request('phase') == '2' ? 'selected' : '' }}>Phase 2</option>
                                <option value="3" {{ request('phase') == '3' ? 'selected' : '' }}>Phase 3</option>
                            </select>
                        </div>

                        {{-- District --}}
                        <div class="min-w-0">
                            <label for="district_id" class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">
                                District
                            </label>
                            <select id="district_id" name="district_id"
                                class="h-9 w-full rounded-lg border border-slate-300 bg-white px-2.5 pr-8 py-0 text-xs font-medium text-slate-700 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                <option value="">All Districts</option>
                                @foreach ($districts as $district)
                                    <option value="{{ $district->DistrictId }}"
                                        {{ request('district_id') == $district->DistrictId ? 'selected' : '' }}>
                                        {{ $district->DistrictName }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Filter Buttons --}}
                        <div class="flex items-center gap-1.5 sm:col-span-2 lg:col-span-1">
                            <button id="districtReportApplyButton" type="submit"
                                class="inline-flex h-9 flex-1 lg:flex-none items-center justify-center gap-1.5 rounded-lg bg-gradient-to-r from-blue-600 to-indigo-600 px-4 text-xs font-semibold text-white shadow-sm transition hover:from-blue-700 hover:to-indigo-700 whitespace-nowrap">
                                <span class="material-symbols-outlined text-[16px]">filter_alt</span>
                                Apply
                            </button>

                            <a href="{{ route('admin.district.report') }}" title="Reset Filters"
                                class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-slate-300 bg-white text-slate-600 shadow-sm transition hover:border-red-300 hover:bg-red-50 hover:text-red-600">
                                <span class="material-symbols-outlined text-[17px]">restart_alt</span>
                            </a>
                        </div>
                    </div>

                    {{-- Active Filters --}}
                    @if (request('phase') || request('district_id'))
                        <div class="mt-2.5 flex flex-wrap items-center gap-1.5 border-t border-slate-200/70 pt-2.5">
                            <span class="text-[10px] font-bold uppercase tracking-wide text-slate-500">
                                Active:
                            </span>
                            @if (request('phase'))
                                <span class="inline-flex items-center rounded-full bg-blue-100 px-2.5 py-0.5 text-[11px] font-semibold text-blue-700">
                                    Phase {{ request('phase') }}
                                </span>
                            @endif
                            @if (request('district_id'))
                                @php
                                    $selectedDistrict = $districts->firstWhere('DistrictId', request('district_id'));
                                @endphp
                                @if ($selectedDistrict)
                                    <span class="inline-flex items-center rounded-full bg-violet-100 px-2.5 py-0.5 text-[11px] font-semibold text-violet-700">
                                        {{ $selectedDistrict->DistrictName }}
                                    </span>
                                @endif
                            @endif
                        </div>
                    @endif
                </form>
            </section>

            <!-- COMPACT TABLE CARD -->
            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[820px] text-[11px]">
                        <thead class="bg-blue-600 text-[10px] uppercase tracking-wide text-white">
                            <tr>
                                <th class="w-11 px-2 py-2.5 text-center whitespace-nowrap">S.N.</th>
                                <th class="px-2.5 py-2.5 text-left whitespace-nowrap">District</th>
                                <th class="px-2 py-2.5 text-center whitespace-nowrap">Villages</th>
                                <th class="px-2 py-2.5 text-center whitespace-nowrap">Applicants</th>
                                <th class="px-2 py-2.5 text-center whitespace-nowrap">Allotted</th>
                                <th class="px-2 py-2.5 text-center leading-tight">Approved<br>&amp; Paid</th>
                                <th class="px-2 py-2.5 text-center leading-tight">Approved<br>&amp; Unpaid</th>
                                <th class="px-2 py-2.5 text-center leading-tight">Yet to be<br>Approved</th>
                                <th class="px-2 py-2.5 text-center whitespace-nowrap">Rejected</th>
                                <th class="px-2 py-2.5 text-center whitespace-nowrap">Cancelled</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @forelse ($report as $index => $d)
                                @php
                                    $commonFilters = array_filter([
                                        'phase' => request('phase'),
                                        'district_id' => $d->DistrictId,
                                    ]);

                                    $districtUrl = route('admin.district.report', $commonFilters);
                                    $allottedUrl = route('admin.allotment.report', array_merge($commonFilters));
                                    $approvedPaidUrl = route('admin.allotment.report', array_merge($commonFilters, ['status' => 'approved_paid']));
                                    $approvedUnpaidUrl = route('admin.allotment.report', array_merge($commonFilters, ['status' => 'approved_unpaid']));
                                    $pendingUrl = route('admin.allotment.report', array_merge($commonFilters, ['status' => 'pending']));
                                    $rejectedUrl = route('admin.allotment.report', array_merge($commonFilters, ['status' => 'rejected']));
                                    $cancelledUrl = route('admin.allotment.report', array_merge($commonFilters, ['status' => 'cancelled']));
                                @endphp

                                <tr class="transition-colors hover:bg-blue-50/40">
                                    <td class="px-2 py-1.5 text-center font-medium text-slate-500 tabular-nums">
                                        {{ $index + 1 }}
                                    </td>

                                    <td class="px-2.5 py-1.5 whitespace-nowrap">
                                        <a href="{{ $districtUrl }}"
                                            class="inline-flex items-center gap-1 font-semibold text-blue-700 hover:text-blue-900 hover:underline">
                                            <span class="material-symbols-outlined text-[15px]">location_on</span>
                                            {{ $d->DistrictName }}
                                        </a>
                                    </td>

                                    <td class="px-2 py-1.5 text-center tabular-nums">
                                        <a href="{{ route('admin.village.report', array_merge($commonFilters, ['status' => 'all'])) }}"
                                            class="inline-flex min-w-10 items-center justify-center rounded-md bg-violet-50 px-2 py-0.5 font-semibold text-violet-700 transition hover:bg-violet-100">
                                            {{ number_format($d->VillagesWithPlots) }}
                                        </a>
                                    </td>

                                    <td class="px-2 py-1.5 text-center tabular-nums">
                                        <a href="{{ route('superadmin.applicants.index', array_merge($commonFilters, ['status' => 'all'])) }}"
                                            class="inline-flex min-w-10 items-center justify-center rounded-md bg-cyan-50 px-2 py-0.5 font-semibold text-cyan-700 transition hover:bg-cyan-100">
                                            {{ number_format($d->RegisteredBeneficiaries) }}
                                        </a>
                                    </td>

                                    <td class="px-2 py-1.5 text-center tabular-nums">
                                        <a href="{{ $allottedUrl }}"
                                            class="inline-flex min-w-10 items-center justify-center rounded-md bg-blue-50 px-2 py-0.5 font-semibold text-blue-700 transition hover:bg-blue-100">
                                            {{ number_format($d->AllottedBeneficiaries) }}
                                        </a>
                                    </td>

                                    <td class="px-2 py-1.5 text-center tabular-nums">
                                        <a href="{{ $approvedPaidUrl }}"
                                            class="inline-flex min-w-10 items-center justify-center rounded-md bg-green-50 px-2 py-0.5 font-semibold text-green-700 transition hover:bg-green-100">
                                            {{ number_format($d->ApprovedPaid) }}
                                        </a>
                                    </td>

                                    <td class="px-2 py-1.5 text-center tabular-nums">
                                        <a href="{{ $approvedUnpaidUrl }}"
                                            class="inline-flex min-w-10 items-center justify-center rounded-md bg-yellow-50 px-2 py-0.5 font-semibold text-yellow-700 transition hover:bg-yellow-100">
                                            {{ number_format($d->ApprovedUnpaid) }}
                                        </a>
                                    </td>

                                    <td class="px-2 py-1.5 text-center tabular-nums">
                                        <a href="{{ $pendingUrl }}"
                                            class="inline-flex min-w-10 items-center justify-center rounded-md bg-orange-50 px-2 py-0.5 font-semibold text-orange-700 transition hover:bg-orange-100">
                                            {{ number_format($d->PendingApprovalPayment) }}
                                        </a>
                                    </td>

                                    <td class="px-2 py-1.5 text-center tabular-nums">
                                        <a href="{{ $rejectedUrl }}"
                                            class="inline-flex min-w-10 items-center justify-center rounded-md bg-red-50 px-2 py-0.5 font-semibold text-red-700 transition hover:bg-red-100">
                                            {{ number_format($d->Rejected) }}
                                        </a>
                                    </td>

                                    <td class="px-2 py-1.5 text-center tabular-nums">
                                        <a href="{{ $cancelledUrl }}"
                                            class="inline-flex min-w-10 items-center justify-center rounded-md bg-slate-100 px-2 py-0.5 font-semibold text-slate-700 transition hover:bg-slate-200">
                                            {{ number_format($d->AllotmentCancelled) }}
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="p-6 text-center text-xs text-slate-500">
                                        No records found for the selected filters.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                        <tfoot class="border-t-2 border-slate-200 bg-slate-100 font-bold text-[11px] tabular-nums">
                            <tr>
                                <td></td>
                                <td class="px-2.5 py-2 text-[10px] uppercase tracking-wide text-slate-700">Gross Total</td>
                                <td class="px-2 py-2 text-center">{{ number_format($grossTotal->VillagesWithPlots) }}</td>
                                <td class="px-2 py-2 text-center">{{ number_format($grossTotal->RegisteredBeneficiaries) }}</td>
                                <td class="px-2 py-2 text-center">{{ number_format($grossTotal->AllottedBeneficiaries) }}</td>
                                <td class="px-2 py-2 text-center text-green-700">{{ number_format($grossTotal->ApprovedPaid) }}</td>
                                <td class="px-2 py-2 text-center text-yellow-700">{{ number_format($grossTotal->ApprovedUnpaid) }}</td>
                                <td class="px-2 py-2 text-center text-orange-700">{{ number_format($grossTotal->PendingApprovalPayment) }}</td>
                                <td class="px-2 py-2 text-center text-red-700">{{ number_format($grossTotal->Rejected) }}</td>
                                <td class="px-2 py-2 text-center text-slate-700">{{ number_format($grossTotal->AllotmentCancelled) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </main>
    <div id="excelDownloadPopup"
        class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/40 backdrop-blur-sm">
        <div class="w-80 rounded-2xl bg-white p-6 text-center shadow-xl">

            <svg class="mx-auto h-10 w-10 animate-spin text-emerald-600" xmlns="http://www.w3.org/2000/svg"
                fill="none" viewBox="0 0 24 24">

                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                </circle>

                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                </path>

            </svg>

            <h3 class="mt-4 text-lg font-semibold">
                Preparing Excel...
            </h3>

            <p class="mt-2 text-sm text-gray-500">
                Please wait while your report is being generated.
            </p>

        </div>
    </div>

    <div id="pdfDownloadPopup"
        class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/40 backdrop-blur-sm">
        <div class="w-80 rounded-2xl bg-white p-6 text-center shadow-xl">

            <svg class="mx-auto h-10 w-10 animate-spin text-rose-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 24 24">

                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                </circle>

                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                </path>

            </svg>

            <h3 class="mt-4 text-lg font-semibold">
                Preparing PDF...
            </h3>

            <p class="mt-2 text-sm text-gray-500">
                Please wait while your PDF is being generated.
            </p>

        </div>
    </div>
@endsection
