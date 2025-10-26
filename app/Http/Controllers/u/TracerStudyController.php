<?php

namespace App\Http\Controllers\u;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class TracerStudyController extends Controller
{
    public function index()
    {
        $title='Tracer Study';
        $d['title']=$title;
        $d['meta'] = [
            'title' => $title,
            'description' => NULL,
            'image' => asset('website/assets/images/logo/logo.png'),
            'image_alt' => $title,
            'url' => url()->current(),
        ];
        $d['jurusans'] = DB::table('jurusans')->select('id','nama')->get();
        $total = DB::table('tracer_studies')->count();
        $kuliahCount = DB::table('tracer_studies')->where('kerja_kuliah', 'Kuliah')->count();
        $kerjaCount = DB::table('tracer_studies')->where('kerja_kuliah', 'Kerja')->count();

        $kuliahPercent = $total > 0 ? round(($kuliahCount / $total) * 100, 1) : 0;
        $kerjaPercent = $total > 0 ? round(($kerjaCount / $total) * 100, 1) : 0;

        $d['kuliahPercent'] = $kuliahPercent;
        $d['kerjaPercent'] = $kerjaPercent;
        $d['kuliahCount'] = $kuliahCount;
        $d['kerjaCount'] = $kerjaCount;
        return view('u.pages.tracer_study.index', $d);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'nisn' => 'nullable|string|max:20',
            'kontak' => 'nullable|string|max:50',
            'alamat' => 'nullable|string',
            'jurusan_id' => 'required|exists:jurusans,id',
            'kerja_kuliah' => 'required|in:Kerja,Kuliah',
            'instansi_universitas' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        DB::table('tracer_studies')->insert([
            'nama' => $request->nama,
            'nisn' => $request->nisn,
            'kontak' => $request->kontak,
            'alamat' => $request->alamat,
            'jurusan_id' => $request->jurusan_id,
            'kerja_kuliah' => $request->kerja_kuliah,
            'instansi_universitas' => $request->instansi_universitas,
            'inserted_by' => null, // Bisa diisi user_id jika login
            'updated_by' => null,
            'deleted_by' => null,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        return redirect()->back()->with('success', 'Data berhasil disimpan.');
    }
    
   

}
