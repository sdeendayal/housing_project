<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PhysicalPossessionApplication;
use App\Models\User;
use App\Services\PossessionEligibilityService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class PpOfficerApiController extends Controller
{
    /**
     * [Dashboard API]
     * Site Engineer ka dashboard data return karta hai.
     */
    public function dashboard(Request $request)
    {
        // 1. Current logged-in officer fetch karein
        $officer = Auth::user();
        $phase = $request->input('phase');
        
        // 3. Officer ke district ki applications ka query builder nikaalein
        $query = PhysicalPossessionApplication::query()
            ->where('physical_possession_applications.status', '!=', 'draft');

        if ($officer->district_id) {
            $query->where('physical_possession_applications.district_id', $officer->district_id);
        } elseif ($officer->district_name) {
            $query->where('physical_possession_applications.district_name', 'like', '%' . $officer->district_name . '%');
        }

        if ($phase) {
            $query->join('property_private_purchasers as ppp_dashboard', 'physical_possession_applications.private_purchaser_id', '=', 'ppp_dashboard.PrivatePurchaserId')
                  ->where('ppp_dashboard.phase', $phase)
                  ->select('physical_possession_applications.*');
        }

        $receiptsQuery = DB::table('cash_receipt_details')
            ->select('asset_number')
            ->selectRaw('SUM(total_paid_amount) as receipt_total')
            ->where('IsDeleted', 0)
            ->where('IsActive', 1)
            ->groupBy('asset_number');

        $baseEligibleQuery = DB::table('property_auction_detail as pad')
            ->join('property_private_purchasers as ppp', 'pad.PurchaserID', '=', 'ppp.PrivatePurchaserId')
            ->join('mmsay_eligible_beneficiaries as meb', 'ppp.ApplicationNo', '=', 'meb.application_number')
            ->leftJoin('districts as d', 'ppp.DistrictId', '=', 'd.DistrictId')
            ->leftJoin('physical_possession_applications as ppa', function ($join) {
                $join->on('pad.PurchaserID', '=', 'ppa.private_purchaser_id')
                     ->on('pad.AssetId', '=', 'ppa.asset_id');
            })
            ->leftJoinSub($receiptsQuery, 'crd', 'pad.AssetId', '=', 'crd.asset_number')
            ->where('pad.IsActive', 1)
            ->where('pad.IsDeleted', 0);

        if ($officer->district_id) {
            $baseEligibleQuery->where('ppp.DistrictId', $officer->district_id);
        } elseif ($officer->district_name) {
            $baseEligibleQuery->where('d.DistrictName', 'like', '%' . $officer->district_name . '%');
        }

        if ($phase) {
            $baseEligibleQuery->where('ppp.phase', $phase);
        }

        $baseEligibleQuery->whereRaw(PossessionEligibilityService::eligibleSql('COALESCE(pad.ReceivedAmount, 0) + COALESCE(crd.receipt_total, 0)', 'pad.FlatCost', null, 'ppp.phase'));

        // Clone baseEligibleQuery and add status filters for schedule pending
        $tempEligibleQuery = (clone $baseEligibleQuery)
            ->where(function ($q) {
                $q->whereNull('ppa.id')
                  ->orWhere('ppa.physical_possession_status', 'Eligible for Physical Possession');
            });

        $eligibleCount = $tempEligibleQuery->count();

        // 5. Har ek status (Scheduled, Verified, Rejected) ke counts nikaalein
        $stats = [
            'awaiting_schedule' => $eligibleCount,
            'scheduled' => (clone $query)->where('physical_possession_applications.physical_possession_status', 'Visit Scheduled')->count(),
            'submitted' => (clone $query)->whereIn('physical_possession_applications.physical_possession_status', ['Slot Selected', 'Physical Possession Submitted'])->count(),
            'epossession_pending' => (clone $query)->where('physical_possession_applications.physical_possession_status', 'Site Verified')->count(),
            'verified' => (clone $query)->where('physical_possession_applications.physical_possession_status', 'Verified')->count(),
            'rejected' => (clone $query)->where('physical_possession_applications.physical_possession_status', 'Rejected')->count(),
        ];
        // Calculate total directly from database table query
        $stats['total'] = $baseEligibleQuery->count();

        // 6. Last 7 Days ka graph labels aur data taiyaar karein
        $chartLabels = [];
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $chartLabels[] = $date->format('d M');
            $chartData[] = (clone $query)->whereDate('physical_possession_applications.created_at', $date)->count();
        }

        // 7. Dashboard par recent aur pending items ki list dikhane ke liye fetch karein
        $recentApplications = (clone $query)->latest('physical_possession_applications.created_at')->take(6)->get();
        $pendingApplications = (clone $query)->where('physical_possession_applications.status', 'pending')->latest('physical_possession_applications.created_at')->take(4)->get();
        $userCount = (clone $query)->distinct()->count('physical_possession_applications.user_id');
        
        // 8. Total verified vs rejected ka percentage calculate karein
        $decided = $stats['verified'] + $stats['rejected'];
        $approvalRate = $decided > 0
            ? (int) round(($stats['verified'] / $decided) * 100)
            : 0;
        $weekTotal = array_sum($chartData);

        // 9. Final success JSON response return karein
        return response()->json([
            'success' => true,
            'officer' => [
                'id' => $officer->id,
                'name' => $officer->name,
                'district_id' => $officer->district_id,
                'district_name' => $officer->district_name,
            ],
            'stats' => $stats,
            'chart' => [
                'labels' => $chartLabels,
                'data' => $chartData,
            ],
            'recent_applications' => $recentApplications,
            'pending_applications' => $pendingApplications,
            'user_count' => $userCount,
            'approval_rate' => $approvalRate,
            'week_total' => $weekTotal,
        ]);
    }

    /**
     * [Slots Capacity API]
     * Selected date par total verified slot bookings return karti hai.
     */
    public function getSlotCapacity(Request $request)
    {
        $request->validate(['date' => 'required|date_format:Y-m-d']);
        $officer = Auth::user();
        $date = $request->input('date');

        $query = PhysicalPossessionApplication::query()
            ->where('status', 'approved')
            ->whereNotNull('citizen_visit_date')
            ->whereDate('citizen_visit_date', $date);

        if ($officer->district_id) {
            $query->where('district_id', $officer->district_id);
        } elseif ($officer->district_name) {
            $query->where('district_name', 'like', '%' . $officer->district_name . '%');
        }

        $bookings = $query->selectRaw('HOUR(citizen_visit_date) as hour, COUNT(*) as count')
            ->groupBy('hour')
            ->pluck('count', 'hour')
            ->toArray();

        return response()->json([
            'success' => true,
            'bookings' => $bookings,
        ]);
    }

    /**
     * [Users List API]
     * District ke citizens ki list return karti hai.
     */
    public function users(Request $request)
    {
        $officer = Auth::user();

        $query = PhysicalPossessionApplication::query()
            ->where('status', '!=', 'draft');

        if ($officer->district_id) {
            $query->where('district_id', $officer->district_id);
        } elseif ($officer->district_name) {
            $query->where('district_name', 'like', '%' . $officer->district_name . '%');
        }

        // Extract unique users linked with application forms
        $userIds = (clone $query)->distinct()->pluck('user_id');
        $users = User::whereIn('id', $userIds)->get(['id', 'name', 'mobile', 'email', 'created_at']);

        return response()->json([
            'success' => true,
            'users' => $users,
        ]);
    }

    /**
     * [Reports API]
     * Monthly status statistics return karti hai chart render karne ke liye.
     */
    public function reports(Request $request)
    {
        $officer = Auth::user();

        $query = PhysicalPossessionApplication::query()
            ->where('status', '!=', 'draft');

        if ($officer->district_id) {
            $query->where('district_id', $officer->district_id);
        } elseif ($officer->district_name) {
            $query->where('district_name', 'like', '%' . $officer->district_name . '%');
        }

        $monthlyStats = [];
        // Past 6 months loop to fetch stats dynamically
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthlyStats[] = [
                'label' => $month->format('M Y'),
                'total' => (clone $query)->whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)->count(),
                'approved' => (clone $query)->where('status', 'approved')
                    ->whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)->count(),
                'rejected' => (clone $query)->where('status', 'rejected')
                    ->whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)->count(),
            ];
        }

        return response()->json([
            'success' => true,
            'monthly_stats' => $monthlyStats,
        ]);
    }

    /**
     * [Eligibility List API]
     * Paginated candidates show karta hai jinhone paid >= 40,000 kiya hai aur initiation pending hai.
     */
    public function eligibilityList(Request $request)
    {
        // 1. Current officer fetch karein
        $officer = Auth::user();
        $phase = $request->input('phase');

        // 2. Candidate mapping query generate karein
        $receiptsQuery = DB::table('cash_receipt_details')
            ->select('asset_number')
            ->selectRaw('SUM(total_paid_amount) as receipt_total')
            ->where('IsDeleted', 0)
            ->where('IsActive', 1)
            ->groupBy('asset_number');

        $tempQuery = DB::table('property_auction_detail as pad')
            ->join('property_private_purchasers as ppp', 'pad.PurchaserID', '=', 'ppp.PrivatePurchaserId')
            ->join('mmsay_eligible_beneficiaries as meb', 'ppp.ApplicationNo', '=', 'meb.application_number')
            ->leftJoin('districts as d', 'ppp.DistrictId', '=', 'd.DistrictId')
            ->leftJoin('property_registration as pr', 'pad.AssetId', '=', 'pr.AssetId')
            ->leftJoin('physical_possession_applications as ppa', function ($join) {
                $join->on('pad.PurchaserID', '=', 'ppa.private_purchaser_id')
                     ->on('pad.AssetId', '=', 'ppa.asset_id');
            })
            ->leftJoinSub($receiptsQuery, 'crd', 'pad.AssetId', '=', 'crd.asset_number')
            ->where('pad.IsActive', 1)
            ->where('pad.IsDeleted', 0);

        // 3. Search and District filters apply karein
        if ($officer->district_id) {
            $tempQuery->where('ppp.DistrictId', $officer->district_id);
        } elseif ($officer->district_name) {
            $tempQuery->where('d.DistrictName', 'like', '%' . $officer->district_name . '%');
        }

        if ($phase) {
            $tempQuery->where('ppp.phase', $phase);
        }

        $search = $request->input('search');
        if ($search) {
            $tempQuery->where(function($q) use ($search) {
                $q->where('ppp.PrivatePurchaserName', 'like', "%{$search}%")
                  ->orWhere('ppp.MobileNo', 'like', "%{$search}%")
                  ->orWhere('ppp.PPPId', 'like', "%{$search}%")
                  ->orWhere('ppp.ApplicationNo', 'like', "%{$search}%");
            });
        }

        // 4. Financial paid summation fields select karein
        $tempQuery->select([
            'pad.PropertyAuctionId',
            'pad.AssetId',
            'pad.PurchaserID',
            'pad.FlatCost',
            'pad.ReceivedAmount',
            'pad.BalanceAmount',
            'ppp.PrivatePurchaserName',
            'ppp.PurchaserFatherName',
            'ppp.Address',
            'ppp.MobileNo',
            'ppp.ApplicationNo',
            'ppp.PPPId',
            'ppp.MemberID',
            'ppp.CasteCategoryName',
            'ppp.is_ghumantu',
            'ppp.MaritalStatus',
            'meb.category as mmsay_category',
            'meb.caste as mmsay_caste',
            'ppp.DistrictId',
            'd.DistrictName',
            'pr.AssetName',
            'pr.AssetSize',
            'pr.Unit',
            'ppa.id as application_id',
            'ppa.secure_id as application_secure_id',
            DB::raw("COALESCE(ppa.secure_id, ppp.PrivatePurchaserId) as secure_id"),
            DB::raw("COALESCE(ppa.physical_possession_status, 'Eligible for Physical Possession') as physical_possession_status"),
            'ppp.phase as phase',
            DB::raw("COALESCE(pad.ReceivedAmount, 0) + COALESCE(crd.receipt_total, 0) as total_paid")
        ]);

        // 5. Wrap query in a subquery structure (SQLite compatibility logic)
        $purchaserQuery = DB::table(DB::raw("({$tempQuery->toSql()}) as temp"))
            ->mergeBindings($tempQuery)
            ->whereRaw(PossessionEligibilityService::eligibleSql('temp.total_paid', 'temp.FlatCost', null, 'temp.phase'));

        // Apply status/type filter if provided
        $status = $request->input('status') ?? $request->input('type');
        




        if ($status) {
            $statusLower = strtolower($status);
            if (in_array($statusLower, ['awaiting', 'awaiting_schedule', 'eligible', 'not_initiated'])) {
                $purchaserQuery->where(function ($q) {
                    $q->whereNull('temp.physical_possession_status')
                      ->orWhere('temp.physical_possession_status', 'Eligible for Physical Possession');
                });
            } elseif (in_array($statusLower, ['scheduled', 'visit scheduled'])) {
                $purchaserQuery->where('temp.physical_possession_status', 'Visit Scheduled');
            } elseif (in_array($statusLower, ['submitted', 'pending', 'pending_verify', 'physical possession submitted'])) {
                $purchaserQuery->whereIn('temp.physical_possession_status', ['Slot Selected', 'Physical Possession Submitted']);
            } elseif (in_array($statusLower, ['epossession_pending', 'site_verified', 'site verified'])) {
                $purchaserQuery->where('temp.physical_possession_status', 'Site Verified');
            } elseif (in_array($statusLower, ['approved', 'verified'])) {
                $purchaserQuery->where('temp.physical_possession_status', 'Verified');
            } elseif (in_array($statusLower, ['rejected'])) {
                $purchaserQuery->where('temp.physical_possession_status', 'Rejected');
            } else {
                $purchaserQuery->where('temp.physical_possession_status', $status);
            }
        }
        $purchasers = $purchaserQuery->paginate(25)->withQueryString();
        $purchasers->getCollection()->transform(function ($item) {
            if (isset($item->secure_id)) {
                $item->secure_id = (string) $item->secure_id;
            }
            if (isset($item->physical_possession_status)) {
                $item->physical_possession_status = \App\Models\PhysicalPossessionApplication::getDisplayStatus($item->physical_possession_status);
            }
            
            // Dynamically calculate and assign category for consistency in API response
            $isGhumantu = ((int) ($item->is_ghumantu ?? 0) === 1);
            $isWidow = ($item->mmsay_category === 'W') || str_contains(strtolower($item->CasteCategoryName ?? ''), 'widow') || str_contains(strtolower($item->MaritalStatus ?? ''), 'widow');
            $isSC = ($item->mmsay_category === 'SC') || 
                    (str_contains(strtolower($item->mmsay_caste ?? ''), 'scheduled')) || 
                    (str_contains(strtolower($item->mmsay_caste ?? ''), 'sc')) || 
                    (str_contains(strtolower($item->CasteCategoryName ?? ''), 'scheduled')) || 
                    (str_contains(strtolower($item->CasteCategoryName ?? ''), 'sc'));

            if ($isGhumantu) {
                $item->mmsay_category = 'GJ';
            } elseif ($isWidow) {
                $item->mmsay_category = 'W';
            } elseif ($isSC) {
                $item->mmsay_category = 'SC';
            } else {
                $item->mmsay_category = 'OTHER';
            }
            return $item;
        });

        // 6. JSON output load karein
        return response()->json([
            'success' => true,
            'purchasers' => $purchasers,
        ]);
    }

    /**
     * Get count of active bookings for the officer's district on a selected date.
     */
    public function getSlotCapacityCheck(Request $request)
    {
        $request->validate([
            'date' => 'required|date_format:Y-m-d',
            'exclude_id' => 'nullable|integer',
        ]);

        $date = $request->input('date');
        $excludeId = $request->input('exclude_id', 0);
        $officer = Auth::user();
        
        $districtId = $officer->district_id;
        if (!$districtId) {
            return response()->json(['success' => false, 'message' => 'Officer district not defined.'], 400);
        }

        // Return count of bookings for each hour (9 to 16) on this date
        $counts = [];
        for ($hour = 9; $hour <= 16; $hour++) {
            $slotStart = Carbon::parse($date . ' ' . sprintf('%02d:00:00', $hour));
            $slotEnd = $slotStart->copy()->addHour();
            
            $count = DB::table('physical_possession_applications')
                ->where('district_id', $districtId)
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
                        $sub->whereIn('physical_possession_status', ['Physical Possession Submitted', 'Verified'])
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
     * Show scheduling details for a purchaser.
     */
    public function scheduleForm($idOrNo)
    {
        $application = $this->getOrBuildApplication($idOrNo, false);
        if (!$application) {
            return response()->json(['success' => false, 'message' => 'Applicant and property details not found.'], 404);
        }

        if (in_array($application->physical_possession_status, ['Slot Selected', 'Verified', 'Rejected'])) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot schedule or update schedule after slot is confirmed by citizen or verified.'
            ], 400);
        }

        $officer = Auth::user();

        // Check district authorization for all cases
        if ($officer->district_id && $application->district_id && (int) $application->district_id !== (int) $officer->district_id) {
            $officerDistrict = DB::table('districts')->where('DistrictId', $officer->district_id)->value('DistrictName') ?? 'your assigned district';
            return response()->json([
                'success' => false,
                'message' => "Unauthorized Access: The applicant belongs to district '" . ($application->district_name ?? 'Unknown') . "', but you are assigned to " . $officerDistrict . " District."
            ], 403);
        }

        // Fetch comprehensive property and allotment details
        $property = DB::table('property_registration as pr')
            ->leftJoin('cities as c', 'pr.CityId', '=', 'c.CityId')
            ->leftJoin('sectors as s', 'pr.SectorId', '=', 's.SectorId')
            ->leftJoin('districts as d', 'pr.DistrictId', '=', 'd.DistrictId')
            ->leftJoin('property_auction_detail as pad', 'pr.AssetId', '=', 'pad.AssetId')
            ->leftJoin('property_private_purchasers as ppp', 'pad.PurchaserID', '=', 'ppp.PrivatePurchaserId')
            ->where('pr.AssetId', $application->asset_id)
            ->select([
                'pr.AssetId',
                'pr.AssetName',
                'pr.AssetSize',
                'pr.Unit',
                'pr.BranchId as pr_branch_id',
                'pr.DistrictId as pr_district_id',
                'pr.CityId as pr_city_id',
                'pr.SectorId as pr_sector_id',
                'c.CityName',
                's.SectorName',
                'd.DistrictName',
                'pad.PropertyAuctionId as pad_property_auction_id',
                'pad.FlatCost',
                'pad.ReceivedAmount',
                'pad.BalanceAmount',
                'ppp.PrivatePurchaserId as ppp_private_id',
                'ppp.Flat_Id as ppp_flat_id',
                'ppp.PrivatePurchaserName',
                'ppp.PurchaserFatherName',
                'ppp.MobileNo',
                'ppp.Address',
                'ppp.ApplicationNo as purchaser_app_no',
                'ppp.PPPId as purchaser_ppp_id',
                'ppp.MemberID as purchaser_member_id',
                'ppp.CasteCategoryName as purchaser_category',
                'ppp.MaritalStatus as purchaser_marital_status',
                'ppp.CreateDate as purchaser_reg_date',
            ])
            ->first();

        if (!$property) {
            return response()->json(['success' => false, 'message' => 'Applicant and property details not found.'], 404);
        }

        /**
         * Fallback (temporary):
         * Some assets don't have a reliable `property_auction_detail.PurchaserID` link yet,
         * which makes PPP/Member fields come back null.
         *
         * For now, match by `asset_id` ⇢ `property_private_purchasers.Flat_Id` and hydrate
         * missing personal fields from there.
         */
        $flatIdCandidate = $application->flat_id
            ?? ($property->ppp_flat_id ?? null)
            ?? (is_numeric($application->asset_id) ? (int) $application->asset_id : null);

        if ($flatIdCandidate) {
            $purchaserByFlat = DB::table('property_private_purchasers as ppp')
                ->where('ppp.Flat_Id', $flatIdCandidate)
                ->where('ppp.IsActive', 1)
                ->where('ppp.IsDeleted', 0)
                ->select([
                    'ppp.PrivatePurchaserName',
                    'ppp.PurchaserFatherName',
                    'ppp.MobileNo',
                    'ppp.Address',
                    'ppp.ApplicationNo as purchaser_app_no',
                    'ppp.PPPId as purchaser_ppp_id',
                    'ppp.MemberID as purchaser_member_id',
                    'ppp.CasteCategoryName as purchaser_category',
                    'ppp.MaritalStatus as purchaser_marital_status',
                    'ppp.CreateDate as purchaser_reg_date',
                ])
                ->first();

            if ($purchaserByFlat) {
                foreach ((array) $purchaserByFlat as $k => $v) {
                    if (!property_exists($property, $k) || $property->{$k} === null || $property->{$k} === '') {
                        $property->{$k} = $v;
                    }
                }

                // Keep these core fields consistent too (only when missing).
                if (($property->PrivatePurchaserName ?? null) === null && ($purchaserByFlat->PrivatePurchaserName ?? null)) {
                    $property->PrivatePurchaserName = $purchaserByFlat->PrivatePurchaserName;
                }
                if (($property->PurchaserFatherName ?? null) === null && ($purchaserByFlat->PurchaserFatherName ?? null)) {
                    $property->PurchaserFatherName = $purchaserByFlat->PurchaserFatherName;
                }
                if (($property->MobileNo ?? null) === null && ($purchaserByFlat->MobileNo ?? null)) {
                    $property->MobileNo = $purchaserByFlat->MobileNo;
                }
                if (($property->Address ?? null) === null && ($purchaserByFlat->Address ?? null)) {
                    $property->Address = $purchaserByFlat->Address;
                }
            }
        }

        // Hydrate application model fields from the joined details where they are currently null.
        $applicationDirty = false;

        if (empty($application->private_purchaser_id) && !empty($property->ppp_private_id)) {
            $application->private_purchaser_id = $property->ppp_private_id;
            $applicationDirty = true;
        }

        if (empty($application->district_id) && !empty($property->pr_district_id)) {
            $application->district_id = $property->pr_district_id;
            $applicationDirty = true;
        }

        if (empty($application->district_name) && !empty($property->DistrictName)) {
            $application->district_name = $property->DistrictName;
            $applicationDirty = true;
        }

        if ($applicationDirty && $application->exists) {
            $application->save();
        }

        if ($officer->district_id && (int) $application->district_id !== (int) $officer->district_id) {
            $officerDistrict = DB::table('districts')->where('DistrictId', $officer->district_id)->value('DistrictName') ?? 'your assigned district';
            return response()->json([
                'success' => false,
                'message' => "Unauthorized Access: The applicant belongs to district '" . ($application->district_name ?? 'Unknown') . "', but you are assigned to " . $officerDistrict . " District."
            ], 403);
        }

        if ($application->physical_possession_status !== 'Visit Scheduled') {
            if (!$this->validatePossessionEligibility($application, $officer, $errorMessage)) {
                return response()->json([
                    'success' => false,
                    'message' => $errorMessage,
                ], 422);
            }
        }

        $initialDeposit = 0.0;
        $installmentPaid = 0.0;
        if ($property) {
            $initialDeposit = (float) ($property->ReceivedAmount ?? 0);
            $assetId = $property->AssetId;
            if ($assetId) {
                $cashReceiptPaid = (float) DB::table('cash_receipt_details')
                    ->where('asset_number', $assetId)
                    ->where('IsDeleted', 0)
                    ->where('IsActive', 1)
                    ->sum('total_paid_amount');

                $installmentPaid = $cashReceiptPaid;
            }
        }
        $totalReceived = $initialDeposit + $installmentPaid;
        $balanceAmount = $property ? (float) ($property->FlatCost ?? 0) - $totalReceived : 0.0;

        $application->load(['statusLogs.changer']);
        $application->physical_possession_status = \App\Models\PhysicalPossessionApplication::getDisplayStatus($application->physical_possession_status);

        return response()->json([
            'success' => true,
            'application' => $application,
            'property' => $property,
            'financials' => [
                'initial_deposit' => $initialDeposit,
                'installment_paid' => $installmentPaid,
                'total_received' => $totalReceived,
                'balance_amount' => $balanceAmount,
            ]
        ]);
    }

    /**
     * Save meeting schedule and mark as "Visit Scheduled".
     */
    public function scheduleSave(Request $request, $secure_id)
    {
        $application = $this->getOrBuildApplication($secure_id, true);
        if (!$application) {
            return response()->json(['success' => false, 'message' => 'Application not found.'], 404);
        }

        $officer = Auth::user();
        // Check district authorization for all cases, and full eligibility/payment for unscheduled cases
        if ($officer->district_id && (int) $application->district_id !== (int) $officer->district_id) {
            $officerDistrict = DB::table('districts')->where('DistrictId', $officer->district_id)->value('DistrictName') ?? 'your assigned district';
            return response()->json([
                'success' => false,
                'message' => "Unauthorized Access: The applicant belongs to district '" . ($application->district_name ?? 'Unknown') . "', but you are assigned to " . $officerDistrict . " District."
            ], 403);
        }
        if (in_array($application->physical_possession_status, ['Slot Selected', 'Verified', 'Rejected'])) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot schedule or update schedule after slot is confirmed by citizen or verified.'
            ], 400);
        }
        if ($application->physical_possession_status !== 'Visit Scheduled') {
            if (!$this->validatePossessionEligibility($application, $officer, $errorMessage)) {
                return response()->json([
                    'success' => false,
                    'message' => $errorMessage,
                ], 422);
            }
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


        $purchaserId = $application->private_purchaser_id;

        $purchaser = DB::table('property_private_purchasers as ppp')
            ->join('property_auction_detail as pad', 'ppp.PrivatePurchaserId', '=', 'pad.PurchaserID')
            ->leftJoin('districts as d', 'ppp.DistrictId', '=', 'd.DistrictId')
            ->where('ppp.PrivatePurchaserId', $purchaserId)
            ->select('ppp.*', 'pad.AssetId', 'pad.FlatCost', 'pad.ReceivedAmount', 'pad.BalanceAmount', 'd.DistrictName')
            ->first();

        if (!$purchaser) {
            return response()->json(['success' => false, 'message' => 'Applicant details not found.'], 404);
        }

        $dateTime1 = Carbon::parse($request->slot_date_1 . ' ' . $request->slot_time_1);
        $dateTime2 = Carbon::parse($request->slot_date_2 . ' ' . $request->slot_time_2);
        $dateTime3 = Carbon::parse($request->slot_date_3 . ' ' . $request->slot_time_3);

        $now = now();
        $todayStr = $now->toDateString();
        $currentHour = $now->hour;

        foreach ([$dateTime1, $dateTime2, $dateTime3] as $idx => $dt) {
            $slotNum = $idx + 1;
            
            // Ensure the date-time is not in the past
            if ($dt->isPast()) {
                return response()->json(['success' => false, 'message' => "Slot {$slotNum} time cannot be in the past."], 422);
            }
            
            // Or specifically check if it's today and the hour is less than or equal to current hour
            if ($dt->toDateString() === $todayStr && $dt->hour <= $currentHour) {
                return response()->json(['success' => false, 'message' => "Slot {$slotNum} time cannot be in the past."], 422);
            }
            
            // Ensure it's between 09:00 AM and 05:00 PM (hour 9 to 16)
            if ($dt->hour < 9 || $dt->hour > 16) {
                return response()->json(['success' => false, 'message' => "Slot {$slotNum} must be between 09:00 AM and 05:00 PM."], 422);
            }
        }

        if (
            ($dateTime1->toDateString() === $dateTime2->toDateString() && $dateTime1->format('H:i') === $dateTime2->format('H:i')) ||
            ($dateTime1->toDateString() === $dateTime3->toDateString() && $dateTime1->format('H:i') === $dateTime3->format('H:i')) ||
            ($dateTime2->toDateString() === $dateTime3->toDateString() && $dateTime2->format('H:i') === $dateTime3->format('H:i'))
        ) {
            return response()->json(['success' => false, 'message' => 'You cannot select the same date and time for more than one slot.'], 422);
        }

        $excludeId = $application->id;
        $districtId = $purchaser->DistrictId;

        // Capacity slot check (max 10 people per 1-hour window per district)
        foreach ([$dateTime1, $dateTime2, $dateTime3] as $idx => $dt) {
            $slotStart = $dt->copy()->startOfHour();
            $slotEnd = $slotStart->copy()->addHour();

            $existingCount = DB::table('physical_possession_applications')
                ->where('district_id', $districtId)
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
                        $sub->whereIn('physical_possession_status', ['Physical Possession Submitted', 'Verified'])
                            ->whereBetween('citizen_visit_date', [$slotStart, $slotEnd]);
                    });
                })
                ->count();

            if ($existingCount >= 10) {
                $slotNum = $idx + 1;
                return response()->json([
                    'success' => false,
                    'message' => "Slot {$slotNum} (" . $dt->format('d M Y, h:i A') . ") has {$existingCount} visits scheduled. Maximum 10 visits allowed per hour in your district."
                ], 422);
            }
        }

        // Link/create citizen user account so they can log in via OTP
        $user = User::where('private_purchaser_id', $purchaserId)
            ->orWhere('mobile', $purchaser->MobileNo)
            ->first();

        if (!$user) {
            $user = User::create([
                'name' => $purchaser->PrivatePurchaserName,
                'mobile' => $purchaser->MobileNo,
                'role' => 'citizen',
                'private_purchaser_id' => $purchaserId,
            ]);
        } else {
            if (empty($user->private_purchaser_id)) {
                $user->private_purchaser_id = $purchaserId;
                $user->save();
            }
        }

        $oldStatus = $application->physical_possession_status;
        
        // Save application data
        $application->update([
            'user_id' => $user->id,
            'district_id' => $purchaser->DistrictId,
            'district_name' => $purchaser->DistrictName,
            'mobile' => $purchaser->MobileNo,
            'applicant_name' => $purchaser->PrivatePurchaserName,
            'father_name' => $purchaser->PurchaserFatherName,
            'address' => $purchaser->Address,
            'flat_cost' => $purchaser->FlatCost,
            'received_amount' => $purchaser->ReceivedAmount,
            'balance_amount' => $purchaser->BalanceAmount,
            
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

        $officer = Auth::user();

        \App\Models\ApplicationStatusLog::create([
            'application_id' => $application->id,
            'asset_id' => $application->asset_id,
            'old_status' => $oldStatus,
            'new_status' => 'Visit Scheduled',
            'remarks' => 'Visit scheduled by Site Engineer (API). Offered slots: Slot 1: ' . $dateTime1->format('d M Y - h:i A') . ', Slot 2: ' . $dateTime2->format('d M Y - h:i A') . ', Slot 3: ' . $dateTime3->format('d M Y - h:i A'),
            'changed_by_type' => 'officer',
            'changed_by_id' => $officer->id,
        ]);

        \App\Models\SiteEnggStatus::create([
            'application_id' => $application->id,
            'application_number' => $application->application_number,
            'site_engg_user_id' => $officer->id,
            'site_engg_name' => $officer->name,
            'site_engg_email' => $officer->email,
            'site_engg_mobile' => $officer->mobile ?? null,
            'status' => 'Visit Scheduled',
            'remarks' => $request->visit_instructions ?? 'Visit scheduled by Site Engineer (API).',
        ]);

        // Send SMS notification
        $smsService = app(\App\Services\LoginOtpSmsService::class);
        $smsConfig = config('otp-login.mmsay_possession_scheduled_sms');
        if ($smsConfig && !empty($application->mobile)) {
            $message = $smsConfig['message'];
            // Replace the {#alp#} with the application number
            $pos = strpos($message, '{#alp#}');
            if ($pos !== false) {
                $message = substr_replace($message, $application->application_number, $pos, strlen('{#alp#}'));
            }

            $smsService->sendCustomMessage(
                $application->mobile,
                $message,
                $smsConfig['template_id'],
                'MMSAY Possession Schedule API '.$application->application_number
            );
        }

        Log::info("SMS Notification via API: Physical Possession visit scheduled for applicant {$application->applicant_name}");
        $application->physical_possession_status = \App\Models\PhysicalPossessionApplication::getDisplayStatus($application->physical_possession_status);

        return response()->json([
            'success' => true,
            'message' => 'Physical Possession visit has been successfully scheduled.',
            'application' => $application,
        ]);
    }

    /**
     * Display list of all physical possession applications.
     */
    public function applications(Request $request)
    {
        $officer = Auth::user();
        $phase = $request->input('phase');

        $query = PhysicalPossessionApplication::query()
            ->whereNotNull('physical_possession_status');
        $status = $request->input('status');
        $search = $request->input('search');

        $mappedStatus = null;
        if ($status) {
            $mappedStatus = match ($status) {
                'awaiting_schedule', 'awaiting', 'eligible' => 'Eligible for Physical Possession',
                'scheduled' => 'Visit Scheduled',
                'submitted', 'Physical Possession Submitted' => ['Slot Selected', 'Physical Possession Submitted'],
                'epossession_pending' => 'Site Verified',
                'verified' => 'Verified',
                'rejected' => 'Rejected',
                default => $status
            };
        }

        if (!$status || $status === 'all' || $mappedStatus === 'Eligible for Physical Possession') {
            $receiptsQuery = DB::table('cash_receipt_details')
                ->select('asset_number')
                ->selectRaw('SUM(total_paid_amount) as receipt_total')
                ->where('IsDeleted', 0)
                ->where('IsActive', 1)
                ->groupBy('asset_number');

            $query = DB::table('property_auction_detail as pad')
                ->join('property_private_purchasers as ppp', 'pad.PurchaserID', '=', 'ppp.PrivatePurchaserId')
                ->join('mmsay_eligible_beneficiaries as meb', 'ppp.ApplicationNo', '=', 'meb.application_number')
                ->leftJoin('districts as d', 'ppp.DistrictId', '=', 'd.DistrictId')
                ->leftJoin('physical_possession_applications as ppa', function ($join) {
                    $join->on('pad.PurchaserID', '=', 'ppa.private_purchaser_id')
                         ->on('pad.AssetId', '=', 'ppa.asset_id');
                })
                ->leftJoinSub($receiptsQuery, 'crd', 'pad.AssetId', '=', 'crd.asset_number')
                ->where('pad.IsActive', 1)
                ->where('pad.IsDeleted', 0)
                ->whereRaw(PossessionEligibilityService::eligibleSql('COALESCE(pad.ReceivedAmount, 0) + COALESCE(crd.receipt_total, 0)', 'pad.FlatCost', null, 'ppp.phase'));

            if ($mappedStatus === 'Eligible for Physical Possession') {
                $query->where(function ($q) {
                    $q->whereNull('ppa.id')
                      ->orWhere('ppa.physical_possession_status', 'Eligible for Physical Possession');
                });
            }

            if ($officer->district_id) {
                $query->where('ppp.DistrictId', $officer->district_id);
            } elseif ($officer->district_name) {
                $query->where('d.DistrictName', 'like', '%' . $officer->district_name . '%');
            }

            if ($phase) {
                $query->where('ppp.phase', $phase);
            }

            if ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('ppp.PrivatePurchaserName', 'like', "%{$search}%")
                      ->orWhere('ppp.MobileNo', 'like', "%{$search}%")
                      ->orWhere('ppp.PPPId', 'like', "%{$search}%")
                      ->orWhere('ppp.ApplicationNo', 'like', "%{$search}%");
                });
            }

            $query->select([
                'ppa.id as id',
                DB::raw("COALESCE(ppa.secure_id, ppp.PrivatePurchaserId) as secure_id"),
                'pad.AssetId as asset_id',
                'pad.PurchaserID as private_purchaser_id',
                'pad.FlatCost as flat_cost',
                'pad.ReceivedAmount as received_amount',
                'pad.BalanceAmount as balance_amount',
                'ppp.PrivatePurchaserName as applicant_name',
                'ppp.PurchaserFatherName as father_name',
                'ppp.Address as address',
                'ppp.MobileNo as mobile',
                DB::raw("CONCAT('PP-', YEAR(CURDATE()), '-', ppp.ApplicationNo) as application_number"),
                'ppp.PPPId as ppp_id',
                'ppp.DistrictId as district_id',
                'd.DistrictName as district_name',
                'ppp.phase as purchaser_phase',
                DB::raw("COALESCE(ppa.physical_possession_status, 'Eligible for Physical Possession') as physical_possession_status"),
                'ppa.meeting_slot as meeting_slot',
                'ppa.visit_slot_1 as visit_slot_1',
                'ppa.visit_slot_2 as visit_slot_2',
                'ppa.visit_slot_3 as visit_slot_3',
            ]);

            $applications = $query->paginate(25)->withQueryString();
        } else {
            $query = PhysicalPossessionApplication::query()
                ->leftJoin('property_private_purchasers as ppp_apps', 'physical_possession_applications.private_purchaser_id', '=', 'ppp_apps.PrivatePurchaserId')
                ->whereNotNull('physical_possession_applications.physical_possession_status')
                ->select('physical_possession_applications.*', 'ppp_apps.phase as purchaser_phase');

            if ($officer->district_id) {
                $query->where('physical_possession_applications.district_id', $officer->district_id);
            } elseif ($officer->district_name) {
                $query->where('physical_possession_applications.district_name', 'like', '%' . $officer->district_name . '%');
            }

            if ($phase) {
                $query->where('ppp_apps.phase', $phase);
            }

            if (is_array($mappedStatus)) {
                $query->whereIn('physical_possession_applications.physical_possession_status', $mappedStatus);
            } else {
                $query->where('physical_possession_applications.physical_possession_status', $mappedStatus);
            }

            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('physical_possession_applications.applicant_name', 'like', "%{$search}%")
                      ->orWhere('physical_possession_applications.mobile', 'like', "%{$search}%")
                      ->orWhere('physical_possession_applications.application_number', 'like', "%{$search}%");
                });
            }

            $applications = $query->latest('physical_possession_applications.created_at')->paginate(25)->withQueryString();
        }

        $applications->getCollection()->transform(function ($item) {
            if (isset($item->secure_id)) {
                $item->secure_id = (string) $item->secure_id;
            }
            if (isset($item->physical_possession_status)) {
                $item->physical_possession_status = \App\Models\PhysicalPossessionApplication::getDisplayStatus($item->physical_possession_status);
            }
            return $item;
        });

        return response()->json([
            'success' => true,
            'applications' => $applications,
        ]);
    }
    public function verifyForm(PhysicalPossessionApplication $application)
    {
        $officer = Auth::user();

        // Check if officer is allowed to view (belongs to same district)
        if ($officer->district_id && (int) $application->district_id !== (int) $officer->district_id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized access to application in another district.'], 403);
        }

        // Fetch comprehensive property and allotment details
        $property = DB::table('property_registration as pr')
            ->leftJoin('cities as c', 'pr.CityId', '=', 'c.CityId')
            ->leftJoin('sectors as s', 'pr.SectorId', '=', 's.SectorId')
            ->leftJoin('districts as d', 'pr.DistrictId', '=', 'd.DistrictId')
            ->leftJoin('property_auction_detail as pad', 'pr.AssetId', '=', 'pad.AssetId')
            ->leftJoin('property_private_purchasers as ppp', 'pad.PurchaserID', '=', 'ppp.PrivatePurchaserId')
            ->where('pr.AssetId', $application->asset_id)
            ->select([
                'pr.AssetId',
                'pr.AssetName',
                'pr.AssetSize',
                'pr.Unit',
                'c.CityName',
                's.SectorName',
                'd.DistrictName',
                'pad.FlatCost',
                'pad.ReceivedAmount',
                'pad.BalanceAmount',
                'ppp.ApplicationNo as purchaser_app_no',
                'ppp.PPPId as purchaser_ppp_id',
                'ppp.MemberID as purchaser_member_id',
                'ppp.CasteCategoryName as purchaser_category',
                'ppp.MaritalStatus as purchaser_marital_status',
                'ppp.CreateDate as purchaser_reg_date',
            ])
            ->first();

        $initialDeposit = 0.0;
        $installmentPaid = 0.0;
        if ($property) {
            $initialDeposit = (float) ($property->ReceivedAmount ?? 0);
            $assetId = $property->AssetId;
            if ($assetId) {
                $cashReceiptPaid = (float) DB::table('cash_receipt_details')
                    ->where('asset_number', $assetId)
                    ->where('IsDeleted', 0)
                    ->where('IsActive', 1)
                    ->sum('total_paid_amount');

                $installmentPaid = $cashReceiptPaid;
            }
        }
        $totalReceived = $initialDeposit + $installmentPaid;
        $balanceAmount = $property ? (float) ($property->FlatCost ?? 0) - $totalReceived : 0.0;

        $application->load(['statusLogs.changer']);
        $application->physical_possession_status = \App\Models\PhysicalPossessionApplication::getDisplayStatus($application->physical_possession_status);

        return response()->json([
            'success' => true,
            'application' => $application,
            'property' => $property,
            'financials' => [
                'initial_deposit' => $initialDeposit,
                'installment_paid' => $installmentPaid,
                'total_received' => $totalReceived,
                'balance_amount' => $balanceAmount,
            ]
        ]);
    }

    /**
     * Save verification decision (Approve/Reject) via API.
     */
    public function verifySave(Request $request, PhysicalPossessionApplication $application)
    {
        $officer = Auth::user();

        // Check district authorization (matching Web officerVerifySave; avoid blocking already-scheduled cases on monthly escalation)
        if ($officer->district_id && (int) $application->district_id !== (int) $officer->district_id) {
            $officerDistrict = DB::table('districts')->where('DistrictId', $officer->district_id)->value('DistrictName') ?? 'your assigned district';
            return response()->json([
                'success' => false,
                'message' => "Unauthorized Access: The applicant belongs to district '" . ($application->district_name ?? 'Unknown') . "', but you are assigned to " . $officerDistrict . " District."
            ], 403);
        }

        // Handle Reschedule Action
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
            $smsConfig = config('otp-login.mmsay_possession_absent_sms');
            if ($smsConfig && !empty($application->mobile)) {
                $message = $smsConfig['message'];
                // Replace the {#alp#} with the visit date
                $pos = strpos($message, '{#alp#}');
                if ($pos !== false) {
                    $message = substr_replace($message, $visitDateStr, $pos, strlen('{#alp#}'));
                }

                $smsService->sendCustomMessage(
                    $application->mobile,
                    $message,
                    $smsConfig['template_id'],
                    'MMSAY Possession Absent Reset API '.$application->application_number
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

            \App\Models\ApplicationStatusLog::create([
                'application_id' => $application->id,
                'asset_id' => $application->asset_id,
                'old_status' => $oldStatus,
                'new_status' => 'Eligible for Physical Possession',
                'remarks' => "Citizen was absent / did not attend the scheduled visit slot: {$prevSlotInfo}. Visit slot has been reset for rescheduling by Site Engineer (API).",
                'changed_by_type' => 'officer',
                'changed_by_id' => $officer->id,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Visit slot has been reset successfully for rescheduling.',
                'application' => $application,
            ]);
        }

        // Handle Reject Decision (any time)
        if ($request->input('status') === 'Rejected') {
            $request->validate([
                'remarks' => 'required|string|max:1000',
            ]);

            $oldStatus = $application->physical_possession_status;
            $application->physical_possession_status = 'Rejected';
            $application->status = 'rejected';
            $application->remarks = $request->input('remarks');
            $application->verified_by = $officer->id;
            $application->verified_at = now();
            $application->save();

            \App\Models\ApplicationStatusLog::create([
                'application_id' => $application->id,
                'asset_id' => $application->asset_id,
                'old_status' => $oldStatus,
                'new_status' => 'Rejected',
                'remarks' => 'Physical possession rejected by Site Engineer (API). Remarks: ' . $request->input('remarks'),
                'changed_by_type' => 'officer',
                'changed_by_id' => $officer->id,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Physical Possession application has been successfully rejected.',
                'application' => $application,
            ]);
        }

        $currentStatus = $application->physical_possession_status;

        if ($currentStatus === 'Site Verified') {
            // Step 2: E-Possession Verification
            $request->validate([
                'possession_certificate' => 'required|file|mimes:pdf|max:500',
                'site_engineer_file' => 'required|file|mimes:pdf|max:500',
            ]);

            if ($request->hasFile('possession_certificate')) {
                $certificate = $request->file('possession_certificate');
                $certificateName = 'cert_' . $application->id . '_' . time() . '.' . $certificate->getClientOriginalExtension();
                $memberId = trim($application->member_id);
                $memberFolder = $memberId ? preg_replace('/[^A-Za-z0-9_-]/', '', $memberId) : 'member_' . $application->id;
                $certificatePath = $certificate->storeAs('physical-possession/' . $memberFolder . '/possession_certificates', $certificateName, 'public');
                $application->possession_certificate = $certificatePath;
            }

            if ($request->hasFile('site_engineer_file')) {
                $seFile = $request->file('site_engineer_file');
                $seFileName = 'site_engg_' . $application->id . '_' . time() . '.' . $seFile->getClientOriginalExtension();
                $memberId = trim($application->member_id);
                $memberFolder = $memberId ? preg_replace('/[^A-Za-z0-9_-]/', '', $memberId) : 'member_' . $application->id;
                $seFilePath = $seFile->storeAs('physical-possession/' . $memberFolder . '/site_engineer_files', $seFileName, 'public');
                $application->site_engineer_file = $seFilePath;
            }

            $application->physical_possession_status = 'Verified';
            $application->status = 'approved';
            $application->verified_by = $officer->id;
            $application->verified_at = now();
            $application->save();

            \App\Models\ApplicationStatusLog::create([
                'application_id' => $application->id,
                'asset_id' => $application->asset_id,
                'old_status' => $currentStatus,
                'new_status' => 'Verified',
                'remarks' => 'Final physical possession documents (Citizen Signed & Site Engineer file) uploaded and verified (API).',
                'changed_by_type' => 'officer',
                'changed_by_id' => $officer->id,
            ]);

            \App\Models\SiteEnggStatus::create([
                'application_id' => $application->id,
                'application_number' => $application->application_number,
                'site_engg_user_id' => $officer->id,
                'site_engg_name' => $officer->name,
                'site_engg_email' => $officer->email,
                'site_engg_mobile' => $officer->mobile ?? null,
                'status' => 'Verified',
                'remarks' => 'Final physical possession documents (Citizen Signed & Site Engineer file) uploaded and verified (API).',
            ]);

            $application->physical_possession_status = \App\Models\PhysicalPossessionApplication::getDisplayStatus($application->physical_possession_status);
            return response()->json([
                'success' => true,
                'message' => 'Physical Possession application has been successfully verified and approved.',
                'application' => $application,
            ]);

        } elseif (in_array($currentStatus, ['Slot Selected', 'Physical Possession Submitted'], true)) {
            // Step 1: Site Verification
            $request->validate([
                'latitude' => 'required|string',
                'longitude' => 'required|string',
                'plot_image' => 'required|image|mimes:jpeg,jpg,png|max:500',
                'remarks' => 'required|string|max:1000',
            ]);

            if ($request->hasFile('plot_image')) {
                $plotImage = $request->file('plot_image');
                $plotImageName = 'plot_' . $application->id . '_' . time() . '.' . $plotImage->getClientOriginalExtension();
                $memberId = trim($application->member_id);
                $memberFolder = $memberId ? preg_replace('/[^A-Za-z0-9_-]/', '', $memberId) : 'member_' . $application->id;
                $plotImagePath = $plotImage->storeAs('physical-possession/' . $memberFolder . '/plot_images', $plotImageName, 'public');
                $application->plot_image = $plotImagePath;
            }

            $application->latitude = $request->latitude;
            $application->longitude = $request->longitude;
            $application->image_capture_datetime = now();
            $application->remarks = $request->input('remarks');
            $application->physical_possession_status = 'Site Verified';
            $application->save();

            \App\Models\ApplicationStatusLog::create([
                'application_id' => $application->id,
                'asset_id' => $application->asset_id,
                'old_status' => $currentStatus,
                'new_status' => 'Site Verified',
                'remarks' => 'Site verification details (GPS, Photo with Applicant) submitted by Site Engineer (API).',
                'changed_by_type' => 'officer',
                'changed_by_id' => $officer->id,
            ]);

            \App\Models\SiteEnggStatus::create([
                'application_id' => $application->id,
                'application_number' => $application->application_number,
                'site_engg_user_id' => $officer->id,
                'site_engg_name' => $officer->name,
                'site_engg_email' => $officer->email,
                'site_engg_mobile' => $officer->mobile ?? null,
                'status' => 'Site Verified',
                'remarks' => $request->remarks,
            ]);

            $application->physical_possession_status = \App\Models\PhysicalPossessionApplication::getDisplayStatus($application->physical_possession_status);
            return response()->json([
                'success' => true,
                'message' => 'Site verification details submitted successfully. Now proceed to Step 2 (E-Possession).',
                'application' => $application,
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Verification step is only allowed when status is Slot Selected, Physical Possession Submitted, or Site Verified (Current status: ' . ($currentStatus ?? 'Unknown') . ').',
            ], 422);
        }
    }

    /**
     * Download or retrieve Possession Certificate request form PDF.
     */
    public function downloadCertificate(Request $request, PhysicalPossessionApplication $application)
    {
        $officer = Auth::user();

        // Check if officer is allowed to view (belongs to same district)
        if ($officer->district_id && (int) $application->district_id !== (int) $officer->district_id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        }

        $pdfData = $this->preparePdfData($application);

        $pdf = Pdf::loadView('physical-possession.user.pdf.prefilled-form', $pdfData)
            ->setPaper('a4');

        if ($request->has('base64')) {
            return response()->json([
                'success' => true,
                'pdf_base64' => base64_encode($pdf->output()),
                'filename' => 'Possession-Certificate-Request-'.$application->application_number.'.pdf',
            ]);
        }

        return $pdf->download('Possession-Certificate-Request-'.$application->application_number.'.pdf');
    }

    /**
     * Prepare data for Physical Possession Application PDF
     */
    private function preparePdfData(PhysicalPossessionApplication $application): array
    {
        $purchaser = DB::table('property_private_purchasers as ppp')
            ->leftJoin('property_auction_detail as pad', 'ppp.PrivatePurchaserId', '=', 'pad.PurchaserID')
            ->leftJoin('districts as d', 'ppp.DistrictId', '=', 'd.DistrictId')
            ->leftJoin('cities as c', 'ppp.CityId', '=', 'c.CityId')
            ->leftJoin('sectors as s', 'ppp.SectorId', '=', 's.SectorId')
            ->leftJoin('property_registration as pr', 'pad.AssetId', '=', 'pr.AssetId')
            ->where('ppp.PrivatePurchaserId', $application->private_purchaser_id)
            ->select([
                'ppp.*',
                'd.DistrictName',
                'c.CityName',
                's.SectorName',
                'pad.AssetId',
                'pad.FlatCost',
                'pad.ReceivedAmount',
                'pr.AssetName',
                'pr.AssetSize',
                'pr.Unit as AssetUnit',
            ])
            ->first();

        $name = $application->applicant_name;
        $district = $application->district_name;

        $plotNo = '—';
        if ($purchaser) {
            if (!empty($purchaser->Flat_Id)) {
                $plotNo = (string) $purchaser->Flat_Id;
            } elseif (!empty($purchaser->AssetId)) {
                $plotNo = (string) $purchaser->AssetId;
            } elseif (!empty($purchaser->AssetName)) {
                $plotNo = $purchaser->AssetName;
            }
        }

        $sectorName = $purchaser?->SectorName ?? '—';
        $cityName = $purchaser?->CityName ?? '—';
        $urbanEstate = strtoupper(trim($cityName !== '—' ? $cityName : ($district !== '—' ? $district : '—')));
        $officeLocation = $urbanEstate !== '—' ? $urbanEstate : strtoupper(trim($district));

        // Payment Calculation
        $flatCost = $purchaser ? ($purchaser->FlatCost ?? $application->flat_cost) : $application->flat_cost;
        $initialDeposit = $purchaser ? ($purchaser->ReceivedAmount ?? 0) : 0;
        $installmentPaid = DB::table('cash_receipt_details')
            ->where('asset_number', $application->asset_id)
            ->where('IsDeleted', 0)
            ->where('IsActive', 1)
            ->sum('total_paid_amount');

        $totalPaid = $initialDeposit + $installmentPaid;
        $pendingAmount = max(0, $flatCost - $totalPaid);

        // Base64 Plot Image for DOMPDF compatibility
        $plotImageBase64 = null;
        if ($application->plot_image && Storage::disk('public')->exists($application->plot_image)) {
            $imagePath = Storage::disk('public')->path($application->plot_image);
            if (file_exists($imagePath)) {
                $imageData = file_get_contents($imagePath);
                $mimeType = mime_content_type($imagePath);
                $plotImageBase64 = 'data:' . $mimeType . ';base64,' . base64_encode($imageData);
            }
        }

        // Get Site Engineer Name if verified
        $siteEngineerName = '—';
        if ($application->verified_by) {
            $verifyingUser = User::find($application->verified_by);
            if ($verifyingUser) {
                $siteEngineerName = $verifyingUser->name;
            }
        }

        // Base64 Logos for official header
        $haryanaEmblemBase64 = null;
        $haryanaEmblemPath = public_path('Haryana_emblem.png');
        if (file_exists($haryanaEmblemPath)) {
            $haryanaEmblemBase64 = 'data:image/png;base64,' . base64_encode(file_get_contents($haryanaEmblemPath));
        }

        $hsvpLogoBase64 = null;
        $hsvpLogoPath = public_path('hsvp-logo.jpg');
        if (file_exists($hsvpLogoPath)) {
            $hsvpLogoBase64 = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($hsvpLogoPath));
        }

        return [
            'application' => $application,
            'purchaser' => $purchaser,
            'name' => $name,
            'father_name' => $purchaser?->PurchaserFatherName ?? '—',
            'mobile' => $application->mobile,
            'address' => $purchaser?->Address ?? '—',
            'application_no' => $purchaser?->ApplicationNo ?? $application->application_number,
            'ppp_id' => $purchaser?->PPPId ?? $application->ppp_id,
            'plot_no' => $plotNo,
            'sector' => $sectorName,
            'urban_estate' => $urbanEstate,
            'office_location' => $officeLocation,
            'asset_name' => $purchaser?->AssetName ?? $application->asset_name,
            'asset_size' => $purchaser?->AssetSize ?? $application->asset_size,
            'asset_unit' => $purchaser?->AssetUnit ?? $application->asset_unit,
            'flat_cost' => $flatCost,
            'initial_deposit' => $initialDeposit,
            'installment_paid' => $installmentPaid,
            'total_paid' => $totalPaid,
            'pending_amount' => $pendingAmount,
            'member_id' => $purchaser?->MemberID ?? '—',
            'allotment_date' => $purchaser?->CreateDate ? \Carbon\Carbon::parse($purchaser->CreateDate)->format('d M Y') : '—',
            'plot_image_base64' => $plotImageBase64,
            'haryana_emblem_base64' => $haryanaEmblemBase64,
            'hsvp_logo_base64' => $hsvpLogoBase64,
            'latitude' => $application->latitude ?? '—',
            'longitude' => $application->longitude ?? '—',
            'remarks' => $application->remarks ?? '—',
            'verified_at' => $application->image_capture_datetime ? $application->image_capture_datetime->format('d M Y, h:i A') : '—',
            'site_engineer_name' => $siteEngineerName,
        ];
    }

    /**
     * [Draw Documents API]
     * Site Engineer's district draw maps/documents.
     */
    public function getDrawDocuments(Request $request)
    {
        $officer = Auth::user();
        
        if (!$officer) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized.'
            ], 401);
        }

        $districtId = $officer->district_id;
        
        if (!$districtId) {
            return response()->json([
                'success' => false,
                'message' => 'District is not assigned to your officer account.'
            ], 400);
        }

        $documents = \App\Models\PropertyDrawDocument::where('district_id', $districtId)
            ->where('IsActive', true)
            ->where('IsDeleted', false)
            ->orderBy('sort_order', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'district_id' => $districtId,
            'district_name' => $officer->district_name,
            'documents' => $documents
        ]);
    }

    /**
     * [Caste Eligibility API]
     * Site Engineer ke district ke applicants category-wise return karta hai.
     */
    public function casteEligibility(Request $request)
    {
        $officer = Auth::user();
        $phase = $request->input('phase');

        $selectedCategory = $request->input('category') ? strtoupper($request->input('category')) : null;

        $receiptsQuery = DB::table('cash_receipt_details')
            ->select('asset_number')
            ->selectRaw('SUM(total_paid_amount) as receipt_total')
            ->where('IsDeleted', 0)
            ->where('IsActive', 1)
            ->groupBy('asset_number');

        $tempQuery = DB::table('property_auction_detail as pad')
            ->join('property_private_purchasers as ppp', 'pad.PurchaserID', '=', 'ppp.PrivatePurchaserId')
            ->join('mmsay_eligible_beneficiaries as meb', 'ppp.ApplicationNo', '=', 'meb.application_number')
            ->leftJoin('districts as d', 'ppp.DistrictId', '=', 'd.DistrictId')
            ->leftJoin('property_registration as pr', 'pad.AssetId', '=', 'pr.AssetId')
            ->leftJoin('physical_possession_applications as ppa', function ($join) {
                $join->on('pad.PurchaserID', '=', 'ppa.private_purchaser_id')
                     ->on('pad.AssetId', '=', 'ppa.asset_id');
            })
            ->leftJoinSub($receiptsQuery, 'crd', 'pad.AssetId', '=', 'crd.asset_number')
            ->where('pad.IsActive', 1)
            ->where('pad.IsDeleted', 0);

        if ($officer->district_id) {
            $tempQuery->where('ppp.DistrictId', $officer->district_id);
        } elseif ($officer->district_name) {
            $tempQuery->where('d.DistrictName', 'like', '%' . $officer->district_name . '%');
        }

        if ($phase) {
            $tempQuery->where('ppp.phase', $phase);
        }

        // Clone query to calculate counts for API response
        $countQuery = clone $tempQuery;
        $countQuery->whereRaw(PossessionEligibilityService::eligibleSql('COALESCE(pad.ReceivedAmount, 0) + COALESCE(crd.receipt_total, 0)', 'pad.FlatCost', null, 'ppp.phase'));

        $categoryCounts = $countQuery->selectRaw("
            SUM(CASE WHEN ppp.is_ghumantu = 1 THEN 1 ELSE 0 END) as count_gj,
            SUM(CASE WHEN ppp.is_ghumantu = 0
                          AND (COALESCE(ppp.CasteCategoryName, '') LIKE '%widow%' OR COALESCE(ppp.MaritalStatus, '') LIKE '%widow%') THEN 1 ELSE 0 END) as count_w,
            SUM(CASE WHEN ppp.is_ghumantu = 0
                          AND NOT (COALESCE(ppp.CasteCategoryName, '') LIKE '%widow%' OR COALESCE(ppp.MaritalStatus, '') LIKE '%widow%')
                          AND (COALESCE(meb.category, '') = 'SC' OR COALESCE(meb.caste, '') = 'SC' OR COALESCE(meb.caste, '') LIKE '%scheduled%' OR COALESCE(meb.caste, '') LIKE '%sc%' OR COALESCE(ppp.CasteCategoryName, '') LIKE '%scheduled%' OR COALESCE(ppp.CasteCategoryName, '') LIKE '%sc%') THEN 1 ELSE 0 END) as count_sc,
            SUM(CASE WHEN ppp.is_ghumantu = 0
                          AND NOT (COALESCE(ppp.CasteCategoryName, '') LIKE '%widow%' OR COALESCE(ppp.MaritalStatus, '') LIKE '%widow%')
                          AND NOT (COALESCE(meb.category, '') = 'SC' OR COALESCE(meb.caste, '') = 'SC' OR COALESCE(meb.caste, '') LIKE '%scheduled%' OR COALESCE(meb.caste, '') LIKE '%sc%' OR COALESCE(ppp.CasteCategoryName, '') LIKE '%scheduled%' OR COALESCE(ppp.CasteCategoryName, '') LIKE '%sc%') THEN 1 ELSE 0 END) as count_other
        ")->first();

        $casteCategories = [
            'ALL' => (string) (($categoryCounts->count_gj ?? 0) + ($categoryCounts->count_w ?? 0) + ($categoryCounts->count_sc ?? 0) + ($categoryCounts->count_other ?? 0)),
            'GJ' => (string) ($categoryCounts->count_gj ?? 0),
            'W' => (string) ($categoryCounts->count_w ?? 0),
            'SC' => (string) ($categoryCounts->count_sc ?? 0),
            'OTHER' => (string) ($categoryCounts->count_other ?? 0),
        ];

        if ($selectedCategory) {
            if ($selectedCategory === 'GJ') {
                $tempQuery->where('ppp.is_ghumantu', 1);
            } elseif ($selectedCategory === 'W') {
                $tempQuery->where(function($q) {
                    $q->where('ppp.CasteCategoryName', 'like', '%widow%')
                      ->orWhere('ppp.MaritalStatus', 'like', '%widow%');
                })
                ->where('ppp.is_ghumantu', 0);
            } elseif ($selectedCategory === 'SC') {
                $tempQuery->where(function($q) {
                    $q->where('meb.category', 'SC')
                      ->orWhere('meb.caste', 'like', '%scheduled%')
                      ->orWhere('meb.caste', 'like', '%sc%')
                      ->orWhere('ppp.CasteCategoryName', 'like', '%scheduled%')
                      ->orWhere('ppp.CasteCategoryName', 'like', '%sc%');
                })
                ->where('ppp.is_ghumantu', 0)
                ->where('ppp.CasteCategoryName', 'not like', '%widow%')
                ->where(DB::raw("COALESCE(ppp.MaritalStatus, '')"), 'not like', '%widow%');
            } elseif ($selectedCategory === 'OTHER') {
                $tempQuery->where('ppp.is_ghumantu', 0)
                ->where('ppp.CasteCategoryName', 'not like', '%widow%')
                ->where(DB::raw("COALESCE(ppp.MaritalStatus, '')"), 'not like', '%widow%')
                ->whereNot(function($q) {
                    $q->where(DB::raw("COALESCE(meb.category, '')"), 'SC')
                      ->orWhere(DB::raw("COALESCE(meb.caste, '')"), 'like', '%scheduled%')
                      ->orWhere(DB::raw("COALESCE(meb.caste, '')"), 'like', '%sc%')
                      ->orWhere(DB::raw("COALESCE(ppp.CasteCategoryName, '')"), 'like', '%scheduled%')
                      ->orWhere(DB::raw("COALESCE(ppp.CasteCategoryName, '')"), 'like', '%sc%');
                });
            }
        }

        $tempQuery->select([
            'pad.PropertyAuctionId',
            'pad.AssetId',
            'pad.PurchaserID',
            'pad.FlatCost',
            'pad.ReceivedAmount',
            'pad.BalanceAmount',
            'ppp.PrivatePurchaserName',
            'ppp.PurchaserFatherName',
            'ppp.Address',
            'ppp.MobileNo',
            'ppp.ApplicationNo',
            'ppp.PPPId',
            'ppp.MemberID',
            'ppp.CasteCategoryName',
            'ppp.is_ghumantu',
            'ppp.MaritalStatus',
            'meb.category as mmsay_category',
            'meb.caste as mmsay_caste',
            'ppp.DistrictId',
            'd.DistrictName',
            'pr.AssetName',
            'pr.AssetSize',
            'pr.Unit',
            'ppa.id as application_id',
            'ppa.secure_id as application_secure_id',
            DB::raw("COALESCE(ppa.secure_id, ppp.PrivatePurchaserId) as secure_id"),
            DB::raw("COALESCE(ppa.physical_possession_status, 'Eligible for Physical Possession') as physical_possession_status"),
            'ppp.phase as phase',
            DB::raw("COALESCE(pad.ReceivedAmount, 0) + COALESCE(crd.receipt_total, 0) as total_paid")
        ]);

        $purchaserQuery = DB::table(DB::raw("({$tempQuery->toSql()}) as temp"))
            ->mergeBindings($tempQuery)
            ->whereRaw(PossessionEligibilityService::eligibleSql('temp.total_paid', 'temp.FlatCost', null, 'temp.phase'));

        $search = $request->input('search');
        if ($search) {
            $purchaserQuery->where(function($q) use ($search) {
                $q->where('temp.PrivatePurchaserName', 'like', "%{$search}%")
                  ->orWhere('temp.MobileNo', 'like', "%{$search}%")
                  ->orWhere('temp.PPPId', 'like', "%{$search}%")
                  ->orWhere('temp.ApplicationNo', 'like', "%{$search}%")
                  ->orWhere('temp.AssetName', 'like', "%{$search}%");
            });
        }

        $purchasers = $purchaserQuery->paginate(25)->withQueryString();
        $purchasers->getCollection()->transform(function ($item) {
            if (isset($item->secure_id)) {
                $item->secure_id = (string) $item->secure_id;
            }
            if (isset($item->physical_possession_status)) {
                $item->physical_possession_status = \App\Models\PhysicalPossessionApplication::getDisplayStatus($item->physical_possession_status);
            }
            
            // Dynamically calculate and assign category for consistency in API response
            $isGhumantu = ((int) ($item->is_ghumantu ?? 0) === 1);
            $isWidow = ($item->mmsay_category === 'W') || str_contains(strtolower($item->CasteCategoryName ?? ''), 'widow') || str_contains(strtolower($item->MaritalStatus ?? ''), 'widow');
            $isSC = ($item->mmsay_category === 'SC') || 
                    (str_contains(strtolower($item->mmsay_caste ?? ''), 'scheduled')) || 
                    (str_contains(strtolower($item->mmsay_caste ?? ''), 'sc')) || 
                    (str_contains(strtolower($item->CasteCategoryName ?? ''), 'scheduled')) || 
                    (str_contains(strtolower($item->CasteCategoryName ?? ''), 'sc'));

            if ($isGhumantu) {
                $item->mmsay_category = 'GJ';
            } elseif ($isWidow) {
                $item->mmsay_category = 'W';
            } elseif ($isSC) {
                $item->mmsay_category = 'SC';
            } else {
                $item->mmsay_category = 'OTHER';
            }
            return $item;
        });

        return response()->json([
            'success' => true,
            'purchasers' => $purchasers,
            'casteCategories' => $casteCategories,
        ]);
    }

    /**
     * Validate officer access, MMSAY eligibility, and payment requirements.
     */
    private function validatePossessionEligibility($application, $officer, &$errorMessage)
    {
        // 1. District Check
        if ($officer->district_id && (int) $application->district_id !== (int) $officer->district_id) {
            $officerDistrict = DB::table('districts')->where('DistrictId', $officer->district_id)->value('DistrictName') ?? 'your assigned district';
            $errorMessage = "Unauthorized Access: The applicant belongs to district '" . ($application->district_name ?? 'Unknown') . "', but you are assigned to " . $officerDistrict . " District.";
            return false;
        }

        // Fetch Purchaser and Auction Details to verify payment and eligibility
        $purchaserId = $application->private_purchaser_id;
        $p = DB::table('property_private_purchasers as ppp')
            ->join('property_auction_detail as pad', 'ppp.PrivatePurchaserId', '=', 'pad.PurchaserID')
            ->where('ppp.PrivatePurchaserId', $purchaserId)
            ->select('ppp.ApplicationNo', 'ppp.phase', 'pad.AssetId', 'pad.ReceivedAmount', 'pad.FlatCost')
            ->first();

        if (!$p) {
            $errorMessage = "Applicant or property details not found in the system.";
            return false;
        }

        // 2. MMSAY Eligibility Table Check
        $isEligible = DB::table('mmsay_eligible_beneficiaries')
            ->where('application_number', $p->ApplicationNo)
            ->exists();

        if (!$isEligible) {
            $errorMessage = "Eligibility Check Failed: This applicant's allotment number (" . ($p->ApplicationNo ?? 'N/A') . ") is not listed in the MMSAY eligible beneficiaries registry (mmsay_eligible_beneficiaries).";
            return false;
        }

        // 3. Dynamic Payment Check (Total Paid >= ₹20,000 + elapsed months from Oct 2024 * ₹2,222)
        $initialDeposit = (float) ($p->ReceivedAmount ?? 0);
        $installmentPaid = 0.0;
        if ($p->AssetId) {
            $installmentPaid = (float) DB::table('cash_receipt_details')
                ->where('asset_number', $p->AssetId)
                ->where('IsDeleted', 0)
                ->where('IsActive', 1)
                ->sum('total_paid_amount');
        }
        $totalPaid = $initialDeposit + $installmentPaid;
        $flatCost = isset($p->FlatCost) ? (float) $p->FlatCost : null;
        $requiredAmount = PossessionEligibilityService::requiredAmountForFlatCost($flatCost, null, $p->phase ?? 1);

        if ($totalPaid < $requiredAmount) {
            $errorMessage = "Payment Check Failed: The total paid amount (Initial Deposit: ₹" . number_format($initialDeposit, 2) . " + Installments: ₹" . number_format($installmentPaid, 2) . ") is ₹" . number_format($totalPaid, 2) . ", which is less than the required ₹" . number_format($requiredAmount, 2) . " for Physical Possession.";
            return false;
        }

        return true;
    }

    /**
     * Get or build a physical possession application on-the-fly.
     */
    private function getOrBuildApplication($idOrNo, $persist = false)
    {
        $app = PhysicalPossessionApplication::where('id', $idOrNo)
            ->orWhere('secure_id', $idOrNo)
            ->orWhere('application_number', $idOrNo)
            ->orWhere('private_purchaser_id', $idOrNo)
            ->first();
            
        if ($app) {
            return $app;
        }

        $receiptsQuery = DB::table('cash_receipt_details')
            ->select('asset_number')
            ->selectRaw('SUM(total_paid_amount) as receipt_total')
            ->where('IsDeleted', 0)
            ->where('IsActive', 1)
            ->groupBy('asset_number');

        $p = DB::table('property_auction_detail as pad')
            ->join('property_private_purchasers as ppp', 'pad.PurchaserID', '=', 'ppp.PrivatePurchaserId')
            ->leftJoin('districts as d', 'ppp.DistrictId', '=', 'd.DistrictId')
            ->leftJoinSub($receiptsQuery, 'crd', 'pad.AssetId', '=', 'crd.asset_number')
            ->where('pad.IsActive', 1)
            ->where('pad.IsDeleted', 0)
            ->where(function($q) use ($idOrNo) {
                $q->where('ppp.ApplicationNo', $idOrNo)
                  ->orWhere('ppp.PrivatePurchaserId', $idOrNo);
            })
            ->select([
                'pad.AssetId',
                'pad.FlatCost',
                'pad.ReceivedAmount',
                'pad.BalanceAmount',
                'ppp.PrivatePurchaserName',
                'ppp.PurchaserFatherName',
                'ppp.Address',
                'ppp.MobileNo',
                'ppp.ApplicationNo',
                'ppp.PrivatePurchaserId as PurchaserID',
                'ppp.DistrictId',
                'd.DistrictName'
            ])
            ->first();

        if (!$p) {
            return null;
        }

        if ($persist) {
            return \Illuminate\Support\Facades\Cache::lock('pp_create_app_' . $p->PurchaserID, 15)->block(5, function () use ($p) {
                $app = PhysicalPossessionApplication::where('private_purchaser_id', $p->PurchaserID)
                    ->where('asset_id', $p->AssetId)
                    ->first();

                if ($app) {
                    return $app;
                }

                $user = User::where('private_purchaser_id', $p->PurchaserID)
                    ->orWhere('mobile', $p->MobileNo)
                    ->first();

                if (!$user) {
                    $user = User::create([
                        'name' => $p->PrivatePurchaserName,
                        'mobile' => $p->MobileNo,
                        'role' => 'citizen',
                        'private_purchaser_id' => $p->PurchaserID,
                    ]);
                } else {
                    if (empty($user->private_purchaser_id)) {
                        $user->private_purchaser_id = $p->PurchaserID;
                        $user->save();
                    }
                }

                return PhysicalPossessionApplication::create([
                    'user_id' => $user->id,
                    'private_purchaser_id' => $p->PurchaserID,
                    'asset_id' => $p->AssetId,
                    'application_number' => 'PP-' . now()->format('Y') . '-' . ($p->ApplicationNo ?? rand(1000, 9999)),
                    'slip_id' => 'SLIP-' . uniqid(),
                    'district_id' => $p->DistrictId,
                    'district_name' => $p->DistrictName,
                    'mobile' => $p->MobileNo,
                    'applicant_name' => $p->PrivatePurchaserName,
                    'father_name' => $p->PurchaserFatherName ?? '',
                    'address' => $p->Address ?? '',
                    'flat_cost' => $p->FlatCost,
                    'received_amount' => $p->ReceivedAmount,
                    'balance_amount' => $p->BalanceAmount,
                    'physical_possession_status' => 'Eligible for Physical Possession',
                    'status' => 'pending',
                ]);
            });
        }

        $app = new PhysicalPossessionApplication();
        $app->id = 0;
        $app->private_purchaser_id = $p->PurchaserID;
        $app->asset_id = $p->AssetId;
        $app->district_id = $p->DistrictId;
        $app->district_name = $p->DistrictName;
        $app->mobile = $p->MobileNo;
        $app->applicant_name = $p->PrivatePurchaserName;
        $app->father_name = $p->PurchaserFatherName ?? '';
        $app->address = $p->Address ?? '';
        $app->flat_cost = $p->FlatCost;
        $app->received_amount = $p->ReceivedAmount;
        $app->balance_amount = $p->BalanceAmount;
        $app->physical_possession_status = 'Eligible for Physical Possession';
        $app->status = 'pending';
        $app->secure_id = (string) $p->PurchaserID;
        $app->application_secure_id = (string) $p->PurchaserID;
        return $app;
    }
}

