<?php

namespace App\Http\Controllers\u;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Inbox;

class LayananController extends Controller
{
    public function index()
    {
        $title='Layanan Kami';
        $d['title']=$title;
        $d['meta'] = [
            'title' => $title,
            'description' => NULL,
            'image' => asset('website/assets/images/source/profil-perusahaan-header.png'),
            'image_alt' => 'kontak kami',
            'url' => url()->current(),
        ];
        return view('u.pages.layanan',$d);
    }

}
