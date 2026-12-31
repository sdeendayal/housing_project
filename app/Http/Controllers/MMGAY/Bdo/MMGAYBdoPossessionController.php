<?php

namespace App\Http\Controllers\MMGAY\Bdo;

use App\Http\Controllers\Controller;
use App\Models\MmgayPossessionApplication;
use App\Models\MmgayPossessionStatusLog;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class MMGAYBdoPossessionController extends Controller
{
    /**
     * Hard-coded business check for registary matching:
     * - id <= 2221: Match ONLY by SecondPartyMobile (MobileNo)
     * - id > 2221: Match by flatid, registrationNo, or ownerid
     */
    public static function applyRegistryMatchCondition($query)
    {
        return $query->where(function ($q) {
            $q->where(function ($sub) {
                $sub->where('r.id', '<=', 2221)
                    ->whereColumn('r.SecondPartyMobile', 'o.MobileNo')
                    ->whereNotNull('r.SecondPartyMobile')
                    ->where('r.SecondPartyMobile', '!=', '');
            })
            ->orWhere(function ($sub) {
                $sub->where('r.id', '>', 2221)
                    ->where(function ($deep) {
                        $deep->where(function ($d) {
                            $d->whereColumn('r.flatid', 'o.FlatId')
                              ->whereNotNull('r.flatid')
                              ->where('r.flatid', '!=', '');
                        })
                        ->orWhere(function ($d) {
                            $d->whereColumn('r.registrationNo', 'o.RegistrationNo')
                              ->whereNotNull('r.registrationNo')
                              ->where('r.registrationNo', '!=', '');
                        });
                    });
            });
        });
    }

    /**
     * Raw SQL expression for hard-coded registry check:
     * - id <= 2221: SecondPartyMobile = MobileNo
     * - id > 2221: flatid and registrationNo only
     */
    public static function getRegistryMatchRawSql($ownerAlias = 'o', $registaryAlias = 'r')
    {
        return "EXISTS (
            SELECT 1 FROM registary as {$registaryAlias} 
            WHERE (
                {$registaryAlias}.id <= 2221 
                AND {$registaryAlias}.SecondPartyMobile = {$ownerAlias}.MobileNo 
                AND {$registaryAlias}.SecondPartyMobile IS NOT NULL 
                AND {$registaryAlias}.SecondPartyMobile != ''
            )
            OR (
                {$registaryAlias}.id > 2221 
                AND (
                    ({$registaryAlias}.flatid = {$ownerAlias}.FlatId AND {$registaryAlias}.flatid IS NOT NULL AND {$registaryAlias}.flatid != '')
                    OR ({$registaryAlias}.registrationNo = {$ownerAlias}.RegistrationNo AND {$registaryAlias}.registrationNo IS NOT NULL AND {$registaryAlias}.registrationNo != '')
                )
            )
        )";
    }

    /**
     * Show BDO Login Form.
     */
    public function showLogin()
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->scheme === 'MMGAY' && $user->hasRole('mmgav_bdeo')) {
                return redirect()->route('mmgay.bdo.dashboard');
            }

            return redirect($user->dashboardRoute());
        }

        $captcha = rand(1000, 9999);
        session(['bdo_captcha' => $captcha]);

        return view('mmgay.bdo.login', compact('captcha'));
    }

    /**
     * Refresh BDO Captcha.
     */
    public function refreshCaptcha()
    {
        $captcha = rand(1000, 9999);
        session(['bdo_captcha' => $captcha]);
        return response()->json(['captcha' => $captcha]);
    }

    /**
     * Handle BDO Login Submit.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'captcha' => 'required',
        ]);

        if ($request->captcha != session('bdo_captcha')) {
            return back()
                ->withInput()
                ->with('error', 'Invalid captcha.');
        }

        $credentials = [
            'email' => $request->email,
            'password' => $request->password,
            'scheme' => 'MMGAY',
            'Is_Active' => '1',
            'Is_Deleted' => '0',
        ];

        if (!Auth::attempt($credentials)) {
            return back()
                ->withInput()
                ->with('error', 'Invalid BDO login credentials.');
        }

        $user = Auth::user();
        if (!$user->hasRole('mmgav_bdeo')) {
            Auth::logout();
            return back()
                ->withInput()
                ->with('error', 'Unauthorized. Access is restricted to MMGAV BDO officers only.');
        }

        $request->session()->regenerate();
        $request->session()->forget('url.intended');

        return redirect()
            ->route('mmgay.bdo.dashboard')
            ->with('success', 'Welcome BDO Officer.');
    }

    /**
     * Handle BDO Logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('mmgay.bdo.login')
            ->with('logout_toast', [
                'portal' => 'MMGAY • BDPO Portal',
                'title' => 'Logged Out Successfully',
                'message' => 'You have been securely signed out of your session.',
            ]);
    }

    /**
     * Show BDO Dashboard.
     */
    public function dashboard(Request $request)
    {
        $bdo = Auth::user();
        $blockMasterId = $bdo->block_id;

        // dd($blockMasterId);

        $ppaQuery = DB::table('mmgay_possession_applications as mpa')
            ->join('ownermaster as o', 'mpa.owner_id', '=', 'o.OwnerId')
            ->where('o.IsApproved', 1)
            ->where('o.IsPaid', 1)
            ->whereIn('o.OwnerId', function ($q) {
                $q->select(DB::raw('MIN(OwnerId)'))
                    ->from('ownermaster')
                    ->groupBy('FlatId');
            })
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('villagemaster as v')
                    ->whereColumn('v.VillageId', 'o.VillageId')
                    ->whereNotNull('v.plots')
                    ->whereNotNull('v.phase');
            })
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('flatmaster as f')
                    ->whereColumn('f.FlatId', 'o.FlatId');
            })
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))->from('registary as r');
                self::applyRegistryMatchCondition($query);
            })
            ->select('mpa.*');

        if ($blockMasterId) {
            $ppaQuery->where('mpa.block_id', $blockMasterId);
        }

        // 1. Total Eligible (All registered owners in BDO block)
        $totalEligibleQuery = DB::table('ownermaster as o')
            ->where('o.IsApproved', 1)
            ->where('o.IsPaid', 1)
            ->whereIn('o.OwnerId', function ($q) {
                $q->select(DB::raw('MIN(OwnerId)'))
                    ->from('ownermaster')
                    ->groupBy('FlatId');
            })
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('villagemaster as v')
                    ->whereColumn('v.VillageId', 'o.VillageId')
                    ->whereNotNull('v.plots')
                    ->whereNotNull('v.phase');
            })
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('flatmaster as f')
                    ->whereColumn('f.FlatId', 'o.FlatId');
            })
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))->from('registary as r');
                self::applyRegistryMatchCondition($query);
            });
        if ($blockMasterId) {
            $totalEligibleQuery->where('o.BlockId', $blockMasterId);
        }
        $totalEligibleCount = $totalEligibleQuery->count();

        // 2. Not Scheduled (All registered owners in BDO block who do not have scheduled physical possession)
        $notScheduledQuery = DB::table('ownermaster as o')
            ->leftJoin('mmgay_possession_applications as ppa', 'o.OwnerId', '=', 'ppa.owner_id')
            ->where('o.IsApproved', 1)
            ->where('o.IsPaid', 1)
            ->whereIn('o.OwnerId', function ($q) {
                $q->select(DB::raw('MIN(OwnerId)'))
                    ->from('ownermaster')
                    ->groupBy('FlatId');
            })
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('villagemaster as v')
                    ->whereColumn('v.VillageId', 'o.VillageId')
                    ->whereNotNull('v.plots')
                    ->whereNotNull('v.phase');
            })
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('flatmaster as f')
                    ->whereColumn('f.FlatId', 'o.FlatId');
            })
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))->from('registary as r');
                self::applyRegistryMatchCondition($query);
            });
        if ($blockMasterId) {
            $notScheduledQuery->where('o.BlockId', $blockMasterId);
        }
        $notScheduledQuery->where(function($q) {
            $q->whereNull('ppa.id')
              ->orWhere('ppa.physical_possession_status', 'Eligible for Physical Possession');
        });
        $notScheduledCount = $notScheduledQuery->count();

        $stats = [
            'total_eligible' => $totalEligibleCount,
            'not_scheduled' => $notScheduledCount,
            'awaiting_citizen' => (clone $ppaQuery)->where('mpa.physical_possession_status', 'Visit Scheduled')->count(),
            'awaiting_coordinates' => (clone $ppaQuery)->where('mpa.physical_possession_status', 'Slot Selected')->count(),
            'awaiting_bdo_doc' => (clone $ppaQuery)->where('mpa.physical_possession_status', 'Site Verified')->count(),
            'verified' => (clone $ppaQuery)->where('mpa.physical_possession_status', 'Verified')->count(),
        ];

        $recentApplications = (clone $ppaQuery)
            ->select('mpa.*', 'o.Phase as owner_phase')
            ->latest('mpa.created_at')
            ->take(6)
            ->get();

        // Phase Wise Drill Down Analytics data
        $phases = DB::table('ownermaster')
            ->whereNotNull('Phase')
            ->distinct()
            ->orderBy('Phase', 'asc')
            ->pluck('Phase');

        $selectedPhase = $request->input('phase', $phases->first() ?: 1);

        $villages = DB::table('ownermaster as o')
            ->join('villagemaster as v', 'o.VillageId', '=', 'v.VillageId')
            ->where('o.Phase', $selectedPhase)
            ->where('o.IsApproved', 1)
            ->where('o.IsPaid', 1)
            ->whereNotNull('v.plots')
            ->whereNotNull('v.phase')
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('flatmaster as f')
                    ->whereColumn('f.FlatId', 'o.FlatId');
            })
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))->from('registary as r');
                self::applyRegistryMatchCondition($query);
            })
            ->whereIn('o.OwnerId', function ($q) {
                $q->select(DB::raw('MIN(OwnerId)'))
                    ->from('ownermaster')
                    ->groupBy('FlatId');
            })
            ->when($blockMasterId, function ($q) use ($blockMasterId) {
                $q->where('o.BlockId', $blockMasterId);
            })
            ->select('v.VillageId', 'v.VillageName', 'v.map_pdf', DB::raw('count(distinct o.OwnerId) as total_beneficiaries'))
            ->groupBy('v.VillageId', 'v.VillageName', 'v.map_pdf')
            ->orderBy('v.VillageName', 'asc')
            ->get();

        $selectedVillageId = $request->input('village_id');
        if (!$selectedVillageId && $villages->isNotEmpty()) {
            $selectedVillageId = $villages->first()->VillageId;
        }
        $selectedVillageName = '';
        $selectedVillagePdf = '';
        $beneficiaries = [];
        $search = $request->input('search');

        if ($selectedVillageId) {
            $villageRecord = DB::table('villagemaster')->where('VillageId', $selectedVillageId)->first();
            $selectedVillageName = $villageRecord ? $villageRecord->VillageName : '';
            $selectedVillagePdf = $villageRecord ? $villageRecord->map_pdf : '';

            $query = DB::table('ownermaster as o')
                ->leftJoin('flatmaster as f', 'o.FlatId', '=', 'f.FlatId')
                ->leftJoin('districtmaster as d', 'f.DistrictId', '=', 'd.DistrictId')
                ->leftJoin('blockmaster as b', 'f.BlockId', '=', 'b.BlockId')
                ->leftJoin('villagemaster as v', 'f.VillageId', '=', 'v.VillageId')
                ->where('o.IsApproved', 1)
                ->where('o.IsPaid', 1)
                ->whereExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('villagemaster as v')
                        ->whereColumn('v.VillageId', 'o.VillageId')
                        ->whereNotNull('v.plots')
                        ->whereNotNull('v.phase');
                })
                ->whereExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('flatmaster as f')
                        ->whereColumn('f.FlatId', 'o.FlatId');
                })
                ->whereExists(function ($query) {
                    $query->select(DB::raw(1))->from('registary as r');
                    self::applyRegistryMatchCondition($query);
                })
                ->whereIn('o.OwnerId', function ($q) {
                    $q->select(DB::raw('MIN(OwnerId)'))
                        ->from('ownermaster')
                        ->groupBy('FlatId');
                })
                ->leftJoin('mmgay_possession_applications as ppa', 'o.OwnerId', '=', 'ppa.owner_id')
                ->where('o.Phase', $selectedPhase)
                ->where('o.VillageId', $selectedVillageId)
                ->when($blockMasterId, function ($q) use ($blockMasterId) {
                    $q->where('o.BlockId', $blockMasterId);
                });

            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('o.OwnerName', 'like', "%{$search}%")
                      ->orWhere('o.MobileNo', 'like', "%{$search}%")
                      ->orWhere('o.RegistrationNo', 'like', "%{$search}%");
                });
            }

            $beneficiaries = $query->select(
                'o.OwnerId',
                'o.OwnerName',
                'o.FatherHusbandName',
                'o.MobileNo',
                'o.RegistrationNo',
                'o.secure_id',
                'd.DistrictName',
                'b.BlockName',
                'v.VillageName',
                'f.FlatNo',
                DB::raw("COALESCE(ppa.physical_possession_status, 'Eligible for Physical Possession') as possession_status"),
                'ppa.application_number',
                'o.PPPId',
                'o.MemberId',
                'o.OwnerAddress'
            )
            ->paginate(50)
            ->withQueryString();

            $beneficiaries->through(function ($ben) {
                return $this->formatLocationDetails($ben);
            });
        }

        $activeMenu = 'dashboard';
        return view('mmgay.bdo.dashboard', compact(
            'bdo', 
            'stats', 
            'recentApplications', 
            'activeMenu',
            'phases',
            'selectedPhase',
            'villages',
            'selectedVillageId',
            'selectedVillageName',
            'selectedVillagePdf',
            'beneficiaries',
            'search'
        ));
    }

    /**
     * Show BDO Eligibility List of Applicants.
     */
    public function eligibilityList(Request $request)
    {
        $bdo = Auth::user();
        $blockMasterId = $bdo->block_id;

        $bypassApi = env('MMGAY_POSSESSION_BYPASS_API', app()->environment('local'));

        $query = DB::table('ownermaster as o')
            ->leftJoin('districtmaster as d', 'o.DistrictId', '=', 'd.DistrictId')
            ->leftJoin('blockmaster as b', 'o.BlockId', '=', 'b.BlockId')
            ->where('o.IsApproved', 1)
            ->where('o.IsPaid', 1)
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('villagemaster as v')
                    ->whereColumn('v.VillageId', 'o.VillageId')
                    ->whereNotNull('v.plots')
                    ->whereNotNull('v.phase');
            })
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('flatmaster as f')
                    ->whereColumn('f.FlatId', 'o.FlatId');
            })
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))->from('registary as r');
                self::applyRegistryMatchCondition($query);
            })
            ->whereIn('o.OwnerId', function ($q) {
                $q->select(DB::raw('MIN(OwnerId)'))
                    ->from('ownermaster')
                    ->groupBy('FlatId');
            })
            ->leftJoin('mmgay_possession_applications as ppa', function ($join) {
                $join->on('o.OwnerId', '=', 'ppa.owner_id');
            });

        if (!$request->has('all')) {
            $query->where(function($q) {
                $q->whereNull('ppa.id')
                  ->orWhereIn('ppa.physical_possession_status', ['Eligible for Physical Possession', 'Visit Scheduled']);
            });
        }

        if ($blockMasterId) {
            $query->where('o.BlockId', $blockMasterId);
        }

        // Search filter
        $search = $request->input('search');
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('o.OwnerName', 'like', "%{$search}%")
                  ->orWhere('o.MobileNo', 'like', "%{$search}%")
                  ->orWhere('o.RegistrationNo', 'like', "%{$search}%");
            });
        }

        $query->orderBy('d.DistrictName', 'asc')
            ->orderBy('b.BlockName', 'asc')
            ->orderBy('o.OwnerName', 'asc');

        $applications = $query->select(
            'o.OwnerId as id',
            'o.secure_id',
            'o.OwnerName as applicant_name',
            'o.FatherHusbandName as father_name',
            'o.MobileNo as mobile',
            'o.RegistrationNo as registration_no',
            'o.Phase as owner_phase',
            'd.DistrictName as district_name',
            'b.BlockName as block_name',
            'ppa.application_number',
            'ppa.created_at as app_created_at',
            DB::raw("COALESCE(ppa.physical_possession_status, 'Eligible for Physical Possession') as physical_possession_status")
        )->paginate(50)->withQueryString();

        $activeMenu = 'schedule_pending';
        return view('mmgay.bdo.eligibility', compact('applications', 'search', 'bdo', 'activeMenu'));
    }

    /**
     * Show BDO Schedule Form - Dynamically creates the application row on-demand if missing.
     */
    public function scheduleForm($secureId)
    {
        $bdo = Auth::user();

        // 1. Fetch the owner details by secure_id
        $owner = DB::table('ownermaster as o')
            ->leftJoin('flatmaster as f', 'o.FlatId', '=', 'f.FlatId')
            ->leftJoin('blockmaster as fb', 'f.BlockId', '=', 'fb.BlockId')
            ->leftJoin('villagemaster as fv', 'f.VillageId', '=', 'fv.VillageId')
            ->leftJoin('districtmaster as fd', 'f.DistrictId', '=', 'fd.DistrictId')
            ->where('o.secure_id', $secureId)
            ->select(
                'o.*',
                'f.FlatNo',
                'fb.BlockName as BlockName',
                'fv.VillageName as VillageName',
                'fd.DistrictName as DistrictName'
            )
            ->first();

        if (!$owner) {
            abort(404, 'Beneficiary record not found.');
        }

        if ($bdo->block_id && $owner->BlockId !== $bdo->block_id) {
            abort(403, 'Unauthorized access to beneficiary in another block.');
        }

        if ($check = $this->restrictBySiteDevelopment($owner)) {
            return $check;
        }

        if (!\App\Models\MmgayPossessionApplication::isWhitelistedForPossession($owner->RegistrationNo)) {
            abort(400, 'Physical Possession is only available for beneficiaries verified under HFA land registration.');
        }

        // 2. Find or dynamically create the physical possession application row
        $application = MmgayPossessionApplication::where('owner_id', $owner->OwnerId)
            ->first();

        if (!$application) {
            $application = \Illuminate\Support\Facades\Cache::lock('pp_create_mmgay_app_' . $owner->OwnerId, 15)->block(5, function () use ($owner) {
                // Double check inside lock to prevent race condition duplicates
                $app = MmgayPossessionApplication::where('owner_id', $owner->OwnerId)->first();
                if ($app) {
                    return $app;
                }

                // Find or create villager user in users table
                $user = User::where('mobile', $owner->MobileNo)
                    ->where('scheme', 'MMGAY')
                    ->first();

                if (!$user) {
                    $user = User::create([
                        'name' => $owner->OwnerName,
                        'mobile' => $owner->MobileNo,
                        'role' => 'villager',
                        'scheme' => 'MMGAY',
                        'Is_Active' => '1',
                        'Is_Deleted' => '0',
                        'district_id' => $owner->DistrictId,
                        'district_name' => $owner->DistrictName,
                        'block_id' => $owner->BlockId,
                        'block_name' => $owner->BlockName,
                    ]);

                    // Seed role type for this new user
                    $villagerRole = DB::table('roles')->where('slug', 'villager')->first();
                    if ($villagerRole) {
                        DB::table('role_types')->insert([
                            'user_id' => $user->id,
                            'role_id' => $villagerRole->id,
                            'Is_Active' => '1',
                            'Is_Deleted' => '0',
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }

                return MmgayPossessionApplication::create([
                    'user_id' => $user->id,
                    'owner_id' => $owner->OwnerId,
                    'ppp_id' => $owner->PPPId ?? null,
                    'member_id' => $owner->MemberId ?? null,
                    'flat_id' => $owner->FlatId ?? null,
                    'scheme' => 'MMGAY',
                    'application_number' => 'PP-MMGAY-' . now()->format('Y') . '-' . ($owner->RegistrationNo ?? rand(1000, 9999)),
                    'secure_id' => $owner->secure_id, // Match owner's unique random 32-character secure_id
                    'slip_id' => 'SLIP-MMGAY-' . uniqid(),
                    'district_id' => $owner->DistrictId,
                    'district_name' => $owner->DistrictName,
                    'block_id' => $owner->BlockId,
                    'block_name' => $owner->BlockName,
                    'mobile' => $owner->MobileNo,
                    'applicant_name' => $owner->OwnerName,
                    'father_name' => $owner->FatherHusbandName ?? '',
                    'address' => $owner->OwnerAddress ?? '',
                    'flat_cost' => 0,
                    'received_amount' => 0,
                    'balance_amount' => 0,
                    'physical_possession_status' => 'Eligible for Physical Possession',
                    'status' => 'pending',
                ]);
            });
        }

        if (in_array($application->physical_possession_status, ['Slot Selected', 'Verified', 'Rejected'])) {
            return redirect()->route('mmgay.bdo.possession-applications')->with('error', 'Cannot schedule or update schedule after slot is confirmed by citizen or verified.');
        }

        $activeMenu = 'schedule_pending';
        return view('mmgay.bdo.schedule', compact('application', 'owner', 'bdo', 'secureId', 'activeMenu'));
    }

    /**
     * Save BDO Schedule visits.
     */
    public function scheduleSave(Request $request, $secureId)
    {
        $bdo = Auth::user();

        $application = MmgayPossessionApplication::where('secure_id', $secureId)
            ->firstOrFail();

        if ($bdo->block_id && $application->block_id !== $bdo->block_id) {
            abort(403, 'Unauthorized.');
        }

        $owner = DB::table('ownermaster as o')
            ->leftJoin('villagemaster as v', 'o.VillageId', '=', 'v.VillageId')
            ->where('o.OwnerId', $application->owner_id)
            ->select('o.*', 'v.VillageName')
            ->first();

        if ($check = $this->restrictBySiteDevelopment($owner)) {
            return $check;
        }

        if (in_array($application->physical_possession_status, ['Slot Selected', 'Verified', 'Rejected'])) {
            return redirect()->route('mmgay.bdo.possession-applications')->with('error', 'Cannot schedule or update schedule after slot is confirmed.');
        }

        $request->validate([
            'slot_date_1' => 'required|date|after:today',
            'slot_time_1' => 'required|string',
            'slot_date_2' => 'required|date|after:today',
            'slot_time_2' => 'required|string',
            'slot_date_3' => 'required|date|after:today',
            'slot_time_3' => 'required|string',
            'visit_instructions' => 'nullable|string|max:1000',
        ]);

        $dateTime1 = Carbon::parse($request->slot_date_1 . ' ' . $request->slot_time_1);
        $dateTime2 = Carbon::parse($request->slot_date_2 . ' ' . $request->slot_time_2);
        $dateTime3 = Carbon::parse($request->slot_date_3 . ' ' . $request->slot_time_3);

        $now = now();
        $todayStr = $now->toDateString();
        $currentHour = $now->hour;

        foreach ([$dateTime1, $dateTime2, $dateTime3] as $idx => $dt) {
            $slotNum = $idx + 1;
            
            if ($dt->isPast()) {
                return back()->withErrors(["slot_time_{$slotNum}" => "Slot {$slotNum} time cannot be in the past."])->withInput();
            }
            
            if ($dt->toDateString() === $todayStr && $dt->hour <= $currentHour) {
                return back()->withErrors(["slot_time_{$slotNum}" => "Slot {$slotNum} time cannot be in the past."])->withInput();
            }
            
            if ($dt->hour < 9 || $dt->hour > 16) {
                return back()->withErrors(["slot_time_{$slotNum}" => "Slot {$slotNum} must be between 09:00 AM and 05:00 PM."])->withInput();
            }
        }

        if (
            ($dateTime1->toDateString() === $dateTime2->toDateString() && $dateTime1->format('H:i') === $dateTime2->format('H:i')) ||
            ($dateTime1->toDateString() === $dateTime3->toDateString() && $dateTime1->format('H:i') === $dateTime3->format('H:i')) ||
            ($dateTime2->toDateString() === $dateTime3->toDateString() && $dateTime2->format('H:i') === $dateTime3->format('H:i'))
        ) {
            return back()->withErrors(['slot_date_1' => 'You cannot select the same date and time for more than one slot.'])->withInput();
        }

        // Capacity slot check (max 10 people per 1-hour window per block)
        $blockId = $application->block_id;
        foreach ([$dateTime1, $dateTime2, $dateTime3] as $idx => $dt) {
            $slotStart = $dt->copy()->startOfHour();
            $slotEnd = $slotStart->copy()->addHour();

            $existingCount = DB::table('mmgay_possession_applications')
                ->where('block_id', $blockId)
                ->where('id', '!=', $application->id)
                ->where(function($q) use ($slotStart, $slotEnd) {
                    $q->where(function($sub) use ($slotStart, $slotEnd) {
                        $sub->whereIn('physical_possession_status', ['Visit Scheduled', 'Rejected'])
                            ->where(function($three) use ($slotStart, $slotEnd) {
                                $three->whereBetween('visit_slot_1', [$slotStart, $slotEnd])
                                      ->orWhereBetween('visit_slot_2', [$slotStart, $slotEnd])
                                      ->orWhereBetween('visit_slot_3', [$slotStart, $slotEnd]);
                            });
                    })
                    ->orWhere(function($sub) use ($slotStart, $slotEnd) {
                        $sub->whereIn('physical_possession_status', ['Slot Selected', 'Verified'])
                            ->whereBetween('citizen_visit_date', [$slotStart, $slotEnd]);
                    });
                })
                ->count();

            if ($existingCount >= 10) {
                $slotNum = $idx + 1;
                return back()->withErrors([
                    "slot_time_{$slotNum}" => "Slot {$slotNum} (" . $dt->format('d M Y, h:i A') . ") has {$existingCount} visits scheduled. Maximum 10 visits allowed per hour."
                ])->withInput();
            }
        }

        $oldStatus = $application->physical_possession_status;

        $application->update([
            'possession_date' => $request->slot_date_1,
            'meeting_slot' => $dateTime1->format('Y-m-d h:i A') . ' | ' . $dateTime2->format('Y-m-d h:i A') . ' | ' . $dateTime3->format('Y-m-d h:i A'),
            'citizen_visit_date' => $dateTime1,
            'visit_slot_1' => $dateTime1,
            'visit_slot_2' => $dateTime2,
            'visit_slot_3' => $dateTime3,
            'visit_instructions' => $request->visit_instructions,
            'status' => 'pending',
            'physical_possession_status' => 'Visit Scheduled',
        ]);

        MmgayPossessionStatusLog::create([
            'application_id' => $application->id,
            'asset_id' => $application->asset_id ?? 0,
            'old_status' => $oldStatus,
            'new_status' => 'Visit Scheduled',
            'remarks' => 'Visit scheduled by BDO. Offered slots: Slot 1: ' . $dateTime1->format('d M Y - h:i A') . ', Slot 2: ' . $dateTime2->format('d M Y - h:i A') . ', Slot 3: ' . $dateTime3->format('d M Y - h:i A'),
            'changed_by_type' => 'officer',
            'changed_by_id' => $bdo->id,
        ]);

        \App\Models\MmgayPossessionBdoStatus::create([
            'application_id' => $application->id,
            'application_number' => $application->application_number,
            'bdo_user_id' => $bdo->id,
            'bdo_name' => $bdo->name,
            'bdo_email' => $bdo->email,
            'bdo_mobile' => $bdo->mobile ?? null,
            'status' => 'Visit Scheduled',
            'remarks' => $request->visit_instructions ?? 'Visit scheduled by BDO.',
        ]);

        $smsService = app(\App\Services\LoginOtpSmsService::class);
        $smsConfig = config('otp-login.mmgay_possession_scheduled_sms');
        if ($smsConfig && !empty($application->mobile)) {
            $message = $smsConfig['message'];
            // Replace the first {#alp#} with the applicant's name
            $pos = strpos($message, '{#alp#}');
            if ($pos !== false) {
                $message = substr_replace($message, $application->applicant_name, $pos, strlen('{#alp#}'));
            }
            // Replace the second {#alp#} with the application number
            $pos = strpos($message, '{#alp#}');
            if ($pos !== false) {
                $message = substr_replace($message, $application->application_number, $pos, strlen('{#alp#}'));
            }

            $smsService->sendCustomMessage(
                $application->mobile,
                $message,
                $smsConfig['template_id'],
                'MMGAY Possession Schedule '.$application->application_number
            );
        }

        Log::info("MMGAY SMS Notification: Physical Possession slots scheduled for {$application->applicant_name} (Mobile: {$application->mobile}).");

        return redirect()->route('mmgay.bdo.eligibility-list')->with('success', 'Physical Possession visit has been successfully scheduled.');
    }

    /**
     * Show BDO Possession Applications.
     */
    public function applications(Request $request)
    {
        $bdo = Auth::user();
        $blockMasterId = $bdo->block_id;

        $query = MmgayPossessionApplication::query()
            ->join('ownermaster as o', 'mmgay_possession_applications.owner_id', '=', 'o.OwnerId')
            ->where('o.IsApproved', 1)
            ->where('o.IsPaid', 1)
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('villagemaster as v')
                    ->whereColumn('v.VillageId', 'o.VillageId')
                    ->whereNotNull('v.plots')
                    ->whereNotNull('v.phase');
            })
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('flatmaster as f')
                    ->whereColumn('f.FlatId', 'o.FlatId');
            })
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))->from('registary as r');
                self::applyRegistryMatchCondition($query);
            })
            ->whereIn('o.OwnerId', function ($q) {
                $q->select(DB::raw('MIN(OwnerId)'))
                    ->from('ownermaster')
                    ->groupBy('FlatId');
            })
            ->select('mmgay_possession_applications.*', 'o.Phase as owner_phase')
            ->where('mmgay_possession_applications.physical_possession_status', '!=', 'Eligible for Physical Possession');

        if ($blockMasterId) {
            $query->where('mmgay_possession_applications.block_id', $blockMasterId);
        }

        $status = $request->input('status');
        if ($status) {
            $query->where('mmgay_possession_applications.physical_possession_status', $status);
        }

        $search = $request->input('search');
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('mmgay_possession_applications.applicant_name', 'like', "%{$search}%")
                  ->orWhere('mmgay_possession_applications.mobile', 'like', "%{$search}%")
                  ->orWhere('mmgay_possession_applications.application_number', 'like', "%{$search}%");
            });
        }
        $applications = $query->latest('mmgay_possession_applications.created_at')->paginate(50)->withQueryString();

        $activeMenu = '';
        if ($status === 'Visit Scheduled') {
            $activeMenu = 'awaiting_citizen';
        } elseif ($status === 'Slot Selected') {
            $activeMenu = 'field_visit_pending';
        } elseif ($status === 'Site Verified') {
            $activeMenu = 'epossession_pending';
        } elseif ($status === 'Verified') {
            $activeMenu = 'verified';
        }

        return view('mmgay.bdo.applications', compact('applications', 'search', 'status', 'bdo', 'activeMenu'));
    }

    /**
     * Show BDO Verify Form.
     */
    public function verifyForm($secureId)
    {
        $bdo = Auth::user();

        $application = MmgayPossessionApplication::where('secure_id', $secureId)
            ->firstOrFail();

        if ($bdo->block_id && $application->block_id !== $bdo->block_id) {
            abort(403, 'Unauthorized.');
        }

        // Get owner details from ownermaster
        $owner = DB::table('ownermaster as o')
            ->leftJoin('flatmaster as f', 'o.FlatId', '=', 'f.FlatId')
            ->leftJoin('blockmaster as fb', 'f.BlockId', '=', 'fb.BlockId')
            ->leftJoin('villagemaster as fv', 'f.VillageId', '=', 'fv.VillageId')
            ->leftJoin('districtmaster as fd', 'f.DistrictId', '=', 'fd.DistrictId')
            ->where('o.OwnerId', $application->owner_id)
            ->select(
                'o.*',
                'f.FlatNo',
                'fb.BlockName as BlockName',
                'fv.VillageName as VillageName',
                'fd.DistrictName as DistrictName'
            )
            ->first();

        if ($check = $this->restrictBySiteDevelopment($owner)) {
            return $check;
        }

        $logs = MmgayPossessionStatusLog::where('application_id', $application->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $activeMenu = '';
        if ($application->physical_possession_status === 'Visit Scheduled') {
            $activeMenu = 'awaiting_citizen';
        } elseif ($application->physical_possession_status === 'Slot Selected') {
            $activeMenu = 'field_visit_pending';
        } elseif ($application->physical_possession_status === 'Site Verified') {
            $activeMenu = 'epossession_pending';
        } elseif ($application->physical_possession_status === 'Verified') {
            $activeMenu = 'verified';
        }

        return view('mmgay.bdo.verify', compact('application', 'owner', 'bdo', 'logs', 'activeMenu'));
    }

    public function verifySave(Request $request, $secureId)
    {
        $bdo = Auth::user();

        $application = MmgayPossessionApplication::where('secure_id', $secureId)
            ->firstOrFail();

        if ($bdo->block_id && $application->block_id !== $bdo->block_id) {
            abort(403, 'Unauthorized.');
        }

        $owner = DB::table('ownermaster as o')
            ->leftJoin('villagemaster as v', 'o.VillageId', '=', 'v.VillageId')
            ->where('o.OwnerId', $application->owner_id)
            ->select('o.*', 'v.VillageName')
            ->first();

        if ($check = $this->restrictBySiteDevelopment($owner)) {
            return $check;
        }

        $currentStatus = $application->physical_possession_status;

        if ($request->input('action') === 'reschedule') {
            $oldStatus = $application->physical_possession_status;

            // Capture the previous slot time before resetting
            $prevSlotInfo = "N/A";
            $visitDateStr = "N/A";
            if ($application->possession_date) {
                $dateFormatted = date('d M Y', strtotime($application->possession_date));
                $prevSlotInfo = $dateFormatted . " (" . ($application->meeting_slot ?? 'N/A') . ")";
                $visitDateStr = $dateFormatted;
            }

            // Send absent SMS
            $smsService = app(\App\Services\LoginOtpSmsService::class);
            $smsConfig = config('otp-login.mmgay_possession_absent_sms');
            if ($smsConfig && !empty($application->mobile)) {
                $message = $smsConfig['message'];
                // Replace the first {#alp#} with the applicant's name
                $pos = strpos($message, '{#alp#}');
                if ($pos !== false) {
                    $message = substr_replace($message, $application->applicant_name, $pos, strlen('{#alp#}'));
                }
                // Replace the second {#alp#} with the visit date
                $pos = strpos($message, '{#alp#}');
                if ($pos !== false) {
                    $message = substr_replace($message, $visitDateStr, $pos, strlen('{#alp#}'));
                }

                $smsService->sendCustomMessage(
                    $application->mobile,
                    $message,
                    $smsConfig['template_id'],
                    'MMGAY Possession Absent Reset '.$application->application_number
                );
            }

            $application->physical_possession_status = 'Eligible for Physical Possession';
            $application->possession_date = null;
            $application->meeting_slot = null;
            $application->citizen_visit_date = null;
            $application->visit_slot_1 = null;
            $application->visit_slot_2 = null;
            $application->visit_slot_3 = null;
            $application->visit_instructions = null;
            $application->save();

            MmgayPossessionStatusLog::create([
                'application_id' => $application->id,
                'asset_id' => $application->asset_id ?? 0,
                'old_status' => $oldStatus,
                'new_status' => 'Eligible for Physical Possession',
                'remarks' => "Applicant was absent / did not attend the scheduled visit slot: {$prevSlotInfo}. Visit slot has been reset for rescheduling by BDPO.",
                'changed_by_type' => 'officer',
                'changed_by_id' => $bdo->id,
            ]);

            return redirect()->route('mmgay.bdo.dashboard')->with('success', 'Visit slot reset successfully. You can now schedule a new visit from the dashboard.');
        }

        if ($currentStatus === 'Slot Selected') {
            // Stage 1: Coordinates and Plot image capture
            $request->validate([
                'remarks' => 'required|string|max:1000',
                'latitude' => 'required|string',
                'longitude' => 'required|string',
                'plot_image' => 'required|image|mimes:jpeg,jpg,png|max:500',
            ], [
                'remarks.required' => 'Please provide verification remarks/comments.',
                'latitude.required' => 'GPS Latitude is required. Please capture location.',
                'longitude.required' => 'GPS Longitude is required. Please capture location.',
                'plot_image.required' => 'Plot site photo with applicant is required.',
                'plot_image.max' => 'The plot site photo must not exceed 500 KB.',
            ]);

            if ($request->hasFile('plot_image')) {
                $plotImage = $request->file('plot_image');
                $extension = strtolower($plotImage->getClientOriginalExtension() ?: $plotImage->extension() ?: 'bin');
                $plotImageName = 'plot_' . $application->id . '_' . now()->format('YmdHis') . '_' . \Illuminate\Support\Str::uuid() . '.' . $extension;
                $owner = DB::table('ownermaster')->where('OwnerId', $application->owner_id)->first();
                $memberId = $owner ? trim($owner->MemberId) : '';
                $memberFolder = $memberId ? preg_replace('/[^A-Za-z0-9_-]/', '', $memberId) : 'member_' . $application->id;
                $plotImagePath = $plotImage->storeAs('mmgay-possession/' . $memberFolder . '/plot_images', $plotImageName, 'public');
                $application->plot_image = $plotImagePath;
            }

            $application->latitude = $request->latitude;
            $application->longitude = $request->longitude;
            $application->image_capture_datetime = now();
            $application->remarks = $request->input('remarks');
            $application->physical_possession_status = 'Site Verified';
            $application->save();

            MmgayPossessionStatusLog::create([
                'application_id' => $application->id,
                'asset_id' => $application->asset_id ?? 0,
                'old_status' => $currentStatus,
                'new_status' => 'Site Verified',
                'remarks' => 'Site verification details (GPS coordinates and site photo) submitted by BDO: ' . $request->remarks,
                'changed_by_type' => 'officer',
                'changed_by_id' => $bdo->id,
            ]);

            \App\Models\MmgayPossessionBdoStatus::create([
                'application_id' => $application->id,
                'application_number' => $application->application_number,
                'bdo_user_id' => $bdo->id,
                'bdo_name' => $bdo->name,
                'bdo_email' => $bdo->email,
                'bdo_mobile' => $bdo->mobile ?? null,
                'status' => 'Site Verified',
                'remarks' => $request->remarks,
            ]);

            return redirect()->route('mmgay.bdo.verify-form', $application->secure_id)->with('success', 'Site coordinates captured successfully. Now proceed to E-Possession step.');

        } elseif ($currentStatus === 'Site Verified') {
            // Stage 2: Signed report upload & BDO Official Document (PDF only)
            $request->validate([
                'site_engineer_file' => 'required|file|mimes:pdf|max:500',
                'possession_certificate' => 'required|file|mimes:pdf|max:500',
            ], [
                'site_engineer_file.required' => 'BDO signed report (PDF) is required.',
                'site_engineer_file.mimes' => 'The signed report must be a PDF file.',
                'site_engineer_file.max' => 'The signed report must not exceed 500 KB.',
                'possession_certificate.required' => 'Final Possession Letter (PDF) is required.',
                'possession_certificate.mimes' => 'The Final Possession Letter must be a PDF file.',
                'possession_certificate.max' => 'The Final Possession Letter must not exceed 500 KB.',
            ]);

            if ($request->hasFile('site_engineer_file')) {
                $siteFile = $request->file('site_engineer_file');
                $extension = strtolower($siteFile->getClientOriginalExtension() ?: $siteFile->extension() ?: 'bin');
                $siteFileName = 'bdo_verify_' . $application->id . '_' . now()->format('YmdHis') . '_' . \Illuminate\Support\Str::uuid() . '.' . $extension;
                $owner = DB::table('ownermaster')->where('OwnerId', $application->owner_id)->first();
                $memberId = $owner ? trim($owner->MemberId) : '';
                $memberFolder = $memberId ? preg_replace('/[^A-Za-z0-9_-]/', '', $memberId) : 'member_' . $application->id;
                $siteFilePath = $siteFile->storeAs('mmgay-possession/' . $memberFolder . '/bdo_verify', $siteFileName, 'public');
                $application->site_engineer_file = $siteFilePath;
            }

            if ($request->hasFile('possession_certificate')) {
                $certFile = $request->file('possession_certificate');
                $extension = strtolower($certFile->getClientOriginalExtension() ?: $certFile->extension() ?: 'bin');
                $certFileName = 'bdo_cert_' . $application->id . '_' . now()->format('YmdHis') . '_' . \Illuminate\Support\Str::uuid() . '.' . $extension;
                $owner = DB::table('ownermaster')->where('OwnerId', $application->owner_id)->first();
                $memberId = $owner ? trim($owner->MemberId) : '';
                $memberFolder = $memberId ? preg_replace('/[^A-Za-z0-9_-]/', '', $memberId) : 'member_' . $application->id;
                $certFilePath = $certFile->storeAs('mmgay-possession/' . $memberFolder . '/bdo_certs', $certFileName, 'public');
                $application->possession_certificate = $certFilePath;
            }

            $oldStatus = $application->physical_possession_status;

            $application->update([
                'physical_possession_status' => 'Verified',
                'status' => 'approved',
                'verified_by' => $bdo->id,
                'verified_at' => now(),
            ]);

            MmgayPossessionStatusLog::create([
                'application_id' => $application->id,
                'asset_id' => $application->asset_id ?? 0,
                'old_status' => $oldStatus,
                'new_status' => 'Verified',
                'remarks' => 'Physical Possession verified and completed by BDO Officer.',
                'changed_by_type' => 'officer',
                'changed_by_id' => $bdo->id,
            ]);

            \App\Models\MmgayPossessionBdoStatus::create([
                'application_id' => $application->id,
                'application_number' => $application->application_number,
                'bdo_user_id' => $bdo->id,
                'bdo_name' => $bdo->name,
                'bdo_email' => $bdo->email,
                'bdo_mobile' => $bdo->mobile ?? null,
                'status' => 'Verified',
                'remarks' => 'Physical Possession verified and completed by BDO Officer.',
            ]);

            return redirect()->route('mmgay.bdo.dashboard')->with('success', 'Application verified and approved successfully.');
        } else {
            return redirect()->back()->with('error', 'Stage 2 verification is only allowed after Site Coordinates are verified.');
        }
    }

    /**
     * Download or view the blank/template Final MMGAY Possession Letter PDF.
     */
    public function downloadLetterTemplate(Request $request)
    {
        $filePath = public_path('docs/MMGAY-letter.pdf');
        if (!file_exists($filePath)) {
            $filePath = public_path('MMGAY-letter.pdf');
        }
        if (!file_exists($filePath)) {
            abort(404, 'MMGAY Possession Letter template not found.');
        }

        if ($request->has('inline') || $request->query('inline')) {
            return response()->file($filePath, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="MMGAY-letter.pdf"',
            ]);
        }

        return response()->download($filePath, 'MMGAY-letter.pdf');
    }

    /**
     * Download Prefilled BDO/Citizen Possession Report PDF.
     */
    public function downloadCertificate(Request $request, $secureId)
    {
        $user = Auth::user();

        $application = MmgayPossessionApplication::where('secure_id', $secureId)
            ->firstOrFail();

        if ($user) {
            if ($user->role === 'villager' || $user->hasRole('villager')) {
                if ($application->user_id !== $user->id) {
                    abort(403, 'Unauthorized.');
                }
            } else {
                if ($user->block_id && $application->block_id !== $user->block_id) {
                    abort(403, 'Unauthorized.');
                }
            }
        }

        // Get owner details from ownermaster
        $owner = DB::table('ownermaster as o')
            ->leftJoin('flatmaster as f', 'o.FlatId', '=', 'f.FlatId')
            ->leftJoin('blockmaster as b', 'f.BlockId', '=', 'b.BlockId')
            ->leftJoin('villagemaster as v', 'f.VillageId', '=', 'v.VillageId')
            ->leftJoin('districtmaster as d', 'f.DistrictId', '=', 'd.DistrictId')
            ->where('o.OwnerId', $application->owner_id)
            ->select('o.*', 'b.BlockName', 'v.VillageName', 'd.DistrictName', 'f.FlatNo')
            ->first();

        $owner = $this->formatLocationDetails($owner);

        if (!$owner) {
            abort(404, 'Owner details not found.');
        }

        $bdoName = '—';
        if ($application->verified_by) {
            $verifyingUser = User::find($application->verified_by);
            if ($verifyingUser) {
                $bdoName = $verifyingUser->name;
            }
        }

        $pdfData = [
            'application' => $application,
            'owner' => $owner,
            'bdoName' => $bdoName,
            'verified_at' => $application->verified_at ? $application->verified_at->format('d M Y, h:i A') : '—',
        ];

        $pdf = Pdf::loadView('mmgay.bdo.pdf.prefilled-form', $pdfData)
            ->setPaper('a4');

        $safeAppNo = str_replace(['/', '\\'], '-', $application->application_number);

        if ($request->has('inline')) {
            return $pdf->stream('Possession-Report-MMGAY-'.$safeAppNo.'.pdf');
        }

        return $pdf->download('Possession-Report-MMGAY-'.$safeAppNo.'.pdf');
    }

    /**
     * AJAX slot capacity check.
     */
    public function getSlotCapacityCheck(Request $request)
    {
        $request->validate([
            'date' => 'required|date_format:Y-m-d',
            'exclude_id' => 'nullable|integer',
        ]);

        $date = $request->input('date');
        $excludeId = $request->input('exclude_id', 0);
        $bdo = Auth::user();
        
        $blockId = $bdo->block_id;
        if (!$blockId) {
            return response()->json(['success' => false, 'message' => 'BDO block not defined.']);
        }

        $counts = [];
        for ($hour = 9; $hour <= 16; $hour++) {
            $slotStart = Carbon::parse($date . ' ' . sprintf('%02d:00:00', $hour));
            $slotEnd = $slotStart->copy()->addHour();
            
            $count = DB::table('mmgay_possession_applications')
                ->where('block_id', $blockId)
                ->where('id', '!=', $excludeId)
                ->where(function($q) use ($slotStart, $slotEnd) {
                    $q->where(function($sub) use ($slotStart, $slotEnd) {
                        $sub->whereIn('physical_possession_status', ['Visit Scheduled', 'Rejected'])
                            ->where(function($three) use ($slotStart, $slotEnd) {
                                $three->whereBetween('visit_slot_1', [$slotStart, $slotEnd])
                                      ->orWhereBetween('visit_slot_2', [$slotStart, $slotEnd])
                                      ->orWhereBetween('visit_slot_3', [$slotStart, $slotEnd]);
                            });
                    })
                    ->orWhere(function($sub) use ($slotStart, $slotEnd) {
                        $sub->whereIn('physical_possession_status', ['Slot Selected', 'Verified'])
                            ->whereBetween('citizen_visit_date', [$slotStart, $slotEnd]);
                    });
                })
                ->count();
            
            $counts[$hour] = $count;
        }

        return response()->json([
            'success' => true,
            'counts' => $counts
        ]);
    }

    /**
     * Show Citizen Submission Form to select visit slot.
     */
    public function submitPossessionForm()
    {
        $user = Auth::user();

        $application = MmgayPossessionApplication::where('user_id', $user->id)
            ->whereIn('physical_possession_status', ['Visit Scheduled', 'Rejected'])
            ->latest()
            ->first();

        if (!$application) {
            return redirect()->route('mmgav.villager.dashboard')->with('error', 'No active scheduled visit found for your application.');
        }

        $owner = DB::table('ownermaster')->where('OwnerId', $application->owner_id)->first();
        if (!$owner || !\App\Models\MmgayPossessionApplication::isWhitelistedForPossession($owner->RegistrationNo)) {
            return redirect()->route('mmgav.villager.dashboard')->with('error', 'Physical Possession is only available for verified HFA land registration entries.');
        }

        $logs = MmgayPossessionStatusLog::where('application_id', $application->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('mmgay.citizen.submit-possession', compact('application', 'user', 'logs'));
    }

    /**
     * Save Citizen Slot selection.
     */
    public function submitPossession(Request $request)
    {
        $user = Auth::user();

        $application = MmgayPossessionApplication::where('user_id', $user->id)
            ->whereIn('physical_possession_status', ['Visit Scheduled', 'Rejected'])
            ->latest()
            ->first();

        if (!$application) {
            return redirect()->route('mmgav.villager.dashboard')->with('error', 'No active scheduled visit found for your application.');
        }

        $owner = DB::table('ownermaster')->where('OwnerId', $application->owner_id)->first();
        if (!$owner || !\App\Models\MmgayPossessionApplication::isWhitelistedForPossession($owner->RegistrationNo)) {
            return redirect()->route('mmgav.villager.dashboard')->with('error', 'Physical Possession is only available for verified HFA land registration entries.');
        }

        $request->validate([
            'selected_slot' => 'required|string',
        ], [
            'selected_slot.required' => 'Please select the scheduled meeting slot.',
        ]);

        $oldStatus = $application->physical_possession_status;
        $selectedSlot = trim((string) $request->input('selected_slot'));

        $offeredSlots = array_values(array_filter([
            $application->visit_slot_1,
            $application->visit_slot_2,
            $application->visit_slot_3,
        ]));
        if (!empty($offeredSlots)) {
            $normalizedSelected = preg_replace('/\s+/', ' ', $selectedSlot);
            $matchedOffered = collect($offeredSlots)->contains(function ($slot) use ($normalizedSelected) {
                return preg_replace('/\s+/', ' ', trim((string) $slot)) === $normalizedSelected;
            });
            if (!$matchedOffered) {
                return redirect()->back()->with('error', 'Invalid slot selected. Please choose one of the scheduled visit slots.');
            }
        }

        try {
            $dateTime = Carbon::parse($selectedSlot);
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Invalid slot date/time format. Please select a valid scheduled slot.');
        }

        $application->update([
            'meeting_slot' => $selectedSlot,
            'citizen_visit_date' => $dateTime,
            'possession_date' => $dateTime->toDateString(),
            'physical_possession_status' => 'Slot Selected',
        ]);

        MmgayPossessionStatusLog::create([
            'application_id' => $application->id,
            'asset_id' => $application->asset_id ?? 0,
            'old_status' => $oldStatus,
            'new_status' => 'Slot Selected',
            'remarks' => 'Visit slot selected by Citizen: ' . $dateTime->format('d M Y - h:i A'),
            'changed_by_type' => 'user',
            'changed_by_id' => $user->id,
        ]);

        return redirect()->route('mmgav.villager.dashboard')->with('success', 'You have successfully selected the visit slot: ' . $dateTime->format('d M Y - h:i A') . ' and submitted your request.');
    }

    /**
     * Download Citizen/Villager Physical Possession Appointment Slip PDF.
     */
    public function downloadSlip(Request $request)
    {
        $user = Auth::user();

        $application = MmgayPossessionApplication::where('user_id', $user->id)
            ->whereIn('physical_possession_status', ['Slot Selected', 'Site Verified', 'Verified'])
            ->latest()
            ->firstOrFail();

        // Get owner details from ownermaster
        $owner = DB::table('ownermaster as o')
            ->leftJoin('flatmaster as f', 'o.FlatId', '=', 'f.FlatId')
            ->leftJoin('blockmaster as b', 'f.BlockId', '=', 'b.BlockId')
            ->leftJoin('villagemaster as v', 'f.VillageId', '=', 'v.VillageId')
            ->leftJoin('districtmaster as d', 'f.DistrictId', '=', 'd.DistrictId')
            ->where('o.OwnerId', $application->owner_id)
            ->select('o.*', 'b.BlockName', 'v.VillageName', 'd.DistrictName', 'f.FlatNo')
            ->first();

        $owner = $this->formatLocationDetails($owner);

        if (!$owner) {
            abort(404, 'Owner details not found.');
        }

        $pdfData = [
            'application' => $application,
            'owner' => $owner,
        ];

        $pdf = Pdf::loadView('mmgay.citizen.pdf.appointment-slip', $pdfData)
            ->setPaper('a4');

        $safeAppNo = str_replace(['/', '\\'], '-', $application->application_number);

        return $pdf->download('Possession-Slip-MMGAY-'.$safeAppNo.'.pdf');
    }

    public function phaseReport(Request $request)
    {
        $bdo = Auth::user();
        $blockMasterId = $bdo->block_id;

        // Fetch distinct phases
        $phases = DB::table('ownermaster')
            ->whereNotNull('Phase')
            ->distinct()
            ->orderBy('Phase', 'asc')
            ->pluck('Phase');

        $selectedPhase = $request->input('phase', $phases->first() ?: 1);

        // Fetch villages having entries in this phase
        $villages = DB::table('ownermaster as o')
            ->join('villagemaster as v', 'o.VillageId', '=', 'v.VillageId')
            ->where('o.Phase', $selectedPhase)
            ->where('o.IsApproved', 1)
            ->where('o.IsPaid', 1)
            ->whereNotNull('v.plots')
            ->whereNotNull('v.phase')
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('flatmaster as f')
                    ->whereColumn('f.FlatId', 'o.FlatId');
            })
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))->from('registary as r');
                self::applyRegistryMatchCondition($query);
            })
            ->when($blockMasterId, function ($q) use ($blockMasterId) {
                $q->where('o.BlockId', $blockMasterId);
            })
            ->select('v.VillageId', 'v.VillageName', 'v.map_pdf', DB::raw('count(distinct o.OwnerId) as total_beneficiaries'))
            ->groupBy('v.VillageId', 'v.VillageName', 'v.map_pdf')
            ->orderBy('v.VillageName', 'asc')
            ->get();

        $selectedVillageId = $request->input('village_id');
        if (!$selectedVillageId && $villages->isNotEmpty()) {
            $selectedVillageId = $villages->first()->VillageId;
        }
        $selectedVillageName = '';
        $selectedVillagePdf = '';
        $beneficiaries = [];
        $search = $request->input('search');

        if ($selectedVillageId) {
            $villageRecord = DB::table('villagemaster')->where('VillageId', $selectedVillageId)->first();
            $selectedVillageName = $villageRecord ? $villageRecord->VillageName : '';
            $selectedVillagePdf = $villageRecord ? $villageRecord->map_pdf : '';

            $query = DB::table('ownermaster as o')
                ->leftJoin('districtmaster as d', 'o.DistrictId', '=', 'd.DistrictId')
                ->leftJoin('blockmaster as b', 'o.BlockId', '=', 'b.BlockId')
                ->leftJoin('villagemaster as v', 'o.VillageId', '=', 'v.VillageId')
                ->leftJoin('flatmaster as f', 'o.FlatId', '=', 'f.FlatId')
                ->where('o.IsApproved', 1)
                ->where('o.IsPaid', 1)
                ->whereExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('villagemaster as v')
                        ->whereColumn('v.VillageId', 'o.VillageId')
                        ->whereNotNull('v.plots')
                        ->whereNotNull('v.phase');
                })
                ->whereExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('flatmaster as f')
                        ->whereColumn('f.FlatId', 'o.FlatId');
                })
                ->whereExists(function ($query) {
                    $query->select(DB::raw(1))->from('registary as r');
                    self::applyRegistryMatchCondition($query);
                })
                ->whereIn('o.OwnerId', function ($q) {
                    $q->select(DB::raw('MIN(OwnerId)'))
                        ->from('ownermaster')
                        ->groupBy('FlatId');
                })
                ->leftJoin('mmgay_possession_applications as ppa', 'o.OwnerId', '=', 'ppa.owner_id')
                ->where('o.Phase', $selectedPhase)
                ->where('o.VillageId', $selectedVillageId)
                ->when($blockMasterId, function ($q) use ($blockMasterId) {
                    $q->where('o.BlockId', $blockMasterId);
                });

            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('o.OwnerName', 'like', "%{$search}%")
                      ->orWhere('o.MobileNo', 'like', "%{$search}%")
                      ->orWhere('o.RegistrationNo', 'like', "%{$search}%");
                });
            }

            $beneficiaries = $query->select(
                'o.OwnerId',
                'o.OwnerName',
                'o.FatherHusbandName',
                'o.MobileNo',
                'o.RegistrationNo',
                'o.secure_id',
                'd.DistrictName',
                'b.BlockName',
                'v.VillageName',
                'f.FlatNo',
                DB::raw("COALESCE(ppa.physical_possession_status, 'Eligible for Physical Possession') as possession_status"),
                'ppa.application_number',
                'o.PPPId',
                'o.MemberId',
                'o.OwnerAddress'
            )
            ->orderBy('o.OwnerName', 'asc')
            ->paginate(10)
            ->withQueryString();

            $beneficiaries->through(function ($ben) {
                return $this->formatLocationDetails($ben);
            });
        }

        $activeMenu = 'phase_report';
        return view('mmgay.bdo.phase_report', compact(
            'bdo',
            'phases',
            'selectedPhase',
            'villages',
            'selectedVillageId',
            'selectedVillageName',
            'selectedVillagePdf',
            'beneficiaries',
            'search',
            'activeMenu'
        ));
    }

    /**
     * Display BDO Villages Report.
     */
    public function villagesReport(Request $request)
    {
        $bdo = Auth::user();
        $blockMasterId = $bdo->block_id;

        if (!$blockMasterId) {
            abort(400, 'BDO block not defined.');
        }

        $selectedPhase = $request->input('phase');

        // Fetch Block Name
        $block = DB::table('blockmaster')->where('BlockId', $blockMasterId)->first();
        $blockName = $block->BlockName ?? 'Haryana';

        // Fetch distinct phases
        $phases = DB::table('ownermaster')
            ->whereNotNull('Phase')
            ->distinct()
            ->orderBy('Phase', 'asc')
            ->pluck('Phase');

        // Fetch villages having allotted flats under this BDO block with physical possession eligibility
        $villagesQuery = DB::table('ownermaster as o')
            ->join('villagemaster as v', 'o.VillageId', '=', 'v.VillageId')
            ->whereNotNull('v.plots')
            ->whereNotNull('v.phase')
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('flatmaster as f')
                    ->whereColumn('f.FlatId', 'o.FlatId');
            })
            ->whereIn('o.OwnerId', function ($q) {
                $q->select(DB::raw('MIN(OwnerId)'))
                    ->from('ownermaster')
                    ->groupBy('FlatId');
            })
            ->when($blockMasterId, function ($q) use ($blockMasterId) {
                $q->where('o.BlockId', $blockMasterId);
            });

        if ($selectedPhase) {
            $villagesQuery->where('o.Phase', $selectedPhase);
        }

        $villages = $villagesQuery->select(
            'v.VillageId',
            'v.VillageName',
            'v.map_pdf',
            DB::raw("COUNT(DISTINCT o.OwnerId) as total_beneficiaries"),
            DB::raw("COUNT(CASE WHEN o.IsApproved = 1 AND o.IsPaid = 1 AND o.IsRejected = 0 AND o.IsAllotmentCancelled = 0 THEN 1 END) as approved_paid"),
            DB::raw("COUNT(CASE WHEN o.IsApproved = 1 AND o.IsPaid = 1 AND o.IsRejected = 0 AND o.IsAllotmentCancelled = 0 AND " . self::getRegistryMatchRawSql('o', 'r') . " THEN 1 END) as approved_paid_matched"),
            DB::raw("COUNT(CASE WHEN o.IsApproved = 1 AND o.IsPaid = 1 AND o.IsRejected = 0 AND o.IsAllotmentCancelled = 0 AND NOT (" . self::getRegistryMatchRawSql('o', 'r') . ") THEN 1 END) as approved_paid_pending"),
            DB::raw("COUNT(CASE WHEN o.IsApproved = 1 AND o.IsPaid = 0 AND o.IsRejected = 0 AND o.IsAllotmentCancelled = 0 THEN 1 END) as approved_unpaid"),
            DB::raw("COUNT(CASE WHEN o.IsApproved = 0 AND o.IsPaid = 0 AND o.IsRejected = 0 AND o.IsAllotmentCancelled = 0 THEN 1 END) as yet_to_be_done"),
            DB::raw("COUNT(CASE WHEN o.IsRejected = 1 AND o.IsAllotmentCancelled = 0 THEN 1 END) as rejected"),
            DB::raw("COUNT(CASE WHEN o.IsAllotmentCancelled = 1 THEN 1 END) as cancelled")
        )
        ->groupBy('v.VillageId', 'v.VillageName', 'v.map_pdf')
        ->orderBy('v.VillageName', 'asc')
        ->get();

        $activeMenu = 'villages_report';
        return view('mmgay.bdo.villages_report', compact(
            'bdo',
            'blockName',
            'phases',
            'selectedPhase',
            'villages',
            'activeMenu'
        ));
    }

    public function siteDevelopmentForm(Request $request)
    {
        $bdo = Auth::user();
        $blockMasterId = $bdo->block_id;

        // Fetch distinct phases
        $phases = DB::table('ownermaster')
            ->whereNotNull('Phase')
            ->distinct()
            ->orderBy('Phase', 'asc')
            ->pluck('Phase');

        $selectedPhase = $request->input('phase');
        if (!$selectedPhase && $phases->isNotEmpty()) {
            $selectedPhase = $phases->first();
        }

        // Fetch villages having entries in this phase under BDO's block
        $villages = DB::table('ownermaster as o')
            ->join('villagemaster as v', 'o.VillageId', '=', 'v.VillageId')
            ->where('o.Phase', $selectedPhase)
            ->where('o.BlockId', $blockMasterId)
            ->where('o.IsApproved', 1)
            ->where('o.IsPaid', 1)
            ->whereNotNull('v.plots')
            ->whereNotNull('v.phase')
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('flatmaster as f')
                    ->whereColumn('f.FlatId', 'o.FlatId');
            })
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))->from('registary as r');
                self::applyRegistryMatchCondition($query);
            })
            ->select('v.VillageId as VillageId', 'v.VillageName as VillageName', 'v.map_pdf as map_pdf')
            ->groupBy('v.VillageId', 'v.VillageName', 'v.map_pdf')
            ->orderBy('v.VillageName', 'asc')
            ->get();

        $selectedVillageId = $request->input('village_id');
        
        // Validate if selected village has entries in this phase
        $isValidVillageForPhase = $selectedVillageId && $villages->contains('VillageId', $selectedVillageId);

        if (!$isValidVillageForPhase) {
            if ($villages->isNotEmpty()) {
                $selectedVillageId = $villages->first()->VillageId;
            } else {
                $selectedVillageId = null;
            }
        }

        $selectedVillageName = '';
        $selectedVillagePdf = '';
        $siteDev = null;
        $photos = collect();
        $logs = collect();

        if ($selectedVillageId) {
            $villageRecord = DB::table('villagemaster')->where('VillageId', $selectedVillageId)->first();
            $selectedVillageName = $villageRecord ? $villageRecord->VillageName : '';
            $selectedVillagePdf = $villageRecord ? $villageRecord->map_pdf : '';

            $siteDev = \App\Models\MmgaySiteDevelopment::where('block_id', $blockMasterId)
                ->where('village_id', $selectedVillageId)
                ->where('phase', $selectedPhase)
                ->first();

            if ($siteDev) {
                $photos = $siteDev->photos;
                $logs = $siteDev->logs;
            }
        }

        $activeMenu = 'site_development';

        return view('mmgay.bdo.site_development', compact(
            'bdo',
            'villages',
            'phases',
            'selectedPhase',
            'selectedVillageId',
            'selectedVillageName',
            'selectedVillagePdf',
            'siteDev',
            'photos',
            'logs',
            'activeMenu'
        ));
    }

    public function siteDevelopmentSave(Request $request)
    {
        $bdo = Auth::user();
        $blockMasterId = $bdo->block_id;

        $villageId = $request->input('village_id');
        $phase = $request->input('phase');

        $siteDevExists = \App\Models\MmgaySiteDevelopment::where('block_id', $blockMasterId)
            ->where('village_id', $villageId)
            ->where('phase', $phase)
            ->first();

        $request->validate([
            'village_id' => 'required|integer',
            'phase' => 'required|string',
            'road_status' => 'required|string',
            'water_status' => 'required|string',
            'electricity_status' => 'required|string',
            'sewerage_status' => 'required|string',
            'remarks' => 'required|string',
            'road_photo' => ($siteDevExists && $siteDevExists->road_photo) ? 'nullable|image|mimes:jpg,jpeg,png|max:500' : 'required|image|mimes:jpg,jpeg,png|max:500',
            'water_photo' => ($siteDevExists && $siteDevExists->water_photo) ? 'nullable|image|mimes:jpg,jpeg,png|max:500' : 'required|image|mimes:jpg,jpeg,png|max:500',
            'electricity_photo' => ($siteDevExists && $siteDevExists->electricity_photo) ? 'nullable|image|mimes:jpg,jpeg,png|max:500' : 'required|image|mimes:jpg,jpeg,png|max:500',
            'sewerage_photo' => ($siteDevExists && $siteDevExists->sewerage_photo) ? 'nullable|image|mimes:jpg,jpeg,png|max:500' : 'required|image|mimes:jpg,jpeg,png|max:500',
        ]);

        // Verify if the village belongs to the BDO block and retrieve name
        $villageRecord = DB::table('villagemaster')
            ->where('VillageId', $villageId)
            ->where('BlockId', $blockMasterId)
            ->first();

        if (!$villageRecord) {
            return redirect()->back()->with('error', 'Unauthorized access to a village outside your block.');
        }

        $selectedVillageName = $villageRecord->VillageName;

        $districtId = $bdo->district_id;
        if (!$districtId && $blockMasterId) {
            $blockRecord = DB::table('blockmaster')->where('BlockId', $blockMasterId)->first();
            $districtId = $blockRecord ? $blockRecord->DistrictId : null;
        }

        $updateData = [
            'district_id' => $districtId,
            'block_id' => $blockMasterId,
            'village_id' => $villageId,
            'phase' => $phase,
            'road_status' => $request->input('road_status'),
            'water_status' => $request->input('water_status'),
            'electricity_status' => $request->input('electricity_status'),
            'sewerage_status' => $request->input('sewerage_status'),
            'remarks' => $request->input('remarks'),
            'updated_by' => $bdo->id,
        ];

        // Handle uploaded category photos using Laravel Storage public disk
        foreach (['road_photo', 'water_photo', 'electricity_photo', 'sewerage_photo'] as $field) {
            if ($request->hasFile($field)) {
                $file = $request->file($field);
                if ($file->isValid()) {
                    $districtSegment = $districtId ? 'district_' . $districtId : 'district_0';
                    $blockSegment = $blockMasterId ? 'block_' . $blockMasterId : 'block_0';
                    $sluggedVillageName = \Illuminate\Support\Str::slug($selectedVillageName);
                    $villageFolder = ($sluggedVillageName !== '' ? $sluggedVillageName : 'village') . '_' . $villageId;
                    $phaseSegment = preg_replace('/[^A-Za-z0-9_-]/', '', (string) $phase) ?: '0';
                    $folderPath = "site_developments/{$districtSegment}/{$blockSegment}/{$villageFolder}/phase_{$phaseSegment}";

                    $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'bin');
                    $fileName = 'site_' . $field . '_v' . $villageId . '_p' . $phaseSegment . '_' . now()->format('YmdHis') . '_' . \Illuminate\Support\Str::uuid() . '.' . $extension;

                    // Saves to: storage/app/public/site_developments/district_{id}/block_{id}/{village-slug}_{villageId}/phase_{phase}/{filename}
                    $storedPath = $file->storeAs($folderPath, $fileName, 'public');
                    $updateData[$field] = $storedPath;
                }
            }
        }

        // Update or create site development record
        $siteDev = \App\Models\MmgaySiteDevelopment::updateOrCreate(
            [
                'district_id' => $districtId,
                'block_id' => $blockMasterId,
                'village_id' => $villageId,
                'phase' => $phase,
            ],
            $updateData
        );

        // Record the submission in audit log trail
        \App\Models\MmgaySiteDevelopmentLog::create([
            'site_development_id' => $siteDev->id,
            'district_id' => $districtId,
            'block_id' => $blockMasterId,
            'village_id' => $villageId,
            'phase' => $phase,
            'road_status' => $siteDev->road_status,
            'water_status' => $siteDev->water_status,
            'electricity_status' => $siteDev->electricity_status,
            'sewerage_status' => $siteDev->sewerage_status,
            'remarks' => $siteDev->remarks,
            'updated_by' => $bdo->id,
            'updated_by_name' => $bdo->name ?? 'BDO Officer',
        ]);

        return redirect()->route('mmgay.bdo.site-development', ['village_id' => $villageId, 'phase' => $phase])
            ->with('success', 'Site Development details updated successfully.');
    }

    /**
     * Show BDO user profile details and password change option.
     */
    public function profile(Request $request)
    {
        $bdo = Auth::user();
        $activeMenu = 'profile';
        return view('mmgay.bdo.profile', compact('bdo', 'activeMenu'));
    }

    /**
     * Handle password change request for BDO officer.
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|string|min:6|different:current_password|confirmed',
        ], [
            'new_password.different' => 'The new password must be different from current password.',
            'new_password.confirmed' => 'The new password confirmation does not match.',
        ]);

        $bdo = Auth::user();

        if (!\Illuminate\Support\Facades\Hash::check($request->current_password, $bdo->password)) {
            return redirect()->back()->with('error', 'Your current password does not match our records.');
        }

        // Update password in database
        $bdo->password = \Illuminate\Support\Facades\Hash::make($request->new_password);
        
        // Save using Eloquent to update DB
        $user = \App\Models\User::find($bdo->id);
        $user->password = $bdo->password;
        $user->save();

        return redirect()->back()->with('success', 'Password updated successfully.');
    }

    /**
     * Show HFA API testing tool page.
     */
    public function hfaApiTestForm(Request $request)
    {
        $bdo = Auth::user();
        $activeMenu = 'hfa_api_test';
        $yesterday = date('Y-m-d', strtotime('-1 day'));
        $today = date('Y-m-d');

        return view('mmgay.bdo.hfa_test_api', compact('bdo', 'activeMenu', 'yesterday', 'today'));
    }

    /**
     * Handle submission and hit HFA API from the server.
     * Supports two separate parts:
     * 1. 'registration_no': Single beneficiary by Registration Number
     * 2. 'date_range': Registrations within Date Range (RegFromDate, RegToDate)
     */
    public function hfaApiTestSubmit(Request $request)
    {
        $apiMode = $request->input('api_mode', 'registration_no');

        if ($apiMode === 'date_range') {
            $request->validate([
                'from_date' => 'required|date',
                'to_date' => 'required|date|after_or_equal:from_date',
            ], [
                'from_date.required' => 'Please select a valid From Date.',
                'to_date.required' => 'Please select a valid To Date.',
                'to_date.after_or_equal' => 'To Date must be equal to or greater than From Date.',
            ]);
        } else {
            $request->validate([
                'registration_no' => 'required|string',
            ], [
                'registration_no.required' => 'Please enter a valid Registration Number (e.g. MMGAYE/GP/266709).',
            ]);
        }

        $regNo = $request->input('registration_no');
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');

        $apiUrl = 'https://api.revenueharyana.gov.in/api/LandRegistration/getRegistrationforHFALand';
        $headers = [
            'X-API-KEY' => 'HFA26@hry#',
            'Accept' => 'application/json',
        ];

        $queryParams = [];
        if ($apiMode === 'date_range') {
            $queryParams['RegFromDate'] = $fromDate;
            $queryParams['RegToDate'] = $toDate;
        } else {
            $queryParams['RegistrationNo'] = trim($regNo);
        }

        $startTime = microtime(true);
        $statusCode = null;
        $responseBody = null;
        $responseHeaders = [];
        $errorMessage = null;

        try {
            $response = \Illuminate\Support\Facades\Http::timeout(30)
                ->withHeaders($headers)
                ->get($apiUrl, $queryParams);

            $statusCode = $response->status();
            $responseBody = $response->body();
            $responseHeaders = $response->headers();
        } catch (\Exception $e) {
            $errorMessage = $e->getMessage();
        }

        $responseTime = round((microtime(true) - $startTime) * 1000, 2); // in ms

        // Try to decode json for pretty printing and tabular display
        $decodedJson = null;
        $payloadRecords = [];
        if ($responseBody) {
            $decodedJson = json_decode($responseBody, true);
            if (isset($decodedJson['payload']) && is_array($decodedJson['payload'])) {
                $payloadRecords = $decodedJson['payload'];
                foreach ($payloadRecords as &$reg) {
                    $token = $reg['uniqueToken'] ?? $reg['flatnumber'] ?? $reg['flatid'] ?? $reg['pppId'] ?? null;
                    $regNo = $reg['registrationNo'] ?? null;
                    $flatid = $reg['flatid'] ?? null;
                    $flatnumber = $reg['flatnumber'] ?? null;

                    $exists = DB::table('registary')
                        ->where(function ($q) use ($token, $regNo, $flatid, $flatnumber) {
                            $hasClause = false;
                            if (!empty($token)) { $q->orWhere('Token', $token); $hasClause = true; }
                            if (!empty($regNo)) { $q->orWhere('registrationNo', $regNo); $hasClause = true; }
                            if (!empty($flatid)) { $q->orWhere('flatid', $flatid); $hasClause = true; }
                            if (!empty($flatnumber)) { $q->orWhere('flatnumber', $flatnumber); $hasClause = true; }
                            if (!$hasClause) { $q->whereRaw('0 = 1'); }
                        })
                        ->exists();

                    $reg['in_db'] = $exists;
                }
                unset($reg);
            }
        }

        return redirect()->back()->withInput()->with('api_result', [
            'api_mode' => $apiMode,
            'url' => $apiUrl . '?' . http_build_query($queryParams),
            'headers_sent' => $headers,
            'status' => $statusCode,
            'time_ms' => $responseTime,
            'error' => $errorMessage,
            'response_headers' => $responseHeaders,
            'raw_body' => $responseBody,
            'decoded_json' => $decodedJson,
            'records_count' => count($payloadRecords),
            'payload_records' => $payloadRecords,
        ]);
    }

    /**
     * Fetch land registry records from HFA API from 01-10-2025 up to today (or custom range),
     * filter out records that already exist in the registary table (skipping duplicates),
     * and save missing records into the registary table.
     */
    public function hfaApiSyncMissing(Request $request)
    {
        $fromDate = $request->input('from_date', '2025-10-01');
        $toDate = $request->input('to_date', date('Y-m-d'));

        // Fallback if empty or invalid
        if (empty($fromDate) || strtotime($fromDate) === false) {
            $fromDate = '2025-10-01';
        }
        if (empty($toDate) || strtotime($toDate) === false) {
            $toDate = date('Y-m-d');
        }

        $apiUrl = 'https://api.revenueharyana.gov.in/api/LandRegistration/getRegistrationforHFALand';
        $headers = [
            'X-API-KEY' => 'HFA26@hry#',
            'Accept' => 'application/json',
        ];

        $queryParams = [
            'RegFromDate' => $fromDate,
            'RegToDate' => $toDate,
        ];

        $startTime = microtime(true);
        $statusCode = null;
        $responseBody = null;
        $responseHeaders = [];
        $errorMessage = null;

        try {
            $response = \Illuminate\Support\Facades\Http::timeout(90)
                ->withHeaders($headers)
                ->get($apiUrl, $queryParams);

            $statusCode = $response->status();
            $responseBody = $response->body();
            $responseHeaders = $response->headers();
        } catch (\Exception $e) {
            $errorMessage = $e->getMessage();
            Log::error("HFA API Sync Missing Exception: " . $errorMessage);
        }

        $responseTime = round((microtime(true) - $startTime) * 1000, 2);

        if ($errorMessage || !$statusCode || $statusCode < 200 || $statusCode >= 300) {
            return redirect()->back()->withInput()->with('error', 'HFA API से संपर्क विफल रहा: ' . ($errorMessage ?: "HTTP Status {$statusCode}"));
        }

        $decodedJson = json_decode($responseBody, true);
        $payloadRecords = $decodedJson['payload'] ?? [];

        if (empty($payloadRecords) || !is_array($payloadRecords)) {
            return redirect()->back()->withInput()->with('info', "दी गई तारीख सीमा ({$fromDate} से {$toDate}) में HFA API से कोई रिकॉर्ड नहीं मिला।");
        }

        $totalFetched = count($payloadRecords);
        $insertedCount = 0;
        $skippedCount = 0;
        $processedRecords = [];

        foreach ($payloadRecords as $reg) {
            $token = $reg['uniqueToken'] ?? $reg['flatnumber'] ?? $reg['flatid'] ?? $reg['pppId'] ?? null;
            $registrationNo = $reg['registrationNo'] ?? null;
            $flatid = $reg['flatid'] ?? null;
            $flatnumber = $reg['flatnumber'] ?? null;

            // Check if record already exists in registary table (duplicate prevention)
            $exists = DB::table('registary')
                ->where(function ($q) use ($token, $registrationNo, $flatid, $flatnumber) {
                    $hasClause = false;
                    if (!empty($token)) {
                        $q->orWhere('Token', $token);
                        $hasClause = true;
                    }
                    if (!empty($registrationNo)) {
                        $q->orWhere('registrationNo', $registrationNo);
                        $hasClause = true;
                    }
                    if (!empty($flatid)) {
                        $q->orWhere('flatid', $flatid);
                        $hasClause = true;
                    }
                    if (!empty($flatnumber)) {
                        $q->orWhere('flatnumber', $flatnumber);
                        $hasClause = true;
                    }
                    if (!$hasClause) {
                        $q->whereRaw('0 = 1');
                    }
                })
                ->exists();

            if ($exists) {
                $skippedCount++;
                $reg['sync_status'] = 'duplicate';
                $reg['in_db'] = true;
                $processedRecords[] = $reg;
            } else {
                // Parse TotalArea and Bhag
                $bhag = $reg['bhag'] ?? null;
                $totalArea = null;
                if ($bhag && strpos($bhag, '/') !== false) {
                    $parts = explode('/', $bhag);
                    $totalArea = trim($parts[1] ?? '');
                }
                if (empty($totalArea)) {
                    $totalArea = $reg['area'] ?? null;
                }

                // Parse registryDate
                $regDate = null;
                if (!empty($reg['registryDate'])) {
                    try {
                        $regDate = Carbon::parse($reg['registryDate'])->format('Y-m-d H:i:s');
                    } catch (\Exception $ex) {
                        $regDate = null;
                    }
                }

                $dbData = [
                    'District' => $reg['districtName'] ?? null,
                    'TehsilName' => $reg['tehsilName'] ?? null,
                    'Village' => $reg['villageName'] ?? null,
                    'Token' => $token,
                    'Khewat' => $reg['khewat'] ?? null,
                    'FirstParty' => $reg['firstPartyName'] ?? 'Government/HFA',
                    'TotalArea' => $totalArea,
                    'Bhag' => $bhag,
                    'TransferArea' => $reg['transferHissaInMarla'] ?? $reg['area'] ?? null,
                    'SecondParty' => $reg['secondPartyName'] ?? $reg['fullname'] ?? null,
                    'SecondPartyMobile' => $reg['secondPartyMobile'] ?? null,
                    'RegistaryNumber' => $reg['registryNumber'] ?? $reg['registrationNo'] ?? null,
                    'RegistaryDate' => $regDate,

                    'flatid' => $reg['flatid'] ?? null,
                    'flatnumber' => $reg['flatnumber'] ?? null,
                    'registrationNo' => $reg['registrationNo'] ?? null,
                    'pppId' => $reg['pppId'] ?? null,
                    'area' => $reg['area'] ?? null,
                    'unit' => $reg['unit'] ?? null,
                    'ownerid' => $reg['ownerid'] ?? null,
                    'fullname' => $reg['fullname'] ?? null,
                    'fatherName' => $reg['fatherName'] ?? null,
                    'dues' => $reg['dues'] ?? null,
                    'acceptFlag' => $reg['acceptFlag'] ?? null,
                    'propertyCategory' => $reg['propertyCategory'] ?? null,
                    'transferHissaInMarla' => $reg['transferHissaInMarla'] ?? null,

                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                DB::table('registary')->insert($dbData);
                $insertedCount++;
                $reg['sync_status'] = 'saved';
                $reg['in_db'] = true;
                $processedRecords[] = $reg;
            }
        }

        Log::info("HFA API Sync Missing: Range {$fromDate} to {$toDate}. Fetched {$totalFetched}, Inserted {$insertedCount}, Skipped {$skippedCount}");

        return redirect()->back()->withInput()->with('sync_result', [
            'total_fetched' => $totalFetched,
            'inserted_count' => $insertedCount,
            'skipped_count' => $skippedCount,
            'from_date' => $fromDate,
            'to_date' => $toDate,
            'time_ms' => $responseTime,
        ])->with('api_result', [
            'api_mode' => 'date_range',
            'url' => $apiUrl . '?' . http_build_query($queryParams),
            'headers_sent' => $headers,
            'status' => $statusCode,
            'time_ms' => $responseTime,
            'error' => null,
            'response_headers' => $responseHeaders,
            'raw_body' => $responseBody,
            'decoded_json' => $decodedJson,
            'records_count' => count($processedRecords),
            'payload_records' => $processedRecords,
            'is_sync' => true,
            'inserted_count' => $insertedCount,
            'skipped_count' => $skippedCount,
        ])->with('success', "सफलतापूर्वक सिंक हुआ: कुल {$totalFetched} रिकॉर्ड्स मिले। छूटे हुए {$insertedCount} रिकॉर्ड्स registary टेबल में सेव किए गए, एवं {$skippedCount} डुप्लीकेट रिकॉर्ड्स स्वतः छोड़ दिए गए। (तारीख: " . date('d-m-Y', strtotime($fromDate)) . " से " . date('d-m-Y', strtotime($toDate)) . " तक)");
    }

    /**
     * Helper to restrict BDO actions if Site Development is not complete.
     */
    private function restrictBySiteDevelopment($owner)
    {
        if (!$owner) {
            return null;
        }

        $siteDev = \App\Models\MmgaySiteDevelopment::where('block_id', $owner->BlockId)
            ->where('village_id', $owner->VillageId)
            ->where('phase', $owner->Phase)
            ->first();

        if (!$siteDev || !$siteDev->road_photo || !$siteDev->water_photo || !$siteDev->electricity_photo || !$siteDev->sewerage_photo) {
            return redirect()->back()->with('error', 'Action Restricted: Please upload Site Development progress and photos for village: ' . ($owner->VillageName ?? 'this village') . ' (Phase ' . ($owner->Phase ?? 'N/A') . ') | कार्रवाई प्रतिबंधित: कृपया पहले इस गांव के Phase ' . ($owner->Phase ?? 'N/A') . ' के लिए Site Development का विवरण और फोटो अपलोड करें।');
        }

        return null;
    }

    /**
     * Display BDO Owner Status Report.
     */
    /**
     * Display BDO Owner Status Report.
     */
    public function ownerStatusReport(Request $request)
    {
        $bdo = Auth::user();
        $blockMasterId = $bdo->block_id;

        if (!$blockMasterId) {
            abort(400, 'BDO block not defined.');
        }

        $selectedPhase = $request->input('phase');

        // Fetch Block Name
        $block = DB::table('blockmaster')->where('BlockId', $blockMasterId)->first();
        $blockName = $block->BlockName ?? 'Haryana';

        // 1. Fetch villages for BDO block having valid entries in villagemaster for this phase
        $villagesQuery = DB::table('ownermaster as o')
            ->join('villagemaster as v', 'o.VillageId', '=', 'v.VillageId')
            ->where('o.BlockId', $blockMasterId)
            ->whereNotNull('v.plots')
            ->whereNotNull('v.phase')
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('flatmaster as f')
                    ->whereColumn('f.FlatId', 'o.FlatId');
            });

        if ($selectedPhase) {
            $villagesQuery->where('o.Phase', $selectedPhase);
        }

        $villages = $villagesQuery->select('v.VillageId', 'v.VillageName')
            ->groupBy('v.VillageId', 'v.VillageName')
            ->orderBy('v.VillageName', 'asc')
            ->get();

        // 2. Fetch phase list
        $phases = DB::table('ownermaster')
            ->whereNotNull('Phase')
            ->distinct()
            ->orderBy('Phase', 'asc')
            ->pluck('Phase');

        $selectedVillageId = $request->input('village_id');
        if ($selectedVillageId && !$villages->contains('VillageId', $selectedVillageId)) {
            $selectedVillageId = null;
        }
        $search = $request->input('search');

        // Overall Block Statistics Queries
        // Total Villages Count matching phase
        $villagesCountQuery = DB::table('ownermaster as o')
            ->where('o.BlockId', $blockMasterId)
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('villagemaster as v')
                    ->whereColumn('v.VillageId', 'o.VillageId')
                    ->whereNotNull('v.plots')
                    ->whereNotNull('v.phase');
            });
        if ($selectedPhase) {
            $villagesCountQuery->where('o.Phase', $selectedPhase);
        }
        $totalVillagesCount = $villagesCountQuery->distinct()->count('o.VillageId');

        // Total Applicants Count matching phase
        $applicantsCountQuery = DB::table('ownermaster as o')
            ->where('o.BlockId', $blockMasterId)
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('villagemaster as v')
                    ->whereColumn('v.VillageId', 'o.VillageId')
                    ->whereNotNull('v.plots')
                    ->whereNotNull('v.phase');
            });
        if ($selectedPhase) {
            $applicantsCountQuery->where('o.Phase', $selectedPhase);
        }
        $totalApplicantsCount = $applicantsCountQuery->count();

        // Total Allotted Count matching filters
        $allottedCountQuery = DB::table('ownermaster as o')
            ->where('o.BlockId', $blockMasterId)
            ->whereNotNull('o.FlatId')
            ->where('o.FlatId', '>', 0)
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('villagemaster as v')
                    ->whereColumn('v.VillageId', 'o.VillageId')
                    ->whereNotNull('v.plots')
                    ->whereNotNull('v.phase');
            })
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('flatmaster as f')
                    ->whereColumn('f.FlatId', 'o.FlatId');
            })
            ->whereIn('o.OwnerId', function ($q) {
                $q->select(DB::raw('MIN(OwnerId)'))
                    ->from('ownermaster')
                    ->groupBy('FlatId');
            });
        if ($selectedPhase) {
            $allottedCountQuery->where('o.Phase', $selectedPhase);
        }
        if ($selectedVillageId) {
            $allottedCountQuery->where('o.VillageId', $selectedVillageId);
        }
        if ($search) {
            $allottedCountQuery->where(function($q) use ($search) {
                $q->where('o.OwnerName', 'like', "%{$search}%")
                  ->orWhere('o.MobileNo', 'like', "%{$search}%")
                  ->orWhere('o.RegistrationNo', 'like', "%{$search}%");
            });
        }
        $totalAllottedCount = $allottedCountQuery->count();

        // Status Tabs counts (Conditional Count)
        $countQuery = DB::table('ownermaster as o')
            ->where('o.BlockId', $blockMasterId)
            ->whereNotNull('o.FlatId')
            ->where('o.FlatId', '>', 0)
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('villagemaster as v')
                    ->whereColumn('v.VillageId', 'o.VillageId')
                    ->whereNotNull('v.plots')
                    ->whereNotNull('v.phase');
            })
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('flatmaster as f')
                    ->whereColumn('f.FlatId', 'o.FlatId');
            })
            ->whereIn('o.OwnerId', function ($q) {
                $q->select(DB::raw('MIN(OwnerId)'))
                    ->from('ownermaster')
                    ->groupBy('FlatId');
            });

        if ($selectedPhase) {
            $countQuery->where('o.Phase', $selectedPhase);
        }
        if ($selectedVillageId) {
            $countQuery->where('o.VillageId', $selectedVillageId);
        }
        if ($search) {
            $countQuery->where(function ($q) use ($search) {
                $q->where('o.OwnerName', 'like', "%{$search}%")
                  ->orWhere('o.MobileNo', 'like', "%{$search}%")
                  ->orWhere('o.RegistrationNo', 'like', "%{$search}%");
            });
        }

        $registryConditionSql = self::getRegistryMatchRawSql('o', 'r');

        $counts = $countQuery->select(
            DB::raw("COUNT(CASE WHEN o.IsApproved = 1 AND o.IsPaid = 1 AND o.IsRejected = 0 AND o.IsAllotmentCancelled = 0 THEN 1 END) as approved_paid"),
            DB::raw("COUNT(CASE WHEN o.IsApproved = 1 AND o.IsPaid = 0 AND o.IsRejected = 0 AND o.IsAllotmentCancelled = 0 THEN 1 END) as approved_unpaid"),
            DB::raw("COUNT(CASE WHEN o.IsApproved = 0 AND o.IsPaid = 0 AND o.IsRejected = 0 AND o.IsAllotmentCancelled = 0 THEN 1 END) as yet_to_be_done"),
            DB::raw("COUNT(CASE WHEN o.IsRejected = 1 AND o.IsAllotmentCancelled = 0 THEN 1 END) as rejected"),
            DB::raw("COUNT(CASE WHEN o.IsAllotmentCancelled = 1 THEN 1 END) as cancelled"),
            DB::raw("COUNT(CASE WHEN o.IsApproved = 1 AND o.IsPaid = 1 AND o.IsRejected = 0 AND o.IsAllotmentCancelled = 0 THEN 1 END) as registry_to_be_done"),
            DB::raw("COUNT(CASE WHEN o.IsApproved = 1 AND o.IsPaid = 1 AND o.IsRejected = 0 AND o.IsAllotmentCancelled = 0 AND {$registryConditionSql} THEN 1 END) as registry_done"),
            DB::raw("COUNT(CASE WHEN o.IsApproved = 1 AND o.IsPaid = 1 AND o.IsRejected = 0 AND o.IsAllotmentCancelled = 0 AND NOT ({$registryConditionSql}) THEN 1 END) as registry_pending")
        )->first();

        $grossTotal = $counts->approved_paid + $counts->approved_unpaid + $counts->yet_to_be_done + $counts->rejected + $counts->cancelled;

        // 4. Fetch list based on active tab
        $activeTab = $request->input('status', 'approved_paid');

        if ($activeTab === 'applicants') {
            $listQuery = DB::table('ownermaster as o')
                ->leftJoin('flatmaster as f', 'o.FlatId', '=', 'f.FlatId')
                ->leftJoin('districtmaster as d', 'o.DistrictId', '=', 'd.DistrictId')
                ->leftJoin('blockmaster as b', 'o.BlockId', '=', 'b.BlockId')
                ->leftJoin('villagemaster as v', 'o.VillageId', '=', 'v.VillageId')
                ->where('o.BlockId', $blockMasterId)
                ->whereExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('villagemaster as v2')
                        ->whereColumn('v2.VillageId', 'o.VillageId')
                        ->whereNotNull('v2.plots')
                        ->whereNotNull('v2.phase');
                });
        } else {
            $listQuery = DB::table('ownermaster as o')
                ->leftJoin('flatmaster as f', 'o.FlatId', '=', 'f.FlatId')
                ->leftJoin('districtmaster as d', 'f.DistrictId', '=', 'd.DistrictId')
                ->leftJoin('blockmaster as b', 'f.BlockId', '=', 'b.BlockId')
                ->leftJoin('villagemaster as v', 'f.VillageId', '=', 'v.VillageId')
                ->where('o.BlockId', $blockMasterId)
                ->whereNotNull('o.FlatId')
                ->where('o.FlatId', '>', 0)
                ->whereExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('villagemaster as v2')
                        ->whereColumn('v2.VillageId', 'o.VillageId')
                        ->whereNotNull('v2.plots')
                        ->whereNotNull('v2.phase');
                })
                ->whereExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('flatmaster as f')
                        ->whereColumn('f.FlatId', 'o.FlatId');
                })
                ->whereIn('o.OwnerId', function ($q) {
                    $q->select(DB::raw('MIN(OwnerId)'))
                        ->from('ownermaster')
                        ->groupBy('FlatId');
                });
        }

        if ($selectedPhase) {
            $listQuery->where('o.Phase', $selectedPhase);
        }
        if ($selectedVillageId) {
            $listQuery->where('o.VillageId', $selectedVillageId);
        }
        if ($search) {
            $listQuery->where(function ($q) use ($search) {
                $q->where('o.OwnerName', 'like', "%{$search}%")
                  ->orWhere('o.MobileNo', 'like', "%{$search}%")
                  ->orWhere('o.RegistrationNo', 'like', "%{$search}%");
            });
        }

        if ($activeTab === 'approved_paid') {
            $listQuery->where('o.IsApproved', 1)->where('o.IsPaid', 1)->where('o.IsRejected', 0)->where('o.IsAllotmentCancelled', 0);
        } elseif ($activeTab === 'approved_unpaid') {
            $listQuery->where('o.IsApproved', 1)->where('o.IsPaid', 0)->where('o.IsRejected', 0)->where('o.IsAllotmentCancelled', 0);
        } elseif ($activeTab === 'yet_to_be_done') {
            $listQuery->where('o.IsApproved', 0)->where('o.IsPaid', 0)->where('o.IsRejected', 0)->where('o.IsAllotmentCancelled', 0);
        } elseif ($activeTab === 'rejected') {
            $listQuery->where('o.IsRejected', 1)->where('o.IsAllotmentCancelled', 0);
        } elseif ($activeTab === 'cancelled') {
            $listQuery->where('o.IsAllotmentCancelled', 1);
        } elseif ($activeTab === 'registry_to_be_done') {
            $listQuery->where('o.IsApproved', 1)->where('o.IsPaid', 1)->where('o.IsRejected', 0)->where('o.IsAllotmentCancelled', 0);
        } elseif ($activeTab === 'registry_done') {
            $listQuery->where('o.IsApproved', 1)->where('o.IsPaid', 1)->where('o.IsRejected', 0)->where('o.IsAllotmentCancelled', 0)
                      ->whereRaw($registryConditionSql);
        } elseif ($activeTab === 'registry_pending') {
            $listQuery->where('o.IsApproved', 1)->where('o.IsPaid', 1)->where('o.IsRejected', 0)->where('o.IsAllotmentCancelled', 0)
                      ->whereRaw("NOT ({$registryConditionSql})");
        }

        $owners = $listQuery->select(
            'o.OwnerId',
            'o.FlatId',
            'o.OwnerName',
            'o.FatherHusbandName',
            'o.MobileNo',
            'o.RegistrationNo',
            'o.Phase',
            'o.IsApproved',
            'o.IsPaid',
            'o.IsRejected',
            'o.IsAllotmentCancelled',
            DB::raw(self::getRegistryMatchRawSql('o', 'r') . " as registry_matched"),
            'd.DistrictName',
            'b.BlockName',
            'v.VillageName',
            'f.FlatNo'
        )
        ->paginate(25)
        ->withQueryString();

        $owners->through(function ($owner) {
            return $this->formatLocationDetails($owner);
        });

        $activeMenu = 'owner_status_report';
        return view('mmgay.bdo.owner_status_report', compact(
            'bdo',
            'blockName',
            'villages',
            'phases',
            'counts',
            'owners',
            'activeTab',
            'selectedPhase',
            'selectedVillageId',
            'search',
            'totalVillagesCount',
            'totalApplicantsCount',
            'totalAllottedCount',
            'grossTotal',
            'activeMenu'
        ));
    }

    /**
     * Get owner registry details by mobile number / flat id / registration no.
     * Enforces hard-coded rule:
     * - id <= 2221: Match by SecondPartyMobile (MobileNo)
     * - id > 2221: Match ONLY by flatid or registrationNo
     */
    public function getOwnerRegistryDetails(Request $request, $mobile)
    {
        try {
            $flatId = $request->input('flat_id');
            $regNo = $request->input('reg_no');

            $registry = null;

            // 1. For records id > 2221: match ONLY by flatid and registrationNo
            if ($flatId || $regNo) {
                $registry = DB::table('registary')
                    ->where('id', '>', 2221)
                    ->where(function ($q) use ($flatId, $regNo) {
                        if ($flatId) $q->orWhere('flatid', $flatId);
                        if ($regNo) $q->orWhere('registrationNo', $regNo);
                    })
                    ->first();
            }

            // 2. For records id <= 2221: match ONLY by SecondPartyMobile
            if (!$registry && $mobile) {
                $registry = DB::table('registary')
                    ->where('id', '<=', 2221)
                    ->where('SecondPartyMobile', $mobile)
                    ->first();
            }

            if ($registry) {
                return response()->json([
                    'success' => true,
                    'registry' => $registry
                ]);
            }

            return response()->json([
                'success' => false,
                'registry' => null,
                'message' => 'No registry details found for this beneficiary.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'registry' => null,
                'message' => 'Error fetching registry details: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export owner status report to CSV format.
     */
    public function ownerStatusReportExportCsv(Request $request)
    {
        $bdo = Auth::user();
        $blockMasterId = $bdo->block_id;

        if (!$blockMasterId) {
            abort(400, 'BDO block not defined.');
        }

        $selectedPhase = $request->input('phase');
        $selectedVillageId = $request->input('village_id');
        $search = $request->input('search');
        $activeTab = $request->input('status', 'approved_paid');

        if ($activeTab === 'applicants') {
            $query = DB::table('ownermaster as o')
                ->leftJoin('flatmaster as f', 'o.FlatId', '=', 'f.FlatId')
                ->leftJoin('districtmaster as d', 'o.DistrictId', '=', 'd.DistrictId')
                ->leftJoin('blockmaster as b', 'o.BlockId', '=', 'b.BlockId')
                ->leftJoin('villagemaster as v', 'o.VillageId', '=', 'v.VillageId')
                ->where('o.BlockId', $blockMasterId)
                ->whereExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('villagemaster as v2')
                        ->whereColumn('v2.VillageId', 'o.VillageId')
                        ->whereNotNull('v2.plots')
                        ->whereNotNull('v2.phase');
                });
        } else {
            $query = DB::table('ownermaster as o')
                ->leftJoin('flatmaster as f', 'o.FlatId', '=', 'f.FlatId')
                ->leftJoin('districtmaster as d', 'f.DistrictId', '=', 'd.DistrictId')
                ->leftJoin('blockmaster as b', 'f.BlockId', '=', 'b.BlockId')
                ->leftJoin('villagemaster as v', 'f.VillageId', '=', 'v.VillageId')
                ->where('o.BlockId', $blockMasterId)
                ->whereNotNull('o.FlatId')
                ->where('o.FlatId', '>', 0)
                ->whereExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('villagemaster as v2')
                        ->whereColumn('v2.VillageId', 'o.VillageId')
                        ->whereNotNull('v2.plots')
                        ->whereNotNull('v2.phase');
                })
                ->whereExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('flatmaster as f')
                        ->whereColumn('f.FlatId', 'o.FlatId');
                })
                ->whereIn('o.OwnerId', function ($q) {
                    $q->select(DB::raw('MIN(OwnerId)'))
                        ->from('ownermaster')
                        ->groupBy('FlatId');
                });
        }

        if ($selectedPhase) {
            $query->where('o.Phase', $selectedPhase);
        }
        if ($selectedVillageId) {
            $query->where('o.VillageId', $selectedVillageId);
        }
        if ($search) {
            $query->where(function ($q) use ($search) {
                $query->where('o.OwnerName', 'like', "%{$search}%")
                  ->orWhere('o.MobileNo', 'like', "%{$search}%")
                  ->orWhere('o.RegistrationNo', 'like', "%{$search}%");
            });
        }

        $registryConditionSql = self::getRegistryMatchRawSql('o', 'r');

        if ($activeTab === 'approved_paid') {
            $query->where('o.IsApproved', 1)->where('o.IsPaid', 1)->where('o.IsRejected', 0)->where('o.IsAllotmentCancelled', 0);
        } elseif ($activeTab === 'approved_unpaid') {
            $query->where('o.IsApproved', 1)->where('o.IsPaid', 0)->where('o.IsRejected', 0)->where('o.IsAllotmentCancelled', 0);
        } elseif ($activeTab === 'yet_to_be_done') {
            $query->where('o.IsApproved', 0)->where('o.IsPaid', 0)->where('o.IsRejected', 0)->where('o.IsAllotmentCancelled', 0);
        } elseif ($activeTab === 'rejected') {
            $query->where('o.IsRejected', 1)->where('o.IsAllotmentCancelled', 0);
        } elseif ($activeTab === 'cancelled') {
            $query->where('o.IsAllotmentCancelled', 1);
        } elseif ($activeTab === 'registry_to_be_done') {
            $query->where('o.IsApproved', 1)->where('o.IsPaid', 1)->where('o.IsRejected', 0)->where('o.IsAllotmentCancelled', 0);
        } elseif ($activeTab === 'registry_done') {
            $query->where('o.IsApproved', 1)->where('o.IsPaid', 1)->where('o.IsRejected', 0)->where('o.IsAllotmentCancelled', 0)
                  ->whereRaw($registryConditionSql);
        } elseif ($activeTab === 'registry_pending') {
            $query->where('o.IsApproved', 1)->where('o.IsPaid', 1)->where('o.IsRejected', 0)->where('o.IsAllotmentCancelled', 0)
                  ->whereRaw("NOT ({$registryConditionSql})");
        }

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="Owner_Status_Report_' . str_replace(' ', '_', $activeTab) . '_' . date('Ymd_His') . '.csv"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ];

        $callback = function() use ($query) {
            $file = fopen('php://output', 'w');
            
            // Add CSV Headers
            fputcsv($file, [
                'SR NO.',
                'REGISTRATION NO.',
                'OWNER NAME',
                'FATHER/HUSBAND NAME',
                'MOBILE NO.',
                'PHASE',
                'VILLAGE',
                'FLAT NO.',
                'BLOCK',
                'DISTRICT'
            ]);

            $sr = 1;
            
            $query->select(
                'o.OwnerId',
                'o.OwnerName',
                'o.FatherHusbandName',
                'o.MobileNo',
                'o.RegistrationNo',
                'o.Phase',
                'd.DistrictName',
                'b.BlockName',
                'v.VillageName',
                'f.FlatNo'
            )->orderBy('o.OwnerId', 'asc')
            ->chunk(1000, function($rows) use (&$sr, $file) {
                foreach ($rows as $row) {
                    $row = $this->formatLocationDetails($row);
                    fputcsv($file, [
                        $sr++,
                        $row->RegistrationNo,
                        $row->OwnerName,
                        $row->FatherHusbandName,
                        $row->MobileNo,
                        'Phase ' . $row->Phase,
                        $row->VillageName,
                        $row->FlatNo ?? 'N/A',
                        $row->BlockName,
                        $row->DistrictName
                    ]);
                }
            });

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export owner status report to PDF format.
     */
    public function ownerStatusReportExportPdf(Request $request)
    {
        $bdo = Auth::user();
        $blockMasterId = $bdo->block_id;

        if (!$blockMasterId) {
            abort(400, 'BDO block not defined.');
        }

        $selectedPhase = $request->input('phase');
        $selectedVillageId = $request->input('village_id');
        $search = $request->input('search');
        $activeTab = $request->input('status', 'approved_paid');

        if ($activeTab === 'applicants') {
            $query = DB::table('ownermaster as o')
                ->leftJoin('flatmaster as f', 'o.FlatId', '=', 'f.FlatId')
                ->leftJoin('districtmaster as d', 'o.DistrictId', '=', 'd.DistrictId')
                ->leftJoin('blockmaster as b', 'o.BlockId', '=', 'b.BlockId')
                ->leftJoin('villagemaster as v', 'o.VillageId', '=', 'v.VillageId')
                ->where('o.BlockId', $blockMasterId)
                ->whereExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('villagemaster as v2')
                        ->whereColumn('v2.VillageId', 'o.VillageId')
                        ->whereNotNull('v2.plots')
                        ->whereNotNull('v2.phase');
                });
        } else {
            $query = DB::table('ownermaster as o')
                ->leftJoin('flatmaster as f', 'o.FlatId', '=', 'f.FlatId')
                ->leftJoin('districtmaster as d', 'f.DistrictId', '=', 'd.DistrictId')
                ->leftJoin('blockmaster as b', 'f.BlockId', '=', 'b.BlockId')
                ->leftJoin('villagemaster as v', 'f.VillageId', '=', 'v.VillageId')
                ->where('o.BlockId', $blockMasterId)
                ->whereNotNull('o.FlatId')
                ->where('o.FlatId', '>', 0)
                ->whereExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('villagemaster as v2')
                        ->whereColumn('v2.VillageId', 'o.VillageId')
                        ->whereNotNull('v2.plots')
                        ->whereNotNull('v2.phase');
                })
                ->whereExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('flatmaster as f')
                        ->whereColumn('f.FlatId', 'o.FlatId');
                })
                ->whereIn('o.OwnerId', function ($q) {
                    $q->select(DB::raw('MIN(OwnerId)'))
                        ->from('ownermaster')
                        ->groupBy('FlatId');
                });
        }

        if ($selectedPhase) {
            $query->where('o.Phase', $selectedPhase);
        }
        if ($selectedVillageId) {
            $query->where('o.VillageId', $selectedVillageId);
        }
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('o.OwnerName', 'like', "%{$search}%")
                  ->orWhere('o.MobileNo', 'like', "%{$search}%")
                  ->orWhere('o.RegistrationNo', 'like', "%{$search}%");
            });
        }

        $registryConditionSql = self::getRegistryMatchRawSql('o', 'r');

        if ($activeTab === 'approved_paid') {
            $query->where('o.IsApproved', 1)->where('o.IsPaid', 1)->where('o.IsRejected', 0)->where('o.IsAllotmentCancelled', 0);
        } elseif ($activeTab === 'approved_unpaid') {
            $query->where('o.IsApproved', 1)->where('o.IsPaid', 0)->where('o.IsRejected', 0)->where('o.IsAllotmentCancelled', 0);
        } elseif ($activeTab === 'yet_to_be_done') {
            $query->where('o.IsApproved', 0)->where('o.IsPaid', 0)->where('o.IsRejected', 0)->where('o.IsAllotmentCancelled', 0);
        } elseif ($activeTab === 'rejected') {
            $query->where('o.IsRejected', 1)->where('o.IsAllotmentCancelled', 0);
        } elseif ($activeTab === 'cancelled') {
            $query->where('o.IsAllotmentCancelled', 1);
        } elseif ($activeTab === 'registry_to_be_done') {
            $query->where('o.IsApproved', 1)->where('o.IsPaid', 1)->where('o.IsRejected', 0)->where('o.IsAllotmentCancelled', 0);
        } elseif ($activeTab === 'registry_done') {
            $query->where('o.IsApproved', 1)->where('o.IsPaid', 1)->where('o.IsRejected', 0)->where('o.IsAllotmentCancelled', 0)
                  ->whereRaw($registryConditionSql);
        } elseif ($activeTab === 'registry_pending') {
            $query->where('o.IsApproved', 1)->where('o.IsPaid', 1)->where('o.IsRejected', 0)->where('o.IsAllotmentCancelled', 0)
                  ->whereRaw("NOT ({$registryConditionSql})");
        }

        $totalCount = $query->count();
        if ($totalCount > 1000) {
            return redirect()->back()->with('error', 'The PDF export is limited to 1,000 records to prevent memory issues. Please filter your search, or download as CSV instead.');
        }

        $owners = $query->select(
            'o.OwnerId',
            'o.OwnerName',
            'o.FatherHusbandName',
            'o.MobileNo',
            'o.RegistrationNo',
            'o.Phase',
            'd.DistrictName',
            'b.BlockName',
            'v.VillageName',
            'f.FlatNo'
        )
        ->orderBy('o.OwnerName', 'asc')
        ->take(1000)
        ->get();

        $owners->map(function ($owner) {
            return $this->formatLocationDetails($owner);
        });

        $pdfData = [
            'bdo' => $bdo,
            'owners' => $owners,
            'status' => $activeTab,
            'report_date' => date('d M Y h:i A')
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('mmgay.bdo.pdf.owner-status-pdf', $pdfData)
            ->setPaper('a4', 'landscape');

        return $pdf->download('Owner_Status_Report_' . str_replace(' ', '_', $activeTab) . '_' . date('Ymd_His') . '.pdf');
    }

    /**
     * Fetch eligible physical possession beneficiaries for BDO block with high-performance caching.
     */
    private function getEligibleCategoryBeneficiaries($blockMasterId)
    {
        $cacheKey = 'mmgay_bdo_cat_beneficiaries_v3_' . ($blockMasterId ?: 'all');

        return Cache::remember($cacheKey, 60, function () use ($blockMasterId) {
            return DB::table('ownermaster as o')
                ->join('villagemaster as v', 'o.VillageId', '=', 'v.VillageId')
                ->leftJoin('flatmaster as f', 'o.FlatId', '=', 'f.FlatId')
                ->leftJoin('blockmaster as b', 'o.BlockId', '=', 'b.BlockId')
                ->leftJoin('districtmaster as d', 'o.DistrictId', '=', 'd.DistrictId')
                ->leftJoin('mmgay_possession_applications as ppa', 'o.OwnerId', '=', 'ppa.owner_id')
                ->where('o.IsApproved', 1)
                ->where('o.IsPaid', 1)
                ->when($blockMasterId, function ($q) use ($blockMasterId) {
                    $q->where('o.BlockId', $blockMasterId);
                })
                ->whereIn('o.OwnerId', function ($q) use ($blockMasterId) {
                    $q->select(DB::raw('MIN(OwnerId)'))
                        ->from('ownermaster')
                        ->when($blockMasterId, function ($subQ) use ($blockMasterId) {
                            $subQ->where('BlockId', $blockMasterId);
                        })
                        ->groupBy('FlatId');
                })
                ->whereNotNull('v.plots')
                ->whereNotNull('v.phase')
                ->whereExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('flatmaster as f2')
                        ->whereColumn('f2.FlatId', 'o.FlatId');
                })
                ->whereExists(function ($query) {
                    $query->select(DB::raw(1))->from('registary as r');
                    self::applyRegistryMatchCondition($query);
                })
                ->select(
                    'o.OwnerId',
                    'o.secure_id',
                    'o.OwnerName',
                    'o.FatherHusbandName',
                    'o.MobileNo',
                    'o.RegistrationNo',
                    'o.PPPId',
                    'o.MemberId',
                    'o.Caste',
                    'o.Phase',
                    'v.VillageId',
                    'v.VillageName',
                    'f.FlatNo',
                    'b.BlockName',
                    'd.DistrictName',
                    DB::raw("COALESCE(ppa.physical_possession_status, 'Eligible for Physical Possession') as possession_status"),
                    'ppa.application_number'
                )
                ->orderBy('v.VillageName', 'asc')
                ->orderBy('o.OwnerName', 'asc')
                ->get();
        });
    }

    /**
     * Display BDO Category-Wise Beneficiaries Report (Ghumantu, Widow, SC, Others)
     * High-speed optimized version with in-memory filtering.
     */
    public function categoryBeneficiariesReport(Request $request)
    {
        $bdo = Auth::user();
        $blockMasterId = $bdo->block_id;

        // Fetch Block Details
        $block = $blockMasterId ? DB::table('blockmaster')->where('BlockId', $blockMasterId)->first() : null;
        $blockName = $block->BlockName ?? 'Block';

        // Fetch District Details
        $district = $block ? DB::table('districtmaster')->where('DistrictId', $block->DistrictId)->first() : null;
        $districtName = $district->DistrictName ?? '';

        // Query parameters
        $selectedCategory = strtolower(trim($request->input('category', 'all')));
        $selectedPhase = $request->input('phase');
        $selectedVillageId = $request->input('village_id');
        $search = trim($request->input('search', ''));

        // High-speed cached collection fetch (1 single query instead of 5)
        $allRecords = $this->getEligibleCategoryBeneficiaries($blockMasterId);

        // Distinct Phases across MMGAY scheme
        $phases = Cache::remember('mmgay_available_phases', 3600, function () {
            return DB::table('ownermaster')
                ->whereNotNull('Phase')
                ->distinct()
                ->orderBy('Phase', 'asc')
                ->pluck('Phase');
        });

        // Available Villages in this block
        $villages = $allRecords->map(fn($item) => (object)[
            'VillageId' => $item->VillageId,
            'VillageName' => $item->VillageName
        ])->unique('VillageId')->sortBy('VillageName')->values();

        // KPI Base set
        $kpiRecords = $allRecords;
        if ($selectedPhase) {
            $kpiRecords = $kpiRecords->where('Phase', $selectedPhase);
        }
        if ($selectedVillageId) {
            $kpiRecords = $kpiRecords->where('VillageId', (int)$selectedVillageId);
        }

        $totalCount = $kpiRecords->count();
        $ghumantuCount = $kpiRecords->where('Caste', 'Ghumantu')->count();
        $widowCount = $kpiRecords->where('Caste', 'Widow')->count();
        $scCount = $kpiRecords->where('Caste', 'SC')->count();
        $othersCount = $totalCount - $ghumantuCount - $widowCount - $scCount;

        $stats = [
            'total' => $totalCount,
            'ghumantu' => $ghumantuCount,
            'widow' => $widowCount,
            'sc' => $scCount,
            'others' => $othersCount,
        ];

        // Village-wise Breakdown for the block
        $villageBreakdownQuery = $allRecords;
        if ($selectedPhase) {
            $villageBreakdownQuery = $villageBreakdownQuery->where('Phase', $selectedPhase);
        }

        $villageBreakdown = $villageBreakdownQuery->groupBy('VillageId')->map(function ($items) {
            $first = $items->first();
            $tot = $items->count();
            $g = $items->where('Caste', 'Ghumantu')->count();
            $w = $items->where('Caste', 'Widow')->count();
            $s = $items->where('Caste', 'SC')->count();
            $o = $tot - $g - $w - $s;
            return (object)[
                'VillageId' => $first->VillageId,
                'VillageName' => $first->VillageName,
                'total' => $tot,
                'ghumantu' => $g,
                'widow' => $w,
                'sc' => $s,
                'others' => $o
            ];
        })->sortBy('VillageName')->values();

        // Filter beneficiaries collection
        $filtered = $allRecords;

        if ($selectedPhase) {
            $filtered = $filtered->where('Phase', $selectedPhase);
        }

        if ($selectedVillageId) {
            $filtered = $filtered->where('VillageId', (int)$selectedVillageId);
        }

        if ($selectedCategory === 'ghumantu') {
            $filtered = $filtered->where('Caste', 'Ghumantu');
        } elseif ($selectedCategory === 'widow') {
            $filtered = $filtered->where('Caste', 'Widow');
        } elseif ($selectedCategory === 'sc') {
            $filtered = $filtered->where('Caste', 'SC');
        } elseif ($selectedCategory === 'others') {
            $filtered = $filtered->reject(fn($item) => in_array($item->Caste, ['Ghumantu', 'Widow', 'SC']));
        }

        if ($search !== '') {
            $searchLower = strtolower($search);
            $filtered = $filtered->filter(function ($item) use ($searchLower) {
                return str_contains(strtolower($item->OwnerName ?? ''), $searchLower)
                    || str_contains(strtolower($item->FatherHusbandName ?? ''), $searchLower)
                    || str_contains(strtolower($item->MobileNo ?? ''), $searchLower)
                    || str_contains(strtolower($item->RegistrationNo ?? ''), $searchLower)
                    || str_contains(strtolower($item->PPPId ?? ''), $searchLower)
                    || str_contains(strtolower($item->FlatNo ?? ''), $searchLower);
            });
        }

        // Paginate in memory
        $page = max((int) $request->input('page', 1), 1);
        $perPage = 50;
        $itemsForCurrentPage = $filtered->slice(($page - 1) * $perPage, $perPage)->values();

        $beneficiaries = new LengthAwarePaginator(
            $itemsForCurrentPage,
            $filtered->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $activeMenu = 'category_beneficiaries';

        return view('mmgay.bdo.category_beneficiaries', compact(
            'bdo',
            'blockName',
            'districtName',
            'phases',
            'selectedPhase',
            'villages',
            'selectedVillageId',
            'selectedCategory',
            'search',
            'stats',
            'villageBreakdown',
            'beneficiaries',
            'activeMenu'
        ));
    }

    /**
     * Export Category Beneficiaries list to CSV (Instantaneous from cache)
     */
    public function categoryBeneficiariesExportCsv(Request $request)
    {
        $bdo = Auth::user();
        $blockMasterId = $bdo->block_id;

        $selectedCategory = strtolower(trim($request->input('category', 'all')));
        $selectedPhase = $request->input('phase');
        $selectedVillageId = $request->input('village_id');
        $search = trim($request->input('search', ''));

        $filtered = $this->getEligibleCategoryBeneficiaries($blockMasterId);

        if ($selectedPhase) {
            $filtered = $filtered->where('Phase', $selectedPhase);
        }

        if ($selectedVillageId) {
            $filtered = $filtered->where('VillageId', (int)$selectedVillageId);
        }

        if ($selectedCategory === 'ghumantu') {
            $filtered = $filtered->where('Caste', 'Ghumantu');
        } elseif ($selectedCategory === 'widow') {
            $filtered = $filtered->where('Caste', 'Widow');
        } elseif ($selectedCategory === 'sc') {
            $filtered = $filtered->where('Caste', 'SC');
        } elseif ($selectedCategory === 'others') {
            $filtered = $filtered->reject(fn($item) => in_array($item->Caste, ['Ghumantu', 'Widow', 'SC']));
        }

        if ($search !== '') {
            $searchLower = strtolower($search);
            $filtered = $filtered->filter(function ($item) use ($searchLower) {
                return str_contains(strtolower($item->OwnerName ?? ''), $searchLower)
                    || str_contains(strtolower($item->FatherHusbandName ?? ''), $searchLower)
                    || str_contains(strtolower($item->MobileNo ?? ''), $searchLower)
                    || str_contains(strtolower($item->RegistrationNo ?? ''), $searchLower)
                    || str_contains(strtolower($item->PPPId ?? ''), $searchLower)
                    || str_contains(strtolower($item->FlatNo ?? ''), $searchLower);
            });
        }

        $records = $filtered->values();
        $filename = 'Category_Beneficiaries_' . ($selectedCategory ?: 'all') . '_' . date('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        return response()->stream(function () use ($records) {
            $handle = fopen('php://output', 'w');
            fputs($handle, "\xEF\xBB\xBF"); // UTF-8 BOM
            fputcsv($handle, ['Sr. No.', 'Registration ID', 'Beneficiary Name', 'Father/Husband Name', 'Mobile No', 'PPP ID', 'Category', 'Village', 'Plot / Flat No', 'Phase', 'Possession Status']);

            $i = 1;
            foreach ($records as $r) {
                $resolvedCategory = match ($r->Caste) {
                    'Ghumantu' => 'Ghumantu',
                    'Widow' => 'Widow',
                    'SC' => 'Scheduled Caste (SC)',
                    default => 'Others (' . ($r->Caste ?: 'General') . ')'
                };

                fputcsv($handle, [
                    $i++,
                    $r->RegistrationNo ?? '—',
                    $r->OwnerName ?? '—',
                    $r->FatherHusbandName ?? '—',
                    $r->MobileNo ?? '—',
                    $r->PPPId ?? '—',
                    $resolvedCategory,
                    $r->VillageName ?? '—',
                    $r->FlatNo ?? '—',
                    $r->Phase ? 'Phase ' . $r->Phase : '—',
                    $r->possession_status ?? '—',
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }

    private function formatLocationDetails($owner)
    {
        if (!$owner) return $owner;

        $owner->BlockName = "Property Allotted Block: " . ($owner->BlockName ?? '—');
        $owner->VillageName = "Property Allotted Village: " . ($owner->VillageName ?? '—');
        $owner->DistrictName = "Property Allotted District: " . ($owner->DistrictName ?? '—');

        if (isset($owner->FlatNo)) {
            $owner->FlatNo = "Property Allotted Flat No: " . $owner->FlatNo;
        }
        if (isset($owner->OwnerAddress)) {
            $owner->OwnerAddress = "Applicant Address: " . $owner->OwnerAddress;
        }

        return $owner;
    }
}
