<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ingreso por DNI</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    {{-- Llamada al CSS centralizado --}}
    <link rel="stylesheet" href="{{ asset('css/login_styles.css') }}">
</head>

<body class="student-login-body">
    <div class="navbar">
        <div style="display: flex; align-items: center;">
            <img src="{{ asset('images/escudo.png') }}" alt="Logo">
            <span class="title">JOHN F. KENNEDY</span>
        </div>
    </div>

    <div class="student-login-container">
        <div class="student-login-card">
            <img src="{{ asset('images/votacion.png') }}" alt="Icono personas" style="width: 100px; margin-bottom: 20px;">
            <h1>Ingreso por DNI</h1>

            {{-- Mostrar mensaje de éxito o error --}}
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            {{-- Formulario de ingreso por DNI --}}
            <form method="POST" action="{{ route('validar.dni') }}">
                @csrf
                <div class="input-group">
                    <label for="dni">DNI:</label>
                    <input type="text" id="dni" name="dni" autofocus required>
                    <div class="student-login-note">Presione la tecla "Enter" o el botón "Ingresar" para continuar</div>
                    
                    <button type="submit" class="btn btn-student-submit">
                        Ingresar
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <footer class="app-footer">
        <div>
            <img src="{{ asset('images/senati_logo.png') }}" alt="SENATI">
            <span>Desarrollado por practicantes senatinos - Proyecto Elecciones 2025</span>
        </div>
    </footer>
</body>

</html>