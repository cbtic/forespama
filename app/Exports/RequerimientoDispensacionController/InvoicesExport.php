<?php

namespace App\Exports\RequerimientoDispensacionController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RequerimientoDispensacione;
use App\Models\RequerimientoDispensacionDetalle;
use App\Models\TablaMaestra;
use App\Models\AreaTrabajo;
use App\Models\UnidadTrabajo;
use App\Models\Persona;
use App\Models\Almacene;
use App\Models\Producto;
use App\Models\Marca;
use App\Models\Sede;
use App\Models\Kardex;
use App\Models\Dispensacione;
use App\Models\DispensacionDetalle;
use Auth;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\FromArray;
use stdClass;
use Illuminate\Support\Facades\Response;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithHeadings;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class InvoicesExport implements FromArray, WithHeadings, WithStyles
{
	protected $invoices;

	public function __construct(array $invoices)
	{
		$this->invoices = $invoices;
	}

	public function array(): array
	{
		return $this->invoices;
	}

    public function headings(): array
    {
        return ["N","Tipo Movimiento","Codigo RQ Dispensacion","Fecha","Almacen","Persona Recibe", "Sede", "Centro Costo", "Estado", "Usuario Aprueba", "Situacion", "Codigo Requerimiento","Codigo Producto", "Producto", "Cantidad"];
    }

	public function styles(Worksheet $sheet): ?array
    {

		$sheet->mergeCells('A1:O1');

        $sheet->setCellValue('A1', "REPORTE DE DETALLE DE REQUERIMIENTO DE DISPENSACION - FORESPAMA");
        $sheet->getStyle('A1:O1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '246257'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
            ],
        ]);

		$sheet->getStyle('A1')->getAlignment()->setWrapText(true);
		$sheet->getRowDimension(1)->setRowHeight(30);

        $sheet->getStyle('A2:O2')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => '000000'],
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => '2EB85C'],
            ],
			'alignment' => [
			'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
    		],
        ]);

		$sheet->fromArray($this->headings(), NULL, 'A2');

		/*$sheet->getStyle('L3:L'.$sheet->getHighestRow())
		->getNumberFormat()
		->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER_00);*/ //SIRVE PARA PONER 2 DECIMALES A ESA COLUMNA
        
        foreach (range('A', 'O') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
    	return null;
    }
}
