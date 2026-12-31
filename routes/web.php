<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CitizenAuthController;
use App\Http\Controllers\GrievanceController;
use App\Http\Controllers\OtpAuthController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PhysicalPossession\PpUserController;
use App\Http\Controllers\PropertyManagementController;
use App\Http\Controllers\CmsController;
use App\Http\Controllers\WebsiteController;
use App\Http\Controllers\EwsDashboardController;


Route::get('/', [WebsiteController::class, 'index'])->name('home');

// Route::get('/', function () {
//     return view('maintenance');
// })->name('home');

Route::get('/help', function () {
    return view('home.help');
})->name('help');

Route::get('/introduction', function () {
    return view('home.introduction');
})->name('introduction');


Route::get('/organisation-chart', function () {
    return view('home.organisationChart');
})->name('organisation.chart');

Route::get('/whos-who', function () {
    return view('home.whosWho');
})->name('whos.who');

Route::get('/vision', function () {
    return view('home.vision');
})->name('vision');

Route::get('/refund-policy', function () {
    return view('home.refundPolicy');
})->name('refund.policy');

Route::get('/gallery', function () {
    return "Gallery page is under construction. Please check back later.";
})->name('gallery');

// ─── Citizen Login (OTP — shared OtpAuthController) ─────────────────────────
Route::middleware('')->group(function () {
    Route::get('/mmsay-citizen-login', [OtpAuthController::class, 'showLogin'])
        ->defaults('context', 'citizen')
        ->name('citizen.login');

    Route::post('/mmsay-citizen-login/send-otp', [OtpAuthController::class, 'sendOtp'])
        ->defaults('context', 'citizen')
        ->middleware('throttle:5,1')
        ->name('citizen.login.send-otp');

    Route::get('/mmsay-citizen-login/verify', [OtpAuthController::class, 'showVerifyOtp'])
        ->defaults('context', 'citizen')
        ->name('citizen.login.verify-page');

    Route::post('/mmsay-citizen-login/verify', [OtpAuthController::class, 'verifyOtp'])
        ->defaults('context', 'citizen')
        ->name('citizen.login.verify');

    Route::post('/mmsay-citizen-login/resend-otp', [OtpAuthController::class, 'resendOtp'])
        ->defaults('context', 'citizen')
        ->middleware('throttle:5,1')
        ->name('citizen.login.resend-otp');
});

// ─── EWS Citizen Login (OTP — shared OtpAuthController) ─────────────────────────
Route::middleware('')->group(function () {
    Route::get('/ews/citizen/login', [OtpAuthController::class, 'showLogin'])
        ->defaults('context', 'ews_citizen')
        ->name('ews.citizen.login');

    Route::post('/ews/citizen/login/send-otp', [OtpAuthController::class, 'sendOtp'])
        ->defaults('context', 'ews_citizen')
        ->middleware('throttle:5,1')
        ->name('ews.citizen.login.send-otp');

    Route::get('/ews/citizen/login/verify', [OtpAuthController::class, 'showVerifyOtp'])
        ->defaults('context', 'ews_citizen')
        ->name('ews.citizen.login.verify-page');

    Route::post('/ews/citizen/login/verify', [OtpAuthController::class, 'verifyOtp'])
        ->defaults('context', 'ews_citizen')
        ->name('ews.citizen.login.verify');

    Route::post('/ews/citizen/login/resend-otp', [OtpAuthController::class, 'resendOtp'])
        ->defaults('context', 'ews_citizen')
        ->middleware('throttle:5,1')
        ->name('ews.citizen.login.resend-otp');
});

// EWS Citizen Protected Routes
Route::middleware(['auth', 'role:ews_user'])->group(function () {
    Route::get('/ews/dashboard', [EwsDashboardController::class, 'index'])
        ->name('ews.dashboard');
    Route::get('/ews/logout', [OtpAuthController::class, 'logout'])
        ->name('ews.logout');
});

// ─── EWS Developer Login & Self-Registration ──────────────────────────────────────────
Route::middleware('')->group(function () {
    Route::get('/ews/developer/login', [\App\Http\Controllers\EwsDeveloperAuthController::class, 'showAuth'])
        ->name('ews.developer.login');
    Route::get('/ews/developer/register', fn() => redirect()->route('ews.developer.login', ['tab' => 'register']))
        ->name('ews.developer.register');

    Route::post('/ews/developer/login/send-otp', [\App\Http\Controllers\EwsDeveloperAuthController::class, 'sendLoginOtp'])
        ->middleware('throttle:5,1')
        ->name('ews.developer.login.send-otp');
    Route::get('/ews/developer/login/verify', [\App\Http\Controllers\EwsDeveloperAuthController::class, 'showLoginVerify'])
        ->name('ews.developer.login.verify-page');
    Route::post('/ews/developer/login/verify', [\App\Http\Controllers\EwsDeveloperAuthController::class, 'verifyLoginOtp'])
        ->name('ews.developer.login.verify');
    Route::post('/ews/developer/login/resend-otp', [\App\Http\Controllers\EwsDeveloperAuthController::class, 'resendLoginOtp'])
        ->middleware('throttle:5,1')
        ->name('ews.developer.login.resend-otp');

    // Registration routes with OTP
    Route::post('/ews/developer/register/send-otp', [\App\Http\Controllers\EwsDeveloperAuthController::class, 'sendRegisterOtp'])
        ->middleware('throttle:5,1')
        ->name('ews.developer.register.send-otp');
    Route::get('/ews/developer/register/verify', [\App\Http\Controllers\EwsDeveloperAuthController::class, 'showRegisterVerify'])
        ->name('ews.developer.register.verify-page');
    Route::post('/ews/developer/register/verify', [\App\Http\Controllers\EwsDeveloperAuthController::class, 'verifyRegisterOtp'])
        ->name('ews.developer.register.verify');
    Route::post('/ews/developer/register/resend-otp', [\App\Http\Controllers\EwsDeveloperAuthController::class, 'resendRegisterOtp'])
        ->middleware('throttle:5,1')
        ->name('ews.developer.register.resend-otp');
});

