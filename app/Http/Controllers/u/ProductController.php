<?php

namespace App\Http\Controllers\u;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(string $slug)
    {
        $title=Str::title(str_replace('-', ' ', $slug));
        $d['title']=$title;
        $d['meta'] = [
            'title' => $title,
            'description' => NULL,
            'image' => asset('website/assets/images/source/profil-perusahaan-header.png'),
            'image_alt' => $slug,
            'url' => url()->current(),
        ];
        return view('u.pages.writing.index',$d);
    }
    
    public function detail(string $jenis,string $slug)
    {

        $product=FALSE;
        if($jenis=='book'){
            $product=DB::table('books')->where('slug',$slug)->first();
            $d['products']=DB::table($jenis.'s')->whereNotIn('slug',[$slug])->limit(4)->get();
        }
        if (!$product) {
            abort(404, 'Product not found');
        }
        
        $title=$product->nama;
        $d['title']=$title;
        $d['meta'] = [
            'title' => $title,
            'description' =>  Str::limit(strip_tags($product->deskripsi), 160),
            'image' => asset('images/'.$jenis.'/thumb/'.$product->file_gambar),
            'image_alt' => $title,
            'url' => url()->current(),
        ];
        $d['product']=$product;
        return view('u.pages.product.detail',$d);
    }

}
