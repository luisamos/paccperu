<?php
defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.');
require_once(APPPATH.'models/entities/Libreria_Base_entity.php');
require_once(APPPATH.'models/entities/Publicaciones_entity.php');
/**
*	Modelo: Publicaciones
*	@author Luis Amos
*	Fecha de creación: 12-08-2015
*	Fecha de modificación: 02-06-2016
*/

class Publicaciones_model extends CI_Model
{
  
    function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    function actualizar($publicaciones)
    {
        $this->db->set('titulo', $publicaciones->getTitulo());
        $this->db->set('descripcion', $publicaciones->getDescripcion());        
        $this->db->set('tipo', $publicaciones->getTipo());
        $this->db->set('idioma', $publicaciones->getIdioma());
        $this->db->set('fecha', $publicaciones->getFecha());
        $this->db->where('codigo', $publicaciones->getCodigo());
        $this->db->update('publicaciones');
        return $this->db->affected_rows();
    }

    function actualizar_url_caratula($url_caratula,$codigo)
    {
        $this->db->set('url_caratula',$url_caratula);
        $this->db->where('codigo', $codigo);
        $this->db->update('publicaciones');
        return $this->db->affected_rows();
    }

    function actualizar_url_pdf_xls($url_pdf_xls,$codigo)
    {
        $this->db->set('url_pdf',$url_pdf_xls);
        $this->db->where('codigo', $codigo);
        $this->db->update('publicaciones');
        return $this->db->affected_rows();
    }

    function agregar($publicaciones)
    {
        $this->db->set('titulo', $publicaciones->getTitulo());
        $this->db->set('descripcion', $publicaciones->getDescripcion());
        $this->db->set('url_caratula', 'imagenes/no_disponible.png');        
        $this->db->set('tipo', $publicaciones->getTipo());
        $this->db->set('idioma', $publicaciones->getIdioma());
        $this->db->set('fecha', $publicaciones->getFecha());
        $this->db->insert('publicaciones');
        return $this->db->insert_id();
    }

    function buscar($codigo)
    {
        $this->db->select('titulo,descripcion,url_caratula,url_pdf,tipo,idioma,fecha');
        $this->db->where('codigo', $codigo);
        $this->db->limit(1);
        $resultado = $this->db->get('publicaciones');

        if($resultado->num_rows() >0)
        {
            $fila = $resultado->result_array();
            $publicaciones = new publicaciones_entity();            
            $publicaciones->setTitulo($fila[0]['titulo']);
            $publicaciones->setDescripcion($fila[0]['descripcion']);
            $publicaciones->setUrlCaratula($fila[0]['url_caratula']);
            $publicaciones->setUrlPdf($fila[0]['url_pdf']);            
            $publicaciones->setTipo($fila[0]['tipo']);            
            $publicaciones->setIdioma($fila[0]['idioma']);
            $publicaciones->setFecha($fila[0]['fecha']); 
            return $publicaciones;
        }
        else return null;        
    }

    function eliminar($publicaciones)
    {        
        $this->db->where('codigo', $publicaciones->getCodigo());
        $this->db->delete('publicaciones');
        return $this->db->affected_rows();
    }
  
    function listar($limite)
    {
        $arreglo = array();
        if($limite == 3)
        {
            $this->db->select('codigo,titulo');
            $this->db->order_by("fecha", "desc");
            $this->db->limit(3);
            $resultado = $this->db->get('publicaciones');

            if($resultado->num_rows() >0)
            {
                foreach ($resultado->result_array()as $fila)
                {               
                    $publicaciones = new publicaciones_entity();
                    $publicaciones->setCodigo($fila['codigo']);
                    $publicaciones->setTitulo($fila['titulo']);
                    $arreglo[] = $publicaciones;
                }
            }            
        }
        else 
        {
            $this->db->select('codigo,titulo,tipo,idioma,fecha');
            $this->db->order_by("fecha", "desc");
            $resultado = $this->db->get('publicaciones'); 

            if($resultado->num_rows() >0)
            {
                foreach ($resultado->result_array()as $fila)
                {               
                    $publicaciones = new publicaciones_entity();
                    $publicaciones->setCodigo($fila['codigo']);
                    $publicaciones->setTitulo($fila['titulo']);                    
                    switch ($fila['tipo']) {
                        case '1': 
                        $publicaciones->setTipo('Otras Publicaciones');
                        break;
                        case '2':
                        $publicaciones->setTipo('Artículos Científicos');
                        break;
                        case '3':
                        $publicaciones->setTipo('Cartillas');
                        break;
                        case '4':
                        $publicaciones->setTipo('Estudios Locales');
                        break;
                        case '5':
                        $publicaciones->setTipo('Estudios Nacionales y Biregionales');
                        break;
                        case '6':
                        $publicaciones->setTipo('Estrategias Regionales');
                        break;
                        case '7':
                        $publicaciones->setTipo('Gestión del Conocimiento');
                        break;
                        case '8':
                        $publicaciones->setTipo('Guías para el presupuesto participativo');
                        break;
                        case '9':
                        $publicaciones->setTipo('Módulos de Cambio Climático');
                        break;
                        case '10':
                        $publicaciones->setTipo('Memorias');
                        break;
                        case '11':
                        $publicaciones->setTipo('Planes e Informes');
                        break;
                        case '12':
                        $publicaciones->setTipo('Infografías');
                        break;
                        case '13':
                        $publicaciones->setTipo('Infobriefs');
                        break;
                        case '14':
                        $publicaciones->setTipo('Manuales técnicos');
                        break;
                        case '15':
                        $publicaciones->setTipo('Agendas de Investigación');
                        break;
                        case '16':
                        $publicaciones->setTipo('Brochure');
                        break;
                        case '17':
                        $publicaciones->setTipo('Boletines');
                        break;
                        case '18':
                        $publicaciones->setTipo('Convocatorias');
                        break;
                    }
                    $publicaciones->setIdioma($fila['idioma']);
                    $publicaciones->setFecha($fila['fecha']);               
                    $arreglo[] = $publicaciones;
                }
            }
        }
        return $arreglo;   
    }

    function listar_publicaciones($limite, $inicio, $tipo)
    {
        $this->db->select('codigo,titulo,descripcion,url_caratula,url_pdf,fecha');
        $this->db->where('tipo',$tipo);
        $this->db->order_by("titulo,fecha", "asc");
        $this->db->limit($limite,$inicio);
        $resultado = $this->db->get("publicaciones");

        if ($resultado->num_rows() > 0)
        {
            foreach ($resultado->result_array()as $fila)
            {               
                $publicaciones = new publicaciones_entity();
                $publicaciones->setCodigo($fila['codigo']);
                $publicaciones->setTitulo($fila['titulo']);                
                $publicaciones->setDescripcion($fila['descripcion']);
                $publicaciones->setUrlCaratula($fila['url_caratula']);
                $publicaciones->setUrlPdf($fila['url_pdf']);
                $publicaciones->setFecha($fila['fecha']);
                $arreglo[] = $publicaciones;
            }
            return $arreglo;
        }
        return null;
    }

    function total_registros($tipo)
    {
        $consulta =$this->db->where('tipo',$tipo)->get('publicaciones');
        return $consulta->num_rows();
    }
}
?>