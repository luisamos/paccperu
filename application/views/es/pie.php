<?php defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.'); ?>
	<footer>
		<div class="container">
			<div class="row">
				<div class="col-md-4">
					<div class="widget">
						<h4>Redes Sociales</h4>
						<p> </p>
						<div class="social">
							<a href="https://www.facebook.com/pages/PACC-PERU/390597281030129?fref=ts" title="Facebook PACC Perú"><i class="fa fa-facebook"></i></a>
							<a href="https://www.youtube.com/channel/UC8W7wdGHgzZNVLTnP4fkmUw" title="Canal Youtube PACC Perú"><i class="fa fa-youtube"></i></a>
							<a href="https://plus.google.com/u/0/103207292511420795829/posts"><i class="fa fa-google-plus"></i></a>
							<a href="#"><i class="fa fa-twitter"></i></a>
						</div><!--end social -->
					</div><!--end widget -->
				</div><!--end col-md-4 -->

				<div class="col-md-4">
					<div class="widget">
						<h4><i class="glyphicon glyphicon-globe"></i> Ultimas Noticias</h4>
						<ul>
						   	<?php
						   	if(isset($noticias))
						   	{
							   	foreach ($noticias as $i)
								{			            	
									$codigo = $i->getCodigo();
									$titulo = substr($i->getTitulo(),0,70);
									echo "<li><i class='fa fa-angle-right'></i><a href='".base_url()."noticias.php?wn=$codigo'title='Más información...'> $titulo...</a></li>";
								}
							}
							?>
						</ul>
					</div><!--end widget -->
				</div><!--end col-md-4 -->

				<div class="col-md-4">
					<div class="widget">
						<h4><i class="glyphicon glyphicon-book"></i> Ultimas Publicaciones</h4>
						<ul>
							<?php
							if(isset($publicaciones))
							{
						   		foreach ($publicaciones as $i)
								{			            	
									$codigo = $i->getCodigo();
									$titulo = $i->getTitulo();
									echo "<li><i class='fa fa-angle-right'></i><a href='".base_url()."publicaciones/pdf/$codigo.pdf' title='Click para descargar publicación'> $titulo</a></li>";
								}
							}
							?>					   
						</ul>
					</div><!--end widget -->
				</div><!--end col-md-4 -->
			</div><!--end row -->

		 	<div class="row">
				<hr />
				<div class="col-md-12">					
					<p class="copy pull-center"><strong>Direcci&oacute;n oficina Cusco: </strong>Jr. Venezuela K - 9 Urbanizaci&oacute;n Quispicanchi - Cusco, Per&uacute; | <strong><i class="glyphicon glyphicon-earphone"></i> Tel&eacute;fono:</strong> +51-84-235229 - <strong>Fax:</strong> +51-84-233617</p>
					<p class="copy pull-center"><strong>Direcci&oacute;n oficina Apur&iacute;mac: </strong> Jr. Puno 107 Local del Gobierno Regional Apur&iacute;mac | <strong><i class="glyphicon glyphicon-earphone"></i> Tel&eacute;fono:</strong>+51-83-322559</p>
					<p class="copy pull-center"><strong>Direcci&oacute;n oficina Lima: </strong>Av. Ricardo Palma 857 Miraflores, Lima, Per&uacute; | <strong><i class="glyphicon glyphicon-earphone"></i> Tel&eacute;fono:</strong> +51-1444-049</p>
				</div><!--end col-md-12 -->
			</div><!--end row -->
		</div><!--end container -->
	</footer><!--/ end footer -->	
	<span class="totop" style="display: block;"><a href="#"><i class="fa fa-angle-up"></i></a></span>
	<?php 
	if(isset($alerta))
	{
		$titulo = $alerta->getTitulo();
		$url_caratula = $alerta->getUrlCaratula();
		$url = $alerta->getUrl();
		echo "<div id='popup' style='display: none;'><div class='content-popup'><div class='close'><a href='#' id='close'><img src='".base_url()."public/img/close.png'/></a></div><div><h2>$titulo</h2><center><a href='$url'><img src='".base_url()."$url_caratula' alt='' width='600' heigth='400' title='Ingresar aquí'/></a></center></div></div></div>";
	}?>	
</body><!--end body -->
</html>