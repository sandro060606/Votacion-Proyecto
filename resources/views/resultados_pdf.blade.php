<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Informe de Votación Escolar</title>
    <style>
        /* Estilos generales del documento PDF */
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 11px;
            margin: 0;
            padding: 0;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
            padding-bottom: 10px;
            border-bottom: 2px solid #343a40;
        }

        .header img {
            height: 50px;
            display: block;
            margin: 0 auto;
        }

        .header h1 {
            font-size: 18px;
            color: #000;
            margin: 8px 0 3px;
        }

        .header p {
            font-size: 13px;
            color: #555;
            margin: 0;
        }

        .container {
            padding: 0 15px;
        }

        h2 {
            font-size: 15px;
            color: #007bff;
            margin-top: 20px;
            margin-bottom: 10px;
            text-align: left;
            border-bottom: 1px solid #ccc;
            padding-bottom: 5px;
        }

        h3 {
            font-size: 13px;
            color: #343a40;
            margin-top: 15px;
            margin-bottom: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 5px 8px;
            text-align: center;
        }

        th {
            background-color: #e9ecef;
            color: #343a40;
            font-weight: bold;
        }

        .text-center {
            text-align: center;
        }

        /* CLAVE: Define el salto de página */
        .page-break {
            page-break-after: always;
        }

        .percent {
            color: #28a745;
            font-weight: bold;
        }

        /* ESTILOS PARA EL GRÁFICO SIMPLE HTML/CSS */
        .chart-container {
            width: 100%;
            max-width: 90%;
            margin: 10px auto;
        }

        .chart-bar-item {
            display: flex;
            align-items: center;
            margin-bottom: 8px;
            font-size: 10px;
        }

        .chart-label {
            width: 150px;
            text-align: right;
            padding-right: 10px;
            font-weight: bold;
        }

        .chart-bar {
            height: 18px;
            line-height: 18px;
            padding-left: 5px;
            color: white;
            white-space: nowrap;
            overflow: hidden;
            border-radius: 3px;
        }

        /* ESTILOS PARA EL GRÁFICO DE BARRAS AGRUPADAS POR GRADO */
        .grade-chart-group {
            margin-bottom: 10px;
            padding: 5px;
            border: 1px solid #eee;
            border-radius: 4px;
        }

        .grade-chart-title {
            font-size: 11px;
            font-weight: bold;
            color: #343a40;
            margin-bottom: 3px;
        }

        .candidate-bar-item {
            margin-bottom: 2px;
            font-size: 8px;
        }

        .candidate-label {
            width: 70px;
        }

        .legend {
            margin-top: 10px;
            margin-bottom: 10px;
        }

        .legend-item {
            margin-right: 10px;
            font-size: 9px;
        }
    </style>
</head>

