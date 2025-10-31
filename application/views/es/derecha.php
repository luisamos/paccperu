<?php defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.'); ?>
                          <div class="col-md-4 col-sm-4">
                            <div class="sidebar">
                            <!-- Widget -->
                              <div class="widget center">
                                <h4><i class="glyphicon glyphicon-film"></i> VIDEOS PACC PER&Uacute;</h4>
                                <ul>
                                  <?php
                                  if(isset($videos)){
                                      $url = $videos->getUrl();
                                      echo "<li><iframe width='267.33' height='200' src='$url' frameborder='0' allowfullscreen></iframe></li>";
                                    }
                                  ?>                                  
                                </ul>
                              </div>
                              <div class="widget center">
                                <h4><i class="glyphicon glyphicon-share-alt"></i> ENLACES DE INTER&Eacute;S</h4>
                                <ul>
                                  <?php
                                  if(isset($enlace)){
                                    foreach($enlace as $i)
                                    {
                                      $titulo = $i->getTitulo();
                                      $url_caratula = $i->getUrlCaratula();
                                      $url = $i->getUrl();
                                      echo "<li><a href='$url'><img width='230' height='70' src='".base_url()."$url_caratula' alt='' title ='$titulo'/></a></li>";
                                    }
                                  }
                                  ?>                                 
                                </ul>
                              </div>    
                              <div class="widget center">
                                <h4><i class="glyphicon glyphicon-tasks"></i> SISTEMAS DE INFORMACI&Oacute;N AMBIENTAL</h4>
                                <ul>
                                  <li><a href="http://siar.regionapurimac.gob.pe/"><img src="<?php echo base_url(); ?>public/img/cliente/siarapurimac.png" title="Sistema de Información Ambiental Regional :: SIAR Apurímac" /></a></li>
                                  <li><a href="http://siar.regioncusco.gob.pe/"><img src="<?php echo base_url(); ?>public/img/cliente/siarcusco.png" title="Sistema de Información Ambiental Regional :: SIAR Cusco"/></a></li>
                                </ul>
                              </div>
                            </div>                                                
                          </div>
                    
                        </div>
                      </div>
                   </div>
                </div>
              </div> 
            </div>
          </div>
        </div>
       </div>
    </div>      