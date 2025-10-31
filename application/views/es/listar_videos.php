<?php defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.');?>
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
                          <div class="hero"></br>
                            <h3><span><i class="glyphicon glyphicon-play"></i> Videos PACC Perú</span></h3>
                          </div>                        
                          <!-- 1 --> 
                          <?php
                          if(isset($videos))
                          {
                            foreach ($videos as $v)
                            {
                              $titulo = $v->getTitulo();
                              $url = $v->getUrl();
                              echo "<div class='rblock'>";
                              echo "<div class='row'>";
                              echo "   <div class='col-md-3'>";
                              echo "      <h4>$titulo</h4>";                            
                              echo "   </div>";
                              echo "   <div class='col-md-9'>";
                              echo "      <div class='rinfo'>";
                              echo "          <p class='center'><iframe width='560' height='315' src='$url' frameborder='0' allowfullscreen></iframe></p>";
                              echo "        </div>";
                              echo "     </div>";
                              echo "  </div>";
                              echo "</div>";
                            }
                          }?>
                          <!-- About -->
                          <div class='paging'>
                            <?php echo $pagina;?>
                          </div>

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