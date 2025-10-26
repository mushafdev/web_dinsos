<?php

namespace App\Http\Controllers\a;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\Writing;
use App\Models\KategoriWriting;
use App\Models\WritingKategory;
use Throwable;
use DataTables;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use App\Services\ImageService;


class WritingsController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:writings-list', only : ['index','get_writings']),
            new Middleware('permission:writings-create', only : ['create','store']),
            new Middleware('permission:writings-edit', only : ['edit','update']),
            new Middleware('permission:writings-delete', only : ['destroy']),
        ];
    }

    private $imageService;
    
    public function __construct(ImageService $imageService)
    {
        $this->imageService = $imageService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $d['title']='Postingan';
        $d['kategories'] = KategoriWriting::select('id','kategori')->get();
        return view('a.pages.writings.index',$d);
    }

    public function get_writings(Request $request)
    {
        if ($request->ajax()) {
            $data = Writing::latest()->get();
            return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function($row){
                        $btn='';
                        $btn='<div class="btn-group">
                        <button class="btn" type="button"  data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-three-dots" aria-hidden="true"></i>
                        </button>
                        <ul class="dropdown-menu">';
                        $btn.='<li><h6 class="dropdown-header">Action </h6></li>';
                        if (Gate::allows('writings-edit')) {
                            $btn.= '<li><a href="'.route('writings.edit',encrypt0($row->id)).'" title="Edit" class="dropdown-item edit"><i class="icon-mid bi bi-pencil-square me-2" aria-hidden="true"></i> Edit</a></li>';
                            
                        }
                        if (Gate::allows('writings-delete')) {
                            $btn.= '<li><span class="dropdown-item  delete text-danger" title="Hapus" title="Hapus" data-id="'.encrypt0($row->id).'"><i class="icon-mid bi bi-trash me-2" aria-hidden="true"></i> Delete</span></li>';
                            
                        }
                        $btn.='</ul>';
                        $btn.='</div>';
                        return $btn;
                    })
                    ->addColumn('kategori', function($row){
                        $kategories=DB::table('writing_kategories')->join('kategori_writings','kategori_writings.id','=','writing_kategories.kategori_writing_id')
                        ->where('writing_kategories.writing_id',$row->id)
                        ->select('writing_kategories.*','kategori_writings.kategori')->get();
                        $result='';
                        foreach($kategories as $dt){
                            $result.='<span class="badge bg-primary me-2">'.$dt->kategori.'</span>';
                        }
                        
                        return $result;
                    })
                    ->addColumn('status', function($row){
                        if($row->status=='published'){
                            $aktif='<span class="badge bg-success">Published</span>';
                        }else{
                            $aktif='<span class="badge bg-secondary">Draft</span>';
                        }
                        return $aktif;
                    })
                    ->addColumn('file_gambar', function($row){
                        if($row->file_gambar && file_exists(public_path('images/writing/thumb/'.$row->file_gambar))){
                            $result='<div class="avatar avatar-xl">
                                <img src="'.asset('images/writing/thumb/'.$row->file_gambar).'" alt="'.$row->title.'">
                            </div>';
                        } else {
                            $result='<div class="avatar avatar-xl avatar-no-image d-flex align-items-center justify-content-center bg-light border">
                                <i class="bi bi-image text-muted fs-4"></i>
                            </div>';
                        }
                        return $result;
                    })

                    ->rawColumns(['action','status','file_gambar','kategori'])
                    ->make(true);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $d['title']='Tambah Postingan';
        $d['kategories'] = KategoriWriting::get();
        $d['status']=array('draft'=>'Draft','published'=>'Publish');
        return view('a.pages.writings.create',$d);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rules = [
            'judul'=>'required',
            'file_gambar'=>'max:2048|mimes:jpeg,png',
            'status'=>'required',
            'published_at'=>'required',
            'content'=>'required',
            'kategories'=>'required|array',
            'kategories.*' => 'required|string',
        ];

        $messages = [
            'telp.required' => 'Kontak field is required',
        ];

        $validated=$request->validate($rules,$messages);

        try {

            $error='';
            DB::transaction(function() use ($request,$validated) {

                $userid=$request->session()->get('id');
                $field = new Writing;

                if (!empty($request->file_gambar)) {
                    // Process gambar baru
                    $filename = $this->imageService->processWritingImage($request->file('file_gambar'),'writing_gambar');
                    $field->file_gambar = $filename;
                }
               

                $field->writer_id = $userid;
                $field->title = $request->judul;
                $field->slug = Str::slug($request->judul). '-' . uniqid();
                $field->status = $request->status;
                $field->published_at = $request->published_at;
                $field->content = $request->content;
                $field->writer = $request->writer;
                $field->tag = $request->tag;
                $field->inserted_by =  $userid;
                $field->save();

                $kategoriData = [];

                foreach ($validated['kategories'] as $encryptedId) {
                    $kategoriData[] = [
                        'writing_id' => $field->id,
                        'kategori_writing_id' => decrypt0($encryptedId), 
                        'created_at' => now(),
                        'updated_at' => now()
                    ];
                }

                DB::table('writing_kategories')->insert($kategoriData);




            });
            return response()->json([
                'text' => 'Data sukses disimpan',
                'status' => 200,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'message' =>$e->getMessage()
            ],500);
        }
        
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $d['title']='Edit Postingan';
        $data=Writing::find(decrypt0($id));
        $d['data'] = $data;
        $d['kategories'] = KategoriWriting::get();
        $d['selectedKategories'] = DB::table('writing_kategories')
        ->where('writing_id', $data->id)
        ->pluck('kategori_writing_id') 
        ->toArray();
        $d['status']=array('draft'=>'Draft','published'=>'Publish');
        return view('a.pages.writings.edit',$d);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $rules = [
            'judul'=>'required',
            'file_gambar'=>'max:2048|mimes:jpeg,png',
            'status'=>'required',
            'published_at'=>'required',
            'content'=>'required',
            'kategories'=>'required|array',
            'kategories.*' => 'required|string',
        ];

        $messages = [
            'telp.required' => 'Kontak field is required',
        ];

        $validated=$request->validate($rules,$messages);

        try {

            $error='';
            DB::transaction(function() use ($request,$validated,$id) {

                $userid=$request->session()->get('id');
                $field = Writing::find(decrypt0($id));
                if (!empty($request->file_gambar)) {
                // Hapus gambar lama
                $this->imageService->deleteImages($field->file_gambar,'writing_gambar');
                
                // Process gambar baru
                $filename = $this->imageService->processWritingImage($request->file('file_gambar'),'writing_gambar');
                $field->file_gambar = $filename;
            }
               

                $field->writer_id = $userid;
                $field->title = $request->judul;
                $field->slug = Str::slug($request->judul);
                $field->status = $request->status;
                $field->published_at = $request->published_at;
                $field->content = $request->content;
                $field->writer = $request->writer;
                $field->tag = $request->tag;
                $field->updated_by =  $userid;
                $field->save();

                DB::table('writing_kategories')->where('writing_id',$field->id)->delete();
                $kategoriData = [];

                foreach ($validated['kategories'] as $encryptedId) {
                    $kategoriData[] = [
                        'writing_id' => $field->id,
                        'kategori_writing_id' => decrypt0($encryptedId), 
                        'created_at' => now(),
                        'updated_at' => now()
                    ];
                }

                DB::table('writing_kategories')->insert($kategoriData);
            
            });
            return response()->json([
                'text' => 'Data sukses diupdate',
                'status' => 200,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'message' =>$e->getMessage()
            ],500);
        }
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $field = Writing::find(decrypt0($id));
            Storage::disk('writing_gambar')->delete(['original/'.$field->file_gambar, 'medium/'.$field->file_gambar,'thumb/'.$field->file_gambar]);
            $field->delete();
            return response()->json([
                'text' => 'Data sukses dihapus',
                'status' => 200,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'message' =>$e->getMessage()
            ],500);
        }
    }
}
