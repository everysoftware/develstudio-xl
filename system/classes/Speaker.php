<?php

class Speaker {
    
    public $format = 39; /* 48 Khz, 16 bit stereo */
    
    public $createWriter = 3; /* Creates file even if file exists and so destroys or overwrites the existing file */ 
    
    public function speak($text) {
        $ovoice = new COM("SAPI.SpVoice");
        $ovoice->Speak($text);
    }
    
    private function oCreateStream($file) {
        $fstream = new COM("SAPI.SpFileStream");
        $fstream->Format->Type = $this->format;
        $fstream->open($file, $this->createWriter);
        
        return $fstream;
    }
    
    public function saveToFile($filename, $text) {
        $fstream = $this->oCreateStream($filename);
        $sapi = new COM("SAPI.SpVoice");
        $sapi->AudioOutputStream = $fstream;
        $sapi->Speak($text);
        $fstream->Close();
    }
    
}

?>