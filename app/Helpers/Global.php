<?php

use Carbon\Carbon;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
/**
 * Write code on Method
 *
 * @return response()
 */

if (! function_exists('encrypt0')) {
    function encrypt0($string)
    {
        return base64_encode(Crypt::encryptString($string));
    }
}

if (! function_exists('decrypt0')) {
    function decrypt0($string)
    {
        try {
            return Crypt::decryptString(base64_decode($string));
        } catch (DecryptException $e) {
            abort(404);
        }
    }
}

if (! function_exists('convertYmdToMdy')) {
    function convertYmdToMdy($date)
    {
        return Carbon::createFromFormat('Y-m-d', $date)->format('m-d-Y');
    }
}

if (! function_exists('convertYmdToMdy2')) {
    function convertYmdToMdy2($date)
    {
        return Carbon::createFromFormat('Y-m-d', $date)->format('d/m/Y');
    }
}

if (! function_exists('toDatetime')) {
    function toDatetime($datetime)
    {
        return Carbon::createFromFormat('Y-m-d H:i:s', $datetime)->format('d/m/Y H:i');
    }
}

if (! function_exists('DatetimeToDate')) {
    function DatetimeToDate($datetime)
    {
        return Carbon::createFromFormat('Y-m-d H:i:s', $datetime)->format('Y-m-d');
    }
}
  
/**
 * Write code on Method
 *
 * @return response()
 */
if (! function_exists('convertMdyToYmd')) {
    function convertMdyToYmd($date)
    {
        return Carbon::createFromFormat('m-d-Y', $date)->format('Y-m-d');
    }
}

if (!function_exists('deskripsi_berita')) {
    function deskripsi_berita(string $content, int $limit = 150): string
    {
        $clean = strip_tags($content);
        $clean = html_entity_decode($clean);
        $clean = str_replace("\xc2\xa0", ' ', $clean); // Hapus non-breaking space UTF-8
        $clean = str_replace('&nbsp;', ' ', $clean);   // Hapus entitas jika masih ada
        return Str::limit(trim($clean), $limit, '...');
    }
}

if (! function_exists('identity')) {
    function identity()
    {
        $result = array (
            'title'=>   "Dinas Sosial Kabupaten Gowa",
            'singkat'=>   'Dinas Sosial Kabupaten Gowa',
            'deskripsi'=>   'Dinas Sosial Kabupaten Gowa .',
            'image_url'=>   asset('website/assets/images/logo/logo.png'),
            'sub_title'=>'Dinas Sosial Kabupaten Gowa',
            'text'=>'',
            'by'=>'Dinas Sosial Kabupaten Gowa',
            'support'=>'Dinas Sosial Kabupaten Gowa',
            'assets_version'=>'1.8',
        );
        return $result;
    }
}

if (!function_exists('menu_active')) {
    function menu_active($patterns, $class = 'active') {
        foreach ((array) $patterns as $pattern) {
            if (request()->is($pattern)) {
                return $class;
            }
        }
        return '';
    }
}

if (! function_exists('setting')) {
    function setting()
    {
        $result = DB::table('settings')->first();
        return $result;
    }
}

if (! function_exists('writingList')) {
    function writingList($kategori, $limit)
    {
        $writing = DB::table('writing_kategories')
            ->join('kategori_writings', 'kategori_writings.id', '=', 'writing_kategories.kategori_writing_id')
            ->join('writings', 'writings.id', '=', 'writing_kategories.writing_id')
            ->join('admins', 'admins.user_id', '=', 'writings.writer_id');

        if ($kategori !== null) {
            $writing->where('kategori_writings.slug', $kategori);   
        }

        $writing = $writing->where('writings.status', 'published')
            ->select('writings.*', 'admins.nama as admin')
            ->orderBy('writings.published_at', 'desc')
            ->limit($limit)
            ->get();

        $writing = $writing->map(function ($row) {
            $row->kategories = DB::table('writing_kategories')
                ->join('kategori_writings', 'kategori_writings.id', '=', 'writing_kategories.kategori_writing_id')
                ->select('kategori_writings.kategori', 'kategori_writings.slug')
                ->where('writing_kategories.writing_id', $row->id)
                ->get();
            return $row;
        });

        return $writing;
    }
}


if (! function_exists('getMonthFromNumber')) {
    function getMonthFromNumber($num)
    {
        $bulan = array (
            1 =>   'Januari',
            'Februari',
            'Maret',
            'April',
            'Mei',
            'Juni',
            'Juli',
            'Agustus',
            'September',
            'Oktober',
            'November',
            'Desember'
        );

        return $bulan[$num];
    }
}

if (! function_exists('statusUjian')) {
    function statusUjian($status,$jenis)
    {
        $result = array (
            'draft' =>array(
                'badge'=>'bg-light-secondary',
                'text'=>'Draft',
            ),
            
            'published' =>array(
                'badge'=>'bg-warning',
                'text'=>'Dipublish',
            ),
            'complete' =>array(
                'badge'=>'bg-success',
                'text'=>'Selesai',
            ),
        );

        return $result[$status][$jenis];
    }
}

if (! function_exists('tgl_indo')) {
    function tgl_indo($tanggal){
        if($tanggal=='' || $tanggal=='0000-00-00' ){
            return '-';
        }else{
            $bulan = array (
                1 =>   'Januari',
                'Februari',
                'Maret',
                'April',
                'Mei',
                'Juni',
                'Juli',
                'Agustus',
                'September',
                'Oktober',
                'November',
                'Desember'
            );
            $pecahkan = explode('-', $tanggal);
            return $pecahkan[2] . ' ' . $bulan[ (int)$pecahkan[1] ] . ' ' . $pecahkan[0];
        }

    }
}

if (!function_exists('tgl_indo_datetime')) {
    function tgl_indo_datetime($date, bool $with_time = false): string
    {
        if (!$date) return '-';

        try {
            $dt = \Carbon\Carbon::parse($date);

            $bulan = [
                1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
            ];

            $tanggal = $dt->format('d');
            $bulanIndo = $bulan[(int)$dt->format('m')];
            $tahun = $dt->format('Y');

            $jam = $dt->format('H:i');

            return $with_time ? "$tanggal $bulanIndo $tahun $jam" : "$tanggal $bulanIndo $tahun";
        } catch (\Exception $e) {
            return '-';
        }
    }
}


if (! function_exists('monthToRomawi')) {
    function monthToRomawi($bulan) {
        // Array mapping bulan ke angka Romawi
        $romawi = [
            1 => 'I',
            2 => 'II',
            3 => 'III',
            4 => 'IV',
            5 => 'V',
            6 => 'VI',
            7 => 'VII',
            8 => 'VIII',
            9 => 'IX',
            10 => 'X',
            11 => 'XI',
            12 => 'XII'
        ];
    
        if (isset($romawi[$bulan])) {
            return $romawi[$bulan];
        } else {
            return "???";
        }
    }
}
