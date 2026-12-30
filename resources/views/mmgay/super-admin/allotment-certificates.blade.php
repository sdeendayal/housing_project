@extends('layouts.mmgayAdmin')

@section('title', 'Allotment Certificates')

@section('content')

    <style>
        .ai-dashboard {
            background:
                radial-gradient(circle at 75% 0%,
                    rgba(79, 70, 229, .06),
                    transparent 24%),
                #f6f8fc;
        }

        .ai-panel {
            background: rgba(255, 255, 255, .98);
            border: 1px solid #e3e9f2;
            border-radius: 18px;
            box-shadow:
                0 10px 35px rgba(15, 23, 42, .055),
                0 1px 2px rgba(15, 23, 42, .03);
        }

        .ai-label {
            display: block;
            margin-bottom: 7px;
            color: #475569;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .06em;
            text-transform: uppercase;
        }

        .ai-filter-select {
            width: 100%;
            height: 46px;
            border: 1px solid #dbe3ef;
            border-radius: 11px;
            background: #fff;
            padding: 0 14px;
            color: #334155;
            font-size: 12px;
            font-weight: 600;
            outline: none;
            transition: .2s ease;
        }

        .ai-filter-select:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, .09);
        }

        .ai-apply {
            width: 100%;
            height: 46px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            border-radius: 11px;
            background: linear-gradient(135deg, #2563eb, #4f46e5);
            color: #fff;
            font-size: 12px;
            font-weight: 800;
            box-shadow: 0 8px 18px rgba(37, 99, 235, .22);
            transition: .2s ease;
        }

        .ai-apply:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 25px rgba(37, 99, 235, .30);
        }

        .master-card {
            position: relative;
            overflow: hidden;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 17px;
            box-shadow: 0 6px 20px rgba(15, 23, 42, .045);
        }

        .ai-icon {
            display: flex;
            width: 46px;
            height: 46px;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            flex-shrink: 0;
        }

        @media(max-width: 1279px) {
            .ai-dashboard {
                margin-left: 0 !important;
                width: 100% !important;
            }
        }
    </style>

    <main
        class="
    ai-dashboard
    ml-[260px]
    min-h-screen
    w-[calc(100%-260px)]
    overflow-x-hidden
    px-3.5
    pb-6
    pt-[76px]
    sm:px-5
