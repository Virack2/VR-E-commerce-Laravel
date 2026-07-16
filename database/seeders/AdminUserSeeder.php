<?php

namespace Database\Seeders;

use App\Models\Admin\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Admin::create([
            'name' => 'player',
            'email' => 'player@gmail.com',
            'password' => Hash::make('abc123'), // ត្រូវតែប្រើ Hash::make ត្រង់នេះ
        ]);
    }
}
