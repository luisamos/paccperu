<?php defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.');
	$l = array();
	if ($buscar)
	{
		if($lista != null)
		{
			$titulo = $lista->getTitulo();
			$descripcion = $lista->getDescripcion();
			$fecha = $lista->getFecha();
			$tipo = $lista->getTipo();
			$idioma = $lista->getIdioma();			
			$l[] = array('titulo' => $titulo,'descripcion' => $descripcion,'fecha' => $fecha,'tipo' => $tipo,'idioma' => $idioma);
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
			$fecha = $i->getFecha();
			$tipo = $i->getTipo();
			$idioma = $i->getIdioma();
			$l[] = array('j'=> $j,'codigo' => $codigo,'titulo' => $titulo,'fecha' => $fecha,'tipo' => $tipo,'idioma' => $idioma);
		}		
	}
	header('Content-type: application/json');
	echo json_encode($l,true);
?>