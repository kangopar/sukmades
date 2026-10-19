<?php

declare(strict_types=1);

namespace App\Domain\Reporting;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

/**
 * Tiga lembar Excel sesuai template pelaporan mandiri IKM: matriks, rekapitulasi, dan penyamaan.
 */
final class IndicatorMatrixWorkbook
{
    /**
     * @param  list<array{level0: string, level1: string, level2: string, layanan: string, values: list<?float>, ikm: ?float, responden: int}>  $rows
     */
    public function render(array $rows): string
    {
        $book = new Spreadsheet;
        $book->getProperties()
            ->setTitle('Matriks pelaporan mandiri SUKMADES')
            ->setCreator('SUKMADES');
        $this->matrix($book->getActiveSheet(), $rows);
        $this->recap($book->createSheet(), $rows);
        $this->crosswalk($book->createSheet());
        $book->setActiveSheetIndex(0);

        $writer = new Xlsx($book);
        ob_start();
        $writer->save('php://output');
        $contents = ob_get_clean();

        return is_string($contents) ? $contents : '';
    }

    /**
     * @param  list<array{level0: string, level1: string, level2: string, layanan: string, values: list<?float>, ikm: ?float, responden: int}>  $rows
     */
    private function matrix(Worksheet $sheet, array $rows): void
    {
        $sheet->setTitle('Matriks');
        $groups = [
            'A' => 'No',
            'B' => 'Level 0',
            'C' => 'Level 1',
            'D' => 'Level 2',
            'E' => 'Jenis Layanan',
            'J' => 'Waktu',
            'K' => 'Biaya',
            'L' => 'Produk',
            'M' => 'Kompetensi',
            'N' => 'Perilaku',
            'O' => 'Aduan',
            'P' => 'Sarpras',
            'Q' => 'Diskriminasi Layanan',
            'R' => 'Kecurangan Pelayanan',
            'S' => 'Penerimaan Di Luar Ketentuan',
            'T' => 'Pungutan Liar',
            'U' => 'Percaloan',
            'V' => 'IPKP',
            'W' => 'Jumlah Responden',
        ];

        foreach ($groups as $column => $label) {
            $sheet->setCellValue($column.'1', $label);
        }

        $sheet->setCellValue('F1', 'Persyaratan');
        $sheet->setCellValue('H1', 'Sistem, Mekanisme, dan Prosedur');
        $questions = [
            'F' => 'Informasi pelayanan tersedia melalui media elektronik maupun nonelektronik',
            'G' => 'Persyaratan yang diminta sesuai dengan yang diinformasikan',
            'H' => 'Standar dan prosedur layanan diinformasikan dengan jelas',
            'I' => 'Prosedur/Alur layanan mudah dipahami dan dilakukan',
            'J' => 'Jangka waktu layanan sesuai dengan yang diinformasikan',
            'K' => 'Biaya layanan sesuai dengan yang diinformasikan',
            'L' => 'Produk layanan yang diterima sesuai dengan yang dipublikasikan',
            'M' => 'Aplikasi sistem pelayanan merespon kebutuhan dengan cepat (membuka halaman, konten, pencarian informasi, unduh/unggah)',
            'N' => 'Fitur pada aplikasi sistem layanan mudah digunakan',
            'O' => 'Layanan konsultasi dan pengaduan mudah diakses',
            'P' => 'Sistem layanan online nyaman dan mudah digunakan',
            'Q' => 'Saya dilayani secara adil tanpa diskriminasi',
            'R' => 'Layanan diberikan sesuai prosedur tanpa adanya kecurangan',
            'S' => 'Pelayanan diberikan tanpa imbalan uang, barang, atau fasilitas di luar aturan',
            'T' => 'Tidak ada pungutan liar (pungli) dalam pelayanan',
            'U' => 'Tidak ada percaloan/perantara tidak resmi dalam pelayanan',
        ];

        foreach ($questions as $column => $label) {
            $sheet->setCellValue($column.'2', $label);
        }

        foreach (['A', 'B', 'C', 'D', 'E', 'V', 'W'] as $column) {
            $sheet->mergeCells($column.'1:'.$column.'2');
        }

        $sheet->mergeCells('F1:G1');
        $sheet->mergeCells('H1:I1');
        $line = 3;

        foreach ($rows as $index => $row) {
            $sheet->setCellValue('A'.$line, $index + 1);
            $sheet->setCellValue('B'.$line, $row['level0']);
            $sheet->setCellValue('C'.$line, $row['level1']);
            $sheet->setCellValue('D'.$line, $row['level2']);
            $sheet->setCellValue('E'.$line, $row['layanan']);

            foreach ($row['values'] as $offset => $value) {
                if ($value === null) {
                    continue;
                }

                $sheet->setCellValue([$offset + 6, $line], $value);
            }

            if ($row['ikm'] !== null) {
                $sheet->setCellValue('V'.$line, $row['ikm']);
            }

            $sheet->setCellValue('W'.$line, $row['responden']);
            $line++;
        }

        $last = max(2, $line - 1);
        $sheet->getStyle('F3:V'.$last)->getNumberFormat()->setFormatCode('0.00');
        $sheet->getStyle('A1:W2')->getFont()->setBold(true);
        $sheet->getStyle('A1:W2')->getAlignment()->setWrapText(true)->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A1:W'.$last)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        $sheet->getRowDimension(2)->setRowHeight(48);
        $sheet->freezePane('A3');
        $sheet->getColumnDimension('A')->setWidth(6);
        $sheet->getColumnDimension('W')->setWidth(18);

        foreach (range('B', 'U') as $column) {
            $sheet->getColumnDimension($column)->setWidth($column < 'F' ? 28 : 16);
        }

        $sheet->getColumnDimension('V')->setWidth(12);
    }

