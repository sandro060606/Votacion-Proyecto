<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Illuminate\Support\Facades\DB;
use App\Exports\PortadaExportSheet;
use App\Exports\ResultadosGeneralesSheet;
use App\Exports\VotosPorGradoSheet;

class ResultadosCompletosExport implements WithMultipleSheets
{
    use Exportable;

    private $allCandidatesNames;

    public function __construct()
    {
        $this->allCandidatesNames = DB::table('candidatos')->pluck('nombre')->unique()->values()->all();
    }

    public function sheets(): array
    {
        $sheets = [];
        $sheets[] = new PortadaExportSheet();
        $sheets[] = new ResultadosGeneralesSheet();
        $sheets[] = new VotosPorGradoSheet($this->allCandidatesNames);
        
        return $sheets;
    }
}