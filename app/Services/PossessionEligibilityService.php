<?php

namespace App\Services;

use Carbon\Carbon;
use Carbon\CarbonInterface;

class PossessionEligibilityService
{
    public const START_YEAR = 2024;
    public const START_MONTH = 10;
    public const INITIAL_DEPOSIT_AMOUNT = 20000;
    public const MONTHLY_INSTALLMENT_AMOUNT = 2222;

    /**
     * Phase-wise eligibility rules (SINGLE SOURCE OF TRUTH).
     *
     * Because all Web, Mobile API, Citizen, and Cron callers already pass `ppp.phase`,
     * in the future you only need to edit/uncomment rules in THIS file:
     * - Monthly rule: ['type' => 'monthly', 'start_year' => YYYY, 'start_month' => M, 'initial_deposit' => X, 'monthly_amount' => Y]
     * - Fixed rule:   ['type' => 'fixed', 'fixed_amount' => Z]
     */
    public const PHASE_RULES = [
        1 => [
            'type' => 'monthly',
            'start_year' => self::START_YEAR,
            'start_month' => self::START_MONTH,
            'initial_deposit' => self::INITIAL_DEPOSIT_AMOUNT,
            'monthly_amount' => self::MONTHLY_INSTALLMENT_AMOUNT,
        ],
        // Uncomment and set exact rule when Phase 2 starts:
        // 2 => [
        //     'type' => 'fixed',
        //     'fixed_amount' => 50000,
        //     // OR use monthly formula instead:
        //     // 'type' => 'monthly',
        //     // 'start_year' => 2026,
        //     // 'start_month' => 1,
        //     // 'initial_deposit' => 20000,
        //     // 'monthly_amount' => 2222,
        // ],
        // Uncomment and set exact rule when Phase 3 starts:
        // 3 => [
        //     'type' => 'fixed',
        //     'fixed_amount' => 50000,
        // ],
    ];

    /**
     * Resolve eligibility rule configuration for a given phase (defaults to Phase 1).
     */
    public static function resolveRule(int|string|null $phase = 1): array
    {
        $phaseKey = is_numeric($phase) ? (int) $phase : 1;

        return self::PHASE_RULES[$phaseKey] ?? self::PHASE_RULES[1];
    }

    /**
     * Count completed installment months from the phase start month through the previous month.
     * Returns 0 for fixed-amount phases.
     */
    public static function elapsedMonths(?CarbonInterface $asOf = null, int|string|null $phase = 1): int
    {
        $rule = self::resolveRule($phase);
        if (($rule['type'] ?? 'monthly') === 'fixed') {
            return 0;
        }

        $cutoffMonth = ($asOf ? Carbon::instance($asOf) : now())
            ->copy()
            ->startOfMonth()
            ->subMonth();

        $months = (($cutoffMonth->year - $rule['start_year']) * 12)
            + ($cutoffMonth->month - $rule['start_month'])
            + 1;

        return max(0, $months);
    }

    /**
     * Calculate required installment amount: elapsed months * monthly installment amount.
     * Returns 0 for fixed-amount phases.
     */
    public static function installmentRequiredAmount(?CarbonInterface $asOf = null, int|string|null $phase = 1): float
    {
        $rule = self::resolveRule($phase);
        if (($rule['type'] ?? 'monthly') === 'fixed') {
            return 0.0;
        }

        return (float) (self::elapsedMonths($asOf, $phase) * $rule['monthly_amount']);
    }

    /**
     * Calculate base required total for the given phase.
     * - Monthly phase (Phase 1): initial deposit + (elapsed months * monthly installment amount).
     * - Fixed phase: fixed_amount.
     */
    public static function baseRequiredAmount(?CarbonInterface $asOf = null, int|string|null $phase = 1): float
    {
        $rule = self::resolveRule($phase);
        if (($rule['type'] ?? 'monthly') === 'fixed') {
            return (float) ($rule['fixed_amount'] ?? 0);
        }

        return (float) ($rule['initial_deposit'] + self::installmentRequiredAmount($asOf, $phase));
    }

    /**
     * Highest base required amount across all active phases (safe upper bound for SQL pre-filtering).
     */
    public static function maxBaseRequiredAmount(?CarbonInterface $asOf = null): float
    {
        $max = 0.0;
        foreach (array_keys(self::PHASE_RULES) as $phaseKey) {
            $amount = self::baseRequiredAmount($asOf, $phaseKey);
            if ($amount > $max) {
                $max = $amount;
            }
        }

        return $max;
    }

    /**
     * Calculate required total capped by FlatCost when FlatCost > 0.
     */
    public static function requiredAmountForFlatCost(
        ?float $flatCost = null,
        ?CarbonInterface $asOf = null,
        int|string|null $phase = 1
    ): float {
        $base = self::baseRequiredAmount($asOf, $phase);

        if ($flatCost !== null && $flatCost > 0) {
            return min($base, $flatCost);
        }

        return $base;
    }

