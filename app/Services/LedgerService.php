<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class LedgerService
{
    /**
     * Execute a callback under a named MySQL advisory lock when running on MySQL/MariaDB
     * so non-AUTO_INCREMENT primary key allocation in `ledger` cannot collide concurrently.
     */
    private static function withLedgerLock(callable $callback): mixed
    {
        $driver = DB::connection()->getDriverName();
        if (! in_array($driver, ['mysql', 'mariadb'], true)) {
            return $callback();
        }

        $lockName = 'hfa_ledger_insert_lock';
        $acquired = false;

        try {
            $row = DB::selectOne('SELECT GET_LOCK(?, 10) AS lock_acquired', [$lockName]);
            $acquired = (int) ($row->lock_acquired ?? 0) === 1;

            if (! $acquired) {
                throw new \RuntimeException('Unable to acquire ledger lock; please retry.');
            }

            return $callback();
        } finally {
            if ($acquired) {
                try {
                    DB::selectOne('SELECT RELEASE_LOCK(?)', [$lockName]);
                } catch (\Throwable $e) {
                    Log::warning('Failed to release ledger advisory lock', ['error' => $e->getMessage()]);
                }
            }
        }
    }

    /**
     * Generate ledger entries for active purchasers on the 1st of the month (or check daily to self-correct).
     * This runs via the daily Cron Job scheduler at 12:00 AM.
     *
     * @return int Number of new ledger entries created.
     */
    public static function generateDueEntries(): int
    {
        Log::info('Starting Daily Ledger entries generation check');

        // Fetch all active, non-deleted properties/purchasers from property_auction_detail
        $assets = DB::table('property_auction_detail')
            ->where('IsActive', 1)
            ->where('IsDeleted', 0)
            ->select('AssetId', 'CompanyId', 'FlatCost', 'ReceivedAmount')
            ->distinct()
            ->get();

        $createdCount = 0;
        $skippedNoScheduleCount = 0;
        $now = Carbon::now();
        $currentMonthStart = $now->copy()->startOfMonth()->toDateString();
        $currentMonthEnd = $now->copy()->endOfMonth()->toDateString();

        foreach ($assets as $asset) {
            try {
                // Find the latest installment number created in the ledger for this AssetId
                $maxInstallmentNum = DB::table('ledger')
                    ->where('AssetId', $asset->AssetId)
                    ->max('InstallmentNumber') ?? 0;

                $nextInstallment = $maxInstallmentNum + 1;

                // 1. Terminate condition: If we are beyond the 36-month tenure (37+),
                // check if the user has fully paid the FlatCost (1 Lakh)
                if ($nextInstallment > 36) {
                    $ledgerPayments = (float) DB::table('ledger')
                        ->where('AssetId', $asset->AssetId)
                        ->sum('Payment');

                    $totalPaid = (float) $asset->ReceivedAmount + $ledgerPayments;
                    $targetCost = (float) $asset->FlatCost;

                    if ($totalPaid >= $targetCost) {
                        // Fully paid off, stop generating installments after 36 months
                        continue;
                    }
                }

                // 2. Daily Check: Verify if a ledger entry already exists anywhere in the current month
                // (legacy/imported rows may use the 10th or another day instead of the 1st).
                $exists = DB::table('ledger')
                    ->where('AssetId', $asset->AssetId)
                    ->whereBetween('DueDate', [$currentMonthStart, $currentMonthEnd])
                    ->exists();

                if (!$exists) {
                    // Fetch this installment's details from installment_due schedule.
                    // Do NOT clone/repeat the last installment row once the defined schedule ends,
                    // otherwise unpaid balances past month 36 get double-billed with full EMI every month.
                    $due = DB::table('installment_due')
                        ->where('AssetId', $asset->AssetId)
                        ->where('InstallmentNumber', $nextInstallment)
                        ->where('IsActive', 1)
                        ->where('IsDeleted', 0)
                        ->first();

                    if (!$due) {
                        if ($nextInstallment > 36) {
                            $skippedNoScheduleCount++;
                        }
                        continue;
                    }

                    $inserted = self::withLedgerLock(function () use ($asset, $currentMonthStart, $currentMonthEnd, $due) {
                        return DB::transaction(function () use ($asset, $currentMonthStart, $currentMonthEnd, $due) {
                            // Re-check inside lock/transaction to prevent duplicate monthly rows
                            // or stale RemainingBalance if a payment ran concurrently.
                            $alreadyExists = DB::table('ledger')
                                ->where('AssetId', $asset->AssetId)
                                ->whereBetween('DueDate', [$currentMonthStart, $currentMonthEnd])
                                ->exists();

                            if ($alreadyExists) {
                                return false;
                            }

                            $previousLedger = DB::table('ledger')
                                ->where('AssetId', $asset->AssetId)
                                ->orderBy('InstallmentNumber', 'desc')
                                ->lockForUpdate()
                                ->first();

                            $nextInstallmentLocked = ($previousLedger ? (int) $previousLedger->InstallmentNumber : 0) + 1;

                            if ($nextInstallmentLocked !== (int) $due->InstallmentNumber) {
                                return false;
                            }

                            $previousRemaining = $previousLedger ? round((float) $previousLedger->RemainingBalance, 2) : 0.0;
                            $dueAmount = round((float) $due->DueAmount, 2);
                            $newRemaining = round($previousRemaining + $dueAmount, 2);

                            $maxId = DB::table('ledger')->lockForUpdate()->max('Id') ?? 0;
                            $newId = $maxId + 1;

                            DB::table('ledger')->insert([
                                'Id' => $newId,
                                'InstallmentNumber' => $nextInstallmentLocked,
                                'DueDate' => $currentMonthStart,
                                'PrincipalAmount' => (int) $due->PrincipleAmount,
                                'InterestAmount' => (int) $due->InterestAmount,
                                'GSTAmount' => (int) $due->GSTAmount,
                                'InsuranceAmount' => (int) $due->InsuranceAmout, // Note spelling in installment_due table
                                'EMIAmount' => (int) $due->EMIAmount,
                                'CalculatedAmount' => $dueAmount,
                                'RemainingBalance' => $newRemaining,
                                'Payable_amount' => $newRemaining,
                                'balance_amount' => $newRemaining, // Keep balance fields in sync
                                'Payment' => 0,
                                'AssetId' => $asset->AssetId,
                                'CompanyId' => $asset->CompanyId,
                                'Is_Active' => 1,
                                'Is_Deleted' => 0,
                                'CreatedBy' => 1, // Default to 1 to match existing rows
                                'CreateDate' => Carbon::now(),
                            ]);

                            return true;
                        });
                    });

                    if ($inserted) {
                        $createdCount++;
                    }
                }
            } catch (\Exception $e) {
                Log::error('Error in daily ledger generation check', [
                    'asset_id' => $asset->AssetId,
                    'error' => $e->getMessage()
                ]);
            }
        }

        Log::info('Finished Daily Ledger entries generation check', [
            'created_count' => $createdCount,
            'skipped_no_schedule_count' => $skippedNoScheduleCount,
        ]);
        return $createdCount;
    }

    /**
     * Record a payment against the active/latest ledger entry for the asset.
     * It performs the addition/subtraction ("jod-ghata") on the latest ledger row.
     *
     * @param int $assetId
     * @param float $paymentAmount
     * @param string|null $paymentDate
     * @return bool
     */
    public static function recordPayment(int $assetId, float $paymentAmount, string $paymentDate = null): bool
    {
        Log::info('Recording payment in ledger (latest row)', [
            'asset_id' => $assetId,
            'amount' => $paymentAmount
        ]);

        return self::withLedgerLock(function () use ($assetId, $paymentAmount) {
            return DB::transaction(function () use ($assetId, $paymentAmount) {
                // Find the latest ledger row by InstallmentNumber with row lock
                $ledgerRow = DB::table('ledger')
                    ->where('AssetId', $assetId)
                    ->orderBy('InstallmentNumber', 'desc')
                    ->lockForUpdate()
                    ->first();

                // Self-Healing: If there are absolutely no rows in the ledger table for this asset yet,
                // we check the installment_due table for InstallmentNumber = 1 and generate it on the fly.
                if (!$ledgerRow) {
                    $earliestDue = DB::table('installment_due')
                        ->where('AssetId', $assetId)
                        ->where('InstallmentNumber', 1)
                        ->where('IsActive', 1)
                        ->where('IsDeleted', 0)
                        ->first();

                    if ($earliestDue) {
                        $maxId = DB::table('ledger')->lockForUpdate()->max('Id') ?? 0;
                        $newId = $maxId + 1;
                        $currentMonthStart = Carbon::now()->startOfMonth()->toDateString();

                        $dueAmount = round((float) $earliestDue->DueAmount, 2);

                        DB::table('ledger')->insert([
                            'Id' => $newId,
                            'InstallmentNumber' => 1,
                            'DueDate' => $currentMonthStart,
                            'PrincipalAmount' => (int) $earliestDue->PrincipleAmount,
                            'InterestAmount' => (int) $earliestDue->InterestAmount,
                            'GSTAmount' => (int) $earliestDue->GSTAmount,
                            'InsuranceAmount' => (int) $earliestDue->InsuranceAmout,
                            'EMIAmount' => (int) $earliestDue->EMIAmount,
                            'CalculatedAmount' => $dueAmount,
                            'RemainingBalance' => $dueAmount,
                            'Payable_amount' => $dueAmount,
                            'balance_amount' => $dueAmount,
                            'Payment' => 0,
                            'AssetId' => $earliestDue->AssetId,
                            'CompanyId' => $earliestDue->CompanyId,
                            'Is_Active' => 1,
                            'Is_Deleted' => 0,
                            'CreatedBy' => 1,
                            'CreateDate' => Carbon::now(),
                        ]);

                        $ledgerRow = DB::table('ledger')->where('Id', $newId)->lockForUpdate()->first();
                    }
                }

                if ($ledgerRow) {
                    // Find the previous ledger entry for the asset to preserve cumulative remaining balance
                    $previousLedger = DB::table('ledger')
                        ->where('AssetId', $assetId)
                        ->where('InstallmentNumber', '<', $ledgerRow->InstallmentNumber)
                        ->orderBy('InstallmentNumber', 'desc')
                        ->first();

                    $previousRemaining = $previousLedger ? round((float) $previousLedger->RemainingBalance, 2) : 0.0;

                    $newPayment = round((float) $ledgerRow->Payment + $paymentAmount, 2);
                    // Remaining balance = (Previous Cumulative Balance) + (Current Due Amount) - (Current Accumulated Payment)
                    $newRemaining = round($previousRemaining + (float) $ledgerRow->CalculatedAmount - $newPayment, 2);

                    DB::table('ledger')
                        ->where('Id', $ledgerRow->Id)
                        ->update([
                            'Payment' => $newPayment,
                            'RemainingBalance' => $newRemaining,
                            'Payable_amount' => $newRemaining,
                            'balance_amount' => $newRemaining,
                        ]);

                    Log::info('Ledger updated successfully on latest row', [
                        'ledger_id' => $ledgerRow->Id,
                        'new_payment' => $newPayment,
                        'new_remaining' => $newRemaining
                    ]);

                    return true;
                }

                Log::warning('No ledger entry found to record payment', [
                    'asset_id' => $assetId,
                    'amount' => $paymentAmount
                ]);

                return false;
            });
        });
    }
}
