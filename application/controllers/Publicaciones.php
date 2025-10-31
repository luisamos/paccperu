<?php defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.');
/**
*   Controlador: Publicaciones
*   @author Luis Amos
*   Fecha de creación: 03-02-2016
*   Fecha de modificación: 08-06-2016
*/
class Publicaciones extends CI_Controller 
{
  function __construct()
  {
    parent::__construct();
    $this->load->model('noticias_model');
    $this->load->model('publicaciones_model');
    $this->load->model('videos_model');
    $this->load->model('enlace_model');
    $this->load->library("pagination");
  }

  function actualizar()
  {
    $this->form_validation->set_error_delimiters('<div class="error">','</div>');
    $this->form_validation->set_rules('codigo','code','trim|required|integer|xss_clean');
    $this->form_validation->set_rules('titulo','title','trim|required|min_length[6]|max_length[500]|xss_clean');
    $this->form_validation->set_rules('descripcion','description','trim|required|xss_clean');
    $this->form_validation->set_rules('url_caratula','img','xss_clean');
    $this->form_validation->set_rules('url_pdf','img','xss_clean');    
    $this->form_validation->set_rules('tipo','type','trim|required|integer|xss_clean');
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
        $publicaciones = new publicaciones_entity();
        $codigo = $this->input->post('codigo');
        $publicaciones->setCodigo($codigo);
        $publicaciones->setTitulo($this->input->post('titulo'));
        $descripcion = str_replace( "\n", "<br />", $this->input->post('descripcion'));
        $descripcion = str_replace( "<br /><br />", "<br />", $descripcion);       
        $publicaciones->setDescripcion($descripcion);         
        $publicaciones->setTipo($this->input->post('tipo'));
        $publicaciones->setIdioma($this->input->post('idioma'));
        $publicaciones->setFecha($this->input->post('fecha'));
        $resultado = $this->publicaciones_model->actualizar($publicaciones);

        if($resultado>0 || isset($_FILES['url_caratula']) || isset($_FILES['url_pdf']))
        {
          $mensaje = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se actualizó correctamente la publicación</div>";
          $this->load->library('upload');

          if(isset($_FILES['url_caratula']))
          {
            $extension = ".".PATHINFO($_FILES['url_caratula']['name'], PATHINFO_EXTENSION);
            $configuracion1['upload_path'] = "publicaciones/img/";
            $configuracion1['file_name'] = $codigo.$extension;
            $configuracion1['allowed_types'] = 'png|jpeg|jpg|gif';
            $configuracion1['remove_spaces']=true;
            $configuracion1['max_size'] = "10240";
            $configuracion1['overwrite'] = true;
            $this->upload->initialize($configuracion1);
            $this->upload->overwrite = true;

            if($this->upload->do_upload('url_caratula'))
            {
              $url_caratula = 'publicaciones/img/'.$codigo.$extension;
              $this->publicaciones_model->actualizar_url_caratula($url_caratula,$codigo);
            }
            else $mensaje = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se actualizó la publicación, pero no se actualizó la carátula</div>";
          }
          
          if(isset($_FILES['url_pdf']))
          {
            $extension = ".".PATHINFO($_FILES['url_pdf']['name'], PATHINFO_EXTENSION);
            $configuracion2['upload_path'] = "publicaciones/pdf/";
            $configuracion2['file_name'] = $codigo.$extension;
            $configuracion2['allowed_types'] = 'pdf|xls';
            $configuracion2['remove_spaces']=true;
            $configuracion2['max_size'] = "2048000";
            $this->upload->initialize($configuracion2);
            $this->upload->overwrite = true;

            if($this->upload->do_upload('url_pdf'))
            {
              $url_pdf_xls = 'publicaciones/pdf/'.$codigo.$extension;
              $this->publicaciones_model->actualizar_url_pdf_xls($url_pdf_xls,$codigo);
            }
            else $mensaje = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se actualizó la publicación, pero no se actualizó el pdf y/o excel</div>";
          }

          $jsondata['title'] = "correcto";
          $jsondata['id'] = $this->security->get_csrf_hash();
          $jsondata['html'] = $mensaje;
        }
        else
        {
          $jsondata['title'] = "error";
          $jsondata['id'] = $this->security->get_csrf_hash();
          $jsondata['html'] = "<div class='alert alert-danger'><span class='glyphicon glyphicon-remove' aria-hidden='true'></span><strong> Error!</strong> en actualizar la publicación, modificar campos!</div>";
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
    $this->form_validation->set_rules('url_pdf','img','xss_clean');    
    $this->form_validation->set_rules('tipo','type','trim|required|integer|xss_clean');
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
        $publicaciones = new publicaciones_entity();
        $publicaciones->setTitulo($this->input->post('titulo'));
        $descripcion = str_replace( "\n", "<br />", $this->input->post('descripcion'));
        $descripcion = str_replace( "<br /><br />", "<br />", $descripcion);
        $publicaciones->setDescripcion($descripcion);        
        $publicaciones->setTipo($this->input->post('tipo'));
        $publicaciones->setIdioma($this->input->post('idioma'));
        $publicaciones->setFecha($this->input->post('fecha'));
        $codigo = $this->publicaciones_model->agregar($publicaciones);

        if($codigo>0) 
        {
          $mensaje = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se agregó correctamente la publicación</div>";                   
          $this->load->library('upload');
          
          if(isset($_FILES['url_caratula']))
          {
            $extension = ".".PATHINFO($_FILES['url_caratula']['name'], PATHINFO_EXTENSION);
            $configuracion1['upload_path'] = "publicaciones/img/";
            $configuracion1['file_name'] = $codigo.$extension;
            $configuracion1['allowed_types'] = 'png|jpeg|jpg|gif';
            $configuracion1['remove_spaces']=true;
            $configuracion1['max_size'] = "20480";
            $this->upload->initialize($configuracion1);
            $this->upload->overwrite = true;

            if($this->upload->do_upload('url_caratula'))
            {
              $url_caratula = 'publicaciones/img/'.$codigo.$extension;
              $this->publicaciones_model->actualizar_url_caratula($url_caratula,$codigo);
            }
            else $mensaje = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se agregó la publicación, pero no se cargó la carátula</div>";
          }
          
          if(isset($_FILES['url_pdf']))
          { 
            $extension = ".".PATHINFO($_FILES['url_pdf']['name'], PATHINFO_EXTENSION);
            $configuracion2['upload_path'] = "publicaciones/pdf/";
            $configuracion2['file_name'] = $codigo.$extension;
            $configuracion2['allowed_types'] = 'pdf|xls';
            $configuracion2['remove_spaces']=true;
            $configuracion2['max_size'] = "2048000";
            $configuracion2['overwrite'] = true;
            $this->upload->initialize($configuracion2);
            $this->upload->overwrite = true;

            if($this->upload->do_upload('url_pdf'))
            {
              $url_pdf_xls = 'publicaciones/pdf/'.$codigo.$extension;
              $this->publicaciones_model->actualizar_url_pdf_xls($url_pdf_xls,$codigo);              
            }
            else $mensaje = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se agregó la publicación, pero no se cargó el pdf y/o excel</div>";
          }          

          $jsondata['title'] = "correcto";
          $jsondata['id'] = $this->security->get_csrf_hash();
          $jsondata['html'] = $mensaje;
        }
        else
        {
          $jsondata['title'] = "error";
          $jsondata['id'] = $this->security->get_csrf_hash();
          $jsondata['html'] = "<div class='alert alert-danger'><span class='glyphicon glyphicon-remove' aria-hidden='true'></span><strong> Error!</strong> en agregar la publicación, modificar campos!</div>";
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
      $lista = $this->publicaciones_model->buscar($codigo);
      $datos['buscar'] = true;
      $datos['lista'] = $lista;
      $this->load->view('/gestionpacc/listar_publicaciones',$datos);          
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
          $publicaciones = new publicaciones_entity();
          $publicaciones->setCodigo($this->input->post('codigo'));
          $resultado = $this->publicaciones_model->eliminar($publicaciones);
          if($resultado>0) 
          {
            $jsondata['title'] = "correcto";
            $jsondata['id'] = $this->security->get_csrf_hash();
            $jsondata['html'] = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se eliminó la publicación</div>";
          }
          else
          {
            $jsondata['title'] = "error";
            $jsondata['id'] = $this->security->get_csrf_hash();
            $jsondata['html'] = "<div class='alert alert-danger'><span class='glyphicon glyphicon-remove' aria-hidden='true'></span><strong> Error!</strong> en eliminar la publicación</div>";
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
    redirect(base_url(), 'refresh'); 
  }

  function listar()
  {
    if($this->session->userdata('logged_in'))
    {
      $lista = $this->publicaciones_model->listar(0);
      $datos['buscar'] = false;
      $datos['lista'] = $lista;      
      $this->load->view('/gestionpacc/listar_publicaciones',$datos);          
    }    
  }

  function validar_fecha($fecha)
  {
    $d = DateTime::createFromFormat('Y-m-d', $fecha);
    return $d && $d->format('Y-m-d') === $fecha;
  }
}
?>