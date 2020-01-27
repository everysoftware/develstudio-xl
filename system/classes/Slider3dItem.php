<?php
class Slider3dItem{
    private $_obj;
    public $caption = 'Name';
    private $_file;
    
    function __construct($caption, $file, $onClick = ''){
        $this->_obj = new TImage;
        $this->caption = $caption;
        $this->_file = $file;
        if($file)
            $this->_obj->loadFromFile($file);       

        $this->setOnClick($onClick);
        
        $this->_obj->proportional = true;
        $this->_obj->stretch = true;
        $this->_obj->visible = false;
    }
    
    function setOnClick($func){
        if($func){
            $obj = $this;
            $this->_obj->onClick = function()use(&$obj,&$func){
                $func($obj);
            };
        }
    }
    
    function __set($n,$v){
         switch(strtolower($n)){
            case 'file':   if($file){
                              $this->_file = $file;
                              $this->_obj->loadFromFile($file);
                           }break;
            case 'onclick':  $this->setOnClick($v);break;
            case 'parent':  $this->_obj->parent = $v;break;
         }
    }
    
    function loadFromFile($file){
         if($file){
            $this->_file = $file;
            $this->_obj->loadFromFile($file);
         }
    }
    
    function Assign($obj){
         if($obj){
            $this->_obj->picture->assign($obj);
         }
    }
    
    function __get($n){
         switch(strtolower($n)){
            case 'file':  return $this->_file;
            case 'object':  return $this->_obj;            
         }
    }
    
    function free(){
        $this->_obj->free();
    }
}

function S3dItem($caption, $file, $onClick = ''){
    return new Slider3dItem($caption, $file, $onClick);
}

class Slider3d{
    private $_owner;
    private $_items;
    private $_objs;
    private $rStep;
    private $rSR;
    private $cX;
    private $cY;
    private $rad;
    private $_count;
    private $_background;
    private $_backgroundVisible;
    private $_backgroundColor;
    private $_padding = 0;    
    private $_sizeMax = 128;
    private $_scale = 7;
    private $_first = true;
    private $_visible = true;
    private $_enabled = true;
    private $_timer = false;
    
    public $sizeMin = 32;
    public $ang = 0;
    public $itemSelected;
    public $itemIndex;
    public $itemActive;     
    public $enabledOnlyActive = true;
    public $onUpdate = false;
    public $bgObj;
    
    function __set($n,$v){
         switch(strtolower($n)){
            case 'bg':   $this->_background = $v;
                                 $this->bgObj->loadFromFile($v);
                                 break;
            case 'bgvisible':  $this->_backgroundVisible = $v;
                                       $this->bgObj->visible = $v;
                                       break;
                                    
            case 'bgcolor':  $this->_backgroundColor = $v;
                                     $this->_owner->color = $v;
                                     break;
            case 'parent': $this->_owner = $v;
                           $this->_owner->doubleBuffered = true;
                           break;
            case 'padding': $this->_padding = $v;
                            break;                           
            case 'sizemax': $this->_sizeMax = $v;
                            break;
            case 'scale': $this->_scale = $v;
                            break;
            case 'visible': $this->setVisible($v);
                            break;
            case 'enabled': $this->setEnabled($v);
                            break;
         }
         $this->update();
    }
    
    function __get($n){
         switch(strtolower($n)){
            case 'count':  return sizeof($this->_items);
            case 'items':  return $this->_items;
            case 'parent': return $this->_owner;
            case 'stepitem': return $this->rStep;
            case 'padding': return $this->_padding;
            case 'sizemax': return $this->_sizemax;
            case 'scale': return $this->_scale;
            case 'visible': return $this->_visible;  
            case 'enabled': return $this->_enabled;
            case 'bg': return $this->_background;
            case 'bgvisible': return $this->_backgroundVisible;
            case 'bgcolor': return $this->_backgroundColor;
         }
    }
    
    function setVisible($v){
        $this->_visible = $v;
        $s = sizeof($this->_objs);
        for($i=0;$i<$s;$i++){
            $this->_objs[$i]->visible = $v;
        }        
    }
    
