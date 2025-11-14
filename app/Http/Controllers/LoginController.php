<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Barryvdh\DomPDF\Facade\Pdf;

// Se eliminan los require_once de pChart para usar el método HTML/CSS estable

class LoginController extends Controller
{
    // Mostrar el formulario de login
    public function showLoginForm()
    {
        return view('login.login');
    }

    // Validar el DNI e ingresar al sistema
    public function validateDNI(Request $request)
    {
        $dni = $request->input('dni');

        // Buscar al estudiante que no haya votado aún
        $student = DB::table('estudiantes')->where('dni', $dni)->where('ha_votado', 0)->first();

        if ($student) {
            // Guardar DNI en sesión
            Session::put('dni', $dni);

            // Mensaje personalizado
            $mensaje = "Bienvenido {$student->apellidos_nombres} - {$student->grado}  {$student->seccion}";

            return redirect()->route('dashboard')->with('success', $mensaje);
        } else {
            return redirect()->route('login')->with('error', 'DNI no válido o ya ha votado.');
        }
    }

    // Mostrar el Dashboard
    public function showDashboard()
    {
        return view('login.dashboard');
    }

    // Mostrar la página de espera (información del comité)
    public function showWaitPage()
    {
        return view('login.espera');
    }


    // Mostrar página de votación con candidatos
    public function showVotingPage()
    {
        // Verificar que el usuario tenga sesión activa
        if (!Session::has('dni')) {
            return redirect()->route('login')->with('error', 'Por favor, inicia sesión para votar.');
        }

        $candidatos = DB::table('candidatos')->get();

        return view('login.votar', compact('candidatos'));
    }

    // Procesar voto (form POST)
    public function submitVote(Request $request)
    {
        // Obtener DNI desde sesión
        $dni = Session::get('dni');
        $candidato_id = $request->input('candidato_id');
        $candidato = DB::table('candidatos')->where('id', $candidato_id)->first();
        $nombreCandidato = $candidato->nombre;

        // Validación por seguridad
        if (!$dni) {
            return redirect()->route('login')->with('error', 'Sesión caducada. Inicia sesión nuevamente.');
        }

        // Verificar si el estudiante ya votó
        $student = DB::table('estudiantes')->where('dni', $dni)->first();
        if (!$student || $student->ha_votado) {
            return redirect()->route('votar')->with('error', 'No puedes votar más de una vez.');
        }

        // Registrar voto con datos completos
        DB::table('votos')->insert([
            'estudiante_dni' => $dni,
            'apellidos_nombres' => $student->apellidos_nombres,
            'grado' => $student->grado,
            'seccion' => $student->seccion,
            'candidato_id' => $candidato_id,
            'nombre' => $nombreCandidato
        ]);

        // Marcar estudiante como que ya votó
        DB::table('estudiantes')->where('dni', $dni)->update(['ha_votado' => 1]);

        // Cerrar sesión del estudiante
        Session::forget('dni');

        return redirect()->route('login')->with('success', '¡Gracias por tu voto!');
    }

