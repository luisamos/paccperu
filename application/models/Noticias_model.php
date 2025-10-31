<?php
defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.');
require_once(APPPATH.'models/entities/Libreria_Base_entity.php');
require_once(APPPATH.'models/entities/Noticias_entity.php');
/**
*	Modelo: Noticias
*	@author Luis Amos
*	Fecha de creación: 12-08-2015
*	Fecha de modificación: 11-05-2016
*/

class Noticias_model extends CI_Model
{  
    function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    function actualizar($noticia)
    {
        $this->db->set('titulo', $noticia->getTitulo());
        $this->db->set('descripcion', $noticia->getDescripcion());        
        $this->db->set('tipo', $noticia->getTipo());
        $this->db->set('idioma', $noticia->getIdioma());
        $this->db->set('fecha', $noticia->getFecha());
        $this->db->where('codigo', $noticia->getCodigo());
        $this->db->update('noticias');
        return $this->db->affected_rows();
    }

    function actualizar_url_caratula($url_caratula,$codigo)
    {
        $this->db->set('url_caratula',$url_caratula);
        $this->db->where('codigo', $codigo);
        $this->db->update('noticias');
        return $this->db->affected_rows();
    }

    function agregar($noticia)
    {
        $this->db->set('titulo', $noticia->getTitulo());
        $this->db->set('descripcion', $noticia->getDescripcion());
        $this->db->set('url_caratula', 'imagenes/no_disponible.png');        
        $this->db->set('tipo', $noticia->getTipo());        
        $this->db->set('idioma', $noticia->getIdioma());
        $this->db->set('fecha', $noticia->getFecha());
        $this->db->insert('noticias');
        return $this->db->insert_id();
    }

    function buscar($codigo)
    {
        $this->db->select('titulo,descripcion,url_caratula,tipo,idioma,fecha');
        $this->db->where('codigo', $codigo);
        $this->db->limit(1);
        $resultado = $this->db->get('noticias');

        if($resultado->num_rows() >0)
        {
            $fila = $resultado->result_array();
            $noticia = new noticias_entity();
            $noticia->setCodigo($codigo);
            $noticia->setTitulo($fila[0]['titulo']);
            $noticia->setDescripcion($fila[0]['descripcion']);
            $noticia->setUrlCaratula($fila[0]['url_caratula']);            
            $noticia->setTipo($fila[0]['tipo']);
            $noticia->setIdioma($fila[0]['idioma']);
            $noticia->setFecha($fila[0]['fecha']);
            return $noticia;
        }
        else return null;        
    }

    function eliminar($noticia)
    {        
        $this->db->where('codigo', $noticia->getCodigo());
        $this->db->delete('noticias');
        return $this->db->affected_rows();
    }

    function listar()
    {
        $arreglo = array();
        $this->db->select('codigo,titulo,descripcion,tipo,idioma,fecha');                       
        $this->db->order_by("fecha", "desc");
        $resultado = $this->db->get('noticias');

        if($resultado->num_rows() >0)
        {
            foreach ($resultado->result_array()as $fila)
            {               
                $noticias = new noticias_entity();
                $noticias->setCodigo($fila['codigo']);
                $noticias->setTitulo($fila['titulo']);                
                $noticias->setDescripcion($fila['descripcion']);
                $noticias->setTipo($fila['tipo']);
                $noticias->setIdioma($fila['idioma']);                
                $noticias->setFecha($fila['fecha']);
                $arreglo[] = $noticias;
            }
        }           
        return $arreglo; 
    } 

    function listar_noticia($limite)
    {
        $arreglo = array();
        if($limite == 3)
        {
            $this->db->select('codigo,titulo,descripcion,url_caratula,fecha');
            $this->db->where('tipo', 'Noticia');
            $this->db->order_by("fecha", "desc");
            $this->db->limit(3);
            $resultado = $this->db->get('noticias');

            if($resultado->num_rows() >0)
            {
                foreach ($resultado->result_array()as $fila)
                {               
                    $noticias = new noticias_entity();
                    $noticias->setCodigo($fila['codigo']);
                    $noticias->setTitulo($fila['titulo']);                
                    $noticias->setDescripcion($fila['descripcion']);
                    $noticias->setUrlCaratula($fila['url_caratula']);
                    $noticias->setFecha($fila['fecha']);
                    $arreglo[] = $noticias;
                }
            } 
        }
        else
        {
            $this->db->select('codigo,titulo,descripcion,tipo,idioma,fecha');                       
            $this->db->order_by("fecha", "desc");
            $this->db->where('tipo', 'Noticia');
            $resultado = $this->db->get('noticias');

            if($resultado->num_rows() >0)
            {
                foreach ($resultado->result_array()as $fila)
                {               
                    $noticias = new noticias_entity();
                    $noticias->setCodigo($fila['codigo']);
                    $noticias->setTitulo($fila['titulo']);                
                    $noticias->setDescripcion($fila['descripcion']);                    
                    $noticias->setTipo($fila['tipo']);
                    $noticias->setIdioma($fila['idioma']);
                    $noticias->setFecha($fila['fecha']);

                    $arreglo[] = $noticias;
                }
            }
        }   
        return $arreglo;      
    }

    function listar_noticias($limite, $inicio)
    {
        $this->db->select('codigo,titulo,descripcion,url_caratula,fecha');
        $this->db->where('tipo', 'NOTICIA');
        $this->db->where_in('year(fecha)',array('2017','2016','2015','2014'));
        $this->db->order_by("fecha", "desc");
        $this->db->limit($limite, $inicio);
        $resultado = $this->db->get("noticias");

        if ($resultado->num_rows() > 0)
        {
            foreach ($resultado->result_array()as $fila)
            {               
                $noticias = new noticias_entity();
                $noticias->setCodigo($fila['codigo']);
                $noticias->setTitulo($fila['titulo']);                
                $noticias->setDescripcion($fila['descripcion']);
                $noticias->setUrlCaratula($fila['url_caratula']);
                $noticias->setFecha($fila['fecha']);
                $arreglo[] = $noticias;
            }
            return $arreglo;            
        }
        return null;
    }

    function total_registros()
    {
        $consulta =$this->db->where_in('year(fecha)',array('2017','2016','2015','2014'))->get('noticias');
        return $consulta->num_rows();
    }
}
?>