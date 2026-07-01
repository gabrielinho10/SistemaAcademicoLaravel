<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Sistema Académico</title>

    <!-- Bootstrap -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">

        <div class="container">

            <a class="navbar-brand" href="/">

                🎓 Sistema Académico

            </a>

            <div class="navbar-nav">

                <a class="nav-link" href="/">Inicio</a>

                <a class="nav-link" href="/estudiantes">Estudiantes</a>

                <a class="nav-link" href="/profesores">Profesores</a>

                <a class="nav-link" href="/materias">Materias</a>

            </div>

        </div>

    </nav>

    <div class="container mt-4">

        @yield('contenido')

    </div>

    <footer class="bg-dark text-white text-center p-3 mt-5">

        Sistema Académico © 2026

    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>