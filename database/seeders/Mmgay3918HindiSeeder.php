<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;

class Mmgay3918HindiSeeder extends Seeder
{
    /**
     * District sheets present in the workbook (matching the सारांश sheet total of 3,838 rows).
     */
    private const DISTRICT_SHEETS = [
        'अंबाला',
        'फतेहाबाद',
        'झज्जर',
        'जींद',
        'करनाल',
        'नूंह',
        'पलवल',
        'रेवाड़ी',
        'सिरसा',
        'सोनीपत',
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ini_set('memory_limit', '-1');

        $filePath = database_path('seeders/data/MMGAY_Beneficiary_Hindi_Corrected.xlsx');
        if (!file_exists($filePath)) {
            $this->command->error("Excel file not found at: {$filePath}");
            return;
        }

        $this->command->info("Truncating mmgay_3918_hindi table...");
        DB::table('mmgay_3918_hindi')->truncate();

        $this->command->info("Loading Excel file from {$filePath}...");
        $reader = IOFactory::createReaderForFile($filePath);
        $reader->setReadDataOnly(true);
        $spreadsheet = $reader->load($filePath);

        $now = now();
        $batch = [];
        $batchSize = 500;
        $totalInserted = 0;

        foreach (self::DISTRICT_SHEETS as $sheetName) {
            $sheet = $spreadsheet->getSheetByName($sheetName);
            if (!$sheet) {
                $this->command->warn("Sheet '{$sheetName}' not found, skipping.");
                continue;
            }

            $highestRow = $sheet->getHighestRow();
            $sheetCount = 0;

            for ($row = 2; $row <= $highestRow; $row++) {
                $srNoRaw = $this->cleanCell($sheet->getCell("A{$row}")->getCalculatedValue());
                $phaseRaw = $this->cleanCell($sheet->getCell("B{$row}")->getCalculatedValue());
                $districtName = $this->cleanCell($sheet->getCell("C{$row}")->getCalculatedValue()) ?? $sheetName;
                $blockName = $this->cleanCell($sheet->getCell("D{$row}")->getCalculatedValue());
                $villageName = $this->cleanCell($sheet->getCell("E{$row}")->getCalculatedValue());
                $ownerName = $this->cleanCell($sheet->getCell("F{$row}")->getCalculatedValue());
                $fatherHusbandName = $this->cleanCell($sheet->getCell("G{$row}")->getCalculatedValue());
                $registrationNo = $this->cleanCell($sheet->getCell("H{$row}")->getCalculatedValue());
                $pppId = $this->cleanCell($sheet->getCell("I{$row}")->getCalculatedValue());
                $plotNo = $this->cleanCell($sheet->getCell("J{$row}")->getCalculatedValue());

                if ($ownerName === null && $registrationNo === null && $pppId === null) {
                    continue;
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

                $sheetCount++;

                if (count($batch) >= $batchSize) {
                    DB::table('mmgay_3918_hindi')->insert($batch);
                    $totalInserted += count($batch);
                    $batch = [];
                }
            }

            $this->command->info("Prepared {$sheetCount} rows from sheet '{$sheetName}'.");
        }

        if (!empty($batch)) {
            DB::table('mmgay_3918_hindi')->insert($batch);
            $totalInserted += count($batch);
        }

        $spreadsheet->disconnectWorksheets();
        unset($spreadsheet);
        gc_collect_cycles();

        $this->command->info("Successfully seeded {$totalInserted} rows into mmgay_3918_hindi.");
    }

    private function cleanCell(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $trimmed = trim((string) $value);

        return $trimmed === '' ? null : $trimmed;
    }
}