// ─── EWS STP Login (OTP — shared OtpAuthController) ─────────────────────────
Route::middleware('')->group(function () {
    Route::get('/ews/stp/login', [OtpAuthController::class, 'showLogin'])
        ->defaults('context', 'ews_stp')
        ->name('ews.stp.login');

    Route::post('/ews/stp/login/send-otp', [OtpAuthController::class, 'sendOtp'])
        ->defaults('context', 'ews_stp')
        ->middleware('throttle:5,1')
        ->name('ews.stp.login.send-otp');

    Route::get('/ews/stp/login/verify', [OtpAuthController::class, 'showVerifyOtp'])
        ->defaults('context', 'ews_stp')
        ->name('ews.stp.login.verify-page');

    Route::post('/ews/stp/login/verify', [OtpAuthController::class, 'verifyOtp'])
        ->defaults('context', 'ews_stp')
        ->name('ews.stp.login.verify');

    Route::post('/ews/stp/login/resend-otp', [OtpAuthController::class, 'resendOtp'])
        ->defaults('context', 'ews_stp')
        ->middleware('throttle:5,1')
        ->name('ews.stp.login.resend-otp');
});

// EWS STP Protected Routes
Route::middleware(['auth', 'role:ews_stp,stp'])->group(function () {
    Route::get('/ews/stp/dashboard', [\App\Http\Controllers\EwsStpDashboardController::class, 'index'])
        ->name('ews.stp.dashboard');
    Route::get('/ews/stp/flats/data', [\App\Http\Controllers\EwsStpDashboardController::class, 'getFlatsData'])
        ->name('ews.stp.flats.data');
    Route::get('/ews/stp/flats/create', [\App\Http\Controllers\EwsStpDashboardController::class, 'create'])
        ->name('ews.stp.flats.create');
    Route::post('/ews/stp/flats', [\App\Http\Controllers\EwsStpDashboardController::class, 'store'])
        ->name('ews.stp.flats.store');
    Route::get('/ews/stp/flat-view', [\App\Http\Controllers\EwsStpDashboardController::class, 'show'])
        ->name('ews.stp.flat.view');
    Route::get('/ews/stp/flat-edit', [\App\Http\Controllers\EwsStpDashboardController::class, 'edit'])
        ->name('ews.stp.flat.edit');
    Route::get('/ews/stp/flats/{secure_id}', [\App\Http\Controllers\EwsStpDashboardController::class, 'show'])
        ->name('ews.stp.flats.show');
    Route::get('/ews/stp/verify/flat/{identifier}', [\App\Http\Controllers\EwsStpDashboardController::class, 'show'])
        ->name('ews.stp.verify.flat.show');
    Route::get('/ews/stp/flats/{secure_id}/edit', [\App\Http\Controllers\EwsStpDashboardController::class, 'edit'])
        ->name('ews.stp.flats.edit');
    Route::put('/ews/stp/flats/{secure_id}', [\App\Http\Controllers\EwsStpDashboardController::class, 'update'])
        ->name('ews.stp.flats.update');
    Route::post('/ews/stp/flats/{secure_id}/fetch-tcp-licence', [\App\Http\Controllers\EwsStpDashboardController::class, 'fetchTcpLicence'])
        ->name('ews.stp.flats.fetch-tcp-licence');
    Route::post('/ews/stp/flats/{secure_id}/reconcile', [\App\Http\Controllers\EwsStpDashboardController::class, 'reconcileFlat'])
        ->name('ews.stp.flats.reconcile');
    Route::post('/ews/stp/query-tcp-licence', [\App\Http\Controllers\EwsStpDashboardController::class, 'queryTcpLicence'])
        ->name('ews.stp.query-tcp-licence');
    Route::post('/ews/stp/flats/{secure_id}/approve-dtp', [\App\Http\Controllers\EwsStpDashboardController::class, 'approveDtp'])
        ->name('ews.stp.flats.approve-dtp');
    Route::delete('/ews/stp/flats/{secure_id}', [\App\Http\Controllers\EwsStpDashboardController::class, 'destroy'])
        ->name('ews.stp.flats.destroy');
    Route::get('/ews/stp/flats/export/csv', [\App\Http\Controllers\EwsStpDashboardController::class, 'exportCsv'])
        ->name('ews.stp.flats.export.csv');
    Route::get('/ews/stp/flats/export/excel', [\App\Http\Controllers\EwsStpDashboardController::class, 'exportExcel'])
        ->name('ews.stp.flats.export.excel');
    Route::get('/ews/stp/flats/export/pdf', [\App\Http\Controllers\EwsStpDashboardController::class, 'exportPdf'])
        ->name('ews.stp.flats.export.pdf');
    Route::get('/ews/stp/flats/export/{format}', [\App\Http\Controllers\EwsStpDashboardController::class, 'exportFlats'])
        ->name('ews.stp.flats.export');
    Route::get('/ews/stp/districts', [\App\Http\Controllers\EwsStpDashboardController::class, 'getDistricts'])
        ->name('ews.stp.districts');
    Route::get('/ews/stp/licenses', [\App\Http\Controllers\EwsStpDashboardController::class, 'getLicenses'])
        ->name('ews.stp.licenses');
    Route::get('/ews/stp/logs', [\App\Http\Controllers\EwsStpDashboardController::class, 'logs'])
        ->name('ews.stp.logs');
    Route::get('/ews/stp/districts-stats', [\App\Http\Controllers\EwsStpDashboardController::class, 'districtStats'])
        ->name('ews.stp.districts-stats');
    Route::get('/ews/stp/projects', [\App\Http\Controllers\EwsStpDashboardController::class, 'getProjects'])
        ->name('ews.stp.projects');
    Route::get('/ews/stp/blocks', [\App\Http\Controllers\EwsStpDashboardController::class, 'getBlocks'])
        ->name('ews.stp.blocks');
    Route::get('/ews/stp/towns', [\App\Http\Controllers\EwsStpDashboardController::class, 'getTowns'])
        ->name('ews.stp.towns');
    Route::post('/ews/stp/towns/store-ajax', [\App\Http\Controllers\EwsStpDashboardController::class, 'storeTownAjax'])
        ->name('ews.stp.towns.store-ajax');
    Route::post('/ews/stp/projects/store-ajax', [\App\Http\Controllers\EwsStpDashboardController::class, 'storeProjectAjax'])
        ->name('ews.stp.projects.store-ajax');
    Route::post('/ews/stp/blocks/store-ajax', [\App\Http\Controllers\EwsStpDashboardController::class, 'storeBlockAjax'])
        ->name('ews.stp.blocks.store-ajax');

    // STP License & Flat Verification Module
    Route::get('/ews/stp/verify', [\App\Http\Controllers\EwsStpDashboardController::class, 'verifyView'])
        ->name('ews.stp.verify');
    Route::get('/ews/stp/verify/matrix', [\App\Http\Controllers\EwsStpDashboardController::class, 'verifyMatrixView'])
        ->name('ews.stp.verify.matrix');
    Route::get('/ews/stp/verify/licenses', [\App\Http\Controllers\EwsStpDashboardController::class, 'getVerifyLicenses'])
        ->name('ews.stp.verify.licenses');
    Route::get('/ews/stp/verify/records', [\App\Http\Controllers\EwsStpDashboardController::class, 'getVerifyRecords'])
        ->name('ews.stp.verify.records');

    // STP Physical Possession Web Module
    Route::get('/ews/stp/possession', [\App\Http\Controllers\EwsStpPossessionWebController::class, 'index'])
        ->name('ews.stp.possession.index');
    Route::get('/ews/stp/possession/district-projects', [\App\Http\Controllers\EwsStpPossessionWebController::class, 'getDistrictProjects'])
        ->name('ews.stp.possession.district-projects');
    Route::get('/ews/stp/possession/project-stats', [\App\Http\Controllers\EwsStpPossessionWebController::class, 'getProjectStats'])
        ->name('ews.stp.possession.project-stats');
    Route::get('/ews/stp/possession/beneficiaries-data', [\App\Http\Controllers\EwsStpPossessionWebController::class, 'getBeneficiariesData'])
        ->name('ews.stp.possession.beneficiaries-data');
    Route::get('/ews/stp/possession/beneficiary/{secure_id}', [\App\Http\Controllers\EwsStpPossessionWebController::class, 'getBeneficiaryDetails'])
        ->name('ews.stp.possession.beneficiary-details')
        ->where('secure_id', '[a-zA-Z0-9]{32}');
    Route::post('/ews/stp/possession/submit/{secure_id}', [\App\Http\Controllers\EwsStpPossessionWebController::class, 'submitPossession'])
        ->name('ews.stp.possession.submit')
        ->where('secure_id', '[a-zA-Z0-9]{32}');
    Route::get('/ews/stp/possession/logs', [\App\Http\Controllers\EwsStpPossessionWebController::class, 'auditLogs'])
        ->name('ews.stp.possession.logs');
    Route::get('/ews/stp/possession/{secure_id}', [\App\Http\Controllers\EwsStpPossessionWebController::class, 'show'])
        ->name('ews.stp.possession.show')
        ->where('secure_id', '[a-zA-Z0-9]{32}');

    // Developer possession alias to prevent 404 when clicking handover links
    Route::get('/ews/developer/possession/{secure_id}', function ($secure_id) {
        return redirect()->route('ews.stp.possession.show', ['secure_id' => $secure_id]);
    })->where('secure_id', '[a-zA-Z0-9]{32}');

    Route::get('/ews/stp/logout', [OtpAuthController::class, 'logout'])
        ->name('ews.stp.logout');
});

