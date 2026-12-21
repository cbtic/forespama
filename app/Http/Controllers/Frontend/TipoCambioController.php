<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TipoCambio;
use Illuminate\Support\Facades\Http;
use App\Models\TablaMaestra;
use Carbon\Carbon;
use Auth;

class TipoCambioController extends Controller
{

	public function __construct(){

		/*$this->middleware(function ($request, $next) {
			if(!Auth::check()) {
                return redirect('login');
            }
			return $next($request);
    	});*/

		$this->middleware('auth');
		$this->middleware('can:Mantenimiento Tipo Cambio')->only(['index']);
	}
    
	public function index()
    {
		$tablaMaestra_model = new TablaMaestra;
		$tipo_moneda = $tablaMaestra_model->getMaestroByTipo(1);
		
		return view('frontend.tipo_cambio.all',compact('tipo_moneda'));
    }
	
	public function listar_tipo_cambio_ajax(Request $request){
		
		$tipoCambio_model = new TipoCambio;
		$p[]=$request->fecha;
		$p[]=$request->id_tipo_moneda_compra;
        $p[]=$request->id_tipo_moneda_venta;
		$p[]=$request->NumeroPagina;
		$p[]=$request->NumeroRegistros;
		$data = $tipoCambio_model->listar_tipo_cambio_ajax($p);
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
	
	public function modal_tipo_cambio($id){
		
		$id_user = Auth::user()->id;
		$tipoCambio = new TipoCambio;
		if($id>0)$tipoCambio = TipoCambio::find($id);
		else $tipoCambio = new TipoCambio;
		
		$tablaMaestra_model = new TablaMaestra;
		$tipo_moneda = $tablaMaestra_model->getMaestroByTipo(1);
				
		return view('frontend.tipo_cambio.modal_tipo_cambio',compact('id','tipoCambio','tipo_moneda'));
	
	}
	
	public function send(Request $request){
		
		$id_user = Auth::user()->id;
        
		if($request->id == 0){
			$tipoCambio = new TipoCambio;
		}else{
			$tipoCambio = TipoCambio::find($request->id);
		}
		
		$tipoCambio->fecha = $request->fecha;
		$tipoCambio->id_tipo_moneda_compra = $request->id_tipo_moneda_compra;
		$tipoCambio->id_tipo_moneda_venta = $request->id_tipo_moneda_venta;
		$tipoCambio->valor_compra = $request->valor_compra;
		$tipoCambio->valor_venta = $request->valor_venta;
		$tipoCambio->estado = 1;
		$tipoCambio->save();
		
    }
	
	public function eliminar_tipo_cambio($id,$estado)
    {
		$tipoCambio = TipoCambio::find($id);
		$tipoCambio->estado = $estado;
		$tipoCambio->save();

		echo $tipoCambio->id;

    }
	
	public function obtenerTipoCambioDiario(){
		
		$fecha = Carbon::now()->toDateString();

        if(TipoCambio::where('fecha', $fecha)->where('estado', 1)->exists()){
            \Log::info("Tipo de cambio ya registrado para la fecha: $fecha");
            return response()->json(['message' => 'Tipo de cambio ya registrado para hoy.'], 200);
        }

		$apiKey = config('services.decolecta.key');

		if(empty($apiKey)){
			\Log::error('No se ha configurado la API Key.');

			return response()->json([
				'error' => 'No se ha configurado la API Key.'
			], 500);
		}
		
        //$response = Http::get('https://api.apis.net.pe/v1/tipo-cambio-sunat');
		//$response = Http::withoutVerifying()->get('https://api.apis.net.pe/v1/tipo-cambio-sunat');
		$response = Http::withToken($apiKey)->acceptJson()->timeout(20)->get('https://api.decolecta.com/v1/tipo-cambio/sunat');
		
		if(!$response->successful()){
            \Log::error('Error al consultar.', [
                'status' => $response->status(),
                'response' => $response->json()
            ]);

            return response()->json([
                'error' => 'No se pudo obtener el tipo de cambio.',
                'status' => $response->status()
            ], 500);
        }
		
		$data = $response->json();
		
		if(($data['date'] ?? null) != $fecha){
			\Log::warning("La API no devolvió el tipo de cambio del día actual.", [
				'fecha_solicitada' => $fecha,
				'fecha_recibida' => $data['date']
			]);

			return response()->json([
				'error' => 'El tipo de cambio del día actual todavía no está disponible.',
				'fecha_solicitada' => $fecha,
				'fecha_recibida' => $data['date']
			], 404);
		}

		$tipoCambio = new TipoCambio;
		$tipoCambio->fecha = $data['date'];
		$tipoCambio->id_tipo_moneda_compra = 1;
		$tipoCambio->id_tipo_moneda_venta = 2;
		$tipoCambio->valor_compra = $data['buy_price'];
		$tipoCambio->valor_venta = $data['sell_price'];
		$tipoCambio->estado = 1;
		$tipoCambio->save();

		\Log::info("Tipo de cambio registrado exitosamente para {$data['date']}", $data);

		return response()->json(['message' => 'Tipo de cambio registrado correctamente.', 'data' => $data], 201);
	}

	public function obtenerUltimoTipoCambio(){

		$ultimo_tipo_model = new TipoCambio;

		$ultimo_tipo_cambio = $ultimo_tipo_model->getTipoCambioUltimo();

		return response()->json($ultimo_tipo_cambio);

	}

	public function obtenerTipoCambioByFecha($fecha){

		$tipo_cambio_model = new TipoCambio;

		$tipo_cambio_fecha = $tipo_cambio_model->getTipoCambioByFecha($fecha);

		return response()->json($tipo_cambio_fecha);

	}

	public function validar_existencia_fecha($fecha){

		$tipo_cambio_model = new TipoCambio;

		$tipo_cambio = $tipo_cambio_model->getExistenciaTipoCambioByFecha($fecha);

		return response()->json($tipo_cambio);

	}

	public function verificar()
	{
		$existe = TipoCambio::whereDate('fecha', Carbon::today())->where('estado', 1)->exists();

		return response()->json([
			'falta_tipo_cambio' => !$existe
		]);
	}
}
