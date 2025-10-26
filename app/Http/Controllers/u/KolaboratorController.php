<?php

namespace App\Http\Controllers\u;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class KolaboratorController extends Controller
{
    public function index(string $slug)
    {
        $data=DB::table('kolaborators')->where('jenis',$slug)->get();
        $title=Str::title(str_replace('-', ' ', $slug));
        $d['title']=$title;
        $d['data']=$data;
        $d['meta'] = [
            'title' => $title,
            'description' => NULL,
            'image' => asset('website/assets/images/source/profil-perusahaan-header.png'),
            'image_alt' => $slug,
            'url' => url()->current(),
        ];
        $view=array(
            'lembaga'=>'lembaga',
            'individu'=>'individu',
        );
        return view('u.pages.kolaborator.'.$view[$slug],$d);
    }

}
