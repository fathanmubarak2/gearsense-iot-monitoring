<?php

namespace App\Services;

use ZipArchive;

class SimpleXlsxExporter
{
    /**
     * Hasilkan file .xlsx valid dengan lebar kolom otomatis, header beku, dan format angka rapi.
     *
     * @param array<int, string> $headers
     * @param iterable<int, array<int, array{value: mixed, type?: string, style?: int}>> $rows
     * @param array<int, float> $minColWidths
     * @return string Path file sementara .xlsx yang siap dikirim sebagai download
     */
    public static function buildTempFile(array $headers, iterable $rows, array $minColWidths = [], string $sheetName = 'Data'): string
    {
        if (!class_exists(ZipArchive::class)) {
            throw new \RuntimeException('Ekstensi PHP ZipArchive tidak tersedia.');
        }

        $colCount = count($headers);
        $colWidths = [];
        for ($i = 0; $i < $colCount; $i++) {
            $headerLen = mb_strlen((string) $headers[$i], 'UTF-8');
            $minWidth = isset($minColWidths[$i]) ? (float) $minColWidths[$i] : 10.0;
            $colWidths[$i] = max($minWidth, (float) ($headerLen + 5));
        }

        $sheetXmlPath = tempnam(sys_get_temp_dir(), 'gs_sheet_');
        $xlsxPath = tempnam(sys_get_temp_dir(), 'gs_xlsx_');
        if ($sheetXmlPath === false || $xlsxPath === false) {
            throw new \RuntimeException('Gagal membuat berkas sementara ekspor Excel.');
        }

        $sheetBodyPath = tempnam(sys_get_temp_dir(), 'gs_rows_');
        if ($sheetBodyPath === false) {
            @unlink($sheetXmlPath);
            @unlink($xlsxPath);
            throw new \RuntimeException('Gagal membuat buffer baris Excel.');
        }

        $bodyHandle = fopen($sheetBodyPath, 'wb');
        if (!$bodyHandle) {
            @unlink($sheetXmlPath);
            @unlink($xlsxPath);
            @unlink($sheetBodyPath);
            throw new \RuntimeException('Gagal membuka buffer penulisan Excel.');
        }

        // Baris 1: Header
        fwrite($bodyHandle, '<row r="1" ht="24" customHeight="1">');
        foreach ($headers as $colIdx => $label) {
            $colRef = self::columnLetter($colIdx) . '1';
            fwrite($bodyHandle, '<c r="' . $colRef . '" t="inlineStr" s="1"><is><t>' . self::escapeXml((string) $label) . '</t></is></c>');
        }
        fwrite($bodyHandle, '</row>');

        // Baris 2..N: Data
        $rowNumber = 1;
        foreach ($rows as $rowCells) {
            $rowNumber++;
            fwrite($bodyHandle, '<row r="' . $rowNumber . '" ht="20" customHeight="1">');
            for ($colIdx = 0; $colIdx < $colCount; $colIdx++) {
                $cell = $rowCells[$colIdx] ?? ['value' => '', 'type' => 'string', 'style' => 0];
                $rawValue = $cell['value'] ?? '';
                $type = $cell['type'] ?? 'string';
                $style = (int) ($cell['style'] ?? 0);
                $colRef = self::columnLetter($colIdx) . $rowNumber;

                if ($type === 'number' && is_numeric($rawValue)) {
                    $numStr = (string) $rawValue;
                    $displayLen = mb_strlen($numStr, 'UTF-8') + 3;
                    if ($displayLen > $colWidths[$colIdx]) {
                        $colWidths[$colIdx] = min(48.0, (float) $displayLen);
                    }
                    fwrite($bodyHandle, '<c r="' . $colRef . '" s="' . $style . '"><v>' . $numStr . '</v></c>');
                } else {
                    $text = (string) $rawValue;
                    $displayLen = mb_strlen($text, 'UTF-8') + 4;
                    if ($displayLen > $colWidths[$colIdx]) {
                        $colWidths[$colIdx] = min(48.0, (float) $displayLen);
                    }
                    fwrite($bodyHandle, '<c r="' . $colRef . '" t="inlineStr" s="' . $style . '"><is><t>' . self::escapeXml($text) . '</t></is></c>');
                }
            }
            fwrite($bodyHandle, '</row>');
        }
        fclose($bodyHandle);

        // Tulis worksheet lengkap dengan lebar kolom otomatis & freeze header row
        $sheetHandle = fopen($sheetXmlPath, 'wb');
        fwrite($sheetHandle, '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n");
        fwrite($sheetHandle, '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">');
        fwrite($sheetHandle, '<sheetViews><sheetView workbookViewId="0"><pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>');
        fwrite($sheetHandle, '<sheetFormatPr defaultRowHeight="20"/>');
        fwrite($sheetHandle, '<cols>');
        foreach ($colWidths as $idx => $width) {
            $colNum = $idx + 1;
            $wFormatted = number_format(min(48.0, max(10.0, $width)), 2, '.', '');
            fwrite($sheetHandle, '<col min="' . $colNum . '" max="' . $colNum . '" width="' . $wFormatted . '" bestFit="1" customWidth="1"/>');
        }
        fwrite($sheetHandle, '</cols>');
        fwrite($sheetHandle, '<sheetData>');

        $readBody = fopen($sheetBodyPath, 'rb');
        while (!feof($readBody)) {
            fwrite($sheetHandle, fread($readBody, 65536));
        }
        fclose($readBody);
        @unlink($sheetBodyPath);

        fwrite($sheetHandle, '</sheetData>');
        fwrite($sheetHandle, '</worksheet>');
        fclose($sheetHandle);

        $zip = new ZipArchive();
        if ($zip->open($xlsxPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            @unlink($sheetXmlPath);
            @unlink($xlsxPath);
            throw new \RuntimeException('Gagal mengompresi arsip XLSX.');
        }

        $zip->addFromString('[Content_Types].xml', self::contentTypesXml());
        $zip->addFromString('_rels/.rels', self::rootRelsXml());
        $zip->addFromString('xl/workbook.xml', self::workbookXml($sheetName));
        $zip->addFromString('xl/_rels/workbook.xml.rels', self::workbookRelsXml());
        $zip->addFromString('xl/styles.xml', self::stylesXml());
        $zip->addFile($sheetXmlPath, 'xl/worksheets/sheet1.xml');
        $zip->close();

        @unlink($sheetXmlPath);

        return $xlsxPath;
    }

    public static function columnLetter(int $zeroBasedIndex): string
    {
        $index = $zeroBasedIndex;
        $letter = '';
        while ($index >= 0) {
            $letter = chr(($index % 26) + 65) . $letter;
            $index = intdiv($index, 26) - 1;
        }
        return $letter;
    }

    protected static function escapeXml(string $text): string
    {
        $clean = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', $text);
        return htmlspecialchars($clean ?? '', ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    protected static function contentTypesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '</Types>';
    }

    protected static function rootRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';
    }

    protected static function workbookXml(string $sheetName): string
    {
        $safeName = mb_substr(preg_replace('/[:\\\\\/?*\[\]]/', '', $sheetName) ?: 'Data', 0, 31, 'UTF-8');
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="' . self::escapeXml($safeName) . '" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>';
    }

    protected static function workbookRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';
    }

    protected static function stylesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<numFmts count="3">'
            . '<numFmt numFmtId="164" formatCode="0.0000"/>'
            . '<numFmt numFmtId="165" formatCode="0.00"/>'
            . '<numFmt numFmtId="166" formatCode="0"/>'
            . '</numFmts>'
            . '<fonts count="2">'
            . '<font><sz val="11"/><color rgb="FF000000"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FF000000"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="2">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '</fills>'
            . '<borders count="1">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="6">'
            // 0: Teks kiri polos
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            // 1: Header tebal polos tanpa warna
            . '<xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            // 2: Teks tengah (Timestamp, Condition)
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            // 3: Angka 4 desimal (WL_z, P2P_z, WL_y)
            . '<xf numFmtId="164" fontId="0" fillId="0" borderId="0" xfId="0" applyNumberFormat="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            // 4: Angka 2 desimal (RF Score, Confidence)
            . '<xf numFmtId="165" fontId="0" fillId="0" borderId="0" xfId="0" applyNumberFormat="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            // 5: Integer (ID, Sampling Rate)
            . '<xf numFmtId="166" fontId="0" fillId="0" borderId="0" xfId="0" applyNumberFormat="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '</cellXfs>'
            . '</styleSheet>';
    }
}
