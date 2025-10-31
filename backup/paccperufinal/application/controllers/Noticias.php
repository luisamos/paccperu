<?php defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.');
/**
*	Controlador: Noticias
*	@author Luis Amos
*	Fecha de creación: 12-08-2015
*	Fecha de modificación: 08-06-2016
*/
class Noticias extends CI_Controller 
{
	function __construct()
	{
		parent::__construct();
    $this->load->model('noticias_model');
    $this->load->model('publicaciones_model');
    $this->load->model('videos_model');
    $this->load->model('enlace_model');
	}

  function index()
  {
    $codigo = $this->security->sanitize_filename($this->input->get('wn'), true);
    if(isset($codigo))
    {
      if($this->security->xss_clean($codigo, true)) 
      {
        $codigo = $this->security->xss_clean($codigo);
        if(is_numeric($codigo))
        {
          $noticias['noticias'] = $this->noticias_model->buscar($codigo);;
          $derecha['videos'] = $this->videos_model->listar_ultimo_video();
          $derecha['enlace'] = $this->enlace_model->listar_enlace();
          $this->load->view('/es/cabecera',$noticias);
          $this->load->view('/es/listar_noticias2',$noticias);
          $this->load->view('/es/derecha',$derecha);
          $pie['noticias'] = $this->noticias_model->listar_noticia(3);
          $pie['publicaciones'] = $this->publicaciones_model->listar(3);
          $this->load->view('/es/pie',$pie);
        }
        else $this->ir_enlace();
      }
      else $this->ir_enlace();
    }
    else $this->ir_enlace();
  }

