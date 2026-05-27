<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Teacher;
use Illuminate\Support\Facades\Hash;

class TeacherSeeder extends Seeder
{
    public function run(): void
    {
        Teacher::create([
            'name' => 'Pengguna Guru',
            'email' => 'teacher@example.com',
            'password' => Hash::make('password'),
            'additional_info' => 'Guru Matematika',
        ]);
    }
}
