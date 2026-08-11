<?php

namespace App\Services;

use App\Models\Jadwal;
use App\Models\Absen;
use App\Models\Nilai;
use App\Models\MediaBelajar;
use App\Models\JawabanSiswa;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;
use Exception;
use Validator;

class JadwalMengajarService
{
    public static function get_all_data(){
        $data = Jadwal::get_all_data()->where("guru_id",Auth::user()->data_id);
        return $data;
    }

    public static function get_all_data_by_id($id){
        $data = Jadwal::get_all_data()->findOrFail($id);
        return $data;
    }

    public static function Validasi($request){
       
        $request->validate([
            'siswa_id'      => 'required|array|min:1',
            'siswa_id.*'    => 'required',

            'jadwal_id'     => 'required|array|min:1',
            'jadwal_id.*'   => 'required',

            'absen_type'    => 'required|array|min:1',
            'absen_type.*'  => 'required|in:hadir,izin,sakit,alpa',

        ], [
            'siswa_id.required'     => 'Data siswa wajib diisi.',
            'siswa_id.array'        => 'Format data siswa tidak valid.',
            'siswa_id.*.required'   => 'Siswa wajib diisi.',

            'jadwal_id.required'    => 'Jadwal wajib diisi.',
            'jadwal_id.array'       => 'Format jadwal tidak valid.',
            'jadwal_id.*.required'  => 'Jadwal wajib diisi.',

            'absen_type.required'   => 'Status absen wajib diisi.',
            'absen_type.array'      => 'Format status absen tidak valid.',
            'absen_type.*.required' => 'Status absen wajib dipilih.',
            'absen_type.*.in'       => 'Status absen tidak valid.',

        ]);
    }

    public static function SaveAbsen($request)
    {
        return DB::transaction(function () use ($request) {

            foreach ($request->siswa_id as $key => $siswa_id) {

                Absen::updateOrCreate(
                    [
                        'siswa_id'  => $siswa_id,
                        'jadwal_id' => $request->jadwal_id[$key],
                    ],
                    [
                        'absen_type' => $request->absen_type[$key],
                        'keterangan' => $request->keterangan[$key] ?? null,
                    ]
                );
            }

            return true;
        });
    }

    public static function get_list_nilai($media_belajar_id,$kelas_id){
        $data = Nilai::get_all_data()
                ->where("media_belajar_id",$media_belajar_id)
                ->where("kelas_id",$kelas_id);
        return $data;
    }

    public static function get_data_absen($jadwal_id){
        // Ambil data absen berdasarkan jadwal_id
        $absen = Absen::where('jadwal_id', $jadwal_id)
            ->get()
            ->keyBy('siswa_id');
        return $absen;
    }

    public static function get_data_absen_all(){
        // Ambil data absen berdasarkan jadwal_id
        $absen = Absen::selectRaw("
            siswa_id,
            SUM(CASE WHEN absen_type = 'hadir' THEN 1 ELSE 0 END) as hadir,
            SUM(CASE WHEN absen_type = 'izin' THEN 1 ELSE 0 END) as izin,
            SUM(CASE WHEN absen_type = 'sakit' THEN 1 ELSE 0 END) as sakit,
            SUM(CASE WHEN absen_type = 'alpa' THEN 1 ELSE 0 END) as alpa
        ")
        ->groupBy('siswa_id')
        ->get()
        ->keyBy('siswa_id');
        return $absen;
    }

    public  static function get_jawaban($siswa_id){
        $data = JawabanSiswa::where('siswa_id', $siswa_id)
        ->get()
        ->keyBy('soal_id');
        return $data;
    }

    

    

    
}
