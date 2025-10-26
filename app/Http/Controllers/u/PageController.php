<?php

namespace App\Http\Controllers\u;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PageStatic;
use Illuminate\Support\Facades\DB;

class PageController extends Controller
{
    public function index($slug)
    {
        $d['title']='Beranda';
        $d['meta'] = [
            'title' => NULL,
            'description' => NULL,
            'image' => asset('website/assets/images/logo/logo.png'),
            'image_alt' => NULL,
            'url' => url()->current(),
        ];
        $d['page'] = PageStatic::where('slug', $slug)->firstOrFail();
        return view('u.pages.page',$d);
    }

}
