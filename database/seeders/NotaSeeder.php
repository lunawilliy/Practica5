<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Nota; // <--- ASEGÚRATE DE QUE ESTA LÍNEA ESTÉ AQUÍ

class NotaSeeder extends Seeder
{
    public function run(): void
    {
        Nota::factory()->count(15)->create();
    }
}