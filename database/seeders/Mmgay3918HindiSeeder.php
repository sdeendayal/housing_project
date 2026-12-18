<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\StreamsXlsxRows;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Mmgay3918HindiSeeder extends Seeder
{
    use StreamsXlsxRows;

    private const CHUNK_SIZE = 500;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ini_set('memory_limit', '512M');

        $filePath = database_path('seeders/data/Scheme_Result_3rd_Phase_Hindi_with_PPPId (1).xlsx');
        if (! file_exists($filePath)) {
            throw new \RuntimeException("Excel file not found at: {$filePath}");
        }

        $this->command?->info('Truncating mmgay_3918_hindi table...');
        DB::table('mmgay_3918_hindi')->truncate();

        $now = now();
        $batch = [];
        $totalInserted = 0;

        $this->streamXlsxRows($filePath, function (array $mapped) use (&$batch, &$totalInserted, $now) {
            $srNoRaw = $this->xlsxValue($mapped, 'क्र. सं.');
            $phaseRaw = $this->xlsxValue($mapped, 'चरण');
            $districtName = $this->xlsxValue($mapped, 'जिला');
            $blockName = $this->xlsxValue($mapped, 'खंड');
            $villageName = $this->xlsxValue($mapped, 'गांव');
            $ownerName = $this->xlsxValue($mapped, 'नाम');
            $fatherHusbandName = $this->xlsxValue($mapped, 'पिता का नाम');
            $registrationNo = $this->xlsxValue($mapped, 'पंजीकरण संख्या');
            $plotNo = $this->xlsxValue($mapped, 'प्लॉट संख्या');
            $pppId = $this->xlsxValue($mapped, 'PPPId');

            if ($ownerName === null && $registrationNo === null && $pppId === null) {
                return;
            }

            $batch[] = [
                'sr_no' => $srNoRaw !== null && is_numeric($srNoRaw) ? (int) $srNoRaw : null,
                'phase' => $phaseRaw !== null && is_numeric($phaseRaw) ? (int) $phaseRaw : null,
                'district_name' => $districtName,
                'block_name' => $blockName,
                'village_name' => $villageName,
                'owner_name' => $ownerName,
                'father_husband_name' => $fatherHusbandName,
                'registration_no' => $registrationNo,
                'ppp_id' => $pppId,
                'plot_no' => $plotNo,
                'created_at' => $now,
                'updated_at' => $now,
            ];

            if (count($batch) >= self::CHUNK_SIZE) {
                DB::table('mmgay_3918_hindi')->insert($batch);
                $totalInserted += count($batch);
                $batch = [];
            }
        }, 'Sheet2');

        if ($batch !== []) {
            DB::table('mmgay_3918_hindi')->insert($batch);
            $totalInserted += count($batch);
        }

        $this->command?->info("Successfully seeded {$totalInserted} rows into mmgay_3918_hindi.");
    }
}
