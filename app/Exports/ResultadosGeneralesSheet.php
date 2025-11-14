<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Illuminate\Support\Facades\DB;

class ResultadosGeneralesSheet implements FromCollection, WithTitle, WithHeadings, ShouldAutoSize, WithStyles, WithEvents
{
    private $totalVotos;

    public function collection()
    {
        $this->totalVotos = DB::table('votos')->count();
        $resultadosGenerales = DB::table('candidatos')
            ->select(
                'candidatos.nombre',
                DB::raw('COUNT(votos.id) as total')
            )
            ->leftJoin('votos', 'candidatos.id', '=', 'votos.candidato_id')
            ->groupBy('candidatos.id', 'candidatos.nombre')
            ->orderBy('total', 'desc')
            ->get();
        $data = [];
        foreach ($resultadosGenerales as $resultado) {
            $porcentaje = ($this->totalVotos > 0) ? round(($resultado->total / $this->totalVotos) * 100, 2) : 0;
            $data[] = ['candidato' => $resultado->nombre, 'votos' => $resultado->total, 'porcentaje' => $porcentaje . '%'];
        }
        $data[] = ['candidato' => 'Total General de Votos Emitidos', 'votos' => $this->totalVotos, 'porcentaje' => '100%'];
        return new Collection($data);
    }

    public function title(): string
    {
        return 'Resultados Generales';
    }

    public function headings(): array
    {
        return ['Candidato', 'Votos', 'Porcentaje'];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['argb' => 'FFE0E0E0']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $highestRow = $sheet->getHighestDataRow();
                for ($row = 2; $row <= $highestRow; $row++) {
                    if ($row % 2 == 0) {
                        $sheet->getStyle('A' . $row . ':C' . $row)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFF2F2F2');
                    }
                }
                $totalRowIndex = $highestRow;
                $sheet->getStyle('A' . $totalRowIndex . ':C' . $totalRowIndex)->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['argb' => 'FF0000FF']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['argb' => 'FFCCEEFF']],
                ]);
                $sheet->getStyle('A1:C' . $highestRow)->applyFromArray([
                    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FF000000']]],
                ]);
                $sheet->getProtection()->setSheet(true)->setPassword('Votacion2025');
            },
        ];
    }
}