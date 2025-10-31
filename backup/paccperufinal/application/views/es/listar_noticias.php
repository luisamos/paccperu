<?php defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.');
  $dias = array("Domingo","Lunes","Martes","Miercoles","Jueves","Viernes","Sábado");
  $meses = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");

  $codigo1 = $noticias[0]->getCodigo();
  $titulo1 = $noticias[0]->getTitulo();
  $descripcion1 = substr($noticias[0]->getDescripcion(),0,335);
  $url_caratula1 = $noticias[0]->getUrlCaratula();
  $fecha1 = $noticias[0]->getFecha();
  $fecha1 = $dias[date('w',strtotime($fecha1))].", ".date('d',strtotime($fecha1))." de ".$meses[date('n',strtotime($fecha1))-1]. " del ".date('Y',strtotime($fecha1));

  $codigo2 = $noticias[1]->getCodigo();
  $titulo2 = $noticias[1]->getTitulo();
  $descripcion2 = substr($noticias[1]->getDescripcion(),0,335);
  $url_caratula2 = $noticias[1]->getUrlCaratula();
  $fecha2 = $noticias[1]->getFecha();
  $fecha2 = $dias[date('w',strtotime($fecha2))].", ".date('d',strtotime($fecha2))." de ".$meses[date('n',strtotime($fecha2))-1]. " del ".date('Y',strtotime($fecha2));

  $codigo3 = $noticias[2]->getCodigo();
  $titulo3 = $noticias[2]->getTitulo();
  $descripcion3 = substr($noticias[2]->getDescripcion(),0,335);
  $url_caratula3 = $noticias[2]->getUrlCaratula();
  $fecha3 = $noticias[2]->getFecha();
  $fecha3 = $dias[date('w',strtotime($fecha3))].", ".date('d',strtotime($fecha3))." de ".$meses[date('n',strtotime($fecha3))-1]. " del ".date('Y',strtotime($fecha3));
