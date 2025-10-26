<?php

namespace App\Http\Controllers\u;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class OurServicesController extends Controller
{
    public function index(string $slug)
    {
        $data='';
        if($slug=='jurnal'){
            $data=DB::table('jurnals')->get();
            $d['data']=$data;
            
        }
        
        if($slug=='buku'){
            $books=DB::table('books')->get();
            $d['books']=$books;
        }
        
        if($slug=='pendidikan-dan-pelatihan'){
        }

        $title=Str::title(str_replace('-', ' ', $slug));
        $d['title']=$title;
       
        $d['meta'] = [
            'title' => $title,
            'description' => NULL,
            'image' => asset('website/assets/images/source/profil-perusahaan-header.png'),
            'image_alt' => $slug,
            'url' => url()->current(),
        ];
        $view=array(
            'jurnal'=>'jurnal',
            'buku'=>'buku',
            'hki'=>'hki',
            'pembuatan-aplikasi'=>'pembuatan_aplikasi',
            'pendidikan-dan-pelatihan'=>'pendidikan_pelatihan',
            'seminar-dan-konferensi'=>'seminar_konferensi'
        );
        return view('u.pages.our_services.'.$view[$slug],$d);
    }

}
