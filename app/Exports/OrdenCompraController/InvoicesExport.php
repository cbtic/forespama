<?php

namespace App\Exports\OrdenCompraController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OrdenCompra;
use App\Models\TablaMaestra;
use App\Models\Empresa;
use App\Models\Producto;
use App\Models\Marca;
use App\Models\OrdenCompraDetalle;
use App\Models\Kardex;
use App\Models\Almacen_usuario;
use App\Models\Almacene;
use App\Models\Tienda;
use App\Models\TiendaDetalleOrdenCompra;
use App\Models\EquivalenciaProducto;
use App\Models\EntradaProducto;
use App\Models\SalidaProducto;
use App\Models\Ubigeo;
use App\Models\Persona;
use App\Models\OrdenCompraContactoEntrega;
use App\Models\OrdenCompraPago;
use App\Models\UsuarioDescuento;
use App\Models\GuiaInterna;
use App\Models\InformeB2bVenta;
use App\Models\AutorizacionOrdenCompra;
use App\Models\PersonaProceso;
use App\Models\JefeVendedorDetalle;
use App\Models\StarsoftDestinoOperacione;
use App\Models\StarsoftDetraccione;
use App\Models\StarsoftComprobantePago;
use DateTime;
use Barryvdh\DomPDF\Facade\Pdf;
use Auth;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\FromArray;
use stdClass;
use Illuminate\Support\Facades\Response;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithHeadings;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use App\Models\User;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;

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
        return ["N", "Id", "Tipo Documento", "Empresa Compra", "N° OC Cliente"/*, "Empresa Vende"*/, "Fecha", "Numero OC", "Almacen Origen", "Almacen Destino", "Situacion", "Vendedor", "Total", "Estado", "Estado Pedido", "Prioridad", "Canal"];
    }

	public function styles(Worksheet $sheet): ?array
    {

		$sheet->mergeCells('A1:P1');

        $sheet->setCellValue('A1', "REPORTE DE ORDEN DE COMPRA - FORESPAMA");
        $sheet->getStyle('A1:P1')->applyFromArray([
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

        $sheet->getStyle('A2:P2')->applyFromArray([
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

		$sheet->getStyle('M3:M'.$sheet->getHighestRow())
		->getNumberFormat()
		->setFormatCode('#,##0.00');
        
        foreach (range('A', 'P') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
    	return null;
    }
}
