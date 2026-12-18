<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\DisablesForeignKeyChecks;
use Database\Seeders\Concerns\StreamsXlsxRows;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OwnerMasterSeeder extends Seeder
{
    use DisablesForeignKeyChecks;
    use StreamsXlsxRows;

    private const CHUNK_SIZE = 1000;

    public function run(): void
    {
        ini_set('memory_limit', '1024M');

        $xlsxFile = database_path('seeders/data/owners/ownermaster_matched.xlsx');
        if (! file_exists($xlsxFile)) {
            throw new \RuntimeException("Owner master Excel file not found: {$xlsxFile}");
        }

        $imported = $this->withoutForeignKeyChecks(function () use ($xlsxFile) {
            DB::table('ownermaster')->truncate();

            $buffer = [];
            $importedCount = 0;

            $this->streamXlsxRows($xlsxFile, function (array $mapped) use (&$buffer, &$importedCount) {
                $isApproved = array_key_exists('IsApproved', $mapped)
                    ? $this->xlsxBool($this->xlsxValue($mapped, 'IsApproved'))
                    : (rand(1, 100) <= 40);

                $isPaid = array_key_exists('IsPaid', $mapped)
                    ? $this->xlsxBool($this->xlsxValue($mapped, 'IsPaid'))
                    : ($isApproved && (rand(1, 100) <= 50));

                $isPaymentApproved = array_key_exists('IsPaymentApproved', $mapped)
                    ? $this->xlsxBool($this->xlsxValue($mapped, 'IsPaymentApproved'))
                    : $isPaid;

                $buffer[] = [
                    'OwnerId' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'OwnerId')),
                    'OwnerName' => $this->xlsxValue($mapped, 'OwnerName', ''),
                    'Relation' => $this->xlsxValue($mapped, 'Relation'),
                    'FatherHusbandName' => $this->xlsxValue($mapped, 'FatherHusbandName'),
                    'Gender' => $this->xlsxValue($mapped, 'Gender'),
                    'FlatId' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'FlatId')) ?? 0,
                    'DistrictId' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'DistrictId')),
                    'BlockId' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'BlockId')),
                    'VillageId' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'VillageId')),
                    'OwnerAddress' => $this->xlsxValue($mapped, 'OwnerAddress'),
                    'RegistrationNo' => $this->xlsxValue($mapped, 'RegistrationNo'),
                    'PPPId' => $this->xlsxValue($mapped, 'PPPId'),
                    'MemberId' => $this->xlsxValue($mapped, 'MemberId'),
                    'Caste' => $this->xlsxValue($mapped, 'Caste'),
                    'MobileNo' => $this->xlsxValue($mapped, 'MobileNo'),
                    'CompanyId' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'CompanyId')),
                    'Phase' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'Phase')),
                    'IsApproved' => $isApproved,
                    'IsRejected' => $this->xlsxBool($this->xlsxValue($mapped, 'IsRejected')),
                    'IsDcReconsidered' => $this->xlsxBool($this->xlsxValue($mapped, 'IsDcReconsidered')),
                    'DCReOpenedCount' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'DCReOpenedCount')) ?? 0,
                    'IsPaid' => $isPaid,
                    'IsPaymentApproved' => $isPaymentApproved,
                    'IsAllotmentCancelled' => $this->xlsxBool($this->xlsxValue($mapped, 'IsAllotmentCancelled')),
                    'Remarks' => $this->xlsxValue($mapped, 'Remarks'),
                    'DCRemarks' => $this->xlsxValue($mapped, 'DCRemarks'),
                    'CreatedBy' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'CreatedBy')),
                    'CreatedDate' => $this->xlsxDateTime($this->xlsxValue($mapped, 'CreatedDate')),
                    'UpdatedBy' => $this->xlsxNullableInt($this->xlsxValue($mapped, 'UpdatedBy')),
                    'UpdatedDate' => $this->xlsxDateTime($this->xlsxValue($mapped, 'UpdatedDate')),
                    'property_type' => $this->xlsxValue($mapped, 'property_type') ?? 'plot',
                ];

                if (count($buffer) >= self::CHUNK_SIZE) {
                    DB::table('ownermaster')->insert($buffer);
                    $importedCount += count($buffer);
                    $buffer = [];
                }
            });

            if ($buffer !== []) {
                DB::table('ownermaster')->insert($buffer);
                $importedCount += count($buffer);
            }

            return $importedCount;
        });

        $this->command?->info("Owners imported: {$imported}");

        // Generate secure_id for all newly seeded records
        DB::statement("UPDATE ownermaster SET secure_id = MD5(CONCAT(OwnerId, RAND(), UUID())) WHERE secure_id IS NULL OR secure_id = ''");
        $this->command?->info("Generated secure_id for all owners.");
    }
}
