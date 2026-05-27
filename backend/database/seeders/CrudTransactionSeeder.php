<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CrudTransaction;

class CrudTransactionSeeder extends Seeder
{
    public function run(): void
    {
        $t = CrudTransaction::create([
            'title' => 'Transaksi Alfa',
            'qty' => 100,
            'description' => 'Deskripsi barang transaksi utama',
            'qlty' => 10.0,
        ]);

        $t->children()->create([
            'key' => 'Diskon',
            'value' => 5.0,
        ]);
        $t->children()->create([
            'key' => 'Pajak',
            'value' => 12.5,
        ]);
    }
}
