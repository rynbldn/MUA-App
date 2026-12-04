<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/** Data uji tampilan: aplikasi baru tanpa data apa pun (toggle ?data=kosong). Hanya untuk lokal. */
class UjiKosongSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create(['name' => 'Ayu', 'username' => 'demo', 'password' => 'demo12345']);
    }
}
