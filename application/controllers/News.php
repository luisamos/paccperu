<?php defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.');
/**
*	Controlador: Noticias (Ingles)
*	@author Luis Amos
*	Fecha de creación: 28-06-2016
*	Fecha de modificación: 25-07-2016
*/
class News extends CI_Controller 
{
	function __construct()
	{
		parent::__construct();
    $this->load->model('noticias_model');
    $this->load->model('publicaciones_model');
    $this->load->model('videos_model');
    $this->load->model('enlace_model');
	}

  function index()
  {
    $codigo = $this->security->sanitize_filename($this->input->get('wn'), true);
    if(isset($codigo))
    {
      if($this->security->xss_clean($codigo, true)) 
      {
        $codigo = $this->security->xss_clean($codigo);
        if(is_numeric($codigo))
        {
          $noticias['noticias'] = $this->noticias_model->buscar($codigo);;
          $derecha['videos'] = $this->videos_model->listar_ultimo_video();
          $derecha['enlace'] = $this->enlace_model->listar_enlace();
          $this->load->view('/en/cabecera',$noticias);
          $this->load->view('/en/listar_noticias2',$noticias);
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

  private function ir_enlace()
  {
    redirect(base_url('en/news'), 'refresh'); 
  }
}?>