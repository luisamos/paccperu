<?php defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.'); ?>
<!DOCTYPE html>
<html lang="es">
  <head>    
    <meta charset="UTF-8">
    <title>PACC Per&uacute;</title>
    <?php 
    if(!empty($noticias))
    {
      $codigo = $noticias->getCodigo();
      $titulo = $noticias->getTitulo();
      $descripcion = substr($noticias->getDescripcion(),0,400);
      $caratula = $noticias->getUrlCaratula();
      $fecha = $noticias->getFecha();
      echo "<meta property='og:title' content='$titulo'>";
      echo "<meta property='og:type' content='article'>";
      echo "<meta property='og:url' content='".base_url()."noticias.php?wn=$codigo'>";
      echo "<meta property='og:site_name' content='".base_url()."'>";
      echo "<meta property='og:image' content='".base_url()."$caratula'>";
      echo "<meta property='og:description' content='$descripcion'>";

      echo "<meta name='twitter:card' content='summary'/>";
      echo "<meta name='twitter:site' content='".base_url()."noticias.php?wn=$codigo'>";
      echo "<meta name='twitter:title' content='$titulo'>";
      echo "<meta name='twitter:description' content='$descripcion'>";
      echo "<meta name='twitter:creator' content='@pacc_peru'>";
    }
    ?>
    <meta http-equiv="x-dns-prefetch-control" content="on">

    <meta name="description" content="Programa de Adaptaci&oacute;n al Cambio Clim&aacute;tico:: PACC Per&uacute;">
    <meta name="keywords" content="Cambio Clim&aacute;tico, PACC Per&uacute;, Cusco, Apur&iacute;mac, Adaptaci&oacute;n">
    <meta name="author" content="Programa de Adaptaci&oacute;n al Cambio Clim&aacute;tico :: PACC Per&uacute;">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <!-- Styles -->
      <!-- Bootstrap CSS -->
      <link href="<?php echo base_url();?>public/css/bootstrap.min.css" rel="stylesheet">
      <!-- Flex Slider CSS -->
      <link href="<?php echo base_url();?>public/css/flexslider.css" rel="stylesheet">
      <!-- Pretty Photo -->
      <link href="<?php echo base_url();?>public/css/prettyPhoto.css" rel="stylesheet">
      <!-- Font awesome CSS -->
      <link href="<?php echo base_url();?>public/css/font-awesome.min.css" rel="stylesheet">     
      <!-- Custom CSS -->
      <link href="<?php echo base_url();?>public/css/style.css" rel="stylesheet">
      <!-- Color Stylesheet - orange, blue, pink, brown, red or green-->
      <link href="<?php echo base_url();?>public/css/blue.css" rel="stylesheet">       
      <!-- Favicon -->
      <link rel="shortcut icon" href="<?php echo base_url();?>public/img/favicon.png">
      <!-- Javascript files -->
      <!-- jQuery -->
      <script src="<?php echo base_url();?>public/js/jquery.js"></script>
      <!-- Bootstrap JS -->
      <script src="<?php echo base_url();?>public/js/bootstrap.min.js"></script>
      <!-- Isotope, Pretty Photo JS -->
      <script src="<?php echo base_url();?>public/js/jquery.isotope.js"></script>
      <script src="<?php echo base_url();?>public/js/jquery.prettyPhoto.js"></script>
      <!-- Support Page Filter JS -->
      <script src="<?php echo base_url();?>public/js/filter.js"></script>
      <!-- Flex slider JS -->
      <script src="<?php echo base_url();?>public/js/jquery.flexslider-min.js"></script>
      <!-- Respond JS for IE8 -->
      <script src="<?php echo base_url();?>public/js/respond.min.js"></script>
      <!-- HTML5 Support for IE -->
      <script src="<?php echo base_url();?>public/js/html5shiv.js"></script>
      <!-- Custom JS -->
      <script src="<?php echo base_url();?>public/js/custom.js"></script>
      <script src="<?php echo base_url();?>public/js/jquery.cycle.all.js"></script>
      <script>
      $(document).ready(function(){
        $('#open').click(function(){              
              $('.popup-overlay').fadeIn('slow');
              $('.popup-overlay').height($(window).height());
              return false;
          });          
          $('#close').click(function(){
              $('#popup').fadeOut('slow');
              $('.popup-overlay').fadeOut('slow');
              return false;
          });
      });
      /* Flex Slider */
      $(window).load(function() {
        $('#popup').fadeIn('slow');
        $('.flexslider').flexslider({
         animation: "slide",
         controlNav: true,
         pauseOnHover: true,
         slideshowSpeed: 15000
        });
      });
      $(document).ready(function(){
         $('#rotar1').cycle({
            fx:     'scrollUp',
            timeout: 5000,
            delay:  -100
         });
      });
      $(document).ready(function(){
         $('#rotar2').cycle({
            fx:     'scrollUp',
            timeout: 5000,
            delay:  -100
         });
      });
      $(document).ready(function(){
         $('#rotar3').cycle({
            fx:     'scrollUp',
            timeout: 5000,
            delay:  -100
         });
      });
      </script>   
   </head>  
   <body>
