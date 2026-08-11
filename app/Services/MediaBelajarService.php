<?php

namespace App\Services;

use App\Models\MediaBelajar;
use App\Models\Soal;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Exception;
use Validator;

class MediaBelajarService
{
    public static function get_all_data(){
        $data = MediaBelajar::get_all_data();
        return $data;
    }

    public static function get_data_by_id($id){
        $data = MediaBelajar::get_all_data()->findOrFail($id);
        return $data;
    }

    public static function Validasi($request,$aksi){
       $validates = [
            'judul'  => 'required',
            'deskripsi'  => 'required',
            'link_youtube'  => 'required',
            'soal' => 'required|array|min:1',
            
            'soal.*.pertanyaan' => 'required',
            'soal.*.pilihan' => 'required|array',
            'soal.*.pilihan.A' => 'required',
            'soal.*.pilihan.B' => 'required',
            'soal.*.pilihan.C' => 'required',
            'soal.*.pilihan.D' => 'required',
            'soal.*.jawaban_benar' => 'required|in:a,b,c,d',
        ];

        $messages = [
            'judul.required'  => 'Judul wajib diisi.',
            'deskripsi.required'  => 'Deskripsi wajib diisi.',
            'link_youtube.required'  => 'Link Youtube wajib diisi.',
            'soal.required' => 'Soal wajib diisi.',
            'soal.array'    => 'Format soal tidak valid.',
            'soal.min'      => 'Minimal harus ada 1 soal.',

            'soal.*.pertanyaan.required' => 'Pertanyaan wajib diisi.',
            'soal.*.pilihan.required'    => 'Pilihan jawaban wajib diisi.',
            'soal.*.pilihan.array'       => 'Format pilihan jawaban tidak valid.',

            'soal.*.pilihan.A.required' => 'Pilihan A wajib diisi.',
            'soal.*.pilihan.B.required' => 'Pilihan B wajib diisi.',
            'soal.*.pilihan.C.required' => 'Pilihan C wajib diisi.',
            'soal.*.pilihan.D.required' => 'Pilihan D wajib diisi.',

            'soal.*.jawaban_benar.required' => 'Jawaban benar wajib dipilih.',
            'soal.*.jawaban_benar.in'       => 'Jawaban benar tidak valid.',
        ];
        if($aksi == "create"){
            $validates += [
                'thumbnail' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            ];
            $messages += [
                'thumbnail.required'      => 'Thumbnail wajib diisi.',
                'thumbnail.image'         => 'Thumbnail harus berupa gambar.',
                'thumbnail.mimes'         => 'Thumbnail harus berformat JPG, JPEG, atau PNG.',
                'thumbnail.max'           => 'Ukuran thumbnail maksimal 2 MB.',
            ];
        }else{
            if ($request->hasFile('thumbnail') && $request->file('thumbnail')->isValid()) {
                $validates += [
                    'thumbnail' => 'required|image|mimes:jpg,jpeg,png|max:2048',
                ];
                $messages += [
                    'thumbnail.required'      => 'Thumbnail wajib diisi.',
                    'thumbnail.image'         => 'Thumbnail harus berupa gambar.',
                    'thumbnail.mimes'         => 'Thumbnail harus berformat JPG, JPEG, atau PNG.',
                    'thumbnail.max'           => 'Ukuran thumbnail maksimal 2 MB.',
                ];
            }
        }
        $request->validate($validates, $messages);
    }

    public static function Save($request)
    {
        return DB::transaction(function () use ($request) {
            $data = array(
                "judul" => $request->judul,
                "deskripsi" => $request->deskripsi,
                "link_youtube" => $request->link_youtube,
            );
            $thumbnail = $request->file('thumbnail');
            if ($request->hasFile('thumbnail') && $request->file('thumbnail')->isValid()) {
                $path = 'uploads/images/';
                $thumbnailname = uniqid() . '.' . $thumbnail->getClientOriginalExtension();
                $thumbnail->move($path,$thumbnailname);
                $data += ['thumbanil' => $thumbnailname];
            }
             // Simpan media belajar
            $mediaBelajar = MediaBelajar::create($data);

            if (!$mediaBelajar) {
                throw new Exception("Gagal menyimpan media belajar");
            }
            // Simpan banyak soal
            if ($request->has('soal') && is_array($request->soal)) {
                foreach ($request->soal as $itemSoal) {
                    Soal::create([
                        'media_belajar_id' => $mediaBelajar->id,
                        'soal'             => $itemSoal['pertanyaan'],
                        'pilihan_a'        => $itemSoal['pilihan']['A'],
                        'pilihan_b'        => $itemSoal['pilihan']['B'],
                        'pilihan_c'        => $itemSoal['pilihan']['C'],
                        'pilihan_d'        => $itemSoal['pilihan']['D'],
                        'jawaban'          => $itemSoal['jawaban_benar'],
                    ]);
                }
                return true;
            }

            throw new Exception("Terjadi kesalahan sistem");
        });
    }

    public static function Update($request)
    {
        return DB::transaction(function () use ($request) {

            $data = array(
                "judul" => $request->judul,
                "deskripsi" => $request->deskripsi,
                "link_youtube" => $request->link_youtube,
            );
            $thumbnail = $request->file('thumbnail');
            if ($request->hasFile('thumbnail') && $request->file('thumbnail')->isValid()) {
                $path = 'uploads/images/';
                $thumbnailname = uniqid() . '.' . $thumbnail->getClientOriginalExtension();
                $thumbnail->move($path,$thumbnailname);
                $data += ['thumbanil' => $thumbnailname];
            }
            if(MediaBelajar::findOrFail($request->id)->update($data)){
                 // Simpan banyak soal
            if ($request->has('soal') && is_array($request->soal)) {
                Soal::where("media_belajar_id",$request->id)->delete();
                foreach ($request->soal as $itemSoal) {
                    Soal::create([
                        'media_belajar_id' => $request->id,
                        'soal'             => $itemSoal['pertanyaan'],
                        'pilihan_a'        => $itemSoal['pilihan']['A'],
                        'pilihan_b'        => $itemSoal['pilihan']['B'],
                        'pilihan_c'        => $itemSoal['pilihan']['C'],
                        'pilihan_d'        => $itemSoal['pilihan']['D'],
                        'jawaban'          => $itemSoal['jawaban_benar'],
                    ]);
                }
                return true;
            }             
            }
            throw new Exception("Terjadi kesalahan sistem");
        });
    }

    public static function Delete($id)
    {
        return DB::transaction(function () use ($id) {
            if(MediaBelajar::findOrFail($id)->delete()){
                return true;                
            }
            throw new Exception("Terjadi kesalahan sistem");
        });
    }

    
}
