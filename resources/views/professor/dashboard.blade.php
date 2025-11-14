<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Profesor</title>
    
    <link rel="stylesheet" href="{{ asset('css/dashboard_styles.css') }}">

    <script>
        // Redirección automática después de 3 segundos
        setTimeout(() => {
            window.location.href = "{{ route('professor.espera') }}";
        }, 3000);
    </script>
</head>

{{-- AÑADIDA CLASE professor-body para el fondo --}}
<body class="professor-body">
    @if (session('success'))
        {{-- AÑADIDA CLASE professor-alert para el color del recuadro --}}
        <div class="alert professor-alert">
            <div class="emoji">👨‍🏫</div>
            {{-- Usamos la nueva estructura de texto para mejorar el diseño --}}
            <div class="message-text">
                {{ session('success') }}
            </div>
            <div class="redirect-text">
                Serás redirigido a la página de información de resultados...
            </div>
        </div>
    @endif
</body>

</html>