<?

/*
	by MrCloudCraft
*/

class Downloader {
	
	static function start ( $url, $path )
	{
		if( !extension_loaded('curl') )
			return trigger_error('Подключите php_curl в Настройках проекта!');

			file_delete($path);
		
		$url = str_replace('https://', 'http://', $url);
		if( stripos($url, 'http://') === false )
			return trigger_error('Ссылка должна быть вида http:// !');
		
		$path = trim($path);
		
		$fp = @fopen($path, 'w');

		$ch = curl_init($url);
		curl_setopt($ch, CURLOPT_FILE, $fp);
		$data = curl_exec($ch);
		curl_close($ch);

		fclose($fp);
		
		return (file_exists($path) && filesize($path) < 0);
	}
	
}