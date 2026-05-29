<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class NotaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'titulo' => $this->faker->sentence(3), // Máximo 120 caracteres 
            'contenido' => $this->faker->paragraph(3), // Obligatorio 
            'categoria' => $this->faker->randomElement(['Personal', 'Trabajo', 'Estudio', 'Ideas']), // Opciones válidas 
            'fijada' => $this->faker->boolean(20), // 20% de probabilidad de aparecer como favorita [cite: 27, 36]
        ];
    }
}