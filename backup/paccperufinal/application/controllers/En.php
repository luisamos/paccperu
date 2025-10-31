<?php defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.');
/**
*	Controlador: Ingles
*	@author Luis Amos
*	Fecha de creación: 25-05-2016
*	Fecha de modificación: 28-06-2016
*/
class En extends CI_Controller 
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
  	$this->load->view('/en/pie',$pie);
	}

	function index()
	{
    $lista1 = $this->noticias_model->listar_noticia(3);
    $datos['noticias'] = $lista1;
    $derecha['videos'] = $this->videos_model->listar_ultimo_video();
    $derecha['enlace'] = $this->enlace_model->listar_enlace();
    $cabecera['noticias'] = null;
    $this->load->view('/en/cabecera',$cabecera);
    $this->load->view('/en/slider');
    $this->load->view('/en/listar_noticias',$datos);
    $this->load->view('/en/derecha',$derecha);
    $this->load->view('/en/enlace_interes');    
    $pie['noticias'] = $lista1;
    $pie['publicaciones'] = $this->publicaciones_model->listar(3);
    $pie['alerta'] = $this->alerta_model->listar_alerta();
    $this->load->view('/en/pie',$pie);
  }

  function about_us()
  {
		$datos['noticias'] = null;
    $this->load->view('/en/cabecera',$datos);
    $this->load->view('/en/about_us');
    $this->listar_noticias_publicaciones();
  }

	function intervention_level()
	{
		$datos['noticias'] = null;
    $this->load->view('/en/cabecera',$datos);
    $this->load->view('/en/intervention_level');
    $this->listar_noticias_publicaciones();
	}

	function context()
	{
		$datos['noticias'] = null;
    $this->load->view('/en/cabecera',$datos);
    $this->load->view('/en/context');
    $this->listar_noticias_publicaciones();
	}

	function approach()
	{
		$datos['noticias'] = null;
    $this->load->view('/en/cabecera',$datos);
    $this->load->view('/en/approach');
    $this->listar_noticias_publicaciones();
	}

	function professional_equipment()
	{
		$datos['noticias'] = null;
    $this->load->view('/en/cabecera',$datos);
    $this->load->view('/en/professional_equipment');
    $this->listar_noticias_publicaciones();
	}

	function first_phase()
	{
		$datos['noticias'] = null;
    $this->load->view('/en/cabecera',$datos);
    $this->load->view('/en/first_phase');
    $this->listar_noticias_publicaciones();
	}

	function objectives_first_phase()
	{
		$datos['noticias'] = null;
    $this->load->view('/en/cabecera',$datos);
    $this->load->view('/en/objectives_first_phase');
    $this->listar_noticias_publicaciones();
	}

	function subject_matters_first_phase()
	{
		$datos['noticias'] = null;
    $this->load->view('/en/cabecera',$datos);
    $this->load->view('/en/subject_matters_first_phase');
    $this->listar_noticias_publicaciones();
	}

	function effect_impact_first_phase()
	{
		$datos['noticias'] = null;
    $this->load->view('/en/cabecera',$datos);
    $this->load->view('/en/effect_impact_first_phase');
    $this->listar_noticias_publicaciones();
	}

	function products_services_first_phase()
	{
		$datos['noticias'] = null;
    $this->load->view('/en/cabecera',$datos);
    $this->load->view('/en/products_services_first_phase');
    $this->listar_noticias_publicaciones();
	}

  function photo_album_first_phase()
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
          $configuracion["base_url"] = base_url()."en/photo_album_first_phase/";
          $total_registros= $this->galeria_imagenes_model->total_registros(1);
          $configuracion["total_rows"] = $total_registros;
          $configuracion['num_links'] = $total_registros;
          $configuracion["per_page"] = 8;
          $configuracion["uri_segment"] = 3;
          $configuracion['use_page_numbers'] = true;    
          $configuracion['cur_tag_open'] = '&nbsp;<a class="current">';
          $configuracion['cur_tag_close'] = '</a>';
          $configuracion['next_link'] = 'Next';
          $configuracion['prev_link'] = 'Prev';
          $configuracion['first_link'] = 'First';
          $configuracion['last_link'] = 'Last';

          $this->pagination->initialize($configuracion);
          $lista = $this->galeria_imagenes_model->listar_galeria_imagenes($configuracion["per_page"], $pagina,1);

          if(isset($lista))
          {
            $noticia['noticias'] = null;
            $datos["galeria_imagenes"] = $lista;
            $datos["fase"] = "FIRST";
            $datos["pagina"] = $this->pagination->create_links();
            $this->load->view('/en/cabecera',$noticia);
            $this->load->view('/en/listar_galeria_imagenes',$datos);
            $publicaciones['noticias'] = $this->noticias_model->listar_noticia(3);
            $publicaciones['publicaciones'] = $this->publicaciones_model->listar(3);
            $this->load->view('/en/pie',$publicaciones);
          }
          else $this->ir_enlace(); 
        }
        else $this->ir_enlace();
      }
      else $this->ir_enlace();
    }
    else $this->ir_enlace();
  }

  function second_phase()
  {
    $datos['noticias'] = null;
    $this->load->view('/en/cabecera',$datos);
    $this->load->view('/en/second_phase');
    $this->listar_noticias_publicaciones();
  }

  function objectives_second_phase()
  {
    $datos['noticias'] = null;
    $this->load->view('/en/cabecera',$datos);
    $this->load->view('/en/objectives_second_phase');
    $this->listar_noticias_publicaciones();
  }

  function effect_second_phase()
  {
    $datos['noticias'] = null;
    $this->load->view('/en/cabecera',$datos);
    $this->load->view('/en/effect_second_phase');
    $this->listar_noticias_publicaciones();
  }

  function strategies_second_phase()
  {
    $datos['noticias'] = null;
    $this->load->view('/en/cabecera',$datos);
    $this->load->view('/en/strategies_second_phase');
    $this->listar_noticias_publicaciones();
  }

  function photo_album_second_phase()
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
          $configuracion["base_url"] = base_url()."en/photo_album_second_phase/";
          $total_registros= $this->galeria_imagenes_model->total_registros(2);
          $configuracion["total_rows"] = $total_registros;
          $configuracion['num_links'] = $total_registros;
          $configuracion["per_page"] = 8;
          $configuracion["uri_segment"] = 3;
          $configuracion['use_page_numbers'] = true;    
          $configuracion['cur_tag_open'] = '&nbsp;<a class="current">';
          $configuracion['cur_tag_close'] = '</a>';
          $configuracion['next_link'] = 'Next';
          $configuracion['prev_link'] = 'Prev';
          $configuracion['first_link'] = 'First';
          $configuracion['last_link'] = 'Last';

          $this->pagination->initialize($configuracion);          
          $lista = $this->galeria_imagenes_model->listar_galeria_imagenes($configuracion["per_page"], $pagina,2);
          if(isset($lista))
          {
            $noticia['noticias'] = null;
            $datos["galeria_imagenes"] = $lista;
            $datos["fase"] = "SECOND";
            $datos["pagina"] = $this->pagination->create_links();
            $this->load->view('/en/cabecera',$noticia);
            $this->load->view('/en/listar_galeria_imagenes',$datos);
            $publicaciones['noticias'] = $this->noticias_model->listar_noticia(3);
            $publicaciones['publicaciones'] = $this->publicaciones_model->listar(3);
            $this->load->view('/en/pie',$publicaciones);
          }
          else $this->ir_enlace(); 
        }
        else $this->ir_enlace();
      }
      else $this->ir_enlace();
    }
    else $this->ir_enlace();
  }

  function news()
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
          $configuracion["base_url"] = base_url()."en/news";
          $total_registros = $this->noticias_model->total_registros();
          $total_registros= ($total_registros%10)==0? $total_registros : $total_registros -($total_registros%10);
          $configuracion["total_rows"] = $total_registros;
          $configuracion['num_links'] = $total_registros;
          $configuracion["per_page"] = 10;
          $configuracion["uri_segment"] = 3;
          $configuracion['use_page_numbers'] = true;    
          $configuracion['cur_tag_open'] = '&nbsp;<a class="current">';
          $configuracion['cur_tag_close'] = '</a>';
          $configuracion['next_link'] = 'Next';
          $configuracion['prev_link'] = 'Prev';
          $configuracion['first_link'] = 'First';
          $configuracion['last_link'] = 'Last';

          $this->pagination->initialize($configuracion);
          $lista = $this->noticias_model->listar_noticias($configuracion["per_page"], $pagina);
          if(isset($lista))
          {
            $datos["noticias"] = $lista;
            $datos["pagina"] = $this->pagination->create_links();
            $derecha["videos"] = $this->videos_model->listar_ultimo_video();          
            $derecha["enlace"] = $this->enlace_model->listar_enlace();
            
            $this->load->view('/en/cabecera');
            $this->load->view('/en/listar_noticias1', $datos);    
            $this->load->view('/en/derecha',$derecha);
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

  function publications($tipo=null)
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
            $configuracion["base_url"] = base_url()."en/publications/$tipo/";
            $configuracion["total_rows"] = $total_registros;
            $configuracion['num_links'] = $total_registros;
            $configuracion["per_page"] = 10;
            $configuracion["uri_segment"] = 4;
            $configuracion['use_page_numbers'] = true;    
            $configuracion['cur_tag_open'] = '&nbsp;<a class="current">';
            $configuracion['cur_tag_close'] = '</a>';
            $configuracion['next_link'] = 'Next';
            $configuracion['prev_link'] = 'Prev';
            $configuracion['first_link'] = 'First';
            $configuracion['last_link'] = 'Last';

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

              $this->load->view('/en/cabecera',$cabecera);
              $this->load->view('/en/listar_publicaciones',$datos);
              $this->load->view('/en/derecha',$derecha);
              $pie['noticias'] = $this->noticias_model->listar_noticia(3);
              $pie['publicaciones'] = $this->publicaciones_model->listar(3);
              $this->load->view('/en/pie',$pie);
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

  function virtual_library()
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
          $configuracion["base_url"] = base_url()."en/virtual_library/";
          $total_registros= $this->biblioteca_virtual_model->total_registros();
          $configuracion["total_rows"] = $total_registros;
          $configuracion['num_links'] = $total_registros;
          $configuracion["per_page"] = 10;
          $configuracion["uri_segment"] = 3;
          $configuracion['use_page_numbers'] = true;    
          $configuracion['cur_tag_open'] = '&nbsp;<a class="current">';
          $configuracion['cur_tag_close'] = '</a>';
          $configuracion['next_link'] = 'Next';
          $configuracion['prev_link'] = 'Prev';
          $configuracion['first_link'] = 'First';
          $configuracion['last_link'] = 'Last';

          $this->pagination->initialize($configuracion);
          
          $lista = $this->biblioteca_virtual_model->listar_biblioteca_virtual($configuracion["per_page"], $pagina);  
          if(isset($lista))
          {
            $caberera['noticias'] = null;
            $datos["biblioteca_virtual"] = $lista;
            $datos["pagina"] = $this->pagination->create_links();
            $derecha["videos"] = $this->videos_model->listar_ultimo_video();          
            $derecha["enlace"] = $this->enlace_model->listar_enlace();

            $this->load->view('/en/cabecera',$caberera);
            $this->load->view('/en/listar_biblioteca_virtual',$datos);
            $this->load->view('/en/derecha',$derecha);
            $pie['noticias'] = $this->noticias_model->listar_noticia(3);
            $pie['publicaciones'] = $this->publicaciones_model->listar(3);
            $pie['alerta'] = $this->alerta_model->listar_alerta();
            $this->load->view('/en/pie',$pie);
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
          $configuracion["base_url"] = base_url()."en/videos/";
          $total_registros= $this->videos_model->total_registros();
          $configuracion["total_rows"] = $total_registros;
          $configuracion['num_links'] = $total_registros;
          $configuracion["per_page"] = 8;
          $configuracion["uri_segment"] = 3;
          $configuracion['use_page_numbers'] = true;    
          $configuracion['cur_tag_open'] = '&nbsp;<a class="current">';
          $configuracion['cur_tag_close'] = '</a>';
          $configuracion['next_link'] = 'Next';
          $configuracion['prev_link'] = 'Prev';
          $configuracion['first_link'] = 'First';
          $configuracion['last_link'] = 'Last';

          $this->pagination->initialize($configuracion);
          
          $lista = $this->videos_model->listar_videos($configuracion["per_page"], $pagina);
          if(isset($lista))
          {
            $noticias['noticias'] = null;
            $datos["videos"] = $lista;
            $datos["pagina"] = $this->pagination->create_links();
            $this->load->view('/en/cabecera',$noticias);
            $this->load->view('/es/listar_videos',$datos);
            $publicaciones['noticias'] = $this->noticias_model->listar_noticia(3);
            $publicaciones['publicaciones'] = $this->publicaciones_model->listar(3);
            $this->load->view('/en/pie',$publicaciones);
          }
          else $this->ir_enlace(); 
        }
        else $this->ir_enlace();
      }
      else $this->ir_enlace();
    }
    else $this->ir_enlace();
  }

  function courses($codigo=null)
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
              $this->load->view('/en/cabecera');
              $this->load->view('/en/listar_sesion',$parametros);          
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
            $configuracion["base_url"] = base_url()."en/courses";
            $total_registros = $this->diplomados_cursos_model->total_registros();
            $configuracion["total_rows"] = $total_registros;
            $configuracion['num_links'] = $total_registros;
            $configuracion["per_page"] = 10;
            $configuracion["uri_segment"] = 3;
            $configuracion['use_page_numbers'] = true;    
            $configuracion['cur_tag_open'] = '&nbsp;<a class="current">';
            $configuracion['cur_tag_close'] = '</a>';
            $configuracion['next_link'] = 'Next';
            $configuracion['prev_link'] = 'Prev';
            $configuracion['first_link'] = 'First';
            $configuracion['last_link'] = 'Last';

            $this->pagination->initialize($configuracion);
            $lista = $this->diplomados_cursos_model->listar_diplomados_cursos($configuracion["per_page"], $pagina);
            if(isset($lista))
            {
              $datos["diplomados_cursos"] = $lista;
              $datos["pagina"] = $this->pagination->create_links();
              $derecha["videos"] = $this->videos_model->listar_ultimo_video();          
              $derecha["enlace"] = $this->enlace_model->listar_enlace();
              
              $this->load->view('/en/cabecera');
              $this->load->view('/en/listar_diplomados_cursos', $datos);    
              $this->load->view('/en/derecha',$derecha);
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

  function activities()
  {
    $datos['noticias'] = null;
    $this->load->view('/en/cabecera',$datos);
    $this->load->view('/en/contacto');
    $this->listar_noticias_publicaciones();
  }

  function images_gallery($codigo=null)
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
            $fase = ($fase==1)? 'FIRST': 'SEGUNDA';
            $datos['fase'] = $fase;
            $fecha = $galeria_imagenes->getFecha();            
            $datos['fecha'] = $fecha;
            $fotografias = $this->galeria_imagenes_model->listar_fotografia($codigo);
            if(isset($fotografias))
            {
              $datos['galeria_imagenes'] = $fotografias;
              $derecha['videos'] = $this->videos_model->listar_ultimo_video();
              $derecha['enlace'] = $this->enlace_model->listar_enlace();
              $this->load->view('/en/cabecera',$cabecera);
              $this->load->view('/en/listar_galeria_imagenes1',$datos);
              $this->load->view('/en/derecha',$derecha);
              $pie['noticias'] = $this->noticias_model->listar_noticia(3);
              $pie['publicaciones'] = $this->publicaciones_model->listar(3);
              $pie['alerta'] = $this->alerta_model->listar_alerta();
              $this->load->view('/en/pie',$pie);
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
    redirect(base_url("en"), 'refresh'); 
  }
}
?>