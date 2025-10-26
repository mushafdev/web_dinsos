<?php

namespace App\Http\Controllers\u;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class CareerNavigatorController extends Controller
{
    public function index()
    {
        $title='Career Navigator';
        $d['title']=$title;
        $d['meta'] = [
            'title' => $title,
            'description' => NULL,
            'image' => asset('website/assets/images/logo/logo.png'),
            'image_alt' => $title,
            'url' => url()->current(),
        ];
        $d['jurusans'] = DB::table('jurusans')->select('id', 'nama','color','slug')->get();
        $d['careers'] = DB::table('careers')
            ->join('jurusans', 'jurusans.id', '=', 'careers.jurusan_id')
            ->select('careers.*','jurusans.nama as jurusan', 'jurusans.color','jurusans.slug as jurusan_slug')
            ->orderBy('nama')
            ->limit(12)->get();
        return view('u.pages.career_navigator.index', $d);
    }
    
    public function search(Request $request, $slug)
    {
        $jurusan_nama=DB::table('jurusans')
            ->select('nama','color')
            ->where('slug', $slug)
            ->first();
        if (!$jurusan_nama) {
            abort(404);
        }
        $title='Career Navigator';
        $d['title']=$title;
        $d['meta'] = [
            'title' => $title,
            'description' => NULL,
            'image' => asset('website/assets/images/logo/logo.png'),
            'image_alt' => $title,
            'url' => url()->current(),
        ];
        $d['jurusans'] = DB::table('jurusans')->select('id', 'nama','color','slug')->get();
        $d['careers'] = DB::table('careers')
            ->join('jurusans', 'jurusans.id', '=', 'careers.jurusan_id')
            ->select('careers.*','jurusans.nama as jurusan', 'jurusans.color','jurusans.slug as jurusan_slug')
            ->orderBy('nama')
            ->where('jurusans.slug',$slug)->get();
        $d['jurusan_nama'] = $jurusan_nama->nama;
        return view('u.pages.career_navigator.search', $d);
    }

}
