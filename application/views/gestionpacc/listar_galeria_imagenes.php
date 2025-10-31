<?php defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.');
	$l = array();
	if ($buscar)
	{
		if($lista != null)
		{
			$titulo = $lista->getTitulo();
			$url_caratula = $lista->getUrlCaratula();
			$fase = $lista->getFase();			
			$idioma = $lista->getIdioma();	
			$fecha = $lista->getFecha();			
			$l[] = array('titulo' => $titulo,'url_caratula' => $url_caratula,'fase' => $fase,'idioma' => $idioma,'fecha' => $fecha);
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
			$fase = $i->getFase();		
			$fecha = $i->getFecha();			
			
			$l[] = array('j'=> $j,'codigo' => $codigo,'titulo' => $titulo,'url_caratula' => $url_caratula, 'fase' => $fase,'fecha' => $fecha);
		}		
	}
	header('Content-type: application/json');
	echo json_encode($l,true);
?>