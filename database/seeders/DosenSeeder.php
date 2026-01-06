<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DosenSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'dosen@tel-u.ac.id'],
            [
                'name' => 'Dosen Tel-U',
                'password' => Hash::make('password'),
                'role' => 'dosen',
            ]
        );
    }
}