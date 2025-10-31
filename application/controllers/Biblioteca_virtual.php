<?php defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.');
/**
*   Controlador: Biblioteca
*   @author Luis Amos
*   Fecha de creación: 19-02-2016
*   Fecha de modificación: 08-06-2016
*/
class Biblioteca_virtual extends CI_Controller 
{
  function __construct()
  {
    parent::__construct();
    $this->load->model('biblioteca_virtual_model');
    /*$config['full_tag_open'] = '<ul class="pagination">';
      $config['full_tag_close'] = '</ul>';
      $config['first_link'] = false;
      $config['last_link'] = false;
      $config['first_tag_open'] = '<li>';
      $config['first_tag_close'] = '</li>';
      $config['prev_link'] = '&laquo';
      $config['prev_tag_open'] = '<li class="prev">';
      $config['prev_tag_close'] = '</li>';
      $config['next_link'] = '&raquo';
      $config['next_tag_open'] = '<li>';
      $config['next_tag_close'] = '</li>';
      $config['last_tag_open'] = '<li>';
      $config['last_tag_close'] = '</li>';
      $config['cur_tag_open'] = '<li class="active"><a href="#">';
      $config['cur_tag_close'] = '</a></li>';
      $config['num_tag_open'] = '<li>';
      $config['num_tag_close'] = '</li>';*/
  }  

