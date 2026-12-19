<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\StreamsXlsxRows;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Mmgay3918EnglishSeeder extends Seeder
{
    use StreamsXlsxRows;

    private const CHUNK_SIZE = 500;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ini_set('memory_limit', '512M');

        $filePath = database_path('seeders/data/fPDF final English.xlsx');
        if (! file_exists($filePath)) {
            throw new \RuntimeException("Excel file not found at: {$filePath}");
        }

        $this->command?->info('Truncating mmgay_3918_english table...');
        DB::table('mmgay_3918_english')->truncate();

        $now = now();
        $batch = [];
        $totalInserted = 0;

        $this->streamXlsxRows($filePath, function (array $mapped) use (&$batch, &$totalInserted, $now) {
            $srNoRaw = $this->xlsxValue($mapped, 'Sr. no.');
            $schemeName = $this->xlsxValue($mapped, 'SchemeName');
            $phaseRaw = $this->xlsxValue($mapped, 'Phase');
            $districtName = $this->xlsxValue($mapped, 'District');
            $blockName = $this->xlsxValue($mapped, 'Block');
            $villageName = $this->xlsxValue($mapped, 'Village');
            $ownerName = $this->xlsxValue($mapped, 'Name');
            $fatherHusbandName = $this->xlsxValue($mapped, 'fathername');
            $registrationNo = $this->xlsxValue($mapped, 'RegistrationNumber');
            $pppId = $this->xlsxValue($mapped, 'PPPId');
            $plotNo = $this->xlsxValue($mapped, 'PlotNumber');

            if ($ownerName === null && $registrationNo === null && $pppId === null) {
                return;
            }

            $batch[] = [
                'sr_no' => $srNoRaw !== null && is_numeric($srNoRaw) ? (int) $srNoRaw : null,
                'phase' => $phaseRaw !== null && is_numeric($phaseRaw) ? (int) $phaseRaw : null,
                'district_name' => $districtName,
                'block_name' => $blockName,
                'village_name' => $villageName,
                'scheme_name' => $schemeName,
                'owner_name' => $ownerName,
                'father_husband_name' => $fatherHusbandName,
                'registration_no' => $registrationNo,
                'ppp_id' => $pppId,
                'plot_no' => $plotNo,
                'created_at' => $now,
                'updated_at' => $now,
            ];

            if (count($batch) >= self::CHUNK_SIZE) {
                DB::table('mmgay_3918_english')->insert($batch);
                $totalInserted += count($batch);
                $batch = [];
            }
        }, 'Sheet2');

        if ($batch !== []) {
            DB::table('mmgay_3918_english')->insert($batch);
            $totalInserted += count($batch);
        }

        $this->command?->info("Successfully seeded {$totalInserted} rows into mmgay_3918_english.");
    }
}
