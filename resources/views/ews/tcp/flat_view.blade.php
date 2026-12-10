@php
    $isDepartment = request()->routeIs('ews.department.*') || ($user && $user->role === 'ews_department');
    $isStp = request()->routeIs('ews.stp.*') || ($user && in_array($user->role, ['ews_stp', 'stp']));
    $isApproved = !empty($flat->is_aproved_by_dtp) || !empty($flat->is_approved_by_dtp);
    $flatsCount = $stats['total_flats'] ?? \Illuminate\Support\Facades\DB::table('ews_builder_flats')->count();
    $developerFlatsCount = $flatsCount;

    $tcpLicenceData = $tcpLicenceData ?? null;
    $hasApiSuccess = !empty($tcpLicenceData['success']) && !empty($tcpLicenceData['data']);
    $api = $hasApiSuccess ? $tcpLicenceData['data'] : null;

    // Helper comparison function for text matching
    $checkMatch = function($val1, $val2) {
        $c1 = strtolower(trim(preg_replace('/[^a-zA-Z0-9]/', '', (string)$val1)));
        $c2 = strtolower(trim(preg_replace('/[^a-zA-Z0-9]/', '', (string)$val2)));
        if (empty($c1) && empty($c2)) return null;
        if (empty($c1) || empty($c2)) return false;
        return ($c1 === $c2 || str_contains($c1, $c2) || str_contains($c2, $c1));
    };

    $devLicence = $flat->license_no ?? '';
    $devDeveloper = $project->colonizer_name ?? $flat->developer_name ?? $creator->name ?? '';
    $devProject = $flat->project_name ?? '';
    $devDistrict = $flat->district_name ?? '';
    // Strict Zone-wise District Filtering based on logged in user's zone
    $userZoneId = $user->zone_id ?? null;
    if (empty($userZoneId) && !empty($user)) {
        $cleanZone = strtoupper(trim(str_ireplace(' ZONE', '', ($user->zone_name ?? '') ?: ($user->district_name ?? ''))));
        if ($cleanZone) {
            $stpZoneObj = \Illuminate\Support\Facades\DB::table('ews_stp_districts')->where('name', $cleanZone)->first();
            if ($stpZoneObj) {
                $userZoneId = $stpZoneObj->id;
            } else {
                $distObj = \Illuminate\Support\Facades\DB::table('ews_districts')->where('name', $cleanZone)->first();
                if ($distObj && $distObj->zone_id) {
                    $userZoneId = $distObj->zone_id;
                }
            }
        }
    }
    if (empty($userZoneId) && !empty($flat->zone_id)) {
        $userZoneId = $flat->zone_id;
    }

    $distQuery = \Illuminate\Support\Facades\DB::table('ews_districts')->orderBy('name', 'asc');
    if (!empty($userZoneId)) {
        $distQuery->where('zone_id', $userZoneId);
    }
    $allDistricts = $distQuery->get();
    $currentDistId = $flat->district_id ?: ($flat->dist_id ?: null);
    $currentDistName = strtoupper(trim($devDistrict ?: ($flat->district_name ?: '')));
    $devSector = $flat->sector_no ?? ($project->sector ?? '');
    $devArea = $flat->area_of_project ?? ($project->total_project_area ?? '');
    $devTown = $flat->town_name ?? '';
    $devZone = $flat->zone_name ?? 'Zone';

    $devDevPlan = $flat->master_development_plan ?? ($project->master_development_plan ?? '');
    $devPurpose = $flat->approved_purpose ?? ($project->approved_purpose ?? '');
    $devValidity = $flat->licence_validity_date ?? ($project->licence_validity_date ?? '');
    $devGrantStatus = $flat->grant_status ?? ($project->grant_status ?? '');
    $devCaseNo = $flat->case_no ?? ($project->case_no ?? '');
    $devAppNo = $flat->application_no ?? ($project->application_no ?? '');

    $cleanDate = function($val) {
        if (empty($val)) return '';
        $s = trim((string)$val);
        $s = preg_replace('/[T\s]+\d{1,2}:\d{2}(?::\d{2})?(?:\.\d+)?(?:\s*(?:AM|PM))?$/i', '', $s);
        return trim($s);
    };
    $cleanDevValidity = $cleanDate($devValidity);

    $formatSector = function($val) {
        $s = trim((string)($val ?? ''));
        if ($s === '' || $s === '—' || strcasecmp($s, 'N/A') === 0) return '';
        return preg_match('/^sec(tor)?\b/i', $s) ? $s : 'Sector ' . $s;
    };
    $formatArea = function($val) {
        $s = trim((string)($val ?? ''));
        if ($s === '' || $s === '—' || strcasecmp($s, 'N/A') === 0) return '';
        return preg_match('/\bacres?\b/i', $s) ? $s : $s . ' Acres';
    };

    $apiLic = $api['LicenceNo'] ?? null;
    $apiProject = $api['ColonyName'] ?? null;
    $apiDeveloper = $api['Developer'] ?? null;
    $apiDistrict = $api['District'] ?? null;
    $apiSector = $api['Sector'] ?? null;
    $apiSectorFull = $formatSector($apiSector);
    $apiArea = $api['AreaInAcre'] ?? null;
    $apiAreaFull = $formatArea($apiArea);
    $apiDevPlan = $api['DevelopmentPlan'] ?? null;
    $apiPurpose = $api['Purpose'] ?? null;
    $apiValid = $api['LicenceValidUpto'] ?? null;
    $cleanApiValidity = $cleanDate($apiValid);
    $apiStatus = $api['Status'] ?? null;
    $apiCase = $api['CaseNo'] ?? null;
    $apiApp = $api['ApplicationNo'] ?? null;

    $mLic = $apiLic ? $checkMatch($devLicence, $apiLic) : null;
    $mProject = $apiProject ? $checkMatch($devProject, $apiProject) : null;
    $mDeveloper = $apiDeveloper ? $checkMatch($devDeveloper, $apiDeveloper) : null;
    $mDistrict = $apiDistrict ? $checkMatch($devDistrict, $apiDistrict) : null;
    $mSector = $apiSector ? $checkMatch($devSector, $apiSector) : null;
    $mArea = $apiArea ? $checkMatch($devArea, $apiArea) : null;
    $mDevPlan = $apiDevPlan ? $checkMatch($devDevPlan, $apiDevPlan) : null;
    $mPurpose = $apiPurpose ? $checkMatch($devPurpose, $apiPurpose) : null;
    $mValidity = ($cleanApiValidity || $apiStatus) ? $checkMatch($cleanDevValidity . ' ' . $devGrantStatus, $cleanApiValidity . ' ' . $apiStatus) : null;
    $mCaseApp = ($apiCase || $apiApp) ? $checkMatch($devCaseNo . ' ' . $devAppNo, $apiCase . ' ' . $apiApp) : null;

    $discrepancyCount = 0;
    if ($api) {
        if ($apiLic && !$mLic) $discrepancyCount++;
        if ($apiProject && !$mProject) $discrepancyCount++;
        if ($apiDeveloper && !$mDeveloper) $discrepancyCount++;
        if ($apiDistrict && !$mDistrict) $discrepancyCount++;
        if ($apiSector && !$mSector) $discrepancyCount++;
        if ($apiArea && !$mArea) $discrepancyCount++;
        if ($apiDevPlan && !$mDevPlan && !empty($devDevPlan)) $discrepancyCount++;
        if ($apiPurpose && !$mPurpose && !empty($devPurpose)) $discrepancyCount++;
        if (($cleanApiValidity || $apiStatus) && !$mValidity && (!empty($cleanDevValidity) || !empty($devGrantStatus))) $discrepancyCount++;
        if (($apiCase || $apiApp) && !$mCaseApp && (!empty($devCaseNo) || !empty($devAppNo))) $discrepancyCount++;
    }
@endphp
<!DOCTYPE html>
<html lang="en" class="h-full bg-[#f4f7fa] text-slate-800">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>EWS Flat Dossier - Flat #{{ $flat->flat_number }} | {{ $isDepartment ? 'Department' : ($isStp ? 'STP Haryana' : 'TCP') }}</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500;600;700&family=Outfit:wght@500;600;700;800;900&family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- jQuery & SweetAlert2 -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Outfit', sans-serif; }
        .font-mono { font-family: 'Fira Code', monospace; }
        .custom-scroll::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scroll::-webkit-scrollbar-track { background: #f1f5f9; }
        .custom-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        .custom-scroll::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        
        .material-symbols-outlined {
            font-family: 'Material Symbols Outlined' !important;
            font-weight: normal;
            font-style: normal;
            font-size: 20px;
            line-height: 1;
            letter-spacing: normal;
            text-transform: none;
            display: inline-block;
            white-space: nowrap;
            word-wrap: normal;
            direction: ltr;
            -webkit-font-feature-settings: 'liga';
            -webkit-font-smoothing: antialiased;
        }
        
        @keyframes pulse-subtle {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.6; }
        }
        .animate-pulse-subtle { animation: pulse-subtle 2s cubic-bezier(0.4, 0, 0.6, 1) infinite; }

        /* Prevent SweetAlert2 from breaking body h-screen / sidebar full height */
        html body.swal2-shown,
        html body.swal2-height-auto,
        html body.swal2-shown.swal2-height-auto {
            height: 100vh !important;
            max-height: 100vh !important;
            overflow: hidden !important;
        }

        @media print {
            body { background: white !important; }
            header, aside, #btn-back, .no-print { display: none !important; }
            #printable-area { width: 100% !important; margin: 0 !important; padding: 0 !important; }
        }
    </style>
