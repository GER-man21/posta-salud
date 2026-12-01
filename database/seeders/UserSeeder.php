<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@posta.test'],
            [
                'name' => 'Administrador',
                'password' => 'password',
                'rol' => 'administrador',
            ]
        );

        User::updateOrCreate(
            ['email' => 'medico@posta.test'],
            [
                'name' => 'Médico',
                'password' => 'password',
                'rol' => 'personal_medico',
            ]
        );

        User::updateOrCreate(
            ['email' => 'recepcion@posta.test'],
            [
                'name' => 'Recepción',
                'password' => 'password',
                'rol' => 'recepcion',
            ]
        );
    }
}