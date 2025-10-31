		<div class="container">
			<div class="row">
			        <div class="col-lg-10 col-lg-offset-2">
			            <div class="page-header">
			                <h3><i class="glyphicon glyphicon-user"></i> Usuarios <button type="button" class="btn btn-info pull-right" id="nuevo" title='Nuevo usuario'><i class="glyphicon glyphicon-file"></i> Nuevo</button></h3> 
			            </div>
			        </div>
    		</div>
    		<div id="resultado"></div>
	    	<div id="listar_datos">
	    		<table cellpadding="0" cellspacing="0" border="0" class="table table-striped table-bordered" id="lista">
					<thead>
						<tr>
							<th width="4%">Número</th>
							<th width="30%">Nombre y Apellidos</th>
							<th width="25%">Correo Electrónico</th>
							<th width="8%">Activo</th>
							<th width="15%">Fecha</th>
							<th width="18%">Acción</th>
						</tr>
					</thead>
				</table>
			</div>
		</div>	
    	<!-- The modal -->
	    <div class="modal fade" id="mantenimiento">
	        <div class="modal-dialog">
	            <div class="modal-content">
	                <div class="modal-header modal-header-info">
	                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
	                    <h4 class="modal-title"><i class="glyphicon glyphicon-globe"></i> Usuarios</h4>
	                </div>
	                <div class="modal-body">
	                    <form id="formulario" method="post" class="form-horizontal" action="#">
			                <div class="form-group">
			                    <label class="col-lg-4 control-label">Nombres y Apellidos:</label>
			                    <div class="col-lg-7">
			                        <input type="text" class="form-control" name="nombres_apellidos" id="nombres_apellidos" placeholder="Nombres y Apellidos" />			                        
			                    </div>			                    
			                </div>

			                <div id="grupo" class="form-group">
			                    <label class="col-lg-4 control-label">Correo electrónico:</label>
			                    <div class="col-lg-6">
			                        <input type="text" class="form-control" name="correo_electronico" id="correo_electronico" placeholder="Correo electrónico" maxlength="100" />
			                    </div>
			                </div>

			                <div class="form-group">
			                    <label class="col-lg-4 control-label">Contraseña:</label>
			                    <div class="col-lg-4">
			                        <input type="password" class="form-control" name="contraseña" id="contraseña" placeholder="Contraseña" maxlength="50" />
			                    </div>
			                </div>			                

			                <div class="form-group">
			                    <label class="col-lg-4 control-label">Repetir Contraseña:</label>
			                    <div class="col-lg-6">
			                        <input type="password" class="form-control" name="repetir_contraseña" id="repetir_contraseña" placeholder="Repetir Contraseña" maxlength="50" />
			                    </div>
			                </div>

			                <div class="form-group">
			                    <label class="col-lg-4 control-label">Fecha:</label>
			                    <div class="col-lg-4">
			                        <div id="fecha" class="input-group date">
								    	<input data-format="dd/MM/yyyy" type="text" class="form-control" disabled>
								    	<span class="input-group-addon add-on">
                        					<span class="glyphicon glyphicon-calendar"></span>
                    					</span>
								  	</div>
			                    </div>
			                    <label class="col-lg-2 control-label">Activo:</label>
			                    <div class="col-lg-2">
			                        <input type="checkbox" class="checkbox" name="activo" id="activo" checked/>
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
		
		function fecha_actual()
		{
			var fecha = $("#fecha").data('datetimepicker'); 
			var f = new Date();
			var fechaactual =f.getDate()+"/"+(f.getMonth()+1)+"/"+f.getFullYear();
			fecha.setDate(fechaactual);
		}

		function limpiar()
		{
			$("#modal_resultado").html("");
			$('#formulario').data('bootstrapValidator').resetForm(true);
			$("#agregar").html("<i class='glyphicon glyphicon-plus'></i> Agregar");
			$("#limpiar").attr("style","");
			fecha_actual();
		}	

		function listar(){$.ajax({url: '/usuarios/listar',type: 'GET',dataType: 'json',success: function (data) { actualizar_tabla(data);}});}

		function actualizar_tabla(data)
		{
			var español = 
			{
				"bJQueryUI": true,
				"bProcessing": false,//"bServerSide": true, -- no poner este función
	    		"aaData": data,
	        	"aoColumnDefs": [
				{
					"aTargets": [0], 
					"mData": "j"
				},
				{
					"aTargets": [1], 
					"mData": "nombres_apellidos"
				},
				{
					"aTargets": [2], 
					"mData": "correo_electronico"
				},
				{
					"aTargets": [3], 
					"mData": "activo"
				},
				{
					"aTargets": [4], 
					"mData": "fecha"
				},
				{
					"aTargets": [5], 
					"bSearchable": false,
           			"bSortable": false,
           			"bSort": false,
           			"mData": "codigo",
           			"mRender": function (e) {
               			return "<button id='"+e+"' class='btn btn-success btn-xs' title='Editar usuario'><i class='glyphicon glyphicon-edit'></i> Editar</button> &nbsp;<button id='"+e+"' class='btn btn-danger btn-xs' title='Eliminar usuario'><i class='glyphicon glyphicon-trash'></i> Eliminar</button>";
           			}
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
					"oPaginate": {
						"sFirst": "Primero",
						"sLast": "Ultimo",
						"sNext": "Siguiente",
						"sPrevious": "Anterior"
					}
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
						$.post(v.url+"usuarios/eliminar", {id: v.id,codigo: codigo},function(data){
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
			
				$.ajax({url: '/usuarios/buscar/'+codigo,type: 'GET',dataType: 'json',success: function(data){
					if(data.length > 0)
					{
						$("#nombres_apellidos").val(data[0].nombres_apellidos);
						$("#correo_electronico").val(data[0].correo_electronico);
						$("#contraseña").val(data[0].contraseña);
						$('#activo').prop('checked',data[0].activo == 1 ? true : false);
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
    	});

		$(function()
		{	
			$("#fecha").datetimepicker({format: "dd/MM/yyyy",pickTime: false}).on('changeDate', function(ev){
 			$('#fecha').datetimepicker('hide');}).css("z-index","0");
			fecha_actual();	
			listar();		

		    $('#formulario').bootstrapValidator({
		        message: 'Este valor no es válido',
		        excluded: ':disabled',
		        feedbackIcons: {
		            valid: 'glyphicon glyphicon-ok',
		            invalid: 'glyphicon glyphicon-remove',
		            validating: 'glyphicon glyphicon-refresh'
		        },
		        fields: {
		            nombres_apellidos: {
		                validators: {
		                    notEmpty: {
		                        message: 'Se requiere que Nombres y Apellidos no puede estar vacío.'
		                    },
		                    stringLength: {
		                        min: 6,
		                        max: 500,
		                        message: 'El título debe ser mayor de 6 y menos de 500 caracteres de longitud.'
		                    }
		                }
		            },
					correo_electronico: {
			            validators: {
			                notEmpty: {
			                    message: 'Se requiere que la dirección de correo electrónico no puede estar vacío.'
			                },
			                emailAddress: {
			                    message: 'La entrada no es una dirección de correo electrónico válida.'
			                },
			                stringLength: {
		                        min: 6,
		                        max: 100,
		                        message: 'El correo eletrónico debe ser mayor de 6 y menos de 100 caracteres de longitud.'
		                    }
			            }
					},
					contraseña: {
		                validators: {
		                    notEmpty: {
		                        message: 'Se requiere que la contraseña no puede estar vacío.'
		                    },
		                    stringLength: {
		                        min: 4,
		                        max: 50,
		                        message: 'la contraseña debe ser mayor de 4 y menos de 100 caracteres de longitud.'
		                    }
		                }
		            }
		        }
		    });
		});

		$('#mantenimiento').on('shown.bs.modal',function(){$('#formulario').find('[name="nombres_apellidos"]').focus();}).on('hidden.bs.modal', function(){$('#formulario').bootstrapValidator('resetForm', true);});

		$("#nuevo").click(function()
		{			
			$("#mantenimiento").modal('show');					
			limpiar();
		});

		$('#agregar').click(function()
		{
			$('#formulario').bootstrapValidator('validate');
			var esvalido = $('#formulario').data('bootstrapValidator').isValid();
			if(esvalido)
			{
				var v_nombres_apellidos = $('#nombres_apellidos').val();
				var v_correo_electronico = $('#correo_electronico').val();
				var v_contraseña = $("#contraseña").val();
				var v_fecha = $("#fecha").find("input").val();
				var v_dia = v_fecha.substr(0,2);
				var v_mes = v_fecha.substr(3,2);
				var v_año = v_fecha.substr(6,4);
				v_fecha = v_año +"-"+v_mes+"-"+v_dia;
				var v_activo = ($('#activo').is(':checked'))?1:0;

				var datos = new FormData();
				datos.append('id',v.id);
				datos.append('nombres_apellidos',v_nombres_apellidos);
				datos.append('correo_electronico',v_correo_electronico);	
				datos.append('contraseña',v_contraseña);				
				datos.append('fecha',v_fecha);
				datos.append('activo',v_activo);

				if($("#agregar").text() == " Agregar")
				{
					$.ajax({
				        url: v.url+'usuarios/agregar',
				        type: 'POST',
				        data: datos,
				        cache: false,
				        processData: false,
						contentType: false,
				        dataType: 'json',
				    	beforeSend: function(){$("#agregar").html("<center><img src='"+v.url+"public/img/cargar_rojo.gif' alt='' height='15'> Agregando...</center>");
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
								$('#formulario').find('[name="nombres_apellidos"]').focus();	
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
					datos.append('codigo',codigo);
					$.ajax({
				        url: v.url+'usuarios/actualizar',
				        type: 'POST',
				        data: datos,
				        cache: false,
				        processData: false,
						contentType: false,
				        dataType: 'json',
				        beforeSend: function(){$("#agregar").html("<center><img src='"+v.url+"public/img/cargar_rojo.gif' alt='' height='15'> Actualizando...</center>");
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