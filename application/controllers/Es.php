<?php defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.');
/**
*	Controlador: Español
*	@author Luis Amos
*	Fecha de creación: 04-02-2016
*	Fecha de modificación: 10-06-2016
*/
class Es extends CI_Controller 
{

	function __construct()
	{
    parent::__construct();
    $this->load->model('noticias_model');
    $this->load->model('publicaciones_model');
    $this->load->model('diplomados_cursos_model');
    $this->load->model('biblioteca_virtual_model');
    $this->load->model('galeria_imagenes_model');
    $this->load->model('videos_model');
    $this->load->model('enlace_model');
    $this->load->model('alerta_model');
    $this->load->library("pagination");
	}
  private function listar_noticias_publicaciones()
  {
    $pie['noticias'] = $this->noticias_model->listar_noticia(3);
    $pie['publicaciones'] = $this->publicaciones_model->listar(3);
    $pie['alerta'] = $this->alerta_model->listar_alerta();
    $this->load->view('/es/pie',$pie);
  }

	function index()
	{
    $lista1 = $this->noticias_model->listar_noticia(3);
    $datos['noticias'] = $lista1;
    $derecha['videos'] = $this->videos_model->listar_ultimo_video();
    $derecha['enlace'] = $this->enlace_model->listar_enlace();
    $cabecera['noticias'] = null;
    $this->load->view('/es/cabecera',$cabecera);
    $this->load->view('/es/slider');
    $this->load->view('/es/listar_noticias',$datos);
    $this->load->view('/es/derecha',$derecha);
    $this->load->view('/es/enlace_interes');    
    $pie['noticias'] = $lista1;
    $pie['publicaciones'] = $this->publicaciones_model->listar(3);
    $pie['alerta'] = $this->alerta_model->listar_alerta();
    $this->load->view('/es/pie',$pie);
  }

  function quienes_somos()
  {
    $datos['noticias'] = null;
    $this->load->view('/es/cabecera',$datos);
    $this->load->view('/es/quienes_somos');
    $this->listar_noticias_publicaciones();
  }

  function niveles_intervencion()
  {
    $datos['noticias'] = null;
    $this->load->view('/es/cabecera',$datos);
    $this->load->view('/es/niveles_intervencion');
    $this->listar_noticias_publicaciones();
  }

  function contexto()
  {
    $datos['noticias'] = null;
    $this->load->view('/es/cabecera',$datos);
    $this->load->view('/es/contexto');
    $this->listar_noticias_publicaciones();
  }

  function enfoque()
  {
    $datos['noticias'] = null;
    $this->load->view('/es/cabecera',$datos);
    $this->load->view('/es/enfoque');
    $this->listar_noticias_publicaciones();
  }

  function equipo_profesional()
  {
    $datos['noticias'] = null;
    $this->load->view('/es/cabecera',$datos);
    $this->load->view('/es/equipo_profesional');
    $this->listar_noticias_publicaciones();
  }

  function primera_fase()
  {
    $datos['noticias'] = null;
    $this->load->view('/es/cabecera',$datos);
    $this->load->view('/es/primera_fase');
    $this->listar_noticias_publicaciones();
  }
  
  function objetivos_primera_fase()
  {
    $datos['noticias'] = null;
    $this->load->view('/es/cabecera',$datos);
    $this->load->view('/es/objetivos_primera_fase');
    $this->listar_noticias_publicaciones();
  }

  function ejes_tematicos_primera_fase()
  {
    $datos['noticias'] = null;
    $this->load->view('/es/cabecera',$datos);
    $this->load->view('/es/ejes_tematicos_primera_fase');
    $this->listar_noticias_publicaciones();  
  }

  function efectos_impactos_primera_fase()
  {
    $datos['noticias'] = null;
    $this->load->view('/es/cabecera',$datos);
    $this->load->view('/es/efectos_impactos_primera_fase');
    $this->listar_noticias_publicaciones();     
  }

