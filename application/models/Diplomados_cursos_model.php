<?php
defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.');
require_once(APPPATH.'models/entities/Libreria_Base_entity.php');
require_once(APPPATH.'models/entities/Diplomados_cursos_entity.php');
/**
*	Modelo: Diplomados y Cursos
*	@author Luis Amos
*	Fecha de creación: 11-05-2016
*	Fecha de modificación: 29-05-2016
*/

class Diplomados_cursos_model extends CI_Model
{
function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    function actualizar($diplomados_cursos)
    {
        $this->db->set('titulo', $diplomados_cursos->getTitulo());
        $this->db->set('descripcion', $diplomados_cursos->getDescripcion());
        $this->db->set('modulo', $diplomados_cursos->getModulo());
        $this->db->set('tipo', $diplomados_cursos->getTipo());
        $this->db->set('idioma', $diplomados_cursos->getIdioma());
        $this->db->set('fecha', $diplomados_cursos->getFecha());
        $this->db->where('codigo', $diplomados_cursos->getCodigo());
        $this->db->update('diplomados_cursos');
        return $this->db->affected_rows();
    }

    function actualizar_sesion($sesion)
    {
        $this->db->set('titulo', $sesion->getTitulo());
        $this->db->set('url_caratula', $sesion->getUrlCaratula());
        if($sesion->getEliminarPdf()==1)$this->db->set('url_pdf',"");
        $this->db->set('modulo', $sesion->getModulo());
        $this->db->set('sesion', $sesion->getSesion());
        $this->db->where('codigo', $sesion->getCodigo());
        $this->db->update('diplomados_cursos');
        return $this->db->affected_rows();        
    }

    function actualizar_url_caratula($url_caratula,$codigo)
    {
        $this->db->set('url_caratula',$url_caratula);
        $this->db->where('codigo', $codigo);
        $this->db->update('diplomados_cursos');
        return $this->db->affected_rows();
    }

    function actualizar_url_pdf($url_pdf,$codigo)
    {
        $this->db->set('url_pdf',$url_pdf);
        $this->db->where('codigo', $codigo);
        $this->db->update('diplomados_cursos');
        return $this->db->affected_rows();
    }

    function agregar($diplomados_cursos)
    {
        $this->db->set('titulo', $diplomados_cursos->getTitulo());
        $this->db->set('descripcion', $diplomados_cursos->getDescripcion());
        $this->db->set('url_caratula', 'imagenes/no_disponible.png');
        $this->db->set('url_pdf', '');
        $this->db->set('modulo', $diplomados_cursos->getModulo());
        $this->db->set('sesion', 0); 
        $this->db->set('tipo', $diplomados_cursos->getTipo());
        $this->db->set('idioma', $diplomados_cursos->getIdioma());        
        $this->db->set('fecha', $diplomados_cursos->getFecha());
        $this->db->set('padre', null);
        $this->db->insert('diplomados_cursos');
        return $this->db->insert_id();
    }

    function agregar_sesion($sesion)
    {
        $this->db->set('titulo', $sesion->getTitulo());
        $this->db->set('descripcion', '');
        $this->db->set('url_caratula', $sesion->getUrlCaratula());
        $this->db->set('modulo', $sesion->getModulo());
        $this->db->set('sesion', $sesion->getSesion());
        $this->db->set('tipo', 0);
        $this->db->set('fecha', date('Y-m-d'));
        $this->db->set('padre', $sesion->getPadre());
        $this->db->insert('diplomados_cursos');
        return $this->db->insert_id();
    }

    function buscar($codigo)
    {
        $this->db->select('titulo,descripcion,url_caratula,modulo,tipo,idioma,fecha');
        $this->db->where('codigo', $codigo);
        $this->db->limit(1);
        $resultado = $this->db->get('diplomados_cursos');

        if($resultado->num_rows() >0)
        {
            $fila = $resultado->result_array();
            $diplomados_cursos = new diplomados_cursos_entity();
            $diplomados_cursos->setCodigo($codigo);
            $diplomados_cursos->setTitulo($fila[0]['titulo']);
            $diplomados_cursos->setDescripcion($fila[0]['descripcion']);
            $diplomados_cursos->setUrlCaratula($fila[0]['url_caratula']);
            $diplomados_cursos->setModulo($fila[0]['modulo']);
            $diplomados_cursos->setTipo($fila[0]['tipo']);
            $diplomados_cursos->setIdioma($fila[0]['idioma']);
            $diplomados_cursos->setFecha($fila[0]['fecha']);
            return $diplomados_cursos;
        }
        else return null;        
    }

    function buscar_sesion($codigo)
    {
        $this->db->select('titulo,url_caratula,url_pdf,modulo,sesion');
        $this->db->where('codigo', $codigo);
        $this->db->limit(1);
        $resultado = $this->db->get('diplomados_cursos');

        if($resultado->num_rows() >0)
        {
            $fila = $resultado->result_array();
            $sesion = new diplomados_cursos_entity();
            $sesion->setCodigo($codigo);
            $sesion->setTitulo($fila[0]['titulo']);
            $sesion->setUrlCaratula($fila[0]['url_caratula']);
            $sesion->setUrlPdf($fila[0]['url_pdf']);
            $sesion->setModulo($fila[0]['modulo']);            
            $sesion->setSesion($fila[0]['sesion']);            
            return $sesion;
        }
        else return null;        
    }

