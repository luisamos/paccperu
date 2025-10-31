<div class="container">
			<div class="row">
			        <div class="col-lg-10 col-lg-offset-2">
			            <div class="page-header">
			                <h3><i class="glyphicon glyphicon-chevron-right"></i> Galería: <strong><?php echo substr($titulo,0,60);?> ...</strong><button type="button" class="btn btn-info pull-right" id="nuevo" title="Nueva fotografía"><i class="glyphicon glyphicon-file"></i> Nuevo</button></h3> 
			            </div>
			        </div>
    		</div>
    		<div id="resultado"></div>
	    	<div id="listar_datos">
	    		<table cellpadding="0" cellspacing="0" border="0" class="table table-striped table-bordered" id="lista">
					<thead>
						<tr>
							<th width="10%">N°</th>							
							<th width="50%">Fotografía</th>							
							<th width="20%">fecha</th>
							<th width="20%">Acción</th>
						</tr>
					</thead>
				</table>
			</div>
		</div>	    	
    	<!-- The modal -->
	    <div class="modal fade" id="mantenimiento">
	        <div class="modal-dialog modal-lg">
	            <div class="modal-content">
	                <div class="modal-header modal-header-warning">	                    
	                    <h4 class="modal-list"><i class="glyphicon glyphicon-chevron-right"></i> Fotografías<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button></h4>
	                </div>
	                <div class="modal-body">
	                    <form id="formulario" method="post" class="form-horizontal" action="#">
			                
	                		<div class="form-group">
								<label class="col-lg-2 control-label">Fotografia:</label>
								<div class="col-lg-10" id="caratula"></div>
								<label class="col-lg-2 control-label"></label>
								<div class="col-lg-10">
									<input type="file" class="form-control" name="url_caratula" id="url_caratula"/>
									<span class="help-block">Eliga una imagen (jpg, png, tiff, etc).</span>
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
		var v = {url: '<?php echo $this->config->item('base_url');?>',id: '<?php echo $this->security->get_csrf_hash();?>'},padre = <?php echo $padre;?>,codigo = 0;
		$("#005").addClass("active");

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
			fecha_actual();			
		}

		function listar(){$.ajax({url: '/galeria_imagenes/listar_fotografia/'+padre,type: 'GET',dataType: 'json',success: function(data){actualizar_tabla(data);}});}			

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
					"mData": function (data, type, row, meta) {return "<img width='120' height='100' src='"+v.url+data.url_caratula+"?'"+Math.floor(Math.random()*1000)+"></img>";}
				},
				{
					"aTargets": [2], 
					"mData": "fecha"
				},
				{
					"aTargets": [3], 
					"bSearchable": false,
           			"bSortable": false,
           			"bSort": false,
           			"mData": "codigo",
           			"mRender": function (e) {return "<button id='"+e+"' class='btn btn-success btn-xs' title='Editar fotografía'><i class='glyphicon glyphicon-edit'></i> Editar</button> &nbsp;<button id='"+e+"' class='btn btn-danger btn-xs' title='Eliminar fotografía'><i class='glyphicon glyphicon-trash'></i> Eliminar</button>";}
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
			$("div.dataTables_length select").addClass("form-control btn btn-primary");	
		}

		$('#lista').on( 'click', 'button', function (e) {
			codigo = $(this).attr('id');
			if ($(this).text() == ' Eliminar')
			{
				bootbox.confirm("¿Seguro que desea eliminar?", function(resultado)
				{		
					if(resultado)	
					{
						$.post(v.url+"galeria_imagenes/eliminar", {id: v.id,codigo: codigo},function(data)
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
			
				$.ajax({url: '/galeria_imagenes/buscar_fotografia/'+codigo,type: 'GET',dataType: 'json',success: function(data){
					if(data.length > 0)
					{						
						if(data[0].url_caratula != "")
						{
							var img = "<p><img src='"+v.url+data[0].url_caratula+"?"+Math.floor(Math.random()*1000)+"' class='img-eventos'></p>";
							$("#caratula").html(img);							
						}
						$(":file").filestyle('clear');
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

    	$(function(){
    		$(":file").filestyle({buttonName: "btn-info",buttonBefore: true,buttonText:' Seleccionar archivo',placeholder: "No se eligió archivo"});	
			$("#fecha").datetimepicker({format: "dd/MM/yyyy",pickTime: false}).on('changeDate', function(ev){
 			$('#fecha').datetimepicker('hide');}).css("z-index","0");
			fecha_actual();
			listar();

		    $('#formulario').bootstrapValidator({
		        message: 'Este valor no es válido',
		        excluded: ':disabled',
		        feedbackIcons: {valid: 'glyphicon glyphicon-ok',invalid: 'glyphicon glyphicon-remove',validating: 'glyphicon glyphicon-refresh'},
		        fields: {
					url_caratula: {
                		validators: {
                    		file: {
                        		extension: 'jpeg,jpg,png,gif',
                        		type: 'image/jpeg,image/png,image/gif',
                        		message: 'Por favor, elija una carátula en formato (png, jpg, jpeg, gif).'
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
				var v_url_caratula = document.getElementById("url_caratula");
				var v_fecha = $("#fecha").find("input").val();
				var v_dia = v_fecha.substr(0,2);
				var v_mes = v_fecha.substr(3,2);
				var v_año = v_fecha.substr(6,4);
				v_fecha = v_año +"-"+v_mes+"-"+v_dia;				

				var datos = new FormData();
				datos.append('id',v.id);
				datos.append('url_caratula',v_url_caratula.files[0]);	
				datos.append('fecha',v_fecha);
				
				if($("#agregar").text() == " Agregar")
				{
					datos.append('padre',padre);
					$.ajax({
				        url: v.url+'galeria_imagenes/agregar_fotografia',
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
				        url: v.url+'galeria_imagenes/actualizar_fotografia',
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