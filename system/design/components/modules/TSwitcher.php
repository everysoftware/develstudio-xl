<?

if( !class_exists('resize') ) // fix bug sp.
{
	class resize{ 
		static $objects = array(); 
		static $speed = 15; 
		static function resize_object($obj, $params=false) 
		{
			if(!$params) $params = array();
			$pars = array('x', 'y', 'w', 'h', 'func', 'speed', 'time');
			$s = 7;
			for($i=0;$i<$s;++$i)
			{
				if(!isset($params[$pars[$i]])) $params[$pars[$i]] = false;
			}
			if($params['time']!==false) $params['time'] += microtime(1);
			$sides = array($params['x'], $params['y'], $params['w'], $params['h']);
			resize::$objects[$obj->self] = array($sides, $params['func'], $params['speed'], $params['time']); 
		} 
		static function set_speed($i)
		{ 
			resize::$speed = $i; 
		} 
		static function get_speed() 
		{ 
			return resize::$speed; 
		} 
		static function tick() 
		{ 
			$objs = &resize::$objects; 
			$size = count($objs); 
			if($size>0)
			{ 
				$m = microtime(1);
				foreach($objs as $self=>$data) 
				{ 
					list($sides, $func, $speed, $time) = $data; 
					$sname = array('Left', 'Top', 'Width', 'Height');

					$s = 4;
					if( $time !== false )if( $time > $m ) continue;
					
					for($i=0;$i<$s;++$i)
					{
						$sidetmp[$i] = gui_propGet($self, $sname[$i]);
						$remp[$i] = resize::eval_formule($sidetmp[$i], $sides[$i], $speed);
					}
					
					if($remp[0]===false && $remp[1]===false && $remp[2]===false && $remp[3]===false) 
					{ 
						unset($objs[$self]);
						for($i=0;$i<$s;++$i)
						{
							if($sides[$i]!==false) gui_propSet($self, $sides[$i], $sides[$i]);
						}
						if($func!==false && is_callable($func) ) $func($self); 
					} 
					else 
					{
						for($i=0;$i<$s;++$i)
						{
							if($remp[$i]!==false) gui_propSet($self,$sname[$i],$sidetmp[$i]+$remp[$i]);
						}
					} 
				} 
			} 
		}
		static function syncfunc()
		{
		
		}
		private static function eval_formule($x, $y, $speed=false) 
		{ 
			if($x===false || $y===false) return false; 
			if($speed===false) $speed = resize::$speed; 
			$remp = ($y-$x)/100*resize::$speed; 
			if($remp==0) return false; 
			return $remp>0?ceil($remp):floor($remp); 
		} 
	} 
	setTimer(5, 'resize::tick();'); 
}

class TSwitcher extends TShape {
	
	public $class_name_ex = __CLASS__;
	
	public function __initComponentInfo(){
		
		$shape = new TShape($this->parent);
		$shape->parent = $this->parent;
		$shape->x = $this->x;
		$shape->y = $this->y;
		$shape->w = $this->w / 2;
		$shape->h = $this->h;
		$shape->brushColor = $this->disabledColor;
		$shape->penColor = 15329769;
		$shape->name = $this->name . "SW";
		
		$shape->create();
		
		event_set($this->self, 'onMouseUp', 'TSwitcher::onMouseUp');
		event_set($shape->self, 'onMouseUp', 'TSwitcher::onMouseUpSwitch');
		
		if ($this->smoothness){
			if (!class_exists("resize")){
				$this->smoothness = false;
				alert("Для плавного переключения необходимо подключить класс Resizer.");
			}
		}
		
		if ($this->switched){
			$shape->x = $shape->x + $shape->w;
			$shape->brushColor = $this->enabledColor;
		}
		
	}
	
	public function __construct($owner = nil, $init = true, $self = nil){
		parent::__construct($owner, $init, $self);
		
		if ($init){
			$this->brushColor = 16777215;
			$this->penColor = 15329769;
			$this->enabledColor = 7457838;
			$this->disabledColor = 3951847;
		
		}
	}
	
	public static function onMouseUp($self){
		$switch = c($self);
		$switchShape = c($switch->name . "SW");
		
		if ($switch->smoothness){
			if (!class_exists("resize")){
				$switch->smoothness = false;
				alert("Для плавного переключения необходимо подключить класс Resizer.");
				
				if ($switch->switched){
					$switchShape->x = $switch->x;
					$switchShape->brushColor = $switch->disabledColor;
					$switch->switched = false;
				} else {
					$switchShape->x = $switch->x + $switchShape->w;
					$switchShape->brushColor = $switch->enabledColor;
					$switch->switched = true;
				}
			} else {
				if ($switch->switched){
					resize::resize_object($switchShape, array("x" => $switch->x));
					$switchShape->brushColor = $switch->disabledColor;
					$switch->switched = false;
				} else {
					resize::resize_object($switchShape, array("x" => $switch->x + $switchShape->w));
					$switchShape->brushColor = $switch->enabledColor;
					$switch->switched = true;
				}
			}
		
		} else {
			if ($switch->switched){
				$switchShape->x = $switch->x;
				$switchShape->brushColor = $switch->disabledColor;
				$switch->switched = false;
			} else {
				$switchShape->x = $switch->x + $switchShape->w;
				$switchShape->brushColor = $switch->enabledColor;
				$switch->switched = true;
			}
			
		}
		
	}
	
	public static function onMouseUpSwitch($self){
		 $name = str_replace("SW", null, c($self)->name);
		//$name = substr(c($self->name), 2);
		$switch = c($name);
		$switchShape = c($self);
		
		if ($switch->smoothness){
			if (!class_exists("resize")){
				$switch->smoothness = false;
				alert("Для плавного переключения необходимо подключить класс Resizer.");
				
				if ($switch->switched){
					$switchShape->x = $switch->x;
					$switchShape->brushColor = $switch->disabledColor;
					$switch->switched = false;
				} else {
					$switchShape->x = $switch->x + $switchShape->w;
					$switchShape->brushColor = $switch->enabledColor;
					$switch->switched = true;
				}
			} else {
				if ($switch->switched){
					resize::resize_object($switchShape, array("x" => $switch->x));
					$switchShape->brushColor = $switch->disabledColor;
					$switch->switched = false;
				} else {
					resize::resize_object($switchShape, array("x" => $switch->x + $switchShape->w));
					$switchShape->brushColor = $switch->enabledColor;
					$switch->switched = true;
				}
			}
		
		} else {
			if ($switch->switched){
				$switchShape->x = $switch->x;
				$switchShape->brushColor = $switch->disabledColor;
				$switch->switched = false;
			} else {
				$switchShape->x = $switch->x + $switchShape->w;
				$switchShape->brushColor = $switch->enabledColor;
				$switch->switched = true;
			}
			
		}
		
	}
}

// add class
class ozSwitch extends TSwitcher {
	
}