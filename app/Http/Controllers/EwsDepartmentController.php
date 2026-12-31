<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Facades\DataTables;
use App\Models\User;
use App\Models\Role;
use App\Models\RoleType;
use App\Models\EwsBuilderFlat;
use App\Models\EwsProject;
use App\Models\EwsTown;
use App\Models\EwsDeveloperLog;
use App\Helpers\EwsHelper;
use Illuminate\Support\Facades\Schema;
use App\Traits\EwsBuilderFlatsMatrixTrait;

class EwsDepartmentController extends Controller
{
    use EwsBuilderFlatsMatrixTrait;
    public function showLogin()
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->hasRole('ews_department') || $user->role === 'ews_department') {
                return redirect()->route('ews.department.dashboard');
            }
            if ($user->hasRole('ews_tcp') || in_array($user->role, ['ews_tcp', 'tcp'])) {
                return redirect()->route('ews.tcp.dashboard');
            }
            return redirect($user->dashboardRoute());
        }
        return view('ews.department.login');
    }

    public function login(Request $request)
    {
        $loginInput = $request->input('login') ?? $request->input('email');

        $request->validate([
            'email' => 'required_without:login|string',
            'login' => 'required_without:email|string',
            'password' => 'required|string',
        ]);

        $field = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'mobile';

        $credentials = [
            $field => $loginInput,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            if ($user->hasRole('ews_department') || $user->role === 'ews_department') {
                $request->session()->regenerate();
                $request->session()->forget('url.intended');
                return redirect()->route('ews.department.dashboard')->with('success', 'Logged in successfully! Welcome back, ' . $user->name);
            }

            if ($user->hasRole('ews_tcp') || in_array($user->role, ['ews_tcp', 'tcp'])) {
                $request->session()->regenerate();
                $request->session()->forget('url.intended');
                return redirect()->route('ews.tcp.dashboard')->with('success', 'Logged in successfully! Welcome back, ' . $user->name);
            }
            
            // Logout if authenticated user is not ews_department or ews_tcp
            Auth::logout();
            return redirect()->back()->with('error', 'Unauthorized: Only EWS Department and TCP accounts are permitted.');
        }

        return redirect()->back()->with('error', 'Invalid login credentials.');
    }

    public function dashboard(Request $request)
    {
        $user = Auth::user();
        $districtId = $request->input('district_id');
        $phase = $request->input('phase');
        $districts = DB::table('ews_districts')
            ->whereIn(DB::raw('LOWER(name)'), ['sonipat', 'gurugram', 'faridabad', 'panipat', 'rohtak', 'rewari', 'sonepat'])
            ->orderBy('name')
            ->get();
        
        $totalRegistrationCount = DB::table('ppt_members')
            ->when($districtId, fn($q) => $q->where('district_id', $districtId))
            ->when($phase, fn($q) => $q->where('phase', $phase))
            ->distinct('memberID')
            ->count('memberID');

        $registeredCount = DB::table('all_ews_data_1')
            ->where('verify_In_survey_app', 'yes')
            ->when($districtId, fn($q) => $q->where('dist_id', $districtId))
            ->when($phase, fn($q) => $q->where('phase', $phase))
            ->count();
        $allottedCount = DB::table('all_ews_data_544')
            ->where('Allotment', 'alloted')
            ->whereIn('id', function($q) use ($phase) {
                $q->select(DB::raw('MIN(id)'))
                  ->from('all_ews_data_544')
                  ->when($phase, fn($q2) => $q2->where('phase', $phase))
                  ->groupBy('PrivatePurchaserId');
            })
            ->when($districtId, fn($q) => $q->where('dist_id', $districtId))
            ->when($phase, fn($q) => $q->where('phase', $phase))
            ->count();
        $pendingCount = DB::table('ews_waiting_list_9')
            ->when($districtId, fn($q) => $q->where('dist_id', $districtId))
            ->when($phase, fn($q) => $q->where('phase', $phase))
            ->count();
        $rejectedPppCount = DB::table('ews_reject_ppp_exclusion_2')
            ->when($districtId, fn($q) => $q->where('dist_id', $districtId))
            ->when($phase, fn($q) => $q->where('phase', $phase))
            ->count();
        $rejectedPropertyCount = DB::table('ews_reject_property_in_india_3')
            ->when($districtId, fn($q) => $q->where('dist_id', $districtId))
            ->when($phase, fn($q) => $q->where('phase', $phase))
            ->count();
        $rejectedOwnershipCount = DB::table('ews_house_ownership_reject_4')
            ->when($districtId, fn($q) => $q->where('dist_id', $districtId))
            ->when($phase, fn($q) => $q->where('phase', $phase))
            ->count();
        $eligibleDrawCount = DB::table('all_ews_data_544')
            ->whereIn('id', function($q) use ($phase) {
                $q->select(DB::raw('MIN(id)'))
                  ->from('all_ews_data_544')
                  ->when($phase, fn($q2) => $q2->where('phase', $phase))
                  ->groupBy(DB::raw('COALESCE(PrivatePurchaserId, ApplicationNo, id)'));
            })
            ->when($districtId, fn($q) => $q->where('dist_id', $districtId))
            ->when($phase, fn($q) => $q->where('phase', $phase))
            ->count();
        $bookingCount = DB::table('all_ews_data_544')
            ->where('Paid', 'Paid')
            ->whereIn('id', function($q) use ($phase) {
                $q->select(DB::raw('MIN(id)'))
                  ->from('all_ews_data_544')
                  ->where('Paid', 'Paid')
                  ->when($phase, fn($q2) => $q2->where('phase', $phase))
                  ->groupBy(DB::raw('COALESCE(PrivatePurchaserId, ApplicationNo, id)'));
            })
            ->when($districtId, fn($q) => $q->where('dist_id', $districtId))
            ->when($phase, fn($q) => $q->where('phase', $phase))
            ->count();
        
        $notVisitedCount = DB::table('all_ews_data_544')
            ->where(function($q) {
                $q->whereNull('Paid')
                  ->orWhere('Paid', '!=', 'Paid');
            })
            ->whereIn('id', function($q) use ($phase) {
                $q->select(DB::raw('MIN(id)'))
                  ->from('all_ews_data_544')
                  ->when($phase, fn($q2) => $q2->where('phase', $phase))
                  ->groupBy(DB::raw('COALESCE(PrivatePurchaserId, ApplicationNo, id)'));
            })
            ->when($districtId, fn($q) => $q->where('dist_id', $districtId))
            ->when($phase, fn($q) => $q->where('phase', $phase))
            ->count();

        $adcPassedCount = DB::table('ews_eligible_6')
            ->when($districtId, fn($q) => $q->where('dist_id', $districtId))
            ->when($phase, fn($q) => $q->where('phase', $phase))
            ->count();
        
        $adcFailedCount = max(0, $bookingCount - $adcPassedCount);

        $drawRemainingCount = DB::table('all_ews_data_544')
            ->where('Allotment', 'not alloted')
            ->whereIn('id', function($q) use ($phase) {
                $q->select(DB::raw('MIN(id)'))
                  ->from('all_ews_data_544')
                  ->when($phase, fn($q2) => $q2->where('phase', $phase))
                  ->groupBy('PrivatePurchaserId');
            })
            ->when($districtId, fn($q) => $q->where('dist_id', $districtId))
            ->when($phase, fn($q) => $q->where('phase', $phase))
            ->count();

        $totalCount = $allottedCount + $pendingCount;

        $developerCount = User::whereIn('role', ['ews_stp', 'stp'])->count();
        $developerFlatsCount = DB::table('ews_builder_flats')->count();
        $developerLogsCount = DB::table('ews_developer_logs')->count();
        $notInSurveyCount = DB::table('all_ews_data_1')
            ->where('verify_In_survey_app', 'No')
            ->when($districtId, fn($q) => $q->where('dist_id', $districtId))
            ->when($phase, fn($q) => $q->where('phase', $phase))
            ->count();

        return view('ews.department.dashboard', compact(
            'user', 
            'totalRegistrationCount',
            'registeredCount', 
            'notInSurveyCount',
            'allottedCount', 
            'pendingCount', 
            'rejectedPppCount', 
            'rejectedPropertyCount', 
            'rejectedOwnershipCount',
            'eligibleDrawCount',
            'bookingCount',
            'notVisitedCount',
            'adcPassedCount',
            'adcFailedCount',
            'drawRemainingCount',
            'totalCount',
            'districts',
            'districtId',
            'phase',
            'developerCount',
            'developerFlatsCount',
            'developerLogsCount'
        ));
    }

    public function list(Request $request)
    {
        $user = Auth::user();
        $type = $request->input('type', 'all');
        $districtId = $request->input('district_id');
        $phase = $request->input('phase');
        $castCategory = $request->input('cast_category');
        $districts = DB::table('ews_districts')
            ->whereIn(DB::raw('LOWER(name)'), ['sonipat', 'gurugram', 'faridabad', 'panipat', 'rohtak', 'rewari', 'sonepat'])
            ->orderBy('name')
            ->get();
        $castCategories = Schema::hasTable('ews_allotted_8') && Schema::hasColumn('ews_allotted_8', 'cast_category')
            ? DB::table('ews_allotted_8')
                ->whereNotNull('cast_category')
                ->where('cast_category', '!=', '')
                ->distinct()
                ->orderBy('cast_category')
                ->pluck('cast_category')
            : collect();

        $totalRegistrationCount = DB::table('ppt_members')
            ->when($districtId, fn($q) => $q->where('district_id', $districtId))
            ->when($phase, fn($q) => $q->where('phase', $phase))
            ->distinct('memberID')
            ->count('memberID');

        $registeredCount = DB::table('all_ews_data_1')
            ->where('verify_In_survey_app', 'yes')
            ->when($districtId, fn($q) => $q->where('dist_id', $districtId))
            ->when($phase, fn($q) => $q->where('phase', $phase))
            ->count();
        $allottedCount = DB::table('all_ews_data_544')
            ->where('Allotment', 'alloted')
            ->whereIn('id', function($q) use ($phase) {
                $q->select(DB::raw('MIN(id)'))
                  ->from('all_ews_data_544')
                  ->when($phase, fn($q2) => $q2->where('phase', $phase))
                  ->groupBy('PrivatePurchaserId');
            })
            ->when($districtId, fn($q) => $q->where('dist_id', $districtId))
            ->when($phase, fn($q) => $q->where('phase', $phase))
            ->count();
        $pendingCount = DB::table('ews_waiting_list_9')
            ->when($districtId, fn($q) => $q->where('dist_id', $districtId))
            ->when($phase, fn($q) => $q->where('phase', $phase))
            ->count();
        $rejectedPppCount = DB::table('ews_reject_ppp_exclusion_2')
            ->when($districtId, fn($q) => $q->where('dist_id', $districtId))
            ->when($phase, fn($q) => $q->where('phase', $phase))
            ->count();
        $rejectedPropertyCount = DB::table('ews_reject_property_in_india_3')
            ->when($districtId, fn($q) => $q->where('dist_id', $districtId))
            ->when($phase, fn($q) => $q->where('phase', $phase))
            ->count();
        $rejectedOwnershipCount = DB::table('ews_house_ownership_reject_4')
            ->when($districtId, fn($q) => $q->where('dist_id', $districtId))
            ->when($phase, fn($q) => $q->where('phase', $phase))
            ->count();
        $eligibleDrawCount = DB::table('all_ews_data_544')
            ->whereIn('id', function($q) use ($phase) {
                $q->select(DB::raw('MIN(id)'))
                  ->from('all_ews_data_544')
                  ->when($phase, fn($q2) => $q2->where('phase', $phase))
                  ->groupBy(DB::raw('COALESCE(PrivatePurchaserId, ApplicationNo, id)'));
            })
            ->when($districtId, fn($q) => $q->where('dist_id', $districtId))
            ->when($phase, fn($q) => $q->where('phase', $phase))
            ->count();
        $bookingCount = DB::table('all_ews_data_544')
            ->where('Paid', 'Paid')
            ->whereIn('id', function($q) use ($phase) {
                $q->select(DB::raw('MIN(id)'))
                  ->from('all_ews_data_544')
                  ->where('Paid', 'Paid')
                  ->when($phase, fn($q2) => $q2->where('phase', $phase))
                  ->groupBy(DB::raw('COALESCE(PrivatePurchaserId, ApplicationNo, id)'));
            })
            ->when($districtId, fn($q) => $q->where('dist_id', $districtId))
            ->when($phase, fn($q) => $q->where('phase', $phase))
            ->count();
        
        $notVisitedCount = DB::table('all_ews_data_544')
            ->where(function($q) {
                $q->whereNull('Paid')
                  ->orWhere('Paid', '!=', 'Paid');
            })
            ->whereIn('id', function($q) use ($phase) {
                $q->select(DB::raw('MIN(id)'))
                  ->from('all_ews_data_544')
                  ->when($phase, fn($q2) => $q2->where('phase', $phase))
                  ->groupBy(DB::raw('COALESCE(PrivatePurchaserId, ApplicationNo, id)'));
            })
            ->when($districtId, fn($q) => $q->where('dist_id', $districtId))
            ->when($phase, fn($q) => $q->where('phase', $phase))
            ->count();

        $adcPassedCount = DB::table('ews_eligible_6')
            ->when($districtId, fn($q) => $q->where('dist_id', $districtId))
            ->when($phase, fn($q) => $q->where('phase', $phase))
            ->count();
        
        $adcFailedCount = max(0, $bookingCount - $adcPassedCount);

        $drawRemainingCount = DB::table('all_ews_data_544')
            ->where('Allotment', 'not alloted')
            ->whereIn('id', function($q) use ($phase) {
                $q->select(DB::raw('MIN(id)'))
                  ->from('all_ews_data_544')
                  ->when($phase, fn($q2) => $q2->where('phase', $phase))
                  ->groupBy('PrivatePurchaserId');
            })
            ->when($districtId, fn($q) => $q->where('dist_id', $districtId))
            ->when($phase, fn($q) => $q->where('phase', $phase))
            ->count();

        $totalCount = $allottedCount + $pendingCount;

        $developerCount = User::whereIn('role', ['ews_stp', 'stp'])->count();
        $developerFlatsCount = DB::table('ews_builder_flats')->count();
        $developerLogsCount = DB::table('ews_developer_logs')->count();
        $notInSurveyCount = DB::table('all_ews_data_1')
            ->where('verify_In_survey_app', 'No')
            ->when($districtId, fn($q) => $q->where('dist_id', $districtId))
            ->when($phase, fn($q) => $q->where('phase', $phase))
            ->count();

        return view('ews.department.list', compact(
            'user', 
            'type',
            'totalRegistrationCount',
            'registeredCount', 
            'notInSurveyCount',
            'allottedCount', 
            'pendingCount', 
            'rejectedPppCount', 
            'rejectedPropertyCount', 
            'rejectedOwnershipCount',
            'eligibleDrawCount',
            'bookingCount',
            'notVisitedCount',
            'adcPassedCount',
            'adcFailedCount',
            'drawRemainingCount',
            'totalCount',
            'districts',
            'districtId',
            'phase',
            'castCategory',
            'castCategories',
            'developerCount',
            'developerFlatsCount',
            'developerLogsCount'
        ));
    }

    public function getBeneficiaryData(Request $request)
    {
        $type = $request->input('type', 'all');
        $districtId = $request->input('district_id');
        $phase = $request->input('phase');
        $castCategory = $request->input('cast_category');

        if ($type === 'ppt_members') {
            $query = DB::table('ppt_members')
                ->select(
                    DB::raw('MIN(id) as secure_id'),
                    DB::raw('MIN(id) as id'),
                    DB::raw('MIN(familyID) as application_number'),
                    DB::raw('MIN(fullName) as full_name'),
                    DB::raw('NULL as aadhar_no'),
                    DB::raw('MIN(mobileNo) as mobile_number'),
                    DB::raw("'N/A' as flat_no"),
                    DB::raw("'ppt_members' as type"),
                    DB::raw("'Total registration' as status"),
                    DB::raw('MIN(district) as dist_name'),
                    DB::raw('MIN(district_id) as dist_id')
                )
                ->when($districtId, fn($q) => $q->where('district_id', $districtId))
                ->groupBy('memberID');
        } elseif ($type === 'not_in_survey') {
            $query = DB::table('all_ews_data_1')
                ->where('verify_In_survey_app', 'No')
                ->select(
                    'secure_id',
                    'id',
                    'application_number',
                    'full_name',
                    DB::raw('NULL as aadhar_no'),
                    'mobile_number',
                    DB::raw("'N/A' as flat_no"),
                    DB::raw("'not_in_survey' as type"),
                    DB::raw("'Rejected in survey app' as status"),
                    'dist_name',
                    'dist_id'
                )
                ->when($districtId, fn($q) => $q->where('dist_id', $districtId));
        } elseif ($type === 'registered') {
            $query = DB::table('all_ews_data_1')
                ->where('verify_In_survey_app', 'yes')
                ->select(
                    'secure_id',
                    'id',
                    'application_number',
                    'full_name',
                    DB::raw('NULL as aadhar_no'),
                    'mobile_number',
                    DB::raw("'N/A' as flat_no"),
                    DB::raw("'registered' as type"),
                    DB::raw("'Verify in survey app' as status"),
                    'dist_name',
                    'dist_id'
                )
                ->when($districtId, fn($q) => $q->where('dist_id', $districtId));
        } elseif ($type === 'allotted') {
            $query = DB::table('all_ews_data_544')
                ->leftJoin('ews_allotted_8', DB::raw('COALESCE(all_ews_data_544.ApplicationNo, all_ews_data_544.ApplicationNo_2)'), '=', 'ews_allotted_8.application_number')
                ->where('all_ews_data_544.Allotment', 'alloted')
                ->whereIn('all_ews_data_544.id', function($q) {
                    $q->select(DB::raw('MIN(id)'))
                      ->from('all_ews_data_544')
                      ->groupBy('PrivatePurchaserId');
                })
                ->select(
                    'all_ews_data_544.secure_id',
                    'all_ews_data_544.id',
                    DB::raw('COALESCE(all_ews_data_544.ApplicationNo, all_ews_data_544.ApplicationNo_2) as application_number'),
                    DB::raw('all_ews_data_544.PrivatePurchaserName as full_name'),
                    DB::raw('all_ews_data_544.AadhaarNo as aadhar_no'),
                    DB::raw('COALESCE(all_ews_data_544.MobileNo, all_ews_data_544.MobileNo_2) as mobile_number'),
                    DB::raw('COALESCE(all_ews_data_544.Flat_PlotNo, all_ews_data_544.Flat_plotno_2) as flat_no'),
                    'ews_allotted_8.cast_category',
                    DB::raw("'allotted' as type"),
                    DB::raw("'Allotted' as status"),
                    DB::raw('all_ews_data_544.dist as dist_name'),
                    'all_ews_data_544.dist_id'
                );
        } elseif ($type === 'pending') {
            $query = DB::table('ews_waiting_list_9')
                ->whereIn('id', function($q) {
                    $q->select(DB::raw('MIN(id)'))
                      ->from('ews_waiting_list_9')
                      ->groupBy('application_number');
                })
                ->select('secure_id', 'id', 'application_number', 'full_name', 'aadhar_no', 'mobile_number', 'flat_no', DB::raw("'pending' as type"), DB::raw("'Waiting' as status"), 'dist_name', 'dist_id');
        } elseif ($type === 'rejected_ppp') {
            $query = DB::table('ews_reject_ppp_exclusion_2')
                ->select(
                    'secure_id',
                    'id',
                    'application_number',
                    'full_name',
                    'aadhar_no',
                    'mobile_number',
                    DB::raw("'N/A' as flat_no"),
                    DB::raw("'rejected_ppp' as type"),
                    DB::raw("'Rejected' as status"),
                    'dist_name',
                    'dist_id'
                );
        } elseif ($type === 'rejected_property') {
            $query = DB::table('ews_reject_property_in_india_3')
                ->select(
                    'secure_id',
                    'id',
                    'application_number',
                    'full_name',
                    'aadhar_no',
                    'mobile_number',
                    DB::raw("'N/A' as flat_no"),
                    DB::raw("'rejected_property' as type"),
                    DB::raw("'Rejected' as status"),
                    'dist_name',
                    'dist_id'
                );
        } elseif ($type === 'rejected_ownership') {
            $query = DB::table('ews_house_ownership_reject_4')
                ->select(
                    'secure_id',
                    'id',
                    'application_number',
                    'full_name',
                    'aadhar_no',
                    'mobile_number',
                    DB::raw("'N/A' as flat_no"),
                    DB::raw("'rejected_ownership' as type"),
                    DB::raw("'Rejected' as status"),
                    'dist_name',
                    'dist_id'
                );
        } elseif ($type === 'eligible_draw') {
            $query = DB::table(DB::raw("(
                SELECT secure_id, id, COALESCE(ApplicationNo, ApplicationNo_2) as application_number, PrivatePurchaserName as full_name, AadhaarNo as aadhar_no, COALESCE(MobileNo, MobileNo_2) as mobile_number, COALESCE(Flat_PlotNo, Flat_plotno_2) as flat_no, 'eligible_draw' as type, 'Eligible for booking' as status, dist as dist_name, dist_id, phase 
                FROM all_ews_data_544
                WHERE id IN (
                    SELECT MIN(id) 
                    FROM all_ews_data_544
                    GROUP BY COALESCE(PrivatePurchaserId, ApplicationNo, id)
                )
            ) as eligible_beneficiaries"));
        } elseif ($type === 'booking') {
            $query = DB::table('all_ews_data_544')
                ->where('Paid', 'Paid')
                ->whereIn('id', function($q) {
                    $q->select(DB::raw('MIN(id)'))
                      ->from('all_ews_data_544')
                      ->where('Paid', 'Paid')
                      ->groupBy(DB::raw('COALESCE(PrivatePurchaserId, ApplicationNo, id)'));
                })
                ->select('secure_id', 'id', DB::raw('COALESCE(ApplicationNo, ApplicationNo_2) as application_number'), DB::raw('PrivatePurchaserName as full_name'), DB::raw('AadhaarNo as aadhar_no'), DB::raw('COALESCE(MobileNo, MobileNo_2) as mobile_number'), DB::raw("'N/A' as flat_no"), DB::raw("'booking' as type"), DB::raw("'Booking Amount Received' as status"), DB::raw('dist as dist_name'), 'dist_id');
        } elseif ($type === 'not_visited') {
            $query = DB::table('all_ews_data_544')
                ->where(function($q) {
                    $q->whereNull('Paid')
                      ->orWhere('Paid', '!=', 'Paid');
                })
                ->whereIn('id', function($q) {
                    $q->select(DB::raw('MIN(id)'))
                      ->from('all_ews_data_544')
                      ->groupBy(DB::raw('COALESCE(PrivatePurchaserId, ApplicationNo, id)'));
                })
                ->select(
                    'secure_id',
                    'id',
                    DB::raw('COALESCE(ApplicationNo, ApplicationNo_2) as application_number'),
                    DB::raw('PrivatePurchaserName as full_name'),
                    DB::raw('AadhaarNo as aadhar_no'),
                    DB::raw('COALESCE(MobileNo, MobileNo_2) as mobile_number'),
                    DB::raw("'N/A' as flat_no"),
                    DB::raw("'not_visited' as type"),
                    DB::raw("'Booking Amount Not Received' as status"),
                    DB::raw('dist as dist_name'),
                    'dist_id'
                );
        } elseif ($type === 'adc_passed') {
            $query = DB::table('ews_eligible_6')
                ->select('secure_id', 'id', 'application_number', 'full_name', 'aadhar_no', 'mobile_number', DB::raw("'N/A' as flat_no"), DB::raw("'adc_passed' as type"), DB::raw("'Eligible' as status"), 'dist_name', 'dist_id');
        } elseif ($type === 'adc_failed') {
            $query = DB::table('all_ews_data_544')
                ->where('Paid', 'Paid')
                ->whereIn('id', function($q) {
                    $q->select(DB::raw('MIN(id)'))
                      ->from('all_ews_data_544')
                      ->where('Paid', 'Paid')
                      ->groupBy(DB::raw('COALESCE(PrivatePurchaserId, ApplicationNo, id)'));
                })
                ->whereNotIn(DB::raw('COALESCE(ApplicationNo, ApplicationNo_2)'), function($q) {
                    $q->select('application_number')
                      ->from('ews_eligible_6')
                      ->whereNotNull('application_number');
                })
                ->select(
                    'secure_id',
                    'id',
                    DB::raw('COALESCE(ApplicationNo, ApplicationNo_2) as application_number'),
                    DB::raw('PrivatePurchaserName as full_name'),
                    DB::raw('AadhaarNo as aadhar_no'),
                    DB::raw('COALESCE(MobileNo, MobileNo_2) as mobile_number'),
                    DB::raw("'N/A' as flat_no"),
                    DB::raw("'adc_failed' as type"),
                    DB::raw("'Not Eligible' as status"),
                    DB::raw('dist as dist_name'),
                    'dist_id'
                );
        } elseif ($type === 'draw_remaining') {
            $query = DB::table('all_ews_data_544')
                ->where('Allotment', 'not alloted')
                ->whereIn('id', function($q) {
                    $q->select(DB::raw('MIN(id)'))
                      ->from('all_ews_data_544')
                      ->groupBy('PrivatePurchaserId');
                })
                ->select('secure_id', 'id', DB::raw('COALESCE(ApplicationNo, ApplicationNo_2) as application_number'), DB::raw('PrivatePurchaserName as full_name'), DB::raw('AadhaarNo as aadhar_no'), DB::raw('COALESCE(MobileNo, MobileNo_2) as mobile_number'), DB::raw("'N/A' as flat_no"), DB::raw("'draw_remaining' as type"), DB::raw("'Unallotted' as status"), DB::raw('dist as dist_name'), 'dist_id');
        } else {
            $query = DB::table(DB::raw("(
                SELECT secure_id, id, COALESCE(ApplicationNo, ApplicationNo_2) as application_number, PrivatePurchaserName as full_name, AadhaarNo as aadhar_no, COALESCE(MobileNo, MobileNo_2) as mobile_number, COALESCE(Flat_PlotNo, Flat_plotno_2) as flat_no, 'allotted' as type, 'Allotted' as status, dist as dist_name, dist_id, phase FROM all_ews_data_544 
                WHERE Allotment = 'alloted' AND id IN (SELECT MIN(id) FROM all_ews_data_544 GROUP BY PrivatePurchaserId)
                UNION ALL
                SELECT secure_id, id, application_number, full_name, aadhar_no, mobile_number, flat_no, 'pending' as type, 'Waiting' as status, dist_name, dist_id, phase FROM ews_waiting_list_9
                WHERE id IN (SELECT MIN(id) FROM ews_waiting_list_9 GROUP BY application_number)
            ) as beneficiaries"));
        }

        if ($districtId && $type !== 'ppt_members' && $type !== 'not_in_survey') {
            $query->where($type === 'allotted' ? 'all_ews_data_544.dist_id' : 'dist_id', $districtId);
        }

        if ($phase) {
            if ($type === 'ppt_members') {
                $query->where('ppt_members.phase', $phase);
            } elseif ($type === 'allotted') {
                $query->where('all_ews_data_544.phase', $phase);
            } else {
                $query->where('phase', $phase);
            }
        }

        if ($castCategory && $type === 'allotted') {
            $query->where('ews_allotted_8.cast_category', $castCategory);
        }

        $datatables = DataTables::of($query);

        // Filter and Order mappings for DataTables columns
        $datatables->filterColumn('application_number', function($q, $keyword) use ($type) {
            if ($type === 'ppt_members') {
                $q->where('ppt_members.familyID', 'like', "%{$keyword}%");
            } elseif (in_array($type, ['booking', 'not_visited', 'adc_failed', 'draw_remaining', 'allotted'])) {
                $q->where(function($sub) use ($keyword) {
                    $sub->where('all_ews_data_544.ApplicationNo', 'like', "%{$keyword}%")
                        ->orWhere('all_ews_data_544.ApplicationNo_2', 'like', "%{$keyword}%");
                });
            } else {
                $q->where('application_number', 'like', "%{$keyword}%");
            }
        });

        $datatables->filterColumn('full_name', function($q, $keyword) use ($type) {
            if ($type === 'ppt_members') {
                $q->where('ppt_members.fullName', 'like', "%{$keyword}%");
            } elseif (in_array($type, ['booking', 'not_visited', 'adc_failed', 'draw_remaining', 'allotted'])) {
                $q->where('all_ews_data_544.PrivatePurchaserName', 'like', "%{$keyword}%");
            } else {
                $q->where('full_name', 'like', "%{$keyword}%");
            }
        });

        $datatables->filterColumn('dist_name', function($q, $keyword) use ($type) {
            if ($type === 'ppt_members') {
                $q->where('ppt_members.district', 'like', "%{$keyword}%");
            } elseif (in_array($type, ['booking', 'not_visited', 'adc_failed', 'draw_remaining', 'allotted'])) {
                $q->where('all_ews_data_544.dist', 'like', "%{$keyword}%");
            } else {
                $q->where('dist_name', 'like', "%{$keyword}%");
            }
        });

        $datatables->filterColumn('mobile_number', function($q, $keyword) use ($type) {
            if ($type === 'ppt_members') {
                $q->where('ppt_members.mobileNo', 'like', "%{$keyword}%");
            } elseif (in_array($type, ['booking', 'not_visited', 'adc_failed', 'draw_remaining', 'allotted'])) {
                $q->where(function($sub) use ($keyword) {
                    $sub->where('all_ews_data_544.MobileNo', 'like', "%{$keyword}%")
                        ->orWhere('all_ews_data_544.MobileNo_2', 'like', "%{$keyword}%");
                });
            } else {
                $q->where('mobile_number', 'like', "%{$keyword}%");
            }
        });

        $datatables->filterColumn('aadhar_no', function($q, $keyword) use ($type) {
            if (in_array($type, ['booking', 'not_visited', 'adc_failed', 'draw_remaining', 'allotted'])) {
                $q->where('all_ews_data_544.AadhaarNo', 'like', "%{$keyword}%");
            } elseif (in_array($type, ['ppt_members', 'not_in_survey', 'registered'])) {
                $q->whereRaw('1=0');
            } else {
                $q->where('aadhar_no', 'like', "%{$keyword}%");
            }
        });

        $datatables->filterColumn('flat_no', function($q, $keyword) use ($type) {
            if (in_array($type, ['booking', 'not_visited', 'adc_failed', 'draw_remaining', 'allotted'])) {
                $q->where(function($sub) use ($keyword) {
                    $sub->where('all_ews_data_544.Flat_PlotNo', 'like', "%{$keyword}%")
                        ->orWhere('all_ews_data_544.Flat_plotno_2', 'like', "%{$keyword}%");
                });
            } elseif ($type === 'pending' || $type === 'all') {
                $q->where('flat_no', 'like', "%{$keyword}%");
            } else {
                $q->whereRaw('1=0');
            }
        });

        $datatables->filterColumn('cast_category', function($q, $keyword) use ($type) {
            if ($type === 'allotted') {
                $q->where('ews_allotted_8.cast_category', 'like', "%{$keyword}%");
            } else {
                $q->whereRaw('1=0');
            }
        });

        $datatables->filterColumn('status', function($q, $keyword) use ($type) {
            $statusMap = [
                'ppt_members' => 'Total registration',
                'not_in_survey' => 'Rejected in survey app',
                'registered' => 'Verify in survey app',
                'allotted' => 'Allotted',
                'pending' => 'Waiting',
                'rejected_ppp' => 'Rejected',
                'rejected_property' => 'Rejected',
                'rejected_ownership' => 'Rejected',
                'eligible_draw' => 'Eligible for booking',
                'booking' => 'Booking Amount Received',
                'not_visited' => 'Booking Amount Not Received',
                'adc_passed' => 'Eligible',
                'adc_failed' => 'Not Eligible',
                'draw_remaining' => 'Unallotted',
            ];
            $currentStatus = $statusMap[$type] ?? '';
            if ($currentStatus && stripos($currentStatus, $keyword) !== false) {
                $q->whereRaw('1=1');
            } elseif (in_array($type, ['registered', 'allotted', 'adc_passed', 'pending', 'all'])) {
                $q->where('status', 'like', "%{$keyword}%");
            } else {
                $q->whereRaw('1=0');
            }
        });

        // Column sorting handlers
        if ($type === 'ppt_members') {
            $datatables->orderColumn('application_number', 'familyID $1')
                ->orderColumn('full_name', 'fullName $1')
                ->orderColumn('dist_name', 'district $1')
                ->orderColumn('mobile_number', 'mobileNo $1');
        } elseif (in_array($type, ['booking', 'not_visited', 'adc_failed', 'draw_remaining', 'allotted'])) {
            $datatables->orderColumn('application_number', 'COALESCE(all_ews_data_544.ApplicationNo, all_ews_data_544.ApplicationNo_2) $1')
                ->orderColumn('full_name', 'all_ews_data_544.PrivatePurchaserName $1')
                ->orderColumn('dist_name', 'all_ews_data_544.dist $1')
                ->orderColumn('mobile_number', 'COALESCE(all_ews_data_544.MobileNo, all_ews_data_544.MobileNo_2) $1');
            if ($type === 'allotted') {
                $datatables->orderColumn('flat_no', 'COALESCE(all_ews_data_544.Flat_PlotNo, all_ews_data_544.Flat_plotno_2) $1')
                    ->orderColumn('cast_category', 'ews_allotted_8.cast_category $1');
            }
        }

        return $datatables
            ->addIndexColumn()
            ->addColumn('actions', function ($row) {
                $secId = !empty($row->secure_id) ? $row->secure_id : EwsHelper::encodeSecureId($row->id);
                $viewUrl = route('ews.department.beneficiary.show', ['type' => $row->type, 'secure_id' => $secId]);
                return '
                    <div class="text-right">
                        <a href="'.$viewUrl.'" class="px-2.5 py-1.5 bg-emerald-50 hover:bg-emerald-600 hover:text-white text-emerald-600 rounded-lg text-[9px] font-black uppercase transition-all shadow-sm border border-emerald-100">
                            View Details
                        </a>
                    </div>
                ';
            })
            ->rawColumns(['actions'])
            ->make(true);
    }

    public function showBeneficiary($type, $secureId)
    {
        $user = Auth::user();

        $fetchBySecId = function($tableName) use ($secureId) {
            return DB::table($tableName)->where('secure_id', $secureId)->first();
        };

        if ($type === 'ppt_members') {
            $beneficiary = DB::table('ppt_members')->where('id', $secureId)->first();
            if ($beneficiary) {
                $beneficiary->application_number = $beneficiary->familyID;
                $beneficiary->full_name = $beneficiary->fullName;
                $beneficiary->aadhar_no = 'N/A';
                $beneficiary->mobile_number = $beneficiary->mobileNo;
                $beneficiary->flat_no = 'N/A';
                $beneficiary->dist_name = $beneficiary->district;
            }
        } elseif ($type === 'not_in_survey') {
            $beneficiary = $fetchBySecId('all_ews_data_1');
            if ($beneficiary) {
                $beneficiary->flat_no = 'N/A';
            }
        } elseif ($type === 'registered') {
            $beneficiary = $fetchBySecId('all_ews_data_1');
            if ($beneficiary) {
                $beneficiary->flat_no = 'N/A';
            }
        } elseif ($type === 'allotted') {
            $beneficiary = DB::table('all_ews_data_544')->where('secure_id', $secureId)->first();
            if ($beneficiary) {
                $beneficiary->application_number = $beneficiary->ApplicationNo ?? $beneficiary->ApplicationNo_2 ?? null;
                $beneficiary->full_name = $beneficiary->PrivatePurchaserName ?? null;
                $beneficiary->aadhar_no = $beneficiary->AadhaarNo ?? null;
                $beneficiary->mobile_number = $beneficiary->MobileNo ?? $beneficiary->MobileNo_2 ?? null;
                $beneficiary->dist_name = $beneficiary->dist ?? null;
                $beneficiary->flat_no = $beneficiary->Flat_PlotNo ?? $beneficiary->Flat_plotno_2 ?? null;
                $beneficiary->cast_category = !empty($beneficiary->application_number)
                    ? DB::table('ews_allotted_8')->where('application_number', $beneficiary->application_number)->value('cast_category')
                    : null;
            }
        } elseif ($type === 'pending') {
            $beneficiary = $fetchBySecId('ews_waiting_list_9');
        } elseif ($type === 'rejected_ppp') {
            $rejectRecord = DB::table('ews_reject_ppp_exclusion_2')->where('secure_id', $secureId)->first();
            $beneficiary = $rejectRecord ? DB::table('all_ews_data_1')->where('application_number', $rejectRecord->application_number)->first() : null;
            if ($beneficiary) {
                $beneficiary->flat_no = 'N/A';
            }
        } elseif ($type === 'rejected_property') {
            $rejectRecord = DB::table('ews_reject_property_in_india_3')->where('secure_id', $secureId)->first();
            $beneficiary = $rejectRecord ? DB::table('all_ews_data_1')->where('application_number', $rejectRecord->application_number)->first() : null;
            if ($beneficiary) {
                $beneficiary->flat_no = 'N/A';
            }
        } elseif ($type === 'rejected_ownership') {
            $rejectRecord = DB::table('ews_house_ownership_reject_4')->where('secure_id', $secureId)->first();
            $beneficiary = $rejectRecord ? DB::table('all_ews_data_1')->where('application_number', $rejectRecord->application_number)->first() : null;
            if ($beneficiary) {
                $beneficiary->flat_no = 'N/A';
            }
        } elseif ($type === 'eligible_draw') {
            $beneficiary = DB::table('all_ews_data_544')->where('secure_id', $secureId)->first();
            if ($beneficiary) {
                $beneficiary->application_number = $beneficiary->ApplicationNo ?? $beneficiary->ApplicationNo_2 ?? null;
                $beneficiary->full_name = $beneficiary->PrivatePurchaserName ?? null;
                $beneficiary->aadhar_no = $beneficiary->AadhaarNo ?? null;
                $beneficiary->mobile_number = $beneficiary->MobileNo ?? $beneficiary->MobileNo_2 ?? null;
                $beneficiary->dist_name = $beneficiary->dist ?? null;
                $beneficiary->flat_no = 'N/A';
            }
        } elseif ($type === 'booking') {
            $beneficiary = DB::table('all_ews_data_544')->where('secure_id', $secureId)->first();
            if ($beneficiary) {
                $beneficiary->application_number = $beneficiary->ApplicationNo ?? $beneficiary->ApplicationNo_2 ?? null;
                $beneficiary->full_name = $beneficiary->PrivatePurchaserName ?? null;
                $beneficiary->aadhar_no = $beneficiary->AadhaarNo ?? null;
                $beneficiary->mobile_number = $beneficiary->MobileNo ?? $beneficiary->MobileNo_2 ?? null;
                $beneficiary->dist_name = $beneficiary->dist ?? null;
                $beneficiary->flat_no = 'N/A';
            }
        } elseif ($type === 'not_visited') {
            $beneficiary = DB::table('all_ews_data_544')->where('secure_id', $secureId)->first();
            if ($beneficiary) {
                $beneficiary->application_number = $beneficiary->ApplicationNo ?? $beneficiary->ApplicationNo_2 ?? null;
                $beneficiary->full_name = $beneficiary->PrivatePurchaserName ?? null;
                $beneficiary->aadhar_no = $beneficiary->AadhaarNo ?? null;
                $beneficiary->mobile_number = $beneficiary->MobileNo ?? $beneficiary->MobileNo_2 ?? null;
                $beneficiary->dist_name = $beneficiary->dist ?? null;
                $beneficiary->flat_no = 'N/A';
            }
        } elseif ($type === 'adc_passed') {
            $beneficiary = $fetchBySecId('ews_eligible_6');
            if ($beneficiary) {
                $beneficiary->flat_no = 'N/A';
            }
        } elseif ($type === 'adc_failed') {
            $beneficiary = DB::table('all_ews_data_544')->where('secure_id', $secureId)->first();
            if ($beneficiary) {
                $beneficiary->application_number = $beneficiary->ApplicationNo ?? $beneficiary->ApplicationNo_2 ?? null;
                $beneficiary->full_name = $beneficiary->PrivatePurchaserName ?? null;
                $beneficiary->aadhar_no = $beneficiary->AadhaarNo ?? null;
                $beneficiary->mobile_number = $beneficiary->MobileNo ?? $beneficiary->MobileNo_2 ?? null;
                $beneficiary->dist_name = $beneficiary->dist ?? null;
                $beneficiary->flat_no = 'N/A';
            }
        } elseif ($type === 'draw_remaining') {
            $beneficiary = DB::table('all_ews_data_544')->where('secure_id', $secureId)->first();
            if ($beneficiary) {
                $beneficiary->application_number = $beneficiary->ApplicationNo ?? $beneficiary->ApplicationNo_2 ?? null;
                $beneficiary->full_name = $beneficiary->PrivatePurchaserName ?? null;
                $beneficiary->aadhar_no = $beneficiary->AadhaarNo ?? null;
                $beneficiary->mobile_number = $beneficiary->MobileNo ?? $beneficiary->MobileNo_2 ?? null;
                $beneficiary->dist_name = $beneficiary->dist ?? null;
                $beneficiary->flat_no = 'N/A';
            }
        } else {
            abort(404, 'Invalid beneficiary type.');
        }

        if (!$beneficiary) {
            abort(404, 'Beneficiary record not found.');
        }

        // Match mobile or application number in all_ews_data_1 to get full record
        $fullRecord = null;
        if (!empty($beneficiary->mobile_number)) {
            $fullRecord = DB::table('all_ews_data_1')->where('mobile_number', $beneficiary->mobile_number)->first();
        }
        if (!$fullRecord && !empty($beneficiary->application_number)) {
            $fullRecord = DB::table('all_ews_data_1')->where('application_number', $beneficiary->application_number)->first();
        }

        // Merge full details into beneficiary object
        if ($fullRecord) {
            foreach (get_object_vars($fullRecord) as $key => $value) {
                if (!isset($beneficiary->$key) || $beneficiary->$key === null || $beneficiary->$key === '') {
                    $beneficiary->$key = $value;
                }
            }
        }

        $beneficiary->status = match ($type) {
            'ppt_members' => 'Total registration',
            'not_in_survey' => 'Rejected in survey app',
            'registered' => 'Verify in survey app',
            'allotted' => 'Allotted',
            'pending' => 'Waiting',
            'rejected_ppp' => 'Rejected',
            'rejected_property' => 'Rejected',
            'rejected_ownership' => 'Rejected',
            'eligible_draw' => 'Eligible for booking',
            'booking' => 'Booking Amount Received',
            'not_visited' => 'Booking Amount Not Received',
            'adc_passed' => 'Eligible',
            'adc_failed' => 'Not Eligible',
            'draw_remaining' => 'Unallotted',
        };
        $beneficiary->type = $type;

        return view('ews.department.show_beneficiary', compact('user', 'beneficiary', 'type'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('ews.department.login')->with('logout_toast', [
            'portal' => 'EWS • Department Portal',
            'title' => 'Logged Out Successfully',
            'message' => 'You have been securely signed out of your session.',
        ]);
    }

    // ─── EWS STP MANAGEMENT METHODS ────────────────────────────

    public function developersIndex(Request $request)
    {
        $user = Auth::user();
        $districts = DB::table('ews_stp_districts')->where('is_active', 1)->orderBy('name')->get();
        if ($districts->isEmpty()) {
            $districts = DB::table('ews_districts')
                ->whereIn(DB::raw('UPPER(name)'), ['FARIDABAD', 'GURUGRAM', 'HISAR', 'PANCHKULA', 'ROHTAK'])
                ->orderBy('name')
                ->get();
        }
        $developerCount = User::whereIn('role', ['ews_stp', 'stp'])->count();
        $developerFlatsCount = DB::table('ews_builder_flats')->count();
        $developerLogsCount = DB::table('ews_developer_logs')->count();

        return view('ews.department.developers.index', compact(
            'user', 'districts', 'developerCount', 'developerFlatsCount', 'developerLogsCount'
        ));
    }

    public function getDevelopersData(Request $request)
    {
        $query = User::whereIn('role', ['ews_stp', 'stp'])->orderBy('id', 'desc');

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('flats_count', function ($row) {
                return DB::table('ews_builder_flats')->where('created_by', $row->id)->count();
            })
            ->addColumn('status_badge', function ($row) {
                if ($row->Is_Active == '1') {
                    return '<span class="px-2.5 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-full text-[9px] font-black uppercase tracking-wide">Active</span>';
                }
                return '<span class="px-2.5 py-1 bg-rose-50 text-rose-700 border border-rose-200 rounded-full text-[9px] font-black uppercase tracking-wide">Inactive</span>';
            })
            ->addColumn('actions', function ($row) {
                $secureId = !empty($row->secure_id) ? $row->secure_id : EwsHelper::encodeSecureId($row->id);
                $editDataStr = htmlspecialchars(json_encode([
                    'secure_id' => $secureId,
                    'name' => $row->name,
                    'email' => $row->email,
                    'mobile' => $row->mobile,
                    'district_name' => $row->district_name,
                    'Is_Active' => $row->Is_Active,
                ]), ENT_QUOTES, 'UTF-8');

                $deleteRoute = route('ews.department.developers.destroy', $secureId);
                $csrf = csrf_field();
                $method = method_field('DELETE');

                return '
                    <div class="flex items-center justify-end gap-2">
                        <button type="button" onclick=\'openEditModal('.$editDataStr.')\' class="px-2.5 py-1.5 bg-sky-50 text-sky-600 border border-sky-100 hover:bg-sky-500 hover:text-white rounded-lg text-[9px] font-black uppercase transition shadow-sm flex items-center gap-1">
                            <span class="material-symbols-outlined text-xs">edit</span> Edit
                        </button>
                        <form id="delete-form-'.$secureId.'" action="'.$deleteRoute.'" method="POST" class="inline m-0">
                            '.$csrf.'
                            '.$method.'
                            <button type="button" onclick="confirmDelete(\''.$secureId.'\')" class="px-2.5 py-1.5 bg-rose-50 text-rose-600 border border-rose-100 hover:bg-rose-500 hover:text-white rounded-lg text-[9px] font-black uppercase transition shadow-sm flex items-center gap-1">
                                <span class="material-symbols-outlined text-xs">delete</span> Delete
                            </button>
                        </form>
                    </div>
                ';
            })
            ->rawColumns(['status_badge', 'actions'])
            ->make(true);
    }

    public function storeDeveloper(Request $request)
    {
        $allowedZones = DB::table('ews_stp_districts')->where('is_active', 1)->pluck('name')->map(fn($n) => strtoupper(trim(str_ireplace(' ZONE', '', $n))))->toArray();
        if (empty($allowedZones)) {
            $allowedZones = ['FARIDABAD', 'GURUGRAM', 'HISAR', 'PANCHKULA', 'ROHTAK'];
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'mobile' => 'required|string|digits:10|unique:users,mobile',
            'district_name' => [
                'required',
                'string',
                function ($attribute, $value, $fail) use ($allowedZones) {
                    $cleaned = strtoupper(trim(str_ireplace(' ZONE', '', $value)));
                    if (!in_array($cleaned, $allowedZones, true)) {
                        $fail('The assigned zone must be one of the designated STP zones: ' . implode(', ', $allowedZones) . '.');
                    }
                },
            ],
            'password' => 'required|string|min:6',
        ]);

        $rawDistrict = trim($request->district_name);
        $cleanZone = strtoupper(trim(str_ireplace(' ZONE', '', $rawDistrict)));
        $isActive = (string)$request->input('Is_Active', '1') === '1';

        $stpZone = DB::table('ews_stp_districts')->where(DB::raw('UPPER(name)'), $cleanZone)->first();
        $zoneId = $stpZone->id ?? null;
        $zoneName = $cleanZone . ' ZONE';

        // Validation Rule: Only 1 active STP can exist per zone!
        if ($isActive) {
            $existingActive = User::whereIn('role', ['ews_stp', 'stp'])
                ->where('Is_Active', '1')
                ->where(function($q) use ($zoneId, $cleanZone) {
                    if ($zoneId) {
                        $q->where('zone_id', $zoneId)
                          ->orWhere('zone_name', 'like', "%{$cleanZone}%")
                          ->orWhere(DB::raw('UPPER(TRIM(REPLACE(district_name, " ZONE", "")))'), $cleanZone);
                    } else {
                        $q->where(DB::raw('UPPER(TRIM(REPLACE(district_name, " ZONE", "")))'), $cleanZone);
                    }
                })
                ->first();

            if ($existingActive) {
                return redirect()->back()->withInput()->with('error', "Zone '{$cleanZone} ZONE' me pehle se ek Active STP ({$existingActive->name} - Mobile: {$existingActive->mobile}) maujood hai! Naya STP active karne se pehle puraane account ko Deactivate karna hoga.");
            }
        }

        $stpRole = Role::where('slug', 'ews_stp')->first();
        if (!$stpRole) {
            $stpRole = Role::create([
                'name' => 'EWS Senior Town Planner (STP)',
                'slug' => 'ews_stp',
                'dashboard_route' => 'ews.developer.dashboard',
                'is_active' => true,
            ]);
        }

        $secureId = md5(uniqid("stp_" . microtime() . rand(), true));

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'password' => Hash::make($request->password),
            'role' => 'ews_stp',
            'scheme' => 'EWS',
            'Is_Active' => $request->input('Is_Active', '1'),
            'Is_Deleted' => '0',
            'district_id' => null,
            'district_name' => $zoneName,
            'zone_id' => $zoneId,
            'zone_name' => $zoneName,
            'secure_id' => $secureId,
        ]);

        RoleType::create([
            'user_id' => $user->id,
            'role_id' => $stpRole->id,
            'Is_Active' => '1',
            'Is_Deleted' => '0',
        ]);

        // Log STP Creation Activity
        EwsDeveloperLog::create([
            'user_id' => Auth::id(),
            'action' => 'STP_CREATED',
            'details' => "Department Admin ('".(Auth::user()->name ?? 'Admin')."') created Senior Town Planner (STP) Account '{$user->name}' (Mobile: {$user->mobile}, Zone: {$user->zone_name}) with status " . ($user->Is_Active == '1' ? 'ACTIVE' : 'INACTIVE'),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('ews.department.developers.index')->with('success', "Senior Town Planner (STP) account for {$user->zone_name} created successfully.");
    }

    public function updateDeveloper(Request $request, $id)
    {
        $allowedZones = DB::table('ews_stp_districts')->where('is_active', 1)->pluck('name')->map(fn($n) => strtoupper(trim(str_ireplace(' ZONE', '', $n))))->toArray();
        if (empty($allowedZones)) {
            $allowedZones = ['FARIDABAD', 'GURUGRAM', 'HISAR', 'PANCHKULA', 'ROHTAK'];
        }

        $user = User::whereIn('role', ['ews_stp', 'stp'])
            ->where(function ($q) use ($id) {
                $q->where('secure_id', $id);
                $decoded = EwsHelper::decodeSecureId($id);
                if ($decoded) {
                    $q->orWhere('id', $decoded);
                }
            })->firstOrFail();

        $oldActive = $user->Is_Active;
        $oldName = $user->name;

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'mobile' => 'required|string|digits:10|unique:users,mobile,'.$user->id,
            'district_name' => [
                'required',
                'string',
                function ($attribute, $value, $fail) use ($allowedZones) {
                    $cleaned = strtoupper(trim(str_ireplace(' ZONE', '', $value)));
                    if (!in_array($cleaned, $allowedZones, true)) {
                        $fail('The assigned zone must be one of the designated STP zones: ' . implode(', ', $allowedZones) . '.');
                    }
                },
            ],
            'password' => 'nullable|string|min:6',
        ]);

        $rawDistrict = trim($request->district_name);
        $cleanZone = strtoupper(trim(str_ireplace(' ZONE', '', $rawDistrict)));
        $isActive = (string)$request->input('Is_Active', '1') === '1';

        $stpZone = DB::table('ews_stp_districts')->where(DB::raw('UPPER(name)'), $cleanZone)->first();
        $zoneId = $stpZone->id ?? null;
        $zoneName = $cleanZone . ' ZONE';

        // Validation Rule: Only 1 active STP can exist per zone!
        if ($isActive) {
            $existingActive = User::whereIn('role', ['ews_stp', 'stp'])
                ->where('Is_Active', '1')
                ->where('id', '!=', $user->id)
                ->where(function($q) use ($zoneId, $cleanZone) {
                    if ($zoneId) {
                        $q->where('zone_id', $zoneId)
                          ->orWhere('zone_name', 'like', "%{$cleanZone}%")
                          ->orWhere(DB::raw('UPPER(TRIM(REPLACE(district_name, " ZONE", "")))'), $cleanZone);
                    } else {
                        $q->where(DB::raw('UPPER(TRIM(REPLACE(district_name, " ZONE", "")))'), $cleanZone);
                    }
                })
                ->first();

            if ($existingActive) {
                return redirect()->back()->withInput()->with('error', "Zone '{$cleanZone} ZONE' me pehle se ek Active STP ({$existingActive->name} - Mobile: {$existingActive->mobile}) maujood hai! Is account ko active karne ke liye pehle us active account ko Deactivate karna hoga.");
            }
        }

        $user->name = $request->name;
        $user->email = $request->email;
        $user->mobile = $request->mobile;
        $user->zone_id = $zoneId;
        $user->zone_name = $zoneName;
        $user->district_name = $zoneName;
        $user->district_id = null;
        $user->Is_Active = $request->input('Is_Active', '1');

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        // Ensure role mapping exists
        $stpRole = Role::where('slug', 'ews_stp')->first();
        if ($stpRole) {
            RoleType::updateOrCreate(
                ['user_id' => $user->id],
                ['role_id' => $stpRole->id, 'Is_Active' => '1', 'Is_Deleted' => '0']
            );
        }

        // Log Update / Status Change Activity
        $actionName = 'STP_UPDATED';
        $statusNote = '';
        if ($oldActive !== $user->Is_Active) {
            if ($user->Is_Active == '1') {
                $actionName = 'STP_ACTIVATED';
                $statusNote = " (Status changed from INACTIVE to ACTIVE)";
            } else {
                $actionName = 'STP_DEACTIVATED';
                $statusNote = " (Status changed from ACTIVE to INACTIVE)";
            }
        }

        EwsDeveloperLog::create([
            'user_id' => Auth::id(),
            'action' => $actionName,
            'details' => "Department Admin ('".(Auth::user()->name ?? 'Admin')."') updated STP Account '{$user->name}' (Mobile: {$user->mobile}, District: {$user->district_name})" . $statusNote,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->back()->with('success', 'STP account updated successfully!');
    }

    public function destroyDeveloper($secureId)
    {
        $user = User::whereIn('role', ['ews_stp', 'stp'])
            ->where(function($q) use ($secureId) {
                $q->where('secure_id', $secureId);
                $decoded = EwsHelper::decodeSecureId($secureId);
                if ($decoded) {
                    $q->orWhere('id', $decoded);
                }
            })->firstOrFail();
        $stpName = $user->name;
        $stpMobile = $user->mobile;
        $dist = $user->district_name;

        RoleType::where('user_id', $user->id)->delete();
        $user->delete();

        // Log Delete Activity
        EwsDeveloperLog::create([
            'user_id' => Auth::id(),
            'action' => 'STP_DELETED',
            'details' => "Department Admin ('".(Auth::user()->name ?? 'Admin')."') deleted STP Account '{$stpName}' (Mobile: {$stpMobile}, District: {$dist})",
            'ip_address' => request()->ip(),
        ]);

        return redirect()->back()->with('success', 'STP account deleted successfully!');
    }

    /**
     * EWS Offered Builder Flats Master Matrix (Department Monitoring View).
     */
    public function builderFlatsIndex(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('ews.department.login');
        }

        if (!in_array($user->role, ['ews_department', 'admin', 'super_admin'])) {
            abort(403, 'Unauthorized access to Department portal.');
        }

        // Summary Statistics (Haryana Statewide)
        $stats = $this->getMatrixSummaryStats();

        // Cascading Filter Dropdown Masters
        $zonesList = DB::table('ews_stp_districts')->where('is_active', 1)->orderBy('name')->get();
        $districts = DB::table('ews_districts')->orderBy('name')->get();
        $townsList = DB::table('ews_towns')->orderBy('name')->get();
        $projectsList = DB::table('ews_projects')->orderBy('name')->get(['id', 'name', 'license_no']);
        $licensesList = $this->getMatrixLicensesList();

        // Sidebar badge counts
        $developerCount = User::whereIn('role', ['ews_stp', 'stp'])->count();
        $developerFlatsCount = DB::table('ews_builder_flats')->count();
        $developerLogsCount = DB::table('ews_developer_logs')->count();

        $currentView = $request->query('view', 'dashboard');

        return view('ews.department.builder_flats', compact(
            'user',
            'stats',
            'zonesList',
            'districts',
            'townsList',
            'projectsList',
            'licensesList',
            'developerCount',
            'developerFlatsCount',
            'developerLogsCount',
            'currentView'
        ));
    }

    /**
     * Server-side DataTables AJAX source for Department Matrix.
     */
    public function getBuilderFlatsData(Request $request)
    {
        $user = Auth::user();
        if (!$user || !in_array($user->role, ['ews_department', 'admin', 'super_admin'])) {
            abort(403, 'Unauthorized.');
        }

        return $this->buildMatrixDataTable($request);
    }

    /**
     * Dynamic District list cascading endpoint by Zone for Department Matrix.
     */
    public function getBuilderFlatsDistricts(Request $request)
    {
        $query = DB::table('ews_districts')->orderBy('name', 'asc');
        if ($request->filled('zone_id')) {
            $query->where('zone_id', $request->zone_id);
        }
        return response()->json($query->get(['id', 'name', 'zone_id']));
    }

    /**
     * Cascading Towns for Department Matrix.
     */
    public function getBuilderFlatsTowns(Request $request)
    {
        $query = EwsTown::orderBy('name', 'asc');
        if ($request->filled('district_id')) {
            $query->where('district_id', $request->district_id);
        } elseif ($request->filled('zone_id')) {
            $zoneDistIds = DB::table('ews_districts')->where('zone_id', $request->zone_id)->pluck('id')->toArray();
            $query->where(function($q) use ($request, $zoneDistIds) {
                $q->where('zone_id', $request->zone_id);
                if (!empty($zoneDistIds)) $q->orWhereIn('district_id', $zoneDistIds);
            });
        }
        return response()->json($query->get(['id', 'name']));
    }

    /**
     * Cascading Projects for Department Matrix.
     */
    public function getBuilderFlatsProjects(Request $request)
    {
        $query = EwsProject::orderBy('name', 'asc');
        if ($request->filled('district_id')) {
            $query->where('district_id', $request->district_id);
        } elseif ($request->filled('zone_id')) {
            $zoneDistIds = DB::table('ews_districts')->where('zone_id', $request->zone_id)->pluck('id')->toArray();
            $query->where(function($q) use ($request, $zoneDistIds) {
                $q->where('zone_id', $request->zone_id);
                if (!empty($zoneDistIds)) $q->orWhereIn('district_id', $zoneDistIds);
            });
        }
        if ($request->filled('town_id')) {
            $query->where('town_id', $request->town_id);
        }
        return response()->json($query->get(['id', 'name', 'license_no']));
    }

    /**
     * Cascading Licenses for Department Matrix.
     */
    public function getBuilderFlatsLicenses(Request $request)
    {
        $licenses = $this->getMatrixLicensesList(
            $request->input('zone_id'),
            $request->input('district_id'),
            $request->input('town_id'),
            $request->input('project_id')
        );
        return response()->json($licenses);
    }

    /**
     * Dedicated Single Flat Comprehensive Bio-Data Page for Department (Read-Only).
     */
    public function showBuilderFlat(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user || !in_array($user->role, ['ews_department', 'admin', 'super_admin'])) {
            abort(403, 'Unauthorized access to Department portal.');
        }

        // Strict security: Primary ID access blocked - strictly secure_id only
        if (is_numeric($id)) {
            abort(404, 'Error: Flat cannot be opened with Primary ID. Access is strictly permitted via secure_id only.');
        }

        $flat = \App\Models\EwsBuilderFlat::where('secure_id', $id)->first();

        if (!$flat) {
            abort(404, 'Flat dossier record not found.');
        }

        $project = null;
        if (!empty($flat->project_id)) {
            $project = EwsProject::find($flat->project_id);
        }
        if (!$project && !empty($flat->project_name)) {
            $project = EwsProject::where('name', $flat->project_name)->first();
        }

        $creator = null;
        if (!empty($flat->created_by)) {
            $creator = User::find($flat->created_by);
        }

        $backUrl = route('ews.department.builder-flats');
        $stats = $this->getMatrixSummaryStats();

        return view('ews.tcp.flat_view', compact('user', 'flat', 'project', 'creator', 'backUrl', 'stats'));
    }

    /**
     * Single Flat Comprehensive Bio-Data (Read-Only JSON) for Department.
     */
    public function getBuilderFlatDetails(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user || !in_array($user->role, ['ews_department', 'admin', 'super_admin'])) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        }

        return $this->getFlatBioDataPayload($id);
    }

    /**
     * Export Offered Flats Matrix for Department (CSV, Excel, PDF).
     */
    public function exportBuilderFlatsMatrix(Request $request, $format)
    {
        $user = Auth::user();
        if (!$user || !in_array($user->role, ['ews_department', 'admin', 'super_admin'])) {
            abort(403, 'Unauthorized.');
        }

        if ($format === 'pdf') {
            return $this->exportMatrixPdfFile($request, 'department_ews');
        } elseif ($format === 'excel') {
            return $this->exportMatrixExcelFile($request, 'department_ews');
        }

        return $this->exportMatrixCsvFile($request, 'department_ews');
    }

    public function developerFlatsIndex(Request $request)
    {
        return $this->builderFlatsIndex($request);
    }

    public function getDeveloperFlatsData(Request $request)
    {
        $query = DB::table('ews_builder_flats as f')
            ->leftJoin('users as u', 'f.created_by', '=', 'u.id')
            ->select('f.*', 'u.name as developer_name', 'u.mobile as developer_mobile', 'u.district_name as creator_zone')
            ->orderBy('f.id', 'desc');

        if ($request->filled('zone')) {
            $zone = strtoupper(trim(str_replace(' ZONE', '', $request->zone)));

            // Standard Haryana TCP Zone to District clusters
            $zoneDistricts = [
                'FARIDABAD' => ['FARIDABAD', 'PALWAL', 'NUH'],
                'GURUGRAM' => ['GURUGRAM', 'REWARI', 'MAHENDERGARH', 'NARNAUL'],
                'HISAR' => ['HISAR', 'BHIWANI', 'CHARKHI-DADRI', 'CHARKHI DADRI', 'FATEHABAD', 'JIND', 'SIRSA', 'HANSI'],
                'PANCHKULA' => ['PANCHKULA', 'AMBALA', 'YAMUNANAGAR', 'KARNAL', 'KURUKSHETRA', 'KAITHAL'],
                'ROHTAK' => ['ROHTAK', 'JHAJJAR', 'SONIPAT', 'PANIPAT'],
            ];

            $cluster = $zoneDistricts[$zone] ?? [$zone];

            $query->where(function ($q) use ($zone, $cluster) {
                $q->whereIn(DB::raw('UPPER(f.district_name)'), $cluster)
                  ->orWhere(DB::raw('UPPER(f.district_name)'), 'like', "%{$zone}%")
                  ->orWhere(DB::raw('UPPER(u.district_name)'), 'like', "%{$zone}%");
            });
        } elseif ($request->filled('district_id')) {
            $query->where('f.district_id', $request->district_id);
        }

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('zone_display', function ($row) {
                $dist = strtoupper($row->district_name ?? '');
                $zoneMap = [
                    'FARIDABAD' => 'FARIDABAD ZONE',
                    'PALWAL' => 'FARIDABAD ZONE',
                    'NUH' => 'FARIDABAD ZONE',
                    'GURUGRAM' => 'GURUGRAM ZONE',
                    'REWARI' => 'GURUGRAM ZONE',
                    'MAHENDERGARH' => 'GURUGRAM ZONE',
                    'HISAR' => 'HISAR ZONE',
                    'BHIWANI' => 'HISAR ZONE',
                    'CHARKHI-DADRI' => 'HISAR ZONE',
                    'CHARKHI DADRI' => 'HISAR ZONE',
                    'FATEHABAD' => 'HISAR ZONE',
                    'JIND' => 'HISAR ZONE',
                    'SIRSA' => 'HISAR ZONE',
                    'HANSI' => 'HISAR ZONE',
                    'PANCHKULA' => 'PANCHKULA ZONE',
                    'AMBALA' => 'PANCHKULA ZONE',
                    'YAMUNANAGAR' => 'PANCHKULA ZONE',
                    'KARNAL' => 'PANCHKULA ZONE',
                    'KURUKSHETRA' => 'PANCHKULA ZONE',
                    'KAITHAL' => 'PANCHKULA ZONE',
                    'ROHTAK' => 'ROHTAK ZONE',
                    'JHAJJAR' => 'ROHTAK ZONE',
                    'SONIPAT' => 'ROHTAK ZONE',
                    'PANIPAT' => 'ROHTAK ZONE',
                ];
                $zoneName = $zoneMap[$dist] ?? ($dist ? $dist.' ZONE' : 'N/A');
                return '<span class="font-bold text-emerald-800 uppercase tracking-wide">'.$zoneName.'</span><br><span class="text-[9px] font-semibold text-slate-400">Dist: '.$dist.'</span>';
            })
            ->addColumn('created_by_info', function ($row) {
                if ($row->developer_name) {
                    return '<span class="font-bold text-slate-800 uppercase">'.$row->developer_name.'</span><br><span class="font-mono text-[9px] text-slate-400">'.$row->developer_mobile.'</span>';
                }
                return '<span class="text-slate-400 font-mono text-[10px]">System Seeded</span>';
            })
            ->rawColumns(['zone_display', 'created_by_info'])
            ->make(true);
    }

    public function developerLogsIndex(Request $request)
    {
        $user = Auth::user();
        $districts = DB::table('ews_districts')->orderBy('name')->get();
        $developerCount = User::whereIn('role', ['ews_stp', 'stp'])->count();
        $developerFlatsCount = DB::table('ews_builder_flats')->count();
        $developerLogsCount = DB::table('ews_developer_logs')->count();

        return view('ews.department.developers.logs', compact(
            'user', 'districts', 'developerCount', 'developerFlatsCount', 'developerLogsCount'
        ));
    }

    public function getDeveloperLogsData(Request $request)
    {
        $query = DB::table('ews_developer_logs as l')
            ->leftJoin('users as u', 'l.user_id', '=', 'u.id')
            ->select('l.*', 'u.name as developer_name', 'u.mobile as developer_mobile')
            ->orderBy('l.id', 'desc');

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('developer_info', function ($row) {
                if ($row->developer_name) {
                    return '<span class="font-bold text-slate-800 uppercase">'.$row->developer_name.'</span><br><span class="font-mono text-[9px] text-slate-400">'.$row->developer_mobile.'</span>';
                }
                return '<span class="text-slate-400 font-mono text-[10px]">User #'.$row->user_id.'</span>';
            })
            ->addColumn('action_badge', function ($row) {
                return '<span class="px-2.5 py-1 bg-amber-50 text-amber-800 border border-amber-200 rounded-lg text-[9px] font-mono font-extrabold uppercase">'.$row->action.'</span>';
            })
            ->rawColumns(['developer_info', 'action_badge'])
            ->make(true);
    }

    public function exportBeneficiaries(Request $request)
    {
        $type = $request->input('type', 'all');
        $districtId = $request->input('district_id');
        $search = $request->input('search');
        $format = strtolower($request->input('format', 'csv'));
        $phase = $request->input('phase');
        $castCategory = $request->input('cast_category');

        if ($type === 'ppt_members') {
            $query = DB::table('all_ews_data_1')
                ->select('id', 'application_number', 'full_name', DB::raw('NULL as aadhar_no'), 'mobile_number', DB::raw("'N/A' as flat_no"), DB::raw("'Total registration' as status"), 'dist_name', 'dist_id');
        } elseif ($type === 'not_in_survey') {
            $query = DB::table('all_ews_data_1')
                ->where('verify_In_survey_app', 'No')
                ->select('id', 'application_number', 'full_name', DB::raw('NULL as aadhar_no'), 'mobile_number', DB::raw("'N/A' as flat_no"), DB::raw("'Rejected in survey app' as status"), 'dist_name', 'dist_id');
        } elseif ($type === 'registered') {
            $query = DB::table('all_ews_data_1')
                ->where('verify_In_survey_app', 'yes')
                ->select('id', 'application_number', 'full_name', DB::raw('NULL as aadhar_no'), 'mobile_number', DB::raw("'N/A' as flat_no"), DB::raw("'Verify in survey app' as status"), 'dist_name', 'dist_id');
        } elseif ($type === 'allotted') {
            $query = DB::table('all_ews_data_544')
                ->leftJoin('ews_allotted_8', DB::raw('COALESCE(all_ews_data_544.ApplicationNo, all_ews_data_544.ApplicationNo_2)'), '=', 'ews_allotted_8.application_number')
                ->where('all_ews_data_544.Allotment', 'alloted')
                ->whereIn('all_ews_data_544.id', function($q) {
                    $q->select(DB::raw('MIN(id)'))
                      ->from('all_ews_data_544')
                      ->groupBy('PrivatePurchaserId');
                })
                ->select(
                    'all_ews_data_544.id',
                    DB::raw('COALESCE(all_ews_data_544.ApplicationNo, all_ews_data_544.ApplicationNo_2) as application_number'),
                    DB::raw('all_ews_data_544.PrivatePurchaserName as full_name'),
                    DB::raw('all_ews_data_544.AadhaarNo as aadhar_no'),
                    DB::raw('COALESCE(all_ews_data_544.MobileNo, all_ews_data_544.MobileNo_2) as mobile_number'),
                    DB::raw('COALESCE(all_ews_data_544.Flat_PlotNo, all_ews_data_544.Flat_plotno_2) as flat_no'),
                    'ews_allotted_8.cast_category',
                    DB::raw("'Allotted' as status"),
                    DB::raw('all_ews_data_544.dist as dist_name'),
                    'all_ews_data_544.dist_id'
                );
        } elseif ($type === 'pending') {
            $query = DB::table('ews_waiting_list_9')
                ->whereIn('id', function($q) {
                    $q->select(DB::raw('MIN(id)'))
                      ->from('ews_waiting_list_9')
                      ->groupBy('application_number');
                })
                ->select('id', 'application_number', 'full_name', 'aadhar_no', 'mobile_number', 'flat_no', DB::raw("'Waiting' as status"), 'dist_name');
        } elseif ($type === 'rejected_ppp') {
            $query = DB::table('ews_reject_ppp_exclusion_2')
                ->select('id', 'application_number', 'full_name', 'aadhar_no', 'mobile_number', DB::raw("'N/A' as flat_no"), DB::raw("'Rejected' as status"), 'dist_name', 'dist_id');
        } elseif ($type === 'rejected_property') {
            $query = DB::table('ews_reject_property_in_india_3')
                ->select('id', 'application_number', 'full_name', 'aadhar_no', 'mobile_number', DB::raw("'N/A' as flat_no"), DB::raw("'Rejected' as status"), 'dist_name', 'dist_id');
        } elseif ($type === 'rejected_ownership') {
            $query = DB::table('ews_house_ownership_reject_4')
                ->select('id', 'application_number', 'full_name', 'aadhar_no', 'mobile_number', DB::raw("'N/A' as flat_no"), DB::raw("'Rejected' as status"), 'dist_name', 'dist_id');
        } elseif ($type === 'eligible_draw') {
            $query = DB::table(DB::raw("(
                SELECT id, COALESCE(ApplicationNo, ApplicationNo_2) as application_number, PrivatePurchaserName as full_name, AadhaarNo as aadhar_no, COALESCE(MobileNo, MobileNo_2) as mobile_number, COALESCE(Flat_PlotNo, Flat_plotno_2) as flat_no, 'Eligible for booking' as status, dist as dist_name, dist_id, phase 
                FROM all_ews_data_544
                WHERE id IN (
                    SELECT MIN(id) 
                    FROM all_ews_data_544
                    GROUP BY COALESCE(PrivatePurchaserId, ApplicationNo, id)
                )
            ) as eligible_beneficiaries"));
        } elseif ($type === 'booking') {
            $query = DB::table('all_ews_data_544')
                ->where('Paid', 'Paid')
                ->whereIn('id', function($q) {
                    $q->select(DB::raw('MIN(id)'))
                      ->from('all_ews_data_544')
                      ->where('Paid', 'Paid')
                      ->groupBy(DB::raw('COALESCE(PrivatePurchaserId, ApplicationNo, id)'));
                })
                ->select('id', DB::raw('COALESCE(ApplicationNo, ApplicationNo_2) as application_number'), DB::raw('PrivatePurchaserName as full_name'), DB::raw('AadhaarNo as aadhar_no'), DB::raw('COALESCE(MobileNo, MobileNo_2) as mobile_number'), DB::raw("'N/A' as flat_no"), DB::raw("'Booking Amount Received' as status"), DB::raw('dist as dist_name'), 'dist_id');
        } elseif ($type === 'not_visited') {
            $query = DB::table('all_ews_data_544')
                ->where(function($q) {
                    $q->whereNull('Paid')
                      ->orWhere('Paid', '!=', 'Paid');
                })
                ->whereIn('id', function($q) {
                    $q->select(DB::raw('MIN(id)'))
                      ->from('all_ews_data_544')
                      ->groupBy(DB::raw('COALESCE(PrivatePurchaserId, ApplicationNo, id)'));
                })
                ->select(
                    'id',
                    DB::raw('COALESCE(ApplicationNo, ApplicationNo_2) as application_number'),
                    DB::raw('PrivatePurchaserName as full_name'),
                    DB::raw('AadhaarNo as aadhar_no'),
                    DB::raw('COALESCE(MobileNo, MobileNo_2) as mobile_number'),
                    DB::raw("'N/A' as flat_no"),
                    DB::raw("'Booking Amount Not Received' as status"),
                    DB::raw('dist as dist_name'),
                    'dist_id'
                );
        } elseif ($type === 'adc_passed') {
            $query = DB::table('ews_eligible_6')
                ->select('id', 'application_number', 'full_name', 'aadhar_no', 'mobile_number', DB::raw("'N/A' as flat_no"), DB::raw("'Eligible' as status"), 'dist_name');
        } elseif ($type === 'adc_failed') {
            $query = DB::table('all_ews_data_544')
                ->where('Paid', 'Paid')
                ->whereIn('id', function($q) {
                    $q->select(DB::raw('MIN(id)'))
                      ->from('all_ews_data_544')
                      ->where('Paid', 'Paid')
                      ->groupBy('PrivatePurchaserId');
                })
                ->whereNotIn(DB::raw('COALESCE(ApplicationNo, ApplicationNo_2)'), function($q) use ($districtId) {
                    $q->select('application_number')->from('ews_eligible_6')->whereNotNull('application_number')
                        ->when($districtId, fn($q) => $q->where('dist_id', $districtId));
                })
                ->select('id', DB::raw('COALESCE(ApplicationNo, ApplicationNo_2) as application_number'), DB::raw('PrivatePurchaserName as full_name'), DB::raw('AadhaarNo as aadhar_no'), DB::raw('COALESCE(MobileNo, MobileNo_2) as mobile_number'), DB::raw("'N/A' as flat_no"), DB::raw("'Not Eligible' as status"), DB::raw('dist as dist_name'), 'dist_id');
        } elseif ($type === 'draw_remaining') {
            $query = DB::table('all_ews_data_544')
                ->where('Allotment', 'not alloted')
                ->whereIn('id', function($q) {
                    $q->select(DB::raw('MIN(id)'))
                      ->from('all_ews_data_544')
                      ->groupBy('PrivatePurchaserId');
                })
                ->select('id', DB::raw('COALESCE(ApplicationNo, ApplicationNo_2) as application_number'), DB::raw('PrivatePurchaserName as full_name'), DB::raw('AadhaarNo as aadhar_no'), DB::raw('COALESCE(MobileNo, MobileNo_2) as mobile_number'), DB::raw("'N/A' as flat_no"), DB::raw("'Unallotted' as status"), DB::raw('dist as dist_name'), 'dist_id');
        } else {
            $query = DB::table(DB::raw("(
                SELECT id, COALESCE(ApplicationNo, ApplicationNo_2) as application_number, PrivatePurchaserName as full_name, AadhaarNo as aadhar_no, COALESCE(MobileNo, MobileNo_2) as mobile_number, COALESCE(Flat_PlotNo, Flat_plotno_2) as flat_no, 'allotted' as type, 'Allotted' as status, dist as dist_name, dist_id, phase FROM all_ews_data_544 
                WHERE Allotment = 'alloted' AND id IN (SELECT MIN(id) FROM all_ews_data_544 GROUP BY PrivatePurchaserId)
                UNION ALL
                SELECT id, application_number, full_name, aadhar_no, mobile_number, flat_no, 'pending' as type, 'Waiting' as status, dist_name, dist_id, phase FROM ews_waiting_list_9
                WHERE id IN (SELECT MIN(id) FROM ews_waiting_list_9 GROUP BY application_number)
            ) as beneficiaries"));
        }

        if ($districtId) {
            $query->where($type === 'allotted' ? 'all_ews_data_544.dist_id' : 'dist_id', $districtId);
        }

        if ($phase) {
            if ($type === 'ppt_members') {
                $query->where('all_ews_data_1.phase', $phase);
            } elseif ($type === 'allotted') {
                $query->where('all_ews_data_544.phase', $phase);
            } else {
                $query->where('phase', $phase);
            }
        }

        if ($castCategory && $type === 'allotted') {
            $query->where('ews_allotted_8.cast_category', $castCategory);
        }

        if ($search) {
            $query->where(function($q) use ($search, $type) {
                if ($type === 'allotted') {
                    $q->where('all_ews_data_544.ApplicationNo', 'like', "%{$search}%")
                      ->orWhere('all_ews_data_544.ApplicationNo_2', 'like', "%{$search}%")
                      ->orWhere('all_ews_data_544.PrivatePurchaserName', 'like', "%{$search}%")
                      ->orWhere('all_ews_data_544.AadhaarNo', 'like', "%{$search}%")
                      ->orWhere('all_ews_data_544.MobileNo', 'like', "%{$search}%")
                      ->orWhere('all_ews_data_544.MobileNo_2', 'like', "%{$search}%")
                      ->orWhere('all_ews_data_544.dist', 'like', "%{$search}%")
                      ->orWhere('all_ews_data_544.Flat_PlotNo', 'like', "%{$search}%")
                      ->orWhere('all_ews_data_544.Flat_plotno_2', 'like', "%{$search}%")
                      ->orWhere('ews_allotted_8.cast_category', 'like', "%{$search}%");
                } else {
                    $q->where('application_number', 'like', "%{$search}%")
                      ->orWhere('full_name', 'like', "%{$search}%")
                      ->orWhere('aadhar_no', 'like', "%{$search}%")
                      ->orWhere('mobile_number', 'like', "%{$search}%")
                      ->orWhere('dist_name', 'like', "%{$search}%");
                }
            });
        }

        $headers = ['S.No.', 'Application Number', 'Full Name', 'District', 'Aadhar Number', 'Mobile Number'];
        if ($type === 'allotted') {
            $headers[] = 'Flat Number';
            $headers[] = 'Category';
        }
        if ($type === 'pending') {
            $headers[] = 'Waiting Number';
        }

        $query->orderBy($type === 'allotted' ? 'all_ews_data_544.id' : 'id', 'asc');

        $typeTitle = $type;
        if ($type === 'ppt_members') $typeTitle = 'Total registration';
        elseif ($type === 'not_in_survey') $typeTitle = 'Rejected in survey app';
        elseif ($type === 'registered') $typeTitle = 'Verify in survey app';
        elseif ($type === 'pending') $typeTitle = 'Waiting';
        elseif ($type === 'eligible_draw') $typeTitle = 'Eligible for booking';
        elseif ($type === 'booking') $typeTitle = 'Booking Amount Received';
        elseif ($type === 'not_visited') $typeTitle = 'Booking Amount Not Received';
        elseif ($type === 'adc_passed') $typeTitle = 'Eligible';
        elseif ($type === 'adc_failed') $typeTitle = 'Not Eligible';

        if ($format === 'pdf') {
            return $this->streamPrintPdfResponse("EWS BENEFICIARIES REGISTRY - " . strtoupper($typeTitle), $headers, $query, $type);
        }

        $exportFilename = "ews_beneficiaries_" . str_replace(' ', '_', strtolower($typeTitle)) . "_" . date('Y-m-d_H-i') . ".csv";
        
        $responseHeaders = [
            "Content-type" => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename={$exportFilename}",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $callback = function() use ($headers, $query, $type) {
            $file = fopen('php://output', 'w');
            fputs($file, "\xEF\xBB\xBF");
            fputcsv($file, $headers);
            
            $i = 0;
            $query->lazy(2000)->each(function($row) use ($file, &$i, $type) {
                $item = [
                    ++$i,
                    $row->application_number ?? 'N/A',
                    $row->full_name ?? 'N/A',
                    $row->dist_name ?? 'N/A',
                    $row->aadhar_no ?? 'N/A',
                    $row->mobile_number ?? 'N/A',
                ];
                if ($type === 'allotted') {
                    $item[] = $row->flat_no ?? 'N/A';
                    $item[] = $row->cast_category ?? 'N/A';
                }
                if ($type === 'pending') {
                    $item[] = $row->flat_no ?? 'N/A';
                }
                fputcsv($file, $item);
            });
            
            fclose($file);
        };

        return response()->stream($callback, 200, $responseHeaders);
    }

    public function exportDevelopers(Request $request)
    {
        $search = $request->input('search');
        $format = strtolower($request->input('format', 'csv'));

        $query = User::whereIn('role', ['ews_stp', 'stp'])
            ->orderBy('id', 'desc');

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('mobile', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('district_name', 'like', "%{$search}%");
            });
        }

        $headers = ['S.No.', 'STP Officer / Name', 'Mobile ID', 'Email Address', 'Assigned Zone'];
        $filename = "ews_stp_accounts_" . date('Y-m-d_H-i') . ".csv";

        if ($format === 'pdf') {
            return $this->streamPrintPdfResponse("EWS STP ACCOUNTS REPORT", $headers, $query);
        }

        $responseHeaders = [
            "Content-type" => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename={$filename}",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $callback = function() use ($headers, $query) {
            $file = fopen('php://output', 'w');
            fputs($file, "\xEF\xBB\xBF");
            fputcsv($file, $headers);
            
            $i = 0;
            $query->lazy(2000)->each(function($row) use ($file, &$i) {
                fputcsv($file, [
                    ++$i,
                    $row->name,
                    $row->mobile,
                    $row->email,
                    strtoupper($row->district_name ?? 'N/A'),
                ]);
            });
            
            fclose($file);
        };

        return response()->stream($callback, 200, $responseHeaders);
    }

    public function exportDeveloperFlats(Request $request)
    {
        $zone = $request->input('zone');
        $districtId = $request->input('district_id');
        $search = $request->input('search');
        $format = strtolower($request->input('format', 'csv'));

        $query = EwsBuilderFlat::with(['creator', 'district'])
            ->orderBy('id', 'desc');

        if ($zone) {
            $cleanZone = strtoupper(trim(str_replace(' ZONE', '', $zone)));
            $zoneDistricts = [
                'FARIDABAD' => ['FARIDABAD', 'PALWAL', 'NUH'],
                'GURUGRAM' => ['GURUGRAM', 'REWARI', 'MAHENDERGARH', 'NARNAUL'],
                'HISAR' => ['HISAR', 'BHIWANI', 'CHARKHI-DADRI', 'CHARKHI DADRI', 'FATEHABAD', 'JIND', 'SIRSA', 'HANSI'],
                'PANCHKULA' => ['PANCHKULA', 'AMBALA', 'YAMUNANAGAR', 'KARNAL', 'KURUKSHETRA', 'KAITHAL'],
                'ROHTAK' => ['ROHTAK', 'JHAJJAR', 'SONIPAT', 'PANIPAT'],
            ];
            $cluster = $zoneDistricts[$cleanZone] ?? [$cleanZone];
            $query->where(function($q) use ($cleanZone, $cluster) {
                $q->whereIn(DB::raw('UPPER(district_name)'), $cluster)
                  ->orWhere(DB::raw('UPPER(district_name)'), 'like', "%{$cleanZone}%");
            });
        } elseif ($districtId) {
            $query->where('district_id', $districtId);
        }

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('project_name', 'like', "%{$search}%")
                  ->orWhere('block_tower_number', 'like', "%{$search}%")
                  ->orWhere('flat_number', 'like', "%{$search}%")
                  ->orWhere('town_name', 'like', "%{$search}%");
            });
        }

        $headers = ['S.No.', 'Zone / District', 'Town Name', 'Project Name', 'Block / Tower', 'Floor', 'Flat Number', 'Submitted By (STP)'];
        $filename = "ews_builder_flats_" . date('Y-m-d_H-i') . ".csv";

        if ($format === 'pdf') {
            return $this->streamPrintPdfResponse("EWS BUILDER FLAT SUBMISSIONS REPORT", $headers, $query);
        }

        $responseHeaders = [
            "Content-type" => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename={$filename}",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $callback = function() use ($headers, $query) {
            $file = fopen('php://output', 'w');
            fputs($file, "\xEF\xBB\xBF");
            fputcsv($file, $headers);
            
            $i = 0;
            $query->lazy(2000)->each(function($row) use ($file, &$i) {
                fputcsv($file, [
                    ++$i,
                    strtoupper($row->district->name ?? 'N/A'),
                    strtoupper($row->town_name ?? 'N/A'),
                    strtoupper($row->project_name ?? 'N/A'),
                    $row->block_tower_number ?? 'N/A',
                    $row->floor ?? 'N/A',
                    $row->flat_number ?? 'N/A',
                    ($row->creator->name ?? 'N/A') . ' (' . ($row->creator->mobile ?? '') . ')'
                ]);
            });
            
            fclose($file);
        };

        return response()->stream($callback, 200, $responseHeaders);
    }

    public function exportDeveloperLogs(Request $request)
    {
        $search = $request->input('search');
        $format = strtolower($request->input('format', 'csv'));

        $query = DB::table('ews_developer_logs as l')
            ->leftJoin('users as u', 'l.user_id', '=', 'u.id')
            ->select('l.*', 'u.name as developer_name', 'u.mobile as developer_mobile')
            ->orderBy('l.id', 'desc');

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('l.action', 'like', "%{$search}%")
                  ->orWhere('l.details', 'like', "%{$search}%")
                  ->orWhere('l.ip_address', 'like', "%{$search}%")
                  ->orWhere('u.name', 'like', "%{$search}%")
                  ->orWhere('u.mobile', 'like', "%{$search}%");
            });
        }

        $headers = ['S.No.', 'Developer Name', 'Mobile ID', 'Action', 'Action Details', 'IP Address', 'Timestamp'];
        $filename = "ews_developer_logs_" . date('Y-m-d_H-i') . ".csv";

        if ($format === 'pdf') {
            return $this->streamPrintPdfResponse("EWS DEVELOPER ACTIVITY LOGS REPORT", $headers, $query);
        }

        $responseHeaders = [
            "Content-type" => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename={$filename}",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $callback = function() use ($headers, $query) {
            $file = fopen('php://output', 'w');
            fputs($file, "\xEF\xBB\xBF");
            fputcsv($file, $headers);
            
            $i = 0;
            $query->lazy(2000)->each(function($row) use ($file, &$i) {
                fputcsv($file, [
                    ++$i,
                    $row->developer_name ?? ('User #' . $row->user_id),
                    $row->developer_mobile ?? 'N/A',
                    strtoupper($row->action),
                    $row->details,
                    $row->ip_address,
                    $row->created_at,
                ]);
            });
            
            fclose($file);
        };

        return response()->stream($callback, 200, $responseHeaders);
    }

    private function streamCsvResponse($filename, $headers, $data)
    {
        $responseHeaders = [
            "Content-type" => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename={$filename}",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $callback = function() use ($headers, $data) {
            $file = fopen('php://output', 'w');
            fputs($file, "\xEF\xBB\xBF");
            fputcsv($file, $headers);
            foreach ($data as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $responseHeaders);
    }

    private function streamPrintPdfResponse($title, $headers, $query, $type = null)
    {
        $responseHeaders = [
            "Content-Type" => "text/html; charset=UTF-8",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $headerHtml = '';
        foreach ($headers as $h) {
            $headerHtml .= '<th style="border: 1px solid #94a3b8; padding: 10px; background: #f1f5f9; font-size: 10px; text-transform: uppercase;">' . htmlspecialchars($h) . '</th>';
        }

        $callback = function() use ($title, $headerHtml, $query, $type) {
            echo '<!DOCTYPE html>
            <html>
            <head>
                <title>' . htmlspecialchars($title) . '</title>
                <style>
                    body { font-family: Arial, sans-serif; margin: 20px; color: #1e293b; }
                    .header { text-align: center; border-bottom: 2px solid #ea580c; padding-bottom: 15px; margin-bottom: 20px; }
                    .header h2 { margin: 0; color: #ea580c; text-transform: uppercase; font-size: 18px; }
                    .header p { margin: 5px 0 0 0; font-size: 12px; color: #64748b; font-weight: bold; }
                    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
                    @media print {
                        .no-print { display: none; }
                    }
                </style>
            </head>
            <body>
                <div class="no-print" style="margin-bottom: 15px; text-align: right; display: flex; justify-content: space-between; align-items: center; background: #f8fafc; padding: 10px 15px; border-radius: 8px; border: 1px solid #e2e8f0;">
                    <span id="load-status" style="font-size: 12px; font-weight: bold; color: #ea580c;">Loading and rendering report rows (please wait)...</span>
                    <button onclick="window.print()" style="background: #ea580c; color: white; border: none; padding: 8px 16px; border-radius: 6px; font-weight: bold; cursor: pointer;">Print / Save as PDF</button>
                </div>
                <div class="header">
                    <h2>HOUSING FOR ALL DEPARTMENT, HARYANA</h2>
                    <p>' . htmlspecialchars($title) . ' (Generated on: ' . date('d-M-Y H:i A') . ')</p>
                </div>
                <table>
                    <thead><tr>' . $headerHtml . '</tr></thead>
                    <tbody>';
            
            ob_flush();
            flush();

            $i = 0;
            
            $orderedQuery = $query;
            if (empty($query->orders) && empty($query->unionOrders)) {
                $orderedQuery = $query->orderBy('id', 'asc');
            }

            $orderedQuery->lazy(2000)->each(function($row) use (&$i, $type) {
                $cells = [];
                
                if (isset($row->action) && isset($row->details) && isset($row->ip_address)) {
                    $cells = [
                        ++$i,
                        $row->developer_name ?? ('User #' . $row->user_id),
                        $row->developer_mobile ?? 'N/A',
                        strtoupper($row->action),
                        $row->details,
                        $row->ip_address,
                        $row->created_at,
                    ];
                }
                elseif (isset($row->project_name) && isset($row->flat_number)) {
                    $cells = [
                        ++$i,
                        strtoupper($row->district->name ?? 'N/A'),
                        strtoupper($row->town_name ?? 'N/A'),
                        strtoupper($row->project_name ?? 'N/A'),
                        $row->block_tower_number ?? 'N/A',
                        $row->floor ?? 'N/A',
                        $row->flat_number ?? 'N/A',
                        ($row->creator->name ?? 'N/A') . ' (' . ($row->creator->mobile ?? '') . ')'
                    ];
                }
                elseif (isset($row->email) && isset($row->role) && in_array($row->role, ['ews_stp', 'stp', 'ews_developer'])) {
                    $cells = [
                        ++$i,
                        $row->name,
                        $row->mobile,
                        $row->email,
                        strtoupper($row->district_name ?? 'N/A'),
                    ];
                }
                else {
                    $cells = [
                        ++$i,
                        $row->application_number ?? 'N/A',
                        $row->full_name ?? 'N/A',
                        $row->dist_name ?? 'N/A',
                        $row->aadhar_no ?? 'N/A',
                        $row->mobile_number ?? 'N/A',
                    ];
                    if ($type === 'allotted') {
                        $cells[] = $row->flat_no ?? 'N/A';
                        $cells[] = $row->cast_category ?? 'N/A';
                    }
                    if ($type === 'pending') {
                        $cells[] = $row->flat_no ?? 'N/A';
                    }
                }

                echo '<tr>';
                foreach ($cells as $cell) {
                    echo '<td style="border: 1px solid #cbd5e1; padding: 8px; font-size: 11px;">' . htmlspecialchars($cell) . '</td>';
                }
                echo '</tr>';

                if ($i % 500 === 0) {
                    ob_flush();
                    flush();
                }
            });

            echo '</tbody>
                </table>
                <script>
                    const rowCount = ' . $i . ';
                    const statusText = document.getElementById("load-status");
                    statusText.innerText = "Report loaded (" + rowCount + " records). Ready to print.";
                    statusText.style.color = "#16a34a"; // Green
                    
                    if (rowCount <= 1000) {
                        setTimeout(function() {
                            window.print();
                        }, 500);
                    } else {
                        statusText.innerText += " (Please click the Print button to save/print)";
                    }
                </script>
            </body>
            </html>';
        };

        return response()->stream($callback, 200, $responseHeaders);
    }

    public function showProfile($secureId)
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'ews_department') {
            abort(403);
        }

        // Dynamically assign secure_id if missing
        if (empty($user->secure_id)) {
            $user->secure_id = md5(uniqid("dept_" . microtime() . rand(), true));
            $user->save();
        }

        if ($user->secure_id !== $secureId) {
            $decoded = EwsHelper::decodeSecureId($secureId);
            if ($decoded && $decoded === $user->id) {
                // Allow matching the decoded ID
            } else {
                return redirect()->route('ews.department.profile.show', $user->secure_id);
            }
        }

        return view('ews.department.profile', compact('user'));
    }

    public function updateProfile(Request $request, $secureId)
    {
        $user = User::where('role', 'ews_department')
            ->where(function($q) use ($secureId) {
                $q->where('secure_id', $secureId);
                $decoded = EwsHelper::decodeSecureId($secureId);
                if ($decoded) {
                    $q->orWhere('id', $decoded);
                }
            })->firstOrFail();

        if (Auth::id() !== $user->id) {
            abort(403, 'Unauthorized profile update action.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'mobile' => 'nullable|string|digits:10',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $changes = [];
        $oldName = $user->name;

        if ($oldName !== $request->name) {
            $changes[] = "Name updated from '{$oldName}' to '{$request->name}'";
            $user->name = $request->name;
        }

        if ($request->filled('mobile') && $user->mobile !== $request->mobile) {
            $oldMobile = $user->mobile ?? 'NOT SET';
            $changes[] = "Mobile number updated from '{$oldMobile}' to '{$request->mobile}'";
            $user->mobile = $request->mobile;
        }

        if ($request->filled('password')) {
            $changes[] = "Password credential updated";
            $user->password = Hash::make($request->password);
        }

        if (empty($changes)) {
            return redirect()->back()->with('success', 'No changes were made to profile.');
        }

        $user->save();

        $changeSummary = implode('; ', $changes);

        // Create log entry in ews_developer_logs
        EwsDeveloperLog::create([
            'user_id' => $user->id,
            'action' => 'DEPT_ADMIN_PROFILE_UPDATED',
            'details' => "Department Admin Profile Updated for user '{$user->email}': {$changeSummary}",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->back()->with('success', 'Department Admin profile updated successfully. Logged: ' . $changeSummary);
    }

    public function seederDataIndex(Request $request)
    {
        $user = Auth::user();
        $districtName = strtoupper(trim($request->query('district') ?? $request->query('district_id') ?? 'SONIPAT'));
        $districtMap = [
            'FARIDABAD' => 4,
            'GURUGRAM' => 6,
            'PANIPAT' => 18,
            'REWARI' => 19,
            'ROHTAK' => 20,
            'SONIPAT' => 22,
            'OTHER' => 0
        ];
        $districtId = $districtMap[$districtName] ?? 22;

        // Fetch counts for sidebar
        $allottedCount = DB::table('all_ews_data_544')
            ->where('Allotment', 'alloted')
            ->whereIn('id', function($q) {
                $q->select(DB::raw('MIN(id)'))
                  ->from('all_ews_data_544')
                  ->groupBy('PrivatePurchaserId');
            })
            ->when($districtId, fn($q) => $q->where('dist_id', $districtId))
            ->count();
        $pendingCount = 0;
        $totalCount = $allottedCount + $pendingCount;
            
        $drawRemainingCount = DB::table('all_ews_data_544')
            ->where('Allotment', 'not alloted')
            ->whereIn('id', function($q) {
                $q->select(DB::raw('MIN(id)'))
                  ->from('all_ews_data_544')
                  ->groupBy('PrivatePurchaserId');
            })
            ->when($districtId, fn($q) => $q->where('dist_id', $districtId))
            ->count();
        
        $developerCount = User::whereIn('role', ['ews_stp', 'stp'])->count();
        $developerFlatsCount = DB::table('ews_builder_flats')->count();
        $developerLogsCount = DB::table('ews_developer_logs')->count();
        
        $currentType = 'seeder';

        // EWS Raw Files configuration dynamically defined district-wise
        $rawFiles = [];
        if ($districtName === 'SONIPAT') {
            $rawFiles = [
                [
                    'name' => 'Registered Applicants Master (1. Verify in survey app)',
                    'filename' => 'SurveyData_Sonipat_updated exclusion by ashish CRID.xlsx',
                    'description' => 'Original master Excel file containing all citizen housing registrations, full applicant details, demographics, and assets data.',
                    'sheets' => 'registered',
                    'category' => 'survey data frm meet monk'
                ],
                [
                    'name' => 'Survey Exclusions & Verification Master (2, 3, 4, 7, 8, 9 Stages)',
                    'filename' => 'survey.xlsx',
                    'description' => 'Comprehensive master database containing all EWS funnel tabs: exclusions, property checks, house ownership, draw lists, bookings, allotments, and waiting lists.',
                    'sheets' => 'exclusion, prop, house, draw, eligible, booking, allotted, waiting',
                    'category' => 'Exclusion data from PPP / Master'
                ],
                [
                    'name' => 'Eligible Draw List Database (5. Eligible for booking)',
                    'filename' => '794 eligible list with category for sonipat draw.xlsx',
                    'description' => 'Excel registry containing verified candidates qualified for the lottery draw.',
                    'sheets' => 'draw_eligible',
                    'category' => 'eligiblity data from sunit'
                ],
                [
                    'name' => 'Developer Draw Allotments',
                    'filename' => 'final draw sheet fo developeres.xlsx',
                    'description' => 'Official draw list sheet structured developer-wise containing sector alignments, towers, and flat allocations.',
                    'sheets' => 'developer_draw',
                    'category' => 'developer draw'
                ],
                [
                    'name' => 'Master Draw Sonipat',
                    'filename' => 'Master sheet for draw sonipat.xlsx',
                    'description' => 'The raw draw outcome sheets filtered specifically for Sonipat region.',
                    'sheets' => 'master_sonipat',
                    'category' => 'master draw'
                ],
                [
                    'name' => 'EWS Approved Flat Masters',
                    'filename' => 'booking amount  flat final recevied data from sunit ji.xlsx',
                    'description' => 'Inventory ledger mapping flat IDs, developer codes, sector allocations, and CRID verification keys.',
                    'sheets' => 'flats_crid',
                    'category' => 'approved flats'
                ]
            ];
        } elseif ($districtName === 'GURUGRAM') {
            $rawFiles = [
                [
                    'name' => 'Registered Applicants Master (1. Verify in survey app)',
                    'filename' => 'GURGAON_Completed_24-01-2026.xlsx',
                    'description' => 'Original master Excel file containing all citizen housing registrations, full applicant details, demographics, and assets data.',
                    'sheets' => 'GURGAON_Completed_24-01-2026',
                    'category' => 'survey data frm meet monk'
                ],
                [
                    'name' => 'Eligible Draw List Database (5. Eligible for booking)',
                    'filename' => 'GURGAON_Completed_24-01-2026 (3).xlsx',
                    'description' => 'Excel registry containing verified candidates qualified for the Gurugram lottery draw.',
                    'sheets' => 'Eligible',
                    'category' => 'eligiblity data from sunit'
                ],
                [
                    'name' => 'PPP Exclusions & Verification Master (2. PPP Exclusion)',
                    'filename' => 'gurgaon_mc.xlsx',
                    'description' => 'Original Excel database containing verification logs and exclusion reasons checked against the Family Information Depot (PPP) registry.',
                    'sheets' => 'Sheet1',
                    'category' => 'Exclusion data from PPP'
                ],
                [
                    'name' => 'Draw Result Gurugram (7. ADC Verified Eligible)',
                    'filename' => 'Draw Result Gurugram 2709   (ok) (ADC).xlsx',
                    'description' => 'Official draw result list containing successfully verified eligible candidates approved by ADC Gurugram.',
                    'sheets' => 'Sheet1',
                    'category' => 'ADC Verification Outcomes'
                ],
                [
                    'name' => 'Gurugram Ineligible List (7. ADC Verified Not Eligible)',
                    'filename' => 'ggn not eli.xlsx',
                    'description' => 'Official list containing ineligible candidates verified and rejected by ADC Gurugram.',
                    'sheets' => 'Not_Eligible',
                    'category' => 'ADC Verification Outcomes'
                ]
            ];
        } elseif ($districtName === 'FARIDABAD') {
            $rawFiles = [
                [
                    'name' => 'Registered Applicants Master (1. Verify in survey app)',
                    'filename' => 'FARIDABAD_Completed_MC_22-01-2026 (2).xlsx',
                    'description' => 'Original master Excel file containing all citizen housing registrations, full applicant details, demographics, and assets data.',
                    'sheets' => 'FARIDABAD_Completed_MC_22-01-20',
                    'category' => 'survey data frm meet monk'
                ],
                [
                    'name' => 'Eligible Draw List Database (5. Eligible for booking)',
                    'filename' => 'FARIDABAD_Completed_MC_22-01-2026 (2) (3).xlsx',
                    'description' => 'Excel registry containing verified candidates qualified for the Faridabad lottery draw.',
                    'sheets' => 'Eligible',
                    'category' => 'eligiblity data from sunit'
                ],
                [
                    'name' => 'PPP Exclusions & Verification Master (2. PPP Exclusion)',
                    'filename' => 'faridabad_mc.xlsx',
                    'description' => 'Original Excel database containing verification logs and exclusion reasons checked against the Family Information Depot (PPP) registry.',
                    'sheets' => 'Sheet1',
                    'category' => 'Exclusion data from PPP'
                ],
                [
                    'name' => 'Faridabad Eligible Beneficiaries (7. ADC Verified Eligible)',
                    'filename' => 'Eligible_bene_Faridabad (1)9ADC).xlsx',
                    'description' => 'Official draw result list containing successfully verified eligible candidates approved by ADC Faridabad.',
                    'sheets' => 'Sheet1',
                    'category' => 'ADC Verification Outcomes'
                ],
                [
                    'name' => 'Faridabad Ineligible List (7. ADC Verified Not Eligible)',
                    'filename' => 'Not_eligible_fbd(ADC).xlsx',
                    'description' => 'Official list containing ineligible candidates verified and rejected by ADC Faridabad.',
                    'sheets' => 'Sheet1',
                    'category' => 'ADC Verification Outcomes'
                ],
                [
                    'name' => 'Faridabad Waiting List (9. Waiting)',
                    'filename' => '4.waiting list 159 faridabad.xls',
                    'description' => 'Official waiting list of candidates selected in the lottery draw for Faridabad.',
                    'sheets' => 'Worksheet',
                    'category' => 'Waiting List'
                ]
            ];
        } elseif ($districtName === 'PANIPAT') {
            $rawFiles = [
                [
                    'name' => 'Registered Applicants Master (1. Verify in survey app)',
                    'filename' => 'PANIPAT_MC_Completed_22-01-2026 (2).xlsx',
                    'description' => 'Original master Excel file containing all citizen housing registrations, full applicant details, demographics, and assets data for Panipat.',
                    'sheets' => 'PANIPAT_MC_Completed_22-01-2026',
                    'category' => 'survey data frm meet monk'
                ],
                [
                    'name' => 'Eligible Draw List Database (5. Eligible for booking)',
                    'filename' => 'PANIPAT_MC_Completed_22-01-2026 (2) (3).xlsx',
                    'description' => 'Excel registry containing verified candidates qualified for the Panipat lottery draw.',
                    'sheets' => 'Eligible',
                    'category' => 'eligiblity data from sunit'
                ],
                [
                    'name' => 'PPP Exclusions & Verification Master (2. PPP Exclusion)',
                    'filename' => 'panipat_mc.xlsx',
                    'description' => 'Original Excel database containing verification logs and exclusion reasons checked against the Family Information Depot (PPP) registry for Panipat.',
                    'sheets' => 'Sheet1',
                    'category' => 'Exclusion data from PPP'
                ],
                [
                    'name' => 'Panipat Eligible Beneficiaries (7. ADC Verified Eligible)',
                    'filename' => '3. eligible panipat final ADC.xlsx',
                    'description' => 'Official draw result list containing successfully verified eligible candidates approved by ADC Panipat.',
                    'sheets' => 'Sheet1',
                    'category' => 'ADC Verification Outcomes'
                ],
                [
                    'name' => 'Panipat Waiting List (9. Waiting)',
                    'filename' => 'Panipat 11 waiting.xlsx',
                    'description' => 'Official waiting list of candidates selected in the lottery draw for Panipat.',
                    'sheets' => 'Sheet1',
                    'category' => 'Waiting List'
                ]
            ];
        } elseif ($districtName === 'REWARI') {
            $rawFiles = [
                [
                    'name' => 'Registered Applicants Master (1. Verify in survey app)',
                    'filename' => 'REWARI_Completed_25-01-2026.xlsx',
                    'description' => 'Original master Excel file containing all citizen housing registrations, full applicant details, demographics, and assets data for Rewari.',
                    'sheets' => 'REWARI_Completed_25-01-2026',
                    'category' => 'survey data frm meet monk'
                ],
                [
                    'name' => 'Eligible Draw List Database (5. Eligible for booking)',
                    'filename' => 'REWARI_Completed_25-01-2026 (3).xlsx',
                    'description' => 'Excel registry containing verified candidates qualified for the Rewari lottery draw.',
                    'sheets' => 'Eligible',
                    'category' => 'eligiblity data from sunit'
                ],
                [
                    'name' => 'PPP Exclusions & Verification Master (2. PPP Exclusion)',
                    'filename' => 'RewariData.xlsx',
                    'description' => 'Original Excel database containing verification logs and exclusion reasons checked against the Family Information Depot (PPP) registry for Rewari.',
                    'sheets' => 'Sheet1',
                    'category' => 'Exclusion data from PPP'
                ],
                [
                    'name' => 'Rewari Eligible Beneficiaries (7. ADC Verified Eligible)',
                    'filename' => '1. 2 eligible Rewari ADC.xlsx',
                    'description' => 'Official draw result list containing successfully verified eligible candidates approved by ADC Rewari.',
                    'sheets' => 'Sheet1',
                    'category' => 'ADC Verification Outcomes'
                ]
            ];
        } elseif ($districtName === 'ROHTAK') {
            $rawFiles = [
                [
                    'name' => 'Registered Applicants Master (1. Verify in survey app)',
                    'filename' => 'Rohtak_completed (3).xlsx',
                    'description' => 'Original master Excel file containing all citizen housing registrations, full applicant details, demographics, and assets data for Rohtak.',
                    'sheets' => 'Rohtak_MC_Complted_09.01.26',
                    'category' => 'survey data frm meet monk'
                ],
                [
                    'name' => 'Eligible Draw List Database (5. Eligible for booking)',
                    'filename' => 'Rohtak_completed (2) (3).xlsx',
                    'description' => 'Excel registry containing verified candidates qualified for the Rohtak lottery draw.',
                    'sheets' => 'Eligible',
                    'category' => 'eligiblity data from sunit'
                ],
                [
                    'name' => 'PPP Exclusions & Verification Master (2. PPP Exclusion)',
                    'filename' => 'Rohtakcompleterevised_Final (1).xlsx',
                    'description' => 'Original Excel database containing verification logs and exclusion reasons checked against the Family Information Depot (PPP) registry for Rohtak.',
                    'sheets' => 'Sheet1',
                    'category' => 'Exclusion data from PPP'
                ],
                [
                    'name' => 'Rohtak Verified Eligible & Ineligible (7. ADC Verified)',
                    'filename' => '2. Rohtak eligible and uneligible (ADC).xlsx',
                    'description' => 'Official list containing both eligible and ineligible candidates verified by ADC Rohtak.',
                    'sheets' => 'Reason not eligible, BPL flats eligible',
                    'category' => 'ADC Verification Outcomes'
                ]
            ];
        } elseif ($districtName === 'OTHER') {
            $rawFiles = [
                [
                    'name' => 'PPP Exclusion Data 1st Stage',
                    'filename' => 'PPP ecclusion data ist stage.xlsx',
                    'description' => 'Comprehensive first stage Family Information Depot (PPP) exclusion database.',
                    'sheets' => 'Sheet1',
                    'category' => 'amanshareddata'
                ],
                [
                    'name' => 'PPP Exclusion Data 1st Stage 1',
                    'filename' => 'PPP ecclusion data ist stage1.xlsx',
                    'description' => 'Comprehensive first stage Family Information Depot (PPP) exclusion database version 1.',
                    'sheets' => 'Sheet1',
                    'category' => 'amanshareddata'
                ]
            ];
        } else {
            $filesMap = [
                'FARIDABAD' => [
                    'raw' => 'FARIDABAD_Completed_MC_22-01-2026 (2).xlsx',
                    'raw_sheet' => 'FARIDABAD_Completed_MC_22-01-20',
                    'draw' => 'FARIDABAD_Completed_MC_22-01-2026 (2) (3).xlsx',
                    'ppp' => 'faridabad_mc.xlsx'
                ],
                'GURUGRAM' => [
                    'raw' => 'GURGAON_Completed_24-01-2026.xlsx',
                    'raw_sheet' => 'GURGAON_Completed_24-01-2026',
                    'draw' => 'GURGAON_Completed_24-01-2026 (3).xlsx',
                    'ppp' => 'gurgaon_mc.xlsx'
                ],
                'PANIPAT' => [
                    'raw' => 'PANIPAT_MC_Completed_22-01-2026 (2).xlsx',
                    'raw_sheet' => 'PANIPAT_MC_Completed_22-01-2026',
                    'draw' => 'PANIPAT_MC_Completed_22-01-2026 (2) (3).xlsx',
                    'ppp' => 'panipat_mc.xlsx'
                ],
                'REWARI' => [
                    'raw' => 'REWARI_Completed_25-01-2026.xlsx',
                    'raw_sheet' => 'REWARI_Completed_25-01-2026',
                    'draw' => 'REWARI_Completed_25-01-2026 (3).xlsx',
                    'ppp' => 'RewariData.xlsx'
                ],
                'ROHTAK' => [
                    'raw' => 'Rohtak_completed (3).xlsx',
                    'raw_sheet' => 'Rohtak_MC_Complted_09.01.26',
                    'draw' => 'Rohtak_completed (2) (3).xlsx',
                    'ppp' => 'Rohtakcompleterevised_Final (1).xlsx'
                ]
            ];
            
            $config = $filesMap[$districtName] ?? null;
            if ($config) {
                $rawFiles = [
                    [
                        'name' => "Registered Applicants Master (1. Verify in survey app)",
                        'filename' => $config['raw'],
                        'description' => "Original master Excel file containing all citizen housing registrations, full applicant details, demographics, exclusions, and assets data for {$districtName}.",
                        'sheets' => $config['raw_sheet'],
                        'category' => 'survey data frm meet monk'
                    ],
                    [
                        'name' => "Eligible Draw List Database (5. Eligible for booking)",
                        'filename' => $config['draw'],
                        'description' => "Excel registry containing verified candidates qualified for the {$districtName} lottery draw.",
                        'sheets' => 'Eligible',
                        'category' => 'eligiblity data from sunit'
                    ],
                    [
                        'name' => "PPP Exclusions & Verification Master (2. PPP Exclusion)",
                        'filename' => $config['ppp'],
                        'description' => "Original Excel database containing verification logs and exclusion reasons checked against the Family Information Depot (PPP) registry for {$districtName}.",
                        'sheets' => 'Sheet1',
                        'category' => 'Exclusion data from PPP'
                    ]
                ];
            }
        }

        // Hydrate files info (size, last modified time)
        $files = [];
        foreach ($rawFiles as $file) {
            $filename = $file['filename'];
            $path = database_path('seeders/data/' . $filename);
            
            if (file_exists($path)) {
                $bytes = filesize($path);
                $file['size'] = round($bytes / 1024, 1) . ' KB';
                if ($bytes >= 1048576) {
                    $file['size'] = round($bytes / 1048576, 2) . ' MB';
                }
                $file['modified'] = date('Y-m-d H:i:s', filemtime($path));
                $file['exists'] = true;
            } else {
                $file['size'] = 'N/A';
                $file['modified'] = 'N/A';
                $file['exists'] = false;
            }
            $files[] = $file;
        }

        $districtId = $districtName;

        return view('ews.department.seeder_data', compact(
            'user', 'files', 'districtId',
            'totalCount', 'allottedCount', 'pendingCount', 'drawRemainingCount',
            'developerCount', 'developerFlatsCount', 'developerLogsCount', 'currentType'
        ));
    }

    public function downloadSeederFile(Request $request, $filename)
    {
        $allowedFiles = [
            'SurveyData_Sonipat_updated exclusion by ashish CRID.xlsx',
            'survey.xlsx',
            '794 eligible list with category for sonipat draw.xlsx',
            'final draw sheet fo developeres.xlsx',
            'Master sheet for draw sonipat.xlsx',
            'booking amount  flat final recevied data from sunit ji.xlsx',
            'FARIDABAD_Completed_MC_22-01-2026 (2).xlsx',
            'FARIDABAD_Completed_MC_22-01-2026 (2) (3).xlsx',
            'GURGAON_Completed_24-01-2026.xlsx',
            'GURGAON_Completed_24-01-2026 (3).xlsx',
            'PANIPAT_MC_Completed_22-01-2026 (2).xlsx',
            'PANIPAT_MC_Completed_22-01-2026 (2) (3).xlsx',
            'REWARI_Completed_25-01-2026.xlsx',
            'REWARI_Completed_25-01-2026 (3).xlsx',
            'Rohtak_completed (3).xlsx',
            'Rohtak_completed (2) (3).xlsx'
        ];

        if (!in_array($filename, $allowedFiles)) {
            abort(403, 'Unauthorized file access.');
        }

        $path = database_path('seeders/data/' . $filename);

        if (!file_exists($path)) {
            abort(404, 'Requested raw Excel file not found on disk.');
        }

        $password = $request->input('password');

        if (empty($password)) {
            abort(400, 'Password is required to download this secured Excel file.');
        }

        try {
            $encryptor = new \Nick\SecureSpreadsheet\Encrypt();
            $tempOutput = tempnam(sys_get_temp_dir(), 'ews_xlsx_') . '.xlsx';
            
            $encryptor->input($path)
                      ->password($password)
                      ->output($tempOutput);
                      
            return response()->download($tempOutput, $filename)->deleteFileAfterSend(true);
        } catch (\Exception $e) {
            abort(500, 'Encryption failed: ' . $e->getMessage());
        }
    }

    private function findDistrictHeaderRowAndCol($sheet)
    {
        $highestColumn = $sheet->getHighestColumn();
        $highestColumnIndex = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($highestColumn);
        $searchTerms = ['dist_name', 'districtname', 'district_name', 'district', 'dist', 'dist_id'];
        
        // Search first 5 rows
        for ($row = 1; $row <= 5; $row++) {
            for ($col = 1; $col <= $highestColumnIndex; $col++) {
                $cellVal = strtolower(trim($sheet->getCell([$col, $row])->getValue() ?? ''));
                if (in_array($cellVal, $searchTerms)) {
                    return ['row' => $row, 'col' => $col];
                }
            }
        }
        return null;
    }

    private function isMatchingDistrict($value, $selectedDistrict)
    {
        if (empty($value)) return true; // Keep empty or metadata rows intact
        $v = strtolower(trim($value));
        $sel = strtolower(trim($selectedDistrict));
        if ($sel === 'sonipat') {
            return in_array($v, ['sonipat', 'sonepat', 'snp']);
        }
        return $v === $sel;
    }
}
