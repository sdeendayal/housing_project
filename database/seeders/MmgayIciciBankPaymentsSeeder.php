<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\DisablesForeignKeyChecks;
use Database\Seeders\Concerns\StreamsXlsxRows;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MmgayIciciBankPaymentsSeeder extends Seeder
{
    use DisablesForeignKeyChecks;
    use StreamsXlsxRows;

    private const CHUNK_SIZE = 1000;

    public function run(): void
    {
        ini_set('memory_limit', '512M');

        $xlsxFile = database_path('seeders/data/icici_bank_1k_payment_mmgay.xlsx');
        if (! file_exists($xlsxFile)) {
            throw new \RuntimeException("ICICI payment Excel file not found: {$xlsxFile}");
        }

        $imported = $this->withoutForeignKeyChecks(function () use ($xlsxFile) {
            DB::table('mmgay_icici_bank_payments')->truncate();

            $now = now();
            $buffer = [];
            $importedCount = 0;

            $this->streamXlsxRows($xlsxFile, function (array $mapped) use (&$buffer, &$importedCount, $now) {
                $buffer[] = [
                    'payment_id' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'PaymentId')),
                    'payment_mode' => $this->xlsxValue($mapped, 'PaymentMode'),
                    'flat_id' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'FlatId')),
                    'owner_id' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'OwnerId')),
                    'receipt_no' => $this->xlsxValue($mapped, 'ReceiptNo'),
                    'paid_amount' => $this->xlsxNullableFloat($this->xlsxValue($mapped, 'PaidAmount')),
                    'payment_date' => $this->xlsxDateTime($this->xlsxValue($mapped, 'PaymentDate')),
                    'company_id' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'CompanyId')),
                    'utr_no' => $this->formatIdentifier($this->xlsxValue($mapped, 'UTRNO')),
                    'transaction_no' => $this->formatIdentifier($this->xlsxValue($mapped, 'TransactionNo')),
                    'settlement_date' => $this->xlsxDateTime($this->xlsxValue($mapped, 'SettlementDate')),
                    'payment_status' => $this->xlsxValue($mapped, 'PaymentStatus'),
                    'payment_response' => $this->xlsxValue($mapped, 'PaymentResponse'),
                    'source_type' => $this->xlsxValue($mapped, 'SourceType'),
                    'source_id' => $this->xlsxValue($mapped, 'SourceId'),
                    'is_active' => $this->xlsxBool($this->xlsxValue($mapped, 'IsActive'), true),
                    'created_by' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'CreatedBy')),
                    'created_date' => $this->xlsxDateTime($this->xlsxValue($mapped, 'CreatedDate')),
                    'updated_by' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'UpdatedBy')),
                    'updated_date' => $this->xlsxDateTime($this->xlsxValue($mapped, 'UpdatedDate')),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                if (count($buffer) >= self::CHUNK_SIZE) {
                    DB::table('mmgay_icici_bank_payments')->insert($buffer);
                    $importedCount += count($buffer);
                    $buffer = [];
                }
            });

            if ($buffer !== []) {
                DB::table('mmgay_icici_bank_payments')->insert($buffer);
                $importedCount += count($buffer);
            }

            return $importedCount;
        });

        $this->command?->info("mmgay_icici_bank_payments seeded: {$imported} rows");
    }

    private function formatIdentifier(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        if (preg_match('/^[0-9]+(\.[0-9]+)?[eE][+-]?[0-9]+$/', $value)) {
            return sprintf('%.0f', (float) $value);
        }

        return $value;
    }
}
