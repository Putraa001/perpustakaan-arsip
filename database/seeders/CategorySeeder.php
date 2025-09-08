<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Dokumen Tingkat Pusat',
                'slug' => 'tingkat-pusat',
                'description' => 'Dokumen resmi dari pemerintah pusat'
            ],
            [
                'name' => 'Dokumen Tingkat Daerah',
                'slug' => 'tingkat-daerah',
                'description' => 'Dokumen resmi dari pemerintah daerah'
            ],
            [
                'name' => 'Perjanjian Kerja Sama',
                'slug' => 'perjanjian-kerja-sama',
                'description' => 'Dokumen perjanjian dan MoU'
            ],
            [
                'name' => 'Regulasi',
                'slug' => 'regulasi',
                'description' => 'Peraturan dan kebijakan pemerintah'
            ],
            [
                'name' => 'Laporan',
                'slug' => 'laporan',
                'description' => 'Laporan kegiatan dan keuangan'
            ],
            [
                'name' => 'Surat Edaran',
                'slug' => 'surat-edaran',
                'description' => 'Surat edaran dan instruksi'
            ]
        ];

        foreach ($categories as $category) {
            \App\Models\Category::create($category);
        }
    }
}
