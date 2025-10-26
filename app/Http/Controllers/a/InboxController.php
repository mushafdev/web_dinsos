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
use Intervention\Image\Facades\Image;

class InboxController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:inbox-list', only : ['index','get_inbox']),
            new Middleware('permission:inbox-create', only : ['create','store']),
            new Middleware('permission:inbox-edit', only : ['edit','update']),
            new Middleware('permission:inbox-delete', only : ['destroy']),
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        DB::table('inboxs')->update(['is_read'=>'Y']);
        $d['title']='Inbox';
        return view('a.pages.inbox.index',$d);
    }

    public function get_inbox(Request $request)
    {
        if ($request->ajax()) {
            $data = DB::table('inboxs')->orderBy('id','desc')->get();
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
                        if (Gate::allows('inbox-delete')) {
                            $btn.= '<li><span class="dropdown-item  delete text-danger" title="Hapus" title="Hapus" data-id="'.encrypt0($row->id).'"><i class="icon-mid bi bi-trash me-2" aria-hidden="true"></i> Delete</span></li>';
                            
                        }
                        $btn.='</ul>';
                        $btn.='</div>';
                        return $btn;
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
        $d['title']='Tambah Tulisan';
        $d['kategories'] = KategoriWriting::get();
        $d['status']=array('draft'=>'Draft','published'=>'Publish');
        return view('a.pages.inbox.create',$d);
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
            'writer'=>'required',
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
                if(!empty($request->file_gambar)){
                

                    $file = $request->file('file_gambar');
                    $ext = $file->getClientOriginalExtension();
                    $uuid = Str::uuid() . '.' . $ext;
    
                    // Simpan original
                    Storage::disk('writing_gambar')->putFileAs('original', $file, $uuid);
    
                    // Resize medium (800px)
                    $mediumImage = Image::make($file->getRealPath())
                        ->resize(800, null, function ($c) {
                            $c->aspectRatio();
                            $c->upsize();
                        })
                        ->encode($ext, 75);
                    Storage::disk('writing_gambar')->put("medium/{$uuid}", (string) $mediumImage);
    
                    // Resize thumb (300px)
                    $thumbImage = Image::make($file->getRealPath())
                        ->resize(300, null, function ($c) {
                            $c->aspectRatio();
                            $c->upsize();
                        })
                        ->encode($ext, 75);
                    Storage::disk('writing_gambar')->put("thumb/{$uuid}", (string) $thumbImage);
    
                    $field->file_gambar = $uuid;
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
        $d['title']='Edit Tulisan';
        $data=Writing::find(decrypt0($id));
        $d['data'] = $data;
        $d['kategories'] = KategoriWriting::get();
        $d['selectedKategories'] = DB::table('writing_kategories')
        ->where('writing_id', $data->id)
        ->pluck('kategori_writing_id') 
        ->toArray();
        $d['status']=array('draft'=>'Draft','published'=>'Publish');
        return view('a.pages.inbox.edit',$d);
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
            'writer'=>'required',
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
                if(!empty($request->file_gambar)){
                
                    Storage::disk('writing_gambar')->delete(['original/'.$field->file_gambar, 'medium/'.$field->file_gambar,'thumb/'.$field->file_gambar]);
                
                    $file = $request->file('file_gambar');
                    $ext = $file->getClientOriginalExtension();
                    $uuid = Str::uuid() . '.' . $ext;
    
                    // Simpan original
                    Storage::disk('writing_gambar')->putFileAs('original', $file, $uuid);
    
                    // Resize medium (800px)
                    $mediumImage = Image::make($file->getRealPath())
                        ->resize(800, null, function ($c) {
                            $c->aspectRatio();
                            $c->upsize();
                        })
                        ->encode($ext, 75);
                    Storage::disk('writing_gambar')->put("medium/{$uuid}", (string) $mediumImage);
    
                    // Resize thumb (300px)
                    $thumbImage = Image::make($file->getRealPath())
                        ->resize(300, null, function ($c) {
                            $c->aspectRatio();
                            $c->upsize();
                        })
                        ->encode($ext, 75);
                    Storage::disk('writing_gambar')->put("thumb/{$uuid}", (string) $thumbImage);
    
                    $field->file_gambar = $uuid;
                }
               

                $field->writer_id = $userid;
                $field->title = $request->judul;
                $field->slug = Str::slug($request->judul). '-' . uniqid();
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
            DB::table('inboxs')->where('id',decrypt0($id))->delete();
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
