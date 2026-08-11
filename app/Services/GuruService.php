<?php

namespace App\Services;

use App\Models\Guru;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Exception;
use Validator;

class GuruService
{
    public static function get_all_data(){
        $data = Guru::query();
        return $data;
    }

    public static function get_data_by_id($id){
        $data = Guru::findOrFail($id);
        return $data;
    }

    public static function Validasi($request){
       
        $request->validate([
            'nip'  => 'required|string|max:255',
            'nama'  => 'required|string|max:255',
            'jk'  => 'required',
            'alamat'  => 'required',
            'no_hp'  => 'required',
        ], [
            'nip.required'  => 'NIP wajib diisi.',
            'nip.max'       => 'NIP terlalu panjang, maksimal 255 karakter.',
            'nama.required'  => 'Nama wajib diisi.',
            'nama.max'       => 'Nama terlalu panjang, maksimal 255 karakter.',
            'jk.required'     => 'Jenis Kelamin wajib diisi.',
            'alamat.required'     => 'Alamat wajib diisi.',
            'no_hp.required'     => 'No HP wajib diisi.',
        ]);
    }

    public static function Save($request)
    {
        return DB::transaction(function () use ($request) {
            $data = array(
                "nip" => $request->nip,
                "nama" => $request->nama,
                "jk" => $request->jk,
                "alamat" => $request->alamat,
                "no_hp" => $request->no_hp
            );
            if(Guru::create($data)){
                return true;                
            }
            throw new Exception("Terjadi kesalahan sistem");
        });
    }

    public static function Update($request)
    {
        return DB::transaction(function () use ($request) {

            $data = array(
                "nip" => $request->nip,
                "nama" => $request->nama,
                "jk" => $request->jk,
                "alamat" => $request->alamat,
                "no_hp" => $request->no_hp
            );
            if(Guru::findOrFail($request->id)->update($data)){
                return true;                
            }
            throw new Exception("Terjadi kesalahan sistem");
        });
    }

    public static function Delete($id)
    {
        return DB::transaction(function () use ($id) {
            if(Guru::findOrFail($id)->delete()){
                return true;                
            }
            throw new Exception("Terjadi kesalahan sistem");
        });
    }

    
}
