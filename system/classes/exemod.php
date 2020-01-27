<?php
class Xoren
{
static function exemod_start($file)
{
	if(!file_exists($file)) return;
	$GLOBALS['exemod']['file'] = $file;
	return 1;
}

static function exemod_finish()
{
	unset($GLOBALS['exemod']);
	return 1;
}

static function exemod_addstr($res, $str)
{
	if(!$GLOBALS['exemod']['file'] || !$res) return;
	$res = strtoupper($res);
	$str = gzcompress(base64_encode($str),6);
	$GLOBALS['exemod']['add'] = $GLOBALS['exemod']['add'] . "SO!#" . $res . chr(182) . $str . "EO!#" . $res;
	return 1;
}

static function exemod_extractstr($res)
{
	if(!$GLOBALS['exemod']['file'] || !$res) return;
	$res = strtoupper($res);
	$fh = fopen($GLOBALS['exemod']['file'], 'r');
	$data = fread($fh, filesize($GLOBALS['exemod']['file']));
	fclose($fh);
	if(!$data) return;
	if(strpos($data, "SO!#" . $res . chr(182)) > 0)
	{
		$d = strpos($data, "SO!#" . $res . chr(182)) + strlen("SO!#" . $res . chr(182));
		$e = strpos($data, "EO!#" . $res);
		return substr($data, $d, $e - $d);
	}
	return;
}

static function exemod_saveexe($new)
{
	if(!file_exists($GLOBALS['exemod']['file'])) return;
	if(file_exists($new))
	{
		if(!is_writable($new)) return;
		else unlink($new);
	}
	copy($GLOBALS['exemod']['file'], $new);
	$fh = fopen($new, "a+");
	fwrite($fh, $GLOBALS['exemod']['add']);
	fclose($fh);
	return 1;
}
}
?>