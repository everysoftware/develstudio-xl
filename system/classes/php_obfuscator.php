<?php

// Function for compressing

function compress_php_src($src) {
    // Whitespaces left and right from this signs can be ignored
    static $IW = array(
        T_CONCAT_EQUAL,             // .=
        T_DOUBLE_ARROW,             // =>
        T_BOOLEAN_AND,              // &&
        T_BOOLEAN_OR,               // ||
        T_IS_EQUAL,                 // ==
        T_IS_NOT_EQUAL,             // != or <>
        T_IS_SMALLER_OR_EQUAL,      // <=
        T_IS_GREATER_OR_EQUAL,      // >=
        T_INC,                      // ++
        T_DEC,                      // --
        T_PLUS_EQUAL,               // +=
        T_MINUS_EQUAL,              // -=
        T_MUL_EQUAL,                // *=
        T_DIV_EQUAL,                // /=
        T_IS_IDENTICAL,             // ===
        T_IS_NOT_IDENTICAL,         // !==
        T_DOUBLE_COLON,             // ::
        T_PAAMAYIM_NEKUDOTAYIM,     // ::
        T_OBJECT_OPERATOR,          // ->
        T_DOLLAR_OPEN_CURLY_BRACES, // ${
        T_AND_EQUAL,                // &=
        T_MOD_EQUAL,                // %=
        T_XOR_EQUAL,                // ^=
        T_OR_EQUAL,                 // |=
        T_SL,                       // <<
        T_SR,                       // >>
        T_SL_EQUAL,                 // <<=
        T_SR_EQUAL,                 // >>=
    );
    if(is_file($src)) {
        if(!$src = file_get_contents($src)) {
            return false;
        }
    }
    $tokens = token_get_all($src);
    
    $new = "";
    $c = sizeof($tokens);
    $iw = false; // ignore whitespace
    $ih = false; // in HEREDOC
    $ls = "";    // last sign
    $ot = null;  // open tag
    for($i = 0; $i < $c; $i++) {
        $token = $tokens[$i];
        if(is_array($token)) {
            list($tn, $ts) = $token; // tokens: number, string, line
            $tname = token_name($tn);
            if($tn == T_INLINE_HTML) {
                $new .= $ts;
                $iw = false;
            } else {
                if($tn == T_OPEN_TAG) {
                    if(strpos($ts, " ") || strpos($ts, "\n") || strpos($ts, "\t") || strpos($ts, "\r")) {
                        $ts = rtrim($ts);
                    }
                    $ts .= " ";
                    $new .= $ts;
                    $ot = T_OPEN_TAG;
                    $iw = true;
                } elseif($tn == T_OPEN_TAG_WITH_ECHO) {
                    $new .= $ts;
                    $ot = T_OPEN_TAG_WITH_ECHO;
                    $iw = true;
                } elseif($tn == T_CLOSE_TAG) {
                    if($ot == T_OPEN_TAG_WITH_ECHO) {
                        $new = rtrim($new, "; ");
                    } else {
                        $ts = " ".$ts;
                    }
                    $new .= $ts;
                    $ot = null;
                    $iw = false;
                } elseif(in_array($tn, $IW)) {
                    $new .= $ts;
                    $iw = true;
                } elseif($tn == T_CONSTANT_ENCAPSED_STRING
                       || $tn == T_ENCAPSED_AND_WHITESPACE)
                {
                    if($ts[0] == '"') {
                        $ts = addcslashes($ts, "\n\t\r");
                    }
                    $new .= $ts;
                    $iw = true;
                } elseif($tn == T_WHITESPACE) {
                    $nt = @$tokens[$i+1];
                    if(!$iw && (!is_string($nt) || $nt == '$') && !in_array($nt[0], $IW)) {
                        $new .= " ";
                    }
                    $iw = false;
                } elseif($tn == T_START_HEREDOC) {
                    $new .= "<<<S\n";
                    $iw = false;
                    $ih = true; // in HEREDOC
                } elseif($tn == T_END_HEREDOC) {
                    $new .= "S;";
                    $iw = true;
                    $ih = false; // in HEREDOC
                    for($j = $i+1; $j < $c; $j++) {
                        if(is_string($tokens[$j]) && $tokens[$j] == ";") {
                            $i = $j;
                            break;
                        } else if($tokens[$j][0] == T_CLOSE_TAG) {
                            break;
                        }
                    }
                } elseif($tn == T_COMMENT || $tn == T_DOC_COMMENT) {
                    $iw = true;
                } else {
                    if(!$ih) {
                        //$ts = strtolower($ts);
                    }
                    $new .= $ts;
                    $iw = false;
                }
            }
            $ls = "";
        } else {
            if(($token != ";" && $token != ":") || $ls != $token) {
                $new .= $token;
                $ls = $token;
            }
            $iw = true;
        }
    }
    return $new;
}

