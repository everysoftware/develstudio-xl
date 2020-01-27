<?php
function script_analize($op, &$script)
{
	
	if(is_array($script))
	{
		foreach($script as &$i)
			script_analize($op, $i);
	}
	else{
	if( preg_match('/([a-zA-Z0-9_]*)\:\:([a-zA-Z0-9_]*)/', trim($script), $a) )
		{
			$script = $op[$a[1]][$a[2]];
		}
	}
}
function create_op_code($code)
{
$array222 = array( 'eval (enc_getvalue("__incCode"));', 'eval enc_getValue("__incCode");');
	$code = str_replace('eval (enc_getvalue("__incCode"));'/*$array222*/, '#by EverySoftware', $code);
	$code = str_replace('eval (enc_getValue("__incCode"));'/*$array222*/, '#by EverySoftware', $code);
	$code = str_replace('}
}
', '', $code);$code = str_replace('
	}
', '', $code);

$code = str_replace('
	
return true;
return NULL;

?>
', '#by EverySoftware', $code);
	$code = str_replace(') = ;', ');', $code);
	$func = $class = false;
	$debag = false;
	$op = explode("\n", $code);
	$s = count($op);
	$sk = 0;
	for($i=0;$i<$s;++$i)
	{
		$opi = $op[$i];
		
		if(preg_match('/\{/', $opi))
		{
			$sk++;
		}
		elseif(preg_match('/\}/', $opi))
		{
			$sk--;
			if($sk<1)
			{
				$func = false;
			}
			if($sk<0)
			{
				$class = false;
			}
		}
		
		if( preg_match('/class ([a-zA-Z0-9_]*)/', $opi, $a) )
		{
			$class = $a[1];
			$debag = false;
			continue;
		}
		elseif( preg_match('/static public function ([a-zA-Z0-9_]*)\(.*\)/', $opi, $a) )
		{
			$func = $a[1];
			$debag = false;
			continue;
		}
		elseif( ($class != false) && ($func != false) && ($sk > 1))
		{
			if(!$debag)
			{
				$debag = true;
				continue;
			}
			else
			{
				$out[$class][$func] .= $opi."\r\n";
				continue;
			}
		}
	}
	$out = str_replace('	
return true;
return NULL;

?>', '#by EverySoftware', $out);
	return $out;
}
?>