// EWS Developer Protected Routes
Route::middleware(['auth', 'role:ews_developer,developer'])->group(function () {
    Route::get('/ews/developer/dashboard', [\App\Http\Controllers\EwsDeveloperDashboardController::class, 'index'])
        ->name('ews.developer.dashboard');
    Route::get('/ews/developer/flats/data', [\App\Http\Controllers\EwsDeveloperDashboardController::class, 'getFlatsData'])
        ->name('ews.developer.flats.data');
    Route::get('/ews/developer/flats/create', [\App\Http\Controllers\EwsDeveloperDashboardController::class, 'create'])
        ->name('ews.developer.flats.create');
    Route::post('/ews/developer/flats', [\App\Http\Controllers\EwsDeveloperDashboardController::class, 'store'])
        ->name('ews.developer.flats.store');
    Route::get('/ews/developer/flats/{secure_id}', [\App\Http\Controllers\EwsDeveloperDashboardController::class, 'show'])
        ->name('ews.developer.flats.show');
    Route::get('/ews/developer/flats/{secure_id}/edit', [\App\Http\Controllers\EwsDeveloperDashboardController::class, 'edit'])
        ->name('ews.developer.flats.edit');
    Route::get('/ews/developer/flats/{secure_id}/details', [\App\Http\Controllers\EwsDeveloperDashboardController::class, 'showDetails'])
        ->name('ews.developer.flats.details');
    Route::put('/ews/developer/flats/{secure_id}', [\App\Http\Controllers\EwsDeveloperDashboardController::class, 'update'])
        ->name('ews.developer.flats.update');
    Route::post('/ews/developer/flats/{secure_id}/approve-dtp', [\App\Http\Controllers\EwsDeveloperDashboardController::class, 'approveDtp'])
        ->name('ews.developer.flats.approve-dtp');
    Route::post('/ews/developer/query-tcp-licence', [\App\Http\Controllers\EwsDeveloperDashboardController::class, 'queryTcpLicence'])
        ->name('ews.developer.query-tcp-licence');
    Route::delete('/ews/developer/flats/{secure_id}', [\App\Http\Controllers\EwsDeveloperDashboardController::class, 'destroy'])
        ->name('ews.developer.flats.destroy');
    Route::get('/ews/developer/flats/export/csv', [\App\Http\Controllers\EwsDeveloperDashboardController::class, 'exportCsv'])
        ->name('ews.developer.flats.export.csv');
    Route::get('/ews/developer/flats/export/excel', [\App\Http\Controllers\EwsDeveloperDashboardController::class, 'exportExcel'])
        ->name('ews.developer.flats.export.excel');
    Route::get('/ews/developer/flats/export/pdf', [\App\Http\Controllers\EwsDeveloperDashboardController::class, 'exportPdf'])
        ->name('ews.developer.flats.export.pdf');
    Route::get('/ews/developer/logs', [\App\Http\Controllers\EwsDeveloperDashboardController::class, 'logs'])
        ->name('ews.developer.logs');
    Route::get('/ews/developer/districts-stats', [\App\Http\Controllers\EwsDeveloperDashboardController::class, 'districtStats'])
        ->name('ews.developer.districts-stats');
    Route::get('/ews/developer/projects', [\App\Http\Controllers\EwsDeveloperDashboardController::class, 'getProjects'])
        ->name('ews.developer.projects');
    Route::get('/ews/developer/blocks', [\App\Http\Controllers\EwsDeveloperDashboardController::class, 'getBlocks'])
        ->name('ews.developer.blocks');
    Route::get('/ews/developer/districts', [\App\Http\Controllers\EwsDeveloperDashboardController::class, 'getDistricts'])
        ->name('ews.developer.districts');
    Route::get('/ews/developer/towns', [\App\Http\Controllers\EwsDeveloperDashboardController::class, 'getTowns'])
        ->name('ews.developer.towns');
    Route::post('/ews/developer/towns/store-ajax', [\App\Http\Controllers\EwsDeveloperDashboardController::class, 'storeTownAjax'])
        ->name('ews.developer.towns.store-ajax');
    Route::post('/ews/developer/projects/store-ajax', [\App\Http\Controllers\EwsDeveloperDashboardController::class, 'storeProjectAjax'])
        ->name('ews.developer.projects.store-ajax');
    Route::post('/ews/developer/blocks/store-ajax', [\App\Http\Controllers\EwsDeveloperDashboardController::class, 'storeBlockAjax'])
        ->name('ews.developer.blocks.store-ajax');

    // Developer Physical Possession
    Route::get('/ews/developer/possession', [\App\Http\Controllers\EwsStpPossessionWebController::class, 'index'])
        ->name('ews.developer.possession.index');
    Route::get('/ews/developer/possession/district-projects', [\App\Http\Controllers\EwsStpPossessionWebController::class, 'getDistrictProjects'])
        ->name('ews.developer.possession.district-projects');
    Route::get('/ews/developer/possession/project-stats', [\App\Http\Controllers\EwsStpPossessionWebController::class, 'getProjectStats'])
        ->name('ews.developer.possession.project-stats');
    Route::get('/ews/developer/possession/beneficiaries-data', [\App\Http\Controllers\EwsStpPossessionWebController::class, 'getBeneficiariesData'])
        ->name('ews.developer.possession.beneficiaries-data');
    Route::get('/ews/developer/possession/beneficiary/{secure_id}', [\App\Http\Controllers\EwsStpPossessionWebController::class, 'getBeneficiaryDetails'])
        ->name('ews.developer.possession.beneficiary-details')
        ->where('secure_id', '[a-zA-Z0-9]{32}');
    Route::post('/ews/developer/possession/submit/{secure_id}', [\App\Http\Controllers\EwsStpPossessionWebController::class, 'submitPossession'])
        ->name('ews.developer.possession.submit')
        ->where('secure_id', '[a-zA-Z0-9]{32}');
    Route::get('/ews/developer/possession/logs', [\App\Http\Controllers\EwsStpPossessionWebController::class, 'auditLogs'])
        ->name('ews.developer.possession.logs');
    Route::get('/ews/developer/possession/{secure_id}', [\App\Http\Controllers\EwsStpPossessionWebController::class, 'show'])
        ->name('ews.developer.possession.show')
        ->where('secure_id', '[a-zA-Z0-9]{32}');

    Route::get('/ews/developer/logout', [OtpAuthController::class, 'logout'])
        ->name('ews.developer.logout');
});

