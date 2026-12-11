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
    max-width:30%!important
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

    datatableTiendaDetalle();

	$("#empresa").select2({ width: '100%' });

    if($('#id').val()>0){
        obtenerProvinciaContacto();
		obtenerDatosUbigeoContacto();
	}
	 
});

function limpiar(){
	$('#id').val("0");
	$('#id_tipo_documento').val("");
	$('#denominacion').val("");
	$('#img_foto').val("");
}

function fn_save_tienda(){

    $('#denominacion').val($('#denominacion').val().toUpperCase());
	
	$.ajax({
			url: "/tiendas/send_tienda",
            type: "POST",
            data : $("#frmTienda").serialize(),
			success: function (result) {
				
                datatablenew();
				/*datatableTiendaDetalle();
                if($('#id').val()==0){
                    $('#denominacion').val("");
                }*/
                $('#openOverlayOpc').modal('hide');
            },
    });
}

function datatableTiendaDetalle(){
	
	var empresa =  $('#empresa').val();
	
    $("#tblTablaTiendaDetalle tbody").html("");
	$.ajax({
			url: "/tiendas/obtener_datos_tienda/"+empresa,
			type: "GET",
			success: function (result) {
					$("#tblTablaTiendaDetalle tbody").html(result);
			}
	});
}

function obtenerProvinciaContacto(){
	
	var id = $('#departamento_contacto').val();
	if(id=="")return false;
	$('#provincia_contacto').attr("disabled",true);
	$('#distrito_contacto').attr("disabled",true);
	
	var msgLoader = "";
	msgLoader = "Procesando, espere un momento por favor";
	var heightBrowser = $(window).width()/2;
	$('.loader').css("opacity","0.8").css("height",heightBrowser).html("<div id='Grd1_wrapper' class='dataTables_wrapper'><div id='Grd1_processing' class='dataTables_processing panel-default'>"+msgLoader+"</div></div>");
    $('.loader').show();
	
	$.ajax({
		url: '/almacenes/obtener_provincia/'+id,
		dataType: "json",
		success: function(result){
			var option = "<option value='' selected='selected'>--Seleccionar--</option>";
			$('#provincia_contacto').html("");
			$(result).each(function (ii, oo) {
				option += "<option value='"+oo.id_provincia+"'>"+oo.desc_ubigeo+"</option>";
			});
			$('#provincia_contacto').html(option);
			
			var option2 = "<option value=''>--Seleccionar--</option>";
			$('#distrito_contacto').html(option2);
			
			$('#provincia_contacto').attr("disabled",false);
			$('#distrito_contacto').attr("disabled",false);
			
			$('.loader').hide();
		}
	});
}

function obtenerDistritoContacto(){
	
	var id_departamento = $('#departamento_contacto').val();
	var id = $('#provincia_contacto').val();
	if(id=="")return false;
	$('#distrito_contacto').attr("disabled",true);
	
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
			$('#distrito_contacto').html("");
			$(result).each(function (ii, oo) {
				option += "<option value='"+oo.id_ubigeo+"'>"+oo.desc_ubigeo+"</option>";
			});
			$('#distrito_contacto').html(option);
			
			$('#distrito_contacto').attr("disabled",false);
			$('.loader').hide();
		}
	});
}

function obtenerDatosUbigeoContacto(){

    var id = $('#id').val();

    $.ajax({
        url: '/tienda/obtener_provincia_distrito/'+id,
        dataType: "json",
        success: function(result){
            
            //alert(result[0].provincia_partida);

            $('#provincia_contacto').val(result[0].provincia_partida);

            obtenerDistritoContacto_(function(){

                $('#distrito_contacto').val(result[0].distrito_partida);

            });
        }
    });
}