</head>
<body class="h-screen overflow-hidden flex {{ $isDepartment ? 'bg-[#f1f8f4]' : 'bg-[#f8fafc]' }} text-slate-800">

    <!-- 1. Left Navigation Sidebar -->
    @if($isDepartment)
        @include('ews.department.partials.sidebar')
    @elseif($isStp)
        @include('ews.stp.partials.sidebar')
    @else
        @include('ews.tcp.partials.sidebar')
    @endif

    <!-- 2. Right Workspace Container -->
    <div class="{{ $isDepartment ? 'flex-1 min-w-0 flex flex-col ml-[260px] h-screen overflow-hidden' : 'flex-1 flex flex-col h-full overflow-hidden min-w-0' }}">
        
        <!-- Top Navigation Bar (Comfortable 52px height) -->
        <header class="bg-white border-b border-slate-200 sticky top-0 z-30 shadow-xs shrink-0 h-13 px-4 pr-36 sm:pr-44 flex items-center justify-between">
            <!-- Left: Back Button, Emblem & Identification -->
            <div class="flex items-center gap-3 min-w-0">
                <a href="{{ $backUrl ?? route($isDepartment ? 'ews.department.builder-flats' : ($isStp ? 'ews.stp.dashboard' : 'ews.tcp.dashboard')) }}" id="btn-back" title="Back to Master Matrix"
                    class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-sky-100 text-slate-700 hover:text-sky-700 border border-slate-200 flex items-center justify-center transition-all shadow-xs shrink-0 group">
                    <i class="bi bi-arrow-left text-sm transition-transform group-hover:-translate-x-0.5"></i>
                </a>

                <div class="flex items-center gap-2 min-w-0">
                    <img src="{{ asset('Haryana_emblem.png') }}" class="w-7 h-7 object-contain shrink-0" alt="Haryana Emblem">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="text-xs font-black uppercase tracking-wider text-slate-900 hidden sm:inline">EWS FLAT DOSSIER:</span>
                        <span class="text-sm font-black font-mono text-violet-700" id="header-flat-num">FLAT #{{ $flat->flat_number }}</span>
                        <span class="px-2 py-0.5 rounded text-xs font-mono font-bold bg-slate-100 text-slate-700 border border-slate-200" id="header-tower-num">TOWER: {{ $flat->block_tower_number ?? '—' }}</span>
                        <span class="px-2 py-0.5 rounded text-xs font-mono font-bold bg-slate-100 text-slate-700 border border-slate-200" id="header-floor">{{ $flat->floor ?? '—' }}</span>
                        @if($isStp)
                            <span class="px-2 py-0.5 rounded text-xs font-bold uppercase flex items-center gap-1 {{ $hasApiSuccess ? 'bg-emerald-100 text-emerald-800 border border-emerald-300' : 'bg-amber-100 text-amber-800 border border-amber-300' }}" id="top-api-badge">
                                <i class="bi {{ $hasApiSuccess ? 'bi-patch-check-fill text-emerald-600' : 'bi-exclamation-triangle-fill text-amber-600' }}"></i>
                                <span id="top-api-badge-text">{{ $hasApiSuccess ? 'TCP API Verified' : 'TCP Unverified' }}</span>
                            </span>
                        @else
                            <span class="px-2 py-0.5 bg-emerald-100 text-emerald-800 border border-emerald-200 rounded text-xs font-bold uppercase">Read-Only</span>
                        @endif

                        <!-- STP Clearance Status Badge -->
                        @if($flat->is_aproved_by_dtp)
                            <span class="px-2.5 py-0.5 bg-emerald-100 text-emerald-800 border border-emerald-300 rounded-lg text-xs font-bold uppercase inline-flex items-center gap-1 shadow-xs">
                                <i class="bi bi-patch-check-fill text-emerald-600"></i>
                                <span>STP Approved</span>
                            </span>
                        @else
                            <span class="px-2.5 py-0.5 bg-amber-100 text-amber-800 border border-amber-300 rounded-lg text-xs font-bold uppercase inline-flex items-center gap-1 shadow-xs">
                                <i class="bi bi-hourglass-split text-amber-600"></i>
                                <span>Pending Clearance</span>
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right: Action Bar (Print button shifted safely away from browser language widget) -->
            <div class="flex items-center gap-2 shrink-0">
                <!-- Print Button -->
                <button type="button" onclick="window.print()" title="Print Unit Dossier"
                    class="px-2.5 py-1.5 bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 rounded-lg text-xs font-bold flex items-center gap-1.5 shadow-xs cursor-pointer transition-all">
                    <i class="bi bi-printer text-slate-500"></i>
                    <span class="hidden sm:inline">Print</span>
                </button>
            </div>
        </header>

        <!-- Main Workspace (Spacious, Zero Cramping, Clean Hierarchy) -->
        <main class="flex-1 overflow-y-auto px-4 py-3 space-y-3.5 custom-scroll" id="printable-area">
            
            <!-- 1. Executive Hero Ribbon -->
            <div class="bg-gradient-to-r from-slate-900 via-slate-850 to-slate-900 text-white rounded-xl px-5 py-3 shadow-sm border border-slate-800 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 flex-wrap">
                    <div class="w-9 h-9 rounded-lg bg-cyan-500/20 text-cyan-400 border border-cyan-400/30 flex items-center justify-center text-lg shrink-0">
                        <i class="bi bi-building"></i>
                    </div>
                    <span class="text-base font-black uppercase tracking-wider text-cyan-300" id="hero-project-name">{{ $flat->project_name ?? '—' }}</span>
                    <span class="text-slate-600">•</span>
                    <span class="text-sm text-slate-300">Colonizer: <strong class="text-white font-bold" id="hero-developer-name">{{ $project->colonizer_name ?? $flat->developer_name ?? $creator->name ?? '—' }}</strong></span>
                    <span class="text-slate-600">•</span>
                    <span class="text-sm font-mono text-emerald-400 font-bold" id="hero-license-no">Lic #{{ $flat->license_no ?? '—' }}</span>
                    <span class="text-slate-600">•</span>
                    <span class="text-sm text-slate-300" id="hero-district-town">
                        <i class="bi bi-geo-alt-fill text-rose-400 text-xs"></i> 
                        {{ $flat->town_name ?? '' }}{{ $flat->town_name && $flat->district_name ? ', ' : '' }}{{ $flat->district_name ?? '' }} ({{ $flat->zone_name ?? 'Zone' }})
                    </span>
                    <span class="text-slate-600">•</span>
                    <span class="text-sm text-amber-300 font-bold" id="hero-sector">{{ $formatSector($flat->sector_no ?? ($project->sector ?? null)) ?: 'Sector —' }}</span>
                </div>
            </div>

            <!-- 2. Symmetrical 3-Column Executive Overview Grid (Balanced Height & Content Distribution) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3.5 items-stretch">

                <!-- CARD 1: Architectural & Statutory Unit Data -->
                <div class="bg-white border border-slate-200 rounded-xl p-4 shadow-xs flex flex-col justify-between h-full">
                    <div>
                        <div class="flex items-center justify-between pb-2 mb-3 border-b border-slate-150">
                            <h3 class="text-xs font-black uppercase tracking-wider text-slate-900 flex items-center gap-1.5">
                                <i class="bi bi-grid-3x3-gap-fill text-sky-600 text-sm"></i>
                                <span>Architectural Identity</span>
                            </h3>
                            <span class="text-xs font-bold uppercase px-2 py-0.5 rounded bg-sky-50 text-sky-700 border border-sky-200">Unit Spec</span>
                        </div>

                        <!-- 4 Key-Value Metric Boxes -->
                        <div class="grid grid-cols-2 gap-2 mb-2.5">
                            <div class="bg-slate-50 border border-slate-200 rounded-lg p-2.5">
                                <span class="block text-xs font-bold text-slate-500 uppercase tracking-wide">Flat Number</span>
                                <span class="text-2xl font-black font-mono text-violet-700 leading-tight block mt-0.5" id="card-flat-number">{{ $flat->flat_number }}</span>
                            </div>
                            <div class="bg-slate-50 border border-slate-200 rounded-lg p-2.5">
                                <span class="block text-xs font-bold text-slate-500 uppercase tracking-wide">Block / Tower</span>
                                <span class="text-base font-black font-mono text-indigo-700 truncate leading-tight block mt-0.5" id="card-block-tower">{{ $flat->block_tower_number ?? '—' }}</span>
                            </div>
                            <div class="bg-slate-50 border border-slate-200 rounded-lg p-2.5">
                                <span class="block text-xs font-bold text-slate-500 uppercase tracking-wide">Floor Details</span>
                                <span class="text-sm font-bold text-slate-800 leading-tight truncate block mt-0.5" id="card-floor">{{ $flat->floor ?? '—' }}</span>
                            </div>
                            <div class="bg-slate-50 border border-slate-200 rounded-lg p-2.5">
                                <span class="block text-xs font-bold text-slate-500 uppercase tracking-wide">Register Flat</span>
                                <span class="text-sm font-bold text-slate-700 leading-tight uppercase block mt-0.5">{{ $flat->register_flat ?? 'YES' }}</span>
                            </div>
                        </div>

                        <!-- Location & Site Address Details -->
                        <div class="divide-y divide-slate-100 text-xs">
                            <div class="py-1.5 flex items-center justify-between gap-2">
                                <span class="text-slate-500 font-medium shrink-0">Administrative Zone:</span>
                                <span class="font-bold text-slate-700 uppercase" id="card-zone-name">{{ $flat->zone_name ?: 'ROHTAK ZONE' }}</span>
                            </div>
                            <div class="py-1.5 flex items-center justify-between gap-2">
                                <span class="text-slate-500 font-medium shrink-0">District & Town:</span>
                                <span class="font-bold text-slate-700 uppercase text-right" id="card-district-town">
                                    {{ $flat->town_name ?? '' }}{{ $flat->town_name && $flat->district_name ? ', ' : '' }}{{ $flat->district_name ?? '—' }}
                                </span>
                            </div>
                            <div class="py-1.5 flex items-center justify-between gap-2">
                                <span class="text-slate-500 font-medium shrink-0">Town Planning Sector:</span>
                                <span class="font-bold text-amber-700" id="card-sector-no">{{ $formatSector($flat->sector_no ?: ($project->sector ?? null)) ?: 'Sector —' }}</span>
                            </div>
                            <div class="py-1.5 flex items-start justify-between gap-2">
                                <span class="text-slate-500 font-medium shrink-0">Site Address / Plan:</span>
                                <div class="text-right">
                                    <span class="font-medium text-slate-600 break-words text-xs block" id="card-address" title="{{ $flat->address_of_project }}">{{ $flat->address_of_project ?: '—' }}</span>
                                    @php
                                        $devPlanRaw = $flat->developer_plan ?: ($project->developer_plan ?? null);
                                        $devPlanUrl = null;
                                        if (!empty($devPlanRaw)) {
                                            if (str_starts_with($devPlanRaw, 'http://') || str_starts_with($devPlanRaw, 'https://')) {
                                                $devPlanUrl = $devPlanRaw;
                                            } elseif (str_starts_with($devPlanRaw, 'storage/')) {
                                                $devPlanUrl = asset($devPlanRaw);
                                            } else {
                                                $devPlanUrl = asset('storage/' . ltrim($devPlanRaw, '/'));
                                            }
                                        }
                                    @endphp
                                    @if(!empty($devPlanUrl))
                                        <a href="{{ $devPlanUrl }}" target="_blank" class="inline-flex items-center gap-1 text-[11px] font-bold text-sky-600 hover:text-sky-800 underline mt-0.5">
                                            <i class="bi bi-file-earmark-pdf"></i> Developer Plan PDF
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CARD 2: Project & Colonizer Statutory Profile -->
                <div class="bg-white border border-slate-200 rounded-xl p-4 shadow-xs flex flex-col justify-between h-full">
                    <div>
                        <div class="flex items-center justify-between pb-2 mb-3 border-b border-slate-150">
                            <h3 class="text-xs font-black uppercase tracking-wider text-slate-900 flex items-center gap-1.5">
                                <i class="bi bi-buildings-fill text-indigo-600 text-sm"></i>
                                <span>Project & Colonizer Profile</span>
                            </h3>
                            <span class="text-xs font-mono font-bold px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 border border-indigo-200" id="card-license-badge">
                                {{ $flat->license_no ? 'Lic #' . $flat->license_no : 'Project' }}
                            </span>
                        </div>

                        <!-- Project Specifications Key-Value List -->
                        <div class="divide-y divide-slate-100 text-xs">
                            <div class="py-1.5 flex items-start justify-between gap-2">
                                <span class="text-slate-500 font-medium shrink-0">Project Name:</span>
                                <span class="font-bold text-slate-900 text-sm break-words text-right" id="card-project-name" title="{{ $flat->project_name }}">{{ $flat->project_name ?: '—' }}</span>
                            </div>
                            <div class="py-1.5 flex items-start justify-between gap-2">
                                <span class="text-slate-500 font-medium shrink-0">Developer / Colonizer:</span>
                                <span class="font-bold text-slate-800 text-sm break-words text-right" id="card-developer-name" title="{{ $devDeveloper }}">{{ $devDeveloper ?: '—' }}</span>
                            </div>
                            <div class="py-1.5 flex items-center justify-between gap-2">
                                <span class="text-slate-500 font-medium shrink-0">License Number:</span>
                                <span class="font-mono font-bold text-emerald-700 text-sm" id="card-license-no">{{ $flat->license_no ?: '—' }}</span>
                            </div>
                            <div class="py-1.5 flex items-center justify-between gap-2">
                                <span class="text-slate-500 font-medium shrink-0">Total Project Area:</span>
                                <span class="font-bold text-slate-800" id="card-area">{{ $formatArea($flat->area_of_project) ?: '—' }}</span>
                            </div>
                            <div class="py-1.5 flex items-center justify-between gap-2">
                                <span class="text-slate-500 font-medium shrink-0">Master Dev Plan:</span>
                                <span class="font-bold text-slate-800 uppercase text-right" id="card-devplan">{{ $devDevPlan ?: '—' }}</span>
                            </div>
                            <div class="py-1.5 flex items-center justify-between gap-2">
                                <span class="text-slate-500 font-medium shrink-0">Approved Scheme / Purpose:</span>
                                <span class="font-bold text-slate-800 text-right" id="card-purpose">{{ $devPurpose ?: '—' }}</span>
                            </div>
                            <div class="py-1.5 flex items-center justify-between gap-2">
                                <span class="text-slate-500 font-medium shrink-0">Licence Validity & Status:</span>
                                <span class="font-bold text-emerald-700 text-right" id="card-validity">
                                    {{ $cleanDevValidity ?: '—' }}{{ $devGrantStatus ? ' (' . $devGrantStatus . ')' : '' }}
                                </span>
                            </div>
                            <div class="py-1.5 flex items-center justify-between gap-2">
                                <span class="text-slate-500 font-medium shrink-0">Govt Case & App No:</span>
                                <span class="font-mono font-bold text-slate-800 text-right" id="card-case-app">
                                    {{ $devCaseNo ?: '—' }} / {{ $devAppNo ?: '—' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CARD 3: Compliance Sanctions, OC Clearance & Quotas (Steps 10 & 11) -->
                <div class="bg-white border border-slate-200 rounded-xl p-4 shadow-xs flex flex-col justify-between h-full">
                    <div>
                        <div class="flex items-center justify-between pb-2 mb-3 border-b border-slate-150">
                            <h3 class="text-xs font-black uppercase tracking-wider text-slate-900 flex items-center gap-1.5">
                                <i class="bi bi-shield-check text-emerald-600 text-sm"></i>
                                <span>Sanctions, OC & Quotas</span>
                            </h3>
                        </div>

                        <!-- Step 10 Sanctions Row -->
                        <div class="bg-slate-50 border border-slate-200 rounded-lg p-2.5 mb-2">
                            <div class="flex items-center justify-between text-xs mb-1">
                                <span class="font-bold text-slate-700 uppercase">Building Plan Sanction:</span>
                                <span class="px-2 py-0.5 rounded font-black text-xs uppercase {{ strtolower($flat->approved_building_plan ?? '') === 'no' ? 'bg-rose-100 text-rose-800' : 'bg-emerald-100 text-emerald-800' }}" id="card-building-plan-status">
                                    {{ $flat->approved_building_plan ?? 'Approved' }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between text-xs text-slate-600">
                                <span>Date: <strong class="font-mono text-slate-800 font-bold" id="card-building-plan-date">{{ $cleanDate($flat->building_plan_approval_date) ?: '—' }}</strong></span>
                                @php
                                    $bldgPlanRaw = $flat->building_plan_copy ?: ($project->building_plan_copy ?? null);
                                    $bldgPlanUrl = null;
                                    if (!empty($bldgPlanRaw)) {
                                        if (str_starts_with($bldgPlanRaw, 'http://') || str_starts_with($bldgPlanRaw, 'https://')) {
                                            $bldgPlanUrl = $bldgPlanRaw;
                                        } elseif (str_starts_with($bldgPlanRaw, 'storage/')) {
                                            $bldgPlanUrl = asset($bldgPlanRaw);
                                        } else {
                                            $bldgPlanUrl = asset('storage/' . ltrim($bldgPlanRaw, '/'));
                                        }
                                    }
                                @endphp
                                @if(!empty($bldgPlanUrl))
                                    <a href="{{ $bldgPlanUrl }}" target="_blank"
                                        class="px-2 py-0.5 bg-sky-600 hover:bg-sky-700 text-white rounded text-xs font-bold uppercase inline-flex items-center gap-1 shadow-xs transition">
                                        <i class="bi bi-file-earmark-pdf-fill"></i>
                                        <span>Plan PDF</span>
                                    </a>
                                @else
                                    <span class="font-mono text-slate-400 italic text-xs">No PDF</span>
                                @endif
                            </div>
                        </div>

                        <!-- Step 11 OC Compliance Row -->
                        <div class="bg-slate-50 border border-slate-200 rounded-lg p-2.5 mb-2.5">
                            <div class="flex items-center justify-between text-xs mb-1">
                                <span class="font-bold text-slate-700 uppercase">Occupation Cert (OC):</span>
                                <span class="px-2 py-0.5 rounded font-black text-xs uppercase bg-amber-100 text-amber-800" id="card-oc-status">
                                    {{ $flat->oc_status ?? ($flat->oc_status_yn ?? 'Part') }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between text-xs text-slate-600">
                                <span>Date: <strong class="font-mono text-slate-800 font-bold" id="card-oc-date">{{ $cleanDate($flat->oc_date) ?: '—' }}</strong></span>
                                @php
                                    $ocRaw = $flat->oc_copy_file ?: ($flat->oc_copy ?: ($project->oc_copy ?? null));
                                    $ocFileUrl = null;
                                    if (!empty($ocRaw)) {
                                        if (str_starts_with($ocRaw, 'http://') || str_starts_with($ocRaw, 'https://')) {
                                            $ocFileUrl = $ocRaw;
                                        } elseif (str_starts_with($ocRaw, 'storage/')) {
                                            $ocFileUrl = asset($ocRaw);
                                        } else {
                                            $ocFileUrl = asset('storage/' . ltrim($ocRaw, '/'));
                                        }
                                    }
                                @endphp
                                @if(!empty($ocFileUrl))
                                    <a href="{{ $ocFileUrl }}" target="_blank"
                                        class="px-2 py-0.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded text-xs font-bold uppercase inline-flex items-center gap-1 shadow-xs transition">
                                        <i class="bi bi-file-earmark-pdf-fill"></i>
                                        <span>OC PDF</span>
                                    </a>
                                @else
                                    <span class="font-mono text-slate-400 italic text-xs">No OC PDF</span>
                                @endif
                            </div>
                        </div>

                        <!-- 4 Quota Metric Chips -->
                        <div class="grid grid-cols-4 gap-1.5 text-center mb-1">
                            <div class="bg-slate-50 p-2 rounded-lg border border-slate-200">
                                <span class="block text-xs font-bold uppercase text-slate-500">Total</span>
                                <span class="text-base font-black font-mono text-slate-800 mt-0.5 block" id="card-total-flats">{{ $flat->total_flats_in_project ?? '—' }}</span>
                            </div>
                            <div class="bg-slate-50 p-2 rounded-lg border border-slate-200">
                                <span class="block text-xs font-bold uppercase text-slate-500">EWS</span>
                                <span class="text-base font-black font-mono text-emerald-700 mt-0.5 block" id="card-total-ews">{{ $flat->total_ews_flats_in_project ?? '—' }}</span>
                            </div>
                            <div class="bg-slate-50 p-2 rounded-lg border border-slate-200">
                                <span class="block text-xs font-bold uppercase text-slate-500">Draw</span>
                                <span class="text-base font-black font-mono text-sky-700 mt-0.5 block" id="card-draw-flats">{{ $flat->flats_offered_for_draw ?? '—' }}</span>
                            </div>
                            <div class="bg-slate-50 p-2 rounded-lg border border-slate-200">
                                <span class="block text-xs font-bold uppercase text-slate-500">Rem OC</span>
                                <span class="text-base font-black font-mono text-amber-700 mt-0.5 block" id="card-rem-oc">{{ $flat->remaining_flats_for_oc ?? '—' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- STP Clearance Status Footer -->
                    <div class="mt-3 pt-2.5 border-t border-slate-150">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-bold text-slate-500 uppercase">STP Clearance:</span>
                            @if($flat->is_aproved_by_dtp)
                                <span class="font-mono font-bold text-emerald-700 flex items-center gap-1">
                                    <i class="bi bi-patch-check-fill text-emerald-600"></i>
                                    <span>{{ $flat->dtp_user_name ?? 'STP' }} ({{ $flat->dtp_approved_at ? date('d/m/Y', strtotime($flat->dtp_approved_at)) : 'Approved' }})</span>
                                </span>
                            @else
                                <span class="font-mono font-bold text-amber-700 flex items-center gap-1">
                                    <i class="bi bi-hourglass-split text-amber-600"></i>
                                    <span>Awaiting Clearance</span>
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

            </div>

            <!-- STP Statutory Verification & Certification Remarks (Read-Only) -->
            @if($flat->is_aproved_by_dtp)
                <div class="bg-white border border-emerald-200 rounded-xl p-4 shadow-xs">
                    <div class="flex items-center justify-between pb-2 mb-2 border-b border-emerald-100 flex-wrap gap-2">
                        <h3 class="text-xs font-black uppercase tracking-wider text-emerald-900 flex items-center gap-1.5">
                            <i class="bi bi-patch-check-fill text-emerald-600 text-sm"></i>
                            <span>Senior Town Planner (STP) Certification &amp; Approval Remarks</span>
                        </h3>
                        <span class="text-xs font-mono font-bold text-emerald-700">
                            Certified by {{ $flat->dtp_user_name ?? 'STP Official' }}
                            @if($flat->dtp_approved_at)
                                • {{ date('d M, Y h:i A', strtotime($flat->dtp_approved_at)) }}
                            @endif
                        </span>
                    </div>
                    <p class="text-xs text-emerald-950 font-medium whitespace-pre-wrap leading-relaxed">{{ $flat->dtp_approval_remarks ?: ($flat->dtp_remarks ?: 'No remarks recorded.') }}</p>
                </div>
            @endif

            <!-- Dossier Source & Audit Info Bar (Read-Only) -->
            <div class="bg-white border border-slate-200 rounded-xl px-4 py-2.5 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs text-slate-500">
                <div class="flex items-center gap-2">
                    <i class="bi bi-database-check text-emerald-600"></i>
                    <span>EWS Master Database Record: <strong class="text-slate-700 font-mono">#{{ $flat->id }}</strong> (UUID: <span class="font-mono text-slate-600">{{ $flat->secure_id }}</span>)</span>
                </div>
                <div class="flex items-center gap-2">
                    <span>Registered by: <strong class="text-slate-700">{{ $creator->name ?? ($flat->developer_name ?? 'Developer') }}</strong></span>
                    @if($flat->created_at)
                        <span class="text-slate-400">•</span>
                        <span class="font-mono text-slate-600">{{ $flat->created_at->format('d M, Y h:i A') }}</span>
                    @endif
                </div>
            </div>

            @if($isStp)
            <!-- ========================================================================= -->
            <!-- 3. DEDICATED HARYANA TCP (EODB) LIVE GATEWAY & RECONCILIATION SUITE (STP ONLY) -->
            <!-- ========================================================================= -->
            <section id="section-tcp-suite" class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                
                <!-- Form Header Bar (Clean Light Theme) -->
                <div class="bg-gradient-to-r from-sky-50 via-slate-50 to-indigo-50/60 border-b border-slate-200/90 text-slate-800 px-5 py-3 flex flex-col md:flex-row md:items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-indigo-100 text-indigo-700 border border-indigo-200 flex items-center justify-center text-lg shrink-0 shadow-2xs">
                            <i class="bi bi-file-earmark-check-fill"></i>
                        </div>
                        <div>
                            <h2 class="text-sm font-bold text-slate-900 leading-tight">
                                EWS Flat Statutory Verification & Reconciliation Form
                            </h2>
                            <p class="text-xs text-slate-500">Cross-examine Developer Entry with Official TCP Haryana API & Submit Final Approval</p>
                        </div>
                    </div>

                    <!-- Actions: Licence Badge + Adopt All Button -->
                    <div class="flex items-center gap-2 shrink-0 flex-wrap">
                        <div class="flex items-center gap-1.5 bg-white border border-slate-300 px-3 py-1.5 rounded-lg select-all shadow-xs" title="Licence Number is fixed for this flat and cannot be edited">
                            <span class="text-xs font-mono font-bold text-slate-500">LIC:</span>
                            <span class="text-sm font-mono font-bold text-emerald-700" id="suite-licence-display">{{ $flat->license_no ?: '—' }}</span>
                            <i class="bi bi-lock-fill text-slate-400 text-xs ml-0.5" title="Locked: Licence Number cannot be edited"></i>
                        </div>
                        <input type="hidden" id="query-licence-input" value="{{ $flat->license_no ?? '' }}">

                        @if($isStp && !$isApproved)
                            <button type="button" onclick="adoptAllApiValues()" id="btn-suite-adopt-all"
                                class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-bold uppercase flex items-center gap-1.5 shadow-sm transition cursor-pointer {{ $hasApiSuccess ? '' : 'opacity-60 pointer-events-none' }}"
                                title="Adopt all official TCP API values into the form">
                                <i class="bi bi-check2-all text-sm"></i>
                                <span>⚡ Adopt All Official Values</span>
                            </button>
                        @elseif($isApproved)
                            <span class="px-3.5 py-1.5 bg-emerald-100 text-emerald-800 border border-emerald-300 rounded-lg text-xs font-bold uppercase inline-flex items-center gap-1.5 shadow-2xs">
                                <i class="bi bi-lock-fill text-emerald-600"></i> Dossier Approved & Locked
                            </span>
                        @endif
                    </div>
                </div>


                <!-- Alert Banner when TCP API data is not received -->
                <div id="tcp-api-alert-banner" class="{{ $hasApiSuccess ? 'hidden ' : '' }}mx-5 mt-4 p-3.5 bg-rose-50 border border-rose-200 rounded-xl flex items-center gap-3 text-rose-800">
                    <div class="w-8 h-8 rounded-lg bg-rose-100 text-rose-600 flex items-center justify-center shrink-0 text-base">
                        <i class="bi bi-exclamation-octagon-fill"></i>
                    </div>
                    <div class="flex-1 text-xs">
                        <span class="font-bold block text-rose-900 text-sm">Data Not Received From Town & Country Planning API</span>
                        <span class="text-rose-600">Official project records could not be retrieved from Town & Country Planning Haryana API for this licence number.</span>
                    </div>
                </div>

                <!-- Form Fields Grid (6 Structured Statutory Fields in Spacious 2-Column Grid) -->
                <div class="p-5 grid grid-cols-1 lg:grid-cols-2 gap-5">
                    
                    <!-- 1. Licence Number (Locked) -->
                    <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-xs flex flex-col justify-between hover:shadow-md transition">
                        <div>
                            <div class="flex items-center justify-between pb-3 mb-3 border-b border-slate-100">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm font-bold shadow-2xs">
                                        <i class="bi bi-card-heading"></i>
                                    </div>
                                    <div>
                                        <span class="text-xs font-black uppercase tracking-wider text-slate-800 block">Licence Number</span>
                                        <span class="text-[10px] text-slate-400 font-medium">Statutory Project Licence Identifier</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Full-Width Spacious Inputs -->
                            <div class="space-y-3 mb-3.5">
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5 flex items-center gap-1.5">
                                        <i class="bi bi-person-fill text-slate-400"></i>
                                        <span>Developer Entry</span>
                                    </label>
                                    <input type="text" id="form-inp-licence" value="{{ $devLicence }}" readonly
                                        class="w-full bg-slate-100 border border-slate-300 rounded-xl px-4 py-2.5 text-sm font-mono font-bold text-slate-700 cursor-not-allowed select-all shadow-2xs min-h-[44px]"
                                        title="Licence Number is fixed for this flat and cannot be modified">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-emerald-800 mb-1.5 flex items-center gap-1.5">
                                        <i class="bi bi-patch-check-fill text-emerald-600"></i>
                                        <span>TCP Official API Record</span>
                                    </label>
                                    @if($apiLic)
                                        <div class="w-full bg-emerald-50/90 border border-emerald-300 rounded-xl px-4 py-2.5 text-sm font-mono font-bold text-emerald-950 break-words whitespace-normal leading-relaxed select-all flex items-center min-h-[44px] shadow-2xs" id="cmp-api-licence">
                                            {{ $apiLic }}
                                        </div>
                                    @else
                                        <div class="w-full bg-rose-50/90 border border-rose-200 rounded-xl px-4 py-2.5 text-xs font-bold text-rose-600 break-words whitespace-normal leading-relaxed flex items-center gap-2 min-h-[44px] shadow-2xs font-mono" id="cmp-api-licence" title="Data not received from Town & Country Planning API">
                                            <i class="bi bi-exclamation-triangle-fill text-rose-500 shrink-0 text-sm"></i>
                                            <span>Data not received from Town & Country Planning API</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div id="card-action-licence" class="pt-1">
                            <div class="text-xs font-bold text-slate-500 flex items-center justify-center gap-1.5 py-2.5 bg-slate-50 rounded-xl border border-slate-200">
                                <i class="bi bi-lock-fill text-slate-400"></i> Fixed Licence Number (Locked)
                            </div>
                        </div>
                    </div>

                    <!-- 2. Project / Colony Name -->
                    <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-xs flex flex-col justify-between hover:shadow-md transition">
                        <div>
                            <div class="flex items-center justify-between pb-3 mb-3 border-b border-slate-100">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm font-bold shadow-2xs">
                                        <i class="bi bi-buildings"></i>
                                    </div>
                                    <div>
                                        <span class="text-xs font-black uppercase tracking-wider text-slate-800 block">Project / Colony Name</span>
                                        <span class="text-[10px] text-slate-400 font-medium">Approved Colony Title</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Full-Width Spacious Inputs -->
                            <div class="space-y-3 mb-3.5">
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5 flex items-center gap-1.5">
                                        <i class="bi bi-person-fill text-slate-400"></i>
                                        <span>Developer Entry</span>
                                    </label>
                                    <input type="text" id="form-inp-project" name="project_name" value="{{ $devProject }}"
                                        class="w-full {{ $isApproved ? 'bg-slate-100 text-slate-600 cursor-not-allowed select-all' : 'bg-white text-slate-800 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-100' }} border border-slate-300 rounded-xl px-4 py-2.5 text-sm font-bold uppercase transition shadow-2xs min-h-[44px]"
                                        placeholder="Project Name" {{ $isApproved ? 'readonly' : '' }}>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-emerald-800 mb-1.5 flex items-center gap-1.5">
                                        <i class="bi bi-patch-check-fill text-emerald-600"></i>
                                        <span>TCP Official API Record</span>
                                    </label>
                                    @if($apiProject)
                                        <div class="w-full bg-emerald-50/90 border border-emerald-300 rounded-xl px-4 py-2.5 text-sm font-bold text-emerald-950 break-words whitespace-normal leading-relaxed select-all flex items-center min-h-[44px] shadow-2xs" id="cmp-api-project" title="{{ $apiProject }}">
                                            {{ $apiProject }}
                                        </div>
                                    @else
                                        <div class="w-full bg-rose-50/90 border border-rose-200 rounded-xl px-4 py-2.5 text-xs font-bold text-rose-600 break-words whitespace-normal leading-relaxed flex items-center gap-2 min-h-[44px] shadow-2xs" id="cmp-api-project" title="Data not received from Town & Country Planning API">
                                            <i class="bi bi-exclamation-triangle-fill text-rose-500 shrink-0 text-sm"></i>
                                            <span>Data not received from Town & Country Planning API</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div id="card-action-project" class="pt-1">
                            @if($isApproved)
                                <div class="text-xs font-bold text-slate-500 flex items-center justify-center gap-1.5 py-2.5 bg-slate-50 rounded-xl border border-slate-200">
                                    <i class="bi bi-lock-fill text-slate-400"></i> Locked (Approved)
                                </div>
                            @elseif($apiProject && $isStp)
                                <button type="button" onclick="adoptFieldToInput('project', '{{ addslashes($apiProject ?? '') }}')"
                                    class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-black uppercase flex items-center justify-center gap-2 shadow-sm transition cursor-pointer">
                                    <i class="bi bi-lightning-charge-fill text-yellow-300"></i> Adopt Official TCP Value
                                </button>
                            @else
                                <div class="text-xs text-slate-400 font-mono text-center py-2.5">—</div>
                            @endif
                        </div>
                    </div>

                    <!-- 3. Developer / Colonizer -->
                    <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-xs flex flex-col justify-between hover:shadow-md transition">
                        <div>
                            <div class="flex items-center justify-between pb-3 mb-3 border-b border-slate-100">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm font-bold shadow-2xs">
                                        <i class="bi bi-person-badge"></i>
                                    </div>
                                    <div>
                                        <span class="text-xs font-black uppercase tracking-wider text-slate-800 block">Developer / Colonizer</span>
                                        <span class="text-[10px] text-slate-400 font-medium">Official Licensee Entity</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Full-Width Spacious Inputs (No Truncation) -->
                            <div class="space-y-3 mb-3.5">
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5 flex items-center gap-1.5">
                                        <i class="bi bi-person-fill text-slate-400"></i>
                                        <span>Developer Entry</span>
                                    </label>
                                    <input type="text" id="form-inp-developer" name="developer_name" value="{{ $devDeveloper }}"
                                        class="w-full {{ $isApproved ? 'bg-slate-100 text-slate-600 cursor-not-allowed select-all' : 'bg-white text-slate-800 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-100' }} border border-slate-300 rounded-xl px-4 py-2.5 text-sm font-bold uppercase transition shadow-2xs min-h-[44px]"
                                        placeholder="Developer Name" {{ $isApproved ? 'readonly' : '' }}>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-emerald-800 mb-1.5 flex items-center gap-1.5">
                                        <i class="bi bi-patch-check-fill text-emerald-600"></i>
                                        <span>TCP Official API Record</span>
                                    </label>
                                    @if($apiDeveloper)
                                        <div class="w-full bg-emerald-50/90 border border-emerald-300 rounded-xl px-4 py-2.5 text-sm font-bold text-emerald-950 break-words whitespace-normal leading-relaxed select-all flex items-center min-h-[44px] shadow-2xs" id="cmp-api-developer" title="{{ $apiDeveloper }}">
                                            {{ $apiDeveloper }}
                                        </div>
                                    @else
                                        <div class="w-full bg-rose-50/90 border border-rose-200 rounded-xl px-4 py-2.5 text-xs font-bold text-rose-600 break-words whitespace-normal leading-relaxed flex items-center gap-2 min-h-[44px] shadow-2xs" id="cmp-api-developer" title="Data not received from Town & Country Planning API">
                                            <i class="bi bi-exclamation-triangle-fill text-rose-500 shrink-0 text-sm"></i>
                                            <span>Data not received from Town & Country Planning API</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div id="card-action-developer" class="pt-1">
                            @if($isApproved)
                                <div class="text-xs font-bold text-slate-500 flex items-center justify-center gap-1.5 py-2.5 bg-slate-50 rounded-xl border border-slate-200">
                                    <i class="bi bi-lock-fill text-slate-400"></i> Locked (Approved)
                                </div>
                            @elseif($apiDeveloper && $isStp)
                                <button type="button" onclick="adoptFieldToInput('developer', '{{ addslashes($apiDeveloper ?? '') }}')"
                                    class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-black uppercase flex items-center justify-center gap-2 shadow-sm transition cursor-pointer">
                                    <i class="bi bi-lightning-charge-fill text-yellow-300"></i> Adopt Official TCP Value
                                </button>
                            @else
                                <div class="text-xs text-slate-400 font-mono text-center py-2.5">—</div>
                            @endif
                        </div>
                    </div>

                    <!-- 4. District & Town -->
                    <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-xs flex flex-col justify-between hover:shadow-md transition">
                        <div>
                            <div class="flex items-center justify-between pb-3 mb-3 border-b border-slate-100">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm font-bold shadow-2xs">
                                        <i class="bi bi-geo-alt"></i>
                                    </div>
                                    <div>
                                        <span class="text-xs font-black uppercase tracking-wider text-slate-800 block">District & Town</span>
                                        <span class="text-[10px] text-slate-400 font-medium">Administrative Jurisdiction</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Full-Width Spacious Inputs -->
                            <div class="space-y-3 mb-3.5">
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5 flex items-center gap-1.5">
                                        <i class="bi bi-person-fill text-slate-400"></i>
                                        <span>Developer Entry</span>
                                    </label>

                                    <!-- Hidden district name input to ensure sync -->
                                    <input type="hidden" id="form-inp-district-name" name="district_name" value="{{ $devDistrict ?: ($flat->district_name ?? '') }}">

                                    @if($isApproved)
                                        <div class="w-full bg-slate-100 border border-slate-300 rounded-xl px-4 py-2.5 text-sm font-bold text-slate-700 uppercase cursor-not-allowed select-all flex items-center min-h-[44px] shadow-2xs">
                                            <i class="bi bi-lock-fill text-slate-400 mr-2"></i>
                                            <span>{{ $devDistrict ?: ($flat->district_name ?? '—') }}</span>
                                        </div>
                                    @else
                                        <select id="form-inp-district" name="district_id" onchange="onDistrictDropdownChange(this)"
                                            class="w-full bg-white border border-slate-300 rounded-xl px-4 py-2.5 text-sm font-bold text-slate-800 uppercase focus:border-indigo-600 focus:ring-2 focus:ring-indigo-100 transition shadow-2xs min-h-[44px] cursor-pointer">
                                            <option value="">— Select District —</option>
                                            @foreach($allDistricts as $d)
                                                @php
                                                    $isSelected = ($currentDistId && (int)$currentDistId === (int)$d->id) 
                                                        || ($currentDistName && strtoupper(trim($d->name)) === $currentDistName);
                                                @endphp
                                                <option value="{{ $d->id }}" data-name="{{ strtoupper($d->name) }}" data-zone-id="{{ $d->zone_id }}" {{ $isSelected ? 'selected' : '' }}>
                                                    {{ strtoupper($d->name) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    @endif
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-emerald-800 mb-1.5 flex items-center gap-1.5">
                                        <i class="bi bi-patch-check-fill text-emerald-600"></i>
                                        <span>TCP Official API Record</span>
                                    </label>
                                    @if($apiDistrict)
                                        <div class="w-full bg-emerald-50/90 border border-emerald-300 rounded-xl px-4 py-2.5 text-sm font-bold text-emerald-950 break-words whitespace-normal leading-relaxed select-all flex items-center min-h-[44px] shadow-2xs" id="cmp-api-district" title="{{ $apiDistrict }}">
                                            {{ $apiDistrict }}
                                        </div>
                                    @else
                                        <div class="w-full bg-rose-50/90 border border-rose-200 rounded-xl px-4 py-2.5 text-xs font-bold text-rose-600 break-words whitespace-normal leading-relaxed flex items-center gap-2 min-h-[44px] shadow-2xs" id="cmp-api-district" title="Data not received from Town & Country Planning API">
                                            <i class="bi bi-exclamation-triangle-fill text-rose-500 shrink-0 text-sm"></i>
                                            <span>Data not received from Town & Country Planning API</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div id="card-action-district" class="pt-1">
                            @if($isApproved)
                                <div class="text-xs font-bold text-slate-500 flex items-center justify-center gap-1.5 py-2.5 bg-slate-50 rounded-xl border border-slate-200">
                                    <i class="bi bi-lock-fill text-slate-400"></i> Locked (Approved)
                                </div>
                            @elseif($apiDistrict && $isStp)
                                <button type="button" onclick="adoptFieldToInput('district', '{{ addslashes($apiDistrict ?? '') }}')"
                                    class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-black uppercase flex items-center justify-center gap-2 shadow-sm transition cursor-pointer">
                                    <i class="bi bi-lightning-charge-fill text-yellow-300"></i> Adopt Official TCP Value
                                </button>
                            @else
                                <div class="text-xs text-slate-400 font-mono text-center py-2.5">—</div>
                            @endif
                        </div>
                    </div>

                    <!-- 5. Town Planning Sector -->
                    <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-xs flex flex-col justify-between hover:shadow-md transition">
                        <div>
                            <div class="flex items-center justify-between pb-3 mb-3 border-b border-slate-100">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm font-bold shadow-2xs">
                                        <i class="bi bi-pin-map"></i>
                                    </div>
                                    <div>
                                        <span class="text-xs font-black uppercase tracking-wider text-slate-800 block">Town Planning Sector</span>
                                        <span class="text-[10px] text-slate-400 font-medium">Urban Master Sector Code</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Full-Width Spacious Inputs -->
                            <div class="space-y-3 mb-3.5">
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5 flex items-center gap-1.5">
                                        <i class="bi bi-person-fill text-slate-400"></i>
                                        <span>Developer Entry</span>
                                    </label>
                                    <input type="text" id="form-inp-sector" name="sector_no" value="{{ $devSector }}"
                                        class="w-full {{ $isApproved ? 'bg-slate-100 text-slate-600 cursor-not-allowed select-all' : 'bg-white text-slate-800 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-100' }} border border-slate-300 rounded-xl px-4 py-2.5 text-sm font-bold transition shadow-2xs min-h-[44px]"
                                        placeholder="Sector Number" {{ $isApproved ? 'readonly' : '' }}>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-emerald-800 mb-1.5 flex items-center gap-1.5">
                                        <i class="bi bi-patch-check-fill text-emerald-600"></i>
                                        <span>TCP Official API Record</span>
                                    </label>
                                    @if($apiSectorFull)
                                        <div class="w-full bg-emerald-50/90 border border-emerald-300 rounded-xl px-4 py-2.5 text-sm font-bold text-emerald-950 break-words whitespace-normal leading-relaxed select-all flex items-center min-h-[44px] shadow-2xs" id="cmp-api-sector">
                                            {{ $apiSectorFull }}
                                        </div>
                                    @else
                                        <div class="w-full bg-rose-50/90 border border-rose-200 rounded-xl px-4 py-2.5 text-xs font-bold text-rose-600 break-words whitespace-normal leading-relaxed flex items-center gap-2 min-h-[44px] shadow-2xs" id="cmp-api-sector" title="Data not received from Town & Country Planning API">
                                            <i class="bi bi-exclamation-triangle-fill text-rose-500 shrink-0 text-sm"></i>
                                            <span>Data not received from Town & Country Planning API</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div id="card-action-sector" class="pt-1">
                            @if($isApproved)
                                <div class="text-xs font-bold text-slate-500 flex items-center justify-center gap-1.5 py-2.5 bg-slate-50 rounded-xl border border-slate-200">
                                    <i class="bi bi-lock-fill text-slate-400"></i> Locked (Approved)
                                </div>
                            @elseif($apiSectorFull && $isStp)
                                <button type="button" onclick="adoptFieldToInput('sector', '{{ addslashes($apiSectorFull) }}')"
                                    class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-black uppercase flex items-center justify-center gap-2 shadow-sm transition cursor-pointer">
                                    <i class="bi bi-lightning-charge-fill text-yellow-300"></i> Adopt Official TCP Value
                                </button>
                            @else
                                <div class="text-xs text-slate-400 font-mono text-center py-2.5">—</div>
                            @endif
                        </div>
                    </div>

                    <!-- 6. Total Project Area -->
                    <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-xs flex flex-col justify-between hover:shadow-md transition">
                        <div>
                            <div class="flex items-center justify-between pb-3 mb-3 border-b border-slate-100">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm font-bold shadow-2xs">
                                        <i class="bi bi-aspect-ratio"></i>
                                    </div>
                                    <div>
                                        <span class="text-xs font-black uppercase tracking-wider text-slate-800 block">Total Project Area</span>
                                        <span class="text-[10px] text-slate-400 font-medium">Licensed Acreage</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Full-Width Spacious Inputs -->
                            <div class="space-y-3 mb-3.5">
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5 flex items-center gap-1.5">
                                        <i class="bi bi-person-fill text-slate-400"></i>
                                        <span>Developer Entry</span>
                                    </label>
                                    <input type="text" id="form-inp-area" name="area_of_project" value="{{ $devArea }}"
                                        class="w-full {{ $isApproved ? 'bg-slate-100 text-slate-600 cursor-not-allowed select-all' : 'bg-white text-slate-800 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-100' }} border border-slate-300 rounded-xl px-4 py-2.5 text-sm font-bold transition shadow-2xs min-h-[44px]"
                                        placeholder="Project Area (Acres)" {{ $isApproved ? 'readonly' : '' }}>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-emerald-800 mb-1.5 flex items-center gap-1.5">
                                        <i class="bi bi-patch-check-fill text-emerald-600"></i>
                                        <span>TCP Official API Record</span>
                                    </label>
                                    @if($apiAreaFull)
                                        <div class="w-full bg-emerald-50/90 border border-emerald-300 rounded-xl px-4 py-2.5 text-sm font-bold text-emerald-950 break-words whitespace-normal leading-relaxed select-all flex items-center min-h-[44px] shadow-2xs" id="cmp-api-area">
                                            {{ $apiAreaFull }}
                                        </div>
                                    @else
                                        <div class="w-full bg-rose-50/90 border border-rose-200 rounded-xl px-4 py-2.5 text-xs font-bold text-rose-600 break-words whitespace-normal leading-relaxed flex items-center gap-2 min-h-[44px] shadow-2xs" id="cmp-api-area" title="Data not received from Town & Country Planning API">
                                            <i class="bi bi-exclamation-triangle-fill text-rose-500 shrink-0 text-sm"></i>
                                            <span>Data not received from Town & Country Planning API</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div id="card-action-area" class="pt-1">
                            @if($isApproved)
                                <div class="text-xs font-bold text-slate-500 flex items-center justify-center gap-1.5 py-2.5 bg-slate-50 rounded-xl border border-slate-200">
                                    <i class="bi bi-lock-fill text-slate-400"></i> Locked (Approved)
                                </div>
                            @elseif($apiAreaFull && $isStp)
                                <button type="button" onclick="adoptFieldToInput('area', '{{ addslashes($apiAreaFull) }}')"
                                    class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-black uppercase flex items-center justify-center gap-2 shadow-sm transition cursor-pointer">
                                    <i class="bi bi-lightning-charge-fill text-yellow-300"></i> Adopt Official TCP Value
                                </button>
                            @else
                                <div class="text-xs text-slate-400 font-mono text-center py-2.5">—</div>
                            @endif
                        </div>
                    </div>

                </div>

                <!-- Additional TCP Official Metadata (Development Plan, Purpose, Validity, Case Reference) -->
                <div class="px-5 pb-5">
                    <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4 space-y-4">
                        <div class="flex items-center justify-between pb-3 border-b border-slate-200">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center text-sm font-bold shadow-2xs">
                                    <i class="bi bi-journal-check"></i>
                                </div>
                                <div>
                                    <span class="text-xs font-black uppercase tracking-wider text-slate-800 block">Additional Official TCP Haryana Grant Specifications</span>
                                    <span class="text-[10px] text-slate-400 font-medium">Reconcile Master Plan, Purpose, Licence Validity & Case/App Numbers</span>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                            
                            <!-- 7. Master Development Plan -->
                            <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-xs flex flex-col justify-between hover:shadow-md transition">
                                <div>
                                    <div class="flex items-center justify-between pb-3 mb-3 border-b border-slate-100">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm font-bold shadow-2xs">
                                                <i class="bi bi-map"></i>
                                            </div>
                                            <div>
                                                <span class="text-xs font-black uppercase tracking-wider text-slate-800 block">Master Development Plan</span>
                                                <span class="text-[10px] text-slate-400 font-medium">Urban Master Planning Area</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="space-y-3 mb-3.5">
                                        <div>
                                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5 flex items-center gap-1.5">
                                                <i class="bi bi-person-fill text-slate-400"></i>
                                                <span>Developer Entry</span>
                                            </label>
                                            <input type="text" id="form-inp-devplan" name="master_development_plan" value="{{ $devDevPlan }}"
                                                class="w-full {{ $isApproved ? 'bg-slate-100 text-slate-600 cursor-not-allowed select-all' : 'bg-white text-slate-800 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-100' }} border border-slate-300 rounded-xl px-4 py-2.5 text-sm font-bold uppercase transition shadow-2xs min-h-[44px]"
                                                placeholder="e.g. GURGAON-MANESAR" {{ $isApproved ? 'readonly' : '' }}>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold uppercase tracking-wider text-emerald-800 mb-1.5 flex items-center gap-1.5">
                                                <i class="bi bi-patch-check-fill text-emerald-600"></i>
                                                <span>TCP Official API Record</span>
                                            </label>
                                            @if($apiDevPlan)
                                                <div class="w-full bg-emerald-50/90 border border-emerald-300 rounded-xl px-4 py-2.5 text-sm font-bold text-emerald-950 break-words whitespace-normal leading-relaxed select-all flex items-center min-h-[44px] shadow-2xs" id="cmp-api-devplan" title="{{ $apiDevPlan }}">
                                                    {{ $apiDevPlan }}
                                                </div>
                                            @else
                                                <div class="w-full bg-rose-50/90 border border-rose-200 rounded-xl px-4 py-2.5 text-xs font-bold text-rose-600 break-words whitespace-normal leading-relaxed flex items-center gap-2 min-h-[44px] shadow-2xs" id="cmp-api-devplan" title="Data not received from Town & Country Planning API">
                                                    <i class="bi bi-exclamation-triangle-fill text-rose-500 shrink-0 text-sm"></i>
                                                    <span>Data not received from Town & Country Planning API</span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div id="card-action-devplan" class="pt-1">
                                    @if($isApproved)
                                        <div class="text-xs font-bold text-slate-500 flex items-center justify-center gap-1.5 py-2.5 bg-slate-50 rounded-xl border border-slate-200">
                                            <i class="bi bi-lock-fill text-slate-400"></i> Locked (Approved)
                                        </div>
                                    @elseif($apiDevPlan && $isStp)
                                        <button type="button" onclick="adoptFieldToInput('devplan', '{{ addslashes($apiDevPlan ?? '') }}')"
                                            class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-black uppercase flex items-center justify-center gap-2 shadow-sm transition cursor-pointer">
                                            <i class="bi bi-lightning-charge-fill text-yellow-300"></i> Adopt Official TCP Value
                                        </button>
                                    @else
                                        <div class="text-xs text-slate-400 font-mono text-center py-2.5">—</div>
                                    @endif
                                </div>
                            </div>

                            <!-- 8. Approved Scheme / Purpose -->
                            <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-xs flex flex-col justify-between hover:shadow-md transition">
                                <div>
                                    <div class="flex items-center justify-between pb-3 mb-3 border-b border-slate-100">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm font-bold shadow-2xs">
                                                <i class="bi bi-houses"></i>
                                            </div>
                                            <div>
                                                <span class="text-xs font-black uppercase tracking-wider text-slate-800 block">Approved Scheme / Purpose</span>
                                                <span class="text-[10px] text-slate-400 font-medium">Permitted Project Land Use</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="space-y-3 mb-3.5">
                                        <div>
                                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5 flex items-center gap-1.5">
                                                <i class="bi bi-person-fill text-slate-400"></i>
                                                <span>Developer Entry</span>
                                            </label>
                                            <input type="text" id="form-inp-purpose" name="approved_purpose" value="{{ $devPurpose }}"
                                                class="w-full {{ $isApproved ? 'bg-slate-100 text-slate-600 cursor-not-allowed select-all' : 'bg-white text-slate-800 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-100' }} border border-slate-300 rounded-xl px-4 py-2.5 text-sm font-bold transition shadow-2xs min-h-[44px]"
                                                placeholder="e.g. Residential Group Housing" {{ $isApproved ? 'readonly' : '' }}>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold uppercase tracking-wider text-emerald-800 mb-1.5 flex items-center gap-1.5">
                                                <i class="bi bi-patch-check-fill text-emerald-600"></i>
                                                <span>TCP Official API Record</span>
                                            </label>
                                            @if($apiPurpose)
                                                <div class="w-full bg-emerald-50/90 border border-emerald-300 rounded-xl px-4 py-2.5 text-sm font-bold text-emerald-950 break-words whitespace-normal leading-relaxed select-all flex items-center min-h-[44px] shadow-2xs" id="cmp-api-purpose" title="{{ $apiPurpose }}">
                                                    {{ $apiPurpose }}
                                                </div>
                                            @else
                                                <div class="w-full bg-rose-50/90 border border-rose-200 rounded-xl px-4 py-2.5 text-xs font-bold text-rose-600 break-words whitespace-normal leading-relaxed flex items-center gap-2 min-h-[44px] shadow-2xs" id="cmp-api-purpose" title="Data not received from Town & Country Planning API">
                                                    <i class="bi bi-exclamation-triangle-fill text-rose-500 shrink-0 text-sm"></i>
                                                    <span>Data not received from Town & Country Planning API</span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div id="card-action-purpose" class="pt-1">
                                    @if($isApproved)
                                        <div class="text-xs font-bold text-slate-500 flex items-center justify-center gap-1.5 py-2.5 bg-slate-50 rounded-xl border border-slate-200">
                                            <i class="bi bi-lock-fill text-slate-400"></i> Locked (Approved)
                                        </div>
                                    @elseif($apiPurpose && $isStp)
                                        <button type="button" onclick="adoptFieldToInput('purpose', '{{ addslashes($apiPurpose ?? '') }}')"
                                            class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-black uppercase flex items-center justify-center gap-2 shadow-sm transition cursor-pointer">
                                            <i class="bi bi-lightning-charge-fill text-yellow-300"></i> Adopt Official TCP Value
                                        </button>
                                    @else
                                        <div class="text-xs text-slate-400 font-mono text-center py-2.5">—</div>
                                    @endif
                                </div>
                            </div>

                            <!-- 9. Licence Validity & Grant Status -->
                            <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-xs flex flex-col justify-between hover:shadow-md transition">
                                <div>
                                    <div class="flex items-center justify-between pb-3 mb-3 border-b border-slate-100">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm font-bold shadow-2xs">
                                                <i class="bi bi-calendar-check"></i>
                                            </div>
                                            <div>
                                                <span class="text-xs font-black uppercase tracking-wider text-slate-800 block">Licence Validity & Grant Status</span>
                                                <span class="text-[10px] text-slate-400 font-medium">Statutory Expiry & Licensing Grant</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="space-y-3 mb-3.5">
                                        <div>
                                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5 flex items-center gap-1.5">
                                                <i class="bi bi-person-fill text-slate-400"></i>
                                                <span>Developer Entry</span>
                                            </label>
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                                <div>
                                                    <span class="text-[10px] text-slate-500 font-bold uppercase block mb-1">Validity Date:</span>
                                                    <input type="text" id="form-inp-validity" name="licence_validity_date" value="{{ $cleanDevValidity }}"
                                                        class="w-full {{ $isApproved ? 'bg-slate-100 text-slate-600 cursor-not-allowed select-all' : 'bg-white text-slate-800 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-100' }} border border-slate-300 rounded-xl px-3 py-2 text-xs font-bold transition shadow-2xs min-h-[44px]"
                                                        placeholder="Valid Upto (DD-MM-YYYY)" {{ $isApproved ? 'readonly' : '' }}>
                                                </div>
                                                <div>
                                                    <span class="text-[10px] text-slate-500 font-bold uppercase block mb-1">Grant Status:</span>
                                                    <input type="text" id="form-inp-grant-status" name="grant_status" value="{{ $devGrantStatus ?: 'Granted' }}"
                                                        class="w-full {{ $isApproved ? 'bg-slate-100 text-slate-600 cursor-not-allowed select-all' : 'bg-white text-emerald-800 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-100' }} border border-slate-300 rounded-xl px-3 py-2 text-xs font-bold uppercase transition shadow-2xs min-h-[44px]"
                                                        placeholder="Status" {{ $isApproved ? 'readonly' : '' }}>
                                                </div>
                                            </div>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold uppercase tracking-wider text-emerald-800 mb-1.5 flex items-center gap-1.5">
                                                <i class="bi bi-patch-check-fill text-emerald-600"></i>
                                                <span>TCP Official API Record</span>
                                            </label>
                                            @if($cleanApiValidity || $apiStatus)
                                                <div class="w-full bg-emerald-50/90 border border-emerald-300 rounded-xl px-4 py-2.5 text-sm font-bold text-emerald-950 break-words whitespace-normal leading-relaxed select-all flex items-center min-h-[44px] shadow-2xs" id="cmp-api-validity">
                                                    Valid: {{ $cleanApiValidity ?: '—' }} ({{ $apiStatus ?? 'Granted' }})
                                                </div>
                                            @else
                                                <div class="w-full bg-rose-50/90 border border-rose-200 rounded-xl px-4 py-2.5 text-xs font-bold text-rose-600 break-words whitespace-normal leading-relaxed flex items-center gap-2 min-h-[44px] shadow-2xs" id="cmp-api-validity" title="Data not received from Town & Country Planning API">
                                                    <i class="bi bi-exclamation-triangle-fill text-rose-500 shrink-0 text-sm"></i>
                                                    <span>Data not received from Town & Country Planning API</span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div id="card-action-validity" class="pt-1">
                                    @if($isApproved)
                                        <div class="text-xs font-bold text-slate-500 flex items-center justify-center gap-1.5 py-2.5 bg-slate-50 rounded-xl border border-slate-200">
                                            <i class="bi bi-lock-fill text-slate-400"></i> Locked (Approved)
                                        </div>
                                    @elseif(($cleanApiValidity || $apiStatus) && $isStp)
                                        <button type="button" onclick="adoptFieldToInput('validity', '{{ addslashes($cleanApiValidity ?? '') }}', '{{ addslashes($apiStatus ?? '') }}')"
                                            class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-black uppercase flex items-center justify-center gap-2 shadow-sm transition cursor-pointer">
                                            <i class="bi bi-lightning-charge-fill text-yellow-300"></i> Adopt Official TCP Value
                                        </button>
                                    @else
                                        <div class="text-xs text-slate-400 font-mono text-center py-2.5">—</div>
                                    @endif
                                </div>
                            </div>

                            <!-- 10. Govt Case & App Number -->
                            <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-xs flex flex-col justify-between hover:shadow-md transition">
                                <div>
                                    <div class="flex items-center justify-between pb-3 mb-3 border-b border-slate-100">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm font-bold shadow-2xs">
                                                <i class="bi bi-file-earmark-text"></i>
                                            </div>
                                            <div>
                                                <span class="text-xs font-black uppercase tracking-wider text-slate-800 block">Govt Case & App Number</span>
                                                <span class="text-[10px] text-slate-400 font-medium">Official Government Registry References</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="space-y-3 mb-3.5">
                                        <div>
                                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5 flex items-center gap-1.5">
                                                <i class="bi bi-person-fill text-slate-400"></i>
                                                <span>Developer Entry</span>
                                            </label>
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                                <div>
                                                    <span class="text-[10px] text-slate-500 font-bold uppercase block mb-1">Govt Case No:</span>
                                                    <input type="text" id="form-inp-case-no" name="case_no" value="{{ $devCaseNo }}"
                                                        class="w-full {{ $isApproved ? 'bg-slate-100 text-slate-600 cursor-not-allowed select-all' : 'bg-white text-slate-800 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-100' }} border border-slate-300 rounded-xl px-3 py-2 text-xs font-mono font-bold uppercase transition shadow-2xs min-h-[44px]"
                                                        placeholder="e.g. LC-1013" {{ $isApproved ? 'readonly' : '' }}>
                                                </div>
                                                <div>
                                                    <span class="text-[10px] text-slate-500 font-bold uppercase block mb-1">Govt App No:</span>
                                                    <input type="text" id="form-inp-app-no" name="application_no" value="{{ $devAppNo }}"
                                                        class="w-full {{ $isApproved ? 'bg-slate-100 text-slate-600 cursor-not-allowed select-all' : 'bg-white text-slate-800 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-100' }} border border-slate-300 rounded-xl px-3 py-2 text-xs font-mono font-bold uppercase transition shadow-2xs min-h-[44px]"
                                                        placeholder="e.g. LC-1013A" {{ $isApproved ? 'readonly' : '' }}>
                                                </div>
                                            </div>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold uppercase tracking-wider text-emerald-800 mb-1.5 flex items-center gap-1.5">
                                                <i class="bi bi-patch-check-fill text-emerald-600"></i>
                                                <span>TCP Official API Record</span>
                                            </label>
                                            @if($apiCase || $apiApp)
                                                <div class="w-full bg-emerald-50/90 border border-emerald-300 rounded-xl px-4 py-2.5 text-sm font-mono font-bold text-emerald-950 break-words whitespace-normal leading-relaxed select-all flex items-center min-h-[44px] shadow-2xs" id="cmp-api-case">
                                                    {{ $apiCase ?? '—' }} / {{ $apiApp ?? '—' }}
                                                </div>
                                            @else
                                                <div class="w-full bg-rose-50/90 border border-rose-200 rounded-xl px-4 py-2.5 text-xs font-bold text-rose-600 break-words whitespace-normal leading-relaxed flex items-center gap-2 min-h-[44px] shadow-2xs font-mono" id="cmp-api-case" title="Data not received from Town & Country Planning API">
                                                    <i class="bi bi-exclamation-triangle-fill text-rose-500 shrink-0 text-sm"></i>
                                                    <span>Data not received from Town & Country Planning API</span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div id="card-action-case" class="pt-1">
                                    @if($isApproved)
                                        <div class="text-xs font-bold text-slate-500 flex items-center justify-center gap-1.5 py-2.5 bg-slate-50 rounded-xl border border-slate-200">
                                            <i class="bi bi-lock-fill text-slate-400"></i> Locked (Approved)
                                        </div>
                                    @elseif(($apiCase || $apiApp) && $isStp)
                                        <button type="button" onclick="adoptFieldToInput('case_app', '{{ addslashes($apiCase ?? '') }}', '{{ addslashes($apiApp ?? '') }}')"
                                            class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-black uppercase flex items-center justify-center gap-2 shadow-sm transition cursor-pointer">
                                            <i class="bi bi-lightning-charge-fill text-yellow-300"></i> Adopt Official TCP Value
                                        </button>
                                    @else
                                        <div class="text-xs text-slate-400 font-mono text-center py-2.5">—</div>
                                    @endif
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- STP Remarks Textarea Section -->
                @if($isStp && !$flat->is_aproved_by_dtp)
                    <div class="px-5 py-4 bg-slate-50 border-t border-slate-200">
                        <label for="form-stp-remarks" class="block text-xs font-black uppercase tracking-wider text-slate-700 mb-1.5 flex items-center justify-between">
                            <span class="flex items-center gap-1.5">
                                <i class="bi bi-chat-left-text-fill text-indigo-600"></i>
                                <span>STP Verification & Approval Remarks</span>
                                <span class="text-rose-500 font-bold text-sm">*</span>
                            </span>
                            <span class="text-[10px] font-bold text-rose-700 bg-rose-50 border border-rose-200 px-2 py-0.5 rounded-full uppercase tracking-wider">Required</span>
                        </label>
                        <textarea id="form-stp-remarks" name="stp_remarks" rows="3" required
                            placeholder="Enter official STP verification / approval remarks here (Mandatory before submitting approval)..."
                            class="w-full bg-white border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-100 transition shadow-2xs resize-y"></textarea>
                    </div>
                @elseif($flat->is_aproved_by_dtp)
                    <!-- Read-only approved remarks display -->
                    <div class="px-5 py-4 bg-emerald-50/50 border-t border-emerald-200">
                        <div class="block text-xs font-black uppercase tracking-wider text-emerald-900 mb-1.5 flex items-center gap-1.5">
                            <i class="bi bi-chat-left-quote-fill text-emerald-700"></i>
                            <span>Official Certified STP Verification Remarks</span>
                        </div>
                        <div class="w-full bg-white border border-emerald-200 rounded-xl px-4 py-3 text-sm text-emerald-950 font-medium whitespace-pre-wrap">{{ $flat->dtp_approval_remarks ?: ($flat->dtp_remarks ?: 'No remarks recorded.') }}</div>
                    </div>
                @endif

                <!-- Form Footer: STP Approval & Submission Bar -->
                <div class="px-5 py-3.5 bg-gradient-to-r from-slate-100 to-slate-50 border-t border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <!-- Left: Status Indication -->
                    <div class="flex items-center gap-2.5">
                        @if($flat->is_aproved_by_dtp)
                            <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-base shrink-0">
                                <i class="bi bi-patch-check-fill"></i>
                            </div>
                            <div>
                                <span class="text-xs font-black uppercase text-emerald-800 block leading-tight">STP Approved & Certified</span>
                                <span class="text-xs font-mono text-emerald-600 block">By {{ $flat->dtp_user_name ?? 'STP Official' }} ({{ $flat->dtp_approved_at ? date('d M, Y h:i A', strtotime($flat->dtp_approved_at)) : 'Approved' }})</span>
                            </div>
                        @else
                            <div class="w-8 h-8 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center text-base shrink-0">
                                <i class="bi bi-hourglass-split"></i>
                            </div>
                            <div>
                                <span class="text-xs font-black uppercase text-amber-800 block leading-tight">Pending STP Clearance</span>
                                <span class="text-xs text-slate-500 block">Reconcile specifications, enter remarks and click Approve & Submit</span>
                            </div>
                        @endif
                    </div>

                    <!-- Right: Submit / Approve Actions -->
                    @if($isStp)
                        <div class="flex items-center gap-2.5 shrink-0">
                            @if(!$flat->is_aproved_by_dtp)
                                <button type="button" onclick="submitAndApproveFlat()" id="btn-approve-submit"
                                    class="px-6 py-2.5 bg-gradient-to-r from-emerald-600 via-teal-600 to-emerald-700 hover:from-emerald-700 hover:to-teal-800 text-white rounded-xl text-xs font-black uppercase flex items-center gap-2 shadow-md hover:shadow-lg transition cursor-pointer">
                                    <i class="bi bi-patch-check-fill text-emerald-200 text-base"></i>
                                    <span>✓ Approve & Submit Dossier</span>
                                </button>
                            @else
                                <div class="px-4 py-2.5 bg-emerald-100 text-emerald-800 border border-emerald-300 rounded-xl text-xs font-black uppercase flex items-center gap-2 shadow-2xs select-none">
                                    <i class="bi bi-lock-fill text-emerald-700"></i>
                                    <span>Approved & Finalized (Locked)</span>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>


            </section>
            @endif

            <!-- ========================================================================= -->
            <!-- 4. RECENT AUDIT TRAIL / MODIFICATION LOGS (Collapsible) -->
            <!-- ========================================================================= -->
            {{-- Hidden as per user request: Dossier Audit Trail & Modification History
            @if(isset($auditLogs) && $auditLogs->isNotEmpty())
                <div class="bg-white border border-slate-200 rounded-xl p-3.5 shadow-xs">
                    <div class="flex items-center justify-between pb-2 mb-2 border-b border-slate-150 cursor-pointer" onclick="$('#audit-trail-content').slideToggle(200)">
                        <h3 class="text-xs font-black uppercase tracking-wider text-slate-900 flex items-center gap-1.5">
                            <i class="bi bi-clock-history text-indigo-600"></i>
                            <span>Dossier Audit Trail & Modification History</span>
                            <span class="px-2 py-0.5 rounded text-xs font-mono font-bold bg-slate-100 text-slate-700 border border-slate-200">{{ $auditLogs->count() }} Entries</span>
                        </h3>
                        <span class="text-xs font-bold text-sky-600 hover:text-sky-800 flex items-center gap-1">
                            <i class="bi bi-chevron-down"></i> Toggle History
                        </span>
                    </div>

                    <div id="audit-trail-content" class="space-y-2 pt-1 text-xs">
                        @foreach($auditLogs->take(5) as $log)
                            <div class="bg-slate-50 border border-slate-200 rounded-lg p-2.5 flex flex-col sm:flex-row sm:items-center justify-between gap-1.5">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-slate-800">{{ $log->action }}</span>
                                        <span class="text-slate-400">•</span>
                                        <span class="text-slate-600 font-medium">{{ $log->summary }}</span>
                                    </div>
                                    @if(!empty($log->changed_fields))
                                        <div class="mt-1 text-xs text-slate-500 font-mono flex items-center gap-2 flex-wrap">
                                            @foreach($log->changed_fields as $fKey => $fVal)
                                                <span class="bg-white px-2 py-0.5 rounded border border-slate-200">
                                                    <strong>{{ $fVal['label'] ?? $fKey }}:</strong> {{ $fVal['old'] ?? '—' }} &rarr; <span class="text-emerald-700 font-bold">{{ $fVal['new'] ?? '—' }}</span>
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                                <div class="text-xs font-mono text-slate-400 shrink-0 sm:text-right">
                                    <div>Officer: <strong class="text-slate-700">{{ $log->user_name ?? 'STP Officer' }}</strong> ({{ strtoupper($log->user_role ?? 'STP') }})</div>
                                    <div>{{ $log->created_at ? $log->created_at->format('d M, Y h:i A') : '—' }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
            --}}

        </main>

        <!-- Compact Bottom Status Footer (Height: 28px) -->
        <footer class="bg-white border-t border-slate-200 py-1.5 px-4 text-center shrink-0">
            <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider notranslate" translate="no">
                <span class="lang-show-en">Department of Housing for All • Developed by DITECH</span>
                <span class="lang-show-hi">हाउसिंग फॉर ऑल विभाग • Developed by DITECH</span>
            </p>
        </footer>

    </div>

    <!-- ========================================================================= -->
    <!-- 5. STP RECONCILE & EDIT MODAL (Tailwind Interactive) -->
    <!-- ========================================================================= -->
    @if($isStp)
        <div id="modal-reconcile" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs hidden flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-4xl max-h-[92vh] flex flex-col overflow-hidden animate-in fade-in zoom-in-95 duration-150">
                
                <!-- Modal Header -->
                <div class="bg-gradient-to-r from-slate-900 via-sky-950 to-indigo-950 text-white px-5 py-3 flex items-center justify-between shrink-0">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg bg-sky-500/20 border border-sky-400/30 flex items-center justify-center text-sky-400 text-base">
                            <i class="bi bi-sliders2"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-black uppercase tracking-wider text-sky-200">STP Dossier Reconciliation & Modification Console</h3>
                            <p class="text-xs text-slate-300 font-mono">Reconcile Flat Specifications with Haryana TCP API Official Records</p>
                        </div>
                    </div>
                    <button type="button" onclick="closeReconcileModal()" class="w-7 h-7 rounded-lg hover:bg-white/10 text-slate-300 hover:text-white flex items-center justify-center text-sm transition">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>

                <!-- Fast Fill Ribbon -->
                <div class="bg-sky-50 border-b border-sky-200 px-5 py-2 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div class="text-xs text-sky-900 font-medium">
                        <i class="bi bi-magic text-sky-600"></i> Click any blue pill beside an input to copy TCP API value, or adopt all at once:
                    </div>
                    <button type="button" onclick="adoptAllModalFields()" class="px-3 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-bold uppercase flex items-center gap-1.5 shadow-xs transition cursor-pointer">
                        <i class="bi bi-check2-all"></i>
                        <span>⚡ Pre-fill All from TCP API</span>
                    </button>
                </div>

                <!-- Modal Body Form -->
                <form id="form-reconcile-flat" onsubmit="submitReconcileForm(event)" class="flex-1 overflow-y-auto p-5 space-y-4 custom-scroll">
                    @csrf
                    <input type="hidden" name="id" value="{{ $flat->secure_id }}">
                    <input type="hidden" name="secure_id" value="{{ $flat->secure_id }}">

                    <!-- Group 1: Project & Colonizer Specifications -->
                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
                        <div class="flex items-center justify-between border-b border-slate-200 pb-1.5">
                            <h4 class="text-xs font-black uppercase tracking-wider text-slate-800 flex items-center gap-1.5">
                                <i class="bi bi-building text-indigo-600"></i>
                                <span>1. Project & Colonizer Identity</span>
                            </h4>
                            <span class="text-xs font-mono text-slate-400">Step 8 & 9 Details</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                            <!-- Developer / Colonizer Name -->
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label class="font-bold text-slate-700 uppercase">Developer / Colonizer Name</label>
                                    <button type="button" onclick="copyModalField('inp-mod-developer', '{{ addslashes($api['Developer'] ?? '') }}')"
                                        class="text-xs font-bold text-sky-600 hover:text-sky-800 {{ !empty($api['Developer']) ? '' : 'hidden' }}" id="pill-mod-developer">
                                        ⚡ Use API: <span class="font-mono">{{ Str::limit($api['Developer'] ?? '', 45) }}</span>
                                    </button>
                                </div>
                                <input type="text" name="developer_name" id="inp-mod-developer" value="{{ $flat->developer_name }}"
                                    class="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-slate-800 font-bold focus:border-sky-500 focus:ring-1 focus:ring-sky-500 outline-none uppercase text-sm">
                            </div>

                            <!-- Project / Colony Name -->
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label class="font-bold text-slate-700 uppercase">Project / Colony Name</label>
                                    <button type="button" onclick="copyModalField('inp-mod-project', '{{ addslashes($api['ColonyName'] ?? '') }}')"
                                        class="text-xs font-bold text-sky-600 hover:text-sky-800 {{ !empty($api['ColonyName']) ? '' : 'hidden' }}" id="pill-mod-project">
                                        ⚡ Use API: <span class="font-mono">{{ Str::limit($api['ColonyName'] ?? '', 45) }}</span>
                                    </button>
                                </div>
                                <input type="text" name="project_name" id="inp-mod-project" value="{{ $flat->project_name }}"
                                    class="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-slate-800 font-bold focus:border-sky-500 focus:ring-1 focus:ring-sky-500 outline-none uppercase text-sm">
                            </div>

                            <!-- Licence Number (Locked: cannot be edited) -->
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label class="font-bold text-slate-700 uppercase">Licence Number <span class="text-xs text-slate-400 font-normal lowercase">(fixed)</span></label>
                                    <span class="text-xs font-mono text-slate-400 flex items-center gap-1"><i class="bi bi-lock-fill text-slate-400"></i> Fixed</span>
                                </div>
                                <input type="text" name="license_no" id="inp-mod-licence" value="{{ $flat->license_no }}" readonly
                                    class="w-full bg-slate-100 border border-slate-300 rounded-lg px-3 py-1.5 text-slate-600 font-mono font-bold cursor-not-allowed outline-none uppercase text-sm" title="Licence Number is fixed and cannot be edited">
                            </div>

                            <!-- District Name -->
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label class="font-bold text-slate-700 uppercase">District Name</label>
                                    <button type="button" onclick="copyModalField('inp-mod-district', '{{ addslashes($api['District'] ?? '') }}')"
                                        class="text-xs font-bold text-sky-600 hover:text-sky-800 {{ !empty($api['District']) ? '' : 'hidden' }}" id="pill-mod-district">
                                        ⚡ Use API: <span class="font-mono">{{ $api['District'] ?? '' }}</span>
                                    </button>
                                </div>
                                <input type="text" name="district_name" id="inp-mod-district" value="{{ $flat->district_name }}"
                                    class="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-slate-800 font-bold focus:border-sky-500 focus:ring-1 focus:ring-sky-500 outline-none uppercase text-sm">
                            </div>

                            <!-- Town Name -->
                            <div>
                                <label class="font-bold text-slate-700 uppercase block mb-1">Town / Tehsil</label>
                                <input type="text" name="town_name" id="inp-mod-town" value="{{ $flat->town_name }}"
                                    class="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-slate-800 font-bold focus:border-sky-500 focus:ring-1 focus:ring-sky-500 outline-none uppercase text-sm">
                            </div>

                            <!-- Sector Number -->
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label class="font-bold text-slate-700 uppercase">Sector Number</label>
                                    <button type="button" onclick="copyModalField('inp-mod-sector', $(this).find('span').text())"
                                        class="text-xs font-bold text-sky-600 hover:text-sky-800 {{ !empty($apiSectorFull) ? '' : 'hidden' }}" id="pill-mod-sector">
                                        ⚡ Use API: <span class="font-mono">{{ $apiSectorFull }}</span>
                                    </button>
                                </div>
                                <input type="text" name="sector_no" id="inp-mod-sector" value="{{ $flat->sector_no }}"
                                    class="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-slate-800 font-bold focus:border-sky-500 focus:ring-1 focus:ring-sky-500 outline-none text-sm">
                            </div>

                            <!-- Total Project Area -->
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label class="font-bold text-slate-700 uppercase">Total Project Area (Acres)</label>
                                    <button type="button" onclick="copyModalField('inp-mod-area', $(this).find('span').text())"
                                        class="text-xs font-bold text-sky-600 hover:text-sky-800 {{ !empty($apiAreaFull) ? '' : 'hidden' }}" id="pill-mod-area">
                                        ⚡ Use API: <span class="font-mono">{{ $apiAreaFull }}</span>
                                    </button>
                                </div>
                                <input type="text" name="area_of_project" id="inp-mod-area" value="{{ $flat->area_of_project }}"
                                    class="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-slate-800 font-bold focus:border-sky-500 focus:ring-1 focus:ring-sky-500 outline-none text-sm">
                            </div>

                            <!-- Site Address / Development Plan -->
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label class="font-bold text-slate-700 uppercase">Site Address / Dev Plan</label>
                                    <button type="button" onclick="copyModalField('inp-mod-address', '{{ addslashes($api['DevelopmentPlan'] ?? '') }}')"
                                        class="text-xs font-bold text-sky-600 hover:text-sky-800 {{ !empty($api['DevelopmentPlan']) ? '' : 'hidden' }}" id="pill-mod-address">
                                        ⚡ Use Plan: <span class="font-mono">{{ Str::limit($api['DevelopmentPlan'] ?? '', 45) }}</span>
                                    </button>
                                </div>
                                <input type="text" name="address_of_project" id="inp-mod-address" value="{{ $flat->address_of_project }}"
                                    class="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-slate-800 font-medium focus:border-sky-500 focus:ring-1 focus:ring-sky-500 outline-none text-sm">
                            </div>
                        </div>
                    </div>

                    <!-- Group 1.5: Official TCP Haryana Grant Specifications -->
                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
                        <div class="flex items-center justify-between border-b border-slate-200 pb-1.5">
                            <h4 class="text-xs font-black uppercase tracking-wider text-slate-800 flex items-center gap-1.5">
                                <i class="bi bi-journal-check text-sky-600"></i>
                                <span>Official TCP Haryana Grant Specifications</span>
                            </h4>
                            <span class="text-xs font-mono text-slate-400">Statutory Master Grant Details</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                            <!-- Master Development Plan -->
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label class="font-bold text-slate-700 uppercase">Master Development Plan</label>
                                    <button type="button" onclick="copyModalField('inp-mod-devplan', currentTcpData ? currentTcpData.DevelopmentPlan : '{{ addslashes($api['DevelopmentPlan'] ?? '') }}')"
                                        class="text-xs font-bold text-sky-600 hover:text-sky-800 {{ !empty($api['DevelopmentPlan']) ? '' : 'hidden' }}" id="pill-mod-devplan">
                                        ⚡ Use API: <span class="font-mono">{{ Str::limit($api['DevelopmentPlan'] ?? '', 35) }}</span>
                                    </button>
                                </div>
                                <input type="text" name="master_development_plan" id="inp-mod-devplan" value="{{ $flat->master_development_plan }}"
                                    class="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-slate-800 font-bold focus:border-sky-500 focus:ring-1 focus:ring-sky-500 outline-none uppercase text-sm">
                            </div>

                            <!-- Approved Scheme / Purpose -->
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label class="font-bold text-slate-700 uppercase">Approved Scheme / Purpose</label>
                                    <button type="button" onclick="copyModalField('inp-mod-purpose', currentTcpData ? currentTcpData.Purpose : '{{ addslashes($api['Purpose'] ?? '') }}')"
                                        class="text-xs font-bold text-sky-600 hover:text-sky-800 {{ !empty($api['Purpose']) ? '' : 'hidden' }}" id="pill-mod-purpose">
                                        ⚡ Use API: <span class="font-mono">{{ Str::limit($api['Purpose'] ?? '', 35) }}</span>
                                    </button>
                                </div>
                                <input type="text" name="approved_purpose" id="inp-mod-purpose" value="{{ $flat->approved_purpose }}"
                                    class="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-slate-800 font-bold focus:border-sky-500 focus:ring-1 focus:ring-sky-500 outline-none text-sm">
                            </div>

                            <!-- Licence Validity & Grant Status -->
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label class="font-bold text-slate-700 uppercase">Validity & Status</label>
                                    <button type="button" onclick="copyModalField('inp-mod-validity', currentTcpData ? currentTcpData.LicenceValidUpto : '{{ addslashes($api['LicenceValidUpto'] ?? '') }}'); if (currentTcpData && currentTcpData.Status) $('#inp-mod-grant-status').val(currentTcpData.Status);"
                                        class="text-xs font-bold text-sky-600 hover:text-sky-800 {{ (!empty($api['LicenceValidUpto']) || !empty($api['Status'])) ? '' : 'hidden' }}" id="pill-mod-validity">
                                        ⚡ Use API: <span class="font-mono">{{ $api['LicenceValidUpto'] ?? '' }} ({{ $api['Status'] ?? 'Granted' }})</span>
                                    </button>
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <input type="text" name="licence_validity_date" id="inp-mod-validity" value="{{ $cleanDevValidity }}" placeholder="Validity Date"
                                        class="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-slate-800 font-bold focus:border-sky-500 focus:ring-1 focus:ring-sky-500 outline-none text-sm">
                                    <input type="text" name="grant_status" id="inp-mod-grant-status" value="{{ $flat->grant_status }}" placeholder="Grant Status"
                                        class="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-slate-800 font-bold focus:border-sky-500 focus:ring-1 focus:ring-sky-500 outline-none uppercase text-sm">
                                </div>
                            </div>

                            <!-- Govt Case & App Number -->
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label class="font-bold text-slate-700 uppercase">Case & App Number</label>
                                    <button type="button" onclick="copyModalField('inp-mod-case-no', currentTcpData ? currentTcpData.CaseNo : '{{ addslashes($api['CaseNo'] ?? '') }}'); if (currentTcpData && currentTcpData.ApplicationNo) $('#inp-mod-app-no').val(currentTcpData.ApplicationNo);"
                                        class="text-xs font-bold text-sky-600 hover:text-sky-800 {{ (!empty($api['CaseNo']) || !empty($api['ApplicationNo'])) ? '' : 'hidden' }}" id="pill-mod-case">
                                        ⚡ Use API: <span class="font-mono">{{ $api['CaseNo'] ?? '' }} / {{ $api['ApplicationNo'] ?? '' }}</span>
                                    </button>
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <input type="text" name="case_no" id="inp-mod-case-no" value="{{ $flat->case_no }}" placeholder="Case No"
                                        class="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-slate-800 font-mono font-bold focus:border-sky-500 focus:ring-1 focus:ring-sky-500 outline-none uppercase text-sm">
                                    <input type="text" name="application_no" id="inp-mod-app-no" value="{{ $flat->application_no }}" placeholder="Application No"
                                        class="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-slate-800 font-mono font-bold focus:border-sky-500 focus:ring-1 focus:ring-sky-500 outline-none uppercase text-sm">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Group 2: Architectural Identity -->
                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
                        <div class="flex items-center justify-between border-b border-slate-200 pb-1.5">
                            <h4 class="text-xs font-black uppercase tracking-wider text-slate-800 flex items-center gap-1.5">
                                <i class="bi bi-grid-3x3-gap-fill text-sky-600"></i>
                                <span>2. Architectural Identity</span>
                            </h4>
                            <span class="text-xs font-mono text-slate-400">Unit Identification</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                            <div>
                                <label class="font-bold text-slate-700 uppercase block mb-1">Flat Number</label>
                                <input type="text" name="flat_number" id="inp-mod-flat-num" value="{{ $flat->flat_number }}"
                                    class="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-slate-800 font-mono font-bold focus:border-sky-500 focus:ring-1 focus:ring-sky-500 outline-none text-sm">
                            </div>
                            <div>
                                <label class="font-bold text-slate-700 uppercase block mb-1">Block / Tower</label>
                                <input type="text" name="block_tower_number" id="inp-mod-block" value="{{ $flat->block_tower_number }}"
                                    class="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-slate-800 font-bold focus:border-sky-500 focus:ring-1 focus:ring-sky-500 outline-none text-sm">
                            </div>
                            <div>
                                <label class="font-bold text-slate-700 uppercase block mb-1">Floor Details</label>
                                <input type="text" name="floor" id="inp-mod-floor" value="{{ $flat->floor }}"
                                    class="w-full bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-slate-800 font-bold focus:border-sky-500 focus:ring-1 focus:ring-sky-500 outline-none text-sm">
                            </div>
                        </div>
                    </div>

                    <!-- Group 3: Sanctions, OC & Quotas -->
                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
                        <div class="flex items-center justify-between border-b border-slate-200 pb-1.5">
                            <h4 class="text-xs font-black uppercase tracking-wider text-slate-800 flex items-center gap-1.5">
                                <i class="bi bi-shield-check text-emerald-600"></i>
                                <span>3. Sanctions, OC Clearance & Quotas</span>
                            </h4>
                            <span class="text-xs font-mono text-slate-400">Steps 10 & 11</span>
                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                            <div>
                                <label class="font-bold text-slate-700 uppercase block mb-1">Building Plan Sanction</label>
                                <select name="approved_building_plan" class="w-full bg-white border border-slate-300 rounded-lg px-2.5 py-1.5 text-slate-800 font-bold outline-none text-sm">
                                    <option value="yes" {{ strtolower($flat->approved_building_plan ?? '') === 'yes' ? 'selected' : '' }}>YES (Sanctioned)</option>
                                    <option value="no" {{ strtolower($flat->approved_building_plan ?? '') === 'no' ? 'selected' : '' }}>NO (Pending)</option>
                                </select>
                            </div>
                            <div>
                                <label class="font-bold text-slate-700 uppercase block mb-1">Sanction Date</label>
                                <input type="date" name="building_plan_approval_date" value="{{ $flat->building_plan_approval_date }}"
                                    class="w-full bg-white border border-slate-300 rounded-lg px-2.5 py-1.5 text-slate-800 font-mono text-xs outline-none">
                            </div>
                            <div>
                                <label class="font-bold text-slate-700 uppercase block mb-1">OC Status</label>
                                <select name="oc_status" class="w-full bg-white border border-slate-300 rounded-lg px-2.5 py-1.5 text-slate-800 font-bold outline-none text-sm">
                                    <option value="complete" {{ strtolower($flat->oc_status ?? '') === 'complete' ? 'selected' : '' }}>Complete</option>
                                    <option value="part" {{ strtolower($flat->oc_status ?? '') === 'part' ? 'selected' : '' }}>Part</option>
                                    <option value="none" {{ strtolower($flat->oc_status ?? '') === 'none' ? 'selected' : '' }}>None</option>
                                </select>
                            </div>
                            <div>
                                <label class="font-bold text-slate-700 uppercase block mb-1">OC Date</label>
                                <input type="date" name="oc_date" value="{{ $flat->oc_date }}"
                                    class="w-full bg-white border border-slate-300 rounded-lg px-2.5 py-1.5 text-slate-800 font-mono text-xs outline-none">
                            </div>

                            <div>
                                <label class="font-bold text-slate-700 uppercase block mb-1">Total Project Flats</label>
                                <input type="number" name="total_flats_in_project" value="{{ $flat->total_flats_in_project }}"
                                    class="w-full bg-white border border-slate-300 rounded-lg px-2.5 py-1.5 text-slate-800 font-mono text-sm outline-none">
                            </div>
                            <div>
                                <label class="font-bold text-slate-700 uppercase block mb-1">Total EWS Flats</label>
                                <input type="number" name="total_ews_flats_in_project" value="{{ $flat->total_ews_flats_in_project }}"
                                    class="w-full bg-white border border-slate-300 rounded-lg px-2.5 py-1.5 text-slate-800 font-mono text-sm outline-none">
                            </div>
                            <div>
                                <label class="font-bold text-slate-700 uppercase block mb-1">Flats For Draw</label>
                                <input type="number" name="flats_offered_for_draw" value="{{ $flat->flats_offered_for_draw }}"
                                    class="w-full bg-white border border-slate-300 rounded-lg px-2.5 py-1.5 text-slate-800 font-mono text-sm outline-none">
                            </div>
                            <div>
                                <label class="font-bold text-slate-700 uppercase block mb-1">Remaining OC Flats</label>
                                <input type="number" name="remaining_flats_for_oc" value="{{ $flat->remaining_flats_for_oc }}"
                                    class="w-full bg-white border border-slate-300 rounded-lg px-2.5 py-1.5 text-slate-800 font-mono text-sm outline-none">
                            </div>
                        </div>
                    </div>

                    <!-- Group 4: STP Justification Remarks -->
                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-2">
                        <label class="font-bold text-slate-700 uppercase text-xs block">
                            <i class="bi bi-pencil-fill text-indigo-600"></i> STP Officer Remarks / Reason for Modification
                        </label>
                        <textarea name="stp_remarks" rows="2" placeholder="e.g. Corrected Developer Name and Project Name as per official TCP Haryana Licence No 242 OF 2007."
                            class="w-full bg-white border border-slate-300 rounded-lg p-2.5 text-slate-800 text-xs focus:border-sky-500 focus:ring-1 focus:ring-sky-500 outline-none"></textarea>
                    </div>

                    <!-- Modal Actions -->
                    <div class="pt-3 flex items-center justify-end gap-2.5 border-t border-slate-200">
                        <button type="button" onclick="closeReconcileModal()"
                            class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-bold uppercase transition">
                            Cancel
                        </button>
                        <button type="submit" id="btn-save-reconcile"
                            class="px-5 py-2 bg-gradient-to-r from-sky-600 to-indigo-600 hover:from-sky-700 hover:to-indigo-700 text-white rounded-lg text-xs font-black uppercase flex items-center gap-1.5 shadow-sm transition">
                            <i class="bi bi-check-circle-fill"></i>
                            <span id="btn-save-reconcile-text">Save Changes & Update Dossier</span>
                        </button>
                    </div>
                </form>

            </div>
        </div>
    @endif

    <!-- Script for copy code, TCP Haryana API live query, and STP Reconciliation -->
    <script>
        // Global in-memory cache of current API response
        let currentTcpData = @json($api);
        const flatId = "{{ $flat->secure_id }}";
        const flatSecureId = "{{ $flat->secure_id }}";

        function escapeQuotes(str) {
            if (!str) return '';
            return String(str).replace(/\\/g, '\\\\').replace(/'/g, "\\'").replace(/"/g, '&quot;').replace(/\r?\n/g, ' ');
        }

        function copyFlatCode() {
            const el = document.getElementById('dossier-flat-code');
            if (!el) return;
            const code = el.innerText;
            navigator.clipboard.writeText(code).then(() => {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: 'Copied: ' + code,
                    showConfirmButton: false,
                    timer: 1500
                });
            });
        }

        function scrollToTcpSuite() {
            const el = document.getElementById('section-tcp-suite') || document.getElementById('section-department-dossier');
            if (el) el.scrollIntoView({ behavior: 'smooth' });
        }

        function openReconcileModal() {
            $('#modal-reconcile').removeClass('hidden').addClass('flex');
            updateModalPills();
        }

        function closeReconcileModal() {
            $('#modal-reconcile').removeClass('flex').addClass('hidden');
        }

        function copyModalField(targetId, val) {
            if (val) {
                $('#' + targetId).val(val).addClass('bg-sky-50 border-sky-400');
                setTimeout(() => $('#' + targetId).removeClass('bg-sky-50 border-sky-400'), 1000);
            }
        }

        function loadSampleLicence(sampleNo) {
            $('#query-licence-input').val(sampleNo);
            fetchLiveTcpLicence();
        }

        function cleanDateValue(val) {
            const s = String(val ?? '').trim();
            if (!s) return '';
            return s.replace(/[T\s]+\d{1,2}:\d{2}(?::\d{2})?(?:\.\d+)?(?:\s*(?:AM|PM))?$/i, '').trim();
        }

        function formatSectorValue(val) {
            const s = String(val ?? '').trim();
            if (!s || s === '—' || s.toUpperCase() === 'N/A') return '';
            return /^sec(tor)?\b/i.test(s) ? s : 'Sector ' + s;
        }

        function formatAreaValue(val) {
            const s = String(val ?? '').trim();
            if (!s || s === '—' || s.toUpperCase() === 'N/A') return '';
            return /\bacres?\b/i.test(s) ? s : s + ' Acres';
        }

        const TCP_NO_DATA_HTML = '<i class="bi bi-exclamation-triangle-fill text-rose-500 shrink-0 text-sm"></i> <span>Data not received from Town & Country Planning API</span>';

        function setApiComparisonField(selector, value, title = '', isMono = false) {
            const el = $(selector);
            if (!el.length) return;
            const trimmedVal = (value !== null && value !== undefined) ? String(value).trim() : '';
            if (trimmedVal !== '' && trimmedVal !== '—') {
                el.removeClass('bg-rose-50/90 border-rose-200 text-rose-600 text-xs flex gap-2 font-mono')
                  .addClass('bg-emerald-50/90 border-emerald-300 text-emerald-950 text-sm flex items-center')
                  .text(trimmedVal)
                  .attr('title', title || trimmedVal);
                if (isMono) el.addClass('font-mono');
            } else {
                el.removeClass('bg-emerald-50/90 border-emerald-300 text-emerald-950 text-sm')
                  .addClass('bg-rose-50/90 border-rose-200 text-rose-600 text-xs flex items-center gap-2')
                  .html(TCP_NO_DATA_HTML)
                  .attr('title', 'Data not received from Town & Country Planning API');
                if (isMono) el.addClass('font-mono');
            }
        }

        function resetApiComparisonFields() {
            setApiComparisonField('#cmp-api-licence', null, '', true);
            setApiComparisonField('#cmp-api-project', null);
            setApiComparisonField('#cmp-api-developer', null);
            setApiComparisonField('#cmp-api-district', null);
            setApiComparisonField('#cmp-api-sector', null);
            setApiComparisonField('#cmp-api-area', null);
            setApiComparisonField('#cmp-api-devplan', null);
            setApiComparisonField('#cmp-api-purpose', null);
            setApiComparisonField('#cmp-api-validity', null);
            setApiComparisonField('#cmp-api-case', null, '', true);

            @if($isStp)
                $('#card-action-project, #card-action-developer, #card-action-district, #card-action-sector, #card-action-area, #card-action-devplan, #card-action-purpose, #card-action-validity, #card-action-case').html('<div class="text-xs text-slate-400 font-mono text-center py-2.5">—</div>');
            @endif

            // Show alert banner
            $('#tcp-api-alert-banner').removeClass('hidden');

            $('#btn-suite-adopt-all').addClass('opacity-60 pointer-events-none');
            $('#suite-status-pill').removeClass('bg-emerald-500/20 text-emerald-300 border-emerald-400/30').addClass('bg-rose-500/20 text-rose-300 border-rose-400/30');
            $('#suite-status-text').text('No TCP Data');
            $('#top-api-badge').removeClass('bg-emerald-100 text-emerald-800 border-emerald-300 bg-amber-100 text-amber-800 border-amber-300').addClass('bg-rose-100 text-rose-800 border-rose-300');
            $('#top-api-badge-text').text('TCP API No Data');
            $('#top-api-badge i').removeClass('bi-patch-check-fill text-emerald-600').addClass('bi-exclamation-triangle-fill text-rose-600');
        }

        // Live API Fetch Handler
        function fetchLiveTcpLicence() {
            const licNo = $('#query-licence-input').val().trim();
            if (!licNo) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Licence Number Required',
                    text: 'Please enter a valid Haryana TCP licence number (e.g. 242 OF 2007).',
                    timer: 3000
                });
                return;
            }

            // Spinner state
            $('#btn-fetch-icon').addClass('animate-spin');
            $('#btn-fetch-text').text('Querying TCP Portal...');
            $('#btn-fetch-licence').prop('disabled', true);

            $.ajax({
                url: "{{ route('ews.stp.flats.fetch-tcp-licence', $flat->secure_id) }}",
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    licence_no: licNo
                },
                success: function(resp) {
                    if (resp.success && resp.data) {
                        currentTcpData = resp.data;
                        renderApiComparisonData(resp.data);
                        updateModalPills();

                        $('#btn-suite-adopt-all').removeClass('opacity-60 pointer-events-none');
                        $('#suite-status-pill').removeClass('bg-rose-500/20 text-rose-300 border-rose-400/30 bg-amber-500/20 text-amber-300 border-amber-400/30').addClass('bg-emerald-500/20 text-emerald-300 border-emerald-400/30');
                        $('#suite-status-text').text('TCP Master Connected');
                        $('#top-api-badge').removeClass('bg-rose-100 text-rose-800 border-rose-300 bg-amber-100 text-amber-800 border-amber-300').addClass('bg-emerald-100 text-emerald-800 border-emerald-300');
                        $('#top-api-badge-text').text('TCP API Verified');
                        $('#top-api-badge i').removeClass('bi-exclamation-triangle-fill text-rose-600 text-amber-600').addClass('bi-patch-check-fill text-emerald-600');

                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: 'TCP Licence Data Retrieved: ' + resp.licence_no,
                            showConfirmButton: false,
                            timer: 2500
                        });
                    } else {
                        currentTcpData = null;
                        resetApiComparisonFields();
                        Swal.fire({
                            icon: 'warning',
                            title: 'No Data Received',
                            text: resp.message || 'Data not received from Town & Country Planning API.',
                        });
                    }
                },
                error: function(xhr) {
                    currentTcpData = null;
                    resetApiComparisonFields();
                    Swal.fire({
                        icon: 'error',
                        title: 'API Query Failed',
                        text: xhr.responseJSON?.message || 'Data not received from Town & Country Planning API.'
                    });
                },
                complete: function() {
                    $('#btn-fetch-icon').removeClass('animate-spin');
                    $('#btn-fetch-text').text('Verify Live Record');
                    $('#btn-fetch-licence').prop('disabled', false);
                }
            });
        }

        // Render the retrieved TCP data in the 10 Comparison Cards and Metadata Strip
        function renderApiComparisonData(data) {
            if (!data) {
                resetApiComparisonFields();
                return;
            }

            const formattedSector = formatSectorValue(data.Sector);
            const formattedArea = formatAreaValue(data.AreaInAcre);

            // 1. Update Official Values in the 10 Comparison Cards
            setApiComparisonField('#cmp-api-licence', data.LicenceNo, '', true);
            setApiComparisonField('#cmp-api-project', data.ColonyName, data.ColonyName);
            setApiComparisonField('#cmp-api-developer', data.Developer, data.Developer);
            setApiComparisonField('#cmp-api-district', data.District, data.District);
            setApiComparisonField('#cmp-api-sector', formattedSector || null);
            setApiComparisonField('#cmp-api-area', formattedArea || null);

            // 2. Action buttons for STP adoption
            @if($isStp)
                $('#card-action-project').html(data.ColonyName ? `<button type="button" onclick="adoptFieldToInput('project', '${escapeQuotes(data.ColonyName)}')" class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-black uppercase flex items-center justify-center gap-2 shadow-sm transition cursor-pointer"><i class="bi bi-lightning-charge-fill text-yellow-300"></i> Adopt Official TCP Value</button>` : '<div class="text-xs text-slate-400 font-mono text-center py-2.5">—</div>');
                $('#card-action-developer').html(data.Developer ? `<button type="button" onclick="adoptFieldToInput('developer', '${escapeQuotes(data.Developer)}')" class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-black uppercase flex items-center justify-center gap-2 shadow-sm transition cursor-pointer"><i class="bi bi-lightning-charge-fill text-yellow-300"></i> Adopt Official TCP Value</button>` : '<div class="text-xs text-slate-400 font-mono text-center py-2.5">—</div>');
                $('#card-action-district').html(data.District ? `<button type="button" onclick="adoptFieldToInput('district', '${escapeQuotes(data.District)}')" class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-black uppercase flex items-center justify-center gap-2 shadow-sm transition cursor-pointer"><i class="bi bi-lightning-charge-fill text-yellow-300"></i> Adopt Official TCP Value</button>` : '<div class="text-xs text-slate-400 font-mono text-center py-2.5">—</div>');
                $('#card-action-sector').html(formattedSector ? `<button type="button" onclick="adoptFieldToInput('sector', '${escapeQuotes(formattedSector)}')" class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-black uppercase flex items-center justify-center gap-2 shadow-sm transition cursor-pointer"><i class="bi bi-lightning-charge-fill text-yellow-300"></i> Adopt Official TCP Value</button>` : '<div class="text-xs text-slate-400 font-mono text-center py-2.5">—</div>');
                $('#card-action-area').html(formattedArea ? `<button type="button" onclick="adoptFieldToInput('area', '${escapeQuotes(formattedArea)}')" class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-black uppercase flex items-center justify-center gap-2 shadow-sm transition cursor-pointer"><i class="bi bi-lightning-charge-fill text-yellow-300"></i> Adopt Official TCP Value</button>` : '<div class="text-xs text-slate-400 font-mono text-center py-2.5">—</div>');
                $('#card-action-devplan').html(data.DevelopmentPlan ? `<button type="button" onclick="adoptFieldToInput('devplan', '${escapeQuotes(data.DevelopmentPlan)}')" class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-black uppercase flex items-center justify-center gap-2 shadow-sm transition cursor-pointer"><i class="bi bi-lightning-charge-fill text-yellow-300"></i> Adopt Official TCP Value</button>` : '<div class="text-xs text-slate-400 font-mono text-center py-2.5">—</div>');
                $('#card-action-purpose').html(data.Purpose ? `<button type="button" onclick="adoptFieldToInput('purpose', '${escapeQuotes(data.Purpose)}')" class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-black uppercase flex items-center justify-center gap-2 shadow-sm transition cursor-pointer"><i class="bi bi-lightning-charge-fill text-yellow-300"></i> Adopt Official TCP Value</button>` : '<div class="text-xs text-slate-400 font-mono text-center py-2.5">—</div>');
                const cleanValidity = cleanDateValue(data.LicenceValidUpto);
                $('#card-action-validity').html((cleanValidity || data.Status) ? `<button type="button" onclick="adoptFieldToInput('validity', '${escapeQuotes(cleanValidity)}', '${escapeQuotes(data.Status || 'Granted')}')" class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-black uppercase flex items-center justify-center gap-2 shadow-sm transition cursor-pointer"><i class="bi bi-lightning-charge-fill text-yellow-300"></i> Adopt Official TCP Value</button>` : '<div class="text-xs text-slate-400 font-mono text-center py-2.5">—</div>');
                $('#card-action-case').html((data.CaseNo || data.ApplicationNo) ? `<button type="button" onclick="adoptFieldToInput('case_app', '${escapeQuotes(data.CaseNo || '')}', '${escapeQuotes(data.ApplicationNo || '')}')" class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-black uppercase flex items-center justify-center gap-2 shadow-sm transition cursor-pointer"><i class="bi bi-lightning-charge-fill text-yellow-300"></i> Adopt Official TCP Value</button>` : '<div class="text-xs text-slate-400 font-mono text-center py-2.5">—</div>');
            @endif

            // 3. Update Additional TCP Metadata Tiles
            setApiComparisonField('#cmp-api-devplan', data.DevelopmentPlan, data.DevelopmentPlan);
            setApiComparisonField('#cmp-api-purpose', data.Purpose, data.Purpose);

            let valStr = '';
            if (data.LicenceValidUpto || data.Status) {
                let cleanVal = cleanDateValue(data.LicenceValidUpto);
                valStr = 'Valid: ' + (cleanVal || '—') + ' (' + (data.Status || 'Granted') + ')';
            }
            setApiComparisonField('#cmp-api-validity', valStr);

            let caseStr = '';
            if (data.CaseNo || data.ApplicationNo) {
                caseStr = (data.CaseNo || '—') + ' / ' + (data.ApplicationNo || '—');
            }
            setApiComparisonField('#cmp-api-case', caseStr, '', true);

            // Hide alert banner when data is received
            $('#tcp-api-alert-banner').addClass('hidden');

            // 4. Update Status Badges in Header
            $('#top-api-badge').removeClass('bg-rose-100 text-rose-800 border-rose-300 bg-amber-100 text-amber-800 border-amber-300').addClass('bg-emerald-100 text-emerald-800 border-emerald-300');
            $('#top-api-badge-text').text('TCP API Verified');
            $('#top-api-badge i').removeClass('bi-exclamation-triangle-fill text-rose-600 text-amber-600').addClass('bi-patch-check-fill text-emerald-600');
            $('#suite-status-pill').removeClass('bg-rose-500/20 text-rose-300 border-rose-400/30 bg-amber-500/20 text-amber-300 border-amber-400/30').addClass('bg-emerald-500/20 text-emerald-300 border-emerald-400/30');
            $('#suite-status-text').text('TCP Master Connected');
        }

        function updateModalPills() {
            if (!currentTcpData) return;

            if (currentTcpData.Developer) {
                $('#pill-mod-developer').removeClass('hidden').find('span').text(currentTcpData.Developer.slice(0, 45));
            }
            if (currentTcpData.ColonyName) {
                $('#pill-mod-project').removeClass('hidden').find('span').text(currentTcpData.ColonyName.slice(0, 45));
            }
            if (currentTcpData.District) {
                $('#pill-mod-district').removeClass('hidden').find('span').text(currentTcpData.District);
            }
            if (currentTcpData.Sector) {
                $('#pill-mod-sector').removeClass('hidden').find('span').text(formatSectorValue(currentTcpData.Sector));
            }
            if (currentTcpData.AreaInAcre) {
                $('#pill-mod-area').removeClass('hidden').find('span').text(formatAreaValue(currentTcpData.AreaInAcre));
            }
            if (currentTcpData.DevelopmentPlan) {
                $('#pill-mod-address').removeClass('hidden').find('span').text(currentTcpData.DevelopmentPlan.slice(0, 45));
                $('#pill-mod-devplan').removeClass('hidden').find('span').text(currentTcpData.DevelopmentPlan.slice(0, 35));
            }
            if (currentTcpData.Purpose) {
                $('#pill-mod-purpose').removeClass('hidden').find('span').text(currentTcpData.Purpose.slice(0, 35));
            }
            if (currentTcpData.LicenceValidUpto || currentTcpData.Status) {
                let cleanVal = cleanDateValue(currentTcpData.LicenceValidUpto);
                $('#pill-mod-validity').removeClass('hidden').find('span').text((cleanVal || '') + ' (' + (currentTcpData.Status || 'Granted') + ')');
            }
            if (currentTcpData.CaseNo || currentTcpData.ApplicationNo) {
                $('#pill-mod-case').removeClass('hidden').find('span').text((currentTcpData.CaseNo || '') + ' / ' + (currentTcpData.ApplicationNo || ''));
            }
        }

        function adoptAllModalFields() {
            if (!currentTcpData) {
                Swal.fire({ icon: 'info', title: 'No TCP API Data', text: 'Please fetch TCP Haryana record first.' });
                return;
            }
            if (currentTcpData.Developer) $('#inp-mod-developer').val(currentTcpData.Developer);
            if (currentTcpData.ColonyName) $('#inp-mod-project').val(currentTcpData.ColonyName);
            if (currentTcpData.District) $('#inp-mod-district').val(currentTcpData.District);
            if (currentTcpData.Sector) $('#inp-mod-sector').val(formatSectorValue(currentTcpData.Sector));
            if (currentTcpData.AreaInAcre) $('#inp-mod-area').val(formatAreaValue(currentTcpData.AreaInAcre));
            if (currentTcpData.DevelopmentPlan) {
                $('#inp-mod-address').val(currentTcpData.DevelopmentPlan);
                $('#inp-mod-devplan').val(currentTcpData.DevelopmentPlan);
            }
            if (currentTcpData.Purpose) $('#inp-mod-purpose').val(currentTcpData.Purpose);
            if (currentTcpData.LicenceValidUpto) {
                $('#inp-mod-validity').val(cleanDateValue(currentTcpData.LicenceValidUpto));
            }
            if (currentTcpData.Status) $('#inp-mod-grant-status').val(currentTcpData.Status);
            if (currentTcpData.CaseNo) $('#inp-mod-case-no').val(currentTcpData.CaseNo);
            if (currentTcpData.ApplicationNo) $('#inp-mod-app-no').val(currentTcpData.ApplicationNo);

            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: 'All official values copied into form!',
                showConfirmButton: false,
                timer: 2000
            });
        }

        // Single field adoption by STP
        function adoptField(fieldName, fieldValue, label) {
            Swal.fire({
                title: 'Adopt Official Value?',
                html: `Are you sure you want to update <strong>${label}</strong> with official TCP Haryana record:<br><div class="p-2.5 mt-2 bg-emerald-50 text-emerald-900 font-bold rounded-lg border border-emerald-300 text-sm">${fieldValue}</div>`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#059669',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Yes, Adopt Value'
            }).then((result) => {
                if (result.isConfirmed) {
                    const postData = {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        [fieldName]: fieldValue,
                        stp_remarks: `Adopted official ${label} from TCP Haryana API.`
                    };

                    $.ajax({
                        url: "{{ route('ews.stp.flats.reconcile', $flat->secure_id) }}",
                        type: 'POST',
                        data: postData,
                        success: function(resp) {
                            if (resp.success) {
                                applyUpdatedValuesToDOM(resp.flat);
                                Swal.fire({
                                    toast: true,
                                    position: 'top-end',
                                    icon: 'success',
                                    title: `${label} updated successfully!`,
                                    showConfirmButton: false,
                                    timer: 2500
                                });
                            }
                        },
                        error: function(xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Update Failed',
                                text: xhr.responseJSON?.message || 'Could not update field.'
                            });
                        }
                    });
                }
            });
        }

        function onDistrictDropdownChange(sel) {
            const opt = $(sel).find('option:selected');
            const distName = opt.data('name') || opt.text().trim();
            $('#form-inp-district-name').val(distName);
        }

        // Adopt an official TCP value directly into its form input field
        function adoptFieldToInput(key, val, extra) {
            if (!val && !extra) return;
            if (key === 'district') {
                const targetName = String(val).trim().toUpperCase();
                let matched = false;
                $('#form-inp-district option').each(function() {
                    const optVal = $(this).val();
                    if (!optVal) return;
                    const optName = String($(this).data('name') || $(this).text()).trim().toUpperCase();
                    if (optName === targetName || optName.includes(targetName) || targetName.includes(optName) ||
                        (targetName.includes('GURGAON') && optName.includes('GURUGRAM')) ||
                        (targetName.includes('GURUGRAM') && optName.includes('GURGAON'))) {
                        $('#form-inp-district').val(optVal).trigger('change');
                        $('#form-inp-district-name').val($(this).data('name') || $(this).text().trim());
                        matched = true;
                        return false;
                    }
                });
                if (!matched) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'District Outside Assigned Zone',
                        html: `The TCP API district <strong>${val}</strong> does not belong to your assigned zone.<br><span class="text-xs text-slate-500">Only districts under your assigned zone jurisdiction can be selected.</span>`,
                        confirmButtonColor: '#0284c7'
                    });
                    return;
                }
            } else if (key === 'sector') {
                $('#form-inp-sector').val(formatSectorValue(val));
            } else if (key === 'area') {
                $('#form-inp-area').val(formatAreaValue(val));
            } else if (key === 'devplan') {
                $('#form-inp-devplan').val(val);
            } else if (key === 'purpose') {
                $('#form-inp-purpose').val(val);
            } else if (key === 'validity') {
                if (val) $('#form-inp-validity').val(cleanDateValue(val));
                if (extra) $('#form-inp-grant-status').val(extra);
            } else if (key === 'case_app') {
                if (val) $('#form-inp-case-no').val(val);
                if (extra) $('#form-inp-app-no').val(extra);
            } else {
                $('#form-inp-' + key).val(val);
            }

            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: 'Official TCP value adopted into form!',
                showConfirmButton: false,
                timer: 2000
            });
        }

        // Adopt All official API values into flat dossier form fields
        function adoptAllApiValues() {
            if (!currentTcpData) {
                Swal.fire({ icon: 'warning', title: 'No TCP Data Available', text: 'Official TCP records are not loaded yet.' });
                return;
            }

            if (currentTcpData.ColonyName) adoptFieldToInput('project', currentTcpData.ColonyName);
            if (currentTcpData.Developer) adoptFieldToInput('developer', currentTcpData.Developer);
            if (currentTcpData.District) adoptFieldToInput('district', currentTcpData.District);
            if (currentTcpData.Sector) adoptFieldToInput('sector', formatSectorValue(currentTcpData.Sector));
            if (currentTcpData.AreaInAcre) adoptFieldToInput('area', formatAreaValue(currentTcpData.AreaInAcre));
            if (currentTcpData.DevelopmentPlan) adoptFieldToInput('devplan', currentTcpData.DevelopmentPlan);
            if (currentTcpData.Purpose) adoptFieldToInput('purpose', currentTcpData.Purpose);
            if (currentTcpData.LicenceValidUpto || currentTcpData.Status) adoptFieldToInput('validity', cleanDateValue(currentTcpData.LicenceValidUpto || ''), currentTcpData.Status || '');
            if (currentTcpData.CaseNo || currentTcpData.ApplicationNo) adoptFieldToInput('case_app', currentTcpData.CaseNo || '', currentTcpData.ApplicationNo || '');

            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: 'All official TCP values adopted into form fields!',
                showConfirmButton: false,
                timer: 2500
            });
        }

        // Final Submission: Reconciles entries, saves remarks, and sets STP approval flag to 1
        function submitAndApproveFlat() {
            const projectName = $('#form-inp-project').val();
            const developerName = $('#form-inp-developer').val();
            const districtId = $('#form-inp-district').val();
            const districtName = $('#form-inp-district option:selected').data('name') || $('#form-inp-district-name').val() || $('#form-inp-district').val();
            const sectorNo = $('#form-inp-sector').val();
            const areaOfProject = $('#form-inp-area').val();
            const masterDevelopmentPlan = $('#form-inp-devplan').val();
            const approvedPurpose = $('#form-inp-purpose').val();
            const licenceValidityDate = $('#form-inp-validity').val();
            const grantStatus = $('#form-inp-grant-status').val();
            const caseNo = $('#form-inp-case-no').val();
            const applicationNo = $('#form-inp-app-no').val();
            const stpRemarks = ($('#form-stp-remarks').val() || '').trim();

            if (!stpRemarks) {
                $('#form-stp-remarks').addClass('border-rose-500 ring-2 ring-rose-200').focus();
                Swal.fire({
                    icon: 'warning',
                    title: 'Remarks Required',
                    text: 'Please enter STP Verification & Approval Remarks before submitting.',
                    confirmButtonColor: '#e11d48'
                });
                return;
            }
            $('#form-stp-remarks').removeClass('border-rose-500 ring-2 ring-rose-200');

            Swal.fire({
                title: 'Approve & Submit Flat Dossier?',
                html: 'This will certify the flat specifications, save any reconciled values into the database, and grant official <strong>STP Approval</strong>.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#059669',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Yes, Approve & Submit'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Submitting Approval...',
                        text: 'Certifying flat dossier and saving audit logs.',
                        allowOutsideClick: false,
                        didOpen: () => { Swal.showLoading(); }
                    });

                    const postData = {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        project_name: projectName,
                        developer_name: developerName,
                        district_id: districtId,
                        district_name: districtName,
                        sector_no: sectorNo,
                        area_of_project: areaOfProject,
                        master_development_plan: masterDevelopmentPlan,
                        approved_purpose: approvedPurpose,
                        licence_validity_date: licenceValidityDate,
                        grant_status: grantStatus,
                        case_no: caseNo,
                        application_no: applicationNo,
                        stp_remarks: stpRemarks,
                        approve_dtp: 1
                    };

                    $.ajax({
                        url: "{{ route('ews.stp.flats.reconcile', $flat->secure_id) }}",
                        type: 'POST',
                        data: postData,
                        success: function(resp) {
                            if (resp.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Dossier Approved & Certified!',
                                    text: resp.message || 'Flat dossier has been officially verified and approved.',
                                    confirmButtonText: 'OK',
                                    confirmButtonColor: '#059669',
                                    allowOutsideClick: false
                                }).then(() => {
                                    window.location.reload();
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Approval Failed',
                                    text: resp.message || 'Could not approve flat dossier.'
                                });
                            }
                        },
                        error: function(xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Submission Error',
                                text: xhr.responseJSON?.message || 'Server error occurred while submitting approval.'
                            });
                        }
                    });
                }
            });
        }

        // Revoke STP Approval back to Pending
        function revokeFlatApproval() {
            Swal.fire({
                title: 'Revoke STP Approval?',
                text: 'This will return the flat to Pending Clearance status.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e11d48',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Yes, Revoke Approval'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ route('ews.stp.flats.reconcile', $flat->secure_id) }}",
                        type: 'POST',
                        data: {
                            _token: $('meta[name="csrf-token"]').attr('content'),
                            approve_dtp: 0,
                            stp_remarks: 'STP Approval revoked for re-examination.'
                        },
                        success: function(resp) {
                            window.location.reload();
                        }
                    });
                }
            });
        }

        // Submit complete reconciliation modal form
        function submitReconcileForm(e) {
            e.preventDefault();

            $('#btn-save-reconcile').prop('disabled', true);
            $('#btn-save-reconcile-text').text('Saving Updates...');

            const formData = $('#form-reconcile-flat').serialize();

            $.ajax({
                url: "{{ route('ews.stp.flats.reconcile', $flat->secure_id) }}",
                type: 'POST',
                data: formData,
                success: function(resp) {
                    if (resp.success) {
                        applyUpdatedValuesToDOM(resp.flat);
                        closeReconcileModal();
                        Swal.fire({
                            icon: 'success',
                            title: 'Dossier Updated!',
                            text: resp.message,
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#059669'
                        });
                    }
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Save Failed',
                        text: xhr.responseJSON?.message || 'Could not save modifications.'
                    });
                },
                complete: function() {
                    $('#btn-save-reconcile').prop('disabled', false);
                    $('#btn-save-reconcile-text').text('Save Changes & Update Dossier');
                }
            });
        }

        // Apply updated flat values to DOM in real-time
        function applyUpdatedValuesToDOM(flat) {
            if (!flat) return;

            // Hero Ribbon
            if (flat.project_name) $('#hero-project-name').text(flat.project_name);
            if (flat.developer_name) $('#hero-developer-name').text(flat.developer_name);
            if (flat.license_no) $('#hero-license-no').text('Lic #' + flat.license_no);
            if (flat.district_name || flat.town_name) {
                $('#hero-district-town').html(`<i class="bi bi-geo-alt-fill text-rose-400 text-xs"></i> ${flat.town_name || ''}, ${flat.district_name || ''} (${flat.zone_name || 'Zone'})`);
            }
            if (flat.sector_no) $('#hero-sector').text(formatSectorValue(flat.sector_no));

            // Card 1
            if (flat.flat_number) {
                $('#card-flat-number, #header-flat-num').text('FLAT #' + flat.flat_number);
            }
            if (flat.block_tower_number) {
                $('#card-block-tower, #header-tower-num').text('TOWER: ' + flat.block_tower_number);
            }
            if (flat.floor) {
                $('#card-floor, #header-floor').text(flat.floor);
            }

            // Card 2
            if (flat.project_name) {
                $('#card-project-name').text(flat.project_name).attr('title', flat.project_name);
            }
            if (flat.developer_name) {
                $('#card-developer-name').text(flat.developer_name).attr('title', flat.developer_name);
            }
            if (flat.license_no) {
                $('#card-license-no').text(flat.license_no);
                $('#card-license-badge').text('Lic #' + flat.license_no);
                $('#query-licence-input').val(flat.license_no);
            }
            if (flat.zone_name) $('#card-zone-name').text(flat.zone_name);
            if (flat.district_name || flat.town_name) {
                const distTownStr = (flat.town_name || '') + (flat.town_name && flat.district_name ? ', ' : '') + (flat.district_name || '—');
                $('#card-district-town').text(distTownStr);
            }
            if (flat.sector_no) {
                $('#card-sector-no').text(formatSectorValue(flat.sector_no));
            }
            if (flat.area_of_project) {
                $('#card-area').text(formatAreaValue(flat.area_of_project));
            }
            if (flat.address_of_project) $('#card-address').text(flat.address_of_project).attr('title', flat.address_of_project);

            // Card 3
            if (flat.approved_building_plan) $('#card-building-plan-status').text(flat.approved_building_plan.toUpperCase());
            if (flat.building_plan_approval_date) $('#card-building-plan-date').text(flat.building_plan_approval_date);
            if (flat.oc_status) $('#card-oc-status').text(flat.oc_status.toUpperCase());
            if (flat.oc_date) $('#card-oc-date').text(flat.oc_date);
            if (flat.total_flats_in_project) $('#card-total-flats').text(flat.total_flats_in_project);
            if (flat.total_ews_flats_in_project) $('#card-total-ews').text(flat.total_ews_flats_in_project);
            if (flat.flats_offered_for_draw) $('#card-draw-flats').text(flat.flats_offered_for_draw);
            if (flat.remaining_flats_for_oc) $('#card-rem-oc').text(flat.remaining_flats_for_oc);

            // Comparison Cards: Developer entry boxes
            if (flat.license_no) $('#cmp-dev-licence').text(flat.license_no);
            if (flat.developer_name) $('#cmp-dev-developer').text(flat.developer_name).attr('title', flat.developer_name);
            if (flat.project_name) $('#cmp-dev-project').text(flat.project_name).attr('title', flat.project_name);
            if (flat.district_name || flat.town_name) {
                const distTownStr = (flat.town_name || '') + (flat.town_name && flat.district_name ? ', ' : '') + (flat.district_name || '—');
                $('#cmp-dev-district').text(distTownStr);
            }
            if (flat.sector_no) $('#cmp-dev-sector').text(formatSectorValue(flat.sector_no));
            if (flat.area_of_project) $('#cmp-dev-area').text(formatAreaValue(flat.area_of_project));

            // Grant Specifications: Inputs and Comparison boxes
            if (flat.master_development_plan !== undefined) {
                $('#form-inp-devplan').val(flat.master_development_plan || '');
                $('#cmp-dev-devplan').text(flat.master_development_plan || '—');
                $('#card-devplan').text(flat.master_development_plan || '—');
            }
            if (flat.approved_purpose !== undefined) {
                $('#form-inp-purpose').val(flat.approved_purpose || '');
                $('#cmp-dev-purpose').text(flat.approved_purpose || '—');
                $('#card-purpose').text(flat.approved_purpose || '—');
            }
            if (flat.licence_validity_date !== undefined) {
                $('#form-inp-validity').val(cleanDateValue(flat.licence_validity_date || ''));
            }
            if (flat.grant_status !== undefined) {
                $('#form-inp-grant-status').val(flat.grant_status || '');
            }
            if (flat.licence_validity_date !== undefined || flat.grant_status !== undefined) {
                const cleanFlatVal = cleanDateValue(flat.licence_validity_date || '');
                const valStr = (cleanFlatVal || '—') + (flat.grant_status ? ' (' + flat.grant_status + ')' : '');
                $('#card-validity').text(valStr);
            }
            if (flat.case_no !== undefined) {
                $('#form-inp-case-no').val(flat.case_no || '');
            }
            if (flat.application_no !== undefined) {
                $('#form-inp-app-no').val(flat.application_no || '');
            }
            if (flat.case_no !== undefined || flat.application_no !== undefined) {
                $('#card-case-app').text((flat.case_no || '—') + ' / ' + (flat.application_no || '—'));
            }

            // Re-evaluate comparison if API data is present
            if (currentTcpData) {
                renderApiComparisonData(currentTcpData);
            }
        }

        // Initialize active sidebar link
        $(document).ready(function() {
            @if(Auth::check() && in_array(Auth::user()->role, ['ews_stp', 'stp']))
                $('#sidebar-nav-verify').removeClass('text-slate-300').addClass('bg-slate-800 text-white font-bold ring-1 ring-emerald-500/30');
                $('#sidebar-nav-verify .stp-nav-dot').removeClass('hidden');
            @else
                $('#sidebar-nav-all').removeClass('text-slate-300').addClass('bg-slate-800 text-white font-bold');
                $('#sidebar-nav-all .tcp-nav-dot, #sidebar-nav-all .stp-nav-dot').removeClass('hidden');
            @endif

            // If API data exists on load, render comparison statuses
            @if($hasApiSuccess)
                renderApiComparisonData(currentTcpData);
            @endif
        });
    </script>
</body>
</html>
