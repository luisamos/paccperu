<?php defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.');
/**
*   Controlador: Diplomados y Cursos
*   @author Luis Amos
*   Fecha de creación: 12-02-2016
*   Fecha de modificación: 28-06-2016
*/
class Diplomados_cursos extends CI_Controller 
{
  function __construct()
  {
    parent::__construct();
    $this->load->model('diplomados_cursos_model');
  }

  function actualizar()
  {
    $this->form_validation->set_error_delimiters('<div class="error">','</div>');
    $this->form_validation->set_rules('codigo','code','trim|required|integer|xss_clean');
    $this->form_validation->set_rules('titulo','title','trim|required|min_length[6]|max_length[500]|xss_clean');
    $this->form_validation->set_rules('descripcion','description','trim|required|xss_clean');
    $this->form_validation->set_rules('url_caratula','img','xss_clean'); 
    $this->form_validation->set_rules('modulo','module','trim|required|integer|xss_clean');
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
        $diplomados_cursos = new diplomados_cursos_entity();
        $codigo = $this->input->post('codigo');
        $diplomados_cursos->setCodigo($codigo);
        $diplomados_cursos->setTitulo($this->input->post('titulo'));
        $descripcion = str_replace( "\n", "<br />", $this->input->post('descripcion'));
        $descripcion = str_replace( "<br /><br />", "<br />", $descripcion);
        $diplomados_cursos->setDescripcion($descripcion); 
        $diplomados_cursos->setModulo($this->input->post('modulo'));        
        $diplomados_cursos->setTipo($this->input->post('tipo'));
        $diplomados_cursos->setIdioma($this->input->post('idioma'));
        $diplomados_cursos->setFecha($this->input->post('fecha'));
        $resultado = $this->diplomados_cursos_model->actualizar($diplomados_cursos);

        if($resultado>0 || isset($_FILES['url_caratula']))
        {
          $mensaje = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se actualizó correctamente el diplomado y/o curso</div>";
          $this->load->library('upload');

          if(isset($_FILES['url_caratula']))
          {
            $extension = ".".PATHINFO($_FILES['url_caratula']['name'], PATHINFO_EXTENSION);
            $configuracion['upload_path'] = "imagenes/diplomados_cursos/";
            $configuracion['file_name'] = $codigo.$extension;
            $configuracion['allowed_types'] = 'png|jpeg|jpg|gif';
            $configuracion['remove_spaces']=true;
            $configuracion['max_size'] = "10240";
            $configuracion['overwrite'] = true;            
            $this->upload->initialize($configuracion);
            $this->upload->overwrite = true;

            if($this->upload->do_upload('url_caratula'))
            {
              $url_caratula = 'imagenes/diplomados_cursos/'.$codigo.$extension;
              $this->diplomados_cursos_model->actualizar_url_caratula($url_caratula,$codigo);
            }
            else $mensaje = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se actualizó el diplomado y/o curso, pero no se actualizó la carátula</div>";
          }          
          
          $jsondata['title'] = "correcto";
          $jsondata['id'] = $this->security->get_csrf_hash();
          $jsondata['html'] = $mensaje;
        }
        else
        {
          $jsondata['title'] = "error";
          $jsondata['id'] = $this->security->get_csrf_hash();
          $jsondata['html'] = "<div class='alert alert-danger'><span class='glyphicon glyphicon-remove' aria-hidden='true'></span><strong> Error!</strong> en actualizar el diplomado y/o curso, modificar campos!</div>";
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

  function actualizar_sesion()
  {
    $this->form_validation->set_error_delimiters('<div class="error">','</div>');
    $this->form_validation->set_rules('codigo','code','trim|required|integer|xss_clean');
    $this->form_validation->set_rules('titulo','title','trim|required|min_length[6]|max_length[500]|xss_clean');
    $this->form_validation->set_rules('url_caratula','url','trim|required|min_length[6]|max_length[500]|valid_url|xss_clean'); 
    $this->form_validation->set_rules('url_pdf','pdf','xss_clean');
    $this->form_validation->set_rules('eliminar_pdf','pdf','trim|required|integer|xss_clean');
    $this->form_validation->set_rules('modulo','module','trim|required|integer|xss_clean');
    $this->form_validation->set_rules('sesion','session','trim|required|integer|xss_clean');

    if($this->form_validation->run() == false) 
    {
        $jsondata['title'] = "error";
        $jsondata['html'] = '<div class="alert alert-danger"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span><strong> Error!</strong> Campos invalidos</div>';
    }
    else
    {      
      if($this->session->userdata('logged_in')) 
      {
        $sesion = new diplomados_cursos_entity();
        $sesion->setTitulo($this->input->post('titulo'));                    
        $sesion->setUrlCaratula($this->input->post('url_caratula'));
        $sesion->setEliminarPdf($this->input->post('eliminar_pdf'));
        $sesion->setModulo($this->input->post('modulo'));
        $sesion->setSesion($this->input->post('sesion'));
        $codigo = $this->input->post('codigo');
        $sesion->setCodigo($codigo);
        $resultado = $this->diplomados_cursos_model->actualizar_sesion($sesion);

        if($resultado>0 || isset($_FILES['url_pdf'])) 
        {
          $mensaje = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se actualizó correctamente la sesión</div>";
          $this->load->library('upload');
          
          if(isset($_FILES['url_pdf']))
          {
            $extension = ".pdf";
            $configuracion['upload_path'] = "imagenes/diplomados_cursos/";
            $configuracion['file_name'] = $codigo.$extension;
            $configuracion['allowed_types'] = 'pdf';
            $configuracion['remove_spaces']=true;
            $configuracion['max_size'] = "20480";
            $configuracion['overwrite'] = true;
            $this->upload->initialize($configuracion);
            $this->upload->overwrite = true;

            if($this->upload->do_upload('url_pdf'))
            {
              $url_pdf = 'imagenes/diplomados_cursos/'.$codigo.$extension;
              $this->diplomados_cursos_model->actualizar_url_pdf($url_pdf,$codigo);
            }
            else $mensaje = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se actualizó la sesión, pero no se cargó la presentación</div>";
          }

          $jsondata['title'] = "correcto";
          $jsondata['id'] = $this->security->get_csrf_hash();
          $jsondata['html'] = $mensaje;
        }
        else
        {          
          $jsondata['title'] = "error";
          $jsondata['id'] = $this->security->get_csrf_hash();
          $jsondata['html'] = "<div class='alert alert-danger'><span class='glyphicon glyphicon-remove' aria-hidden='true'></span><strong> Error!</strong> en actualizar la sesión, modificar campos!</div>";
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
    $this->form_validation->set_rules('modulo','module','trim|required|integer|xss_clean');    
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
        $diplomados_cursos = new diplomados_cursos_entity();
        $diplomados_cursos->setTitulo($this->input->post('titulo'));
        $descripcion = str_replace( "\n", "<br />", $this->input->post('descripcion'));
        $descripcion = str_replace( "<br /><br />", "<br />", $descripcion);
        $diplomados_cursos->setDescripcion($descripcion);             
        $diplomados_cursos->setModulo($this->input->post('modulo'));
        $diplomados_cursos->setTipo($this->input->post('tipo'));
        $diplomados_cursos->setIdioma($this->input->post('idioma'));
        $diplomados_cursos->setFecha($this->input->post('fecha'));
        $codigo = $this->diplomados_cursos_model->agregar($diplomados_cursos);

        if($codigo>0) 
        {
          $mensaje = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se agregó correctamente el diplomado y/o curso</div>";
          $this->load->library('upload');
          if(isset($_FILES['url_caratula']))
          {
            $extension = ".".PATHINFO($_FILES['url_caratula']['name'], PATHINFO_EXTENSION);
            $configuracion['upload_path'] = "imagenes/diplomados_cursos/";
            $configuracion['file_name'] = $codigo.$extension;
            $configuracion['allowed_types'] = 'png|jpeg|jpg|gif';
            $configuracion['remove_spaces']=true;
            $configuracion['max_size'] = "20480";
            $configuracion['overwrite'] = true;
            $this->upload->initialize($configuracion);
            $this->upload->overwrite = true;

            if($this->upload->do_upload('url_caratula'))
            {
              $url_caratula = 'imagenes/diplomados_cursos/'.$codigo.$extension;
              $this->diplomados_cursos_model->actualizar_url_caratula($url_caratula,$codigo);
            }
            else $mensaje = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se agregó el diplomado y/o curso, pero no se cargó la carátula</div>";
          }
          
          $jsondata['title'] = "correcto";
          $jsondata['id'] = $this->security->get_csrf_hash();
          $jsondata['html'] = $mensaje;
        }
        else
        {          
          $jsondata['title'] = "error";
          $jsondata['id'] = $this->security->get_csrf_hash();
          $jsondata['html'] = "<div class='alert alert-danger'><span class='glyphicon glyphicon-remove' aria-hidden='true'></span><strong> Error!</strong> en agregar el diplomado y/o curso, modificar campos!</div>";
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

  function agregar_sesion()
  {
    $this->form_validation->set_error_delimiters('<div class="error">','</div>');
    $this->form_validation->set_rules('titulo','title','trim|required|min_length[6]|max_length[500]|xss_clean');    
    $this->form_validation->set_rules('url_caratula','url','trim|required|min_length[6]|max_length[500]|valid_url|xss_clean'); 
    $this->form_validation->set_rules('url_pdf','pdf','xss_clean');
    $this->form_validation->set_rules('modulo','module','trim|required|integer|xss_clean');
    $this->form_validation->set_rules('sesion','session','trim|required|integer|xss_clean');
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
        $sesion = new diplomados_cursos_entity();
        $sesion->setTitulo($this->input->post('titulo'));                    
        $sesion->setUrlCaratula($this->input->post('url_caratula'));
        $sesion->setModulo($this->input->post('modulo'));
        $sesion->setSesion($this->input->post('sesion'));
        $sesion->setPadre($this->input->post('padre'));
        $codigo = $this->diplomados_cursos_model->agregar_sesion($sesion);

        if($codigo>0) 
        {
          $mensaje = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se agregó correctamente la sesión</div>";
          $this->load->library('upload');
          if(isset($_FILES['url_pdf']))
          {
            $extension = ".pdf";
            $configuracion['upload_path'] = "imagenes/diplomados_cursos/";
            $configuracion['file_name'] = $codigo.$extension;
            $configuracion['allowed_types'] = 'pdf';
            $configuracion['remove_spaces']=true;
            $configuracion['max_size'] = "20480";
            $configuracion['overwrite'] = true;
            $this->upload->initialize($configuracion);
            $this->upload->overwrite = true;

            if($this->upload->do_upload('url_pdf'))
            {
              $url_pdf = 'imagenes/diplomados_cursos/'.$codigo.$extension;
              $this->diplomados_cursos_model->actualizar_url_pdf($url_pdf,$codigo);
            }
            else $mensaje = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se agregó la sesión, pero no se cargó la presentación</div>";
          }

          $jsondata['title'] = "correcto";
          $jsondata['id'] = $this->security->get_csrf_hash();
          $jsondata['html'] = $mensaje;
        }
        else
        {
          $jsondata['title'] = "error";
          $jsondata['id'] = $this->security->get_csrf_hash();
          $jsondata['html'] = "<div class='alert alert-danger'><span class='glyphicon glyphicon-remove' aria-hidden='true'></span><strong> Error!</strong> en agregar la sesión, modificar campos!</div>";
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
      $lista = $this->diplomados_cursos_model->buscar($codigo);
      $datos['buscar'] = true;
      $datos['lista'] = $lista;
      $this->load->view('/gestionpacc/listar_diplomados_cursos',$datos);          
    }       
  }

  function buscar_sesion($codigo)
  {
    if($this->session->userdata('logged_in'))
    {
      $lista = $this->diplomados_cursos_model->buscar_sesion($codigo);
      $datos['buscar'] = true;
      $datos['lista'] = $lista;
      $this->load->view('/gestionpacc/listar_sesion',$datos);          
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
          $diplomados_cursos = new diplomados_cursos_entity();
          $diplomados_cursos->setCodigo($this->input->post('codigo'));
          $resultado = $this->diplomados_cursos_model->eliminar($diplomados_cursos);
          if($resultado>0) 
          {
            $jsondata['title'] = "correcto";
            $jsondata['id'] = $this->security->get_csrf_hash();
            $jsondata['html'] = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se eliminó el diplomado y/o curso</div>";
          }
          else
          {
            $jsondata['title'] = "error";
            $jsondata['id'] = $this->security->get_csrf_hash();
            $jsondata['html'] = "<div class='alert alert-danger'><span class='glyphicon glyphicon-remove' aria-hidden='true'></span><strong> Error!</strong> en eliminar el diplomado y/o curso</div>";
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

  function eliminar_sesion()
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
          $sesion = new diplomados_cursos_entity();
          $sesion->setCodigo($this->input->post('codigo'));
          $resultado = $this->diplomados_cursos_model->eliminar($sesion);
          if($resultado>0) 
          {
            $jsondata['title'] = "correcto";
            $jsondata['id'] = $this->security->get_csrf_hash();
            $jsondata['html'] = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se eliminó la sesión</div>";
          }
          else
          {
            $jsondata['title'] = "error";
            $jsondata['id'] = $this->security->get_csrf_hash();
            $jsondata['html'] = "<div class='alert alert-danger'><span class='glyphicon glyphicon-remove' aria-hidden='true'></span><strong> Error!</strong> en eliminar la sesion</div>";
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
      $lista = $this->diplomados_cursos_model->listar();
      $datos['buscar'] = false;
      $datos['lista'] = $lista;      
      $this->load->view('/gestionpacc/listar_diplomados_cursos',$datos);          
    }    
  }

  function listar_sesion($codigo)
  {
    if($this->session->userdata('logged_in'))
    {
      if(isset($codigo))
      {
        if(is_numeric($codigo))
        {
          $lista = $this->diplomados_cursos_model->listar_sesion($codigo);
          $datos['buscar'] = false;
          $datos['lista'] = $lista;      
          $this->load->view('/gestionpacc/listar_sesion',$datos);
        }
        else redirect(base_url('gestionpacc/menu/003'), 'refresh');       
      }
      else redirect(base_url('gestionpacc/menu/003'), 'refresh');
    }    
  }

  function validar_fecha($fecha)
  {
    $d = DateTime::createFromFormat('Y-m-d', $fecha);
    return $d && $d->format('Y-m-d') === $fecha;
  }
}
?>