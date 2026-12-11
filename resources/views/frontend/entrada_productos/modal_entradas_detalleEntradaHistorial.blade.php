<title>FORESPAMA</title>

<style>
/*
.datepicker {
  z-index: 1600 !important; 
}
*/
/*.datepicker{ z-index:99999 !important; }*/

.datepicker,
.table-condensed {
  width: 250px;
  height:250px;
}


.modal-dialog {
	width: 100%;
	max-width:90%!important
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

    $('#fecha_entrada').datepicker({
        autoclose: true,
		format: 'yyyy-mm-dd',
		changeMonth: true,
		changeYear: true,
        language: 'es'
    });

    $('#fecha_comprobante').datepicker({
        autoclose: true,
		format: 'yyyy-mm-dd',
		changeMonth: true,
		changeYear: true,
        language: 'es'
    });

    $("#item").select2({ width: '100%' });
    //$("#empresa_compra").select2({ width: '100%' });
    //$("#proveedor").select2({ width: '100%' });
    //$("#ubicacion_fisica_seccion").select2({ width: '100%' });
    //$("#ubicacion_fisica_anaquel").select2({ width: '100%' });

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
    if($('#id').val()==0){
        cambiarTipoCambio();
        cambiarOrigen();
    }

    if($('#id').val()>0){
        cargarDetalle();
        cambiarDocumento();
        cambiarTipoCambio();
    }

    cambiarCliente();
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

var productosSeleccionados = [];

function cargarDetalle(){

    var id = $("#id").val();
    var tipo_movimiento = $("#tipo_movimiento").val();

    //$("#divDetalle tbody").html("");
    const tbody = $('#divDetalle');

    tbody.empty();

    $.ajax({
        url: "/entrada_productos/cargar_detalle/"+id+"/"+tipo_movimiento,
        type: "GET",
        success: function (result) {

            let n = 1;

            var total_acumulado=0;

            result.entrada_producto.forEach(entrada_producto => {

                let marcaOptions = '<option value="">--Seleccionar--</option>';
                let productoOptions = '<option value="">--Seleccionar--</option>';
                let estadoBienOptions = '<option value="">--Seleccionar--</option>';
                let unidadMedidaOptions = '<option value="">--Seleccionar--</option>';
                var producto_stock = result.producto_stock[entrada_producto.id_producto];

                result.marca.forEach(marca => {
                    let selected = (marca.id == entrada_producto.id_marca) ? 'selected' : '';
                    marcaOptions += `<option value="${marca.id}" ${selected}>${marca.denominiacion}</option>`;
                });

                result.producto.forEach(producto => {
                    let selected = (producto.id == entrada_producto.id_producto) ? 'selected' : '';
                    productoOptions += `<option value="${producto.id}" ${selected}>${producto.codigo} - ${producto.denominacion}</option>`;
                });

                result.estado_bien.forEach(estado_bien => {
                    let selected = (estado_bien.codigo == entrada_producto.id_estado_bien) ? 'selected' : '';
                    estadoBienOptions += `<option value="${estado_bien.codigo}" ${selected}>${estado_bien.denominacion}</option>`;
                });

                result.unidad_medida.forEach(unidad_medida => {
                    let selected = (unidad_medida.codigo == entrada_producto.id_um) ? 'selected' : '';
                    unidadMedidaOptions += `<option value="${unidad_medida.codigo}" ${selected}>${unidad_medida.denominacion}</option>`;
                });

                if (entrada_producto.id_producto) {
                    productosSeleccionados.push(entrada_producto.id_producto);
                }

                const row = `
                    <tr>
                        <td>${n}</td>
                        <td><input name="item[]" id="item${n}" class="form-control form-control-sm" value="${entrada_producto.numero_serie}" type="text" readonly="readonly"></td>
                        <td style="width: 450px !important;display:block"><select name="descripcion[]" id="descripcion${n}" class="form-control form-control-sm" onChange="verificarProductoSeleccionado(this, ${n});" disabled>${productoOptions}</select></td>
                        <td><select name="marca[]" id="marca${n}" class="form-control form-control-sm" disabled>${marcaOptions}</select></td>
                        <td><input name="cod_interno[]" id="cod_interno${n}" class="form-control form-control-sm" value="${entrada_producto.codigo}" type="text" readonly="readonly"></td>
                        <td><select name="estado_bien[]" id="estado_bien${n}" class="form-control form-control-sm" onChange="" disabled>${estadoBienOptions}</select></td>
                        <td><select name="unidad[]" id="unidad${n}" class="form-control form-control-sm" disabled>${unidadMedidaOptions}</select></td>
                        <td><input name="cantidad_ingreso[]" id="cantidad_ingreso${n}" class="cantidad_ingreso form-control form-control-sm" value="${entrada_producto.cantidad}" type="text" oninput="calcularCantidadPendiente(this)" readonly="readonly"></td>
                        <td><input name="cantidad_compra[]" id="cantidad_compra${n}" class="cantidad_compra form-control form-control-sm" value="${entrada_producto.cantidad}" type="text" oninput="calcularCantidadPendiente(this)" readonly="readonly"></td>
                        <td><input name="cantidad_pendiente[]" id="cantidad_pendiente${n}" class="cantidad_pendiente form-control form-control-sm" value="" type="text" readonly="readonly" readonly="readonly"></td>
                        <td><input name="stock_actual[]" id="stock_actual${n}" class="form-control form-control-sm" value="${producto_stock.saldos_cantidad}" type="text" readonly="readonly"></td>
                        <td><input name="precio_unitario[]" id="precio_unitario${n}" class="precio_unitario form-control form-control-sm" value="${entrada_producto.costo}" type="text" oninput="calcularSubTotal(this)" readonly="readonly"></td>
                        <td><input name="sub_total[]" id="sub_total${n}" class="sub_total form-control form-control-sm" value="${entrada_producto.sub_total}" type="text" readonly="readonly" readonly="readonly"></td>
                        <td><input name="igv[]" id="igv${n}" class="igv form-control form-control-sm" value="${entrada_producto.igv}" type="text" readonly="readonly" readonly="readonly"></td>
                        <td><input name="total[]" id="total${n}" class="total form-control form-control-sm" value="${entrada_producto.total}" type="text" readonly="readonly" readonly="readonly"></td>
                    </tr>
                `;
                tbody.append(row);
                //$('#descripcion' + n).select2({ width: '100%', });
                calcularCantidadPendiente($('#cantidad_ingreso' + n));
                n++;
                total_acumulado += parseFloat(entrada_producto.total);
                });
                $('#totalGeneral').text(total_acumulado.toFixed(2));
            }
    });

}

function cambiarOrigen(){

    var unidad_origen = $('#unidad_origen').val();
    //alert(moneda);
    if(unidad_origen==1){
        $('#proveedor_select, #proveedor_').hide();
        $('#almacen_select, #almacen_').show();
        $('#almacen_salida_select, #almacen_salida_').show();
    }else if(unidad_origen==2){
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

/*function obtenerAnaquel(selectElement){

    var fila = $(selectElement).closest('tr');
    var id =  $(selectElement).val();

    $.ajax({
            url: "/lotes/obtener_anaquel_seccion/"+id,
            dataType: "json",
            success: function (result) {

                var option = "<option value=''>- Seleccione -</option>";
                //$('#ubicacion_fisica_anaquel').html("");
                var anaquelSelect = fila.find('select[name="ubicacion_fisica_anaquel[]"]');
                anaquelSelect.html("");
                $(result).each(function (ii, oo) {
                    option += "<option value='"+oo.id+"'>"+oo.anaquel+"</option>";
                });
                //$('#ubicacion_fisica_anaquel').html(option);
                anaquelSelect.html(option); 
                //$('#seccion').attr("disabled",false);
                                
            }
    });

}*/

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
                //alert(result[0].codigo);
                $('#cod_interno' + n).val(result[0].codigo);
                $('#item' + n).val(result[0].numero_serie);
            }
        });
}

