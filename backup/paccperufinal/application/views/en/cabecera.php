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
      echo "<meta property='og:url' content='".base_url()."news.php?wn=$codigo'>";
      echo "<meta property='og:site_name' content='".base_url()."'>";
      echo "<meta property='og:image' content='".base_url()."$caratula'>";
      echo "<meta property='og:description' content='$descripcion'>";

      echo "<meta name='twitter:card' content='summary'/>";
      echo "<meta name='twitter:site' content='".base_url()."news.php?wn=$codigo'>";
      echo "<meta name='twitter:title' content='$titulo'>";
      echo "<meta name='twitter:description' content='$descripcion'>";
      echo "<meta name='twitter:creator' content='@pacc_peru'>";
    }
    ?>
    <meta http-equiv="x-dns-prefetch-control" content="on">

    <meta name="description" content="Program adaptation to climate change :: PACC Per&uacute;">
    <meta name="keywords" content="Program adaptation to climate change Peruvian, Cusco, Apur&iacute;mac, Adaptaci&oacute;n, CC">
    <meta name="author" content="Program adaptation to climate change :: PACC Per&uacute;">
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
                  <a href="http://www.paccperu.org.pe"><img src="<?php echo base_url();?>public/img/logo.png" alt="" title="Program adaptation to climate change :: PACC Perú" /></a>
            </div>      
         </div>
         <div class="col-md-4 col-sm-4 col-sm-offset-4 col-md-offset-4">
            <div class="list">               
               <div class="phone">
                  <i class="icon-phone"></i><strong>Language:</strong> <a href="<?php echo base_url();?>">Spanish</a> | English
               </div>            
               <hr>
               <div class="email">
                  <i class="icon-envelope-alt"></i><strong> Email:</strong> pacc@helvetas.org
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
    <li><a href="<?php echo base_url();?>en"><i class="glyphicon glyphicon-home"></i> Home</a></li>
      <li class="dropdown">
    <a href="" class="dropdown-toggle" data-toggle="dropdown">PACC Per&uacute; <b class="caret"></b></a>
    <!-- Submenus -->
    <ul class="dropdown-menu">
      <li><a href="<?php echo base_url();?>en/about_us">About us</a></li>
      <li><a href="<?php echo base_url();?>en/intervention_level">Intervention level</a></li>
      <li><a href="<?php echo base_url();?>en/context">Context</a></li>
      <li><a href="<?php echo base_url();?>en/approach">Approach</a></li>                  
      <li><a href="<?php echo base_url();?>en/professional_equipment">Professional equipment</a></li>
    </ul>
    </li>    
   <li class="dropdown">
    <a href="" class="dropdown-toggle" data-toggle="dropdown">First phase <b class="caret"></b></a>
    <!-- Submenus -->
    <ul class="dropdown-menu">
      <li><a href="<?php echo base_url();?>en/first_phase">First phase (February 2009 - April 2013)</a></li>
      <li><a href="<?php echo base_url();?>en/objectives_first_phase">Objectives</a></li>
      <li><a href="<?php echo base_url();?>en/subject_matters_first_phase">Subject-matters</a></li>
      <li><a href="<?php echo base_url();?>en/effect_impact_first_phase">Effect and Impact</a></li>
      <li><a href="<?php echo base_url();?>en/products_services_first_phase">Products and Services</a></li>
      <li><a href="<?php echo base_url();?>en/photo_album_first_phase/"><i class="glyphicon glyphicon-picture"></i> Photo album</a></li>
    </ul>
    </li>
    <li class="dropdown">
    <a href="" class="dropdown-toggle" data-toggle="dropdown">Second Fase <b class="caret"></b></a>
    <!-- Submenus -->
    <ul class="dropdown-menu">
      <li><a href="<?php echo base_url();?>en/second_phase">Second phase (May 2013 - December 2016)</a></li>
      <li><a href="<?php echo base_url();?>en/objectives_second_phase">Objectives</a></li>
      <li><a href="<?php echo base_url();?>en/effect_second_phase">Effect</a></li>
      <li><a href="<?php echo base_url();?>en/strategies_second_phase">Strategies</a></li>                  
      <li><a href="<?php echo base_url();?>en/photo_album_second_phase/"><i class="glyphicon glyphicon-picture"></i> Photo album</a></li>
    </ul>
    </li>                   
    <li><a href="<?php echo base_url();?>en/news"><i class="glyphicon glyphicon-globe"></i> News</a></li>
    <li class="dropdown">
    <a href="" class="dropdown-toggle" data-toggle="dropdown"><i class="glyphicon glyphicon-book"></i> Publications <b class="caret"></b></a>
    <!-- Submenus -->
    <ul class="dropdown-menu">
      <li><a href="<?php echo base_url();?>en/publications/2/">Scientific Articles</a></li>
       <li><a href="<?php echo base_url();?>en/publications/15/">Diary of investigation</a></li>
      <li><a href="<?php echo base_url();?>en/publications/3/">Primers</a></li>
      <li><a href="<?php echo base_url();?>en/publications/16/">Brochure</a></li>
      <li><a href="<?php echo base_url();?>en/publications/17/">Newsletters</a></li>
      <li><a href="<?php echo base_url();?>en/publications/4/">Local Studies</a></li>
      <li><a href="<?php echo base_url();?>en/publications/5/">National Studies and bioregional</a></li>
      <li><a href="<?php echo base_url();?>en/publications/6/">Regional Strategies</a></li>
      <li><a href="<?php echo base_url();?>en/publications/7/">Knowledge Management</a></li>
      <li><a href="<?php echo base_url();?>en/publications/8/">Guidelines for participatory budgeting</a></li>
      <li><a href="<?php echo base_url();?>en/publications/12/">Infographics</a></li>
      <li><a href="<?php echo base_url();?>en/publications/13/">Infobriefs</a></li>
      <li><a href="<?php echo base_url();?>en/publications/14/">Technical manual</a></li>
      <li><a href="<?php echo base_url();?>en/publications/10/">Memoirs</a></li> 
      <li><a href="<?php echo base_url();?>en/publications/9/">Modules Climate Change</a></li>
      <li><a href="<?php echo base_url();?>en/publications/11/">Plans and Reports</a></li>    
      <li><a href="<?php echo base_url();?>en/publications/1/">Other Publications</a></li>
    </ul>
    </li>
    <li><a href="<?php echo base_url();?>en/virtual_library"><i class="glyphicon glyphicon-bookmark"></i> Virtual Library</a></li>
      
  </ul>
    </nav>
  </div>
</div>
<!--/ Navigation Ends -->