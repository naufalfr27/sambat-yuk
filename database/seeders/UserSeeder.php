<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        DB::table('users')->truncate();

        $users = [
            [
                'name' => 'Petugas SambatYuk',
                'email' => 'petugas@email.com',
                'password' => Hash::make('petugas123'),
                'role' => 'admin',
            ], 
            [
                'name' => 'Masyarakat 1',
                'email' => 'masyarakat1@email.com',
                'password' => Hash::make('masyarakat123'),
                'role' => 'user',
            ]
        ];

        foreach($users as $user){
            User::create($user);
        }

        Schema::enableForeignKeyConstraints();
    }
}
