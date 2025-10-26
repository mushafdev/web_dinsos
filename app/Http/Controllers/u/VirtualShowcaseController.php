<?php

namespace App\Http\Controllers\u;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class VirtualShowcaseController extends Controller
{
    public function index()
    {
        $title='Virtual Showcase';
        $d['title']=$title;
        $d['meta'] = [
            'title' => $title,
            'description' => NULL,
            'image' => asset('website/assets/images/logo/logo.png'),
            'image_alt' => $title,
            'url' => url()->current(),
        ];
        return view('u.pages.virtual_showcase.index', $d);
    }

}
