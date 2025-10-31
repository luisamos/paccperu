<?php defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.');
/**
*	Controlador: Enlace
*	@author Luis Amos
*	Fecha de creación: 18-08-2015
*	Fecha de modificación: 10-06-2016
*/
class Enlace extends CI_Controller 
{
	function __construct()
	{
		parent::__construct();
    $this->load->model('enlace_model');
	}

  function actualizar()
  {
    $this->form_validation->set_error_delimiters('<div class="error">','</div>');
    $this->form_validation->set_rules('codigo','code','trim|required|integer|xss_clean');
    $this->form_validation->set_rules('titulo','title','trim|required|min_length[6]|max_length[500]|xss_clean');
    $this->form_validation->set_rules('url_caratula','img','xss_clean');
    $this->form_validation->set_rules('url','url','trim|required|min_length[6]|max_length[500]|valid_url|xss_clean');   
    $this->form_validation->set_rules('activo','active','trim|required|integer|xss_clean');
    $this->form_validation->set_rules('idioma','idioma','trim|required|min_length[1]|max_length[10]|xss_clean');
    $this->form_validation->set_rules('fecha','date','trim|required|xss_clean|callback_validar_fecha');
    
    if($this->form_validation->run() == false) 
    {
      $jsondata['title'] = "error";
      $jsondata['html'] = '<div class="alert alert-error"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span><strong> Error!</strong> Campos invalidos</div>';
    }
    else
    {
      if($this->session->userdata('logged_in')) 
      {
        $enlace = new enlace_entity();
        $codigo = $this->input->post('codigo');
        $enlace->setCodigo($codigo);
        $enlace->setTitulo($this->input->post('titulo'));
        $enlace->setUrl($this->input->post('url'));        
        $enlace->setActivo($this->input->post('activo'));
        $enlace->setIdioma($this->input->post('idioma'));
        $enlace->setFecha($this->input->post('fecha'));
        $resultado = $this->enlace_model->actualizar($enlace);

        if($resultado>0 || isset($_FILES['url_caratula']))
        {
          if(isset($_FILES['url_caratula']))
          {
            $extension = ".".PATHINFO($_FILES['url_caratula']['name'], PATHINFO_EXTENSION);
            $configuracion['upload_path'] = "imagenes/enlaces/";
            $configuracion['file_name'] = $codigo.$extension;
            $configuracion['allowed_types'] = 'png|jpeg|jpg|gif';
            $configuracion['remove_spaces']=true;
            $configuracion['max_size'] = '2048';
            $configuracion['overwrite'] = true;
            $this->load->library('upload', $configuracion);
            $this->upload->overwrite = true;

            if($this->upload->do_upload('url_caratula'))
            {
              $url_caratula = 'imagenes/enlaces/'.$codigo.$extension;
              $this->enlace_model->actualizar_url_caratula($url_caratula,$codigo);
              $mensaje = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se actualizó el enlace correctamente</div>";
            }
            else $mensaje = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se actualizó el enlace, pero no se actualizó la carátula</div>";
          }
          else $mensaje = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se actualizó el enlace correctamente</div>";

          $jsondata['title'] = "correcto";
          $jsondata['id'] = $this->security->get_csrf_hash();
          $jsondata['html'] = $mensaje;
        }
        else
        {
          $jsondata['title'] = "error";
          $jsondata['id'] = $this->security->get_csrf_hash();
          $jsondata['html'] = "<div class='alert alert-danger'><span class='glyphicon glyphicon-remove' aria-hidden='true'></span><strong> Error!</strong> en actualizar el enlace, modificar campos!</div>";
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
    $this->form_validation->set_rules('titulo','title','trim|required|min_length[6]|max_length[500]|xss_clean');
    $this->form_validation->set_rules('url_caratula','img','xss_clean');
    $this->form_validation->set_rules('url','url','trim|required|min_length[6]|max_length[500]|valid_url|xss_clean');   
    $this->form_validation->set_rules('activo','active','trim|required|integer|xss_clean');
    $this->form_validation->set_rules('idioma','idioma','trim|required|min_length[1]|max_length[10]|xss_clean');
    $this->form_validation->set_rules('fecha','date','trim|required|xss_clean|callback_validar_fecha');
    
    if($this->form_validation->run() == false) 
    {
      $jsondata['title'] = "error";
      $jsondata['html'] = '<div class="alert alert-error"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span><strong> Error!</strong> Campos invalidos</div>';
    }
    else
    {
      if($this->session->userdata('logged_in')) 
      {
        $enlace = new enlace_entity();
        $enlace->setTitulo($this->input->post('titulo'));
        $enlace->setUrl($this->input->post('url'));        
        $enlace->setActivo($this->input->post('activo'));
        $enlace->setIdioma($this->input->post('idioma'));
        $enlace->setFecha($this->input->post('fecha'));
        $resultado = $this->enlace_model->agregar($enlace);

        if($resultado>0) 
        {
          if(isset($_FILES['url_caratula']))
          {
            $extension = ".".PATHINFO($_FILES['url_caratula']['name'], PATHINFO_EXTENSION);
            $configuracion['upload_path'] = "imagenes/enlaces/";
            $configuracion['file_name'] = $resultado.$extension;
            $configuracion['allowed_types'] = 'png|jpeg|jpg|gif';
            $configuracion['remove_spaces']=true;
            $configuracion['max_size'] = '2048';
            $configuracion['overwrite'] = true;
            $this->load->library('upload', $configuracion);
            $this->upload->overwrite = true;

            if($this->upload->do_upload('url_caratula'))
            {
              $url_caratula = 'imagenes/enlaces/'.$resultado.$extension;
              $this->enlace_model->actualizar_url_caratula($url_caratula,$resultado);
              $mensaje = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se agregó el enlace</div>";
            }
            else $mensaje = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se agregó el enlace, pero no se cargó la carátula</div>";
          }
          else $mensaje = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se agregó el enlace, pero no se cargó la carátula</div>";

          $jsondata['title'] = "correcto";
          $jsondata['id'] = $this->security->get_csrf_hash();
          $jsondata['html'] = $mensaje;
        }
        else
        {
          $jsondata['title'] = "error";
          $jsondata['id'] = $this->security->get_csrf_hash();
          $jsondata['html'] = "<div class='alert alert-danger'><span class='glyphicon glyphicon-remove' aria-hidden='true'></span><strong> Error!</strong> en agregar el enlace</div>";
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
      $lista = $this->enlace_model->buscar($codigo);
      $datos['buscar'] = true;
      $datos['lista'] = $lista;
      $this->load->view('/gestionpacc/listar_enlace',$datos);          
    }       
  }

  function eliminar()
  {
    $this->form_validation->set_error_delimiters('<div class="error">','</div>');
    $this->form_validation->set_rules('codigo','code','trim|required|integer|xss_clean');
    if($this->form_validation->run() == false) 
    {
      $jsondata['title'] = "error";      
      $jsondata['html'] = '<div class="alert alert-error"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span><strong> Error!</strong> Campos invalidos</div>';
    }
    else
    {
      if($this->session->userdata('logged_in')) 
      {
        $enlace = new enlace_entity();
        $enlace->setCodigo($this->input->post('codigo'));
        $resultado = $this->enlace_model->eliminar($enlace);
        if($resultado>0) 
        {
          $jsondata['title'] = "correcto";
          $jsondata['id'] = $this->security->get_csrf_hash();
          $jsondata['html'] = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se eliminó el enlace</div>";
            
        }
        else
        {
          $jsondata['title'] = "error";
          $jsondata['id'] = $this->security->get_csrf_hash();
          $jsondata['html'] = "<div class='alert alert-danger'><span class='glyphicon glyphicon-remove' aria-hidden='true'></span><strong> Error!</strong> en eliminar en enlace</div>";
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

  function listar()
  {
    if($this->session->userdata('logged_in'))
    {
      $lista = $this->enlace_model->listar();
      $datos['buscar'] = false;
      $datos['lista'] = $lista;
      $this->load->view('/gestionpacc/listar_enlace',$datos);          
    }
  }

  function validar_fecha($fecha)
  {
    $d = DateTime::createFromFormat('Y-m-d', $fecha);
    return $d && $d->format('Y-m-d') === $fecha;
  }
}
?>