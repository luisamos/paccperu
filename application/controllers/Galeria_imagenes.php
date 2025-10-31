<?php defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.');
/**
*	Controlador: Galería de imágenes
*	@author Luis Amos
*	Fecha de creación: 24-05-2016
*	Fecha de modificación: 08-06-2016
*/
class Galeria_imagenes extends CI_Controller 
{
	function __construct()
	{
		parent::__construct();
    $this->load->model('galeria_imagenes_model');
	}

  function actualizar()
  {
    $this->form_validation->set_error_delimiters('<div class="error">','</div>');
    $this->form_validation->set_rules('codigo','code','trim|required|integer|xss_clean');
    $this->form_validation->set_rules('titulo','title','trim|required|min_length[6]|max_length[100]|xss_clean');
    $this->form_validation->set_rules('url_caratula','img','xss_clean');
    $this->form_validation->set_rules('fase','fase','trim|required|min_length[1]|max_length[3]|xss_clean');
    $this->form_validation->set_rules('idioma','idioma','trim|required|min_length[1]|max_length[10]|xss_clean');
    $this->form_validation->set_rules('fecha','date','trim|required|xss_clean|callback_validar_fecha');    
    if($this->form_validation->run() == false) 
    {
      $jsondata['title'] = "error";
      $jsondata['html'] = '<div class="alert alert-danger"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span><strong> Error!</strong> Campos inválidos</div>';
    }
    else
    {
      if($this->session->userdata('logged_in')) 
      {
        $galeria_imagenes = new galeria_imagenes_entity();
        $codigo = $this->input->post('codigo');
        $galeria_imagenes->setCodigo($codigo);
        $galeria_imagenes->setTitulo($this->input->post('titulo'));        
        $galeria_imagenes->setFase($this->input->post('fase'));
        $galeria_imagenes->setIdioma($this->input->post('idioma'));
        $galeria_imagenes->setFecha($this->input->post('fecha'));
        $resultado = $this->galeria_imagenes_model->actualizar($galeria_imagenes);

        if($resultado>0 || isset($_FILES['url_caratula']))
        {
          if(isset($_FILES['url_caratula']))
          {
            $extension = ".".PATHINFO($_FILES['url_caratula']['name'], PATHINFO_EXTENSION);
            $configuracion['upload_path'] = "imagenes/galerias/";
            $configuracion['file_name'] = $codigo.$extension;
            $configuracion['allowed_types'] = 'png|jpeg|jpg|gif';
            $configuracion['remove_spaces']=true;
            $configuracion['max_size'] = '2048';
            $configuracion['overwrite'] = true;
            $this->load->library('upload', $configuracion);
            $this->upload->overwrite = true;

            if($this->upload->do_upload('url_caratula'))
            {
              $url_caratula = 'imagenes/galerias/'.$codigo.$extension;
              $this->galeria_imagenes_model->actualizar_url_caratula($url_caratula,$codigo);
              $mensaje = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se actualizó la galería de imágenes correctamente</div>";
            }
            else $mensaje = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se actualizó la galería de imágenes, pero no se actualizó la carátula</div>";
          }
          else $mensaje = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se actualizó la galería de imágenes correctamente</div>";

          $jsondata['title'] = "correcto";
          $jsondata['id'] = $this->security->get_csrf_hash();
          $jsondata['html'] = $mensaje;
        }
        else
        {
          $jsondata['title'] = "error";
          $jsondata['id'] = $this->security->get_csrf_hash();
          $jsondata['html'] = "<div class='alert alert-danger'><span class='glyphicon glyphicon-remove' aria-hidden='true'></span><strong> Error!</strong> en actualizar la galería de imágenes, modificar campos!</div>";
        }
      }
      else 
      {
        $jsondata['title'] = "error";
        $jsondata['id'] = $this->security->get_csrf_hash();
        $jsondata['html'] = "<div class='alert alert-error'><span class='glyphicon glyphicon-remove' aria-hidden='true'></span><strong>Error!</strong> Invalidos argumentos</div>";
      }               
    }
    echo json_encode($jsondata);
  }

