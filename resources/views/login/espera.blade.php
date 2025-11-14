<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sala de Espera - Elecciones Estudiantiles</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    
    {{-- Llamada al CSS centralizado --}}
    <link rel="stylesheet" href="{{ asset('css/espera_styles.css') }}">
</head>
<body class="student-page-body">
    <div class="navbar">
        <div style="display: flex; align-items: center;">
            <img src="{{ asset('images/escudo.png') }}" alt="Logo">
            <span class="title">JOHN F. KENNEDY - Elecciones Estudiantiles</span>
        </div>
    </div>

    <div class="container">
        {{-- Usamos la clase de título de estudiante --}}
        <h1 class="student-title">🗳️ ¡Bienvenido a la Sala de Espera!</h1>

        <h2>📋 ¿Cómo votar?</h2>
        <p>Para votar, haz clic en el botón "Iniciar Votación". Se mostrará una lista con los candidatos. Selecciona tu opción y confirma tu voto. Recuerda: <strong>solo puedes votar una vez</strong>.</p>

        <h2>🎯 ¿Por qué es importante votar?</h2>
        <p>El objetivo de estas elecciones es elegir a tus representantes estudiantiles y promover la participación democrática dentro del colegio.</p>

        <h2>🛡️ Seguridad del proceso</h2>
        <p>Tu voto es secreto, se almacena automáticamente en el sistema y no puede modificarse después de enviarlo.</p>

        <h2>📣 Comité Electoral</h2>
        <p>Este proceso está organizado por el Comité Electoral del Colegio, conformado por docentes y alumnos responsables.</p>

        <div class="buttons">
            <a href="{{ route('votar') }}">
                {{-- Usamos la clase de botón de estudiante --}}
                <button class="btn btn-votar-student">🗳️ Iniciar Votación</button>
            </a>
        </div>
    </div>
    <footer>
        <div>
            <img src="{{ asset('images/senati_logo.png') }}" alt="SENATI">
            <span>Desarrollado por practicantes senatinos - Proyecto Elecciones 2025</span>
        </div>
    </footer>
</body>
</html>