  function actualizar()
  {
    $this->form_validation->set_error_delimiters('<div class="error">','</div>');
    $this->form_validation->set_rules('codigo','code','trim|required|integer|xss_clean');
    $this->form_validation->set_rules('titulo','title','trim|required|min_length[6]|max_length[500]|xss_clean');
    $this->form_validation->set_rules('descripcion','description','trim|required|xss_clean');
    $this->form_validation->set_rules('url_caratula','img','xss_clean');    
    $this->form_validation->set_rules('tipo','type','trim|required|min_length[1]|max_length[10]|xss_clean');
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
        $noticia = new noticias_entity();
        $codigo = $this->input->post('codigo');
        $noticia->setCodigo($codigo);
        $noticia->setTitulo($this->input->post('titulo'));
        $descripcion = str_replace( "\n", "<br />", $this->input->post('descripcion'));
        $descripcion = str_replace( "<br /><br />", "<br />", $descripcion);
        $noticia->setDescripcion($descripcion);                
        $noticia->setTipo($this->input->post('tipo'));
        $noticia->setIdioma($this->input->post('idioma'));
        $noticia->setFecha($this->input->post('fecha'));
        $resultado = $this->noticias_model->actualizar($noticia);

        if($resultado>0 || isset($_FILES['url_caratula']))
        {
          if(isset($_FILES['url_caratula']))
          {
            $extension = ".".PATHINFO($_FILES['url_caratula']['name'], PATHINFO_EXTENSION);
            $configuracion['upload_path'] = "imagenes/noticias/";
            $configuracion['file_name'] = $codigo.$extension;
            $configuracion['allowed_types'] = 'png|jpeg|jpg|gif';
            $configuracion['remove_spaces']=true;
            $configuracion['max_size'] = '2048';
            $configuracion['overwrite'] = true;
            $this->load->library('upload', $configuracion);
            $this->upload->overwrite = true;

            if($this->upload->do_upload('url_caratula'))
            {
              $url_caratula = 'imagenes/noticias/'.$codigo.$extension;
              $this->noticias_model->actualizar_url_caratula($url_caratula,$codigo);
              $mensaje = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se actualizó la noticia correctamente</div>";
            }
            else $mensaje = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se actualizó la noticia, pero no se actualizó la carátula</div>";
          }
          else $mensaje = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se actualizó la noticia correctamente</div>";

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
    $this->form_validation->set_rules('titulo','title','trim|required|min_length[6]|max_length[500]|xss_clean');
    $this->form_validation->set_rules('descripcion','description','trim|required|xss_clean');
    $this->form_validation->set_rules('url_caratula','img','xss_clean');    
    $this->form_validation->set_rules('tipo','type','trim|required|min_length[1]|max_length[10]|xss_clean');
    $this->form_validation->set_rules('idioma','idioma','trim|required|min_length[1]|max_length[10]|xss_clean');
    $this->form_validation->set_rules('fecha','date','trim|required|xss_clean|callback_validar_fecha');

    if($this->form_validation->run() == false) 
    {
      $jsondata['title'] = "error";
      $jsondata['html'] = "<div class='alert alert-danger'><span class='glyphicon glyphicon-remove' aria-hidden='true'></span><strong> Error!</strong> Campos inválidos </div>";
    }
    else
    {
      if($this->session->userdata('logged_in')) 
      {
        $noticia = new noticias_entity();
        $noticia->setTitulo($this->input->post('titulo'));
        //$descripcion = nl2br($this->input->post('descripcion'));
        $descripcion = str_replace( "\n", "<br />", $this->input->post('descripcion'));
        $descripcion = str_replace( "<br /><br />", "<br />", $descripcion);
        $noticia->setDescripcion($descripcion);        
        $noticia->setTipo($this->input->post('tipo'));
        $noticia->setIdioma($this->input->post('idioma'));
        $noticia->setFecha($this->input->post('fecha'));
        $codigo = $this->noticias_model->agregar($noticia);

        if($codigo>0) 
        {
          if(isset($_FILES['url_caratula']))
          {
            $extension = ".".PATHINFO($_FILES['url_caratula']['name'], PATHINFO_EXTENSION);
            $configuracion['upload_path'] = "imagenes/noticias/";
            $configuracion['file_name'] = $codigo.$extension;
            $configuracion['allowed_types'] = 'png|jpeg|jpg|gif';
            $configuracion['remove_spaces']=true;
            $configuracion['max_size'] = '2048';
            $configuracion['overwrite'] = true;
            $this->load->library('upload', $configuracion);
            $this->upload->overwrite = true;

            if($this->upload->do_upload('url_caratula'))
            {
              $url_caratula = 'imagenes/noticias/'.$codigo.$extension;
              $this->noticias_model->actualizar_url_caratula($url_caratula,$codigo);
              $mensaje = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se agregó la noticia</div>";
            }
            else $mensaje = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se agregó la noticia, pero no se cargó la carátula</div>";
          }
          else $mensaje = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se agregó la noticia, pero no se cargó la carátula</div>";

          $jsondata['title'] = "correcto";
          $jsondata['id'] = $this->security->get_csrf_hash();
          $jsondata['html'] = $mensaje;
        }
        else
        {
          $jsondata['title'] = "error";
          $jsondata['id'] = $this->security->get_csrf_hash();
          $jsondata['html'] = "<div class='alert alert-danger'><span class='glyphicon glyphicon-remove' aria-hidden='true'></span><strong> Error!</strong> en agregar la noticia</div>";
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
      $lista = $this->noticias_model->buscar($codigo);
      $datos['buscar'] = true;
      $datos['lista'] = $lista;
      $this->load->view('/gestionpacc/listar_noticias',$datos);          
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
        $noticia = new noticias_entity();
        $noticia->setCodigo($this->input->post('codigo'));
        $resultado = $this->noticias_model->eliminar($noticia);
        if($resultado>0) 
        {
          $jsondata['title'] = "correcto";
          $jsondata['id'] = $this->security->get_csrf_hash();
          $jsondata['html'] = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se eliminó la noticia</div>";
            
        }
        else
        {
          $jsondata['title'] = "error";
          $jsondata['id'] = $this->security->get_csrf_hash();
          $jsondata['html'] = "<div class='alert alert-danger'><span class='glyphicon glyphicon-remove' aria-hidden='true'></span><strong> Error!</strong> en eliminar la noticia</div>";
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
    redirect(base_url('es/noticias'), 'refresh'); 
  }

  function listar()
  {
    if($this->session->userdata('logged_in'))
    {
      $lista = $this->noticias_model->listar(0);
      $datos['buscar'] = false;
      $datos['lista'] = $lista;
      $this->load->view('/gestionpacc/listar_noticias',$datos);          
    }
  }

  function validar_fecha($fecha)
  {
    $d = DateTime::createFromFormat('Y-m-d', $fecha);
    return $d && $d->format('Y-m-d') === $fecha;
  } 
}
?>