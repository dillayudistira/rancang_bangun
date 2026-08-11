<?php

namespace App\Services;

use App\Models\Jadwal;
use App\Models\JawabanSiswa;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;
use Exception;
use Validator;

class JadwalBelajarService
{
    public static function get_all_data(){
        $data = Jadwal::get_all_data()->where("kelas_id",Auth::user()->data_relasi->kelas_id);
        return $data;
    }

    public static function get_all_data_by_id($id){
        $data = Jadwal::get_all_data()->findOrFail($id);
        return $data;
    }

    public  static function get_jawaban(){
        $data = JawabanSiswa::where('siswa_id', auth()->user()->data_relasi->id)
        ->get()
        ->keyBy('soal_id');
        return $data;
    }

    public static function Save($request){
        return DB::transaction(function () use ($request) {
            $data = array(
                "media_belajar_id" => $request->media_belajar_id,
                "soal_id" => $request->soal_id,
                "siswa_id" => $request->siswa_id,
            );
            $jawaban =  array(
                "jawaban" => $request->jawaban,
            );
            if(JawabanSiswa::updateOrCreate($data,$jawaban)){
                return true;                
            }
            throw new Exception("Terjadi kesalahan sistem");
        });
    }

    

    
}
