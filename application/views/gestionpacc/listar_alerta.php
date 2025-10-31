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
			$l[] = array('titulo' => $titulo,'url_caratula' => $url_caratula,'url' => $url,'idioma' => $idioma,'activo' => $activo);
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
			$url = $i->getUrl();
			$activo = $i->getActivo();
			$l[] = array('j'=> $j,'codigo' => $codigo,'titulo' => $titulo, 'url_caratula' => $url_caratula,'url' => $url,'activo' => $activo);
		}		
	}
	header('Content-type: application/json');
	echo json_encode($l,true);
?>