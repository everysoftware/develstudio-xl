<?php 

/*

	Example:
	$file = "speak.wav"; 
	$key = "0442a1ff-3abd-48b6-a115-438d4e01f***"; // ключ получить тут: https://goo.gl/aFmKyp выбираем Cloud Speech Kit 

	$speech = new SpeechKit($file, $key); 
	$result = $speech->recognize("ru-RU"); 
	$data = $result->variant; 
	pre(iconv('utf-8', 'cp1251', $data));  

*/

class SpeechKit 
{ 
    private $file = null; 
    private $key = null; 
     
    public function __construct($filename, $key = "") 
	{ 
        if(extension_loaded('curl')) {
			
            if(is_file($filename)) 
			{ 
                $this->file = $filename; 
                $this->key = $key; 
            } 
        } 
    } 
     
    public function recognize($lang = "ru-RU", $topic = "queries")
	{ 
        $uuid = $this->genRandomSelect(0, 30, 64);
		
        $uuid = implode($uuid);   
		$uuid = substr($uuid,1,32);
		
        $curl = curl_init(); 
        $url = 'https://asr.yandex.net/asr_xml?'.http_build_query(array( 
            'key'=> $this->key, 
            'uuid' => $uuid, 
            'topic' => $topic, 
            'lang' => $lang 
        )); 
		
        curl_setopt($curl, CURLOPT_URL, $url); 
        $data = file_get_contents(realpath($this->file)); 
        curl_setopt($curl, CURLOPT_POST, true); 
        curl_setopt($curl, CURLOPT_POSTFIELDS, $data); 
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true); 
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0); 
        curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true); 
        curl_setopt($curl, CURLOPT_HTTPHEADER, array('Content-Type: audio/x-wav')); 
        curl_setopt($curl, CURLOPT_VERBOSE, true); 
        $response = curl_exec($curl); 
        $err = curl_errno($curl); 
        curl_close($curl); 
		
        if ($err) 
            throw new exception ("CURL Error: ${err}"); 
         
        $result = simplexml_load_string($response); 
        return $result; 
    } 
     
    private function curlFileCreate($filename, $mimetype = '', $postname = '')
	{ 
        return "@$filename;filename=" 
            . ($postname ?: basename($filename)) 
            . ($mimetype ? ";type=$mimetype" : ''); 
			
    } 
     
    private function genRandomSelect($min, $max, $count)
	{ 
        $result = array(); 
        if($min>$max) return $result; 
		
        $count=min(max($count,0),$max-$min+1); 
		
        while(count($result)<$count) 
		{ 
            $value=rand($min,$max-count($result)); 
            foreach($result as $used) 
				if($used<=$value) $value++; 
			else 
				break; 
			
            $result[] = dechex($value); 
            sort ($result); 
        } 
		
        shuffle($result); 
        return $result; 
    } 
} 

?>