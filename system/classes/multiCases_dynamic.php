<?php

// Author: KRypt0n_ (vk.com/technomindlp || vk.com/hphp_convertation)

function getMulticases ($text)
{
	$length = strlen ($text);
	
	for ($i = 0; $i < $length; $i++)
		if ($i == 0)
		{
			$list[$i][] = strtolower ($text[$i]);
			$list[$i][] = strtoupper ($text[$i]);
  		}
  		
  		else foreach ($list[$i-1] as $id => $line)
		{
			$list[$i][] = $line. strtolower ($text[$i]);
			$list[$i][] = $line. strtoupper ($text[$i]);
  		}
  		
   return array_unique (end ($list));
}

?>
