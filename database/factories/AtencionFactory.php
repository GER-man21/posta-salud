<?php

namespace Database\Factories;

use App\Models\Atencion;
use App\Models\Cita;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Atencion>
 */
class AtencionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'cita_id' => Cita::factory(),
            'diagnostico' => fake()->sentence(),
            'tratamiento' => fake()->sentence(),
            'observaciones' => fake()->optional()->sentence(),
        ];
    }
}