<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $u = User::firstOrNew(['email' => 'you@example.com']);
        $u->name = 'Admin';
        $u->password = 'a-strong-password';   // hashed automatically
        $u->role = 'admin';
        $u->save();
    }
}