<?php

namespace App\Http\Controllers\a;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\PageStatic;
use Throwable;
use DataTables;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use App\Services\ImageService;


class PageStaticController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:page static-list', only : ['index','get_writings']),
            new Middleware('permission:page static-create', only : ['create','store']),
            new Middleware('permission:page static-edit', only : ['edit','update']),
            new Middleware('permission:page static-delete', only : ['destroy']),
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
        $d['title']='Halaman Statis';
        return view('a.pages.page_static.index',$d);
    }

    public function get_page_static(Request $request)
    {
        if ($request->ajax()) {
            $data = PageStatic::latest()->get();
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
                        if (Gate::allows('page static-edit')) {
                            $btn.= '<li><a href="'.route('page-static.edit',encrypt0($row->id)).'" title="Edit" class="dropdown-item edit"><i class="icon-mid bi bi-pencil-square me-2" aria-hidden="true"></i> Edit</a></li>';
                            
                        }
                        if (Gate::allows('page static-delete')) {
                            $btn.= '<li><span class="dropdown-item  delete text-danger" title="Hapus" title="Hapus" data-id="'.encrypt0($row->id).'"><i class="icon-mid bi bi-trash me-2" aria-hidden="true"></i> Delete</span></li>';
                            
                        }
                        $btn.='</ul>';
                        $btn.='</div>';
                        return $btn;
                    })
                    ->addColumn('status', function($row){
                        if($row->status=='published'){
                            $aktif='<span class="badge bg-success">Published</span>';
                        }else{
                            $aktif='<span class="badge bg-secondary">Draft</span>';
                        }
                        return $aktif;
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
        $d['title']='Tambah Halaman Statis';
        $d['status']=array('draft'=>'Draft','published'=>'Publish');
        return view('a.pages.page_static.create',$d);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rules = [
            'judul'=>'required',
            'file_gambar'=>'max:2048|mimes:jpeg,png|nullable',
            'status'=>'required',
            'published_at'=>'required',
            'content'=>'required',
        ];

        $messages = [
            'telp.required' => 'Kontak field is required',
        ];

        $validated=$request->validate($rules,$messages);

        try {

            $error='';
            DB::transaction(function() use ($request,$validated) {

                $userid=$request->session()->get('id');
                $field = new PageStatic;

                $field->writer_id = $userid;
                $field->title = $request->judul;
                $field->slug = Str::slug($request->judul);
                $field->status = $request->status;
                $field->published_at = $request->published_at;
                $field->content = $request->content;
                $field->writer = $request->writer;
                $field->tag = $request->tag;
                $field->inserted_by =  $userid;
                $field->save();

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
        $d['title']='Edit Halaman Statis';
        $data=PageStatic::find(decrypt0($id));
        $d['data'] = $data;
        $d['status']=array('draft'=>'Draft','published'=>'Publish');
        return view('a.pages.page_static.edit',$d);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $rules = [
            'judul'=>'required',
            'file_gambar'=>'max:2048|mimes:jpeg,png|nullable',
            'status'=>'required',
            'published_at'=>'required',
            'content'=>'required',
        ];

        $messages = [
            'telp.required' => 'Kontak field is required',
        ];

        $validated=$request->validate($rules,$messages);

        try {

            $error='';
            DB::transaction(function() use ($request,$validated,$id) {

                $userid=$request->session()->get('id');
                $field = PageStatic::find(decrypt0($id));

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
            $field = PageStatic::find(decrypt0($id));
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
