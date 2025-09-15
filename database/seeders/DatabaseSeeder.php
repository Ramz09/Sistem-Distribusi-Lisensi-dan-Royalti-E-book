<?php

namespace Database\Seeders;
use App\Models\Penerbit;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        Penerbit::create([
            'nama_penerbit' => 'Penerbit A',
            'alamat_penerbit' => 'Jl. Mawar No. 1',
            'no_telepon_penerbit' => '081234567890',
            'password_penerbit' => Hash::make('password123'),
        ]);
    }
}
