<?php defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.');
	$l = array();
	if ($buscar)
	{
		if($lista != null)
		{
			$titulo = $lista->getTitulo();			
			$url_caratula = $lista->getUrlCaratula();
			$url_pdf = $lista->getUrlPdf();
			$modulo = $lista->getModulo();
			$sesion = $lista->getSesion();
			$l[] = array('titulo' => $titulo,'url_caratula' => $url_caratula,'url_pdf' => $url_pdf,'modulo' => $modulo,'sesion' => $sesion);
		}
	}
	else
	{
		$j=0;
		foreach ($lista as $i)
		{			            	
			$j = $j+1;
			$codigo = $i->getCodigo();
			$titulo = $i->getTitulo();
			$url_caratula = $i->getUrlCaratula();			
			$modulo = $i->getModulo();			
			$sesion = $i->getSesion();
			$l[] = array('j'=> $j,'codigo' => $codigo,'titulo' => $titulo,'url_caratula' => $url_caratula, 'modulo' => $modulo,'sesion' => $sesion);
		}		
	}
	header('Content-type: application/json');
	echo json_encode($l,true);
?>