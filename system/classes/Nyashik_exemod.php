<?php
class TestExeMod {
    public static $base = array();
    public $file;
    public $add = array();

    public function __construct($file) {
        $this->LoadFile($file);
    }

    public function FileExists($file = null) {
        if(file_exists($file = ($file === null) ? $this->file : $file)){
            $this->file = $file;
            return true;
        }
        return false;
    }

    public function LoadFile($file = null) {
        if($this->FileExists($file = ($file === null) ? $this->file : $file)){
            self::$base[$file] = file_get_contents($file);
        }
    }

    function Ñlose() {
        if(array_key_exists($this->file, self::$base))
            unset(self::$base[$this->file]);
        $this->file = '';
    }

    public function &GetBase() {
        if(array_key_exists($this->file, self::$base))
            return self::$base[$this->file];
        else
            return false;
    }

    public function GetAllRes() {
        $GetBase = &$this->GetBase();
        if(!$GetBase) return false;
        
        while($i = strpos($GetBase, 'SO!#', $i)){
            $i += 4;
            $ResName[] = substr($GetBase, $i, strpos($GetBase, chr(182), $i) - $i);
        }
        return $ResName;
    }
    
    public function IsRes($res) {
        return in_array($res, (array)$this->GetAllRes());
    }

    public function ExtractStr($res) {
        $GetBase = &$this->GetBase();
        if(!$GetBase) return false;
        if(false !== ($i = strpos($GetBase, "SO!#" . $res . chr(182)))) {
            $d = $i + strlen("SO!#" . $res . chr(182));
            return substr($GetBase, $d, strpos($GetBase, "EO!#" . $res) - $d);
        }
    }

    public function ExtractRem($res) {
        $GetBase = &$this->GetBase();
        if(!$GetBase) return false;
        if(false !== ($i = strpos($GetBase, "SO!#" . $res . chr(182)))) {
            $GetBase = substr_replace($GetBase, '',$i, strpos($GetBase, "EO!#" . $res));
        }
    }

    public function AddStr($res, $str) {
        $this->add[$res] = $str;
    }

    public function RemAdd($res) {
        unset($this->add[$res]);
    }

    public function Save($InFile = null) {
        $stradd = &$this->GetBase();

        foreach($this->add as $i => $v) {
             $stradd .= 'SO!#' . $i . chr(182) . $v . "EO!#" . $i;
        }
        file_p_contents(($InFile === null) ?  $this->file : $InFile, $stradd);
    }
}  
?>