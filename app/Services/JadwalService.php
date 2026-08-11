<?php

namespace App\Services;

use App\Models\Jadwal;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Exception;
use Validator;

class JadwalService
{
    public static function get_all_data(){
        $data = Jadwal::get_all_data();
        return $data;
    }

    public static function get_data_by_id($id){
        $data = Jadwal::get_all_data()->findOrFail($id);
        return $data;
    }

    public static function Validasi($request){
       
        $request->validate([
            'tanggal'  => 'required',
            'jam'  => 'required',
            'media_belajar_id'  => 'required',
            'kelas_id'  => 'required',
            'guru_id'  => 'required',

        ], [
            'tanggal.required'  => 'Tanggal wajib diisi.',
            'jam.required'  => 'Jam wajib diisi.',
            'media_belajar_id.required'  => 'Media Belajar belum dipilih.',
            'kelas_id.required'       => 'Kelas belum dipilih.',
            'guru_id.required'  => 'Guru belum dipilih.',

        ]);
    }

    public static function Save($request)
    {
        return DB::transaction(function () use ($request) {
            $data = array(
                "tanggal" => $request->tanggal,
                "jam" => $request->jam,
                "media_belajar_id" => $request->media_belajar_id,
                "kelas_id" => $request->kelas_id,
                "guru_id" => $request->guru_id,
                "keterangan" => $request->keterangan,
            );
            if(Jadwal::create($data)){
                return true;                
            }
            throw new Exception("Terjadi kesalahan sistem");
        });
    }

    public static function Update($request)
    {
        return DB::transaction(function () use ($request) {

            $data = array(
                "tanggal" => $request->tanggal,
                "jam" => $request->jam,
                "media_belajar_id" => $request->media_belajar_id,
                "kelas_id" => $request->kelas_id,
                "guru_id" => $request->guru_id,
                "keterangan" => $request->keterangan,
            );
            if(Jadwal::findOrFail($request->id)->update($data)){
                return true;                
            }
            throw new Exception("Terjadi kesalahan sistem");
        });
    }

    public static function Delete($id)
    {
        return DB::transaction(function () use ($id) {
            if(Jadwal::findOrFail($id)->delete()){
                return true;                
            }
            throw new Exception("Terjadi kesalahan sistem");
        });
    }

    
}
