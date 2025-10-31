<?php
defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.');
?>
<!DOCTYPE html>
<html lang="en"><head><meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Panel de Administración Programa de Adaptación al Cambio Climático - PACC Perú">
    <meta name="author" content="PACC Perú">
    <!--<link rel="icon" href="http://getbootstrap.com/favicon.ico">-->
    <title>Panel de Administración</title>
    <link href="<?php echo base_url();?>public/css/bootstrap.min.css" rel="stylesheet">
    <script class="include" src="<?php echo base_url();?>public/js/jquery-1.10.2.min.js"></script>
    <script class="include" src="<?php echo base_url();?>public/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="<?php echo base_url();?>public/js/bootstrap.validator.js"></script>   
  </head>
  <body>
    <div class="container">
      <div class="row">
        <div class="page-header">
          <nav>
          <ul class="nav nav-pills pull-right">
            <li role="presentation" class="active"><a href="http://www.paccperu.org.pe/"><span class="glyphicon glyphicon-home"></span> Inicio</a></li>
          </ul>
        </nav>
          <h3 class="text-muted"><i class="glyphicon glyphicon-globe"></i> Programa de Adaptación al Cambio Climático</h3>
        </div>
        <?php if(!$this->session->userdata('logged_in')) { ?>
        <div class="col-lg-5 col-lg-offset-2">
          <?php $parametros = array("id" => "formulario", "name" => "formulario","class"=>"form-horizontal");
            echo form_open('../gestionpacc',$parametros); ?>
            
                <fieldset>
                    <legend style="color:#30add1;"><i class="glyphicon glyphicon-menu-hamburger"></i> Iniciar sesión</legend>



                    <div class="form-group">
                        <label class="col-lg-4 control-label"><i class="glyphicon glyphicon-user"></i> Usuario: </label>
                        <div class="col-lg-7">
                            <input type="text" class="form-control" id="usuario" name="usuario" placeholder="Ingrese usuario" maxlength="100">
                        </div>                        
                    </div>

                    <div class="form-group">
                        <label class="col-lg-4 control-label"><i class="glyphicon glyphicon-lock"></i> Contraseña: </label>
                        <div class="col-lg-7">
                            <input type="password" class="form-control" id="contraseña" name="contraseña" placeholder="Ingrese contraseña" maxlength="100"/>
                        </div>
                    </div>  
                </fieldset>

                <div class="form-group text-right">
                    <div class="col-lg-7 col-lg-offset-4">
                        <button type="submit" class="btn btn-primary"><span class="glyphicon glyphicon-log-in"></span> Ingresar</button>
                    </div>
                </div>
            <?php echo form_close(); ?>
            <?php echo $this->session->flashdata('msg'); ?>
        </div>
        <div class="span8">    
          <img src="../public/img/paccperu.jpg" alt="Equipo PACC Perú" border="1" width="480" height="300" />
        </div>
        <?php } else { ?>
        <div class="text-center">
            <img src="../public/img/facebook.jpg" class="img-polaroid">
            <p class="text-center"><strong>Usuario: </strong><?php echo $this->session->userdata('logged_in')["nombres_apellidos"]; ?></p>
            <a href="/gestionpacc/cerrarsesion" class="btn btn-primary"><i class="glyphicon glyphicon-log-out"></i> Cerrar Sesión</a>
            <a href="/gestionpacc/menu/001" class="btn btn-warning"><i class="glyphicon glyphicon-log-in"></i> Administración</a>
        </div>
        <?php } ?>
      </div>
      <br/>
      
      <footer class="footer text-right">
        © PACC Perú <?php echo date('Y')?> - Panel de administración
      </footer>
    </div> <!-- /container -->
<script type="text/javascript">
$('#formulario').find('[name="usuario"]').focus();
$(document).ready(function() {
    $('#formulario').bootstrapValidator({
        message: 'Este valor no es válido.',
        feedbackIcons: {
            valid: 'glyphicon glyphicon-ok',
            invalid: 'glyphicon glyphicon-remove',
            validating: 'glyphicon glyphicon-refresh'
        },
        fields: {
            usuario: {
                message: 'El nombre de usuario no es válido.',
                validators: {
                    notEmpty: {
                        message: 'El Usuario es necesario y no puede estar vacío.'
                    },
                    stringLength: {
                        min: 6,
                        max: 100,
                        message: 'El nombre de usuario debe ser mayor de 6 y menos de 100 caracteres de longitud.'
                    }
                }
            },            
            contraseña: {
                validators: {
                    notEmpty: {
                        message: 'La contraseña es necesaria y no puede estar vacío.'
                    },
                    identical: {
                        field: 'confirmPassword',
                        message: 'La contraseña y su confirman no son los mismos'
                    }
                }
            }
        }
    });
});
</script>
</body></html>