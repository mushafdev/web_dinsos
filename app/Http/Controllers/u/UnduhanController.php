<?php

namespace App\Http\Controllers\u;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Unduhan;
use App\Models\UnduhanTable;
use App\Models\UnduhanTableRow;
use Illuminate\Support\Facades\DB;

class UnduhanController extends Controller
{
    public function index()
    {
        $d['title']='Unduhan';
        $d['meta'] = [
            'title' => NULL,
            'description' => NULL,
            'image' => asset('website/assets/images/logo/logo.png'),
            'image_alt' => NULL,
            'url' => url()->current(),
        ];
        $unduhans=DB::table('unduhans')->get();
        $unduhans->transform(function($item){
            $item->tables=UnduhanTable::where('unduhan_id',$item->id)->orderBy('urutan','asc')->get();
            $item->tables->transform(function($table){
                $table->rows=UnduhanTableRow::where('unduhan_table_id',$table->id)->get();
                return $table;
            });
            return $item;
        });
        $d['unduhans'] = $unduhans;
        return view('u.pages.unduhan.index',$d);
    }
    
}
