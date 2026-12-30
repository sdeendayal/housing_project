@extends('layouts.mmgayAdmin')

@section('title', 'Applicants - Super Admin')

@section('content')

    <style>
        /* =========================================================
               APPLICANTS PAGE - VISUAL ONLY
               No route / query / filter / pagination logic changed
            ========================================================= */

        .applicants-page {
            background:
                radial-gradient(circle at 75% 0%, rgba(79, 70, 229, .055), transparent 24%),
                #f6f8fc !important;
        }

        .app-filter-card,
        .app-table-card {
            border: 1px solid #e2e8f0 !important;
            border-radius: 18px !important;
            background: rgba(255, 255, 255, .98) !important;
            box-shadow:
                0 10px 30px rgba(15, 23, 42, .055),
                0 1px 2px rgba(15, 23, 42, .03) !important;
        }

        .app-filter-head {
            background: linear-gradient(180deg, #ffffff 0%, #fbfdff 100%) !important;
        }

        .filter-with-icon {
            position: relative;
        }

        .filter-with-icon .filter-left-icon {
            position: absolute;
            left: 9px;
            top: 50%;
            transform: translateY(-50%);
            width: 30px;
            height: 30px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            background: linear-gradient(135deg, #eff6ff, #eef2ff);
            color: #4f46e5;
            border: 1px solid #e0e7ff;
            pointer-events: none;
            z-index: 2;
        }

        .filter-with-icon .filter-left-icon svg {
            width: 16px;
            height: 16px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .filter-with-icon select {
            height: 46px;
            padding-left: 48px !important;
            padding-right: 34px !important;
            border-color: #dbe3ef !important;
            border-radius: 12px !important;
            background-color: #fff !important;
            font-size: 12px !important;
            font-weight: 600 !important;
            color: #334155 !important;
            transition: .2s ease;
        }

        .filter-with-icon select:hover {
            border-color: #a5b4fc !important;
            background-color: #fafbff !important;
        }

        .filter-with-icon:focus-within .filter-left-icon {
            color: #fff;
            border-color: transparent;
            background: linear-gradient(135deg, #2563eb, #4f46e5);
            box-shadow: 0 5px 12px rgba(79, 70, 229, .18);
        }

        .filter-with-icon select:focus {
            border-color: #6366f1 !important;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, .10) !important;
        }

        /* Table fits in one screen - horizontal scroll removed */
        .app-table-wrap {
            overflow-x: visible !important;
            width: 100%;
        }

        .app-table {
            width: 100% !important;
            min-width: 0 !important;
            table-layout: fixed;
            font-size: 11px !important;
        }

        .app-table th {
            padding: 10px 7px !important;
            font-size: 9px !important;
            line-height: 1.15 !important;
            letter-spacing: .025em;
            white-space: normal !important;
            overflow-wrap: anywhere;
        }

        .app-table td {
            padding: 9px 7px !important;
            font-size: 11px !important;
            line-height: 1.25 !important;
            vertical-align: middle;
            overflow-wrap: anywhere;
            word-break: break-word;
        }

        .app-table .applicant-avatar {
            width: 30px !important;
            height: 30px !important;
            min-width: 30px !important;
            font-size: 11px !important;
        }

        .app-table .phase-pill,
        .app-table .flat-pill,
        .app-table .status-pill {
            font-size: 10px !important;
            padding: 4px 7px !important;
            line-height: 1.15;
            min-width: 0 !important;
            white-space: normal !important;
        }

        .app-table .view-btn {
            padding: 6px !important;
        }

        /* Column widths tuned to 10-column layout */
        .app-table th:nth-child(1),
        .app-table td:nth-child(1) {
            width: 4%;
        }

        .app-table th:nth-child(2),
        .app-table td:nth-child(2) {
            width: 13%;
        }

        .app-table th:nth-child(3),
        .app-table td:nth-child(3) {
            width: 17%;
        }

        .app-table th:nth-child(4),
        .app-table td:nth-child(4) {
            width: 13%;
        }

        .app-table th:nth-child(5),
        .app-table td:nth-child(5) {
            width: 10%;
        }

        .app-table th:nth-child(6),
        .app-table td:nth-child(6) {
            width: 11%;
        }

        .app-table th:nth-child(7),
        .app-table td:nth-child(7) {
            width: 7%;
        }

        .app-table th:nth-child(8),
        .app-table td:nth-child(8) {
            width: 8%;
        }

        .app-table th:nth-child(9),
        .app-table td:nth-child(9) {
            width: 12%;
        }

        .app-table th:nth-child(10),
        .app-table td:nth-child(10) {
            width: 5%;
        }

        @media (max-width: 1280px) {
            .app-table {
                font-size: 10px !important;
            }

            .app-table td {
                font-size: 10px !important;
                padding: 8px 5px !important;
            }

            .app-table th {
                font-size: 8.5px !important;
                padding: 9px 5px !important;
            }
        }
        .app-table-wrap {
    width: 100%;
    overflow-x: auto !important;
    overflow-y: hidden;
    -webkit-overflow-scrolling: touch;
}

.app-table {
    width: 100% !important;
    min-width: 1450px !important;
    table-layout: auto !important;
    border-collapse: separate;
    border-spacing: 0;
    font-size: 12px !important;
}

.app-table th {
    padding: 13px 12px !important;
    font-size: 10px !important;
    line-height: 1.2 !important;
    font-weight: 700 !important;
    letter-spacing: .025em;
    white-space: nowrap !important;
    vertical-align: middle;
}

.app-table td {
    padding: 13px 12px !important;
    font-size: 12px !important;
    line-height: 1.35 !important;
    vertical-align: middle;
    white-space: nowrap !important;
}

.app-table tbody tr {
    transition: background-color .15s ease;
}

.app-table tbody tr:hover {
    background: #f8fafc !important;
}

/* Applicant column */
.app-table td:nth-child(3) {
    min-width: 220px;
}

/* Caste */
.app-table td:nth-child(4) {
    min-width: 110px;
}

/* Father/Husband */
.app-table td:nth-child(5) {
    min-width: 170px;
}

/* Village */
.app-table td:nth-child(7) {
    min-width: 140px;
}

/* Status */
.app-table td:nth-child(10) {
    min-width: 155px;
    white-space: nowrap !important;
}

/* Action */
.app-table td:nth-child(11) {
    min-width: 70px;
}

/* Status pill should never break */
.app-table .status-pill {
    white-space: nowrap !important;
    display: inline-flex !important;
    align-items: center;
    justify-content: center;
    min-width: 125px;
    padding: 6px 10px !important;
    line-height: 1.2 !important;
    font-size: 11px !important;
}

/* Caste pill */
.app-table .caste-pill {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 75px;
    padding: 5px 10px;
    border-radius: 999px;
    background: #f1f5f9;
    color: #475569;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

/* Mobile/tablet */
@media (max-width: 1280px) {
    .app-table {
        min-width: 1350px !important;
    }

    .app-table th {
        font-size: 9px !important;
        padding: 11px 9px !important;
    }

    .app-table td {
        font-size: 11px !important;
        padding: 11px 9px !important;
    }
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

                <table class="app-table w-full text-sm">

                    <thead class="bg-blue-600 text-xs uppercase text-white">

                        <tr>
                            <th class="p-3 text-center">
                                #
                            </th>

                            <th class="p-3 text-left">
                                Application No.
                            </th>

                            <th class="p-3 text-left">
                                Applicant
                            </th>
                            <th class="p-3 text-left">
                                Caste
                            </th>

                            <th class="p-3 text-left">
                                Father / Husband
                            </th>

                            <th class="p-3 text-left">
                                Mobile
                            </th>

                            <th class="p-3 text-left">
                                Village
                            </th>

                            <th class="p-3 text-center">
                                Phase
                            </th>

                            <th class="p-3 text-center">
                                Flat No.
                            </th>

                            <th class="p-3 text-center">
                                Status
                            </th>

                            <th class="p-3 text-center">
                                Action
                            </th>
                        </tr>

                    </thead>

                    <tbody class="divide-y divide-slate-200">

                        @forelse ($applicants as $applicant)
                            @php
                                $status = $applicant->ApplicantStatus ?? 'Allotted';

                                $statusClasses = match ($status) {
                                    'Approved & Paid' => 'bg-emerald-100 text-emerald-700 ring-emerald-200',

                                    'Approved & Unpaid' => 'bg-amber-100 text-amber-700 ring-amber-200',

                                    'Yet to be Approved' => 'bg-orange-100 text-orange-700 ring-orange-200',

                                    'Rejected' => 'bg-red-100 text-red-700 ring-red-200',

                                    'Cancelled' => 'bg-slate-200 text-slate-700 ring-slate-300',

                                    default => 'bg-blue-100 text-blue-700 ring-blue-200',
                                };
                            @endphp

                            <tr class="transition-colors hover:bg-slate-50">

                                <td class="p-3 text-center text-slate-500">
                                    {{ $applicants->firstItem() + $loop->index }}
                                </td>

                                <td class="p-3 font-medium text-slate-700">
                                    {{ $applicant->RegistrationNo ?? '-' }}
                                </td>

                                <td class="p-3">

                                    <div class="flex items-center gap-3">

                                        <div
                                            class="applicant-avatar flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-indigo-100 font-semibold text-indigo-700">
                                            {{ strtoupper(substr($applicant->OwnerName ?? 'A', 0, 1)) }}
                                        </div>

                                        <div>
                                            <p class="font-semibold text-slate-800">
                                                {{ $applicant->OwnerName ?? '-' }}
                                            </p>

                                            <p class="text-xs text-slate-500">
                                                Owner ID: {{ $applicant->OwnerId ?? '-' }}
                                            </p>
                                        </div>

                                    </div>

                                </td>
                                <td class="p-3">
                                    @if (!empty($applicant->Caste))
                                        <span class="caste-pill">
                                            {{ $applicant->Caste }}
                                        </span>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>

                                <td class="p-3 text-slate-600">
                                    {{ $applicant->FatherHusbandName ?? '-' }}
                                </td>

                                <td class="p-3">

                                    @if (!empty($applicant->MobileNo))
                                        <a href="tel:{{ $applicant->MobileNo }}"
                                            class="font-medium text-blue-600 hover:underline">
                                            {{ $applicant->MobileNo }}
                                        </a>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif

                                </td>

                                <td class="p-3 text-slate-700">
                                    {{ $applicant->VillageName ?? '-' }}
                                </td>

                                <td class="p-3 text-center">

                                    <span
                                        class="phase-pill inline-flex rounded-full bg-violet-100 px-2.5 py-1 text-xs font-semibold text-violet-700">
                                        Phase {{ $applicant->Phase ?? '-' }}
                                    </span>

                                </td>

                                <td class="p-3 text-center">

                                    <span
                                        class="flat-pill inline-flex min-w-14 justify-center rounded-lg bg-blue-50 px-3 py-1.5 font-semibold text-blue-700">
                                        {{ $applicant->FlatNo ?? '-' }}
                                    </span>

                                </td>

                                <td class="p-3 text-center">

                                    <span
                                        class="status-pill inline-flex rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset {{ $statusClasses }}">
                                        {{ $status }}
                                    </span>

                                </td>

                                <td class="p-3 text-center">

                                    <a href="{{ route('superadmin.applicants.show', $applicant->secure_id) }}"
                                        class="view-btn inline-flex items-center justify-center rounded-lg border
           border-slate-300 bg-white p-2 text-slate-600 shadow-sm
           transition hover:border-indigo-300 hover:bg-indigo-50
           hover:text-indigo-700"
                                        title="View Applicant">

                                        <span class="material-symbols-outlined text-[19px]">
                                            visibility
                                        </span>
                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="11" class="p-12 text-center">

                                    <div
                                        class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-slate-100">
                                        <span class="material-symbols-outlined text-3xl text-slate-400">
                                            person_search
                                        </span>
                                    </div>

                                    <h4 class="mt-4 font-semibold text-slate-700">
                                        No applicants found
                                    </h4>

                                    <p class="mt-1 text-sm text-slate-500">
                                        Change the filters and try again.
                                    </p>

                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            @if ($applicants->hasPages())
                <div class="border-t border-slate-200 bg-slate-50 px-5 py-4">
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
