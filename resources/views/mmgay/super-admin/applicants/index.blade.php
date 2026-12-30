@extends('layouts.mmgayAdmin')

@section('title', 'Applicants - Super Admin')

@section('content')

    <style>
        /* APPLICANTS PAGE - CLEAN COMPACT NO-SCROLL STYLES */
        .applicants-page {
            background:
                radial-gradient(circle at 75% 0%, rgba(79, 70, 229, .05), transparent 24%),
                #f6f8fc !important;
        }

        .app-filter-card,
        .app-table-card {
            border: 1px solid #e2e8f0 !important;
            border-radius: 14px !important;
            background: #ffffff !important;
            box-shadow: 0 2px 10px rgba(15, 23, 42, .04) !important;
        }

        .app-filter-head {
            background: linear-gradient(180deg, #ffffff 0%, #fbfdff 100%) !important;
        }

        .app-table-wrap {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .app-table {
            width: 100%;
            border-collapse: collapse;
        }

        .app-table tbody tr {
            transition: background-color .15s ease;
        }

        .app-table tbody tr:hover {
            background: #f1f5ff;
        }
    </style>


    <main class="applicants-page ml-[260px] min-h-screen w-[calc(100%-260px)] bg-slate-100 px-3.5 pb-5 pt-[76px] sm:px-5">
        @if (session('error'))
            <div
                class="mb-3 flex items-start gap-2.5 rounded-xl border border-red-200 bg-red-50 px-3.5 py-2.5 text-xs text-red-700">
                <span class="material-symbols-outlined text-[18px]">
                    error
                </span>
                <span>
                    {{ session('error') }}
                </span>
            </div>
        @endif

        {{-- Compact Combined Header + Responsive Filter Card --}}
        <div class="app-filter-card mb-3.5 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            {{-- Header with single count pill + Excel/PDF exports --}}
            <div class="app-filter-head flex flex-wrap items-center justify-between gap-2.5 border-b border-slate-100 px-4 py-2.5">
                <div class="flex flex-wrap items-center gap-2 min-w-0">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">
                        <span class="material-symbols-outlined text-[18px]">groups</span>
                    </div>
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-base font-bold text-slate-800 leading-tight">
                                Applicants
                            </h2>
                            <span class="inline-flex items-center gap-1 rounded-md border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-[10px] font-bold text-emerald-700 whitespace-nowrap tabular-nums">
                                <span class="inline-flex h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                {{ number_format($applicants->total()) }} Found
                            </span>
                        </div>
                        <p class="mt-0.5 text-[11px] text-slate-500 leading-tight">
                            Search and filter allotted applicants.
                        </p>
                    </div>
                </div>

                <div class="flex shrink-0 items-center gap-1.5">
                    <a href="{{ route('superadmin.applicants.csv', request()->except('page')) }}"
                        class="inline-flex h-8 items-center justify-center gap-1.5 rounded-lg bg-emerald-600 px-3 text-xs font-semibold text-white shadow-sm transition hover:bg-emerald-700 whitespace-nowrap">
                        <span class="material-symbols-outlined text-[16px]">table_view</span>
                        Excel
                    </a>

                    <a href="{{ route('superadmin.applicants.print', request()->except('page')) }}" target="_blank"
                        rel="noopener"
                        class="inline-flex h-8 items-center justify-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 text-xs font-semibold text-slate-700 shadow-sm transition hover:bg-slate-800 hover:text-white whitespace-nowrap">
                        <span class="material-symbols-outlined text-[16px]">picture_as_pdf</span>
                        PDF
                    </a>
                </div>
            </div>

            {{-- Responsive Single-Row Filters Form (Zero Overflow) --}}
            <form method="GET" action="{{ route('superadmin.applicants.index') }}" class="bg-slate-50/60 px-4 py-3">
                <div class="grid grid-cols-1 items-end gap-2 sm:grid-cols-2 lg:grid-cols-[minmax(150px,1.35fr)_minmax(100px,0.75fr)_minmax(125px,1fr)_minmax(115px,0.9fr)_auto]">

                    {{-- Search --}}
                    <div class="min-w-0">
                        <label for="search" class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">
                            Search
                        </label>
                        <div class="relative">
                            <span class="material-symbols-outlined pointer-events-none absolute left-2.5 top-1/2 -translate-y-1/2 text-[17px] text-slate-400">
                                search
                            </span>
                            <input type="text" id="search" name="search" value="{{ request('search') }}"
                                placeholder="Name, mobile, app or plot..."
                                class="h-9 w-full rounded-lg border border-slate-300 bg-white py-0 pl-8 pr-2.5 text-xs text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                        </div>
                    </div>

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

                    {{-- Village --}}
                    <div class="min-w-0">
                        <label for="village_id" class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">
                            Village
                        </label>
                        <select id="village_id" name="village_id"
                            class="h-9 w-full rounded-lg border border-slate-300 bg-white px-2.5 pr-8 py-0 text-xs font-medium text-slate-700 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                            <option value="">All Villages</option>
                            @foreach ($villages as $village)
                                <option value="{{ $village->VillageId }}"
                                    {{ request('village_id') == $village->VillageId ? 'selected' : '' }}>
                                    {{ $village->VillageName }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Status --}}
                    <div class="min-w-0">
                        <label for="status" class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">
                            Status
                        </label>
                        <select id="status" name="status"
                            class="h-9 w-full rounded-lg border border-slate-300 bg-white px-2.5 pr-8 py-0 text-xs font-medium text-slate-700 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                            <option value="">All Statuses</option>
                            <option value="approved_paid" {{ request('status') === 'approved_paid' ? 'selected' : '' }}>
                                Approved &amp; Paid
                            </option>
                            <option value="approved_unpaid" {{ request('status') === 'approved_unpaid' ? 'selected' : '' }}>
                                Approved &amp; Unpaid
                            </option>
                            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>
                                Yet to be Approved
                            </option>
                            <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>
                                Rejected
                            </option>
                            <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>
                                Cancelled
                            </option>
                        </select>
                    </div>

                    {{-- Buttons --}}
                    <div class="flex items-center gap-1.5 sm:col-span-2 lg:col-span-1">
                        <button type="submit"
                            class="inline-flex h-9 flex-1 lg:flex-none items-center justify-center gap-1 rounded-lg bg-blue-600 px-3.5 text-xs font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-200 whitespace-nowrap">
                            <span class="material-symbols-outlined text-[16px]">filter_alt</span>
                            Apply
                        </button>

                        <a href="{{ route('superadmin.applicants.index') }}" title="Reset Filters"
                            class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-slate-300 bg-white text-slate-600 shadow-sm transition hover:border-red-300 hover:bg-red-50 hover:text-red-600">
                            <span class="material-symbols-outlined text-[17px]">restart_alt</span>
                        </a>
                    </div>
                </div>

                {{-- Active Filters --}}
                @if (request('search') || request('phase') || request('village_id') || request('status'))
                    @php
                        $selectedVillage = $villages->firstWhere('VillageId', request('village_id'));

                        $activeStatusLabels = [
                            'approved_paid' => 'Approved & Paid',
                            'approved_unpaid' => 'Approved & Unpaid',
                            'pending' => 'Yet to be Approved',
                            'rejected' => 'Rejected',
                            'cancelled' => 'Cancelled',
                        ];
                    @endphp

                    <div class="mt-2.5 flex flex-wrap items-center gap-1.5 border-t border-slate-200/70 pt-2.5">
                        <span class="text-[10px] font-bold uppercase tracking-wide text-slate-500">
                            Active:
                        </span>

                        @if (request('search'))
                            <span class="inline-flex items-center rounded-full bg-slate-200/70 px-2.5 py-0.5 text-[11px] font-semibold text-slate-700">
                                Search: {{ request('search') }}
                            </span>
                        @endif

                        @if (request('phase'))
                            <span class="inline-flex items-center rounded-full bg-blue-100 px-2.5 py-0.5 text-[11px] font-semibold text-blue-700">
                                Phase {{ request('phase') }}
                            </span>
                        @endif

                        @if (request('village_id'))
                            <span class="inline-flex items-center rounded-full bg-violet-100 px-2.5 py-0.5 text-[11px] font-semibold text-violet-700">
                                {{ $selectedVillage->VillageName ?? 'Village' }}
                            </span>
                        @endif

                        @if (request('status'))
                            <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-[11px] font-semibold text-amber-700">
                                {{ $activeStatusLabels[request('status')] ?? request('status') }}
                            </span>
                        @endif
                    </div>
                @endif
            </form>
        </div>

        {{-- Applicants Table --}}
        <div class="app-table-card overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-4 py-2">
                <div>
                    <h3 class="text-xs font-bold text-slate-800 leading-tight">
                        Allotted Applicants
                    </h3>
                    <p class="mt-0.5 text-[10.5px] text-slate-500 leading-tight">
                        Applicants who have been assigned a plot.
                    </p>
                </div>
            </div>

            <div class="app-table-wrap">
                <table class="app-table w-full min-w-[780px] text-[11px]">
                    <thead class="bg-gradient-to-r from-slate-900 to-slate-800 text-[9.5px] font-bold uppercase tracking-wide text-white">
                        <tr>
                            <th class="w-10 px-2 py-2 text-center">#</th>
                            <th class="px-2.5 py-2 text-left leading-tight">
                                <div class="flex flex-col gap-0.5">
                                    <span class="text-white">Application</span>
                                    <span class="text-slate-300">Owner ID</span>
                                </div>
                            </th>
                            <th class="px-2.5 py-2 text-left leading-tight">
                                <div class="flex flex-col gap-0.5">
                                    <span class="text-blue-300">Applicant</span>
                                    <span class="text-slate-300">Guardian</span>
                                </div>
                            </th>
                            <th class="px-2.5 py-2 text-left leading-tight">
                                <div class="flex flex-col gap-0.5">
                                    <span class="text-sky-300">Mobile</span>
                                    <span class="text-indigo-300">Caste</span>
                                </div>
                            </th>
                            <th class="px-2.5 py-2 text-left leading-tight">
                                <div class="flex flex-col gap-0.5">
                                    <span class="text-teal-300">Village</span>
                                    <span class="text-violet-300">Phase</span>
                                </div>
                            </th>
                            <th class="px-2 py-2 text-center text-cyan-300 whitespace-nowrap">Flat No.</th>
                            <th class="px-2 py-2 text-center text-emerald-300 whitespace-nowrap">Status</th>
                            <th class="w-14 px-2 py-2 text-center whitespace-nowrap">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @forelse ($applicants as $applicant)
                            @php
                                $status = $applicant->ApplicantStatus ?? 'Allotted';

                                $statusClasses = match ($status) {
                                    'Approved & Paid' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                                    'Approved & Unpaid' => 'bg-amber-50 text-amber-700 ring-amber-200',
                                    'Yet to be Approved' => 'bg-orange-50 text-orange-700 ring-orange-200',
                                    'Rejected' => 'bg-red-50 text-red-700 ring-red-200',
                                    'Cancelled' => 'bg-slate-100 text-slate-700 ring-slate-300',
                                    default => 'bg-blue-50 text-blue-700 ring-blue-200',
                                };
                            @endphp

                            <tr class="bg-white">
                                <td class="px-2 py-2 text-center text-slate-500 tabular-nums">
                                    {{ $applicants->firstItem() + $loop->index }}
                                </td>

                                <td class="px-2.5 py-2 whitespace-nowrap">
                                    <p class="font-semibold text-slate-800 leading-tight">
                                        {{ $applicant->RegistrationNo ?? '-' }}
                                    </p>
                                    <p class="mt-0.5 text-[10px] text-slate-400 leading-tight tabular-nums">
                                        ID: {{ $applicant->OwnerId ?? '-' }}
                                    </p>
                                </td>

                                <td class="px-2.5 py-2">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-indigo-50 text-[10.5px] font-bold text-indigo-700 ring-1 ring-indigo-100">
                                            {{ strtoupper(substr($applicant->OwnerName ?? 'A', 0, 1)) }}
                                        </div>
                                        <div class="min-w-0">
                                            <p class="truncate font-semibold text-slate-800 leading-tight">
                                                {{ $applicant->OwnerName ?? '-' }}
                                            </p>
                                            <p class="mt-0.5 truncate text-[10px] text-slate-500 leading-tight">
                                                {{ $applicant->FatherHusbandName ?? '-' }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-2.5 py-2 whitespace-nowrap">
                                    @if (!empty($applicant->MobileNo))
                                        <a href="tel:{{ $applicant->MobileNo }}"
                                            class="block font-semibold text-blue-600 hover:underline leading-tight tabular-nums">
                                            {{ $applicant->MobileNo }}
                                        </a>
                                    @else
                                        <span class="block text-slate-400 leading-tight">-</span>
                                    @endif

                                    @if (!empty($applicant->Caste))
                                        <span class="mt-0.5 inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-[9.5px] font-semibold text-slate-600 leading-none">
                                            {{ $applicant->Caste }}
                                        </span>
                                    @endif
                                </td>

                                <td class="px-2.5 py-2 whitespace-nowrap">
                                    <p class="font-medium text-slate-800 leading-tight">
                                        {{ $applicant->VillageName ?? '-' }}
                                    </p>
                                    <span class="mt-0.5 inline-flex items-center rounded-full bg-violet-50 px-2 py-0.5 text-[9.5px] font-semibold text-violet-700 leading-none">
                                        Phase {{ $applicant->Phase ?? '-' }}
                                    </span>
                                </td>

                                <td class="px-2 py-2 text-center whitespace-nowrap">
                                    <span class="inline-flex min-w-10 justify-center rounded-md bg-blue-50 px-2 py-0.5 text-[10.5px] font-semibold text-blue-700 ring-1 ring-inset ring-blue-100">
                                        {{ $applicant->FlatNo ?? '-' }}
                                    </span>
                                </td>

                                <td class="px-2 py-2 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[10px] font-semibold whitespace-nowrap ring-1 ring-inset {{ $statusClasses }}">
                                        {{ $status }}
                                    </span>
                                </td>

                                <td class="px-2 py-2 text-center whitespace-nowrap">
                                    <a href="{{ route('superadmin.applicants.show', $applicant->secure_id) }}"
                                        class="inline-flex h-7 w-7 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 shadow-sm transition hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-700"
                                        title="View Applicant">
                                        <span class="material-symbols-outlined text-[16px]">visibility</span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="p-10 text-center">
                                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100">
                                        <span class="material-symbols-outlined text-2xl text-slate-400">person_search</span>
                                    </div>
                                    <h4 class="mt-3 text-xs font-semibold text-slate-700">No applicants found</h4>
                                    <p class="mt-0.5 text-[11px] text-slate-500">Change the filters and try again.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if ($applicants->hasPages())
                <div class="border-t border-slate-100 bg-slate-50/60 px-4 py-2.5">
                    {{ $applicants->onEachSide(1)->links('pagination::tailwind') }}
                </div>
            @endif

        </div>

    </main>
    <div id="downloadModal"
        class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/50 px-4 backdrop-blur-sm">
        <div class="w-full max-w-sm rounded-2xl bg-white p-6 text-center shadow-2xl">

            <div class="mx-auto mb-4 h-14 w-14 animate-spin rounded-full border-4 border-blue-200 border-t-blue-600"></div>

            <h3 class="text-lg font-bold text-slate-800">
                Download Preparing
            </h3>

            <p id="downloadMessage" class="mt-2 text-sm text-slate-500">
                Please wait...
            </p>
        </div>
    </div>

@endsection
