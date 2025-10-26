<?php

namespace App\Http\Controllers\a;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Unduhan;
use App\Models\UnduhanTable;
use App\Models\UnduhanTableRow;
use Throwable;
use DataTables;
use Illuminate\Support\Facades\Storage;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Gate;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class UnduhansController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:unduhans-list', only : ['index','get_unduhans','get_data']),
            new Middleware('permission:unduhans-create', only : ['store']),
            new Middleware('permission:unduhans-edit', only : ['store']),
            new Middleware('permission:unduhans-delete', only : ['destroy']),
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $d['title']='Unduhan';
        return view('a.pages.unduhans.index',$d);
    }

    public function get_unduhans(Request $request)
    {
        if ($request->ajax()) {
            $data = Unduhan::orderBy('unduhans.created_at','desc')->get();
            return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function($row){
                        
                        $btn='<div class="btn-group">
                        <button class="btn" type="button"  data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-three-dots" aria-hidden="true"></i>
                        </button>
                        <ul class="dropdown-menu">';
                        $btn.='<li><h6 class="dropdown-header">Action </h6></li>';
                        if (Gate::allows('unduhans-detail')) {
                            $btn.= '<li><a href="'.route('unduhans.show',encrypt0($row->id)).'" title="Daftar Unduhan" class="dropdown-item text-info detail"><i class="bi bi-list"></i> Daftar Unduhan</a></li>';
                        }
                        if (Gate::allows('unduhans-edit')) {
                            $btn.= '<li><a href="#" data-id="' . encrypt0($row->id) . '" title="Edit" class="dropdown-item edit" data-bs-toggle="modal" data-bs-target="#modal"><i class="icon-mid bi bi-pencil-square me-2" aria-hidden="true"></i> Edit</a></li>';
                        }
                        if (Gate::allows('unduhans-delete')) {
                            $btn.= '<li><a href="#" class="dropdown-item delete text-danger" title="Hapus" title="Hapus" data-id="'.encrypt0($row->id).'"><i class="icon-mid bi bi-trash me-2" aria-hidden="true"></i> Delete</a></li>';
                        }
                        $btn.='</ul>';
                        $btn.='</div>';
                        return $btn;
                    })
                    ->addColumn('id_enc', function($row){
                        
                        return encrypt0($row->id);
                    })

                    ->rawColumns(['action','aktif','file_gambar','role'])
                    ->make(true);
        }
    }

    public function get_data(Request $request)
    {
        $id = decrypt0($request->id);
        $q = Unduhan::where('id', $id)->first();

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
        $d['title']='Tambah Unduhan';
        return view('a.pages.unduhans.create',$d);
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
            'nama'=>'required',
            'deskripsi'=>'nullable',
        ];

        $messages = [
        ];

        $request->validate($rules,$messages);

        try {
            if ($request->param == 'add') {

                $field = new Unduhan;
                $text = 'Data sukses disimpan';
                $field->inserted_by = auth()->user()->id;
            } else {

                $field = Unduhan::find($id);
                $text = 'Data sukses diupdate';
                $field->updated_by = auth()->user()->id;
            }
            

            $field->nama = $request->nama;
            $field->slug = Str::slug($request->nama, '-');
            $field->deskripsi = $request->deskripsi;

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
        $id = decrypt0($id);
        $d['title'] = 'Daftar Unduhan';
        $d['unduhan'] = Unduhan::find($id);
        $unduhan_tables= DB::table('unduhan_tables')
            ->where('unduhan_id', $id)
            ->orderBy('urutan', 'asc')
            ->get()
            ->map(function ($item) {
                $item->id_enc = encrypt0($item->id);
                $item->unduhan_table_rows = DB::table('unduhan_table_rows')
                    ->where('unduhan_table_id', $item->id)
                    ->get();
                return $item;
            });
        $d['unduhan_tables'] =$unduhan_tables;
        if (!$d['unduhan']) {
            abort(404);
        }
        return view('a.pages.unduhans.show', $d);
        
    }

    public function storeTable(Request $request)
    {
        $id='';
        if(!empty($request->id_table)){
            $id=decrypt0($request->id_table);
        }
        $rules = [
            'judul' => 'required',
            'deskripsi' => 'nullable',
            'urutan' => 'required|integer',
        ];

        $messages = [
        ];

        $request->validate($rules, $messages);

        try {
            if ($request->param_table == 'add') {
                $field = new UnduhanTable;
                $text = 'Data sukses disimpan';
            } else {
                $field = UnduhanTable::find($id);
                $text = 'Data sukses diupdate';
            }

            $field->judul = $request->judul;
            $field->deskripsi = $request->deskripsi;
            $field->urutan = $request->urutan;
            $field->unduhan_id = decrypt0($request->unduhan_id);

            $field->save();
            return response()->json([
                'text' => $text,
                'status' => 200,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }


    public function get_dataTable(Request $request)
    {
        $id = decrypt0($request->id);
        $q = UnduhanTable::where('id', $id)->first();

        return response()->json([
            'id' => encrypt0($q->id),
            'result' => $q,
        ]);
    }

    public function destroyTable(string $id)
    {
        try {
            $field = UnduhanTable::find(decrypt0($id));
            if (!$field) {
                return response()->json([
                    'message' => 'Data tidak ditemukan'
                ], 404);
            }
            $table_rows = UnduhanTableRow::where('unduhan_table_id', $field->id)->get();
            foreach ($table_rows as $row) {
                if($row->file){
                    Storage::disk('unduhan')->delete($row->file);
                }
                $row->delete();
            }
            $field->delete();
            return response()->json([
                'text' => 'Data sukses dihapus',
                'status' => 200,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    public function storeRow(Request $request)
    {
        $id='';
        if(!empty($request->id_row)){
            $id=decrypt0($request->id_row);
        }
        $rules = [
            'nama' => 'required',
            'unduhan_table_id' => 'required',
            'link' => 'nullable',
            'file' => 'nullable|file|mimes:pdf', // Adjust file types and size as needed
        ];

        $messages = [
        ];

        $request->validate($rules, $messages);

        try {
            if ($request->param_row == 'add') {
                $field = new UnduhanTableRow;
                $text = 'Data sukses disimpan';
            } else {
                $field = UnduhanTableRow::find($id);
                $text = 'Data sukses diupdate';
            }

            $field->nama = $request->nama;
            $field->link = $request->link;
            $field->unduhan_table_id = decrypt0($request->unduhan_table_id);
            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $filename = time() . '_' . Str::slug($field->nama) . '.' . $file->getClientOriginalExtension();
                Storage::disk('unduhan')->put($filename, file_get_contents($file));
                $field->file = $filename;
            }

            $field->save();
            return response()->json([
                'text' => $text,
                'status' => 200,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }


    public function get_dataRow(Request $request)
    {
        $id = decrypt0($request->id);
        $q = UnduhanTableRow::where('id', $id)->first();

        return response()->json([
            'id' => encrypt0($q->id),
            'result' => $q,
        ]);
    }

    public function destroyRow(string $id)
    {
        try {
            $field = UnduhanTableRow::find(decrypt0($id));

            if(!empty($field->file)){
                Storage::disk('unduhan')->delete($field->file);
            }
            if (!$field) {
                return response()->json([
                    'message' => 'Data tidak ditemukan'
                ], 404);
            }
            $field->delete();
            return response()->json([
                'text' => 'Data sukses dihapus',
                'status' => 200,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $field = Unduhan::find(decrypt0($id));        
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
