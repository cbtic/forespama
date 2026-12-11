<?php

namespace App\Exports\ProductosController;

use App\Http\Requests\ProductoRequest;
use App\Models\Producto;
use App\Models\TablaMaestra;
use App\Models\Marca;
use App\Models\EntradaProductoDetalle;
use App\Models\SalidaProductoDetalle;
use App\Models\Kardex;
use App\Models\ProductoImagene;
use App\Models\Familia;
use App\Models\SubFamilia;
use App\Models\Tienda;
use App\Models\Chopeo;
use App\Models\ChopeoDetalle;
use App\Models\EquivalenciaProducto;
use App\Models\ProductosCompetencia;
use App\Models\User;
use App\Models\ProductoPrecioDetalle;
use App\Models\FamiliaContable;
use App\Models\ProductoAcerrado;
use RealRashid\SweetAlert\Facades\Alert;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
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
use Google\Cloud\Vision\V1\ImageAnnotatorClient;
use GuzzleHttp\Client;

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
        return ["N°","Id","Bien/Servicio","Tipo Origen Producto","Serie","Denominación","Código","Unidad Producto","Contenido","Unidad Medida","Marca","Familia","Sub Familia","Familia Contable","Estado Bien","F. Vencimiento","Stock Minimo","Tiene Imagen","Aprobado","Usuario Inserta","Estado"];
    }

	public function styles(Worksheet $sheet): ?array
    {

		$sheet->mergeCells('A1:U1');

        $sheet->setCellValue('A1', "LISTA DE PRODUCTOS - FORESPAMA");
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
