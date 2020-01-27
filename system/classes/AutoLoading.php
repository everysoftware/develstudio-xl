<?

/* 
	Класс для работы с Автозагрузкой 
	
	by Magic Breeze
*/

class AutoLoading
{
	public static $reg;
	
	// Добавить файл по пути $path в автозагрузку
	public static function add ($path = null)
	{
		if ($path === null) {
			$path = EXE_NAME;
		} elseif (!is_executable($path)) {
			return trigger_error('File must be executable!', E_USER_ERROR);
		}
		
		if (!isset(self::$reg))
		{
			$reg = new TRegistry;
			self::$reg = $reg;
		} 
		else {
			$reg = self::$reg;
		}
		
		$reg->rootKey(HKEY_CURRENT_USER);
		$reg->OpenKey('Software\Microsoft\Windows\CurrentVersion\Run\\', true); 

		$reg->writeString(md5($path), '1');
		
		$reg->closeKey();
		$reg->free();
		
		unset($reg);
		
	}
	
	// Удалить файл по пути $path в автозагрузку
	public static function delete ($path = null)
	{
		if ($path === null) {
			$path = EXE_NAME;
		} elseif (!is_executable($path)) {
			return trigger_error('File must be executable!', E_USER_ERROR);
		}
		
		if (!isset (self::$reg))
		{
			$reg = new TRegistry;
			self::$reg = $reg;
		} 
		else {
			$reg = self::$reg;
		}
		
		$reg->rootKey(HKEY_CURRENT_USER);
		$reg->OpenKey('Software\Microsoft\Windows\CurrentVersion\Run\\', true);

		$reg->deleteValue(md5($path));
		
		$reg->closeKey();
		$reg->free();
		unset($reg);
	}
}