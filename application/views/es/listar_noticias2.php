<?php defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.');?>
<div class="content">
   <div class="container contenedor">
      <div class="row">
         <div class="col-md-12">            
            <!-- Blog starts -->
            <div class="hero"></br>
                <h3><span><i class="glyphicon glyphicon-globe"></i> NOTICIAS</span></h3>
	            <div class="blog">
	               <div class="row">
	                  <div class="col-md-12">
	                     <!-- Blog Posts -->
	                     <div class="row">
	                        <div class="col-md-8 col-sm-8">
	                           <div class="posts">	                           
	                            <?php
	                  			if(!empty($noticias))
	                  			{
	                  				$codigo = $noticias->getCodigo();
	                  				$titulo = $noticias->getTitulo();
	                  				$descripcion = $noticias->getDescripcion();
	                  				$caratula = $noticias->getUrlCaratula();
	                  				$fecha = $noticias->getFecha();
	                  				$dias = array("Domingo","Lunes","Martes","Miercoles","Jueves","Viernes","Sábado");
									$meses = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
 
									$fecha = $dias[date('w',strtotime($fecha))].", ".date('d',strtotime($fecha))." de ".$meses[date('n',strtotime($fecha))-1]. " del ".date('Y',strtotime($fecha));

		                  			echo "<div class='entry'>";
      								echo "<h2>$titulo</h2>";
      								echo "<div class='meta'>";
								    echo "<i class='fa fa-user'></i> Carol Silva <i class='fa fa-folder-open'></i> Noticias <span class='pull-right'><i class='fa fa-calendar'></i> $fecha</span></div>";
									echo "<div class='bthumb'>";
								    echo "<center><img src='".base_url()."$caratula' alt='' class='img-responsive' ></center>";

								    echo "</div></br>";
								    echo "<p><strong>$fecha</strong>. $descripcion</p>";								    
								   	echo "</div>";

								   	echo "<div class='well'>";
									echo "<div class='social pull-left'>";
									echo "<h5>Compartir en: </h5>";
									echo "<a href='https://www.facebook.com/sharer/sharer.php?u=".base_url()."/noticias.php?wn=$codigo' target='_blank'><i class='fa fa-facebook facebook'></i></a>";
									echo "<a href='#'><i class='fa fa-twitter twitter'></i></a>";
									echo "<a href='#'><i class='fa fa-google-plus google-plus'></i></a>";
									echo "</div>";
		                            echo "<div class='clearfix'></div>";
		                            echo "</div>";
	                        	}
		                  		?>
	                           </div>
	                        </div>      