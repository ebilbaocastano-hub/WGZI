<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Module;

class ModulesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Module::create([
            'name' => 'Web Garapena Zerbitzari-Ingurunean',
            'code' => 'WGZI',
            'teacher_id' => 1,
            // 'teacher_id' => Teacher::where('email', 'e.bilbaocastano@test.es')->first()->id,
        ]);

        Module::create([
            'name' => 'Web Garapena Bezero-Ingurunean',
            'code' => 'WGBI',
            'teacher_id' => 2,
            // 'teacher_id' => Teacher::where('email', 'j.doe@test.es')->first()->id,
        ]);
    }
}