    function eliminar($diplomados_cursos)
    {        
        $this->db->where('codigo', $diplomados_cursos->getCodigo());
        $this->db->delete('diplomados_cursos');
        return $this->db->affected_rows();
    }

    function listar()
    {
        $arreglo = array();
        $this->db->select('codigo,titulo,descripcion,modulo,tipo,idioma,fecha');
        $this->db->where('padre',null);
        $this->db->order_by("fecha", "desc");
        $resultado = $this->db->get('diplomados_cursos');

        if($resultado->num_rows() >0)
        {
            foreach ($resultado->result_array()as $fila)
            {               
                $diplomados_cursos = new diplomados_cursos_entity();
                $diplomados_cursos->setCodigo($fila['codigo']);
                $diplomados_cursos->setTitulo($fila['titulo']);                
                $diplomados_cursos->setModulo($fila['modulo']);                
                switch ($fila['tipo']) {
                    case '1': 
                    $diplomados_cursos->setTipo("Otros");
                    break;
                    case '2':
                    $diplomados_cursos->setTipo("Diplomado");
                    break;
                    case '3':
                    $diplomados_cursos->setTipo("Curso");
                    break;
                }
                $diplomados_cursos->setIdioma($fila['idioma']);
                $diplomados_cursos->setFecha($fila['fecha']);
                $arreglo[] = $diplomados_cursos;
            }
        }           
        return $arreglo; 
    }

    function listar_sesion($padre)
    {
        $arreglo = array();
        $this->db->select('codigo,titulo,url_caratula,url_pdf,modulo,sesion');
        $this->db->where('padre',$padre);        
        $this->db->order_by("modulo,sesion", "asc");
        $resultado = $this->db->get('diplomados_cursos');

        if($resultado->num_rows() >0)
        {
            foreach ($resultado->result_array()as $fila)
            {               
                $sesion = new diplomados_cursos_entity();
                $sesion->setCodigo($fila['codigo']);
                $sesion->setTitulo($fila['titulo']);
                $sesion->setUrlCaratula($fila['url_caratula']);                
                $sesion->setUrlPdf($fila['url_pdf']);
                $sesion->setModulo($fila['modulo']);                
                $sesion->setSesion($fila['sesion']);                
                $arreglo[] = $sesion;
            }
        }           
        return $arreglo; 
    }

    function listar_arreglo_sesion($padre)
    {
        $arreglo_final = array();      
        $this->db->select('modulo');
        $this->db->where('padre',$padre); 
        $this->db->group_by('modulo');       
        $this->db->order_by("modulo", "asc");
        $resultado = $this->db->get('diplomados_cursos');

        if($resultado->num_rows() >0) 
        {           
            $this->db->select('titulo,url_caratula,url_pdf,modulo,sesion');
            $this->db->where('padre',$padre);        
            $this->db->order_by("modulo,sesion", "asc");
            $resultado1 = $this->db->get('diplomados_cursos');
        
            if($resultado1->num_rows() >0)
            {
                $arreglo = $resultado1->result_array();   
                foreach ($resultado->result_array() as $i)
                {
                    $filtro = array_filter($arreglo,create_function('$a','return $a["modulo"]== "'.$i['modulo'].'";'));
                    $lista = array();
                    foreach ($filtro as $j)
                    {
                        $sesion = new diplomados_cursos_entity();                        
                        $sesion->setTitulo($j['titulo']);
                        $sesion->setUrlCaratula($j['url_caratula']);                
                        $sesion->setUrlPdf($j['url_pdf']);               
                        $sesion->setSesion($j['sesion']);                
                        $lista[] = $sesion;    
                    }
                    $arreglo_final[] = array('modulo' =>$i['modulo'], 'lista'=>$lista);
                }
            }
        }
        return $arreglo_final;
    }        

    function listar_diplomados_cursos($limite, $inicio)
    {
        $this->db->select('codigo,titulo,descripcion,url_caratula,tipo,fecha');
        $this->db->where('padre',null);
        $this->db->order_by("fecha", "desc");
        $this->db->limit($limite, $inicio);
        $resultado = $this->db->get("diplomados_cursos");

        if ($resultado->num_rows() > 0)
        {
            foreach ($resultado->result_array()as $fila)
            {               
                $diplomados_cursos = new diplomados_cursos_entity();
                $diplomados_cursos->setCodigo($fila['codigo']);
                $diplomados_cursos->setTitulo($fila['titulo']);                
                $diplomados_cursos->setDescripcion($fila['descripcion']);
                $diplomados_cursos->setUrlCaratula($fila['url_caratula']);
                switch ($fila['tipo']) {
                    case '1': 
                    $diplomados_cursos->setTipo("Otros");
                    break;
                    case '2':
                    $diplomados_cursos->setTipo("Diplomado");
                    break;
                    case '3':
                    $diplomados_cursos->setTipo("Curso");
                    break;
                }                
                $diplomados_cursos->setFecha($fila['fecha']);
                $arreglo[] = $diplomados_cursos;
            }
            return $arreglo;
        }
        return null;
    }

    function total_registros()
    {
        $this->db->where('padre',null);
        $consulta =$this->db->get('diplomados_cursos');
        return $consulta->num_rows();
    }
}
?>