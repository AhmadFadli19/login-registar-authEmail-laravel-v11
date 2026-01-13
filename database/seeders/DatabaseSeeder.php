<?php

namespace Database\Seeders;

// ❌ SALAH: use call;
// ✅ HAPUS baris ini, tidak perlu import

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus atau comment factory default Laravel
        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // ❌ SALAH: call([
        // ✅ BENAR: $this->call([
        $this->call([
            RoleSeeder::class,
            AdminSeeder::class,
        ]);
    }
}