  function actualizar_fotografia()
  {
    $this->form_validation->set_error_delimiters('<div class="error">','</div>');
    $this->form_validation->set_rules('codigo','code','trim|required|integer|xss_clean');
    $this->form_validation->set_rules('url_caratula','img','xss_clean');
    $this->form_validation->set_rules('fecha','date','trim|required|xss_clean|callback_validar_fecha');

    if($this->form_validation->run() == false) 
    {
      $jsondata['title'] = "error";
      $jsondata['html'] = '<div class="alert alert-danger"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span><strong> Error!</strong> Campos inválidos</div>';
    }
    else
    {
      if($this->session->userdata('logged_in')) 
      {
        $fotografia = new galeria_imagenes_entity();
        $codigo = $this->input->post('codigo');
        $fotografia->setCodigo($codigo);        
        $fotografia->setFecha($this->input->post('fecha'));
        $resultado = $this->galeria_imagenes_model->actualizar_fotografia($fotografia);

        if($resultado>0 || isset($_FILES['url_caratula']))
        {
          if(isset($_FILES['url_caratula']))
          {
            $extension = ".".PATHINFO($_FILES['url_caratula']['name'], PATHINFO_EXTENSION);
            $configuracion['upload_path'] = "imagenes/galerias/";
            $configuracion['file_name'] = $codigo.$extension;
            $configuracion['allowed_types'] = 'png|jpeg|jpg|gif';
            $configuracion['remove_spaces']=true;
            $configuracion['max_size'] = '2048';
            $configuracion['overwrite'] = true;
            $this->load->library('upload', $configuracion);
            $this->upload->overwrite = true;

            if($this->upload->do_upload('url_caratula'))
            {
              $url_caratula = 'imagenes/galerias/'.$codigo.$extension;
              $this->galeria_imagenes_model->actualizar_url_caratula($url_caratula,$codigo);
              $mensaje = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se actualizó la fotografía correctamente</div>";
            }
            else $mensaje = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se actualizó la fotografía, pero no se actualizó la carátula</div>";
          }
          else $mensaje = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se actualizó la fotografía correctamente</div>";

          $jsondata['title'] = "correcto";
          $jsondata['id'] = $this->security->get_csrf_hash();
          $jsondata['html'] = $mensaje;
        }
        else
        {
          $jsondata['title'] = "error";
          $jsondata['id'] = $this->security->get_csrf_hash();
          $jsondata['html'] = "<div class='alert alert-danger'><span class='glyphicon glyphicon-remove' aria-hidden='true'></span><strong> Error!</strong> en actualizar la noticia, modificar campos!</div>";
        }
      }
      else 
      {
        $jsondata['title'] = "error";
        $jsondata['id'] = $this->security->get_csrf_hash();
        $jsondata['html'] = "<div class='alert alert-error'><span class='glyphicon glyphicon-remove' aria-hidden='true'></span><strong>Error!</strong> Invalidos argumentos</div>";
      }               
    }
    echo json_encode($jsondata); 
  }

