<?php

namespace App\Http\Controllers\u;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class WritingController extends Controller
{
    public function index(string $slug)
    {
        $title = Str::title(str_replace('-', ' ', $slug));

        $writings = DB::table('writings')
        ->join('admins', 'admins.user_id', '=', 'writings.writer_id')
        ->where('writings.status', 'published')
        ->select('writings.*', 'admins.nama as admin')
        ->orderBy('writings.published_at', 'desc')
        ->paginate(6)
        ->through(function ($row) {
            $row->kategories = DB::table('writing_kategories')
                ->join('kategori_writings', 'kategori_writings.id', '=', 'writing_kategories.kategori_writing_id')
                ->select('kategori_writings.kategori', 'kategori_writings.slug')
                ->where('writing_kategories.writing_id', $row->id)
                ->get();
            return $row;
        });


        $d['title'] = $title;
        $d['meta'] = [
            'title' => $title,
            'description' => NULL,
            'image' => asset('website/assets/images/source/profil-perusahaan-header.png'),
            'image_alt' => $slug,
            'url' => url()->current(),
        ];
        $d['writings'] = $writings;

        return view('u.pages.writing.index', $d);
    }

    
    public function detail(string $slug)
    {

        $writing=DB::table('writings')
        ->join('admins','admins.user_id','=','writings.writer_id')
        ->where('writings.slug',$slug)
        ->where('writings.status','published')
        ->select('writings.*','admins.nama as admin')
        ->orderBy('published_at','desc')->first();
        if (!$writing) {
            abort(404, 'Writing not found');
        }
        $kategories=DB::table('writing_kategories')
        ->join('kategori_writings','kategori_writings.id','=','writing_kategories.kategori_writing_id')
        ->select('kategori_writings.kategori','kategori_writings.slug')
        ->where('writing_kategories.writing_id',$writing->id)->get();
        
        $title=$writing->title;
        $d['title']=$title;
        $d['meta'] = [
            'title' => $title,
            'description' =>  Str::limit(strip_tags($writing->content), 160),
            'image' => asset('images/writing/thumb/'.$writing->file_gambar),
            'image_alt' => $title,
            'url' => url()->current(),
        ];
        $d['writing']=$writing;
        $d['kategories']=$kategories;
        return view('u.pages.writing.detail',$d);
    }

}
