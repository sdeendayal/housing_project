<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Database\Seeders\Concerns\DisablesForeignKeyChecks;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use XMLReader;
use ZipArchive;

class OwnerMasterSeeder extends Seeder
{
    use DisablesForeignKeyChecks;

    private const CHUNK_SIZE = 1000;

    public function run(): void
    {
        ini_set('memory_limit', '1024M');

        $xlsxFile = database_path('seeders/data/owners/Ownermaster_v1 (1).xlsx');
        if (!file_exists($xlsxFile)) {
            throw new \RuntimeException("Owner master Excel file not found: {$xlsxFile}");
        }

        $sharedStrings = $this->loadSharedStrings($xlsxFile);
        $sheetEntry = $this->resolveFirstSheetPath($xlsxFile);

        $imported = $this->withoutForeignKeyChecks(function () use ($xlsxFile, $sheetEntry, $sharedStrings) {
            DB::table('ownermaster')->truncate();

            $xr = new XMLReader();
            if (!$xr->open('zip://' . $xlsxFile . '#' . $sheetEntry)) {
                throw new \RuntimeException("Unable to open worksheet '{$sheetEntry}' in {$xlsxFile}");
            }

            $headersByCol = [];
            $buffer = [];
            $importedCount = 0;

            $curRowIdx = 0;
            $curRow = [];
            $curCol = '';
            $curType = '';
            $inV = false;
            $inIs = false;
            $curVal = '';

            while ($xr->read()) {
                if ($xr->nodeType === XMLReader::ELEMENT) {
                    if ($xr->name === 'row') {
                        $curRow = [];
                        $curRowIdx++;
                    } elseif ($xr->name === 'c') {
                        $ref = (string) ($xr->getAttribute('r') ?? '');
                        $curCol = preg_replace('/[0-9]+/', '', $ref);
                        $curType = (string) ($xr->getAttribute('t') ?? '');
                        $curVal = '';
                    } elseif ($xr->name === 'v') {
                        $inV = true;
                        $curVal = '';
                    } elseif ($xr->name === 'is') {
                        $inIs = true;
                        $curVal = '';
                    }
                } elseif (
                    $xr->nodeType === XMLReader::TEXT
                    || $xr->nodeType === XMLReader::CDATA
                    || $xr->nodeType === XMLReader::SIGNIFICANT_WHITESPACE
                ) {
                    if ($inV || $inIs) {
                        $curVal .= $xr->value;
                    }
                } elseif ($xr->nodeType === XMLReader::END_ELEMENT) {
                    if ($xr->name === 'v') {
                        $inV = false;
                    } elseif ($xr->name === 'is') {
                        $inIs = false;
                    } elseif ($xr->name === 'c') {
                        if ($curType === 's' && $curVal !== '' && isset($sharedStrings[(int) $curVal])) {
                            $curVal = $sharedStrings[(int) $curVal];
                        }
                        if ($curCol !== '') {
                            $curRow[$curCol] = $curVal;
                        }
                    } elseif ($xr->name === 'row') {
                        if ($curRowIdx === 1) {
                            foreach ($curRow as $col => $headerName) {
                                $headersByCol[$col] = trim((string) $headerName);
                            }
                            continue;
                        }

                        if ($this->isRowEmpty($curRow)) {
                            continue;
                        }

                        $mapped = [];
                        foreach ($headersByCol as $col => $headerName) {
                            if ($headerName !== '') {
                                $mapped[$headerName] = $curRow[$col] ?? null;
                            }
                        }

                        $isApproved = array_key_exists('IsApproved', $mapped)
                            ? $this->parseBool($this->getValue($mapped, 'IsApproved'))
                            : (rand(1, 100) <= 40);

                        $isPaid = array_key_exists('IsPaid', $mapped)
                            ? $this->parseBool($this->getValue($mapped, 'IsPaid'))
                            : ($isApproved && (rand(1, 100) <= 50));

                        $isPaymentApproved = array_key_exists('IsPaymentApproved', $mapped)
                            ? $this->parseBool($this->getValue($mapped, 'IsPaymentApproved'))
                            : $isPaid;

                        $buffer[] = [
                            'OwnerId' => $this->nullableInt($this->getValue($mapped, 'OwnerId')),
                            'OwnerName' => $this->getValue($mapped, 'OwnerName', ''),
                            'Relation' => $this->getValue($mapped, 'Relation'),
                            'FatherHusbandName' => $this->getValue($mapped, 'FatherHusbandName'),
                            'Gender' => $this->getValue($mapped, 'Gender'),
                            'FlatId' => $this->nullableInt($this->getValue($mapped, 'FlatId')) ?? 0,
                            'DistrictId' => $this->nullableInt($this->getValue($mapped, 'DistrictId')),
                            'BlockId' => $this->nullableInt($this->getValue($mapped, 'BlockId')),
                            'VillageId' => $this->nullableInt($this->getValue($mapped, 'VillageId')),
                            'OwnerAddress' => $this->getValue($mapped, 'OwnerAddress'),
                            'RegistrationNo' => $this->getValue($mapped, 'RegistrationNo'),
                            'PPPId' => $this->getValue($mapped, 'PPPId'),
                            'MemberId' => $this->getValue($mapped, 'MemberId'),
                            'Caste' => $this->getValue($mapped, 'Caste'),
                            'MobileNo' => $this->getValue($mapped, 'MobileNo'),
                            'CompanyId' => $this->nullableInt($this->getValue($mapped, 'CompanyId')),
                            'Phase' => $this->nullableInt($this->getValue($mapped, 'Phase')),
                            'IsApproved' => $isApproved,
                            'IsRejected' => $this->parseBool($this->getValue($mapped, 'IsRejected')),
                            'IsDcReconsidered' => $this->parseBool($this->getValue($mapped, 'IsDcReconsidered')),
                            'DCReOpenedCount' => $this->nullableInt($this->getValue($mapped, 'DCReOpenedCount')) ?? 0,
                            'IsPaid' => $isPaid,
                            'IsPaymentApproved' => $isPaymentApproved,
                            'IsAllotmentCancelled' => $this->parseBool($this->getValue($mapped, 'IsAllotmentCancelled')),
                            'Remarks' => $this->getValue($mapped, 'Remarks'),
                            'DCRemarks' => $this->getValue($mapped, 'DCRemarks'),
                            'CreatedBy' => $this->nullableInt($this->getValue($mapped, 'CreatedBy')),
                            'CreatedDate' => $this->parseExcelDateTime($this->getValue($mapped, 'CreatedDate')),
                            'UpdatedBy' => $this->nullableInt($this->getValue($mapped, 'UpdatedBy')),
                            'UpdatedDate' => $this->parseExcelDateTime($this->getValue($mapped, 'UpdatedDate')),
                            'property_type' => $this->getValue($mapped, 'property_type') ?? 'plot',
                        ];

                        if (count($buffer) >= self::CHUNK_SIZE) {
                            DB::table('ownermaster')->insert($buffer);
                            $importedCount += count($buffer);
                            $buffer = [];
                        }
                    }
                }
            }

            $xr->close();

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

    private function loadSharedStrings(string $xlsxFile): array
    {
        $zip = new ZipArchive();
        if ($zip->open($xlsxFile) !== true) {
            throw new \RuntimeException("Unable to open Excel archive: {$xlsxFile}");
        }
        $hasSharedStrings = $zip->locateName('xl/sharedStrings.xml') !== false;
        $zip->close();

        if (!$hasSharedStrings) {
            return [];
        }

        $sharedStrings = [];
        $xr = new XMLReader();
        if (!$xr->open('zip://' . $xlsxFile . '#xl/sharedStrings.xml')) {
            return [];
        }

        $inSi = false;
        $inT = false;
        $inRPh = false;
        $curText = '';

        while ($xr->read()) {
            if ($xr->nodeType === XMLReader::ELEMENT) {
                if ($xr->name === 'si') {
                    $inSi = true;
                    $curText = '';
                } elseif ($inSi && $xr->name === 'rPh') {
                    $inRPh = true;
                } elseif ($inSi && !$inRPh && $xr->name === 't') {
                    $inT = true;
                }
            } elseif (
                $xr->nodeType === XMLReader::TEXT
                || $xr->nodeType === XMLReader::CDATA
                || $xr->nodeType === XMLReader::SIGNIFICANT_WHITESPACE
            ) {
                if ($inT) {
                    $curText .= $xr->value;
                }
            } elseif ($xr->nodeType === XMLReader::END_ELEMENT) {
                if ($xr->name === 't') {
                    $inT = false;
                } elseif ($xr->name === 'rPh') {
                    $inRPh = false;
                } elseif ($xr->name === 'si') {
                    $sharedStrings[] = $curText;
                    $inSi = false;
                }
            }
        }

        $xr->close();

        return $sharedStrings;
    }

    private function resolveFirstSheetPath(string $xlsxFile): string
    {
        $zip = new ZipArchive();
        if ($zip->open($xlsxFile) !== true) {
            return 'xl/worksheets/sheet1.xml';
        }

        $wbXml = $zip->getFromName('xl/workbook.xml');
        $relsXml = $zip->getFromName('xl/_rels/workbook.xml.rels');
        $zip->close();

        if ($wbXml && $relsXml) {
            $wb = @simplexml_load_string($wbXml);
            $rels = @simplexml_load_string($relsXml);
            if ($wb && $rels && isset($wb->sheets->sheet[0])) {
                $rAttrs = $wb->sheets->sheet[0]->attributes('http://schemas.openxmlformats.org/officeDocument/2006/relationships');
                $rId = (string) ($rAttrs['id'] ?? '');
                foreach ($rels->Relationship as $rel) {
                    if ((string) $rel['Id'] === $rId) {
                        $target = ltrim((string) $rel['Target'], '/');
                        if (!str_starts_with($target, 'xl/')) {
                            $target = 'xl/' . $target;
                        }
                        return $target;
                    }
                }
            }
        }

        return 'xl/worksheets/sheet1.xml';
    }

    private function isRowEmpty(array $row): bool
    {
        foreach ($row as $value) {
            if (trim((string) $value) !== '') {
                return false;
            }
        }

        return true;
    }

    private function getValue(array $mapped, string $column, ?string $default = null): ?string
    {
        if (!array_key_exists($column, $mapped) || $mapped[$column] === null) {
            return $default;
        }

        $val = trim((string) $mapped[$column]);
        if ($val === '' || strtolower($val) === 'null') {
            return $default;
        }

        return $val;
    }

    private function nullableInt(?string $value): ?int
    {
        if ($value === null || $value === '' || strtolower($value) === 'null') {
            return null;
        }

        return (int) $value;
    }

    private function parseBool(?string $val, bool $default = false): bool
    {
        if ($val === null || $val === '' || strtolower($val) === 'null') {
            return $default;
        }
        $trimmed = strtolower($val);

        return $trimmed === '1' || $trimmed === 'true' || $trimmed === 'yes';
    }

    private function parseExcelDateTime(?string $value): ?string
    {
        if ($value === null || $value === '' || strtolower($value) === 'null') {
            return null;
        }

        if (is_numeric($value)) {
            try {
                return ExcelDate::excelToDateTimeObject((float) $value)->format('Y-m-d H:i:s');
            } catch (\Throwable) {
                return null;
            }
        }

        try {
            return Carbon::createFromFormat('d-m-Y', $value)->format('Y-m-d H:i:s');
        } catch (\Throwable) {
            try {
                return Carbon::parse($value)->format('Y-m-d H:i:s');
            } catch (\Throwable) {
                return null;
            }
        }
    }
}
