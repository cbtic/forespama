<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Descanso;
use App\Models\TablaMaestra;
use App\Models\Producto;
use App\Models\Kardex;
use App\Models\Almacene;
use App\Models\DescansoDetalle;
use App\Models\ConsultaOxapampaMovimiento;
use App\Models\FingerJointProceso;
use Auth;
use Carbon\Carbon;

class DescansoController extends Controller
{
    public function __construct(){

		$this->middleware('auth');
		$this->middleware('can:Descanso')->only(['create']);
	}

    public function create(){
		
        $tablaMaestra_model = new TablaMaestra;

		$cerrado = $tablaMaestra_model->getMaestroByTipo(119);

		return view('frontend.descanso.create',compact('cerrado'));

	}

    public function listar_descanso_ajax(Request $request){

		$descanso_model = new Descanso;
		$p[]=$request->fecha_inicio;
		$p[]=$request->fecha_fin;
		$p[]=$request->situacion;
        $p[]=$request->estado;
		$p[]=$request->NumeroPagina;
		$p[]=$request->NumeroRegistros;
		$data = $descanso_model->listar_descanso_ajax($p);
		$iTotalDisplayRecords = isset($data[0]->totalrows)?$data[0]->totalrows:0;

		$result["PageStart"] = $request->NumeroPagina;
		$result["pageSize"] = $request->NumeroRegistros;
		$result["SearchText"] = "";
		$result["ShowChildren"] = true;
		$result["iTotalRecords"] = $iTotalDisplayRecords;
		$result["iTotalDisplayRecords"] = $iTotalDisplayRecords;
		$result["aaData"] = $data;

        echo json_encode($result);

	}

    public function modal_descanso($id){
		
        $almacen_model = new Almacene;
        
		if($id>0){
			$descanso = Descanso::find($id);
		}else{
			$descanso = new Descanso;
		}

        $almacen = $almacen_model->getAlmacenAll();

		return view('frontend.descanso.modal_descanso_nuevoDescanso',compact('id','descanso','almacen'));

    }

