<?php

namespace App\Http\Controllers\a;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kolaborator;
use Throwable;
use DataTables;
use Illuminate\Support\Facades\Storage;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Gate;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Str;

class KolaboratorsController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:kolaborators-list', only : ['index','get_kolaborators','get_data']),
            new Middleware('permission:kolaborators-create', only : ['store']),
            new Middleware('permission:kolaborators-edit', only : ['store']),
            new Middleware('permission:kolaborators-delete', only : ['destroy']),
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $d['title']='Kolaborator';
        return view('a.pages.kolaborators.index',$d);
    }

    public function get_kolaborators(Request $request)
    {
        if ($request->ajax()) {
            $data = Kolaborator::orderBy('kolaborators.created_at','desc')->get();
            return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function($row){
                        
                        $btn='<div class="btn-group">
                        <button class="btn" type="button"  data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-three-dots" aria-hidden="true"></i>
                        </button>
                        <ul class="dropdown-menu">';
                        $btn.='<li><h6 class="dropdown-header">Action </h6></li>';
                        if (Gate::allows('permission-edit')) {
                            $btn.= '<li><a href="#" data-id="' . encrypt0($row->id) . '" title="Edit" class="dropdown-item edit" data-bs-toggle="modal" data-bs-target="#modal"><i class="icon-mid bi bi-pencil-square me-2" aria-hidden="true"></i> Edit</a></li>';
                        }
                        if (Gate::allows('permission-delete')) {
                            $btn.= '<li><a href="#" class="dropdown-item delete text-danger" title="Hapus" title="Hapus" data-id="'.encrypt0($row->id).'"><i class="icon-mid bi bi-trash me-2" aria-hidden="true"></i> Delete</a></li>';
                        }
                        $btn.='</ul>';
                        $btn.='</div>';
                        return $btn;
                    })
                    ->addColumn('id_enc', function($row){
                        
                        return encrypt0($row->id);
                    })
                    ->addColumn('file_gambar', function($row){
                        $result='<div class="avatar avatar-xl">
                            <img src="'.asset('images/kolaborator/thumb/'.$row->file_gambar).'">
                        </div>';
                        return $result;
                    })

                    ->rawColumns(['action','aktif','file_gambar','role'])
                    ->make(true);
        }
    }

    public function get_data(Request $request)
    {
        $id = decrypt0($request->id);
        $q = Kolaborator::where('id', $id)->first();

        return response()->json([
            'id' => encrypt0($q->id),
            'result' => $q,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $d['title']='Tambah Kolaborator';
        return view('a.pages.kolaborators.create',$d);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $id='';
        if(!empty($request->id)){
            $id=decrypt0($request->id);
        }
        $rules = [
            'jenis'=>'required',
            'nama'=>'required',
            'deskripsi'=>'nullable',
            'file_gambar'=>'max:2048|mimes:jpeg,png',
        ];

        $messages = [
        ];

        $request->validate($rules,$messages);

        try {
            if ($request->param == 'add') {

                $field = new Kolaborator;
                $text = 'Data sukses disimpan';
            } else {

                $field = Kolaborator::find($id);
                Storage::disk('kolaborator_gambar')->delete(['original/'.$field->file_gambar, 'medium/'.$field->file_gambar,'thumb/'.$field->file_gambar]);
                $text = 'Data sukses diupdate';
            }
            

            $field->nama = $request->nama;
            $field->jenis = $request->jenis;
            $field->deskripsi = $request->deskripsi;
            $field->link = $request->link;
            if(!empty($request->file_gambar)){
                

                $file = $request->file('file_gambar');
                $ext = $file->getClientOriginalExtension();
                $uuid = Str::uuid() . '.' . $ext;

                // Simpan original
                Storage::disk('kolaborator_gambar')->putFileAs('original', $file, $uuid);

                // Resize medium (800px)
                $mediumImage = Image::make($file->getRealPath())
                    ->resize(800, null, function ($c) {
                        $c->aspectRatio();
                        $c->upsize();
                    })
                    ->encode($ext, 75);
                Storage::disk('kolaborator_gambar')->put("medium/{$uuid}", (string) $mediumImage);

                // Resize thumb (300px)
                $thumbImage = Image::make($file->getRealPath())
                    ->resize(300, null, function ($c) {
                        $c->aspectRatio();
                        $c->upsize();
                    })
                    ->encode($ext, 75);
                Storage::disk('kolaborator_gambar')->put("thumb/{$uuid}", (string) $thumbImage);

                $field->file_gambar = $uuid;
            }
           

            $field->save();
            return response()->json([
                'text' => $text,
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
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $field = Kolaborator::find(decrypt0($id));        
            Storage::disk('kolaborator_gambar')->delete(['original/'.$field->file_gambar, 'medium/'.$field->file_gambar,'thumb/'.$field->file_gambar]);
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
