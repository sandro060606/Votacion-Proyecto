<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Información para Profesores - Elecciones Estudiantiles</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    
    {{-- Llamada al CSS centralizado --}}
    <link rel="stylesheet" href="{{ asset('css/espera_styles.css') }}">
</head>
<body class="professor-page-body">
    <div class="navbar">
        <div style="display: flex; align-items: center;">
            <img src="{{ asset('images/escudo.png') }}" alt="Logo">
            <span class="title">JOHN F. KENNEDY - Panel de Profesor</span>
        </div>
        {{-- Usamos la nueva clase de enlace --}}
        <a href="{{ route('professor.logout') }}" class="professor-navbar-link">Cerrar Sesión</a>
    </div>

    <div class="container">
        {{-- Usamos la clase de título de profesor --}}
        <h1 class="professor-title">📊 ¡Bienvenido al Panel de Resultados!</h1>

        <h2>🔍 Verificación del Proceso Electoral</h2>
        <p>Aquí podrá monitorear el progreso de las Elecciones Estudiantiles. El sistema garantiza la integridad de cada voto y la privacidad de los estudiantes.</p>

        <h2>📈 Análisis de Datos</h2>
        <p>Los resultados se actualizan en tiempo real, ofreciendo una visión clara de la tendencia de votos por candidato. Puede analizar los datos para futuras mejoras en el proceso democrático estudiantil.</p>

        <h2>🔒 Seguridad y Transparencia</h2>
        <p>La plataforma asegura que cada estudiante vote una única vez y que los datos sean registrados de forma inmutable, garantizando un proceso justo y transparente.</p>

        <h2>💡 Comentarios para la Dirección</h2>
        <p>Los resultados son una herramienta valiosa para la dirección del colegio, permitiendo entender las preferencias estudiantiles y planificar actividades futuras.</p>

        <div class="buttons">
            <a href="{{ route('resultados') }}">
                {{-- Usamos la clase de botón de profesor --}}
                <button class="btn btn-resultados-professor">📈 Ver Resultados Ahora</button>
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