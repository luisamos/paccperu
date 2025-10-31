<?php defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.');?>
<div class="content">
   <div class="container contenedor">
      <div class="row">
         <div class="col-md-12">            
            <!-- Blog starts -->
            <div class="hero"></br>
                <h3><span><i class="glyphicon glyphicon-bookmark"></i> Biblioteca Virtual</span></h3>
	            <div class="blog">
	               <div class="row">
	                  <div class="col-md-12">
	                     <!-- Blog Posts -->
	                     <div class="row">
	                        <div class="col-md-8 col-sm-8">
	                           <div class="posts">	                           
	                            <?php
	                            if(isset($biblioteca_virtual))
	                            {
		                  			foreach($biblioteca_virtual as $i)
	                  				{
		                  				$titulo = $i->getTitulo();
		                  				$autor = $i->getAutor();
		                  				$descripcion = $i->getDescripcion();
		                  				$fecha = $i->getFechaEdicion();
		                  				$caratula = $i->getUrlCaratula();
		                  				$pdf =$i->getUrlPdf();
		                  				$tipo=$i->getTipo();

		                  				$dias = array("Domingo","Lunes","Martes","Miercoles","Jueves","Viernes","Sábado");
										$meses = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
 
										$fecha = $dias[date('w',strtotime($fecha))].", ".date('d',strtotime($fecha))." de ".$meses[date('n',strtotime($fecha))-1]. " del ".date('Y',strtotime($fecha));

										echo "<div class='entry'>";
										echo "	<h4><a href='".base_url()."$pdf'>$titulo</a></h4>";
										echo "	<div class='meta''>";
										echo "		<i class='fa fa-folder-open'></i> $tipo <span class='pull-right'><i class='fa fa-calendar'></i> $fecha</span>";
										echo "	</div>";
										echo "	<div class='meta''><i class='fa fa-user'></i> Autor: 
										$autor</div>";
										echo "	<figure>";
										echo "		<div class='bthumb2 bthumbleft'>";
										echo "			<img src='".base_url()."$caratula' alt='' class='img-eventos' />";
										echo "		</div>";
										echo "		<figcaption>$descripcion";
										echo "			<div class='button'><a href='".base_url()."$pdf'><i class='glyphicon glyphicon-save'></i> Descargar</a></div>";
										echo "		</figcaption>";
										echo "	</figure>";
										echo "</div><br />";										
	                  				}

	                  				echo "<div class='paging' ><hr>";
		                  			echo $pagina;		                      		
		                      		echo "</div>";
	                      		}		                  		
		                  		?>
	                           </div>
	                        </div>                   