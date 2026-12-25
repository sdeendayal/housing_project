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
     * in the future you ONLY need to edit/uncomment rules inside `PHASE_RULES` in THIS file!
     *
     * Supported `'type'` values and what each does:
     * ─────────────────────────────────────────────────────────────────────────
     * 1. 'monthly'     → Har completed mahine ke hisaab se:
     *                    initial_deposit + (completed months × monthly_amount)
     *                    Keys: start_year, start_month, initial_deposit, monthly_amount
     *
     * 2. 'quarterly'   → Har completed 3 mahine (quarter) ke hisaab se:
     *                    initial_deposit + (completed quarters × installment_amount)
     *                    Keys: start_year, start_month, initial_deposit, installment_amount
     *
     * 3. 'half_yearly' → Har completed 6 mahine (half-year) ke hisaab se:
     *                    initial_deposit + (completed half-years × installment_amount)
     *                    Keys: start_year, start_month, initial_deposit, installment_amount
     *
     * 4. 'yearly'      → Har completed 12 mahine (saal) ke hisaab se:
     *                    initial_deposit + (completed years × installment_amount)
     *                    Keys: start_year, start_month, initial_deposit, installment_amount
     *
     * 5. 'fixed'       → Fixed minimum amount (mahine nahi ginta):
     *                    Total Paid >= fixed_amount (FlatCost se capped)
     *                    Keys: fixed_amount
     *
     * 6. 'percentage'  → FlatCost ka fixed percentage:
     *                    Total Paid >= (FlatCost × percentage / 100)
     *                    Keys: percentage (e.g. 50 = 50%, 75 = 75%)
     *
     * 7. 'none'        → Koi minimum payment check nahi (0 required, sab eligible)
     *                    Keys: (sirf 'type' => 'none')
     * ─────────────────────────────────────────────────────────────────────────
     */
    public const PHASE_RULES = [
        // Phase 1 (ACTIVE): ₹20,000 + (Oct 2024 se pichhle mahine tak months × ₹2,222)
        1 => [
            'type' => 'monthly',
            'start_year' => self::START_YEAR,
            'start_month' => self::START_MONTH,
            'initial_deposit' => self::INITIAL_DEPOSIT_AMOUNT,
            'monthly_amount' => self::MONTHLY_INSTALLMENT_AMOUNT,
        ],

        // ── Phase 2 (COMMENTED) — jab start ho to niche me se KOI EK uncomment karo ──

        // Option A: Fixed amount (e.g. ₹50,000 paid hone par possession)
        // 2 => [
        //     'type' => 'fixed',
        //     'fixed_amount' => 50000,
        // ],

        // Option B: Monthly EMI formula (Phase 1 jaisa, apni start date & EMI ke saath)
        // 2 => [
        //     'type' => 'monthly',
        //     'start_year' => 2026,
        //     'start_month' => 1,
        //     'initial_deposit' => 20000,
        //     'monthly_amount' => 2222,
        // ],

        // Option C: Quarterly (har 3 mahine me 1 kist)
        // 2 => [
        //     'type' => 'quarterly',
        //     'start_year' => 2026,
        //     'start_month' => 1,
        //     'initial_deposit' => 20000,
        //     'installment_amount' => 6666,
        // ],

        // Option D: Half-yearly (har 6 mahine me 1 kist)
        // 2 => [
        //     'type' => 'half_yearly',
        //     'start_year' => 2026,
        //     'start_month' => 1,
        //     'initial_deposit' => 20000,
        //     'installment_amount' => 13332,
        // ],

        // Option E: Yearly (har 12 mahine me 1 kist)
        // 2 => [
        //     'type' => 'yearly',
        //     'start_year' => 2026,
        //     'start_month' => 1,
        //     'initial_deposit' => 20000,
        //     'installment_amount' => 26664,
        // ],

        // Option F: Percentage of FlatCost (e.g. 50% paid hone par possession)
        // 2 => [
        //     'type' => 'percentage',
        //     'percentage' => 50,
        // ],

        // Option G: No payment check (sab eligible)
        // 2 => [
        //     'type' => 'none',
        // ],

        // ── Phase 3 (COMMENTED) — jab start ho to apna rule uncomment karo ──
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
        $rule = self::PHASE_RULES[$phaseKey] ?? self::PHASE_RULES[1];
        $type = strtolower(trim((string) ($rule['type'] ?? 'monthly')));

        $supported = ['monthly', 'quarterly', 'half_yearly', 'yearly', 'fixed', 'percentage', 'none'];
        if (! in_array($type, $supported, true)) {
            throw new \InvalidArgumentException(
                "Unsupported PossessionEligibilityService rule type '{$type}' for phase {$phaseKey}. Allowed: " . implode(', ', $supported)
            );
        }

        $rule['type'] = $type;

        return $rule;
    }

    /**
     * Return period length in months for time-based rules, or 0 for non-periodic rules.
     */
    private static function periodMonths(string $type): int
    {
        return match ($type) {
            'monthly' => 1,
            'quarterly' => 3,
            'half_yearly' => 6,
            'yearly' => 12,
            default => 0,
        };
    }

    /**
     * Resolve per-period installment amount for time-based rules.
     */
    private static function periodAmount(array $rule): int
    {
        return (int) match ($rule['type']) {
            'monthly' => $rule['monthly_amount'] ?? $rule['installment_amount'] ?? 0,
            'quarterly' => $rule['installment_amount'] ?? $rule['quarterly_amount'] ?? 0,
            'half_yearly' => $rule['installment_amount'] ?? $rule['half_yearly_amount'] ?? 0,
            'yearly' => $rule['installment_amount'] ?? $rule['yearly_amount'] ?? 0,
            default => 0,
        };
    }

    /**
     * Count completed installment months from the phase start month through the previous month.
     * Returns 0 for non-periodic rules ('fixed', 'percentage', 'none').
     */
    public static function elapsedMonths(?CarbonInterface $asOf = null, int|string|null $phase = 1): int
    {
        $rule = self::resolveRule($phase);
        if (self::periodMonths($rule['type']) === 0) {
            return 0;
        }

        $cutoffMonth = ($asOf ? Carbon::instance($asOf) : now())
            ->copy()
            ->startOfMonth()
            ->subMonth();

        $months = (($cutoffMonth->year - (int) $rule['start_year']) * 12)
            + ($cutoffMonth->month - (int) $rule['start_month'])
            + 1;

        return max(0, $months);
    }

    /**
     * Count completed periods (months / quarters / half-years / years) for the given phase.
     */
    public static function elapsedPeriods(?CarbonInterface $asOf = null, int|string|null $phase = 1): int
    {
        $rule = self::resolveRule($phase);
        $periodMonths = self::periodMonths($rule['type']);
        if ($periodMonths === 0) {
            return 0;
        }

        return (int) floor(self::elapsedMonths($asOf, $phase) / $periodMonths);
    }

    /**
     * Calculate required installment amount for time-based rules.
     * Returns 0 for 'fixed', 'percentage', and 'none'.
     */
    public static function installmentRequiredAmount(?CarbonInterface $asOf = null, int|string|null $phase = 1): float
    {
        $rule = self::resolveRule($phase);
        if (self::periodMonths($rule['type']) === 0) {
            return 0.0;
        }

        return (float) (self::elapsedPeriods($asOf, $phase) * self::periodAmount($rule));
    }

    /**
     * Calculate base required total for the given phase (without FlatCost cap).
     * Note: for 'percentage', call requiredAmountForFlatCost($flatCost, $asOf, $phase).
     */
    public static function baseRequiredAmount(?CarbonInterface $asOf = null, int|string|null $phase = 1): float
    {
        $rule = self::resolveRule($phase);

        return match ($rule['type']) {
            'none' => 0.0,
            'fixed' => (float) ($rule['fixed_amount'] ?? 0),
            'percentage' => 0.0,
            default => (float) ((int) ($rule['initial_deposit'] ?? 0) + self::installmentRequiredAmount($asOf, $phase)),
        };
    }

    /**
     * Highest base required amount across all active phases (safe upper bound for SQL pre-filtering).
     * If any active phase uses 'percentage', returns a large safe bound so rows are never filtered out early.
     */
    public static function maxBaseRequiredAmount(?CarbonInterface $asOf = null): float
    {
        $max = 0.0;
        foreach (array_keys(self::PHASE_RULES) as $phaseKey) {
            $rule = self::resolveRule($phaseKey);
            if ($rule['type'] === 'percentage') {
                return 100000000.0;
            }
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
        $rule = self::resolveRule($phase);

        if ($rule['type'] === 'none') {
            return 0.0;
        }

        if ($rule['type'] === 'percentage') {
            if ($flatCost === null || $flatCost <= 0) {
                return 0.0;
            }
            $pct = max(0.0, min(100.0, (float) ($rule['percentage'] ?? 0)));

            return round(($flatCost * $pct) / 100, 2);
        }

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
     * Build SQL threshold expression for a single phase (capped by FlatCost when FlatCost > 0).
     */
    private static function singlePhaseThresholdSql(
        string $flatCostExpr,
        ?CarbonInterface $asOf,
        int|string $phaseKey
    ): string {
        $rule = self::resolveRule($phaseKey);

        if ($rule['type'] === 'none') {
            return '0';
        }

        if ($rule['type'] === 'percentage') {
            $pct = max(0.0, min(100.0, (float) ($rule['percentage'] ?? 0)));

            return "CASE WHEN COALESCE({$flatCostExpr}, 0) > 0 THEN ROUND((COALESCE({$flatCostExpr}, 0) * {$pct}) / 100.0, 2) ELSE 0 END";
        }

        $base = (int) self::baseRequiredAmount($asOf, $phaseKey);

        return "CASE WHEN COALESCE({$flatCostExpr}, 0) > 0 AND COALESCE({$flatCostExpr}, 0) < {$base} THEN COALESCE({$flatCostExpr}, 0) ELSE {$base} END";
    }

    /**
     * Cross-DB SQL expression for the required total eligibility threshold.
     * Supports all rule types and phase-wise thresholds when `$phaseExpr` is provided.
     */
    public static function thresholdSql(
        string $flatCostExpr = 'pad.FlatCost',
        ?CarbonInterface $asOf = null,
        ?string $phaseExpr = null
    ): string {
        if ($phaseExpr !== null && count(self::PHASE_RULES) > 1) {
            $defaultExpr = self::singlePhaseThresholdSql($flatCostExpr, $asOf, 1);
            $branches = [];
            foreach (array_keys(self::PHASE_RULES) as $phaseKey) {
                $phaseThresholdExpr = self::singlePhaseThresholdSql($flatCostExpr, $asOf, $phaseKey);
                $branches[] = "WHEN {$phaseKey} THEN ({$phaseThresholdExpr})";
            }

            return "CASE COALESCE({$phaseExpr}, 1) " . implode(' ', $branches) . " ELSE ({$defaultExpr}) END";
        }

        return self::singlePhaseThresholdSql($flatCostExpr, $asOf, 1);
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
     *     type: string,
     *     initial_deposit: int,
     *     installment_required: float,
     *     months: int,
     *     periods: int,
     *     monthly_amount: int,
     *     installment_amount: int,
     *     percentage: float|null,
     *     required_amount: float,
     *     formatted_amount: string,
     *     cutoff_label: string
     * }
     */
    public static function summary(?CarbonInterface $asOf = null, int|string|null $phase = 1): array
    {
        $rule = self::resolveRule($phase);
        $months = self::elapsedMonths($asOf, $phase);
        $periods = self::elapsedPeriods($asOf, $phase);
        $installmentRequired = self::installmentRequiredAmount($asOf, $phase);
        $requiredAmount = self::baseRequiredAmount($asOf, $phase);
        $percentage = $rule['type'] === 'percentage' ? (float) ($rule['percentage'] ?? 0) : null;
        $formattedAmount = $rule['type'] === 'percentage'
            ? rtrim(rtrim(number_format($percentage, 2, '.', ''), '0'), '.') . '%'
            : '₹' . number_format($requiredAmount);

        return [
            'type' => $rule['type'],
            'initial_deposit' => (int) ($rule['initial_deposit'] ?? 0),
            'installment_required' => $installmentRequired,
            'months' => $months,
            'periods' => $periods,
            'monthly_amount' => (int) ($rule['monthly_amount'] ?? 0),
            'installment_amount' => self::periodAmount($rule),
            'percentage' => $percentage,
            'required_amount' => $requiredAmount,
            'formatted_amount' => $formattedAmount,
            'cutoff_label' => self::cutoffMonthLabel($asOf),
        ];
    }
}
