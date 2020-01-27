<?php

/*

    ------------------------------------------------------------------------------

    MITP | Multifunctional Information Transfer Protocol

    Copyright © 2017.
    Enfesto' Studio Group. All rights reserved.
    Author: Podvirnyy Nikita ( KRypt0n_ )

    ------------------------------------------------------------------------------

    Contacts:
        email: <nik.podvirnyy@mail.ru>
        vk:    http://vk.com/technomindlp

    ------------------------------------------------------------------------------

    Licensed under the Apache License, Version 2.0 (the "License");
    you may not use this file except in compliance with the License.
    You may obtain a copy of the License at

        http://www.apache.org/licenses/LICENSE-2.0

    Unless required by applicable law or agreed to in writing, software
    distributed under the License is distributed on an "AS IS" BASIS,
    WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
    See the License for the specific language governing permissions and
    limitations under the License.

    ------------------------------------------------------------------------------

    Need php_curl.dll for work!

    ------------------------------------------------------------------------------

*/

class MITP
{

    private $connection_type;
    private $encrypt_type;

    # SETTING UP PARAMS

    function __construct( $params = array( "CONNECTION_TYPE" => "RET-CDS", "ENCRYPT_TYPE" => "AES256" ) )
    {

        if( $params["CONNECTION_TYPE"] )
            $this->connection_type = $params["CONNECTION_TYPE"];
        else
            $this->connection_type = "RET-CDS";

        if( $params["ENCRYPT_TYPE"] )
            $this->encrypt_type = $params["ENCRYPT_TYPE"];
        else
            $this->encrypt_type = "AES256";

    }

    # SENDING REQUEST

    function send_request( $params )
    {

        // get connection & encrypt type
        $con_type = strtoupper($this->connection_type);
        $enc_type = strtoupper($this->encrypt_type);

        switch( $con_type )
        {

            // Retranslator - Custom Data Server
            case "RET-CDS":

                $server = $params["host"];                // form: http://example.com/file.php
                $args   = $params["args"];               // array( "name" => "Hello.txt", "data" => "World!" )
                $type   = strtoupper($params["type"]);  // request type, GET or POST
                $tid    = md5($params["transfer_id"]); // transfer identificator
                $key    = md5($params["key"]);        // encode key

                switch( $enc_type )
                {

                    case "AES256":

                        $args = array(
                            "enc_key"     => base64_encode($key),
                            "enc_type"    => base64_encode($enc_type),
                            "transfer_id" => $tid,
                            "params"      => self::AES256_encode(serialize($args),$key) // encode parameters
                        );

                    break;

                    case "EDZB":

                        $args = array(
                            "enc_key"     => base64_encode($key),
                            "enc_type"    => base64_encode($enc_type),
                            "transfer_id" => $tid,
                            "params"      => self::EDZB_encode(serialize($args),$key) // encode parameters
                        );

                    break;

                }

                switch( $type )
                {

                    // CURL GET request
                    case "GET":

                        self::cget_request( $server, array( "args" => $args ) );

                    break;

                    // CURL POST request
                    case "POST":
                    
                        self::cpost_request( $server, array( "args" => $args ) );
                    
                    break;

                }

            break;

            // Local - Directory Transfer Method
            case "LOC-DTM":
            
                $dir  = $params["dir"];                // directory, form: C:\workspace
                $args = $params["args"];              // array( "name" => "Hello.txt", "data" => "World!" )
                $tid  = md5($params["transfer_id"]); // transfer identificator
                $key  = md5($params["key"]);        // encode key
            
                switch( $enc_type )
                {
            
                    case "AES256":
            
                        $args = array(
                            "enc_key"  => base64_encode($key),
                            "params"   => self::AES256_encode(serialize($args),$key) // encode parameters
                        );
            
                    break;
            
                    case "EDZB":
            
                        $args = array(
                            "enc_key"  => base64_encode($key),
                            "params"   => self::EDZB_encode(serialize($args),$key) // encode parameters
                        );
            
                    break;
            
                }

                file_put_contents( $dir."/".$tid.".data", serialize($args) );
            
            break;

            // Peer- to - Peer - Sockets Transfer Method
            case "P2P-STM":
            
                $ip   = $params["ip"];                 // form: 127.0.0.1
                $port = $params["port"];              // form: 25565
                $tid  = md5($params["transfer_id"]); // transfer identificator
                $key  = md5($params["key"]);        // encode key

                self::sockets_doConnect($ip,$port,$tid);
                
                switch( $enc_type )
                {
            
                    case "AES256":
            
                        $args = array(
                            base64_encode($key),
                            self::AES256_encode(serialize($args),$key) // encode parameters
                        );
            
                    break;
            
                    case "EDZB":
            
                        $args = array(
                            base64_encode($key),
                            self::EDZB_encode(serialize($args),$key) // encode parameters
                        );
            
                    break;
            
                }

                self::sockets_doSend(serialize($args));

                self::sockets_doTerminateConnection();
            
            break;
        
        }
        
    }

