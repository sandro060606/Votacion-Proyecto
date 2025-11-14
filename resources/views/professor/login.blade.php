<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Acceso Profesores</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    {{-- Llamada al CSS centralizado --}}
    <link rel="stylesheet" href="{{ asset('css/login_styles.css') }}">
</head>

<body class="professor-login-body">
    <div class="professor-login-card">
        <h1>👨‍🏫 Acceso Profesores</h1>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('professor.validate') }}">
            @csrf
            <div class="form-group">
                <label for="usuario">Usuario:</label>
                <input type="text" id="usuario" name="usuario" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn-professor-submit">Ingresar</button>
        </form>
    </div>
</body>

</html>