    /**
     * @param  list<array{level0: string, level1: string, level2: string, layanan: string, values: list<?float>, ikm: ?float, responden: int}>  $rows
     */
    private function recap(Worksheet $sheet, array $rows): void
    {
        $sheet->setTitle('Hasil Rekapitulasi');
        $headers = ['Level 0', 'Level 1', 'Level 2', 'Jenis Layanan', 'AVERAGE of Persyaratan', 'AVERAGE of Sistem, Mekanisme, dan Prosedur'];

        foreach ($headers as $index => $label) {
            $sheet->setCellValue([$index + 1, 1], $label);
        }

        $line = 2;

        foreach ($rows as $row) {
            $sheet->setCellValue('A'.$line, $row['level0']);
            $sheet->setCellValue('B'.$line, $row['level1']);
            $sheet->setCellValue('C'.$line, $row['level2']);
            $sheet->setCellValue('D'.$line, $row['layanan']);
            $persyaratan = $this->average($row['values'][0] ?? null, $row['values'][1] ?? null);
            $sistem = $this->average($row['values'][2] ?? null, $row['values'][3] ?? null);

            if ($persyaratan !== null) {
                $sheet->setCellValue('E'.$line, $persyaratan);
            }

            if ($sistem !== null) {
                $sheet->setCellValue('F'.$line, $sistem);
            }

            $line++;
        }

        $last = max(1, $line - 1);
        $sheet->getStyle('E2:F'.$last)->getNumberFormat()->setFormatCode('0.00');
        $sheet->getStyle('A1:F1')->getFont()->setBold(true);
        $sheet->getStyle('A1:F1')->getAlignment()->setWrapText(true);
        $sheet->getStyle('A1:F'.$last)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        foreach (range('A', 'F') as $column) {
            $sheet->getColumnDimension($column)->setWidth(32);
        }
    }

