<?php defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.');
	$l = array();
	if ($buscar)
	{
		if($lista != null)
		{
			$titulo = $lista->getTitulo();
			$descripcion = $lista->getDescripcion();
			$url_caratula = $lista->getUrlCaratula();
			$modulo = $lista->getModulo();
			$tipo = $lista->getTipo();
			$idioma = $lista->getIdioma();
			$fecha = $lista->getFecha();
			$l[] = array('titulo' => $titulo,'descripcion' => $descripcion,'url_caratula' => $url_caratula,'modulo' => $modulo,'tipo' => $tipo,'idioma' => $idioma,'fecha' => $fecha);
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
			$modulo = $i->getModulo();
			$tipo = $i->getTipo();
			$idioma = $i->getIdioma();
			$fecha = $i->getFecha();
			$l[] = array('j'=> $j,'codigo' => $codigo,'titulo' => $titulo,'modulo' => $modulo,'tipo' => $tipo, 'idioma' => $idioma,'fecha' => $fecha);
		}		
	}
	header('Content-type: application/json');
	echo json_encode($l,true);
?>