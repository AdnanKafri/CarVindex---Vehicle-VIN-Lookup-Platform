<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;

class AdminSeeder extends Seeder {
    public function run(): void {
        Admin::create([
            'name' => 'Admin',
            'email' => 'admin@carvindex.com',
            'password' => Hash::make('123carvindex123'), // استخدم كلمة مرور قوية
        ]);
    }
}
