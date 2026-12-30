<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $password = env('SEEDER_PASSWORD');
        if (! is_string($password) || $password === '') {
            throw new \RuntimeException('Set SEEDER_PASSWORD before running admin seeders.');
        }

        Admin::create([
            'name' => 'Demo Admin',
            'username' => 'demo-admin',
            'super_admin' => '1',
            'email' => 'admin@example.com',
            'password' => Hash::make($password),
            'phone_number' => '0000000002',
        ]);
    }
}