// Citizen protected routes
Route::middleware(['auth', 'role:citizen'])->group(function () {
    Route::get('/mmsay/citizen/dashboard', [CitizenAuthController::class, 'dashboard'])
        ->name('citizen.dashboard');

    Route::get('/mmsay-profile', [CitizenAuthController::class, 'profile'])
        ->name('citizen.profile');

    Route::get('/mmsay-payment-status', [CitizenAuthController::class, 'paymentStatus'])
        ->name('citizen.payment-status');

    Route::get('/mmsay/citizen/payment', fn() => redirect()->route('citizen.payment-status'))
        ->name('citizen.payment');

    Route::get('/mmsay/citizen/payment/pay', [PaymentController::class, 'payForm'])
        ->name('citizen.payment.pay');

    Route::post('/mmsay/citizen/payment/pay', [PaymentController::class, 'paySubmit'])
        ->name('citizen.payment.pay.submit');

    Route::get('/mmsay/citizen/payment/reconcile/{id}', [PaymentController::class, 'reconcile'])
        ->name('citizen.payment.reconcile')
        ->where('id', '[0-9]+');



    Route::get('/mmsay/citizen/cash-receipt/{receipt}/download', [CitizenAuthController::class, 'downloadCashReceipt'])
        ->where('receipt', '[0-9]+')
        ->name('citizen.cash-receipt.download');

    Route::get('/mmsay/citizen/property-details', [CitizenAuthController::class, 'propertyDetails'])
        ->name('citizen.property-details');

    Route::get('/mmsay-allotment-letter', [PpUserController::class, 'viewAllotmentLetter'])
        ->name('citizen.allotment-letter');

    Route::get('/mmsay-allotment-letter/download', [PpUserController::class, 'downloadAllotmentLetter'])
        ->name('citizen.allotment-letter.download');

    Route::get('/mmsay-possession-certificate', [PpUserController::class, 'viewPossessionCertificate'])
        ->name('citizen.possession-certificate');

    Route::get('/mmsay/citizen/grievances', function () {
        return redirect()->away('https://cmharyanacell.nic.in/index');
    })->name('citizen.grievances.index');

    Route::get('/mmsay/citizen/grievances/create', function () {
        return redirect()->away('https://cmharyanacell.nic.in/index');
    })->name('citizen.grievances.create');

    Route::post('/mmsay/citizen/grievances', [GrievanceController::class, 'store'])
        ->name('citizen.grievances.store');

    Route::get('/mmsay/citizen/grievances/{grievance}', [GrievanceController::class, 'show'])
        ->name('citizen.grievances.show')
        ->where('grievance', '[a-f0-9]{32}');
});

