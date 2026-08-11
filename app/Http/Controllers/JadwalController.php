<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\JadwalService;
use Yajra\DataTables\Facades\DataTables;
class JadwalController extends Controller
{
    public function index(Request $request)
    {
        if($request->ajax()){
            
            $data = JadwalService::get_all_data();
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
                ->addColumn('guru', function ($row) {
                    return $row->guru?->nama ?? '-';
                })
                ->addColumn('aksi', function ($row) {
                    $html = '<div class="btn-group btn-group-sm">';
                        $url = route('jadwal.edit')."?id=".$row->id;
                        $html .= '<a title="Update Data" data-bs-toggle="tooltip" class="btn btn-sm btn-primary btn-edit" href="'.$url.'"><i class="fa fa-edit"></i></a>';
                        $html .= '<button title="Hapus Data" data-bs-toggle="tooltip" class="btn btn-sm btn-danger btn-delete" onclick="hapusData('.$row->id.')"><i class="fa fa-trash"></i></button>';
                    $html .= "</div>";
                return $html;
                
            })
            ->rawColumns(['aksi'])
            
            ->make(true);
        }else{
            return view("page.jadwal.index");
        }
    }

    public function create()
    {
        return view("page.jadwal.tambah");
    }

   

    public function store(Request $request)
    {
        try {
            JadwalService::Validasi($request);
            $result = JadwalService::Save($request);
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

    public function update(Request $request)
    {
        try {
            JadwalService::Validasi($request);
            $result = JadwalService::Update($request);
            return response()->json([
                'status' => 'success',
                'messages' => 'Data berhasil diupdate.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'messages' => $e->getMessage()
            ], 500);
        }
    }

    public function edit(Request $request)
    {
        $id = $request->id;
        $data = JadwalService::get_data_by_id($id);
        return view("page.jadwal.edit",compact('data','id'));
    }

    public function destroy($id)
    {
        try {
            $result = JadwalService::Delete($id);
            return response()->json([
                'status' => 'success',
                'messages' => 'Data berhasil dihapus.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'messages' => $e->getMessage()
            ], 500);
        }
    }

    

}
