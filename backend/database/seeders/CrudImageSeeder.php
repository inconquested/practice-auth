<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CrudImage;

class CrudImageSeeder extends Seeder
{
    public function run(): void
    {
        CrudImage::create([
            'title' => 'Gambar Alfa',
            'qty' => 3,
            'description' => 'Deskripsi gambar alfa',
            'image_url' => null,
            'qlty' => 7.2,
        ]);
    }
}
