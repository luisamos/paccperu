<?php
defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.');
require_once(APPPATH.'models/entities/Libreria_Base_entity.php');
require_once(APPPATH.'models/entities/Enlace_entity.php');
/**
*	Modelo: Enlace
*	@author Luis Amos
*	Fecha de creación: 12-08-2015
*	Fecha de modificación: 11-05-2016
*/

class Enlace_model extends CI_Model
{  
    function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    function actualizar($enlace)
    {
        $this->db->set('titulo', $enlace->getTitulo());
        $this->db->set('url', $enlace->getUrl());        
        $this->db->set('activo', $enlace->getActivo());
        $this->db->set('idioma', $enlace->getIdioma());
        $this->db->set('fecha', $enlace->getFecha());
        $this->db->where('codigo', $enlace->getCodigo());
        $this->db->update('enlace');
        return $this->db->affected_rows();
    }

    function actualizar_url_caratula($url_caratula,$codigo)
    {
        $this->db->set('url_caratula',$url_caratula);
        $this->db->where('codigo', $codigo);
        $this->db->update('enlace');
        return $this->db->affected_rows();
    }

    function agregar($enlace)
    {
        $this->db->set('titulo', $enlace->getTitulo());
        $this->db->set('url', $enlace->getUrl());
        $this->db->set('activo', $enlace->getActivo());
        $this->db->set('idioma', $enlace->getIdioma());
        $this->db->set('fecha', $enlace->getFecha());
        $this->db->insert('enlace');
        return $this->db->insert_id();
    }

    function buscar($codigo)
    {        
        $this->db->select('titulo,url_caratula,url,idioma,activo,fecha');
        $this->db->where('codigo', $codigo);
        $this->db->limit(1);
        $resultado = $this->db->get('enlace');

        if($resultado->num_rows() >0)
        {
            $fila = $resultado->result_array();
            $enlace = new enlace_entity();
            $enlace->setCodigo($codigo);
            $enlace->setTitulo($fila[0]['titulo']);
            $enlace->setUrlCaratula($fila[0]['url_caratula']);            
            $enlace->setUrl($fila[0]['url']); 
            $enlace->setIdioma($fila[0]['idioma']);  
            $enlace->setActivo($fila[0]['activo']);
            $enlace->setFecha($fila[0]['fecha']);
            return $enlace;
        }
        else return null;        
    }

    function eliminar($enlace)
    {        
        $this->db->where('codigo', $enlace->getCodigo());
        $this->db->delete('enlace');
        return $this->db->affected_rows();
    }

    function listar()
    {
        $arreglo = array();
        $this->db->select('codigo,titulo,url_caratula,activo,fecha');                       
        $this->db->order_by("fecha", "desc");
        $resultado = $this->db->get('enlace');

        if($resultado->num_rows() >0)
        {
            foreach ($resultado->result_array()as $fila)
            {               
                $enlace = new enlace_entity();
                $enlace->setCodigo($fila['codigo']);
                $enlace->setTitulo($fila['titulo']);
                $enlace->setUrlCaratula($fila['url_caratula']);                                 
                switch ($fila['activo']) {
                    case '0': 
                    $enlace->setActivo("No");
                    break;
                    case '1':
                    $enlace->setActivo("Si");
                    break;
                }
                $enlace->setFecha($fila['fecha']);
                $arreglo[] = $enlace;
            }
        }           
        return $arreglo; 
    } 

    function listar_enlace()
    {
        $arreglo = array();
        $this->db->select('titulo,url_caratula,url');        
        $this->db->where('activo',TRUE); 
        $this->db->order_by("fecha", "desc");
        $this->db->limit(3);
        $resultado = $this->db->get('enlace');

        if($resultado->num_rows() >0)
        {
            foreach ($resultado->result_array()as $fila)
            {               
                $enlace = new enlace_entity();
                $enlace->setTitulo($fila['titulo']);
                $enlace->setUrlCaratula($fila['url_caratula']);                
                $enlace->setUrl($fila['url']);
                $arreglo[] = $enlace;
            }
        }
        return $arreglo;      
    }
}
?>