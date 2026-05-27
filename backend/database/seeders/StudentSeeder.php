<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        Student::create([
            'name' => 'Pengguna Siswa',
            'email' => 'student@example.com',
            'password' => Hash::make('password'),
            'additional_info' => 'Siswa Kelas 11',
        ]);
    }
}
