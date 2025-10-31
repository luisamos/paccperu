<?php defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.');
	$l = array();
	if ($buscar)
	{
		if($lista != null)
		{
			$nombres_apellidos = $lista->getNombres_Apellidos();
			$correo_electronico = $lista->getCorreo_Electronico();
			$contraseña = $lista->getContraseña();
			$activo = $lista->getActivo();
			$fecha = $lista->getFecha();
			$l[] = array('nombres_apellidos' => $nombres_apellidos,'correo_electronico' => $correo_electronico,'contraseña' => $contraseña,'activo' => $activo, 'fecha' => $fecha);
		}
	}
	else
	{
		$j=0;
		foreach ($lista as $i)
		{			            	
			$j = $j+1;
			$codigo = $i->getCodigo();
			$nombres_apellidos = $i->getNombres_Apellidos();
			$correo_electronico = $i->getCorreo_Electronico();
			$activo = $i->getActivo();
			$fecha = $i->getFecha();
			$l[] = array('j'=> $j,'codigo' => $codigo,'nombres_apellidos' => $nombres_apellidos,'correo_electronico' => $correo_electronico,'activo' => $activo, 'fecha' => $fecha);
		}		
	}
	header('Content-type: application/json');
	echo json_encode($l,true);
?>