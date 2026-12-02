
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Posta de Salud')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7f6;
            color: #333;
        }

        header {
            background: #087e70;
            color: white;
            padding: 20px;
            text-align: center;
        }

        nav {
            background: #06675d;
            padding: 12px;
            text-align: center;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin: 0 12px;
        }

        nav a:hover {
            text-decoration: underline;
        }

        main {
            max-width: 1100px;
            margin: 30px auto;
            padding: 20px;
        }

        footer {
            background: #087e70;
            color: white;
            text-align: center;
            padding: 15px;
            margin-top: 40px;
        }
    </style>
</head>
<body>

    <header>
        <h1>Posta de Salud Comunitaria</h1>
        <p>Sistema de Gestión de Atención Médica</p>
    </header>

    <nav>
        <a href="{{ route('inicio') }}">Inicio</a>
        <a href="{{ route('pacientes.index') }}">Pacientes</a>
    </nav>

    <main>
        @yield('contenido')
    </main>

    <footer>
        <p>Posta de Salud Comunitaria - Cusco, Perú</p>
    </footer>

</body>
</html>
