<?

/*
	@Autor: Lonadels (vk.com/lonadelsi)
	@Date:  24.09.2017
	@Version: 1.2
*/

class CircleProgress {
    public $bgColor = 0x00FFFFFF; 		  # Цвет фона
    public $bgpColor = 15;				  # Сила осветления/затемнения границы
    public $color = 0x00FFC609;	 		  # Цвет прогресса
    public $thickness = 3;				  # Толщина
    public $fontSize = 32;		 		  # Размер шрифта
    public $fontName = "Segoe UI Light";  # Имя шрифта	
    public $correction;			 		  # Отступ сверху и слева
    public $radius;				 		  # Радиус
	
    private $canvas;
    private $currentPos = 0;
    private $angle = 4.71;
    private $maxCounter = 6.27;
    private $plusAng = 0.005;
    private $correct;
	
    function __construct(TMImage $control) {
        $this->canvas          = new TControlCanvas;
        $this->canvas->control = $control;
		$this->radius 		   = $control->w/2 - $this->thickness*2;	
		$this->correction	   = $this->thickness;
        $this->position 	   = 0;
		
		$control->h = $control->w;
    }
	
    function __get($f) {
        $s = 'get_' . $f;
		
        if (method_exists($this, $s))
            return $this->$s();
        elseif (property_exists($this, $f))
            return $this->$f;
    }
	
    function __set($f, $v) {
        $s = 'set_' . $f;
		
        if (property_exists($this, $f)) 
            $this->$f = $v;
        elseif (method_exists($this, $s)) 
            $this->$s($v);
        
    }
	
    private function get_position() {
        return $this->currentPos;
    }
	
    private function set_position($lvl) {
        if (!is_numeric($lvl))
            trigger_error("Only number!", E_USER_ERROR);
        $this->canvas->pen->width   = $this->thickness;
        $this->canvas->brush->color = $this->bgColor;
        $this->createBackground();
        if ($lvl > 0) {
            $max = $this->maxCounter;
            $max = $max * $lvl / 100;
            while ($counter < $max) {
                if (empty($angle) and empty($counter)) {
                    $angle   = $this->angle;
                    $counter = 0;
                }
                $this->correct            = $this->radius + $this->correction;
                $x                        = cos($angle) * $this->radius + $this->correct;
                $y                        = sin($angle) * $this->radius + $this->correct;
                $this->canvas->pen->color = $this->color;
                $this->canvas->moveTo($x, $y);
                $this->canvas->lineTo($x, $y);
                $angle += $this->plusAng;
                $counter += $this->plusAng;
            }
        }
        $this->constructProc($counter);
    }
	
    private function constructProc($counter) {
        $this->canvas->font->size  = $this->fontSoze;
        $this->canvas->font->name  = $this->fontName;
        $this->canvas->font->color = $this->color;
        $text                      = ($counter > 0) ? round($counter * 100 / $this->maxCounter) : 0;
        $this->currentPos          = $counter * 100 / $this->maxCounter;
        $proc                      = '%';
        $this->canvas->font->size  = $this->fontSize / 2;
        $procWidth                 = $this->canvas->textWidth($proc);
        $procHeight                = $this->canvas->textHeight($proc);
        $this->canvas->font->size  = $this->fontSize;
        $textWidth                 = $this->canvas->textWidth($text);
        $textHeight                = $this->canvas->textHeight($text);
        $this->canvas->textOut($this->correct - $textWidth / 2 - $procWidth / 2, $this->correct - $textHeight / 2, $text);
        $this->canvas->font->size = $this->fontSize / 2;
        $this->canvas->textOut($this->correct - $textWidth / 2 - $procWidth / 2 + $textWidth, $this->correct - $textHeight / 2 + ($textHeight - $procHeight), $proc);
    }
	
    private function createBackground() {
        $this->canvas->brush->color = $this->bgColor;
        $this->canvas->pen->color   = $this->getColor();
        $this->canvas->clear();
        while ($counter < $this->maxCounter) {
            if (empty($angle) and empty($counter)) {
                $angle   = $this->angle;
                $counter = 0;
            }
            $this->correct = $this->radius + $this->correction;
            $x             = cos($angle) * $this->radius + $this->correct;
            $y             = sin($angle) * $this->radius + $this->correct;
            $this->canvas->moveTo($x, $y);
            $this->canvas->lineTo($x, $y);
            $angle += $this->plusAng;
            $counter += $this->plusAng;
        }
    }
	
    private function getColor() {
        $color = $this->toRgb($this->bgColor);
        for ($rgb = 0; $rgb < 3; $rgb++)
            $color[$rgb] -= $this->bgpColor;
        $color = $this->toHex($color[0], $color[1], $color[2]);
        return $color;
    }
	
    private function toRgb($color) {
        return array(
            $color & 0xFF,
            ($color & 0xFF00) >> 8,
            ($color & 0xFF0000) >> 16
        );
    }
	
    private function toHex($r, $g, $b) {
        return $b << 16 | $g << 8 | $r;
    }
}

