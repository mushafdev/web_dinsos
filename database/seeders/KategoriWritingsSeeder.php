<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class KategoriWritingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
         DB::table('kategori_writings')->insert([
             ['kategori'=>'Berita','slug'=>'berita','created_at' => now(), 'updated_at' => now()],
             ['kategori'=>'Pengumuman','slug'=>'pengumuman','created_at' => now(), 'updated_at' => now()],
             ['kategori'=>'Kegiatan','slug'=>'kegiatan','created_at' => now(), 'updated_at' => now()],
             ['kategori'=>'Beasiswa','slug'=>'beasiswa','created_at' => now(), 'updated_at' => now()],
         ]);

    }
}
