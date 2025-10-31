<?php defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.');?>
<div class="content">
   <div class="container contenedor">
      <div class="row">
         <div class="col-md-12">                                    
<?php if(isset($galeria_imagenes))
      {
        echo "<div class='project'>";
        echo "  <div class='row'>";
        echo "    <div class='col-md-12'>";
        echo "      <div class='prod'>";
        echo "        <div class='row'></br>";
        echo "          <div class='col-md-8 col-sm-8'>";
        echo "            <h3><span><i class='glyphicon glyphicon-picture'></i> GALER&Iacute;A DE IMAGENES - $fase FASE</span></h3></br>";
        echo "            <p><strong>$titulo - $fecha</strong></p>";
        echo "            <hr>";
        echo "            <div id='carousel-example-generic' class='carousel slide'>";
        echo "                <div class='carousel-inner'>";
                                $i =true;
                                foreach ($galeria_imagenes as $j)
                                {
                                  $url = $j->getUrlCaratula();
                                  if($i)
                                  {
                                    echo "<div class='item active'><center><img src='".base_url()."$url' alt='' height='450'></center></div>";
                                    $i=false;
                                  }
                                  else echo "<div class='item'><center><img src='".base_url()."$url' alt='' height='450'></center></div>";           
                                }
        echo "                </div>";
        echo "                <a class='left carousel-control' href='#carousel-example-generic' data-slide='prev' title='Anterior'>";
        echo "                  <span class='fa fa-chevron-left'></span>";
        echo "                </a>";
        echo "                <a class='right carousel-control' href='#carousel-example-generic' data-slide='next' title='Siguiente'>";
        echo "                  <span class='fa fa-chevron-right'></span>";
        echo "                </a>";
        echo "            </div>";

        echo "<div class='button'><a href='".base_url()."es/galeria_imagenes_primera_fase'><i class='glyphicon glyphicon-share-alt'></i> Regresar a Galería de imágenes (primera fase)</a></div>";
        echo "<div class='button'><a href='".base_url()."es/galeria_imagenes_segunda_fase'><i class='glyphicon glyphicon-share-alt'></i> Regresar a Galería de imágenes (segunda fase)</a></div>";
        echo "          </div>";        
      }?>