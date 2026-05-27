<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PlainCrud;

class PlainCrudSeeder extends Seeder
{
    public function run(): void
    {
        PlainCrud::create([
            'title' => 'Barang Alfa',
            'qty' => 10,
            'description' => 'Barang uji biasa pertama',
            'qlty' => 9.5,
        ]);
        PlainCrud::create([
            'title' => 'Barang Beta',
            'qty' => 5,
            'description' => 'Barang uji biasa kedua',
            'qlty' => 8.0,
        ]);
    }
}
