<?php

namespace App\Http\Controllers;

use App\Models\PhysicalPossessionApplication;
use App\Models\User;
use App\Services\PossessionEligibilityService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CitizenAuthController extends Controller
{
    // Citizen dashboard — logged-in user data from DB (no helpers / view composers)
    public function dashboard(): View
    {
        $user = Auth::user();
        $purchaser = $this->findPurchaserForUser($user);

        $auction = null;
        $assetName = null;
        $totalPaid = 0.0;
        $outstanding = 0.0;
        $flatCost = 0.0;
        $purchaseDate = null;

        if ($purchaser) {
            $auction = DB::table('property_auction_detail as pad')
                ->leftJoin('property_registration as pr', 'pad.AssetId', '=', 'pr.AssetId')
                ->where('pad.PurchaserID', $purchaser->PrivatePurchaserId)
                ->where('pad.IsDeleted', 0)
                ->where('pad.IsActive', 1)
                ->select('pad.*', 'pr.AssetName')
                ->orderByDesc('pad.CreatedDate')
                ->first();

            if ($auction) {
                $flatCost = (float) $auction->FlatCost;
                $assetName = $auction->AssetName;
            }
        }

        $purchaseDate = $this->resolvePurchaseDate($auction, $purchaser);

        $paymentDetails = $this->getPaymentDetails(
            $auction?->AssetId ?? null,
            $flatCost,
            (float) ($auction?->ReceivedAmount ?? 0)
        );
        $paymentSummary = $this->resolvePaymentSummary(
            $flatCost,
            (float) ($auction?->ReceivedAmount ?? 0),
            (float) ($auction?->BalanceAmount ?? 0),
            $paymentDetails
        );

        $totalPaid = $paymentSummary['totalPaid'];
        $outstanding = $paymentSummary['outstanding'];
        $paymentProgress = $paymentSummary['paymentProgress'];

        // Clear names for dashboard payment banner
        $totalDue = $flatCost;
        $remainingBalance = $outstanding;

        $submittedAt = $purchaser?->CreateDate ? Carbon::parse($purchaser->CreateDate) : null;

        $isAllotted = $auction !== null;
        $isFullyPaid = $isAllotted && $remainingBalance <= 0 && $totalDue > 0;
        $hasOutstanding = $isAllotted && $remainingBalance > 0;

        $applicationNo = $purchaser?->ApplicationNo;
        $applicationId = $applicationNo
            ? 'HR-MMSAY-'.($submittedAt?->format('Y') ?? now()->format('Y')).'-'.$applicationNo
            : ($purchaser?->PPPId ?? '—');

        $displayName = $user->name ?: ($purchaser?->PrivatePurchaserName ?? 'Citizen');
        $flatStatus = $isAllotted
            ? ($isFullyPaid ? 'Registered' : 'Allotted')
            : ($purchaser ? 'Application Submitted' : '—');
        $category = $purchaser?->CasteCategoryName ?? '—';

        $latestPpApplication = PhysicalPossessionApplication::where('user_id', $user->id)
            ->where('status', '!=', 'draft')
            ->latest()
            ->first();

        $ppHasApplication = $latestPpApplication !== null;
        $ppHasDraftApplication = PhysicalPossessionApplication::where('user_id', $user->id)->where('status', 'draft')->exists();

        $ppPhase = $purchaser?->phase ?? 1;
        $ppMinTotalPaidRequired = PossessionEligibilityService::requiredAmountForFlatCost($flatCost, null, $ppPhase);
        $inEligibleTable = false;
        if ($applicationNo) {
            $inEligibleTable = DB::table('mmsay_eligible_beneficiaries')
                ->where('application_number', $applicationNo)
                ->exists();
        }
        $isPpEligible = $inEligibleTable
            && PossessionEligibilityService::isEligible($totalPaid, $flatCost, null, $ppPhase);

        $applicationSections = $this->buildApplicationDetailSections(
            $user,
            $purchaser,
            $auction,
            $applicationId,
            $flatStatus,
            $purchaseDate,
            $submittedAt,
            $flatCost,
            $totalPaid,
            $outstanding
        );

        return view('mmsayCitizenDashboard', [
            'displayName' => $displayName,
            'applicationId' => $applicationId,
            'purchaseDate' => $purchaseDate?->format('d M Y') ?? '—',
            'basicDetails' => $applicationSections['basicDetails'],
            'propertyDetails' => $applicationSections['propertyDetails'],
            'totalDue' => $totalDue,
            'totalPaid' => $totalPaid,
            'remainingBalance' => $remainingBalance,
            'isFullyPaid' => $isFullyPaid,
            'totalAmountFormatted' => $this->formatIndianCurrency($flatCost),
            'totalPaidFormatted' => $this->formatIndianCurrency($totalPaid),
            'outstandingFormatted' => $this->formatIndianCurrency($outstanding),
            'paymentProgress' => $paymentProgress,
            'flatStatus' => $flatStatus,
            'category' => $category,
            'hasOutstanding' => $hasOutstanding,
            'assetName' => $assetName,
            'ppHasApplication' => $ppHasApplication,
            'ppHasDraftApplication' => $ppHasDraftApplication,
            'latestPpApplication' => $latestPpApplication,
            'isPpEligible' => $isPpEligible,
            'inEligibleTable' => $inEligibleTable,
            'ppTotalPaid' => $totalPaid,
            'ppMinTotalPaidRequired' => $ppMinTotalPaidRequired,
            'ppTotalPaidFormatted' => $this->formatIndianCurrency($totalPaid),
            'ppMinTotalPaidRequiredFormatted' => $this->formatIndianCurrency($ppMinTotalPaidRequired),
            'installments' => $paymentDetails['installments'],
            'paymentReceipts' => $paymentDetails['receipts'],
            'installmentStats' => $paymentDetails['installmentStats'],
            'onlineTransactions' => DB::table('payment_transactions')
                ->where('user_id', $user->id)
                ->orderByDesc('created_at')
                ->get(),
        ]);
    }

    // Payment status page — same data as dashboard payment section
    public function paymentStatus(): View
    {
        $user = Auth::user();
        $purchaser = $this->findPurchaserForUser($user);

        $auction = null;
        $totalPaid = 0.0;
        $outstanding = 0.0;
        $flatCost = 0.0;
        $purchaseDate = null;
        $assetName = null;

        if ($purchaser) {
            $auction = DB::table('property_auction_detail as pad')
                ->leftJoin('property_registration as pr', 'pad.AssetId', '=', 'pr.AssetId')
                ->where('pad.PurchaserID', $purchaser->PrivatePurchaserId)
                ->where('pad.IsDeleted', 0)
                ->where('pad.IsActive', 1)
                ->select('pad.*', 'pr.AssetName')
                ->orderByDesc('pad.CreatedDate')
                ->first();

            if ($auction) {
                $flatCost = (float) $auction->FlatCost;
                $assetName = $auction->AssetName;
            }
        }

        $purchaseDate = $this->resolvePurchaseDate($auction, $purchaser);

        $paymentDetails = $this->getPaymentDetails(
            $auction?->AssetId ?? null,
            $flatCost,
            (float) ($auction?->ReceivedAmount ?? 0)
        );
        $paymentSummary = $this->resolvePaymentSummary(
            $flatCost,
            (float) ($auction?->ReceivedAmount ?? 0),
            (float) ($auction?->BalanceAmount ?? 0),
            $paymentDetails
        );
        $totalPaid = $paymentSummary['totalPaid'];
        $outstanding = $paymentSummary['outstanding'];
        $paymentProgress = $paymentSummary['paymentProgress'];

        $hasOutstanding = $auction !== null && $outstanding > 0;
        $isFullyPaid = $auction !== null && $outstanding <= 0 && $flatCost > 0;
        $reachedLimit = ($totalPaid >= 100000.00) || $isFullyPaid;
        $applicationNo = $purchaser?->ApplicationNo;
        $applicationId = $applicationNo
            ? 'HR-MMSAY-'.($purchaseDate?->format('Y') ?? now()->format('Y')).'-'.$applicationNo
            : ($purchaser?->PPPId ?? '—');

        $inEligibleTable = false;
        if ($applicationNo) {
            $inEligibleTable = DB::table('mmsay_eligible_beneficiaries')
                ->where('application_number', $applicationNo)
                ->exists();
        }

        $onlineTransactions = DB::table('payment_transactions')
            ->where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->get();

        return view('mmsayPaymentStatus', [
            'displayName' => $user->name ?: ($purchaser?->PrivatePurchaserName ?? 'Citizen'),
            'applicationId' => $applicationId,
            'assetName' => $assetName,
            'purchaseDate' => $purchaseDate?->format('d M Y') ?? '—',
            'totalAmountFormatted' => $this->formatIndianCurrency($flatCost),
            'totalPaidFormatted' => $this->formatIndianCurrency($totalPaid),
            'outstandingFormatted' => $this->formatIndianCurrency($outstanding),
            'paymentProgress' => $paymentProgress,
            'hasOutstanding' => $hasOutstanding,
            'isFullyPaid' => $isFullyPaid,
            'reachedLimit' => $reachedLimit,
            'inEligibleTable' => $inEligibleTable,
            'installments' => $paymentDetails['installments'],
            'paymentReceipts' => $paymentDetails['receipts'],
            'installmentStats' => $paymentDetails['installmentStats'],
            'onlineTransactions' => $onlineTransactions,
        ]);
    }

    // Property details page — allotted flat / location / cost
    public function propertyDetails(): View
    {
        $user = Auth::user();
        $purchaser = $this->findPurchaserForUser($user);

        $auction = null;
        $flatCost = 0.0;

        if ($purchaser) {
            $auction = DB::table('property_auction_detail as pad')
                ->leftJoin('property_registration as pr', 'pad.AssetId', '=', 'pr.AssetId')
                ->where('pad.PurchaserID', $purchaser->PrivatePurchaserId)
                ->where('pad.IsDeleted', 0)
                ->where('pad.IsActive', 1)
                ->select('pad.*', 'pr.AssetName')
                ->orderByDesc('pad.CreatedDate')
                ->first();

            if ($auction) {
                $flatCost = (float) $auction->FlatCost;
            }
        }

        $purchaseDate = $this->resolvePurchaseDate($auction, $purchaser);
        $submittedAt = $purchaser?->CreateDate ? Carbon::parse($purchaser->CreateDate) : null;

        $paymentDetails = $this->getPaymentDetails(
            $auction?->AssetId ?? null,
            $flatCost,
            (float) ($auction?->ReceivedAmount ?? 0)
        );
        $paymentSummary = $this->resolvePaymentSummary(
            $flatCost,
            (float) ($auction?->ReceivedAmount ?? 0),
            (float) ($auction?->BalanceAmount ?? 0),
            $paymentDetails
        );
        $totalPaid = $paymentSummary['totalPaid'];
        $outstanding = $paymentSummary['outstanding'];

        $isAllotted = $auction !== null;
        $isFullyPaid = $isAllotted && $outstanding <= 0 && $flatCost > 0;
        $flatStatus = $isAllotted
            ? ($isFullyPaid ? 'Registered' : 'Allotted')
            : ($purchaser ? 'Application Submitted' : '—');

        $applicationNo = $purchaser?->ApplicationNo;
        $applicationId = $applicationNo
            ? 'HR-MMSAY-'.($submittedAt?->format('Y') ?? now()->format('Y')).'-'.$applicationNo
            : ($purchaser?->PPPId ?? '—');

        $applicationSections = $this->buildApplicationDetailSections(
            $user,
            $purchaser,
            $auction,
            $applicationId,
            $flatStatus,
            $purchaseDate,
            $submittedAt,
            $flatCost,
            $totalPaid,
            $outstanding
        );

        return view('mmsayCitizenPropertyDetails', [
            'applicationId' => $applicationId,
            'flatStatus' => $flatStatus,
            'propertyDetails' => $applicationSections['propertyDetails'],
            'hasProperty' => $auction !== null,
            'isFullyPaid' => $isFullyPaid,
        ]);
    }

    // Citizen profile — logged-in user data from DB
    public function profile(): View
    {
        $user = Auth::user();
        $purchaser = $this->findPurchaserForUser($user);

        $applicationNo = $purchaser?->ApplicationNo;
        $applicationId = $applicationNo
            ? 'HR-MMSAY-'.$applicationNo
            : ($purchaser?->PPPId ?? '—');

        $fullName = strtoupper(trim($user->name ?: ($purchaser?->PrivatePurchaserName ?? 'Citizen')));
        $fatherName = $purchaser?->PurchaserFatherName
            ? strtoupper(trim($purchaser->PurchaserFatherName))
            : '—';
        $mobile = $user->mobile ?? ($purchaser?->MobileNo ? (string) $purchaser->MobileNo : '—');
        $idLabel = $purchaser?->MemberID ? 'Member ID' : 'Family ID';
        $idValue = $this->detailValue($purchaser?->MemberID ?? $purchaser?->PPPId);
        $category = $purchaser?->CasteCategoryName ?? '—';
        $district = $purchaser?->DistrictName ?? '—';
        $address = $purchaser?->Address ? strtoupper(trim($purchaser->Address)) : '—';

        $isActive = $purchaser
            && (int) $purchaser->IsActive === 1
            && (int) $purchaser->IsDeleted === 0
            && (int) ($purchaser->Is_UserLogin_Active ?? 1) === 1
            && (int) ($purchaser->Is_UserLogin_Deleted ?? 0) === 0;

        return view('mmsayCitizenProfile', [
            'fullName' => $fullName,
            'applicationId' => $applicationId,
            'applicationNo' => $applicationNo ? (string) $applicationNo : '—',
            'accountStatus' => $isActive ? 'Active' : 'Inactive',
            'fatherName' => $fatherName,
            'mobile' => $mobile,
            'idLabel' => $idLabel,
            'idValue' => $idValue,
            'category' => $category,
            'district' => strtoupper($district),
            'address' => $address,
        ]);
    }

    public function downloadCashReceipt(int $receiptId): Response
    {
        $user = Auth::user();
        $receipt = $this->findCashReceiptForUser($user, $receiptId);

        if (! $receipt) {
            abort(404);
        }

        $purchaser = $this->findPurchaserForUser($user);
        $receiptNumber = $this->formatReceiptNumber($receipt->receipt_number);

        $onlineTx = null;
        if ($receiptNumber !== '—') {
            $onlineTx = DB::table('payment_transactions')
                ->where('asset_id', $receipt->asset_number)
                ->where('status', 'SUCCESS')
                ->where(function ($q) use ($receiptNumber) {
                    $q->where('payment_id', $receiptNumber)
                        ->orWhere('gateway_txn_id', $receiptNumber)
                        ->orWhere('merchant_txn_no', $receiptNumber);
                    if (strlen($receiptNumber) === 50) {
                        $q->orWhere('payment_id', 'like', $receiptNumber . '%')
                            ->orWhere('gateway_txn_id', 'like', $receiptNumber . '%');
                    }
                })
                ->first();
        }

        $paymentMode = $onlineTx
            ? ('Online' . (! empty($onlineTx->payment_mode) ? ' (' . $onlineTx->payment_mode . ')' : ''))
            : 'Cash Receipt';

        $receiptData = [
            'receipt_number' => $receiptNumber,
            'amount' => $this->formatIndianCurrency((float) $receipt->total_paid_amount),
            'amount_numeric' => number_format((float) $receipt->total_paid_amount, 2),
            'payment_date' => $receipt->created_date
                ? Carbon::parse($receipt->created_date)->format('d M Y')
                : '—',
            'purchaser_name' => strtoupper(trim($user->name ?: ($purchaser?->PrivatePurchaserName ?? 'Citizen'))),
            'father_name' => $purchaser?->PurchaserFatherName
                ? strtoupper(trim($purchaser->PurchaserFatherName))
                : '—',
            'application_no' => $purchaser?->ApplicationNo ? (string) $purchaser->ApplicationNo : '—',
            'mobile' => $user->mobile ?? ($purchaser?->MobileNo ? (string) $purchaser->MobileNo : '—'),
            'asset_number' => (string) $receipt->asset_number,
            'asset_name' => $receipt->asset_name ?? '—',
            'em_office' => $receipt->em_office ?? '—',
            'district' => $receipt->district_name ?? '—',
            'city' => $receipt->city_name ?? '—',
            'sector' => $receipt->sector_name ?? '—',
            'mode' => $paymentMode,
        ];

        $pdf = Pdf::loadView('mmsay.citizen.pdf.cash-receipt', ['receipt' => $receiptData])
            ->setPaper('a4');

        $safeNumber = preg_replace('/[^\w\-]/', '_', $receiptNumber) ?: 'receipt';

        return $pdf->download('Cash-Receipt-'.$safeNumber.'.pdf');
    }

    private function findPurchaserForUser(User $user): ?object
    {
        if ($user->private_purchaser_id) {
            return DB::table('property_private_purchasers as ppp')
                ->leftJoin('districts as d', 'ppp.DistrictId', '=', 'd.DistrictId')
                ->where('ppp.PrivatePurchaserId', $user->private_purchaser_id)
                ->select('ppp.*', 'd.DistrictName')
                ->first();
        }

        $mobile = $user->mobile;

        if (! $mobile) {
            return null;
        }

        $variants = array_unique([
            $mobile,
            '91'.$mobile,
            (int) $mobile,
        ]);

        $isMysql = in_array(DB::connection()->getDriverName(), ['mysql', 'mariadb'], true);

        return DB::table('property_private_purchasers as ppp')
            ->leftJoin('districts as d', 'ppp.DistrictId', '=', 'd.DistrictId')
            ->where('ppp.IsActive', 1)
            ->where('ppp.IsDeleted', 0)
            ->where(function ($query) use ($variants, $mobile, $isMysql) {
                $query->whereIn('ppp.MobileNo', $variants);
                if ($isMysql) {
                    $query->orWhereRaw('RIGHT(CAST(ppp.MobileNo AS CHAR), 10) = ?', [$mobile]);
                } else {
                    $query->orWhereRaw('SUBSTR(CAST(ppp.MobileNo AS TEXT), -10) = ?', [$mobile]);
                }
            })
            ->select('ppp.*', 'd.DistrictName')
            ->orderBy('ppp.PrivatePurchaserId')
            ->first();
    }

    private function findCashReceiptForUser(User $user, int $receiptId): ?object
    {
        $purchaser = $this->findPurchaserForUser($user);

        if (! $purchaser) {
            return null;
        }

        $auction = DB::table('property_auction_detail')
            ->where('PurchaserID', $purchaser->PrivatePurchaserId)
            ->where('IsDeleted', 0)
            ->where('IsActive', 1)
            ->orderByDesc('CreatedDate')
            ->first();

        if (! $auction) {
            return null;
        }

        return DB::table('cash_receipt_details as cr')
            ->leftJoin('em_offices as eo', 'cr.BranchId', '=', 'eo.BranchId')
            ->leftJoin('districts as d', 'cr.DistrictId', '=', 'd.DistrictId')
            ->leftJoin('cities as c', 'cr.CityId', '=', 'c.CityId')
            ->leftJoin('sectors as s', 'cr.SectorId', '=', 's.SectorId')
            ->leftJoin('property_registration as pr', 'cr.asset_number', '=', 'pr.AssetId')
            ->where('cr.id', $receiptId)
            ->where('cr.asset_number', $auction->AssetId)
            ->where('cr.IsDeleted', 0)
            ->where('cr.IsActive', 1)
            ->select(
                'cr.*',
                'eo.BranchName as em_office',
                'd.DistrictName as district_name',
                'c.CityName as city_name',
                's.SectorName as sector_name',
                'pr.AssetName as asset_name'
            )
            ->first();
    }

    /** @return array{basicDetails: array<int, array{label: string, value: string, full?: bool}>, propertyDetails: array<int, array{label: string, value: string, full?: bool}>} */
    private function buildApplicationDetailSections(
        User $user,
        ?object $purchaser,
        ?object $auction,
        string $applicationId,
        string $flatStatus,
        ?Carbon $purchaseDate,
        ?Carbon $submittedAt,
        float $flatCost,
        ?float $totalPaid = null,
        ?float $outstanding = null
    ): array {
        if (! $purchaser) {
            return ['basicDetails' => [], 'propertyDetails' => []];
        }

        $displayName = $user->name ?: ($purchaser->PrivatePurchaserName ?? 'Citizen');
        $mobile = $user->mobile ?? ($purchaser->MobileNo ? (string) $purchaser->MobileNo : null);

        $basicDetails = [
            ['label' => 'Name', 'value' => $this->detailValue($displayName)],
            ['label' => "Father's Name", 'value' => $this->detailValue($purchaser->PurchaserFatherName)],
            ['label' => 'Family ID', 'value' => $this->detailValue($purchaser->PPPId)],
            ['label' => 'Member ID', 'value' => $this->detailValue($purchaser->MemberID)],
            ['label' => 'Mobile', 'value' => $this->detailValue($mobile)],
            ['label' => 'Application ID', 'value' => $this->detailValue($applicationId)],
            ['label' => 'Application No.', 'value' => $this->detailValue($purchaser->ApplicationNo)],
            ['label' => 'Category', 'value' => $this->detailValue($purchaser->CasteCategoryName)],
            ['label' => 'Marital Status', 'value' => $this->detailValue($purchaser->MaritalStatus)],
            ['label' => 'Application Date', 'value' => $submittedAt?->format('d M Y') ?? '—'],
            ['label' => 'Flat / Unit Status', 'value' => $this->detailValue($flatStatus)],
            ['label' => 'Purchase Date', 'value' => $purchaseDate?->format('d M Y') ?? '—'],
            ['label' => 'Residential Address', 'value' => $this->detailValue($purchaser->Address), 'full' => true],
        ];

        $property = $auction?->AssetId
            ? $this->findPropertyRegistration((int) $auction->AssetId)
            : null;

        $purchaserLocation = DB::table('property_private_purchasers as ppp')
            ->leftJoin('em_offices as eo', 'ppp.BranchId', '=', 'eo.BranchId')
            ->leftJoin('districts as d', 'ppp.DistrictId', '=', 'd.DistrictId')
            ->leftJoin('cities as c', 'ppp.CityId', '=', 'c.CityId')
            ->leftJoin('sectors as s', 'ppp.SectorId', '=', 's.SectorId')
            ->where('ppp.PrivatePurchaserId', $purchaser->PrivatePurchaserId)
            ->select('eo.BranchName', 'd.DistrictName', 'c.CityName', 's.SectorName')
            ->first();

        $location = $property ?? $purchaserLocation;
        $sectorName = $location->SectorName ?? null;
        $areaType = $this->resolveAreaType($sectorName);

        $propertyDetails = [
            ['label' => 'Flat / Unit Status', 'value' => $this->detailValue($flatStatus)],
            ['label' => 'Allotted Asset', 'value' => $this->detailValue($property->AssetName ?? $auction->AssetName ?? null)],
            ['label' => 'Asset ID', 'value' => $this->detailValue($auction->AssetId ?? null)],
            ['label' => 'Flat / Plot ID', 'value' => $this->detailValue($purchaser->Flat_Id)],
            ['label' => 'Property Size', 'value' => $this->detailValue($property->AssetSize ?? null)],
            ['label' => 'Unit', 'value' => $this->detailValue($property->Unit ?? null)],
            ['label' => 'EM Office', 'value' => $this->detailValue($location->BranchName ?? null)],
            ['label' => 'District', 'value' => $this->detailValue($location->DistrictName ?? $purchaser->DistrictName ?? null)],
            ['label' => 'City', 'value' => $this->detailValue($location->CityName ?? null)],
            ['label' => 'Area Type', 'value' => $this->detailValue($areaType)],
            ['label' => $areaType === '—' ? 'Ward / Sector / Area' : $areaType, 'value' => $this->detailValue($sectorName)],
            ['label' => 'Property Auction ID', 'value' => $this->detailValue($auction->PropertyAuctionId ?? null)],
            ['label' => 'Purchase Date', 'value' => $purchaseDate?->format('d M Y') ?? '—'],
            ['label' => 'Total Property Cost', 'value' => $flatCost > 0 ? $this->formatIndianCurrency($flatCost) : '—'],
            ['label' => 'Amount Received', 'value' => $auction
                ? (($totalPaid ?? (float) $auction->ReceivedAmount) > 0
                    ? $this->formatIndianCurrency($totalPaid ?? (float) $auction->ReceivedAmount)
                    : '—')
                : '—'],
            ['label' => 'Balance Amount', 'value' => $auction
                ? $this->formatIndianCurrency($outstanding ?? (float) $auction->BalanceAmount)
                : '—'],
        ];

        return [
            'basicDetails' => $basicDetails,
            'propertyDetails' => $propertyDetails,
        ];
    }

    private function findPropertyRegistration(int $assetId): ?object
    {
        return DB::table('property_registration as pr')
            ->leftJoin('em_offices as eo', 'pr.BranchId', '=', 'eo.BranchId')
            ->leftJoin('districts as d', 'pr.DistrictId', '=', 'd.DistrictId')
            ->leftJoin('cities as c', 'pr.CityId', '=', 'c.CityId')
            ->leftJoin('sectors as s', 'pr.SectorId', '=', 's.SectorId')
            ->where('pr.AssetId', $assetId)
            ->where('pr.IsDeleted', 0)
            ->select(
                'pr.*',
                'eo.BranchName',
                'd.DistrictName',
                'c.CityName',
                's.SectorName'
            )
            ->first();
    }

    private function detailValue(mixed $value): string
    {
        if ($value === null || $value === '') {
            return '—';
        }

        return trim((string) $value) !== '' ? trim((string) $value) : '—';
    }

    private function resolveAreaType(?string $sectorName): string
    {
        if (! $sectorName || trim($sectorName) === '') {
            return '—';
        }

        if (preg_match('/^Ward\s/i', $sectorName)) {
            return 'Ward';
        }

        if (preg_match('/^sector\s/i', $sectorName)) {
            return 'Sector';
        }

        return 'Locality';
    }

    private function resolvePurchaseDate(?object $auction, ?object $purchaser): ?Carbon
    {
        if ($auction?->CreatedDate) {
            return Carbon::parse($auction->CreatedDate);
        }

        $assetId = $auction?->AssetId ?? null;

        if ($assetId) {
            $offerDate = DB::table('installment_due')
                ->where('AssetId', $assetId)
                ->where('IsDeleted', 0)
                ->where('IsActive', 1)
                ->whereNotNull('OfferOfPossessionDate')
                ->orderBy('InstallmentNumber')
                ->value('OfferOfPossessionDate');

            if ($offerDate) {
                return Carbon::parse($offerDate);
            }
        }

        if ($purchaser?->CreateDate) {
            return Carbon::parse($purchaser->CreateDate);
        }

        return null;
    }

    private function formatIndianCurrency(float $amount): string
    {
        if ($amount <= 0) {
            return '₹ 0.00';
        }

        $amountStr = number_format($amount, 2, '.', '');
        list($integerPart, $decimalPart) = explode('.', $amountStr);

        $lastThree = substr($integerPart, -3);
        $rest = substr($integerPart, 0, -3);
        if ($rest !== '') {
            $rest = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);
        }

        return '₹ ' . ($rest ? $rest . ',' : '') . $lastThree . '.' . $decimalPart;
    }

    /** @return array{pool: float, receiptRows: Collection<int, object>} */
    private function resolveInstallmentPaymentPool(int $assetId): array
    {
        $receiptRows = DB::table('cash_receipt_details')
            ->where('asset_number', $assetId)
            ->where('IsDeleted', 0)
            ->where('IsActive', 1)
            ->orderBy('created_date')
            ->get(['total_paid_amount', 'created_date']);

        $receiptTotal = (float) $receiptRows->sum(fn ($row) => (float) $row->total_paid_amount);

        return [
            'pool' => $receiptTotal,
            'receiptRows' => $receiptRows,
        ];
    }

    /**
     * Map receipts onto installments in order.
     *
     * @return array<int, array{allocated: float, paid_on: ?Carbon, first_payment_on: ?Carbon, last_payment_on: ?Carbon}>
     */
    private function allocateInstallmentsFromPayments(
        Collection $installmentRows,
        Collection $receiptRows,
        float $lastInstallmentTargetEmi = 0.0
    ): array {
        $chunks = [];

        foreach ($receiptRows as $receipt) {
            $amount = (float) $receipt->total_paid_amount;
            if ($amount <= 0) {
                continue;
            }

            $chunks[] = [
                'remaining' => $amount,
                'date' => $receipt->created_date ? Carbon::parse($receipt->created_date) : null,
            ];
        }

        $chunkIndex = 0;
        $allocations = [];
        $lastInstallmentNumber = (int) $installmentRows->max('InstallmentNumber');

        foreach ($installmentRows as $row) {
            $installmentNumber = (int) $row->InstallmentNumber;
            $dueAmount = $this->installmentAllocationAmount($row, $lastInstallmentNumber, $lastInstallmentTargetEmi);
            $allocated = 0.0;
            $paidOn = null;
            $firstPaymentOn = null;
            $lastPaymentOn = null;

            while ($allocated < ($dueAmount - 0.01) && $chunkIndex < count($chunks)) {
                $need = $dueAmount - $allocated;
                $take = min($chunks[$chunkIndex]['remaining'], $need);

                if ($take > 0) {
                    $allocated += $take;
                    $chunks[$chunkIndex]['remaining'] -= $take;

                    if ($chunks[$chunkIndex]['date']) {
                        if ($firstPaymentOn === null) {
                            $firstPaymentOn = $chunks[$chunkIndex]['date'];
                        }
                        $lastPaymentOn = $chunks[$chunkIndex]['date'];
                    }

                    if ($allocated >= ($dueAmount - 0.01) && $chunks[$chunkIndex]['date']) {
                        $paidOn = $firstPaymentOn ?? $chunks[$chunkIndex]['date'];
                    }
                }

                if ($chunks[$chunkIndex]['remaining'] <= 0.01) {
                    $chunkIndex++;
                } elseif ($take <= 0) {
                    break;
                }
            }

            $allocations[$installmentNumber] = [
                'allocated' => $allocated,
                'paid_on' => $paidOn,
                'first_payment_on' => $firstPaymentOn,
                'last_payment_on' => $lastPaymentOn,
            ];
        }

        return $allocations;
    }

    private function installmentAllocationAmount(object $row, int $lastInstallmentNumber, float $lastInstallmentTargetEmi = 0.0): float
    {
        if ((int) $row->InstallmentNumber === $lastInstallmentNumber) {
            return $lastInstallmentTargetEmi > 0 ? $lastInstallmentTargetEmi : (float) $row->DueAmount;
        }

        $emiAmount = (float) $row->EMIAmount;

        return $emiAmount > 0 ? $emiAmount : (float) $row->DueAmount;
    }

    private function resolveInstallmentStatus(
        float $allocated,
        float $dueAmount,
        float $emiAmount,
        bool $isLastInstallment,
        Carbon $dueDate,
        Carbon $today
    ): string {
        $target = $isLastInstallment
            ? $dueAmount
            : ($emiAmount > 0 ? $emiAmount : $dueAmount);

        if ($isLastInstallment && $emiAmount > 0 && $allocated >= ($emiAmount - 0.01)) {
            return 'paid';
        }

        if ($target > 0 && $allocated >= ($target - 0.01)) {
            return 'paid';
        }

        if ($dueDate->lt($today)) {
            return $allocated > 0 ? 'partial' : 'overdue';
        }

        return $allocated > 0.01 ? 'partial' : 'upcoming';
    }

    /** @return array{totalPaid: float, outstanding: float, paymentProgress: int} */
    private function resolvePaymentSummary(
        float $flatCost,
        float $fallbackPaid,
        float $fallbackOutstanding,
        array $paymentDetails
    ): array {
        $installments = $paymentDetails['installments'];
        $installmentPayments = (float) ($paymentDetails['installmentPaidTotal'] ?? 0);
        $totalPaid = $fallbackPaid + $installmentPayments;

        if ($flatCost > 0) {
            $outstanding = max(0.0, round($flatCost - $totalPaid, 2));
        } elseif ($installments->isEmpty()) {
            $outstanding = max(0.0, round($fallbackOutstanding - $installmentPayments, 2));
        } else {
            $outstanding = 0.0;
        }

        $paymentProgress = $flatCost > 0
            ? (int) min(100, round(($totalPaid / $flatCost) * 100))
            : 0;



        return [
            'totalPaid' => $totalPaid,
            'outstanding' => $outstanding,
            'paymentProgress' => $paymentProgress,
        ];
    }

    /** Bacha hua balance: FlatCost minus initial deposit minus actual receipt payments. */
    private function remainingFlatBalance(float $flatCost, float $receivedAmount, float $receiptsTotal): float
    {
        if ($flatCost <= 0) {
            return 0.0;
        }

        return max(0.0, round($flatCost - $receivedAmount - $receiptsTotal, 2));
    }

    private function emiAmountForInstallment(
        $row,
        float $remainingBalance,
        int $lastInstallmentNumber,
        bool $isPaid,
        float $lastInstallmentTargetEmi = 0.0
    ): float {
        if ((int) $row->InstallmentNumber === $lastInstallmentNumber) {
            return $lastInstallmentTargetEmi;
        }

        return (float) $row->EMIAmount;
    }

    /** @return array{installments: Collection, receipts: Collection, installmentStats: array{total: int, paid: int, overdue: int, upcoming: int}} */
    private function getPaymentDetails(?int $assetId, float $flatCost = 0.0, float $receivedAmount = 0.0): array
    {
        if (! $assetId) {
            return [
                'installments' => collect(),
                'receipts' => collect(),
                'installmentStats' => ['total' => 0, 'paid' => 0, 'overdue' => 0, 'upcoming' => 0],
                'installmentPaidTotal' => 0.0,
            ];
        }

        $installmentRows = DB::table('installment_due')
            ->where('AssetId', $assetId)
            ->where('IsDeleted', 0)
            ->where('IsActive', 1)
            ->orderBy('InstallmentNumber')
            ->get();

        $lastInstallmentNumber = (int) $installmentRows->max('InstallmentNumber');

        $lastInstallmentTargetEmi = 0.0;
        if ($installmentRows->isNotEmpty()) {
            $firstInstallmentsEmiSum = $installmentRows->reject(function ($row) use ($lastInstallmentNumber) {
                return (int) $row->InstallmentNumber === $lastInstallmentNumber;
            })->sum('EMIAmount');
            $lastInstallmentTargetEmi = max(0.0, $flatCost - $receivedAmount - $firstInstallmentsEmiSum);
        }

        $paymentPool = $this->resolveInstallmentPaymentPool($assetId);
        $installmentPaidTotal = $paymentPool['pool'];
        $allocations = $this->allocateInstallmentsFromPayments(
            $installmentRows,
            $paymentPool['receiptRows'],
            $lastInstallmentTargetEmi
        );
        $remainingBalance = $this->remainingFlatBalance($flatCost, $receivedAmount, $installmentPaidTotal);

        $installments = $installmentRows->map(function ($row) use (
            $remainingBalance,
            $lastInstallmentNumber,
            $allocations,
            $lastInstallmentTargetEmi
        ) {
                $dueDate = Carbon::parse($row->DueDate);
                $today = Carbon::today();
                $installmentNumber = (int) $row->InstallmentNumber;
                $dueAmount = $installmentNumber === $lastInstallmentNumber && $lastInstallmentTargetEmi > 0
                    ? $lastInstallmentTargetEmi
                    : (float) $row->DueAmount;
                $scheduleEmiAmount = (float) $row->EMIAmount;
                $allocation = $allocations[$installmentNumber] ?? [
                    'allocated' => 0.0,
                    'paid_on' => null,
                    'first_payment_on' => null,
                    'last_payment_on' => null,
                ];
                $allocated = (float) $allocation['allocated'];

                $status = $this->resolveInstallmentStatus(
                    $allocated,
                    $dueAmount,
                    $installmentNumber === $lastInstallmentNumber && $lastInstallmentTargetEmi > 0 ? $lastInstallmentTargetEmi : $scheduleEmiAmount,
                    $installmentNumber === $lastInstallmentNumber,
                    $dueDate,
                    $today
                );

                $paidOn = match ($status) {
                    'paid' => $allocation['paid_on'] ?? $allocation['first_payment_on'] ?? $allocation['last_payment_on'],
                    'partial' => $allocation['first_payment_on'] ?? $allocation['last_payment_on'],
                    default => null,
                };

                if ($status === 'paid' && ! $paidOn && $row->LastSettledDate) {
                    $paidOn = Carbon::parse($row->LastSettledDate);
                }

                $emiAmount = $this->emiAmountForInstallment(
                    $row,
                    $remainingBalance,
                    $lastInstallmentNumber,
                    $status === 'paid',
                    $lastInstallmentTargetEmi
                );
                $totalDue = (int) $row->InstallmentNumber === $lastInstallmentNumber
                    ? $emiAmount
                    : (float) $row->DueAmount;

                return (object) [
                    'installment_number' => (int) $row->InstallmentNumber,
                    'due_date_formatted' => $dueDate->format('d M Y'),
                    'emi_amount' => $emiAmount,
                    'emi_formatted' => $this->formatIndianCurrency($emiAmount),
                    'principal' => (float) $row->PrincipleAmount,
                    'interest' => (float) $row->InterestAmount,
                    'gst' => (float) $row->GSTAmount,
                    'total_due' => $totalDue,
                    'total_due_formatted' => $this->formatIndianCurrency($totalDue),
                    'balance_after' => (float) $row->RunningClosingBalance,
                    'balance_after_formatted' => $this->formatIndianCurrency((float) $row->RunningClosingBalance),
                    'paid_on_formatted' => $paidOn?->format('d M Y') ?? '—',
                    'status' => $status,
                    'is_past_due' => $dueDate->lt($today),
                    'status_label' => match ($status) {
                        'paid' => 'Paid',
                        'overdue' => 'Overdue',
                        'partial' => 'Partial',
                        default => 'Upcoming',
                    },
                ];
            });

        $installmentStats = [
            'total' => $installments->count(),
            'paid' => $installments->where('status', 'paid')->count(),
            'overdue' => $installments->filter(function ($inst) {
                return $inst->status === 'overdue' || ($inst->status === 'partial' && $inst->is_past_due);
            })->count(),
            'upcoming' => $installments->filter(function ($inst) {
                return $inst->status === 'upcoming' || ($inst->status === 'partial' && ! $inst->is_past_due);
            })->count(),
        ];

        $onlineTxModes = [];
        $successfulTxRows = DB::table('payment_transactions')
            ->where('asset_id', $assetId)
            ->where('status', 'SUCCESS')
            ->get(['payment_id', 'gateway_txn_id', 'merchant_txn_no', 'payment_mode']);

        foreach ($successfulTxRows as $txRow) {
            $modeLabel = 'Online' . (! empty($txRow->payment_mode) ? ' (' . $txRow->payment_mode . ')' : '');
            foreach ([$txRow->payment_id, $txRow->gateway_txn_id, $txRow->merchant_txn_no] as $keyCandidate) {
                if (! empty($keyCandidate)) {
                    $trimmedKey = trim((string) $keyCandidate);
                    $onlineTxModes[$trimmedKey] = $modeLabel;
                    if (strlen($trimmedKey) > 50) {
                        $onlineTxModes[substr($trimmedKey, 0, 50)] = $modeLabel;
                    }
                }
            }
        }

        $receipts = DB::table('cash_receipt_details')
            ->where('asset_number', $assetId)
            ->where('IsDeleted', 0)
            ->where('IsActive', 1)
            ->orderBy('created_date')
            ->get()
            ->map(function ($row) use ($onlineTxModes) {
                $date = $row->created_date ? Carbon::parse($row->created_date) : null;
                $formattedNumber = $this->formatReceiptNumber($row->receipt_number);

                return (object) [
                    'id' => (int) $row->id,
                    'receipt_number' => $formattedNumber,
                    'date_formatted' => $date?->format('d M Y') ?? '—',
                    'amount_formatted' => $this->formatIndianCurrency((float) $row->total_paid_amount),
                    'mode' => $onlineTxModes[$formattedNumber] ?? 'Cash Receipt',
                ];
            });

        return [
            'installments' => $installments,
            'receipts' => $receipts,
            'installmentStats' => $installmentStats,
            'installmentPaidTotal' => $installmentPaidTotal,
        ];
    }

    private function formatReceiptNumber(?string $value): string
    {
        if (! $value || trim($value) === '') {
            return '—';
        }

        $clean = trim($value);

        // Only expand Excel-style scientific notation (e.g. 1.23E+11), not text like "RC-EMI-1"
        if (preg_match('/^\d+(\.\d+)?[eE][+\-]?\d+$/', $clean)) {
            return number_format((float) $clean, 0, '.', '');
        }

        return $clean;
    }

}