  function productos_servicios_primera_fase()
  {
    $datos['noticias'] = null;
    $this->load->view('/es/cabecera',$datos);
    $this->load->view('/es/productos_servicios_primera_fase');
    $this->listar_noticias_publicaciones(); 
  }

  function galeria_imagenes_primera_fase()
  {    
    $pagina = ($this->uri->segment(3)) ? ($this->uri->segment(3)-1)*8 : 0;    
    $pagina = $this->security->sanitize_filename($pagina, true);
    if(isset($pagina))
    {
      if($this->security->xss_clean($pagina, true)) 
      {
        $pagina = $this->security->xss_clean($pagina);
        if(is_numeric($pagina))
        {
          $configuracion = array();
          $configuracion["base_url"] = base_url()."es/galeria_imagenes_primera_fase/";
          $total_registros= $this->galeria_imagenes_model->total_registros(1);
          $configuracion["total_rows"] = $total_registros;
          $configuracion['num_links'] = $total_registros;
          $configuracion["per_page"] = 8;
          $configuracion["uri_segment"] = 3;
          $configuracion['use_page_numbers'] = true;    
          $configuracion['cur_tag_open'] = '&nbsp;<a class="current">';
          $configuracion['cur_tag_close'] = '</a>';
          $configuracion['next_link'] = 'Siguiente';
          $configuracion['prev_link'] = 'Antes';
          $configuracion['first_link'] = 'Inicio';
          $configuracion['last_link'] = 'Fin';

          $this->pagination->initialize($configuracion);
          $lista = $this->galeria_imagenes_model->listar_galeria_imagenes($configuracion["per_page"], $pagina,1);

          if(isset($lista))
          {
            $noticia['noticias'] = null;
            $datos["galeria_imagenes"] = $lista;
            $datos["fase"] = "PRIMERA";
            $datos["pagina"] = $this->pagination->create_links();
            $this->load->view('/es/cabecera',$noticia);
            $this->load->view('/es/listar_galeria_imagenes',$datos);
            $publicaciones['noticias'] = $this->noticias_model->listar_noticia(3);
            $publicaciones['publicaciones'] = $this->publicaciones_model->listar(3);
            $this->load->view('/es/pie',$publicaciones);
          }
          else $this->ir_enlace(); 
        }
        else $this->ir_enlace();
      }
      else $this->ir_enlace();
    }
    else $this->ir_enlace();
  }

  function segunda_fase()
  {
    $datos['noticias'] = null;
    $this->load->view('/es/cabecera',$datos);
    $this->load->view('/es/segunda_fase');
    $this->listar_noticias_publicaciones();  
  }

  function objetivos_segunda_fase()
  {
    $datos['noticias'] = null;
    $this->load->view('/es/cabecera',$datos);
    $this->load->view('/es/objetivos_segunda_fase');
    $this->listar_noticias_publicaciones();   
  }

  function efectos_segunda_fase()
  {
    $datos['noticias'] = null;
    $this->load->view('/es/cabecera',$datos);
    $this->load->view('/es/efectos_segunda_fase');
    $this->listar_noticias_publicaciones();   
  }

  function estrategias_segunda_fase()
  {
    $datos['noticias'] = null;
    $this->load->view('/es/cabecera',$datos);
    $this->load->view('/es/estrategias_segunda_fase');
    $this->listar_noticias_publicaciones();  
  }