    # GETTING SETTINGS

    function get_request( $params )
    {

        // get connection & encrypt type
        $con_type = strtoupper($this->connection_type);
        $enc_type = strtoupper($this->encrypt_type);

        switch( $con_type )
        {

            // Retranslator - Custom Data Server
            case "RET-CDS":

                $server = $params["host"];              // form: http://example.com
                $tid    = md5($params["transfer_id"]); // transfer identificator

                // Get data from server
                $data = unserialize( file_get_contents( $server."/".$tid.".data" ) );

                $key = base64_decode($data[0]);

                switch( $enc_type )
                {

                    case "AES256":

                        // Decode data
                        $data = unserialize( self::AES256_decode( $data[1], $key ) );

                    break;

                    case "EDZB":
                    
                        // Decode data
                        $data = unserialize( self::EDZB_decode( $data[1], $key ) );
                    
                    break;

                }

                return $data;

            break;

            // Local - Directory Transfer Method
            case "LOC-DTM":
            
                $dir = $params["dir"];               // directory, form: C:\workspace
                $tid = md5($params["transfer_id"]); // transfer identificator
            
                // Get data from server
                $data = unserialize( file_get_contents( $dir."/".$tid.".data" ) );
                
                $key = base64_decode($data["enc_key"]);
                
                switch( $enc_type )
                {
                
                    case "AES256":
                
                        // Decode data
                        $data = unserialize( self::AES256_decode( $data["params"], $key ) );
                
                    break;
                
                    case "EDZB":
                                    
                        // Decode data
                        $data = unserialize( self::EDZB_decode( $data["params"], $key ) );
                                    
                    break;
                
                }

                file_delete($dir."/".$tid.".data");
                
                return $data;
            
            break;

            // Peer- to - Peer - Sockets Transfer Method
            case "P2P-STM":
            
                $ip   = $params["ip"];                 // form: 127.0.0.1
                $port = $params["port"];              // form: 25565
                $tid  = md5($params["transfer_id"]); // transfer identificator

                self::sockets_doConnect($ip,$port,$tid);
            
                // Get data from server
                $data = unserialize( self::sockets_doRead() );

                $key = base64_decode($data[0]);
                
                switch( $enc_type )
                {
                
                    case "AES256":
                
                        // Decode data
                        $data = unserialize( self::AES256_decode( $data[1], $key ) );
                
                    break;
                
                    case "EDZB":
                                    
                        // Decode data
                        $data = unserialize( self::EDZB_decode( $data[1], $key ) );
                                    
                    break;
                
                }

                self::sockets_doTerminateConnection();
                
                return $data;
            
            break;

        }

    }

    #-----------------------------------------------------------------------#

    #   #-------------------------------#   #
    #   | Enfesto requester | CURL work |   #
    #   #-------------------------------#   #

