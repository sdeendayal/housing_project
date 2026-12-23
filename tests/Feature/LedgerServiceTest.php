<?php

namespace Tests\Feature;

use App\Services\LedgerService;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class LedgerServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow(Carbon::create(2026, 12, 15, 0, 0, 0, 'Asia/Kolkata'));

        Schema::dropIfExists('ledger');
        Schema::dropIfExists('installment_due');
        Schema::dropIfExists('property_auction_detail');

        Schema::create('property_auction_detail', function (Blueprint $table) {
            $table->integer('PropertyAuctionId')->primary();
            $table->integer('AssetId');
            $table->integer('CompanyId')->default(1);
            $table->decimal('FlatCost', 15, 2)->default(100000);
            $table->decimal('ReceivedAmount', 15, 2)->default(0);
            $table->boolean('IsActive')->default(1);
            $table->boolean('IsDeleted')->default(0);
        });

        Schema::create('installment_due', function (Blueprint $table) {
            $table->integer('DueInstallmentId')->primary();
            $table->integer('PropertyAuctionId');
            $table->integer('AssetId');
            $table->integer('InstallmentNumber');
            $table->date('DueDate');
            $table->integer('EMIAmount')->default(0);
            $table->integer('PrincipleAmount')->default(0);
            $table->integer('InterestAmount')->default(0);
            $table->integer('GSTAmount')->default(0);
            $table->integer('InsuranceAmout')->default(0);
            $table->decimal('DueAmount', 15, 2)->default(0);
            $table->integer('CompanyId')->default(1);
            $table->boolean('IsDeleted')->default(0);
            $table->boolean('IsActive')->default(1);
        });

        Schema::create('ledger', function (Blueprint $table) {
            $table->integer('Id')->primary();
            $table->integer('InstallmentNumber');
            $table->date('DueDate');
            $table->integer('PrincipalAmount')->default(0);
            $table->integer('InterestAmount')->default(0);
            $table->integer('GSTAmount')->default(0);
            $table->integer('InsuranceAmount')->default(0);
            $table->integer('EMIAmount')->default(0);
            $table->decimal('CalculatedAmount', 15, 2)->default(0);
            $table->decimal('Payment', 15, 2)->default(0);
            $table->decimal('RemainingBalance', 15, 2)->default(0);
            $table->decimal('Payable_amount', 15, 2)->default(0);
            $table->decimal('balance_amount', 15, 2)->default(0);
            $table->integer('CompanyId')->default(1);
            $table->boolean('Is_Active')->default(1);
            $table->boolean('Is_Deleted')->default(0);
            $table->integer('CreatedBy')->nullable();
            $table->dateTime('CreateDate')->nullable();
            $table->integer('AssetId');
        });
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_does_not_repeat_last_installment_past_month_36_when_unpaid(): void
    {
        DB::table('property_auction_detail')->insert([
            'PropertyAuctionId' => 1,
            'AssetId' => 101,
            'CompanyId' => 1,
            'FlatCost' => 100000,
            'ReceivedAmount' => 0,
            'IsActive' => 1,
            'IsDeleted' => 0,
        ]);

        // Schedule ends at installment 36 (no row 37)
        DB::table('installment_due')->insert([
            'DueInstallmentId' => 36,
            'PropertyAuctionId' => 1,
            'AssetId' => 101,
            'InstallmentNumber' => 36,
            'DueDate' => '2026-11-01',
            'EMIAmount' => 3000,
            'PrincipleAmount' => 2800,
            'InterestAmount' => 150,
            'GSTAmount' => 50,
            'InsuranceAmout' => 0,
            'DueAmount' => 3000.00,
            'CompanyId' => 1,
            'IsDeleted' => 0,
            'IsActive' => 1,
        ]);

        // User paid 99,500 out of 100,000 -> only 500 remains pending on row 36
        DB::table('ledger')->insert([
            'Id' => 36,
            'InstallmentNumber' => 36,
            'DueDate' => '2026-11-01',
            'CalculatedAmount' => 3000.00,
            'Payment' => 99500.00,
            'RemainingBalance' => 500.00,
            'Payable_amount' => 500.00,
            'balance_amount' => 500.00,
            'CompanyId' => 1,
            'AssetId' => 101,
            'Is_Active' => 1,
            'Is_Deleted' => 0,
        ]);

        $created = LedgerService::generateDueEntries();

        $this->assertSame(0, $created);
        $this->assertSame(1, DB::table('ledger')->where('AssetId', 101)->count());
        $this->assertEquals(500.00, (float) DB::table('ledger')->where('Id', 36)->value('RemainingBalance'));
    }

    public function test_generates_scheduled_installment_once_and_accumulates_balance(): void
    {
        DB::table('property_auction_detail')->insert([
            'PropertyAuctionId' => 2,
            'AssetId' => 202,
            'CompanyId' => 1,
            'FlatCost' => 100000,
            'ReceivedAmount' => 10000,
            'IsActive' => 1,
            'IsDeleted' => 0,
        ]);

        DB::table('installment_due')->insert([
            'DueInstallmentId' => 2,
            'PropertyAuctionId' => 2,
            'AssetId' => 202,
            'InstallmentNumber' => 2,
            'DueDate' => '2026-12-01',
            'EMIAmount' => 2500,
            'PrincipleAmount' => 2400,
            'InterestAmount' => 100,
            'GSTAmount' => 0,
            'InsuranceAmout' => 0,
            'DueAmount' => 2500.50,
            'CompanyId' => 1,
            'IsDeleted' => 0,
            'IsActive' => 1,
        ]);

        DB::table('ledger')->insert([
            'Id' => 1,
            'InstallmentNumber' => 1,
            'DueDate' => '2026-11-01',
            'CalculatedAmount' => 2500.00,
            'Payment' => 2000.00,
            'RemainingBalance' => 500.00,
            'Payable_amount' => 500.00,
            'balance_amount' => 500.00,
            'CompanyId' => 1,
            'AssetId' => 202,
            'Is_Active' => 1,
            'Is_Deleted' => 0,
        ]);

        $this->assertSame(1, LedgerService::generateDueEntries());
        // Running again in the same month must not duplicate
        $this->assertSame(0, LedgerService::generateDueEntries());

        $row2 = DB::table('ledger')->where('AssetId', 202)->where('InstallmentNumber', 2)->first();
        $this->assertNotNull($row2);
        $this->assertSame('2026-12-01', $row2->DueDate);
        $this->assertEquals(2500.50, (float) $row2->CalculatedAmount);
        $this->assertEquals(3000.50, (float) $row2->RemainingBalance);
        $this->assertEquals(3000.50, (float) $row2->Payable_amount);
        $this->assertEquals(3000.50, (float) $row2->balance_amount);
    }

    public function test_explicit_installment_37_runs_only_when_unpaid(): void
    {
        DB::table('property_auction_detail')->insert([
            [
                'PropertyAuctionId' => 3,
                'AssetId' => 303,
                'CompanyId' => 1,
                'FlatCost' => 100000,
                'ReceivedAmount' => 0,
                'IsActive' => 1,
                'IsDeleted' => 0,
            ],
            [
                'PropertyAuctionId' => 4,
                'AssetId' => 404,
                'CompanyId' => 1,
                'FlatCost' => 100000,
                'ReceivedAmount' => 0,
                'IsActive' => 1,
                'IsDeleted' => 0,
            ],
        ]);

        foreach ([303 => 3, 404 => 4] as $assetId => $auctionId) {
            DB::table('installment_due')->insert([
                'DueInstallmentId' => $assetId,
                'PropertyAuctionId' => $auctionId,
                'AssetId' => $assetId,
                'InstallmentNumber' => 37,
                'DueDate' => '2026-12-01',
                'EMIAmount' => 1000,
                'PrincipleAmount' => 1000,
                'InterestAmount' => 0,
                'GSTAmount' => 0,
                'InsuranceAmout' => 0,
                'DueAmount' => 1000.00,
                'CompanyId' => 1,
                'IsDeleted' => 0,
                'IsActive' => 1,
            ]);
        }

        // Asset 303: unpaid (99000 < 100000) -> explicit row 37 should be created
        DB::table('ledger')->insert([
            'Id' => 1,
            'InstallmentNumber' => 36,
            'DueDate' => '2026-11-01',
            'CalculatedAmount' => 1000.00,
            'Payment' => 99000.00,
            'RemainingBalance' => 1000.00,
            'Payable_amount' => 1000.00,
            'balance_amount' => 1000.00,
            'CompanyId' => 1,
            'AssetId' => 303,
            'Is_Active' => 1,
            'Is_Deleted' => 0,
        ]);

        // Asset 404: fully paid (100000 >= 100000) -> skip row 37
        DB::table('ledger')->insert([
            'Id' => 2,
            'InstallmentNumber' => 36,
            'DueDate' => '2026-11-01',
            'CalculatedAmount' => 1000.00,
            'Payment' => 100000.00,
            'RemainingBalance' => 0.00,
            'Payable_amount' => 0.00,
            'balance_amount' => 0.00,
            'CompanyId' => 1,
            'AssetId' => 404,
            'Is_Active' => 1,
            'Is_Deleted' => 0,
        ]);

        $this->assertSame(1, LedgerService::generateDueEntries());
        $this->assertTrue(DB::table('ledger')->where('AssetId', 303)->where('InstallmentNumber', 37)->exists());
        $this->assertFalse(DB::table('ledger')->where('AssetId', 404)->where('InstallmentNumber', 37)->exists());
    }

    public function test_skips_when_current_month_entry_already_exists_on_the_10th(): void
    {
        DB::table('property_auction_detail')->insert([
            'PropertyAuctionId' => 5,
            'AssetId' => 505,
            'CompanyId' => 1,
            'FlatCost' => 100000,
            'ReceivedAmount' => 0,
            'IsActive' => 1,
            'IsDeleted' => 0,
        ]);

        // Installment 28 exists in schedule, but installment 27 is already billed on 2026-12-10
        DB::table('installment_due')->insert([
            'DueInstallmentId' => 28,
            'PropertyAuctionId' => 5,
            'AssetId' => 505,
            'InstallmentNumber' => 28,
            'DueDate' => '2027-01-10',
            'EMIAmount' => 3000,
            'PrincipleAmount' => 2800,
            'InterestAmount' => 150,
            'GSTAmount' => 50,
            'InsuranceAmout' => 0,
            'DueAmount' => 3000.00,
            'CompanyId' => 1,
            'IsDeleted' => 0,
            'IsActive' => 1,
        ]);

        DB::table('ledger')->insert([
            'Id' => 27,
            'InstallmentNumber' => 27,
            'DueDate' => '2026-12-10',
            'CalculatedAmount' => 3000.00,
            'Payment' => 0.00,
            'RemainingBalance' => 3000.00,
            'Payable_amount' => 3000.00,
            'balance_amount' => 3000.00,
            'CompanyId' => 1,
            'AssetId' => 505,
            'Is_Active' => 1,
            'Is_Deleted' => 0,
        ]);

        $this->assertSame(0, LedgerService::generateDueEntries());
        $this->assertSame(1, DB::table('ledger')->where('AssetId', 505)->count());
    }
}
