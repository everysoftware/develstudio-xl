<?php

/* 
	Набор полезных функций: RunLink, gui_form, write_phb, teval, md5_dir, is_empty, iconvArray, inputBox

	by MrCloudCraft
*/

// InputBox 
// Автор: Няшик
function inputBox ($message, $caption, $text = '')
{
	static $VBScript;
	
	if(empty ($VBScript)) 
	{
		$VBScript = new COM("MSScriptControl.ScriptControl");
		$VBScript->Language = "VBScript";
	}
	
	return $VBScript->eval(" InputBox(\"$message\",\"$caption\",\"$text\") ");
}

function RunLink ($link, $wait = false)
{
	run('http://' . str_ireplace(array('http://', 'https://'), '', $link), $wait);
}

// находит конечного родителя компонента (его форму)
function gui_form ($object)
{
	while (is_object($object))
		$object = $object->parent;
	
	return $object;
}

// вычисляет MD5-хэш директории
function md5_dir ($dir)
{
	if (!is_dir ($dir)) 
		return false;
	
	$files = array_slice (scandir($dir), 2);
	if (empty($files)) 
		return;
	
	$md5s = array();
	
	foreach ($files as $i => $x_file)
	{
		$file = $dir . '/' . $file;
		
		if(is_readable ($file))
			$md5s[] = is_file($file) ? md5_file($file) : md5_dir($file);
	}
	
	if (!empty ($md5s))
		return md5(join('', $md5s));
	
	return false;
}

// обрабатывает php файл BCompiler'om
function write_phb ($file, $ofile = false)
{
	if (!$ofile)
		$ofile = dirname ($file) . '/' . basenameNoExt($file) . '.phb';

	$fh = fopen ($ofile, 'w');
	bcompiler_write_header ($fh);
	bcompiler_write_file ($fh, $file);
	bcompiler_write_footer ($fh);
	fclose($fh);
}

// улучшенный мультиаргументый вариант clipboard_setText
function cst ($val)
{
	if ( func_num_args() > 1 )
		$val = print_r(func_get_args(), true);
	else {
		if(is_array($val)) 
			$val = print_r($val, true);
	}
	
	clipboard_setText ($val);
}

// выполняет код в потоке
/* function teval ($code)
{
	$th = gui_threadCreate();
	event_set($th, 'onExecute', function ($self) use ($code)
	{
		eval($code);
	});

	gui_threadResume($th); 
} */

// создаёт диалог открытия и возвращает путь к выбранному файлу
function returnFile ($ext = false)
{
	static $dlg;
	
	if (!isset ($dlg))
	{
		$dlg = new TOpenDialog;
		$dlg->options = 'ofFileMustExist,ofNoValidate,ofPathMustExist';
		$dlg->defaultExt = $ext;
	}

	if (is_string($ext)) 
		$dlg->filter = (($ext == 'exe') ? 'Executable' : strtoupper($ext)) . ' files (*.'.$ext.')|*.'.$ext;
	
	if ($dlg->execute())
	{
		return is_readable($dlg->fileName) ? $dlg->fileName : false;
	} 
	else {
		return false;
	}
}

// создаёт диалог открытия и возвращает массив с путями к выбранным файлам
function returnFiles ($ext = false)
{
	static $dlg;
	
	if (!isset ($dlg))
	{
		$dlg = new TOpenDialog;
		$dlg->options = 'ofFileMustExist,ofNoValidate,ofPathMustExist';
		$dlg->multiSelect = true;
		$dlg->defaultExt = $ext;
	}

	if (is_string($ext)) 
		$dlg->filter = (($ext == 'exe') ? 'Executable' : strtoupper($ext)) . ' files (*.'.$ext.')|*.'.$ext;
	
	if ($dlg->execute())
	{
		return $dlg->files;
	}
	else {
		return false;
	}
}

// возвращает TRUE, если в папке нет файлов и подпапок
function is_empty ($dir)
{
	return !(bool) count(glob($dir.'/*.*'));
}

// изменяет кодировку массива, объекта или строку
function iconvArray ($subject, $from = 'Windows-1251', $to = 'UTF-8')
{
	if (is_array($subject) || is_object($subject))
	{
		foreach ($subject as &$val)
			$val = iconvArray($val);
			
		return $subject;
		
	} 
	else {
		return iconv($from, $to, $subject);
	}
	
}

?>