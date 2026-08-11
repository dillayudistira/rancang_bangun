<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\MediaBelajarService;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Auth;
class MediaBelajarController extends Controller
{
    public function index(Request $request)
    {
        if($request->ajax()){
            
            $data = MediaBelajarService::get_all_data();
            return  Datatables::of($data)
                ->addIndexColumn()
                ->editColumn('thumbanil', function ($row) {
                    $tb = asset('uploads/images/'.$row->thumbanil);
                    return "<img src='".$tb."' style='max-width:100px'>";
                })
                ->editColumn('deskripsi', function ($row) {
                     // Hilangkan tag HTML
                    $text = strip_tags($row->deskripsi);

                    // Decode entity HTML seperti &nbsp; &amp; dll
                    $text = html_entity_decode($text, ENT_QUOTES, 'UTF-8');

                    // Hilangkan karakter khusus, sisakan huruf, angka, dan spasi
                    $text = preg_replace('/[^a-zA-Z0-9\s]/u', '', $text);

                    // Rapikan spasi berlebihan
                    $text = preg_replace('/\s+/', ' ', trim($text));

                    // Pecah menjadi kata
                    $words = explode(' ', $text);

                    // Ambil maksimal 6 kata
                    $hasil = implode(' ', array_slice($words, 0, 6));

                    // Jika lebih dari 6 kata, tambahkan ...
                    if (count($words) > 6) {
                        $hasil .= '...';
                    }

                    return $hasil ?: '-';
                })
                ->addColumn('aksi', function ($row) {
                    $html = '<div class="btn-group btn-group-sm">';
                        $html .= '<button title="Lihat Video" data-bs-toggle="tooltip" class="btn btn-sm btn-info btn-video" data-url="'.$row->link_youtube.'"><i class="fa fa-video"></i></button>';
                        if(Auth::user()->level == 'admin'){
                            $url = route('media_belajar.edit')."?id=".$row->id;
                            $html .= '<a title="Update Data" data-bs-toggle="tooltip" class="btn btn-sm btn-primary btn-edit" href="'.$url.'"><i class="fa fa-edit"></i></a>';
                            $html .= '<button title="Hapus Data" data-bs-toggle="tooltip" class="btn btn-sm btn-danger btn-delete" onclick="hapusData('.$row->id.')"><i class="fa fa-trash"></i></button>';
                        }else{
                            $url = route('media_belajar.edit')."?id=".$row->id;
                            $html .= '<a title="Lihat Data" data-bs-toggle="tooltip" class="btn btn-sm btn-primary btn-edit" href="'.$url.'"><i class="fa fa-eye"></i></a>';    
                        }
                    $html .= "</div>";
                return $html;
                
            })
            ->rawColumns(['aksi','thumbanil'])
            
            ->make(true);
        }else{
            return view("page.media_belajar.index");
        }
    }


    public function create()
    {
        return view("page.media_belajar.tambah");
    }

    public function store(Request $request)
    {
        try {
            MediaBelajarService::Validasi($request,"create");
            $result = MediaBelajarService::Save($request);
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

    public function list_media_belajar(Request $request)
    {
        $search = $request->q;
        $data = MediaBelajarService::get_all_data()
                ->when($search, function ($query) use ($search) {
                    $query->where('nama', 'like', '%' . $search . '%');
                })
                ->limit(20)
                ->get()
                ->map(function ($row) {
                    return [
                        'id' => $row->id,
                        'text' => $row->judul,
                    ];
                });
        return response()->json($data);
    }

    public function update(Request $request)
    {
        try {
            MediaBelajarService::Validasi($request,"update");
            $result = MediaBelajarService::Update($request);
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
        $data = MediaBelajarService::get_data_by_id($id);
        return view("page.media_belajar.edit",compact('data','id'));
    }

    public function destroy($id)
    {
        try {
            $result = MediaBelajarService::Delete($id);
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
