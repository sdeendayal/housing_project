<?php

namespace Database\Seeders;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use PhpOffice\PhpSpreadsheet\IOFactory;

class EwsAllottedCastCategorySeeder extends Seeder
{
    /**
     * Populate ews_allotted_8.cast_category from 544_4211_categorywise_detail_v1 (1) (1).xlsx.
     */
    public function run(): void
    {
        ini_set('memory_limit', '1G');
        set_time_limit(0);

        if (!Schema::hasTable('ews_allotted_8')) {
            $this->command->warn("Table 'ews_allotted_8' does not exist. Skipping cast_category sync.");
            return;
        }

        if (!Schema::hasColumn('ews_allotted_8', 'cast_category')) {
            $this->command->info("Adding 'cast_category' column to 'ews_allotted_8' table...");
            Schema::table('ews_allotted_8', function (Blueprint $table) {
                $table->string('cast_category', 100)->nullable()->index()->after('flat_no');
            });
        }

        $excelPath = $this->resolveExcelPath();
        if ($excelPath === null) {
            $this->command->error("Category Excel file not found in Downloads or database/seeders/data.");
            return;
        }

        $this->command->info("Loading category mappings from: {$excelPath}");
        $lookups = $this->buildLookupMaps($excelPath);

        if (empty($lookups['byApp']) && empty($lookups['byFlatMobile']) && empty($lookups['byFlatName'])) {
            $this->command->warn("No valid category records found in Excel file.");
            return;
        }

        $matchedCount = 0;
        $updatedCount = 0;
        $unmatchedCount = 0;
        $now = now();

        DB::transaction(function () use ($lookups, &$matchedCount, &$updatedCount, &$unmatchedCount, $now) {
            DB::table('ews_allotted_8')
                ->select(['id', 'application_number', 'flat_no', 'mobile_number', 'full_name', 'cast_category'])
                ->orderBy('id')
                ->chunkById(500, function ($rows) use ($lookups, &$matchedCount, &$updatedCount, &$unmatchedCount, $now) {
                    foreach ($rows as $row) {
                        $category = $this->findCategoryForRow($row, $lookups);
                        if ($category === null) {
                            $unmatchedCount++;
                            continue;
                        }

                        $matchedCount++;
                        if ($row->cast_category !== $category) {
                            DB::table('ews_allotted_8')
                                ->where('id', $row->id)
                                ->update([
                                    'cast_category' => $category,
                                    'updated_at' => $now,
                                ]);
                            $updatedCount++;
                        }
                    }
                });
        });

        $this->command->info(
            "Cast category sync complete for ews_allotted_8: matched={$matchedCount}, updated={$updatedCount}, unmatched={$unmatchedCount}."
        );
    }

    /**
     * Resolve the source Excel file path, preferring Downloads and falling back to project seeders/data.
     */
    private function resolveExcelPath(): ?string
    {
        $candidates = [
            'C:/Users/hp/Downloads/544_4211_categorywise_detail_v1 (1) (1).xlsx',
            database_path('seeders/data/544_4211_categorywise_detail_v1 (1) (1).xlsx'),
        ];

        foreach ($candidates as $path) {
            if (is_file($path)) {
                return $path;
            }
        }

        return null;
    }

    /**
     * Read the Excel workbook and build lookup maps by application_number and secondary keys.
     *
     * @return array{byApp: array<string, string>, byFlatMobile: array<string, string>, byFlatName: array<string, string>}
     */
    private function buildLookupMaps(string $excelPath): array
    {
        $reader = IOFactory::createReaderForFile($excelPath);
        $reader->setReadDataOnly(true);
        $spreadsheet = $reader->load($excelPath);

        $sheet = $spreadsheet->getSheetByName('Sheet1') ?? $spreadsheet->getSheet(0);
        $headerMap = [];
        $byApp = [];
        $byFlatMobile = [];
        $byFlatName = [];

        foreach ($sheet->getRowIterator() as $rowIndex => $row) {
            $rowValues = [];
            foreach ($row->getCellIterator() as $colLetter => $cell) {
                $rowValues[$colLetter] = $this->cleanText($cell->getValue());
            }

            if ($rowIndex === 1) {
                foreach ($rowValues as $colLetter => $headerName) {
                    if ($headerName !== null) {
                        $headerMap[strtolower($headerName)] = $colLetter;
                    }
                }
                continue;
            }

            $category = $this->getColumnValue($rowValues, $headerMap, ['castecategoryname', 'cast_category', 'category']);
            if ($category === null) {
                continue;
            }

            $appNo = $this->getColumnValue($rowValues, $headerMap, ['application_number', 'applicationno']);
            if ($appNo !== null) {
                $byApp[$appNo] = $category;
            }

            $flatNo = $this->normalizeKey($this->getColumnValue($rowValues, $headerMap, ['flat_plotno', 'flat_no']));
            $mobile = $this->normalizeKey($this->getColumnValue($rowValues, $headerMap, ['mobileno', 'mobile_number']));
            $fullName = $this->normalizeKey($this->getColumnValue($rowValues, $headerMap, ['membername', 'full_name']));

            if ($flatNo !== '' && $mobile !== '') {
                $byFlatMobile[$flatNo . '|' . $mobile] = $category;
            }

            if ($flatNo !== '' && $fullName !== '') {
                $byFlatName[$flatNo . '|' . $fullName] = $category;
            }
        }

        $spreadsheet->disconnectWorksheets();
        unset($spreadsheet);

        return compact('byApp', 'byFlatMobile', 'byFlatName');
    }

    /**
     * Match a single ews_allotted_8 record against the Excel lookup maps.
     */
    private function findCategoryForRow(object $row, array $lookups): ?string
    {
        $appNo = $this->cleanText($row->application_number ?? null);
        if ($appNo !== null && isset($lookups['byApp'][$appNo])) {
            return $lookups['byApp'][$appNo];
        }

        $flatNo = $this->normalizeKey($this->cleanText($row->flat_no ?? null));
        $mobile = $this->normalizeKey($this->cleanText($row->mobile_number ?? null));
        if ($flatNo !== '' && $mobile !== '' && isset($lookups['byFlatMobile'][$flatNo . '|' . $mobile])) {
            return $lookups['byFlatMobile'][$flatNo . '|' . $mobile];
        }

        $fullName = $this->normalizeKey($this->cleanText($row->full_name ?? null));
        if ($flatNo !== '' && $fullName !== '' && isset($lookups['byFlatName'][$flatNo . '|' . $fullName])) {
            return $lookups['byFlatName'][$flatNo . '|' . $fullName];
        }

        return null;
    }

    /**
     * Extract a cleaned value from the row using candidate header names.
     */
    private function getColumnValue(array $rowValues, array $headerMap, array $candidates): ?string
    {
        foreach ($candidates as $candidate) {
            if (isset($headerMap[$candidate])) {
                $colLetter = $headerMap[$candidate];
                return $rowValues[$colLetter] ?? null;
            }
        }

        return null;
    }

    private function cleanText(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $trimmed = trim((string) $value);
        if ($trimmed === '' || strcasecmp($trimmed, 'null') === 0) {
            return null;
        }

        return $trimmed;
    }

    private function normalizeKey(?string $value): string
    {
        if ($value === null) {
            return '';
        }

        return strtoupper((string) preg_replace('/\s+/', ' ', trim($value)));
    }
}
