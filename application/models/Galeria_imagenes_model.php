<?php
defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.');
require_once(APPPATH.'models/entities/Libreria_Base_entity.php');
require_once(APPPATH.'models/entities/Galeria_imagenes_entity.php');
/**
*	Modelo: Galería de imágenes
*	@author Luis Amos
*	Fecha de creación: 12-08-2015
*	Fecha de modificación: 11-05-2016
*/

class Galeria_imagenes_model extends CI_Model
{  
    function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    function actualizar($galeria_imagenes)
    {
        $this->db->set('titulo', $galeria_imagenes->getTitulo());                
        $this->db->set('fase', $galeria_imagenes->getFase());        
        $this->db->set('idioma', $galeria_imagenes->getIdioma());
        $this->db->set('fecha', $galeria_imagenes->getFecha());
        $this->db->where('codigo', $galeria_imagenes->getCodigo());        
        $this->db->update('galeria_imagenes');
        return $this->db->affected_rows();
    }

    function actualizar_fotografia($fotografia)
    {
        $this->db->set('fecha', $fotografia->getFecha());
        $this->db->where('codigo', $fotografia->getCodigo());        
        $this->db->update('galeria_imagenes');
        return $this->db->affected_rows();
    }

    function actualizar_url_caratula($url_caratula,$codigo)
    {
        $this->db->set('url_caratula',$url_caratula);
        $this->db->where('codigo', $codigo);
        $this->db->update('galeria_imagenes');
        return $this->db->affected_rows();
    }

    function agregar($galeria_imagenes)
    {
        $this->db->set('titulo', $galeria_imagenes->getTitulo());        
        $this->db->set('url_caratula', 'imagenes/no_disponible.png'); 
        $this->db->set('fase', $galeria_imagenes->getFase());
        $this->db->set('idioma', $galeria_imagenes->getIdioma());
        $this->db->set('fecha', $galeria_imagenes->getFecha());
        $this->db->set('padre', null);
        $this->db->insert('galeria_imagenes');
        return $this->db->insert_id();
    }

    function agregar_fotografia($fotografia)
    {
        $this->db->set('titulo', '');
        $this->db->set('url_caratula', 'imagenes/no_disponible.png');
        $this->db->set('fase', '');
        $this->db->set('idioma', '');
        $this->db->set('fecha', $fotografia->getFecha());
        $this->db->set('padre',$fotografia->getPadre());
        $this->db->insert('galeria_imagenes');
        return $this->db->insert_id();
    }

    function buscar($codigo)
    {
        $this->db->select('titulo,url_caratula,fase,idioma,fecha');
        $this->db->where('codigo', $codigo);
        $this->db->limit(1);
        $resultado = $this->db->get('galeria_imagenes');

        if($resultado->num_rows() >0)
        {
            $fila = $resultado->result_array();
            $galeria_imagenes = new galeria_imagenes_entity();
            $galeria_imagenes->setCodigo($codigo);
            $galeria_imagenes->setTitulo($fila[0]['titulo']);
            $galeria_imagenes->setUrlCaratula($fila[0]['url_caratula']);
            $galeria_imagenes->setFase($fila[0]['fase']);
            $galeria_imagenes->setIdioma($fila[0]['idioma']);
            $galeria_imagenes->setFecha($fila[0]['fecha']);
            return $galeria_imagenes;
        }
        else return null;        
    }

    function buscar_fotografia($codigo)
    {
        $this->db->select('url_caratula,fecha');
        $this->db->where('codigo', $codigo);
        $this->db->limit(1);
        $resultado = $this->db->get('galeria_imagenes');

        if($resultado->num_rows() >0)
        {
            $fila = $resultado->result_array();
            $fotografia = new galeria_imagenes_entity();
            $fotografia->setUrlCaratula($fila[0]['url_caratula']);            
            $fotografia->setFecha($fila[0]['fecha']);
            return $fotografia;
        }
        else return null;
    }

    function eliminar($galeria_imagenes)
    {        
        $this->db->where('codigo', $galeria_imagenes->getCodigo());
        $this->db->delete('galeria_imagenes');
        return $this->db->affected_rows();
    }

    function listar()
    {
        $arreglo = array();
        $this->db->select('codigo,titulo,url_caratula,fase,fecha'); 
        $this->db->where('padre',null);
        $this->db->order_by("fecha", "desc");
        $resultado = $this->db->get('galeria_imagenes');

        if($resultado->num_rows() >0)
        {
            foreach ($resultado->result_array()as $fila)
            {               
                $galeria_imagenes = new galeria_imagenes_entity();
                $galeria_imagenes->setCodigo($fila['codigo']);
                $galeria_imagenes->setTitulo($fila['titulo']);                
                $galeria_imagenes->setUrlCaratula($fila['url_caratula']);
                $galeria_imagenes->setFase(($fila['fase']==1)?"Primera fase": "Segunda fase");
                $galeria_imagenes->setFecha($fila['fecha']);
                $arreglo[] = $galeria_imagenes;
            }
        }           
        return $arreglo; 
    }

    function listar_fotografia($padre)
    {
        $arreglo = array();
        $this->db->select('codigo,url_caratula,fecha');
        $this->db->where('padre',$padre);        
        $this->db->order_by("codigo", "asc");
        $resultado = $this->db->get('galeria_imagenes');

        if($resultado->num_rows() >0)
        {
            foreach ($resultado->result_array()as $fila)
            {               
                $galeria_imagenes = new galeria_imagenes_entity();
                $galeria_imagenes->setCodigo($fila['codigo']);                
                $galeria_imagenes->setUrlCaratula($fila['url_caratula']);                
                $galeria_imagenes->setFecha($fila['fecha']);                
                $arreglo[] = $galeria_imagenes;
            }
        }           
        return $arreglo;   
    }

    function listar_galeria_imagenes($limite, $inicio,$fase)
    {
        $this->db->select('codigo,titulo,url_caratula');
        $this->db->where('fase',$fase);
        $this->db->where('padre',null);
        $this->db->limit($limite,$inicio);       
        $this->db->order_by("fecha", "desc");
        $resultado = $this->db->get('galeria_imagenes');
        
        if($resultado->num_rows() >0) 
        {
            foreach ($resultado->result_array()as $fila)
            {               
                $galeria_imagenes = new galeria_imagenes_entity();
                $galeria_imagenes->setCodigo($fila['codigo']);
                $galeria_imagenes->setTitulo($fila['titulo']);
                $galeria_imagenes->setUrlCaratula($fila['url_caratula']);                
                $arreglo[] = $galeria_imagenes;
            }
            return $arreglo;
        }
        return null;        
    }

    function total_registros($fase)
    {        
        $this->db->where('fase',$fase);
        $this->db->where('padre',null);
        $consulta =$this->db->get('galeria_imagenes');
        return $consulta->num_rows();
    }
}
?>