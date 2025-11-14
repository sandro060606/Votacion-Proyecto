<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Facades\DB;

class VotosPorGradoSheet implements FromCollection, WithTitle, WithHeadings
{
    protected $allCandidatesNames;
    private $orderedGrades = ['Primero', 'Segundo', 'Tercero', 'Cuarto', 'Quinto'];

    public function __construct(array $allCandidatesNames)
    {
        $this->allCandidatesNames = $allCandidatesNames;
    }

    public function collection()
    {
        $dataForTable = new Collection();
        $votosAgrupados = DB::table('votos')
            ->select('votos.grado', 'votos.nombre as candidato_nombre', DB::raw('COUNT(*) as total_votos'))
            ->whereNotNull('votos.grado')
            ->groupBy('votos.grado', 'votos.nombre')
            ->get();
            
        $totalVotosPorGradoRaw = DB::table('votos')
            ->select('grado', DB::raw('COUNT(*) as total'))
            ->whereNotNull('grado')
            ->groupBy('grado')
            ->pluck('total', 'grado')
            ->toArray();

        foreach ($this->orderedGrades as $grade) {
            $dataForTable->push(['Votos para Grado ' . $grade, '', '']);
            $dataForTable->push(['Candidato', 'Votos', 'Porcentaje']);
            $currentGradeTotal = $totalVotosPorGradoRaw[$grade] ?? 0;

            foreach ($this->allCandidatesNames as $candidateName) {
                $votosCandidato = $votosAgrupados
                    ->where('grado', $grade)
                    ->where('candidato_nombre', $candidateName)
                    ->sum('total_votos');
                $porcentaje = ($currentGradeTotal > 0) ? round(($votosCandidato / $currentGradeTotal) * 100, 2) : 0;
                $dataForTable->push([
                    $candidateName,
                    $votosCandidato,
                    $porcentaje . '%'
                ]);
            }
            $dataForTable->push(['Total Votos', $currentGradeTotal, '100%']);
            $dataForTable->push(['', '', '']);
        }
        return $dataForTable;
    }

    public function title(): string
    {
        return 'Votos por Grado';
    }

    public function headings(): array
    {
        return [];
    }
}