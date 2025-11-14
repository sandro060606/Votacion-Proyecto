<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Votación - Elecciones Estudiantiles</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    
    {{-- Llamada al CSS centralizado --}}
    <link rel="stylesheet" href="{{ asset('css/votacion_styles.css') }}">
</head>
<body>
    <div class="wrapper">
        <div class="navbar">
            <img src="{{ asset('images/escudo.png') }}" alt="Escudo">
            <strong>Elecciones Estudiantiles - Votación</strong>
        </div>

        <div class="container">
            <h1>🗳️ Selecciona tu candidato</h1>

            {{-- Mostrar mensajes --}}
            @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert-error">{{ session('error') }}</div>
            @endif

            <div class="candidatos">
                {{-- Verifica que $candidatos esté definido y sea iterable --}}
                @isset($candidatos)
                @foreach($candidatos as $candidato)
                <div class="candidato">
                    {{-- Verifica si la ruta de la imagen existe o usa un placeholder --}}
                    @php
                        $imagePath = asset('images/candidato/' . ($candidato->foto ?? 'default.png'));
                    @endphp
                    <img src="{{ $imagePath }}" alt="{{ $candidato->nombre }}">
                    
                    <h3>{{ $candidato->nombre }}</h3>
                    
                    <form method="POST" action="{{ route('votar.submit') }}">
                        @csrf
                        <input type="hidden" name="candidato_id" value="{{ $candidato->id }}">
                        <button type="submit" class="btn-votar">Votar</button>
                    </form>
                </div>
                @endforeach
                @endisset
                
                {{-- Ejemplo de Candidato Nulo si lo tuvieras, solo si la base de datos lo permite --}}
                @if(isset($voto_nulo_permitido) && $voto_nulo_permitido)
                <div class="candidato">
                    <img src="{{ asset('images/nulo.png') }}" alt="Voto Nulo">
                    <h3>Voto Nulo</h3>
                    <form method="POST" action="{{ route('votar.nulo') }}">
                        @csrf
                        <button type="submit" class="btn-votar" style="background: #ccc;">Anular Voto</button>
                    </form>
                </div>
                @endif
            </div>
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