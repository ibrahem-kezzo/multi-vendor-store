<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $password = env('SEEDER_PASSWORD');
        if (! is_string($password) || $password === '') {
            throw new \RuntimeException('Set SEEDER_PASSWORD before running user seeders.');
        }

        User::create([
            'name' => 'Demo Customer',
            'email' => 'customer@example.com',
            'password' => Hash::make($password),
            'phone_number' => '0000000000',
        ]);

        DB::table('users')->insert([
            'name' => 'Demo User',
            'email' => 'user@example.com',
            'password' => Hash::make($password),
            'phone_number' => '0000000001',
        ]);
    }
}
