<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\DisablesForeignKeyChecks;
use Database\Seeders\Concerns\StreamsXlsxRows;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LedgerSeeder extends Seeder
{
    use DisablesForeignKeyChecks;
    use StreamsXlsxRows;

    private const CHUNK_SIZE = 1000;

    /** @var array<string, string|null> */
    private array $dateCache = [];

    /** @var array<string, string|null> */
    private array $dateTimeCache = [];

    public function run(): void
    {
        ini_set('memory_limit', '-1');
        set_time_limit(0);
        DB::connection()->disableQueryLog();

        $xlsxFile = database_path('seeders/data/hfa_544_matched_data_v1_29_12_2026.xlsx');

        if (! file_exists($xlsxFile)) {
            throw new \RuntimeException('Excel file not found: '.$xlsxFile);
        }

        $imported = $this->withoutForeignKeyChecks(function () use ($xlsxFile) {
            $this->command?->info('Truncating ledger...');
            DB::table('ledger')->truncate();

            $this->command?->info('Seeding ledger from hfa_544_matched_data_v1_29_12_2026.xlsx...');

            $buffer = [];
            $imported = 0;

            $this->streamXlsxRows($xlsxFile, function (array $mapped) use (&$buffer, &$imported) {
                $id = $this->xlsxNullableInt($this->xlsxValue($mapped, 'Id'));
                if ($id === null) {
                    return;
                }

                $buffer[] = [
                    'Id' => $id,
                    'InstallmentNumber' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'InstallmentNumber')) ?? 0,
                    'DueDate' => $this->cachedDate($this->xlsxValue($mapped, 'DueDate')) ?? '2000-01-01',
                    'PrincipalAmount' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'PrincipalAmount')) ?? 0,
                    'InterestAmount' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'InterestAmount')) ?? 0,
                    'GSTAmount' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'GSTAmount')) ?? 0,
                    'InsuranceAmount' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'InsuranceAmount')) ?? 0,
                    'EMIAmount' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'EMIAmount')) ?? 0,
                    'CalculatedAmount' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'CalculatedAmount')) ?? 0,
                    'PenaltyAmount' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'PenaltyAmount')) ?? 0,
                    'PenaltyRate' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'PenaltyRate')) ?? 0,
                    'GSTonPenalty' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'GSTonPenalty')) ?? 0,
                    'Payment' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'Payment')) ?? 0,
                    'CumulativePenalty' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'CumulativePenalty')) ?? 0,
                    'CumulativeGST' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'CumulativeGST')) ?? 0,
                    'RemainingBalance' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'RemainingBalance')) ?? 0,
                    'ConsecutiveMissedPayments' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'ConsecutiveMissedPayments')) ?? 0,
                    'Payable_amount' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'Payable_amount')) ?? 0,
                    'total_gst' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'total_gst')) ?? 0,
                    'gst_running_bal' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'gst_running_bal')) ?? 0,
                    'int_on_gst' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'int_on_gst')) ?? 0,
                    'int_running_bal' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'int_running_bal')) ?? 0,
                    'total_gst_int_payable' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'total_gst_int_payable')) ?? 0,
                    'gst_payment' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'gst_payment')) ?? 0,
                    'balance_amount' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'balance_amount')) ?? 0,
                    'CompanyId' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'CompanyId')) ?? 544,
                    'Is_Active' => $this->xlsxBool($this->xlsxValue($mapped, 'Is_Active'), true) ? 1 : 0,
                    'Is_Deleted' => $this->xlsxBool($this->xlsxValue($mapped, 'Is_Deleted'), false) ? 1 : 0,
                    'CreatedBy' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'CreatedBy')),
                    'CreateDate' => $this->cachedDateTime($this->xlsxValue($mapped, 'CreateDate')),
                    'AuthorizedBy' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'AuthorizedBy')),
                    'AuthorizedDate' => $this->cachedDateTime($this->xlsxValue($mapped, 'AuthorizedDate')),
                    'AssetId' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'AssetId')) ?? 0,
                    'PaneltyOnAmount' => $this->xlsxNullableFloat($this->xlsxValue($mapped, 'PaneltyOnAmount')),
                    'InstallmentPhase' => $this->xlsxNullableFloat($this->xlsxValue($mapped, 'InstallmentPhase')),
                    'PrincipalBalance' => $this->xlsxNullableFloat($this->xlsxValue($mapped, 'PrincipalBalance')),
                ];

                if (count($buffer) >= self::CHUNK_SIZE) {
                    DB::table('ledger')->insert($buffer);
                    $imported += count($buffer);
                    $buffer = [];

                    if ($imported % 50000 === 0) {
                        $this->command?->info("  ... ledger: {$imported} rows imported");
                    }
                }
            });

            if ($buffer !== []) {
                DB::table('ledger')->insert($buffer);
                $imported += count($buffer);
            }

            return $imported;
        });

        $this->command?->info("Ledger imported: {$imported}");
    }

    private function cachedDateTime(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        if (array_key_exists($value, $this->dateTimeCache)) {
            return $this->dateTimeCache[$value];
        }

        $parsed = $this->xlsxDateTime($value);
        if (count($this->dateTimeCache) < 10000) {
            $this->dateTimeCache[$value] = $parsed;
        }

        return $parsed;
    }

    private function cachedDate(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        if (array_key_exists($value, $this->dateCache)) {
            return $this->dateCache[$value];
        }

        $parsed = $this->xlsxDateTime($value);
        $dateOnly = $parsed !== null ? substr($parsed, 0, 10) : null;
        if (count($this->dateCache) < 10000) {
            $this->dateCache[$value] = $dateOnly;
        }

        return $dateOnly;
    }
}
