<?php defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.');?>
<script type="text/javascript">
    $(document).ready(function ($) {
        $('#tabs').tab();
        $('#tabs a:first').tab('show');
    });
</script>
<!-- Content strats -->
<div class="content">
   <div class="container contenedor">
      <div class="row">
         <div class="col-md-12">            
            <!-- Resume starts -->            
            <div class="resume">
               <div class="row">
                  <div class="col-md-12">
                     <!-- Resume -->                     
                     <div class="row">
                        <div class="col-md-12">
                           <?php
                           $tipo = ($tipo == 2)? "DIPLOMADO" : "CURSO";
                           echo "<br><h5><i class='glyphicon glyphicon-th-list'></i> $tipo: $nombre</h5></br>";?>
                           <div class="col-md-12 container">

                              <div id="content">
                                 <ul id="tabs" class="nav nav-tabs" data-tabs="tabs">
                                    <?php 
                                    if(isset($sesion))
                                    {                                       
                                       foreach ($sesion as $k => $i)
                                       {
                                          $modulo = $i['modulo'];
                                          echo "<li><a href='#modulo_$modulo' data-toggle='tab'><i class='glyphicon glyphicon-th-large'></i> Módulo $modulo</a></li>";
                                       }
                                    }?>                                    
                                 </ul>
                                 <div class="tab-content">
                                    <?php 
                                    if(isset($sesion))
                                    {  
                                       $j=0;                                   
                                       foreach ($sesion as $k => $i)
                                       {
                                          $modulo = $i['modulo'];
                                          if($j==0)
                                             echo "<div class='tab-pane active' id='modulo_$modulo'>";
                                          else 
                                             echo "<div class='tab-pane' id='modulo_$modulo'>";
                                          $j=-1;
                                          $lista = $i['lista'];

                                          foreach ($lista as $k)
                                          {
                                             $titulo = $k->getTitulo();
                                             $url = $k->getUrlCaratula();
                                             $pdf = $k->getUrlPdf();
                                             $sesion = $k->getSesion();

                                             echo "<div class='rblock'>";
                                             echo "   <div class='row'>";
                                             echo "      <div class='col-md-3'>";
                                             echo "         <h4><i class='glyphicon glyphicon-chevron-right'></i> Sesión $sesion:</h4>";
                                             echo "      </div>";
                                             echo "      <div class='col-md-9'>";
                                             echo "         <div class='rinfo'>";
                                             echo "            <h5>$titulo</h5></br>";
                                             echo "            <p class='center'><iframe width='560' height='315' src='$url' frameborder='0' allowfullscreen></iframe></p>";
                                             if($pdf != "") 
                                                echo "<div class='button center'><a href='".base_url()."$pdf'><i class='glyphicon glyphicon-save'></i> Descargar presentación</a></div>";
                                             echo "         </div>";
                                             echo "      </div>";
                                             echo "   </div>";
                                             echo "</div>";
                                          }
                                          echo "</div>";
                                       }
                                    }
                                    echo "<div class='button'><a href='".base_url()."es/diplomados_cursos'><i class='glyphicon glyphicon-share-alt'></i> Regresar a Diplomados y Cursos</a></div>";?>
                                      
                                 </div>
                              </div>    
                           </div> <!-- container -->

                        </div>
                     </div>                     
                  </div>
               </div>
            </div>            
            <!-- Resume ends -->      
         </div>
      </div>
   </div>
</div>   
<!-- Content ends --> 