function obtenerStock(selectElement, n){

    var tipo_movimiento = $('#tipo_movimiento').val();

    var id_producto = $(selectElement).val();

    $.ajax({
        url: "/productos/obtener_producto_stock/"+id_producto+"/"+tipo_movimiento,
        dataType: "json",
        success: function(result){
            console.log(result);
            var producto_stock = result.producto_stock[id_producto];

            // Usa template string para obtener el stock actual
            var stock_actual = `${producto_stock.saldos_cantidad}`;
            
            // Actualizamos el input con el valor del stock
            $('#stock_actual' + n).val(stock_actual);
            //alert(result[0].producto_stock);
            //$('#stock_actual' + n).val(result[0].producto_stock);
        }
    });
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

    var sub_total = cantidad_ingreso * precio_unitario;

    fila.find('.sub_total').val(sub_total.toFixed(2));

    var igvInputId = fila.find('.igv').attr('id');
    var totalInputId = fila.find('.total').attr('id');

    //console.log('IGV ID:', igvInputId);
    //console.log('Total ID:', totalInputId);

    calcularIGV(sub_total, igvInputId, totalInputId);

    actualizarTotalGeneral();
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
    var totalGeneral = 0;
    $('#tblDetalleEntrada tbody tr').each(function() {
        var totalFila = parseFloat($(this).find('.total').val()) || 0;
        totalGeneral += totalFila;
    });
    
    $('#totalGeneral').text(totalGeneral.toFixed(2));
}

