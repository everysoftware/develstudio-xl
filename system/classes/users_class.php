<?PHP
	class Users
	{
		public function db_connect ( $db_host, $db_user, $db_password, $db_name )
		{
			mysql_connect ( $db_host, $db_user, $db_password ) or die ( mysql_error ( ) );;
			mysql_select_db ( $db_name ) or die ( mysql_error ( ) );
		}
		function db_add ( $login, $password )
		{
			if ( empty ( $login ) || empty ( $password ) )
			{
				echo 'Invalid username or password';
			} else {
			if(!preg_match("/^[a-zA-Z0-9]+$/",$login))
			{
				echo 'Bad login';
			} else {
			if(!preg_match("/^[a-zA-Z0-9]+$/",$password))
			{
				echo 'Bad password';
			} else {
			$Login_log = @mysql_query ( "SELECT * FROM `users` WHERE `login`= '".$login."'" );
			if ( mysql_num_rows ( $Login_log ) > 0)
			{
				echo 'The server is busy or busy this login';
			} else {
			if ( strlen ( $login ) > 3 and strlen ( $login ) < 15 or strlen ( $password ) > 3 and strlen(  $password ) < 15 )
			{
				$password = md5 ( $password );
				mysql_query ( "INSERT INTO `users` SET `login`='" . $login . "', `password`='" . $password . "';");
				echo 'You have successfully registered';
			} else {
				echo 'Login or password should consist of more than 4 characters.';
			}}}}}
		}
		function db_auth ( $login, $password )
		{
			if ( isset ( $login ) && isset ( $password ) )
			{
				$row = mysql_fetch_array ( mysql_query ( "SELECT * FROM users WHERE `login`='" . $login . "'" ) );
				
				if ( md5 ( $password ) == $row [ 'password' ] )
					return true;
				else
					return false;
			}
		}
		function db_info ( $login, $password, $get )
		{
			$row = mysql_fetch_array ( mysql_query ( "SELECT * FROM users WHERE `login`='" . $login . "'" ) );
			
			$get = str_replace ( ' ', '', $get );
			if ( $row [ 'password' ] == md5 ( $password ) )
			{
				if ( ( strpos ( $get, ',' ) ) === false )
				{
					return $row [ $get ];
				} else {
					$obuff = explode ( ',', $get );
					$buffer = array ();
					for ( $num = 0; $num < count ( $obuff ); $num++ )
					{
						array_push ( $buffer, $row [ $obuff [ $num ] ] );
					}
					return $buffer;
				}
			} else {
				return false;
			}
		}
	}
?>