<?php
defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.');
require_once(APPPATH.'models/entities/Libreria_Base_entity.php');
require_once(APPPATH.'models/entities/Usuarios_entity.php');
/**
*   Modelo: Usuario
*   @author Luis Amos
*   Fecha de creación: 12-08-2015
*   Fecha de modificación: 09-10-2015
*/

class Usuarios_model extends CI_Model
{
  
    function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    function actualizar($usuario)
    {
        $this->db->set('nombres_apellidos', $usuario->getNombres_Apellidos());
        $this->db->set('correo_electronico', $usuario->getCorreo_Electronico());
        $contraseña = md5($usuario->getContraseña());
        $this->db->set('contraseña', $contraseña);
        $this->db->set('fecha', $usuario->getFecha());
        $this->db->set('activo', $usuario->getActivo());
        $this->db->where('codigo', $usuario->getCodigo());
        $this->db->update('usuarios');
        return $this->db->affected_rows();
    }

    function agregar($usuario)
    {
        $this->db->set('nombres_apellidos', $usuario->getNombres_Apellidos());
        $this->db->set('correo_electronico', $usuario->getCorreo_Electronico());
        $contraseña = md5($usuario->getContraseña());
        $this->db->set('contraseña',$contraseña);
        $this->db->set('fecha', $usuario->getFecha());
        $this->db->set('activo', $usuario->getActivo());
        $this->db->insert('usuarios');
        return $this->db->affected_rows();
    }

    function buscar($codigo)
    {
        $this->db->select('nombres_apellidos,correo_electronico,contraseña,activo,fecha');
        $this->db->where('codigo', $codigo);
        $this->db->limit(1);
        $resultado = $this->db->get('usuarios');

        if($resultado->num_rows() >0)
        {
            $fila = $resultado->result_array();
            $usuario = new usuarios_entity();            
            $usuario->setNombres_Apellidos($fila[0]['nombres_apellidos']);
            $usuario->setCorreo_Electronico($fila[0]['correo_electronico']);            
            $usuario->setContraseña($fila[0]['contraseña']);
            $usuario->setActivo($fila[0]['activo']);
            $usuario->setFecha($fila[0]['fecha']);            
            return $usuario;
        }
        else return null;        
    }

    function eliminar($usuario)
    {        
        $this->db->where('codigo', $usuario->getCodigo());
        $this->db->delete('usuarios');
        return $this->db->affected_rows();
    }

    function listar()
    {        
        $this->db->select('codigo,nombres_apellidos,correo_electronico,activo,fecha');
        $this->db->order_by("fecha", "desc");
        $resultado = $this->db->get('usuarios');
        
        $arreglo = array();

        if($resultado->num_rows() >0)
        {
            foreach ($resultado->result_array()as $fila)
            {               
                $usuario = new usuarios_entity();
                $usuario->setCodigo($fila['codigo']);
                $usuario->setNombres_Apellidos($fila['nombres_apellidos']);
                $usuario->setCorreo_Electronico($fila['correo_electronico']);
                if($fila['activo'] == true) $usuario->setActivo('Si');
                else $usuario->setActivo('No');
                $usuario->setFecha($fila['fecha']);
                $arreglo[] = $usuario;
            }
        }
        return $arreglo;      
    }

    function validar($correo_electronico, $contraseña)
    {
         
        $this->db->select('codigo,nombres_apellidos, correo_electronico');
        $this->db->from('usuarios');
        $this->db->where('correo_electronico', $correo_electronico);
        $this->db->where('contraseña', md5($contraseña));
        $this->db->where('activo', true);
        $this->db->limit(1);          
         
        $respuesta = $this->db->get();
        if($respuesta->num_rows() == 1) return $respuesta->result(); 
        else return false;        
    }
}
?>