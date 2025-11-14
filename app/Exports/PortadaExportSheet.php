<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithTitle;   
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Font;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class PortadaExportSheet implements FromCollection, WithTitle, WithDrawings, ShouldAutoSize, WithStyles
{
    public function collection()
    {
        return new \Illuminate\Support\Collection([
            [''],
        ]);
    }

    public function title(): string
    {
        return 'Portada del Informe';
    }

    public function drawings()
    {
        $drawings = [];

        // Imagen 1: Escudo del Colegio
        $drawingEscudo = new Drawing();
        $drawingEscudo->setName('Escudo del Colegio');
        $drawingEscudo->setDescription('Escudo del Colegio');
        $drawingEscudo->setPath(public_path('images/escudo.png'));
        $drawingEscudo->setHeight(100);
        $drawingEscudo->setCoordinates('E2');
        $drawings[] = $drawingEscudo;

        // Imagen 2: Logo de SENATI
        $drawingSenati = new Drawing();
        $drawingSenati->setName('Logo SENATI');
        $drawingSenati->setDescription('Logo de SENATI');
        $drawingSenati->setPath(public_path('images/senati_logo.png'));
        $drawingSenati->setHeight(50);
        $drawingSenati->setCoordinates('C24');
        $drawings[] = $drawingSenati;

        return $drawings;
    }

    public function styles(Worksheet $sheet)
    {
        // Color de fondo para toda la hoja de portada
        $sheet->getStyle('A1:K30')->getFill()
              ->setFillType(Fill::FILL_SOLID)
              ->getStartColor()->setARGB('FFDDEEFF'); // Un tono de azul más claro

        // Ajustar el ancho de las columnas
        $sheet->getColumnDimension('A')->setWidth(5);
        $sheet->getColumnDimension('B')->setWidth(5); // Columna de margen
        $sheet->getColumnDimension('C')->setWidth(10); // Inicio del contenido principal
        $sheet->getColumnDimension('D')->setWidth(10);
        $sheet->getColumnDimension('E')->setWidth(10);
        $sheet->getColumnDimension('F')->setWidth(10);
        $sheet->getColumnDimension('G')->setWidth(10);
        $sheet->getColumnDimension('H')->setWidth(10);
        $sheet->getColumnDimension('I')->setWidth(10);
        $sheet->getColumnDimension('J')->setWidth(5); // Columna de margen
        $sheet->getColumnDimension('K')->setWidth(5);

        // Altura de la fila de la imagen superior
        $sheet->getRowDimension(2)->setRowHeight(70);

        // Título Principal (fila 4)
        $sheet->mergeCells('C4:I4');
        $sheet->setCellValue('C4', 'INFORME ANUAL DE PROCESO ELECTORAL');
        $sheet->getStyle('C4')->getFont()->setSize(28)->setBold(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color(\PhpOffice\PhpSpreadsheet\Style\Color::COLOR_DARKBLUE));
        $sheet->getStyle('C4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)
                                             ->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getRowDimension(4)->setRowHeight(45);

        // Subtítulo con el año (fila 5)
        $sheet->mergeCells('C5:I5');
        $currentYear = date('Y'); // Obtener el año actual
        $sheet->setCellValue('C5', 'RESULTADOS DE VOTACIÓN ESCOLAR ' . $currentYear);
        $sheet->getStyle('C5')->getFont()->setSize(18)->setBold(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color(\PhpOffice\PhpSpreadsheet\Style\Color::COLOR_BLUE));
        $sheet->getStyle('C5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)
                                             ->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getRowDimension(5)->setRowHeight(30);

        // Texto Introductorio (fila 7)
        $sheet->mergeCells('C7:I12');
        $introText = "Este documento presenta un análisis completo de los resultados de la votación escolar "
                   . "realizada en la prestigiosa institución educativa John F. Kennedy. "
                   . "Incluye un desglose de los votos generales por candidato y un análisis detallado "
                   . "de la participación por cada grado académico. "
                   . "Esperamos que este informe sea una herramienta valiosa para la toma de decisiones "
                   . "y la mejora continua de nuestros procesos democráticos internos.";
        $sheet->setCellValue('C7', $introText);
        $sheet->getStyle('C7')->getFont()->setSize(12)->setItalic(true);
        $sheet->getStyle('C7')->getAlignment()->setWrapText(true)
                                             ->setHorizontal(Alignment::HORIZONTAL_JUSTIFY)
                                             ->setVertical(Alignment::VERTICAL_TOP);
        $sheet->getRowDimension(7)->setRowHeight(80);

        // Información de Autor/Responsable (fila 15)
        $sheet->mergeCells('C15:I15');
        $sheet->setCellValue('C15', 'Preparado por: Comité Electoral Escolar');
        $sheet->getStyle('C15')->getFont()->setSize(12)->setBold(true);
        $sheet->getStyle('C15')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('C16:I16');
        $sheet->setCellValue('C16', 'Institución Educativa: John F. Kennedy');
        $sheet->getStyle('C16')->getFont()->setSize(12);
        $sheet->getStyle('C16')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('C17:I17');
        $sheet->setCellValue('C17', 'Fecha de Emisión: ' . date('d/m/Y'));
        $sheet->getStyle('C17')->getFont()->setSize(12);
        $sheet->getStyle('C17')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Pie de Página Visual (Mención a SENATI) - Texto
        $sheet->mergeCells('D25:I25');
        $sheet->setCellValue('D25', 'Proyecto desarrollado con el apoyo de SENATI - Sunampe, Ica, Perú');
        $sheet->getStyle('D25')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
        $sheet->getStyle('D25')->getFont()->setItalic(true)->setSize(10);
        $sheet->getStyle('D25')->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color(\PhpOffice\PhpSpreadsheet\Style\Color::COLOR_BLUE));

        return [];
    }
}