  function galeria_imagenes_segunda_fase()
  {
    $pagina = ($this->uri->segment(3)) ? ($this->uri->segment(3)-1)*8: 0;
    $pagina = $this->security->sanitize_filename($pagina, true);
    if(isset($pagina))
    {
      if($this->security->xss_clean($pagina, true)) 
      {
        $pagina = $this->security->xss_clean($pagina);
        if(is_numeric($pagina))
        {
          $configuracion = array();
          $configuracion["base_url"] = base_url()."es/galeria_imagenes_segunda_fase/";
          $total_registros= $this->galeria_imagenes_model->total_registros(2);
          $configuracion["total_rows"] = $total_registros;
          $configuracion['num_links'] = $total_registros;
          $configuracion["per_page"] = 8;
          $configuracion["uri_segment"] = 3;
          $configuracion['use_page_numbers'] = true;    
          $configuracion['cur_tag_open'] = '&nbsp;<a class="current">';
          $configuracion['cur_tag_close'] = '</a>';
          $configuracion['next_link'] = 'Siguiente';
          $configuracion['prev_link'] = 'Antes';
          $configuracion['first_link'] = 'Inicio';
          $configuracion['last_link'] = 'Fin';

          $this->pagination->initialize($configuracion);          
          $lista = $this->galeria_imagenes_model->listar_galeria_imagenes($configuracion["per_page"], $pagina,2);
          if(isset($lista))
          {
            $noticia['noticias'] = null;
            $datos["galeria_imagenes"] = $lista;
            $datos["fase"] = "SEGUNDA";
            $datos["pagina"] = $this->pagination->create_links();
            $this->load->view('/es/cabecera',$noticia);
            $this->load->view('/es/listar_galeria_imagenes',$datos);
            $publicaciones['noticias'] = $this->noticias_model->listar_noticia(3);
            $publicaciones['publicaciones'] = $this->publicaciones_model->listar(3);
            $this->load->view('/es/pie',$publicaciones);
          }
          else $this->ir_enlace(); 
        }
        else $this->ir_enlace();
      }
      else $this->ir_enlace();
    }
    else $this->ir_enlace();
  }

  function noticias()
  {
    $pagina = ($this->uri->segment(3)) ? ($this->uri->segment(3)-1)*10 : 0;
    $pagina = $this->security->sanitize_filename($pagina, true);
    if(isset($pagina))
    {
      if($this->security->xss_clean($pagina, true)) 
      {
        $pagina = $this->security->xss_clean($pagina);
        if(is_numeric($pagina))
        {    
          $configuracion = array();
          $configuracion["base_url"] = base_url()."es/noticias";
          $total_registros = $this->noticias_model->total_registros();
          $total_registros= ($total_registros%10)==0? $total_registros : $total_registros -($total_registros%10);
          $configuracion["total_rows"] = $total_registros;
          $configuracion['num_links'] = $total_registros;
          $configuracion["per_page"] = 10;
          $configuracion["uri_segment"] = 3;
          $configuracion['use_page_numbers'] = true;    
          $configuracion['cur_tag_open'] = '&nbsp;<a class="current">';
          $configuracion['cur_tag_close'] = '</a>';
          $configuracion['next_link'] = 'Siguiente';
          $configuracion['prev_link'] = 'Antes';
          $configuracion['first_link'] = 'Inicio';
          $configuracion['last_link'] = 'Fin';

          $this->pagination->initialize($configuracion);
          $lista = $this->noticias_model->listar_noticias($configuracion["per_page"], $pagina);
          if(isset($lista))
          {
            $datos["noticias"] = $lista;
            $datos["pagina"] = $this->pagination->create_links();
            $derecha["videos"] = $this->videos_model->listar_ultimo_video();          
            $derecha["enlace"] = $this->enlace_model->listar_enlace();
            
            $this->load->view('/es/cabecera');
            $this->load->view('/es/listar_noticias1', $datos);    
            $this->load->view('/es/derecha',$derecha);
            $this->listar_noticias_publicaciones();
          }
          else $this->ir_enlace();
        }
        else $this->ir_enlace();
      }
      else $this->ir_enlace();
    }
    else $this->ir_enlace();
  }