  function agregar()
  {
    $this->form_validation->set_error_delimiters('<div class="error">','</div>');
    $this->form_validation->set_rules('titulo','title','trim|required|min_length[6]|max_length[100]|xss_clean');
    $this->form_validation->set_rules('url_caratula','img','xss_clean');
    $this->form_validation->set_rules('fase','fase','trim|required|min_length[1]|max_length[3]|xss_clean');
    $this->form_validation->set_rules('idioma','idioma','trim|required|min_length[1]|max_length[10]|xss_clean');
    $this->form_validation->set_rules('fecha','date','trim|required|xss_clean|callback_validar_fecha');

    if($this->form_validation->run() == false) 
    {
      $jsondata['title'] = "error";
      $jsondata['html'] = '<div class="alert alert-danger"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span><strong> Error!</strong> Campos inválidos</div>';
    }
    else
    {
      if($this->session->userdata('logged_in')) 
      {
        $galeria_imagenes = new galeria_imagenes_entity();
        $galeria_imagenes->setTitulo($this->input->post('titulo'));        
        $galeria_imagenes->setFase($this->input->post('fase'));
        $galeria_imagenes->setIdioma($this->input->post('idioma'));
        $galeria_imagenes->setFecha($this->input->post('fecha'));
        $padre = $this->galeria_imagenes_model->agregar($galeria_imagenes);

        if($padre>0) 
        {
          $mensaje=""; 

          if(isset($_FILES['url_caratula']))
          {
            $this->load->library('upload');
            $files = $_FILES['url_caratula'];
            $total    = count($files['name']);
            
            $configuracion['upload_path'] = "imagenes/galerias/";            
            $configuracion['allowed_types'] = 'png|jpeg|jpg|gif';
            $configuracion['remove_spaces']=true;
            $configuracion['max_size'] = "10240";
            $configuracion['overwrite'] = true;

            for($i = 0; $i < $total; $i++)
            {
              $extension = ".".PATHINFO($files['name'][$i], PATHINFO_EXTENSION);              
              $_FILES['files']['name']= $files['name'][$i];
              $_FILES['files']['type']= $files['type'][$i];
              $_FILES['files']['tmp_name']= $files['tmp_name'][$i];
              $_FILES['files']['error']= $files['error'][$i];
              $_FILES['files']['size']= $files['size'][$i];

              if($i==0)
              {
                $nombre = $padre.$extension;
                $configuracion['file_name'] = $nombre;
                $this->upload->initialize($configuracion);
                $this->upload->overwrite = true;

                if($this->upload->do_upload('files'))
                {                
                    $url_caratula = 'imagenes/galerias/'.$nombre;
                    $this->galeria_imagenes_model->actualizar_url_caratula($url_caratula,$padre);
                }
                else 
                {
                  $error = $this->upload->display_errors();
                  $mensaje = $mensaje."</br>Excepto: ".$files['name'][$i].": ".$error;
                }
              }
              else
              {
                $codigo = $this->galeria_imagenes_model->agregar_fotografia($padre);
                if($codigo>0)
                {
                  $nombre = $codigo.$extension;
                  $configuracion['file_name'] = $nombre;
                  $this->upload->initialize($configuracion);
                  $this->upload->overwrite = true;

                  if($this->upload->do_upload('files'))
                  {             
                    $url_caratula = 'imagenes/galerias/'.$nombre;
                    $this->galeria_imagenes_model->actualizar_url_caratula($url_caratula,$codigo);
                  }
                  else 
                  {
                    $error = $this->upload->display_errors();
                    $mensaje = $mensaje."</br>Excepto: ".$files['name'][$i].": ".$error;
                  }
                }
                else $mensaje = $mensaje."</br>Excepto: ".$files['name'][$i];
              }              
            } 

            $mensaje = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se agregó la galería de imágenes. $mensaje</div>";
          }
          else $mensaje = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se agregó la galería de imágenes, pero no se cargó ninguna fotografía</div>";

          $jsondata['title'] = "correcto";
          $jsondata['id'] = $this->security->get_csrf_hash();
          $jsondata['html'] = $mensaje;
        }
        else
        {
          $jsondata['title'] = "error";
          $jsondata['id'] = $this->security->get_csrf_hash();
          $jsondata['html'] = "<div class='alert alert-danger'><span class='glyphicon glyphicon-remove' aria-hidden='true'></span><strong> Error!</strong> en agregar la galería de imágenes</div>";
        }
      }
      else 
      {
        $jsondata['title'] = "error";
        $jsondata['id'] = $this->security->get_csrf_hash();
        $jsondata['html'] = "<div class='alert alert-error'><span class='glyphicon glyphicon-remove' aria-hidden='true'></span><strong>Error!</strong> Invalidos argumentos</div>";
      }               
    }
    echo json_encode($jsondata);          
  }

  function agregar_fotografia()
  {
    $this->form_validation->set_error_delimiters('<div class="error">','</div>');        
    $this->form_validation->set_rules('url_caratula','url','xss_clean'); 
    $this->form_validation->set_rules('fecha','date','trim|required|xss_clean|callback_validar_fecha');
    $this->form_validation->set_rules('padre','padre','trim|required|integer|xss_clean');

    if($this->form_validation->run() == false) 
    {
      $jsondata['title'] = "error";
      $jsondata['html'] = '<div class="alert alert-danger"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span><strong> Error!</strong> Campos invalidos</div>';
    }
    else
    {
      if($this->session->userdata('logged_in')) 
      {
        $fotografia = new galeria_imagenes_entity();
        $fotografia->setFecha($this->input->post('fecha'));
        $fotografia->setPadre($this->input->post('padre'));
        $codigo = $this->galeria_imagenes_model->agregar_fotografia($fotografia);

        if($codigo>0 || isset($_FILES['url_caratula']))
        {
          if(isset($_FILES['url_caratula']))
          {
            $mensaje = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se agregó correctamente la fotografía.</div>";

            $extension = ".".PATHINFO($_FILES['url_caratula']['name'], PATHINFO_EXTENSION);
            $configuracion['upload_path'] = "imagenes/galerias/";
            $configuracion['file_name'] = $codigo.$extension;
            $configuracion['allowed_types'] = 'png|jpeg|jpg|gif';
            $configuracion['remove_spaces']=true;
            $configuracion['max_size'] = '2048';
            $configuracion['overwrite'] = true;
            $this->load->library('upload', $configuracion);
            $this->upload->overwrite = true;

            if($this->upload->do_upload('url_caratula'))
            {
              $url_caratula = 'imagenes/galerias/'.$codigo.$extension;
              $this->galeria_imagenes_model->actualizar_url_caratula($url_caratula,$codigo);              
            }
            else $mensaje = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se agregó la fotografía, pero no se adjunto la imagen</div>";
          }
          else $mensaje = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se agregó la fotografía correctamente</div>";

          $jsondata['title'] = "correcto";
          $jsondata['id'] = $this->security->get_csrf_hash();
          $jsondata['html'] = $mensaje;
        }
        else
        {
          $jsondata['title'] = "error";
          $jsondata['id'] = $this->security->get_csrf_hash();
          $jsondata['html'] = "<div class='alert alert-danger'><span class='glyphicon glyphicon-remove' aria-hidden='true'></span><strong> Error!</strong> en agregar la fotografía, modificar campos!</div>";
        }
      }
      else 
      {
        $jsondata['title'] = "error";
        $jsondata['id'] = $this->security->get_csrf_hash();
        $jsondata['html'] = "<div class='alert alert-error'><span class='glyphicon glyphicon-remove' aria-hidden='true'></span><strong>Error!</strong> Invalidos argumentos</div>";
      }               
    }
    echo json_encode($jsondata);          
  }