    private function crosswalk(Worksheet $sheet): void
    {
        $sheet->setTitle('Penyamaan Indikator Survei');
        $sheet->setCellValue('A1', 'Kuesioner Offline');
        $sheet->setCellValue('A2', 'Pemetaan 16 kolom template ke unsur SPKP dan SPAK. Bukan 16 pertanyaan baru. Kolom IPKP pada lembar Matriks mengisi slot yang template namai IKM, dan bukan gabungan dengan IPAK.');
        $sheet->setCellValue('B1', '16 Variabel');
        $sheet->setCellValue('A3', '#');
        $sheet->setCellValue('B3', 'Unsur');
        $sheet->setCellValue('C3', 'Bulk Data (SIPP)');
        $sheet->setCellValue('D3', 'Pertanyaan (Template Matriks Pelaporan Mandiri IKM RB)');
        $rows = [
            [1, 'Persyaratan', 'IKM U1 / Q1', 'Informasi pelayanan tersedia melalui media elektronik maupun nonelektronik'],
            [2, 'Persyaratan', 'IKM U1 / Q1', 'Persyaratan yang diminta sesuai dengan yang diinformasikan'],
            [3, 'Sistem, Mekanisme, dan Prosedur', 'IKM U2 / Q2', 'Standar dan prosedur layanan diinformasikan dengan jelas'],
            [4, 'Sistem, Mekanisme, dan Prosedur', 'IKM U2 / Q2', 'Prosedur/Alur layanan mudah dipahami dan dilakukan'],
            [5, 'Waktu', 'IKM U3 / Q3', 'Jangka waktu layanan sesuai dengan yang diinformasikan'],
            [6, 'Biaya', 'IKM U4 / Q4', 'Biaya layanan sesuai dengan yang diinformasikan'],
            [7, 'Produk', 'IKM U5 / Q5', 'Produk layanan yang diterima sesuai dengan yang dipublikasikan'],
            [8, 'Kompetensi', 'IKM U6 / Q6', 'Aplikasi sistem pelayanan merespon kebutuhan dengan cepat (membuka halaman, konten, pencarian informasi, unduh/unggah)'],
            [9, 'Perilaku', 'IKM U7 / Q7', 'Fitur pada aplikasi sistem layanan mudah digunakan'],
            [10, 'Aduan', 'IKM U8 / Q8', 'Layanan konsultasi dan pengaduan mudah diakses'],
            [11, 'Sarpras', 'IKM U9 / Q9', 'Sistem layanan online nyaman dan mudah digunakan'],
            [12, 'Diskriminasi Layanan', 'ZI U1 / Q10', 'Saya dilayani secara adil tanpa diskriminasi'],
            [13, 'Kecurangan Pelayanan', 'ZI U2 / Q11', 'Layanan diberikan sesuai prosedur tanpa adanya kecurangan'],
            [14, 'Penerimaan Di Luar Ketentuan', 'ZI U3 / Q12', 'Pelayanan diberikan tanpa imbalan uang, barang, atau fasilitas di luar aturan'],
            [15, 'Pungutan Liar', 'ZI U4 / Q13', 'Tidak ada pungutan liar (pungli) dalam pelayanan'],
            [16, 'Percaloan', 'ZI U5 / Q14', 'Tidak ada percaloan/perantara tidak resmi dalam pelayanan'],
        ];

        foreach ($rows as $offset => $row) {
            foreach ($row as $column => $value) {
                $sheet->setCellValue([$column + 1, $offset + 4], $value);
            }
        }

        $sheet->getStyle('A1:B1')->getFont()->setBold(true);
        $sheet->getStyle('A3:D3')->getFont()->setBold(true);
        $sheet->getStyle('A3:D19')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        $sheet->getStyle('D4:D19')->getAlignment()->setWrapText(true);
        $sheet->getColumnDimension('A')->setWidth(8);
        $sheet->getColumnDimension('B')->setWidth(36);
        $sheet->getColumnDimension('C')->setWidth(18);
        $sheet->getColumnDimension('D')->setWidth(88);
    }

    private function average(?float $left, ?float $right): ?float
    {
        if ($left === null) {
            return $right;
        }

        if ($right === null) {
            return $left;
        }

        return ($left + $right) / 2;
    }
}
