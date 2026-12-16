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
    px-5
    pb-8
    pt-20
">

        {{-- PAGE HEADER --}}
        <section class="ai-panel mb-5">

            <div class="flex items-center gap-3 px-5 py-5">

                <div
                    class="
                flex h-11 w-11 items-center justify-center
                rounded-xl bg-indigo-50 text-indigo-600
            ">
                    <span class="material-symbols-outlined text-[25px]">
                        workspace_premium
                    </span>
                </div>

                <div>
                    <h2 class="text-[17px] font-extrabold text-slate-900">
                        District Wise Allotment Certificates
                    </h2>

                    <p class="mt-1 text-[11px] font-medium text-slate-500">
                        Download all beneficiary allotment certificates
                        district-wise in one PDF
                    </p>
                </div>

            </div>

        </section>


        {{-- DISTRICT FILTER --}}
        <section class="ai-panel mb-5">

            <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-4">

                <div
                    class="
                flex h-10 w-10 items-center justify-center
                rounded-xl bg-blue-50 text-blue-600
            ">
                    <span class="material-symbols-outlined text-[22px]">
                        location_city
                    </span>
                </div>

                <div>
                    <h2 class="text-[16px] font-extrabold text-slate-900">
                        Select District
                    </h2>

                    <p class="mt-0.5 text-[11px] text-slate-500">
                        Choose a district to generate combined certificates PDF
                    </p>
                </div>

            </div>


            <div class="p-5">

                @if (session('error'))
                    <div
                        class="mb-4 rounded-xl border border-red-200
                            bg-red-50 px-4 py-3 text-sm font-semibold
                            text-red-600">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div
                        class="mb-4 rounded-xl border border-red-200
                            bg-red-50 px-4 py-3 text-sm text-red-600">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="GET" action="{{ route('superadmin.allotment.certificates.download') }}">

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-12 md:items-end">

                        <div class="md:col-span-8">

                            <label for="district" class="ai-label">
                                District Name
                            </label>

                            <select name="district" id="district" class="ai-filter-select" required>
                                <option value="">
                                    -- Select District --
                                </option>

                                @foreach ($districts as $district)
                                    <option value="{{ $district }}">
                                        {{ $district }}
                                    </option>
                                @endforeach

                            </select>

                        </div>


                        <div class="md:col-span-4">

                            <button type="submit" class="ai-apply">

                                <span class="material-symbols-outlined text-[19px]">
                                    picture_as_pdf
                                </span>

                                Download Combined PDF

                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </section>


        {{-- INFORMATION CARDS --}}
        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

            <div class="master-card p-5">

                <div class="flex items-center gap-3">

                    <div class="ai-icon bg-blue-50 text-blue-600">
                        <span class="material-symbols-outlined text-[24px]">
                            groups
                        </span>
                    </div>

                    <div>
                        <p
                            class="text-[10px] font-extrabold uppercase
                              tracking-wider text-slate-500">
                            Certificate Format
                        </p>

                        <h3 class="mt-1 text-[19px] font-black text-slate-900">
                            2 Pages
                        </h3>
                    </div>

                </div>

                <p class="mt-3 text-[11px] text-slate-500">
                    Allotment Letter and Terms & Conditions
                </p>

            </div>


            <div class="master-card p-5">

                <div class="flex items-center gap-3">

                    <div class="ai-icon bg-green-50 text-green-600">
                        <span class="material-symbols-outlined text-[24px]">
                            picture_as_pdf
                        </span>
                    </div>

                    <div>
                        <p
                            class="text-[10px] font-extrabold uppercase
                              tracking-wider text-slate-500">
                            Download Format
                        </p>

                        <h3 class="mt-1 text-[19px] font-black text-slate-900">
                            Single PDF
                        </h3>
                    </div>

                </div>

                <p class="mt-3 text-[11px] text-slate-500">
                    All selected district beneficiaries in one file
                </p>

            </div>


            <div class="master-card p-5">

                <div class="flex items-center gap-3">

                    <div class="ai-icon bg-violet-50 text-violet-600">
                        <span class="material-symbols-outlined text-[24px]">
                            database
                        </span>
                    </div>

                    <div>
                        <p
                            class="text-[10px] font-extrabold uppercase
                              tracking-wider text-slate-500">
                            Data Source
                        </p>

                        <h3 class="mt-1 text-[19px] font-black text-slate-900">
                            Department List
                        </h3>
                    </div>

                </div>

                <p class="mt-3 text-[11px] text-slate-500">
                    English and Hindi department records
                </p>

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
