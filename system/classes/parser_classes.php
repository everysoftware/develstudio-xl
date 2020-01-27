<?php
function parse_classes_n_functions($in, $name, $function = true){
        //{
        #by Senchick
        $arr = array_merge(range('a','z'), range('A','Z'), range('0','9'), array('_'));
        for($a=0; $a < strlen($name); $a++){
                $c = false;
                for($b=0; $b < count($arr); $b++){
                        if(ord($name[$a]) == ord($arr[$b])){
                                $c = true;
                                continue 2;
                        }
                }
                if(!$c)
                        return false;          
        }
        if($function){
                preg_match_all('#function '.$name.'\((.*?)\)#is', $in, $p);
                if(!$p[0][0])
                        return false;
                $class = $p[0][0] . '{';
        }else{
                $class = 'class ' . $name . '{';
                if( stripos($in, $class) === false)
                        return false;
        }
        $pos[0] = stripos($in, $class);
        if($pos[0] === false)
                return false;
        $str[0] = substr($in, $pos[0]);
        if($str[0] === false)
                return false;
        $pos[1] = 1;
        for($i=0;$i<strlen($str[0]); $i++){
                if($str[0][$i] != '}' and $str[0][$i] != '{')
                        continue;
                if($str[0][$i] == '{')
                        $pos[1]++;
                if($str[0][$i] == '}'){
                        $pos[1]--;
                        $pos[2] = $i;
                }
                if($pos[1] == 1)
                        return substr($in, $pos[0], $pos[2]) . '}';
        }
        return false;
}
?>