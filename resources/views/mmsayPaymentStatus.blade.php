@extends('layouts.mmsayCitizen', [
    'pageTitle' => 'Payment Status',
    'activeNav' => 'payments',
])

@section('content')
    @php
        $pendingTx = isset($onlineTransactions) ? $onlineTransactions->firstWhere('status', 'PENDING') : null;
    @endphp

    @if (empty($inEligibleTable))
        {{-- Not eligible — hide Pay Now and display clear red banner --}}
        <div class="mb-3 rounded-2xl overflow-hidden border border-red-300 bg-gradient-to-r from-red-50 via-rose-50 to-red-50 p-4 sm:p-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 shadow-md shadow-red-100/70">
            <div class="flex items-start gap-3.5 min-w-0">
                <div class="w-12 h-12 rounded-xl bg-red-600 flex items-center justify-center shrink-0 shadow-sm shadow-red-300/60">
                    <span class="material-symbols-outlined text-white text-[28px] notranslate" translate="no">block</span>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] font-extrabold text-red-600 uppercase tracking-widest m-0">Payment Restricted</p>
                    <p class="text-sm sm:text-base font-extrabold text-red-700 m-0 mt-0.5">
                        You are not eligible
                    </p>
                    <p class="text-[10.5px] sm:text-[11px] text-red-700/85 font-medium m-0 mt-1 leading-relaxed">
                        Your application is not listed in the eligible beneficiaries list, so online payment is currently disabled for your account.
                        <span class="block text-red-600/80 mt-0.5">आपका आवेदन पात्र लाभार्थी सूची में शामिल नहीं है, इसलिए इस खाते के लिए ऑनलाइन भुगतान बंद है।</span>
                    </p>
                </div>
            </div>
            <span class="shrink-0 inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-red-600/10 border border-red-300 text-red-700 text-[11px] font-extrabold tracking-wide">
                <span class="material-symbols-outlined text-[16px] notranslate" translate="no">cancel</span>
                Not Eligible
            </span>
        </div>
    @elseif (!$reachedLimit)
        @if ($pendingTx)
        {{-- Block new payment while a PENDING transaction awaits verification --}}
        <div class="mb-3 rounded-2xl overflow-hidden border border-amber-300 bg-gradient-to-r from-amber-50 to-orange-50 p-3 sm:p-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 shadow-sm">
            <div class="flex items-start gap-3 min-w-0">
                <div class="w-11 h-11 rounded-xl bg-amber-100 border border-amber-200 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-amber-700 text-[24px]">hourglass_top</span>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] font-bold text-amber-700 uppercase tracking-wider m-0">Pending Payment Verification Required</p>
                    <p class="text-xs sm:text-sm font-extrabold text-slate-800 m-0 mt-0.5">
                        पहले अपनी PENDING पेमेंट ({{ $pendingTx->merchant_txn_no }} · ₹{{ number_format((float) $pendingTx->amount, 2) }}) को Verify करें
                    </p>
                    <p class="text-[10px] sm:text-[11px] text-slate-600 font-medium m-0 mt-1 leading-relaxed">
                        डबल पेमेंट से बचने के लिए, पहले नीचे <strong>Online Transaction Logs</strong> में <strong>Verify</strong> बटन (भुगतान प्रयास के 20 मिनट बाद चालू होगा) दबाकर बैंक से स्टेटस कन्फर्म करें। बैंक से पेमेंट FAIL/REJ कन्फर्म होने के बाद ही नया भुगतान कर पाएंगे।
                        <span class="block text-slate-500 mt-0.5">Please verify your pending transaction below (available 20 minutes after payment attempt); a new payment will be enabled once the bank confirms it failed/rejected.</span>
                    </p>
                </div>
            </div>
            <a href="#online-transactions-log"
               class="shrink-0 inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-amber-600 text-white text-[11px] font-extrabold no-underline shadow-sm hover:bg-amber-700 transition">
                <span class="material-symbols-outlined text-[18px]">sync</span>
                Verify Pending Payment
            </a>
        </div>
        @else
        {{-- Pay Now — gateway link (installment details below unchanged) --}}
        <div class="mb-3 rounded-2xl overflow-hidden border border-indigo-200 bg-gradient-to-r from-indigo-600 via-violet-600 to-purple-700 p-3 sm:p-4 flex flex-col sm:flex-row items-center justify-between gap-3 shadow-lg shadow-indigo-200/50">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-11 h-11 rounded-xl bg-white/20 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-white text-[26px]">account_balance_wallet</span>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] font-bold text-white/70 uppercase tracking-wider m-0">Online Payment</p>
                    <p class="text-sm font-extrabold text-white m-0">Pay installment via secure gateway</p>
                    @if (!empty($hasOutstanding) && $hasOutstanding)
                        <p class="text-[10px] text-amber-200 font-bold m-0 mt-0.5">Outstanding: {{ $outstandingFormatted }}</p>
                    @endif
                </div>
            </div>
            <a href="{{ route('citizen.payment.pay') }}"
               class="shrink-0 inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-white text-indigo-700 text-[12px] font-extrabold no-underline shadow-md hover:bg-indigo-50 hover:scale-[1.02] transition-transform">
                <span class="material-symbols-outlined text-[20px]">payments</span>
                Pay Now
            </a>
        </div>
        @endif
    @endif

    <div class="border border-slate-100 rounded-lg p-2.5 bg-white mb-2">
        <p class="text-[9px] text-slate-400 uppercase tracking-wider font-bold mb-0.5">Application</p>
        <p class="text-[12px] font-bold text-slate-800 break-all">{{ $applicationId }}</p>
    </div>

    <div class="citizen-card">
        <div class="px-3 py-2 border-b border-slate-100 bg-slate-50">
            <h2 class="text-[11px] font-extrabold text-slate-800">Payment Overview</h2>
        </div>
        <div class="p-3">
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-2 mb-3">
                <div class="rounded-lg border border-slate-100 bg-slate-50 p-2.5">
                    <p class="text-[9px] text-slate-400 uppercase font-bold mb-0.5">Purchase Date</p>
                    <p class="text-[12px] font-bold text-slate-800">{{ $purchaseDate }}</p>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-2.5">
                    <p class="text-[9px] text-slate-600 uppercase font-bold mb-0.5">Total Amount</p>
                    <p class="text-[12px] font-extrabold text-slate-800">{{ $totalAmountFormatted }}</p>
                </div>
                <div class="rounded-lg border border-emerald-100 bg-emerald-50/60 p-2.5">
                    <p class="text-[9px] text-emerald-700/80 uppercase font-bold mb-0.5">Total Paid</p>
                    <p class="text-[12px] font-extrabold text-emerald-700">{{ $totalPaidFormatted }}</p>
                </div>
                <div class="rounded-lg border {{ $hasOutstanding ? 'border-red-100 bg-red-50/60' : 'border-slate-100 bg-slate-50' }} p-2.5">
                    <p class="text-[9px] {{ $hasOutstanding ? 'text-red-700/80' : 'text-slate-500' }} uppercase font-bold mb-0.5">Outstanding</p>
                    <p class="text-[12px] font-extrabold {{ $hasOutstanding ? 'text-red-600' : 'text-slate-500' }}">{{ $outstandingFormatted }}</p>
                </div>
                <div class="rounded-lg border border-indigo-100 bg-indigo-50/60 p-2.5">
                    <p class="text-[9px] text-indigo-700/80 uppercase font-bold mb-0.5">Completed</p>
                    <p class="text-[12px] font-extrabold text-indigo-700">{{ $paymentProgress }}%</p>
                </div>
            </div>

            <div class="rounded-lg border border-slate-100 bg-slate-50 p-2.5 mb-3">
                <div class="flex items-center justify-between gap-2 mb-1.5">
                    <span class="text-[10px] font-bold text-slate-500 uppercase">Payment Progress</span>
                    <span class="text-[11px] font-extrabold text-indigo-600">{{ $paymentProgress }}%</span>
                </div>
                <div class="prog-bar">
                    <div class="prog-fill" style="width:{{ $paymentProgress }}%"></div>
                </div>
            </div>

            @include('partials.mmsay.citizen.payment-details')
        </div>
    </div>

    <div class="mt-2">
        <a href="{{ route('citizen.dashboard') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 bg-white text-[11px] font-bold text-slate-700 no-underline hover:bg-slate-50">
            <span class="material-symbols-outlined text-[16px]">arrow_back</span>
            Back to Dashboard
        </a>
    </div>
@endsection
