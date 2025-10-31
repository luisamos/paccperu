<?php defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.'); 
switch ($tipo) {
	case 1: $tipo="Other Publications"; break;
	case 2: $tipo="Scientific Articles"; break;
	case 3: $tipo="Primers"; break;
	case 4: $tipo="Local Studies"; break;
	case 5: $tipo="National Studies and bioregional"; break;
	case 6: $tipo="Regional Strategies"; break; 
	case 7: $tipo="Knowledge Management"; break;
	case 8: $tipo="Guidelines for participatory budgeting"; break;  
	case 9: $tipo="Modules Climate Change"; break; 
	case 10: $tipo="Memoirs"; break;
	case 11: $tipo="Plans and Reports"; break; 
	case 12: $tipo="Infographics"; break;
	case 13: $tipo="Infobriefs"; break;
	case 14: $tipo="Technical manual"; break;
	case 15: $tipo="Diary of investigation"; break;
	case 16: $tipo="Brochure"; break;
	case 17: $tipo="Newsletters"; break;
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
										echo "			<div class='button'><a href='".base_url()."$pdf'><i class='glyphicon glyphicon-save'></i> Download</a></div>";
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