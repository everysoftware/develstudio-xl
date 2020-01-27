<?php

// VK_NUMLOCK, VK_CAPITAL, VK_SCROLL
// LedKeyEnebled(VK_NUMLOCK, true)
// LedKeyEnebled(VK_NUMLOCK, false)
// LedKeyEnebled(VK_NUMLOCK, ! IsPress(VK_NUMLOCK))

function IsPress ($Key)
{
	return get_key_state($Key) <> 0;
}

function LedKeyEnebled ($Key, $Enebled) 
{
	static $WshShell, $ListKey;
	
	if(empty($WshShell))
	{
		$WshShell = new COM("WScript.Shell");
		$ListKey [VK_NUMLOCK] = '{NUMLOCK}';
		$ListKey [VK_CAPITAL] = '{CAPSLOCK}';
		$ListKey [VK_SCROLL] = '{SCROLLLOCK}';
	}
	
	$IsPress = IsPress($Key);
	if (($Enebled and !$IsPress) or ($IsPress and !$Enebled))
		$WshShell->SendKeys($ListKey[$Key]);
}

?>