  function actualizar()
  {
    $this->form_validation->set_error_delimiters('<div class="error">','</div>');
    $this->form_validation->set_rules('codigo','code','trim|required|integer|xss_clean');
    $this->form_validation->set_rules('titulo','title','trim|required|min_length[6]|max_length[500]|xss_clean');
    $this->form_validation->set_rules('autor','autor','trim|required|min_length[6]|max_length[500]|xss_clean');
    $this->form_validation->set_rules('descripcion','description','trim|required|xss_clean');
    $this->form_validation->set_rules('fecha_edicion','date','trim|required|xss_clean|callback_validar_fecha');
    $this->form_validation->set_rules('url_caratula','img','xss_clean');
    $this->form_validation->set_rules('url_pdf','img','xss_clean');    
    $this->form_validation->set_rules('tipo','type','trim|required|integer|xss_clean');
    $this->form_validation->set_rules('idioma','idioma','trim|required|min_length[1]|max_length[10]|xss_clean');    

    if($this->form_validation->run() == false) 
    {
      $jsondata['title'] = "error";
      $jsondata['html'] = '<div class="alert alert-danger"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span><strong> Error!</strong> Campos invalidos</div>';
    }
    else
    {
      if($this->session->userdata('logged_in')) 
      {
        $biblioteca_virtual = new biblioteca_virtual_entity();
        $codigo = $this->input->post('codigo');
        $biblioteca_virtual->setCodigo($codigo);
        $biblioteca_virtual->setTitulo($this->input->post('titulo'));
        $biblioteca_virtual->setAutor($this->input->post('autor'));
        $descripcion = str_replace( "\n", "<br />", $this->input->post('descripcion'));
        $descripcion = str_replace( "<br /><br />", "<br />", $descripcion);
        $biblioteca_virtual->setDescripcion($descripcion);
        $biblioteca_virtual->setFechaEdicion($this->input->post('fecha_edicion'));       
        $biblioteca_virtual->setTipo($this->input->post('tipo'));
        $biblioteca_virtual->setIdioma($this->input->post('idioma'));        
        $resultado = $this->biblioteca_virtual_model->actualizar($biblioteca_virtual);

        if($resultado>0 || isset($_FILES['url_caratula']) || isset($_FILES['url_pdf']))
        {
          $mensaje = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se actualizó correctamente la biblioteca virtual</div>";
          $this->load->library('upload');

          if(isset($_FILES['url_caratula']))
          {
            $extension = ".".PATHINFO($_FILES['url_caratula']['name'], PATHINFO_EXTENSION);
            $configuracion1['upload_path'] = "imagenes/libros/";
            $configuracion1['file_name'] = $codigo.$extension;
            $configuracion1['allowed_types'] = 'png|jpeg|jpg|gif';
            $configuracion1['remove_spaces']=true;
            $configuracion1['max_size'] = "10240";
            $configuracion1['overwrite'] = true;
            $this->upload->initialize($configuracion1);
            $this->upload->overwrite = true;

            if($this->upload->do_upload('url_caratula'))
            {
              $url_caratula = 'imagenes/libros/'.$codigo.$extension;
              $this->biblioteca_virtual_model->actualizar_url_caratula($url_caratula,$codigo);
            }
            else $mensaje = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se actualizó la biblioteca virtual, pero no se actualizó la carátula</div>";
          }
          
          if(isset($_FILES['url_pdf']))
          {            
            $configuracion2['upload_path'] = "imagenes/libros/";
            $configuracion2['file_name'] = $codigo.".pdf";
            $configuracion2['allowed_types'] = 'pdf';
            $configuracion2['remove_spaces']=true;
            $configuracion2['max_size'] = "2048000";
            $this->upload->initialize($configuracion2);
            $this->upload->overwrite = true;

            if($this->upload->do_upload('url_pdf'))
            {
              $url_pdf = 'imagenes/libros/'.$codigo.".pdf";
              $this->biblioteca_virtual_model->actualizar_url_pdf($url_pdf,$codigo);
            }
            else $mensaje = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se actualizó la biblioteca virtual, pero no se actualizó el pdf</div>";
          }

          $jsondata['title'] = "correcto";
          $jsondata['id'] = $this->security->get_csrf_hash();
          $jsondata['html'] = $mensaje;
        }
        else
        {
          $jsondata['title'] = "error";
          $jsondata['id'] = $this->security->get_csrf_hash();
          $jsondata['html'] = "<div class='alert alert-danger'><span class='glyphicon glyphicon-remove' aria-hidden='true'></span><strong> Error!</strong> en actualizar la biblioteca virtual, modificar campos!</div>";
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
    $this->form_validation->set_rules('autor','autor','trim|required|min_length[6]|max_length[500]|xss_clean');
    $this->form_validation->set_rules('descripcion','description','trim|required|xss_clean');
    $this->form_validation->set_rules('fecha_edicion','date','trim|required|xss_clean|callback_validar_fecha');
    $this->form_validation->set_rules('url_caratula','img','xss_clean');
    $this->form_validation->set_rules('url_pdf','img','xss_clean');    
    $this->form_validation->set_rules('tipo','type','trim|required|integer|xss_clean');
    $this->form_validation->set_rules('idioma','idioma','trim|required|min_length[1]|max_length[10]|xss_clean');
    
    if($this->form_validation->run() == false) 
    {
      $jsondata['title'] = "error";
      $jsondata['html'] = '<div class="alert alert-danger"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span><strong> Error!</strong> Campos invalidos</div>';
    }
    else
    {
      if($this->session->userdata('logged_in')) 
      {
        $biblioteca_virtual = new biblioteca_virtual_entity();
        $biblioteca_virtual->setTitulo($this->input->post('titulo'));
        $biblioteca_virtual->setAutor($this->input->post('autor'));
        $descripcion = str_replace( "\n", "<br />", $this->input->post('descripcion'));
        $descripcion = str_replace( "<br /><br />", "<br />", $descripcion);
        $biblioteca_virtual->setDescripcion($descripcion);
        $biblioteca_virtual->setFechaEdicion($this->input->post('fecha_edicion'));       
        $biblioteca_virtual->setTipo($this->input->post('tipo'));
        $biblioteca_virtual->setIdioma($this->input->post('idioma'));        
        $codigo = $this->biblioteca_virtual_model->agregar($biblioteca_virtual);

        if($codigo>0) 
        {
          $mensaje = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se agregó correctamente la biblioteca virtual</div>";
          $this->load->library('upload');
          if(isset($_FILES['url_caratula']))
          {
            $extension = ".".PATHINFO($_FILES['url_caratula']['name'], PATHINFO_EXTENSION);
            $configuracion1['upload_path'] = "imagenes/libros/";
            $configuracion1['file_name'] = $codigo.$extension;
            $configuracion1['allowed_types'] = 'png|jpeg|jpg|gif';
            $configuracion1['remove_spaces']=true;
            $configuracion1['max_size'] = "20480";
            $this->upload->initialize($configuracion1);
            $this->upload->overwrite = true;

            if($this->upload->do_upload('url_caratula'))
            {
              $url_caratula = 'imagenes/libros/'.$codigo.$extension;
              $this->biblioteca_virtual_model->actualizar_url_caratula($url_caratula,$codigo);
            }
            else $mensaje = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se agregó la biblioteca virtual, pero no se cargó la carátula</div>";
          }
          
          if(isset($_FILES['url_pdf']))
          {            
            $configuracion2['upload_path'] = "imagenes/libros/";
            $configuracion2['file_name'] = $codigo.".pdf";
            $configuracion2['allowed_types'] = 'pdf';
            $configuracion2['remove_spaces']=true;
            $configuracion2['max_size'] = "2048000";
            $configuracion2['overwrite'] = true;
            $this->upload->initialize($configuracion2);
            $this->upload->overwrite = true;

            if($this->upload->do_upload('url_pdf'))
            {
              $url_pdf = 'imagenes/libros/'.$codigo.".pdf";
              $this->biblioteca_virtual_model->actualizar_url_pdf($url_pdf,$codigo);              
            }
            else $mensaje = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se agregó la biblioteca virtual, pero no se cargó el pdf</div>";
          }          

          $jsondata['title'] = "correcto";
          $jsondata['id'] = $this->security->get_csrf_hash();
          $jsondata['html'] = $mensaje;
        }
        else
        {          
          $jsondata['title'] = "error";
          $jsondata['id'] = $this->security->get_csrf_hash();
          $jsondata['html'] = "<div class='alert alert-danger'><span class='glyphicon glyphicon-remove' aria-hidden='true'></span><strong> Error!</strong> en agregar la biblioteca virtual, modificar campos!</div>";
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
      $lista = $this->biblioteca_virtual_model->buscar($codigo);
      $datos['buscar'] = true;
      $datos['lista'] = $lista;
      $this->load->view('/gestionpacc/listar_biblioteca_virtual',$datos);          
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
          $biblioteca_virtual = new biblioteca_virtual_entity();
          $biblioteca_virtual->setCodigo($this->input->post('codigo'));
          $resultado = $this->biblioteca_virtual_model->eliminar($biblioteca_virtual);
          if($resultado>0) 
          {            
            $jsondata['title'] = "correcto";
            $jsondata['id'] = $this->security->get_csrf_hash();
            $jsondata['html'] = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se eliminó la biblioteca virtual</div>";
          }
          else
          {
            $jsondata['title'] = "error";
            $jsondata['id'] = $this->security->get_csrf_hash();
            $jsondata['html'] = "<div class='alert alert-danger'><span class='glyphicon glyphicon-remove' aria-hidden='true'></span><strong> Error!</strong> en eliminar la biblioteca virtual</div>";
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
      $lista = $this->biblioteca_virtual_model->listar();
      $datos['buscar'] = false;
      $datos['lista'] = $lista;      
      $this->load->view('/gestionpacc/listar_biblioteca_virtual',$datos);          
    }    
  }

  function validar_fecha($fecha)
  {
    $d = DateTime::createFromFormat('Y-m-d', $fecha);
    return $d && $d->format('Y-m-d') === $fecha;
  }
}
?>