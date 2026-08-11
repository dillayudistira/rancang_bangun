<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\JadwalBelajarService;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;
class JadwalBelajarController extends Controller
{
    public function index(Request $request)
    {
        if($request->ajax()){
            
            $data = JadwalBelajarService::get_all_data();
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
                    if ($row->tanggal && Carbon::parse($row->tanggal)->toDateString() == Carbon::today('Asia/Makassar')->toDateString()) {
                        $urlMulai = route('jadwal_belajar.mulai') . "?id=" . $row->id;
                        $html .= '<a title="Mulai" data-bs-toggle="tooltip" class="btn btn-xs btn-success" href="'.$urlMulai.'">
                                    <i class="fa fa-play"></i>
                                </a>';
                    }
                       
                    $html .= "</div>";
                return $html;
                
            })
            ->rawColumns(['aksi'])
            
            ->make(true);
        }else{
            return view("page.jadwal_belajar.index");
        }
    }

    public function mulai(Request $request)
    {
        $id = $request->id;
        $data = JadwalBelajarService::get_all_data_by_id($id);
        $jawaban_siswa = JadwalBelajarService::get_jawaban();
        return view("page.jadwal_belajar.mulai",compact("id","data","jawaban_siswa"));
    }

    public function save_jawaban(Request $request)
    {
        try {
            $result = JadwalBelajarService::Save($request);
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

   

   

    

}
