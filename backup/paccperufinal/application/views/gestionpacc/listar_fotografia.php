<?php defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.');
	$l = array();
	if ($buscar)
	{
		if($lista != null)
		{						
			$url_caratula = $lista->getUrlCaratula();
			$fecha = $lista->getFecha();
			$l[] = array('url_caratula' => $url_caratula,'fecha' => $fecha);
		}
	}
	else
	{
		$j=0;
		foreach ($lista as $i)
		{			            	
			$j = $j+1;
			$codigo = $i->getCodigo();
			$url_caratula = $i->getUrlCaratula();			
			$fecha = $i->getFecha();
			$l[] = array('j'=> $j,'codigo' => $codigo,'url_caratula' => $url_caratula, 'fecha' => $fecha);
		}		
	}
	header('Content-type: application/json');
	echo json_encode($l,true);
?>