    public function send_descanso(Request $request){

        $id_user = Auth::user()->id;

		if($request->id == 0){
			$descanso = new Descanso;
			$descanso_detalle = new DescansoDetalle;
		}else{
			$descanso = Descanso::find($request->id);
			$descanso_detalle = DescansoDetalle::where('id_descanso',$descanso->id)->where('estado',1)->get();
		}

		foreach($descanso_detalle as $detalle){

			$detalle->fecha_salida_descanso = $request->fecha_salida_descanso;
			$detalle->estado_descanso = 2;
			$detalle->id_usuario_actualiza = $id_user;
			$detalle->save();

			$id_descanso_detalle = $detalle->id;

			//////////////////////////////SALIDA DE DESCANSO////////////////////////////////////////////
			$idProducto = $detalle->id_producto;

			$idCorte = Kardex::where('id_producto', $idProducto)->where('id_almacen_destino', 27)->whereDate('fecha', '<=', $request->fecha_salida_descanso)->orderBy('fecha', 'desc')->orderBy('id', 'desc')->value('id');
			
			$saldoBase = $idCorte > 0 ? Kardex::where('id', $idCorte)->value('saldos_cantidad') : 0;

			$kardex = new Kardex;
			$kardex->id_producto = $idProducto;
			$kardex->id_almacen_destino = 27;
			$kardex->fecha = $request->fecha_salida_descanso;

			$kardex->entradas_cantidad = 0;
			$kardex->salidas_cantidad = $detalle->cantidad;

			$kardex->saldos_cantidad = $saldoBase - $detalle->cantidad;

			$kardex->id_tipo_movimiento = 32;
			$kardex->id_movimiento = $id_descanso_detalle;
			$kardex->codigo_movimiento = "";
			$kardex->id_usuario_inserta = $id_user;
			$kardex->save();

			$idCorte_salida = ConsultaOxapampaMovimiento::where('id_producto', $idProducto)->where('id_tipo_movimiento', '4')->where('id_movimiento', $id_descanso_detalle)->where('estado', 1)->orderBy('fecha', 'desc')->orderBy('id', 'desc')->value('id');
			
			$consulta_oxapampa_movimientos = ConsultaOxapampaMovimiento::find($idCorte_salida);

			//dd($consulta_oxapampa_movimientos);exit();
			
			$saldoBase = $idCorte_salida > 0 ? ConsultaOxapampaMovimiento::where('id', $idCorte_salida)->value('saldos') : 0;
			
			$consulta_oxapampa_movimiento = new ConsultaOxapampaMovimiento;
			$consulta_oxapampa_movimiento->id_producto = $idProducto;
			$consulta_oxapampa_movimiento->id_tipo_movimiento = '4';
			$consulta_oxapampa_movimiento->id_movimiento = $id_descanso_detalle;
			$consulta_oxapampa_movimiento->entradas = 0;
			$consulta_oxapampa_movimiento->costo_entradas = 0;//number_format($precio_promedio_final,2);
			$consulta_oxapampa_movimiento->total_entradas = 0;//$precio_total_final;
			$consulta_oxapampa_movimiento->salidas = $consulta_oxapampa_movimientos->entradas;
			$consulta_oxapampa_movimiento->costo_salidas = 0;
			$consulta_oxapampa_movimiento->total_salidas = 0;
			$saldoCalculado = round($saldoBase - $consulta_oxapampa_movimientos->entradas, 12);
			$consulta_oxapampa_movimiento->saldos = ($saldoCalculado == 0) ? 0 : $saldoCalculado;
			$consulta_oxapampa_movimiento->costo_saldos = 0;//number_format($precio_promedio_final,2);
			$consulta_oxapampa_movimiento->total_saldos = 0;//$totalSaldosCantidadBase + $precio_total_final;
			$consulta_oxapampa_movimiento->id_almacen = '27';
			$consulta_oxapampa_movimiento->fecha = Carbon::now()->format('Y-m-d');
			$consulta_oxapampa_movimiento->estado = '1';
			$consulta_oxapampa_movimiento->id_usuario_inserta = $id_user;
			$consulta_oxapampa_movimiento->save();
			////////////////////////////////////////////////////////////////////////////////////////////////
			
			//////////////////////////////INGRESO A FINGER JOIN////////////////////////////////////////////

			$idCorte_entrada = Kardex::where('id_producto', $idProducto)->where('id_almacen_destino', 8)->whereDate('fecha', '<=', $request->fecha_salida_descanso)->orderBy('fecha', 'desc')->orderBy('id', 'desc')->value('id');
			
			$saldoBase = $idCorte_entrada > 0 ? Kardex::where('id', $idCorte_entrada)->value('saldos_cantidad') : 0;

			$kardex_ = new Kardex;
			$kardex_->id_producto = $idProducto;
			$kardex_->id_almacen_destino = 8;
			$kardex_->fecha = $request->fecha_salida_descanso;

			$kardex_->entradas_cantidad = $detalle->cantidad;
			$kardex_->salidas_cantidad = 0;

			$kardex_->saldos_cantidad = $saldoBase + $detalle->cantidad;

			$kardex_->id_tipo_movimiento = 16;
			$kardex_->id_movimiento = $id_descanso_detalle;
			$kardex_->codigo_movimiento = "";
			$kardex_->id_usuario_inserta = $id_user;
			$kardex_->save();

			$idCorte_entrada = ConsultaOxapampaMovimiento::where('id_producto', $idProducto)->where('id_tipo_movimiento', '5')->where('id_movimiento', $id_descanso_detalle)->where('estado', 1)->orderBy('fecha', 'desc')->orderBy('id', 'desc')->value('id');
			
			$consulta_oxapampa_movimientos = ConsultaOxapampaMovimiento::find($idCorte_entrada);

			//dd($consulta_oxapampa_movimientos);exit();
			
			$saldoBase = $idCorte_entrada > 0 ? ConsultaOxapampaMovimiento::where('id', $idCorte_entrada)->value('saldos') : 0;
			
			$consulta_oxapampa_movimiento = new ConsultaOxapampaMovimiento;
			$consulta_oxapampa_movimiento->id_producto = $idProducto;
			$consulta_oxapampa_movimiento->id_tipo_movimiento = '5';
			$consulta_oxapampa_movimiento->id_movimiento = $id_descanso_detalle;
			$consulta_oxapampa_movimiento->entradas = $consulta_oxapampa_movimientos->entradas;
			$consulta_oxapampa_movimiento->costo_entradas = 0;//number_format($precio_promedio_final,2);
			$consulta_oxapampa_movimiento->total_entradas = 0;//$precio_total_final;
			$consulta_oxapampa_movimiento->salidas = 0;
			$consulta_oxapampa_movimiento->costo_salidas = 0;
			$consulta_oxapampa_movimiento->total_salidas = 0;
			$saldoCalculado = round($saldoBase + $consulta_oxapampa_movimientos->entradas, 12);
			$consulta_oxapampa_movimiento->saldos = ($saldoCalculado == 0) ? 0 : $saldoCalculado;
			$consulta_oxapampa_movimiento->costo_saldos = 0;//number_format($precio_promedio_final,2);
			$consulta_oxapampa_movimiento->total_saldos = 0;//$totalSaldosCantidadBase + $precio_total_final;
			$consulta_oxapampa_movimiento->id_almacen = '8';
			$consulta_oxapampa_movimiento->fecha = Carbon::now()->format('Y-m-d');
			$consulta_oxapampa_movimiento->estado = '1';
			$consulta_oxapampa_movimiento->id_usuario_inserta = $id_user;
			$consulta_oxapampa_movimiento->save();
			
			////////////////////////////////////////////////////////////////////////////////////////////////
		}

        return response()->json(['success' => 'Descanso guardada exitosamente.']);

    }

    public function eliminar_descanso($id,$estado)
    {
		$descanso = Descanso::find($id);

		$descanso->estado = $estado;
		$descanso->save();

		echo $descanso->id;
    }

    public function cargar_detalle($id)
    {

        $descanso_model = new Descanso;
        $producto_model = new Producto;
        $tablaMaestra_model = new TablaMaestra;
        $kardex_model = new Kardex;

        $descanso = $descanso_model->getDetalleDescansoId($id);
        $producto = $producto_model->getProductoAll();
        $unidad_medida = $tablaMaestra_model->getMaestroByTipo(43);

		//dd($descanso);exit();
        
        return response()->json([
            'descanso' => $descanso,
            'producto' => $producto,
            'unidad_medida' => $unidad_medida
        ]);
    }
}
