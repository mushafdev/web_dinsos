<?php

namespace App\Http\Controllers\u;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Inbox;

class ContactUsController extends Controller
{
    public function index()
    {
        $title='Konta Kami';
        $d['title']=$title;
        $d['meta'] = [
            'title' => $title,
            'description' => NULL,
            'image' => asset('website/assets/images/source/profil-perusahaan-header.png'),
            'image_alt' => 'kontak kami',
            'url' => url()->current(),
        ];
        return view('u.pages.contact_us',$d);
    }

    public function store(Request $request)
    {
        $rules = [
            'nama'=>'required',
            'email'=>'required|email:rfc,dns',
            'subject'=>'required',
            'message'=>'required|max:225',
        ];

        $messages = [
            // 'telp.required' => 'Kontak field is required',
        ];

        $request->validate($rules,$messages);

        try {

            $inbox= new Inbox;
            $inbox->email=$request->email;
            $inbox->nama = $request->nama;
            $inbox->subject = $request->subject;
            $inbox->pesan = $request->message;
            $saved=$inbox->save();
            
            if($saved){
                return redirect()->route('contact-us')->with('success','Pesan Berhasil dikirim. Silahkan tunggu balasan email dari kami');                   
            }
        } catch (\Throwable $e) {
            return back()->withErrors([
                'error_message' => 'Terjadi Kesalahan. Silahkan diulangi',
            ]);
        }
        
    }

}
