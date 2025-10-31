<?php defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.');
	$l = array();
	if ($buscar)
	{
		if($lista != null)
		{
			$titulo = $lista->getTitulo();
			$url = $lista->getUrl();			
			$fecha = $lista->getFecha();
			$idioma = $lista->getIdioma();
			$l[] = array('titulo' => $titulo,'url' => $url,'fecha' => $fecha,'idioma' => $idioma);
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
			$url = $i->getUrl();		
			$fecha = $i->getFecha();
			$idioma = $i->getIdioma();
			
			$l[] = array('j'=> $j,'codigo' => $codigo,'titulo' => $titulo,'url' => $url,'fecha' => $fecha, 'idioma' => $idioma);
		}		
	}
	header('Content-type: application/json');
	echo json_encode($l,true);
?>