Route::get('/citizen-logout', [OtpAuthController::class, 'logout'])
    ->name('citizen.logout');

// Public payment result page (to prevent SameSite/Host session issues on redirect)
Route::get('/mmsay/citizen/payment/result', [PaymentController::class, 'result'])
    ->name('citizen.payment.result');

// Captcha refresh (shared by citizen and department login pages)
Route::post('/refresh-captcha', function () {
    $captcha = rand(1000, 9999);
    session(['captcha' => $captcha]);

    return response()->json(['captcha' => $captcha]);
});

// ─── Department Login (unchanged — email/password) ──────────────────────────

Route::middleware('guest')->group(function () {
    Route::get('/mmsay-department-login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/mmsay-department-login', [AuthController::class, 'login'])->name('mmsay.login');
});

Route::middleware(['auth', 'role:department'])->group(function () {

    Route::get(
        '/mmsay-department-dashboard',
        [PropertyManagementController::class, 'dashboard']
    )->name('mmsay.dashboard');

    Route::get('/mmsay-department-property-registration', [PropertyManagementController::class, 'propertyRegistration']);

    Route::get(
        'mmsay-department-old-registrations/filter-options',
        [PropertyManagementController::class, 'oldRegistrationFilterOptions']
    )->name('old-registrations.filter-options');

    Route::get(
        'mmsay-department-old-registrations/csv',
        [PropertyManagementController::class, 'oldRegistrationsCsv']
    )->name('old-registrations.csv');

    Route::get(
        'mmsay-department-old-registrations/print',
        [PropertyManagementController::class, 'oldRegistrationsPrint']
    )->name('old-registrations.print');

    Route::get(
        'mmsay-department-old-registrations',
        [PropertyManagementController::class, 'oldRegistrations']
    )->name('old-registrations.index');

    // Total filtered records print
    Route::get(
        '/mmsay-department-property-registration/print-records',
        [PropertyManagementController::class, 'printPropertyRecords']
    )->name('properties.records.print');

    // Excel export
    Route::get(
        '/mmsay-department-property-registration/export/excel',
        [PropertyManagementController::class, 'exportPropertiesExcel']
    )->name('properties.export.excel');

    // Individual property details
    Route::get(
        '/mmsay-department-property-registration/{assetId}',
        [PropertyManagementController::class, 'propertyDetails']
    )
        ->whereNumber('assetId')
        ->name('properties.show');

    // Individual print
    Route::get(
        '/mmsay-department-property-registration/{assetId}/print',
        [PropertyManagementController::class, 'propertyPrint']
    )
        ->whereNumber('assetId')
        ->name('properties.print');

    Route::get(
        '/mmsay-department-property-registration/export/csv',
        [PropertyManagementController::class, 'exportPropertiesCsv']
    )->name('properties.export.csv');

    Route::get(
        '/mmsay-department-property-registration/{assetId}/pdf',
        [PropertyManagementController::class, 'propertyPdf']
    )->name('properties.pdf');

    Route::get(
        '/mmsay-department-verification-allottees/filter-options',
        [PropertyManagementController::class, 'verificationFilterOptions']
    )->name('verification-allottees.filter-options');

    Route::get(
        '/mmsay-department-verification-allottees/{eligibility}/csv',
        [PropertyManagementController::class, 'verificationAllotteesCsv']
    )
        ->where('eligibility', 'eligible|not-eligible')
        ->name('verification-allottees.csv');

    Route::get(
        '/mmsay-department-verification-allottees/{eligibility}/print',
        [PropertyManagementController::class, 'verificationAllotteesPrint']
    )
        ->where('eligibility', 'eligible|not-eligible')
        ->name('verification-allottees.print');

    Route::get(
        '/mmsay-department-verification-allottees/{eligibility}',
        [PropertyManagementController::class, 'verificationAllottees']
    )
        ->where('eligibility', 'eligible|not-eligible')
        ->name('verification-allottees.index');

    // physical-possession routes Start

    Route::get(
        '/mmsay-department-physical-possession',
        [PropertyManagementController::class, 'physicalPossessionEligible']
    )->name('physical.possession.index');

    Route::get(
        '/mmsay-department-physical-possession/export/csv',
        [PropertyManagementController::class, 'physicalPossessionCsv']
    )->name('physical.possession.csv');

    Route::get(
        '/mmsay-department-physical-possession/print',
        [PropertyManagementController::class, 'physicalPossessionPrint']
    )->name('physical.possession.print');

    Route::get(
        '/mmsay-department-physical-possession/{assetId}/view',
        [PropertyManagementController::class, 'physicalPossessionShow']
    )
        ->whereNumber('assetId')
        ->name('physical.possession.show');

    Route::get(
        '/mmsay-department-physical-possession/not-eligible',
        [PropertyManagementController::class, 'physicalPossessionNotEligible']
    )->name('physical.possession.not-eligible');

    Route::get(
        '/mmsay-department-physical-possession/not-eligible/csv',
        [PropertyManagementController::class, 'physicalPossessionNotEligibleCsv']
    )->name('physical.possession.not-eligible.csv');

    Route::get(
        '/mmsay-department-physical-possession/not-eligible/print',
        [PropertyManagementController::class, 'physicalPossessionNotEligiblePrint']
    )->name('physical.possession.not-eligible.print');

    Route::get(
        '/mmsay-department-physical-possession/filter-options',
        [PropertyManagementController::class, 'physicalPossessionFilterOptions']
    )->name('physical.possession.filter-options');

    // physical-possession routes End

    Route::get('/get-districts/{name}', [PropertyManagementController::class, 'getDistricts']);
    Route::get('/get-cities/{name}', [PropertyManagementController::class, 'getCities']);
    Route::get('/get-sectors/{name}', [PropertyManagementController::class, 'getSectors']);

    Route::get('/export-properties', [PropertyManagementController::class, 'export'])
        ->name('properties.export');

    Route::get('/mmsay-department-cash-receipt', [PropertyManagementController::class, 'mmsayDepartmentCashReceipt']);

    Route::get(
        '/mmsay-department-draw',
        [PropertyManagementController::class, 'mmsayDepartmentDraw']
    )->name('department.draw.index');

    Route::get(
        '/mmsay-department-draw/export/csv',
        [PropertyManagementController::class, 'mmsayDepartmentDrawCsv']
    )->name('department.draw.csv');

    Route::get(
        '/mmsay-department-draw/print',
        [PropertyManagementController::class, 'mmsayDepartmentDrawPrint']
    )->name('department.draw.print');

    /* Add these routes inside the same authentication middleware group as Draw. */
    Route::get(
        '/mmsay-department-draw/documents/{documentId}/view',
        [PropertyManagementController::class, 'mmsayDepartmentDrawDocumentView']
    )
        ->whereNumber('documentId')
        ->name('department.draw.document.view');

    Route::get(
        '/mmsay-department-draw/documents/{documentId}/download',
        [PropertyManagementController::class, 'mmsayDepartmentDrawDocumentDownload']
    )
        ->whereNumber('documentId')
        ->name('department.draw.document.download');


    Route::get('/mmsay-department-draw/details/{id}', [PropertyManagementController::class, 'districtDetails']);

    Route::get('/mmsay-department-emi-payments', [PropertyManagementController::class, 'departmentEmiPayments'])
        ->name('mmsay.department.emi.payments');


    Route::get(
        'mmsay-department-property-emi-calculation',
        [PropertyManagementController::class, 'departmentPropertyEmiCalculation']
    );

    Route::get(
        '/emi-get-cities',
        [PropertyManagementController::class, 'emiGetCities']
    );

    Route::get(
        '/emi-get-sectors',
        [PropertyManagementController::class, 'emiGetSectors']
    );

    Route::get(
        '/emi-get-assets',
        [PropertyManagementController::class, 'emiGetAssets']
    );

    Route::get(
        '/emi-get-asset-details',
        [PropertyManagementController::class, 'emiGetAssetDetails']
    );

    Route::get(
        '/physical-possession/view/{assetId}',
        [PropertyManagementController::class, 'view']
    )
        ->name('physical-possession.view');

    Route::get(
        'full-paid-properties',
        [PropertyManagementController::class, 'fullPaidProperties']
    )->name('full-paid-properties');

    Route::get(
        'full-paid-properties/csv',
        [PropertyManagementController::class, 'fullPaidPropertiesCsv']
    )->name('full-paid-properties.csv');

    Route::get(
        'full-paid-properties/print',
        [PropertyManagementController::class, 'fullPaidPropertiesPrint']
    )->name('full-paid-properties.print');

    Route::get(
        'partial-paid-properties',
        [PropertyManagementController::class, 'pendingProperties']
    )->name('partial-paid-properties');

    Route::get(
        'partial-paid-properties/csv',
        [PropertyManagementController::class, 'partialPaidPropertiesCsv']
    )->name('partial-paid-properties.csv');

    Route::get(
        'partial-paid-properties/print',
        [PropertyManagementController::class, 'partialPaidPropertiesPrint']
    )->name('partial-paid-properties.print');

    Route::get(
        'physical-verification-report',
        [PropertyManagementController::class, 'physicalVerificationReport']
    )->name('physical-verification.report');

    Route::get(
        'physical-verification-report/print',
        [PropertyManagementController::class, 'physicalVerificationReportPrint']
    )->name('physical-verification.report.print');

    Route::get(
        'physical-verification-report/csv',
        [PropertyManagementController::class, 'physicalVerificationReportCsv']
    )->name('physical-verification.report.csv');

    Route::get(
        'physical-verification-report/details',
        [PropertyManagementController::class, 'physicalVerificationReportDetails']
    )->name('physical-verification.report.details');

    Route::get(
        'physical-verification-report/details/print',
        [PropertyManagementController::class, 'physicalVerificationReportDetailsPrint']
    )->name('physical-verification.report.details.print');

    Route::get(
        'physical-verification-report/details/csv',
        [PropertyManagementController::class, 'physicalVerificationReportDetailsCsv']
    )->name('physical-verification.report.details.csv');

    Route::get(
        'physical-verification-eligible-caste-wise',
        [
            PropertyManagementController::class,
            'physicalVerificationEligibleCasteWiseReport'
        ]
    )->name('physical-verification.eligible-caste-wise');

    Route::get(
        'physical-verification-eligible-caste-wise/print',
        [
            PropertyManagementController::class,
            'physicalVerificationEligibleCasteWiseReportPrint'
        ]
    )->name('physical-verification.eligible-caste-wise.print');

    Route::get(
        'physical-verification-eligible-caste-wise/csv',
        [
            PropertyManagementController::class,
            'physicalVerificationEligibleCasteWiseReportCsv'
        ]
    )->name('physical-verification.eligible-caste-wise.csv');

    // Optional backward compatibility for the old URL.
    Route::redirect('pending-properties', 'partial-paid-properties');



    // CMS Routes

    Route::get('/mmsay-department-add-banner', [CmsController::class, 'addBanner']);

    Route::post('/department-banners-store', [CmsController::class, 'saveBanner'])
        ->name('department-banners-store');

    Route::get('/banner-delete/{id}', [CmsController::class, 'deleteBanner'])
        ->name('banner-delete');

    Route::get('/banner-deactivate/{id}', [CmsController::class, 'deactivateBanner'])
        ->name('banner-deactivate');

    Route::get('/banner-activate/{id}', [CmsController::class, 'activateBanner'])
        ->name('banner-activate');

    Route::get('/mmsay-department-add-news', [CmsController::class, 'addNews']);

    Route::post('/department-news-store', [CmsController::class, 'saveNews'])->name('department-news-store');

    Route::put('news-update/{id}', [CmsController::class, 'updateNews'])->name('news-update');

    Route::get('/mmsay-department-add-district-officer', [CmsController::class, 'departmentAddDistrictOfficer'])
        ->name('mmsay-department-add-district-officer');

    Route::post('/officers/store', [CmsController::class, 'storeOfficer'])->name('officers.store');

    Route::get('/mmsay-officers-list', [CmsController::class, 'listOfficers'])->name('mmsay.officers.list');

    Route::post('/mmsay-officer-update', [CmsController::class, 'updateOfficer'])
        ->name('mmsay.officer.update');

    Route::post('/mmsay-transfer-officer', [CmsController::class, 'transferOfficer'])->name('mmsay.officer.transfer');

    Route::post('/mmsay-officer-delete', [CmsController::class, 'deleteOfficer'])
        ->name('mmsay.officer.delete');

    Route::post('/mmsay-officer-toggle-status', [CmsController::class, 'toggleOfficerStatus'])
    ->name('mmsay.officer.toggle-status');    


});

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── EWS Department Login & Dashboard ─────────────────────────
Route::get('/ews/department/login', [\App\Http\Controllers\EwsDepartmentController::class, 'showLogin'])->name('ews.department.login');
Route::post('/ews/department/login', [\App\Http\Controllers\EwsDepartmentController::class, 'login'])->name('ews.department.login.submit');

