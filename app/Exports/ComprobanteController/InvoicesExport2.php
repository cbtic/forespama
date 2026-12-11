<?php

namespace App\Exports\ComprobanteController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Comprobante;
use App\Models\Empresa;
use App\Models\ComprobanteDetalle;
use App\Models\TablaMaestra;
use App\Models\Valorizacione;
use App\Models\Persona;
use App\Models\Guia;
use App\Models\GuiaDetalle;
use Illuminate\Support\Carbon;
use App\Models\Agremiado;
use App\Models\ComprobantePago;
use App\Models\ComprobanteCuotaPago;
use App\Models\ComprobanteCuota;
use App\Models\ComprobanteAdelanto;
use App\Models\CajaIngreso;
use App\Models\SodimacFactura;
use App\Models\SodimacFacturaDetalle;
use App\Models\ComprobanteSodimacHistorico;
use App\Models\Tienda;
use App\Models\OrdenCompra;
use App\Models\OrdenCompraDetalle;
use App\Models\AutorizacionOrdenCompra;
use App\Models\Sede;
use App\Models\PromartFactura;
use App\Models\PromartFacturaDetalle;
use App\Models\AliadoPama;
use Monolog\Logger;
use Monolog\Handler\StreamHandler;
use Illuminate\Support\Facades\Auth;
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
use DateTime;
use Luecano\NumeroALetras\NumeroALetras;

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
        return ["N","RUC","N° Orden Compra","Serie","Nro","Tipo","Fecha","Anulado","Moneda","Valor Venta","IGV","Importe Total","Numero Documento Sodimac","Fecha Pago","Sub Total Sodimac","Retencion Sodimac","Detraccion Sodimac","Total Sodimac","Estado Pago","Observación Pago","Días Pago"];
    }

	public function styles(Worksheet $sheet): ?array
    {

		$sheet->mergeCells('A1:U1');

        $sheet->setCellValue('A1', "REPORTE DE PAGOS DE SODIMAC - FORESPAMA");
        $sheet->getStyle('A1:U1')->applyFromArray([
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

        $sheet->getStyle('A2:U2')->applyFromArray([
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
        
        foreach (range('A', 'U') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
    	return null;
    }
}
