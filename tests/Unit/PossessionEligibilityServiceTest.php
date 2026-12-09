<?php

namespace Tests\Unit;

use App\Services\PossessionEligibilityService;
use Carbon\Carbon;
use PHPUnit\Framework\TestCase;

class PossessionEligibilityServiceTest extends TestCase
{
    public function test_elapsed_months_counts_from_october_2024_to_previous_month(): void
    {
        $this->assertSame(0, PossessionEligibilityService::elapsedMonths(Carbon::create(2024, 10, 15)));
        $this->assertSame(1, PossessionEligibilityService::elapsedMonths(Carbon::create(2024, 11, 1)));
        $this->assertSame(18, PossessionEligibilityService::elapsedMonths(Carbon::create(2026, 4, 10)));
        $this->assertSame(26, PossessionEligibilityService::elapsedMonths(Carbon::create(2026, 12, 9)));
    }

    public function test_base_required_amount_adds_20k_initial_deposit_and_installments(): void
    {
        $this->assertSame(20000.0, PossessionEligibilityService::baseRequiredAmount(Carbon::create(2024, 10, 15)));
        $this->assertSame(22222.0, PossessionEligibilityService::baseRequiredAmount(Carbon::create(2024, 11, 5)));
        $this->assertSame(77772.0, PossessionEligibilityService::baseRequiredAmount(Carbon::create(2026, 12, 9)));
    }

    public function test_required_amount_caps_at_flat_cost_when_positive(): void
    {
        $dec2026 = Carbon::create(2026, 12, 9);
        $future2029 = Carbon::create(2029, 1, 10);

        $this->assertSame(77772.0, PossessionEligibilityService::requiredAmountForFlatCost(100000.0, $dec2026));
        $this->assertSame(100000.0, PossessionEligibilityService::requiredAmountForFlatCost(100000.0, $future2029));
        $this->assertSame(77772.0, PossessionEligibilityService::requiredAmountForFlatCost(0.0, $dec2026));
    }

    public function test_is_eligible_checks_total_paid_without_separate_20k_gate(): void
    {
        $dec2026 = Carbon::create(2026, 12, 9);

        // Exact ₹77,772 total paid is eligible
        $this->assertTrue(PossessionEligibilityService::isEligible(77772.0, 100000.0, $dec2026));
        // Overpaid is eligible
        $this->assertTrue(PossessionEligibilityService::isEligible(80000.0, 100000.0, $dec2026));
        // Below ₹77,772 is NOT eligible
        $this->assertFalse(PossessionEligibilityService::isEligible(60000.0, 100000.0, $dec2026));
        $this->assertFalse(PossessionEligibilityService::isEligible(77771.99, 100000.0, $dec2026));
    }

    public function test_sql_helpers_check_total_threshold_without_separate_20k_gate(): void
    {
        $dec2026 = Carbon::create(2026, 12, 9);

        $eligibleSql = PossessionEligibilityService::eligibleSql('total_received', 'pad.FlatCost', $dec2026);
        $notEligibleSql = PossessionEligibilityService::notEligibleSql('total_received', 'pad.FlatCost', $dec2026);
        $shortfallSql = PossessionEligibilityService::shortfallSql('total_received', 'pad.FlatCost', $dec2026);

        $this->assertStringNotContainsString('>= 20000', $eligibleSql);
        $this->assertStringContainsString('77772', $eligibleSql);
        $this->assertStringNotContainsString('< 20000', $notEligibleSql);
        $this->assertStringContainsString('77772', $notEligibleSql);
        $this->assertStringContainsString('77772', $shortfallSql);
        $this->assertStringNotContainsString('20000 -', $shortfallSql);
    }
}
