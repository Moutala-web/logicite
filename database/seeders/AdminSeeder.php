<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            'nom'       => 'Admin',
            'prenom'    => 'LogiCité',
            'email'     => 'admin@logicite.bf',
            'password'  => Hash::make('admin1234'),
            'role'      => 'admin',
            'ine'       => null,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}