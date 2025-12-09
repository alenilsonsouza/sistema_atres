<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $item = User::where('email', 'alenilsonsouza@gmail.com')->first();
        if(!$item) {
            User::create([
                'name' => 'Alenilson Souza',
                'username' => 'alenilson',
                'email' => 'alenilsonsouza@gmail.com',
                'password' => Hash::make('felicidade7'),
                'type' => 'DEV'
            ]);
            User::create([
                'name' => 'Rodrigo',
                'username' => 'rodrigo',
                'email' => 'rtbarbieri.vix@hotmail.com',
                'password' => Hash::make('feliz@2025#p'),
                'type' => 'ADM'
            ]);
        }
    }
}
