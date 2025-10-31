<?php defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.'); 
switch ($tipo) {
	case 1: $tipo="OTRAS PUBLICACIONES"; break;
	case 2: $tipo="ARTÍCULOS CIENTÍFICOS"; break;
	case 3: $tipo="CARTILLAS"; break;
	case 4: $tipo="ESTUDIOS LOCALES"; break;
	case 5: $tipo="ESTUDIOS NACIONALES Y BIREGIONALES"; break;
	case 6: $tipo="ESTRATEGIAS REGIONALES"; break; 
	case 7: $tipo="GESTIÓN DEL CONOCIMIENTO"; break;
	case 8: $tipo="GUÍAS PARA EL PRESUPUESTO PARTICIPATIVO"; break;  
	case 9: $tipo="MÓDULO DE CAMBIO CLIMÁTICO"; break; 
	case 10: $tipo="MEMORIAS"; break;
	case 11: $tipo="PLANES E INFORMES"; break; 
	case 12: $tipo="INFOGRAFÍAS"; break;
	case 13: $tipo="INFOBRIEFS"; break;
	case 14: $tipo="MANUALES TÉCNICOS"; break;
	case 15: $tipo="AGENDAS DE INVESTIGACIÓN"; break;
	case 16: $tipo="BROCHURE"; break;
	case 17: $tipo="BOLETINES"; break;
}?>
<div class="content">
   <div class="container contenedor">
      <div class="row">
         <div class="col-md-12">            
            <!-- Blog starts -->
            <div class="hero"></br>
                <h3><span><i class="glyphicon glyphicon-book"></i> <?php echo $tipo;?></span></h3>
	            <div class="blog">
	               <div class="row">
	                  <div class="col-md-12">

	                     <!-- Blog Posts -->
	                     <div class="row">
	                        <div class="col-md-8 col-sm-8">
	                           <div class="posts">
	                           
	                            <?php
	                            if(isset($publicaciones)){
		                  			foreach($publicaciones as $i)
		                  			{
		                  				$codigo = $i->getCodigo();
		                  				$titulo = $i->getTitulo();
		                  				$descripcion = $i->getDescripcion();
		                  				$caratula = $i->getUrlCaratula();
		                  				$pdf = $i->getUrlPdf();
		                  				$fecha = $i->getFecha();

		                  				$dias = array("Domingo","Lunes","Martes","Miercoles","Jueves","Viernes","Sábado");
										$meses = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
 
										$fecha = $dias[date('w',strtotime($fecha))].", ".date('d',strtotime($fecha))." de ".$meses[date('n',strtotime($fecha))-1]. " del ".date('Y',strtotime($fecha));

										echo "<div class='entry'>";
										echo "	<h4><a href='".base_url()."$pdf'>$titulo</a></h4>";
										echo "	<div class='meta''>";
										echo "		<i class='fa fa-user'></i> Carol Silva <i class='fa fa-folder-open'></i> $tipo <span class='pull-right'><i class='fa fa-calendar'></i> $fecha </span>";
										echo "	</div>";
										echo "	<figure>";
										echo "		<div class='bthumb2 bthumbleft'>";
										echo "			<img src='".base_url()."$caratula' alt='' class='img-publicaciones' />";
										echo "		</div>";
										echo "		<figcaption>$descripcion";
										if($pdf != "")
										echo "			<div class='button'><a href='".base_url()."$pdf'><i class='glyphicon glyphicon-save'></i> Descargar</a></div>";
										echo "		</figcaption>";
										echo "</div></br>";										
		                  			}

	                  				echo "<div class='paging' >";
	                  				echo $pagina;		                      		
		                      		echo "</div>";
		                  		}
		                  		?>
	                           </div>
	                        </div>  