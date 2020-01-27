<?

/*
	TLoader class
	for DevelStudio XL
	
	by MrCloudCraft
*/

class TLoader extends TMImage 
{
    public $class_name_ex = __CLASS__;
	
	protected $_type;
    
    public function __construct($owner = nil, $init = true, $self = nil)
	{
        parent::__construct($owner, $init, $self);

		if (!isset($this->_type))
		{
			$this->_type = '1.gif';
		}
			
        if ($init)
		{
			$this->autoSize = true;
			$this->visible = true;
			$this->loadFromFile("../system/images/gifs/1.gif");

		}
    }

	public function set_type ($v)
	{
		// $v = ++$v . '.gif'; // из-за жимса !!
		$this->_type = $v;
		$this->loadFromFile('../system/images/gifs/'.$v);
		// _c($this->owner)->repaint(); // fix bug
	}
	
	public function get_type ()
	{
		// pre($this->_type);
		return $this->_type;
	}
}