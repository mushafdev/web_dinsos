<?php

namespace App\Http\Controllers\u;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Gallery;
use App\Models\Album;
use Illuminate\Support\Facades\DB;

class GalleryController extends Controller
{
    public function index()
    {
        $d['title']='Gallery';
        $d['meta'] = [
            'title' => NULL,
            'description' => NULL,
            'image' => asset('website/assets/images/logo/logo.png'),
            'image_alt' => NULL,
            'url' => url()->current(),
        ];
        $d['albums'] = DB::table('albums')
        ->leftJoin('galleries', 'albums.id', '=', 'galleries.album_id')
        ->select(
            'albums.*',
            DB::raw('COUNT(galleries.id) as images_count')
        )
        ->groupBy('albums.id')
        ->orderBy('albums.created_at', 'desc')
        ->get();
        return view('u.pages.gallery.album',$d);
    }
    
    public function show($id)
    {
        if(!$id) return abort(404);
        $d['title']='Gallery';
        $d['meta'] = [
            'title' => NULL,
            'description' => NULL,
            'image' => asset('website/assets/images/logo/logo.png'),
            'image_alt' => NULL,
            'url' => url()->current(),
        ];
        $d['galleries'] = Gallery::where('album_id',$id)->get();
        return view('u.pages.gallery.show',$d);
    }

}
