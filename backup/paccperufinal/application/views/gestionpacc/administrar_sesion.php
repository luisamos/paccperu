<div class="container">
			<div class="row">
			        <div class="col-lg-10 col-lg-offset-2">
			            <div class="page-header">
			                <h3><i class="glyphicon glyphicon-chevron-right"></i> Sesión: <strong><?php 
			                $tipo = ($tipo==2)? "(Diplomado) ":"(Curso) ";
			                echo $tipo.substr($titulo,0,50);?>...</strong><button type="button" class="btn btn-info pull-right" id="nuevo" title="Nueva sesión"><i class="glyphicon glyphicon-file"></i> Nuevo</button></h3> 
			            </div>
			        </div>
    		</div>
    		<div id="resultado"></div>
	    	<div id="listar_datos">
	    		<table cellpadding="0" cellspacing="0" border="0" class="table table-striped table-bordered" id="lista">
					<thead>
						<tr>
							<th width="5%">N°</th>
							<th width="30%">Título</th>
							<th width="15%">Módulo</th>							
							<th width="15%">Sesión</th>
							<th width="15%">Video</th>							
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
	                    <h4 class="modal-list"><i class="glyphicon glyphicon-chevron-right"></i> Sesión<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button></h4>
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
                        		<label class="col-lg-2 control-label">Url del Video:</label>
                        		<div class="col-lg-10">
                            		<input class="form-control" type="text" name="url_caratula" id="url_caratula" placeholder="ej: https://www.youtube.com/embed/VzltGu_CXQ" />
                        		</div>
                    		</div>

							<div class="form-group">
								<label class="col-lg-2 control-label">Presentación:</label>
								<div class="col-lg-10" id="pdf">
								</div>
								<label class="col-lg-2 control-label"></label>
								<div class="col-lg-10">
									<input type="file" class="form-control" name="url_pdf" id="url_pdf" />
									<span class="help-block">Eliga una publicación en formato pdf.</span>
								</div>
							</div>

							<div class="form-group">
			                    <label class="col-lg-2 control-label">Pertenece a:</label>
			                    <div class="col-lg-3">
			                        <select id="modulo" name="modulo" class="form-control">
			                        	<?php for($i=0;$i<=$numero_modulos;$i++){
			                        		//if($i==0) echo "<option value='$i'>Introducción</option>";
			                        		echo "<option value='$i'>Módulo $i</option>";}?>
									</select>
			                    </div>			                    			                    
			                </div>

			                <div class="form-group">
			                    <label class="col-lg-2 control-label">Sesión número:</label>
			                    <div class="col-lg-2">
			                        <input type="text" class="form-control" id="sesion" name="sesion" placeholder="1" maxlength="2">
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
		var v = {url: '<?php echo $this->config->item('base_url');?>',id: '<?php echo $this->security->get_csrf_hash();?>'},padre = <?php echo $padre;?>,codigo = 0,eliminar_pdf = false;

		$("#003").addClass("active");

		function eliminar_presentacion(){$("#pdf").html("");eliminar_pdf=true;}

		function limpiar()
		{			
			$("#modal_resultado").html("");
			$('#formulario').data('bootstrapValidator').resetForm(true);
			$("#agregar").html("<i class='glyphicon glyphicon-plus'></i> Agregar");
			$("#limpiar").attr("style","");
			$("#url_caratula").val("https://www.youtube.com/embed/CODIGO");
			$("#pdf").html("");			
			$(":file").filestyle('clear');
			$("select[name=modulo]").val(0);
			eliminar_pdf=false;			
		}

		function listar(){$.ajax({url: '/diplomados_cursos/listar_sesion/'+padre,type: 'GET',dataType: 'json',success: function(data){actualizar_tabla(data);}});}			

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
					"mData": "sesion"
				},
				{
					"aTargets": [4], 
					"mData": function (data, type, row, meta) {var url = data.url_caratula;var id_youtube = url.replace("https://www.youtube.com/embed/","");return "<img src=http://img.youtube.com/vi/"+id_youtube+"/default.jpg>";}
				},
				{
					"aTargets": [5], 
					"bSearchable": false,
           			"bSortable": false,
           			"bSort": false,
           			"mData": "codigo",
           			"mRender": function (e) {return "<button id='"+e+"' class='btn btn-success btn-xs' title='Editar sesión'><i class='glyphicon glyphicon-edit'></i> Editar</button> &nbsp;<button id='"+e+"' class='btn btn-danger btn-xs' title='Eliminar sesión'><i class='glyphicon glyphicon-trash'></i> Eliminar</button>";}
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
						$.post(v.url+"diplomados_cursos/eliminar_sesion", {id: v.id,codigo: codigo},function(data)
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
			
				$.ajax({url: '/diplomados_cursos/buscar_sesion/'+codigo,type: 'GET',dataType: 'json',success: function(data){
					if(data.length > 0)
					{						
						$("#titulo").val(data[0].titulo);
						$("#url_caratula").val(data[0].url_caratula);
						if(data[0].url_pdf != "")
						{
							var pdf = "<p><a href='"+v.url+data[0].url_pdf+"' target='_blank'>"+v.url+data[0].url_pdf+"</a>  <button class='btn btn-danger btn-xs' title='Eliminar presentación' onclick='eliminar_presentacion()'><i class='glyphicon glyphicon-trash'></i></button></p>";
							$("#pdf").html(pdf);
						}
						$(":file").filestyle('clear');
						$("select[name=modulo]").val(data[0].modulo);
						$("#sesion").val(data[0].sesion);			
					}
				}});
			}				
    	});

    	$(function(){
    		$(":file").filestyle({buttonName: "btn-info",buttonBefore: true,buttonText:' Seleccionar 	archivo',placeholder: "No se eligió archivo"});  		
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
					url_caratula: {
		                validators: {
		                    uri: {
		                        allowLocal: true,
		                        message: 'Se requiere una dirección web correcta'
		                    },
		                    notEmpty: {
			                    message: 'Se requiere una dirección web correcta.'
			                }
                		}
                    },
                    url_pdf: {
                		validators: {
                    		file: {
                        		extension: 'pdf',
                        		type: 'application/pdf',
                        		message: 'Por favor, elija una publicación en formato pdf.'
                        	}
                        }
                    },
                    sesion: {
                		validators: {
		                    callback: {
		                        message: 'La sesión debe ser mayor que 1 y/o menor de 20',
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
				var v_url_caratula = $('#url_caratula').val();
				var v_url_pdf = document.getElementById("url_pdf");
				var v_modulo = $('#modulo option:selected').val();
				var v_sesion = $('#sesion').val();				

				var datos = new FormData();
				datos.append('id',v.id);
				datos.append('titulo',v_titulo);
				datos.append('url_caratula',v_url_caratula);	
				datos.append('url_pdf',v_url_pdf.files[0]);				
				datos.append('modulo',v_modulo);								
				datos.append('sesion',v_sesion);

				if($("#agregar").text() == " Agregar")
				{
					datos.append('padre',padre);
					$.ajax({
				        url: v.url+'diplomados_cursos/agregar_sesion',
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
					datos.append('eliminar_pdf',(eliminar_pdf)?1:0);					
					datos.append('codigo',codigo);
					
					$.ajax({
				        url: v.url+'diplomados_cursos/actualizar_sesion',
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