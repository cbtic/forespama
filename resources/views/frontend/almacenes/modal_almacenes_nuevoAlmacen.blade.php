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
	max-width:60%!important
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


<script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.3.0/js/bootstrap-datepicker.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css" />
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
	//$('#hora_solicitud').focus();
	//$('#hora_solicitud').mask('00:00');
	//$("#id_empresa").select2({ width: '100%' });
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
	 
    obtenerProvincia();

    if($('#id').val()>0){
		obtenerDatosUbigeo();
        cargarUsuario();
	}
});

function obtenerProvincia(){
	
	var id = $('#departamento').val();
	if(id=="")return false;
	$('#provincia').attr("disabled",true);
	$('#distrito').attr("disabled",true);
	
	var msgLoader = "";
	msgLoader = "Procesando, espere un momento por favor";
	var heightBrowser = $(window).width()/2;
	$('.loader').css("opacity","0.8").css("height",heightBrowser).html("<div id='Grd1_wrapper' class='dataTables_wrapper'><div id='Grd1_processing' class='dataTables_processing panel-default'>"+msgLoader+"</div></div>");
    $('.loader').show();
	
	$.ajax({
		url: '/almacenes/obtener_provincia/'+id,
		dataType: "json",
		success: function(result){
			var option = "<option value='' selected='selected'>Seleccionar</option>";
			$('#provincia').html("");
			$(result).each(function (ii, oo) {
				option += "<option value='"+oo.id_provincia+"'>"+oo.desc_ubigeo+"</option>";
			});
			$('#provincia').html(option);
			
			var option2 = "<option value=''>Seleccionar</option>";
			$('#distrito').html(option2);
			
			$('#provincia').attr("disabled",false);
			$('#distrito').attr("disabled",false);
			
			$('.loader').hide();
		}
	});
}

function obtenerDistrito(){
	
	var id_departamento = $('#departamento').val();
	var id = $('#provincia').val();
	if(id=="")return false;
	$('#distrito').attr("disabled",true);
	
	var msgLoader = "";
	msgLoader = "Procesando, espere un momento por favor";
	var heightBrowser = $(window).width()/2;
	$('.loader').css("opacity","0.8").css("height",heightBrowser).html("<div id='Grd1_wrapper' class='dataTables_wrapper'><div id='Grd1_processing' class='dataTables_processing panel-default'>"+msgLoader+"</div></div>");
    $('.loader').show();
	
	$.ajax({
		url: '/almacenes/obtener_distrito/'+id_departamento+'/'+id,
		dataType: "json",
		success: function(result){
			var option = "<option value=''>Seleccionar</option>";
			$('#distrito').html("");
			$(result).each(function (ii, oo) {
				option += "<option value='"+oo.id_ubigeo+"'>"+oo.desc_ubigeo+"</option>";
			});
			$('#distrito').html(option);
			
			$('#distrito').attr("disabled",false);
			$('.loader').hide();
			
		}
	});
}

function obtenerDatosUbigeo(){

    var id = $('#id').val();

    $.ajax({
        url: '/almacenes/obtener_provincia_distrito/'+id,
        dataType: "json",
        success: function(result){
            
            //alert(result[0].provincia);

            $('#provincia').val(result[0].provincia);

            obtenerDistrito_(function(){

                $('#distrito').val(result[0].distrito);

            });
        }
    });
}

function obtenerDistrito_(callback){
		
    var departamento = $('#departamento').val();
    var id = $('#provincia').val();
    if(id=="")return false;
    $('#distrito').attr("disabled",true);
    
    var msgLoader = "";
    msgLoader = "Procesando, espere un momento por favor";
    var heightBrowser = $(window).width()/2;
    $('.loader').css("opacity","0.8").css("height",heightBrowser).html("<div id='Grd1_wrapper' class='dataTables_wrapper'><div id='Grd1_processing' class='dataTables_processing panel-default'>"+msgLoader+"</div></div>");
    $('.loader').show();
    
    $.ajax({
        url: '/almacenes/obtener_distrito/'+departamento+'/'+id,
        dataType: "json",
        success: function(result){
            var option = "<option value=''>Seleccionar</option>";
            $('#distrito').html("");
            $(result).each(function (ii, oo) {
                option += "<option value='"+oo.id_ubigeo+"'>"+oo.desc_ubigeo+"</option>";
            });
            $('#distrito').html(option);
            
            $('#distrito').attr("disabled",false);
            $('.loader').hide();

            callback();
        
        }
    });
}

