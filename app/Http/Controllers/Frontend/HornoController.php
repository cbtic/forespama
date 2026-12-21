<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TablaMaestra;
use App\Models\IngresoHorno;
use App\Models\Persona;
use App\Models\Almacene;
use App\Models\ProduccionAcerradoMadera;
use App\Models\ProduccionAcerradoMaderaDetalle;
use App\Models\ProductoAcerrado;
use App\Models\Kardex;
use App\Models\HornoDetalle;
use App\Models\Descanso;
use App\Models\DescansoDetalle;
use App\Models\Producto;
use App\Models\ConsultaOxapampaMovimiento;
use Auth;
use Carbon\Carbon;

class HornoController extends Controller
{
    public function __construct(){

		/*$this->middleware(function ($request, $next) {
			if(!Auth::check()) {
                return redirect('login');
            }
			return $next($request);
    	});*/

		$this->middleware('auth');
		$this->middleware('can:Horno')->only(['create']);
	}

    public function create(){

		$tablaMaestra_model = new TablaMaestra;

		$cerrado = $tablaMaestra_model->getMaestroByTipo(119);
		
		return view('frontend.horno.create',compact('cerrado'));

	}

    public function listar_ingreso_horno_ajax(Request $request){

		$ingreso_horno_model = new IngresoHorno;
		$p[]=$request->fecha;
		$p[]=$request->situacion;
		$p[]=$request->estado;
		$p[]=$request->NumeroPagina;
		$p[]=$request->NumeroRegistros;
		$data = $ingreso_horno_model->listar_ingreso_horno_ajax($p);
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

    public function modal_ingreso_horno($id){
		
		$tabla_maestra_model = new TablaMaestra;
        //$empresa_cubicaje_model = new EmpresaCubicaje;
        $persona_model = new Persona;
		$almacen_model = new Almacene;

		if($id>0){
			$ingreso_horno = IngresoHorno::find($id);
		}else{
			$ingreso_horno = new IngresoHorno;
		}

		$horno = $tabla_maestra_model->getMaestroByTipo('83');
		//$medida_acerrado = $tabla_maestra_model->getMaestroByTipo('82');
        //$letra_empresa_cubicaje = $empresa_cubicaje_model->obtenerLetraEmpresa();
        $operador = $persona_model->obtenerPersonaAll();
		$almacen = $almacen_model->getAlmacenAll();

		return view('frontend.horno.modal_horno_nuevoIngresoHorno',compact('id','ingreso_horno','horno','operador','almacen'));

    }

	public function modal_salida_horno($id){
		
		$tabla_maestra_model = new TablaMaestra;
        //$empresa_cubicaje_model = new EmpresaCubicaje;
        $persona_model = new Persona;
		$almacen_model = new Almacene;

		if($id>0){
			$ingreso_horno = IngresoHorno::find($id);
		}else{
			$ingreso_horno = new IngresoHorno;
		}

		$horno = $tabla_maestra_model->getMaestroByTipo('83');
		//$medida_acerrado = $tabla_maestra_model->getMaestroByTipo('82');
        //$letra_empresa_cubicaje = $empresa_cubicaje_model->obtenerLetraEmpresa();
        $operador = $persona_model->obtenerPersonaAll();
		$almacen = $almacen_model->getAlmacenAll();

		return view('frontend.horno.modal_horno_nuevoSalidaHorno',compact('id','ingreso_horno','horno','operador','almacen'));

    }

    public function send_ingreso_horno(Request $request){

        $id_user = Auth::user()->id;

		if($request->id == 0){
			$ingreso_horno = new IngresoHorno;
		}else{
			$ingreso_horno = IngresoHorno::find($request->id);
		}

		$fecha_produccion = $request->input('fecha_produccion');
		$tipo_madera = $request->input('tipo_madera');
		$id_tipo_madera = $request->input('id_tipo_madera');
		$medida = $request->input('medida');
		$id_medida = $request->input('id_medida');
		$cantidad_paquete = $request->input('cantidad_paquete');
		$medida1 = $request->input('medida1');
		$medida2 = $request->input('medida2');
		$total_n_piezas = $request->input('total_n_piezas');
		$cantidad_paquete_ingreso = $request->input('cantidad_paquete_ingreso');
		$ingreso_horno_ = $request->input('ingreso_horno');
		$totalIngresoHorno = $request->input('total_ingreso_horno');
        $id_acerrado_detalle =$request->id_acerrado_detalle;

        $ingreso_horno->id_numero_horno = $request->horno;
        $ingreso_horno->fecha_encendido = $request->fecha;
        $ingreso_horno->hora_encendido = $request->hora_encendido;
        $ingreso_horno->temperatura_inicio = $request->temperatura_inicio;
        $ingreso_horno->humedad_inicio = $request->humedad_inicio;
        $ingreso_horno->id_operador_inicio = $request->operador;
        $ingreso_horno->total_ingreso = $totalIngresoHorno;
		$ingreso_horno->estado = 1;
        $ingreso_horno->id_usuario_inserta = $id_user;
		$ingreso_horno->save();
		$id_ingreso_horno = $ingreso_horno->id;

		$array_ingreso_horno_detalle = array();

		foreach($tipo_madera as $index => $value){
            
			if($cantidad_paquete_ingreso[$index] != "" || $cantidad_paquete_ingreso[$index] > 0){

				$produccionAcerradoMaderaDetalleAll = ProduccionAcerradoMaderaDetalle::where('id',$id_acerrado_detalle[$index])->where('estado',1)->first();

				if($total_n_piezas[$index] <= $ingreso_horno_[$index]){
					$produccionAcerradoMaderaDetalleAll->estado_produccion_acerrado = 0;
					//$produccionAcerradoMaderaDetalleAll->save();
				}else{
					$produccionAcerradoMaderaDetalleAll->cantidad_pendiente = $cantidad_paquete[$index] - $cantidad_paquete_ingreso[$index];
					//$produccionAcerradoMaderaDetalleAll->save();
				}

				$producto_acerrado_model = new ProductoAcerrado;
				//dd($id_medida[$index]);exit();
				$producto_acerrado = $producto_acerrado_model->getProductoByTipoMaderaMedida($id_tipo_madera[$index], $id_medida[$index]);
				//dd($producto_acerrado);exit();
				if (empty($producto_acerrado)){
					continue;
				}

				$idProducto = $producto_acerrado[0]->id_producto;

				$horno_detalle = new HornoDetalle;
            
				$horno_detalle->id_ingreso_horno = $id_ingreso_horno;
				$horno_detalle->id_producto = $idProducto;
				$horno_detalle->cantidad = $ingreso_horno_[$index];
				$horno_detalle->estado = 1;
				$horno_detalle->id_usuario_inserta = $id_user;
				$horno_detalle->save();

				$id_horno_detalle = $horno_detalle->id;

				$array_ingreso_horno_detalle[] = $horno_detalle->id;

				/*$IngresoHornoDetalleAll = HornoDetalle::where('id',$id_ingreso_horno[$index])->where('estado',1)->first();

				if($cantidad_ingreso_produccion[$index] == $cantidad_ingreso[$index]){
					$IngresoVehiculoTroncoTipoMaderaAll->estado_acerrado = 0;
					$IngresoVehiculoTroncoTipoMaderaAll->save();
				}*/

				/******************************SALIDA PARA CONVERSION DE TIPO DE PRODUCTO***********************************/
				
				/*$producto_model = new Producto;

				$producto = $producto_model->getProductoByTipoMadera($id_tipo_madera[$index]);

				$idProductoSalidaConv = $producto[0]->id;

				$idCorteSalidaConv = Kardex::where('id_producto', $idProductoSalidaConv)->where('id_almacen_destino', 25)->whereDate('fecha', '<=', $request->fecha)->orderBy('fecha', 'desc')->orderBy('id', 'desc')->value('id');
				
				$saldoBaseSalidaConv = $idCorteSalidaConv > 0 ? Kardex::where('id', $idCorteSalidaConv)->value('saldos_cantidad') : 0;

				$kardexSalidaConv = new Kardex;
				$kardexSalidaConv->id_producto = $idProductoSalidaConv;
				$kardexSalidaConv->id_almacen_destino = 25;
				$kardexSalidaConv->fecha = $request->fecha;

				$kardexSalidaConv->entradas_cantidad = 0;
				$kardexSalidaConv->salidas_cantidad = $ingreso_horno_[$index];

				$kardexSalidaConv->saldos_cantidad = $saldoBaseSalidaConv - $ingreso_horno_[$index];

				//$kardex->id_ingreso_vehiculo_tronco = $id_ingreso_horno;
				$kardexSalidaConv->id_tipo_movimiento = 32;
				$kardexSalidaConv->id_movimiento = $id_ingreso_horno;
				$kardexSalidaConv->codigo_movimiento = "";
				//$kardex->fecha = $request->fecha;
				$kardexSalidaConv->id_usuario_inserta = $id_user;
				$kardexSalidaConv->save();*/

				/************************************************************************************************************/

				/******************************iNGRESO PARA CONVERSION DE TIPO DE PRODUCTO***********************************/

				/*$idCorteIngresoConv = Kardex::where('id_producto', $idProducto)->where('id_almacen_destino', 25)->whereDate('fecha', '<=', $request->fecha)->orderBy('fecha', 'desc')->orderBy('id', 'desc')->value('id');
				
				$saldoBaseIngresoConv = $idCorteIngresoConv > 0 ? Kardex::where('id', $idCorteIngresoConv)->value('saldos_cantidad') : 0;

				$kardexIngresoConv = new Kardex;
				$kardexIngresoConv->id_producto = $idProducto;
				$kardexIngresoConv->id_almacen_destino = 25;
				$kardexIngresoConv->fecha = $request->fecha;

				$kardexIngresoConv->entradas_cantidad = $ingreso_horno_[$index];
				$kardexIngresoConv->salidas_cantidad = 0;

				$kardexIngresoConv->saldos_cantidad = $saldoBaseIngresoConv + $ingreso_horno_[$index];

				//$kardex->id_ingreso_vehiculo_tronco = $id_ingreso_horno;
				$kardexIngresoConv->id_tipo_movimiento = 15;
				$kardexIngresoConv->id_movimiento = $id_ingreso_horno;
				$kardexIngresoConv->codigo_movimiento = "";
				//$kardex->fecha = $request->fecha;
				$kardexIngresoConv->id_usuario_inserta = $id_user;
				$kardexIngresoConv->save();*/

				/************************************************************************************************************/

				/*************************************SALIDA TRANSFERENCIA DE TABLAS*****************************************/

				$idCorte = Kardex::where('id_producto', $idProducto)->where('id_almacen_destino', 25)->whereDate('fecha', '<=', $request->fecha)->orderBy('fecha', 'desc')->orderBy('id', 'desc')->value('id');
				
				$saldoBase = $idCorte > 0 ? Kardex::where('id', $idCorte)->value('saldos_cantidad') : 0;

				$kardex = new Kardex;
				$kardex->id_producto = $idProducto;
				$kardex->id_almacen_destino = 25;
				$kardex->fecha = $request->fecha;

				$kardex->entradas_cantidad = 0;
				$kardex->salidas_cantidad = $ingreso_horno_[$index];

				$kardex->saldos_cantidad = $saldoBase - $ingreso_horno_[$index];

				//$kardex->id_ingreso_vehiculo_tronco = $id_ingreso_horno;
				$kardex->id_tipo_movimiento = 32;
				$kardex->id_movimiento = $id_ingreso_horno;
				$kardex->codigo_movimiento = "";
				//$kardex->fecha = $request->fecha;
				$kardex->id_usuario_inserta = $id_user;
				$kardex->save();

				$medida_tabla = $medida[$index];

				$medida_partes = explode('X', $medida_tabla);

				$numeros = [];

				foreach ($medida_partes as $parte) {
					$numeros[] = preg_replace('/[^0-9.]/', '', $parte);
				}

				$espesor = $numeros[0];
				$ancho = $numeros[1];
				$largo = $numeros[2];
				
				$espesor_pies = $espesor / 30.48;//4/30.48 = 0.131
				$ancho_pies = $ancho / 30.48;//13/30.48 = 0.426
				$largo_pies = $largo * 3.28084;//2.5*3.28084 = 8.202

				$volumen_pies = $espesor_pies * $ancho_pies * $largo_pies;//0.457  PIES TABLARES

				$cantidad_horno_pies = $ingreso_horno_[$index] * $volumen_pies;//120*0.457 = 54.84

        		$idCorte_salida = ConsultaOxapampaMovimiento::where('id_producto', $idProducto)->where('id_almacen', '25')->where('id_tipo_movimiento', 2)->whereDate('fecha', '<=', Carbon::now())->orderBy('fecha', 'desc')->orderBy('id', 'desc')->value('id');

				$saldoBase = $idCorte_salida > 0 ? ConsultaOxapampaMovimiento::where('id', $idCorte_salida)->value('saldos') : 0;
				$totalSaldosCantidadBase = $idCorte_salida > 0 ? ConsultaOxapampaMovimiento::where('id', $idCorte_salida)->value('total_saldos') : 0;

				//$consulta_oxapampa_movimiento = ConsultaOxapampaMovimiento::where('id_tipo_movimiento','2')->where('id_movimiento',$produccion_acerrado_madera_detalle->id)->where('estado',1)->first();
				$consulta_oxapampa_movimiento = new ConsultaOxapampaMovimiento;
				$consulta_oxapampa_movimiento->id_producto = $idProducto;
				$consulta_oxapampa_movimiento->id_tipo_movimiento = '2';
				$consulta_oxapampa_movimiento->id_movimiento = $id_ingreso_horno;
				$consulta_oxapampa_movimiento->entradas = 0;
				$consulta_oxapampa_movimiento->costo_entradas = 0;//number_format($precio_promedio_final,2);
				$consulta_oxapampa_movimiento->total_entradas = 0;//$precio_total_final;
				$consulta_oxapampa_movimiento->salidas = $cantidad_horno_pies;
				$consulta_oxapampa_movimiento->costo_salidas = 0;
				$consulta_oxapampa_movimiento->total_salidas = 0;
				//$consulta_oxapampa_movimiento->saldos = round($saldoBase - $cantidad_horno_pies, 12);
				$saldoCalculado = round($saldoBase - $cantidad_horno_pies, 12);
				$consulta_oxapampa_movimiento->saldos = ($saldoCalculado == 0) ? 0 : $saldoCalculado;
				$consulta_oxapampa_movimiento->costo_saldos = 0;//number_format($precio_promedio_final,2);
				$consulta_oxapampa_movimiento->total_saldos = 0;//$totalSaldosCantidadBase + $precio_total_final;
				$consulta_oxapampa_movimiento->id_almacen = '25';
				$consulta_oxapampa_movimiento->fecha = Carbon::now()->format('Y-m-d');
				$consulta_oxapampa_movimiento->estado = '1';
				$consulta_oxapampa_movimiento->id_usuario_inserta = $id_user;
				$consulta_oxapampa_movimiento->save();
				
				/************************************************************************************************************/

				/*************************************iNGRESO TRANSFERENCIA DE TABLAS*****************************************/

				$idProducto_ = $producto_acerrado[0]->id_producto;

				$idCorte_ = Kardex::where('id_producto', $idProducto_)->where('id_almacen_destino', 26)->whereDate('fecha', '<=', $request->fecha)->orderBy('fecha', 'desc')->orderBy('id', 'desc')->value('id');
				
				$saldoBase_ = $idCorte_ > 0 ? Kardex::where('id', $idCorte_)->value('saldos_cantidad') : 0;

				$kardex_ = new Kardex;
				$kardex_->id_producto = $idProducto_;
				$kardex_->id_almacen_destino = 26;
				$kardex_->fecha = $request->fecha;

				$kardex_->entradas_cantidad = $ingreso_horno_[$index];
				$kardex_->salidas_cantidad = 0;

				$kardex_->saldos_cantidad = $saldoBase_ + $ingreso_horno_[$index];

				//$kardex_->id_ingreso_vehiculo_tronco = $id_ingreso_horno;
				$kardex_->id_tipo_movimiento = 9;
				$kardex_->id_movimiento = $id_ingreso_horno;
				$kardex_->codigo_movimiento = "";
				//$kardex->fecha = $request->fecha;
				$kardex_->id_usuario_inserta = $id_user;
				$kardex_->save();

				$idCorte_ = ConsultaOxapampaMovimiento::where('id_producto', $idProducto)->where('id_almacen', '26')->where('id_tipo_movimiento', 3)->where('id_movimiento', '!=', $id_horno_detalle)->whereDate('fecha', '<=', Carbon::now())->orderBy('fecha', 'desc')->orderBy('id', 'desc')->value('id');
        
				$saldoBase = $idCorte_ > 0 ? ConsultaOxapampaMovimiento::where('id', $idCorte_)->value('saldos') : 0;
				$totalSaldosCantidadBase = $idCorte_ > 0 ? ConsultaOxapampaMovimiento::where('id', $idCorte_)->value('total_saldos') : 0;

				//$consulta_oxapampa_movimiento = ConsultaOxapampaMovimiento::where('id_tipo_movimiento','2')->where('id_movimiento',$produccion_acerrado_madera_detalle->id)->where('estado',1)->first();
				$consulta_oxapampa_movimiento = new ConsultaOxapampaMovimiento;
				$consulta_oxapampa_movimiento->id_producto = $idProducto;
				$consulta_oxapampa_movimiento->id_tipo_movimiento = '3';
				$consulta_oxapampa_movimiento->id_movimiento = $id_ingreso_horno;
				$consulta_oxapampa_movimiento->entradas = $cantidad_horno_pies;
				$consulta_oxapampa_movimiento->costo_entradas = 0;//number_format($precio_promedio_final,2);
				$consulta_oxapampa_movimiento->total_entradas = 0;//$precio_total_final;
				$consulta_oxapampa_movimiento->salidas = 0;
				$consulta_oxapampa_movimiento->costo_salidas = 0;
				$consulta_oxapampa_movimiento->total_salidas = 0;
				//$consulta_oxapampa_movimiento->saldos = round($saldoBase + $cantidad_horno_pies, 12);
				$saldoCalculado = round($saldoBase + $cantidad_horno_pies, 12);
				$consulta_oxapampa_movimiento->saldos = ($saldoCalculado == 0) ? 0 : $saldoCalculado;
				$consulta_oxapampa_movimiento->costo_saldos = 0;//number_format($precio_promedio_final,2);
				$consulta_oxapampa_movimiento->total_saldos = 0;//$totalSaldosCantidadBase + $precio_total_final;
				$consulta_oxapampa_movimiento->id_almacen = '26';
				$consulta_oxapampa_movimiento->fecha = Carbon::now()->format('Y-m-d');
				$consulta_oxapampa_movimiento->estado = '1';
				$consulta_oxapampa_movimiento->id_usuario_inserta = $id_user;
				$consulta_oxapampa_movimiento->save();

				/************************************************************************************************************/
			
			}
		}

        return response()->json(['success' => 'Registro guardado exitosamente.']);

    }

	public function send_salida_horno(Request $request){

        $id_user = Auth::user()->id;

		//if($request->id == 0){
			//$ingreso_horno = new IngresoHorno;
		//}else{
			$ingreso_horno = IngresoHorno::find($request->id);
		//}

        $ingreso_horno->fecha_apagado = $request->fecha_salida;
        $ingreso_horno->hora_apagado = $request->hora_apagado;
        $ingreso_horno->humedad_apagado = $request->humedad_fin;
        $ingreso_horno->id_operador_apagado = $request->operador_salida;
        $ingreso_horno->observacion = $request->observacion;
		$ingreso_horno->estado_ingreso_horno = 0;
		$ingreso_horno->estado = 1;
        $ingreso_horno->id_usuario_actualiza = $id_user;
		$ingreso_horno->save();
		$id_ingreso_horno = $ingreso_horno->id;

		$descanso = new Descanso;
		$descanso->id_ingreso_horno = $id_ingreso_horno;
		$descanso->fecha_ingreso_descanso = $request->fecha_salida;
		$descanso->estado = 1;
		$descanso->id_usuario_inserta = $id_user;
		$descanso->save();
		$id_descanso = $descanso->id;

		$ingreso_horno_actualizado = HornoDetalle::where('id_ingreso_horno', $id_ingreso_horno)->where('estado', 1)->get();

		foreach($ingreso_horno_actualizado as $detalle) {

			$idProducto = $detalle->id_producto;

			$idCorte = Kardex::where('id_producto', $idProducto)->where('id_almacen_destino', 26)->whereDate('fecha', '<=', $request->fecha_salida)->orderBy('fecha', 'desc')->orderBy('id', 'desc')->value('id');
			
			$saldoBase = $idCorte > 0 ? Kardex::where('id', $idCorte)->value('saldos_cantidad') : 0;

			$kardex = new Kardex;
			$kardex->id_producto = $idProducto;
			$kardex->id_almacen_destino = 26;
			$kardex->fecha = $request->fecha_salida;

			$kardex->entradas_cantidad = 0;
			$kardex->salidas_cantidad = $detalle->cantidad;

			$kardex->saldos_cantidad = $saldoBase -  $detalle->cantidad;

			//$kardex->id_ingreso_vehiculo_tronco = $id_ingreso_horno;
			$kardex->id_tipo_movimiento = 32;
			$kardex->id_movimiento = $id_ingreso_horno;
			$kardex->codigo_movimiento = "";
			//$kardex->fecha = $request->fecha;
			$kardex->id_usuario_inserta = $id_user;
			$kardex->save();

			$descanso_detalle = new DescansoDetalle;
			$descanso_detalle->id_descanso = $id_descanso;
			$descanso_detalle->id_producto = $idProducto;
			$descanso_detalle->cantidad = $detalle->cantidad;
			$descanso_detalle->id_usuario_inserta = $id_user;
			$descanso_detalle->save();

			$id_descanso_detalle = $descanso_detalle->id;

			//$idCorte_salida = ConsultaOxapampaMovimiento::where('id_producto', $idProducto)->where('id_almacen', '25')->where('id_tipo_movimiento', 2)->whereDate('fecha', '<=', Carbon::now())->orderBy('fecha', 'desc')->orderBy('id', 'desc')->value('id');
			$idCorte_salida = ConsultaOxapampaMovimiento::where('id_producto', $idProducto)->where('id_tipo_movimiento', '3')->where('id_movimiento', $id_ingreso_horno)->where('estado', 1)->orderBy('fecha', 'desc')->orderBy('id', 'desc')->value('id');
			//$idCorte_saldos = ConsultaOxapampaMovimiento::where('id_producto', $idProducto)->where('id_tipo_movimiento', '3')->where('id_movimiento', $id_ingreso_horno)->where('estado', 1)->orderBy('fecha', 'desc')->orderBy('id', 'desc')->value('saldos');
			
			$consulta_oxapampa_movimientos = ConsultaOxapampaMovimiento::find($idCorte_salida);
			//dd($id_ingreso_horno)->exit();
			$saldoBase = $idCorte_salida > 0 ? ConsultaOxapampaMovimiento::where('id', $idCorte_salida)->value('saldos') : 0;
			//$totalSaldosCantidadBase = $idCorte_salida > 0 ? ConsultaOxapampaMovimiento::where('id', $idCorte_salida)->value('entradas') : 0;

			//$consulta_oxapampa_movimiento = ConsultaOxapampaMovimiento::where('id_tipo_movimiento','2')->where('id_movimiento',$produccion_acerrado_madera_detalle->id)->where('estado',1)->first();
			$consulta_oxapampa_movimiento = new ConsultaOxapampaMovimiento;
			$consulta_oxapampa_movimiento->id_producto = $idProducto;
			$consulta_oxapampa_movimiento->id_tipo_movimiento = '3';
			$consulta_oxapampa_movimiento->id_movimiento = $id_ingreso_horno;
			$consulta_oxapampa_movimiento->entradas = 0;
			$consulta_oxapampa_movimiento->costo_entradas = 0;//number_format($precio_promedio_final,2);
			$consulta_oxapampa_movimiento->total_entradas = 0;//$precio_total_final;
			$consulta_oxapampa_movimiento->salidas = $consulta_oxapampa_movimientos->entradas;
			$consulta_oxapampa_movimiento->costo_salidas = 0;
			$consulta_oxapampa_movimiento->total_salidas = 0;
			//$consulta_oxapampa_movimiento->saldos = round($saldoBase - $cantidad_horno_pies, 12);
			$saldoCalculado = round($saldoBase - $consulta_oxapampa_movimientos->entradas, 12);
			$consulta_oxapampa_movimiento->saldos = ($saldoCalculado == 0) ? 0 : $saldoCalculado;
			$consulta_oxapampa_movimiento->costo_saldos = 0;//number_format($precio_promedio_final,2);
			$consulta_oxapampa_movimiento->total_saldos = 0;//$totalSaldosCantidadBase + $precio_total_final;
			$consulta_oxapampa_movimiento->id_almacen = '26';
			$consulta_oxapampa_movimiento->fecha = Carbon::now()->format('Y-m-d');
			$consulta_oxapampa_movimiento->estado = '1';
			$consulta_oxapampa_movimiento->id_usuario_inserta = $id_user;
			$consulta_oxapampa_movimiento->save();

			$idCorte_ = Kardex::where('id_producto', $idProducto)->where('id_almacen_destino', $request->almacen_destino)->whereDate('fecha', '<=', $request->fecha_salida)->orderBy('fecha', 'desc')->orderBy('id', 'desc')->value('id');
			
			$saldoBase_ = $idCorte_ > 0 ? Kardex::where('id', $idCorte_)->value('saldos_cantidad') : 0;

			$kardex_ = new Kardex;
			$kardex_->id_producto = $idProducto;
			$kardex_->id_almacen_destino = $request->almacen_destino;
			$kardex_->fecha = $request->fecha_salida;

			$kardex_->entradas_cantidad = $detalle->cantidad;
			$kardex_->salidas_cantidad = 0;

			$kardex_->saldos_cantidad = $saldoBase_ +  $detalle->cantidad;

			//$kardex_->id_ingreso_vehiculo_tronco = $id_ingreso_horno;
			$kardex_->id_tipo_movimiento = 16;
			$kardex_->id_movimiento = $id_ingreso_horno;
			$kardex_->codigo_movimiento = "";
			//$kardex->fecha = $request->fecha;
			$kardex_->id_usuario_inserta = $id_user;
			$kardex_->save();

			$idCorte_salida = ConsultaOxapampaMovimiento::where('id_producto', $idProducto)->where('id_movimiento', $id_descanso_detalle)->where('estado', 1)->orderBy('fecha', 'desc')->orderBy('id', 'desc')->value('id');
			//$idCorte_saldos = ConsultaOxapampaMovimiento::where('id_producto', $idProducto)->where('id_movimiento', $id_ingreso_horno)->where('estado', 1)->orderBy('fecha', 'desc')->orderBy('id', 'desc')->value('saldos');

			$saldoBase = $idCorte_salida > 0 ? ConsultaOxapampaMovimiento::where('id', $idCorte_salida)->value('saldos') : 0;
			//$totalSaldosCantidadBase = $idCorte_ > 0 ? ConsultaOxapampaMovimiento::where('id', $idCorte_)->value('total_saldos') : 0;

			//$consulta_oxapampa_movimiento = ConsultaOxapampaMovimiento::where('id_tipo_movimiento','2')->where('id_movimiento',$produccion_acerrado_madera_detalle->id)->where('estado',1)->first();
			$consulta_oxapampa_movimiento = new ConsultaOxapampaMovimiento;
			$consulta_oxapampa_movimiento->id_producto = $idProducto;
			$consulta_oxapampa_movimiento->id_tipo_movimiento = '4';
			$consulta_oxapampa_movimiento->id_movimiento = $id_descanso_detalle;
			$consulta_oxapampa_movimiento->entradas = $consulta_oxapampa_movimientos->entradas;
			$consulta_oxapampa_movimiento->costo_entradas = 0;//number_format($precio_promedio_final,2);
			$consulta_oxapampa_movimiento->total_entradas = 0;//$precio_total_final;
			$consulta_oxapampa_movimiento->salidas = 0;
			$consulta_oxapampa_movimiento->costo_salidas = 0;
			$consulta_oxapampa_movimiento->total_salidas = 0;
			//$consulta_oxapampa_movimiento->saldos = round($saldoBase + $cantidad_horno_pies, 12);
			$saldoCalculado = round($saldoBase + $consulta_oxapampa_movimientos->entradas, 12);
			$consulta_oxapampa_movimiento->saldos = ($saldoCalculado == 0) ? 0 : $saldoCalculado;
			$consulta_oxapampa_movimiento->costo_saldos = 0;//number_format($precio_promedio_final,2);
			$consulta_oxapampa_movimiento->total_saldos = 0;//$totalSaldosCantidadBase + $precio_total_final;
			$consulta_oxapampa_movimiento->id_almacen = '27';
			$consulta_oxapampa_movimiento->fecha = Carbon::now()->format('Y-m-d');
			$consulta_oxapampa_movimiento->estado = '1';
			$consulta_oxapampa_movimiento->id_usuario_inserta = $id_user;
			$consulta_oxapampa_movimiento->save();

		}

        return response()->json(['success' => 'Registro guardado exitosamente.']);

    }

    public function cargar_detalle_acerrado(){
		
		$produccion_acerrado_madera_model = new ProduccionAcerradoMadera;
		$detalle_acerrado = $produccion_acerrado_madera_model->getDetalleAcerrado();
		
		return response()->json([
			'detalle_acerrado' => $detalle_acerrado
		]);
	}
}