/*$('#almacen').change(function() {
    
    var almacenElement = this;
    
    $('#tblDetalleEntrada tbody tr').each(function(index, row) {
        var n = index + 1;
        actualizarSecciones(almacenElement, n);
    });
});*/

/*function actualizarSecciones(selectElement, n) {
    //var id_almacen = $('#almacen').val();
    var id_almacen = $(selectElement).val();

    //alert(id_almacen);

    if (!id_almacen) {
        bootbox.alert('Debe seleccionar un almacén.');
        $('#ubicacion_fisica_seccion' + n).html('<option value="">- Seleccione -</option>');
        return;
    }

    $.ajax({
        url: "/lotes/obtener_seccion_almacen/"+id_almacen,
        dataType: "json",
        success: function (result) {

            var option = "<option value=''>- Seleccione -</option>";

            var ubicacionFisicaSeccion = $('#ubicacion_fisica_seccion' + n);
            //console.log(ubicacionFisicaSeccion);
            ubicacionFisicaSeccion.html("");

            $(result).each(function (ii, oo) {
                option += "<option value='" + oo.id + "'>" + oo.codigo_seccion + "-" + oo.seccion + "</option>";
            });

            ubicacionFisicaSeccion.html(option);
        }
    });
}*/

function cambiarDocumento(){

    var tipo_movimiento = $('#tipo_movimiento').val();

    if(tipo_movimiento==1){

        $.ajax({
            url: "/entrada_productos/obtener_documento_entrada",
            dataType: "json",
            success: function(result){
                var option = "<option value=''>--Seleccionar--</option>";
                var entradaProductoIdTipoDocumento = "{{ $entrada_producto->id_tipo_documento }}";

                var selectedValue = entradaProductoIdTipoDocumento;

                $('#tipo_documento').html("");
                $(result).each(function (ii, oo) {
                    var selected = (oo.codigo == selectedValue) ? "selected" : "";
                    option += "<option value='"+oo.codigo+"' "+selected+">"+oo.denominacion+"</option>";
                });
                $('#tipo_documento').html(option);
                
                $('#tipo_documento').attr("disabled",true);
                $('.loader').hide();
                
            }
        });
        $('#almacen_').show();
        $('#almacen_select').show();
        $('#almacen_salida_').hide();
        $('#almacen_salida_select').hide();

    }else if(tipo_movimiento==2){

        $.ajax({
            url: "/entrada_productos/obtener_documento_salida",
            dataType: "json",
            success: function(result){
                var option = "<option value=''>--Seleccionar--</option>";
                var salidaProductoIdTipoDocumento = "{{ $entrada_producto->id_tipo_documento }}";

                var selectedValue = salidaProductoIdTipoDocumento;

                $('#tipo_documento').html("");
                $(result).each(function (ii, oo) {
                    var selected = (oo.codigo == selectedValue) ? "selected" : "";
                    option += "<option value='"+oo.codigo+"' "+selected+">"+oo.denominacion+"</option>";
                });
                $('#tipo_documento').html(option);
                
                $('#tipo_documento').attr("disabled",true);
                $('.loader').hide();
                 
            }
        });
        $('#almacen_').hide();
        $('#almacen_select').hide();
        $('#almacen_salida_').show();
        $('#almacen_salida_select').show();

    }
}

function obtenerOrdenCompra(){

    var tipo_movimiento = $('#tipo_movimiento').val();

    if(tipo_movimiento==1){
        
        $.ajax({
            url: "/entrada_productos/obtener_orden_compra_entrada",
            dataType: "json",
            success: function(result){
                var option = "<option value=''>--Seleccionar--</option>";
                var entradaProductoIdTipoDocumento = "{{ $entrada_producto->id_tipo_documento }}";

                var selectedValue = entradaProductoIdTipoDocumento;

                $('#tipo_documento').html("");
                $(result).each(function (ii, oo) {
                    var selected = (oo.codigo == selectedValue) ? "selected" : "";
                    option += "<option value='"+oo.codigo+"' "+selected+">"+oo.denominacion+"</option>";
                });
                $('#tipo_documento').html(option);
                
                $('#tipo_documento').attr("disabled",false);
                $('.loader').hide();
                
            }
        });

    }else if(tipo_movimiento==2){

    }
}

