<?php

// Author: KRypt0n_ (vk.com/technomindlp || vk.com/hphp_convertation)

function getUnusedChar ($string, $beginChar = 'a')
{
	for ($i = 0; $i < 26; $i++)
	{
		$char = chr (ord ($beginChar) + $i);
		
		if (strpos ($string, $char) === false)
			return $char;
	}
	
	if ($beginChar == 'a')
		return getUnusedChar ($string, 'A');
		
 	else return false;
}

?>