Route::middleware(['auth', 'role:ews_department'])->group(function () {
    Route::get('/ews/department/dashboard', [\App\Http\Controllers\EwsDepartmentController::class, 'dashboard'])->name('ews.department.dashboard');
    Route::get('/ews/department/list', [\App\Http\Controllers\EwsDepartmentController::class, 'list'])->name('ews.department.list');
    Route::get('/ews/department/beneficiary/data', [\App\Http\Controllers\EwsDepartmentController::class, 'getBeneficiaryData'])->name('ews.department.beneficiary.data');
    Route::get('/ews/department/beneficiary/{type}/{secure_id}', [\App\Http\Controllers\EwsDepartmentController::class, 'showBeneficiary'])->name('ews.department.beneficiary.show');

    // ─── EWS Developer Management Routes for Department Panel ─────────
    Route::get('/ews/department/developers', [\App\Http\Controllers\EwsDepartmentController::class, 'developersIndex'])->name('ews.department.developers.index');
    Route::get('/ews/department/developers/data', [\App\Http\Controllers\EwsDepartmentController::class, 'getDevelopersData'])->name('ews.department.developers.data');
    Route::post('/ews/department/developers', [\App\Http\Controllers\EwsDepartmentController::class, 'storeDeveloper'])->name('ews.department.developers.store');
    Route::put('/ews/department/developers/{secure_id}', [\App\Http\Controllers\EwsDepartmentController::class, 'updateDeveloper'])->name('ews.department.developers.update');
    Route::delete('/ews/department/developers/{secure_id}', [\App\Http\Controllers\EwsDepartmentController::class, 'destroyDeveloper'])->name('ews.department.developers.destroy');

    Route::get('/ews/department/developer-flats', [\App\Http\Controllers\EwsDepartmentController::class, 'developerFlatsIndex'])->name('ews.department.developer-flats.index');
    Route::get('/ews/department/developer-flats/data', [\App\Http\Controllers\EwsDepartmentController::class, 'getDeveloperFlatsData'])->name('ews.department.developer-flats.data');

    Route::get('/ews/department/developer-logs', [\App\Http\Controllers\EwsDepartmentController::class, 'developerLogsIndex'])->name('ews.department.developer-logs.index');
    Route::get('/ews/department/developer-logs/data', [\App\Http\Controllers\EwsDepartmentController::class, 'getDeveloperLogsData'])->name('ews.department.developer-logs.data');

    // Export Routes (CSV, Excel, PDF)
    Route::get('/ews/department/export/beneficiaries', [\App\Http\Controllers\EwsDepartmentController::class, 'exportBeneficiaries'])->name('ews.department.export.beneficiaries');
    Route::get('/ews/department/export/developers', [\App\Http\Controllers\EwsDepartmentController::class, 'exportDevelopers'])->name('ews.department.export.developers');
    Route::get('/ews/department/export/developer-flats', [\App\Http\Controllers\EwsDepartmentController::class, 'exportDeveloperFlats'])->name('ews.department.export.developer-flats');
    Route::get('/ews/department/export/developer-logs', [\App\Http\Controllers\EwsDepartmentController::class, 'exportDeveloperLogs'])->name('ews.department.export.developer-logs');

    // EWS Seeder Data Download Routes
    Route::get('/ews/department/seeder-data', [\App\Http\Controllers\EwsDepartmentController::class, 'seederDataIndex'])->name('ews.department.seeder.index');
    Route::get('/ews/department/seeder-data/download/{filename}', [\App\Http\Controllers\EwsDepartmentController::class, 'downloadSeederFile'])->name('ews.department.seeder.download');

    // Department Admin Profile Routes (bound to secure_id)
    Route::get('/ews/department/profile/{secure_id}', [\App\Http\Controllers\EwsDepartmentController::class, 'showProfile'])->name('ews.department.profile.show');
    Route::put('/ews/department/profile/{secure_id}', [\App\Http\Controllers\EwsDepartmentController::class, 'updateProfile'])->name('ews.department.profile.update');

    // ─── EWS Offered Builder Flats Master Matrix (Department Monitoring View) ─────────
    Route::get('/ews/department/builder-flats', [\App\Http\Controllers\EwsDepartmentController::class, 'builderFlatsIndex'])->name('ews.department.builder-flats');
    Route::get('/ews/department/builder-flats/data', [\App\Http\Controllers\EwsDepartmentController::class, 'getBuilderFlatsData'])->name('ews.department.builder-flats.data');
    Route::get('/ews/department/builder-flats/districts', [\App\Http\Controllers\EwsDepartmentController::class, 'getBuilderFlatsDistricts'])->name('ews.department.builder-flats.districts');
    Route::get('/ews/department/builder-flats/towns', [\App\Http\Controllers\EwsDepartmentController::class, 'getBuilderFlatsTowns'])->name('ews.department.builder-flats.towns');
    Route::get('/ews/department/builder-flats/projects', [\App\Http\Controllers\EwsDepartmentController::class, 'getBuilderFlatsProjects'])->name('ews.department.builder-flats.projects');
    Route::get('/ews/department/builder-flats/licenses', [\App\Http\Controllers\EwsDepartmentController::class, 'getBuilderFlatsLicenses'])->name('ews.department.builder-flats.licenses');
    Route::get('/ews/department/builder-flats/{id}/details', [\App\Http\Controllers\EwsDepartmentController::class, 'getBuilderFlatDetails'])->name('ews.department.builder-flats.details');
    Route::get('/ews/department/builder-flats/{id}/view', [\App\Http\Controllers\EwsDepartmentController::class, 'showBuilderFlat'])->name('ews.department.builder-flats.show');
    Route::get('/ews/department/builder-flats/export/{format}', [\App\Http\Controllers\EwsDepartmentController::class, 'exportBuilderFlatsMatrix'])->name('ews.department.builder-flats.export');

    Route::get('/ews/department/logout', [\App\Http\Controllers\EwsDepartmentController::class, 'logout'])->name('ews.department.logout');
});

