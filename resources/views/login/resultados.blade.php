<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Resultados - Elecciones Estudiantiles</title>
    
    {{-- Importamos la fuente Roboto --}}
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700;900&display=swap" rel="stylesheet">
    
    {{-- Llamada al CSS centralizado de resultados --}}
    <link rel="stylesheet" href="{{ asset('css/resultados_styles.css') }}" />
    
    {{-- No necesitamos Bootstrap ya que el CSS personalizado lo reemplaza --}}
</head>
<body>
    <div class="navbar">
        <img src="{{ asset('images/escudo.png') }}" alt="Escudo">
        <strong>Elecciones Estudiantiles - Resultados</strong>
    </div>

    <div class="container">
        <h1>📊 Resultados en Tiempo Real</h1>

        {{-- ----------------------------------- --}}
        {{-- TABLA DE RESULTADOS GENERALES       --}}
        {{-- ----------------------------------- --}}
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
                    <td>{{ $r->nombre }}</td>
                    <td>{{ $r->total }}</td>
                    <td>{{ $r->porcentaje }}%</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- ----------------------------------- --}}
        {{-- GRÁFICO GENERAL                     --}}
        {{-- ----------------------------------- --}}
        <h2 class="section-separator">Gráfico General de Resultados</h2>
        <div id="chart-container">
            <canvas id="resultadosChart"></canvas>
        </div>

        {{-- ----------------------------------- --}}
        {{-- TABLA DE VOTOS POR GRADO            --}}
        {{-- ----------------------------------- --}}
        <h2 class="section-separator">Votos por Grado y Candidato</h2>
        
        @if(empty($dataForGradeTable))
            <p class="text-center">Aún no hay votos registrados con información de grado.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Grado</th>
                        @foreach($allCandidatesNames as $candidateName)
                            <th>{{ $candidateName }}</th>
                        @endforeach
                        <th>Total Votos en Grado</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($dataForGradeTable as $row)
                        <tr>
                            <td>{{ $row['grado'] }}</td>
                            @foreach($allCandidatesNames as $candidateName)
                                <td>{{ $row[$candidateName] ?? 0 }}</td> {{-- Muestra 0 si no hay votos --}}
                            @endforeach
                            <td>{{ $row['Total'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        {{-- ----------------------------------- --}}
        {{-- GRÁFICO POR GRADO                   --}}
        {{-- ----------------------------------- --}}
        <h2 class="section-separator">Gráfico de Votos por Grado (Porcentaje)</h2>
        <div id="chart-by-grade-container">
            <canvas id="chart-by-grade"></canvas>
        </div>


        {{-- ----------------------------------- --}}
        {{-- BOTONES DE ACCIÓN                   --}}
        {{-- ----------------------------------- --}}
        <div class="text-center mt-5 mb-5">
            <a href="{{ route('professor.espera') }}" class="btn btn-secondary">
                ⬅️ Regresar a la Sala de Espera
            </a>
            <a href="{{ route('resultados.exportar.todo') }}" class="btn btn-primary">
                Descargar Resultados Completos (PDF)
            </a>
        </div>
    </div>

    <footer>
        <div>
            <img src="{{ asset('images/senati_logo.png') }}" alt="SENATI">
            <span>Desarrollado por practicantes senatinos - Proyecto Elecciones 2025</span>
        </div>
    </footer>

    {{-- Script de Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Lógica de Chart.js
        
        // GRÁFICO GENERAL DE RESULTADOS (no modificado)
        const candidatosGenerales = @json($resultadosGenerales->pluck('nombre'));
        const porcentajesGenerales = @json($resultadosGenerales->pluck('porcentaje'));

        const ctxGeneral = document.getElementById('resultadosChart').getContext('2d');
        const resultadosChart = new Chart(ctxGeneral, {
            type: 'bar',
            data: {
                labels: candidatosGenerales,
                datasets: [{
                    label: 'Porcentaje de Votos (%)',
                    data: porcentajesGenerales,
                    backgroundColor: 'rgba(54, 162, 235, 0.8)', // Color actualizado
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1,
                    borderRadius: 5,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100, // Escala de 0 a 100 para porcentajes
                        ticks: {
                            stepSize: 10,
                            callback: value => value + '%' // Mostrar como porcentaje
                        }
                    }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: ctx => ctx.parsed.y + '%' // Mostrar tooltip como porcentaje
                        }
                    }
                }
            }
        });

        // GRÁFICO DE VOTOS POR GRADO (BARRAS AGRUPADAS POR PORCENTAJE)
        const dataForChartByGrade = @json($dataForChartByGrade);
        const allGradesOrdered = @json(collect($dataForChartByGrade)->pluck('Grado')->values()->all());
        const allCandidatesForGradeChart = @json($resultadosGenerales->pluck('nombre')->unique()->values()->all());

        // Función para generar colores consistentes y estéticos
        function generateColors(numCandidates) {
            const colors = [
                'rgba(40, 167, 69, 0.8)',   // Verde
                'rgba(255, 193, 7, 0.8)',   // Amarillo/Dorado
                'rgba(220, 53, 69, 0.8)',   // Rojo/Rosa
                'rgba(0, 123, 255, 0.8)',   // Azul
                'rgba(108, 117, 125, 0.8)', // Gris
            ];
            // Si hay más candidatos que colores, recicla o genera nuevos
            return Array.from({ length: numCandidates }, (_, i) => colors[i % colors.length]);
        }
        
        const candidateColors = generateColors(allCandidatesForGradeChart.length);

        const datasetsByGrade = allCandidatesForGradeChart.map((candidateName, index) => {
            return {
                label: candidateName,
                data: allGradesOrdered.map(grade => {
                    const gradeRow = dataForChartByGrade.find(row => row.Grado === grade);
                    return gradeRow ? (gradeRow[candidateName] || 0) : 0; // Obtener porcentaje del candidato en ese grado
                }),
                backgroundColor: candidateColors[index],
                borderColor: candidateColors[index].replace('0.8', '1'), // Borde sólido
                borderWidth: 1,
            };
        });

        const ctxByGrade = document.getElementById('chart-by-grade').getContext('2d');
        const chartByGrade = new Chart(ctxByGrade, {
            type: 'bar',
            data: {
                labels: allGradesOrdered, // Etiquetas del eje X serán los grados ordenados
                datasets: datasetsByGrade // Series de datos para cada candidato (ahora porcentajes)
            } ,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        title: {
                            display: true,
                            text: 'Grado'
                        },
                        stacked: false // IMPORTANTE: FALSE para barras agrupadas
                    },
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Porcentaje de Votos (%)'
                        },
                        max: 100, // Asegura que la escala vaya hasta 100%
                        ticks: {
                            stepSize: 10,
                            callback: value => value + '%' // Mostrar como porcentaje
                        },
                        stacked: false // IMPORTANTE: FALSE para barras agrupadas
                    }
                },
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        callbacks: {
                            label: ctx => ctx.dataset.label + ': ' + ctx.parsed.y + '%' // Mostrar tooltip como porcentaje
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>
