<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(ProgramSeeder::class);

        User::factory()->create([
            'name' => 'Demo PeduliPalestina',
            'email' => 'demo@pedulipalestina.test',
        ]);
    }
}
