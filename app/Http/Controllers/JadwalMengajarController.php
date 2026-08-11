<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\JadwalMengajarService;
use App\Services\MediaBelajarService;
use App\Services\SiswaService;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;
use App\Exports\AbsenExport;
use Maatwebsite\Excel\Facades\Excel;


class JadwalMengajarController extends Controller
{
    public function index(Request $request)
    {
        if($request->ajax()){
            
            $data = JadwalMengajarService::get_all_data();
            return  Datatables::of($data)
                ->addIndexColumn()
                ->editColumn('tanggal', function ($row) {
                    return $row->tanggal 
                    ? \Carbon\Carbon::parse($row->tanggal)->translatedFormat('d F Y')
                    : '-';
                })
                ->addColumn('kelas', function ($row) {
                    return $row->kelas?->nama ?? '-';
                })
                ->addColumn('media_belajar', function ($row) {
                    return $row->media_belajar?->judul ?? '-';
                })
                
                ->addColumn('aksi', function ($row) {
                    $html = '<div class="btn-group btn-group-sm">';
                    // if ($row->tanggal && Carbon::parse($row->tanggal)->toDateString() == Carbon::today('Asia/Makassar')->toDateString()) {
                        $urlMulai = route('jadwal_mengajar.mulai') . "?id=" . $row->id;
                        $html .= '<a title="Mulai" data-bs-toggle="tooltip" class="btn btn-xs btn-success" href="'.$urlMulai.'">
                                    <i class="fa fa-play"></i>
                                </a>';
                    // }
                       
                    $html .= "</div>";
                return $html;
                
            })
            ->rawColumns(['aksi'])
            
            ->make(true);
        }else{
            return view("page.jadwal_mengajar.index");
        }
    }

    public function mulai(Request $request)
    {
        $id = $request->id;
        $data = JadwalMengajarService::get_all_data_by_id($id);
        return view("page.jadwal_mengajar.mulai",compact("id","data"));
    }
    

    public function daftar_absen(Request $request)
    {
        $jadwal_id = $request->jadwal_id;
        $kelas_id = $request->kelas_id;
        $siswa_kelas = JadwalMengajarService::get_all_data_by_id($jadwal_id);
        $siswa_kelas= $siswa_kelas->kelas->siswa;
        $absen = JadwalMengajarService::get_data_absen($jadwal_id);
        return view("page.jadwal_mengajar.absen_siswa",compact("jadwal_id","kelas_id","siswa_kelas","absen"));
    }

    public function export_absen(Request $request)
    {
        $jadwal_id = $request->jadwal_id;
        $kelas_id = $request->kelas_id;
        $siswa_kelas = JadwalMengajarService::get_all_data_by_id($jadwal_id);
        $siswa_kelas= $siswa_kelas->kelas->siswa;
        $absen = JadwalMengajarService::get_data_absen($jadwal_id);
        $absen_all = JadwalMengajarService::get_data_absen_all();
        // dd(json_decode($absen_all));

        return Excel::download(
            new AbsenExport($siswa_kelas,$absen,$absen_all),
            'absen_siswa.xlsx'
        );
        // return view("page.jadwal_mengajar.absen_siswa",compact("jadwal_id","kelas_id","siswa_kelas","absen"));
    }

    public function save_absen(Request $request){
        try {
            JadwalMengajarService::Validasi($request);
            $result = JadwalMengajarService::SaveAbsen($request);
            return response()->json([
                'status' => 'success',
                'messages' => 'Data berhasil disimpan.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'messages' => $e->getMessage()
            ], 500);
        }
    }

    public function list_nilai(Request $request)
    {
        $media_belajar_id = $request->media_belajar_id;
        $kelas_id = $request->kelas_id;
        if($request->ajax()){
            $data = JadwalMengajarService::get_list_nilai($media_belajar_id,$kelas_id);
            // dd($data->get()->toArray());
            // // return view("page.jadwal_mengajar.list_nilai",compact("id","data"));
            // $data = JadwalMengajarService::get_all_data();
            return  Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('kelas', function ($row) {
                    return $row->kelas?->nama ?? '-';
                })
                ->addColumn('aksi', function ($row) {
                    $html = '<div class="btn-group btn-group-sm">';
                    $urlMulai = route('jadwal_mengajar.detail_jawaban_siswa') . "?media_belajar_id=" . $row->media_belajar_id."&siswa_id=".$row->siswa_id;
                    $html .= '<a title="Detail Jawaban Siswa" data-bs-toggle="tooltip" class="btn btn-xs btn-success" href="'.$urlMulai.'">
                                <i class="fa fa-eye"></i>
                            </a>';
                    
                    $html .= "</div>";
                return $html;
                    
                })
                ->rawColumns(['aksi'])
                ->make(true);
        }else{
            return view("page.jadwal_mengajar.list_nilai",compact("media_belajar_id","kelas_id"));
        }
    }


    public function detail_jawaban_siswa(Request $request)
    {
        $media_belajar_id = $request->media_belajar_id;
        $siswa_id = $request->siswa_id;
        $siswa = SiswaService::get_data_by_id($siswa_id);
        $data = MediaBelajarService::get_data_by_id($media_belajar_id);
        $jawaban_siswa = JadwalMengajarService::get_jawaban($siswa_id);
        return view("page.jadwal_mengajar.detail_jawaban_siswa",compact("media_belajar_id","siswa_id","siswa","data","jawaban_siswa"));
    }
    

}