?>
<!-- Testimonials starts -->    
<div class="testimonial">
  <div class="row">
    <div class="col-md-12">
      <!-- Testimonial hero -->
      <div class="hero">
        <h3><span><i class="glyphicon glyphicon-globe"></i> NOTICIAS</span></h3>
        <div class="blog">
           <div class="row">
              <div class="col-md-12">
                 <!-- Blog Posts -->
                 <div class="row">
                    <div class="col-md-8 col-sm-8">
                       <div class="posts">
                          <div class="cycle-main" onmouseout="$('#rotar1').cycle('resume');">
                              <div id="rotar1" class="cycle-content"> 
                              <?php 
                                  echo "<div>";
                                    echo "<div class='entry'>";
                                    echo "  <h4><a href='noticias.php?wn=$codigo1'>$titulo1</a></h4>";
                                    echo "  <div class='meta'>";
                                    echo "    <i class='fa fa-user'></i> Carol Silva <i class='fa fa-folder-open'></i> Noticias <span class='pull-right'><i class='fa fa-calendar'></i> $fecha1</span>";
                                    echo "  </div>";
                                    echo "  <figure>"; 
                                    echo "    <div class='bthumb2 bthumbleft'>";
                                    echo "      <a href='noticias.php?wn=$codigo1'><img src='../$url_caratula1' class='img-eventos' /></a>";
                                    echo "    </div>";
                                    echo "    <figcaption>$descripcion1 [...]";
                                    echo "      <div class='button'><a href='noticias.php?wn=$codigo1'><i class='glyphicon glyphicon-chevron-right'></i> Leer m&aacute;s...</a></div>";
                                    echo "    </figcaption>"; 
                                    echo "  </figure>";
                                    echo "</div>";
                                  echo "</div>";
                                  echo "<div>";
                                    echo "<div class='entry'>";
                                    echo "  <h4><a href='noticias.php?wn=$codigo2'>$titulo2</a></h4>";
                                    echo "  <div class='meta'>";
                                    echo "    <i class='fa fa-user'></i> Carol Silva <i class='fa fa-folder-open'></i> Noticias <span class='pull-right'><i class='fa fa-calendar'></i> $fecha2</span>";
                                    echo "  </div>";
                                    echo "  <figure>"; 
                                    echo "    <div class='bthumb2 bthumbleft'>";
                                    echo "      <a href='noticias.php?wn=$codigo2'><img src='../$url_caratula2' class='img-eventos' /></a>";
                                    echo "    </div>";
                                    echo "    <figcaption>$descripcion2 [...]";
                                    echo "      <div class='button'><a href='noticias.php?wn=$codigo2'><i class='glyphicon glyphicon-chevron-right'></i> Leer m&aacute;s...</a></div>";
                                    echo "    </figcaption>"; 
                                    echo "  </figure>";
                                    echo "</div>";
                                  echo "</div>";

                                  echo "<div>";
                                    echo "<div class='entry'>";
                                    echo "  <h4><a href='noticias.php?wn=$codigo3'>$titulo3</a></h4>";
                                    echo "  <div class='meta'>";
                                    echo "    <i class='fa fa-user'></i> Carol Silva <i class='fa fa-folder-open'></i> Noticias <span class='pull-right'><i class='fa fa-calendar'></i> $fecha3</span>";
                                    echo "  </div>";
                                    echo "  <figure>"; 
                                    echo "    <div class='bthumb2 bthumbleft'>";
                                    echo "      <a href='noticias.php?wn=$codigo3'><img src='../$url_caratula3' class='img-eventos' /></a>";
                                    echo "    </div>";
                                    echo "    <figcaption>$descripcion3 [...]";
                                    echo "      <div class='button'><a href='noticias.php?wn=$codigo3'><i class='glyphicon glyphicon-chevron-right'></i> Leer m&aacute;s...</a></div>";
                                    echo "    </figcaption>"; 
                                    echo "  </figure>";
                                    echo "</div>";
                                  echo "</div>";
                              ?>
                            </div>
                          </div>
                          <div class="cycle-main" onmouseout="$('#rotar2').cycle('resume');">
                            <div id="rotar2" class="cycle-content"> 
                            <?php 
                                  echo "<div>";
                                    echo "<div class='entry'>";
                                    echo "  <h4><a href='noticias.php?wn=$codigo2'>$titulo2</a></h4>";
                                    echo "  <div class='meta'>";
                                    echo "    <i class='fa fa-user'></i> Carol Silva <i class='fa fa-folder-open'></i> Noticias <span class='pull-right'><i class='fa fa-calendar'></i> $fecha2</span>";
                                    echo "  </div>";
                                    echo "  <figure>"; 
                                    echo "    <div class='bthumb2 bthumbleft'>";
                                    echo "      <a href='noticias.php?wn=$codigo2'><img src='../$url_caratula2' class='img-eventos' /></a>";
                                    echo "    </div>";
                                    echo "    <figcaption>$descripcion2 [...]";
                                    echo "      <div class='button'><a href='noticias.php?wn=$codigo2'><i class='glyphicon glyphicon-chevron-right'></i> Leer m&aacute;s...</a></div>";
                                    echo "    </figcaption>"; 
                                    echo "  </figure>";
                                    echo "</div>";
                                  echo "</div>";

                                  echo "<div>";
                                    echo "<div class='entry'>";
                                    echo "  <h4><a href='noticias.php?wn=$codigo3'>$titulo3</a></h4>";
                                    echo "  <div class='meta'>";
                                    echo "    <i class='fa fa-user'></i> Carol Silva <i class='fa fa-folder-open'></i> Noticias <span class='pull-right'><i class='fa fa-calendar'></i> $fecha3</span>";
                                    echo "  </div>";
                                    echo "  <figure>"; 
                                    echo "    <div class='bthumb2 bthumbleft'>";
                                    echo "      <a href='noticias.php?wn=$codigo3'><img src='../$url_caratula3' class='img-eventos' /></a>";
                                    echo "    </div>";
                                    echo "    <figcaption>$descripcion3 [...]";
                                    echo "      <div class='button'><a href='noticias.php?wn=$codigo3'><i class='glyphicon glyphicon-chevron-right'></i> Leer m&aacute;s...</a></div>";
                                    echo "    </figcaption>"; 
                                    echo "  </figure>";
                                    echo "</div>";
                                  echo "</div>";

                                  echo "<div>";
                                    echo "<div class='entry'>";
                                    echo "  <h4><a href='noticias.php?wn=$codigo1'>$titulo1</a></h4>";
                                    echo "  <div class='meta'>";
                                    echo "    <i class='fa fa-user'></i> Carol Silva <i class='fa fa-folder-open'></i> Noticias <span class='pull-right'><i class='fa fa-calendar'></i> $fecha1</span>";
                                    echo "  </div>";
                                    echo "  <figure>"; 

                                    echo "    <div class='bthumb2 bthumbleft'>";
                                    echo "      <a href='noticias.php?wn=$codigo1'><img src='../$url_caratula1' class='img-eventos' /></a>";
                                    echo "    </div>";
                                    echo "    <figcaption>$descripcion1 [...]";
                                    echo "      <div class='button'><a href='noticias.php?wn=$codigo1'><i class='glyphicon glyphicon-chevron-right'></i> Leer m&aacute;s...</a></div>";
                                    echo "    </figcaption>"; 
                                    echo "  </figure>";
                                    echo "</div>";
                                  echo "</div>";                                       
                            ?>

                            </div>
                          </div>
                          <div class="cycle-main" onmouseout="$('#rotar3').cycle('resume');">
                              <div id="rotar3" class="cycle-content"> 
                              <?php                                      
                                  echo "<div>";
                                    echo "<div class='entry'>";
                                    echo "  <h4><a href='noticias.php?wn=$codigo3'>$titulo3</a></h4>";
                                    echo "  <div class='meta'>";
                                    echo "    <i class='fa fa-user'></i> Carol Silva <i class='fa fa-folder-open'></i> Noticias <span class='pull-right'><i class='fa fa-calendar'></i> $fecha3</span>";
                                    echo "  </div>";
                                    echo "  <figure>"; 
                                    echo "    <div class='bthumb2 bthumbleft'>";
                                    echo "      <a href='noticias.php?wn=$codigo3'><img src='../$url_caratula3' class='img-eventos' /></a>";
                                    echo "    </div>";
                                    echo "    <figcaption>$descripcion3 [...]";
                                    echo "      <div class='button'><a href='noticias.php?wn=$codigo3'><i class='glyphicon glyphicon-chevron-right'></i> Leer m&aacute;s...</a></div>";
                                    echo "    </figcaption>"; 
                                    echo "  </figure>";
                                    echo "</div>";
                                  echo "</div>";

                                  echo "<div>";
                                    echo "<div class='entry'>";
                                    echo "  <h4><a href='noticias.php?wn=$codigo1'>$titulo1</a></h4>";
                                    echo "  <div class='meta'>";
                                    echo "    <i class='fa fa-user'></i> Carol Silva <i class='fa fa-folder-open'></i> Noticias <span class='pull-right'><i class='fa fa-calendar'></i> $fecha1</span>";
                                    echo "  </div>";
                                    echo "  <figure>"; 
                                    echo "    <div class='bthumb2 bthumbleft'>";
                                    echo "      <a href='noticias.php?wn=$codigo1'><img src='../$url_caratula1' class='img-eventos' /></a>";
                                    echo "    </div>";
                                    echo "    <figcaption>$descripcion1 [...]";
                                    echo "      <div class='button'><a href='noticias.php?wn=$codigo1'><i class='glyphicon glyphicon-chevron-right'></i> Leer m&aacute;s...</a></div>";
                                    echo "    </figcaption>"; 
                                    echo "  </figure>";
                                    echo "</div>";
                                  echo "</div>";
                                  echo "<div>";

                                                                          
                                    echo "<div class='entry'>";
                                    echo "  <h4><a href='noticias.php?wn=$codigo2'>$titulo2</a></h4>";
                                    echo "  <div class='meta'>";
                                    echo "    <i class='fa fa-user'></i> Carol Silva <i class='fa fa-folder-open'></i> Noticias <span class='pull-right'><i class='fa fa-calendar'></i> $fecha2</span>";
                                    echo "  </div>";
                                    echo "  <figure>"; 
                                    echo "    <div class='bthumb2 bthumbleft'>";
                                    echo "      <a href='noticias.php?wn=$codigo2'><img src='../$url_caratula2' class='img-eventos' /></a>";
                                    echo "    </div>";
                                    echo "    <figcaption>$descripcion2 [...]";
                                    echo "      <div class='button'><a href='noticias.php?wn=$codigo2'><i class='glyphicon glyphicon-chevron-right'></i> Leer m&aacute;s...</a></div>";
                                    echo "    </figcaption>"; 
                                    echo "  </figure>";
                                    echo "</div>";
                                  echo "</div>";
                              ?>
                            </div>
                          </div>
                       </div>
                    </div>  