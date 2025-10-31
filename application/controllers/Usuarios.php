<?php defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.');
/**
*   Controlador: Usuarios
*   @author Luis Amos
*   Fecha de creación: 12-08-2015
*   Fecha de modificación: 17-06-2016
*/
class Usuarios extends CI_Controller 
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('usuarios_model');   
    }

    function actualizar()
    {
        $this->form_validation->set_error_delimiters('<div class="error">','</div>');
        $this->form_validation->set_rules('codigo','code','trim|required|integer|xss_clean');
        $this->form_validation->set_rules('nombres_apellidos','name','trim|required|min_length[1]|max_length[500]|xss_clean');
        $this->form_validation->set_rules('correo_electronico','email','trim|required|min_length[1]|max_length[100]|valid_email|xss_clean');
        $this->form_validation->set_rules('contraseña','password','trim|required|min_length[1]|max_length[100]|xss_clean');
        $this->form_validation->set_rules('fecha','date','trim|required|xss_clean|callback_validar_fecha');
        $this->form_validation->set_rules('activo','active','trim|required|integer|xss_clean');

        if($this->form_validation->run() == false) 
        {
            $jsondata['title'] = "error";
            $jsondata['html'] = '<div class="alert alert-danger"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span><strong> Error!</strong> Campos invalidos</div>';
        }
        else
        {
            if($this->session->userdata('logged_in')) 
            {
                $usuario = new usuarios_entity();
                $usuario->setCodigo($this->input->post('codigo'));
                $usuario->setNombres_Apellidos($this->input->post('nombres_apellidos'));
                $usuario->setCorreo_Electronico($this->input->post('correo_electronico'));
                $usuario->setContraseña($this->input->post('contraseña'));
                $usuario->setFecha($this->input->post('fecha'));
                $usuario->setActivo($this->input->post('activo'));

                $resultado = $this->usuarios_model->actualizar($usuario);
                if($resultado>0) 
                {
                    $jsondata['title'] = "correcto";
                    $jsondata['id'] = $this->security->get_csrf_hash();
                    $jsondata['html'] = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se actualizó el usuario correctamente</div>";
                }
                else
                {
                    $jsondata['title'] = "error";
                    $jsondata['id'] = $this->security->get_csrf_hash();
                    $jsondata['html'] = "<div class='alert alert-danger'><span class='glyphicon glyphicon-remove' aria-hidden='true'></span><strong> Error!</strong> en actualizar un nuevo usuario, modificar campos!</div>";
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
        $this->form_validation->set_rules('nombres_apellidos','name','trim|required|min_length[1]|max_length[500]|xss_clean');
        $this->form_validation->set_rules('correo_electronico','email','trim|required|min_length[1]|max_length[100]|valid_email|xss_clean');
        $this->form_validation->set_rules('contraseña','password','trim|required|min_length[1]|max_length[100]|xss_clean');
        $this->form_validation->set_rules('fecha','date','trim|required|xss_clean|callback_validar_fecha');
        $this->form_validation->set_rules('activo','active','trim|required|integer|xss_clean');
        
        if($this->form_validation->run() == false) 
        {
            $jsondata['title'] = "error";
            $jsondata['html'] = '<div class="alert alert-danger"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span><strong> Error!</strong> Campos invalidos</div>';
        }
        else
        {
            if($this->session->userdata('logged_in')) 
            {
                $usuario = new usuarios_entity();
                $usuario->setNombres_Apellidos($this->input->post('nombres_apellidos'));
                $usuario->setCorreo_Electronico($this->input->post('correo_electronico'));
                $usuario->setContraseña($this->input->post('contraseña'));
                $usuario->setFecha($this->input->post('fecha'));
                $usuario->setActivo($this->input->post('activo'));

                $resultado = $this->usuarios_model->agregar($usuario);
                if($resultado>0) 
                {
                    $jsondata['title'] = "correcto";
                    $jsondata['id'] = $this->security->get_csrf_hash();
                    $jsondata['html'] = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se agregó un nuevo usuario</div>";
                }
                else
                {
                    $jsondata['title'] = "error";
                    $jsondata['id'] = $this->security->get_csrf_hash();
                    $jsondata['html'] = "<div class='alert alert-danger'><span class='glyphicon glyphicon-remove' aria-hidden='true'></span><strong> Error!</strong> en agregar un nuevo usuario</div>";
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
            $lista = $this->usuarios_model->buscar($codigo);
            $datos['buscar'] = true;
            $datos['lista'] = $lista;
            $this->load->view('/gestionpacc/listar_usuarios',$datos);          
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
                $usuario = new usuarios_entity();
                $usuario->setCodigo($this->input->post('codigo'));
                $resultado = $this->usuarios_model->eliminar($usuario);
                if($resultado>0) 
                {
                    $jsondata['title'] = "correcto";
                    $jsondata['id'] = $this->security->get_csrf_hash();
                    $jsondata['html'] = "<div class='alert alert-success'><span class='glyphicon glyphicon-ok' aria-hidden='true'></span><strong> Correcto!</strong> se eliminó el usuario</div>";
                }
                else
                {
                    $jsondata['title'] = "error";
                    $jsondata['id'] = $this->security->get_csrf_hash();
                    $jsondata['html'] = "<div class='alert alert-danger'><span class='glyphicon glyphicon-remove' aria-hidden='true'></span><strong> Error!</strong> en eliminar el usuario</div>";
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
            $lista = $this->usuarios_model->listar();
            $datos['buscar'] = false;
            $datos['lista'] = $lista;
            $this->load->view('/gestionpacc/listar_usuarios',$datos);          
        }
    }

    function validar_fecha($fecha)
    {
        $d = DateTime::createFromFormat('Y-m-d', $fecha);
        return $d && $d->format('Y-m-d') === $fecha;
    }
}
?>