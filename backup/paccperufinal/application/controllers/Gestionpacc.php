<?php defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.');
/**
*	Controlador: Gestión PACC
*	@author Luis Amos
*	Fecha de creación: 12-08-2015
*	Fecha de modificación: 29-05-2016
*/
class Gestionpacc extends CI_Controller 
{

	function __construct()
	{
    parent::__construct();
    $this->load->model('diplomados_cursos_model');
    $this->load->model('galeria_imagenes_model');
    $this->load->model('usuarios_model');
	}

  function cerrarsesion()
  {
    $this->session->unset_userdata('logged_in');
    $this->session->sess_destroy();
    redirect(base_url('gestionpacc'), 'refresh');
  } 

	function index()
	{
    $this->form_validation->set_rules('usuario', 'Username', 'trim|required|min_length[1]|max_length[100]|valid_email|xss_clean');
    $this->form_validation->set_rules('contraseña', 'Password', 'trim|required|min_length[1]|max_length[100]|xss_clean|callback_verificar');
    if($this->form_validation->run() == false) $this->load->view('/gestionpacc/inicio');
    else
    {
      if($this->session->userdata('logged_in')) $this->menu(); 
      else $this->load->view('/gestionpacc/inicio');
    }		
	}

  function menu()
  {
    if($this->session->userdata('logged_in'))
    {
      $m = $this->uri->segment(3);
      $session_data = $this->session->userdata('logged_in');
      $datos['name'] = $session_data['nombres_apellidos'];
      $datos['username'] = $session_data['correo_electronico'];
      $datos['id'] = $session_data['id'];
      $datos['privileges'] = '001';      
      if(!isset($m)) $parametros['menu'] = '001';
      else $parametros['menu'] = $m;

      switch ($m) {
        case '001':
          $this->load->view('/gestionpacc/cabecera', $datos);
          $this->load->view('/gestionpacc/administrar_noticias', $parametros);
          $this->load->view('/gestionpacc/fin');
          break;
        case '002':
          $this->load->view('/gestionpacc/cabecera', $datos);
          $this->load->view('/gestionpacc/administrar_publicaciones', $parametros);
          $this->load->view('/gestionpacc/fin');
          break;
        case '003':
          $this->load->view('/gestionpacc/cabecera', $datos);
          $this->load->view('/gestionpacc/administrar_diplomados_cursos', $parametros);
          $this->load->view('/gestionpacc/fin');
          break;
        case '004':
          $this->load->view('/gestionpacc/cabecera', $datos);
          $this->load->view('/gestionpacc/administrar_biblioteca_virtual', $parametros);
          $this->load->view('/gestionpacc/fin');
          break;
        case '005':
          $this->load->view('/gestionpacc/cabecera', $datos);
          $this->load->view('/gestionpacc/administrar_galeria_imagenes', $parametros);
          $this->load->view('/gestionpacc/fin');
          break;
        case '006':
          $this->load->view('/gestionpacc/cabecera', $datos);
          $this->load->view('/gestionpacc/administrar_videos', $parametros);
          $this->load->view('/gestionpacc/fin');
          break;
        case '007':
          $this->load->view('/gestionpacc/cabecera', $datos);
          $this->load->view('/gestionpacc/administrar_enlace', $parametros);
          $this->load->view('/gestionpacc/fin');
          break;
        case '008':
          $this->load->view('/gestionpacc/cabecera', $datos);
          $this->load->view('/gestionpacc/administrar_alerta', $parametros);
          $this->load->view('/gestionpacc/fin');
          break;
        case '009':
          $codigo = $this->uri->segment(4);          
          if(isset($codigo))
          {
            if(is_numeric($codigo))
            {
              $lista = $this->diplomados_cursos_model->buscar($codigo);
              if(isset($lista))
              {        
                $parametros['padre'] = $codigo;
                $parametros['titulo'] = $lista->getTitulo();
                $parametros['tipo'] = $lista->getTipo();
                $parametros['numero_modulos'] = $lista->getModulo();
                $this->load->view('/gestionpacc/cabecera', $datos);
                $this->load->view('/gestionpacc/administrar_sesion', $parametros);
                $this->load->view('/gestionpacc/fin');
              }
              else redirect(base_url('gestionpacc/menu/003'), 'refresh');
            }
            else redirect(base_url('gestionpacc/menu/003'), 'refresh');
          }
          else redirect(base_url('gestionpacc/menu/003'), 'refresh');        
          break;
        case '010':
          $codigo = $this->uri->segment(4);          
          if(isset($codigo))
          {
            if(is_numeric($codigo))
            {
              $lista = $this->galeria_imagenes_model->buscar($codigo);
              if(isset($lista))
              {        
                $parametros['padre'] = $codigo;
                $parametros['titulo'] = $lista->getTitulo();                
                
                $this->load->view('/gestionpacc/cabecera', $datos);
                $this->load->view('/gestionpacc/administrar_fotografia', $parametros);
                $this->load->view('/gestionpacc/fin');
              }
              else redirect(base_url('gestionpacc/menu/005'), 'refresh');
            }
            else redirect(base_url('gestionpacc/menu/005'), 'refresh');
          }
          else redirect(base_url('gestionpacc/menu/005'), 'refresh');        
          break;          
        case '011':
          $this->load->view('/gestionpacc/cabecera', $datos);
          $this->load->view('/gestionpacc/administrar_usuarios', $parametros);
          $this->load->view('/gestionpacc/fin');
          break;         
        default:
          $this->load->view('/gestionpacc/cabecera', $datos);          
          $this->load->view('/gestionpacc/fin');
          break;
      }
    }
    else redirect(base_url('gestionpacc'), 'refresh');
  }

  function verificar($contraseña)
  {
    $usuario = $this->security->sanitize_filename($this->input->post('usuario'),true);
    $contraseña = $this->security->sanitize_filename($contraseña,true);
    
    $resultado = $this->usuarios_model->validar($usuario, $contraseña);
    if($resultado)
    {
      $arreglo = array();
      foreach($resultado as $fila)
      {
        $nombres_apellidos = $fila->nombres_apellidos;
        $arreglo = array('id' => $fila->codigo,'nombres_apellidos' => substr($nombres_apellidos,0,12),
            'correo_electronico' => $fila->correo_electronico);
        $this->session->set_userdata('logged_in', $arreglo);
      }
    return true;
    }
    else
    {         
      $this->session->set_flashdata('msg', '<div class="alert alert-danger text-center"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span> Inválido Usuario y/o Contraseña</div>');
      return false;
    }
  }
}
?>