<?php defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.');
  if(isset($galeria_imagenes))
  {
    if(1 <= count($galeria_imagenes))
    {
      $codigo1 = $galeria_imagenes[0]->getCodigo();
      $titulo1 = $galeria_imagenes[0]->getTitulo();
      $url1 = $galeria_imagenes[0]->getUrlCaratula();
    }

    if(2 <= count($galeria_imagenes))
    {
      $codigo2 = $galeria_imagenes[1]->getCodigo();
      $titulo2 = $galeria_imagenes[1]->getTitulo();
      $url2 = $galeria_imagenes[1]->getUrlCaratula();
    }

    if(3 <= count($galeria_imagenes))
    {
      $codigo3 = $galeria_imagenes[2]->getCodigo();
      $titulo3 = $galeria_imagenes[2]->getTitulo();
      $url3 = $galeria_imagenes[2]->getUrlCaratula();
    }

    if(4 <= count($galeria_imagenes))
    {
      $codigo4 = $galeria_imagenes[3]->getCodigo();
      $titulo4 = $galeria_imagenes[3]->getTitulo();
      $url4 = $galeria_imagenes[3]->getUrlCaratula();
    }

    if(5 <= count($galeria_imagenes))
    {
      $codigo5 = $galeria_imagenes[4]->getCodigo();
      $titulo5 = $galeria_imagenes[4]->getTitulo();
      $url5 = $galeria_imagenes[4]->getUrlCaratula();
    }

    if(6 <= count($galeria_imagenes))
    {
      $codigo6 = $galeria_imagenes[5]->getCodigo();
      $titulo6 = $galeria_imagenes[5]->getTitulo();
      $url6 = $galeria_imagenes[5]->getUrlCaratula();
    }

    if(7 <= count($galeria_imagenes))
    {
      $codigo7 = $galeria_imagenes[6]->getCodigo();
      $titulo7 = $galeria_imagenes[6]->getTitulo();
      $url7 = $galeria_imagenes[6]->getUrlCaratula();
    }

    if(8 <= count($galeria_imagenes))
    {
      $codigo8 = $galeria_imagenes[7]->getCodigo();
      $titulo8 = $galeria_imagenes[7]->getTitulo();
      $url8 = $galeria_imagenes[7]->getUrlCaratula();
    }
  }
