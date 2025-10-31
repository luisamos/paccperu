<?php
defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.');
require_once(APPPATH.'models/entities/Libreria_Base_entity.php');
require_once(APPPATH.'models/entities/Biblioteca_virtual_entity.php');
/**
*	Modelo: biblioteca_virtual
*	@author Luis Amos
*	Fecha de creación: 12-08-2015
*	Fecha de modificación: 02-06-2016
*/

class biblioteca_virtual_model extends CI_Model
{
  
    function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    function actualizar($biblioteca_virtual)
    {
        $this->db->set('titulo', $biblioteca_virtual->getTitulo());
        $this->db->set('autor', $biblioteca_virtual->getAutor());
        $this->db->set('descripcion', $biblioteca_virtual->getDescripcion());
        $this->db->set('fecha_edicion', $biblioteca_virtual->getFechaEdicion());
        $this->db->set('tipo', $biblioteca_virtual->getTipo());
        $this->db->set('idioma', $biblioteca_virtual->getIdioma());
        $this->db->where('codigo', $biblioteca_virtual->getCodigo());
        $this->db->update('biblioteca_virtual');
        return $this->db->affected_rows();
    }

    function actualizar_url_caratula($url_caratula,$codigo)
    {
        $this->db->set('url_caratula',$url_caratula);
        $this->db->where('codigo', $codigo);
        $this->db->update('biblioteca_virtual');
        return $this->db->affected_rows();
    }

    function actualizar_url_pdf($url_pdf,$codigo)
    {
        $this->db->set('url_pdf',$url_pdf);
        $this->db->where('codigo', $codigo);
        $this->db->update('biblioteca_virtual');
        return $this->db->affected_rows();
    }

    function agregar($biblioteca_virtual)
    {
        $this->db->set('titulo', $biblioteca_virtual->getTitulo());
        $this->db->set('autor', $biblioteca_virtual->getAutor());
        $this->db->set('descripcion', $biblioteca_virtual->getDescripcion());
        $this->db->set('fecha_edicion', $biblioteca_virtual->getFechaEdicion());
        $this->db->set('url_caratula', 'imagenes/no_disponible.png');        
        $this->db->set('tipo', $biblioteca_virtual->getTipo());
        $this->db->set('idioma', $biblioteca_virtual->getIdioma());
        $this->db->insert('biblioteca_virtual');
        return $this->db->insert_id();
    }

    function buscar($codigo)
    {
        $this->db->select('titulo,autor,descripcion,fecha_edicion,url_caratula,url_pdf,tipo,idioma');
        $this->db->where('codigo', $codigo);
        $this->db->limit(1);
        $resultado = $this->db->get('biblioteca_virtual');

        if($resultado->num_rows() >0)
        {
            $fila = $resultado->result_array();
            $biblioteca_virtual = new biblioteca_virtual_entity();            
            $biblioteca_virtual->setTitulo($fila[0]['titulo']);
            $biblioteca_virtual->setAutor($fila[0]['autor']);
            $biblioteca_virtual->setDescripcion($fila[0]['descripcion']);
            $biblioteca_virtual->setFechaEdicion($fila[0]['fecha_edicion']);
            $biblioteca_virtual->setUrlCaratula($fila[0]['url_caratula']);
            $biblioteca_virtual->setUrlPdf($fila[0]['url_pdf']);            
            $biblioteca_virtual->setTipo($fila[0]['tipo']);
            $biblioteca_virtual->setIdioma($fila[0]['idioma']);
            return $biblioteca_virtual;
        }
        else return null;        
    }

    function eliminar($biblioteca_virtual)
    {        
        $this->db->where('codigo', $biblioteca_virtual->getCodigo());
        $this->db->delete('biblioteca_virtual');
        return $this->db->affected_rows();
    }
  
    function listar()
    {
        $this->db->select('codigo,titulo,autor,fecha_edicion,tipo,idioma');
        $this->db->order_by("fecha_edicion", "desc");
        $resultado = $this->db->get('biblioteca_virtual');
        
        $arreglo = array();

        if($resultado->num_rows() >0)
        {
            foreach ($resultado->result_array()as $fila)
            {               
                $biblioteca_virtual = new biblioteca_virtual_entity();
                $biblioteca_virtual->setCodigo($fila['codigo']);
                $biblioteca_virtual->setTitulo($fila['titulo']);
                $biblioteca_virtual->setAutor($fila['autor']);               
                $biblioteca_virtual->setFechaEdicion($fila['fecha_edicion']);
                switch ($fila['tipo']) {
                    case '1':
                    $biblioteca_virtual->setTipo('Cambio Climático');
                    break;
                    case '2':
                    $biblioteca_virtual->setTipo('Agua y Cambio Climático');
                    break;
                    case '3':
                    $biblioteca_virtual->setTipo('Seguridad Alimentaria y Cambio Climático');
                    break;
                    case '4':
                    $biblioteca_virtual->setTipo('Gestión de Riesgos y Cambio Climático');
                    break;                    
                }
                $biblioteca_virtual->setIdioma($fila['idioma']);
                $arreglo[] = $biblioteca_virtual;
            }
        }
        return $arreglo;      
    }

    function listar_biblioteca_virtual($limite, $inicio)
    {
        $this->db->select('titulo,autor,descripcion,fecha_edicion,url_caratula,url_pdf,tipo');
        $this->db->order_by("fecha_edicion", "desc");
        $this->db->limit($limite, $inicio);
        $resultado = $this->db->get("biblioteca_virtual");

        if ($resultado->num_rows() > 0)
        {
            foreach ($resultado->result_array()as $fila)
            {               
                $biblioteca_virtual = new biblioteca_virtual_entity();                
                $biblioteca_virtual->setTitulo($fila['titulo']);                
                $biblioteca_virtual->setAutor($fila['autor']); 
                $biblioteca_virtual->setDescripcion($fila['descripcion']);
                $biblioteca_virtual->setUrlCaratula($fila['url_caratula']);
                $biblioteca_virtual->setUrlPdf($fila['url_pdf']);
                $biblioteca_virtual->setFechaEdicion($fila['fecha_edicion']);
                switch ($fila['tipo']) {
                    case '1':
                    $biblioteca_virtual->setTipo('Cambio Climático');
                    break;
                    case '2':
                    $biblioteca_virtual->setTipo('Agua y Cambio Climático');
                    break;
                    case '3':
                    $biblioteca_virtual->setTipo('Seguridad Alimentaria y Cambio Climático');
                    break;
                    case '4':
                    $biblioteca_virtual->setTipo('Gestión de Riesgos y Cambio Climático');
                    break;                    
                }
                $arreglo[] = $biblioteca_virtual;
            }
            return $arreglo;             
        }
        return null;
    }

    function total_registros()
    {
        $consulta =$this->db->get('biblioteca_virtual');
        return $consulta->num_rows();
    }
}
?>