    /**
     * Muestra la página de resultados. Esta ruta está protegida para profesores.
     */
    public function showResultsPage()
    {
        // 1. Protección de la Ruta (solo para profesores logueados)
        if (!Session::has('professor_logged_in') || !Session::get('professor_logged_in')) {
            return redirect()->route('professor.login')->with('error', 'Acceso no autorizado. Inicia sesión como profesor.');
        }

        // El resto de la lógica de showResultsPage() aquí, similar a generarPDFResultados() pero sin el PDF

        // 2. Obtener el total de votos emitidos (general)
        $totalVotos = DB::table('votos')->count();

        // 3. Obtener los Resultados Generales por Candidato (para tabla principal y gráfico)
        $resultadosGenerales = DB::table('candidatos')
            ->select(
                'candidatos.nombre',
                DB::raw('COUNT(votos.id) as total')
            )
            ->leftJoin('votos', 'candidatos.id', '=', 'votos.candidato_id')
            ->groupBy('candidatos.id', 'candidatos.nombre')
            ->orderBy('total', 'desc')
            ->get();

        // 4. Calcular el porcentaje para cada candidato en los resultados generales
        foreach ($resultadosGenerales as $resultado) {
            $resultado->porcentaje = $totalVotos > 0 ? round(($resultado->total / $totalVotos) * 100, 2) : 0;
        }

        // 5. Obtener los Resultados Desglosados por Candidato y GRADO (sin sección)
        $resultadosPorGrado = DB::table('votos')
            ->select(
                'candidatos.nombre as candidato_nombre',
                'votos.grado',
                DB::raw('COUNT(votos.id) as total_votos_grado')
            )
            ->leftJoin('candidatos', 'votos.candidato_id', '=', 'candidatos.id')
            ->whereNotNull('votos.grado')
            ->groupBy('candidatos.id', 'candidatos.nombre', 'votos.grado')
            ->get();

        // 6. Obtener los totales de votos por cada grado para calcular porcentajes en el gráfico por grado
        $totalVotosPorGradoRaw = DB::table('votos')
            ->select(
                'grado',
                DB::raw('COUNT(id) as total')
            )
            ->whereNotNull('grado')
            ->groupBy('grado')
            ->get();

        // Convertir a un array asociativo para fácil acceso: [grado => total_votos_en-ese-grado]
        $totalVotosPorGrado = [];
        foreach ($totalVotosPorGradoRaw as $item) {
            $totalVotosPorGrado[$item->grado] = $item->total;
        }


        // 7. Preparar los datos para el GRÁFICO 'por Grado' mostrando PORCENTAJES
        $dataForChartByGrade = [];
        $orderedGrades = ['Primero', 'Segundo', 'Tercero', 'Cuarto', 'Quinto'];
        $allCandidatesNames = $resultadosGenerales->pluck('nombre')->unique()->values()->all(); // Obtener todos los nombres de candidatos

        foreach ($orderedGrades as $grade) {
            $gradeData = ['Grado' => $grade];
            $currentGradeTotal = $totalVotosPorGrado[$grade] ?? 0; // Total de votos para este grado

            foreach ($allCandidatesNames as $candidateName) {
                // Sumar votos del candidato en este grado. Si no hay, sum es 0.
                $votos = $resultadosPorGrado->where('grado', $grade)->where('candidato_nombre', $candidateName)->sum('total_votos_grado');
                $porcentaje = $currentGradeTotal > 0 ? round(($votos / $currentGradeTotal) * 100, 2) : 0;
                $gradeData[$candidateName] = $porcentaje; // Guardamos el porcentaje
            }
            $dataForChartByGrade[] = $gradeData;
        }

        // 8. Preparar los datos para la TABLA 'Votos por Grado' (incluyendo todos los candidatos)
        $dataForGradeTable = [];
        foreach ($orderedGrades as $grade) {
            $row = ['grado' => $grade];
            foreach ($allCandidatesNames as $candidateName) {
                // Encontrar los votos para este candidato en este grado
                $votos = $resultadosPorGrado
                    ->where('grado', $grade)
                    ->where('candidato_nombre', $candidateName)
                    ->sum('total_votos_grado'); // Si no hay, sum es 0
                $row[$candidateName] = $votos;
            }
            // Agrega una columna para el total de votos en ese grado (para la tabla)
            $row['Total'] = $totalVotosPorGrado[$grade] ?? 0;
            $dataForGradeTable[] = $row;
        }

        // 9. Pasar TODAS las variables necesarias a la vista
        return view('login.resultados', compact('resultadosGenerales', 'resultadosPorGrado', 'totalVotos', 'dataForChartByGrade', 'dataForGradeTable', 'allCandidatesNames'));
    }

    public function showProfessorLoginForm()
    {
        return view('professor.login'); // Crearemos esta vista
    }

    // Valida las credenciales del profesor
    public function validateProfessorLogin(Request $request)
    {
        $usuario = $request->input('usuario');
        $password = $request->input('password');

        $profesor = DB::table('profesores')->where('usuario', $usuario)->first();

        if ($profesor && Hash::check($password, $profesor->hashed_password)) {
            Session::put('professor_logged_in', true); // Marca la sesión para profesor
            Session::put('professor_name', $profesor->nombre); // Almacena el nombre del profesor
            return redirect()->route('professor.dashboard')->with('success', 'Bienvenido, Profesor(a) ' . $profesor->nombre . '.');
        } else {
            return redirect()->route('professor.login')->with('error', 'Credenciales no válidas.');
        }
    }

    // Dashboard del profesor (similar al dashboard del estudiante, pero para profesores)
    public function showProfessorDashboard()
    {
        // Protege esta página: solo accesible si el profesor ha iniciado sesión
        if (!Session::has('professor_logged_in') || !Session::get('professor_logged_in')) {
            return redirect()->route('professor.login')->with('error', 'Acceso no autorizado. Inicia sesión como profesor.');
        }
        return view('professor.dashboard'); // Crearemos esta vista
    }

    // Página de espera/información del profesor (antes de los resultados)
    public function showProfessorWaitPage()
    {
        // Protege esta página: solo accesible si el profesor ha iniciado sesión
        if (!Session::has('professor_logged_in') || !Session::get('professor_logged_in')) {
            return redirect()->route('professor.login')->with('error', 'Acceso no autorizado. Inicia sesión como profesor.');
        }
        return view('professor.espera'); // Crearemos esta vista
    }

    // Cerrar sesión del profesor
    public function professorLogout()
    {
        Session::forget('professor_logged_in');
        Session::forget('professor_name');
        return redirect()->route('professor.login')->with('success', 'Sesión de profesor cerrada.');
    }


