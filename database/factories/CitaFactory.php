<?php

namespace Database\Factories;

use App\Models\Cita;
use App\Models\Paciente;
use App\Models\PersonalMedico;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Cita>
 */
class CitaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $fechaHora = fake()->dateTimeBetween('+1 day', '+10 days');

        return [
            'paciente_id' => Paciente::factory(),
            'personal_medico_id' => PersonalMedico::factory(),
            'fecha_hora' => $fechaHora,
            'fecha_hora_fin' => (clone $fechaHora)->modify('+30 minutes'),
            'motivo' => fake()->randomElement([
                'Consulta general',
                'Dolor de cabeza',
                'Control médico',
                'Dolor abdominal',
                'Fiebre',
                'Control de salud',
            ]),
            'estado' => 'pendiente',
        ];
    }
}
