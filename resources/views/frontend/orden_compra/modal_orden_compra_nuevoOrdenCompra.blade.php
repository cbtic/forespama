<title>FORESPAMA</title>

<style>
/*
.datepicker {
  z-index: 1600 !important; 
}
*/
/*.datepicker{ z-index:99999 !important; }*/

.modal-dialog {
  max-height: 100vh;
  display: flex;
  flex-direction: column;
}

.modal-content {
  flex: 1 1 auto;
  overflow: hidden;
}

/*.modal-body {
  overflow-y: auto;
}*/

.datepicker,
.table-condensed {
  width: 250px;
  height:250px;
}

.modal-dialog {
    width: 100%;
    max-width:100%!important
}

.modal-tienda .modal-dialog {
    width: 65% !important;
}

.modal-tienda .modal-body {
    height: auto !important;
}

.modal-datos_pedido .modal-dialog {
    width: 65% !important;
}

.modal-datos_pedido .modal-body {
    height: auto !important;
}

.custom-select2-dropdown {
    width: 700px !important; 
}

#tablemodal{
    border-spacing: 0;
    display: flex;/*Se ajuste dinamicamente al tamano del dispositivo**/
    max-height: 80vh; /*El alto que necesitemos**/
    overflow-y: auto; /**El scroll verticalmente cuando sea necesario*/
    overflow-x: hidden;/*Sin scroll horizontal*/
    table-layout: fixed;/**Forzamos a que las filas tenga el mismo ancho**/
    width: 98vw; /*El ancho que necesitemos*/
    border:1px solid #c4c0c9;
}

#tablemodal thead{
    background-color: #e2e3e5;
    position: fixed !important;
}


#tablemodal th{
    border-bottom: 1px solid #c4c0c9;
    border-right: 1px solid #c4c0c9;
}

#tablemodal th{
    font-weight: normal;
    margin: 0;
    max-width: 9.5vw; 
    min-width: 9.5vw;
    word-wrap: break-word;
    font-size: 10px;
	font-weight:bold;
    height: 3.5vh !important;
	line-height:12px;
	vertical-align:middle;
	/*height:20px;*/
    padding: 4px;
    border-right: 1px solid #c4c0c9;
}

#tablemodal td{
    font-weight: normal;
    margin: 0;
    max-width: 9.5vw; 
    min-width: 9.5vw;
    word-wrap: break-word;
    font-size: 11px;
    height: 3.5vh !important;
    padding: 4px;
    border-right: 1px solid #c4c0c9;
}

#tablemodal tbody tr:hover td, #tablemodal tbody tr:hover th {
  /*background-color: red!important;*/
  font-weight:bold;
  /*mix-blend-mode: difference;*/
  
}

#tablemodalm{
	
}

.btn-custom {
    background-color: #fff; /* Fondo blanco */
    border: 1px solid #ccc; /* Borde gris */
    border-radius: 4px; /* Bordes redondeados */
    padding: 5px 8px; /* Espaciado interno */
    display: inline-flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.1); /* Sombra */
}

.btn-custom i {
    color: #e74c3c; /* Rojo para el ícono */
    font-size: 16px; /* Tamaño del ícono */
}

.btn-custom:hover {
    background-color: #f8f9fa; /* Fondo ligeramente gris al pasar el cursor */
    border-color: #bbb;
}

.btn-fosforescente {
    background-color: #FFFF00 !important; /* Amarillo fosforescente */
    color: black; /* Texto negro */
    font-weight: bold;
    border: none !important; /* Elimina cualquier borde */
    outline: none; /* Evita bordes al hacer clic */
    transition: background-color 0.3s ease-in-out;
}

.btn-fosforescente:hover {
    background-color:  #E5D100 !important; /* Se oscurece un poco */
}

.icono-botones{
    margin-left:10px !important; 
    display:flex !important; 
    align-items:center !important; 
    gap:3px !important;
}

.icono-botones-laterales{
    display:flex !important; 
    align-items:center !important; 
    gap:3px !important;
}

.btn-clasico-blanco {
    min-width: 132px !important;
    color: #fff !important;
    border: 1px solid #555 !important;
    font-size: 12px !important;
    /*font-weight: bold !important;*/
    padding: 4px 10px !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 3px !important;
    box-shadow: inset 1px 1px 0 #fff, 3px 3px 6px rgba(0,0,0,0.3) !important;
}

.btn-clasico {
    color: #fff !important;
    border: 1px solid #555 !important;
    font-size: 12px !important;
    /*font-weight: bold !important;*/
    padding: 4px 10px !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 3px !important;
    box-shadow: inset 1px 1px 0 #fff, 3px 3px 6px rgba(0,0,0,0.3) !important;
}

.btn-clasico-negro {
    min-width: 132px !important;
    color: #000000ff !important;
    border: 1px solid #555 !important;
    font-size: 12px !important;
    /*font-weight: bold !important;*/
    padding: 4px 10px !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 3px !important;
    box-shadow: inset 1px 1px 0 #fff, 3px 3px 6px rgba(0,0,0,0.3) !important;
}

/*.btn-guardar { background-color: #337AB7 !important; }
.btn-nuevo { background-color: #4CAF50 !important; }
.btn-buscar { background-color: #5BC0DE !important; }
.btn-aprobar { background-color: #2E7D32 !important; }
.btn-devolver { background-color: #B8860B !important; }
.btn-cerrar { background-color: #6C757D !important; }
.btn-eliminar { background-color: #C9302C !important; }
.btn-agregar { background-color: #3C8D0D !important; }
.btn-enviar { background-color: #0056B3 !important; }
.btn-editar { background-color: #1E88E5 !important; }*/

