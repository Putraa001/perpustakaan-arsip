<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DocumentTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $documentTypes = [
            [
                'name' => 'PDF Document',
                'slug' => 'pdf',
                'allowed_extensions' => ['pdf']
            ],
            [
                'name' => 'Microsoft Word',
                'slug' => 'word',
                'allowed_extensions' => ['doc', 'docx']
            ],
            [
                'name' => 'Microsoft Excel',
                'slug' => 'excel',
                'allowed_extensions' => ['xls', 'xlsx']
            ],
            [
                'name' => 'Microsoft PowerPoint',
                'slug' => 'powerpoint',
                'allowed_extensions' => ['ppt', 'pptx']
            ],
            [
                'name' => 'Image',
                'slug' => 'image',
                'allowed_extensions' => ['jpg', 'jpeg', 'png', 'gif']
            ]
        ];

        foreach ($documentTypes as $type) {
            \App\Models\DocumentType::create($type);
        }
    }
}
