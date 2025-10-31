<?php
defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.');
require_once(APPPATH.'models/entities/Libreria_Base_entity.php');
require_once(APPPATH.'models/entities/Videos_entity.php');
/**
*   Modelo: Videos
*   @author Luis Amos
*   Fecha de creación: 11-05-2015
*   Fecha de modificación: 16-05-2015
*/

class Videos_model extends CI_Model
{
	function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    function actualizar($videos)
    {
        $this->db->set('titulo', $videos->getTitulo());
        $this->db->set('url', $videos->getUrl());
        $this->db->set('fecha', $videos->getFecha());
        $this->db->set('idioma', $videos->getIdioma());        
        $this->db->where('codigo', $videos->getCodigo());
        $this->db->update('videos');
        return $this->db->affected_rows();
    }

    function agregar($noticia)
    {
        $this->db->set('titulo', $noticia->getTitulo());
        $this->db->set('url', $noticia->getUrl());
        $this->db->set('fecha', $noticia->getFecha());
        $this->db->set('idioma', $noticia->getIdioma());
        $this->db->insert('videos');
        return $this->db->insert_id();
    }

    function buscar($codigo)
    {
        $this->db->select('titulo,url,fecha,idioma');
        $this->db->where('codigo', $codigo);
        $this->db->limit(1);
        $resultado = $this->db->get('videos');

        if($resultado->num_rows() >0)
        {
            $fila = $resultado->result_array();
            $videos = new videos_entity();
            $videos->setCodigo($codigo);
            $videos->setTitulo($fila[0]['titulo']);
            $videos->setUrl($fila[0]['url']);
            $videos->setFecha($fila[0]['fecha']);
            $videos->setIdioma($fila[0]['idioma']);
            return $videos;
        }
        else return null;        
    }

    function eliminar($videos)
    {        
        $this->db->where('codigo', $videos->getCodigo());
        $this->db->delete('videos');
        return $this->db->affected_rows();
    }

    function listar()
    {
        $arreglo = array();
        $this->db->select('codigo,titulo,url,fecha,idioma');                       
        $this->db->order_by("fecha", "desc");
        $resultado = $this->db->get('videos');

        if($resultado->num_rows() >0)
        {
            foreach ($resultado->result_array()as $fila)
            {               
                $videos = new videos_entity();
                $videos->setCodigo($fila['codigo']);
                $videos->setTitulo($fila['titulo']);                
                $videos->setUrl($fila['url']);
                $videos->setFecha($fila['fecha']);
                $videos->setIdioma($fila['idioma']);
                $arreglo[] = $videos;
            }
        }           
        return $arreglo; 
    }

	function listar_videos($limite, $inicio)
    {
        $this->db->select('titulo,url,fecha');                
        $this->db->order_by("fecha", "desc");
        $this->db->limit($limite, $inicio);
        $resultado = $this->db->get("videos");

        if ($resultado->num_rows() > 0)
        {
            foreach ($resultado->result_array()as $fila)
            {               
                $videos = new videos_entity();
                $videos->setTitulo($fila['titulo']);                                
                $videos->setUrl($fila['url']);
                $videos->setFecha($fila['fecha']);
                $arreglo[] = $videos;
            }
            return $arreglo;
        }
        return null;
    }

    function listar_ultimo_video()
    {
        $this->db->select('url');
        $this->db->where('codigo',rand(1,$this->total_registros()));  
        $this->db->limit(1);
        $resultado = $this->db->get("videos");

        if ($resultado->num_rows() > 0)
        {
            $fila = $resultado->result_array();
            $videos = new videos_entity();
            $videos->setUrl($fila[0]['url']);            
        }
        return $videos;
    }

    function total_registros()
    {
        $consulta =$this->db->get('videos');
        return $consulta->num_rows();
    }
}
?>