?>
<!-- Content strats -->
<div class="content">
   <div class="container contenedor">
      <div class="row">
         <div class="col-md-12">                                    
      <?php
      if(isset($galeria_imagenes))
      {
        echo "<div class='portfolio'>";
        echo "  <div class='row'>";
        echo "    <div class='col-md-12'>";                  
        echo "      <div class='hero'></br>";
        echo "        <h3><span><i class='glyphicon glyphicon-picture'></i> GALER&Iacute;A DE IMAGENES - $fase FASE</span></br></h3>";
                  if(isset($codigo1))
                  {
                    echo "<div id='portfolio' class='isotope' style='position: relative; overflow: hidden; height: 502px;'>";
                    echo "   <div class='element one three isotope-item' style='position: absolute; left: 0px; top: 0px; transform: translate3d(0px, 0px, 0px);'>";
                    echo "     <a href='".base_url()."es/galeria_imagenes/$codigo1/' class='prettyphoto'>";
                    echo "         <img src='".base_url()."$url1' alt=''>";
                    echo "         <div class='pcap'>";
                    echo "            <h5>$titulo1</h5>";                              
                    echo "         </div>";
                    echo "     </a>";
                    echo "   </div>";
                  }
                  if(isset($codigo2))
                  {
                    echo "   <div class='element two one isotope-item' style='position: absolute; left: 0px; top: 0px; transform: translate3d(222px, 0px, 0px);'>";
                    echo "     <a href='".base_url()."es/galeria_imagenes/$codigo2/' class='prettyphoto'>";
                    echo "         <img src='".base_url()."$url2' alt=''>";
                    echo "         <div class='pcap'>";
                    echo "            <h5>$titulo2</h5>";                              
                    echo "         </div>";
                    echo "     </a>";
                    echo "   </div>";
                  }
                  if(isset($codigo3))
                  {                  
                    echo "   <div class='element three five isotope-item' style='position: absolute; left: 0px; top: 0px; transform: translate3d(444px, 0px, 0px);'>";
                    echo "     <a href='".base_url()."es/galeria_imagenes/$codigo3/' class='prettyphoto'>";
                    echo "         <img src='".base_url()."$url3' alt=''>";
                    echo "         <div class='pcap'>";
                    echo "            <h5>$titulo3</h5>";                              
                    echo "         </div>";
                    echo "     </a>";
                    echo "   </div>";
                  }
                  if(isset($codigo4))
                  {
                    echo "   <div class='element four two isotope-item' style='position: absolute; left: 0px; top: 0px; transform: translate3d(666px, 0px, 0px);'>";
                    echo "     <a href='".base_url()."es/galeria_imagenes/$codigo4/' class='prettyphoto'>";
                    echo "         <img src='".base_url()."$url4' alt=''>";
                    echo "         <div class='pcap'>";
                    echo "            <h5>$titulo4</h5>";                              
                    echo "         </div>";
                    echo "     </a>";
                    echo "   </div>";
                  }
                  if(isset($codigo5))
                  {
                    echo "   <div class='element five one isotope-item' style='position: absolute; left: 0px; top: 0px; transform: translate3d(0px, 251px, 0px);'>";
                    echo "     <a href='".base_url()."es/galeria_imagenes/$codigo5/' class='prettyphoto'>";
                    echo "         <img src='".base_url()."$url5' alt=''>";
                    echo "         <div class='pcap'>";
                    echo "            <h5>$titulo5</h5>";                              
                    echo "         </div>";
                    echo "     </a>";
                    echo "   </div>";
                  }
                  if(isset($codigo6))
                  {
                    echo "   <div class='element four five isotope-item' style='position: absolute; left: 0px; top: 0px; transform: translate3d(222px, 251px, 0px);'>";
                    echo "     <a href='".base_url()."es/galeria_imagenes/$codigo6/' class='prettyphoto'>";
                    echo "         <img src='".base_url()."$url6' alt=''>";
                    echo "         <div class='pcap'>";
                    echo "            <h5>$titulo6</h5>";                              
                    echo "         </div>";
                    echo "     </a>";
                    echo "   </div>";
                  }
                  if(isset($codigo7))
                  {
                    echo "   <div class='element three one isotope-item' style='position: absolute; left: 0px; top: 0px; transform: translate3d(444px, 251px, 0px);'>";
                    echo "     <a href='".base_url()."es/galeria_imagenes/$codigo7/' class='prettyphoto'>";
                    echo "         <img src='".base_url()."$url7' alt=''>";
                    echo "         <div class='pcap'>";
                    echo "            <h5>$titulo7</h5>";                              
                    echo "         </div>";
                    echo "     </a>";
                    echo "   </div>";
                  }
                  if(isset($codigo8))
                  {
                    echo "   <div class='element three one isotope-item' style='position: absolute; left: 0px; top: 0px; transform: translate3d(666px, 251px, 0px);'>";
                    echo "     <a href='".base_url()."es/galeria_imagenes/$codigo8/' class='prettyphoto'>";
                    echo "         <img src='".base_url()."$url8' alt=''>";
                    echo "         <div class='pcap'>";
                    echo "            <h5>$titulo8</h5>";                              
                    echo "         </div>";
                    echo "     </a>";
                    echo "   </div>";
                    echo "</div>";
                  }
      }?>
                    </div>
                  </div>
                </div>
              </div>
      
              <div class='paging'>
                        <?php   if(isset($galeria_imagenes) && count($galeria_imagenes)==8) echo $pagina;?>
              </div>      

          </div>
      </div>
   </div>
</div>
<!-- Content ends --> 