function agregarProducto(){

    var opcionesDescripcion = `<?php
        echo '<option value="">--Seleccionar--</option>';
        foreach ($producto as $row) {
            echo '<option value="' . htmlspecialchars($row->id, ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($row->denominacion, ENT_QUOTES, 'UTF-8') . '</option>';
        }
    ?>`;

    var cantidad = 1;
    var newRow = "";
    for (var i = 0; i < cantidad; i++) { 
        var n = $('#tblDetalleEntrada tbody tr').length + 1;
        var item = '<input name="item[]" id="item' + n + '" class="form-control form-control-sm" value="" type="text">';
        var descripcion = '<select name="descripcion[]" id="descripcion' + n + '" class="form-control form-control-sm" onChange="verificarProductoSeleccionado(this, ' + n + ')"> '+ opcionesDescripcion +' </select>';
        var cod_interno = '<input name="cod_interno[]" id="cod_interno' + n + '" class="form-control form-control-sm" value="" type="text">';
        var marca = '<select name="marca[]" id="marca' + n + '" class="form-control form-control-sm" onchange=""> <option value="">--Seleccionar--</option><?php foreach ($marca as $row){?><option value="<?php echo htmlspecialchars($row->id); ?>"><?php echo htmlspecialchars(addslashes($row->denominiacion ?? '')); ?></option> <?php } ?></select>';
        var estado_bien =  '<select name="estado_bien[]" id="estado_bien' + n + '" class="form-control form-control-sm" onChange=""><option value="">--Seleccionar--</option> <?php foreach ($estado_bien as $row) { ?> <option value="<?php echo $row->codigo ?>" <?php echo ($row->codigo == 1) ? "selected" : ""; ?>><?php echo $row->denominacion ?></option> <?php } ?> </select>';
        var unidad = '<select name="unidad[]" id="unidad' + n + '" class="form-control form-control-sm" onChange=""> <option value="">--Seleccionar--</option> <?php foreach ($unidad as $row) {?> <option value="<?php echo $row->codigo?>"><?php echo $row->denominacion?></option> <?php } ?> </select>';
        var cantidad_ingreso = '<input name="cantidad_ingreso[]" id="cantidad_ingreso' + n + '" class="cantidad_ingreso form-control form-control-sm" value="" type="text" oninput="calcularCantidadPendiente(this)">';
        var cantidad_compra = '<input name="cantidad_compra[]" id="cantidad_compra' + n + '" class="cantidad_compra form-control form-control-sm" value="" type="text" oninput="calcularCantidadPendiente(this)">';
        var cantidad_pendiente = '<input name="cantidad_pendiente[]" id="cantidad_pendiente' + n + '" class="cantidad_pendiente form-control form-control-sm" value="" type="text" readonly="readonly">';
        var stock_actual = '<input name="stock_actual[]" id="stock_actual' + n + '" class="form-control form-control-sm" value="" type="text">';
        var precio_unitario = '<input name="precio_unitario[]" id="precio_unitario' + n + '" class="precio_unitario form-control form-control-sm" value="" type="text" oninput="calcularSubTotal(this)">';
        var sub_total = '<input name="sub_total[]" id="sub_total' + n + '" class="sub_total form-control form-control-sm" value="" type="text" readonly="readonly">';
        var igv = '<input name="igv[]" id="igv' + n + '" class="igv form-control form-control-sm" value="" type="text" readonly="readonly">';
        var total = '<input name="total[]" id="total' + n + '" class="total form-control form-control-sm" value="" type="text" readonly="readonly">';
        
        newRow += '<tr>';
        newRow += '<td>' + n + '</td>';
        newRow += '<td>' + item + '</td>';
        //newRow += '<td>' + cantidad + '</td>';
        newRow += '<td style="width: 450px!important; display:block!important">' + descripcion + '</td>';
        //newRow += '<td>' + ubicacion_fisica_seccion + '</td>';
        newRow += '<td>' + marca + '</td>';
        newRow += '<td>' + cod_interno + '</td>';
        newRow += '<td>' + estado_bien + '</td>';
        newRow += '<td>' + unidad + '</td>';
        newRow += '<td>' + cantidad_ingreso + '</td>';
        newRow += '<td>' + cantidad_compra + '</td>';
        newRow += '<td>' + cantidad_pendiente + '</td>';
        newRow += '<td>' + stock_actual + '</td>';
        newRow += '<td>' + precio_unitario + '</td>';
        newRow += '<td>' + sub_total + '</td>';
        newRow += '<td>' + igv + '</td>';
        newRow += '<td>' + total + '</td>';
        newRow += '</tr>';

        $('#tblDetalleEntrada tbody').append(newRow);

        
        $('#fecha_fabricacion_' + n).datepicker({
            autoclose: true,
            format: 'yyyy-mm-dd',
            changeMonth: true,
            changeYear: true,
            language: 'es',
        });

        $('#fecha_vencimiento_' + n).datepicker({
            autoclose: true,
            format: 'yyyy-mm-dd',
            changeMonth: true,
            changeYear: true,
            language: 'es',
        });

        //var almacenElement = document.getElementById('almacen');
        //actualizarSecciones(almacenElement, n);

    }

    actualizarTotalGeneral();
}

