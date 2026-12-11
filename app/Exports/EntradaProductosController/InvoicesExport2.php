<?php

namespace App\Exports\EntradaProductosController;

use Illuminate\Http\Request;
use App\Http\Requests\EntradaProductoRequest;
use App\Models\EntradaProducto;
use App\Models\TablaMaestra;
use App\Models\Empresa;
use App\Models\TipoCambio;
use App\Models\EntradaProductoDetalle;
use App\Models\Producto;
use App\Models\Almacene;
use App\Models\AlmacenesSeccione;
use App\Models\Anaquele;
use App\Models\SalidaProducto;
use App\Models\SalidaProductoDetalle;
use App\Models\Marca;
use App\Models\Kardex;
use App\Models\Persona;
use App\Models\OrdenCompra;
use App\Models\OrdenCompraDetalle;
use App\Models\Devolucione;
use App\Models\DevolucionDetalle;
use App\Models\AutorizacionOrdenCompra;
use Auth;
use RealRashid\SweetAlert\Facades\Alert;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Luecano\NumeroALetras\NumeroALetras;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\FromArray;
use stdClass;
use Illuminate\Support\Facades\Response;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithHeadings;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class InvoicesExport2 implements FromArray, WithHeadings, WithStyles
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
        return ["N°","Id","Tipo Movimiento","Unidad Origen","Proveedor","Almacen Salida/Destino","Nro. Comprobante","Fecha Movimiento","Recibido Por","Codigo Producto","Producto","Cantidad"];
    }

	public function styles(Worksheet $sheet): ?array
    {

		$sheet->mergeCells('A1:L1');

        $sheet->setCellValue('A1', "REPORTE DE ENTRADAS Y SALIDAS DETALLADO - FORESPAMA");
        $sheet->getStyle('A1:L1')->applyFromArray([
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

        $sheet->getStyle('A2:L2')->applyFromArray([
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
        
        foreach (range('A', 'L') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
    	return null;
    }
}
