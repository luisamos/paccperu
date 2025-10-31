<?php
defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.');
require_once(APPPATH.'models/entities/Libreria_Base_entity.php');
require_once(APPPATH.'models/entities/Alerta_entity.php');
/**
*	Modelo: Alerta
*	@author Luis Amos
*	Fecha de creación: 12-06-2015
*	Fecha de modificación: 12-06-2016
*/

class Alerta_model extends CI_Model
{  
    function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    function actualizar($alerta)
    {
        $this->db->set('titulo', $alerta->getTitulo());
        $this->db->set('url', $alerta->getUrl());                
        $this->db->set('idioma', $alerta->getIdioma());  
        $this->db->set('activo', $alerta->getActivo());      
        $this->db->where('codigo', $alerta->getCodigo());
        $this->db->update('alerta');
        return $this->db->affected_rows();
    }

    function actualizar_url_caratula($url_caratula,$codigo)
    {
        $this->db->set('url_caratula',$url_caratula);
        $this->db->where('codigo', $codigo);
        $this->db->update('alerta');
        return $this->db->affected_rows();
    }

    function agregar($alerta)
    {
        $this->db->set('titulo', $alerta->getTitulo());
        $this->db->set('url', $alerta->getUrl());
        $this->db->set('activo', $alerta->getActivo());
        $this->db->set('idioma', $alerta->getIdioma());        
        $this->db->insert('alerta');
        return $this->db->insert_id();
    }

    function buscar($codigo)
    {        
        $this->db->select('titulo,url_caratula,url,idioma,activo');
        $this->db->where('codigo', $codigo);
        $this->db->limit(1);
        $resultado = $this->db->get('alerta');

        if($resultado->num_rows() >0)
        {
            $fila = $resultado->result_array();
            $alerta = new alerta_entity();
            $alerta->setCodigo($codigo);
            $alerta->setTitulo($fila[0]['titulo']);
            $alerta->setUrlCaratula($fila[0]['url_caratula']);            
            $alerta->setUrl($fila[0]['url']); 
            $alerta->setIdioma($fila[0]['idioma']);  
            $alerta->setActivo($fila[0]['activo']);            
            return $alerta;
        }
        else return null;        
    }

    function eliminar($alerta)
    {        
        $this->db->where('codigo', $alerta->getCodigo());
        $this->db->delete('alerta');
        return $this->db->affected_rows();
    }

    function listar()
    {
        $arreglo = array();
        $this->db->select('codigo,titulo,url_caratula,url,activo');                       
        $this->db->order_by("codigo", "desc");
        $resultado = $this->db->get('alerta');

        if($resultado->num_rows() >0)
        {
            foreach ($resultado->result_array()as $fila)
            {               
                $alerta = new alerta_entity();
                $alerta->setCodigo($fila['codigo']);
                $alerta->setTitulo($fila['titulo']);
                $alerta->setUrlCaratula($fila['url_caratula']);                                 
                $alerta->setUrl($fila['url']); 
                switch ($fila['activo']) {
                    case '0': 
                    $alerta->setActivo("No");
                    break;
                    case '1':
                    $alerta->setActivo("Si");
                    break;
                }                
                $arreglo[] = $alerta;
            }
        }           
        return $arreglo; 
    } 

    function listar_alerta()
    {
        $this->db->select('titulo,url_caratula,url');
        $this->db->where('activo',true); 
        $this->db->order_by("codigo", "desc"); 
        $this->db->limit(1);
        $resultado = $this->db->get("alerta");

        if ($resultado->num_rows() > 0)
        {
            $fila = $resultado->result_array();
            $alerta = new alerta_entity();
            $alerta->setTitulo($fila[0]['titulo']);            
            $alerta->setUrlCaratula($fila[0]['url_caratula']); 
            $alerta->setUrl($fila[0]['url']);
            return $alerta;
        }
        return null;
        
    }
}
?>