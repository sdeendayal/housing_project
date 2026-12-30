@extends('layouts.mmsayDepartmentAuth')
@section('title', 'MMSAY Department Dashboard')
@section('content')

    <main class="ml-52 min-h-screen bg-slate-50 px-3 sm:px-4 pb-4 pt-[72px]">
        <div class="mx-auto space-y-2.5">

            <!-- BEGIN: MainContentContainer -->
            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <!-- BEGIN: PropertyDetailsHeader -->
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 bg-white px-3.5 py-2.5">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                            <span class="material-symbols-outlined text-[18px]">calculate</span>
                        </span>
                        <div>
                            <h2 class="text-base font-bold text-slate-900 leading-tight">Property EMI Details</h2>
                            <p class="text-[11px] text-slate-500 leading-tight mt-0.5">Select property to calculate 36-month installment schedule</p>
                        </div>
                    </div>
                </div>
                <!-- END: PropertyDetailsHeader -->
                <div class="p-3.5 sm:p-4 space-y-3.5">
                    <!-- BEGIN: LocationDetailsSection -->
                    <section data-purpose="location-details">
                        <div class="mb-2">
                            <h3 class="text-[11px] font-bold text-blue-700 uppercase tracking-wide border-b border-blue-100 pb-1">
                                Location Details
                            </h3>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5">
                            <div>
                                <label class="block text-[10px] font-bold uppercase tracking-wide text-slate-500 mb-1">
                                    District Office
                                </label>
                                <select id="district_id"
                                    class="h-9 w-full border border-slate-200 bg-white rounded-lg px-3 pr-8 py-0 text-xs font-medium text-slate-700 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                    <option value="">Select District</option>
                                    @foreach ($districts as $district)
                                        <option value="{{ $district->DistrictId }}">
                                            {{ $district->DistrictName }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-[10px] font-bold uppercase tracking-wide text-slate-500 mb-1">
                                    City Office
                                </label>
                                <select id="city_id"
                                    class="h-9 w-full border border-slate-200 bg-white rounded-lg px-3 pr-8 py-0 text-xs font-medium text-slate-700 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                    <option value="">Select City</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-[10px] font-bold uppercase tracking-wide text-slate-500 mb-1">
                                    Sector
                                </label>
                                <select id="sector_id"
                                    class="h-9 w-full border border-slate-200 bg-white rounded-lg px-3 pr-8 py-0 text-xs font-medium text-slate-700 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                    <option value="">Select Sector</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-[10px] font-bold uppercase tracking-wide text-slate-500 mb-1">
                                    Asset Number
                                </label>
                                <select id="asset_id"
                                    class="h-9 w-full border border-slate-200 bg-white rounded-lg px-3 pr-8 py-0 text-xs font-medium text-slate-700 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                    <option value="">Select Asset</option>
                                </select>
                            </div>
                        </div>
                    </section>
                    <!-- END: LocationDetailsSection -->

                    <!-- BEGIN: PaymentDetailsSection -->
                    <section data-purpose="payment-details">
                        <div class="mb-2 flex justify-between items-center">
                            <h3 class="text-[11px] font-bold text-blue-700 uppercase tracking-wide border-b border-blue-100 pb-1 flex-grow">
                                Payment Details
                            </h3>
                        </div>
                        <div class="bg-slate-50/70 border border-slate-200 rounded-lg p-3">
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5">
                                <div>
                                    <label class="block text-[10px] font-bold uppercase tracking-wide text-slate-500 mb-1">
                                        Total Cost
                                    </label>
                                    <input type="text" id="flat_cost" readonly
                                        class="h-9 w-full bg-white border border-slate-200 rounded-lg px-3 py-0 text-xs font-semibold text-slate-800 tabular-nums">
                                </div>

                                <div>
                                    <label class="block text-[10px] font-bold uppercase tracking-wide text-slate-500 mb-1">
                                        Registration Amount
                                    </label>
                                    <input type="text" id="received_amount" readonly
                                        class="h-9 w-full bg-white border border-slate-200 rounded-lg px-3 py-0 text-xs font-semibold text-slate-800 tabular-nums">
                                </div>

                                <div>
                                    <label class="block text-[10px] font-bold uppercase tracking-wide text-slate-500 mb-1">
                                        Balance Amount
                                    </label>
                                    <input type="text" id="balance_amount" readonly
                                        class="h-9 w-full bg-white border border-slate-200 rounded-lg px-3 py-0 text-xs font-semibold text-slate-800 tabular-nums">
                                </div>

                                <div>
                                    <label class="block text-[10px] font-bold uppercase tracking-wide text-slate-500 mb-1">
                                        Allottee Name
                                    </label>
                                    <input type="text" id="allottee_name" readonly
                                        class="h-9 w-full bg-white border border-slate-200 rounded-lg px-3 py-0 text-xs font-semibold text-slate-800">
                                </div>
                            </div>
                        </div>
                    </section>

                    <footer class="flex flex-wrap items-center gap-2 pt-3 border-t border-slate-100" data-purpose="form-actions">
                        <button id="generateEmiBtn"
                            class="inline-flex h-8 items-center gap-1.5 px-4 bg-blue-600 text-white text-[11px] font-semibold rounded-lg shadow-sm hover:bg-blue-700 transition">
                            <span class="material-symbols-outlined text-[15px]">payments</span>
                            Make Installment
                        </button>
                        <a href="{{ url('/mmsay-department-property-emi-calculation') }}"
                            class="inline-flex h-8 items-center justify-center px-4 border border-blue-200 text-blue-600 bg-white hover:bg-blue-50 font-semibold text-[11px] rounded-lg transition-colors duration-200"
                            type="button">
                            Cancel
                        </a>
                    </footer>

                    <div id="emiPreviewSection" class="hidden pt-1">
                        <div class="flex items-center justify-between bg-blue-600 text-white px-3.5 py-2 rounded-t-lg">
                            <span class="text-xs font-bold">EMI Schedule</span>
                            <span class="text-[10px] font-medium text-blue-100">36 Monthly Installments</span>
                        </div>

                        <div class="overflow-x-auto border border-t-0 border-slate-200 rounded-b-lg">
                            <table class="min-w-[560px] w-full text-[11px] text-center">
                                <thead class="bg-slate-50 text-[10px] font-bold uppercase tracking-wide text-slate-600">
                                    <tr>
                                        <th class="border border-slate-200 px-2.5 py-2">Installment No</th>
                                        <th class="border border-slate-200 px-2.5 py-2">Due Date</th>
                                        <th class="border border-slate-200 px-2.5 py-2">EMI Amount</th>
                                        <th class="border border-slate-200 px-2.5 py-2">Principal</th>
                                        <th class="border border-slate-200 px-2.5 py-2">Balance</th>
                                    </tr>
                                </thead>

                                <tbody id="emiScheduleBody" class="tabular-nums"></tbody>
                            </table>
                        </div>
                    </div>
                    <input type="hidden" id="remaining_balance_hidden">
                    <input type="hidden" id="possession_date_hidden">

                    <!-- END: ActionButtons -->
                </div>
            </section>
        </div>
    </main>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script>
        $(document).ready(function() {

            // =========================
            // District -> Cities
            // =========================
            $('#district_id').on('change', function() {

                let districtId = $(this).val();

                $('#city_id').html('<option value="">Loading...</option>');
                $('#sector_id').html('<option value="">Select Sector</option>');
                $('#asset_id').html('<option value="">Select Asset</option>');

                $.get("{{ url('emi-get-cities') }}", {
                    district_id: districtId
                }, function(res) {

                    let html = '<option value="">Select City</option>';

                    $.each(res, function(i, row) {
                        html += `<option value="${row.CityId}">
                            ${row.CityName}
                        </option>`;
                    });

                    $('#city_id').html(html);
                });

            });


            // =========================
            // City -> Sector
            // =========================
            $('#city_id').on('change', function() {

                $.get("{{ url('emi-get-sectors') }}", {
                    city_id: $(this).val()
                }, function(res) {

                    let html = '<option value="">Select Sector</option>';

                    $.each(res, function(i, row) {
                        html += `<option value="${row.SectorId}">
                            ${row.SectorName}
                        </option>`;
                    });

                    $('#sector_id').html(html);
                });

            });


            // =========================
            // Sector -> Assets
            // =========================
            $('#sector_id').on('change', function() {

                $.get("{{ url('emi-get-assets') }}", {
                    district_id: $('#district_id').val(),
                    city_id: $('#city_id').val(),
                    sector_id: $('#sector_id').val()
                }, function(res) {

                    let html = '<option value="">Select Asset</option>';

                    $.each(res, function(i, row) {
                        html += `<option value="${row.AssetId}">
                            ${row.AssetName}
                        </option>`;
                    });

                    $('#asset_id').html(html);
                });

            });


            // =========================
            // Asset Details
            // =========================
            $('#asset_id').change(function() {

                $.get(
                    "{{ url('emi-get-asset-details') }}", {
                        asset_id: $(this).val()
                    },
                    function(data) {

                        console.log(data);

                        $('#flat_cost').val(data.FlatCost);
                        $('#received_amount').val(data.ReceivedAmount);
                        $('#balance_amount').val(data.BalanceAmount);
                        $('#allottee_name').val(data.PrivatePurchaserName);

                        $('#remaining_balance_hidden').val(
                            data.BalanceAmount
                        );

                        $('#possession_date_hidden').val(
                            data.OfferOfPossessionDate
                        );
                    }
                );

            });
            // Generate EMI
            // =========================
            $('#generateEmiBtn').on('click', function() {

                let balance = parseFloat(
                    $('#balance_amount').val()
                );

                if (isNaN(balance) || balance <= 0) {

                    alert(
                        'Please select asset and load property details first.'
                    );

                    return;
                }

                let totalEmi = 36;
                let emiAmount = balance / totalEmi;

                let runningBalance = balance;

                let html = '';

                let possessionDate = $('#possession_date_hidden').val();

                if (!possessionDate) {
                    alert('Offer Of Possession Date not found');
                    return;
                }

                let startDate = new Date(possessionDate);

                for (let i = 1; i <= totalEmi; i++) {

                    let dueDate = new Date(startDate);

                    dueDate.setMonth(
                        dueDate.getMonth() + i
                    );

                    runningBalance -= emiAmount;

                    let formattedDate =
                        dueDate.getDate().toString().padStart(2, '0') +
                        '-' +
                        (dueDate.getMonth() + 1)
                        .toString()
                        .padStart(2, '0') +
                        '-' +
                        dueDate.getFullYear();

                    html += `
    <tr>
        <td class="border px-3 py-2">${i}</td>
        <td class="border px-3 py-2">${formattedDate}</td>
        <td class="border px-3 py-2">₹${emiAmount.toFixed(2)}</td>
        <td class="border px-3 py-2">₹${emiAmount.toFixed(2)}</td>
        <td class="border px-3 py-2">₹${Math.max(runningBalance,0).toFixed(2)}</td>
    </tr>`;
                }

                $('#emiScheduleBody').html(html);

                $('#emiPreviewSection')
                    .removeClass('hidden');

                $('html, body').animate({
                    scrollTop: $('#emiPreviewSection')
                        .offset().top - 100
                }, 500);

            });

        });
    </script>
@endsection
