<div class="container">
			<div class="row">
			        <div class="col-lg-10 col-lg-offset-2">
			            <div class="page-header">
			                <h3><i class="glyphicon glyphicon-list"></i> Diplomados y/o Cursos <button type="button" class="btn btn-info pull-right" id="nuevo" title="Nuevo diplomado y/o curso"><i class="glyphicon glyphicon-file"></i> Nuevo</button></h3> 
			            </div>
			        </div>
    		</div>
    		<div id="resultado"></div>
	    	<div id="listar_datos">
	    		<table cellpadding="0" cellspacing="0" border="0" class="table table-striped table-bordered" id="lista">
					<thead>
						<tr>
							<th width="5%">N°</th>
							<th width="25%">Título</th>
							<th width="10%">N° Módulos</th>							
							<th width="8%">Tipo</th>
							<th width="10%">Idioma</th>
							<th width="13%">Fecha</th>
							<th width="10%">Sesión</th>
							<th width="17%">Acción</th>
						</tr>
					</thead>
				</table>
			</div>
		</div>	    	
    	<!-- The modal -->
	    <div class="modal fade" id="mantenimiento">
	        <div class="modal-dialog modal-lg">
	            <div class="modal-content">
	                <div class="modal-header modal-header-success">	                    
	                    <h4 class="modal-list"><i class="glyphicon glyphicon-list"></i> Diplomados y/o Cursos<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button></h4>
	                </div>
	                <div class="modal-body">
	                    <form id="formulario" method="post" class="form-horizontal" action="#">
			                <div class="form-group">
			                    <label class="col-lg-2 control-label">Título:</label>
			                    <div class="col-lg-10">
			                        <input type="text" class="form-control" name="titulo" id="titulo" placeholder="Título" />			                        
			                    </div>			                    
			                </div>

			                <div class="form-group">
			                    <label class="col-lg-2 control-label">Descripción:</label>
			                    <div class="col-lg-10">
			                        <textarea rows="2" class="form-control" name="descripcion" id="descripcion" placeholder="Descripción"/></textarea>
			                    </div>
			                </div>

							<div class="form-group">
								<label class="col-lg-2 control-label">Carátula:</label>
								<div class="col-lg-10" id="caratula">
								</div>
								<label class="col-lg-2 control-label"></label>
								<div class="col-lg-10">
									<input type="file" class="form-control" name="url_caratula" id="url_caratula" />
									<span class="help-block">Eliga una imagen (jpg, png, tiff, etc).</span>
								</div>
							</div>

							<div class="form-group">
			                    <label class="col-lg-2 control-label">N° de Modulos:</label>
			                    <div class="col-lg-2">
			                        <input type="text" class="form-control" id="modulo" name="modulo" placeholder="1" maxlength="2">
			                    </div>			                    
			                </div>

							<div class="form-group">
								<label class="col-lg-2 control-label">Tipo:</label>
								<div class="col-lg-3">
									<select id="tipo" name="tipo" class="form-control">			
										<option value="2">Diplomados</option>
										<option value="3">Cursos</option>			
									</select>
								</div>

								<div class="form-group">
									<label class="col-lg-2 control-label">Idioma:</label>
									<div class="col-lg-3">
										<select id="idioma" name="idioma" class="form-control">
											<option id="Español">Español</option>
	  										<option id="Ingles">Ingles</option>
										</select>								
			                		</div>	
			                	</div>
			                </div>

			                <div class="form-group">
			                    <label class="col-lg-2 control-label">Fecha:</label>
			                    <div class="col-lg-3">
			                        <div id="fecha" class="input-group date">
								    	<input data-format="dd/MM/yyyy" type="text" class="form-control" disabled>
								    	<span class="input-group-addon add-on">
                        					<span class="glyphicon glyphicon-calendar"></span>
                    					</span>
								  	</div>
			                    </div>			                    
			                </div>	
			            </form>
			            <div id="modal_resultado"></div>
	                </div>
	                <div class="modal-footer">
						<button id="agregar" type="button" class="btn btn-primary">Agregar</button>
						<button id="limpiar" type="button" class="btn btn-warning" title="Limpiar registros">Limpiar</button>
					</div>
	            </div>
	        </div>
	    </div>
		<script type="text/javascript">
		var v = {url: '<?php echo $this->config->item('base_url');?>',id: '<?php echo $this->security->get_csrf_hash();?>'},codigo = 0;

		$("#<?php echo $menu;?>").addClass("active");

		function fecha_actual()
		{
			var fecha = $("#fecha").data('datetimepicker'); 
			var f = new Date();
			var fechaactual =f.getDate() + "/" + (f.getMonth() +1) + "/" + f.getFullYear();
			fecha.setDate(fechaactual);
		}

		function limpiar()
		{			
			$("#modal_resultado").html("");
			$('#formulario').data('bootstrapValidator').resetForm(true);
			$("#agregar").html("<i class='glyphicon glyphicon-plus'></i> Agregar");
			$("#limpiar").attr("style","");
			$("#caratula").html("");			
			$(":file").filestyle('clear');
			$("select[name=tipo]").val(2);
			$("select[name=idioma]").val("Español");
			fecha_actual();
		}

		function listar(){$.ajax({url: '/diplomados_cursos/listar',type: 'GET',dataType: 'json',success: function(data){actualizar_tabla(data);}});}			

		function actualizar_tabla(data){
			var español = 
			{
				"bJQueryUI": true,
				"bProcessing": false,
	    		"aaData": data,
	        	"aoColumnDefs": [
				{
					"aTargets": [0], 
					"mData": "j"
				},
				{
					"aTargets": [1], 
					"mData": "titulo"
				},
				{
					"aTargets": [2], 
					"mData": "modulo"
				},
				{
					"aTargets": [3], 
					"mData": "tipo"
				},
				{
					"aTargets": [4], 
					"mData": "idioma"
				},
				{
					"aTargets": [5], 
					"mData": "fecha"
				},
				{
					"aTargets": [6], 
					"bSearchable": false,
           			"bSortable": false,
           			"bSort": false,
           			"mData": "codigo",
           			"mRender": function (e) {return "<button id='"+e+"' class='btn btn-warning btn-xs' title='Ir a detalles'><i class='glyphicon glyphicon-list-alt'></i> Ir</button>";}
				},
				{
					"aTargets": [7], 
					"bSearchable": false,
           			"bSortable": false,
           			"bSort": false,
           			"mData": "codigo",
           			"mRender": function (e) {return "<button id='"+e+"' class='btn btn-success btn-xs' title='Editar diplomado y/o curso'><i class='glyphicon glyphicon-edit'></i> Editar</button> &nbsp;<button id='"+e+"' class='btn btn-danger btn-xs' title='Eliminar diplomado y/o curso'><i class='glyphicon glyphicon-trash'></i> Eliminar</button>";}
				}],
				"oLanguage": {
					"sEmptyTable": "No hay datos",
					"sInfo": "Mostrando (_START_-_END_) de _TOTAL_ registros",
					"sLengthMenu": "<select>" +
							'<option value="10">10</option>' +
							'<option value="25">25</option>' +
							'<option value="50">50</option>' +
							'<option value="100">100</option>' +
							'<option value="-1">Todos</option>' +
							'</select>',
					"sLoadingRecords": "Espere un momento, cargando...",
					"sSearch": "",
					"sZeroRecords": "No hay datos con esta busqueda",
					"oPaginate": {"sFirst": "Primero","sLast": "Ultimo","sNext": "Siguiente","sPrevious": "Anterior"}
				}				
			};
			$("#lista").dataTable().fnDestroy();
			$('#lista').dataTable(español);

			$("div.dataTables_filter input").addClass("form-control").attr("placeholder","Buscar...").attr("size","40");
			$("div.dataTables_length select").addClass("form-control btn btn-primary").attr("title","Agrupar por");		
		}

		$('#lista').on( 'click', 'button', function (e) {
			codigo = $(this).attr('id');
			if ($(this).text() == ' Eliminar')
			{
				bootbox.confirm("¿Seguro que desea eliminar?", function(resultado)
				{		
					if(resultado)	
					{
						$.post(v.url+"diplomados_cursos/eliminar", {id: v.id,codigo: codigo},function(data)
						{
							if (data.title !== "error") listar();
							$("#resultado").html(data.html);
							v.id = data.id;
						}, "json");							
					}
				});			
			}
			if ($(this).text() == ' Editar')
			{
				$("#modal_resultado").html("<div></div>");
				$("#mantenimiento").modal('show');
				$("#agregar").html("<i class='glyphicon glyphicon-refresh'></i> Actualizar");				
				$("#limpiar").attr("style","display:none");			
			
				$.ajax({url: '/diplomados_cursos/buscar/'+codigo,type: 'GET',dataType: 'json',success: function(data){
					if(data.length > 0)
					{						
						$("#titulo").val(data[0].titulo);
						$("#descripcion").val(data[0].descripcion);
						if(data[0].url_caratula != "")
						{
							var img = "<p><img src='"+v.url+data[0].url_caratula+"?"+Math.floor(Math.random()*1000)+"' class='img-eventos'></p>";	
							$("#caratula").html(img);							
						}						
						$(":file").filestyle('clear');
						$("#modulo").val(data[0].modulo);
						$("select[name=tipo]").val(data[0].tipo);
						$("#idioma").val(data[0].idioma);
						var fecha = $("#fecha").data('datetimepicker'); 
						v_fecha = data[0].fecha;
						var v_dia = v_fecha.substr(8,2);
						var v_mes = v_fecha.substr(5,2);
						var v_año = v_fecha.substr(0,4);
						v_fecha = v_dia+"/"+v_mes+"/"+v_año;
						fecha.setDate(v_fecha);						
						
					}
				}});
			}
			if($(this).text() ==' Ir'){window.location.href = v.url+"gestionpacc/menu/009/"+codigo;}
    	});

    	$(function(){
    		$(":file").filestyle({buttonName: "btn-info",buttonBefore: true,buttonText:' Seleccionar 	archivo',placeholder: "No se eligió archivo"});  		
			$("#fecha").datetimepicker({format: "dd/MM/yyyy",pickTime: false}).on('changeDate', function(ev){
 			$('#fecha').datetimepicker('hide');}).css("z-index","0");
			fecha_actual();	
			listar();

		    $('#formulario').bootstrapValidator({
		        message: 'Este valor no es válido',
		        excluded: ':disabled',
		        feedbackIcons: {valid: 'glyphicon glyphicon-ok',invalid: 'glyphicon glyphicon-remove',validating: 'glyphicon glyphicon-refresh'},
		        fields: {
		            titulo: {
		                validators: {
		                    notEmpty: {
		                        message: 'Se requiere que el título no puede estar vacío.'
		                    },
		                    stringLength: {
		                        min: 6,
		                        max: 500,
		                        message: 'El título debe ser mayor de 6 y menos de 500 caracteres de longitud.'
		                    }
		                }
		            },
					descripcion: {
			            validators: {
			                notEmpty: {
			                    message: 'Se requiere que la descripción no puede estar vacío.'
			                }
			            }
					},
					url_caratula: {
                		validators: {
                    		file: {
                        		extension: 'jpeg,jpg,png,gif',
                        		type: 'image/jpeg,image/png,image/gif',
                        		message: 'Por favor, elija una carátula en formato (png, jpg, jpeg, gif).'
                    		}
                        }
                    },
                    modulo: {
                		validators: {
		                    callback: {
		                        message: 'El modulos debe ser mayó que 0 y/o menor de 20',
		                        callback: function(value, validator) {return (value > 0 && value <=20);
		                        }
		                    }
		                }
		            }
                }
		    });
		});

		$('#mantenimiento').on('shown.bs.modal',function(){$('#formulario').find('[name="titulo"]').focus();}).on('hidden.bs.modal', function(){$('#formulario').bootstrapValidator('resetForm', true);});

		$("#nuevo").click(function(){$("#mantenimiento").modal('show');limpiar();});

		$('#agregar').click(function(){
			$('#formulario').bootstrapValidator('validate');
			var esvalido = $('#formulario').data('bootstrapValidator').isValid();
			if(esvalido)
			{
				var v_titulo = $('#titulo').val();
				var v_descripcion = $('#descripcion').val();
				var v_url_caratula = document.getElementById("url_caratula");
				var v_modulo = $('#modulo').val();
				var v_tipo = $('#tipo option:selected').val();
				var v_idioma = $('#idioma option:selected').val();
				var v_fecha = $("#fecha").find("input").val();
				var v_dia = v_fecha.substr(0,2);
				var v_mes = v_fecha.substr(3,2);
				var v_año = v_fecha.substr(6,4);
				v_fecha = v_año +"-"+v_mes+"-"+v_dia;
				

				var datos = new FormData();
				datos.append('id',v.id);
				datos.append('titulo',v_titulo);
				datos.append('descripcion',v_descripcion);	
				datos.append('url_caratula',v_url_caratula.files[0]);				
				datos.append('modulo',v_modulo);				
				datos.append('tipo',v_tipo);
				datos.append('idioma',v_idioma);
				datos.append('fecha',v_fecha);
				//$("input[name='titulo_modulo[]']").each(function(i){console.log($(this).val());});

				if($("#agregar").text() == " Agregar")
				{
					$.ajax({
				        url: v.url+'diplomados_cursos/agregar',
				        type: 'POST',
				        data: datos,
				        cache: false,
				        processData: false,
						contentType: false,
				        dataType: 'json',
				        beforeSend: function(){$("#agregar").html("<center><img src='"+v.url+"public/img/cargar_rojo.gif' alt='' height='20'> Agregando...</center>");
				        $("#agregar").attr("disabled", "disabled");
				        },
				        success: function(data)
				        {
				        	v.id = data.id;
				            if (data.title == "error")
							{
								$("#mantenimiento").modal('show');
								$("#modal_resultado").html(data.html);					
								$("#agregar").removeAttr("disabled");
								$("#agregar").html("<i class='glyphicon glyphicon-plus'></i> Agregar");
								$('#formulario').find('[name="titulo"]').focus();					
							}
							else
							{
								$("#resultado").html(data.html);						
								$("#mantenimiento").modal('toggle');					
								$("#agregar").removeAttr("disabled");
								$("#agregar").html("<i class='glyphicon glyphicon-plus'></i> Agregar");
								listar();
								limpiar();
							}
				        }
				    });
				}
				else if($("#agregar").text() == " Actualizar")
				{
					$("#agregar").attr("disabled", "disabled");

					datos.append('codigo',codigo);
					$.ajax({
				        url: v.url+'diplomados_cursos/actualizar',
				        type: 'POST',
				        data: datos,
				        cache: false,
				        processData: false,
						contentType: false,
				        dataType: 'json',
				        beforeSend: function(){$("#agregar").html("<center><img src='"+v.url+"public/img/cargar_rojo.gif' alt='' height='20'> Actualizando...</center>");
				        $("#agregar").attr("disabled", "disabled");
				        },
				        success: function(data)
				        {
				        	v.id = data.id;
				            if (data.title == "error")
							{
								$("#mantenimiento").modal('show');
								$("#modal_resultado").html(data.html);						
								$("#agregar").removeAttr("disabled");
								$("#agregar").html("<i class='glyphicon glyphicon-refresh'></i> Actualizar");
								$('#formulario').find('[name="titulo"]').focus();				
							}
							else
							{
								$("#resultado").html(data.html);								
								$("#mantenimiento").modal('toggle');					
								$("#agregar").removeAttr("disabled");
								$("#agregar").html("<i class='glyphicon glyphicon-refresh'></i> Actualizar");
								listar();
								limpiar();
							}
				        }				        
				    });
				}				
			}
    	});
    	$('#limpiar').click(function(){limpiar();});
		</script>