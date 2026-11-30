
@extends('layouts.app')

@section('title', 'Inicio - Posta de Salud')

@section('content')

    <section style="background: white; padding: 30px; border-radius: 10px;">

        <h2>Bienvenido al Sistema de la Posta de Salud</h2>

        <p style="margin-top: 15px;">
            Este sistema permitirá gestionar la información de los pacientes,
            el personal médico, las citas y las atenciones médicas.
        </p>

        <h3 style="margin-top: 25px;">Módulos del sistema</h3>

        <ul style="margin: 15px 0 0 25px; line-height: 2;">
            <li>Gestión de pacientes</li>
            <li>Gestión del personal médico</li>
            <li>Registro de citas médicas</li>
            <li>Registro de atenciones médicas</li>
        </ul>

    </section>

@endsection