<body>
    <div class="header">
        <img src="{{ public_path('images/escudo.png') }}" alt="Escudo">
        <h1>Informe de Resultados de Votación Estudiantil</h1>
        <p>Fecha de Exportación: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <div class="container">

        <!-- ======================================= -->
        <!-- 1. RESULTADOS GENERALES (TABLA) - EN PÁGINA 1 -->
        <!-- ======================================= -->
        <h2>Resultados Generales</h2>
        <table>
            <thead>
                <tr>
                    <th>Candidato</th>
                    <th>Votos</th>
                    <th>Porcentaje</th>
                </tr>
            </thead>
            <tbody>
                @foreach($resultadosGenerales as $r)
                    <tr>
                        <td style="text-align: left;">{{ $r->nombre }}</td>
                        <td>{{ $r->total }}</td>
                        <td class="percent">{{ number_format($r->porcentaje ?? 0, 2) }}%</td>
                    </tr>
                @endforeach
                <tr>
                    <td style="text-align: left;"><strong>TOTAL GENERAL DE VOTOS</strong></td>
                    <td><strong>{{ $totalVotos }}</strong></td>
                    <td><strong>100%</strong></td>
                </tr>
            </tbody>
        </table>

        <!-- ======================================= -->
        <!-- 2. GRÁFICO GENERAL (PORCENTAJES) - EN PÁGINA 1 -->
        <!-- ======================================= -->

        <h2>Gráfico General (Porcentajes)</h2>
        <div class="chart-container">
            @if ($totalVotos > 0)
                @foreach($resultadosGenerales as $r)
                    <div class="chart-bar-item">
                        <div class="chart-label">{{ $r->nombre }}:</div>
                        <div class="chart-bar" style="width: {{ $r->porcentaje }}%; background-color: {{ $r->color }};">
                            {{ number_format($r->porcentaje, 2) }}%
                        </div>
                    </div>
                @endforeach
            @else
                <p class="text-center">No hay votos registrados para generar el gráfico general.</p>
            @endif
        </div>

        <!-- ======================================= -->
        <!-- SALTO DE PÁGINA CLAVE -->
        <!-- Esto asegura que lo de arriba quede en la primera página -->
        <!-- ======================================= -->
        <div class="page-break"></div>

        <!-- ======================================= -->
        <!-- 3. ANÁLISIS POR GRADO (TABLA PRIMERO, LUEGO GRÁFICO) - EN PÁGINA 2 -->
        <!-- ======================================= -->

        <h2>Análisis de Votos por Grado</h2>

        <!-- Tabla Detallada por Grado -->
        <h3>Tabla Detallada de Votos por Grado</h3>
        <table>
            <thead>
                <tr>
                    <th>Grado</th>
                    @foreach($allCandidatesNames as $candidateName)
                        <th>{{ $candidateName }} (Votos)</th>
                    @endforeach
                    <th>Total Votos en Grado</th>
                </tr>
            </thead>
            <tbody>
                @foreach($dataForGradeTableAndChart as $gradeData)
                    <tr>
                        <td>{{ $gradeData['grado'] }}</td>
                        @foreach($allCandidatesNames as $candidateName)
                            @php
                                $data = $gradeData[$candidateName];
                            @endphp
                            <td>
                                {{ $data['conteo'] }}
                                @if ($gradeData['Total'] > 0)
                                    (<span class="percent">{{ number_format($data['porcentaje'], 1) }}%</span>)
                                @endif
                            </td>
                        @endforeach
                        <td><strong>{{ $gradeData['Total'] }}</strong></td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Gráfico de barras por Grado -->
        <h3>Gráfico de Votos por Grado (Porcentajes)</h3>

        <!-- Leyenda para el gráfico por grado -->
        <div class="legend text-center">
            @foreach($allCandidatesWithColor as $candidate)
                <span class="legend-item" style="color: {{ $candidate['color'] }};">&#9632;
                    {{ $candidate['nombre'] }}</span>
            @endforeach
        </div>

        @if ($totalVotos > 0)
            @foreach($dataForGradeTableAndChart as $gradeData)
                <div class="grade-chart-group">
                    <div class="grade-chart-title">Grado: {{ $gradeData['grado'] }} (Total Votos: {{ $gradeData['Total'] }})
                    </div>
                    @if ($gradeData['Total'] > 0)
                        @foreach($allCandidatesNames as $candidateName)
                            @php
                                $data = $gradeData[$candidateName];
                            @endphp
                            <div class="candidate-bar-item">
                                <div class="chart-label candidate-label" style="width: 100px;">{{ $candidateName }}:</div>
                                <div class="chart-bar"
                                    style="width: {{ $data['porcentaje'] }}%; background-color: {{ $data['color'] }}; height: 12px; line-height: 12px;">
                                    {{ number_format($data['porcentaje'], 1) }}%
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p style="font-size: 10px; margin-left: 10px;">No hay votos registrados para este grado.</p>
                    @endif
                </div>
            @endforeach
        @else
            <p class="text-center">No hay datos de votos registrados.</p>
        @endif
    </div>
</body>

</html>