function cargarUsuario(){

    var id = $("#id").val();
    const contenedorUsuarios = $('#contenedor-usuarios');
    contenedorUsuarios.empty();

    $.ajax({
        url: "/almacenes/cargar_usuario/"+id,
        type: "GET",
        success: function (result) {

            let n = 1;
            let almacenUsuarios = @json($user);

            //alert(result[0].usuario);

            result.forEach(usuario => {
                let usuarioOptions = '<option value="">--Seleccionar--</option>';
                
                almacenUsuarios.forEach(almacenUsuario => {
                    let selected = (usuario.id_user == almacenUsuario.id) ? 'selected' : '';
                    usuarioOptions += `<option value="${almacenUsuario.id}" ${selected}>${almacenUsuario.name}</option>`;
                });

                const row = `<div class="col-lg-3 usuario-grupo">\
                        <div class="form-group">\
                        <label class="control-label form-control-sm">Usuario</label>\
                        <select name="usuario[]" id="usuario${n}" class="form-control form-control-sm">\
                            ${usuarioOptions}\
                        </select>\
                        <input name="id_usuario_detalle[]" id="id_usuario_detalle${n}" class="form-control form-control-sm" value="${usuario.id}" type="hidden">
                    </div>\
                </div>`;
                
                contenedorUsuarios.append(row);
                n++;
            });
        }
    });
}

function AddFila(){
    let n = 1;
    // Crear un nuevo div para el grupo de usuario
    var newDiv = document.createElement('div');
    newDiv.className = 'col-lg-3 usuario-grupo';
    
        
    // Crear el HTML interno del nuevo div
    newDiv.innerHTML = `
        <div class="form-group">
            <label class="control-label form-control-sm">Usuario</label>
            <select name="usuario[]" id="usuario${n}" class="form-control form-control-sm">
                <option value="">--Seleccionar--</option>
                <?php foreach ($user as $row) { ?>
                <option value="<?php echo $row->id ?>"><?php echo $row->name ?></option>
                <?php } ?>
            </select>
            <input name="id_usuario_detalle[]" id="id_usuario_detalle${n}" class="form-control form-control-sm" value="0" type="hidden">
        </div>`;
    
    // Agregar el nuevo div al contenedor
    document.getElementById('contenedor-usuarios').appendChild(newDiv);
    n++;
}

function editarPuesto(id){

	$.ajax({
		url: '/concurso/obtener_puesto/'+id,
		dataType: "json",
		success: function(result){
			//alert(result);
			console.log(result);
			$('#id').val(result.id);
			$('#id_tipo_plaza').val(result.id_tipo_plaza);
			$('#numero_plazas').val(result.numero_plazas);
		}
	});
}

function eliminarPuesto(id){
	
    bootbox.confirm({ 
        size: "small",
        message: "&iquest;Deseas eliminar el Puesto?", 
        callback: function(result){
            if (result==true) {
                fn_eliminar_puesto(id);
            }
        }
    });
    //$(".modal-dialog").css("width","30%");
}

function fn_eliminar_puesto(id){
	
	$.ajax({
        url: "/concurso/eliminar_puesto/"+id,
        type: "GET",
        success: function (result) {
            datatablenewRequisito();
        }
    });
}


function validacion(){
    
    var msg = "";
    var cobservaciones=$("#frmComentar #cobservaciones").val();
    
    if(cobservaciones==""){msg+="Debe ingresar una Observacion <br>";}
    
    if(msg!=""){
        bootbox.alert(msg); 
        return false;
    }
}

function limpiar(){
	$('#id').val("0");
	$('#id_tipo_documento').val("");
	$('#denominacion').val("");
	$('#img_foto').val("");
}

