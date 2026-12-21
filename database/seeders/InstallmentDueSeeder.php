<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\DisablesForeignKeyChecks;
use Database\Seeders\Concerns\StreamsXlsxRows;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InstallmentDueSeeder extends Seeder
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

        $xlsxFile = database_path('seeders/data/duinstallments.xlsx');

        if (! file_exists($xlsxFile)) {
            throw new \RuntimeException('Excel file not found: '.$xlsxFile);
        }

        $imported = $this->withoutForeignKeyChecks(function () use ($xlsxFile) {
            $this->command?->info('Truncating installment_due...');
            DB::table('installment_due')->truncate();

            $this->command?->info('Seeding installment_due from duinstallments.xlsx...');

            $buffer = [];
            $imported = 0;

            $this->streamXlsxRows($xlsxFile, function (array $mapped) use (&$buffer, &$imported) {
                $id = $this->xlsxNullableInt($this->xlsxValue($mapped, 'DueInstallmentId'));
                if ($id === null) {
                    return;
                }

                $buffer[] = [
                    'DueInstallmentId' => $id,
                    'PropertyAuctionId' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'PropertyAuctionId')) ?? 0,
                    'AssetId' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'AssetId')) ?? 0,
                    'OfferOfPossessionDate' => $this->cachedDate($this->xlsxValue($mapped, 'OfferOfPossessionDate')),
                    'InstallmentNumber' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'InstallmentNumber')) ?? 0,
                    'DueDate' => $this->cachedDate($this->xlsxValue($mapped, 'DueDate')) ?? '2000-01-01',
                    'RunningBalance' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'RunningBalance')) ?? 0,
                    'EMIAmount' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'EMIAmount')) ?? 0,
                    'PrincipleAmount' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'PrincipleAmount')) ?? 0,
                    'InterestAmount' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'InterestAmount')) ?? 0,
                    'GSTAmount' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'GSTAmount')) ?? 0,
                    'InsuranceAmout' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'InsuranceAmout')) ?? 0,
                    'DueAmount' => $this->xlsxNullableFloat($this->xlsxValue($mapped, 'DueAmount')) ?? 0,
                    'RunningClosingBalance' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'RunningClosingBalance')) ?? 0,
                    'LastSettledDate' => $this->cachedDate($this->xlsxValue($mapped, 'LastSettledDate')),
                    'CompanyId' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'CompanyId')) ?? 544,
                    'CreatedDate' => $this->cachedDateTime($this->xlsxValue($mapped, 'CreatedDate')),
                    'CreatedBy' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'CreatedBy')),
                    'ModifiedDate' => $this->cachedDateTime($this->xlsxValue($mapped, 'ModifiedDate')),
                    'ModifiedBy' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'ModifiedBy')),
                    'IsDeleted' => $this->xlsxBool($this->xlsxValue($mapped, 'IsDeleted'), false) ? 1 : 0,
                    'IsActive' => $this->xlsxBool($this->xlsxValue($mapped, 'IsActive'), true) ? 1 : 0,
                    'InstallmentPhase' => $this->xlsxNullableFloat($this->xlsxValue($mapped, 'InstallmentPhase')),
                    'PrincipalBalance' => $this->xlsxNullableFloat($this->xlsxValue($mapped, 'PrincipalBalance')),
                ];

                if (count($buffer) >= self::CHUNK_SIZE) {
                    DB::table('installment_due')->insert($buffer);
                    $imported += count($buffer);
                    $buffer = [];

                    if ($imported % 50000 === 0) {
                        $this->command?->info("  ... installment_due: {$imported} rows imported");
                    }
                }
            });

            if ($buffer !== []) {
                DB::table('installment_due')->insert($buffer);
                $imported += count($buffer);
            }

            return $imported;
        });

        $this->command?->info("Installment Due imported: {$imported}");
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
