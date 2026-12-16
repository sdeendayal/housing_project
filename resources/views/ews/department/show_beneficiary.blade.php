<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beneficiary Profile | Housing for All Haryana</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts & Material Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
    <style>
        body {
            font-family: 'Outfit', sans-serif;
        }
    </style>
</head>
<body class="bg-[#f3f6fc] text-slate-800 h-screen flex overflow-hidden">

    <!-- 1. Left Sidebar -->
    @include('ews.department.partials.sidebar')

    <!-- 2. Main Page Area -->
    <div class="flex-1 min-w-0 flex flex-col ml-[260px] h-screen overflow-hidden">
        
        <!-- Top Header / Navbar -->
        <header class="sticky top-0 w-full z-40 h-16 flex justify-between items-center px-6 bg-white shadow-sm border-b border-slate-200 shrink-0">
            <div class="flex items-center gap-3">
                <a href="{{ route('ews.department.dashboard') }}" class="flex items-center text-slate-500 hover:text-slate-800 transition mr-2">
                    <span class="material-symbols-outlined">arrow_back</span>
                </a>
                <h2 class="text-md font-extrabold text-[#0f172a]">Beneficiary Details</h2>
                <div class="h-5 w-[1px] bg-slate-200"></div>
                <span class="text-xs text-slate-500 font-medium">EWS Registration Registry</span>
            </div>
            <div class="flex items-center gap-3">
                <div id="google_translate_element" class="notranslate shrink-0" translate="no"></div>
                <div class="text-right">
                    <p class="text-xs font-bold text-slate-700">{{ $user->name }}</p>
                    <p class="text-[10px] text-slate-400 font-semibold uppercase">EWS Administrator</p>
                </div>
                <div class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-sm">
                    EW
                </div>
            </div>
        </header>

        <!-- Content Body Wrapper -->
        <main class="p-4 flex-grow flex items-center justify-center min-w-0 overflow-y-auto">

            <!-- Profile Details Card (Flexible width for EWS Data 1) -->
            <div class="w-full max-w-5xl bg-white rounded-xl border border-slate-200 shadow-lg p-5 flex flex-col my-2">
                
                <!-- Avatar & Status Header (Compact) -->
                @php
                    $typeTitle = $beneficiary->type;
                     if ($typeTitle === 'registered') $typeTitle = 'Verify in survey app';
                     elseif ($typeTitle === 'pending') $typeTitle = 'Waiting';
                     elseif ($typeTitle === 'eligible_draw') $typeTitle = 'Eligible for booking';
                     elseif ($typeTitle === 'booking') $typeTitle = 'Booking Amount Received';
                     elseif ($typeTitle === 'not_visited') $typeTitle = 'Booking Amount Not Received';
                     elseif ($typeTitle === 'adc_passed') $typeTitle = 'Eligible';
                     elseif ($typeTitle === 'adc_failed') $typeTitle = 'Not Eligible';
                     elseif ($typeTitle === 'ppt_members') $typeTitle = 'Total registration';
                     elseif ($typeTitle === 'not_in_survey') $typeTitle = 'Rejected in survey app';

                    $statusClass = 'bg-blue-50 border-blue-200 text-blue-700';
                    $statusDot = 'bg-blue-500';
                    $statusLower = strtolower($beneficiary->status);
                    
                    if (str_contains($statusLower, 'allotted')) {
                        $statusClass = 'bg-emerald-50 border-emerald-200 text-emerald-700';
                        $statusDot = 'bg-emerald-500';
                    } elseif (str_contains($statusLower, 'waiting') || str_contains($statusLower, 'pending')) {
                        $statusClass = 'bg-amber-50 border-amber-200 text-amber-700';
                        $statusDot = 'bg-amber-500';
                    } elseif (str_contains($statusLower, 'not received') || str_contains($statusLower, 'not eligible') || str_contains($statusLower, 'rejected') || str_contains($statusLower, 'failed')) {
                        $statusClass = 'bg-rose-50 border-rose-200 text-rose-700';
                        $statusDot = 'bg-rose-500';
                    } elseif (str_contains($statusLower, 'received') || str_contains($statusLower, 'eligible') || str_contains($statusLower, 'passed')) {
                        $statusClass = 'bg-emerald-50 border-emerald-200 text-emerald-700';
                        $statusDot = 'bg-emerald-500';
                    } elseif (str_contains($statusLower, 'unallotted')) {
                        $statusClass = 'bg-slate-50 border-slate-200 text-slate-700';
                        $statusDot = 'bg-slate-500';
                    }
                @endphp
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 pb-4 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-tr from-emerald-600 to-teal-500 text-white flex items-center justify-center font-black text-xl uppercase shadow-md shadow-emerald-500/10">
                            {{ substr($beneficiary->full_name ?? 'B', 0, 1) }}
                        </div>
                        <div>
                            <h2 class="text-md font-black text-slate-800 leading-tight uppercase">{{ $beneficiary->full_name }}</h2>
                            <p class="text-[8px] uppercase tracking-wider text-slate-400 mt-0.5">Beneficiary Application Record ({{ strtoupper($typeTitle) }})</p>
                        </div>
                    </div>
                    
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border {{ $statusClass }} text-[9px] font-black uppercase tracking-wide whitespace-nowrap">
                        <span class="w-1.5 h-1.5 rounded-full {{ $statusDot }}"></span>
                        {{ $beneficiary->status }}
                    </span>
                </div>

                <!-- Basic Fields Grid (Compact) -->
                <div class="grid grid-cols-2 {{ ($beneficiary->type ?? '') === 'allotted' ? 'sm:grid-cols-6' : 'sm:grid-cols-4' }} gap-x-4 gap-y-2.5 py-4 border-b border-slate-100 text-[11px] font-bold text-slate-700">
                    <!-- Application Number -->
                    <div>
                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Application Number</span>
                        <span class="block uppercase">{{ $beneficiary->application_number ?? 'N/A' }}</span>
                    </div>

                    @if(($beneficiary->type ?? '') === 'allotted')
                        <!-- Flat Number Details -->
                        <div>
                            <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Flat Number / Description</span>
                            <span class="text-emerald-600 block uppercase">{{ $beneficiary->flat_no ?? 'No Flat Allotted' }}</span>
                        </div>
                        <!-- Cast Category -->
                        <div>
                            <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Cast Category</span>
                            <span class="text-indigo-600 block uppercase">{{ $beneficiary->cast_category ?? 'N/A' }}</span>
                        </div>
                    @endif

                    <!-- District -->
                    <div>
                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">District</span>
                        <span class="block uppercase text-slate-800 font-extrabold">{{ $beneficiary->dist_name ?? 'N/A' }}</span>
                    </div>

                    <!-- Aadhar Card Number -->
                    <div>
                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Aadhar Number</span>
                        <span class="font-mono block">{{ $beneficiary->aadhar_no ?? 'N/A' }}</span>
                    </div>

                    <!-- Mobile Number -->
                    <div>
                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Mobile Number</span>
                        <span class="font-mono block">{{ $beneficiary->mobile_number ?? 'N/A' }}</span>
                    </div>
                </div>

                <!-- Dynamic Rich Details (Compact Side-by-Side Grid) -->
                @if($beneficiary->type === 'ppt_members' || $beneficiary->type === 'not_in_survey')
                    <!-- PPT Members Custom Rich Details -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 py-4">
                        <!-- Left Column -->
                        <div class="space-y-4">
                            <!-- SECTION 1: Personal Details & ID -->
                            <div class="bg-slate-50 border border-slate-150 rounded-xl p-3.5">
                                <h4 class="text-[10px] font-black uppercase text-emerald-600 tracking-wider mb-3 flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-md font-bold">person</span>
                                    PPT Member Registry Details
                                </h4>
                                <div class="grid grid-cols-3 gap-x-4 gap-y-2.5 text-[11px] font-bold text-slate-700">
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Family ID</span>
                                        <span class="text-emerald-600 block uppercase font-extrabold">{{ $beneficiary->familyID ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Member ID</span>
                                        <span class="text-slate-800 block uppercase font-extrabold">{{ $beneficiary->memberID ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Gender</span>
                                        <span class="uppercase">{{ $beneficiary->gender ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">DOB</span>
                                        <span>{{ $beneficiary->dob ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Age</span>
                                        <span>{{ $beneficiary->age ?? 'N/A' }} Years</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Marital Status</span>
                                        <span class="uppercase">{{ $beneficiary->maritalStatus ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Caste Category</span>
                                        <span class="uppercase">{{ $beneficiary->casteCategoryName ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Caste Description</span>
                                        <span class="uppercase">{{ $beneficiary->casteDescription ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Living Since Year</span>
                                        <span>{{ $beneficiary->livingsinceyear ?? 'N/A' }}</span>
                                    </div>
                                    <div class="col-span-3 border-t border-slate-200/65 pt-2">
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Full Address</span>
                                        <span class="uppercase text-[10px] leading-normal mt-0.5 block text-slate-600 font-bold">
                                            H.No. {{ $beneficiary->houseNo ?? '-' }}, Street {{ $beneficiary->streetNo ?? '-' }}, {{ $beneficiary->address_LandMark ?? '' }}, {{ $beneficiary->wvName ?? '' }}, {{ $beneficiary->btName ?? '' }}, {{ $beneficiary->districtName ?? '' }} - {{ $beneficiary->pinCode ?? '' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- SECTION 2: Socio-Economic & Income -->
                            <div class="bg-slate-50 border border-slate-150 rounded-xl p-3.5">
                                <h4 class="text-[10px] font-black uppercase text-emerald-600 tracking-wider mb-3 flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-md font-bold">payments</span>
                                    Financial Status & Income (PPP)
                                </h4>
                                <div class="grid grid-cols-2 gap-x-4 gap-y-2.5 text-[11px] font-bold text-slate-700">
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Total Member Income</span>
                                        <span class="font-mono text-slate-800 font-extrabold">₹{{ number_format((float)($beneficiary->totalIncome ?? 0)) }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Family Income</span>
                                        <span class="font-mono text-slate-800 font-extrabold">₹{{ number_format((float)($beneficiary->familyIncome ?? 0)) }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Income Status</span>
                                        <span class="uppercase text-slate-600 font-extrabold">{{ $beneficiary->familyincomestatus ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">BPL Card Status</span>
                                        <span class="uppercase text-slate-600 font-extrabold">{{ $beneficiary->bpl ?? 'N/A' }} @if(!empty($beneficiary->bplCardNO)) (No. {{ $beneficiary->bplCardNO }}) @endif</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Occupation</span>
                                        <span class="uppercase text-slate-600">{{ $beneficiary->occupationName ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Qualification</span>
                                        <span class="uppercase text-slate-600">{{ $beneficiary->qualificationName ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Income Tax Payee</span>
                                        <span class="uppercase">{{ $beneficiary->incometaxpayee ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Govt Employee</span>
                                        <span class="uppercase">{{ $beneficiary->govtEmployee ?? 'N/A' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column -->
                        <div class="space-y-4">
                            <!-- SECTION 3: Verification & Details -->
                            <div class="bg-slate-50 border border-slate-150 rounded-xl p-3.5">
                                <h4 class="text-[10px] font-black uppercase text-emerald-600 tracking-wider mb-3 flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-md font-bold">verified</span>
                                    PPP Verification Status
                                </h4>
                                <div class="grid grid-cols-3 gap-x-4 gap-y-2.5 text-[11px] font-bold text-slate-700">
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Income Verified</span>
                                        <span class="uppercase text-emerald-600 font-extrabold">{{ $beneficiary->isIncomeVerified ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Caste Verified</span>
                                        <span class="uppercase text-emerald-600 font-extrabold">{{ $beneficiary->isCasteVerified ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Residence Verified</span>
                                        <span class="uppercase text-emerald-600 font-extrabold">{{ $beneficiary->isResidenceVerified ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Bank Verified</span>
                                        <span class="uppercase text-emerald-600 font-extrabold">{{ $beneficiary->isBankVerified ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Voter ID Verified</span>
                                        <span class="uppercase">{{ $beneficiary->isVoterIDVerified ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">PAN Verified</span>
                                        <span class="uppercase">{{ $beneficiary->isPanVerified ?? 'N/A' }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- SECTION 4: Family Details -->
                            <div class="bg-slate-50 border border-slate-150 rounded-xl p-3.5">
                                <h4 class="text-[10px] font-black uppercase text-emerald-600 tracking-wider mb-3 flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-md font-bold">family_restroom</span>
                                    Parents & Spouse Information
                                </h4>
                                <div class="grid grid-cols-2 gap-x-4 gap-y-2.5 text-[11px] font-bold text-slate-700">
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Father's Full Name</span>
                                        <span class="uppercase text-slate-800">{{ $beneficiary->fatherFullName ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Father's Name (Hindi)</span>
                                        <span class="text-slate-800">{{ $beneficiary->fatherFullNameLL ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Mother's Full Name</span>
                                        <span class="uppercase text-slate-800">{{ $beneficiary->motherFullName ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Mother's Name (Hindi)</span>
                                        <span class="text-slate-800">{{ $beneficiary->motherFullNameLL ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Spouse Full Name</span>
                                        <span class="uppercase text-slate-800">{{ $beneficiary->spouseFullName ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Spouse Name (Hindi)</span>
                                        <span class="text-slate-800">{{ $beneficiary->spouseFullNameLL ?? 'N/A' }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- SECTION 5: Bank & Identification Details -->
                            <div class="bg-slate-50 border border-slate-150 rounded-xl p-3.5">
                                <h4 class="text-[10px] font-black uppercase text-emerald-600 tracking-wider mb-3 flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-md font-bold">account_balance</span>
                                    Bank Details & Identification
                                </h4>
                                <div class="grid grid-cols-2 gap-x-4 gap-y-2.5 text-[11px] font-bold text-slate-700">
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Bank Account No.</span>
                                        <span class="font-mono text-slate-800 font-extrabold">{{ $beneficiary->bankAccountNumber ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">IFSC Code</span>
                                        <span class="font-mono text-slate-800 font-extrabold">{{ $beneficiary->ifscCode ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Voter ID No.</span>
                                        <span class="font-mono uppercase text-slate-800">{{ $beneficiary->voterIDNo ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">PAN No.</span>
                                        <span class="font-mono uppercase text-slate-800">{{ $beneficiary->pan ?? 'N/A' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @elseif(!empty($beneficiary->address) || !empty($beneficiary->date_of_birth) || !empty($beneficiary->father_name) || !empty($beneficiary->monthly_income))
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 py-4">
                        
                        <!-- Left Column -->
                        <div class="space-y-4">
                            <!-- SECTION 1: Personal Details & Address -->
                            <div class="bg-slate-50 border border-slate-150 rounded-xl p-3.5">
                                <h4 class="text-[10px] font-black uppercase text-emerald-600 tracking-wider mb-3 flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-md font-bold">person</span>
                                    Personal Details & Address
                                </h4>
                                <div class="grid grid-cols-3 gap-x-4 gap-y-2.5 text-[11px] font-bold text-slate-700">
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">DOB</span>
                                        <span>{{ $beneficiary->date_of_birth ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Age</span>
                                        <span>{{ $beneficiary->age ?? 'N/A' }} Years</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Gender</span>
                                        <span class="uppercase">{{ $beneficiary->gender ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Marital Status</span>
                                        <span class="uppercase">{{ $beneficiary->MaritalStatus ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Caste</span>
                                        <span class="uppercase">{{ $beneficiary->caste ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Ward No</span>
                                        <span>Ward {{ $beneficiary->ward_no ?? 'N/A' }}</span>
                                    </div>
                                    <div class="col-span-3 border-t border-slate-200/65 pt-2">
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Full Address</span>
                                        <span class="uppercase text-[10px] leading-normal mt-0.5 block text-slate-600">{{ $beneficiary->address ?? 'N/A' }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- SECTION 2: Socio-Economic & Income -->
                            <div class="bg-slate-50 border border-slate-150 rounded-xl p-3.5">
                                <h4 class="text-[10px] font-black uppercase text-emerald-600 tracking-wider mb-3 flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-md font-bold">payments</span>
                                    Financial Status & Income
                                </h4>
                                <div class="grid grid-cols-3 gap-x-4 gap-y-2.5 text-[11px] font-bold text-slate-700">
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Monthly Income</span>
                                        <span class="font-mono text-slate-800 font-extrabold">₹{{ $beneficiary->monthly_income ?? '0' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Verified (PPP)</span>
                                        <span class="uppercase">{{ $beneficiary->IncomeVerified ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Occupation</span>
                                        <span class="uppercase">{{ $beneficiary->occupation_source_of_income ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Pensioner</span>
                                        <span class="uppercase">{{ $beneficiary->are_youapensioner ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Family Count</span>
                                        <span>{{ $beneficiary->number_of_family_members ?? 'N/A' }} Members</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">House Type</span>
                                        <span class="uppercase">{{ $beneficiary->type_of_house ?? 'N/A' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column -->
                        <div class="space-y-4">
                            <!-- SECTION 3: Amenities & Eligibility -->
                            <div class="bg-slate-50 border border-slate-150 rounded-xl p-3.5">
                                <h4 class="text-[10px] font-black uppercase text-emerald-600 tracking-wider mb-3 flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-md font-bold">rule</span>
                                    Ownership Declarations & Exclusions
                                </h4>
                                <div class="grid grid-cols-2 gap-x-4 gap-y-2.5 text-[11px] font-bold text-slate-700">
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">AC Installed</span>
                                        <span class="uppercase">{{ $beneficiary->do_you_have_an_air_conditioner ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Electricity Acc</span>
                                        <span class="font-mono">{{ $beneficiary->electricity_bill_account_no ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Other Property across India</span>
                                        <span class="uppercase text-slate-600 leading-snug">{{ $beneficiary->do_you_own_any_property_or_house_across_india ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Exclusion Trigger</span>
                                        <span class="uppercase text-rose-600 font-extrabold">{{ $beneficiary->exclusion ?? 'N/A' }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- SECTION 4: Family Details -->
                            <div class="bg-slate-50 border border-slate-150 rounded-xl p-3.5">
                                <h4 class="text-[10px] font-black uppercase text-emerald-600 tracking-wider mb-3 flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-md font-bold">family_restroom</span>
                                    Parents & Spouse Information
                                </h4>
                                <div class="grid grid-cols-3 gap-x-4 gap-y-2.5 text-[11px] font-bold text-slate-700">
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Father's Name</span>
                                        <span class="uppercase">{{ $beneficiary->father_name ?? $beneficiary->fathers_full_name ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Mother's Name</span>
                                        <span class="uppercase">{{ $beneficiary->mother_name ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Spouse Name</span>
                                        <span class="uppercase">{{ $beneficiary->spouse_name ?? 'N/A' }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- SECTION 5: Vehicle Declarations -->
                            <div class="bg-slate-50 border border-slate-150 rounded-xl p-3.5">
                                <h4 class="text-[10px] font-black uppercase text-emerald-600 tracking-wider mb-3 flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-md font-bold">directions_car</span>
                                    Vehicle Declarations
                                </h4>
                                <div class="grid grid-cols-3 gap-x-4 gap-y-2.5 text-[11px] font-bold text-slate-700">
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Owns Vehicle</span>
                                        <span class="uppercase">{{ $beneficiary->vehicle_ownership ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Vehicle Type</span>
                                        <span class="uppercase">{{ $beneficiary->type_of_vehicle ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[8px] font-black uppercase text-slate-400 tracking-wider">Reg No.</span>
                                        <span class="font-mono uppercase">{{ $beneficiary->vehicle_registration_number ?? 'N/A' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                @endif

                <!-- Back Actions -->
                <div class="pt-4 border-t border-slate-100 flex justify-between items-center">
                    <a href="{{ route('ews.department.dashboard') }}?type={{ $beneficiary->type }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-black uppercase tracking-wider transition flex items-center gap-1">
                        <span class="material-symbols-outlined text-sm">arrow_back</span>
                        <span>Back to Dashboard</span>
                    </a>
                </div>

            </div>

        </main>
    </div>

</body>
</html>
