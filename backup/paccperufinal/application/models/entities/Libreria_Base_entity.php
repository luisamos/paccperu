<?php
defined('BASEPATH') OR exit('No hay acceso a la escritura de este script.');
/**
*	Entidad: Librería base
*	@author Luis Amos
*	Fecha de creación: 12-02-2015
*	Fecha de modificación: 10-04-2015
*/
class Libreria_Base_entity 
{

	protected $RNUM;

	public function __construct(array $options = null) {
		if (is_array($options)) {
			$this->setOptions($options);
		}
	}

	public function __call($method,$args){
		$methodType = substr($method, 0, 3);
		$attribName = '_'.$this->_lcfirst(substr($method, 3));

		if( $methodType == "set" ){
			$this->$attribName =  $args[0];
		}
		if( $methodType == "get" ){
			return $this->$attribName;
		}
	}

	private function _lcfirst($str)
	{
        $str[0] = strtolower($str[0]);
        return $str;
    }

	public function __set($name, $value)
	{
		$this->$name = $value;
	}

	public function setOptions(array $options)
	{
		$methods = get_class_methods($this);
		foreach ($options as $key => $value) {
			$method = 'set' . ucfirst($key);
			if (in_array($method, $methods)) {
				$this->$method($value);
			} else {
				$attr = "_$key";
				$this->$attr=$value;
			}
		}
		return $this;
	}

	public function getAsArray()
	{
		$serial = serialize( $this ) ;
		$serial = preg_replace( '/O:\d+:".+?"/' ,'a' , $serial ) ;
		if( preg_match_all( '/s:\d+:"\\0.+?\\0(.+?)"/' , $serial, $ms, PREG_SET_ORDER )) {
			foreach( $ms as $m ) {
				$serial = str_replace( $m[0], 's:'. strlen( $m[1] ) . ':"'.$m[1] . '"', $serial ) ;
			}
		}
		$array = @unserialize( $serial ) ;
		unset($array['RNUM']);
		return  $array;
	}
}
?>