    private function cget_request( $url, $params ){
		foreach ($params as $id => $value) {
			$id    = urlencode($id);
			$value = urlencode($value);
			$pars .= $id."=".$value."&";
		}
		$pars = substr($pars,0,strlen($pars)-1);

		if( $curl = curl_init() ) {
			curl_setopt($curl, CURLOPT_URL, $url."?".$pars);
			curl_setopt($curl, CURLOPT_RETURNTRANSFER,true);
  			curl_setopt($curl, CURLOPT_HEADER, 1);

			$out = curl_exec($curl);
			if ($out === FALSE)
			    return curl_error($curl);
			else return $out;

			curl_close($curl);
		} else return false;
	}

	private function cpost_request( $url, $params ){
		if( $ch = curl_init() ){
			curl_setopt($ch, CURLOPT_URL,$url);
			curl_setopt($ch, CURLOPT_POST, 1);
			curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

			$out = curl_exec($ch);
			if ($out === FALSE)
			    return curl_error($ch);
			else return $out;

			curl_close ($ch);
		} else return false;
    }

    #-----------------------------------------------------------------------#

    #   #---------#   #
    #   | AES-256 |   #
    #   #---------#   #

    private function AES256_encode( $string, $key ){
        $key      = pack('H*', self::AES256_getHexKey($key));
        $key_size = strlen($key);
        $iv_size  = mcrypt_get_iv_size(MCRYPT_RIJNDAEL_128, MCRYPT_MODE_CBC);
        $iv       = mcrypt_create_iv($iv_size, MCRYPT_RAND);
        $string   = mcrypt_encrypt(MCRYPT_RIJNDAEL_128, $key, $string, MCRYPT_MODE_CBC, $iv);
        $string   = $iv . $string;
        $string   = base64_encode($string);

        return $string;
    }

    function AES256_decode( $string, $key ){
		$key     = pack('H*', self::AES256_getHexKey($key));
		$iv_size = mcrypt_get_iv_size(MCRYPT_RIJNDAEL_128, MCRYPT_MODE_CBC);
		$string  = base64_decode($string);
		$iv_dec  = substr($string, 0, $iv_size);
		$string  = substr($string, $iv_size);
		$string  = mcrypt_decrypt(MCRYPT_RIJNDAEL_128, $key, $string, MCRYPT_MODE_CBC, $iv_dec);
		
		return $string;
	}

    private function AES256_getHexKey( $key, $atChar = "A" ){
        $key = md5($key);
        
        for( $i = 0; $i < strlen($key); $i++ )
            $nkey .= base_convert( ord($key[$i]), 10, 16 );
        
        if( strlen($nkey) > 64 )
            $nkey = substr( $nkey, 0, 64 );
        
        if( strlen($nkey) < 64 ){
            $len = 64-strlen($nkey);
            
            for( $i = 0; $i < $len; $i++ )
                $nkey .= $atChar;
        }
        
        $nkey = strtolower($nkey);
        
        return $nkey;
    }

    #-----------------------------------------------------------------------#

    #   #----------------------------#   #
    #   | Edzero-B Enfesto Encrypter |   #
    #   #----------------------------#   #

    private function EDZB_encode( $text, $key ){
		$res  = self::ecry_encode( $text, $key );
		$text = $res[1];
		
		$chars     = array();
		$encSys    = unserialize( base64_decode( $text ) );
		$encSys	   = $encSys[2];

		for( $i = 0; $i < strlen($text); $i++ )
			$chars[] = ord($text[$i]);

		foreach ($chars as $id => $value)
			$chars[$id] = base_convert($value, 10, $encSys);
			
		$text = implode(' ', $chars);
		$return = $res[0].'  '.$text.'  '.$encSys;
		
		for( $i = 9; $i > 0; $i-- ){
			$ret = gzdeflate( $return, $i );
			if( $ret ){
				$i = 0;
				return $ret;
			}
		}
	}
	
