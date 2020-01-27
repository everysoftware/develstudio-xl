<?php

function checkInternet () 
{
	$host = 'yandex.ru';
	$obj = new COM ('winmgmts://localhost/root/CIMV2');
	$res = $obj->ExecQuery('SELECT * FROM Win32_PingStatus WHERE Address = "'.$host.'"');
	
	foreach ($res as $ping)
		return ($ping->statusCode === 0) ? true : false;
}

?>