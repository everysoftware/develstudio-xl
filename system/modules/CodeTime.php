<?php

/*

	CodeTime class
	for calculating time of executing code
	in seconds/milliseconds
	
	by MrCloudCraft
	
*/

class CodeTime
{
	public static $precision = 3;
	
	// получает время выполнения кода
	public static function executeTime ($func, $units = 's')
	{
		$startTime = microtime(true); // получаем текущее время в секундах
			
		if (is_callable($func))
			call_user_func($func);
		elseif (is_string($func))
			eval($func);
		
		$endTime = microtime (true);
		
		$result = ($endTime - $startTime);
		$units = strtolower($units); // fix bug
		
		switch ($units)
		{
			case 'ms': $result = ($result * 1000) . ' ' . $units . '.'; break; // миллисекунды
			case null: break; // без единиц измерения (сек.)
			default: $result .= ' ' . $units . '.'; break; // секунды
		}
		
		$result = self::str_replace_assoc($result, array('E' => '', '-' => ''));
		
		if (self::$precision !== -1)
			$result = round($result, self::$precision);
		
		return $result;
	}
	
	// сравнивает работу двух или более кодов, самый быстрый код будет на последнем месте.
	public static function compare ($func1, $func2)
	{
		$args = func_get_args();
		$result = array();

		foreach ($args as $i => $func)
			$result[$i] = self::executeTime($func, null);
		
		asort($result);
		return $result;
	}
	
	private static function microtime_float()
	{
		list($usec, $sec) = explode(" ", microtime());
		return ((float)$usec + (float)$sec);
	}
	
	private static function str_replace_assoc ($subject, $replacements)
	{
		return str_replace(array_keys($replacements), array_values($replacements), $subject);
	}
}


?>