	private function EDZB_decode( $text, $key ){
		$text = gzinflate( $text );
		$res = explode( '  ', $text );
		$key = $res[1];
		$key = explode( ' ', $key );
		
		foreach( $key as $id => $value )
			$keyy .= chr( base_convert( $value, $res[2], 10 ) );
			
		$text = self::ecry_decode( $res[0], $keyy );
		
		return $text;
	}
	
	private function ecry_encode( $text, $key ){
		$origText  = $text;
		repeat:
		$text      = $origText;
		$text      = base64_encode($text);
		$chars     = array();
		$numChars  = array();
		$mxCharNum = 0;
		$mxChar    = "";
		$encSys    = rand(2,16);

		for( $i = 0; $i < strlen($text); $i++ ) $numChars[$text[$i]] = 0;
		for( $i = 0; $i < strlen($text); $i++ ) $numChars[$text[$i]]++;

		foreach ($numChars as $char => $nums){
			if( $nums > $mxCharNum ){
				$mxCharNum = $nums;
				$mxChar    = $char;
			}
		}

		$mxChar = base_convert(ord($mxChar), 10, $encSys);

		$key = crc32($key);
		if( $key < 0 ) $key       *= -1;
		if( $key % 2 !== 0 ) $key .= rand(0,9);

		for( $i = 0; $i < strlen($text); $i++ )
			$chars[] = ord($text[$i]);

		foreach ($chars as $id => $value)
			$chars[$id] = base_convert($value, 10, $encSys);

		$incKey = $key;
		$key = "";
		for( $i = 0; $i < strlen($incKey); $i++ ) $key .= base_convert(ord($incKey[$i]), 10, $encSys)." ";
		$key  = trim($key);

		$key  = array( $mxChar, $key, $encSys );
		$text = implode(' ', $chars);
		$text = str_replace($key[0], $key[1], $text);

		if( self::ecry_decode( $text, base64_encode( serialize( $key ) ) ) == $origText )
			return array( $text, base64_encode( serialize( $key ) ) );
		else
			goto repeat;
	}

	private function ecry_decode( $text, $key ){
		$key   = unserialize( base64_decode( $key ) );
		$text  = str_replace($key[1], $key[0], $text);
		$chars = explode(' ', $text);
		$text  = "";

		foreach ($chars as $id => $value) {
			$chars[$id] = base_convert($value, $key[2], 10);
			$text      .= chr($chars[$id]);
		}

		$text = base64_decode($text);

		return $text;
    }

    #-----------------------------------------------------------------------#

    #   #---------------------------#   #
    #   | Sockets by Enfesto Studio |   #
    #   #---------------------------#   #
    
    private function sockets_doConnect( $ip, $port, $connectID )
	{
		Global $server, $connectID;
		$server = $ip.':'.$port;
	}

	private function sockets_doRead()
	{
		Global $server, $connectID;
        if( $server )
        {
    	   $socket_server = stream_socket_server('tcp://'.$server);
    	   while( $server )
    	   {
        	   $socket = stream_socket_accept( $socket_server, -1);
        	   while( $server )
        	   {
        		  if( $data = fread( $socket, 8192) )
                    {
                	   $arr = unserialize( $data );
                	   return $arr[md5($connectID)];
                    }
                }
        	   fclose( $socket);
    	   }
    	   fclose( $socket_server);
        }
        $tmp = $server;
        self::doTerminateConnection();
        $server = $tmp;
	}

	private function sockets_doSend( $str )
	{
		Global $server, $connectID;
        if( $server )
        {
            $socket_client = stream_socket_client('tcp://'.$server);
            if( !$socket_client )
            {
                fclose( $socket_client);
            }
                else
            {
                fwrite( $socket_client, serialize( array( md5($connectID) => $str ) ) );
            }
            fclose( $socket_client);
        }
	}

    private function sockets_doTerminateConnection()
    {
        Global $server;
        $server = '';
    }

}

?>