<?php
/*
	Component TServer
	ver 1.0 by ARMEN PRODUCTIONS
	Upgrade by @magic.breeze
*/

class TServer extends __TNoVisual
{
	public $class_name_ex = __CLASS__;
	public $alternate; # Альтарнативная ссылка

	public function Check ($url)
	{
		$get = @get_headers ($url);
		
		return preg_match("/200/i", $get[0]); 
	}
	
	public function Get ($url)
	{
		return file_get_contents($url);
	}
	
	public function Put ($url, $data, $continue = false)
	{
		$arr  = explode(" | ", $data);
		$arr  = join("&", $arr);
		
		$arr  = str_replace (array(
			"->",
			"-> ",
			" ->",
			" = ",
			" =",
			"= ",
			"="
		), "=", $arr);
		
		$post = "$url?$arr";

		if ($continue)
			file_get_contents($post);

		return ($post);
	}
	
	public function Alternate ($fx, $url)
	{
		if (!empty($this->alternate))
			$url = $this->alternate;
		
		$fx   = base64_encode(base64_encode(base64_encode($fx)));
		$post = "$url?set=$fx";
		
		file_get_contents ($post);
		return $post;
	}
}

?>