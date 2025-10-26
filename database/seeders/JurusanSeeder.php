<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class JurusanSeeder extends Seeder
{
    public function run(): void
    {
        $jurusans = [
            [
                'kode' => 'HTL',
                'nama' => 'Perhotelan',
                'slug' => Str::slug('Perhotelan'),
                'color'=> 'linear-gradient(135deg, #4CAF50 0%, #2E7D32 100%);',
                'link' => 'https://example.com/tkj',
                'file_gambar' => 'tkj.jpg',
                'deskripsi' => 'Jurusan yang mempelajari tentang jaringan komputer, pemrograman dasar, dan perangkat keras.',
                'inserted_by' => 1,
                'updated_by' => 1,
                'deleted_by' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'kode' => 'GPT',
                'nama' => 'Geologi Pertambangan',
                'slug' => Str::slug('Geologi Pertambangan'),
                'color'=> 'linear-gradient(135deg, #FF9800 0%, #F57C00 100%);',
                'link' => 'https://example.com/tkj',
                'file_gambar' => 'tkj.jpg',
                'deskripsi' => 'Jurusan yang mempelajari tentang jaringan komputer, pemrograman dasar, dan perangkat keras.',
                'inserted_by' => 1,
                'updated_by' => 1,
                'deleted_by' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'kode' => 'RPL',
                'nama' => 'Rekayasa Perangkat Lunak',
                'slug' => Str::slug('Rekayasa Perangkat Lunak'),
                'color'=> 'linear-gradient(135deg, #2196F3 0%, #1976D2 100%);',
                'link' => 'https://example.com/rpl',
                'file_gambar' => 'rpl.jpg',
                'deskripsi' => 'Jurusan yang fokus pada pengembangan perangkat lunak, mulai dari analisis, desain, sampai implementasi.',
                'inserted_by' => 1,
                'updated_by' => 1,
                'deleted_by' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'kode' => 'TITL',
                'nama' => 'Teknik Instalasi Tenaga Listrik',
                'slug' => Str::slug('Teknik Instalasi Tenaga Listrik'),
                'color'=> 'linear-gradient(135deg, #FF5722 0%, #D84315 100%);',
                'link' => 'https://example.com/tbsm',
                'file_gambar' => 'tbsm.jpg',
                'deskripsi' => 'Jurusan yang mengajarkan perawatan dan perbaikan sepeda motor serta bisnis bengkel.',
                'inserted_by' => 1,
                'updated_by' => 1,
                'deleted_by' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ];

        DB::table('jurusans')->insert($jurusans);
    }
}
