<?php

/*
        requester.php
        v1.0
		 
		created #by KRypt0n_
		 - vk.com/technomindlp
		 - vk.com/hphp_convertation
		 
		Copyright:
			This project belongs to Podvirnyy Nikita and is subject to copyright. With any modification of the source code, you agree to the following rule:
			You have to specify the authorship and the name of the project in any case, whether copying part of the source code or changing the algorithm of the work.
			For any questions, please contact here: vk.com/technomindlp (Podvirny Nikita)
 */

class eCURL{
	function get_request( $url, $params ){
		/*
			get resources from $_GET
			faster, not safety
		*/
		foreach ($params as $id => $value) {
			$id    = urlencode($id);
			$value = urlencode($value);
			$pars .= $id."=".$value."&";
		}
		$pars = substr($pars,0,strlen($pars)-1);

		if( $curl = curl_init() ) {
			curl_setopt($curl, CURLOPT_URL, $url."?".$pars);
			curl_setopt($curl, CURLOPT_RETURNTRANSFER,true);

			$out = curl_exec($curl);
			if ($out === FALSE)
			    return curl_error($curl);
			else return true;

			curl_close($curl);
		} else return false;
	}

	function post_request( $url, $params ){
		/*
			get resources from $_POST
			slower, safety
		*/
		if( $ch = curl_init() ){
			curl_setopt($ch, CURLOPT_URL,$url);
			curl_setopt($ch, CURLOPT_POST, 1);
			curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

			$out = curl_exec($ch);
			if ($out === FALSE)
			    return curl_error($ch);
			else return true;

			curl_close ($ch);
		} else return false;
	}
}

 ?>