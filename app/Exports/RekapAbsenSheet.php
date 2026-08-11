<?php

namespace App\Exports;

use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\WithTitle;

class RekapAbsenSheet implements 
    FromArray,
    WithHeadings,
    ShouldAutoSize,
    WithStyles,
    WithTitle,
    WithEvents
{
    protected $siswa_data;
    protected $absen;

    public function __construct($siswa_data, $absen)
    {
        $this->siswa_data = $siswa_data;
        $this->absen = $absen;
    }

     public function headings(): array
    {
        return [
            'No',
            'NIS',
            'Nama',
            'Hadir',
            'Izin',
            'Sakit',
            'Alpa',
        ];
    }

    public function array(): array
    {
        $rows = [];
        $no = 1;

        foreach ($this->siswa_data as $siswa) {
            $dataRekap = $this->absen[$siswa->id] ?? null;

            $rows[] = [
                $no++,
                $siswa->nis,
                $siswa->nama,
                $dataRekap->hadir ?? 0,
                $dataRekap->izin ?? 0,
                $dataRekap->sakit  ?? 0,
                $dataRekap->alpa  ?? 0,
            ];
        }

        return $rows;
    }

    public function title(): string
    {
        return 'Rekap Absensi';
    }

    public function styles(Worksheet $sheet)
    {
        // Header
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => [
                        'rgb' => '70AD47',
                    ],
                ],
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $lastRow = $event->sheet->getHighestRow();
                $lastColumn = $event->sheet->getHighestColumn();

                // Border semua sel
                $event->sheet->getStyle("A1:{$lastColumn}{$lastRow}")
                    ->applyFromArray([
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => Border::BORDER_THIN,
                            ],
                        ],
                    ]);

                // Header rata tengah
                $event->sheet->getStyle("A1:{$lastColumn}1")
                    ->getAlignment()
                    ->setHorizontal('center');

                // Kolom No rata tengah
                $event->sheet->getStyle("A2:A{$lastRow}")
                    ->getAlignment()
                    ->setHorizontal('center');

                // Kolom Absen Type rata tengah
                $event->sheet->getStyle("D2:D{$lastRow}")
                    ->getAlignment()
                    ->setHorizontal('center');
            },
        ];
    }
}
