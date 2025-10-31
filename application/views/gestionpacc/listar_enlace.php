<?php defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.');
	$l = array();
	if ($buscar)
	{
		if($lista != null)
		{
			$titulo = $lista->getTitulo();			
			$url_caratula = $lista->getUrlCaratula();
			$url = $lista->getUrl();
			$idioma =$lista->getIdioma();
			$activo = $lista->getActivo();
			$fecha = $lista->getFecha();
			$l[] = array('titulo' => $titulo,'url_caratula' => $url_caratula,'url' => $url,'idioma' => $idioma,'activo' => $activo,'fecha' => $fecha);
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
			$activo = $i->getActivo();
			$fecha = $i->getFecha();
			$l[] = array('j'=> $j,'codigo' => $codigo,'titulo' => $titulo, 'url_caratula' => $url_caratula,'activo' => $activo,'fecha' => $fecha);
		}		
	}
	header('Content-type: application/json');
	echo json_encode($l,true);
?>