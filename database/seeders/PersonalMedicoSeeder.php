<?php

namespace Database\Seeders;

use App\Models\PersonalMedico;
use App\Models\User;
use Illuminate\Database\Seeder;

class PersonalMedicoSeeder extends Seeder
{
    public function run(): void
    {
        // Registrar al médico principal
        $usuarioMedico = User::where('email', 'medico@posta.test')->firstOrFail();

        PersonalMedico::updateOrCreate(
            ['dni' => '45678901'],
            [
                'user_id' => $usuarioMedico->id,
                'nombres' => 'Rosa',
                'apellidos' => 'Huamán Quispe',
                'especialidad' => 'Medicina general',
                'colegiatura' => 'CMP12345',
                'activo' => true,
            ]
        );

        // Registrar cuatro profesionales activos
        PersonalMedico::factory()->count(4)->create([
            'activo' => true,
        ]);

        // Registrar un profesional inactivo
        PersonalMedico::factory()->inactivo()->create();
    }
}