    function setEnabled($v){
        $this->_enabled = $v;
        $s = sizeof($this->_objs);
        for($i=0;$i<$s;$i++){
            $this->_objs[$i]->enabled = $v;
        }        
    }
      
    function __construct($owner){
        $this->_owner = $owner;
        $this->_owner->doubleBuffered = true;
        $this->bgObj = new TMImage;
        $this->bgObj->visible = false;
        $this->bgObj->parent = $owner;
        $this->bgObj->align = alClient;
        $this->bgObj->stretch = true;
        $obj = $this;
        $this->_timer = Timer::setInterval(function($t)use(&$obj){
            c($t)->enable = false;
            if($obj->count == 0)
                return;
            $obj->update();
            $obj->Execute();
            $func = $obj->onUpdate;
            if($func)
                $func($obj);
            $GLOBALS[APPLICATION]->processMessages();
            c($t)->enable = true;
        },33);
    }
    
    function update(){
        $w = $this->_owner->clientWidth;
        $h = $this->_owner->clientHeight;
        if(!$w)
            $w = $this->_owner->w;
        if(!$h)
            $h = $this->_owner->h;        
        $this->_count = $s = sizeof($this->_items);
        $this->cX = $w/2;
        $this->cY = $h/2;
        $this->rad = $this->cX-$this->_sizeMax/2-$this->_padding;
        $this->rSR = $this->rad/$this->_scale;
        if(!$s) return;
        for($i=0;$i<$s;$i++){
            $this->_items[$i]->parent = $this->_owner;
        }        
        $this->rStep = 6.2831853/$s;
    }
    
    function addItem(Slider3dItem $item){
        $this->_items[] = $item;
        $this->_objs[] = $item->object;
        $item->object->visible = $this->_visible;
        $item->object->enabled = $this->_enabled;
        $this->update();
        return $item;
    }
    
    function delItem($index){
        unset($this->_items[$index]);
        unset($this->_objs[$index]);
        $this->_items = array_values($this->_items);
        $this->_objs = array_values($this->_objs);
        $this->update();
    }
    
    function free(){
        $s = sizeof($this->_objs);
        for($i=0;$i<$s;$i++){
            $this->_objs[$i]->free();
        }  
        $this->bgObj->free();
        Timer::clearTimer($this->_timer);
        unset($this);
    }
    
    function __destruct(){
        $this->free();
    }
    
    function Execute(){
        if($this->_count == 0)
            return;
        for($i=0;$i<$this->_count;$i++){
            $l = $i*$this->rStep+$this->ang;
            $x = $this->cX + cos($l) * $this->rad;
            $ys = sin($l);
            $y = $this->cY + $ys * $this->rSR;
            $srt[$i] = $ys;
            $obj = $this->_objs[$i];
            $obj->w = $obj->h = $this->sizeMin+(($this->_sizeMax - $this->sizeMin)/($this->rSR * 2))*($y-($this->cY-$this->rSR));
            $obj->x = $x-$obj->w/2;
            $obj->y = $y-$obj->h/2;
        }

        asort($srt);

        if($this->_first){
            $keys = array_keys($srt);
            for($i=0;$i<$this->_count;$i++){
                $this->_objs[$keys[$i]]->toFront();
            }
            $this->_first = false;
        }        
        
        reset($srt);
        $this->_objs[key($srt)]->toBack(); $this->bgObj->toBack();
        end($srt);
        $this->_objs[key($srt)]->toFront();
        $this->itemSelected = $this->_items[key($srt)]->caption;
        $this->itemIndex = key($srt);
        $this->itemActive = $this->_items[key($srt)];
        
        if($this->enabledOnlyActive){
            $s = sizeof($this->_objs);
            for($i=0;$i<$s;$i++){
                $this->_objs[$i]->enabled = false;
            }         
            $this->itemActive->object->enabled = $this->_enabled;
        }
    }
}
?>