.btn-guardar { background-color: #80B2DC !important; }
.btn-nuevo { background-color: #96D299 !important; }
.btn-buscar { background-color: #59BFED !important; }
.btn-aprobar { background-color: #96D299 !important; }
.btn-devolver { background-color: #FEEC4A !important; }
.btn-cerrar { background-color: #AEAAAA !important; }
.btn-eliminar { background-color: #E60000 !important; }
.btn-agregar { background-color: #79D9AE !important; }
.btn-enviar { background-color: #87BFF1 !important; }
.btn-editar { background-color: #87BFF1 !important; }

.btn-clasico-blanco:hover {
    color: #000000ff !important;
    filter: brightness(0.9) !important;
}

.btn-clasico-negro:hover {
    color: #ffffffff !important;
}

</style>

<!--<link href="//maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" rel="stylesheet"/>-->
<!--<script src="//code.jquery.com/jquery-1.11.0.min.js"></script>-->
<!--<script src="//netdna.bootstrapcdn.com/bootstrap/3.1.1/js/bootstrap.min.js"></script>-->


<!--<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>-->


<!--Se quito estas dos lineas de datepicker y se puso las 3 de abajo -->
<!--<script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.3.0/js/bootstrap-datepicker.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css" />-->

<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/js/bootstrap-datepicker.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/locales/bootstrap-datepicker.es.min.js" charset="UTF-8"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/css/bootstrap-datepicker3.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootbox.js/5.5.2/bootbox.min.js"></script>


<!--<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>-->

<!--
<script src="resources/plugins/timepicker/bootstrap-timepicker.min.js"></script>
<link rel="stylesheet" href="resources/plugins/timepicker/bootstrap-timepicker.min.css">
-->

<!--
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/js/bootstrap-datetimepicker.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/css/bootstrap-datetimepicker-standalone.css">
-->

<!--
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.18.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/3.1.4/js/bootstrap-datetimepicker.min.js" integrity="sha512-r/mHP22LKVhxWFlvCpzqMUT4dWScZc6WRhBMVUQh+SdofvvM1BS1Hdcy94XVOod7QqQMRjLQn5w/AQOfXTPvVA==" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/3.1.4/css/bootstrap-datetimepicker.css" integrity="sha512-HWqapTcU+yOMgBe4kFnMcJGbvFPbgk39bm0ExFn0ks6/n97BBHzhDuzVkvMVVHTJSK5mtrXGX4oVwoQsNcsYvg==" crossorigin="anonymous" />
-->

<!--<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.js"></script>-->
<script type="text/javascript">
/*
jQuery(function($){
$.mask.definitions['H'] = "[0-1]";
$.mask.definitions['h'] = "[0-9]";
$.mask.definitions['M'] = "[0-5]";
$.mask.definitions['m'] = "[0-9]";
$.mask.definitions['P'] = "[AaPp]";
$.mask.definitions['p'] = "[Mm]";
});
*/
$(document).ready(function() {

    $('#fecha_orden_compra').datepicker({
        autoclose: true,
		format: 'yyyy-mm-dd',
		changeMonth: true,
		changeYear: true,
        language: 'es'
    });

    $('#fecha_vencimiento').datepicker({
        autoclose: true,
		format: 'yyyy-mm-dd',
		changeMonth: true,
		changeYear: true,
        language: 'es'
    });
    
    obtenerFechaVencimiento();
    obtenerCanal();
    obtenerBeneficiarioGuardado();
    obtenerImportacion();

    $("#item").select2({ width: '100%' });
    $("#ubicacion_fisica_seccion").select2({ width: '100%' });
    $("#ubicacion_fisica_anaquel").select2({ width: '100%' });
    $("#empresa_vende").select2({ width: '100%' });
    $("#empresa_compra").select2({ width: '100%' });
    $("#persona_compra").select2({ width: '100%' });
    
});

</script>

<script type="text/javascript">

$('#openOverlayOpc').on('shown.bs.modal', function() {
     $('#fecha_solicitud').datepicker({
		format: "dd-mm-yyyy",
		autoclose: true,
		//container: '#openOverlayOpc modal-body'
		container: '#openOverlayOpc modal-body'
     });
	 /*
	 $('#hora_solicitud').timepicker({
		showInputs: false,
		container: '#openOverlayOpc modal-body'
	});
	*/
	 
});

$(document).ready(function() {
    /*if($('#id').val()==0){
        cambiarTipoCambio();
        cambiarOrigen();
    }*/

    //cambiarCliente();
    cambiarClienteGuardado();
    obtenerPrioridad();

    if($('#id').val()>0){
        cargarDetalle();
        cambiarOrigen();
        obtenerEntradaSalida();
    }

    $('#btnDescargarIndividual').on('click', function () {
		DescargarArchivosExcelIndividual()

	});
});

function cambiarTipoCambio(){

    var moneda = $('#moneda').val();
    //alert(moneda);
    if(moneda==2){
        $('#tipo_cambio_dolar_, #tipo_cambio_dolar_input').show();
    }else if(moneda==1){
        $('#tipo_cambio_dolar_, #tipo_cambio_dolar_input').hide();
    }else{
        $('#tipo_cambio_dolar_, #tipo_cambio_dolar_input').hide();
    }
}

function cambiarOrigen(){

    var unidad_origen = $('#unidad_origen').val();

    //alert(moneda);
    if(unidad_origen==1){
        $('#proveedor_select, #proveedor_').hide();
        $('#almacen_select, #almacen_').show();
        $('#almacen_salida_select, #almacen_salida_').show();
    }else if(unidad_origen==2){
        $('#almacen_salida').val("");
        $('#proveedor_select, #proveedor_').show();
        $('#almacen_select, #almacen_').show();
        $('#almacen_salida_select, #almacen_salida_').hide();
        //$('#proveedor').val("");
    }else if(unidad_origen==3){
        $('#proveedor_select, #proveedor_').show();
        $('#almacen_select, #almacen_').show();
        $('#almacen_salida_select, #almacen_salida_').show();
        //$('#proveedor').val(30);
    }else if(unidad_origen==4){
        $('#almacen').val("");
        $('#proveedor_select, #proveedor_').show();
        $('#almacen_select, #almacen_').hide();
        $('#almacen_salida_select, #almacen_salida_').show();
        //$('#proveedor').val(30);
    }else{
        $('#proveedor_select, #proveedor_').hide();
        $('#almacen_select, #almacen_').show();
        $('#almacen_salida_select, #almacen_salida_').show();
    }
}

function obtenerAnaquel(selectElement){

    var fila = $(selectElement).closest('tr');
    var id =  $(selectElement).val();

    $.ajax({
        url: "/lotes/obtener_anaquel_seccion/"+id,
        dataType: "json",
        success: function (result) {

            var option = "<option value=''>--Seleccionar--</option>";
            var anaquelSelect = fila.find('select[name="ubicacion_fisica_anaquel[]"]');
            anaquelSelect.html("");
            $(result).each(function (ii, oo) {
                option += "<option value='"+oo.id+"'>"+oo.anaquel+"</option>";
            });
            anaquelSelect.html(option);
                            
        }
    });
}

function obtenerDescripcion(selectElement){

    var fila = $(selectElement).closest('tr');

    var descripcion_completo = $(selectElement).find('option:selected').text();

    var descripcion_partes = descripcion_completo.split('-');

    var descripcion = descripcion_partes.length > 1 ? descripcion_partes[1].trim() : '';

    fila.find('input[name="descripcion[]"]').val(descripcion);

}

function obtenerCodInterno(selectElement, n){

    var id_producto = $(selectElement).val();

    $.ajax({
        url: "/productos/obtener_producto/"+id_producto,
        dataType: "json",
        success: function(result){
            
            $('#marca' + n).val(result[0].id_marca).trigger('change');
            $('#unidad' + n).val(result[0].id_unidad_producto);
            $('#precio_unitario' + n).val(result[0].precio_venta);

            calcularPrecioUnitario($('#cantidad_ingreso' + n));
            
        }
    });
    obtenerStock(selectElement, n);
}

function obtenerCodigo(selectElement){

    var selectedOption = selectElement.options[selectElement.selectedIndex];
    
    var codigo = selectedOption.text.split('-')[0].trim();

    selectedOption.text = codigo;

}

function calcularCantidadPendiente(input) {
    var fila = $(input).closest('tr');

    var cantidad_ingreso = parseFloat(fila.find('.cantidad_ingreso').val()) || 0;
    var cantidad_compra = parseFloat(fila.find('.cantidad_compra').val()) || 0;

    var cantidad_pendiente = cantidad_compra - cantidad_ingreso;

    fila.find('.cantidad_pendiente').val(cantidad_pendiente.toFixed(2));
}

function calcularSubTotal(input) {
    var fila = $(input).closest('tr');

    var cantidad_ingreso = parseFloat(fila.find('.cantidad_ingreso').val()) || 0;
    var precio_unitario = parseFloat(fila.find('.precio_unitario').val()) || 0;
    var valor_venta = parseFloat(fila.find('.valor_venta').val()) || 0;

    var sub_total = valor_venta;

    var igvInputId = fila.find('.igv').attr('id');
    var totalInputId = fila.find('.total').attr('id');

}

function calcularPrecioUnitario(input) {
    
    var fila = $(input).closest('tr');
    var igvPorcentaje = $('#igv_compra').val() == 2 ? 1.18 : 0;
    var precio_unitario_ = 0;
    var valor_venta_bruto = 0;
    var valor_venta = 0;
    var igv = 0;
    var total = 0;

    var precio_venta = parseFloat(fila.find('.precio_unitario').val()) || 0;
    var cantidad_ingreso = parseFloat(fila.find('.cantidad_ingreso').val()) || 0;
    var descuento = parseFloat(fila.find('.descuento').val()) || 0;
    var porcentaje = parseFloat(fila.find('.porcentaje').val()) || 0;

    if(igvPorcentaje==1.18){
        precio_unitario_ = precio_venta / igvPorcentaje;
    }else{
        precio_unitario_ = precio_venta
    }

    if(igvPorcentaje==1.18){
        valor_venta_bruto = (cantidad_ingreso * precio_venta) / igvPorcentaje;
    }else{
        valor_venta_bruto = cantidad_ingreso * precio_venta;
    }
    
    if(descuento!= "" || porcentaje != ""){
        if(descuento!= ""){
            valor_venta = valor_venta_bruto - descuento;
        }else if(porcentaje != ""){
            valor_venta = valor_venta_bruto - (valor_venta_bruto * (porcentaje / 100));
        }
    }else{
        valor_venta = valor_venta_bruto;
    }

    if(igvPorcentaje==1.18){
        igv = valor_venta * 0.18;
    }

    total = valor_venta + igv;

    fila.find('.precio_unitario_').val(precio_unitario_.toFixed(2));
    fila.find('.valor_venta_bruto').val(valor_venta_bruto.toFixed(2));
    fila.find('.valor_venta').val(valor_venta.toFixed(2));
    fila.find('.igv').val(igv.toFixed(2));
    fila.find('.sub_total').val(valor_venta.toFixed(2));
    fila.find('.total').val(total.toFixed(2));

    actualizarTotalGeneral();
}

function calcularPrecioUnitario_(input, decimales) {

    var fila = $(input).closest('tr');
    var igvPorcentaje = $('#igv_compra').val() == 2 ? 1.18 : 0;
    var precio_unitario_ = 0;
    var valor_venta_bruto = 0;
    var valor_venta = 0;
    var igv = 0;
    var total = 0;

    var precio_venta = parseFloat(fila.find('.precio_unitario').val()) || 0;
    var cantidad_ingreso = parseFloat(fila.find('.cantidad_ingreso').val()) || 0;
    var descuento = parseFloat(fila.find('.descuento').val()) || 0;
    var porcentaje = parseFloat(fila.find('.porcentaje').val()) || 0;

    if(igvPorcentaje==1.18){
        precio_unitario_ = precio_venta / igvPorcentaje;
    }else{
        precio_unitario_ = precio_venta
    }

    if(igvPorcentaje==1.18){
        valor_venta_bruto = (cantidad_ingreso * precio_venta) / igvPorcentaje;
    }else{
        valor_venta_bruto = cantidad_ingreso * precio_venta;
    }
    
    if(descuento!= "" || porcentaje != ""){
        if(descuento!= ""){
            valor_venta = valor_venta_bruto - descuento;
        }else if(porcentaje != ""){
            valor_venta = valor_venta_bruto - (valor_venta_bruto * (porcentaje / 100));
        }
    }else{
        valor_venta = valor_venta_bruto;
    }

    if(igvPorcentaje==1.18){
        igv = valor_venta * 0.18;
    }

    total = valor_venta + igv;

    fila.find('.precio_unitario_').val(precio_unitario_.toFixed(decimales));
    fila.find('.valor_venta_bruto').val(valor_venta_bruto.toFixed(decimales));
    fila.find('.valor_venta').val(valor_venta.toFixed(decimales));
    fila.find('.igv').val(igv.toFixed(decimales));
    fila.find('.sub_total').val(valor_venta.toFixed(decimales));
    fila.find('.total').val(total.toFixed(decimales));

    actualizarTotalGeneral_(decimales);
}

function calcularIGV(subTotal, igvInputId, totalInputId) {
    subTotal = parseFloat(subTotal) || 0;
    
    var igvPorcentaje = $('#igv_compra').val() == 2 ? 0.18 : 0;
    var igvValor = subTotal * igvPorcentaje;
    var total = subTotal + igvValor;

    if (!igvInputId || !totalInputId) {
        console.error("Error: Los IDs de IGV o Total no son válidos.");
        return;
    }
    
    $('#' + igvInputId).val(igvValor.toFixed(2));
    
    $('#' + totalInputId).val(total.toFixed(2));
}

function actualizarTotalGeneral() {
    
    var sub_totalGeneral = 0;
    var igv_totalGeneral = 0;
    var totalGeneral = 0;
    var descuentolGeneral = 0;
    
    $('#tblOrdenCompraDetalle tbody tr').each(function() {
        var sub_totalFila = parseFloat($(this).find('.sub_total').val()) || 0;
        var igv_totalFila = parseFloat($(this).find('.igv').val()) || 0;
        var totalFila = parseFloat($(this).find('.total').val()) || 0;
        var precioVentaFila = parseFloat($(this).find('.precio_unitario').val()) || 0;
        var descuentoFila = 0;
        var porcentajeFila = 0;
        var totalPorcentajeFila = 0;
        if($(this).find('.descuento').val()!=""){
            descuentoFila = parseFloat($(this).find('.descuento').val()) || 0;
        }else if($(this).find('.porcentaje').val()!=""){
            porcentajeFila = parseFloat($(this).find('.porcentaje').val()) || 0;
            totalPorcentajeFila = precioVentaFila * (porcentajeFila / 100);
        }
        
        sub_totalGeneral += sub_totalFila;
        igv_totalGeneral += igv_totalFila;
        totalGeneral += totalFila;
        descuentolGeneral += descuentoFila;
        descuentolGeneral += totalPorcentajeFila;
    });
    
    $('#sub_total_general').val(sub_totalGeneral.toFixed(2));
    $('#igv_general').val(igv_totalGeneral.toFixed(2));
    $('#total_general').val(totalGeneral.toFixed(2));
    $('#descuento_general').val(descuentolGeneral.toFixed(2));
}

function actualizarTotalGeneral_(decimales) {
    var sub_totalGeneral = 0;
    var igv_totalGeneral = 0;
    var totalGeneral = 0;
    var descuentolGeneral = 0;
    
    $('#tblOrdenCompraDetalle tbody tr').each(function() {
        var sub_totalFila = parseFloat($(this).find('.sub_total').val()) || 0;
        var igv_totalFila = parseFloat($(this).find('.igv').val()) || 0;
        var totalFila = parseFloat($(this).find('.total').val()) || 0;
        var precioVentaFila = parseFloat($(this).find('.precio_unitario').val()) || 0;
        var descuentoFila = 0;
        var porcentajeFila = 0;
        var totalPorcentajeFila = 0;
        if($(this).find('.descuento').val()!=""){
            descuentoFila = parseFloat($(this).find('.descuento').val()) || 0;
        }else if($(this).find('.porcentaje').val()!=""){
            porcentajeFila = parseFloat($(this).find('.porcentaje').val()) || 0;
            totalPorcentajeFila = precioVentaFila * (porcentajeFila / 100);
        }
        
        sub_totalGeneral += sub_totalFila;
        igv_totalGeneral += igv_totalFila;
        totalGeneral += totalFila;
        descuentolGeneral += descuentoFila;
        descuentolGeneral += totalPorcentajeFila;
    });
    
    $('#sub_total_general').val(sub_totalGeneral.toFixed(decimales));
    $('#igv_general').val(igv_totalGeneral.toFixed(decimales));
    $('#total_general').val(totalGeneral.toFixed(decimales));
    $('#descuento_general').val(descuentolGeneral.toFixed(decimales));
}

function aplicaDescuento(inputElement) {
    
    var fila = $(inputElement).closest('tr');
    var subtotalInput = fila.find('.sub_total');

    var descuentoEnSoles = parseFloat($(inputElement).val()) || 0;
    var subtotal = parseFloat(subtotalInput.val()) || 0; 

    if(descuentoEnSoles > 0 && descuentoEnSoles <= subtotal) {
        actualizarTotalGeneral();
    }else {
        calcularSubTotal(subtotalInput);
    }
}

function aplicaDescuentoEnSoles(inputElement) {
    var fila = $(inputElement).closest('tr');

    if (!fila.data('subtotal-original')) {
        fila.data('subtotal-original', parseFloat(fila.find('.sub_total').val()) || 0);
    }

    var subtotalOriginal = fila.data('subtotal-original');
    var descuentoEnSoles = parseFloat($(inputElement).val()) || 0;

    if (descuentoEnSoles >= 0 && descuentoEnSoles <= subtotalOriginal) {
        actualizarTotalGeneral();
    } else {
        fila.find('.sub_total').val(subtotalOriginal.toFixed(2));
    }
}

function aplicaDescuentoEnPorcentaje(inputElement) {
    
    var fila = $(inputElement).closest('tr');

    if (!fila.data('subtotal-original')) {
        fila.data('subtotal-original', parseFloat(fila.find('.sub_total').val()) || 0);
    }

    var subtotalOriginal = fila.data('subtotal-original');
    var descuentoEnSoles = parseFloat($(inputElement).val()) || 0;

    if (descuentoEnSoles >= 0 && descuentoEnSoles <= subtotalOriginal) {
        var nuevoSubTotal = subtotalOriginal - (subtotalOriginal*descuentoEnSoles/100);

        fila.find('.sub_total').val(nuevoSubTotal.toFixed(2));

        var igvInputId = fila.find('.igv').attr('id');
        var totalInputId = fila.find('.total').attr('id');
        calcularIGV(nuevoSubTotal, igvInputId, totalInputId);

        actualizarTotalGeneral();
    } else {
        fila.find('.sub_total').val(subtotalOriginal.toFixed(2));
    }
}

$('#almacen').change(function() {
    
    var almacenElement = this;
    
    $('#tblOrdenCompraDetalle tbody tr').each(function(index, row) {
        var n = index + 1;
        actualizarSecciones(almacenElement, n);
    });
});

function actualizarSecciones(selectElement, n) {

    var id_almacen = $(selectElement).val();

    $.ajax({
        url: "/lotes/obtener_seccion_almacen/"+id_almacen,
        dataType: "json",
        success: function (result) {

            var option = "<option value=''>--Seleccionar--</option>";

            var ubicacionFisicaSeccion = $('#ubicacion_fisica_seccion' + n);
            ubicacionFisicaSeccion.html("");

            $(result).each(function (ii, oo) {
                option += "<option value='" + oo.id + "'>" + oo.codigo_seccion + "-" + oo.seccion + "</option>";
            });

            ubicacionFisicaSeccion.html(option);
        }
    });
}

var productosSeleccionados = [];

function cargarDetalle(){

    var id = $("#id").val();
    var tipo_documento = $("#tipo_documento").val();
    var decimales = (tipo_documento == "1") ? 3 : 2;
    const tbody = $('#divOrdenCompraDetalle');

    tbody.empty();
    
    $.ajax({
        url: "/orden_compra/cargar_detalle/"+id,
        type: "GET",
        success: function (result) {

            let n = 1;

            var sub_total_acumulado=0;
            var igv_total_acumulado=0;
            var total_acumulado=0;
            var descuento_total_acumulado=0;

            let marcaBase = '<option value="">--Seleccionar--</option>';
            result.marca.forEach(marca=>{
                marcaBase += `<option value="${marca.id}">${marca.denominiacion}</option>`;
            });

            let productoBase = '<option value="">--Seleccionar--</option>';
            result.producto.forEach(producto=>{
                productoBase += `<option value="${producto.id}">${producto.codigo} - ${producto.denominacion}</option>`;
            });

            let unidadBase = '<option value="">--Seleccionar--</option>';
            result.unidad_medida.forEach(unidad=>{
                unidadBase += `<option value="${unidad.codigo}">${unidad.denominacion}</option>`;
            });

            let html = "";

            result.orden_compra.forEach(orden_compra => {

                /*let marcaOptions = '<option value="">--Seleccionar--</option>';
                let productoOptions = '<option value="">--Seleccionar--</option>';
                let unidadMedidaOptions = '<option value="">--Seleccionar--</option>';*/
                let bloqueado = (orden_compra.cantidad_ingresada && orden_compra.cantidad_ingresada > 0);

                var producto_stock = result.producto_stock[orden_compra.id_producto];

                /*result.marca.forEach(marca => {
                    let selected = (marca.id == orden_compra.id_marca) ? 'selected' : '';
                    marcaOptions += `<option value="${marca.id}" ${selected}>${marca.denominiacion}</option>`;
                });

                result.producto.forEach(producto => {
                    let selected = (producto.id == orden_compra.id_producto) ? 'selected' : '';
                    productoOptions += `<option value="${producto.id}" ${selected}>${producto.codigo} - ${producto.denominacion}</option>`;
                });

                result.unidad_medida.forEach(unidad_medida => {
                    let selected = (unidad_medida.codigo == orden_compra.id_unidad_medida) ? 'selected' : '';
                    unidadMedidaOptions += `<option value="${unidad_medida.codigo}" ${selected}>${unidad_medida.denominacion}</option>`;
                });*/

                let marcaOptions = marcaBase.replace(`value="${orden_compra.id_marca}"`, `value="${orden_compra.id_marca}" selected`);

                let productoOptions = productoBase.replace(`value="${orden_compra.id_producto}"`, `value="${orden_compra.id_producto}" selected`);

                let unidadMedidaOptions = unidadBase.replace(`value="${orden_compra.id_unidad_medida}"`, `value="${orden_compra.id_unidad_medida}" selected`);

                if (orden_compra.id_producto) {
                    productosSeleccionados.push(orden_compra.id_producto);
                }

                var stock_mostrar = (tipo_documento == 1) ? producto_stock.saldos_cantidad : producto_stock.stock_comprometido;

                html +=`
                <tr>
                    <td>${n}</td>
                    <td style="width: 400px !important;display:block"><input name="id_orden_compra_detalle[]" id="id_orden_compra_detalle${n}" class="form-control form-control-sm" value="${orden_compra.id}" type="hidden"><input name="id_autorizacion_detalle[]" id="id_autorizacion_detalle${n}" class="form-control form-control-sm" value="2" type="hidden"><select name="descripcion_[]" id="descripcion_${n}" class="form-control form-control-sm select-producto" ${bloqueado ? 'disabled' : ''} onChange="cambiarDescripcion(this, ${n});verificarProductoSeleccionado(this, ${n});calcularSubTotal(this);">${productoOptions}</select><input name="descripcion[]" id="descripcion${n}" class="form-control form-control-sm" value="${orden_compra.id_producto}" type="hidden"></td>
                    
                    <td><select name="marca[]" id="marca${n}" class="form-control form-control-sm select-marca">${marcaOptions}</select></td>
                    <td><select name="unidad[]" id="unidad${n}" class="form-control form-control-sm">${unidadMedidaOptions}</select></td>
                    <td><input name="cantidad_ingreso[]" id="cantidad_ingreso${n}" class="cantidad_ingreso form-control form-control-sm" value="${orden_compra.cantidad_requerida}" type="text" ${bloqueado ? 'readonly' : ''} oninput="calcularCantidadPendiente(this);calcularSubTotal(this);calcularPrecioUnitario(this);recalcularPorcentajeDescuento(this);calcularDescuentoProducto(this);"></td>
                    <td><input name="stock_actual[]" id="stock_actual${n}" class="form-control form-control-sm" value="${stock_mostrar}" type="text" readonly="readonly"></td>
                    <td><input name="precio_unitario[]" id="precio_unitario${n}" class="precio_unitario form-control form-control-sm" value="${parseFloat(orden_compra.precio_venta || 0).toFixed(decimales)}" type="text" oninput="limitarDecimalesYCalcular(this, ${decimales})" readonly="readonly"></td>
                    <td><input name="precio_unitario_[]" id="precio_unitario_${n}" class="precio_unitario_ form-control form-control-sm" value="${parseFloat(orden_compra.precio || 0).toFixed(decimales)}" type="text" oninput="calcularPrecioUnitario(this)" readonly="readonly"></td>
                    <td><input name="valor_venta_bruto[]" id="valor_venta_bruto${n}" class="valor_venta_bruto form-control form-control-sm" value="${parseFloat(orden_compra.valor_venta_bruto || 0).toFixed(decimales)}" type="text" oninput="calcularSubTotal(this)" readonly="readonly"></td>
                    <td><input name="valor_venta[]" id="valor_venta${n}" class="valor_venta form-control form-control-sm" value="${parseFloat(orden_compra.valor_venta || 0).toFixed(decimales)}" type="text" oninput="calcularSubTotal(this)" readonly="readonly"></td>

                    <td><input name="descuento_unitario[]" id="descuento_unitario' + n + '" class="descuento_unitario form-control form-control-sm" ${bloqueado ? 'readonly' : ''} placeholder="S/ Descuento Unitario" value="${parseFloat((orden_compra.descuento ?? 0) || 0).toFixed(decimales)/orden_compra.cantidad_requerida}" type="text" oninput="calcularDescuentoProducto(this);"></td>
                    <td><div style="display: flex; align-items: center; gap: 5px;"> <button type="button" class="btn-custom" onclick="cambiarDescuento(this);calcularPrecioUnitario(this)" hidden><i class="${orden_compra.id_descuento == 2 ? 'fas fa-percentage' : 'fas fa-paint-brush'}"></i></button> <input name="descuento[]" id="descuento${n}" class="descuento form-control form-control-sm" ${bloqueado ? 'readonly' : ''} placeholder="S/ Descuento" value="${parseFloat((orden_compra.descuento ?? 0) || 0).toFixed(decimales)}" type="text" oninput="aplicaDescuentoEnSoles(this);calcularPrecioUnitario(this);recalcularPorcentajeDescuento(this)" readonly style="display: ${(!orden_compra.id_descuento || orden_compra.id_descuento == 1 || orden_compra.descuento == null || orden_compra.descuento === "") ? 'block' : 'none'};"> <input name="porcentaje[]" id="porcentaje${n}" class="porcentaje form-control form-control-sm" placeholder="% Descuento" value="${parseFloat(orden_compra.id_descuento == 2 ? (orden_compra.descuento ?? 0) : 0).toFixed(decimales)}" type="text" oninput="aplicaDescuentoEnPorcentaje(this);calcularPrecioUnitario(this);recalcularPorcentajeDescuento(this)" style="display: ${orden_compra.id_descuento == 2 ? 'block' : 'none'};"><input name="id_descuento[]" id="id_descuento${n}" type="hidden" value="${orden_compra.id_descuento ?? 1}"></div></td>
                    <td><input name="porcentaje_descuento[]" id="porcentaje_descuento${n}" class="porcentaje_descuento form-control form-control-sm" value="" type="text" oninput="" readonly="readonly"></td>

                    <td><input name="sub_total[]" id="sub_total${n}" class="sub_total form-control form-control-sm" value="${parseFloat(orden_compra.sub_total || 0).toFixed(decimales) }" type="text" readonly="readonly"></td>
                    <td><input name="igv[]" id="igv${n}" class="igv form-control form-control-sm" value="${parseFloat(orden_compra.igv || 0).toFixed(decimales)}" type="text" readonly="readonly"></td>
                    <td><input name="total[]" id="total${n}" class="total form-control form-control-sm" value="${parseFloat(orden_compra.total || 0).toFixed(decimales)}" type="text" readonly="readonly"></td>
                    <td><button type="button" class="btn btn-sm btn-clasico btn-eliminar" onclick="eliminarFila(this)"><i class="fas fa-trash" style="font-size:18px;"></i></button></td>
                </tr>
                `;
                
                let descuentoMonto = 0;

                if (parseInt(orden_compra.id_descuento || 1) === 2) {
                    let pct = parseFloat(orden_compra.descuento || 0);
                    descuentoMonto = (pct / 100) * parseFloat(orden_compra.valor_venta_bruto || 0);
                } else {
                    descuentoMonto = parseFloat(orden_compra.descuento || 0);
                }

                let cantidadVal = parseFloat(orden_compra.cantidad_requerida || 1);

                let precioVentaUnitario = parseFloat(orden_compra.precio_venta || 0);
                let baseBrutoConIGV = precioVentaUnitario * cantidadVal;

                let porcentajeRelativoAlBruto = (baseBrutoConIGV > 0) ? (descuentoMonto / baseBrutoConIGV * 100) : 0;

                $(`#porcentaje_descuento${n}`).val(porcentajeRelativoAlBruto.toFixed(decimales));

                n++;
                sub_total_acumulado += parseFloat(orden_compra.sub_total || 0);
                igv_total_acumulado += parseFloat(orden_compra.igv || 0);
                descuento_total_acumulado += parseFloat(orden_compra.descuento || 0);
                descuento_total_acumulado += parseFloat(orden_compra.porcentaje || 0);
                total_acumulado += parseFloat(orden_compra.total || 0);

            });
            
            tbody.append(html);

            setTimeout(function(){
                $('.select-producto').each(function(){
                    validarServicio(this);
                });

                $('.cantidad_ingreso').each(function(){
                    recalcularPorcentajeDescuento(this);
                });
            }, 0);
            
            $('.select-producto').select2({ width: '100%' });
            $('.select-marca').select2({ width: '100%' });

            $('#sub_total_general').val(sub_total_acumulado.toFixed(decimales) || '0.00');
            $('#igv_general').val(igv_total_acumulado.toFixed(decimales) || '0.00');
            $('#descuento_general').val(descuento_total_acumulado.toFixed(decimales) || '0.00');
            $('#total_general').val(total_acumulado.toFixed(decimales) || '0.00');
        }
    });
}

function cambiarDescripcion(select, n){
    var valor = $(select).val();
    $("#descripcion"+n).val(valor);

}

$(document).on('change', '.cantidad_ingreso', function () {
    calcularPrecioUnitario(this);
});

$(document).on('select2:select', '.select-producto', function () {
    let fila = $(this).closest('tr');

    // IMPORTANTE: recalcula después de actualizar datos del producto
    setTimeout(() => {
        calcularPrecioUnitario(fila.find('.cantidad_ingreso'));
    }, 50);
});

function limitarDecimalesYCalcular(input, decimales) {
    input.value = input.value
        .replace(/[^0-9.]/g, '')
        .replace(/(\..*?)\..*/g, '$1')
        .replace(new RegExp('(\\d+\\.\\d{0,' + decimales + '}).*'), '$1');

    calcularSubTotal(input);
    calcularPrecioUnitario_(input, decimales);
}

function recalcularPorcentajeDescuento(input) {
    const row = $(input).closest("tr");
    
    const cantidad = parseFloat(row.find(".cantidad_ingreso").val()) || 0;
    const precioUnitario = parseFloat(row.find(".precio_unitario").val()) || 0;
    const valorVentaBruto = cantidad * precioUnitario;

    const id_descuento = parseInt(row.find("input[name='id_descuento[]']").val()) || 1;
    let descuento = parseFloat(row.find(".descuento").val()) || 0;
    let porcentaje = parseFloat(row.find(".porcentaje").val()) || 0;
    let descuentoCalculado = 0;

    if (id_descuento === 2) {
        descuentoCalculado = (porcentaje / 100) * valorVentaBruto;
    } else {
        descuentoCalculado = descuento;
    }

    const porcentajeRelativo = valorVentaBruto > 0 ? (descuentoCalculado / valorVentaBruto) * 100 : 0;

    row.find(".porcentaje_descuento").val(porcentajeRelativo.toFixed(2));
}

function agregarProducto(){

    var usuarioRoles = @json(auth()->user()->getRoleNames());

    var tieneRolVendedor = usuarioRoles.includes("Vendedor FORESPAMA");

    var opcionesDescripcion = `<?php
        echo '<option value="">--Seleccionar--</option>';
        foreach ($producto as $row) {
            echo '<option value="' . htmlspecialchars($row->id, ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($row->codigo . ' - ' . $row->denominacion, ENT_QUOTES, 'UTF-8') . '</option>';
        }
    ?>`;

    var cantidad = 1;
    var newRow = "";
    for (var i = 0; i < cantidad; i++) { 
        var n = $('#tblOrdenCompraDetalle tbody tr').length + 1;
        var descripcion = '<input name="id_orden_compra_detalle[]" id="id_orden_compra_detalle${n}" class="form-control form-control-sm" value="${orden_compra.id}" type="hidden"><input name="id_autorizacion_detalle[]" id="id_autorizacion_detalle' + n + '" class="form-control form-control-sm" value="2" type="hidden"><select name="descripcion[]" id="descripcion' + n + '" class="form-control form-control-sm" ' +(!tieneRolVendedor ? 'onChange="verificarProductoSeleccionado(this, ' + n + ');validarMuestraExhibicion(this);validarServicio(this);calcularSubTotal(this);calcularPrecioUnitario(this);calcularDescuentoProducto(this);"' : 'onChange="obtenerCodInterno(this, ' + n + ');validarMuestraExhibicion(this);validarServicio(this);calcularSubTotal(this);calcularPrecioUnitario(this);calcularDescuentoProducto(this);"') + '> ' + opcionesDescripcion +' </select>';
        var descripcion_ant = '<input type="hidden" name="descripcion_ant[]" id="descripcion_ant' + n + '" class="form-control form-control-sm" />';
        //var cod_interno = '<input name="cod_interno[]" id="cod_interno' + n + '" class="form-control form-control-sm" value="" type="text">';
        var marca = '<select name="marca[]" id="marca' + n + '" class="form-control form-control-sm" onchange=""> <option value="">--Seleccionar--</option><?php foreach ($marca as $row){?><option value="<?php echo htmlspecialchars($row->id); ?>"><?php echo htmlspecialchars(addslashes($row->denominiacion ?? '')); ?></option><?php }?></select>'
        var unidad = '<select name="unidad[]" id="unidad' + n + '" class="form-control form-control-sm" onchange=""> <option value="">--Seleccionar--</option> <?php foreach ($unidad as $row) {?> <option value="<?php echo $row->codigo?>"><?php echo $row->denominacion?></option> <?php } ?> </select>';
        var cantidad_ingreso = '<input name="cantidad_ingreso[]" id="cantidad_ingreso' + n + '" class="cantidad_ingreso form-control form-control-sm" value="" type="text" oninput="calcularSubTotal(this);calcularPrecioUnitario(this);validarMuestraExhibicion(this);calcularDescuentoProducto(this)">';
        var stock_actual = '<input name="stock_actual[]" id="stock_actual' + n + '" class="form-control form-control-sm" value="" type="text" readonly>';
        var precio_unitario = '<input name="precio_unitario[]" id="precio_unitario' + n + '" class="precio_unitario form-control form-control-sm" value="" type="text" oninput="this.value = this.value.replace(/[^0-9.]/g, \'\').replace(/(\\..*?)\\..*/g, \'$1\').replace(/(\\d+\\.\\d{0,2}).*/, \'$1\'); calcularSubTotal(this);calcularPrecioUnitario(this)" readonly="readonly">';
        var precio_unitario_ = '<input name="precio_unitario_[]" id="precio_unitario_' + n + '" class="precio_unitario_ form-control form-control-sm" value="" type="text" oninput="calcularPrecioUnitario(this)" readonly="readonly">';
        var valor_venta_bruto = '<input name="valor_venta_bruto[]" id="valor_venta_bruto' + n + '" class="valor_venta_bruto form-control form-control-sm" value="" type="text" oninput="calcularSubTotal(this)" readonly="readonly">';
        var valor_venta = '<input name="valor_venta[]" id="valor_venta' + n + '" class="valor_venta form-control form-control-sm" value="" type="text" oninput="calcularSubTotal(this);recalcularPorcentajeDescuento(this)" readonly="readonly">';
        var descuento_unitario = '<div style="display: flex; align-items: center; gap: 5px;"><input name="descuento_unitario[]" id="descuento_unitario' + n + '" class="descuento_unitario form-control form-control-sm" placeholder="S/ Descuento Unitario" value="" type="text" oninput="calcularDescuentoProducto(this)"></div>';
        var descuento = '<div style="display: flex; align-items: center; gap: 5px;"><button type="button" class="btn-custom" onclick="aplicaDescuentoEnSoles(this);calcularPrecioUnitario(this);recalcularPorcentajeDescuento(this)" hidden><i class="fas fa-paint-brush"></i></button><input name="descuento[]" id="descuento' + n + '" class="descuento form-control form-control-sm" placeholder="S/ Descuento" value="" readonly type="text" oninput="aplicaDescuentoEnSoles(this);calcularPrecioUnitario(this);recalcularPorcentajeDescuento(this)"><input name="porcentaje[]" id="porcentaje' + n + '" class="porcentaje form-control form-control-sm" placeholder="% Descuento" type="text" oninput="aplicaDescuentoEnPorcentaje(this);calcularPrecioUnitario(this)" style="display: none;"> <input name="id_descuento[]" id="id_descuento${n}" type="hidden" value="1"></div>';
        var porcentaje_descuento = '<input name="porcentaje_descuento[]" id="porcentaje_descuento${n}" class="porcentaje_descuento form-control form-control-sm" value="" type="text" oninput="" readonly="readonly">'
        var sub_total = '<input name="sub_total[]" id="sub_total' + n + '" class="sub_total form-control form-control-sm" value="" type="text" readonly="readonly">';
        var igv = '<input name="igv[]" id="igv' + n + '" class="igv form-control form-control-sm" value="" type="text" readonly="readonly">';
        var total = '<input name="total[]" id="total' + n + '" class="total form-control form-control-sm" value="" type="text" readonly="readonly">';
        
        var btnEliminar = '<button type="button" class="btn btn-sm btn-clasico btn-eliminar" onclick="eliminarFila(this)"><i class="fas fa-trash" style="font-size:18px;"></i></button>';

        newRow += '<tr>';
        newRow += '<td>' + n + '</td>';
        newRow += '<td style="width: 400px!important; display:block!important">' +descripcion_ant + descripcion + '</td>';
        newRow += '<td>' + marca + '</td>';
        //newRow += '<td>' + cod_interno + '</td>';
        newRow += '<td>' + unidad + '</td>';
        newRow += '<td>' + cantidad_ingreso + '</td>';
        newRow += '<td>' + stock_actual + '</td>';
        newRow += '<td>' + precio_unitario + '</td>';
        newRow += '<td>' + precio_unitario_ + '</td>';
        newRow += '<td>' + valor_venta_bruto + '</td>';
        newRow += '<td>' + valor_venta + '</td>';
        newRow += '<td>' + descuento_unitario + '</td>';
        newRow += '<td>' + descuento + '</td>';
        newRow += '<td>' + porcentaje_descuento + '</td>';
        newRow += '<td>' + sub_total + '</td>';
        newRow += '<td>' + igv + '</td>';
        newRow += '<td>' + total + '</td>';
        newRow += '<td>' + btnEliminar + '</td>';
        newRow += '</tr>';

        $('#tblOrdenCompraDetalle tbody').append(newRow);

        $('#descripcion' + n).select2({
            width: '100%',
            dropdownParent: $('#openOverlayOpc'),
            dropdownCssClass: 'custom-select2-dropdown',
        });

        $('#marca' + n).select2({
            width: '100%',
        });

    }

    actualizarTotalGeneral();
}

function calcularDescuentoProducto(input){

    var fila = $(input).closest('tr');

    var descuento_unitario = fila.find(".descuento_unitario").val() || 0;
    var cantidad_ingreso = fila.find(".cantidad_ingreso").val() || 0;
    //var precio_unitario = fila.find(".precio_unitario_").val() || 0;

    var descuento_total = descuento_unitario * cantidad_ingreso;

    fila.find('.descuento').val(descuento_total.toFixed(2));

    aplicaDescuentoEnSoles(input);
    calcularPrecioUnitario(input);
    recalcularPorcentajeDescuento(input);

}

function cambiarDescuento(button){

    var parent = button.parentElement;

    var porcentajeInput = parent.querySelector('.porcentaje');
    var descuentoInput = parent.querySelector('.descuento');
    var idDescuentoInput = parent.querySelector('[name="id_descuento[]"]');

    if (porcentajeInput.style.display == 'none' || porcentajeInput.style.display == '') {
        porcentajeInput.style.display = 'block';
        descuentoInput.style.display = 'none';
        idDescuentoInput.value = '2';
        button.innerHTML = '<i class="fas fa-percentage"></i>';
    } else {
        porcentajeInput.style.display = 'none';
        descuentoInput.style.display = 'block';
        idDescuentoInput.value = '1';
        button.innerHTML = '<i class="fas fa-paint-brush"></i>';
    }
}

function restaurarDescuento(button) {
    var parent = button.parentElement;

    var porcentajeInput = parent.querySelector('.porcentaje');
    porcentajeInput.style.display = 'none';

    var descuentoInput = parent.querySelector('.descuento');
    descuentoInput.style.display = 'block';

    button.innerHTML = '<i class="fas fa-paint-brush"></i>';
    button.onclick = function () {
        cambiarDescuento(button);
    };
}

function verificarProductoSeleccionado(selectElement, rowIndex, valor) {
    var selectedValue = $(selectElement).val();

    if (selectedValue) {
        var selectedValueAnt = $("#descripcion_ant"+rowIndex).val();
        if(selectedValueAnt != ""){
            const index_ant = productosSeleccionados.indexOf(Number(selectedValueAnt));
            console.log(index_ant);
            productosSeleccionados.splice(index_ant, 1);
            $("#descripcion_ant"+rowIndex).val("");
        }

        if (!productosSeleccionados.includes(Number(selectedValue))) {
            productosSeleccionados.push(Number(selectedValue));
            $("#descripcion_ant"+rowIndex).val(selectedValue);

            obtenerCodInterno(selectElement, rowIndex);
            obtenerStock(selectElement, rowIndex);
        } else {
            bootbox.alert("Este producto ya ha sido seleccionado. Por favor elige otro.");
            $(selectElement).val('').trigger('change');
        }
    } else {
        
        const index = productosSeleccionados.indexOf(Number(selectedValue));
        if (index > -1) {
            productosSeleccionados.splice(index, 1);
        }
    }

    console.log(productosSeleccionados);
}

function eliminarFila(button){
    $(button).closest('tr').remove();
    actualizarTotalGeneral();
}

function limpiar(){
	$('#id').val("0");
	$('#id_tipo_documento').val("");
	$('#denominacion').val("");
	$('#img_foto').val("");
}

function fn_save_orden_compra(){
	
    var msg = "";
    var msg2 = "";

    var id = $('#id').val();
    var tipo_documento = $('#tipo_documento').val();
    var empresa_vende = $('#empresa_vende').val();
    var igv_compra = $('#igv_compra').val();
    var fecha_orden_compra = $('#fecha_orden_compra').val();
    var fecha_vencimiento = $('#fecha_vencimiento').val();
    var canal = $('#canal').val();
    var almacen_destino = $('#almacen').val();
    var observacion = $('#observacion_vendedor').val();
    var id_vendedor = $('#id_vendedor').val();
    
    if(tipo_documento==""){msg+="Ingrese el Tipo de Documento <br>";}
    if(empresa_vende==""){msg+="Ingrese la Empresa que Vende <br>";}
    if(igv_compra==""){msg+="Ingrese el IGV <br>";}

    if ($('#tblOrdenCompraDetalle tbody tr').length == 0) {
        msg += "No se ha agregado ning&uacute;n producto <br>";
    }

    if(tipo_documento == 1){
        if(almacen_destino == 10){
            if(observacion == ""){
                msg += "Debe ingresar una observacion mencionando el motivo del porque se esta enviando al almacen: VES ALMACEN PRODUCTOS NO CONFORMES"
            }
        }
    }

    if(tipo_documento == 2){
        
        if(id_vendedor==""){msg+="Seleccione el Vendedor <br>";}

        $('#tblOrdenCompraDetalle tbody tr').each(function(index, fila){
            var filaIndex = index + 1;

            var precioUnitario = parseFloat($(fila).find('.precio_unitario').val()) || 0;
            var descripcion_precio = $(fila).find('select[name="descripcion[]"] option:selected').text();

            if((precioUnitario == "0" || precioUnitario =="") && !descripcion_precio.includes('TAPACANTO')){

                var numero_orden_compra_cliente = $('#numero_orden_compra_cliente').val().toUpperCase().trim();

                if(!numero_orden_compra_cliente.includes('MUESTRA') && !numero_orden_compra_cliente.includes('EXHIBICION') && !numero_orden_compra_cliente.includes('POSVENTA') && !numero_orden_compra_cliente.includes('POSTVENTA') && !numero_orden_compra_cliente.includes('FERIA')){
                    msg += "El producto " + descripcion_precio + " no tiene precio, contactarse con la persona encargada de definir el precio <br>";
                }
            }
        });

        var id_descuento_usuario = $('#id_descuento_usuario').val();
        var descuento_num = parseFloat(id_descuento_usuario.replace('%', '')) / 100;

        $('#tblOrdenCompraDetalle tbody tr').each(function(index, fila){
            var filaIndex = index + 1;

            var valorVentaBruto = parseFloat($(fila).find('.valor_venta_bruto').val()) || 0;
            var descuentoFila   = parseFloat($(fila).find('.descuento').val()) || 0;
            var descripcion = $(fila).find('select[name="descripcion[]"] option:selected').text();

            var precio_unitario = parseFloat($(fila).find('.precio_unitario').val()) || 0;
            var cantidad_ingreso = parseFloat($(fila).find('.cantidad_ingreso').val()) || 0;

            var precio_total = precio_unitario * cantidad_ingreso;

            var descuentoPermitidoFila = precio_total * descuento_num;

            if(descuentoFila > descuentoPermitidoFila){
                msg2 += "El producto " + descripcion + " supera el m&aacute;ximo de Descuento permitido <br>";
                
                $('#id_autorizacion_detalle'+filaIndex).val(1);

                $('#id_autorizacion').val(1);

                $('#necesita_aprobacion_descuento').val(1);
                
            }
        });
    }

    if (id == 0 && tipo_documento == 2)
        
        if(fecha_vencimiento==""){msg+="Ingrese Fecha de Vencimiento <br>";}

        if(fecha_vencimiento !== "" && fecha_orden_compra !== "") {
        const fecha1 = new Date(fecha_orden_compra);
        const fecha2 = new Date(fecha_vencimiento);

        const diferenciaDias = Math.ceil((fecha2 - fecha1) / (1000 * 60 * 60 * 24));

        if (diferenciaDias < 3) {
            msg += "La Fecha de Vencimiento debe ser al menos 3 días despu&eacute;s de la Fecha de Orden de Compra <br>";
        }
        
        if(canal==""){msg+="Ingrese el Canal <br>";}
    }

    if(msg!=""){
        bootbox.alert(msg);
        return false;
    }else{

        var msgLoader = "";
        msgLoader = "Procesando, espere un momento por favor";
        var heightBrowser = $(window).width()/2;
        $('.loader').css("opacity","0.8").css("height",heightBrowser).html("<div id='Grd1_wrapper' class='dataTables_wrapper'><div id='Grd1_processing' class='dataTables_processing panel-default'>"+msgLoader+"</div></div>");
        $('.loader').show();

        $.ajax({
            url: "/orden_compra/send_orden_compra",
            type: "POST",
            data : $("#frmOrdenCompra").serialize(),
            success: function (result) {
                
                datatablenew();
                $('.loader').hide();
                if (msg2 !== "") {
                    bootbox.alert(msg2, function () {
                        bootbox.alert("Se guard&oacute; satisfactoriamente", function () {
                            if (result.id > 0) {
                                modalOrdenCompra(result.id);
                            }
                        });
                    });
                } else {
                    bootbox.alert("Se guard&oacute; satisfactoriamente", function () {
                        if (result.id > 0) {
                            modalOrdenCompra(result.id);
                        }
                    });
                }
            }
        });
    }
}

function obtenerCodigo(){

    var tipo_documento = $('#tipo_documento').val();
    
    if(tipo_documento==1){
        $('#empresa_compra').val('30').trigger('change');
        $('#empresa_vende').val('').trigger('change');
        $('#label_numero_orden_compra_matriz').hide();
        $('#input_numero_orden_compra_matriz').hide();
        $('#numero_orden_compra_matriz').val('');
    }else if(tipo_documento==2){
        $('#empresa_compra').val('').trigger('change');
        $('#empresa_vende').val('30').trigger('change');
        $('#label_numero_orden_compra_matriz').hide();
        $('#input_numero_orden_compra_matriz').hide();
        $('#numero_orden_compra_matriz').val('');
    }else if(tipo_documento==4){
        $('#label_numero_orden_compra_matriz').show();
        $('#input_numero_orden_compra_matriz').show();
    }else{
        $('#label_numero_orden_compra_matriz').hide();
        $('#input_numero_orden_compra_matriz').hide();
        $('#numero_orden_compra_matriz').val('');
    }
}

function pdf_documento(){

    var id = $('#id').val();

    var href = '/orden_compra/movimiento_pdf/'+id;
    window.open(href, '_blank');

}

function pdf_guia(){

    var id = $('#id').val();
    var tipo_movimiento = $('#tipo_movimiento').val();

    var href = '/entrada_productos/guia_electronica_pdf/'+id+'/'+2;
    window.open(href, '_blank');

}

function modal_tiendas_orden_compra(id){
	
	var id = $('#id').val();

	$.ajax({
        url: "/orden_compra/modal_tiendas_orden_compra/"+id,
        type: "GET",
        success: function (result) {  
            $("#diveditpregOpc2").html(result);
            $('#openOverlayOpc2').modal('show');
        }
	});
}

function modal_datos_pedido_orden_compra(id){
	
	var id = $('#id').val();

	$.ajax({
        url: "/orden_compra/modal_datos_pedido_orden_compra/"+id,
        type: "GET",
        success: function (result) {
            $("#diveditpregOpc3").html(result);
            $('#openOverlayOpc3').modal('show');
        }
	});
}

$('#moneda').on('change', function(){

    var descripcion = $('#moneda option:selected').text();

    $('#moneda_descripcion').val(descripcion);

});

function obtenerEntradaSalida(){

    $('#label_entrada_salida').hide();
    $('#input_entrada_salida').hide();
    var id_orden_compra = $('#id').val();
    var tipo_documento = $('#tipo_documento').val();

    $.ajax({
        url: "/orden_compra/obtener_entrada_salida/"+id_orden_compra+"/"+tipo_documento,
        type: "GET",
        success: function (result) {

            if(result.length > 0){
                var codigoDocumento = result[0].codigo;

                $('#label_entrada_salida').show();
                $('#input_entrada_salida').show();

                $('#numero_entrada_salida').val(codigoDocumento);
            }
        }
	});
}

function obtenerPrioridad(){

    $('#prioridad_label').hide();
    $('#prioridad_select').hide();
    var vendedor = $('#id_vendedor').val();

    if(vendedor==35 || vendedor==84){
        $('#prioridad_label').show();
        $('#prioridad_select').show();
    }
}

function obtenerDescuento(){

    var id_vendedor = $('#id_vendedor').val();

    $.ajax({
        url: "/orden_compra/obtener_descuento/"+id_vendedor,
        type: "GET",
        success: function (result) {

            var usuario_descuento = result[0].descuento;
            $('#id_descuento_usuario').val(usuario_descuento);

        }
	});
}

function cambiarCliente(){

    var tipo_documento_cliente = $('#tipo_documento_cliente').val();
    var canal = $('#canal').val();

    $('#label_empresa_compra').hide();
    $('#select_empresa_compra').hide();
    $('#label_persona_compra').hide();
    $('#select_persona_compra').hide();

    if(tipo_documento_cliente==1){

        if(canal==1){
            $('#label_empresa_compra').show();
            $('#select_empresa_compra').show();
            $('#label_persona_compra').show();
            $('#select_persona_compra').show();
        }else{
            $('#label_empresa_compra').hide();
            $('#select_empresa_compra').hide();
            $('#label_persona_compra').show();
            $('#select_persona_compra').show();
        }
        
    }else if(tipo_documento_cliente==5){

        $('#label_empresa_compra').show();
        $('#select_empresa_compra').show();
        $('#label_persona_compra').hide();
        $('#select_persona_compra').hide();
        
    }
}

function cambiarClienteGuardado(){

    var tipo_documento_cliente = $('#tipo_documento_cliente').val();
    //alert(tipo_documento_cliente);
    var canal = $('#canal').val();

    $('#label_empresa_compra').hide();
    $('#select_empresa_compra').hide();
    $('#label_persona_compra').hide();
    $('#select_persona_compra').hide();

    if(tipo_documento_cliente==1){

        if(canal==1){
            $('#label_empresa_compra').show();
            $('#select_empresa_compra').show();
            $('#label_persona_compra').show();
            $('#select_persona_compra').show();
        }else{
            $('#label_empresa_compra').hide();
            $('#select_empresa_compra').hide();
            $('#label_persona_compra').show();
            $('#select_persona_compra').show();
        }
        
    }else if(tipo_documento_cliente==5){

        $('#label_empresa_compra').show();
        $('#select_empresa_compra').show();
        $('#label_persona_compra').hide();
        $('#select_persona_compra').hide();
        
    }
}

function obtenerStock(selectElement, n){

    var id_producto = $(selectElement).val();
    var unidad_origen = $('#unidad_origen').val();
    var almacen = "";
    var tipo_documento = $('#tipo_documento').val();
    
    if(unidad_origen==1){
        almacen = $('#almacen_salida').val();
    }else if(unidad_origen==2){
        almacen = $('#almacen').val();
    }else if(unidad_origen==3){
        almacen = $('#almacen_salida').val();
    }else if(unidad_origen==4){
        almacen = $('#almacen_salida').val();
    }

    $.ajax({
        url: "/productos/obtener_stock_producto/"+almacen+"/"+id_producto,
        dataType: "json",
        success: function(result){

            var producto_stock = result.producto_stock[id_producto];
            
            if(tipo_documento == 1){
                $('#stock_actual' + n).val(producto_stock.saldos_cantidad);
            }else{
                $('#stock_actual' + n).val(producto_stock.stock_comprometido);
            }
        }
    });
}

function obtenerFechaVencimiento(){

    var tipo_documento = $('#tipo_documento').val();

    if(tipo_documento == 2){
        $('#label_fecha_vencimiento').show();
        $('#input_fecha_vencimiento').show();
    } else {
        $('#label_fecha_vencimiento').hide();
        $('#input_fecha_vencimiento').hide();
        $('#fecha_vencimiento').val('');
    }
}

function obtenerImportacion(){

    var tipo_documento = $('#tipo_documento').val();

    if(tipo_documento == 1){
        $('#label_importacion').show();
    }else{
        $('#label_importacion').hide();
    }
}

function obtenerOrdenCompraMatriz(){

    var numero_orden_compra_matriz = $('#numero_orden_compra_matriz').val();

    $.ajax({
        url: "/orden_compra/obtener_orden_compra_matriz/"+numero_orden_compra_matriz,
        dataType: "json",
        success: function(result){
            
            if (result.length > 0) {
                var orden_compra_matriz = result[0];

                $('#tipo_documento_cliente').val(orden_compra_matriz.id_tipo_cliente).trigger('change');
                $('#empresa_compra').val(orden_compra_matriz.id_empresa_compra).trigger('change');
                $('#empresa_vende').val(orden_compra_matriz.id_empresa_vende).trigger('change');
                $('#persona_compra').val(orden_compra_matriz.id_persona).trigger('change');
                $('#unidad_origen').val(orden_compra_matriz.id_unidad_origen).trigger('change');
                $('#almacen_salida').val(orden_compra_matriz.id_almacen_salida);
                $('#almacen').val(orden_compra_matriz.id_almacen_destino);
                $('#igv_compra').val(orden_compra_matriz.igv_compra);
                $('#id_vendedor').val(orden_compra_matriz.id_vendedor);
                $('#numero_orden_compra_cliente').val(orden_compra_matriz.numero_orden_compra_cliente);
                $('#canal').val(orden_compra_matriz.id_canal);
            } else {
                bootbox.alert('No se encontró la orden de compra matriz');
            }
        }
    });
}

function obtenerCanal(){

    var tipo_documento = $('#tipo_documento').val();

    if(tipo_documento == 2 || tipo_documento == 4){
        $('#label_canal').show();
        $('#select_canal').show();
    } else {
        $('#label_canal').hide();
        $('#select_canal').hide();
        $('#canal').val('');
    }
}

function obtenerBeneficiario(){

    var canal = $('#canal').val();
    
    if(canal == 1){
        //alert("ok");
        $('#tipo_documento_cliente').val(1);
        cambiarCliente();
        $('#label_empresa_compra').show();
        $('#select_empresa_compra').show();
        //alert("ok");
    }else {
        $('#tipo_documento_cliente').val(5);
        cambiarCliente();
    }
}

function obtenerBeneficiarioGuardado(){

    var canal = $('#canal').val();
    var tipo_documento_cliente = $('#tipo_documento_cliente').val();
    //alert(tipo_documento_cliente);
    if(canal == 1){
        if(tipo_documento_cliente==1){
            $('#tipo_documento_cliente').val(1);
            cambiarClienteGuardado();
            $('#label_empresa_compra').show();
            $('#select_empresa_compra').show();
        }else{
            $('#tipo_documento_cliente').val(5);
            cambiarClienteGuardado();
            $('#label_empresa_compra').show();
            $('#select_empresa_compra').show();
        }
    }else {
        $('#tipo_documento_cliente').val(5);
        cambiarClienteGuardado();
    }
}

function validarMuestraExhibicion(input){

    const row = $(input).closest("tr");

    var numero_orden_compra_cliente = $('#numero_orden_compra_cliente').val().toUpperCase().trim();

    if(numero_orden_compra_cliente.includes('MUESTRA') || numero_orden_compra_cliente.includes('EXHIBICION') || numero_orden_compra_cliente.includes('POSVENTA') || numero_orden_compra_cliente.includes('POSTVENTA') || numero_orden_compra_cliente.includes('FERIA')){

        //alert("ok");
        row.find(".precio_unitario").val(0);
        row.find(".precio_unitario_").val(0);
        row.find(".valor_venta_bruto").val("0");
        row.find(".valor_venta").val("0");
        row.find(".descuento").val("0");
        row.find(".sub_total").val("0");
        row.find(".igv").val("0");
        row.find(".total").val("0");

        $('#sub_total_general').val("0");
        $('#igv_general').val("0");
        $('#descuento_general').val("0");
        $('#total_general').val("0");

    }
}

function validarServicio(input){

    const row = $(input).closest("tr");

    var numero_orden_compra_cliente = $('#numero_orden_compra_cliente').val().toUpperCase().trim();
    var descripcion_completo = $(input).find('option:selected').text().trim().toUpperCase();

    if (descripcion_completo.startsWith('SERV')) {
        row.find('.precio_unitario').attr('readonly',false);
    }else{
        row.find('.precio_unitario').attr('readonly',true);
    }
}

function enviar_pedido($id_proceso){
	
    $('#id_proceso').val($id_proceso);

    var msgLoader = "";
    msgLoader = "Procesando, espere un momento por favor";
    var heightBrowser = $(window).width()/2;
    $('.loader').css("opacity","0.8").css("height",heightBrowser).html("<div id='Grd1_wrapper' class='dataTables_wrapper'><div id='Grd1_processing' class='dataTables_processing panel-default'>"+msgLoader+"</div></div>");
    $('.loader').show();

    $.ajax({
        url: "/orden_compra/send_pedido_orden_compra",
        type: "POST",
        data : $("#frmOrdenCompra").serialize(),
        success: function (result) {
            datatablenew();
            $('.loader').hide();
            bootbox.alert("Se envi&oacute; satisfactoriamente", function () {
                if (result.id > 0) {
                    modalOrdenCompra(result.id);
                }
            });
        }
    });
}

function aprobar_pago($id_proceso){
	
    $('#id_proceso').val($id_proceso);

    var msgLoader = "";
    msgLoader = "Procesando, espere un momento por favor";
    var heightBrowser = $(window).width()/2;
    $('.loader').css("opacity","0.8").css("height",heightBrowser).html("<div id='Grd1_wrapper' class='dataTables_wrapper'><div id='Grd1_processing' class='dataTables_processing panel-default'>"+msgLoader+"</div></div>");
    $('.loader').show();

    $.ajax({
        url: "/orden_compra/send_pedido_orden_compra",
        type: "POST",
        data : $("#frmOrdenCompra").serialize(),
        success: function (result) {
            datatablenew();
            $('.loader').hide();
            bootbox.alert("Se envi&oacute; satisfactoriamente", function () {
                if (result.id > 0) {
                    modalOrdenCompra(result.id);
                }
            });
        }
    });
}

function denegar_pago($id_proceso){
	
    $('#id_proceso').val($id_proceso);

    var msgLoader = "";
    msgLoader = "Procesando, espere un momento por favor";
    var heightBrowser = $(window).width()/2;
    $('.loader').css("opacity","0.8").css("height",heightBrowser).html("<div id='Grd1_wrapper' class='dataTables_wrapper'><div id='Grd1_processing' class='dataTables_processing panel-default'>"+msgLoader+"</div></div>");
    $('.loader').show();

    $.ajax({
        url: "/orden_compra/send_denegar_pago_orden_compra",
        type: "POST",
        data : $("#frmOrdenCompra").serialize(),
        success: function (result) {
            datatablenew();
            $('.loader').hide();
            bootbox.alert("Se devolvi&oacute; el pedido al vendedor", function () {
                if (result.id > 0) {
                    modalOrdenCompra(result.id);
                }
            });
        }
    });
}

function DescargarArchivosExcelIndividual(){
	
	var id = $('#id').val();

	if (id == "")id = 0;
	
	location.href = '/orden_compra/exportar_listar_orden_compra_individual/'+id;
}

function duplicar_pedido(){

    var id = $('#id').val();

    var msgLoader = "";
    msgLoader = "Procesando, espere un momento por favor";
    var heightBrowser = $(window).width()/2;
    $('.loader').css("opacity","0.8").css("height",heightBrowser).html("<div id='Grd1_wrapper' class='dataTables_wrapper'><div id='Grd1_processing' class='dataTables_processing panel-default'>"+msgLoader+"</div></div>");
    $('.loader').show();

    $.ajax({
        url: "/orden_compra/send_duplicar_orden_compra",
        type: "POST",
        data : $("#frmOrdenCompra").serialize(),
        success: function (result) {
            datatablenew();
            $('.loader').hide();
            bootbox.alert("Se duplico el pedido satisfactoriamente");
        }
    });
}

function modal_cerrar_pedido(id){
	
	var id_orden_compra = $('#id').val();

	$.ajax({
        url: "/orden_compra/modal_cerrar_pedido/"+id_orden_compra,
        type: "GET",
        success: function (result) {
            $("#diveditpregOpc4").html(result);
            $('#openOverlayOpc4').modal('show');
        }
	});
}

function gestionar_transferencia($resultado){

    $('#resultado_transferencia').val($resultado);
	
    var msgLoader = "";
    msgLoader = "Procesando, espere un momento por favor";
    var heightBrowser = $(window).width()/2;
    $('.loader').css("opacity","0.8").css("height",heightBrowser).html("<div id='Grd1_wrapper' class='dataTables_wrapper'><div id='Grd1_processing' class='dataTables_processing panel-default'>"+msgLoader+"</div></div>");
    $('.loader').show();

    $.ajax({
        url: "/orden_compra/aprobar_transferencia_orden_compra",
        type: "POST",
        data : $("#frmOrdenCompra").serialize(),
        success: function (result) {
            datatablenew();
            $('.loader').hide();
            bootbox.alert("Se envi&oacute; satisfactoriamente");
        }
    });
}

</script>

<body class="hold-transition skin-blue sidebar-mini">
    
    <div>
		<!--
        <section class="content-header">
          <h1>
            <small style="font-size: 20px">Programados del Medicos del dia <?php //echo $fecha_atencion?></small>
          </h1>
        </section>
		-->
		<div class="justify-content-center">

            <div class="card">
                <!--<div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <img width="200px" height="80px" style="top:-30px" src="/img/logo_forestalpama.jpg">
                    </div>
                </div>-->
                <div style="text-align: center; font-size:16px; margin-top: 20px">
                    <b>Orden de Compra y Venta</b>
                </div>
                
                <div class="card-body">
                <form method="post" action="#" id="frmOrdenCompra" name="frmOrdenCompra">

                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top:5px;padding-bottom:20px">
                    
                    <input type="hidden" name="_token" id="_token" value="{{ csrf_token() }}">
                    <input type="hidden" name="id" id="id" value="<?php echo $id?>">
                    <input type="hidden" name="id_descuento_usuario" id="id_descuento_usuario" value="<?php echo $id_descuento_usuario?>">
                    <input type="hidden" name="id_autorizacion" id="id_autorizacion" value="<?php echo $id_autorizacion?>">
                    <input type="hidden" name="id_proceso" id="id_proceso" value="1">
                    <input type="hidden" name="resultado_transferencia" id="resultado_transferencia" value="">
                    <!--<input type="hidden" name="necesita_aprobacion_descuento" id="necesita_aprobacion_descuento" value="0">-->
                    
                    <div class="row" style="padding-left:10px">
                        <div class="col-lg-11">
                            <div class="row">
                                <div class="col-lg-2">
                                    Tipo Documento
                                </div>
                                <div class="col-lg-2">
                                    <select name="tipo_documento" id="tipo_documento" class="form-control form-control-sm" onchange="obtenerCodigo(); obtenerFechaVencimiento(); obtenerCanal(); obtenerImportacion()">
                                        <option value="">--Seleccionar--</option>
                                        <?php
                                        foreach ($tipo_documento as $row){?>
                                            <option value="<?php echo $row->codigo ?>" <?php if($row->codigo==$orden_compra->id_tipo_documento)echo "selected='selected'"?>><?php echo $row->denominacion ?></option>
                                            <?php 
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div id="label_numero_orden_compra_matriz" class="col-lg-2" @if($orden_compra->id_tipo_documento != 4) style="display:none;" @endif>
                                    N&uacute;mero Orden Compra Matriz
                                </div>
                                <div id="input_numero_orden_compra_matriz" class="col-lg-2" @if($orden_compra->id_tipo_documento != 4) style="display:none;" @endif>
                                    <input id="numero_orden_compra_matriz" name="numero_orden_compra_matriz" on class="form-control form-control-sm"  value="" type="text" onchange="obtenerOrdenCompraMatriz()">
                                </div>
                                <div class="col-lg-2" id="label_canal">
                                    Canal
                                </div>
                                <div class="col-lg-2" id="select_canal">
                                    <select name="canal" id="canal" class="form-control form-control-sm" onchange="obtenerBeneficiario()">
                                        <option value="">--Seleccionar--</option>
                                        <?php
                                        foreach ($canal as $row){?>
                                            <option value="<?php echo $row->codigo ?>" <?php if($row->codigo==$orden_compra->id_canal)echo "selected='selected'"?>><?php echo $row->denominacion ?></option>
                                            <?php 
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-lg-2">
                                    N&uacute;mero Orden Compra
                                </div>
                                <div class="col-lg-2">
                                    <input id="numero_orden_compra" name="numero_orden_compra" on class="form-control form-control-sm"  value="<?php if($id>0){echo $orden_compra->numero_orden_compra;}?>" type="text" readonly ="readonly">
                                </div>
                                <div class="col-lg-2">
                                    Empresa Vende
                                </div>
                                <div class="col-lg-2">
                                    <select name="empresa_vende" id="empresa_vende" class="form-control form-control-sm" onchange="">
                                        <option value="">--Seleccionar--</option>
                                        <?php
                                        foreach ($proveedor as $row){?>
                                            <option value="<?php echo $row->id ?>" <?php if($row->id==$orden_compra->id_empresa_vende)echo "selected='selected'"?>><?php echo $row->razon_social ?></option>
                                            <?php 
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-lg-2">
                                    Tipo Documento Cliente
                                </div>
                                <div class="col-lg-2">
                                    <select name="tipo_documento_cliente" id="tipo_documento_cliente" class="form-control form-control-sm" onchange="cambiarCliente()">
                                        <option value="">--Seleccionar--</option>
                                        <?php
                                        foreach ($tipo_documento_cliente as $row){?>
                                            <option value="<?php echo $row->codigo ?>" <?php if($row->codigo==$orden_compra->id_tipo_cliente)echo "selected='selected'"?>><?php echo $row->denominacion ?></option>
                                            <?php 
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-lg-2" id="label_persona_compra">
                                    Persona Compra
                                </div>
                                <div class="col-lg-2" id="select_persona_compra">
                                    <select name="persona_compra" id="persona_compra" class="form-control form-control-sm" onchange="">
                                        <option value="">--Seleccionar--</option>
                                        <?php
                                        foreach ($persona as $row){?>
                                            <option value="<?php echo $row->id ?>" <?php if($row->id==$orden_compra->id_persona)echo "selected='selected'"?>><?php echo $row->nombres .' '. $row->apellido_paterno .' '. $row->apellido_materno  ?></option>
                                            <?php 
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-lg-2" id="label_empresa_compra">
                                    Empresa Compra
                                </div>
                                <div class="col-lg-2" id="select_empresa_compra">
                                    <select name="empresa_compra" id="empresa_compra" class="form-control form-control-sm" onchange="">
                                        <option value="">--Seleccionar--</option>
                                        <?php
                                        foreach ($proveedor as $row){?>
                                            <option value="<?php echo $row->id ?>" <?php if($row->id==$orden_compra->id_empresa_compra)echo "selected='selected'"?>><?php echo $row->razon_social ?></option>
                                            <?php 
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-lg-2">
                                    Fecha Orden Compra
                                </div>
                                <div class="col-lg-2">
                                    <input id="fecha_orden_compra_" name="fecha_orden_compra_" on class="form-control form-control-sm"  value="<?php echo isset($orden_compra) && $orden_compra->fecha_orden_compra ? $orden_compra->fecha_orden_compra : date('Y-m-d'); ?>" type="text" disabled>
                                    <input id="fecha_orden_compra" name="fecha_orden_compra" on class="form-control form-control-sm"  value="<?php echo date('Y-m-d'); ?>" type="hidden">
                                </div>
                                <div id="label_fecha_vencimiento" class="col-lg-2" @if($orden_compra->id_tipo_documento != 2) style="display:none;" @endif>
                                    Fecha Vencimiento
                                </div>
                                <div id="input_fecha_vencimiento" class="col-lg-2" @if($orden_compra->id_tipo_documento != 2) style="display:none;" @endif>
                                    <input id="fecha_vencimiento" name="fecha_vencimiento" class="form-control form-control-sm" type="text" value="{{ $orden_compra->fecha_vencimiento ?? '' }}" placeholder="YYYY-MM-DD">
                                </div>
                                <div class="col-lg-2">
                                    N&uacute;mero Orden Compra Cliente
                                </div>
                                <div class="col-lg-2">
                                    <input id="numero_orden_compra_cliente" name="numero_orden_compra_cliente" on class="form-control form-control-sm"  value="<?php echo $orden_compra->numero_orden_compra_cliente;?>" type="text">
                                </div>
                                <div class="col-lg-2">
                                    Unidad Origen
                                </div>
                                <?php
                                /*if($orden_compra->id_empresa_compra==30 && $orden_compra->id_empresa_vende==30){
                                    $origen=3;
                                }else if($orden_compra->id_empresa_compra==30){
                                    $origen=2;
                                }else if($orden_compra->id_empresa_vende==30){
                                    $origen=1;
                                }else{
                                    $origen=null;
                                }*/
                                ?>
                                <div class="col-lg-2">
                                    <select name="unidad_origen" id="unidad_origen" class="form-control form-control-sm" onchange="cambiarOrigen()">
                                        <option value="">--Seleccionar--</option>
                                        <?php
                                        foreach ($unidad_origen as $row){?>
                                            <option value="<?php echo $row->codigo ?>" <?php if($row->codigo==$orden_compra->id_unidad_origen)echo "selected='selected'"?>><?php echo $row->denominacion ?></option>
                                            <?php 
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-lg-2" id="almacen_salida_" style="color:green; font-weight:bold">
                                    Almacen Origen
                                </div>
                                <div class="col-lg-2" id="almacen_salida_select">
                                    <select name="almacen_salida" id="almacen_salida" class="form-control form-control-sm" onchange="//actualizarSecciones(this)">
                                        <option value="">--Seleccionar--</option>
                                        <?php 
                                        foreach ($almacen as $row){?>
                                            <option value="<?php echo $row->id ?>" <?php if($row->id==$orden_compra->id_almacen_salida)echo "selected='selected'"?>><?php echo $row->denominacion ?></option>
                                            <?php 
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-lg-2" id="almacen_" style="color:red; font-weight:bold">
                                    Almacen Destino
                                </div>
                                <div class="col-lg-2" id="almacen_select">
                                    <select name="almacen" id="almacen" class="form-control form-control-sm" onchange="//actualizarSecciones(this)">
                                        <option value="">--Seleccionar--</option>
                                        <?php
                                        foreach ($almacen as $row){?>
                                            <option value="<?php echo $row->id ?>" <?php if($row->id==$orden_compra->id_almacen_destino)echo "selected='selected'"?>><?php echo $row->denominacion ?></option>
                                            <?php 
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-lg-2">
                                    Aplica IGV
                                </div>
                                <div class="col-lg-2">
                                    <select name="igv_compra" id="igv_compra" class="form-control form-control-sm" onchange="">
                                        <option value="">--Seleccionar--</option>
                                        <?php
                                        foreach ($igv_compra as $row){?>
                                            <option value="<?php echo $row->codigo ?>" <?php if($row->codigo==$orden_compra->igv_compra)echo "selected='selected'"?>><?php echo $row->denominacion ?></option>
                                            <?php 
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-lg-2">
                                    Moneda
                                </div>
                                <div class="col-lg-2">
                                    <select name="moneda" id="moneda" class="form-control form-control-sm" onchange="">
                                        <option value="">--Seleccionar--</option>
                                        <?php
                                        foreach ($moneda as $row){?>
                                            <option value="<?php echo $row->codigo; ?>" <?php echo ($id > 0 && $row->codigo == $orden_compra->id_moneda) ? "selected='selected'" : (($row->codigo == 1) ? "selected='selected'" : ""); ?>><?php echo $row->denominacion ?></option>
                                            <?php 
                                        }
                                        ?>
                                    </select>
                                    <input name="moneda_descripcion" id="moneda_descripcion" type="hidden">
                                </div>
                                <div class="col-lg-2" id="label_entrada_salida">
                                    N&uacute;mero Entrada/Salida
                                </div>
                                <div class="col-lg-2" id="input_entrada_salida">
                                    <input id="numero_entrada_salida" name="numero_entrada_salida" style="color:red; font-weight:bold" on class="form-control form-control-sm"  value="<?php echo $orden_compra->numero_orden_compra_cliente;?>" type="text" readonly="readonly">
                                </div>
                                <div class="col-lg-2">
                                    Vendedor
                                </div>
                                <div class="col-lg-2">
                                    <select name="id_vendedor" id="id_vendedor" class="form-control form-control-sm" onchange="obtenerPrioridad(); obtenerDescuento()">
                                        <option value="">--Seleccionar--</option>
                                        <?php
                                        foreach ($vendedor as $row){?>
                                            <option value="<?php echo $row->id; ?>"<?php if($row->id==$orden_compra->id_vendedor)echo "selected='selected'"?>><?php echo $row->name ?></option>
                                            <?php 
                                        }
                                        ?>
                                    </select>
                                    <!--<input name="moneda_descripcion" id="moneda_descripcion" type="hidden">-->
                                </div>
                                <div class="col-lg-2" id="prioridad_label">
                                    Prioridad
                                </div>
                                <div class="col-lg-2" id="prioridad_select">
                                    <select name="prioridad" id="prioridad" class="form-control form-control-sm" onchange="">
                                        <option value="">--Seleccionar--</option>
                                        <?php
                                        foreach ($prioridad as $row){?>
                                            <option value="<?php echo $row->codigo; ?>"<?php if($row->codigo==$orden_compra->id_prioridad)echo "selected='selected'"?>><?php echo $row->denominacion ?></option>
                                            <?php 
                                        }
                                        ?>
                                    </select>
                                    <input name="moneda_descripcion" id="moneda_descripcion" type="hidden">
                                </div>
                                <div class="col-lg-2" id="label_entrada_salida">
                                    Observaci&oacute;n
                                </div>
                                <div class="col-lg-2" id="input_entrada_salida">
                                    <textarea id="observacion_vendedor" name="observacion_vendedor" class="form-control form-control-sm"><?php echo $orden_compra->observacion_vendedor?></textarea>
                                </div>
                            </div>
                            <div class="row" id="label_importacion">
                                <div class="col-lg-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="importacion" value="1" id="cliente" <?php if($orden_compra->importacion == 1) echo 'checked'; ?>>
                                        <label class="form-check-label" for="importacion">Importaci&oacute;n</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-1" style="padding:0px">
                            <?php 
                                if($id>0 && $orden_compra->cerrado == 1 ){
                                    if($orden_compra->tienda_asignada==0){
                            ?>
                            <button style="font-size:12px;margin-bottom:10px" type="button" class="btn btn-sm btn-clasico-blanco btn-agregar" data-toggle="modal" onclick="modal_tiendas_orden_compra()" >
                                <i class="fas fa-plus-circle" style="font-size:18px;"></i><i class="fas fa-store" style="font-size:18px;"></i> Tiendas
                            </button>
                            <?php 
                                    }else{
                            ?>
                            <button style="font-size:12px;margin-bottom:10px" type="button" class="btn btn-sm btn-clasico-blanco btn-buscar" data-toggle="modal" onclick="modal_tiendas_orden_compra()">
                                <i class="fa fa-edit" style="font-size:18px;"></i><i class="fas fa-store" style="font-size:18px;"></i> Tiendas
                            </button>
                            <?php
                                    }
                            ?>
                            <button style="font-size:12px;margin-bottom:10px" type="button" class="btn btn-sm btn-clasico-blanco btn-agregar" data-toggle="modal" onclick="modal_datos_pedido_orden_compra()">
                                <i class="fas fa-plus-circle" style="font-size:18px;"></i><i class="fas fa-file" style="font-size:18px;"></i> Datos Pedido
                            </button>
                            
                            <?php if($id_proceso == 1 && $id_proceso == $id_persona_proceso){?>
                                <button style="font-size:12px;margin-bottom:10px" type="button" class="btn btn-sm btn-clasico-blanco btn-enviar" data-toggle="modal" onclick="enviar_pedido(1)">
                                    <i class="fas fa-paper-plane" style="font-size:18px;"></i> Enviar Pedido
                                </button>
                            <?php }?>
                            <?php if($id_proceso == 3 && $id_proceso == $id_persona_proceso){?>
                                <button style="font-size:12px;margin-bottom:10px" type="button" class="btn btn-sm btn-clasico-negro btn-devolver" data-toggle="modal" onclick="denegar_pago(3)">
                                    <i class="fas fa-undo" style="font-size:18px;"></i> Devolver pedido
                                </button>
                                <button style="font-size:12px;" type="button" class="btn btn-sm btn-clasico-blanco btn-aprobar" data-toggle="modal" onclick="aprobar_pago(3)">
                                    <i class="fas fa-check-circle" style="font-size:18px;"></i> Aprobar Pago
                                </button>
                            <?php }?>

                            @hasanyrole('Administrator|Aprobar transferencia no conformes')
                            <?php if($orden_compra->id_tipo_documento == 1 && $orden_compra->id_almacen_destino == 10 && $orden_compra->estado_pago_comision == 1){?>
                            <button style="font-size:12px;margin-bottom:10px" type="button" class="btn btn-sm btn-clasico-negro btn-devolver" data-toggle="modal" onclick="gestionar_transferencia(3)">
                                <i class="fas fa-undo" style="font-size:18px;"></i> Rechazar
                            </button>
                            <button style="font-size:12px;" type="button" class="btn btn-sm btn-clasico-blanco btn-aprobar" data-toggle="modal" onclick="gestionar_transferencia(2)">
                                <i class="fas fa-check-circle" style="font-size:18px;"></i> Aprobar
                            </button>
                            <?php }?>
                            @endhasanyrole
                            
                            <!--<button style="font-size:12px;margin-left:10px; margin-right:10px" type="button" class="btn btn-sm btn-warning" data-toggle="modal" onclick="pdf_guia()" ><i class="fa fa-edit"></i>Imprimir Gu&iacute;a Remisi&oacute;n Electronica</button>-->
                            <!--<a href="javascript:void(0)" onClick="fn_pdf_documento()" class="btn btn-sm btn-primary" style="margin-right:100px">Imprimir</a>-->
                            <?php 
                                }
                            ?>
                        </div>
                    </div>
                        <div style="margin-top:15px;" class="form-group">
                            <div class="col-sm-12 controls">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="btn-group btn-group-sm" role="group" aria-label="Log Viewer Actions">
                                    <?php if($id_user==$orden_compra->id_usuario_inserta && $orden_compra->cerrado == 1 ){?>
                                        <!--<a href="javascript:void(0)" onClick="agregarProducto()" class="btn btn-sm btn-success">Agregar</a>-->
                                        <button type="button" class="btn btn-sm btn-clasico-blanco btn-agregar" data-toggle="modal" onclick="agregarProducto()">
                                            <i class="fas fa-plus-circle" style="font-size:18px;"></i> Agregar Producto
                                        </button>
                                    <?php }?>
                                    <?php if($id==0){?>
                                        <!--<a href="javascript:void(0)" onClick="agregarProducto()" class="btn btn-sm btn-success">Agregar</a>-->
                                        <button type="button" class="btn btn-sm btn-clasico-blanco btn-agregar" data-toggle="modal" onclick="agregarProducto()">
                                            <i class="fas fa-plus-circle" style="font-size:18px;"></i> Agregar Producto
                                        </button>
                                    <?php }?>
                                    </div>
                                        <div class="flex-fill text-center" style="color: red; font-weight: bold;">
                                            <?php if($id_proceso){?>
                                                Etapa: <?php echo $proceso ?>
                                            <?php }?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body" style="padding-right: 0px !important; padding-left: 0px !important;">
                            <div class="table-responsive" style="overflow-y: auto; max-height: 350px;">
                                <table id="tblOrdenCompraDetalle" class="table table-hover table-sm">
                                    <thead>
                                    <tr style="font-size:12px">
                                        <th>#</th>
                                        <th>Descripci&oacute;n</th>
                                        <th>Marca</th>
                                        <!--<th>COD. INT.</th>-->
                                        <th>Unidad</th>
                                        <th>Cantidad</th>
                                        <th>Stock Disponible</th>
                                        <th>Precio Venta</th>
                                        <th>Valor Unitario</th>
                                        <th>Valor Venta Bruto</th>
                                        <th>Valor Venta</th>
                                        <th>Descuento Unitario</th>
                                        <th>Valor Descuento</th>
                                        <th>Porcentaje Descuento</th>
                                        <th>Sub Total</th>
                                        <th>IGV</th>
                                        <th>Total</th>
                                    </tr>
                                    </thead>
                                    <tbody id="divOrdenCompraDetalle" style="font-size:14px">
                                    </tbody>
                                </table>
                            </div>
                            <table style="background-color:white !important;border-collapse:collapse;border-spacing:1px; width: 100%; margin: 0 auto; font-size:12px">
                                <tbody>
                                    <tr>
                                        <td class="td" style ="text-align: left; width: 5%; font-size:13px"><b>Sub-Total:</b></td>
                                        <td id="subTotalGeneral" class="td" style="text-align: left; width: 10%; font-size:13px">
                                            <input type="text" name="sub_total_general" id="sub_total_general" class="form-control" value="0.00" readonly style="border: none; background: transparent; text-align: left; pointer-events: none;">
                                        </td>
                                        <td class="td" style ="text-align: left; width: 10%; font-size:13px"></td>
                                        <td class="td" style ="text-align: left; width: 5%; font-size:13px"><b>IGV Total:</b></td>
                                        <td id="igvGeneral" class="td" style="text-align: left; width: 10%; font-size:13px">
                                            <input type="text" name="igv_general" id="igv_general" class="form-control" value="0.00" readonly style="border: none; background: transparent; text-align: left; pointer-events: none;">
                                        </td>
                                        <td class="td" style ="text-align: left; width: 10%; font-size:13px"></td>
                                        <td class="td" style ="text-align: left; width: 5%; font-size:13px"><b>Descuento Total:</b></td>
                                        <td id="descuentoGeneral" class="td" style="text-align: left; width: 5%; font-size:13px">
                                            <input type="text" name="descuento_general" id="descuento_general" class="form-control" value="0.00" readonly style="border: none; background: transparent; text-align: left; pointer-events: none;">
                                        </td>
                                        <td class="td" style ="text-align: left; width: 10%; font-size:13px"></td>
                                        <td class="td" style ="text-align: left; width: 5%; font-size:13px"><b>Total:</b></td>
                                        <td id="totalGeneral" class="td" style="text-align: left; width: 10%; font-size:13px">
                                            <input type="text" name="total_general" id="total_general" class="form-control" value="0.00" readonly style="border: none; background: transparent; text-align: left; pointer-events: none;">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <div style="margin-top:15px" class="form-group">
                                <div class="col-sm-12 controls">
                                    <div class="btn-group btn-group-sm float-right" role="group" aria-label="Log Viewer Actions">
                                        
                                        <?php if($id>0 && $orden_compra->id_tipo_documento == 2){ ?>
                                            @hasanyrole('Administrator|Encargado Cerrar OC')
                                            <button style="font-size:12px;margin-left:10px; margin-right:10px" type="button" class="btn btn-sm btn-buscar" data-toggle="modal" onclick="modal_cerrar_pedido()">Cerrar Pedido</button>
                                            @endhasanyrole
                                            <button type="button" class="btn btn-sm btn-clasico btn-buscar" style="margin-left:10px;" data-toggle="modal" onclick="duplicar_pedido()" >
                                                <i class="fas fa-copy" style="font-size:18px;"></i>Duplicar Pedido
                                            </button>

                                        <?php }?>

                                        <?php if($id>0){ ?>

                                            <button id="btnDescargarIndividual" type="button" class="btn btn-sm btn-secondary pull-rigth icono-botones2" style="margin-left:10px;">
                                                <i class="fas fa-download" style="font-size:18px;"></i> Excel
                                            </button>

                                        <?php }?>

                                        <?php 
                                            if($id>0 && $orden_compra->cerrado == 1 ){
                                        ?>
                                        <button style="font-size:12px;margin-left:10px" type="button" class="btn btn-sm btn-clasico btn-enviar" data-toggle="modal" onclick="pdf_documento()" >
                                            <i class="far fa-file-pdf" style="font-size:18px;"></i> Imprimir
                                        </button>
                                        <?php 
                                            }else{
                                        ?>
                                            <button style="font-size:12px;margin-left:10px" type="button" class="btn btn-sm btn-clasico btn-enviar" data-toggle="modal" onclick="pdf_documento()" >
                                                <i class="far fa-file-pdf" style="font-size:18px;"></i>Imprimir
                                            </button>
                                        <?php 
                                            }
                                        ?>
                                        <?php 
                                            /*if($id>0){
                                                if($orden_compra->id_empresa_compra==23){
                                        ?>
                                        <button style="font-size:12px;margin-left:40px;" type="button" class="btn btn-sm btn-light" data-toggle="modal" onclick="generarLPN()" >Generar LPN</button>
                                        <?php 
                                                }
                                            }*/
                                        ?>
                                        <?php if(($id_user==$orden_compra->id_usuario_inserta|| in_array($orden_compra->id_usuario_inserta, $id_vendedores)) && $orden_compra->cerrado == 1 && $id_proceso == 1 && $orden_compra->id_tipo_documento != 1){?>
                                            <!--<a href="javascript:void(0)" onClick="fn_save_orden_compra()" class="btn btn-sm btn-success" style="margin-left:10px"></a>-->
                                            
                                            <button type="button" style="font-size:12px;margin-left:10px" class="btn btn-sm btn-clasico btn-nuevo" data-toggle="modal" onclick="fn_save_orden_compra()">
                                                <i class="fas fa-save" style="font-size:18px;"></i> Guardar
                                            </button>
                                        <?php }?>
                                        <?php if($id_user==$orden_compra->id_usuario_inserta && $orden_compra->cerrado == 1 && $orden_compra->id_tipo_documento == 1){?>
                                            <!--<a href="javascript:void(0)" onClick="fn_save_orden_compra()" class="btn btn-sm btn-success" style="margin-left:10px"><i class="fas fa-save"></i></a>-->
                                            <button type="button" style="font-size:12px;margin-left:10px" class="btn btn-sm btn-clasico btn-nuevo" data-toggle="modal" onclick="fn_save_orden_compra()">
                                                <i class="fas fa-save" style="font-size:18px;"></i> Guardar
                                            </button>
                                        <?php }?>
                                        <?php if($id==0){?>
                                            <!--<a href="javascript:void(0)" onClick="fn_save_orden_compra()" class="btn btn-sm btn-success" style="margin-left:10px"><i class="fas fa-save"></i></a>-->
                                            <button type="button" style="font-size:12px;margin-left:10px" class="btn btn-sm btn-clasico btn-nuevo" data-toggle="modal" onclick="fn_save_orden_compra()">
                                                <i class="fas fa-save" style="font-size:18px;"></i> Guardar
                                            </button>
                                        <?php }?>
                                        <!--<a href="javascript:void(0)" onClick="$('#openOverlayOpc').modal('hide');" class="btn btn-sm btn-info" style="margin-left:10px;">Cerrar</a>-->
                                        <button type="button" style="font-size:12px;margin-left:10px" class="btn btn-sm btn-clasico btn-cerrar" data-toggle="modal" onclick="$('#openOverlayOpc').modal('hide');">
                                            <i class="fas fa-times-circle" style="font-size:18px;"></i> Cerrar
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                </div>
                <!-- /.box -->
            </div>
            <!--/.col (left) -->
        </div>
        <!-- /.row -->
<!-- /.content -->
</div>
<!-- /.content-wrapper -->

<div id="openOverlayOpc2" class="modal fade modal-tienda" tabindex="-1" role="dialog">
    <div class="modal-dialog" >
        <div id="id_content_OverlayoneOpc2" class="modal-content" style="padding: 0px;margin: 0px">
            <div class="modal-body" style="padding: 0px;margin: 0px">
                <div id="diveditpregOpc2"></div>
            </div>
        </div>
    </div>
</div>

<div id="openOverlayOpc3" class="modal fade modal-datos_pedido" tabindex="-1" role="dialog">
    <div class="modal-dialog" >
        <div id="id_content_OverlayoneOpc3" class="modal-content" style="padding: 0px;margin: 0px">
            <div class="modal-body" style="padding: 0px;margin: 0px">
                <div id="diveditpregOpc3"></div>
            </div>
        </div>
    </div>
</div>

<div id="openOverlayOpc4" class="modal fade modal-cerrar_pedido" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <div id="id_content_OverlayoneOpc4" class="modal-content" style="padding: 0px;margin: 0px">
            <div class="modal-body" style="padding: 0px;margin: 0px">
                <div id="diveditpregOpc4"></div>
            </div>
        </div>
    </div>
</div>

    
<script type="text/javascript">
$(document).ready(function () {

	$('#ruc_').blur(function () {
		var id = $('#id').val();
			if(id==0) {
				validaRuc(this.value);
			}
		//validaRuc(this.value);
	});
	
	
	
	
});


</script>

<script type="text/javascript">
$(document).ready(function() {
	//$('#numero_placa').focus();
	//$('#numero_placa').mask('AAA-000');
	//$('#vehiculo_numero_placa').mask('AAA-000');
	
	
});




</script>

