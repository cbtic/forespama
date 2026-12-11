<?php

namespace App\Exports\AsientoContableVentaController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AsientoContableVenta;
use App\Models\StarsoftTipoAnexo;
use App\Models\Comprobante;
use App\Models\TipoCambio;
use Illuminate\Support\Facades\Http;
use Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\FromArray;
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
        return ["N°", "Cuenta", "Annomes", "Subdiario", "Comprobante", "Fecha Registro", "Tipo Anexo", "Codigo Cliente", "Tipo Documento", "Numero Documento", "Fecha Documento", "Igv", "Importe", "Glosa", "Glosa Movimiento", "Debe/Haber", "Ruc Cliente", "Razón Social", "Fecha Vencimiento", "Migrado", "Fecha Migrado"];
    }

	public function styles(Worksheet $sheet): ?array
    {

		$sheet->mergeCells('A1:U1');

        $sheet->setCellValue('A1', "REPORTE ASIENTO CONTABLE VENTAS - FORESPAMA");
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

		$sheet->getStyle('L3:L'.$sheet->getHighestRow())
		->getNumberFormat()
		->setFormatCode('#,##0.00');

        $sheet->getStyle('M3:M'.$sheet->getHighestRow())
		->getNumberFormat()
		->setFormatCode('#,##0.00');
        
        foreach (range('A', 'U') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
    	return null;
    }
}