function verificarProductoSeleccionado(selectElement, rowIndex) {
    var selectedValue = $(selectElement).val();

    if (selectedValue) {

        if (!productosSeleccionados.includes(Number(selectedValue))) {
            productosSeleccionados.push(Number(selectedValue));

            obtenerCodInterno(selectElement, rowIndex);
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
}

function limpiar(){
	$('#id').val("0");
	$('#id_tipo_documento').val("");
	$('#denominacion').val("");
	$('#img_foto').val("");
}

function fn_save_detalle_producto(){
	
    var msgLoader = "";
	msgLoader = "Procesando, espere un momento por favor";
	var heightBrowser = $(window).width()/2;
	$('.loader').css("opacity","0.8").css("height",heightBrowser).html("<div id='Grd1_wrapper' class='dataTables_wrapper'><div id='Grd1_processing' class='dataTables_processing panel-default'>"+msgLoader+"</div></div>");
    $('.loader').show();

	$.ajax({
			url: "/entrada_productos/send_entrada_producto_directo",
            type: "POST",
            data : $("#frmDetalleProductos").serialize(),
			success: function (result) {
                //alert(result.id)
                //$('#openOverlayOpc').modal('hide');
                $('.loader').hide();
                if (result.id>0) {
                    modalEntradaProducto(result.id,result.tipo_movimiento);
                }
            }
    });
}

function obtenerCodigo(){

var tipo_movimiento = $('#tipo_movimiento').val();
var tipo_documento = $('#tipo_documento').val();

$.ajax({
    url: "/entrada_productos/obtener_codigo_entrada_producto/"+tipo_movimiento+"/"+tipo_documento,
    dataType: "json",
    success: function (result) {

        //alert(result[0].codigo);
        //console.log(result);

        $('#codigo').val(result[0].codigo);

    }
});

}

function pdf_documento(){

    var id = $('#id').val();
    var tipo_movimiento = $('#tipo_movimiento').val();

    var href = '/entrada_productos/movimiento_pdf/'+id+'/'+tipo_movimiento;
    window.open(href, '_blank');

}

function pdf_guia(){

    var id = $('#id').val();
    var tipo_movimiento = $('#tipo_movimiento').val();

    var href = '/entrada_productos/guia_electronica_pdf/'+id+'/'+tipo_movimiento;
    window.open(href, '_blank');

}

function modal_datos_guia(id){
	
	var id = $('#id').val();

	$.ajax({
			url: "/entrada_productos/modal_datos_guia/"+id,
			type: "GET",
			success: function (result) {  
					$("#diveditpregOpc2").html(result);
					$('#openOverlayOpc2').modal('show');
			}
	});
}

function cambiarCliente(){

    var tipo_documento_cliente = $('#tipo_documento_cliente').val();

    $('#empresa_compra_').hide();
    $('#empresa_compra_select').hide();
    $('#label_persona_compra').hide();
    $('#select_persona_compra').hide();

    if(tipo_documento_cliente==1){

        $('#empresa_compra_').hide();
        $('#empresa_compra_select').hide();
        $('#label_persona_compra').show();
        $('#select_persona_compra').show();
        
    }else if(tipo_documento_cliente==5){

        $('#empresa_compra_').show();
        $('#empresa_compra_select').show();
        $('#label_persona_compra').hide();
        $('#select_persona_compra').hide();
        
    }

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
                    <b>Tipo Movimiento</b>
                </div>
                
                <div class="card-body">
                <form method="post" action="#" id="frmDetalleProductos" name="frmDetalleProductos">

                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top:5px;padding-bottom:20px">
                    
                    <input type="hidden" name="_token" id="_token" value="{{ csrf_token() }}">
                    <input type="hidden" name="id" id="id" value="<?php echo $id?>">
                    
                    <div class="row" style="padding-left:10px">

                        <div class="col-lg-2">
                            Tipo Movimiento
                        </div>
                        <div class="col-lg-2">
                            <select name="tipo_movimiento" id="tipo_movimiento" class="form-control form-control-sm" onchange="cambiarDocumento()" disabled>
                                <option value="">--Seleccionar--</option>
                                <?php
                                foreach ($tipo_movimiento as $row){?>
                                    <option value="<?php echo $row->codigo ?>" <?php if($row->codigo==$tipo)echo "selected='selected'"?>><?php echo $row->denominacion ?></option>
                                    <?php 
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-lg-2">
                            Fecha Ingreso
                        </div>
                        <div class="col-lg-2">
                            <input id="fecha_entrada" name="fecha_entrada" on class="form-control form-control-sm"  value="<?php echo isset($entrada_producto) && $entrada_producto->fecha_ingreso ? $entrada_producto->fecha_ingreso : date('Y-m-d'); ?>" type="text" disabled>
                        </div>
                        <div class="col-lg-2">
                            Tipo Documento
                        </div>
                        <div class="col-lg-2">
                            <select name="tipo_documento" id="tipo_documento" class="form-control form-control-sm" onchange="obtenerCodigo()" disabled>
                                <option value="">--Seleccionar--</option>
                            </select>
                        </div>
                        <div class="col-lg-2">
                            C&oacute;digo
                        </div>
                        <div class="col-lg-2">
                            <input id="codigo" name="codigo" on class="form-control form-control-sm"  value="<?php echo $entrada_producto->codigo?>" type="text" readonly="readonly">
                        </div>
                        <!--<div class="col-lg-2">
                            Orden de Compra
                        </div>
                        <div class="col-lg-2">
                            <select name="orden_compra" id="orden_compra" class="form-control form-control-sm" onchange="">
                                <option value="">- Selecione -</option>
                            </select>
                        </div>-->
                        <div class="col-lg-2">
                            Unidad Origen
                        </div>
                        <?php 
                        /*if($entrada_producto->id_empresa_compra==28 && $entrada_producto->id_proveedor==28){
                            $origen=3;
                        }else if($entrada_producto->id_empresa_compra==28){
                            $origen=2;
                        }else if($entrada_producto->id_proveedor==28){
                            $origen=1;
                        }else{
                            $origen=null;
                        }*/
                        ?>
                        <div class="col-lg-2">
                            <select name="unidad_origen" id="unidad_origen" class="form-control form-control-sm" onchange="cambiarOrigen()" disabled>
                                <option value="">--Seleccionar--</option>
                                <?php
                                foreach ($unidad_origen as $row){?>
                                    <option value="<?php echo $row->codigo ?>" <?php if($row->codigo==$entrada_producto->unidad_origen || $row->codigo == $entrada_producto->unidad_destino)echo "selected='selected'"?>><?php echo $row->denominacion ?></option>
                                    <?php 
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-lg-2" id="proveedor_">
                            Empresa Vende
                        </div>
                        <div class="col-lg-2" id="proveedor_select">
                            <select name="proveedor" id="proveedor" class="form-control form-control-sm" onchange="" disabled>
                                <option value="">--Seleccionar--</option>
                                <?php
                                foreach ($proveedor as $row){?>
                                    <option value="<?php echo $row->id ?>" <?php if($row->id==$entrada_producto->id_proveedor)echo "selected='selected'"?>><?php echo $row->razon_social ?></option>
                                    <?php 
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-lg-2">
                            Tipo Documento Cliente
                        </div>
                        <div class="col-lg-2">
                            <input type="hidden" name="tipo_documento_cliente" id="tipo_documento_cliente" value="<?php echo $orden_compra->id_tipo_cliente?>">
                            <select name="tipo_documento_cliente_" id="tipo_documento_cliente_" class="form-control form-control-sm" onchange="cambiarCliente()" disabled>
                                <option value="">--Seleccionar--</option>
                                <?php
                                foreach ($tipo_documento_cliente as $row){?>
                                    <option value="<?php echo $row->codigo ?>" <?php if($row->codigo==$orden_compra->id_tipo_cliente)echo "selected='selected'"?>><?php echo $row->denominacion ?></option>
                                    <?php 
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-lg-2" id="empresa_compra_">
                            Empresa Compra
                        </div>
                        <div class="col-lg-2" id="empresa_compra_select">
                            <select name="empresa_compra" id="empresa_compra" class="form-control form-control-sm" onchange="" disabled>
                                <option value="">--Seleccionar--</option>
                                <?php
                                foreach ($proveedor as $row){?>
                                    <option value="<?php echo $row->id ?>" <?php if($row->id==$entrada_producto->id_empresa_compra)echo "selected='selected'"?>><?php echo $row->razon_social ?></option>
                                    <?php 
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-lg-2" id="label_persona_compra">
                            Persona Compra
                        </div>
                        <div class="col-lg-2" id="select_persona_compra">
                            <input type="hidden" name="persona_compra" id="persona_compra" value="<?php echo $orden_compra->id_persona?>">
                            <select name="persona_compra_" id="persona_compra_" class="form-control form-control-sm" onchange="" disabled>
                                <option value="">--Seleccionar--</option>
                                <?php
                                foreach ($persona as $row){?>
                                    <option value="<?php echo $row->id ?>" <?php if($row->id==$orden_compra->id_persona)echo "selected='selected'"?>><?php echo $row->nombres .' '. $row->apellido_paterno .' '. $row->apellido_materno  ?></option>
                                    <?php 
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-lg-2">
                            N&uacute;mero Orden Compra Cliente
                        </div>
                        <div class="col-lg-2">
                            <input id="numero_orden_compra_cliente" name="numero_orden_compra_cliente" on class="form-control form-control-sm"  value="<?php echo $orden_compra->numero_orden_compra_cliente;?>" type="text" readonly>
                        </div>
                        <div class="col-lg-2" id="almacen_">
                            Almacen Destino
                        </div> 
                        <div class="col-lg-2" id="almacen_select">
                            <select name="almacen" id="almacen" class="form-control form-control-sm" onchange="//actualizarSecciones(this)" disabled>
                                <option value="">--Seleccionar--</option>
                                <?php 
                                foreach ($almacen as $row){?>
                                    <option value="<?php echo $row->id ?>" <?php if($row->id==$entrada_producto->id_almacen_destino || $row->id==$entrada_producto->id_almacen_salida) echo "selected='selected'"?>><?php echo $row->denominacion ?></option>
                                    <?php 
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-lg-2" id="almacen_salida_">
                            Almacen Salida
                        </div> 
                        <div class="col-lg-2" id="almacen_salida_select">
                            <select name="almacen_salida" id="almacen_salida" class="form-control form-control-sm" onchange="//actualizarSecciones(this)" disabled>
                                <option value="">--Seleccionar--</option>
                                <?php 
                                foreach ($almacen as $row){?>
                                    <option value="<?php echo $row->id ?>" <?php if($row->id==$entrada_producto->id_almacen_destino || $row->id==$entrada_producto->id_almacen_salida) echo "selected='selected'"?>><?php echo $row->denominacion ?></option>
                                    <?php 
                                }
                                ?>
                            </select>
                        </div>
                        <!--<div class="col-lg-2">
                            N&uacute;mero Comprobante
                        </div>
                        <div class="col-lg-2">
                            <input id="numero_comprobante" name="numero_comprobante" on class="form-control form-control-sm"  value="<?php //echo $entrada_producto->numero_comprobante?>" type="text">
                        </div>-->
                        <div class="col-lg-2">
                            Moneda
                        </div>
                        <div class="col-lg-2">
                            <select name="moneda" id="moneda" class="form-control form-control-sm" onchange="cambiarTipoCambio()" disabled>
                                <option value="">--Seleccionar--</option>
                                <?php
                                foreach ($moneda as $row){?>
                                    <option value="<?php echo $row->codigo ?>" <?php if($row->codigo==$entrada_producto->id_moneda)echo "selected='selected'"?>><?php echo $row->denominacion ?></option>
                                    <?php 
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-lg-2" id="tipo_cambio_dolar_">
                            Tipo Cambio Dolar
                        </div>
                        <div class="col-lg-2" id="tipo_cambio_dolar_input">
                            <input id="tipo_cambio_dolar" name="tipo_cambio_dolar" on class="form-control form-control-sm"  value="<?php echo ($id > 0) ? $entrada_producto->tipo_cambio_dolar : $tipo_cambio[0]->valor_venta; ?>" type="text" readonly="readonly">
                        </div>
                        <div class="col-lg-2">
                            IGV Compra
                        </div>
                        <div class="col-lg-2">
                            <select name="igv_compra" id="igv_compra" class="form-control form-control-sm" onchange="" disabled>
                                <option value="">--Seleccionar--</option>
                                <?php
                                foreach ($igv_compra as $row){?>
                                    <option value="<?php echo $row->codigo ?>" <?php if($row->codigo==$entrada_producto->igv_compra)echo "selected='selected'"?>><?php echo $row->denominacion ?></option>
                                    <?php 
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-lg-2">
                            Cerrado
                        </div>
                        <div class="col-lg-2">
                            <select name="cerrado" id="cerrado" class="form-control form-control-sm" onchange="" disabled>
                                <option value="">--Seleccionar--</option>
                                <?php
                                foreach ($cerrado_entrada as $row){?>
                                    <option value="<?php echo $row->codigo ?>" <?php echo ($id == 0 && $row->codigo == '1') || ($id > 0 && $row->codigo == $entrada_producto->cerrado) ? "selected='selected'" : ""?>><?php echo $row->denominacion  ?></option>
                                    <?php 
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-lg-2">
                            Observaci&oacute;n
                        </div>
                        <div class="col-lg-2">
                            <input id="observacion" name="observacion" on class="form-control form-control-sm"  value="<?php echo $entrada_producto->observacion?>" type="text" readonly="readonly">
                        </div>
                        <?php
                        // Verifica si la opción seleccionada en los selects es igual a 30
                        $empresaCompraSeleccionada = $entrada_producto->id_empresa_compra; // Obtenemos el valor seleccionado
                        $empresaVendeSeleccionada = $entrada_producto->id_proveedor; // Obtenemos el valor seleccionado

                        if ($empresaCompraSeleccionada == 30 && $empresaVendeSeleccionada == 30) {
                        ?>
                            <div class="col-lg-2">
                                Persona Recibe
                            </div>
                            <div class="col-lg-2">
                                <select name="persona_recibe" id="persona_recibe" class="form-control form-control-sm" onchange="" disabled>
                                    <option value="">--Seleccionar--</option>
                                    <?php
                                    foreach ($persona as $row){?>
                                        <option value="<?php echo $row->id ?>" <?php if($row->id==$entrada_producto->id_persona_recibe)echo "selected='selected'"?>><?php echo $row->nombres." ".$row->apellido_paterno." ".$row->apellido_materno ?></option>
                                        <?php 
                                    }
                                    ?>
                                </select>
                            </div>
                        <?php } ?>
                    </div>
                        <div style="margin-top:15px" class="form-group">
                            <div class="col-sm-12 controls">
                                <div class="btn-group btn-group-sm float-right" role="group" aria-label="Log Viewer Actions">
                                    <!--<a href="javascript:void(0)" onClick="agregarProducto()" class="btn btn-sm btn-success">Agregar</a>-->
                                </div>
                            </div>
                        </div> 

                        <div class="card-body">	

					<div class="table-responsive">
						<table id="tblDetalleEntrada" class="table table-hover table-sm">
							<thead>
							<tr style="font-size:13px">
								<th>#</th>
								<th>Item</th>
								<!--<th>Cnd</th>-->
								<th>Descripci&oacute;n</th>
								<!--<th>Ub. Fisica Secci&oacute;n</th>
                                <th>Ub. Fisica Anaquel</th>-->
								<th>Marca</th>
                                <th>COD. INT.</th>
                                <th>Estado Bien</th>
                                <th>Unidad</th>
                                <th>Cantidad Ingreso</th>
                                <th>Cantidad Compra</th>
                                <th>Cantidad Pendiente</th>
                                <th>Stock Actual</th>
                                <th>Precio Unitario</th>
                                <th>Sub Total</th>
                                <th>IGV</th>
                                <th>Total</th>
							</tr>
							</thead>
							<tbody id="divDetalle">
							</tbody>
						</table>
					</div>
                    <table style="background-color:white !important;border-collapse:collapse;border-spacing:1px; width: 100%; margin: 0 auto; font-size:12px">
                        <tbody>
                            <tr>
                                <td class="td" style ="text-align: left; width: 90%; font-size:13px"></td>
                                <td class="td" style ="text-align: left; width: 5%; font-size:13px"><b>Total:</b></td>
                                <td id="totalGeneral" class="td" style="text-align: left; width: 5%; font-size:13px">0.00</td>
                            </tr>
                        </tbody>
                    </table>
                    <div style="margin-top:15px" class="form-group">
                        <div class="col-sm-12 controls">
                            <div class="btn-group btn-group-sm float-right" role="group" aria-label="Log Viewer Actions">
                                <?php 
                                    if($id>0){
                                ?>
                                <!--<button style="font-size:12px;margin-left:10px" type="button" class="btn btn-sm btn-primary" data-toggle="modal" onclick="pdf_documento()" ><i class="fa fa-edit"></i>Imprimir</button>-->
                                <button style="font-size:12px;margin-left:10px" type="button" class="btn btn-sm btn-clasico btn-enviar" data-toggle="modal" onclick="pdf_documento()" >
                                    <i class="far fa-file-pdf" style="font-size:18px;"></i> Imprimir
                                </button>
                                <!--<button style="font-size:12px;margin-left:10px" type="button" class="btn btn-sm btn-secondary" data-toggle="modal" onclick="modal_datos_guia()" >Registrar Datos Guia</button>
                                <button style="font-size:12px;margin-left:10px; margin-right:100px" type="button" class="btn btn-sm btn-warning" data-toggle="modal" onclick="pdf_guia()" ><i class="fa fa-edit"></i>Imprimir Gu&iacute;a Remisi&oacute;n Electronica</button>-->
                                
                                <!--<a href="javascript:void(0)" onClick="fn_pdf_documento()" class="btn btn-sm btn-primary" style="margin-right:100px">Imprimir</a>-->
                                <?php 
                                    }
                                ?>
                                <!--<a href="javascript:void(0)" onClick="fn_save_detalle_producto()" class="btn btn-sm btn-success" style="margin-right:10px">Guardar</a>-->
                                <!--<a href="javascript:void(0)" onClick="$('#openOverlayOpc').modal('hide')" class="btn btn-sm btn-info" style="">Cerrar</a>-->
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
    
<script type="text/javascript">
$(document).ready(function () {
	
});


</script>

<script type="text/javascript">
$(document).ready(function() {
	//$('#numero_placa').focus();
	//$('#numero_placa').mask('AAA-000');
	//$('#vehiculo_numero_placa').mask('AAA-000');
	
	
});




</script>

