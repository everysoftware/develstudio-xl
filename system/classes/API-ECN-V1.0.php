<?php

/*
	Enfesto Community Network: API v1.0 from ENGINE v1.0
	Created #by KRpt0n_

	vk.com/hphp_convertation
	vk.com/technomindlp

	Do not copy and edit. All rights reserved.

	tip: use php_osinfo.dll
*/

class ecnapi
{
	function doCreateUserID()
	{
		return crc32( osinfo_winver() . osinfo_dosver() . osinfo_dotnet() . osinfo_computername() . osinfo_username() . osinfo_syslang() );
	}

	function doCheckServer( $server )
	{
		if( file_get_contents( $server . '/ecn/503.txt' ) == "1" )
			return false;
		else
			return true;
	}

	function doCheckUser( $server, $userid )
	{
		if( file_get_contents( $server . '/ecn/' . $userid ."_lvl.txt" ) && file_get_contents( $server . '/ecn/' . $userid ."_nn.txt" ) )
			return true;
		else
			return false;
	}

	function doGetUserInfo( $server, $userid )
	{
		if( self::doCheckServer( $server ) == false || self::doCheckUser( $server, $userid ) == false )
			return false;
		else
		{
			$res = array( "userNickname" => file_get_contents( $server . '/ecn/' . $userid ."_nn.txt" ), "userLvl" => file_get_contents( $server . '/ecn/' . $userid ."_lvl.txt" ) );
			$res = serialize($res);
			return $res;
		}
	}

	function doRegisterUser( $server, $userid, $usernickname )
	{
		if( self::doCheckServer( $server ) == false || self::doCheckUser( $server, $userid ) == false )
			return false;
		else
		{
			file_get_contents( $server . '/ecn/register.php?nn='. $usernickname . '&id=' . $userid . '&action=register&data=1&request=API:1.0' );
			return true;
		}
	}
}

?>