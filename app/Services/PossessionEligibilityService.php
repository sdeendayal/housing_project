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
     * Count completed installment months from October 2024 through the previous month.
     */
    public static function elapsedMonths(?CarbonInterface $asOf = null): int
    {
        $cutoffMonth = ($asOf ? Carbon::instance($asOf) : now())
            ->copy()
            ->startOfMonth()
            ->subMonth();

        $months = (($cutoffMonth->year - self::START_YEAR) * 12)
            + ($cutoffMonth->month - self::START_MONTH)
            + 1;

        return max(0, $months);
    }

    /**
     * Calculate required installment amount: elapsed months * ₹2,222.
     */
    public static function installmentRequiredAmount(?CarbonInterface $asOf = null): float
    {
        return (float) (self::elapsedMonths($asOf) * self::MONTHLY_INSTALLMENT_AMOUNT);
    }

    /**
     * Calculate base required total: ₹20,000 + (elapsed months * ₹2,222).
     */
    public static function baseRequiredAmount(?CarbonInterface $asOf = null): float
    {
        return (float) (self::INITIAL_DEPOSIT_AMOUNT + self::installmentRequiredAmount($asOf));
    }

    /**
     * Calculate required total capped by FlatCost when FlatCost > 0.
     */
    public static function requiredAmountForFlatCost(?float $flatCost = null, ?CarbonInterface $asOf = null): float
    {
        $base = self::baseRequiredAmount($asOf);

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
        ?CarbonInterface $asOf = null
    ): bool {
        return $totalPaid >= self::requiredAmountForFlatCost($flatCost, $asOf);
    }

    /**
     * Cross-DB SQL expression for the required total eligibility threshold.
     */
    public static function thresholdSql(
        string $flatCostExpr = 'pad.FlatCost',
        ?CarbonInterface $asOf = null
    ): string {
        $base = (int) self::baseRequiredAmount($asOf);

        return "CASE WHEN COALESCE({$flatCostExpr}, 0) > 0 AND COALESCE({$flatCostExpr}, 0) < {$base} THEN COALESCE({$flatCostExpr}, 0) ELSE {$base} END";
    }

    /**
     * SQL predicate checking total paid >= ₹20,000 + (months * ₹2,222), capped by FlatCost.
     */
    public static function eligibleSql(
        string $totalReceivedExpr = 'total_received',
        string $flatCostExpr = 'pad.FlatCost',
        ?CarbonInterface $asOf = null
    ): string {
        $thresholdSql = self::thresholdSql($flatCostExpr, $asOf);

        return "(({$totalReceivedExpr}) >= ({$thresholdSql}))";
    }

    /**
     * Inverse SQL predicate for not-eligible candidates.
     */
    public static function notEligibleSql(
        string $totalReceivedExpr = 'total_received',
        string $flatCostExpr = 'pad.FlatCost',
        ?CarbonInterface $asOf = null
    ): string {
        $thresholdSql = self::thresholdSql($flatCostExpr, $asOf);

        return "(({$totalReceivedExpr}) < ({$thresholdSql}))";
    }

    /**
     * SQL expression for remaining amount required to reach eligibility.
     */
    public static function shortfallSql(
        string $totalReceivedExpr = 'total_received',
        string $flatCostExpr = 'pad.FlatCost',
        ?CarbonInterface $asOf = null
    ): string {
        $thresholdSql = self::thresholdSql($flatCostExpr, $asOf);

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
    public static function summary(?CarbonInterface $asOf = null): array
    {
        $months = self::elapsedMonths($asOf);
        $installmentRequired = self::installmentRequiredAmount($asOf);
        $requiredAmount = self::baseRequiredAmount($asOf);

        return [
            'initial_deposit' => self::INITIAL_DEPOSIT_AMOUNT,
            'installment_required' => $installmentRequired,
            'months' => $months,
            'monthly_amount' => self::MONTHLY_INSTALLMENT_AMOUNT,
            'required_amount' => $requiredAmount,
            'formatted_amount' => '₹' . number_format($requiredAmount),
            'cutoff_label' => self::cutoffMonthLabel($asOf),
        ];
    }
}
