<?php

namespace App\Exports\OrdenProduccionController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TablaMaestra;
use App\Models\Producto;
use App\Models\Persona;
use App\Models\OrdenCompra;
use App\Models\IngresoProduccion;
use App\Models\IngresoProduccionDetalle;
use App\Models\OrdenProduccion;
use App\Models\OrdenProduccionDetalle;
use App\Models\TipoEncargado;
use App\Models\UnidadTrabajo;
use App\Models\OrdenCompraDetalle;
use App\Models\Marca;
use App\Models\Almacene;
use App\Models\Kardex;
use App\Models\AreaTrabajo;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Auth;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithHeadings;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class InvoicesExport implements FromArray, WithStyles
{
	protected $invoices;
    protected $codigo;
    protected $fecha;
    protected $area_trabajo;
    protected $unidad_trabajo;
    protected $sustento;

	public function __construct(array $invoices, $codigo, $fecha, $area_trabajo, $unidad_trabajo, $sustento)
	{
		$this->invoices = $invoices;
		$this->codigo = $codigo;
        $this->fecha = $fecha;
        $this->area_trabajo = $area_trabajo;
        $this->unidad_trabajo = $unidad_trabajo;
        $this->sustento = $sustento;
	}

	public function array(): array
    {
        $data = [];
        
        $data[] = ["",""];

        $data[] = ["Fecha Orden Producción", "Area Trabajo", "Unidad Trabajo", "Sustento"];

        $data[] = [$this->fecha, $this->area_trabajo, $this->unidad_trabajo, $this->sustento];

        $data[] = ["#", "Descripción", "Código", "Unidad", "Cantidad"];

        foreach ($this->invoices as $row) {
            $data[] = $row;
        }

        return $data;
    }

    public function styles(Worksheet $sheet): ?array
    {
        $sheet->mergeCells('A1:E1');
        $sheet->setCellValue('A1', "ORDEN DE FABRICACION N° {$this->codigo} - FORESPAMA");

        $sheet->getStyle('A1:E1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 14,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '246257'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical'   => Alignment::VERTICAL_CENTER,
            ],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(30);

        $sheet->getStyle('A2:D2')->applyFromArray([
            'font' => [
                'bold' => true,
            ],
        ]);

        $sheet->getStyle('A4:E4')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => '000000'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '2EB85C'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
            ],
        ]);

        foreach (range('A', 'E') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
    	return null;
    }
}