  function publicaciones($tipo=null)
  {
    $tipo = $this->security->sanitize_filename($tipo, TRUE);
    if(isset($tipo))
    {
      if($this->security->xss_clean($tipo, TRUE)) 
      {
        $tipo = $this->security->xss_clean($tipo);
        if(is_numeric($tipo))
        {
          $total_registros= $this->publicaciones_model->total_registros($tipo);
          if($total_registros != 0)
          {            
            $configuracion = array();
            $configuracion["base_url"] = base_url()."es/publicaciones/$tipo/";
            $configuracion["total_rows"] = $total_registros;
            $configuracion['num_links'] = $total_registros;
            $configuracion["per_page"] = 10;
            $configuracion["uri_segment"] = 4;
            $configuracion['use_page_numbers'] = true;    
            $configuracion['cur_tag_open'] = '&nbsp;<a class="current">';
            $configuracion['cur_tag_close'] = '</a>';
            $configuracion['next_link'] = 'Siguiente';
            $configuracion['prev_link'] = 'Antes';
            $configuracion['first_link'] = 'Inicio';
            $configuracion['last_link'] = 'Fin';

            $this->pagination->initialize($configuracion);

            $pagina = ($this->uri->segment(4)) ? ($this->uri->segment(4)-1)*10 : 0;
            $lista = $this->publicaciones_model->listar_publicaciones($configuracion["per_page"], $pagina, $tipo);
            if(isset($lista))
            {
              $cabecera['noticias'] = null;
              $datos['tipo'] = $tipo;
              $datos["publicaciones"] = $lista;
              $datos["pagina"] = $this->pagination->create_links();
              $derecha['videos'] = $this->videos_model->listar_ultimo_video();
              $derecha['enlace'] = $this->enlace_model->listar_enlace();

              $this->load->view('/es/cabecera',$cabecera);
              $this->load->view('/es/listar_publicaciones',$datos);
              $this->load->view('/es/derecha',$derecha);
              $pie['noticias'] = $this->noticias_model->listar_noticia(3);
              $pie['publicaciones'] = $this->publicaciones_model->listar(3);
              $this->load->view('/es/pie',$pie);
            }
            else $this->ir_enlace();
          }
          else $this->ir_enlace();
        }
        else $this->ir_enlace();
      }
      else $this->ir_enlace();
    }
    else $this->ir_enlace();
  }

  function biblioteca_virtual()
  {    
    $pagina = ($this->uri->segment(3)) ? ($this->uri->segment(3)-1)*10 : 0;
    $pagina = $this->security->sanitize_filename($pagina, true);
    if(isset($pagina))
    {
      if($this->security->xss_clean($pagina, true)) 
      {
        $pagina = $this->security->xss_clean($pagina);
        if(is_numeric($pagina))
        {
          $configuracion = array();
          $configuracion["base_url"] = base_url()."es/biblioteca_virtual/";
          $total_registros= $this->biblioteca_virtual_model->total_registros();
          $configuracion["total_rows"] = $total_registros;
          $configuracion['num_links'] = $total_registros;
          $configuracion["per_page"] = 10;
          $configuracion["uri_segment"] = 3;
          $configuracion['use_page_numbers'] = true;    
          $configuracion['cur_tag_open'] = '&nbsp;<a class="current">';
          $configuracion['cur_tag_close'] = '</a>';
          $configuracion['next_link'] = 'Siguiente';
          $configuracion['prev_link'] = 'Antes';
          $configuracion['first_link'] = 'Inicio';
          $configuracion['last_link'] = 'Fin';

          $this->pagination->initialize($configuracion);
          
          $lista = $this->biblioteca_virtual_model->listar_biblioteca_virtual($configuracion["per_page"], $pagina);  
          if(isset($lista))
          {
            $caberera['noticias'] = null;
            $datos["biblioteca_virtual"] = $lista;
            $datos["pagina"] = $this->pagination->create_links();
            $derecha["videos"] = $this->videos_model->listar_ultimo_video();          
            $derecha["enlace"] = $this->enlace_model->listar_enlace();

            $this->load->view('/es/cabecera',$caberera);
            $this->load->view('/es/listar_biblioteca_virtual',$datos);
            $this->load->view('/es/derecha',$derecha);
            $pie['noticias'] = $this->noticias_model->listar_noticia(3);
            $pie['publicaciones'] = $this->publicaciones_model->listar(3);
            $pie['alerta'] = $this->alerta_model->listar_alerta();
            $this->load->view('/es/pie',$pie);
          }
          else $this->ir_enlace();
        }
        else $this->ir_enlace();
      }
      else $this->ir_enlace();
    }
    else $this->ir_enlace();
  }

