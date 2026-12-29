<?php

namespace App\Services;

use RuntimeException;
use ZipArchive;

class XlsxFile
{
    private const NS = 'http://schemas.openxmlformats.org/';

    private $sheet;
    private $sheet_path;
    private $row = 0;

    public function __construct(array $columns)
    {
        $this->sheet_path = tempnam(sys_get_temp_dir(), 'sheet');
        $this->sheet      = fopen($this->sheet_path, 'w');

        $cols = '';
        foreach (array_values($columns) as $i => $width) {
            $cols .= '<col min="' . ($i + 1) . '" max="' . ($i + 1) . '" width="' . $width . '" customWidth="1"/>';
        }
        fwrite($this->sheet, '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><worksheet xmlns="' . self::NS . 'spreadsheetml/2006/main">'
            . '<sheetViews><sheetView workbookViewId="0"><pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>'
            . '<sheetFormatPr defaultRowHeight="15"/><cols>' . $cols . '</cols><sheetData>');
        $this->add(array_keys($columns), 1);
    }

    public function add(array $values, $style = 0)
    {
        $this->row++;
        $cells = '';
        foreach (array_values($values) as $i => $value) {
            $cell = $this->letter($i) . $this->row;
            if (is_int($value) || is_float($value)) {
                $cells .= '<c r="' . $cell . '" s="' . (is_float($value) ? 2 : $style) . '"><v>' . $value . '</v></c>';
            } elseif ((string) $value !== '') {
                $cells .= '<c r="' . $cell . '" s="' . $style . '" t="inlineStr"><is><t xml:space="preserve">' . $this->escape($value) . '</t></is></c>';
            }
        }
        fwrite($this->sheet, '<row r="' . $this->row . '" ht="15" customHeight="1">' . $cells . '</row>');
    }

    public function save()
    {
        fwrite($this->sheet, '</sheetData></worksheet>');
        fclose($this->sheet);

        $path = tempnam(sys_get_temp_dir(), 'xlsx');
        $zip  = new ZipArchive();
        if ($zip->open($path, ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Fail Excel tidak dapat dibuat');
        }
        $head = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
        $type = 'application/vnd.openxmlformats-officedocument.spreadsheetml.';
        $rel  = self::NS . 'officeDocument/2006/relationships';
        $zip->addFromString('[Content_Types].xml', $head . '<Types xmlns="' . self::NS . 'package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="' . $type . 'sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="' . $type . 'worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="' . $type . 'styles+xml"/></Types>');
        $zip->addFromString('_rels/.rels', $head . '<Relationships xmlns="' . self::NS . 'package/2006/relationships"><Relationship Id="rId1" Type="' . $rel . '/officeDocument" Target="xl/workbook.xml"/></Relationships>');
        $zip->addFromString('xl/workbook.xml', $head . '<workbook xmlns="' . self::NS . 'spreadsheetml/2006/main" xmlns:r="' . $rel . '"><sheets><sheet name="Senarai Bayaran" sheetId="1" r:id="rId1"/></sheets></workbook>');
        $zip->addFromString('xl/_rels/workbook.xml.rels', $head . '<Relationships xmlns="' . self::NS . 'package/2006/relationships"><Relationship Id="rId1" Type="' . $rel . '/worksheet" Target="worksheets/sheet1.xml"/><Relationship Id="rId2" Type="' . $rel . '/styles" Target="styles.xml"/></Relationships>');
        $zip->addFromString('xl/styles.xml', $head . '<styleSheet xmlns="' . self::NS . 'spreadsheetml/2006/main">'
            . '<fonts count="2"><font><sz val="11"/><name val="Arial"/></font><font><b/><sz val="11"/><name val="Arial"/></font></fonts>'
            . '<fills count="2"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill></fills>'
            . '<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders><cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="3"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/><xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1"/><xf numFmtId="4" fontId="0" fillId="0" borderId="0" xfId="0" applyNumberFormat="1"/></cellXfs><cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles></styleSheet>');
        $zip->addFile($this->sheet_path, 'xl/worksheets/sheet1.xml');
        $closed = $zip->close();
        unlink($this->sheet_path);
        if (!$closed) {
            throw new RuntimeException('Fail Excel tidak dapat dibuat');
        }
        return $path;
    }

    private function letter($index)
    {
        $letter = '';
        for ($index++; $index > 0; $index = intdiv($index - 1, 26)) {
            $letter = chr(65 + ($index - 1) % 26) . $letter;
        }
        return $letter;
    }

    private function escape($value)
    {
        $value = preg_replace('/[^\x{9}\x{A}\x{D}\x{20}-\x{D7FF}\x{E000}-\x{FFFD}\x{10000}-\x{10FFFF}]/u', '', mb_convert_encoding((string) $value, 'UTF-8', 'UTF-8'));
        return htmlspecialchars(mb_substr($value, 0, 32767), ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}