function obtenerDistritoContacto_(callback){

    var departamento = $('#departamento_contacto').val();
    var id = $('#provincia_contacto').val();
    if(id=="")return false;
    $('#distrito_contacto').attr("disabled",true);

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
            $('#distrito_contacto').html("");
            $(result).each(function (ii, oo) {
                option += "<option value='"+oo.id_ubigeo+"'>"+oo.desc_ubigeo+"</option>";
            });
            $('#distrito_contacto').html(option);
            
            $('#distrito_contacto').attr("disabled",false);
            $('.loader').hide();

            callback();
        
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
                    Registrar Tiendas
                </div>
                
                <div class="card-body">
                <form method="post" action="#" id="frmTienda" name="frmTienda">

                    <div class="row">

                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top:5px;padding-bottom:20px">
                                
                            <input type="hidden" name="_token" id="_token" value="{{ csrf_token() }}">
                            <input type="hidden" name="id" id="id" value="<?php echo $id?>">
                            
                            <div class="row" style="padding-left:10px">

                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label class="control-label form-control-sm">Empresa</label>
                                        <select name="empresa" id="empresa" class="form-control form-control-sm" onchange="datatableTiendaDetalle()">
                                            <option value="">--Seleccionar--</option>
                                            <?php
                                            foreach ($empresa as $row){?>
                                                <option value="<?php echo $row->id ?>" <?php if($row->id==$tienda_detalle->id_empresa)echo "selected='selected'"?>><?php echo $row->razon_social ?></option>
                                             <?php 
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <input type="hidden" name="id_tienda" id="id_tienda" value="<?php echo $tienda_detalle->id_tienda?>">
                                        <label class="control-label form-control-sm">Denominaci&oacute;n</label>
                                        <input id="denominacion" name="denominacion" on class="form-control form-control-sm"  value="<?php echo $tienda->denominacion?>" type="text" style="text-transform: uppercase;">
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label class="control-label form-control-sm">N&uacute;mero Tienda</label>
                                        <input id="numero_tienda" name="numero_tienda" on class="form-control form-control-sm"  value="<?php echo $tienda->numero_tienda?>" type="text" style="text-transform: uppercase;">
                                    </div>
                                </div>

                                <div class="col-lg-8">
                                    <div class="form-group">
                                        <label class="control-label form-control-sm">Tienda TMH</label>
                                        <input id="tienda_tmh" name="tienda_tmh" on class="form-control form-control-sm"  value="<?php echo $tienda->tienda_tmh?>" type="text" style="text-transform: uppercase;">
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="control-label form-control-sm">Zona</label>
                                        <select name="zona" id="zona" class="form-control form-control-sm">
                                            <option value="">--Seleccionar--</option>
                                            <?php
                                            foreach ($zona as $row){?>
                                                <option value="<?php echo $row->codigo ?>" <?php if($row->codigo==$tienda->id_zona)echo "selected='selected'"?>><?php echo $row->denominacion ?></option>
                                             <?php 
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="control-label form-control-sm">Tienda S-M</label>
                                        <select name="tienda_sm" id="tienda_sm" class="form-control form-control-sm">
                                            <option value="">--Seleccionar--</option>
                                            <?php
                                            foreach ($tienda_s_m as $row){?>
                                                <option value="<?php echo $row->codigo ?>" <?php if($row->codigo==$tienda->id_tienda_s_m)echo "selected='selected'"?>><?php echo $row->denominacion ?></option>
                                             <?php 
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="control-label form-control-sm">Zona Espec&iacute;fica</label>
                                        <select name="zona_especifica" id="zona_especifica" class="form-control form-control-sm">
                                            <option value="">--Seleccionar--</option>
                                            <?php
                                            foreach ($zona_especifica as $row){?>
                                                <option value="<?php echo $row->codigo ?>" <?php if($row->codigo==$tienda->id_zona_especifica)echo "selected='selected'"?>><?php echo $row->denominacion ?></option>
                                             <?php 
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="control-label form-control-sm">Departamento</label>
                                        <select name="departamento_contacto" id="departamento_contacto" onChange="obtenerProvinciaContacto()" class="form-control form-control-sm">
                                            <?php if($id>0){ ?> 
                                            <option value="">--Seleccionar--</option>
                                            <?php
                                            foreach ($departamento as $row) {?>
                                            <option value="<?php echo $row->id_departamento?>" <?php if($row->id_departamento==substr($tienda->id_ubigeo ?? '',0,2))echo "selected='selected'"?>><?php echo $row->desc_ubigeo ?></option>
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
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="control-label form-control-sm">Provincia</label>
                                        <select name="provincia_contacto" id="provincia_contacto" class="form-control form-control-sm" onchange="obtenerDistritoContacto()">
                                            <option value="">--Seleccionar--</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="control-label form-control-sm">Distrito</label>
                                        <select name="distrito_contacto" id="distrito_contacto" class="form-control form-control-sm" onchange="">
                                            <option value="">--Seleccionar--</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label class="control-label form-control-sm">Direcci&oacute;n</label>
                                        <input id="direccion" name="direccion" on class="form-control form-control-sm"  value="<?php echo $tienda->direccion?>" type="text" style="text-transform: uppercase;">
                                    </div>
                                </div>
                            </div>
                        </div>
                        </div>
                        <div style="margin-top:15px" class="form-group">
                            <div class="col-sm-12 controls">
                                <div class="btn-group btn-group-sm float-right" role="group" aria-label="Log Viewer Actions">
                                    <!--<a href="javascript:void(0)" onClick="fn_save_tienda()" class="btn btn-sm btn-success" style="margin-right: 15px;">Guardar</a>-->
                                    <button type="button" style="font-size:12px;margin-left:10px" class="btn btn-sm btn-clasico btn-nuevo" data-toggle="modal" onclick="fn_save_tienda()">
                                        <i class="fas fa-save" style="font-size:18px;"></i> Guardar
                                    </button>
								<!--<a href="javascript:void(0)" onClick="$('#openOverlayOpc').modal('hide');window.location.reload();" class="btn btn-md btn-warning">Cerrar</a>-->
                                <button type="button" style="font-size:12px;margin-left:10px" class="btn btn-sm btn-clasico btn-cerrar" data-toggle="modal" onclick="$('#openOverlayOpc').modal('hide');window.location.reload();">
                                    <i class="fas fa-times-circle" style="font-size:18px;"></i> Cerrar
                                </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--<div class="card-body">

						<div class="table-responsive">
						<table id="tblTablaTiendaDetalle" class="table table-hover table-sm">
							<thead>
							<tr style="font-size:13px">
								<th>Id</th>
                                <th>Denominaci&oacute;n</th>
							</tr>
							</thead>
							<tbody>
							</tbody>
						</table>
						</div>
					</div>-->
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

