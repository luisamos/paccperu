<?php defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.');
	$l = array();
	if ($buscar)
	{
		if($lista != null)
		{
			$titulo = $lista->getTitulo();
			$autor = $lista->getAutor();
			$descripcion = $lista->getDescripcion();
			$url_caratula = $lista->getUrlCaratula();
			$url_pdf = $lista->getUrlPdf();
			$fecha_edicion = $lista->getFechaEdicion();
			$tipo = $lista->getTipo();
			$idioma = $lista->getIdioma();			
			$l[] = array('titulo' => $titulo,'autor' => $autor,'descripcion' => $descripcion,'fecha_edicion' => $fecha_edicion,'url_caratula' => $url_caratula,'url_pdf' => $url_pdf,'tipo' => $tipo,'idioma' => $idioma);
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
			$autor = $i->getAutor();			
			$fecha_edicion = $i->getFechaEdicion();
			$tipo = $i->getTipo();
			$idioma = $i->getIdioma();
			$l[] = array('j'=> $j,'codigo' => $codigo,'titulo' => $titulo,'autor' => $autor,'fecha_edicion' => $fecha_edicion,'tipo' => $tipo,'idioma' => $idioma);
		}		
	}
	header('Content-type: application/json');
	echo json_encode($l,true);
?>