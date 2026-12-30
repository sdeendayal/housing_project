@extends('layouts.mmgayAdmin')

@section('title', 'Allotment Report')

@section('content')

    <main class="min-h-screen bg-slate-100 px-3.5 pb-5 pt-[76px] sm:px-5 ml-[260px] w-[calc(100%-260px)] overflow-x-hidden">

        <div class="space-y-3">

            {{-- Combined Compact Header + Responsive Filters Card --}}
            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-2.5 border-b border-slate-100 px-4 py-2.5">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-orange-50 text-orange-600">
                            <span class="material-symbols-outlined text-[18px]">assignment_turned_in</span>
                        </div>
                        <div class="min-w-0">
                            <h1 class="text-base sm:text-lg font-bold tracking-tight text-slate-800 leading-tight">
                                Allotment Report
                            </h1>
                            <p class="mt-0.5 text-[11px] text-slate-500 leading-tight">
                                View, search and export allotment records with filters.
                            </p>
                        </div>
                    </div>

                    <div class="flex shrink-0 items-center gap-1.5">
                        <button type="button"
                            class="allotment-download-btn inline-flex h-8 items-center gap-1.5 rounded-lg bg-emerald-600 px-3 text-xs font-semibold text-white shadow-sm transition hover:bg-emerald-700 whitespace-nowrap"
                            data-download-type="excel"
                            data-download-url="{{ route(
                                'admin.allotment.export.excel',
                                request()->only(['phase', 'district_id', 'block_id', 'village_id', 'search', 'status']),
                            ) }}">
                            <span class="material-symbols-outlined text-[16px]">table_view</span>
                            Excel
                        </button>

                        <button type="button"
                            class="allotment-download-btn inline-flex h-8 items-center gap-1.5 rounded-lg bg-red-600 px-3 text-xs font-semibold text-white shadow-sm transition hover:bg-red-700 whitespace-nowrap"
                            data-download-type="pdf"
                            data-download-url="{{ route(
                                'admin.allotment.export.pdf',
                                request()->only(['phase', 'district_id', 'block_id', 'village_id', 'search', 'status']),
                            ) }}">
                            <span class="material-symbols-outlined text-[16px]">picture_as_pdf</span>
                            PDF
                        </button>
                    </div>
                </div>

                {{-- Responsive Single-Row Filters (Zero Overflow) --}}
                <form method="GET" action="{{ route('admin.allotment.report') }}"
                    class="grid grid-cols-1 items-end gap-2 bg-slate-50/60 px-4 py-2.5 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-[minmax(86px,0.7fr)_minmax(105px,1fr)_minmax(100px,0.9fr)_minmax(110px,1fr)_minmax(125px,1.15fr)_auto]">

                    <div class="min-w-0">
                        <label for="phase" class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">
                            Phase
                        </label>
                        <select name="phase" id="phase"
                            class="h-9 w-full rounded-lg border border-slate-300 bg-white px-2.5 pr-8 py-0 text-xs font-medium text-slate-700 outline-none transition focus:border-orange-500 focus:ring-2 focus:ring-orange-100">
                            <option value="">All Phases</option>
                            @foreach ($phases as $phase)
                                <option value="{{ $phase }}" @selected(request('phase') == $phase)>
                                    {{ $phase }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="min-w-0">
                        <label for="district_id" class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">
                            District
                        </label>
                        <select name="district_id" id="district_id"
                            class="h-9 w-full rounded-lg border border-slate-300 bg-white px-2.5 pr-8 py-0 text-xs font-medium text-slate-700 outline-none transition focus:border-orange-500 focus:ring-2 focus:ring-orange-100">
                            <option value="">All Districts</option>
                            @foreach ($districts as $district)
                                <option value="{{ $district->DistrictId }}" @selected(request('district_id') == $district->DistrictId)>
                                    {{ $district->DistrictName }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="min-w-0">
                        <label for="block_id" class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">
                            Block
                        </label>
                        <select name="block_id" id="block_id"
                            class="h-9 w-full rounded-lg border border-slate-300 bg-white px-2.5 pr-8 py-0 text-xs font-medium text-slate-700 outline-none transition focus:border-orange-500 focus:ring-2 focus:ring-orange-100">
                            <option value="">All Blocks</option>
                            @foreach ($blocks as $block)
                                <option value="{{ $block->BlockId }}" @selected(request('block_id') == $block->BlockId)>
                                    {{ $block->BlockName }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="min-w-0">
                        <label for="village_id" class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">
                            Village
                        </label>
                        <select name="village_id" id="village_id"
                            class="h-9 w-full rounded-lg border border-slate-300 bg-white px-2.5 pr-8 py-0 text-xs font-medium text-slate-700 outline-none transition focus:border-orange-500 focus:ring-2 focus:ring-orange-100">
                            <option value="">All Villages</option>
                            @foreach ($villages as $village)
                                <option value="{{ $village->VillageId }}" @selected(request('village_id') == $village->VillageId)>
                                    {{ $village->VillageName }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="min-w-0">
                        <label for="search" class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">
                            Search
                        </label>
                        <input type="text" name="search" id="search" value="{{ request('search') }}"
                            placeholder="Name, mobile, app..."
                            class="h-9 w-full rounded-lg border border-slate-300 bg-white px-2.5 py-0 text-xs text-slate-700 outline-none placeholder:text-slate-400 focus:border-orange-500 focus:ring-2 focus:ring-orange-100">
                    </div>

                    <div class="flex items-center gap-1.5 sm:col-span-2 md:col-span-3 lg:col-span-1">
                        <button type="submit"
                            class="inline-flex h-9 flex-1 lg:flex-none items-center justify-center gap-1 rounded-lg bg-orange-600 px-3.5 text-xs font-semibold text-white shadow-sm transition hover:bg-orange-700 whitespace-nowrap">
                            <span class="material-symbols-outlined text-[15px]">filter_alt</span>
                            Apply
                        </button>

                        <a href="{{ route('admin.allotment.report') }}" title="Reset Filters"
                            class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-slate-300 bg-white text-slate-600 shadow-sm transition hover:border-red-300 hover:bg-red-50 hover:text-red-600">
                            <span class="material-symbols-outlined text-[17px]">restart_alt</span>
                        </a>
                    </div>

                    @if (request('status'))
                        <input type="hidden" name="status" value="{{ request('status') }}">
                    @endif
                </form>
            </section>

            {{-- Compact 6-Up Summary KPI Strip --}}
            <div class="grid grid-cols-2 gap-2 sm:grid-cols-3 xl:grid-cols-6">

                <a href="{{ route('admin.allotment.report', request()->except(['status', 'page'])) }}"
                    class="flex items-center gap-2.5 rounded-xl border px-3 py-2.5 shadow-sm transition hover:-translate-y-0.5 hover:shadow
                    {{ !request('status') ? 'border-blue-500 bg-blue-50 ring-1 ring-blue-200' : 'border-slate-200 bg-white' }}">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-blue-100 text-blue-600">
                        <span class="material-symbols-outlined text-[17px]">format_list_bulleted</span>
                    </span>
                    <div class="min-w-0">
                        <p class="truncate text-[10px] font-bold uppercase tracking-wide text-slate-500">Total</p>
                        <p class="text-base font-bold text-slate-800 leading-tight tabular-nums">{{ number_format($summary->Total ?? 0) }}</p>
                    </div>
                </a>

                <a href="{{ route('admin.allotment.report', array_merge(request()->except('page'), ['status' => 'approved_paid'])) }}"
                    class="flex items-center gap-2.5 rounded-xl border px-3 py-2.5 shadow-sm transition hover:-translate-y-0.5 hover:shadow
                    {{ request('status') === 'approved_paid' ? 'border-emerald-500 bg-emerald-50 ring-1 ring-emerald-200' : 'border-slate-200 bg-white' }}">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-100 text-emerald-600">
                        <span class="material-symbols-outlined text-[17px]">check_circle</span>
                    </span>
                    <div class="min-w-0">
                        <p class="truncate text-[10px] font-bold uppercase tracking-wide text-slate-500">Paid</p>
                        <p class="text-base font-bold text-emerald-700 leading-tight tabular-nums">{{ number_format($summary->ApprovedPaid ?? 0) }}</p>
                    </div>
                </a>

                <a href="{{ route('admin.allotment.report', array_merge(request()->except('page'), ['status' => 'approved_unpaid'])) }}"
                    class="flex items-center gap-2.5 rounded-xl border px-3 py-2.5 shadow-sm transition hover:-translate-y-0.5 hover:shadow
                    {{ request('status') === 'approved_unpaid' ? 'border-amber-500 bg-amber-50 ring-1 ring-amber-200' : 'border-slate-200 bg-white' }}">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-amber-100 text-amber-600">
                        <span class="material-symbols-outlined text-[17px]">account_balance_wallet</span>
                    </span>
                    <div class="min-w-0">
                        <p class="truncate text-[10px] font-bold uppercase tracking-wide text-slate-500">Unpaid</p>
                        <p class="text-base font-bold text-amber-700 leading-tight tabular-nums">{{ number_format($summary->ApprovedUnpaid ?? 0) }}</p>
                    </div>
                </a>

                <a href="{{ route('admin.allotment.report', array_merge(request()->except('page'), ['status' => 'pending'])) }}"
                    class="flex items-center gap-2.5 rounded-xl border px-3 py-2.5 shadow-sm transition hover:-translate-y-0.5 hover:shadow
                    {{ request('status') === 'pending' ? 'border-indigo-500 bg-indigo-50 ring-1 ring-indigo-200' : 'border-slate-200 bg-white' }}">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-indigo-100 text-indigo-600">
                        <span class="material-symbols-outlined text-[17px]">schedule</span>
                    </span>
                    <div class="min-w-0">
                        <p class="truncate text-[10px] font-bold uppercase tracking-wide text-slate-500">Pending</p>
                        <p class="text-base font-bold text-indigo-700 leading-tight tabular-nums">{{ number_format($summary->PendingApproval ?? 0) }}</p>
                    </div>
                </a>

                <a href="{{ route('admin.allotment.report', array_merge(request()->except('page'), ['status' => 'rejected'])) }}"
                    class="flex items-center gap-2.5 rounded-xl border px-3 py-2.5 shadow-sm transition hover:-translate-y-0.5 hover:shadow
                    {{ request('status') === 'rejected' ? 'border-red-500 bg-red-50 ring-1 ring-red-200' : 'border-slate-200 bg-white' }}">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-red-100 text-red-600">
                        <span class="material-symbols-outlined text-[17px]">cancel</span>
                    </span>
                    <div class="min-w-0">
                        <p class="truncate text-[10px] font-bold uppercase tracking-wide text-slate-500">Rejected</p>
                        <p class="text-base font-bold text-red-700 leading-tight tabular-nums">{{ number_format($summary->Rejected ?? 0) }}</p>
                    </div>
                </a>

                <a href="{{ route('admin.allotment.report', array_merge(request()->except('page'), ['status' => 'cancelled'])) }}"
                    class="flex items-center gap-2.5 rounded-xl border px-3 py-2.5 shadow-sm transition hover:-translate-y-0.5 hover:shadow
                    {{ request('status') === 'cancelled' ? 'border-slate-500 bg-slate-100 ring-1 ring-slate-300' : 'border-slate-200 bg-white' }}">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-slate-200 text-slate-600">
                        <span class="material-symbols-outlined text-[17px]">block</span>
                    </span>
                    <div class="min-w-0">
                        <p class="truncate text-[10px] font-bold uppercase tracking-wide text-slate-500">Cancelled</p>
                        <p class="text-base font-bold text-slate-700 leading-tight tabular-nums">{{ number_format($summary->Cancelled ?? 0) }}</p>
                    </div>
                </a>
            </div>

            {{-- Clean Scrollable Responsive Table --}}
            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-4 py-2">
                    <div>
                        <h2 class="text-xs font-bold text-slate-800 leading-tight">
                            Allotment Records
                        </h2>
                        <p class="text-[10.5px] text-slate-500 leading-tight mt-0.5">
                            Showing {{ $allotments->firstItem() ?? 0 }} to {{ $allotments->lastItem() ?? 0 }} of {{ number_format($allotments->total()) }} records
                        </p>
                    </div>

                    @if (request('status'))
                        <a href="{{ route('admin.allotment.report', request()->except(['status', 'page'])) }}"
                            class="inline-flex h-7 items-center rounded-lg border border-orange-200 bg-orange-50 px-2.5 text-[11px] font-semibold text-orange-700 hover:bg-orange-100">
                            Clear Status
                        </a>
                    @endif
                </div>

                <div class="w-full overflow-x-auto">
                    <table class="w-full min-w-[980px] border-collapse text-[11px]">
                        <thead class="border-b border-slate-200 bg-slate-50">
                            <tr class="text-[10px] font-bold uppercase tracking-wide text-slate-500">
                                <th class="w-11 whitespace-nowrap px-2.5 py-2 text-center">S.No</th>
                                <th class="whitespace-nowrap px-2.5 py-2 text-left">Application</th>
                                <th class="whitespace-nowrap px-2.5 py-2 text-left">Applicant</th>
                                <th class="whitespace-nowrap px-2.5 py-2 text-left">Caste</th>
                                <th class="whitespace-nowrap px-2.5 py-2 text-left">Mobile</th>
                                <th class="whitespace-nowrap px-2.5 py-2 text-left">Location</th>
                                <th class="whitespace-nowrap px-2 py-2 text-center">Phase</th>
                                <th class="whitespace-nowrap px-2.5 py-2 text-left">Plot</th>
                                <th class="whitespace-nowrap px-2.5 py-2 text-center">Status</th>
                                <th class="w-14 whitespace-nowrap px-2.5 py-2 text-center">Action</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @forelse ($allotments as $allotment)
                                @php
                                    if ((int) $allotment->IsAllotmentCancelled === 1) {
                                        $statusText = 'Cancelled';
                                        $statusClass = 'bg-slate-100 text-slate-700 border border-slate-200';
                                    } elseif ((int) $allotment->IsRejected === 1) {
                                        $statusText = 'Rejected';
                                        $statusClass = 'bg-red-50 text-red-700 border border-red-200';
                                    } elseif ((int) $allotment->IsApproved === 1 && (int) $allotment->IsPaid === 1) {
                                        $statusText = 'Approved & Paid';
                                        $statusClass = 'bg-emerald-50 text-emerald-700 border border-emerald-200';
                                    } elseif ((int) $allotment->IsApproved === 1) {
                                        $statusText = 'Approved & Unpaid';
                                        $statusClass = 'bg-amber-50 text-amber-700 border border-amber-200';
                                    } else {
                                        $statusText = 'Yet to be Approved';
                                        $statusClass = 'bg-indigo-50 text-indigo-700 border border-indigo-200';
                                    }
                                @endphp

                                <tr class="transition hover:bg-slate-50/90">
                                    <td class="whitespace-nowrap px-2.5 py-2 text-center text-slate-500 tabular-nums">
                                        {{ ($allotments->firstItem() ?? 1) + $loop->index }}
                                    </td>

                                    <td class="whitespace-nowrap px-2.5 py-2">
                                        <p class="font-semibold text-slate-800 leading-tight">{{ $allotment->RegistrationNo ?? '-' }}</p>
                                        <p class="text-[10px] text-slate-500 leading-tight mt-0.5">Owner ID: {{ $allotment->OwnerId ?? '-' }}</p>
                                    </td>

                                    <td class="whitespace-nowrap px-2.5 py-2">
                                        <p class="font-semibold text-slate-800 leading-tight">{{ $allotment->OwnerName ?? '-' }}</p>
                                        <p class="text-[10px] text-slate-500 leading-tight mt-0.5">{{ $allotment->FatherHusbandName ?? '-' }}</p>
                                    </td>

                                    <td class="whitespace-nowrap px-2.5 py-2">
                                        @if (!empty($allotment->Caste))
                                            <span class="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-700">
                                                {{ $allotment->Caste }}
                                            </span>
                                        @else
                                            <span class="text-slate-400">-</span>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-2.5 py-2 text-slate-700 tabular-nums">
                                        {{ $allotment->MobileNo ?? '-' }}
                                    </td>

                                    <td class="whitespace-nowrap px-2.5 py-2">
                                        <p class="font-medium text-slate-800 leading-tight">{{ $allotment->VillageName ?? '-' }}</p>
                                        <p class="text-[10px] text-slate-500 leading-tight mt-0.5">
                                            {{ $allotment->BlockName ?? '-' }}, {{ $allotment->DistrictName ?? '-' }}
                                        </p>
                                    </td>

                                    <td class="whitespace-nowrap px-2 py-2 text-center font-medium text-slate-700">
                                        {{ $allotment->Phase ?? '-' }}
                                    </td>

                                    <td class="whitespace-nowrap px-2.5 py-2">
                                        <p class="font-semibold text-slate-800 leading-tight">{{ $allotment->FlatNo ?? '-' }}</p>
                                        <p class="text-[10px] text-slate-500 leading-tight mt-0.5">Flat ID: {{ $allotment->FlatId ?? '-' }}</p>
                                    </td>

                                    <td class="whitespace-nowrap px-2.5 py-2 text-center">
                                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[10px] font-semibold whitespace-nowrap {{ $statusClass }}">
                                            {{ $statusText }}
                                        </span>
                                    </td>

                                    <td class="whitespace-nowrap px-2.5 py-2 text-center">
                                        @if (!empty($allotment->secure_id))
                                            <a href="{{ route('superadmin.applicants.show', $allotment->secure_id) }}"
                                                title="View Applicant"
                                                class="inline-flex h-7 w-7 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-700">
                                                <span class="material-symbols-outlined text-[16px]">visibility</span>
                                            </a>
                                        @else
                                            <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg border border-slate-200 bg-slate-50 text-slate-300"
                                                title="Secure ID not available">
                                                <span class="material-symbols-outlined text-[16px]">visibility_off</span>
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="px-6 py-10 text-center">
                                        <h3 class="text-xs font-bold text-slate-700">No allotment records found</h3>
                                        <p class="mt-1 text-[11px] text-slate-500">Filters change karke dobara try karein.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($allotments->hasPages())
                    <div class="border-t border-slate-100 bg-slate-50/40 px-4 py-2.5">
                        {{ $allotments->onEachSide(1)->links('pagination::tailwind') }}
                    </div>
                @endif
            </section>
        </div>
    </main>
    <div id="downloadModal"
        class="fixed inset-0 z-[9999] hidden items-center justify-center bg-slate-950/60 px-4 backdrop-blur-sm">

        <div class="w-full max-w-sm rounded-2xl bg-white p-6 text-center shadow-2xl">

            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-blue-50">
                <svg class="h-9 w-9 animate-spin text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 24 24">

                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                        stroke-width="4">
                    </circle>

                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                    </path>
                </svg>
            </div>

            <h3 class="mt-5 text-lg font-bold text-slate-800">
                The report is generating.
            </h3>

            <p id="downloadMessage" class="mt-2 text-sm text-slate-500">
                Please wait...
            </p>

            <div class="mt-5 h-2 overflow-hidden rounded-full bg-slate-100">
                <div class="h-full w-2/3 animate-pulse rounded-full bg-blue-600"></div>
            </div>

            <p class="mt-4 text-xs text-slate-400">
                Don't close the page until the download is complete.
            </p>

        </div>
    </div>
@endsection