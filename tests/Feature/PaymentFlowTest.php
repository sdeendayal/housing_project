<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\RoleType;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PaymentFlowTest extends TestCase
{
    private User $citizen;
    private int $assetId = 147460;
    private int $purchaserId = 5001;

    protected function setUp(): void
    {
        parent::setUp();

        $migrations = [
            'database/migrations/0001_01_01_000000_create_users_table.php',
            'database/migrations/2026_05_29_102057_create_em_offices_table.php',
            'database/migrations/2026_05_29_102058_create_districts_table.php',
            'database/migrations/2026_05_29_102060_create_cities_table.php',
            'database/migrations/2026_05_29_102061_create_sectors_table.php',
            'database/migrations/2026_05_29_102100_create_property_private_purchasers_table.php',
            'database/migrations/2026_05_29_102100_create_property_registration_table.php',
            'database/migrations/2026_05_29_102101_create_cash_receipt_details_table.php',
            'database/migrations/2026_05_29_102102_create_property_auction_detail_table.php',
            'database/migrations/2026_05_29_121301_add_role_to_users_table.php',
            'database/migrations/2026_06_02_100001_create_role_types_table.php',
            'database/migrations/2026_06_02_100003_add_mobile_and_soft_deletes_to_users_table.php',
            'database/migrations/2026_06_02_100004_make_users_email_password_nullable.php',
            'database/migrations/2026_06_10_100001_create_district_officers_table.php',
            'database/migrations/2026_06_10_100002_create_physical_possession_applications_table.php',
            'database/migrations/2026_06_10_140000_add_district_fields_to_users_and_fix_approved_by.php',
            'database/migrations/2026_06_10_150000_create_roles_table.php',
            'database/migrations/2026_06_10_150001_add_role_id_to_role_types_table.php',
            'database/migrations/2026_06_10_190000_create_installment_ledger_tables.php',
            'database/migrations/2026_06_13_120000_add_private_purchaser_id_to_users_table.php',
            'database/migrations/2026_06_25_100000_add_scheme_to_users_table.php',
            'database/migrations/2026_07_06_120000_create_payment_transactions_table.php',
            'database/migrations/2026_07_20_122421_add_secure_id_to_users_table.php',
            'database/migrations/2026_12_01_120000_add_receipt_number_index_to_cash_receipt_details_table.php',
            'database/migrations/2026_12_22_180000_change_ledger_payment_columns_to_decimal.php',
        ];

        foreach ($migrations as $path) {
            Artisan::call('migrate', ['--path' => $path]);
        }

        $this->seed(\Database\Seeders\EmOfficeSeeder::class);
        $this->seed(\Database\Seeders\DistrictSeeder::class);

        Role::create([
            'name' => 'Citizen',
            'slug' => 'citizen',
            'dashboard_route' => 'citizen.dashboard',
        ]);

        $branchId = (int) DB::table('em_offices')->value('BranchId');
        $districtId = (int) DB::table('districts')->value('DistrictId');

        DB::table('cities')->insert([
            'CityId' => 3200,
            'CityName' => 'Test City',
            'BranchId' => $branchId,
            'DistrictId' => $districtId,
            'Is_Active' => 1,
            'Is_Deleted' => 0,
            'CompanyId' => 544,
        ]);

        DB::table('sectors')->insert([
            'SectorId' => 700,
            'SectorName' => 'Sector 1',
            'Is_Active' => 1,
            'Is_Deleted' => 0,
            'CompanyId' => 544,
        ]);

        DB::table('property_registration')->insert([
            'AssetId' => $this->assetId,
            'AssetName' => 'Flat 101',
            'AssetSize' => 30,
            'BranchId' => $branchId,
            'DistrictId' => $districtId,
            'CityId' => 3200,
            'SectorId' => 700,
            'IsActive' => 1,
            'IsDeleted' => 0,
            'CompanyId' => 544,
        ]);

        DB::table('property_private_purchasers')->insert([
            'PrivatePurchaserId' => $this->purchaserId,
            'Flat_Id' => 101,
            'PrivatePurchaserName' => 'Ramesh Kumar',
            'MobileNo' => 9876543210,
            'ApplicationNo' => 211707,
            'BranchId' => $branchId,
            'DistrictId' => $districtId,
            'CityId' => 3200,
            'SectorId' => 700,
            'IsActive' => 1,
            'IsDeleted' => 0,
            'CompanyId' => 544,
        ]);

        DB::table('property_auction_detail')->insert([
            'PropertyAuctionId' => 9001,
            'BranchId' => $branchId,
            'DistrictId' => $districtId,
            'CityId' => 3200,
            'SectorId' => 700,
            'AssetId' => $this->assetId,
            'FlatCost' => 100000.00,
            'ReceivedAmount' => 10000.00,
            'BalanceAmount' => 90000.00,
            'PurchaserID' => $this->purchaserId,
            'IsActive' => 1,
            'IsDeleted' => 0,
            'CompanyId' => 544,
        ]);

        DB::table('installment_due')->insert([
            [
                'DueInstallmentId' => 1,
                'PropertyAuctionId' => 9001,
                'AssetId' => $this->assetId,
                'InstallmentNumber' => 1,
                'DueDate' => now()->subDays(10)->toDateString(),
                'EMIAmount' => 2222,
                'PrincipleAmount' => 2222,
                'InterestAmount' => 0,
                'GSTAmount' => 0,
                'InsuranceAmout' => 0,
                'DueAmount' => 2222.00,
                'RunningClosingBalance' => 87778,
                'CompanyId' => 544,
                'IsDeleted' => 0,
                'IsActive' => 1,
            ],
            [
                'DueInstallmentId' => 2,
                'PropertyAuctionId' => 9001,
                'AssetId' => $this->assetId,
                'InstallmentNumber' => 2,
                'DueDate' => now()->addDays(20)->toDateString(),
                'EMIAmount' => 2222,
                'PrincipleAmount' => 2222,
                'InterestAmount' => 0,
                'GSTAmount' => 0,
                'InsuranceAmout' => 0,
                'DueAmount' => 2222.00,
                'RunningClosingBalance' => 85556,
                'CompanyId' => 544,
                'IsDeleted' => 0,
                'IsActive' => 1,
            ],
        ]);

        $this->citizen = User::create([
            'name' => 'Ramesh Kumar',
            'mobile' => '9876543210',
            'role' => 'citizen',
            'scheme' => 'MMSAY',
            'private_purchaser_id' => $this->purchaserId,
            'password' => Hash::make('secret'),
            'Is_Active' => 1,
            'Is_Deleted' => 0,
        ]);

        $citizenRole = Role::where('slug', 'citizen')->first();
        RoleType::create([
            'user_id' => $this->citizen->id,
            'role_id' => $citizenRole->id,
        ]);
    }

    private function signPhiCommercePayload(array $params): array
    {
        $copy = $params;
        unset($copy['secureHash']);
        ksort($copy);

        $hashText = '';
        foreach ($copy as $v) {
            $hashText .= is_bool($v) ? ($v ? 'true' : 'false') : (string) $v;
        }

        $params['secureHash'] = hash_hmac('sha256', $hashText, config('services.phicommerce.secret_key', 'abc'));

        return $params;
    }

    public function test_pay_form_redirects_if_citizen_has_no_allotment(): void
    {
        $unallotted = User::create([
            'name' => 'No Property',
            'mobile' => '9111111111',
            'role' => 'citizen',
            'scheme' => 'MMSAY',
            'password' => Hash::make('secret'),
            'Is_Active' => 1,
            'Is_Deleted' => 0,
        ]);
        $citizenRole = Role::where('slug', 'citizen')->first();
        RoleType::create(['user_id' => $unallotted->id, 'role_id' => $citizenRole->id]);

        $response = $this->actingAs($unallotted)->get('/mmsay/citizen/payment/pay');
        $response->assertRedirect(route('citizen.payment-status'));
        $response->assertSessionHas('error');
    }

    public function test_pay_submit_rejects_forged_asset_id_and_invalid_amounts(): void
    {
        $forgedRes = $this->actingAs($this->citizen)->post('/mmsay/citizen/payment/pay', [
            'asset_id' => 999999,
            'amount_raw' => 2222.00,
        ]);
        $forgedRes->assertRedirect(route('citizen.payment-status'));
        $forgedRes->assertSessionHas('error');

        $zeroRes = $this->actingAs($this->citizen)->post('/mmsay/citizen/payment/pay', [
            'asset_id' => $this->assetId,
            'amount_raw' => 0,
        ]);
        $zeroRes->assertSessionHasErrors('amount_raw');

        $lowRes = $this->actingAs($this->citizen)->post('/mmsay/citizen/payment/pay', [
            'asset_id' => $this->assetId,
            'amount_raw' => 100.00,
        ]);
        $lowRes->assertSessionHas('error');

        $highRes = $this->actingAs($this->citizen)->post('/mmsay/citizen/payment/pay', [
            'asset_id' => $this->assetId,
            'amount_raw' => 95000.00,
        ]);
        $highRes->assertSessionHas('error');

        $this->assertDatabaseCount('payment_transactions', 0);
    }

    public function test_full_initiation_callback_and_webhook_idempotency(): void
    {
        Http::fake([
            '*' => Http::response([
                'redirectURI' => 'https://uat.stage.phicommerce.com/pg/redirect',
                'tranCtx' => 'CTX12345',
            ], 200),
        ]);

        $submitRes = $this->actingAs($this->citizen)->post('/mmsay/citizen/payment/pay', [
            'asset_id' => $this->assetId,
            'amount_raw' => 2222.00,
        ]);
        $submitRes->assertRedirect('https://uat.stage.phicommerce.com/pg/redirect?tranCtx=CTX12345');

        $tx = DB::table('payment_transactions')->first();
        $this->assertNotNull($tx);
        $this->assertSame('PENDING', $tx->status);

        // Callback arrives with valid SUC payload
        $callbackPayload = $this->signPhiCommercePayload([
            'merchantTxnNo' => $tx->merchant_txn_no,
            'amount' => '2222.00',
            'status' => 'SUC',
            'responseCode' => '0000',
            'respDescription' => 'Transaction successful',
            'txnID' => 'TXN9001',
            'paymentID' => 'PAY9001',
            'paymentMode' => 'UPI',
            'paymentDateTime' => '2026-12-01 12:00:00',
            'addlParam1' => (string) $this->assetId,
            'addlParam2' => (string) $this->citizen->id,
        ]);

        $cbRes = $this->post('/api/mmsay/citizen/payment/callback', $callbackPayload);
        $cbRes->assertRedirect();
        $this->assertStringContainsString('status=SUCCESS', $cbRes->headers->get('Location'));

        $this->assertDatabaseHas('payment_transactions', [
            'merchant_txn_no' => $tx->merchant_txn_no,
            'status' => 'SUCCESS',
            'payment_id' => 'PAY9001',
        ]);
        $this->assertDatabaseCount('cash_receipt_details', 1);
        $this->assertDatabaseHas('cash_receipt_details', [
            'asset_number' => $this->assetId,
            'receipt_number' => 'PAY9001',
            'total_paid_amount' => 2222.00,
        ]);
        $this->assertDatabaseHas('ledger', [
            'AssetId' => $this->assetId,
            'Payment' => 2222,
        ]);

        // Forged callback with invalid secureHash MUST NOT overwrite SUCCESS to FAIL
        $forgedCb = $this->post('/api/mmsay/citizen/payment/callback', [
            'merchantTxnNo' => $tx->merchant_txn_no,
            'amount' => '2222.00',
            'status' => 'FAIL',
            'secureHash' => 'invalidhash',
        ]);
        $forgedCb->assertRedirect();
        $this->assertStringContainsString('status=FAIL', $forgedCb->headers->get('Location'));
        $this->assertDatabaseHas('payment_transactions', [
            'merchant_txn_no' => $tx->merchant_txn_no,
            'status' => 'SUCCESS',
        ]);

        // Duplicate webhook (and even delayed REJ webhook) MUST NOT duplicate receipt or flip status
        $whRes = $this->postJson('/api/payment/webhook', $callbackPayload);
        $whRes->assertStatus(200)->assertJson(['status' => 'SUCCESS']);
        $this->assertDatabaseCount('cash_receipt_details', 1);

        $delayedRej = $this->signPhiCommercePayload([
            'merchantTxnNo' => $tx->merchant_txn_no,
            'amount' => '2222.00',
            'status' => 'REJ',
            'responseCode' => 'P0020',
            'respDescription' => 'Timeout',
        ]);
        $rejWh = $this->postJson('/api/payment/webhook', $delayedRej);
        $rejWh->assertStatus(200);
        $this->assertDatabaseHas('payment_transactions', [
            'merchant_txn_no' => $tx->merchant_txn_no,
            'status' => 'SUCCESS',
        ]);
    }

    public function test_reconcile_handles_p0039_and_success_cleanly(): void
    {
        $tx1Id = DB::table('payment_transactions')->insertGetId([
            'user_id' => $this->citizen->id,
            'asset_id' => $this->assetId,
            'merchant_txn_no' => 'MSY26120112000000001',
            'amount' => 2222.00,
            'status' => 'PENDING',
            'created_at' => now()->subMinutes(21),
            'updated_at' => now()->subMinutes(21),
        ]);

        $tx2Id = DB::table('payment_transactions')->insertGetId([
            'user_id' => $this->citizen->id,
            'asset_id' => $this->assetId,
            'merchant_txn_no' => 'MSY26120112000000002',
            'amount' => 2222.00,
            'status' => 'PENDING',
            'created_at' => now()->subMinutes(21),
            'updated_at' => now()->subMinutes(21),
        ]);

        Http::fake([
            '*' => Http::sequence()
                ->push(['responseCode' => 'P0039', 'respDescription' => 'No transaction found'], 200)
                ->push([
                    'responseCode' => '0000',
                    'txnStatus' => 'SUC',
                    'txnResponseCode' => '0000',
                    'txnRespDescription' => 'Transaction successful',
                    'txnID' => 'GW777',
                    'paymentID' => 'PAY777',
                    'paymentMode' => 'NB',
                ], 200),
        ]);

        // P0039 marks transaction FAIL, while Verify remains available for retries until SUCCESS
        $r1 = $this->actingAs($this->citizen)->get("/mmsay/citizen/payment/reconcile/{$tx1Id}");
        $r1->assertRedirect();
        $r1->assertSessionHas('error');
        $this->assertDatabaseHas('payment_transactions', [
            'id' => $tx1Id,
            'status' => 'FAIL',
            'response_code' => 'P0039',
        ]);

        // Verify button stays rendered on payment-status page for FAIL transactions too
        $statusRes = $this->actingAs($this->citizen)->get('/mmsay-payment-status');
        $statusRes->assertOk();
        $statusRes->assertSee(route('citizen.payment.reconcile', $tx1Id));

        // SUC finalizes transaction and creates receipt
        $r2 = $this->actingAs($this->citizen)->get("/mmsay/citizen/payment/reconcile/{$tx2Id}");
        $r2->assertRedirect();
        $r2->assertSessionHas('success');
        $this->assertDatabaseHas('payment_transactions', [
            'id' => $tx2Id,
            'status' => 'SUCCESS',
            'payment_id' => 'PAY777',
        ]);
        $this->assertDatabaseHas('cash_receipt_details', [
            'receipt_number' => 'PAY777',
            'total_paid_amount' => 2222.00,
        ]);
    }

    public function test_callback_without_hash_redirects_to_public_result_and_empty_payment_id_falls_back(): void
    {
        $missingHashRes = $this->post('/api/mmsay/citizen/payment/callback', [
            'merchantTxnNo' => 'MSY26120112000000099',
            'amount' => '2222.00',
        ]);
        $missingHashRes->assertRedirect();
        $this->assertStringContainsString('/mmsay/citizen/payment/result', $missingHashRes->headers->get('Location'));
        $this->assertStringContainsString('status=FAIL', $missingHashRes->headers->get('Location'));

        $txA = DB::table('payment_transactions')->insertGetId([
            'user_id' => $this->citizen->id,
            'asset_id' => $this->assetId,
            'merchant_txn_no' => 'MSY26120112000000011',
            'amount' => 2222.00,
            'status' => 'PENDING',
            'created_at' => now()->subMinutes(21),
            'updated_at' => now()->subMinutes(21),
        ]);

        $txB = DB::table('payment_transactions')->insertGetId([
            'user_id' => $this->citizen->id,
            'asset_id' => $this->assetId,
            'merchant_txn_no' => 'MSY26120112000000012',
            'amount' => 2222.00,
            'status' => 'PENDING',
            'created_at' => now()->subMinutes(21),
            'updated_at' => now()->subMinutes(21),
        ]);

        Http::fake([
            '*' => Http::sequence()
                ->push([
                    'responseCode' => '0000',
                    'txnStatus' => 'SUC',
                    'txnResponseCode' => '',
                    'txnID' => 'GW_EMPTY_1',
                    'paymentID' => '',
                    'paymentMode' => 'UPI',
                ], 200)
                ->push([
                    'responseCode' => '0000',
                    'txnStatus' => 'SUC',
                    'txnResponseCode' => '0000',
                    'txnID' => '',
                    'paymentID' => '',
                    'paymentMode' => 'UPI',
                ], 200),
        ]);

        $this->actingAs($this->citizen)->get("/mmsay/citizen/payment/reconcile/{$txA}")->assertSessionHas('success');
        $this->actingAs($this->citizen)->get("/mmsay/citizen/payment/reconcile/{$txB}")->assertSessionHas('success');

        $this->assertDatabaseHas('cash_receipt_details', ['receipt_number' => 'GW_EMPTY_1']);
        $this->assertDatabaseHas('cash_receipt_details', ['receipt_number' => 'MSY26120112000000012']);
    }

    public function test_payment_status_without_installment_schedule_counts_receipts_and_shows_logs(): void
    {
        DB::table('installment_due')->where('AssetId', $this->assetId)->delete();

        DB::table('cash_receipt_details')->insert([
            'id' => 1,
            'asset_number' => $this->assetId,
            'total_paid_amount' => 5000.00,
            'receipt_number' => 'RCPT-NO-SCHED-1',
            'BranchId' => (int) DB::table('em_offices')->value('BranchId'),
            'DistrictId' => (int) DB::table('districts')->value('DistrictId'),
            'CityId' => 3200,
            'SectorId' => 700,
            'IsActive' => 1,
            'IsDeleted' => 0,
            'created_date' => now(),
            'CreatedBy' => $this->citizen->id,
            'CompanyId' => 544,
        ]);

        DB::table('payment_transactions')->insert([
            'user_id' => $this->citizen->id,
            'asset_id' => $this->assetId,
            'merchant_txn_no' => 'MSY26120112000000055',
            'amount' => 2222.00,
            'status' => 'PENDING',
            'created_at' => now()->subMinutes(5),
            'updated_at' => now()->subMinutes(5),
        ]);

        $res = $this->actingAs($this->citizen)->get('/mmsay-payment-status');
        $res->assertOk();
        $res->assertSee('15,000.00');
        $res->assertSee('85,000.00');
        $res->assertSee('RCPT-NO-SCHED-1');
        $res->assertSee('MSY26120112000000055');
    }

    public function test_pay_submit_caps_max_amount_by_outstanding_when_flat_cost_below_100000(): void
    {
        DB::table('property_auction_detail')
            ->where('AssetId', $this->assetId)
            ->update([
                'FlatCost' => 20000.00,
                'ReceivedAmount' => 10000.00,
                'BalanceAmount' => 10000.00,
            ]);

        $overRes = $this->actingAs($this->citizen)->post('/mmsay/citizen/payment/pay', [
            'asset_id' => $this->assetId,
            'amount_raw' => 15000.00,
        ]);
        $overRes->assertSessionHas('error');
        $this->assertDatabaseCount('payment_transactions', 0);
    }

    public function test_pay_submit_truncates_long_exception_and_allows_partial_payment_without_schedule(): void
    {
        DB::table('installment_due')->where('AssetId', $this->assetId)->delete();

        Http::fake(function () {
            throw new \RuntimeException(str_repeat('X', 400));
        });

        $res = $this->actingAs($this->citizen)->post('/mmsay/citizen/payment/pay', [
            'asset_id' => $this->assetId,
            'amount_raw' => 1000.00,
        ]);
        $res->assertRedirect();
        $res->assertSessionHas('error');

        $tx = DB::table('payment_transactions')->first();
        $this->assertNotNull($tx);
        $this->assertSame('FAIL', $tx->status);
        $this->assertSame('CONNECTION_EXCEPTION', $tx->response_code);
        $this->assertLessThanOrEqual(255, strlen((string) $tx->response_description));
    }

    public function test_pending_gateway_status_does_not_mark_transaction_failed(): void
    {
        $txId = DB::table('payment_transactions')->insertGetId([
            'user_id' => $this->citizen->id,
            'asset_id' => $this->assetId,
            'merchant_txn_no' => 'MSY26120112000000088',
            'amount' => 2222.00,
            'status' => 'PENDING',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $pendingPayload = $this->signPhiCommercePayload([
            'merchantTxnNo' => 'MSY26120112000000088',
            'amount' => '2222.00',
            'status' => 'REQ',
            'responseCode' => 'P0030',
            'respDescription' => 'Awaiting user confirmation',
        ]);

        $cbRes = $this->post('/api/mmsay/citizen/payment/callback', $pendingPayload);
        $cbRes->assertRedirect();
        $this->assertStringContainsString('status=PENDING', $cbRes->headers->get('Location'));

        $whRes = $this->postJson('/api/payment/webhook', $pendingPayload);
        $whRes->assertStatus(200)->assertJson(['status' => 'PENDING']);

        $this->assertDatabaseHas('payment_transactions', [
            'id' => $txId,
            'status' => 'PENDING',
        ]);
    }

    public function test_rej_with_0000_response_code_is_never_marked_success_and_synthetic_webhooks_succeed(): void
    {
        $txId = DB::table('payment_transactions')->insertGetId([
            'user_id' => $this->citizen->id,
            'asset_id' => $this->assetId,
            'merchant_txn_no' => 'MSY26112802203502',
            'amount' => 2222.00,
            'status' => 'PENDING',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // REJ with responseCode=0000 (advice ack) must still mark REJ, never SUCCESS
        $rejWithZeroCode = $this->signPhiCommercePayload([
            'merchantId' => 'T_88882',
            'merchantTxnNo' => 'MSY26112802203502',
            'amount' => '2222.00',
            'status' => 'REJ',
            'responseCode' => '0000',
            'respDescription' => 'Transaction Cancelled/Timeout',
            'txnID' => 'PHI202611280002',
            'paymentID' => 'PAY202611280002',
            'paymentMode' => 'UPI',
        ]);

        $whRes = $this->postJson('/api/payment/webhook', $rejWithZeroCode);
        $whRes->assertStatus(200)->assertJson(['status' => 'SUCCESS']);

        $this->assertDatabaseHas('payment_transactions', [
            'id' => $txId,
            'status' => 'REJ',
        ]);
        $this->assertDatabaseCount('cash_receipt_details', 0);

        // Synthetic S2S webhook ping without prior DB row (gateway UAT verification) returns 200 SUCCESS
        $syntheticSuc = $this->signPhiCommercePayload([
            'merchantId' => 'T_88882',
            'merchantTxnNo' => 'MSY26112802201501',
            'amount' => '100.00',
            'status' => 'SUC',
            'responseCode' => '0000',
            'respDescription' => 'Transaction Successful',
            'txnID' => 'PHI202611280001',
            'paymentID' => 'PAY202611280001',
            'paymentMode' => 'UPI',
        ]);
        $this->postJson('/api/payment/webhook', $syntheticSuc)
            ->assertStatus(200)
            ->assertJson(['status' => 'SUCCESS']);
    }

    public function test_reconcile_empty_amount_falls_back_to_tx_amount_and_result_blocks_spoofed_success(): void
    {
        $txId = DB::table('payment_transactions')->insertGetId([
            'user_id' => $this->citizen->id,
            'asset_id' => $this->assetId,
            'merchant_txn_no' => 'MSY26120112000000077',
            'amount' => 2222.00,
            'status' => 'PENDING',
            'created_at' => now()->subMinutes(21),
            'updated_at' => now()->subMinutes(21),
        ]);

        Http::fake([
            '*' => Http::response([
                'responseCode' => '0000',
                'txnStatus' => 'SUC',
                'txnResponseCode' => '0000',
                'amount' => '',
                'txnID' => 'GW_EMPTY_AMT',
                'paymentID' => 'PAY_EMPTY_AMT',
                'paymentMode' => 'UPI',
            ], 200),
        ]);

        $this->actingAs($this->citizen)->get("/mmsay/citizen/payment/reconcile/{$txId}")
            ->assertSessionHas('success');

        $this->assertDatabaseHas('cash_receipt_details', [
            'receipt_number' => 'PAY_EMPTY_AMT',
            'total_paid_amount' => 2222.00,
        ]);

        // Spoofed SUCCESS query on result page for unknown order must NOT render Payment Successful!
        $spoofRes = $this->get('/mmsay/citizen/payment/result?status=SUCCESS&order_id=UNKNOWN999&amount=99999');
        $spoofRes->assertOk();
        $spoofRes->assertDontSee('Payment Successful!');
    }

    public function test_partial_installment_and_dynamic_last_installment_amounts(): void
    {
        // Pay 1000 towards installment #1 (EMI 2222 -> 1222 remaining)
        DB::table('cash_receipt_details')->insert([
            'id' => 1,
            'asset_number' => $this->assetId,
            'total_paid_amount' => 1000.00,
            'receipt_number' => 'RCPT-PARTIAL-1',
            'BranchId' => (int) DB::table('em_offices')->value('BranchId'),
            'DistrictId' => (int) DB::table('districts')->value('DistrictId'),
            'CityId' => 3200,
            'SectorId' => 700,
            'IsActive' => 1,
            'IsDeleted' => 0,
            'created_date' => now()->subDays(1),
            'CreatedBy' => $this->citizen->id,
            'CompanyId' => 544,
        ]);

        $formRes = $this->actingAs($this->citizen)->get('/mmsay/citizen/payment/pay');
        $formRes->assertOk();
        $formRes->assertSee('1222.00');
    }

    public function test_upcoming_partial_installment_uses_remaining_due(): void
    {
        DB::table('installment_due')
            ->where('AssetId', $this->assetId)
            ->where('InstallmentNumber', 1)
            ->update(['DueDate' => now()->addDays(10)->toDateString()]);

        DB::table('cash_receipt_details')->insert([
            'id' => 1,
            'asset_number' => $this->assetId,
            'total_paid_amount' => 1000.00,
            'receipt_number' => 'RCPT-UPCOMING-PARTIAL',
            'BranchId' => (int) DB::table('em_offices')->value('BranchId'),
            'DistrictId' => (int) DB::table('districts')->value('DistrictId'),
            'CityId' => 3200,
            'SectorId' => 700,
            'IsActive' => 1,
            'IsDeleted' => 0,
            'created_date' => now()->subDays(1),
            'CreatedBy' => $this->citizen->id,
            'CompanyId' => 544,
        ]);

        $formRes = $this->actingAs($this->citizen)->get('/mmsay/citizen/payment/pay');
        $formRes->assertOk();
        $formRes->assertSee('1222.00');
    }

    public function test_rapid_duplicate_submit_and_overpayment_or_amount_mismatch_are_blocked(): void
    {
        Http::fake([
            '*' => Http::response([
                'redirectURI' => 'https://uat.stage.phicommerce.com/pg/redirect',
                'tranCtx' => 'CTX_DUP_1',
            ], 200),
        ]);

        $first = $this->actingAs($this->citizen)->post('/mmsay/citizen/payment/pay', [
            'asset_id' => $this->assetId,
            'amount_raw' => 2222.00,
        ]);
        $first->assertRedirect();

        // Immediate second submit within 15s is blocked
        $second = $this->actingAs($this->citizen)->post('/mmsay/citizen/payment/pay', [
            'asset_id' => $this->assetId,
            'amount_raw' => 2222.00,
        ]);
        $second->assertRedirect();
        $second->assertSessionHas('warning');
        $this->assertDatabaseCount('payment_transactions', 1);

        $tx = DB::table('payment_transactions')->first();

        // Amount mismatch on callback must NOT credit receipt
        $mismatchPayload = $this->signPhiCommercePayload([
            'merchantTxnNo' => $tx->merchant_txn_no,
            'amount' => '2500.00',
            'status' => 'SUC',
            'responseCode' => '0000',
            'txnID' => 'TXN_MISMATCH',
            'paymentID' => 'PAY_MISMATCH',
        ]);
        $cbMismatch = $this->post('/api/mmsay/citizen/payment/callback', $mismatchPayload);
        $cbMismatch->assertRedirect();
        $this->assertDatabaseHas('payment_transactions', [
            'id' => $tx->id,
            'status' => 'FAIL',
            'response_code' => 'AMOUNT_MISMATCH',
        ]);
        $this->assertDatabaseCount('cash_receipt_details', 0);

        // Concurrent/late payment exceeding remaining cap must be blocked
        DB::table('cash_receipt_details')->insert([
            'id' => 1,
            'asset_number' => $this->assetId,
            'total_paid_amount' => 90000.00,
            'receipt_number' => 'RCPT-FULL-90K',
            'BranchId' => (int) DB::table('em_offices')->value('BranchId'),
            'DistrictId' => (int) DB::table('districts')->value('DistrictId'),
            'CityId' => 3200,
            'SectorId' => 700,
            'IsActive' => 1,
            'IsDeleted' => 0,
            'created_date' => now()->subMinute(),
            'CreatedBy' => $this->citizen->id,
            'CompanyId' => 544,
        ]);

        $capTxId = DB::table('payment_transactions')->insertGetId([
            'user_id' => $this->citizen->id,
            'asset_id' => $this->assetId,
            'merchant_txn_no' => 'MSY26120112000000999',
            'amount' => 2222.00,
            'status' => 'PENDING',
            'created_at' => now()->subSeconds(45),
            'updated_at' => now()->subSeconds(45),
        ]);

        $capPayload = $this->signPhiCommercePayload([
            'merchantTxnNo' => 'MSY26120112000000999',
            'amount' => '2222.00',
            'status' => 'SUC',
            'responseCode' => '0000',
            'txnID' => 'TXN_CAP',
            'paymentID' => 'PAY_CAP',
        ]);
        $this->postJson('/api/payment/webhook', $capPayload)->assertStatus(500);
        $this->assertDatabaseHas('payment_transactions', [
            'id' => $capTxId,
            'status' => 'FAIL',
            'response_code' => 'CAP_EXCEEDED',
        ]);
        $this->assertDatabaseCount('cash_receipt_details', 1);
    }

    public function test_reconcile_allows_verification_after_20_minutes_even_on_production_urls(): void
    {
        config([
            'services.phicommerce.mid' => 'PROD_MID',
            'services.phicommerce.secret_key' => 'prod_secret',
            'services.phicommerce.url' => 'https://secure.phicommerce.com/pg/api/v2/initiateSale',
            'services.phicommerce.command_url' => 'https://secure.phicommerce.com/pg/api/command',
        ]);

        $tooSoonId = DB::table('payment_transactions')->insertGetId([
            'user_id' => $this->citizen->id,
            'asset_id' => $this->assetId,
            'merchant_txn_no' => 'MSY26120212000000101',
            'amount' => 2222.00,
            'status' => 'PENDING',
            'created_at' => now()->subMinutes(10),
            'updated_at' => now()->subMinutes(10),
        ]);

        $readyId = DB::table('payment_transactions')->insertGetId([
            'user_id' => $this->citizen->id,
            'asset_id' => $this->assetId,
            'merchant_txn_no' => 'MSY26120212000000102',
            'amount' => 2222.00,
            'status' => 'PENDING',
            'created_at' => now()->subMinutes(21),
            'updated_at' => now()->subMinutes(21),
        ]);

        $tooSoonRejId = DB::table('payment_transactions')->insertGetId([
            'user_id' => $this->citizen->id,
            'asset_id' => $this->assetId,
            'merchant_txn_no' => 'MSY26120212000000103',
            'amount' => 2222.00,
            'status' => 'REJ',
            'created_at' => now()->subMinutes(5),
            'updated_at' => now()->subMinutes(5),
        ]);

        Http::fake([
            '*' => Http::response([
                'responseCode' => '0000',
                'txnStatus' => 'SUC',
                'txnResponseCode' => '0000',
                'txnID' => 'GW_PROD_20M',
                'paymentID' => 'PAY_PROD_20M',
                'paymentMode' => 'UPI',
            ], 200),
        ]);

        // Within 20 minutes: both PENDING and FAIL/REJ are blocked with warning
        $this->actingAs($this->citizen)
            ->get("/mmsay/citizen/payment/reconcile/{$tooSoonId}")
            ->assertRedirect()
            ->assertSessionHas('warning');

        $this->actingAs($this->citizen)
            ->get("/mmsay/citizen/payment/reconcile/{$tooSoonRejId}")
            ->assertRedirect()
            ->assertSessionHas('warning');

        // After 20 minutes: allowed even with production gateway URL
        $this->actingAs($this->citizen)
            ->get("/mmsay/citizen/payment/reconcile/{$readyId}")
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('payment_transactions', [
            'id' => $readyId,
            'status' => 'SUCCESS',
            'payment_id' => 'PAY_PROD_20M',
        ]);
    }

    public function test_status_check_and_callback_handle_000_and_r1000_codes_correctly(): void
    {
        // 1. Callback & Webhook with R1000 must stay PENDING (even without explicit status)
        $txPendingId = DB::table('payment_transactions')->insertGetId([
            'user_id' => $this->citizen->id,
            'asset_id' => $this->assetId,
            'merchant_txn_no' => 'MSY26120214000000201',
            'amount' => 2222.00,
            'status' => 'PENDING',
            'created_at' => now()->subSeconds(45),
            'updated_at' => now()->subSeconds(45),
        ]);

        $r1000Payload = $this->signPhiCommercePayload([
            'merchantTxnNo' => 'MSY26120214000000201',
            'amount' => '2222.00',
            'responseCode' => 'R1000',
            'respDescription' => 'Transaction pending at bank',
        ]);

        $cbPending = $this->post('/api/mmsay/citizen/payment/callback', $r1000Payload);
        $cbPending->assertRedirect();
        $this->assertStringContainsString('status=PENDING', $cbPending->headers->get('Location'));

        $this->postJson('/api/payment/webhook', $r1000Payload)
            ->assertStatus(200)
            ->assertJson(['status' => 'PENDING']);

        $this->assertDatabaseHas('payment_transactions', [
            'id' => $txPendingId,
            'status' => 'PENDING',
        ]);

        // 2. Status Check: responseCode=000 with txnResponseCode=R1000 stays PENDING (within 20m);
        //    responseCode=000 with txnResponseCode=000 marks SUCCESS (after 20m verify)
        Http::fake([
            '*' => Http::sequence()
                ->push([
                    'responseCode' => '000',
                    'txnStatus' => 'REQ',
                    'txnResponseCode' => 'R1000',
                    'respDescription' => 'API request succeeded',
                    'txnRespDescription' => 'Pending at issuer',
                ], 200)
                ->push([
                    'responseCode' => '000',
                    'txnStatus' => 'SUC',
                    'txnResponseCode' => '000',
                    'txnID' => 'GW_000_SUC',
                    'paymentID' => 'PAY_000_SUC',
                    'paymentMode' => 'UPI',
                ], 200),
        ]);

        $txRow = DB::table('payment_transactions')->where('id', $txPendingId)->first();
        $pendingOutcome = app(\App\Http\Controllers\PaymentController::class)->reconcilePendingTransaction($txRow, true);
        $this->assertSame('PENDING', $pendingOutcome['status']);

        $this->assertDatabaseHas('payment_transactions', [
            'id' => $txPendingId,
            'status' => 'PENDING',
        ]);

        DB::table('payment_transactions')
            ->where('id', $txPendingId)
            ->update(['created_at' => now()->subMinutes(21)]);

        $this->actingAs($this->citizen)
            ->get("/mmsay/citizen/payment/reconcile/{$txPendingId}")
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('payment_transactions', [
            'id' => $txPendingId,
            'status' => 'SUCCESS',
            'payment_id' => 'PAY_000_SUC',
        ]);
        $this->assertDatabaseHas('cash_receipt_details', [
            'receipt_number' => 'PAY_000_SUC',
            'total_paid_amount' => 2222.00,
        ]);

        // 3. Callback/Webhook with responseCode=000 (without status field) marks SUCCESS
        $txCb000Id = DB::table('payment_transactions')->insertGetId([
            'user_id' => $this->citizen->id,
            'asset_id' => $this->assetId,
            'merchant_txn_no' => 'MSY26120214000000202',
            'amount' => 2222.00,
            'status' => 'PENDING',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $cb000Payload = $this->signPhiCommercePayload([
            'merchantTxnNo' => 'MSY26120214000000202',
            'amount' => '2222.00',
            'responseCode' => '000',
            'txnID' => 'GW_CB_000',
            'paymentID' => 'PAY_CB_000',
            'paymentMode' => 'NB',
        ]);

        $cb000 = $this->post('/api/mmsay/citizen/payment/callback', $cb000Payload);
        $cb000->assertRedirect();
        $this->assertStringContainsString('status=SUCCESS', $cb000->headers->get('Location'));

        $this->assertDatabaseHas('payment_transactions', [
            'id' => $txCb000Id,
            'status' => 'SUCCESS',
            'payment_id' => 'PAY_CB_000',
        ]);
    }

    public function test_new_payment_is_blocked_while_pending_transaction_exists_until_verified_as_failed(): void
    {
        $pendingId = DB::table('payment_transactions')->insertGetId([
            'user_id' => $this->citizen->id,
            'asset_id' => $this->assetId,
            'merchant_txn_no' => 'MSY26120216000000301',
            'amount' => 2222.00,
            'status' => 'PENDING',
            'created_at' => now()->subMinutes(21),
            'updated_at' => now()->subMinutes(21),
        ]);

        // Status page hides Pay Now and displays clear verification notice
        $statusRes = $this->actingAs($this->citizen)->get('/mmsay-payment-status');
        $statusRes->assertOk();
        $statusRes->assertSee('Pending Payment Verification Required');
        $statusRes->assertDontSee('Pay Now');

        // Direct pay form and pay submit are both blocked with warning
        $this->actingAs($this->citizen)
            ->get('/mmsay/citizen/payment/pay')
            ->assertRedirect(route('citizen.payment-status'))
            ->assertSessionHas('warning');

        $this->actingAs($this->citizen)
            ->post('/mmsay/citizen/payment/pay', [
                'asset_id' => $this->assetId,
                'amount_raw' => 2222.00,
            ])
            ->assertRedirect(route('citizen.payment-status'))
            ->assertSessionHas('warning');

        $this->assertDatabaseCount('payment_transactions', 1);

        // Once Verify confirms bank did not receive money (R1000 after 20 minutes), new payment is allowed
        Http::fake([
            '*' => Http::sequence()
                ->push([
                    'responseCode' => '000',
                    'txnStatus' => 'REQ',
                    'txnResponseCode' => 'R1000',
                    'txnRespDescription' => 'Pending at bank',
                ], 200)
                ->push([
                    'redirectURI' => 'https://uat.stage.phicommerce.com/pg/redirect',
                    'tranCtx' => 'CTX_AFTER_FAIL',
                ], 200),
        ]);

        $this->actingAs($this->citizen)
            ->get("/mmsay/citizen/payment/reconcile/{$pendingId}")
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('payment_transactions', [
            'id' => $pendingId,
            'status' => 'FAIL',
        ]);

        $this->actingAs($this->citizen)
            ->get('/mmsay/citizen/payment/pay')
            ->assertOk();

        $this->actingAs($this->citizen)
            ->post('/mmsay/citizen/payment/pay', [
                'asset_id' => $this->assetId,
                'amount_raw' => 2222.00,
            ])
            ->assertRedirect('https://uat.stage.phicommerce.com/pg/redirect?tranCtx=CTX_AFTER_FAIL');

        $this->assertDatabaseCount('payment_transactions', 2);
    }

    public function test_fractional_payment_preserves_paise_in_ledger_and_logs_critical_when_ledger_missing(): void
    {
        DB::table('installment_due')
            ->where('AssetId', $this->assetId)
            ->where('InstallmentNumber', 1)
            ->update(['DueAmount' => 2222.22]);

        $txFracId = DB::table('payment_transactions')->insertGetId([
            'user_id' => $this->citizen->id,
            'asset_id' => $this->assetId,
            'merchant_txn_no' => 'MSY26122218000000001',
            'amount' => 2222.22,
            'status' => 'PENDING',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $fracPayload = $this->signPhiCommercePayload([
            'merchantTxnNo' => 'MSY26122218000000001',
            'amount' => '2222.22',
            'status' => 'SUC',
            'responseCode' => '0000',
            'txnID' => 'TXN_FRAC_1',
            'paymentID' => 'PAY_FRAC_1',
            'paymentMode' => 'UPI',
        ]);

        $this->postJson('/api/payment/webhook', $fracPayload)
            ->assertStatus(200)
            ->assertJson(['status' => 'SUCCESS']);

        $this->assertDatabaseHas('cash_receipt_details', [
            'receipt_number' => 'PAY_FRAC_1',
            'total_paid_amount' => 2222.22,
        ]);

        $ledgerRow = DB::table('ledger')->where('AssetId', $this->assetId)->first();
        $this->assertNotNull($ledgerRow);
        $this->assertEqualsWithDelta(2222.22, (float) $ledgerRow->Payment, 0.001);
        $this->assertEqualsWithDelta(2222.22, (float) $ledgerRow->CalculatedAmount, 0.001);
        $this->assertEqualsWithDelta(0.0, (float) $ledgerRow->RemainingBalance, 0.001);

        // When both ledger and installment_due are missing, receipt is still saved and critical log is written
        DB::table('ledger')->where('AssetId', $this->assetId)->delete();
        DB::table('installment_due')->where('AssetId', $this->assetId)->delete();

        \Illuminate\Support\Facades\Log::shouldReceive('info')->zeroOrMoreTimes();
        \Illuminate\Support\Facades\Log::shouldReceive('warning')->zeroOrMoreTimes();
        \Illuminate\Support\Facades\Log::shouldReceive('critical')
            ->once()
            ->withArgs(function (string $message, array $context) {
                return str_contains($message, 'ledger was not updated')
                    && ($context['receipt_no'] ?? null) === 'PAY_MISS_LEDGER';
            });

        DB::table('payment_transactions')->insert([
            'user_id' => $this->citizen->id,
            'asset_id' => $this->assetId,
            'merchant_txn_no' => 'MSY26122218000000002',
            'amount' => 500.00,
            'status' => 'PENDING',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $missPayload = $this->signPhiCommercePayload([
            'merchantTxnNo' => 'MSY26122218000000002',
            'amount' => '500.00',
            'status' => 'SUC',
            'responseCode' => '0000',
            'txnID' => 'TXN_MISS_LEDGER',
            'paymentID' => 'PAY_MISS_LEDGER',
            'paymentMode' => 'UPI',
        ]);

        $this->postJson('/api/payment/webhook', $missPayload)
            ->assertStatus(200)
            ->assertJson(['status' => 'SUCCESS']);

        $this->assertDatabaseHas('cash_receipt_details', [
            'receipt_number' => 'PAY_MISS_LEDGER',
            'total_paid_amount' => 500.00,
        ]);
    }

    public function test_future_partial_installment_is_not_counted_as_overdue_and_emi_mismatch_is_avoided(): void
    {
        DB::table('installment_due')
            ->where('AssetId', $this->assetId)
            ->where('InstallmentNumber', 1)
            ->update([
                'DueDate' => now()->addDays(10)->toDateString(),
                'DueAmount' => 2222.22,
                'EMIAmount' => 2222,
            ]);

        DB::table('installment_due')
            ->where('AssetId', $this->assetId)
            ->where('InstallmentNumber', 2)
            ->update([
                'DueDate' => now()->addDays(40)->toDateString(),
                'DueAmount' => 2222.22,
                'EMIAmount' => 2222,
            ]);

        // Unpaid installment with DueAmount=2222.22 and EMIAmount=2222 should suggest clean 2222.00
        $unpaidForm = $this->actingAs($this->citizen)->get('/mmsay/citizen/payment/pay');
        $unpaidForm->assertOk();
        $unpaidForm->assertSee('value="2222.00"', false);

        // Advance of 0.22 on a future installment must stay in BALANCE (not OVERDUE)
        DB::table('cash_receipt_details')->insert([
            'id' => 1,
            'asset_number' => $this->assetId,
            'total_paid_amount' => 0.22,
            'receipt_number' => 'RCPT-ADV-22P',
            'BranchId' => (int) DB::table('em_offices')->value('BranchId'),
            'DistrictId' => (int) DB::table('districts')->value('DistrictId'),
            'CityId' => 3200,
            'SectorId' => 700,
            'IsActive' => 1,
            'IsDeleted' => 0,
            'created_date' => now()->subDay(),
            'CreatedBy' => $this->citizen->id,
            'CompanyId' => 544,
        ]);

        $statusRes = $this->actingAs($this->citizen)->get('/mmsay-payment-status');
        $statusRes->assertOk();
        $statusRes->assertViewHas('installmentStats', function (array $stats) {
            return $stats['total'] === 2
                && $stats['paid'] === 0
                && $stats['overdue'] === 0
                && $stats['upcoming'] === 2;
        });

        // Pay page should now ask exact 2221.78 (2222.00 - 0.22) so no leftover paise remain
        $partialForm = $this->actingAs($this->citizen)->get('/mmsay/citizen/payment/pay');
        $partialForm->assertOk();
        $partialForm->assertSee('value="2221.78"', false);

        // Past-due partial installment MUST still count as OVERDUE
        DB::table('installment_due')
            ->where('AssetId', $this->assetId)
            ->where('InstallmentNumber', 1)
            ->update(['DueDate' => now()->subDays(5)->toDateString()]);

        $overdueStatusRes = $this->actingAs($this->citizen)->get('/mmsay-payment-status');
        $overdueStatusRes->assertOk();
        $overdueStatusRes->assertViewHas('installmentStats', function (array $stats) {
            return $stats['overdue'] === 1 && $stats['upcoming'] === 1;
        });
    }
}
