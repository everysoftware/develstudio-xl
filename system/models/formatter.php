<?

/*

	PHP Code Formater 
	(by Xset)
	
	Recode by Lonadels & MrCloudCraft
	v1.2 (phpFormatter.com)

*/

class Formatter
{
	function checkInternet()
	{
		$host = 'google.ru';
		$obj = new COM ('winmgmts://localhost/root/CIMV2');
		$res = $obj->ExecQuery('SELECT * FROM Win32_PingStatus WHERE Address = "'.$host.'"');
		
		foreach ($res as $ping)
		{
				if($ping->statusCode === 0)
					return true;
				else
					return false;
				
		}
	}
	
	function format ($code = null)
	{
		if( !self::checkInternet() )
		{
			MessageBox(t("No internet connection."),t("Formating code"),MB_OK+MB_ICONWARNING);
			return;
		}
		
		$paramsArray = array(
			'spaces_around_map_operator' => 'on',
			'spaces_around_assignment_operators' => 'on',
			'spaces_around_bitwise_operators' => 'on',
			'spaces_around_relational_operators' => 'on',
			'spaces_around_equality_operators' => 'on',
			'spaces_around_logical_operators' => 'on',
			'spaces_around_math_operators' => 'on',
			'rewrite_short_tag' => 'on',
			'space_after_structures' => 'on',
			'align_assignments' => 'on',
			'indent_case_default' => 'on',
			'indent_number' => '4',
			'first_indent_number' => '0',
			'indent_char' => ' ',
			'indent_char' => '\t',
			//'remove_empty_lines' => 'off',
			'charset' => 'utf-8',
			//'remove_comments' => 'off',
			'indent_number' => '1',
			'indent_style' => 'Allman',
			'code' => iconv("CP1251", "UTF-8", $code)
		);
		
		$vars        = http_build_query($paramsArray);
		$options     = array(
			'http' => array(
				'method' => 'POST',
				'header' => 'Content-type: application/x-www-form-urlencoded',
				'content' => $vars
			)
		);
		
		$context     = stream_context_create($options);
		$result      = file_get_contents('http://phpformatter.com/Output/', false, $context);
		$array       = (array) json_decode($result);
		$toRet       = $array['plainoutput'];
		
		$code = iconv("UTF-8", "CP1251", $toRet);
		
		return $code;
	}
	
}