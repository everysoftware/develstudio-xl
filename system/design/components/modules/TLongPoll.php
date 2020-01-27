<?

class IMessageApi {
	
	private $token;
	
	public function __construct($token) {
		$this->token = $token;
	}
	
	private function url_getPost($url, array $post) {
		$r = null;

		$ch = curl_init($url);
		if ($ch) {
			curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_POST, true);
			curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post));
			$r = curl_exec($ch);
		}
		curl_close($ch);

		return $r;
	}
	
	public function sendChatMessage($message, $chat_id) {
		$a = $this->url_getPost("https://api.vk.com/method/messages.send", array(
			"message" => iconv('cp1251', 'utf-8', $message),
			"access_token" => $this->token,
			"chat_id" => $chat_id
		));
		return $a;
	}
	
	public function sendUserMessage($message, $user_id) {
		$a = $this->url_getPost("https://api.vk.com/method/messages.send", array(
			"message" => iconv('cp1251', 'utf-8', $message),
			"access_token" => $this->token,
			"user_id" => $user_id
		));
		return $a;
	}
	
}

DSApi::reg_eventType('onmessage','TLongPoll::callMessage',array('self','message'),'TLongPoll');
DSApi::reg_eventType('onerror','TLongPoll::callError',array('self','error'),'TLongPoll');

class TLongPoll extends __TNoVisual {
    
    public $class_name_ex = __CLASS__;
    
	public $ts = 0;
	public $pts = 0;
	private $start = false;
    private $data = nil;
	
    static function callMessage($self, $message){
        __exEvents::callEventEx($self, array('message'=>$message), 'OnMessage');
    }
    
    static function callError($self, $err){
        __exEvents::callEventEx($self, array('error'=>$err), 'OnError');
    }

    public function __construct($onwer=nil,$init=true,$self=nil){
        parent::__construct($onwer, $init, $self);
    }
	
	function url_getPost($url, array $post) {
		$r = null;

		$ch = curl_init($url);
		if ($ch) {
			curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_POST, true);
			curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post));
			$r = curl_exec($ch);
		}
		curl_close($ch);

		return $r;
	}
	
	function getMessage() {
		return new IMessageApi($this->access_token);
	}
	
	function request($method, array $params, $to_array = true) {
		return json_decode(url_getPost("https://api.vk.com/method/{$method}", $params), $to_array);
	}
    
	function sendReturnMessage($message) {
		if ($this->data == nil) return;
		if (array_key_exists('chat_id', $this->data)) $_to = "chat_id"; else $_to = "user_id";
		if ($_to == 'chat_id') $to = 'chat_id'; else $to = 'uid';
		$a = $this->url_getPost("https://api.vk.com/method/messages.send", array(
			"message" => iconv('cp1251', 'utf-8', $message),
			"access_token" => $this->access_token,
			$_to => $this->data[$to]
		));
		return $a;
	}
	
    function start(){
		$st_err = err_status(false);
		
		if ($self)
			$obj = c($self);
		else
			$obj =& $this;
		
		$props = TComponent::__getPropExArray($obj->self);
		
		err_status($st_err);
		
		$LongPollServer = $this->url_getPost("https://api.vk.com/method/messages.getLongPollServer", array('need_pts' => 1, 'access_token' => $this->access_token));
		$LongPollServer = json_decode($LongPollServer, true);
		if (!array_key_exists('error', $LongPollServer)) {
			if ($props['onerror']){
				$err = $LongPollServer['error'];
				eval($props['onerror'].'($obj->self, $err);');
			}
		}
		
		$LongPollServer = $LongPollServer['response'];
		$this->ts = $LongPollServer['ts'];
		$this->pts = $LongPollServer['pts'];
		
		$this->start = true;
		while ($this->start) {
			$LongPollHistory = $this->url_getPost("https://api.vk.com/method/messages.getLongPollHistory",
			array('ts' => $this->ts, 'pts' => $this->pts, 'access_token' => $this->access_token));
			$LongPollHistory = json_decode($LongPollHistory, true);
			if (array_key_exists("response", $LongPollHistory)) {
				$h = $LongPollHistory['response'];
				if ($h['messages']['0'] == 0) {
					$this->pts = $h['new_pts'];
				} else {
					$messages = $h['messages'];
					unset($messages[0]);
					foreach ($messages as $message) {
						$this->data = $message;
						eval($props['onmessage'].'($obj->self, $message);');
					}
					$this->pts = $h['new_pts'];
				}
			} else {
				$err = $LongPollHistory['error'];
				eval($props['onerror'].'($obj->self, $err);');
			}
		}
    }
    
    
    function stop(){
        $this->start = false;
    }

}

?>