">
        <div class="mx-auto max-w-5xl space-y-3">

            {{-- Compact Combined Header + District Picker Card --}}
            <section class="ai-panel overflow-hidden">
                <div class="flex items-center gap-2.5 border-b border-slate-100 px-4 py-3">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">
                        <span class="material-symbols-outlined text-[20px]">workspace_premium</span>
                    </div>
                    <div class="min-w-0">
                        <h2 class="text-base font-extrabold text-slate-900 leading-tight">
                            District Wise Allotment Certificates
                        </h2>
                        <p class="mt-0.5 text-[11px] font-medium text-slate-500 leading-tight">
                            Choose a district to download all beneficiary allotment certificates in one combined PDF
                        </p>
                    </div>
                </div>

                <div class="bg-slate-50/50 p-4">
                    @if (session('error'))
                        <div class="mb-3 rounded-lg border border-red-200 bg-red-50 px-3.5 py-2 text-xs font-semibold text-red-600">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-3 rounded-lg border border-red-200 bg-red-50 px-3.5 py-2 text-xs text-red-600">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <form method="GET" action="{{ route('superadmin.allotment.certificates.download') }}">
                        <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-[minmax(0,1fr)_auto] sm:items-end">
                            <div class="min-w-0">
                                <label for="district" class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">
                                    District Name
                                </label>
                                <select name="district" id="district" required
                                    class="h-9 w-full rounded-lg border border-slate-300 bg-white px-3 pr-8 py-0 text-xs font-semibold text-slate-700 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                                    <option value="">-- Select District --</option>
                                    @foreach ($districts as $district)
                                        <option value="{{ $district }}">
                                            {{ $district }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <button type="submit"
                                class="inline-flex h-9 items-center justify-center gap-1.5 rounded-lg bg-gradient-to-r from-blue-600 to-indigo-600 px-5 text-xs font-bold text-white shadow-sm transition hover:from-blue-700 hover:to-indigo-700 whitespace-nowrap">
                                <span class="material-symbols-outlined text-[17px]">picture_as_pdf</span>
                                Download Combined PDF
                            </button>
                        </div>
                    </form>
                </div>
            </section>

            {{-- Compact Information Cards --}}
            <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-3">
                <div class="master-card p-3.5">
                    <div class="flex items-center gap-2.5">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                            <span class="material-symbols-outlined text-[20px]">groups</span>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Certificate Format</p>
                            <h3 class="text-sm font-extrabold text-slate-900 leading-tight">2 Pages</h3>
                        </div>
                    </div>
                    <p class="mt-2 text-[11px] text-slate-500 leading-tight">Allotment Letter and Terms &amp; Conditions</p>
                </div>

                <div class="master-card p-3.5">
                    <div class="flex items-center gap-2.5">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-green-50 text-green-600">
                            <span class="material-symbols-outlined text-[20px]">picture_as_pdf</span>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Download Format</p>
                            <h3 class="text-sm font-extrabold text-slate-900 leading-tight">Single PDF</h3>
                        </div>
                    </div>
                    <p class="mt-2 text-[11px] text-slate-500 leading-tight">All selected district beneficiaries in one file</p>
                </div>

                <div class="master-card p-3.5">
                    <div class="flex items-center gap-2.5">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-violet-50 text-violet-600">
                            <span class="material-symbols-outlined text-[20px]">database</span>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Data Source</p>
                            <h3 class="text-sm font-extrabold text-slate-900 leading-tight">Department List</h3>
                        </div>
                    </div>
                    <p class="mt-2 text-[11px] text-slate-500 leading-tight">English and Hindi department records</p>
                </div>
            </div>

        </div>
    </main>

    <div id="pdfLoader"
        style="display:none; position:fixed; inset:0; z-index:9999; background:rgba(15,23,42,.6); align-items:center; justify-content:center;">
        <div style="background:#fff; border-radius:18px; padding:32px 40px; text-align:center; width:340px;">
            <div class="pdf-spinner"></div>
            <h3 style="margin-top:18px; font-size:16px; font-weight:800; color:#0f172a;">Generating PDF...</h3>
            <p style="margin-top:6px; font-size:12px; color:#64748b;">Please do not close or refresh this page</p>
            <p id="pdfTimer" style="margin-top:12px; font-size:13px; font-weight:700; color:#4f46e5;">0 sec</p>
        </div>
    </div>

    <style>
        .pdf-spinner {
            width: 56px;
            height: 56px;
            margin: 0 auto;
            border: 5px solid #e0e7ff;
            border-top-color: #4f46e5;
            border-radius: 50%;
            animation: pdfSpin .9s linear infinite;
        }

        @keyframes pdfSpin {
            to {
                transform: rotate(360deg);
            }
        }
    </style>

    <script>
        document.querySelector('#district').form.addEventListener('submit', function() {
            const token = Date.now().toString();
            let input = this.querySelector('[name="download_token"]');

            if (!input) {
                input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'download_token';
                this.appendChild(input);
            }
            input.value = token;

            const loader = document.getElementById('pdfLoader');
            const timer = document.getElementById('pdfTimer');
            let seconds = 0;
            timer.textContent = '0 sec';
            loader.style.display = 'flex';

            const interval = setInterval(function() {
                timer.textContent = (++seconds) + ' sec';

                if (document.cookie.includes('pdf_ready_' + token + '=')) {
                    clearInterval(interval);
                    loader.style.display = 'none';
                    document.cookie = 'pdf_ready_' + token + '=; Max-Age=0; path=/';
                }
            }, 1000);
        });
    </script>

@endsection