function fn_save_almacen(){
    
	var _token = $('#_token').val();
	var id = $('#id').val();
	var codigo = $('#codigo').val();
	var denominacion = $('#denominacion').val();
	var distrito = $('#distrito').val();
	var direccion = $('#direccion').val();
    var encargado = $('#encargado').val();
    var usuario = $('#usuario').val();
    var telefono = $('#telefono').val();
    var id_sede = $('#id_sede').val();
	
	$.ajax({
        url: "/almacenes/send_almacen",
        type: "POST",
        data : $("#frmAlmacen").serialize(),
        success: function (result) {
            $('#openOverlayOpc').modal('hide');
            bootbox.alert("Se guard&oacute; satisfactoriamente"); 
            //window.location.reload();
            datatablenew();
            //limpiar();
                            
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
			
			<div class="card-header" style="padding:5px!important;padding-left:20px!important">
				Registrar Almacenes
			</div>
			
            <div class="card-body">
            <form method="post" action="#" id="frmAlmacen" name="frmAlmacen">

                <div class="row">

                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top:5px;padding-bottom:20px">
                            
                            <input type="hidden" name="_token" id="_token" value="{{ csrf_token() }}">
                            <input type="hidden" name="id" id="id" value="<?php echo $id?>">
                            
                            <div class="row" style="padding-left:10px">
                                
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label class="control-label form-control-sm">C&oacute;digo</label>
                                        <input id="codigo" name="codigo" on class="form-control form-control-sm"  value="<?php echo $codigo[0]->codigo?>" type="text" readonly="readonly">
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label class="control-label form-control-sm">Denominaci&oacute;n</label>
                                        <input id="denominacion" name="denominacion" on class="form-control form-control-sm"  value="<?php echo $almacen->denominacion?>" type="text" >
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label class="control-label form-control-sm">Sigla</label>
                                        <input id="sigla" name="sigla" on class="form-control form-control-sm"  value="<?php echo $almacen->sigla?>" type="text" >
                                    
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label class="control-label form-control-sm">Sede</label>
                                        <select name="sede" id="sede" class="form-control form-control-sm" onchange="">
                                            <option value="">--Seleccionar--</option>
                                            <?php
                                            foreach ($sede as $row){?>
                                                <option value="<?php echo $row->id ?>" <?php if($row->id==$almacen->id_sede)echo "selected='selected'"?>><?php echo $row->denominacion ?></option>
                                                <?php 
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row" style="padding-left:10px">
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label class="control-label form-control-sm">Departamento</label>
                                        <select name="departamento" id="departamento" onChange="obtenerProvincia()" class="form-control form-control-sm">
                                            <?php if($id>0){ ?> 
                                            <option value="">--Seleccionar--</option>
                                            <?php
                                            foreach ($departamento as $row) {?>
                                            <option value="<?php echo $row->id_departamento?>" <?php if($row->id_departamento==substr($almacen->id_ubigeo ?? '',0,2))echo "selected='selected'"?>><?php echo $row->desc_ubigeo ?></option>
                                            <?php 
                                            }
                                            }else{?>
                                            <option value="">--Seleccionar--</option>
                                                <?php
                                                foreach ($departamento as $row) {
                                                ?>
                                                <option value="<?php echo $row->id_departamento?>"><?php echo $row->desc_ubigeo ?></option>
                                                <?php 
                                                    
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label class="control-label form-control-sm">Provincia</label>
                                        <select name="provincia" id="provincia" class="form-control form-control-sm" onchange="obtenerDistrito()">
                                            <option value="">--Seleccionar--</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label class="control-label form-control-sm">Distrito</label>
                                        <select name="distrito" id="distrito" class="form-control form-control-sm" onchange="">
                                            <option value="">--Seleccionar--</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="control-label form-control-sm">Direcci&oacute;n</label>
                                        <input id="direccion" name="direccion" on class="form-control form-control-sm"  value="<?php echo $almacen->direccion?>" type="text" >
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label class="control-label form-control-sm">T&eacute;lefono</label>
                                        <input id="telefono" name="telefono" on class="form-control form-control-sm"  value="<?php echo $almacen->telefono?>" type="text">
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label class="control-label form-control-sm">Encargado</label>
                                        <input id="encargado" name="encargado" on class="form-control form-control-sm"  value="<?php echo $almacen->encargado?>" type="text">
                                    </div>
                                </div>
                            </div>
                            <div id="contenedor-usuarios" class="row" style="padding-left:10px">
                                <!--<div class="col-lg-3 usuario-grupo">
                                    <div class="form-group">
                                        <label class="control-label form-control-sm">Usuario</label>
                                        <select name="usuario[]" id="usuario" onChange="" class="form-control form-control-sm">
                                            <option value="">--Seleccionar--</option>
                                            <?php
                                            //foreach ($user as $row) {?>
                                            <option value="<?php //echo $row->id?>" <?php //if($row->id==$almacen_usuario->id_user)echo "selected='selected'"?>><?php //echo $row->name ?></option>
                                            <?php 
                                            //}
                                            ?>
                                        </select>
                                    </div>
                                </div>-->
                            </div>
                                <div style="margin-top:37px" class="form-group">
                                    <div class="col-sm-12 controls">
                                        <div class="btn-group btn-group-sm float-right" role="group" aria-label="Log Viewer Actions">
                                            <!--<a href="javascript:void(0)" onClick="AddFila()" class="btn btn-sm btn-success">Agregar</a>-->
                                            <button type="button" class="btn btn-sm btn-clasico-blanco btn-agregar" data-toggle="modal" onclick="AddFila()">
                                                <i class="fas fa-plus-circle" style="font-size:18px;"></i> Agregar
                                            </button>
                                        <!--</div>-->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div style="margin-top:15px" class="form-group">
                            <div class="col-sm-12 controls">
                                <div class="btn-group btn-group-sm float-right" role="group" aria-label="Log Viewer Actions">
                                    <!--<a href="javascript:void(0)" onClick="fn_save_almacen()" class="btn btn-sm btn-success">Registrar</a>-->
                                    <button type="button" style="font-size:12px;margin-left:10px" class="btn btn-sm btn-clasico btn-nuevo" data-toggle="modal" onclick="fn_save_almacen()">
                                        <i class="fas fa-save" style="font-size:18px;"></i> Guardar
                                    </button>
                                </div>   
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /.box -->
                </form>
            </div>
            <!--/.col (left) -->
        </div>
        <!-- /.row -->
    </section>
<!-- /.content -->
</div>
<!-- /.content-wrapper -->

    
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