<!-- Header starts -->
<header>
   <div class="container">
      <div class="row">
         <div class="col-md-4 col-sm-4">
            <div class="logo">
                  <a href="http://www.paccperu.org.pe"><img src="<?php echo base_url();?>public/img/logo.png" alt="" title="Programa de Adaptación al Cambio Climático :: PACC Perú" /></a>
            </div>      
         </div>
         <div class="col-md-4 col-sm-4 col-sm-offset-4 col-md-offset-4">
            <div class="list">               
               <div class="phone">
                  <i class="icon-phone"></i><strong>Idioma:</strong> Espa&ntilde;ol | <a href="<?php echo base_url();?>en">Ingl&eacute;s</a>
               </div>            
               <hr>
               <div class="email">
                  <i class="icon-envelope-alt"></i><strong> Correo:</strong> pacc@helvetas.org
               </div>
               <hr>
               <center>
               <div class="social">
                <a href="https://www.facebook.com/pages/PACC-PERU/390597281030129?fref=ts" title="Facebook PACC Perú"><i class="fa fa-facebook"></i></a>
                <a href="https://www.youtube.com/channel/UC8W7wdGHgzZNVLTnP4fkmUw" title="Canal Youtube PACC Perú"><i class="fa fa-youtube"></i></a>
                <a href="https://google.com/+PaccPeruOrgPe"><i class="fa fa-google-plus"></i></a>
               </div>
               </center>
            </div>
         </div>  
      </div>
   </div>
</header>
<!-- Header ends -->