// ─── EWS TCP (Town & Country Planning) Routes ───────────────────
Route::get('/ews/tcp/login', [\App\Http\Controllers\EwsDepartmentController::class, 'showLogin'])->name('ews.tcp.login');
Route::middleware(['auth', 'role:ews_tcp,tcp,ews_department,super_admin,admin'])->group(function () {
    Route::get('/ews/tcp/dashboard', [\App\Http\Controllers\EwsTcpDashboardController::class, 'dashboard'])->name('ews.tcp.dashboard');
    Route::get('/ews/tcp/flats/data', [\App\Http\Controllers\EwsTcpDashboardController::class, 'getFlatsData'])->name('ews.tcp.flats.data');
    Route::get('/ews/tcp/districts', [\App\Http\Controllers\EwsTcpDashboardController::class, 'getDistricts'])->name('ews.tcp.districts');
    Route::get('/ews/tcp/towns', [\App\Http\Controllers\EwsTcpDashboardController::class, 'getTowns'])->name('ews.tcp.towns');
    Route::get('/ews/tcp/projects', [\App\Http\Controllers\EwsTcpDashboardController::class, 'getProjects'])->name('ews.tcp.projects');
    Route::get('/ews/tcp/licenses', [\App\Http\Controllers\EwsTcpDashboardController::class, 'getLicenses'])->name('ews.tcp.licenses');
    Route::get('/ews/tcp/flats/{id}/details', [\App\Http\Controllers\EwsTcpDashboardController::class, 'getFlatDetails'])->name('ews.tcp.flats.details');
    Route::get('/ews/tcp/flats/{id}/view', [\App\Http\Controllers\EwsTcpDashboardController::class, 'showFlat'])->name('ews.tcp.flats.show');
    Route::get('/ews/tcp/flats/export/{format}', [\App\Http\Controllers\EwsTcpDashboardController::class, 'exportFlats'])->name('ews.tcp.flats.export');

    // Physical Possession Module (4,211 Master Allotted Beneficiaries Pool)
    Route::get('/ews/tcp/possession', [\App\Http\Controllers\EwsTcpDashboardController::class, 'possession'])->name('ews.tcp.possession');
    Route::get('/ews/tcp/possession/data', [\App\Http\Controllers\EwsTcpDashboardController::class, 'getPossessionData'])->name('ews.tcp.possession.data');
    Route::get('/ews/tcp/possession/view/{id}', [\App\Http\Controllers\EwsTcpDashboardController::class, 'showPossession'])->name('ews.tcp.possession.show');
    Route::get('/ews/tcp/possession/beneficiary/{id}', [\App\Http\Controllers\EwsTcpDashboardController::class, 'getPossessionBeneficiary'])->name('ews.tcp.possession.beneficiary');
    Route::get('/ews/tcp/possession/export/{format}', [\App\Http\Controllers\EwsTcpDashboardController::class, 'exportPossession'])->name('ews.tcp.possession.export');

    Route::get('/ews/tcp/logout', [\App\Http\Controllers\EwsTcpDashboardController::class, 'logout'])->name('ews.tcp.logout');
});

// Fallback route for handling any unmatched URLs
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});



