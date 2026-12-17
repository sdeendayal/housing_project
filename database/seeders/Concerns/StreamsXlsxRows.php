<?php

namespace Database\Seeders\Concerns;

use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use XMLReader;
use ZipArchive;

trait StreamsXlsxRows
{
    /**
     * Stream rows from the first (or named) worksheet of an XLSX file,
     * invoking $onRow(array $mappedRow) for each non-empty data row.
     */
    protected function streamXlsxRows(string $xlsxFile, callable $onRow, ?string $sheetName = null): void
    {
        $sharedStrings = $this->loadXlsxSharedStrings($xlsxFile);
        $sheetEntry = $this->resolveXlsxSheetPath($xlsxFile, $sheetName);

        $xr = new XMLReader();
        if (! $xr->open('zip://' . $xlsxFile . '#' . $sheetEntry)) {
            throw new \RuntimeException("Unable to open worksheet '{$sheetEntry}' in {$xlsxFile}");
        }

        $headersByCol = [];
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

                    if ($this->isXlsxRowEmpty($curRow)) {
                        continue;
                    }

                    $mapped = [];
                    foreach ($headersByCol as $col => $headerName) {
                        if ($headerName !== '') {
                            $mapped[$headerName] = $curRow[$col] ?? null;
                        }
                    }

                    $onRow($mapped);
                }
            }
        }

        $xr->close();
    }

    private function loadXlsxSharedStrings(string $xlsxFile): array
    {
        $zip = new ZipArchive();
        if ($zip->open($xlsxFile) !== true) {
            throw new \RuntimeException("Unable to open Excel archive: {$xlsxFile}");
        }
        $hasSharedStrings = $zip->locateName('xl/sharedStrings.xml') !== false;
        $zip->close();

        if (! $hasSharedStrings) {
            return [];
        }

        $sharedStrings = [];
        $xr = new XMLReader();
        if (! $xr->open('zip://' . $xlsxFile . '#xl/sharedStrings.xml')) {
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
                } elseif ($inSi && ! $inRPh && $xr->name === 't') {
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

    private function resolveXlsxSheetPath(string $xlsxFile, ?string $sheetName = null): string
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
                $targetSheet = $wb->sheets->sheet[0];
                if ($sheetName !== null) {
                    foreach ($wb->sheets->sheet as $sheet) {
                        if ((string) $sheet['name'] === $sheetName) {
                            $targetSheet = $sheet;
                            break;
                        }
                    }
                }
                $rAttrs = $targetSheet->attributes('http://schemas.openxmlformats.org/officeDocument/2006/relationships');
                $rId = (string) ($rAttrs['id'] ?? '');
                foreach ($rels->Relationship as $rel) {
                    if ((string) $rel['Id'] === $rId) {
                        $target = ltrim((string) $rel['Target'], '/');
                        if (! str_starts_with($target, 'xl/')) {
                            $target = 'xl/' . $target;
                        }

                        return $target;
                    }
                }
            }
        }

        return 'xl/worksheets/sheet1.xml';
    }

    private function isXlsxRowEmpty(array $row): bool
    {
        foreach ($row as $value) {
            if (trim((string) $value) !== '') {
                return false;
            }
        }

        return true;
    }

    protected function xlsxValue(array $mapped, string $column, ?string $default = null): ?string
    {
        if (! array_key_exists($column, $mapped) || $mapped[$column] === null) {
            return $default;
        }

        $val = trim((string) $mapped[$column]);
        if ($val === '' || strtolower($val) === 'null') {
            return $default;
        }

        return $val;
    }

    protected function xlsxNullableInt(?string $value): ?int
    {
        if ($value === null || $value === '' || strtolower($value) === 'null') {
            return null;
        }

        return (int) $value;
    }

    protected function xlsxNullableFloat(?string $value): ?float
    {
        if ($value === null || $value === '' || strtolower($value) === 'null') {
            return null;
        }

        return (float) $value;
    }

    protected function xlsxBool(?string $val, bool $default = false): bool
    {
        if ($val === null || $val === '' || strtolower($val) === 'null') {
            return $default;
        }
        $trimmed = strtolower($val);

        return $trimmed === '1' || $trimmed === 'true' || $trimmed === 'yes';
    }

    protected function xlsxDateTime(?string $value): ?string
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