<!-- Navigation Starts -->
<div class="navbar bs-docs-nav" role="banner">
  <div class="container">
    <div class="navbar-header">
      <button class="navbar-toggle" type="button" data-toggle="collapse" data-target=".bs-navbar-collapse">
        <span class="sr-only"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
      </button>
    </div>
    <nav class="collapse navbar-collapse bs-navbar-collapse" role="navigation">
      <ul class="nav navbar-nav">
    <!-- Main menu -->
    <li><a href="<?php echo base_url();?>"><i class="glyphicon glyphicon-home"></i> Inicio</a></li>
      <li class="dropdown">
    <a href="" class="dropdown-toggle" data-toggle="dropdown">PACC Per&uacute; <b class="caret"></b></a>
    <!-- Submenus -->
    <ul class="dropdown-menu">
      <li><a href="<?php echo base_url();?>es/quienes_somos">Qui&eacute;nes Somos</a></li>
      <li><a href="<?php echo base_url();?>es/niveles_intervencion">Niveles de intervenci&oacute;n</a></li>
      <li><a href="<?php echo base_url();?>es/contexto">Contexto</a></li>
      <li><a href="<?php echo base_url();?>es/enfoque">Enfoque</a></li>                  
      <li><a href="<?php echo base_url();?>es/equipo_profesional">Equipo profesional</a></li>
    </ul>
    </li>    
   <li class="dropdown">
    <a href="" class="dropdown-toggle" data-toggle="dropdown">Primera Fase <b class="caret"></b></a>
    <!-- Submenus -->
    <ul class="dropdown-menu">
      <li><a href="<?php echo base_url();?>es/primera_fase">Primera fase (Febrero 2009 - Abril 2013)</a></li>
      <li><a href="<?php echo base_url();?>es/objetivos_primera_fase">Objetivos</a></li>
      <li><a href="<?php echo base_url();?>es/ejes_tematicos_primera_fase">Ejes Tem&aacute;ticos</a></li>
      <li><a href="<?php echo base_url();?>es/efectos_impactos_primera_fase">Efectos e Impacto</a></li>
      <li><a href="<?php echo base_url();?>es/productos_servicios_primera_fase">Productos y Servicios</a></li>
      <li><a href="<?php echo base_url();?>es/galeria_imagenes_primera_fase/"><i class="glyphicon glyphicon-picture"></i> Galer&iacute;a de imagenes</a></li>
    </ul>
    </li>
    <li class="dropdown">
    <a href="" class="dropdown-toggle" data-toggle="dropdown">Segunda Fase <b class="caret"></b></a>
    <!-- Submenus -->
    <ul class="dropdown-menu">
      <li><a href="<?php echo base_url();?>es/segunda_fase">Segunda fase (Mayo 2013 - Diciembre 2016)</a></li>
      <li><a href="<?php echo base_url();?>es/objetivos_segunda_fase">Objetivos</a></li>
      <li><a href="<?php echo base_url();?>es/efectos_segunda_fase">Efectos</a></li>
      <li><a href="<?php echo base_url();?>es/estrategias_segunda_fase">Estrategias</a></li>                  
      <li><a href="<?php echo base_url();?>es/galeria_imagenes_segunda_fase/"><i class="glyphicon glyphicon-picture"></i> Galer&iacute;a de imagenes</a></li>
    </ul>
    </li>                   
    <li><a href="<?php echo base_url();?>es/noticias"><i class="glyphicon glyphicon-globe"></i> Noticias</a></li>
    <li class="dropdown">
    <a href="" class="dropdown-toggle" data-toggle="dropdown"><i class="glyphicon glyphicon-book"></i> Publicaciones <b class="caret"></b></a>
    <!-- Submenus -->
    <ul class="dropdown-menu">
      <li><a href="<?php echo base_url();?>es/publicaciones/2/">Art&iacute;culos Cient&iacute;ficos</a></li>
      <li><a href="<?php echo base_url();?>es/publicaciones/15/">Agendas de Investigaci&oacute;n</a></li>
      <li><a href="<?php echo base_url();?>es/publicaciones/3/">Cartillas</a></li>
      <li><a href="<?php echo base_url();?>es/publicaciones/16/">Brochure</a></li>
      <li><a href="<?php echo base_url();?>es/publicaciones/17/">Boletines</a></li>
      <li><a href="<?php echo base_url();?>es/publicaciones/4/">Estudios Locales</a></li>
      <li><a href="<?php echo base_url();?>es/publicaciones/5/">Estudios Nacionales y Biregionales</a></li>
      <li><a href="<?php echo base_url();?>es/publicaciones/6/">Estrategias Regionales</a></li> 
      <li><a href="<?php echo base_url();?>es/publicaciones/7/">Gesti&oacute;n del Conocimiento</a></li>
      <li><a href="<?php echo base_url();?>es/publicaciones/8/">Gu&iacute;as para el presupuesto participativo</a></li>
      <li><a href="<?php echo base_url();?>es/publicaciones/12/">Infograf&iacute;as</a></li>
      <li><a href="<?php echo base_url();?>es/publicaciones/13/">Infobriefs</a></li>
      <li><a href="<?php echo base_url();?>es/publicaciones/14/">Manuales t&eacute;cnicos</a></li>
      <li><a href="<?php echo base_url();?>es/publicaciones/10/">Memorias</a></li> 
      <li><a href="<?php echo base_url();?>es/publicaciones/9/">M&oacute;dulos de Cambio Clim&aacute;tico</a></li>
      <li><a href="<?php echo base_url();?>es/publicaciones/11/">Planes e Informes</a></li>      
      <li><a href="<?php echo base_url();?>es/publicaciones/1/">Otras Publicaciones</a></li>
    </ul>
    </li>
    <li><a href="<?php echo base_url();?>es/biblioteca_virtual"><i class="glyphicon glyphicon-bookmark"></i> Biblioteca Virtual</a></li>
      
  </ul>
    </nav>
  </div>
</div>
<!--/ Navigation Ends -->