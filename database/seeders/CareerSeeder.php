<?php


namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class CareerSeeder extends Seeder
{
    public function run(): void
    {
        $rplId = DB::table('jurusans')->where('kode', 'RPL')->value('id');
        $htlId = DB::table('jurusans')->where('kode', 'HTL')->value('id');
        $gptId = DB::table('jurusans')->where('kode', 'GPT')->value('id');
        $titlId = DB::table('jurusans')->where('kode', 'TITL')->value('id');

        $careers = [
            // RPL
            ['Software Engineer', $rplId],
            ['Mobile App Developer', $rplId],
            ['Web Developer', $rplId],
            ['UI/UX Designer', $rplId],
            ['Data Analyst', $rplId],
            ['Game Developer', $rplId],
            ['Machine Learning Engineer', $rplId],
            ['DevOps Engineer', $rplId],
            ['Cybersecurity Analyst', $rplId],
            ['Technical Writer', $rplId],

            // HTL
            ['Manajer Hotel', $htlId],
            ['Front Office Staff', $htlId],
            ['Housekeeping Supervisor', $htlId],
            ['Food and Beverage Manager', $htlId],
            ['Chef de Partie', $htlId],
            ['Event Organizer', $htlId],
            ['Tour Guide', $htlId],
            ['Barista Profesional', $htlId],
            ['Guest Relations Officer', $htlId],
            ['Wedding Planner', $htlId],

            // GPT
            ['Ahli Geologi', $gptId],
            ['Teknisi Eksplorasi Tambang', $gptId],
            ['Ahli Geoteknik', $gptId],
            ['Quality Control Tambang', $gptId],
            ['Hydrogeologist', $gptId],
            ['Surveyor Tambang', $gptId],
            ['Environmental Consultant', $gptId],
            ['Pengawas Lapangan', $gptId],
            ['Mine Planning Engineer', $gptId],
            ['Ahli Pemetaan', $gptId],

            // TITL
            ['Teknisi Listrik', $titlId],
            ['Instalator Listrik Rumah', $titlId],
            ['Teknisi Panel Listrik', $titlId],
            ['Supervisor Proyek Listrik', $titlId],
            ['Maintenance Listrik Industri', $titlId],
            ['Desainer Jaringan Listrik', $titlId],
            ['PLN Field Technician', $titlId],
            ['Asisten Engineer', $titlId],
            ['Teknisi PLC', $titlId],
            ['Ahli Proteksi Listrik', $titlId],
        ];

        $data = [];

        foreach ($careers as [$name, $jurusanId]) {
            $slug = Str::slug($name);
            $data[] = [
                'nama' => $name,
                'jurusan_id' => $jurusanId,
                'slug' => $slug,
                'link' => "https://example.com/careers/{$slug}",
                'file_gambar' => "{$slug}.jpg",
                'deskripsi' => "Deskripsi singkat mengenai karier sebagai {$name}, mencakup tugas, keahlian, dan peluang kerja.",
                'inserted_by' => 1,
                'updated_by' => 1,
                'deleted_by' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];
        }

        DB::table('careers')->insert($data);
    }
}