    // ===============================================
    // FUNCIÓN DE GENERACIÓN DE PDF (CON GRÁFICO POR GRADO)
    // ===============================================
    public function generarPDFResultados()
    {
        // Grados ordenados para asegurar que se muestren todos
        $orderedGrades = ['Primero', 'Segundo', 'Tercero', 'Cuarto', 'Quinto'];

        // 1. Obtener los datos de los votos para la tabla general
        $resultadosGenerales = DB::table('candidatos')
            ->select(
                'candidatos.nombre',
                DB::raw('COUNT(votos.id) as total')
            )
            ->leftJoin('votos', 'candidatos.id', '=', 'votos.candidato_id')
            ->groupBy('candidatos.id', 'candidatos.nombre')
            ->orderBy('total', 'desc')
            ->get();

        $totalVotos = DB::table('votos')->count();
        $coloresCandidatos = []; // Para asignar un color fijo a cada candidato

        foreach ($resultadosGenerales as $resultado) {
            $resultado->porcentaje = $totalVotos > 0 ? round(($resultado->total / $totalVotos) * 100, 2) : 0;
            // Asigna un color fijo basado en el nombre (hash)
            $resultado->color = $this->generarColorAleatorio($resultado->nombre);
            $coloresCandidatos[$resultado->nombre] = $resultado->color;
        }

        // *************************************************************
        // *** INICIO DE LA CORRECCIÓN: DEFINIR $allCandidatesWithColor ***
        // *************************************************************

        // Creamos la colección con nombre y color que la vista espera para la leyenda
        $allCandidatesWithColor = $resultadosGenerales->map(function ($r) {
            return [
                'nombre' => $r->nombre,
                'color' => $r->color
            ];
        });

        // ***********************************************************
        // *** FIN DE LA CORRECCIÓN ***
        // ***********************************************************

        // 2. Obtener datos para la tabla y gráfico de votos por grado
        $allCandidatesNames = $resultadosGenerales->pluck('nombre')->unique()->values()->all();

        $votosPorGradoRaw = DB::table('votos')
            ->select('grado', 'candidatos.nombre as candidato_nombre', DB::raw('COUNT(votos.id) as total_votos'))
            ->join('candidatos', 'votos.candidato_id', '=', 'candidatos.id')
            ->groupBy('grado', 'candidatos.nombre')
            ->get();

        // 3. Calcular totales por grado
        $totalVotosPorGradoRaw = DB::table('votos')
            ->select('grado', DB::raw('COUNT(id) as total'))
            ->whereNotNull('grado')
            ->groupBy('grado')
            ->get();

        $totalVotosPorGrado = [];
        foreach ($totalVotosPorGradoRaw as $item) {
            $totalVotosPorGrado[$item->grado] = $item->total;
        }

        // 4. Preparar datos para la TABLA y GRÁFICO por GRADO (incluyendo 0s y todos los grados)
        $dataForGradeTableAndChart = [];
        foreach ($orderedGrades as $grade) {
            $row = ['grado' => $grade, 'Total' => $totalVotosPorGrado[$grade] ?? 0];

            // Recorrer todos los candidatos para este grado
            foreach ($allCandidatesNames as $candidateName) {
                // Sumar votos del candidato en este grado. Si no hay, es 0.
                $votos = $votosPorGradoRaw
                    ->where('grado', $grade)
                    ->where('candidato_nombre', $candidateName)
                    ->sum('total_votos');

                $porcentaje = $row['Total'] > 0 ? round(($votos / $row['Total']) * 100, 2) : 0;

                // Almacenar el conteo, el porcentaje y el color (necesario para la leyenda)
                $row[$candidateName] = [
                    'conteo' => $votos,
                    'porcentaje' => $porcentaje,
                    'color' => $coloresCandidatos[$candidateName] // Aseguramos que el color también vaya aquí
                ];
            }
            $dataForGradeTableAndChart[] = $row;
        }


        // 5. Pasar los datos a la vista del PDF
        $data = [
            'resultadosGenerales' => $resultadosGenerales,
            'totalVotos' => $totalVotos,
            'orderedGrades' => $orderedGrades,
            'allCandidatesNames' => $allCandidatesNames,
            'dataForGradeTableAndChart' => $dataForGradeTableAndChart, // Datos completos por grado
            'coloresCandidatos' => $coloresCandidatos,
            // *************************************************************
            // *** CLAVE: PASAR LA VARIABLE CORREGIDA ***
            // *************************************************************
            'allCandidatesWithColor' => $allCandidatesWithColor,
        ];

        $pdf = Pdf::loadView('resultados_pdf', $data);

        return $pdf->download('informe_votacion_' . now()->format('Ymd') . '.pdf');
    }

    /**
     * Función auxiliar para generar un color (basada en el nombre para mantenerlo fijo).
     */
    private function generarColorAleatorio($seed)
    {
        // Genera un hash del nombre y usa los primeros 6 caracteres para un color HEX
        $hash = substr(md5($seed), 0, 6);
        return '#' . $hash;
    }
}