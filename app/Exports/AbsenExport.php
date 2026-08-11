<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class AbsenExport implements WithMultipleSheets
{
    protected $siswa_data;
    protected $absen;
    protected $absen_all;

    public function __construct($siswa_data, $absen,$absen_all)
    {
        $this->siswa_data = $siswa_data;
        $this->absen = $absen;
        $this->absen_all = $absen_all;
    }

    public function sheets(): array
    {
        return [
            new DetailAbsenSheet($this->siswa_data, $this->absen),
            new RekapAbsenSheet($this->siswa_data, $this->absen_all),
        ];
    }
}
