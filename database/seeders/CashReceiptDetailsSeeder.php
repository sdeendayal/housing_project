<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\DisablesForeignKeyChecks;
use Database\Seeders\Concerns\StreamsXlsxRows;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CashReceiptDetailsSeeder extends Seeder
{
    use DisablesForeignKeyChecks;
    use StreamsXlsxRows;

    private const CHUNK_SIZE = 1000;

    public function run(): void
    {
        ini_set('memory_limit', '-1');
        set_time_limit(0);
        DB::connection()->disableQueryLog();

        $xlsxFile = database_path('seeders/data/Final_union_bank_data_21_12_2026 (1).xlsx');

        if (! file_exists($xlsxFile)) {
            throw new \RuntimeException('Excel file not found: '.$xlsxFile);
        }

        $imported = $this->withoutForeignKeyChecks(function () use ($xlsxFile) {
            $this->command?->info('Truncating cash_receipt_details...');
            DB::table('cash_receipt_details')->truncate();

            $this->command?->info('Seeding cash_receipt_details from Final_union_bank_data_21_12_2026 (1).xlsx...');

            $buffer = [];
            $count = 0;

            $this->streamXlsxRows($xlsxFile, function (array $mapped) use (&$buffer, &$count) {
                $id = $this->xlsxNullableInt($this->xlsxValue($mapped, 'id'));
                if ($id === null) {
                    return;
                }

                $buffer[] = [
                    'id' => $id,
                    'asset_number' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'asset_number')) ?? 0,
                    'total_paid_amount' => $this->xlsxNullableFloat($this->xlsxValue($mapped, 'total_paid_amount')) ?? 0,
                    'receipt_number' => $this->xlsxValue($mapped, 'receipt_number'),
                    'BranchId' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'BranchId')) ?? 0,
                    'DistrictId' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'DistrictId')) ?? 0,
                    'CityId' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'CityId')) ?? 0,
                    'SectorId' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'SectorId')) ?? 0,
                    'IsActive' => $this->xlsxBool($this->xlsxValue($mapped, 'IsActive'), true) ? 1 : 0,
                    'IsDeleted' => $this->xlsxBool($this->xlsxValue($mapped, 'IsDeleted'), false) ? 1 : 0,
                    'created_date' => $this->xlsxDateTime($this->xlsxValue($mapped, 'created_date')),
                    'CreatedBy' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'CreatedBy')),
                    'ModifiedDate' => $this->xlsxDateTime($this->xlsxValue($mapped, 'ModifiedDate')),
                    'ModifiedBy' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'ModifiedBy')),
                    'CompanyId' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'CompanyId')) ?? 544,
                ];

                if (count($buffer) >= self::CHUNK_SIZE) {
                    DB::table('cash_receipt_details')->insert($buffer);
                    $count += count($buffer);
                    $buffer = [];

                    if ($count % 50000 === 0) {
                        $this->command?->info("  ... cash_receipt_details: {$count} rows imported");
                    }
                }
            });

            if ($buffer !== []) {
                DB::table('cash_receipt_details')->insert($buffer);
                $count += count($buffer);
            }

            return $count;
        });

        $this->command?->info("Cash Receipt Details imported: {$imported}");
    }
}