    /**
     * Determine whether total paid (initial deposit + installments) satisfies eligibility.
     */
    public static function isEligible(
        float $totalPaid,
        ?float $flatCost = null,
        ?CarbonInterface $asOf = null,
        int|string|null $phase = 1
    ): bool {
        return $totalPaid >= self::requiredAmountForFlatCost($flatCost, $asOf, $phase);
    }

    /**
     * Cross-DB SQL expression for the required total eligibility threshold.
     * Supports phase-wise thresholds when `$phaseExpr` is provided and multiple phases are active.
     */
    public static function thresholdSql(
        string $flatCostExpr = 'pad.FlatCost',
        ?CarbonInterface $asOf = null,
        ?string $phaseExpr = null
    ): string {
        if ($phaseExpr !== null && count(self::PHASE_RULES) > 1) {
            $defaultBase = (int) self::baseRequiredAmount($asOf, 1);
            $branches = [];
            foreach (array_keys(self::PHASE_RULES) as $phaseKey) {
                $phaseBase = (int) self::baseRequiredAmount($asOf, $phaseKey);
                $branches[] = "WHEN {$phaseKey} THEN {$phaseBase}";
            }
            $baseExpr = "(CASE COALESCE({$phaseExpr}, 1) " . implode(' ', $branches) . " ELSE {$defaultBase} END)";

            return "CASE WHEN COALESCE({$flatCostExpr}, 0) > 0 AND COALESCE({$flatCostExpr}, 0) < {$baseExpr} THEN COALESCE({$flatCostExpr}, 0) ELSE {$baseExpr} END";
        }

        $base = (int) self::baseRequiredAmount($asOf, 1);

        return "CASE WHEN COALESCE({$flatCostExpr}, 0) > 0 AND COALESCE({$flatCostExpr}, 0) < {$base} THEN COALESCE({$flatCostExpr}, 0) ELSE {$base} END";
    }

    /**
     * SQL predicate checking total paid >= phase threshold, capped by FlatCost.
     */
    public static function eligibleSql(
        string $totalReceivedExpr = 'total_received',
        string $flatCostExpr = 'pad.FlatCost',
        ?CarbonInterface $asOf = null,
        ?string $phaseExpr = null
    ): string {
        $thresholdSql = self::thresholdSql($flatCostExpr, $asOf, $phaseExpr);

        return "(({$totalReceivedExpr}) >= ({$thresholdSql}))";
    }

    /**
     * Inverse SQL predicate for not-eligible candidates.
     */
    public static function notEligibleSql(
        string $totalReceivedExpr = 'total_received',
        string $flatCostExpr = 'pad.FlatCost',
        ?CarbonInterface $asOf = null,
        ?string $phaseExpr = null
    ): string {
        $thresholdSql = self::thresholdSql($flatCostExpr, $asOf, $phaseExpr);

        return "(({$totalReceivedExpr}) < ({$thresholdSql}))";
    }

    /**
     * SQL expression for remaining amount required to reach eligibility.
     */
    public static function shortfallSql(
        string $totalReceivedExpr = 'total_received',
        string $flatCostExpr = 'pad.FlatCost',
        ?CarbonInterface $asOf = null,
        ?string $phaseExpr = null
    ): string {
        $thresholdSql = self::thresholdSql($flatCostExpr, $asOf, $phaseExpr);

        return "GREATEST(({$thresholdSql}) - ({$totalReceivedExpr}), 0)";
    }

    /**
     * Formatted label for the latest completed month included in the calculation.
     */
    public static function cutoffMonthLabel(?CarbonInterface $asOf = null): string
    {
        $cutoffMonth = ($asOf ? Carbon::instance($asOf) : now())
            ->copy()
            ->startOfMonth()
            ->subMonth();

        return $cutoffMonth->format('M Y');
    }

    /**
     * Return summary metadata for views and API responses.
     *
     * @return array{
     *     initial_deposit: int,
     *     installment_required: float,
     *     months: int,
     *     monthly_amount: int,
     *     required_amount: float,
     *     formatted_amount: string,
     *     cutoff_label: string
     * }
     */
    public static function summary(?CarbonInterface $asOf = null, int|string|null $phase = 1): array
    {
        $rule = self::resolveRule($phase);
        $months = self::elapsedMonths($asOf, $phase);
        $installmentRequired = self::installmentRequiredAmount($asOf, $phase);
        $requiredAmount = self::baseRequiredAmount($asOf, $phase);

        return [
            'initial_deposit' => (int) ($rule['initial_deposit'] ?? 0),
            'installment_required' => $installmentRequired,
            'months' => $months,
            'monthly_amount' => (int) ($rule['monthly_amount'] ?? 0),
            'required_amount' => $requiredAmount,
            'formatted_amount' => '₹' . number_format($requiredAmount),
            'cutoff_label' => self::cutoffMonthLabel($asOf),
        ];
    }
}
