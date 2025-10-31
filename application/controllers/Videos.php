<?php defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.');
/**
*	Controlador: Videos
*	@author Luis Amos
*	Fecha de creación: 16-05-2016
*	Fecha de modificación: 04-06-2016
*/
class Videos extends CI_Controller 
{
	function __construct()
	{
		parent::__construct();
    $this->load->model('videos_model');
	}

  function actualizar()
  {
    $this->form_validation->set_error_delimiters('<div class="error">','</div>');
    $this->form_validation->set_rules('codigo','code','trim|required|integer|xss_clean');
    $this->form_validation->set_rules('titulo','title','trim|required|min_length[6]|max_length[500]|xss_clean');
    $this->form_validation->set_rules('url','url','trim|required|min_length[6]|max_length[500]|valid_url|xss_clean');   
    $this->form_validation->set_rules('idioma','idioma','trim|required|min_length[1]|max_length[10]|xss_clean');
     $this->form_validation->set_rules('fecha','date','trim|required|xss_clean|callback_validar_fecha');
    if($this->form_validation->run() == false) 
    {
      $jsondata['title'] = "error";
      $jsondata['html'] = '<div class="alert alert-danger"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span><strong> Error!</strong> Campos invalidos</div>';
    }
    else
    {
      if($this->session->userdata('logged_in')) 
      {
        $videos = new videos_entity();
        $codigo = $this->input->post('codigo');
        $videos->setCodigo($codigo);
        $videos->setTitulo($this->input->post('titulo'));
        $videos->setUrl($this->input->post('url'));            
        $videos->setFecha($this->input->post('fecha'));
        $videos->setIdioma($this->input->post('idioma'));
        $resultado = $this->videos_model->actualizar($videos);

        if($resultado>0)
        {          
          $jsondata['title'] = "correcto";
          $jsondata['id'] = $this->security->get_csrf_hash();
          $jsondata['html'] = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se actualizó el video correctamente</div>";
        }
        else
        {
          $jsondata['title'] = "error";
          $jsondata['id'] = $this->security->get_csrf_hash();
          $jsondata['html'] = "<div class='alert alert-danger'><span class='glyphicon glyphicon-remove' aria-hidden='true'></span><strong> Error!</strong> en actualizar el video, modificar campos!</div>";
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
    $this->form_validation->set_rules('url','url','trim|required|min_length[6]|max_length[500]|valid_url|xss_clean');   
    $this->form_validation->set_rules('idioma','idioma','trim|required|min_length[1]|max_length[10]|xss_clean');
     $this->form_validation->set_rules('fecha','date','trim|required|xss_clean|callback_validar_fecha');

    if($this->form_validation->run() == false) 
    {
      $jsondata['title'] = "error";
      $jsondata['html'] = '<div class="alert alert-danger"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span><strong> Error!</strong> Campos invalidos</div>';
    }
    else
    {
      if($this->session->userdata('logged_in')) 
      {
        $videos = new videos_entity();
        $videos->setTitulo($this->input->post('titulo'));
        $videos->setUrl($this->input->post('url')); 
        $videos->setFecha($this->input->post('fecha'));
        $videos->setIdioma($this->input->post('idioma'));
        $codigo = $this->videos_model->agregar($videos);

        if($codigo>0) 
        {
          $jsondata['title'] = "correcto";
          $jsondata['id'] = $this->security->get_csrf_hash();
          $jsondata['html'] = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se agregó el video</div>";
        }
        else
        {
          $jsondata['title'] = "error";
          $jsondata['id'] = $this->security->get_csrf_hash();
          $jsondata['html'] = "<div class='alert alert-danger'><span class='glyphicon glyphicon-remove' aria-hidden='true'></span><strong> Error!</strong> en agregar el video</div>";
        }
      }
      else 
      {
        $jsondata['title'] = "error";

        $jsondata['html'] = "<div class='alert alert-error'><span class='glyphicon glyphicon-remove' aria-hidden='true'></span><strong>Error!</strong> Invalidos argumentos</div>";
      }               
    }
    echo json_encode($jsondata);          
  }

  function buscar($codigo)
  {
    if($this->session->userdata('logged_in'))
    {
      $lista = $this->videos_model->buscar($codigo);
      $datos['buscar'] = true;
      $datos['lista'] = $lista;
      $this->load->view('/gestionpacc/listar_videos',$datos);          
    }       
  }

  function eliminar()
  {
    $this->form_validation->set_error_delimiters('<div class="error">','</div>');
    $this->form_validation->set_rules('codigo','code','trim|required|integer|xss_clean');
    if($this->form_validation->run() == false) 
    {
      $jsondata['title'] = "error";
      $jsondata['html'] = '<div class="alert alert-danger"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span><strong> Error!</strong> Campos invalidos</div>';
    }
    else
    {
      if($this->session->userdata('logged_in')) 
      {
        $videos = new videos_entity();
        $videos->setCodigo($this->input->post('codigo'));
        $resultado = $this->videos_model->eliminar($videos);
        if($resultado>0) 
        {
          $jsondata['id'] = $this->security->get_csrf_hash();
          $jsondata['title'] = "correcto";
          $jsondata['html'] = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se eliminó el video</div>";
            
        }
        else
        {
          $jsondata['id'] = $this->security->get_csrf_hash();
          $jsondata['title'] = "error";
          $jsondata['html'] = "<div class='alert alert-danger'><span class='glyphicon glyphicon-remove' aria-hidden='true'></span><strong> Error!</strong> en eliminar el video</div>";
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
      $lista = $this->videos_model->listar();
      $datos['buscar'] = false;
      $datos['lista'] = $lista;
      $this->load->view('/gestionpacc/listar_videos',$datos);          
    }
  }

  function validar_fecha($fecha)
  {
    $d = DateTime::createFromFormat('Y-m-d', $fecha);
    return $d && $d->format('Y-m-d') === $fecha;
  }	
}
?>