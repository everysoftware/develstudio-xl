<?

class NewThread
{
    public $self;
    protected $Thread;
    
    public function __construct()
	{
        $this->self = strtoupper(uniqid());
        
        $this->Thread = new TThread;
        $this->Thread->onExecute = 'Thread::_Execute';
        $this->Thread->_self = $this;
        
        $GLOBALS['___thread'][$this->self] = $this;
    }
    
    public function __destruct()
	{
        $this->Stop();
		
    }
    
    function __set($Key, $Value)
	{
        $this->Thread->{$Key} = $Value;
		
    }
    
    function __get($Key)
	{
        return $this->Thread->{$Key};
		
    }
    
    static function _execute($Pointer)
	{
        $thread = TThread::get($Pointer);
        $self = $thread->_self;
        $self->Execute($Pointer);
		
    }
    
    function execute($Pointer)
	{
        if ($Pointer != NULL)
		{
            $self = TThread::get($Pointer);
            $Func = array($this, 'OnExecute');
			
            if(is_callable($Func))
                return @call_user_func ($Func);
				
        }
		
        return null;
		
    }
    
    public function Start()
	{
        $this->Thread->resume();
		
    }
    
    public function Pause()
	{
        $this->Suspend();
		
    }
    
    public function Stop()
	{
        $this->Pause();
        $this->Terminate();
        $this->Free();
		
    }
    
    public function Suspend()
	{
        $this->Thread->suspend();
		
    }
    
    public function Terminate()
	{
        $this->Thread->terminate();
		
    }
    
    public function Free()
	{
        $this->Thread->free();
		
    }
    
    public function OnExecute(){}
}