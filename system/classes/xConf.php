<?php

/** =========================================
* @name    xfConf config class
* @version 1.0
* @descrpt for working with config files
* @date    (last edit) 03.08.2017
* @author  Alexey Bondarenko
* @email   alexeyzmillenium@gmail.com
* @github  github.com/AlexeyZ7
===========================================*/

class xfConf
{

    private $configFile;

    private function getSeeds() {
        return array(
            0 => "<?php return json_decode(base64_decode('",
            1 => "bnVsbA==", /* nulled value */
            2 => "'),true);?>"
        );
    }

    public function __construct( $configFile = '' ) {

        if( !$configFile ) return false;
        if( !file_exists( $configFile ) ) {
                $s = $this->getSeeds();
                if( !file_put_contents( $configFile, $s[0].$s[1].$s[2] ) )
                    return false;
        }

        if( is_file( $configFile ) ) {

            $this->configFile = $configFile;
            return true ;

        } else return false;
    }

    public function open( $configFile = '' ) {
        return $this->__construct( $configFile );
    }

    public function close( &$xfconfClass ) {
        $xfconfClass = null;
        return true;
    }

    public function read() {
        if( $this->configFile and is_readable( $this->configFile ) )
            return include( $this->configFile );
        else return false;
    }

    public function write( $write = '' ) {
        if( $this->configFile and $write )
            if( is_writable( $this->configFile ) ) {
                $s = $this->getSeeds();
                file_put_contents( $this->configFile , $s[0].base64_encode(json_encode( $write )).$s[2] );
                return true;
            } else return false;
        else return false;
    }

}