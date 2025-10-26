<?php

namespace App\Http\Controllers\u;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        $d['title']='Beranda';
        $d['meta'] = [
            'title' => NULL,
            'description' => NULL,
            'image' => asset('website/assets/images/logo/logo.png'),
            'image_alt' => NULL,
            'url' => url()->current(),
        ];
        $d['beritas']=DB::table('writings')->where('status','published')->limit(4)->get();
        $d['banners']=DB::table('banners')->get();
        $d['youtubeVideos']=DB::table('youtubes')->get();
        $d['linkTerkait']=DB::table('links')->get();
        return view('u.pages.home',$d);
    }

}