  function videos()
  {    
    $pagina = ($this->uri->segment(3)) ? ($this->uri->segment(3)-1)*8 : 0;
    $pagina = $this->security->sanitize_filename($pagina, true);
    if(isset($pagina))
    {
      if($this->security->xss_clean($pagina, true)) 
      {
        $pagina = $this->security->xss_clean($pagina);
        if(is_numeric($pagina))
        {
          $configuracion = array();
          $configuracion["base_url"] = base_url()."es/videos/";
          $total_registros= $this->videos_model->total_registros();
          $configuracion["total_rows"] = $total_registros;
          $configuracion['num_links'] = $total_registros;
          $configuracion["per_page"] = 8;
          $configuracion["uri_segment"] = 3;
          $configuracion['use_page_numbers'] = true;    
          $configuracion['cur_tag_open'] = '&nbsp;<a class="current">';
          $configuracion['cur_tag_close'] = '</a>';
          $configuracion['next_link'] = 'Siguiente';
          $configuracion['prev_link'] = 'Antes';
          $configuracion['first_link'] = 'Inicio';
          $configuracion['last_link'] = 'Fin';

          $this->pagination->initialize($configuracion);
          
          $lista = $this->videos_model->listar_videos($configuracion["per_page"], $pagina);
          if(isset($lista))
          {
            $noticias['noticias'] = null;
            $datos["videos"] = $lista;
            $datos["pagina"] = $this->pagination->create_links();
            $this->load->view('/es/cabecera',$noticias);
            $this->load->view('/es/listar_videos',$datos);
            $publicaciones['noticias'] = $this->noticias_model->listar_noticia(3);
            $publicaciones['publicaciones'] = $this->publicaciones_model->listar(3);
            $this->load->view('/es/pie',$publicaciones);
          }
          else $this->ir_enlace(); 
        }
        else $this->ir_enlace();
      }
      else $this->ir_enlace();
    }
    else $this->ir_enlace();
  }

