<?php

namespace App\Http\Controllers\u;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class TalentPortofolioController extends Controller
{
    public function index()
    {
        $title = 'Talent Portofolio';
        $d['title'] = $title;
        $d['meta'] = [
            'title' => $title,
            'description' => null,
            'image' => asset('website/assets/images/logo/logo.png'),
            'image_alt' => $title,
            'url' => url()->current(),
        ];

        $d['talents'] = DB::table('talents')
            ->leftJoin('jurusans', 'jurusans.id', '=', 'talents.jurusan_id')
            ->select(
                'talents.*',
                'jurusans.nama as jurusan_nama'
            )
            ->orderBy('talents.nama')
            ->paginate(12);

        return view('u.pages.talent_portofolio.index', $d);
    }


    
    public function detail(string $id)
    {
        $talent = DB::table('talents')
            ->join('jurusans', 'jurusans.id', '=', 'talents.jurusan_id')
            ->where('talents.id', $id)
            ->select('talents.*', 'jurusans.nama as jurusan_nama')
            ->first();

        if (!$talent) {
            abort(404);
        }

        $title = 'Detail Talent';

        $d['title'] = $title;
        $d['meta'] = [
            'title' => $title,
            'description' => strip_tags($talent->deskripsi ?? ''),
            'image' => asset('storage/talents/' . ($talent->file_foto ?? 'default.jpg')),
            'image_alt' => $talent->nama,
            'url' => url()->current(),
        ];

        $d['talent'] = $talent;

        $d['portofolios'] = DB::table('talent_portofolios')
            ->where('talent_id', $talent->id)
            ->orderBy('tgl', 'desc')->get();

        return view('u.pages.talent_portofolio.detail', $d);
    }


}
