<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    
    <link rel="stylesheet" href="{{ asset('css/dashboard_styles.css') }}">

    <script>
        setTimeout(() => {
            window.location.href = "{{ route('espera') }}";
        }, 3000);
    </script>
</head>

{{-- AÑADIDA CLASE student-body para el fondo --}}
<body class="student-body">
    @if (session('success'))
        {{-- AÑADIDA CLASE student-alert para el color del recuadro --}}
        <div class="alert student-alert">
            <div class="emoji">🎉</div>
            {{-- Usamos la nueva estructura de texto para mejorar el diseño --}}
            <div class="message-text">
                {{ session('success') }}
            </div>
            <div class="redirect-text">
                Serás redirigido a la página de votación...
            </div>
        </div>
    @endif
</body>

</html>