  function diplomados_cursos($codigo=null)
  {    
    if(isset($codigo))
    {
      $codigo = $this->security->sanitize_filename($codigo, true);
      if($this->security->xss_clean($codigo, true)) 
      {
        $codigo = $this->security->xss_clean($codigo);
        if(is_numeric($codigo))
        {
          $lista = $this->diplomados_cursos_model->buscar($codigo);
          if(isset($lista))
          {
            $parametros['nombre'] = $lista->getTitulo();
            $parametros['tipo'] = $lista->getTipo();
            $sesion = $this->diplomados_cursos_model->listar_arreglo_sesion($codigo);
            if($sesion)
            {
              $parametros['sesion'] = $sesion;
              $this->load->view('/es/cabecera');
              $this->load->view('/es/listar_sesion',$parametros);          
              $this->listar_noticias_publicaciones();
            }
            else $this->ir_enlace();
          }
          else $this->ir_enlace();
        }
        else $this->ir_enlace();
      }
      else $this->ir_enlace();
    }
    else
    {
      $pagina = ($this->uri->segment(3)) ? ($this->uri->segment(3)-1)*10 : 0;
      $pagina = $this->security->sanitize_filename($pagina, true);
      if(isset($pagina))
      {
        if($this->security->xss_clean($pagina, true)) 
        {
          $pagina = $this->security->xss_clean($pagina);
          if(is_numeric($pagina))
          {    
            $configuracion = array();
            $configuracion["base_url"] = base_url()."es/diplomados_cursos";
            $total_registros = $this->diplomados_cursos_model->total_registros();
            $configuracion["total_rows"] = $total_registros;
            $configuracion['num_links'] = $total_registros;
            $configuracion["per_page"] = 10;
            $configuracion["uri_segment"] = 3;
            $configuracion['use_page_numbers'] = true;    
            $configuracion['cur_tag_open'] = '&nbsp;<a class="current">';
            $configuracion['cur_tag_close'] = '</a>';
            $configuracion['next_link'] = 'Siguiente';
            $configuracion['prev_link'] = 'Antes';
            $configuracion['first_link'] = 'Inicio';
            $configuracion['last_link'] = 'Fin';

            $this->pagination->initialize($configuracion);
            $lista = $this->diplomados_cursos_model->listar_diplomados_cursos($configuracion["per_page"], $pagina);
            if(isset($lista))
            {
              $datos["diplomados_cursos"] = $lista;
              $datos["pagina"] = $this->pagination->create_links();
              $derecha["videos"] = $this->videos_model->listar_ultimo_video();          
              $derecha["enlace"] = $this->enlace_model->listar_enlace();
              
              $this->load->view('/es/cabecera');
              $this->load->view('/es/listar_diplomados_cursos', $datos);    
              $this->load->view('/es/derecha',$derecha);
              $this->listar_noticias_publicaciones();
            }
            else $this->ir_enlace();
          }
          else $this->ir_enlace();
        }
        else $this->ir_enlace();
      }
      else $this->ir_enlace();
    }
  }

  function actividades()
  {
    $datos['noticias'] = null;
    $this->load->view('/es/cabecera',$datos);
    $this->load->view('/es/contacto');
    $this->listar_noticias_publicaciones();
  }

  function galeria_imagenes($codigo=null)
  {
    if(isset($codigo))
    {
      if($this->security->xss_clean($codigo, true)) 
      {
        $codigo = $this->security->xss_clean($codigo);
        if(is_numeric($codigo))
        {
          $cabecera['noticias'] = null;
          $galeria_imagenes = $this->galeria_imagenes_model->buscar($codigo);
          if(isset($galeria_imagenes))
          {
            $datos['titulo'] = $galeria_imagenes->getTitulo();
            $fase = $galeria_imagenes->getFase();
            $fase = ($fase==1)? 'PRIMERA': 'SEGUNDA';
            $datos['fase'] = $fase;
            $fecha = $galeria_imagenes->getFecha();
            $dias = array("Domingo","Lunes","Martes","Miercoles","Jueves","Viernes","Sábado");
            $meses = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
            $fecha = $dias[date('w',strtotime($fecha))].", ".date('d',strtotime($fecha))." de ".$meses[date('n',strtotime($fecha))-1]. " del ".date('Y',strtotime($fecha));
            $datos['fecha'] = $fecha;
            $fotografias = $this->galeria_imagenes_model->listar_fotografia($codigo);
            if(isset($fotografias))
            {
              $datos['galeria_imagenes'] = $fotografias;
              $derecha['videos'] = $this->videos_model->listar_ultimo_video();
              $derecha['enlace'] = $this->enlace_model->listar_enlace();
              $this->load->view('/es/cabecera',$cabecera);
              $this->load->view('/es/listar_galeria_imagenes1',$datos);
              $this->load->view('/es/derecha',$derecha);
              $pie['noticias'] = $this->noticias_model->listar_noticia(3);
              $pie['publicaciones'] = $this->publicaciones_model->listar(3);
              $pie['alerta'] = $this->alerta_model->listar_alerta();
              $this->load->view('/es/pie',$pie);
            }
            else $this->ir_enlace();
          }
          else $this->ir_enlace();
        }
        else $this->ir_enlace();
      }
      else $this->ir_enlace();
    }
    else $this->ir_enlace();
  }

  private function ir_enlace()
  {
    redirect(base_url(), 'refresh'); 
  }
}
?>