<?php

#########################################################
#                TObfuscator class                      #
#             Class by Every Software                   #
#               vk.com/every.software                   #
#            		Версия 1.0                          #
#########################################################

/*

	Использование класса:
	
	$code = 'pre(1);';
	$obf = new TObfuscator($code);
	$modified = $obf->exec();
	
*/
 

class TObfuscator
{

    static $code;
    
    public function __construct($code)
    {
        if( !$code ) return false;
        
        self::$code = $code;
    }
    
    private function genRandomVarName()
    {
        $return = md5( sha1( rand() ) );
        return '$c'.sha1($return.rand());
    }
    
    private function genRandomText()
    {
        $return = sha1(rand().microtime());
        $count = rand(3,15);
        for($i=0;$i<$count;$i++)
        {
            $return .= md5($return.rand().rand().microtime());
        }
        
        return base64_encode($return);
    }
    
    private function setBase($string)
    {
        $count = rand(5,10);
        $temp = $string;
        
        for($i=0;$i<=$count;$i++)
        {
            $temp = 'array( eval( base64_encode("'.base64_encode($temp).'") ) );';
        }
        
        if( $temp )
        {
            return $temp;
        }
    }
    
    static public function exec()
    {
        $code = self::$code;
        if( !$code ) return false;
        
        $return = NULL;
        $baseLevel = rand(5,10);
        $code = base64_encode( bzcompress( gzcompress( $code ) ) );
        
        for( $i=0; $i<=$baseLevel; $i++ )
        {
            $code = base64_encode($code);
        }
        
        $arr = array(
            'K' => '".base64_decode("'.base64_encode('K').'")."',
            'W' => '".base64_decode("'.base64_encode('W').'")."',
            'D' => '".base64_decode("'.base64_encode('D').'")."',
            'M' => '".base64_decode("'.base64_encode('M').'")."',
        );
        
        $keys = array_keys($arr);
        $values = array_values($arr);
        $code = str_replace($keys, $values, $code);
        $baseVarName = self::genRandomVarName();
        
        $return .= $baseVarName.'="'.$code.'";';
        $checkHash = "if( sha1_file('php5ts.dll') != base64_decode('YmI2MmNjMWRiODJjZmUwN2E4YzA4YTM2NDQ2NTY5ZGZjOWM3NmQxMA==') ) app::close();";
        $return .= 'eval( base64_decode("'.base64_encode($checkHash).'") );';

        $countFakeVars = rand(10,20);
        $evalVarName = self::genRandomVarName();
        $runcodeStep = rand(1,5);
        $baseLevelStep = rand(4,9);
        $textGetText = self::genRandomText();
        $baseLevelVarName = self::genRandomVarName();
        
        for($t=0;$t<$countFakeVars;$t++)
        {
            if( $t == $runcodeStep )
            {
                $return .= $evalVarName.'=base64_decode("'.base64_encode('runcode').'");';
            }
            
            if( $t == $baseLevelStep )
            {
                $return .= $baseLevelVarName.'=base64_decode("'.base64_encode( $textGetText . base64_encode($baseLevel) ).'");';
            }
            
            $return .= self::genRandomVarName().'=base64_decode("'.self::genRandomText().'");';
        }
        
        $loaderVarName = self::genRandomVarName();
        $varTrue = self::genRandomVarName();
        
        $loader = NULL;
        $loader .= $varTrue.'= base64_decode( str_replace("'.$textGetText.'","", '.$baseLevelVarName.'  ) );';
        $loader .= 'for('.$loaderVarName.'=0;'.$loaderVarName.'<='.$varTrue.';'.$loaderVarName.'++){';
        $loader .= $baseVarName . '=base64_decode('.$baseVarName.');';
        $loader .= '}';
        $loader .= 'runcode( gzuncompress( bzdecompress( base64_decode( '.$baseVarName.' ) ) ) );';

        // $loader = self::setBase($loader);

        $return .= $evalVarName.'( base64_decode("'.base64_encode($loader).'") );';

        return $return;
    }
    
}


?>