  function buscar($codigo)
  {
    if($this->session->userdata('logged_in'))
    {
      $lista = $this->galeria_imagenes_model->buscar($codigo);
      $datos['buscar'] = true;
      $datos['lista'] = $lista;
      $this->load->view('/gestionpacc/listar_galeria_imagenes',$datos);          
    }       
  }

  function buscar_fotografia($codigo)
  {
    if($this->session->userdata('logged_in'))
    {
      $lista = $this->galeria_imagenes_model->buscar_fotografia($codigo);
      $datos['buscar'] = true;
      $datos['lista'] = $lista;
      $this->load->view('/gestionpacc/listar_fotografia',$datos);          
    }       
  }

  function eliminar()
  {
    $this->form_validation->set_error_delimiters('<div class="error">','</div>');
    $this->form_validation->set_rules('codigo','code','trim|required|integer|xss_clean');

    if($this->form_validation->run() == false) 
    {
      $jsondata['title'] = "error";
      $jsondata['html'] = '<div class="alert alert-danger"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span><strong> Error!</strong> Campos inválidos</div>';
    }
    else
    {
      if($this->session->userdata('logged_in')) 
      {
        $galeria_imagenes = new galeria_imagenes_entity();
        $galeria_imagenes->setCodigo($this->input->post('codigo'));
        $resultado = $this->galeria_imagenes_model->eliminar($galeria_imagenes);
        if($resultado>0) 
        {
          $jsondata['title'] = "correcto";
          $jsondata['id'] = $this->security->get_csrf_hash();
          $jsondata['html'] = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se eliminó la galería de imágenes</div>";
            
        }
        else
        {
          $jsondata['title'] = "error";
          $jsondata['id'] = $this->security->get_csrf_hash();
          $jsondata['html'] = "<div class='alert alert-danger'><span class='glyphicon glyphicon-remove' aria-hidden='true'></span><strong> Error!</strong> en eliminar la galería de imágenes</div>";
        }
      }
      else 
      {
        $jsondata['title'] = "error";
        $jsondata['id'] = $this->security->get_csrf_hash();
        $jsondata['html'] = "<div class='alert alert-error'><span class='glyphicon glyphicon-remove' aria-hidden='true'></span><strong>Error!</strong> Invalidos argumentos</div>";
      }               
    }
    echo json_encode($jsondata);     
  }

  private function ir_enlace()
  {
    redirect(base_url('es'), 'refresh'); 
  }

  function listar()
  {
    if($this->session->userdata('logged_in'))
    {
      $lista = $this->galeria_imagenes_model->listar();
      $datos['buscar'] = false;
      $datos['lista'] = $lista;
      $this->load->view('/gestionpacc/listar_galeria_imagenes',$datos);          
    }
  }

  function listar_fotografia($codigo)
  {
    if($this->session->userdata('logged_in'))
    {
      if(isset($codigo))
      {
        if(is_numeric($codigo))
        {
          $lista = $this->galeria_imagenes_model->listar_fotografia($codigo);
          $datos['buscar'] = false;
          $datos['lista'] = $lista;      
          $this->load->view('/gestionpacc/listar_fotografia',$datos);
        }
        else redirect(base_url('gestionpacc/menu/005'), 'refresh');       
      }
      else redirect(base_url('gestionpacc/menu/005'), 'refresh');
    }    
  }

  function validar_fecha($fecha)
  {
    $d = DateTime::createFromFormat('Y-m-d', $fecha);
    return $d && $d->format('Y-m-d') === $fecha;
  } 
}
?>