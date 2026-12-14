<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MmgayPossessionApplication;
use App\Models\MmgayPossessionStatusLog;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MmgayVillagerApiController extends Controller
{
    /**
     * Show MMGAV Villager dashboard details (parity with MMGAYCitizenController::dashboard).
     */
    public function dashboard(Request $request)
    {
        $user = Auth::user();

        $ownerInfo = null;
        if (Schema::hasTable('ownermaster')) {
            $ownerInfo = DB::table('ownermaster')
                ->leftJoin('blockmaster', 'ownermaster.BlockId', '=', 'blockmaster.BlockId')
                ->leftJoin('villagemaster', 'ownermaster.VillageId', '=', 'villagemaster.VillageId')
                ->leftJoin('districtmaster', 'ownermaster.DistrictId', '=', 'districtmaster.DistrictId')
                ->leftJoin('flatmaster', 'ownermaster.FlatId', '=', 'flatmaster.FlatId')
                ->leftJoin('blockmaster as fb', 'flatmaster.BlockId', '=', 'fb.BlockId')
                ->leftJoin('villagemaster as fv', 'flatmaster.VillageId', '=', 'fv.VillageId')
                ->leftJoin('districtmaster as fd', 'flatmaster.DistrictId', '=', 'fd.DistrictId')
                ->select(
                    'ownermaster.*',
                    'blockmaster.BlockName',
                    'villagemaster.VillageName',
                    'districtmaster.DistrictName',
                    'flatmaster.FlatNo',
                    'fb.BlockName as AllottedBlockName',
                    'fv.VillageName as AllottedVillageName',
                    'fd.DistrictName as AllottedDistrictName'
                )
                ->where('ownermaster.MobileNo', $user->mobile)
                ->first();
        }

        $possessionApplication = null;
        $logs = [];
        if ($ownerInfo) {
            $possessionApplication = DB::table('mmgay_possession_applications')
                ->where('owner_id', $ownerInfo->OwnerId)
                ->first();

            if ($possessionApplication) {
                $possessionApplication->plot_image_url = $possessionApplication->plot_image
                    ? asset('storage/' . ltrim($possessionApplication->plot_image, '/'))
                    : null;
                $possessionApplication->site_engineer_file_url = $possessionApplication->site_engineer_file
                    ? asset('storage/' . ltrim($possessionApplication->site_engineer_file, '/'))
                    : null;
                $possessionApplication->possession_certificate_url = $possessionApplication->possession_certificate
                    ? asset('storage/' . ltrim($possessionApplication->possession_certificate, '/'))
                    : null;

                $logs = DB::table('mmgay_possession_status_logs')
                    ->where('application_id', $possessionApplication->id)
                    ->orderBy('created_at', 'desc')
                    ->get();
            }
        }

        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'mobile' => $user->mobile,
                'email' => $user->email,
                'role' => $user->role,
                'scheme' => $user->scheme,
                'district_id' => $user->district_id,
                'district_name' => $user->district_name,
                'block_id' => $user->block_id,
                'block_name' => $user->block_name,
            ],
            'owner_info' => $ownerInfo,
            'possession_application' => $possessionApplication,
            'logs' => $logs,
        ]);
    }

    /**
     * Get scheduled visit slot options for the citizen.
     */
    public function submitPossessionForm()
    {
        $user = Auth::user();

        $application = MmgayPossessionApplication::where('user_id', $user->id)
            ->whereIn('physical_possession_status', ['Visit Scheduled', 'Rejected'])
            ->latest()
            ->first();

        if (!$application) {
            return response()->json(['success' => false, 'message' => 'No active scheduled visit found for your application.'], 404);
        }

        $owner = DB::table('ownermaster')->where('OwnerId', $application->owner_id)->first();
        if (!$owner || !MmgayPossessionApplication::isWhitelistedForPossession($owner->RegistrationNo)) {
            return response()->json(['success' => false, 'message' => 'Physical Possession is only available for verified HFA land registration entries.'], 400);
        }

        $logs = MmgayPossessionStatusLog::where('application_id', $application->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'application' => $application,
            'owner' => $owner,
            'logs' => $logs,
        ]);
    }

    /**
     * Save Citizen slot selection (validates slot against offered slots & handles bad date input).
     */
    public function submitPossession(Request $request)
    {
        $user = Auth::user();

        $application = MmgayPossessionApplication::where('user_id', $user->id)
            ->whereIn('physical_possession_status', ['Visit Scheduled', 'Rejected'])
            ->latest()
            ->first();

        if (!$application) {
            return response()->json(['success' => false, 'message' => 'No active scheduled visit found for your application.'], 404);
        }

        $owner = DB::table('ownermaster')->where('OwnerId', $application->owner_id)->first();
        if (!$owner || !MmgayPossessionApplication::isWhitelistedForPossession($owner->RegistrationNo)) {
            return response()->json(['success' => false, 'message' => 'Physical Possession is only available for verified HFA land registration entries.'], 400);
        }

        $request->validate([
            'selected_slot' => 'required|string',
        ], [
            'selected_slot.required' => 'Please select the scheduled meeting slot.',
        ]);

        $oldStatus = $application->physical_possession_status;
        $selectedSlot = trim((string) $request->input('selected_slot'));

        try {
            $dateTime = Carbon::parse($selectedSlot)->setTimezone(config('app.timezone'));
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid slot date/time format. Please select a valid scheduled slot.',
            ], 422);
        }

        $offeredSlots = array_values(array_filter([
            $application->visit_slot_1,
            $application->visit_slot_2,
            $application->visit_slot_3,
        ]));
        if (!empty($offeredSlots)) {
            $matchedSlot = collect($offeredSlots)->first(function ($slot) use ($dateTime) {
                return Carbon::parse($slot)->setTimezone(config('app.timezone'))->equalTo($dateTime);
            });
            if (!$matchedSlot) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid slot selected. Please choose one of the scheduled visit slots.',
                ], 422);
            }
            $dateTime = Carbon::parse($matchedSlot)->setTimezone(config('app.timezone'));
        }

        $application->update([
            'meeting_slot' => $dateTime->format('Y-m-d H:i:s'),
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

        return response()->json([
            'success' => true,
            'message' => 'You have successfully selected the visit slot: ' . $dateTime->format('d M Y - h:i A') . ' and submitted your request.',
            'application' => $application,
        ]);
    }

    /**
     * Download Citizen appointment slip (allotted flat location join + formatted location text matching Web).
     */
    public function downloadSlip(Request $request)
    {
        $user = Auth::user();

        $application = MmgayPossessionApplication::where('user_id', $user->id)
            ->whereIn('physical_possession_status', ['Slot Selected', 'Site Verified', 'Verified'])
            ->latest()
            ->first();

        if (!$application) {
            return response()->json(['success' => false, 'message' => 'No active possession application found.'], 404);
        }

        $owner = $this->resolveFormattedAllottedOwner($application->owner_id);
        if (!$owner) {
            return response()->json(['success' => false, 'message' => 'Owner details not found.'], 404);
        }

        $pdfData = [
            'application' => $application,
            'owner' => $owner,
        ];

        $pdf = Pdf::loadView('mmgay.citizen.pdf.appointment-slip', $pdfData)->setPaper('a4');
        $safeAppNo = str_replace(['/', '\\'], '-', $application->application_number);

        return $pdf->download('Possession-Slip-MMGAY-' . $safeAppNo . '.pdf');
    }

    /**
     * Download Prefilled Possession Report / Certificate PDF (parity with Web villager route).
     */
    public function downloadCertificate(Request $request, $secureId)
    {
        $user = Auth::user();

        $application = MmgayPossessionApplication::where('secure_id', $secureId)->first();
        if (!$application) {
            return response()->json(['success' => false, 'message' => 'Application not found.'], 404);
        }

        if ((int) $application->user_id !== (int) $user->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized access.'], 403);
        }

        $owner = $this->resolveFormattedAllottedOwner($application->owner_id);
        if (!$owner) {
            return response()->json(['success' => false, 'message' => 'Owner details not found.'], 404);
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

        $pdf = Pdf::loadView('mmgay.bdo.pdf.prefilled-form', $pdfData)->setPaper('a4');
        $safeAppNo = str_replace(['/', '\\'], '-', $application->application_number);

        return $pdf->download('Possession-Report-MMGAY-' . $safeAppNo . '.pdf');
    }

    /**
     * Download blank Final MMGAY Possession Letter Template PDF (parity with Web villager route).
     */
    public function downloadLetterTemplate(Request $request)
    {
        $filePath = public_path('docs/MMGAY-letter.pdf');
        if (!file_exists($filePath)) {
            $filePath = public_path('MMGAY-letter.pdf');
        }
        if (!file_exists($filePath)) {
            return response()->json(['success' => false, 'message' => 'MMGAY Possession Letter template not found.'], 404);
        }

        if ($request->input('format') === 'json') {
            $publicPath = file_exists(public_path('docs/MMGAY-letter.pdf'))
                ? asset('docs/MMGAY-letter.pdf')
                : asset('MMGAY-letter.pdf');
            return response()->json([
                'success' => true,
                'file_url' => $publicPath,
                'file_name' => 'MMGAY-letter.pdf',
            ]);
        }

        return response()->download($filePath, 'MMGAY-letter.pdf');
    }

    /**
     * Fetch owner with allotted flat Block/Village/District joins and standard prefixes.
     */
    private function resolveFormattedAllottedOwner($ownerId)
    {
        $owner = DB::table('ownermaster as o')
            ->leftJoin('flatmaster as f', 'o.FlatId', '=', 'f.FlatId')
            ->leftJoin('blockmaster as b', 'f.BlockId', '=', 'b.BlockId')
            ->leftJoin('villagemaster as v', 'f.VillageId', '=', 'v.VillageId')
            ->leftJoin('districtmaster as d', 'f.DistrictId', '=', 'd.DistrictId')
            ->where('o.OwnerId', $ownerId)
            ->select('o.*', 'b.BlockName', 'v.VillageName', 'd.DistrictName', 'f.FlatNo')
            ->first();

        if (!$owner) {
            return null;
        }

        $owner->BlockName = 'Property Allotted Block: ' . ($owner->BlockName ?? '—');
        $owner->VillageName = 'Property Allotted Village: ' . ($owner->VillageName ?? '—');
        $owner->DistrictName = 'Property Allotted District: ' . ($owner->DistrictName ?? '—');

        if (isset($owner->FlatNo)) {
            $owner->FlatNo = 'Property Allotted Flat No: ' . $owner->FlatNo;
        }
        if (isset($owner->OwnerAddress)) {
            $owner->OwnerAddress = 'Applicant Address: ' . $owner->OwnerAddress;
        }

        return $owner;
    }
}
