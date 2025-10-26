<?php

namespace App\Http\Controllers\a;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Album;
use App\Models\Gallery;
use Throwable;
use DataTables;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use App\Services\ImageService;
use Image;


class GalleriesController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:gallery-list', only : ['index','get_writings']),
            new Middleware('permission:gallery-create', only : ['create','store']),
            new Middleware('permission:gallery-edit', only : ['edit','update']),
            new Middleware('permission:gallery-delete', only : ['destroy']),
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
        $d['title']='Galeri';
        $d['albums'] = DB::table('albums')
        ->leftJoin('galleries', 'albums.id', '=', 'galleries.album_id')
        ->select(
            'albums.*',
            DB::raw('COUNT(galleries.id) as images_count')
        )
        ->groupBy('albums.id')
        ->orderBy('albums.created_at', 'desc')
        ->get();
        return view('a.pages.galleries.index',$d);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function storeAlbum(Request $request)
    {
        $id = '';
        if (!empty($request->id)) {
            $id = decrypt0($request->id);
        }
        $rules = [
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'file_album'      => 'nullable|image|mimes:jpeg,png|max:2048', // multiple
        ];

        $messages = [
            'title.required' => 'Album name is required',
            'file_album.mimes'   => 'Only JPEG or PNG images are allowed',
            'file_album.max'     => 'Maximum file size is 2MB per image'
        ];

        $validated = $request->validate($rules, $messages);

        $text = '';
        try {
            DB::transaction(function() use ($request, $id,&$text) {
                if ($request->param == 'add') {
                    $album = new Album;
                    $text  = 'Data sukses disimpan';
                } else {
                    $album = Album::findOrFail($id);
                    $text  = 'Data sukses diupdate';
                }
                $album->title       = $request->title;
                $album->description = $request->description;

                if (!empty($request->file_album)) {
                    if ($request->param != 'add' && !empty($album->file)) {
                        Storage::disk('albums')->delete($album->file);
                    }
                    $imgName = time() . '.' . $request->file_album->extension();

                    $image = Image::make($request->file_album)
                        ->encode($request->file_album->getClientOriginalExtension(), 75); // kualitas 75%

                    Storage::disk('albums')->put($imgName, (string) $image);

                    $album->file = $imgName;
                }

                $album->save();
            });

            return response()->json([
                'text'   => $text,
                'status' => 200,
            ]);

        } catch (Throwable $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function editAlbum($id)
    {
        $album = Album::findOrFail(decrypt0($id));

        return response()->json([
            'id'          => encrypt0($album->id), // kirim kembali dalam bentuk terenkripsi
            'title'       => $album->title,
            'description' => $album->description,
            'file'        => $album->file, // nama file gambar
        ]);
    }

    public function deleteAlbum($id)
    {
        $id = decrypt0($id);
        try {
            DB::transaction(function() use ($id) {
                $album = Album::findOrFail($id);

                // Hapus file gambar cover jika ada
                if ($album->file && Storage::disk('albums')->exists($album->file)) {
                    Storage::disk('albums')->delete($album->file);
                }

                // Kalau ada relasi foto tambahan, hapus juga di sini
                // $album->photos()->delete();

                $album->delete();
            });

            return response()->json([
                'text' => 'Album berhasil dihapus',
                'status' => 200
            ]);

        } catch (Throwable $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getAlbumImages($id)
    {
        try {
            $albumId = decrypt0($id); // decrypt ID terenkripsi
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid album ID'], 400);
        }

        // Ambil data album
        $album = DB::table('albums')
            ->where('id', $albumId)
            ->select('id', 'title', 'description')
            ->first();

        if (!$album) {
            return response()->json(['error' => 'Album not found'], 404);
        }

        // Ambil data gambar album
        $images = DB::table('galleries')
            ->where('album_id', $albumId)
            ->select('id', 'file', 'caption as title')
            ->get()
            ->map(function ($img) {
                return [
                    'id' => $img->id,
                    'url' => $img->file 
                        ? asset('images/galleries/' . $img->file) 
                        : 'https://via.placeholder.com/300x200?text=No+Image',
                    'alt' => $img->title ?? null
                ];
            });

        return response()->json([
            'album' => [
                'id' => encrypt0($album->id),
                'title' => $album->title,
                'description' => $album->description,
                'images_count' => $images->count(),
            ],
            'images' => $images
        ]);
    }

    public function deleteSelectedImages(Request $request)
    {
        $ids = $request->ids ?? [];

        if (empty($ids)) {
            return response()->json(['success' => false]);
        }

        $images = DB::table('galleries')->whereIn('id', $ids)->get();

        foreach ($images as $img) {
            if ($img->file) {
                Storage::disk('galleries')->delete($img->file);
            }
        }

        DB::table('galleries')->whereIn('id', $ids)->delete();

        return response()->json([
            'success' => true,
        ]);
    }

    public function uploadGallery(Request $request)
    {
        $request->validate([
            'album_id' => 'required',
            'images.*' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);
        $albumId = decrypt0($request->album_id); 
        try {
           if ($request->hasFile('images')) {
                foreach ($request->file('images') as $file) {
                    // Ambil nama file asli
                    $filename = time() . '_' . $file->getClientOriginalName();

                    // Simpan file ke disk "galleries"
                    Storage::disk('galleries')->put($filename, file_get_contents($file));

                    // Simpan hanya nama file ke database
                    DB::table('galleries')->insert([
                        'album_id'   => $albumId, // pastikan album_id sudah didecrypt
                        'file'       => $filename, // hanya nama file
                        'caption'    => null,
                        'description'=> null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function updateGallery(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'caption' => 'nullable|string|max:255'
        ]);

        $updated = DB::table('galleries')
            ->where('id', $request->id)
            ->update([
                'caption' => $request->caption,
                'updated_at' => now()
            ]);

        return response()->json([
            'success' => $updated > 0
        ]);
    }   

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
        return view('a.pages.galleries.edit',$d);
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