#######################################################
#                  php_obfuscator                     #
#             author: @mrcloudcraft                   #
#              version: 0.7 alpha                     #
#######################################################


class php_obfuscator { // {{{
	
	static private $code;
	static private $compress;
	static private $ascii;
	
	// $source | src (php code)
	// $compress | compress source php code
	// $ascii | convert source code in the ASCII-format.
	
	public function __construct( $source, $compress = false, $ascii = false ){ // {{{
		
		if( !$source )
			return;
		
		self::$compress = $compress;
		self::$ascii = $ascii;
		
		if( is_file($source) && is_readable($source) )
			return self::$code = file_get_contents($source);
		
		return self::$code = $source;
		
	}
	
	private function strToAscii ( $set ){ // {{{
		
		if( !$set )
			return;
		
		$set =  base64_encode($set);
		$len = strlen($set);
		$ascii = 'eval(base64_decode(';
		
		for($i=0;$i<=$len;$i++){
			$random = rand(10,30);
			if(rand(0,1)==1) 
				$ascii .= 'chr((' . ( ord($set[$i]) + $random ). ' - ' . $random .')).';
			else 
				$ascii .= 'chr((' . ( ord($set[$i]) - $random ). ' + ' . $random .')).';
			$random = NULL;
		}
		
		$result = substr($ascii, 0, -1) . '));';
		
		if($result)
			return $result;
		
	} // }}}
	
	private function unstr ( $str, $count = 0, $reverse = 0 ){ // {{{
		
		if(!$str)
			return;
		
		$return = NULL;
		$count--;
		if($reverse){ 
			$str=strrev($str);
		}
			
		for($i=0;$i<=$count;$i++)
			$return .= $str[$i];
		
		if($return)
			if(!$reverse)
				return $return;
			else
				return strrev($return);
		
	} // }}}
	
	private function stripf ( $code ){ // {{{
		
		if( !$code )
			return;
		
		// <?, <?php
		if( self::unstr($code, 5) == '<?php' ){
			$code = substr($code, 5);
		} elseif( self::unstr($code, 2) == '<?' ){
			$code = substr($code, 2);
		}	
		
		/* ?> */
		if( self::unstr($code, 2, 1 ) == '?>' ){
			$code = substr($code, 0, -2);
		}
		
		return $code;
		
	} // }}}
	
	private function strToBase ( $set ){ // {{{
		
		if( !$set )
			return "'".$set."'";
		
		$random = rand(0, 2);
		if($random==0)
			$return = 'gzuncompress(base64_decode("' . base64_encode( gzcompress($set,9) ) . '"))';
		elseif($random==1)
			$return = 'bzdecompress(base64_decode("' . base64_encode( bzcompress($set,9) ) . '"))';
		elseif($random==2)
			$return = 'gzinflate(base64_decode("' . base64_encode( gzdeflate($set,9) ) . '"))';
		elseif($random==3)
			$return = 'base64_decode("' . base64_encode( $set ) . '")';
			
		if($return)
			return $return;
		
	} // }}}
	
	static public function start (  ){ // {{{
		
		$code = '<?php ' . _BR_ . self::stripf( self::$code ) . _BR_ . ' ?>';
		$compress = self::$compress;
		$ascii = self::$ascii;
		
		if( !$code )
			return;
		
		$tokens = token_get_all($code);
		$return = NULL;
		
		if(!is_array($tokens))
			return;
		
		foreach ( $tokens as $token ){
			
			if(is_string($token))
				$return .= $token;
			
			if(is_array($token)){
				
				$tokenid = $token[0];
				$_token = $token[1];
				
				// Obfuscate (STRING)
				if($tokenid == T_CONSTANT_ENCAPSED_STRING){
					
						$strpos = substr( $_token , 0, -1 );
						$strpos = substr( $strpos , 1 );
						$return .= self::strToBase( $strpos );
					
					// . 321414 bug fix
					
				} elseif ( $tokenid == T_DNUMBER ){
					$return .= self::strToBase( $_token );
				} else {
					$return .= $_token;
				}
				
			}
			
		}
		
		if($compress)
			$return = compress_php_src($return);
		
		if($ascii)
			$return = self::strToAscii(self::stripf($return));
		
		if($return)
			return self::stripf($return);
		
	} // }}}
	
} // }}}

?>