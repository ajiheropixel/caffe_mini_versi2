<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Hapus user lama jika ada
        User::where('email', 'admin@caffemini.com')->delete();
        User::where('email', 'owner@caffemini.com')->delete();
        User::where('email', 'kasir@caffemini.com')->delete();
        
        // Buat user baru dengan Bcrypt
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@caffemini.com',
            'password' => Hash::make('password'), // Bcrypt
            'role' => 'admin'
        ]);
        
        User::create([
            'name' => 'Pemilik CaffeMini',
            'email' => 'owner@caffemini.com',
            'password' => Hash::make('password'), // Bcrypt
            'role' => 'owner'
        ]);
        
        User::create([
            'name' => 'Kasir CaffeMini',
            'email' => 'kasir@caffemini.com',
            'password' => Hash::make('password'), // Bcrypt
            'role' => 'kasir'
        ]);
        
        $this->command->info('Users created with Bcrypt password!');
    }
}