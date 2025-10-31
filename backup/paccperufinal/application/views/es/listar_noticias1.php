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
	                            if(isset($noticias)){
		                  			foreach($noticias as $i)
		                  			{
		                  				$codigo = $i->getCodigo();
		                  				$titulo = $i->getTitulo();
		                  				$descripcion = substr($i->getDescripcion(),0,400);
		                  				$caratula = $i->getUrlCaratula();
		                  				$fecha = $i->getFecha();
		                  				$dias = array("Domingo","Lunes","Martes","Miercoles","Jueves","Viernes","Sábado");
										$meses = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
 
										$fecha = $dias[date('w',strtotime($fecha))].", ".date('d',strtotime($fecha))." de ".$meses[date('n',strtotime($fecha))-1]. " del ".date('Y',strtotime($fecha));

										echo "<div class='entry'>";
										echo "	<h4><a href='".base_url()."noticias.php?wn=$codigo'>$titulo</a></h4>";
										echo "	<div class='meta'>";
										echo "		<i class='fa fa-user'></i> Carol Silva <i class='fa fa-folder-open'></i> Noticias <span class='pull-right'><i class='fa fa-calendar'></i> $fecha</span>";
										echo "	</div>";
										echo "	<figure>";
										echo "		<div class='bthumb2 bthumbleft'>";
										echo "			<a href='".base_url()."noticias.php?wn=$codigo'>";
										echo "			<img src='".base_url()."$caratula' alt='' class='img-eventos' /></a>";
										echo "		</div>";
										echo "		<figcaption>$descripcion [...]";
										echo "			<div class='button'><a href='".base_url()."noticias.php?wn=$codigo'><i class='glyphicon glyphicon-chevron-right'></i> Leer m&aacute;s...</a></div>";
										echo "		</figcaption>";
										echo "	</figure>";
										echo "</div><br />";										
		                  			}
	                  				echo "<div class='paging'>";
	                  				echo $pagina;
		                      		echo "</div>";
		                      	}
		                      	?>
	                           </div>
	                        </div>                  