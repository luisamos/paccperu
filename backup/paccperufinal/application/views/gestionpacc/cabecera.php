<?php defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.');
?><!DOCTYPE html>
<html lang="es">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<title>Panel de Administración</title>
		<link href="<?php echo base_url();?>public/css/bootstrap.min.css" rel="stylesheet">		
		<link href="<?php echo base_url();?>public/css/bootstrap.validator.css" rel="stylesheet"/>
		<link href="<?php echo base_url();?>public/css/bootstrap.datetimepicker.min.css" rel="stylesheet">
		<link href="<?php echo base_url();?>public/css/datatables.bootstrap.css" rel="stylesheet">
		<style type="text/css">
			.modal-header-success {color:#fff;padding:9px 15px;border-bottom:1px solid #eee;background-color: #5cb85c;-webkit-border-top-left-radius: 5px;-webkit-border-top-right-radius: 5px;-moz-border-radius-topleft: 5px;-moz-border-radius-topright: 5px;border-top-left-radius: 5px;border-top-right-radius: 5px;}
			.modal-header-warning {color:#fff;padding:9px 15px;border-bottom:1px solid #eee;background-color: #f0ad4e;-webkit-border-top-left-radius: 5px;-webkit-border-top-right-radius: 5px;-moz-border-radius-topleft: 5px;-moz-border-radius-topright: 5px;border-top-left-radius: 5px;border-top-right-radius: 5px;}
			.modal-header-danger {color:#fff;padding:9px 15px;border-bottom:1px solid #eee;background-color: #d9534f;-webkit-border-top-left-radius: 5px;-webkit-border-top-right-radius: 5px;-moz-border-radius-topleft: 5px;-moz-border-radius-topright: 5px;border-top-left-radius: 5px;border-top-right-radius: 5px;}
			.modal-header-info {color:#fff;padding:9px 15px;border-bottom:1px solid #eee;background-color: #5bc0de;-webkit-border-top-left-radius: 5px;-webkit-border-top-right-radius: 5px;-moz-border-radius-topleft: 5px;-moz-border-radius-topright: 5px;border-top-left-radius: 5px;border-top-right-radius: 5px;}
			.modal-header-primary {color:#fff;padding:9px 15px;border-bottom:1px solid #eee;background-color: #428bca;-webkit-border-top-left-radius: 5px;-webkit-border-top-right-radius: 5px;-moz-border-radius-topleft: 5px;-moz-border-radius-topright: 5px;border-top-left-radius: 5px;border-top-right-radius: 5px;}
		</style>
    	<script type="text/javascript" src="<?php echo base_url();?>public/js/jquery-1.10.2.min.js"></script>    	
		<script type="text/javascript" src="<?php echo base_url();?>public/js/bootstrap.min.js"></script>
		<script type="text/javascript" src="<?php echo base_url();?>public/js/bootstrap.validator.js"></script>
		<script type="text/javascript" src="<?php echo base_url();?>public/js/bootstrap.datetimepicker.min.js"></script>		
		<script type="text/javascript" src="<?php echo base_url();?>public/js/jquery.dataTables.min.js"></script>
		<script type="text/javascript" src="<?php echo base_url();?>public/js/datatables.bootstrap.js"></script>
		<script type="text/javascript" src="<?php echo base_url();?>public/js/bootbox.js"></script>
		<script type="text/javascript" src="<?php echo base_url();?>public/js/bootstrap-filestyle.min.js"></script> 
	</head>
	<body>
		<nav class="navbar navbar-inverse">
			<div class="container-fluid">
				<div class="navbar-header">
				  <a class="navbar-brand" href="http://www.paccperu.org.pe/" title="Programa de Adaptación al Cambio Climático :: PACC Perú"> PACC Perú </a>
				</div>

				<div>
					<ul class="nav navbar-nav">
					<?php if ($privileges == "001") { ?>
						<li class="divider-vertical"></li>
						<li id="001"><a href="<?php echo base_url();?>gestionpacc/menu/001"><i class="glyphicon glyphicon-globe"></i> Noticias</a></li>
						<li class="divider-vertical"></li>
						<li id="002"><a href="<?php echo base_url();?>gestionpacc/menu/002"><i class="glyphicon glyphicon-book"></i> Publicaciones</a></li>
						<li class="divider-vertical"></li>
						<li id="003"><a href="<?php echo base_url();?>gestionpacc/menu/003"><i class="glyphicon glyphicon-th-list"></i> Diplomados y Cursos</a></li>
						<li class="divider-vertical"></li>
						<li id="004"><a href="<?php echo base_url();?>gestionpacc/menu/004"><i class="glyphicon glyphicon-bookmark"></i> Biblioteca Virtual</a></li>
						<li class="divider-vertical"></li>
						<li id="005"><a href="<?php echo base_url();?>gestionpacc/menu/005"><i class="glyphicon glyphicon-picture"></i> Galería de imágenes</a></li>
						<li class="divider-vertical"></li>
						<li id="006"><a href="<?php echo base_url();?>gestionpacc/menu/006"><i class="glyphicon glyphicon-play"></i> Videos</a></li>
						<li class="divider-vertical"></li>
						<li id="007"><a href="<?php echo base_url();?>gestionpacc/menu/007"><i class="glyphicon glyphicon-hand-up"></i> Enlaces</a></li>
						<li class="divider-vertical"></li>
						<li id="008"><a href="<?php echo base_url();?>gestionpacc/menu/008"><i class="glyphicon glyphicon-comment"></i> Alertas</a></li>
						<?php } if ($privileges == "002")  { ?>
						<li class="divider-vertical"></li>
						<li id="006"><a href="<?php echo base_url();?>gestionpacc/menu/004"><i class="glyphicon glyphicon-bookmark"></i> Biblioteca Virtual</a></li>
						<li class="divider-vertical"></li>
					<?php } ?>					
					</ul>
					<div class="navbar-form pull-right">
						<button class="btn dropdown-toggle" type="button" data-toggle="dropdown">
							<i class="glyphicon glyphicon-user"></i> <?php echo $name; ?>	<span class="caret"></span>
						</button>
						<ul class="dropdown-menu">
							<li><a href="<?php echo base_url();?>gestionpacc/menu/011"><i class="glyphicon glyphicon-wrench"></i> Configuración de usuarios</a></li>
							<li class="divider"></li>
							<li><a href="<?php echo base_url();?>gestionpacc/cerrarsesion"><i class="glyphicon glyphicon-log-out"></i> Cerrar Sesión</a></li>
						</ul>
					</div>								
				</div>
			</div>		  	
		</nav>			
